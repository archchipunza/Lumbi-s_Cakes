<?php
// This content will be captured in the $content variable
?>

<div class="container py-5">
    <h1 class="mb-4">Shopping Cart</h1>

    <?php if (empty($cart)): ?>
        <div class="alert alert-info" style="background-color: rgba(186, 230, 253, 0.3); backdrop-filter: blur(5px);">
            Your cart is empty. <a href="<?php echo $baseUrl; ?>/cakes">Browse our cakes</a> or <a href="<?php echo $baseUrl; ?>/custom">create a custom cake</a>.
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-md-8">
                <?php foreach ($cart as $index => $item): ?>
                    <div class="card mb-3" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <?php if ($item['type'] === 'regular' && isset($item['image_url'])): ?>
                                    <div class="col-md-2">
                                        <img src="<?php echo $baseUrl . htmlspecialchars($item['image_url']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($item['name']); ?>" style="max-height: 150px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-6">
                                <?php else: ?>
                                    <div class="col-md-8">
                                <?php endif; ?>
                                    <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <?php if ($item['type'] === 'custom'): ?>
                                        <div class="small text-muted">
                                            <div>Size: <?php echo $item['details']['size']; ?>"</div>
                                            <div>Flavor: <?php echo ucfirst($item['details']['flavor']); ?></div>
                                            <div>Frosting: <?php echo ucfirst($item['details']['frosting']); ?></div>
                                            <?php if (!empty($item['details']['message'])): ?>
                                                <div>Message: <?php echo htmlspecialchars($item['details']['message']); ?></div>
                                            <?php endif; ?>
                                            <div>Delivery Date: <?php echo date('F j, Y', strtotime($item['details']['delivery_date'])); ?></div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-2">
                                    <form action="<?php echo $baseUrl; ?>/cart/update-quantity" method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control form-control-sm" style="width: 60px;">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary ms-2">Update</button>
                                    </form>
                                </div>
                                <div class="col-md-2 text-end">
                                    <div class="h5 mb-2"><?php echo number_format($item['price'] * $item['quantity'], 2); ?> zł</div>
                                    <form action="<?php echo $baseUrl; ?>/cart/remove" method="POST" class="d-inline">
                                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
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
                            <span><?php echo number_format($subtotal, 2); ?> PLN</span>
                        </div>
                        <form action="<?php echo $baseUrl; ?>/cart/update-delivery" method="POST">
                            <div class="mb-3">
                                <label for="deliveryOption" class="form-label">Delivery Costs:</label>
                                <select name="delivery_option" id="deliveryOption" class="form-select">
                                    <option value="65|warsaw" <?php if ($deliveryLocation === 'warsaw') echo 'selected'; ?>>Warsaw, Poland: 65 PLN</option>
                                    <option value="165|other" <?php if ($deliveryLocation === 'other') echo 'selected'; ?>>Other cities in Poland: 165 PLN</option>
                                    <option value="0|pickup" <?php if ($deliveryLocation === 'pickup') echo 'selected'; ?>>Pickup: Free (Address will be provided after making contact via WhatsApp)</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn-outline-secondary w-100">Update Delivery</button>
                        </form>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Delivery Cost:</span>
                            <span><?php echo number_format($deliveryCost, 2); ?> PLN</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="h5">Total:</span>
                            <?php $cartTotal = $subtotal + $deliveryCost; ?>
                            <span class="h5" id="totalAmount"><?php echo number_format($cartTotal, 2); ?> PLN</span>
                        </div>
                        <a href="<?php echo $baseUrl; ?>/checkout" class="btn btn-primary w-100">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Any cart-related initializations can go here if needed
});
</script>
