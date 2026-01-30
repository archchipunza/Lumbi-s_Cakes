<?php
// This content will be captured in the $content variable
?>

<div class="hero mb-5">
    <div class="container text-center">
        <h1 class="display-4">Welcome to Lumbi's Cakes</h1>
        <p class="lead">Delicious custom cakes for every special occasion</p>
        <a href="<?php echo $baseUrl; ?>/custom" class="btn btn-primary btn-lg">Order Custom Cake</a>
    </div>
</div>

<section class="featured-products mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Our Popular Cakes</h2>
        <div class="row">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-md-4 mb-4">
                    <div class="cake-card card h-100" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                        <div class="position-relative" style="height: 250px; overflow: hidden;">
                            <img src="<?php echo $baseUrl . htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0"><?= number_format($product['price'], 2) ?> PLN</span>
                                <form action="<?php echo $baseUrl; ?>/cart/add" method="POST">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <button type="submit" class="btn btn-primary">
                                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="features py-5">
    <div class="container">
        <h2 class="text-center mb-4">Why Choose Us?</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="feature-box" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18); padding: 20px; margin-bottom: 20px; border-radius: 10px;">
                    <i class="bi bi-palette-fill"></i>
                    <h3>Custom Designs</h3>
                    <p>Create your perfect cake with our customization options</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18); padding: 20px; margin-bottom: 20px; border-radius: 10px;">
                    <i class="bi bi-truck"></i>
                    <h3>Fast Delivery</h3>
                    <p>Same-day delivery available for local orders</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18); padding: 20px; margin-bottom: 20px; border-radius: 10px;">
                    <i class="bi bi-star"></i>
                    <h3>Quality Ingredients</h3>
                    <p>We use only the finest, fresh ingredients</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="custom-cake-promo py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <img src="/Lumbi's_Cakes/cake.jpg" alt="Custom Cake" class="img-fluid rounded" referrerpolicy="no-referrer" crossorigin="anonymous" loading="lazy" oncontextmenu="return false;">
            </div>
            <div class="col-md-6">
                <h2>Create Your Dream Cake</h2>
                <p class="lead">Whether it's a birthday, wedding, or special celebration, we'll help you design the perfect cake.</p>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check2-circle text-primary"></i> Choose your favorite flavors</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Custom decorations</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Personalized messages</li>
                    <li><i class="bi bi-check2-circle text-primary"></i> Various sizes available</li>
                </ul>
                <a href="<?php echo $baseUrl; ?>/custom" class="btn btn-lg btn-primary">Start Designing</a>
            </div>
        </div>
    </div>
</section>

<section class="testimonials py-5">
    <div class="container">
        <h2 class="text-center mb-4">What Our Customers Say</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                    <div class="card-body">
                        <p class="card-text">"The best custom cake I've ever ordered! The design was exactly what I wanted."</p>
                        <footer class="blockquote-footer">Sarah M.</footer>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                    <div class="card-body">
                        <p class="card-text">"Incredible attention to detail and the taste was amazing. Will definitely order again!"</p>
                        <footer class="blockquote-footer">Rufaro D.</footer>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                    <div class="card-body">
                        <p class="card-text">"Fast delivery and the cake was fresh and beautiful. Highly recommended!"</p>
                        <footer class="blockquote-footer">Emily R.</footer>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
