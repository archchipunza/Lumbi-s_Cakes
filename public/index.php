<?php
// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Core\Database;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\CakesController;
use App\Controllers\AboutController;
use App\Controllers\CustomController;
use App\Controllers\CheckoutController;
use App\Controllers\DeliveryController;
use App\Controllers\TermsController;

// Load configuration instead of .env
$config = require __DIR__ . '/../config.php';
foreach ($config as $key => $value) {
    $_ENV[$key] = $value;
}

// Initialize database connection
$db = new Database();

// Initialize router
$router = new Router();

// Define routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/cakes', [CakesController::class, 'index']);
$router->get('/about', [AboutController::class, 'index']);
$router->get('/custom', [CustomController::class, 'index']);
$router->get('/delivery', [DeliveryController::class, 'index']);
$router->get('/terms', [TermsController::class, 'index']);
$router->post('/cart/add-custom', [CartController::class, 'addCustom']);
$router->get('/cart', [CartController::class, 'view']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/remove', [CartController::class, 'remove']);
$router->post('/cart/update-quantity', [CartController::class, 'updateQuantity']);
$router->post('/cart/update-delivery', [CartController::class, 'updateDelivery']);
$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/process-payment', [CheckoutController::class, 'processPayment']);

// Handle the request
$router->handleRequest();
