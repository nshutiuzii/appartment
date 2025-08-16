<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & Booking - Golden Apartment</title>
    <meta name="description" content="Get in touch with us to schedule a tour, ask questions, or book your new apartment. We're here to help you find your perfect home.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Contact & Booking - Golden Apartment">
    <meta property="og:description" content="Get in touch with us to schedule a tour, ask questions, or book your new apartment.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com/contact.php">
    <meta property="og:image" content="images/contact/contact-hero.jpg">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Contact & Booking - Golden Apartment">
    <meta name="twitter:description" content="Get in touch with us to schedule a tour or book your new apartment.">
    <meta name="twitter:image" content="images/contact/contact-hero.jpg">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="css/main.css">
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ContactPage",
        "name": "Contact Us - Golden Apartment",
        "description": "Get in touch with Golden Apartment for inquiries, tours, and support",
        "url": "https://yourdomain.com/contact",
        "mainEntity": {
            "@type": "Organization",
            "name": "Golden Apartment",
            "telephone": "0788646692",
            "email": "info@goldenappartment.com",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Gisozi",
                "addressLocality": "Kigali",
                "addressRegion": "Kigali",
                "addressCountry": "Rwanda"
            }
        }
    }
    </script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="index.php" class="logo">
                    <span class="logo-text">Golden</span>
                    <span class="logo-subtitle">Apartment</span>
                </a>
            </div>
            
            <div class="navbar-menu" id="navbarMenu">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="rooms.php" class="nav-link">Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a href="amenities.php" class="nav-link">Amenities</a>
                    </li>
                    <li class="nav-item">
                        <a href="gallery.php" class="nav-link">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a href="about.php" class="nav-link">About</a>
                    </li>
                    <li class="nav-item">
                        <a href="pricing.php" class="nav-link">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link active">Contact</a>
                    </li>
                </ul>
            </div>
            
            <div class="navbar-cta">
                <a href="book-online.php" class="btn btn-primary">Book Online</a>
            </div>
            
            <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle navigation menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title">Get In Touch</h1>
                <p class="page-subtitle">Ready to find your perfect home? We're here to help every step of the way.</p>
                <nav class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Contact</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Contact Methods -->
    <section class="section">
        <div class="container">
            <div class="contact-methods">
                <div class="contact-method">
                    <div class="contact-icon">📞</div>
                    <h3>Call Us</h3>
                    <p>Speak directly with our leasing team</p>
                    <a href="tel:0788646692" class="contact-link">0788646692</a>
                    <p class="contact-hours">Mon-Fri: 9AM-6PM<br>Sat: 10AM-4PM</p>
                </div>
                
                <div class="contact-method">
                    <div class="contact-icon">📧</div>
                    <h3>Email Us</h3>
                    <p>Send us a message anytime</p>
                    <a href="mailto:info@goldenappartment.com" class="contact-link">info@goldenappartment.com</a>
                    <p class="contact-hours">Response within 24 hours</p>
                </div>
                
                <div class="contact-method">
                    <div class="contact-icon">📍</div>
                    <h3>Visit Us</h3>
                    <p>Stop by our leasing office</p>
                    <address class="contact-address">
                        Gisozi, Kigali, Rwanda
                    </address>
                    <p class="contact-hours">Same hours as phone</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="section section-light">
        <div class="container">
            <div class="contact-form-container">
                <div class="contact-form-info">
                    <h2>Send Us a Message</h2>
                    <p>Have questions about our apartments? Want to schedule a tour? Fill out the form and we'll get back to you quickly.</p>
                    
                    <div class="form-features">
                        <div class="form-feature">
                            <span class="feature-icon">✅</span>
                            <span>Quick response time</span>
                        </div>
                        <div class="form-feature">
                            <span class="feature-icon">🔒</span>
                            <span>Secure & private</span>
                        </div>
                        <div class="form-feature">
                            <span class="feature-icon">📱</span>
                            <span>Mobile friendly</span>
                        </div>
                    </div>
                </div>
                
                <form class="contact-form" id="contactForm" action="/api/contact" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName" class="form-label">First Name *</label>
                            <input type="text" id="firstName" name="firstName" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="lastName" class="form-label">Last Name *</label>
                            <input type="text" id="lastName" name="lastName" class="form-input" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" id="phone" name="phone" class="form-input">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject" class="form-label">Subject *</label>
                        <select id="subject" name="subject" class="form-input" required>
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="tour">Schedule a Tour</option>
                            <option value="availability">Check Availability</option>
                            <option value="pricing">Pricing Information</option>
                            <option value="application">Rental Application</option>
                            <option value="maintenance">Maintenance Request</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="message" class="form-label">Message *</label>
                        <textarea id="message" name="message" class="form-input" rows="5" required placeholder="Tell us how we can help you..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-checkbox">
                            <input type="checkbox" name="newsletter" id="newsletter">
                            <span class="checkmark"></span>
                            Subscribe to our newsletter for updates and special offers
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-checkbox">
                            <input type="checkbox" name="agreement" id="agreement" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="privacy.php">Privacy Policy</a> and <a href="terms.php">Terms of Service</a> *
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Tour Booking Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Schedule a Tour</h2>
                <p class="section-subtitle">See our apartments in person and experience the Premium Urban difference</p>
            </div>
            
            <div class="tour-options">
                <div class="tour-option">
                    <div class="tour-icon">🏠</div>
                    <h4>In-Person Tour</h4>
                    <p>Visit our property and see available units firsthand</p>
                    <ul>
                        <li>See actual units</li>
                        <li>Meet our team</li>
                        <li>Ask questions</li>
                        <li>Get immediate answers</li>
                    </ul>
                    <a href="#contactForm" class="btn btn-outline">Book In-Person Tour</a>
                </div>
                
                <div class="tour-option">
                    <div class="tour-icon">📱</div>
                    <h4>Virtual Tour</h4>
                    <p>Take a virtual walkthrough from the comfort of your home</p>
                    <ul>
                        <li>HD video tours</li>
                        <li>Live Q&A session</li>
                        <li>Flexible scheduling</li>
                        <li>No travel required</li>
                    </ul>
                    <a href="#contactForm" class="btn btn-outline">Book Virtual Tour</a>
                </div>
                
                <div class="tour-option">
                    <div class="tour-icon">🎥</div>
                    <h4>Self-Guided Tour</h4>
                    <p>Explore our property at your own pace</p>
                    <ul>
                        <li>Available 24/7</li>
                        <li>Access code provided</li>
                        <li>Take your time</li>
                        <li>Bring family/friends</li>
                    </ul>
                    <a href="#contactForm" class="btn btn-outline">Request Access Code</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="section section-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Find Us</h2>
                <p class="section-subtitle">Conveniently located in the heart of the city</p>
            </div>
            
            <div class="map-container">
                <div class="map-placeholder">
                    <div class="map-content">
                        <h4>📍 Golden Apartment</h4>
                        <p>Gisozi, Kigali, Rwanda</p>
                        <div class="map-actions">
                            <a href="https://maps.google.com/?q=Gisozi+Kigali+Rwanda" target="_blank" class="btn btn-outline">Open in Google Maps</a>
                            <a href="tel:0788646692" class="btn btn-primary">Call for Directions</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Quick answers to common questions</p>
            </div>
            
            <div class="faq-grid">
                <div class="faq-item">
                    <h4>What are your office hours?</h4>
                    <p>Our leasing office is open Monday-Friday 9AM-6PM and Saturday 10AM-4PM. We're closed on Sundays and major holidays.</p>
                </div>
                
                <div class="faq-item">
                    <h4>How quickly do you respond to inquiries?</h4>
                    <p>We typically respond to all inquiries within 24 hours, often much sooner. For urgent matters, please call us directly.</p>
                </div>
                
                <div class="faq-item">
                    <h4>Do you offer virtual tours?</h4>
                    <p>Yes! We offer virtual tours via video call, as well as self-guided tours with access codes for your convenience.</p>
                </div>
                
                <div class="faq-item">
                    <h4>What documents do I need to apply?</h4>
                    <p>You'll need photo ID, proof of income, rental history, and references. We'll provide a complete checklist during your tour.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-brand">
                        <h3 class="footer-logo">Golden Apartment</h3>
                        <p class="footer-description">Modern living in the heart of the city</p>
                    </div>
                    
                    <div class="footer-contact">
                        <div class="contact-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                            </svg>
                            <a href="tel:0788646692">0788646692</a>
                        </div>
                        
                        <div class="contact-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                            <a href="mailto:info@goldenappartment.com">info@goldenappartment.com</a>
                        </div>
                        
                        <div class="contact-item">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span>Kigali, Gisozi, Rwanda</span>
                        </div>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="apartments.php">Available Units</a></li>
                        <li><a href="floor-plans.php">Floor Plans</a></li>
                        <li><a href="amenities.php">Amenities</a></li>
                        <li><a href="pricing.php">Pricing</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-title">Legal</h4>
                    <ul class="footer-links">
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="terms.php">Terms of Service</a></li>
                        <li><a href="accessibility.php">Accessibility</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4 class="footer-title">Newsletter</h4>
                    <p class="newsletter-description">Stay updated with new listings and special offers</p>
                    <form class="newsletter-form" id="newsletterForm">
                        <div class="form-group">
                            <input type="email" id="newsletterEmail" name="email" placeholder="Enter your email" class="form-input" required>
                            <button type="submit" class="btn btn-primary">Subscribe</button>
                        </div>
                    </form>
                    
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.012-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.058 1.644-.07 4.85-.07zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.2-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4z"/>
                            </svg>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p class="copyright">&copy; 2025 Golden Apartment. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="sitemap.xml">Sitemap</a>
                    <a href="accessibility.php">Accessibility</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
</body>
</html>
