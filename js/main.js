// =============================================================================
// MAIN JAVASCRIPT FILE - GOLDEN APARTMENT WEBSITE
// =============================================================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // =============================================================================
    // GLOBAL VARIABLES
    // =============================================================================
    
    const navbar = document.querySelector('.navbar');
    const navbarToggle = document.querySelector('.navbar-toggle');
    const navbarMenu = document.querySelector('.navbar-menu');
    const navLinks = document.querySelectorAll('.nav-link');
    const currentPath = window.location.pathname;

    // =============================================================================
    // NAVBAR SCROLL EFFECTS
    // =============================================================================

    function handleNavbarScroll() {
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    // Throttle scroll events for performance
    let ticking = false;
    function requestTick() {
        if (!ticking) {
            requestAnimationFrame(handleNavbarScroll);
            ticking = true;
        }
    }

    window.addEventListener('scroll', function() {
        ticking = false;
        requestTick();
    });

    // Initial check
    handleNavbarScroll();

    // =============================================================================
    // HERO IMAGE SLIDESHOW
    // =============================================================================

    function initHeroSlideshow() {
        const heroSlides = document.querySelectorAll('.hero-slide');
        let currentSlide = 0;
        
        if (heroSlides.length === 0) return;
        
        function nextSlide() {
            // Remove active class from current slide
            heroSlides[currentSlide].classList.remove('active');
            
            // Move to next slide
            currentSlide = (currentSlide + 1) % heroSlides.length;
            
            // Add active class to new slide
            heroSlides[currentSlide].classList.add('active');
        }
        
        // Start slideshow - change image every 4 seconds
        setInterval(nextSlide, 4000);
    }

    // =============================================================================
    // MOBILE MENU FUNCTIONALITY
    // =============================================================================

    function toggleMobileMenu() {
        const isOpen = navbarMenu.classList.contains('open');
        
        if (isOpen) {
            navbarMenu.classList.remove('open');
            navbarToggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        } else {
            navbarMenu.classList.add('open');
            navbarToggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }
    }

    if (navbarToggle) {
        navbarToggle.addEventListener('click', toggleMobileMenu);
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!navbarToggle.contains(event.target) && !navbarMenu.contains(event.target)) {
                navbarMenu.classList.remove('open');
                navbarToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }
        });
    }

    // =============================================================================
    // NAVIGATION ACTIVE STATE
    // =============================================================================

    function setActiveNavLink() {
        navLinks.forEach(link => {
            link.classList.remove('active');
            
            // Check if current page matches nav link
            if (link.getAttribute('href') === currentPath || 
                (currentPath === '/' && link.getAttribute('href') === 'index.php') ||
                (currentPath.includes(link.getAttribute('href').replace('.php', '')) && link.getAttribute('href') !== 'index.php')) {
                link.classList.add('active');
            }
        });
    }

    setActiveNavLink();

    // =============================================================================
    // SMOOTH SCROLLING FOR ANCHOR LINKS
    // =============================================================================

    function initSmoothScrolling() {
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        
        anchorLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    const navbarHeight = navbar.offsetHeight;
                    const targetPosition = targetElement.offsetTop - navbarHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    if (navbarMenu && navbarMenu.classList.contains('open')) {
                        toggleMobileMenu();
                    }
                }
            });
        });
    }

    initSmoothScrolling();

    // =============================================================================
    // ACCESSIBILITY FEATURES
    // =============================================================================

    function initAccessibility() {
        // Add ARIA labels to mobile menu toggle
        if (navbarToggle) {
            navbarToggle.setAttribute('aria-label', 'Toggle navigation menu');
            navbarToggle.setAttribute('aria-expanded', 'false');
            navbarToggle.setAttribute('aria-controls', 'navbar-menu');
        }

        // Add ARIA label to mobile menu
        if (navbarMenu) {
            navbarMenu.setAttribute('aria-label', 'Mobile navigation menu');
            navbarMenu.id = 'navbar-menu';
        }

        // Keyboard navigation for mobile menu
        if (navbarMenu) {
            const firstLink = navbarMenu.querySelector('.nav-link');
            const lastLink = navbarMenu.querySelector('.nav-link:last-child');
            
            if (firstLink && lastLink) {
                navbarMenu.addEventListener('keydown', function(e) {
                    if (e.key === 'Tab') {
                        if (e.shiftKey && document.activeElement === firstLink) {
                            e.preventDefault();
                            lastLink.focus();
                        } else if (!e.shiftKey && document.activeElement === lastLink) {
                            e.preventDefault();
                            firstLink.focus();
                        }
                    }
                });
            }
        }

        // Skip to main content link
        const skipLink = document.querySelector('.skip-link');
        if (skipLink) {
            skipLink.addEventListener('click', function(e) {
                e.preventDefault();
                const mainContent = document.querySelector('main') || document.querySelector('.hero');
                if (mainContent) {
                    mainContent.focus();
                    mainContent.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
    }

    initAccessibility();

    // =============================================================================
    // ANIMATION TOGGLE FOR ACCESSIBILITY
    // =============================================================================

    function initAnimationToggle() {
        const animationToggle = document.querySelector('.animation-toggle');
        
        if (animationToggle) {
            animationToggle.addEventListener('change', function() {
                if (this.checked) {
                    document.body.classList.remove('no-animations');
                    localStorage.setItem('animationsEnabled', 'true');
                } else {
                    document.body.classList.add('no-animations');
                    localStorage.setItem('animationsEnabled', 'false');
                }
            });
            
            // Check saved preference
            const animationsEnabled = localStorage.getItem('animationsEnabled');
            if (animationsEnabled === 'false') {
                document.body.classList.add('no-animations');
                animationToggle.checked = false;
            }
        }
    }

    initAnimationToggle();

    // =============================================================================
    // INTERSECTION OBSERVER FOR ANIMATIONS
    // =============================================================================

    function initIntersectionObserver() {
        // Check if animations are disabled
        if (document.body.classList.contains('no-animations')) {
            return;
        }

        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements with animation classes
        const animatedElements = document.querySelectorAll('.fade-in, .fade-in-up, .slide-in-left, .slide-in-right');
        animatedElements.forEach(el => {
            observer.observe(el);
        });
    }

    initIntersectionObserver();

    // =============================================================================
    // FORM VALIDATION HELPERS
    // =============================================================================

    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function validatePhone(phone) {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
    }

    // =============================================================================
    // UTILITY FUNCTIONS
    // =============================================================================

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    function throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    // =============================================================================
    // PERFORMANCE OPTIMIZATIONS
    // =============================================================================

    // Lazy load images
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            const lazyImages = document.querySelectorAll('img[data-src]');
            lazyImages.forEach(img => imageObserver.observe(img));
        }
    }

    initLazyLoading();
    initHeroSlideshow();

    // =============================================================================
    // ERROR HANDLING
    // =============================================================================

    window.addEventListener('error', function(e) {
        console.error('JavaScript error:', e.error);
        // You can add error reporting here
    });

    // =============================================================================
    // ANALYTICS READY (placeholder)
    // =============================================================================

    function initAnalytics() {
        // Google Analytics or other analytics code can go here
        if (typeof gtag !== 'undefined') {
            // Track page views
            gtag('config', 'GA_MEASUREMENT_ID', {
                page_title: document.title,
                page_location: window.location.href
            });
        }
    }

    // Uncomment when analytics is ready
    // initAnalytics();

    // =============================================================================
    // EXPORT FUNCTIONS FOR GLOBAL USE
    // =============================================================================

    window.ApartmentWebsite = {
        toggleMobileMenu,
        setActiveNavLink,
        validateEmail,
        validatePhone,
        debounce,
        throttle
    };

    console.log('Golden Apartment website initialized successfully!');
});
