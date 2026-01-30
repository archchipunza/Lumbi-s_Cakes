<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;

class CustomController extends BaseController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function index() {
        // Make sure the template directory exists
        $templatePath = __DIR__ . '/../../templates/custom/index.php';
        if (!file_exists($templatePath)) {
            // If the template doesn't exist, create a simple one
            $this->render(__DIR__ . '/../../templates/404.php', [
                'message' => 'Custom cake order form is currently unavailable. Please try again later.'
            ]);
            return;
        }
        
        // Prepare cake samples to display in the inspirations section
        $cakeSamples = [
            [
                'id' => 1,
                'name' => 'Chocolate Delight',
                'description' => 'Rich chocolate cake with chocolate ganache and chocolate shavings.',
                'image_url' => '/assets/images/cake1.jpg'
            ],
            [
                'id' => 2,
                'name' => 'Vanilla Dream',
                'description' => 'Light and fluffy vanilla cake with vanilla buttercream frosting.',
                'image_url' => '/assets/images/cake2.jpg'
            ],
            [
                'id' => 3,
                'name' => 'Red Velvet',
                'description' => 'Classic red velvet cake with cream cheese frosting.',
                'image_url' => '/assets/images/cake4.jpg'
            ],
            [
                'id' => 4,
                'name' => 'Strawberry Bliss',
                'description' => 'Strawberry cake with fresh strawberry filling and cream cheese frosting.',
                'image_url' => '/assets/images/cake3.jpg'
            ]
        ];
        
        $this->render($templatePath, [
            'cakeSamples' => $cakeSamples
        ]);
    }

    public function submit() {
        // TODO: Implement custom order submission
        header('Location: /thank-you');
        exit;
    }
}
