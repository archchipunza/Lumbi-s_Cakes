<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\BaseController;
use App\Core\Session;

class CartController extends BaseController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        
        // Initialize session and cart
        Session::start();
        if (!Session::has('cart')) {
            Session::set('cart', []);
        }
        
        // Debug cart contents
        error_log('Cart Contents: ' . print_r(Session::get('cart'), true));
    }

    public function view() {
        $cart = Session::get('cart', []);
        $subtotal = 0;
        
        // Process each cart item to ensure image paths are correct
        foreach ($cart as &$item) {
            // Add the subtotal
            $subtotal += $item['price'] * $item['quantity'];
            
            // Ensure image URLs are properly formatted
            if (isset($item['image_url'])) {
                // Make sure image URL starts with a slash
                if (substr($item['image_url'], 0, 1) !== '/') {
                    $item['image_url'] = '/' . $item['image_url'];
                }
                
                // If image path starts with ../assets, fix it
                if (strpos($item['image_url'], '../assets') === 0) {
                    $item['image_url'] = '/assets' . substr($item['image_url'], 9);
                }
            }
        }
        unset($item); // Break the reference
        
        // Save the updated cart back to session
        Session::set('cart', $cart);

        // Fetch delivery details from session
        $deliveryCost = Session::get('delivery_cost', 0);
        $deliveryLocation = Session::get('delivery_location', '');

        // Render cart view with delivery data
        $this->render(__DIR__ . '/../../templates/cart/index.php', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'deliveryCost' => $deliveryCost,
            'deliveryLocation' => $deliveryLocation
        ]);
    }
    


    public function addCustom() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $_ENV['APP_URL'] . '/custom');
            exit;
        }
        
        // Calculate price based on size and options
        $basePrice = 30; // Base price for 6 inch cake
        $sizeMultiplier = [6 => 1, 8 => 1.5, 10 => 2, 12 => 2.5];
        $price = $basePrice * $sizeMultiplier[$_POST['cake_size']];
        
        // Create options string for easy display in receipts
        $optionsText = "Size: {$_POST['cake_size']}\" | ";
        $optionsText .= "Flavor: " . ucfirst($_POST['cake_flavor']) . " | ";
        $optionsText .= "Frosting: " . ucfirst($_POST['frosting']);
        
        if (!empty($_POST['message'])) {
            $optionsText .= " | Message: {$_POST['message']}";
        }
        
        if (!empty($_POST['delivery_date'])) {
            $optionsText .= " | Delivery: {$_POST['delivery_date']}";
        }
        
        // Add design description (limited to 100 words)
        if (!empty($_POST['design_description'])) {
            $designDesc = $_POST['design_description'];
            // Limit to 100 words
            $words = explode(' ', $designDesc);
            if (count($words) > 100) {
                $designDesc = implode(' ', array_slice($words, 0, 100)) . '...';
            }
            $optionsText .= " | Design: " . $designDesc;
        }
        
        // Add special instructions (limited to 100 words)
        if (!empty($_POST['special_instructions'])) {
            $specialInst = $_POST['special_instructions'];
            // Limit to 100 words
            $words = explode(' ', $specialInst);
            if (count($words) > 100) {
                $specialInst = implode(' ', array_slice($words, 0, 100)) . '...';
            }
            $optionsText .= " | Instructions: " . $specialInst;
        }
        
        $customCake = [
            'type' => 'custom',
            'name' => 'Custom ' . $_POST['cake_size'] . '" ' . ucfirst($_POST['cake_flavor']) . ' Cake',
            'options' => $optionsText,
            'details' => [
                'size' => $_POST['cake_size'],
                'flavor' => $_POST['cake_flavor'],
                'frosting' => $_POST['frosting'],
                'message' => $_POST['message'],
                'design_description' => $_POST['design_description'],
                'delivery_date' => $_POST['delivery_date'],
                'special_instructions' => $_POST['special_instructions']
            ],
            'price' => $price,
            'quantity' => 1
        ];
        
        $cart = Session::get('cart', []);
        // Check for identical custom cake (same name, options, details)
        $found = false;
        foreach ($cart as &$item) {
            if ($item['type'] === 'custom' && $item['name'] === $customCake['name'] && $item['options'] === $customCake['options'] && $item['details'] == $customCake['details']) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }
        unset($item);
        if (!$found) {
            $cart[] = $customCake;
        }
        Session::set('cart', $cart);
        
        // Set flash message for feedback
        Session::flash('success', 'Custom cake added to your cart!');
        
        header('Location: ' . $_ENV['APP_URL'] . '/cart');
        exit;
    }
    
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $_ENV['APP_URL'] . '/cakes');
            exit;
        }
        
        // Get cart and product ID
        $cart = Session::get('cart', []);
        $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 1;
        
        // Get cake size if provided
        $cakeSize = isset($_POST['cake_size']) ? (int)$_POST['cake_size'] : 6;
        
        // Size price multipliers
        $sizeMultiplier = [
            6 => 1,
            8 => 1.5,
            10 => 2,
            12 => 2.5
        ];
        
        // Fixed cake options with consistent IDs - must match CakesController.php IDs
        $cakes = [
            1 => [
                'name' => 'Chocolate Delight', 
                'price' => 29.99, 
                'image_url' => '../assets/images/cake1.jpg',
                'description' => 'Rich chocolate cake with chocolate ganache and chocolate shavings.'
            ],
            2 => [
                'name' => 'Vanilla Dream', 
                'price' => 24.99, 
                'image_url' => '../assets/images/cake2.jpg',
                'description' => 'Light and fluffy vanilla cake with vanilla buttercream frosting.'
            ],
            3 => [
                'name' => 'Red Velvet', 
                'price' => 39.99, 
                'image_url' => '../assets/images/cake4.jpg',
                'description' => 'Classic red velvet cake with cream cheese frosting.'
            ],
            4 => [
                'name' => 'Strawberry Bliss', 
                'price' => 34.99, 
                'image_url' => '../assets/images/cake3.jpg',
                'description' => 'Strawberry cake with fresh strawberry filling and cream cheese frosting.'
            ],
            6 => [
                'name' => 'Red Velvet Cupcake', 
                'price' => 30.00, 
                'image_url' => '../assets/images/cakes/red-velvet cupcake.jpg',
                'description' => 'Red velvet cupcake with cream cheese frosting.'
            ]
        ];
        
        // Debug output to trace which ID is being processed
        error_log('Adding cake with product ID: ' . $productId);
        
        // Get the cake by ID or use a default if ID doesn't exist
        if (!isset($cakes[$productId])) {
            $productId = 1; // Default to first cake if ID not found
        }
        
        $cake = $cakes[$productId];
        
        // Ensure image_url is properly formatted (should start with a slash)
        if (isset($cake['image_url']) && $cake['image_url'] !== '' && substr($cake['image_url'], 0, 1) !== '/') {
            $cake['image_url'] = '/' . $cake['image_url'];
        }
        
        // Calculate price based on size
        $basePrice = $cake['price'];
        $price = $basePrice * $sizeMultiplier[$cakeSize];
        
        // Create size description
        $sizeName = $cakeSize . '"';
        
        // Check if this cake/size is already in the cart
        $found = false;
        foreach ($cart as &$item) {
            if ($item['type'] === 'regular' && $item['product_id'] === $productId && $item['options'] === 'Size: ' . $sizeName) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }
        unset($item);
        if (!$found) {
            $cart[] = [
                'type' => 'regular',
                'product_id' => $productId,
                'name' => $cake['name'] . ' (' . $sizeName . ')',
                'price' => $price,
                'image_url' => $cake['image_url'],
                'options' => 'Size: ' . $sizeName,
                'quantity' => 1
            ];
        }
        Session::set('cart', $cart);
        
        // Set flash message for feedback
        Session::flash('success', 'Cake added to your cart!');
        
        // Redirect to cart page
        header('Location: ' . $_ENV['APP_URL'] . '/cart');
        exit;
    }

    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['index'])) {
            header('Location: ' . $_ENV['APP_URL'] . '/cart');
            exit;
        }

        $index = (int)$_POST['index'];
        $cart = Session::get('cart', []);
        if (isset($cart[$index])) {
            array_splice($cart, $index, 1);
            Session::set('cart', $cart);
            Session::flash('success', 'Item removed from cart!');  
        }

        header('Location: ' . $_ENV['APP_URL'] . '/cart');
        exit;
    }

    public function updateQuantity() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['index']) || !isset($_POST['quantity'])) {
            header('Location: ' . $_ENV['APP_URL'] . '/cart');
            exit;
        }

        $index = (int)$_POST['index'];
        $quantity = (int)$_POST['quantity'];

        $cart = Session::get('cart', []);
        if (isset($cart[$index]) && $quantity > 0) {
            $cart[$index]['quantity'] = $quantity;
            Session::set('cart', $cart);
            Session::flash('success', 'Quantity updated!');
        }

        header('Location: ' . $_ENV['APP_URL'] . '/cart');
        exit;
    }

    public function updateDelivery() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['delivery_option'])) {
            header('Location: ' . $_ENV['APP_URL'] . '/cart');
            exit;
        }
        list($cost, $location) = explode('|', $_POST['delivery_option'], 2);
        Session::set('delivery_cost', (float)$cost);
        Session::set('delivery_location', $location);
        Session::flash('success', 'Delivery option updated.');
        header('Location: ' . $_ENV['APP_URL'] . '/cart');
        exit;
    }
}
