<?php

namespace App\Controllers;

use App\Core\Database;

class CustomOrderController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        
        // Ensure user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function showForm() {
        require __DIR__ . '/../../templates/custom-order.php';
    }

    public function submit() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Validate required fields
        $requiredFields = ['size', 'flavor', 'filling', 'frosting', 'delivery_date'];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $this->sendError("Missing required field: {$field}");
                return;
            }
        }

        // Validate delivery date
        $deliveryDate = strtotime($data['delivery_date']);
        $minDate = strtotime('+2 days');
        if ($deliveryDate < $minDate) {
            $this->sendError("Delivery date must be at least 48 hours from now");
            return;
        }

        // Calculate price
        $price = $this->calculatePrice($data);

        // Create custom order record
        $orderId = $this->db->insert('custom_orders', [
            'user_id' => $_SESSION['user_id'],
            'cake_size' => $data['size'],
            'cake_flavor' => $data['flavor'],
            'filling_type' => $data['filling'],
            'frosting_type' => $data['frosting'],
            'decoration_details' => json_encode($data['decorations'] ?? []),
            'special_instructions' => $data['special_instructions'] ?? '',
            'delivery_date' => $data['delivery_date'],
            'status' => 'pending'
        ]);

        // Add to cart
        $this->db->insert('cart_items', [
            'user_id' => $_SESSION['user_id'],
            'product_id' => $this->getCustomCakeProductId(),
            'quantity' => 1,
            'custom_details' => json_encode([
                'order_id' => $orderId,
                'specifications' => $data
            ])
        ]);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Custom cake added to cart',
            'orderId' => $orderId
        ]);
    }

    private function calculatePrice($data) {
        $basePrice = 49.99;
        
        // Size multiplier
        $sizeMultipliers = [
            '6' => 1,
            '8' => 1.5,
            '10' => 2,
            '12' => 2.5
        ];
        $basePrice *= $sizeMultipliers[$data['size']] ?? 1;

        // Frosting multiplier
        $frostingMultipliers = [
            'buttercream' => 1,
            'fondant' => 1.5,
            'ganache' => 1.3,
            'naked' => 0.9
        ];
        $basePrice *= $frostingMultipliers[$data['frosting']] ?? 1;

        // Additional decorations
        if (!empty($data['decorations'])) {
            foreach ($data['decorations'] as $decoration) {
                switch ($decoration) {
                    case 'flowers':
                        $basePrice *= 1.2;
                        break;
                    case 'sprinkles':
                        $basePrice *= 1.1;
                        break;
                    case 'topper':
                        $basePrice *= 1.3;
                        break;
                }
            }
        }

        return round($basePrice, 2);
    }

    private function getCustomCakeProductId() {
        $product = $this->db->fetch(
            "SELECT id FROM products WHERE category = 'custom' LIMIT 1"
        );
        
        if (!$product) {
            // Create custom cake product if it doesn't exist
            return $this->db->insert('products', [
                'name' => 'Custom Cake',
                'description' => 'Personalized custom cake',
                'price' => 49.99,
                'category' => 'custom',
                'is_custom' => true
            ]);
        }

        return $product['id'];
    }

    private function sendError($message) {
        header('Content-Type: application/json');
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => $message
        ]);
    }
}
