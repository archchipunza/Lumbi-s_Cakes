<?php
// This content will be captured in the $content variable
// Ensure baseUrl is available
if (!isset($baseUrl)) {
    $baseUrl = rtrim($_ENV['APP_URL'], '/');
}
?>

<div class="container py-5">
    <h1 class="mb-4">Checkout</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                <div class="card-header">
                    <h3>Your Order</h3>
                </div>
                <div class="card-body">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <small class="text-muted">Quantity: <?php echo $item['quantity']; ?></small>
                                <?php if ($item['type'] === 'custom' && isset($item['details'])): ?>
                                <div class="mt-1">
                                    <small class="text-muted">
                                        Size: <?php echo $item['details']['size']; ?>" | 
                                        Flavor: <?php echo ucfirst($item['details']['flavor']); ?> | 
                                        Frosting: <?php echo ucfirst($item['details']['frosting']); ?>
                                    </small>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <span class="h5"><?php echo number_format($item['price'] * $item['quantity'], 2); ?> zł</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between mb-2">
                        <h5>Subtotal:</h5>
                        <h5><?php echo number_format($subtotal, 2); ?> PLN</h5>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <h5>Delivery (<?php 
                            if ($deliveryLocation === 'pickup') echo 'Pickup';
                            elseif ($deliveryLocation === 'warsaw') echo 'Warsaw';
                            elseif ($deliveryLocation === 'other') echo 'Other Polish Cities';
                            else echo 'Not selected';
                        ?>):</h5>
                        <h5><?php echo number_format($deliveryCost, 2); ?> PLN</h5>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h4>Total:</h4>
                        <h4><?php echo number_format($total, 2); ?> PLN</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                <div class="card-header">
                    <h3>Payment Information</h3>
                </div>
                <div class="card-body">
                    <form action="<?php echo $baseUrl; ?>/process-payment" method="POST" id="payment-form" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            <div class="col">
                                <label for="state" class="form-label">State</label>
                                <input type="text" class="form-control" id="state" name="state" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="zip" class="form-label">ZIP Code</label>
                            <input type="text" class="form-control" id="zip" name="zip" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="card-element" class="form-label">Credit Card</label>
                            <div id="card-element" class="form-control" style="height: 2.4em; padding-top: .7em;"></div>
                            <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100" id="submit-button">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            Pay Now
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
// Initialize Stripe
var stripe = Stripe('<?php echo $_ENV['STRIPE_PUBLIC_KEY']; ?>');
var elements = stripe.elements();
var style = { base: { color: '#32325d', fontSize: '16px', '::placeholder': { color: '#aab7c4' } } };
var card = elements.create('card', { style: style });
card.mount('#card-element');
card.on('change', function(event) {
  var displayError = document.getElementById('card-errors');
  displayError.textContent = event.error ? event.error.message : '';
});

var form = document.getElementById('payment-form');
var submitButton = document.getElementById('submit-button');
form.addEventListener('submit', function(event) {
  event.preventDefault();
  // Validate text fields
  var fields = ['name','email','address','city','state','zip'];
  for (var i = 0; i < fields.length; i++) {
    var input = document.getElementById(fields[i]);
    if (!input || !input.value.trim()) {
      document.getElementById('card-errors').textContent = 'Please fill in all required fields.';
      input.focus();
      return;
    }
  }
  submitButton.disabled = true;
  var spinner = submitButton.querySelector('.spinner-border');
  spinner.classList.remove('d-none');
  stripe.createToken(card).then(function(result) {
    if (result.error) {
      document.getElementById('card-errors').textContent = result.error.message;
      submitButton.disabled = false;
      spinner.classList.add('d-none');
    } else {
      var tokenInput = document.createElement('input');
      tokenInput.setAttribute('type','hidden');
      tokenInput.setAttribute('name','stripeToken');
      tokenInput.setAttribute('value',result.token.id);
      form.appendChild(tokenInput);
      form.submit();
    }
  });
});
</script>
