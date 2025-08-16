<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern 1BR Apartment - Golden Apartment</title>
    <meta name="description" content="Spacious 1-bedroom apartment with city views, modern amenities, and flexible lease terms. Schedule a tour today.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Modern 1BR Apartment - Golden Apartment">
    <meta property="og:description" content="Spacious 1-bedroom apartment with city views and modern amenities.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com/apartment-detail">
    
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
        "@type": "Product",
        "name": "Modern 1BR Apartment",
        "description": "Spacious 1-bedroom apartment with city views, modern amenities, and flexible lease terms",
        "image": [
            "https://yourdomain.com/images/apartments/apt-001-1.jpg",
            "https://yourdomain.com/images/apartments/apt-001-2.jpg"
        ],
        "offers": {
            "@type": "Offer",
            "price": "1800",
            "priceCurrency": "USD",
            "availability": "https://schema.org/InStock",
            "url": "https://yourdomain.com/apartment-detail"
        },
        "brand": {
            "@type": "Brand",
            "name": "Golden Apartment"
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
                        <a href="contact.php" class="nav-link">Contact</a>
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

    <!-- Hero Gallery -->
    <section class="apartment-hero">
        <div class="gallery-container" id="apartmentGallery">
            <div class="gallery-main">
                <img src="images/apartments/apt-001-1.jpg" alt="Modern 1BR apartment living room with city views" class="gallery-main-image" id="mainImage">
                <div class="gallery-overlay">
                    <div class="gallery-controls">
                        <button class="gallery-btn prev" id="prevImage" aria-label="Previous image">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button class="gallery-btn next" id="nextImage" aria-label="Next image">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                    <div class="gallery-counter">
                        <span id="currentImage">1</span> of <span id="totalImages">6</span>
                    </div>
                </div>
            </div>
            
            <div class="gallery-thumbnails" id="galleryThumbnails">
                <!-- Thumbnails will be populated by JavaScript -->
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="apartment-main">
        <div class="container">
            <div class="apartment-layout">
                <!-- Left Column - Apartment Details -->
                <div class="apartment-content">
                    <!-- Apartment Header -->
                    <div class="apartment-header">
                        <div class="apartment-title-section">
                            <h1 class="apartment-title">Modern 1BR Apartment</h1>
                            <p class="apartment-subtitle">Spacious 1-bedroom with city views</p>
                            <div class="apartment-location">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span>Downtown - Floor 8</span>
                            </div>
                        </div>
                        
                        <div class="apartment-badges">
                            <span class="badge badge-new">New</span>
                            <span class="badge badge-available">Available Now</span>
                        </div>
                    </div>
                    
                    <!-- Key Features -->
                    <div class="apartment-features">
                        <div class="feature-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                                <path d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"/>
                            </svg>
                            <span>1 Bedroom</span>
                        </div>
                        
                        <div class="feature-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <path d="M8 2v4"/>
                                <path d="M16 2v4"/>
                                <path d="M3 10h18"/>
                            </svg>
                            <span>1 Bathroom</span>
                        </div>
                        
                        <div class="feature-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <path d="M3 9h18"/>
                                <path d="M9 21V9"/>
                            </svg>
                            <span>750 sq ft</span>
                        </div>
                        
                        <div class="feature-item">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <span>City View</span>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div class="apartment-description">
                        <h2>About This Apartment</h2>
                        <p>This beautifully appointed 1-bedroom apartment offers the perfect blend of comfort and style. Located on the 8th floor, you'll enjoy stunning city views from your private balcony. The open-concept living area features modern finishes, large windows for natural light, and a fully equipped kitchen with stainless steel appliances.</p>
                        
                        <p>The bedroom is spacious with a large closet and plenty of room for a king-size bed. The bathroom features a modern vanity and shower/tub combination. Additional features include in-unit laundry, hardwood floors throughout, and individual climate control.</p>
                    </div>
                    
                    <!-- Floor Plans -->
                    <div class="floor-plans-section">
                        <h2>Floor Plans</h2>
                        <div class="floor-plan-cards">
                            <div class="floor-plan-card">
                                <div class="floor-plan-image">
                                    <img src="images/floor-plans/1br-layout.jpg" alt="1 Bedroom floor plan layout" loading="lazy">
                                </div>
                                <div class="floor-plan-details">
                                    <h3>1 Bedroom Layout</h3>
                                    <ul class="floor-plan-specs">
                                        <li><strong>Bedrooms:</strong> 1</li>
                                        <li><strong>Bathrooms:</strong> 1</li>
                                        <li><strong>Square Feet:</strong> 750</li>
                                        <li><strong>Balcony:</strong> Yes</li>
                                    </ul>
                                    <a href="images/floor-plans/1br-layout.pdf" class="btn btn-outline" download>
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="7,10 12,15 17,10"/>
                                            <line x1="12" y1="15" x2="12" y2="3"/>
                                        </svg>
                                        Download PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Amenities -->
                    <div class="apartment-amenities">
                        <h2>Apartment Amenities</h2>
                        <div class="amenities-grid">
                            <div class="amenity-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                                    <path d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"/>
                                </svg>
                                <span>In-Unit Laundry</span>
                            </div>
                            
                            <div class="amenity-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                    <path d="M3 9h18"/>
                                    <path d="M9 21V9"/>
                                </svg>
                                <span>Hardwood Floors</span>
                            </div>
                            
                            <div class="amenity-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span>Private Balcony</span>
                            </div>
                            
                            <div class="amenity-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                                </svg>
                                <span>Pet Friendly</span>
                            </div>
                            
                            <div class="amenity-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span>Stainless Appliances</span>
                            </div>
                            
                            <div class="amenity-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span>Individual Climate Control</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Location & Map -->
                    <div class="location-section">
                        <h2>Location & Nearby</h2>
                        <div class="map-container">
                            <div class="map-placeholder" id="mapPlaceholder">
                                <div class="map-content">
                                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                        <circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    <h3>Interactive Map</h3>
                                    <p>Google Maps integration would go here</p>
                                    <p class="map-address">123 Urban Street, City, State 12345</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="nearby-points">
                            <h3>Nearby Points of Interest</h3>
                            <div class="points-grid">
                                <div class="point-item">
                                    <div class="point-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div class="point-details">
                                        <h4>Downtown Shopping</h4>
                                        <p>0.2 miles away</p>
                                    </div>
                                </div>
                                
                                <div class="point-item">
                                    <div class="point-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div class="point-details">
                                        <h4>Public Transit</h4>
                                        <p>0.1 miles away</p>
                                    </div>
                                </div>
                                
                                <div class="point-item">
                                    <div class="point-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div class="point-details">
                                        <h4>Restaurants</h4>
                                        <p>0.3 miles away</p>
                                    </div>
                                </div>
                                
                                <div class="point-item">
                                    <div class="point-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div class="point-details">
                                        <h4>Parks & Recreation</h4>
                                        <p>0.5 miles away</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Pricing & Contact -->
                <div class="apartment-sidebar">
                    <!-- Pricing Card -->
                    <div class="pricing-card">
                        <div class="price-section">
                            <div class="price-main">
                                <span class="price-amount">$1,800</span>
                                <span class="price-period">/month</span>
                            </div>
                            <div class="price-details">
                                <p class="price-note">Rent includes water and trash</p>
                                <p class="price-utilities">Electricity: $50-80/month</p>
                            </div>
                        </div>
                        
                        <div class="availability-section">
                            <h3>Availability</h3>
                            <div class="availability-info">
                                <div class="availability-item">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M8 2v4"/>
                                        <path d="M16 2v4"/>
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <path d="M3 10h18"/>
                                    </svg>
                                    <span>Available: December 1, 2024</span>
                                </div>
                                <div class="availability-item">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                    <span>Lease Terms: 6-12 months</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="contact.php" class="btn btn-primary btn-full">Schedule a Tour</a>
                            <div class="cta-actions">
                                <a href="tel:0788646692" class="btn btn-outline btn-full">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                    </svg>
                                    Call Now
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Form -->
                    <div class="contact-form-card">
                        <h3>Interested in this apartment?</h3>
                        <p>Send us a message and we'll get back to you within 24 hours.</p>
                        
                        <form class="contact-form" id="apartmentContactForm">
                            <div class="form-group">
                                <label for="contactName" class="form-label">Full Name</label>
                                <input type="text" id="contactName" name="name" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="contactEmail" class="form-label">Email</label>
                                <input type="email" id="contactEmail" name="email" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="contactPhone" class="form-label">Phone</label>
                                <input type="tel" id="contactPhone" name="phone" class="form-input" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="contactMessage" class="form-label">Message</label>
                                <textarea id="contactMessage" name="message" class="form-textarea" rows="4" placeholder="Tell us about your interest in this apartment..."></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="newsletter" class="form-checkbox">
                                    <span class="checkmark"></span>
                                    Subscribe to our newsletter for updates
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-full">Send Message</button>
                        </form>
                    </div>
                    
                    <!-- Similar Apartments -->
                    <div class="similar-apartments">
                        <h3>Similar Apartments</h3>
                        <div class="similar-list" id="similarApartments">
                            <!-- Similar apartments will be loaded from JSON -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
                        <li><a href="privacy-policy.php">Privacy Policy</a></li>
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

    <!-- Mobile Booking CTA -->
    <div class="mobile-booking-cta" id="mobileBookingCta">
        <a href="contact.php" class="btn btn-primary btn-full">Book Now</a>
    </div>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
    <script src="js/listings.js"></script>
    <script src="js/gallery.js"></script>
</body>
</html>
