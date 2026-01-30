<?php
// This content will be captured in the $content variable
?>

<div class="container py-5">
    <h1 class="mb-4">Checkout</h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h3>Order Summary</h3>
                </div>
                <div class="card-body">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <small class="text-muted">Quantity: <?php echo $item['quantity']; ?></small>
                            </div>
                            <div>
                                <span class="h5">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <h4>Total:</h4>
                        <h4>$<?php echo number_format($total, 2); ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3>Payment Details</h3>
                </div>
                <div class="card-body">
                    <form action="<?php echo $baseUrl; ?>/process-payment" method="POST" id="payment-form">
                        <div id="card-element" class="mb-3">
                            <!-- Stripe Card Element will be inserted here -->
                        </div>
                        <div id="card-errors" class="alert alert-danger d-none" role="alert"></div>
                        <button type="submit" class="btn btn-primary w-100">Pay Now</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize Stripe elements
const stripe = Stripe('<?php echo $_ENV['STRIPE_PUBLIC_KEY']; ?>');
const elements = stripe.elements();
const card = elements.create('card');
card.mount('#card-element');
</script>
