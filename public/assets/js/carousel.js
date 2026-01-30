/**
 * Cake Product Image Carousel
 * Implements a simple carousel for product images
 */
const CakeCarousel = {
    /**
     * Initialize all carousels on the page
     */
    init() {
        // Find all carousel containers
        const carousels = document.querySelectorAll('.cake-carousel');
        
        if (carousels.length === 0) return;
        
        // Initialize each carousel
        carousels.forEach(carousel => {
            // Get elements
            const inner = carousel.querySelector('.cake-carousel-inner');
            const items = carousel.querySelectorAll('.cake-carousel-item');
            const prevBtn = carousel.querySelector('.cake-carousel-prev');
            const nextBtn = carousel.querySelector('.cake-carousel-next');
            const indicators = carousel.querySelectorAll('.cake-carousel-indicator');
            
            // Skip if this carousel has only one item
            if (items.length <= 1) return;
            
            // Set up data
            let currentIndex = 0;
            
            // Set up event listeners for navigation
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    currentIndex = (currentIndex - 1 + items.length) % items.length;
                    this.showSlide(items, indicators, currentIndex);
                });
            }
            
            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    currentIndex = (currentIndex + 1) % items.length;
                    this.showSlide(items, indicators, currentIndex);
                });
            }
            
            // Set up event listeners for indicators
            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    currentIndex = index;
                    this.showSlide(items, indicators, currentIndex);
                });
            });
            
            // Set up touch/swipe events for mobile
            let touchStartX = 0;
            let touchEndX = 0;
            
            carousel.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            
            carousel.addEventListener('touchend', (e) => {
                touchEndX = e.changedTouches[0].screenX;
                const diff = touchStartX - touchEndX;
                
                // Detect direction and change slide accordingly
                if (Math.abs(diff) > 30) { // Minimum swipe distance
                    if (diff > 0) {
                        // Swipe left, go to next
                        currentIndex = (currentIndex + 1) % items.length;
                    } else {
                        // Swipe right, go to previous
                        currentIndex = (currentIndex - 1 + items.length) % items.length;
                    }
                    this.showSlide(items, indicators, currentIndex);
                }
            }, { passive: true });
            
            // Set up auto rotation if desired (commented out by default)
            /*
            setInterval(() => {
                currentIndex = (currentIndex + 1) % items.length;
                this.showSlide(items, indicators, currentIndex);
            }, 5000); // Change slide every 5 seconds
            */
        });
    },
    
    /**
     * Show a specific slide
     */
    showSlide(items, indicators, index) {
        // Update items
        items.forEach((item, i) => {
            if (i === index) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
        
        // Update indicators
        if (indicators.length > 0) {
            indicators.forEach((indicator, i) => {
                if (i === index) {
                    indicator.classList.add('active');
                } else {
                    indicator.classList.remove('active');
                }
            });
        }
    }
};

// Initialize carousels when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    CakeCarousel.init();
});
