<?php
// =============================================================================
// DATABASE INTEGRATION FOR INDEX PAGE
// =============================================================================
require_once 'database/config.php';
require_once 'database/ApartmentModel.php';
require_once 'database/AmenityModel.php';
require_once 'database/TestimonialModel.php';

// Initialize models
$apartmentModel = new ApartmentModel();
$amenityModel = new AmenityModel();
$testimonialModel = new TestimonialModel();

// Get featured apartments (available apartments with premium features)
$featuredApartments = $apartmentModel->getAllApartments(['status' => 'available']);
$featuredApartments = array_slice($featuredApartments, 0, 6); // Limit to 6

// Get premium amenities
$premiumAmenities = $amenityModel->getPremiumAmenities(6);

// Get featured testimonials
$featuredTestimonials = $testimonialModel->getFeaturedTestimonials(3);

// Handle database connection errors gracefully
$dbError = false;
if (empty($featuredApartments) && empty($premiumAmenities) && empty($featuredTestimonials)) {
    $dbError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Golden Apartment — Comfort & Convenience in Every Detail</title>
    <meta name="description" content="Modern layouts, outstanding amenities, and friendly service. Schedule a tour today at Golden Apartment.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Golden Apartment — Comfort & Convenience in Every Detail">
    <meta property="og:description" content="Modern layouts, outstanding amenities, and friendly service. Schedule a tour today.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com">
    <meta property="og:image" content="images/hero/hero-main.jpg">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Golden Apartment">
    <meta name="twitter:description" content="Modern layouts, outstanding amenities, and friendly service.">
    <meta name="twitter:image" content="images/hero/hero-main.jpg">
    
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
        "@type": "Organization",
        "name": "Golden Apartment",
        "description": "Premium urban apartment living in the heart of the city",
        "url": "https://yourdomain.com",
        "logo": "https://yourdomain.com/images/logo.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Gisozi",
            "addressLocality": "Kigali",
            "addressRegion": "Kigali",
            "addressCountry": "Rwanda"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "0788646692",
            "contactType": "customer service"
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
                        <a href="index.php" class="nav-link active">Home</a>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-background">
            <img src="images/apartments/one.jpg" alt="Modern apartment building exterior with city skyline" class="hero-slide active" loading="lazy">
            <img src="images/apartments/two.jpg" alt="Modern apartment building exterior with city skyline" class="hero-slide" loading="lazy">
            <img src="images/apartments/three.jpg" alt="Modern apartment building exterior with city skyline" class="hero-slide" loading="lazy">
        </div>
        
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Golden Apartment</h1>
                <p class="hero-subtitle">Comfort & Convenience in Every Detail</p>
                <p class="hero-description">Modern layouts, outstanding amenities, and friendly service. Schedule a tour today.</p>
                
                <div class="hero-cta">
                    <a href="contact.php" class="btn btn-primary">Schedule a Tour</a>
                    <a href="apartments.php" class="btn btn-secondary">View Units</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick Search Section -->
    <section class="quick-search">
        <div class="container">
            <div class="search-card">
                <h2 class="search-title">Find Your Perfect Home</h2>
                <form class="search-form" id="quickSearchForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="location" class="form-label">Location</label>
                            <select id="location" name="location" class="form-select">
                                <option value="">Select Location</option>
                                <option value="downtown">Downtown</option>
                                <option value="midtown">Midtown</option>
                                <option value="uptown">Uptown</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="beds" class="form-label">Bedrooms</label>
                            <select id="beds" name="beds" class="form-select">
                                <option value="">Any</option>
                                <option value="1">1 Bedroom</option>
                                <option value="2">2 Bedrooms</option>
                                <option value="3">3+ Bedrooms</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="price" class="form-label">Max Price</label>
                            <select id="price" name="price" class="form-select">
                                <option value="">Any Price</option>
                                <option value="1500">$1,500</option>
                                <option value="2000">$2,000</option>
                                <option value="2500">$2,500</option>
                                <option value="3000">$3,000+</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary search-btn">Search</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Featured Rooms -->
    <section class="featured-rooms">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured Rooms</h2>
                <p class="section-subtitle">Explore our beautiful room types</p>
            </div>
            
            <div class="rooms-grid">
                <?php if (!$dbError && !empty($featuredApartments)): ?>
                    <?php foreach ($featuredApartments as $apartment): ?>
                        <div class="room-card">
                            <div class="room-image">
                                <?php 
                                $imagePath = 'images/apartments/';
                                if (!empty($apartment['image'])) {
                                    $imagePath .= $apartment['image'];
                                } else {
                                    $imagePath .= 'apartment-placeholder.svg';
                                }
                                ?>
                                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($apartment['title']); ?>" loading="lazy">
                                <div class="room-badge"><?php echo htmlspecialchars($apartment['badge'] ?: 'Available'); ?></div>
                            </div>
                            <div class="room-content">
                                <h3 class="room-title"><?php echo htmlspecialchars($apartment['title']); ?></h3>
                                <p class="room-price">$<?php echo number_format($apartment['price']); ?>/month</p>
                                <p class="room-description">
                                    <?php echo $apartment['sqft']; ?> sq ft • 
                                    <?php echo $apartment['beds']; ?> Bedroom<?php echo $apartment['beds'] != 1 ? 's' : ''; ?> • 
                                    <?php echo $apartment['baths']; ?> Bathroom<?php echo $apartment['baths'] != 1 ? 's' : ''; ?>
                                </p>
                                <p class="room-description"><?php echo htmlspecialchars($apartment['description']); ?></p>
                            </div>
                            <div class="booking-button">
                                <a href="book-online.php?apartment=<?php echo urlencode($apartment['apartment_code']); ?>" class="btn btn-primary btn-sm">Book Now</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="room-card">
                        <div class="room-image">
                            <img src="images/apartments/room1.jpg" alt="Studio room with modern design" loading="lazy">
                            <div class="room-badge">Available</div>
                        </div>
                        <div class="room-content">
                            <h3 class="room-title">Studio Room</h3>
                            <p class="room-price">$1,400/month</p>
                            <p class="room-description">450 sq ft • Open Layout • City View</p>
                            <p class="room-description">Perfect for students and young professionals with an open concept design.</p>
                        </div>
                        <div class="booking-button">
                            <a href="book-online.php" class="btn btn-primary btn-sm">Book Now</a>
                        </div>
                    </div>
                    
                    <div class="room-card">
                        <div class="room-image">
                            <img src="images/apartments/room2.jpg" alt="1 Bedroom room layout" loading="lazy">
                            <div class="room-badge">Available</div>
                        </div>
                        <div class="room-content">
                            <h3 class="room-title">1 Bedroom Room</h3>
                            <p class="room-price">$1,800/month</p>
                            <p class="room-description">650 sq ft • Separate Bedroom • Balcony</p>
                            <p class="room-description">Spacious 1-bedroom with separate living area and private balcony.</p>
                        </div>
                        <div class="booking-button">
                            <a href="book-online.php" class="btn btn-primary btn-sm">Book Now</a>
                        </div>
                    </div>
                    
                    <div class="room-card">
                        <div class="room-image">
                            <img src="images/apartments/room3.jpg" alt="2 Bedroom room layout" loading="lazy">
                            <div class="room-badge">Available</div>
                        </div>
                        <div class="room-content">
                            <h3 class="room-title">2 Bedroom Room</h3>
                            <p class="room-price">$2,200/month</p>
                            <p class="room-description">850 sq ft • 2 Bedrooms • 2 Bathrooms</p>
                            <p class="room-description">Perfect for roommates or small families with plenty of space.</p>
                        </div>
                        <div class="booking-button">
                            <a href="book-online.php" class="btn btn-primary btn-sm">Book Now</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="section-cta">
                <a href="rooms.php" class="btn btn-outline">View All Rooms</a>
            </div>
        </div>
    </section>

    <!-- Amenities Preview -->
    <section class="amenities-preview">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Premium Amenities</h2>
                <p class="section-subtitle">Everything you need for modern living</p>
            </div>
            
            <div class="amenities-grid">
                <?php if (!$dbError && !empty($premiumAmenities)): ?>
                    <?php foreach ($premiumAmenities as $amenity): ?>
                        <div class="amenity-card">
                            <div class="amenity-image">
                                <?php 
                                $imagePath = 'images/amenities/';
                                if (!empty($amenity['icon'])) {
                                    $imagePath .= $amenity['icon'];
                                } else {
                                    // Map amenity names to image files
                                    $imageMap = [
                                        'Pool' => 'seven.jpg',
                                        'Fitness Center' => 'four.jpg',
                                        'Parking' => 'five.jpg',
                                        'Security' => 'three.jpg',
                                        'Pet Friendly' => 'one.jpg',
                                        'WiFi' => 'six.jpg'
                                    ];
                                    $imagePath .= $imageMap[$amenity['name']] ?? 'one.jpg';
                                }
                                ?>
                                <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($amenity['name']); ?>" loading="lazy">
                            </div>
                            <div class="amenity-content">
                                <h3 class="amenity-title"><?php echo htmlspecialchars($amenity['name']); ?></h3>
                                <p class="amenity-description"><?php echo htmlspecialchars($amenity['description'] ?: 'Premium amenity for modern living'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/seven.jpg" alt="Resort-style swimming pool with sundeck" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">Resort-Style Pool</h3>
                            <p class="amenity-description">Relax in our heated pool with sundeck</p>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/four.jpg" alt="Modern fitness center with equipment" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">24/7 Fitness Center</h3>
                            <p class="amenity-description">State-of-the-art equipment available anytime</p>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/five.jpg" alt="Secure covered parking area" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">Secure Parking</h3>
                            <p class="amenity-description">Covered parking with electric charging</p>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/three.jpg" alt="Security gate and monitoring system" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">24/7 Security</h3>
                            <p class="amenity-description">Gated community with security monitoring</p>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/one.jpg" alt="Pet-friendly dog park area" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">Pet Friendly</h3>
                            <p class="amenity-description">Dog park and pet washing station</p>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/six.jpg" alt="Modern lounge with high-speed WiFi" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">High-Speed WiFi</h3>
                            <p class="amenity-description">Fiber internet throughout the property</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="section-cta">
                <a href="amenities.php" class="btn btn-outline">View All Amenities</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What Our Residents Say</h2>
                <p class="section-subtitle">Real experiences from our community</p>
            </div>
            
            <div class="testimonials-carousel" id="testimonialsCarousel">
                <?php if (!$dbError && !empty($featuredTestimonials)): ?>
                    <?php foreach ($featuredTestimonials as $index => $testimonial): ?>
                        <div class="testimonial-card <?php echo $index === 0 ? 'active' : ''; ?>">
                            <div class="testimonial-content">
                                <p class="testimonial-text">"<?php echo htmlspecialchars($testimonial['testimonial_text']); ?>"</p>
                                <div class="testimonial-author">
                                    <div class="author-avatar">
                                        <?php 
                                        $avatarMap = [
                                            'Sarah Johnson' => 'avatar-1.svg',
                                            'Michael Chen' => 'avatar-2.svg',
                                            'Emily Rodriguez' => 'avatar-3.svg'
                                        ];
                                        $avatarFile = $avatarMap[$testimonial['resident_name']] ?? 'avatar-1.svg';
                                        ?>
                                        <img src="images/testimonials/<?php echo $avatarFile; ?>" alt="<?php echo htmlspecialchars($testimonial['resident_name']); ?>" loading="lazy">
                                    </div>
                                    <div class="author-info">
                                        <h4 class="author-name"><?php echo htmlspecialchars($testimonial['resident_name']); ?></h4>
                                        <p class="author-location"><?php echo htmlspecialchars($testimonial['apartment_type'] ?: 'Resident'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="testimonial-card active">
                        <div class="testimonial-content">
                            <p class="testimonial-text">"The amenities here are incredible. I love the pool and fitness center. The staff is always helpful and friendly."</p>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <img src="images/testimonials/avatar-1.svg" alt="Sarah Johnson" loading="lazy">
                                </div>
                                <div class="author-info">
                                    <h4 class="author-name">Sarah Johnson</h4>
                                    <p class="author-location">1BR Resident</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p class="testimonial-text">"Perfect location, modern design, and great value. I couldn't be happier with my decision to move here."</p>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <img src="images/testimonials/avatar-2.svg" alt="Michael Chen" loading="lazy">
                                </div>
                                <div class="author-info">
                                    <h4 class="author-name">Michael Chen</h4>
                                    <p class="author-location">2BR Resident</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p class="testimonial-text">"The maintenance team is amazing. Any issues are resolved quickly and professionally. Highly recommend!"</p>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <img src="images/testimonials/avatar-3.svg" alt="Emily Rodriguez" loading="lazy">
                                </div>
                                <div class="author-info">
                                    <h4 class="author-name">Emily Rodriguez</h4>
                                    <p class="author-location">Studio Resident</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="carousel-controls">
                <button class="carousel-btn prev" id="prevTestimonial" aria-label="Previous testimonial">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M15 18l-6-6 6-6"/>
                    </svg>
                </button>
                <button class="carousel-btn next" id="nextTestimonial" aria-label="Next testimonial">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                </button>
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

    <!-- Mobile Booking CTA -->
    <div class="mobile-booking-cta" id="mobileBookingCta">
        <a href="contact.php" class="btn btn-primary btn-full">Book Now</a>
    </div>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
    <script src="js/listings.js"></script>
    <script src="js/testimonials.js"></script>
</body>
</html>
