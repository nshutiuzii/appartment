// =============================================================================
// GALLERY JAVASCRIPT FILE - LIGHTBOX GALLERY FUNCTIONALITY
// =============================================================================

class LightboxGallery {
    constructor() {
        this.currentIndex = 0;
        this.images = [];
        this.isOpen = false;
        this.init();
    }

    init() {
        this.setupGallery();
        this.createLightbox();
        this.setupEventListeners();
    }

    setupGallery() {
        // Find all gallery images
        const galleryImages = document.querySelectorAll('.gallery-item img, .apartment-gallery img');
        
        galleryImages.forEach((img, index) => {
            img.addEventListener('click', (e) => {
                e.preventDefault();
                this.openLightbox(index);
            });
            
            // Add loading="lazy" for performance
            img.setAttribute('loading', 'lazy');
            
            // Store image data
            this.images.push({
                src: img.src,
                alt: img.alt,
                title: img.title || img.alt
            });
        });
    }

    createLightbox() {
        // Create lightbox container
        const lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.innerHTML = `
            <div class="lightbox-overlay"></div>
            <div class="lightbox-content">
                <button class="lightbox-close" aria-label="Close lightbox">×</button>
                <button class="lightbox-prev" aria-label="Previous image">‹</button>
                <button class="lightbox-next" aria-label="Next image">›</button>
                <div class="lightbox-image-container">
                    <img class="lightbox-image" src="" alt="">
                </div>
                <div class="lightbox-caption">
                    <span class="lightbox-title"></span>
                    <span class="lightbox-counter"></span>
                </div>
            </div>
        `;
        
        document.body.appendChild(lightbox);
        this.lightbox = lightbox;
        
        // Add CSS for lightbox
        this.addLightboxStyles();
    }

    addLightboxStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .lightbox {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 9999;
                display: none;
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            
            .lightbox.open {
                display: flex;
                opacity: 1;
            }
            
            .lightbox-overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.9);
                cursor: pointer;
            }
            
            .lightbox-content {
                position: relative;
                z-index: 1;
                width: 100%;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-direction: column;
            }
            
            .lightbox-image-container {
                max-width: 90%;
                max-height: 80%;
                margin: 0 auto;
                text-align: center;
            }
            
            .lightbox-image {
                max-width: 100%;
                max-height: 100%;
                object-fit: contain;
                border-radius: 8px;
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            }
            
            .lightbox-close {
                position: absolute;
                top: 20px;
                right: 30px;
                background: none;
                border: none;
                color: white;
                font-size: 2rem;
                cursor: pointer;
                padding: 10px;
                border-radius: 50%;
                transition: background-color 0.2s ease;
                z-index: 2;
            }
            
            .lightbox-close:hover {
                background: rgba(255, 255, 255, 0.1);
            }
            
            .lightbox-prev,
            .lightbox-next {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                background: rgba(255, 255, 255, 0.1);
                border: none;
                color: white;
                font-size: 2rem;
                cursor: pointer;
                padding: 15px 20px;
                border-radius: 50%;
                transition: background-color 0.2s ease;
                z-index: 2;
            }
            
            .lightbox-prev:hover,
            .lightbox-next:hover {
                background: rgba(255, 255, 255, 0.2);
            }
            
            .lightbox-prev {
                left: 30px;
            }
            
            .lightbox-next {
                right: 30px;
            }
            
            .lightbox-caption {
                position: absolute;
                bottom: 30px;
                left: 50%;
                transform: translateX(-50%);
                text-align: center;
                color: white;
                z-index: 2;
            }
            
            .lightbox-title {
                display: block;
                font-size: 1.2rem;
                font-weight: 600;
                margin-bottom: 5px;
            }
            
            .lightbox-counter {
                display: block;
                font-size: 0.9rem;
                opacity: 0.8;
            }
            
            @media (max-width: 768px) {
                .lightbox-prev,
                .lightbox-next {
                    padding: 10px 15px;
                    font-size: 1.5rem;
                }
                
                .lightbox-prev {
                    left: 15px;
                }
                
                .lightbox-next {
                    right: 15px;
                }
                
                .lightbox-close {
                    top: 15px;
                    right: 20px;
                    font-size: 1.5rem;
                }
                
                .lightbox-caption {
                    bottom: 20px;
                }
            }
        `;
        
        document.head.appendChild(style);
    }

    setupEventListeners() {
        // Close lightbox
        this.lightbox.querySelector('.lightbox-close').addEventListener('click', () => {
            this.closeLightbox();
        });
        
        this.lightbox.querySelector('.lightbox-overlay').addEventListener('click', () => {
            this.closeLightbox();
        });
        
        // Navigation
        this.lightbox.querySelector('.lightbox-prev').addEventListener('click', () => {
            this.previousImage();
        });
        
        this.lightbox.querySelector('.lightbox-next').addEventListener('click', () => {
            this.nextImage();
        });
        
        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (!this.isOpen) return;
            
            switch(e.key) {
                case 'Escape':
                    this.closeLightbox();
                    break;
                case 'ArrowLeft':
                    this.previousImage();
                    break;
                case 'ArrowRight':
                    this.nextImage();
                    break;
            }
        });
    }

    openLightbox(index) {
        if (this.images.length === 0) return;
        
        this.currentIndex = index;
        this.isOpen = true;
        
        // Update lightbox content
        this.updateLightboxContent();
        
        // Show lightbox
        this.lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
        
        // Focus management
        this.lightbox.querySelector('.lightbox-close').focus();
    }

    closeLightbox() {
        this.isOpen = false;
        this.lightbox.classList.remove('open');
        document.body.style.overflow = '';
        
        // Return focus to the element that opened the lightbox
        if (this.lastFocusedElement) {
            this.lastFocusedElement.focus();
        }
    }

    updateLightboxContent() {
        const image = this.images[this.currentIndex];
        const lightboxImage = this.lightbox.querySelector('.lightbox-image');
        const lightboxTitle = this.lightbox.querySelector('.lightbox-title');
        const lightboxCounter = this.lightbox.querySelector('.lightbox-counter');
        
        lightboxImage.src = image.src;
        lightboxImage.alt = image.alt;
        lightboxTitle.textContent = image.title;
        lightboxCounter.textContent = `${this.currentIndex + 1} of ${this.images.length}`;
        
        // Update navigation button states
        const prevBtn = this.lightbox.querySelector('.lightbox-prev');
        const nextBtn = this.lightbox.querySelector('.lightbox-next');
        
        prevBtn.style.display = this.currentIndex === 0 ? 'none' : 'block';
        nextBtn.style.display = this.currentIndex === this.images.length - 1 ? 'none' : 'block';
    }

    previousImage() {
        if (this.currentIndex > 0) {
            this.currentIndex--;
            this.updateLightboxContent();
        }
    }

    nextImage() {
        if (this.currentIndex < this.images.length - 1) {
            this.currentIndex++;
            this.updateLightboxContent();
        }
    }

    // Public method to add images dynamically
    addImages(newImages) {
        this.images = [...this.images, ...newImages];
    }

    // Public method to refresh gallery
    refresh() {
        this.images = [];
        this.setupGallery();
    }
}

// Initialize gallery when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.lightboxGallery = new LightboxGallery();
});

// Export for module systems
if (typeof module !== 'undefined' && module.exports) {
    module.exports = LightboxGallery;
}
