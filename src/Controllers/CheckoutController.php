<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Session;
use App\Core\Mailer;

class CheckoutController extends BaseController {
    
    public function index() {
        // Get cart items
        $cartItems = Session::get('cart', []);
        
        // Calculate subtotal
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        // Get delivery cost from session
        $deliveryLocation = Session::get('delivery_location', '');
        $deliveryCost = Session::get('delivery_cost', 0);
        
        // Calculate total with delivery cost
        $total = $subtotal + $deliveryCost;
        
        // If cart is empty, redirect to cart page
        if (empty($cartItems)) {
            Session::flash('error', 'Your cart is empty. Please add some items before checkout.');
            header('Location: ' . $_ENV['APP_URL'] . '/cart');
            exit;
        }
        
        // Format items for Stripe
        $lineItems = [];
        foreach ($cartItems as $item) {
            $lineItems[] = [
                'name' => $item['name'],
                'description' => isset($item['details']) ? 'Custom cake' : 'Regular cake',
                'amount' => $item['price'] * 100, // Stripe expects amounts in cents
                'currency' => 'pln',
                'quantity' => $item['quantity']
            ];
        }
        
        // Prepare data for the view
        $this->render(__DIR__ . '/../../templates/checkout/index.php', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'deliveryCost' => $deliveryCost,
            'deliveryLocation' => $deliveryLocation,
            'total' => $total,
            'stripePublicKey' => $_ENV['STRIPE_PUBLIC_KEY']
        ]);
    }
    
    public function processPayment() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $_ENV['APP_URL'] . '/checkout');
            exit;
        }
        
        // Get form data
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $address = $_POST['address'] ?? '';
        $city = $_POST['city'] ?? '';
        $state = $_POST['state'] ?? '';
        $zip = $_POST['zip'] ?? '';
        $stripeToken = $_POST['stripeToken'] ?? '';
        
        // Validate form data
        if (empty($name) || empty($email) || empty($address) || empty($city) || empty($state) || empty($zip) || empty($stripeToken)) {
            Session::flash('error', 'Please fill in all required fields.');
            header('Location: ' . $_ENV['APP_URL'] . '/checkout');
            exit;
        }
        
        // Get cart items
        $cartItems = Session::get('cart', []);
        
        // Calculate total
        $total = 0;
        foreach ($cartItems as $item) {
            // Ensure price is a valid number
            $price = floatval($item['price']);
            $quantity = intval($item['quantity']);
            $total += $price * $quantity;
        }
        
        // Ensure total is rounded to 2 decimal places for display consistency
        $total = round($total, 2);
        
        // Process payment with Stripe
        try {
            // Include Stripe PHP library
            require_once __DIR__ . '/../../vendor/autoload.php';
            
            // Set Stripe API key
            \Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);
            
            // Generate a unique order ID
            $orderId = 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8));
            
            // Create detailed order description for Stripe
            $orderDescription = 'Order #' . $orderId . ' from ' . $_ENV['APP_NAME'] . ' - ';
            $itemDescriptions = [];
            foreach ($cartItems as $item) {
                $itemDescriptions[] = $item['quantity'] . 'x ' . $item['name'];
            }
            $orderDescription .= implode(', ', $itemDescriptions);
            
            // Create a charge using the token (reverting to the working method)
            $charge = \Stripe\Charge::create([
                'amount' => intval(round($total * 100)), // Stripe expects amounts in cents as integers
                'currency' => 'pln',
                'description' => $orderDescription,
                'source' => $stripeToken, // Use source for tokens
                'receipt_email' => $email, // This ensures Stripe sends an automatic receipt
                'metadata' => [
                    'order_id' => $orderId,
                    'customer_name' => $name,
                    'customer_email' => $email,
                    'customer_address' => $address . ', ' . $city . ', ' . $state . ' ' . $zip,
                    'order_items' => json_encode(array_map(function($item) {
                        $itemDetails = $item['name'] . ' x ' . $item['quantity'];
                        if (isset($item['options']) && !empty($item['options'])) {
                            $itemDetails .= ' - Options: ' . $item['options'];
                        }
                        return $itemDetails;
                    }, $cartItems))
                ]
            ]);
            
            // If payment is successful, send confirmation emails
            $orderData = [
                'id' => $orderId,
                'stripe_id' => $charge->id,
                'items' => $cartItems,
                'total' => $total,
                'customer' => [
                    'name' => $name,
                    'email' => $email,
                    'address' => $address,
                    'city' => $city,
                    'state' => $state,
                    'zip' => $zip
                ],
                'date' => date('Y-m-d H:i:s')
            ];
            
            // Send confirmation emails
            try {
                $mailer = new Mailer();
                $mailer->sendOrderConfirmation($orderData, $email, 'lumbiscakes@proton.me');
                // Log successful email sending
                error_log('Order confirmation email sent to ' . $email);
            } catch (\Exception $emailError) {
                // Log email error but continue with order processing
                error_log('Error sending confirmation email: ' . $emailError->getMessage());
                // Don't throw the exception - we want to complete the order even if email fails
            }
            
            // Clear cart and set success message
            Session::set('cart', []);
            Session::flash('success', 'Payment successful! Your order has been placed. A confirmation email has been sent to your email address.');
            
            // Redirect to success page
            $this->render(__DIR__ . '/../../templates/checkout/success.php', [
                'order_id' => $orderId,
                'stripe_id' => $charge->id,
                'name' => $name,
                'email' => $email,
                'address' => $address,
                'city' => $city,
                'state' => $state,
                'zip' => $zip
            ]);
            
        } catch (\Stripe\Exception\CardException $e) {
            // Card was declined
            Session::flash('error', 'Your card was declined: ' . $e->getMessage());
            header('Location: ' . $_ENV['APP_URL'] . '/checkout');
            exit;
        } catch (\Exception $e) {
            // Other error
            Session::flash('error', 'An error occurred: ' . $e->getMessage());
            header('Location: ' . $_ENV['APP_URL'] . '/checkout');
            exit;
        }
    }
}
