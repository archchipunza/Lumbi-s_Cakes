<?php require 'layout.php'; ?>

<div class="container my-5">
    <h1 class="mb-4">Shopping Cart</h1>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-info">
            Your cart is empty. <a href="/cakes">Browse our cakes</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item card mb-3" data-item-id="<?= $item['id'] ?>">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="<?= htmlspecialchars($item['image_url']) ?>" 
                                     class="img-fluid rounded-start" 
                                     alt="<?= htmlspecialchars($item['name']) ?>">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="card-title"><?= htmlspecialchars($item['name']) ?></h5>
                                        <button type="button" class="btn-close" 
                                                onclick="Cart.removeItem(<?= $item['id'] ?>)"></button>
                                    </div>
                                    <p class="card-text">
                                        <small class="text-muted">Price: $<?= number_format($item['price'], 2) ?></small>
                                    </p>
                                    <div class="d-flex align-items-center">
                                        <div class="quantity-control">
                                            <button class="btn btn-outline-secondary btn-sm" 
                                                    onclick="Cart.updateQuantity(<?= $item['id'] ?>, <?= $item['quantity'] - 1 ?>)">
                                                -
                                            </button>
                                            <span class="mx-2"><?= $item['quantity'] ?></span>
                                            <button class="btn btn-outline-secondary btn-sm" 
                                                    onclick="Cart.updateQuantity(<?= $item['id'] ?>, <?= $item['quantity'] + 1 ?>)">
                                                +
                                            </button>
                                        </div>
                                        <div class="ms-auto">
                                            <strong>$<?= number_format($item['price'] * $item['quantity'], 2) ?></strong>
                                        </div>
                                    </div>
                                    <?php if (!empty($item['custom_details'])): ?>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                Custom Details:
                                                <pre class="custom-details"><?= htmlspecialchars(json_encode(json_decode($item['custom_details']), JSON_PRETTY_PRINT)) ?></pre>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Order Summary</h5>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>$<?= number_format($total, 2) ?></strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Estimated Tax:</span>
                            <strong>$<?= number_format($total * 0.1, 2) ?></strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total:</span>
                            <strong id="cartTotal">$<?= number_format($total * 1.1, 2) ?></strong>
                        </div>
                        <a href="/checkout" class="btn btn-primary w-100">Proceed to Checkout</a>
                        <button onclick="Cart.clear()" class="btn btn-outline-danger w-100 mt-2">Clear Cart</button>
                    </div>
                </div>
                
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">Need Help?</h5>
                        <p class="card-text">Our customer service team is available 24/7 to assist you.</p>
                        <a href="/contact" class="btn btn-outline-primary w-100">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
