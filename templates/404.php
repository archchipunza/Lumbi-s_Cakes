<?php
use App\Core\Template;
require_once __DIR__ . '/layout.php';

Template::startBlock('content'); ?>
<div class="container mx-auto px-4 py-16">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">404 - Page Not Found</h1>
        <p class="text-lg text-gray-600 mb-8">The page you're looking for doesn't exist or has been moved.</p>
        <a href="/" class="bg-pink-500 hover:bg-pink-600 text-white font-bold py-2 px-4 rounded transition duration-300">
            Return to Home
        </a>
    </div>
</div>
<?php Template::endBlock(); ?>
