<?php
// =============================================================================
// DATABASE INTEGRATION FOR AMENITIES PAGE
// =============================================================================
require_once 'database/config.php';
require_once 'database/AmenityModel.php';

// Initialize models
$amenityModel = new AmenityModel();

// Get all amenities by category
$buildingAmenities = $amenityModel->getAmenitiesByCategory('building');
$apartmentAmenities = $amenityModel->getAmenitiesByCategory('apartment');
$outdoorAmenities = $amenityModel->getAmenitiesByCategory('outdoor');

// Get featured amenity for hero section (first building amenity)
$featuredAmenity = !empty($buildingAmenities) ? $buildingAmenities[0] : null;

// Handle database connection errors gracefully
$dbError = false;
if (empty($buildingAmenities) && empty($apartmentAmenities) && empty($outdoorAmenities)) {
    $dbError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amenities - Golden Apartment</title>
    <meta name="description" content="Discover our premium amenities including resort-style pool, 24/7 fitness center, secure parking, and more. Experience luxury living at its finest.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Amenities - Golden Apartment">
    <meta property="og:description" content="Discover our premium amenities including resort-style pool, fitness center, and more.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com/amenities">
    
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
        "@type": "LocalBusiness",
        "name": "Golden Apartment",
        "description": "Golden apartment with luxury amenities",
        "url": "https://yourdomain.com/amenities",
        "amenityFeature": [
            {
                "@type": "LocationFeatureSpecification",
                "name": "Resort-Style Pool",
                "value": true
            },
            {
                "@type": "LocationFeatureSpecification",
                "name": "24/7 Fitness Center",
                "value": true
            }
        ]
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
                        <a href="amenities.php" class="nav-link active">Amenities</a>
                    </li>
                    <li class="nav-item">
                        <a href="gallery.php" class="nav-link">Gallery</a></li>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title">Premium Amenities</h1>
                <p class="page-subtitle">Everything you need for modern, luxurious living in the heart of the city</p>
                <nav class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Amenities</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Hero Amenities -->
    <section class="hero-amenities">
        <div class="container">
            <div class="hero-amenities-grid">
                <?php if (!$dbError && $featuredAmenity): ?>
                    <div class="hero-amenity-card featured">
                        <div class="amenity-image">
                            <?php 
                            $imagePath = 'images/amenities/';
                            // Map amenity names to image files
                            $imageMap = [
                                'Pool' => 'seven.jpg',
                                'Fitness Center' => 'two.jpg',
                                'Parking' => 'three.jpg',
                                'Security' => 'four.jpg',
                                'Pet Friendly' => 'five.jpg',
                                'WiFi' => 'six.jpg'
                            ];
                            $imageFile = $imageMap[$featuredAmenity['name']] ?? 'one.jpg';
                            ?>
                            <img src="<?php echo $imagePath . $imageFile; ?>" alt="<?php echo htmlspecialchars($featuredAmenity['name']); ?> with city views" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <div class="amenity-icon">
                                <?php 
                                $iconPath = 'images/amenities/';
                                if (!empty($featuredAmenity['icon'])) {
                                    $iconPath .= $featuredAmenity['icon'];
                                } else {
                                    // Map amenity names to icon files
                                    $iconMap = [
                                        'Pool' => 'pool.svg',
                                        'Fitness Center' => 'fitness.svg',
                                        'Parking' => 'parking.svg',
                                        'Security' => 'security.svg',
                                        'Pet Friendly' => 'dog.svg',
                                        'WiFi' => 'wifi.svg'
                                    ];
                                    $iconFile = $iconMap[$featuredAmenity['name']] ?? 'wifi.svg';
                                    $iconPath .= $iconFile;
                                }
                                ?>
                                <img src="<?php echo $iconPath; ?>" alt="<?php echo htmlspecialchars($featuredAmenity['name']); ?> icon" loading="lazy">
                            </div>
                            <h2 class="amenity-title"><?php echo htmlspecialchars($featuredAmenity['name']); ?></h2>
                            <p class="amenity-description">
                                <?php echo htmlspecialchars($featuredAmenity['description'] ?: 'Premium amenity designed to enhance your lifestyle with stunning city views and year-round enjoyment.'); ?>
                            </p>
                            <ul class="amenity-features">
                                <?php 
                                // Generate feature list based on amenity type
                                $features = [];
                                switch ($featuredAmenity['name']) {
                                    case 'Pool':
                                        $features = ['Heated outdoor pool', 'Spacious sundeck with lounge chairs', 'City skyline views', 'Poolside cabanas', 'Year-round availability'];
                                        break;
                                    case 'Fitness Center':
                                        $features = ['Cardio machines (treadmills, ellipticals, bikes)', 'Free weights and resistance machines', 'Dedicated yoga and stretching area', 'Personal training available', '24/7 access with key fob'];
                                        break;
                                    case 'Parking':
                                        $features = ['Covered parking spaces', 'Electric vehicle charging stations', 'Secure access with key fob', 'Additional storage lockers', 'Guest parking available'];
                                        break;
                                    case 'Security':
                                        $features = ['Gated community entrance', '24/7 security monitoring', 'Controlled access with key fob', 'On-site staff during business hours', 'Video surveillance system'];
                                        break;
                                    case 'Pet Friendly':
                                        $features = ['On-site dog park', 'Pet washing station', 'Pet waste stations', 'Pet-friendly policies', 'Nearby pet services'];
                                        break;
                                    case 'WiFi':
                                        $features = ['Fiber internet throughout', 'Dedicated business center', 'Conference room available', 'Printing and scanning services', 'High-speed connectivity'];
                                        break;
                                    default:
                                        $features = ['Premium feature', 'Professional service', '24/7 availability', 'Modern technology', 'Luxury experience'];
                                }
                                foreach ($features as $feature): ?>
                                    <li><?php echo htmlspecialchars($feature); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="hero-amenity-card featured">
                        <div class="amenity-image">
                            <img src="images/amenities/seven.jpg" alt="Resort-style swimming pool with sundeck and city views" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <div class="amenity-icon">
                                <img src="images/amenities/pool.svg" alt="Swimming pool icon" loading="lazy">
                            </div>
                            <h2 class="amenity-title">Resort-Style Pool</h2>
                            <p class="amenity-description">
                                Relax and unwind in our heated outdoor pool with sundeck, lounge chairs, and stunning city skyline views. Perfect for year-round enjoyment.
                            </p>
                            <ul class="amenity-features">
                                <li>Heated outdoor pool</li>
                                <li>Spacious sundeck with lounge chairs</li>
                                <li>City skyline views</li>
                                <li>Poolside cabanas</li>
                                <li>Year-round availability</li>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Main Amenities Grid -->
    <section class="main-amenities">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Building Amenities</h2>
                <p class="section-subtitle">Premium features designed to enhance your lifestyle</p>
            </div>
            
            <div class="amenities-grid">
                <?php if (!$dbError && !empty($buildingAmenities)): ?>
                    <?php foreach ($buildingAmenities as $amenity): ?>
                        <div class="amenity-card">
                            <div class="amenity-image">
                                <?php 
                                $imagePath = 'images/amenities/';
                                // Map amenity names to image files
                                $imageMap = [
                                    'Pool' => 'seven.jpg',
                                    'Fitness Center' => 'two.jpg',
                                    'Parking' => 'three.jpg',
                                    'Security' => 'four.jpg',
                                    'Pet Friendly' => 'five.jpg',
                                    'WiFi' => 'six.jpg'
                                ];
                                $imageFile = $imageMap[$amenity['name']] ?? 'one.jpg';
                                ?>
                                <img src="<?php echo $imagePath . $imageFile; ?>" alt="<?php echo htmlspecialchars($amenity['name']); ?>" loading="lazy">
                            </div>
                            <div class="amenity-content">
                                <h3 class="amenity-title"><?php echo htmlspecialchars($amenity['name']); ?></h3>
                                <p class="amenity-description">
                                    <?php echo htmlspecialchars($amenity['description'] ?: 'Premium amenity designed to enhance your lifestyle and provide convenience.'); ?>
                                </p>
                                <ul class="amenity-features">
                                    <?php 
                                    // Generate feature list based on amenity type
                                    $features = [];
                                    switch ($amenity['name']) {
                                        case 'Pool':
                                            $features = ['Heated outdoor pool', 'Spacious sundeck with lounge chairs', 'City skyline views', 'Poolside cabanas', 'Year-round availability'];
                                            break;
                                        case 'Fitness Center':
                                            $features = ['Cardio machines (treadmills, ellipticals, bikes)', 'Free weights and resistance machines', 'Dedicated yoga and stretching area', 'Personal training available', '24/7 access with key fob'];
                                            break;
                                        case 'Parking':
                                            $features = ['Covered parking spaces', 'Electric vehicle charging stations', 'Secure access with key fob', 'Additional storage lockers', 'Guest parking available'];
                                            break;
                                        case 'Security':
                                            $features = ['Gated community entrance', '24/7 security monitoring', 'Controlled access with key fob', 'On-site staff during business hours', 'Video surveillance system'];
                                            break;
                                        case 'Pet Friendly':
                                            $features = ['On-site dog park', 'Pet washing station', 'Pet waste stations', 'Pet-friendly policies', 'Nearby pet services'];
                                            break;
                                        case 'WiFi':
                                            $features = ['Fiber internet throughout', 'Dedicated business center', 'Conference room available', 'Printing and scanning services', 'High-speed connectivity'];
                                            break;
                                        default:
                                            $features = ['Premium feature', 'Professional service', '24/7 availability', 'Modern technology', 'Luxury experience'];
                                    }
                                    foreach ($features as $feature): ?>
                                        <li><?php echo htmlspecialchars($feature); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/two.jpg" alt="Modern fitness center with equipment" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">24/7 Fitness Center</h3>
                            <p class="amenity-description">
                                State-of-the-art fitness equipment available anytime. Features cardio machines, free weights, and dedicated yoga space.
                            </p>
                            <ul class="amenity-features">
                                <li>Cardio machines (treadmills, ellipticals, bikes)</li>
                                <li>Free weights and resistance machines</li>
                                <li>Dedicated yoga and stretching area</li>
                                <li>Personal training available</li>
                                <li>24/7 access with key fob</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/three.jpg" alt="Secure covered parking area" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">Secure Parking</h3>
                            <p class="amenity-description">
                                Covered parking with electric vehicle charging stations and secure access. Additional storage available.
                            </p>
                            <ul class="amenity-features">
                                <li>Covered parking spaces</li>
                                <li>Electric vehicle charging stations</li>
                                <li>Secure access with key fob</li>
                                <li>Additional storage lockers</li>
                                <li>Guest parking available</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/four.jpg" alt="Security gate and monitoring system" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">24/7 Security</h3>
                            <p class="amenity-description">
                                Gated community with security monitoring, controlled access, and on-site staff for your peace of mind.
                            </p>
                            <ul class="amenity-features">
                                <li>Gated community entrance</li>
                                <li>24/7 security monitoring</li>
                                <li>Controlled access with key fob</li>
                                <li>On-site staff during business hours</li>
                                <li>Video surveillance system</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/five.jpg" alt="Pet-friendly dog park area" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">Pet Friendly</h3>
                            <p class="amenity-description">
                                Welcome your furry friends with our dedicated pet amenities and services.
                            </p>
                            <ul class="amenity-features">
                                <li>On-site dog park</li>
                                <li>Pet washing station</li>
                                <li>Pet waste stations</li>
                                <li>Pet-friendly policies</li>
                                <li>Nearby pet services</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/six.jpg" alt="Modern lounge with high-speed WiFi" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">High-Speed WiFi</h3>
                            <p class="amenity-description">
                                Fiber internet throughout the property with dedicated business center for remote work.
                            </p>
                            <ul class="amenity-features">
                                <li>Fiber internet throughout</li>
                                <li>Dedicated business center</li>
                                <li>Conference room available</li>
                                <li>Printing and scanning services</li>
                                <li>High-speed connectivity</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="amenity-card">
                        <div class="amenity-image">
                            <img src="images/amenities/one.jpg" alt="Resort-style swimming pool with sundeck" loading="lazy">
                        </div>
                        <div class="amenity-content">
                            <h3 class="amenity-title">Community Spaces</h3>
                            <p class="amenity-description">
                                Beautiful common areas for socializing, working, and entertaining guests.
                            </p>
                            <ul class="amenity-features">
                                <li>Rooftop terrace with city views</li>
                                <li>Community lounge with fireplace</li>
                                <li>Outdoor grilling area</li>
                                <li>Game room with billiards</li>
                                <li>Private dining room</li>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Additional Amenities -->
    <section class="additional-amenities">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Additional Features</h2>
                <p class="section-subtitle">Extra conveniences that make daily life easier</p>
            </div>
            
            <div class="amenities-list">
                <?php if (!$dbError && !empty($apartmentAmenities)): ?>
                    <?php foreach ($apartmentAmenities as $amenity): ?>
                        <div class="amenity-item">
                            <div class="amenity-icon-small">
                                <?php 
                                // Map amenity names to emojis
                                $emojiMap = [
                                    'In-unit Laundry' => '🧺',
                                    'Balcony' => '🪟',
                                    'Hardwood Floors' => '📦',
                                    'Modern Appliances' => '🚲',
                                    'WiFi' => '📦',
                                    'Pool' => '🧹'
                                ];
                                $emoji = $emojiMap[$amenity['name']] ?? '✨';
                                ?>
                                <span><?php echo $emoji; ?></span>
                            </div>
                            <div class="amenity-text">
                                <h4><?php echo htmlspecialchars($amenity['name']); ?></h4>
                                <p><?php echo htmlspecialchars($amenity['description'] ?: 'Premium feature included in all units'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="amenity-item">
                        <div class="amenity-icon-small">
                            <span>🧺</span>
                        </div>
                        <div class="amenity-text">
                            <h4>In-Unit Laundry</h4>
                            <p>Full-size washer and dryer in every apartment</p>
                        </div>
                    </div>
                    
                    <div class="amenity-item">
                        <div class="amenity-icon-small">
                            <span>🪟</span>
                        </div>
                        <div class="amenity-text">
                            <h4>Private Balconies</h4>
                            <p>Most units feature private balconies with city views</p>
                        </div>
                    </div>
                    
                    <div class="amenity-item">
                        <div class="amenity-icon-small">
                            <span>📦</span>
                        </div>
                        <div class="amenity-text">
                            <h4>Additional Storage</h4>
                            <p>Extra storage units available for rent</p>
                        </div>
                    </div>
                    
                    <div class="amenity-item">
                        <div class="amenity-icon-small">
                            <span>🚲</span>
                        </div>
                        <div class="amenity-text">
                            <h4>Bike Storage</h4>
                            <p>Secure bike storage and repair station</p>
                        </div>
                    </div>
                    
                    <div class="amenity-item">
                        <div class="amenity-icon-small">
                            <span>📦</span>
                        </div>
                        <div class="amenity-text">
                            <h4>Package Delivery</h4>
                            <p>Secure package lockers for safe delivery</p>
                        </div>
                    </div>
                    
                    <div class="amenity-item">
                        <div class="amenity-icon-small">
                            <span>🧹</span>
                        </div>
                        <div class="amenity-text">
                            <h4>Cleaning Services</h4>
                            <p>Professional cleaning services available</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Experience Luxury Living</h2>
                <p class="cta-description">Schedule a tour to see our amenities in person and find your perfect home</p>
                <div class="cta-actions">
                    <a href="contact.php" class="btn btn-primary">Schedule Tour</a>
                    <a href="apartments.php" class="btn btn-outline">View Available Units</a>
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
</body>
</html>
