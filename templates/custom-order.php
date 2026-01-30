<?php require 'layout.php'; ?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4">Design Your Custom Cake</h1>
            
            <form id="custom-cake-form" class="custom-order-form">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h3>Cake Basics</h3>
                        <div class="mb-3">
                            <label for="cake-size" class="form-label">Size</label>
                            <select class="form-select" id="cake-size" name="size" required data-price-factor="1">
                                <option value="6" data-price-factor="1">6" (serves 8-10)</option>
                                <option value="8" data-price-factor="1.5">8" (serves 12-15)</option>
                                <option value="10" data-price-factor="2">10" (serves 20-25)</option>
                                <option value="12" data-price-factor="2.5">12" (serves 30-35)</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="cake-flavor" class="form-label">Cake Flavor</label>
                            <select class="form-select" id="cake-flavor" name="flavor" required>
                                <option value="vanilla">Vanilla</option>
                                <option value="chocolate">Chocolate</option>
                                <option value="red-velvet">Red Velvet</option>
                                <option value="marble">Marble</option>
                                <option value="carrot">Carrot</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="filling" class="form-label">Filling</label>
                            <select class="form-select" id="filling" name="filling" required data-price-factor="1">
                                <option value="buttercream" data-price-factor="1">Vanilla Buttercream</option>
                                <option value="chocolate" data-price-factor="1">Chocolate Ganache</option>
                                <option value="fruit" data-price-factor="1.2">Fresh Fruit</option>
                                <option value="custard" data-price-factor="1.1">Custard</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <h3>Decorations</h3>
                        <div class="mb-3">
                            <label for="frosting" class="form-label">Frosting Type</label>
                            <select class="form-select" id="frosting" name="frosting" required data-price-factor="1">
                                <option value="buttercream" data-price-factor="1">Buttercream</option>
                                <option value="fondant" data-price-factor="1.5">Fondant</option>
                                <option value="ganache" data-price-factor="1.3">Ganache</option>
                                <option value="naked" data-price-factor="0.9">Naked Cake</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Additional Decorations</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="flowers" name="decorations[]" value="flowers" data-price-factor="1.2">
                                <label class="form-check-label" for="flowers">Sugar Flowers</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="sprinkles" name="decorations[]" value="sprinkles" data-price-factor="1.1">
                                <label class="form-check-label" for="sprinkles">Sprinkles</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="topper" name="decorations[]" value="topper" data-price-factor="1.3">
                                <label class="form-check-label" for="topper">Custom Topper</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h3>Special Instructions</h3>
                    <div class="mb-3">
                        <label for="message" class="form-label">Cake Message</label>
                        <input type="text" class="form-control" id="message" name="message" placeholder="Happy Birthday, etc.">
                    </div>
                    
                    <div class="mb-3">
                        <label for="special-instructions" class="form-label">Additional Instructions</label>
                        <textarea class="form-control" id="special-instructions" name="special_instructions" rows="3" placeholder="Any specific details or requests..."></textarea>
                    </div>
                </div>

                <div class="mb-4">
                    <h3>Delivery Details</h3>
                    <div class="alert alert-info mb-3" style="background-color: rgba(186, 230, 253, 0.3); backdrop-filter: blur(5px);">
                        <p class="mb-0"><strong>Important:</strong> As per our <a href="../terms" class="alert-link">Terms & Conditions</a>, all cake orders require a minimum lead time of 4 days to ensure quality and freshness. You can only select delivery dates that are at least 4 days from today.</p>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="delivery-date" class="form-label">Preferred Delivery Date</label>
                                <input type="date" class="form-control" id="delivery-date" name="delivery_date" required min="" data-min-days="4">
                                <small class="form-text text-muted">Delivery dates must be at least 4 days from today, as stated in our <a href="../terms" target="_blank" class="text-decoration-underline">Terms & Conditions</a>.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="delivery-time" class="form-label">Preferred Time</label>
                                <select class="form-select" id="delivery-time" name="delivery_time" required>
                                    <option value="morning">Morning (9AM - 12PM)</option>
                                    <option value="afternoon">Afternoon (12PM - 4PM)</option>
                                    <option value="evening">Evening (4PM - 7PM)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3 class="card-title">Price Estimate</h3>
                        <p class="card-text">Base price includes basic decoration and standard filling.</p>
                        <h4 class="text-primary">Total: <span id="calculated-price">$49.99</span></h4>
                        <small class="text-muted">Final price may vary based on complexity and special requests.</small>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Add to Cart</button>
            </form>
        </div>
        
        <div class="col-md-4">
            <div class="card sticky-top" style="top: 2rem;">
                <div class="card-body">
                    <h3 class="card-title">Design Tips</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="bi bi-info-circle text-primary"></i>
                            <strong>Size Selection</strong>
                            <p class="small">Choose based on your guest count. It's better to have slightly more than too little.</p>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-palette text-primary"></i>
                            <strong>Flavors & Fillings</strong>
                            <p class="small">Consider your audience. Classic combinations are always a safe choice.</p>
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-calendar-check text-primary"></i>
                            <strong>Delivery Time</strong>
                            <p class="small">Order at least 4 days in advance for custom cakes.</p>
                        </li>
                    </ul>
                    
                    <hr>
                    
                    <h4>Need Help?</h4>
                    <p class="small">Our cake designers are here to assist you in creating your perfect cake.</p>
                    <a href="/contact" class="btn btn-outline-primary w-100">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum date for delivery (4 days from today)
    const deliveryDateInput = document.getElementById('delivery-date');
    if (deliveryDateInput) {
        const today = new Date();
        const minDays = parseInt(deliveryDateInput.dataset.minDays || 4);
        
        // Add minDays to current date
        const minDate = new Date(today);
        minDate.setDate(today.getDate() + minDays);
        
        // Format date as YYYY-MM-DD for the min attribute
        const minDateStr = minDate.toISOString().split('T')[0];
        deliveryDateInput.setAttribute('min', minDateStr);
        
        // Set default value to minimum allowed date
        deliveryDateInput.value = minDateStr;
        
        // Add input event listener to validate date changes
        deliveryDateInput.addEventListener('input', function(e) {
            const selectedDate = new Date(this.value);
            if (selectedDate < minDate) {
                alert('Please select a date at least 4 days from today, as per our terms and conditions.');
                this.value = minDateStr;
            }
        });
        
        // Add change event listener for datepicker changes
        deliveryDateInput.addEventListener('change', function(e) {
            const selectedDate = new Date(this.value);
            if (selectedDate < minDate) {
                alert('Please select a date at least 4 days from today, as per our terms and conditions.');
                this.value = minDateStr;
            }
        });
    }
    
    // Add form validation for date
    document.getElementById('custom-cake-form').addEventListener('submit', function(e) {
        const deliveryDateInput = document.getElementById('delivery-date');
        const selectedDate = new Date(deliveryDateInput.value);
        const today = new Date();
        const minDate = new Date(today);
        minDate.setDate(today.getDate() + 4);
        
        if (selectedDate < minDate) {
            e.preventDefault();
            alert('Please select a delivery date at least 4 days from today, as per our terms and conditions.');
            deliveryDateInput.focus();
            return false;
        }
    });
    
    CustomCakeForm.init();
});</script>
