<?php
// This content will be captured in the $content variable
// Ensure baseUrl is available
if (!isset($baseUrl)) {
    $baseUrl = rtrim($_ENV['APP_URL'], '/');
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                    </div>
                    <h1 class="card-title mb-4">Order Confirmed!</h1>
                    <p class="lead">Thank you for your order, <?php echo htmlspecialchars($name); ?>!</p>
                    <p>Your payment has been processed successfully. A confirmation email has been sent to <strong><?php echo htmlspecialchars($email); ?></strong>.</p>
                    
                    <div class="alert alert-info mt-4">
                        <h5>Order Details</h5>
                        <div class="bg-light p-3 mb-3 border rounded">
                            <h6 class="text-center mb-2">Your Order ID</h6>
                            <p class="text-center h4 mb-0 fw-bold"><?php echo htmlspecialchars($order_id); ?></p>
                            <p class="text-center small mt-2 mb-0">Please reference this ID when sending images via WhatsApp to +48 579 190 037</p>
                        </div>
                        <p class="mb-0"><strong>Transaction ID:</strong> <?php echo htmlspecialchars($stripe_id); ?></p>
                        <p class="mb-0"><strong>Shipping Address:</strong> <?php echo htmlspecialchars($address); ?>, <?php echo htmlspecialchars($city); ?>, <?php echo htmlspecialchars($state); ?> <?php echo htmlspecialchars($zip); ?></p>
                    </div>
                    
                    <?php if (strpos($name, 'Custom') !== false): ?>
                    <div class="alert alert-warning mt-3">
                        <h5><i class="bi bi-whatsapp me-2"></i>Custom Cake Image Instructions</h5>
                        <p>For your custom cake order, please send any reference images to:</p>
                        <p class="h5 text-center my-3">+48 579 190 037</p>
                        <p>Include your Order ID <strong><?php echo htmlspecialchars($order_id); ?></strong> with your images so we can match them to your order.</p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="mt-4">
                        <a href="<?php echo $baseUrl; ?>/" class="btn btn-primary">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
