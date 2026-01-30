<?php
// This content will be captured in the $content variable
// Ensure baseUrl is available
if (!isset($baseUrl)) {
    $baseUrl = rtrim($_ENV['APP_URL'], '/');
}
?>

<div class="container py-5">
    <h1 class="text-center mb-5">Our Delicious Cakes</h1>
    
    <div class="row">
        <?php if (!empty($cakes)): ?>
            <?php foreach ($cakes as $cake): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                        <div class="position-relative cake-carousel" style="height: 250px; overflow: hidden; border-radius: 15px; margin: 10px 10px 0;">
                            <!-- Image Carousel -->
                            <div class="cake-carousel-inner" data-product-id="<?php echo $cake['id']; ?>">
                                <?php 
                                // Use the images array if available, or fall back to main image
                                $images = isset($cake['images']) && !empty($cake['images']) ? $cake['images'] : [$cake['image_url']];
                                foreach ($images as $index => $imgUrl): 
                                    // Handle image URL correctly
                                    $imgPath = htmlspecialchars($imgUrl);
                                    // If image path already starts with a slash and baseUrl ends with slash, remove one
                                    if (substr($imgPath, 0, 1) === '/' && substr($baseUrl, -1) === '/') {
                                        $imgPath = substr($imgPath, 1);
                                    }
                                    $fullImgPath = $baseUrl . $imgPath;
                                    $isActive = ($index === 0) ? 'active' : '';
                                ?>
                                <div class="cake-carousel-item <?php echo $isActive; ?>">
                                    <img src="<?php echo $fullImgPath; ?>" 
                                         class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($cake['name']); ?>" 
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px; transition: transform 0.3s;" 
                                         onmouseover="this.style.transform='scale(1.05)'" 
                                         onmouseout="this.style.transform='scale(1)'" />
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if (count($images) > 1): ?>
                            <!-- Carousel Navigation Arrows -->
                            <div class="cake-carousel-nav">
                                <button class="cake-carousel-prev" aria-label="Previous image">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button class="cake-carousel-next" aria-label="Next image">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                            
                            <!-- Carousel Indicators -->
                            <div class="cake-carousel-indicators">
                                <?php for ($i = 0; $i < count($images); $i++): ?>
                                <button class="cake-carousel-indicator <?php echo ($i === 0) ? 'active' : ''; ?>" 
                                        data-slide-to="<?php echo $i; ?>" 
                                        aria-label="Slide <?php echo $i + 1; ?>">
                                </button>
                                <?php endfor; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($cake['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($cake['description']); ?></p>
                            <p class="card-text"><strong>Starting at: <?php echo number_format($cake['price'], 2); ?> PLN</strong></p>
                            <form action="<?php echo $baseUrl; ?>/cart/add" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $cake['id']; ?>">
                                <div class="form-group mb-3">
                                    <label for="cake_size_<?php echo $cake['id']; ?>">Select Size:</label>
                                    <select class="form-control" id="cake_size_<?php echo $cake['id']; ?>" name="cake_size" required>
                                        <option value="6" data-price="<?php echo $cake['price']; ?>">6" (<?php echo number_format($cake['price'], 2); ?> zł)</option>
                                        <option value="8" data-price="<?php echo $cake['price'] * 1.5; ?>">8" (<?php echo number_format($cake['price'] * 1.5, 2); ?> zł)</option>
                                        <option value="10" data-price="<?php echo $cake['price'] * 2; ?>">10" (<?php echo number_format($cake['price'] * 2, 2); ?> zł)</option>
                                        <option value="12" data-price="<?php echo $cake['price'] * 2.5; ?>">12" (<?php echo number_format($cake['price'] * 2.5, 2); ?> zł)</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center">No cakes available at the moment. Please check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<script src="/Lumbi's_Cakes/assets/js/disable-add-to-cart.js"></script>
