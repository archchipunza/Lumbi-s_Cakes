<?php
// This content will be captured in the $content variable
// Ensure baseUrl is available
if (!isset($baseUrl)) {
    $baseUrl = rtrim($_ENV['APP_URL'], '/');
}
?>

<div class="container py-5">
    <h1 class="text-center mb-4">Custom Cake Order</h1>
    <p class="text-center mb-5">Browse our cake designs for inspiration or create your own unique cake!</p>
    
    <!-- Cake Inspiration Gallery -->
    <div class="mb-5">
        <h2 class="text-center mb-4">Cake Inspirations</h2>
        <div class="row">
            <?php foreach ($cakeSamples as $cake): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                        <img src="<?php echo $baseUrl . htmlspecialchars($cake['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($cake['name']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo htmlspecialchars($cake['name']); ?></h5>
                            <p class="card-text small"><?php echo htmlspecialchars($cake['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card" style="background-color: rgba(255, 255, 255, 0.3); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.18);">
                <div class="card-body">
                    <form action="<?php echo $baseUrl; ?>/cart/add-custom" method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <h4>Cake Details</h4>
                            <div class="mb-3">
                                <label for="cake_size" class="form-label">Cake Size</label>
                                <select class="form-select" id="cake_size" name="cake_size" required>
                                    <option value="">Select size</option>
                                    <option value="6">6 inch (serves 8-10)</option>
                                    <option value="8">8 inch (serves 12-15)</option>
                                    <option value="10">10 inch (serves 20-25)</option>
                                    <option value="12">12 inch (serves 30-35)</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cake_flavor" class="form-label">Cake Flavor</label>
                                <select class="form-select" id="cake_flavor" name="cake_flavor" required>
                                    <option value="">Select flavor</option>
                                    <option value="vanilla">Vanilla</option>
                                    <option value="chocolate">Chocolate</option>
                                    <option value="red_velvet">Red Velvet</option>
                                    <option value="carrot">Carrot</option>
                                    <option value="lemon">Lemon</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="frosting" class="form-label">Frosting Type</label>
                                <select class="form-select" id="frosting" name="frosting" required>
                                    <option value="">Select frosting</option>
                                    <option value="buttercream">Buttercream</option>
                                    <option value="cream_cheese">Cream Cheese</option>
                                    <option value="fondant">Fondant</option>
                                    <option value="ganache">Chocolate Ganache</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4>Decoration</h4>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message on Cake</label>
                                <input type="text" class="form-control" id="message" name="message" placeholder="Happy Birthday, etc.">
                            </div>
                            
                            <div class="mb-3">
                                <label for="design_description" class="form-label">Design Description</label>
                                <textarea class="form-control" id="design_description" name="design_description" rows="4" placeholder="Describe how you would like your cake decorated" required></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Reference Image Instructions</label>
                                <div class="alert alert-info">
                                    <p class="mb-1"><i class="bi bi-whatsapp me-2"></i>Please send your reference images to <strong>+48 579 190 037</strong> via WhatsApp.</p>
                                    <p class="mb-1">After placing your order, you will receive an Order ID. Please include this Order ID with your images.</p>
                                    <p class="mb-0 small">This allows us to better handle your cake design requests and provide personalized service.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <h4>Delivery Details</h4>
                            <div class="alert alert-info mb-3" style="background-color: rgba(186, 230, 253, 0.3); backdrop-filter: blur(5px);">
                                <p class="mb-0"><strong>Important:</strong> As per our <a href="<?php echo $baseUrl; ?>/terms" class="alert-link">Terms & Conditions</a>, all cake orders require a minimum lead time of 4 days to ensure quality and freshness. You can only select delivery dates that are at least 4 days from today.</p>
                            </div>
                            <div class="mb-3">
                                <label for="delivery_date" class="form-label">Desired Delivery Date</label>
                                <input type="date" class="form-control" id="delivery_date" name="delivery_date" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="special_instructions" class="form-label">Special Instructions</label>
                                <textarea class="form-control" id="special_instructions" name="special_instructions" rows="3" placeholder="Any allergies, special requests, or delivery instructions"></textarea>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
                        </div>
                        <div class="text-center mt-3">
                            <small class="text-muted">Your custom cake will be added to the cart. You can review and modify your order before checkout.</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Enforce 4-day minimum lead time as per Terms & Conditions
const deliveryDateInput = document.getElementById('delivery_date');
const minLeadTime = new Date();
minLeadTime.setDate(minLeadTime.getDate() + 4); // 4 days from today

// Set minimum date to 4 days from today
const minDateStr = minLeadTime.toISOString().split('T')[0];
deliveryDateInput.min = minDateStr;

// Set default value to minimum allowed date
deliveryDateInput.value = minDateStr;

// Set maximum date to 3 months from now
const maxDate = new Date();
maxDate.setMonth(maxDate.getMonth() + 3);
deliveryDateInput.max = maxDate.toISOString().split('T')[0];

// Add validation for date changes
deliveryDateInput.addEventListener('input', function(e) {
    const selectedDate = new Date(this.value);
    if (selectedDate < minLeadTime) {
        alert('Please select a date at least 4 days from today, as per our Terms & Conditions.');
        this.value = minDateStr;
    }
});

// Add form submission validation
document.querySelector('form').addEventListener('submit', function(e) {
    const selectedDate = new Date(deliveryDateInput.value);
    if (selectedDate < minLeadTime) {
        e.preventDefault();
        alert('Please select a delivery date at least 4 days from today, as per our Terms & Conditions.');
        deliveryDateInput.focus();
        return false;
    }
});
</script>
