<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;

class OrderController extends BaseController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        
        // Ensure user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function checkout() {
        $cartItems = $this->db->fetchAll(
            "SELECT ci.*, p.name, p.price 
             FROM cart_items ci 
             JOIN products p ON ci.product_id = p.id 
             WHERE ci.user_id = ?",
            [$_SESSION['user_id']]
        );

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $this->render(__DIR__ . '/../../templates/order/checkout.php', [
            'cartItems' => $cartItems,
            'total' => $total
        ]);
    }

    public function processPayment() {
        // TODO: Implement payment processing
        header('Location: /orders');
        exit;
    }

    public function history() {
        $orders = $this->db->fetchAll(
            "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
            [$_SESSION['user_id']]
        );

        $this->render(__DIR__ . '/../../templates/order/history.php', [
            'orders' => $orders
        ]);
    }
}
