// Initialize Stripe if the key is available
let stripe;
try {
    const stripeKey = document.querySelector('meta[name="stripe-key"]')?.content;
    if (stripeKey) {
        stripe = Stripe(stripeKey);
    }
} catch (error) {
    console.log('Stripe not initialized:', error);
}

// Site-wide utilities
const SiteUtils = {
    // Show loading spinner on buttons when clicked
    setupButtonLoaders() {
        document.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(button => {
            button.addEventListener('click', function() {
                // Don't apply to buttons with the no-loader class
                if (this.classList.contains('no-loader')) return;
                
                // Add loading class and show spinner
                this.classList.add('btn-loading');
                const spinner = this.querySelector('.spinner-border');
                if (spinner) {
                    spinner.classList.remove('d-none');
                }
                
                // For forms that might take time to process
                const form = this.closest('form');
                if (form) {
                    // Add a small delay for visual feedback before submission
                    setTimeout(() => {
                        form.submit();
                    }, 200);
                    return false;
                }
            });
        });
    },

    // Make all links trigger loading animation
    setupLinkLoaders() {
        document.querySelectorAll('a:not([target="_blank"]):not(.no-loader)').forEach(link => {
            link.addEventListener('click', function(e) {
                // Skip if it's an anchor link on the same page
                if (this.getAttribute('href').startsWith('#')) return;
                
                // Add loading state to the entire page
                document.body.classList.add('page-loading');
            });
        });
    },
    
    // Highlight active navigation link
    highlightActiveNavLink() {
        const currentPath = window.location.pathname;
        document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
            const linkPath = link.getAttribute('href');
            if (currentPath === linkPath || 
                (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                link.classList.add('active');
            }
        });
    },
    
    // Show notifications
    showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} notification slide-in`;
        notification.innerHTML = `${message} <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>`;
        
        // Position it in the top-right corner
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        
        document.body.appendChild(notification);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            notification.classList.add('slide-out');
            setTimeout(() => notification.remove(), 500);
        }, 5000);
    }
};

const Cart = {
    updateCartCount(count) {
        const cartCountElement = document.querySelector('.cart-count');
        if (cartCountElement) {
            cartCountElement.textContent = count;
        }
    },

    showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} notification fade-in`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        setTimeout(() => notification.remove(), 3000);
    },



    clear() {
        // Add cart clearing functionality if needed
    }
};

// Custom cake order form handling
const CustomCakeForm = {
    init() {
        const form = document.querySelector('form[action*="/cart/add-custom"]');
        if (!form) return;

        // Add price calculator
        this.initializePriceCalculator();
        
        // Add success callback
        form.addEventListener('submit', function() {
            // Store the current page to redirect back after adding to cart
            localStorage.setItem('lastPage', 'custom');
        });
    },

    initializePriceCalculator() {
        const sizeSelect = document.getElementById('cake_size');
        const flavorSelect = document.getElementById('cake_flavor');
        const frostingSelect = document.getElementById('frosting');
        
        if (!sizeSelect) return;
        
        const updatePrice = () => {
            const basePrice = 30;
            const sizeMultiplier = {
                '6': 1,
                '8': 1.5,
                '10': 2,
                '12': 2.5
            };
            
            const size = sizeSelect.value;
            
            if (!size) return;
            
            const price = basePrice * sizeMultiplier[size];
            
            // If we have a price display element, update it
            const priceElement = document.getElementById('calculated-price');
            if (priceElement) {
                priceElement.textContent = `$${price.toFixed(2)}`;
            }
        };
        
        // Add price display if it doesn't exist
        if (!document.getElementById('calculated-price')) {
            const priceContainer = document.createElement('div');
            priceContainer.className = 'alert alert-info mt-3';
            priceContainer.innerHTML = '<strong>Estimated Price: </strong><span id="calculated-price">$30.00</span>';
            
            sizeSelect.closest('.card-body').appendChild(priceContainer);
        }
        
        // Add event listeners
        sizeSelect.addEventListener('change', updatePrice);
        if (flavorSelect) flavorSelect.addEventListener('change', updatePrice);
        if (frostingSelect) frostingSelect.addEventListener('change', updatePrice);
        
        // Initial calculation
        updatePrice();
    }
};

// Checkout handling
class Checkout {
    static async initializePayment(clientSecret) {
        const elements = stripe.elements();
        const card = elements.create('card');
        card.mount('#card-element');

        const form = document.getElementById('payment-form');
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const {error, paymentMethod} = await stripe.createPaymentMethod({
                type: 'card',
                card: card,
            });

            if (error) {
                Cart.showNotification(error.message, 'error');
            } else {
                this.handlePayment(paymentMethod.id);
            }
        });
    }

    static async handlePayment(paymentMethodId) {
        try {
            const response = await fetch('/process-payment', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ payment_method_id: paymentMethodId })
            });
            
            const data = await response.json();
            if (data.success) {
                window.location.href = '/order-confirmation';
            } else {
                Cart.showNotification('Payment failed', 'error');
            }
        } catch (error) {
            Cart.showNotification('Payment processing error', 'error');
        }
    }
}

// Initialize components
document.addEventListener('DOMContentLoaded', () => {
    // Setup UI enhancements
    SiteUtils.setupButtonLoaders();
    SiteUtils.setupLinkLoaders();
    SiteUtils.highlightActiveNavLink();
    
    // Initialize custom cake form if available
    CustomCakeForm.init();
    
    // Check if we need to show success message after redirect
    const successMessage = sessionStorage.getItem('successMessage');
    if (successMessage) {
        SiteUtils.showNotification(successMessage, 'success');
        sessionStorage.removeItem('successMessage');
    }
    
    // Handle back navigation after adding to cart
    const lastPage = localStorage.getItem('lastPage');
    if (window.location.pathname.includes('/cart') && lastPage === 'custom') {
        // Add a back to custom cake button
        const backButton = document.createElement('a');
        backButton.href = window.location.origin + window.location.pathname.split('/cart')[0] + '/custom';
        backButton.className = 'btn btn-outline-secondary mt-3';
        backButton.innerHTML = '&larr; Create Another Custom Cake';
        
        const container = document.querySelector('.container h1');
        if (container) {
            container.parentNode.insertBefore(backButton, container.nextSibling);
        }
        
        // Clear the last page
        localStorage.removeItem('lastPage');
    }
    
    // Initialize tooltips and popovers
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
});
