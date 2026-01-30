<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\BaseController;

class HomeController extends BaseController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index() {
        try {
            // Try to get featured products from database
            $featuredProducts = $this->db->fetchAll(
                "SELECT * FROM products WHERE category = 'regular' ORDER BY created_at DESC LIMIT 6"
            );
        } catch (\Exception $e) {
            // If database fails, use fallback sample products
            $featuredProducts = [
                [
                    'id' => 1,
                    'name' => 'Chocolate Delight',
                    'description' => 'Rich chocolate cake with chocolate ganache and chocolate shavings.',
                    'price' => 29.99,
                    'image_url' => '/assets/images/cake1.jpg'
                ],
                [
                    'id' => 2,
                    'name' => 'Vanilla Dream',
                    'description' => 'Light and fluffy vanilla cake with vanilla buttercream frosting.',
                    'price' => 24.99,
                    'image_url' => '/assets/images/cake2.jpg'
                ],
                [
                    'id' => 3,
                    'name' => 'Red Velvet',
                    'description' => 'Classic red velvet cake with cream cheese frosting.',
                    'price' => 39.99,
                    'image_url' => '/assets/images/cake4.jpg'
                ]
            ];
        }
        
        // Render the template
        $this->render(__DIR__ . '/../../templates/home.php', [
            'featuredProducts' => $featuredProducts
        ]);
    }
}
