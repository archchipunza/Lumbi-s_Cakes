<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Core\Database;

class CakesController extends BaseController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Check if we can connect to the database
     */
    private function canConnectToDatabase() {
        try {
            // Try a simple query to test connection
            $this->db->getConnection()->query('SELECT 1');
            return true;
        } catch (\Exception $e) {
            error_log('Cannot connect to database: ' . $e->getMessage());
            return false;
        }
    }
    
    // Helper method to format image paths correctly
    private function formatImagePath($path) {
        // Make sure image URL starts with a slash
        if ($path && substr($path, 0, 1) !== '/') {
            $path = '/' . $path;
        }
        
        // If image path starts with ../assets, fix it
        if ($path && strpos($path, '../assets') === 0) {
            $path = '/assets' . substr($path, 9);
        }
        
        return $path;
    }

    public function index() {
        // Define sample cakes data
        $sampleCakes = [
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
            ],
            [
                'id' => 4,
                'name' => 'Strawberry Bliss',
                'description' => 'Strawberry cake with fresh strawberry filling and cream cheese frosting.',
                'price' => 34.99,
                'image_url' => '/assets/images/cake3.jpg'
            ],
            [
                'id' => 6,
                'name' => 'Red Velvet Cupcake',
                'description' => 'Red velvet cupcake with cream cheese frosting.',
                'price' => 30.00,
                'image_url' => '/assets/images/cakes/red-velvet cupcake.jpg'
            ]
        ];
        
        // Try to get cakes from database
        try {
            // Only try database access if DB_PASS is set or we can access the database another way
            if (!empty($_ENV['DB_PASS']) || $this->canConnectToDatabase()) {
                // Fetch all cakes first
                $cakes = $this->db->fetchAll("SELECT * FROM products WHERE category = 'regular' ORDER BY created_at DESC");
                
                // Process image paths from database if needed
                foreach ($cakes as &$cake) {
                    // First, format the main image URL if it exists
                    if (isset($cake['image_url'])) {
                        $cake['image_url'] = $this->formatImagePath($cake['image_url']);
                    }
                    
                    // Fetch additional images for this cake
                    try {
                        // Check if product_images table exists using query() instead of fetchOne()
                        $stmt = $this->db->query("SHOW TABLES LIKE 'product_images'");
                        $hasImagesTable = $stmt->rowCount() > 0;
                        
                        if ($hasImagesTable) {
                            // Fetch all images for this product
                            $images = $this->db->fetchAll("SELECT * FROM product_images WHERE product_id = ? ORDER BY display_order ASC", [$cake['id']]);
                            
                            if (!empty($images)) {
                                // Create an array of image URLs
                                $imageUrls = [];
                                foreach ($images as $image) {
                                    $imageUrls[] = $this->formatImagePath($image['image_url']);
                                }
                                
                                // Add to the cake data
                                $cake['images'] = $imageUrls;
                            } else {
                                // If no additional images found, use the main image
                                $cake['images'] = isset($cake['image_url']) ? [$cake['image_url']] : [];
                            }
                        } else {
                            // If product_images table doesn't exist yet, use the main image
                            $cake['images'] = isset($cake['image_url']) ? [$cake['image_url']] : [];
                        }
                    } catch (\Exception $e) {
                        // Log the error but continue
                        error_log('Failed to fetch product images: ' . $e->getMessage());
                        // Use main image as fallback
                        $cake['images'] = isset($cake['image_url']) ? [$cake['image_url']] : [];
                    }
                }
                unset($cake); // Break reference
                
                // If no cakes found in database, use sample data
                if (empty($cakes)) {
                    $cakes = $sampleCakes;
                    // Add images array to sample cakes
                    foreach ($cakes as &$cake) {
                        $cake['images'] = isset($cake['image_url']) ? [$cake['image_url']] : [];
                    }
                    unset($cake); // Break reference
                }
            } else {
                // Use sample data if we know there's no password set
                $cakes = $sampleCakes;
                // Add images array to sample cakes
                foreach ($cakes as &$cake) {
                    $cake['images'] = isset($cake['image_url']) ? [$cake['image_url']] : [];
                }
                unset($cake); // Break reference
            }
        } catch (\Exception $e) {
            // Log the error but don't show to user
            error_log('Database error: ' . $e->getMessage());
            
            // Use sample data on any database error
            $cakes = $sampleCakes;
        }
        
        $this->render(__DIR__ . '/../../templates/cakes.php', [
            'cakes' => $cakes
        ]);
    }
}
