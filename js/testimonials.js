// =============================================================================
// TESTIMONIALS JAVASCRIPT FILE - TESTIMONIALS CAROUSEL FUNCTIONALITY
// =============================================================================

class TestimonialsCarousel {
    constructor() {
        this.currentIndex = 0;
        this.testimonials = [];
        this.autoPlayInterval = null;
        this.autoPlayDelay = 5000; // 5 seconds
        this.isAutoPlaying = true;
        this.isTransitioning = false;
        
        this.init();
    }

    init() {
        this.setupTestimonials();
        this.setupEventListeners();
        this.startAutoPlay();
        this.updateCarouselControls();
    }

    setupTestimonials() {
        // Find all testimonial cards
        const testimonialCards = document.querySelectorAll('.testimonial-card');
        
        testimonialCards.forEach((card, index) => {
            this.testimonials.push({
                element: card,
                index: index
            });
            
            // Set initial state
            if (index === 0) {
                card.classList.add('active');
            } else {
                card.classList.remove('active');
            }
        });
    }

    setupEventListeners() {
        // Previous button
        const prevBtn = document.getElementById('prevTestimonial');
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                this.previousTestimonial();
                this.resetAutoPlay();
            });
        }

        // Next button
        const nextBtn = document.getElementById('nextTestimonial');
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                this.nextTestimonial();
                this.resetAutoPlay();
            });
        }

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                this.previousTestimonial();
                this.resetAutoPlay();
            } else if (e.key === 'ArrowRight') {
                this.nextTestimonial();
                this.resetAutoPlay();
            }
        });

        // Touch/swipe support for mobile
        this.setupTouchSupport();

        // Pause auto-play on hover
        const carousel = document.querySelector('.testimonials-carousel');
        if (carousel) {
            carousel.addEventListener('mouseenter', () => this.pauseAutoPlay());
            carousel.addEventListener('mouseleave', () => this.resumeAutoPlay());
        }

        // Pause auto-play when carousel is not visible
        this.setupVisibilityObserver();
    }

    setupTouchSupport() {
        const carousel = document.querySelector('.testimonials-carousel');
        if (!carousel) return;

        let startX = 0;
        let startY = 0;
        let endX = 0;
        let endY = 0;
        const minSwipeDistance = 50;

        carousel.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].clientX;
            endY = e.changedTouches[0].clientY;
            
            const deltaX = startX - endX;
            const deltaY = startY - endY;
            
            // Check if it's a horizontal swipe
            if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > minSwipeDistance) {
                if (deltaX > 0) {
                    // Swipe left - next testimonial
                    this.nextTestimonial();
                } else {
                    // Swipe right - previous testimonial
                    this.previousTestimonial();
                }
                this.resetAutoPlay();
            }
        }, { passive: true });
    }

    setupVisibilityObserver() {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.resumeAutoPlay();
                    } else {
                        this.pauseAutoPlay();
                    }
                });
            }, { threshold: 0.1 });

            const carousel = document.querySelector('.testimonials-carousel');
            if (carousel) {
                observer.observe(carousel);
            }
        }
    }

    goToTestimonial(index) {
        if (this.isTransitioning || index === this.currentIndex) return;
        
        this.isTransitioning = true;
        
        // Remove active class from current testimonial
        const currentCard = this.testimonials[this.currentIndex].element;
        currentCard.classList.remove('active');
        
        // Update current index
        this.currentIndex = index;
        
        // Add active class to new testimonial
        const newCard = this.testimonials[this.currentIndex].element;
        newCard.classList.add('active');
        
        // Update carousel controls
        this.updateCarouselControls();
        
        // Reset transition flag after animation
        setTimeout(() => {
            this.isTransitioning = false;
        }, 300);
    }

    nextTestimonial() {
        const nextIndex = (this.currentIndex + 1) % this.testimonials.length;
        this.goToTestimonial(nextIndex);
    }

    previousTestimonial() {
        const prevIndex = this.currentIndex === 0 ? this.testimonials.length - 1 : this.currentIndex - 1;
        this.goToTestimonial(prevIndex);
    }

    startAutoPlay() {
        if (this.autoPlayInterval) {
            clearInterval(this.autoPlayInterval);
        }
        
        this.autoPlayInterval = setInterval(() => {
            if (this.isAutoPlaying && !this.isTransitioning) {
                this.nextTestimonial();
            }
        }, this.autoPlayDelay);
    }

    pauseAutoPlay() {
        this.isAutoPlaying = false;
    }

    resumeAutoPlay() {
        this.isAutoPlaying = true;
    }

    resetAutoPlay() {
        this.pauseAutoPlay();
        setTimeout(() => {
            this.resumeAutoPlay();
        }, 1000);
    }

    updateCarouselControls() {
        // Update previous button state
        const prevBtn = document.getElementById('prevTestimonial');
        if (prevBtn) {
            prevBtn.disabled = this.currentIndex === 0;
            prevBtn.setAttribute('aria-label', `Previous testimonial (${this.currentIndex + 1} of ${this.testimonials.length})`);
        }

        // Update next button state
        const nextBtn = document.getElementById('nextTestimonial');
        if (nextBtn) {
            nextBtn.disabled = this.currentIndex === this.testimonials.length - 1;
            nextBtn.setAttribute('aria-label', `Next testimonial (${this.currentIndex + 2} of ${this.testimonials.length})`);
        }

        // Update ARIA live region for screen readers
        this.updateAriaLive();
    }

    updateAriaLive() {
        const currentTestimonial = this.testimonials[this.currentIndex];
        const testimonialText = currentTestimonial.element.querySelector('.testimonial-text').textContent;
        const authorName = currentTestimonial.element.querySelector('.testimonial-author-name').textContent;
        
        // Create or update ARIA live region
        let ariaLive = document.getElementById('testimonials-aria-live');
        if (!ariaLive) {
            ariaLive = document.createElement('div');
            ariaLive.id = 'testimonials-aria-live';
            ariaLive.setAttribute('aria-live', 'polite');
            ariaLive.setAttribute('aria-atomic', 'true');
            ariaLive.style.position = 'absolute';
            ariaLive.style.left = '-10000px';
            ariaLive.style.width = '1px';
            ariaLive.style.height = '1px';
            ariaLive.style.overflow = 'hidden';
            document.body.appendChild(ariaLive);
        }
        
        ariaLive.textContent = `Testimonial ${this.currentIndex + 1} of ${this.testimonials.length}: ${testimonialText} by ${authorName}`;
    }

    // Public method to go to specific testimonial
    goToTestimonialByIndex(index) {
        if (index >= 0 && index < this.testimonials.length) {
            this.goToTestimonial(index);
        }
    }

    // Public method to set auto-play delay
    setAutoPlayDelay(delay) {
        this.autoPlayDelay = delay;
        if (this.autoPlayInterval) {
            this.startAutoPlay();
        }
    }

    // Public method to pause/resume auto-play
    toggleAutoPlay() {
        if (this.isAutoPlaying) {
            this.pauseAutoPlay();
        } else {
            this.resumeAutoPlay();
        }
    }

    // Public method to destroy carousel
    destroy() {
        if (this.autoPlayInterval) {
            clearInterval(this.autoPlayInterval);
        }
        
        // Remove event listeners
        const prevBtn = document.getElementById('prevTestimonial');
        const nextBtn = document.getElementById('nextTestimonial');
        
        if (prevBtn) {
            prevBtn.replaceWith(prevBtn.cloneNode(true));
        }
        if (nextBtn) {
            nextBtn.replaceWith(nextBtn.cloneNode(true));
        }
        
        // Remove ARIA live region
        const ariaLive = document.getElementById('testimonials-aria-live');
        if (ariaLive) {
            ariaLive.remove();
        }
    }
}

// Initialize testimonials carousel when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Check if testimonials carousel exists on the page
    if (document.getElementById('testimonialsCarousel')) {
        window.testimonialsCarousel = new TestimonialsCarousel();
    }
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = TestimonialsCarousel;
}
