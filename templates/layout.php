<?php
// Get base URL from environment
$baseUrl = rtrim($_ENV['APP_URL'], '/');

// Load session
use App\Core\Session;
Session::start();

// Calculate cart count
$cart = Session::get('cart', []);
$cartCount = 0;
foreach ($cart as $item) {
    $cartCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumbi's Cakes - Delicious Custom Cakes</title>
    <link rel="icon" href="<?php echo $baseUrl; ?>/assets/images/logo.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/carousel.css">

    
    <!-- Direct inline styles for background to ensure it works -->
    <style>
        .fixed-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("/Lumbi's_Cakes/backgrounds.jpg");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 1.0;
            z-index: -1;
            pointer-events: none;
            filter: none;
        }
        
        /* Sticky Footer Styles */
        html, body {
            height: 100%;
            margin: 0;
            background-color: transparent;
        }
        
        body {
            display: flex;
            flex-direction: column;
        }
        
        main {
            flex: 1 0 auto;
        }
        
        footer {
            flex-shrink: 0;
        }
    </style>
</head>
<body>
    <!-- Fixed Background Image -->
    <div class="fixed-background"></div>
    <div class="d-flex flex-column min-vh-100">
    
    <nav class="navbar navbar-expand-lg navbar-light" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
        <div class="container">
            <a class="navbar-brand" href="<?php echo $baseUrl; ?>/">
                <img src="<?php echo $baseUrl; ?>/assets/images/logo.png" alt="Lumbi's Cakes" height="60" loading="lazy">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link fs-5" href="<?php echo $baseUrl; ?>/">Home</a></li>
                    <li class="nav-item"><a class="nav-link fs-5" href="<?php echo $baseUrl; ?>/cakes">Our Cakes</a></li>
                    <li class="nav-item"><a class="nav-link fs-5" href="<?php echo $baseUrl; ?>/custom">Custom Order</a></li>
                    <li class="nav-item"><a class="nav-link fs-5" href="<?php echo $baseUrl; ?>/delivery">Delivery</a></li>
                    <li class="nav-item"><a class="nav-link fs-5" href="<?php echo $baseUrl; ?>/about">About Us</a></li>
                </ul>
                <div class="d-flex">
                    <a href="<?php echo $baseUrl; ?>/cart" class="btn btn-outline-primary position-relative">
                        <i class="bi bi-cart-fill"></i> Cart
                        <?php if ($cartCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?php echo $cartCount; ?>
                        </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1" style="background-color: transparent;">
        <?php if ($flashMessage = Session::flash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show alert-flash" role="alert" style="background-color: rgba(209, 231, 221, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
            <?php echo $flashMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <?php if ($flashMessage = Session::flash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-flash" role="alert" style="background-color: rgba(248, 215, 218, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
            <?php echo $flashMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <?php echo isset($content) ? $content : ''; ?>
    </main>

    <!-- Add custom styles for the social media dropdown and hover effects -->
    <style>
        .social-links {
            position: relative;
            display: inline-block;
        }
        
        .social-toggle {
            font-size: 24px;
            background-color: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 8px 15px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .social-toggle:hover {
            background-color: rgba(255, 255, 255, 0.5);
        }
        
        .social-dropdown {
            display: none;
            position: absolute;
            bottom: 45px;
            right: 0;
            background-color: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 10px;
            padding: 10px;
            z-index: 10;
            width: auto;
            min-width: 50px;
        }
        
        .social-links:hover .social-dropdown {
            display: block;
        }
        
        .social-icon {
            display: block;
            font-size: 28px;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: all 0.3s ease;
            color: #333;
            text-align: center;
            width: 50px;
            height: 50px;
        }
        
        .social-icon:last-child {
            margin-bottom: 0;
        }
        
        .social-icon:hover {
            transform: scale(1.1);
        }
        
        .social-icon.facebook:hover {
            background-color: rgba(66, 103, 178, 0.3);
            color: #4267B2;
        }
        
        .social-icon.instagram:hover {
            background-color: rgba(225, 48, 108, 0.3);
            color: #E1306C;
        }
        
        .social-icon.whatsapp:hover {
            background-color: rgba(37, 211, 102, 0.3);
            color: #25D366;
        }
        
        .social-icon.email:hover {
            background-color: rgba(66, 133, 244, 0.3);
            color: #4285F4;
        }
        
        .social-icon.phone:hover {
            background-color: rgba(52, 168, 83, 0.3);
            color: #34A853;
        }
        
        .social-icon:active {
            filter: brightness(1.2);
        }
        
        .footer-content {
            max-width: fit-content;
            margin: 0 auto;
        }
        
        footer .container {
            margin-bottom: 0;
        }
        
        footer {
            border-bottom: none !important;
            margin-bottom: 0 !important;
        }
        
        footer .row {
            margin-bottom: 0.5rem;
        }
        
        footer p {
            line-height: 1;
            padding-bottom: 0.5rem;
        }
    </style>
    
    <footer class="pt-3 pb-0 mt-5" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18); border-bottom: none;">


        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <p class="mb-0">&copy; 2025 Lumbi's Cakes. All rights reserved.</p>
                </div>
                <div class="col-md-4 text-center">
                    <ul class="list-unstyled mb-0 d-flex justify-content-center">
                        <li class="mx-2"><a href="<?php echo $baseUrl; ?>/delivery">Delivery Information</a></li>
                        <li class="mx-2"><a href="<?php echo $baseUrl; ?>/terms">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-end position-relative">
                    <h5 style="margin-right: 50px;">Contact Us</h5>
                    <div class="social-links" style="position: absolute; bottom: 0; right: 0;">
                        <div class="social-toggle"><i class="bi bi-three-dots"></i></div>
                        <div class="social-dropdown">
                            <a href="mailto:lumbiscakes@proton.me" class="social-icon email"><i class="bi bi-envelope"></i></a>
                            <a href="tel:+48579190037" class="social-icon phone"><i class="bi bi-telephone"></i></a>
                            <a href="https://wa.me/48579190037" class="social-icon whatsapp"><i class="bi bi-whatsapp"></i></a>
                            <a href="#" class="social-icon facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-icon instagram"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    </div><!-- End of flex container -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo $baseUrl; ?>/assets/js/main.js" defer></script>
    <script src="<?php echo $baseUrl; ?>/assets/js/carousel.js" defer></script>
</body>
</html>
