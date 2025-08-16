<?php
// =============================================================================
// DATABASE INTEGRATION FOR GALLERY PAGE
// =============================================================================
require_once 'database/config.php';
require_once 'database/ApartmentModel.php';
require_once 'database/AmenityModel.php';

// Initialize models
$apartmentModel = new ApartmentModel();
$amenityModel = new AmenityModel();

// Get all apartments with images
$allApartments = $apartmentModel->getAllApartments(['status' => 'available']);

// Get all amenities
$allAmenities = $amenityModel->getAllAmenities();

// Create gallery items from apartments and amenities
$galleryItems = [];

// Add apartment images to gallery
foreach ($allApartments as $apartment) {
    if (!empty($apartment['image'])) {
        $galleryItems[] = [
            'type' => 'apartment',
            'category' => 'interiors',
            'title' => $apartment['title'],
            'description' => $apartment['description'],
            'image' => 'images/apartments/' . $apartment['image'],
            'thumb' => 'images/apartments/' . $apartment['image'],
            'data' => $apartment
        ];
    }
}

// Add amenity images to gallery
foreach ($allAmenities as $amenity) {
    if (!empty($amenity['icon'])) {
        // Map amenity categories to gallery categories
        $galleryCategory = 'amenities';
        if ($amenity['category'] === 'building') {
            $galleryCategory = 'building';
        } elseif ($amenity['category'] === 'outdoor') {
            $galleryCategory = 'lifestyle';
        }
        
        $galleryItems[] = [
            'type' => 'amenity',
            'category' => $galleryCategory,
            'title' => $amenity['name'],
            'description' => $amenity['description'] ?: 'Premium amenity feature',
            'image' => 'images/amenities/' . $amenity['icon'],
            'thumb' => 'images/amenities/' . $amenity['icon'],
            'data' => $amenity
        ];
    }
}

// Add some additional lifestyle images if we have them
$lifestyleImages = [
    'images/amenities/one.jpg' => ['title' => 'Community Spaces', 'description' => 'Beautiful common areas for socializing'],
    'images/amenities/two.jpg' => ['title' => 'Fitness Center', 'description' => 'State-of-the-art fitness equipment'],
    'images/amenities/three.jpg' => ['title' => 'Secure Parking', 'description' => 'Covered parking with EV charging'],
    'images/amenities/four.jpg' => ['title' => '24/7 Security', 'description' => 'Gated community with security monitoring'],
    'images/amenities/five.jpg' => ['title' => 'Pet Friendly', 'description' => 'Dedicated pet amenities and services'],
    'images/amenities/six.jpg' => ['title' => 'High-Speed WiFi', 'description' => 'Fiber internet throughout the property'],
    'images/amenities/seven.jpg' => ['title' => 'Resort-Style Pool', 'description' => 'Heated outdoor pool with sundeck']
];

foreach ($lifestyleImages as $imagePath => $imageInfo) {
    $galleryItems[] = [
        'type' => 'lifestyle',
        'category' => 'lifestyle',
        'title' => $imageInfo['title'],
        'description' => $imageInfo['description'],
        'image' => $imagePath,
        'thumb' => $imagePath,
        'data' => null
    ];
}

// Handle database connection errors gracefully
$dbError = false;
if (empty($galleryItems)) {
    $dbError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Golden Apartment</title>
    <meta name="description" content="Explore our beautiful apartment gallery featuring interior photos, amenities, and building highlights. See why our residents love living here.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Gallery - Golden Apartment">
    <meta property="og:description" content="Explore our beautiful apartment gallery featuring interior photos and amenities.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com/gallery">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="css/main.css">
    
    <!-- Lightbox CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ImageGallery",
        "name": "Golden Apartment Gallery",
        "description": "Gallery of apartment photos and amenities",
        "url": "https://yourdomain.com/gallery",
        "publisher": {
            "@type": "Organization",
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
                        <a href="gallery.php" class="nav-link active">Gallery</a>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title">Photo Gallery</h1>
                <p class="page-subtitle">Take a virtual tour of our beautiful apartments and amenities</p>
                <nav class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Gallery</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Gallery Filters -->
    <section class="gallery-filters">
        <div class="container">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All Photos</button>
                <button class="filter-btn" data-filter="interiors">Interiors</button>
                <button class="filter-btn" data-filter="amenities">Amenities</button>
                <button class="filter-btn" data-filter="building">Building</button>
                <button class="filter-btn" data-filter="lifestyle">Lifestyle</button>
            </div>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="gallery-section">
        <div class="container">
            <div class="gallery-grid" id="galleryGrid">
                <?php if (!$dbError && !empty($galleryItems)): ?>
                    <?php foreach ($galleryItems as $item): ?>
                        <div class="gallery-item" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                            <a href="<?php echo htmlspecialchars($item['image']); ?>" 
                               data-lightbox="gallery" 
                               data-title="<?php echo htmlspecialchars($item['title'] . ' - ' . $item['description']); ?>">
                                <img src="<?php echo htmlspecialchars($item['thumb']); ?>" 
                                     alt="<?php echo htmlspecialchars($item['title'] . ' - ' . $item['description']); ?>" 
                                     loading="lazy">
                                <div class="gallery-overlay">
                                    <div class="gallery-info">
                                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                                        <?php if ($item['type'] === 'apartment' && $item['data']): ?>
                                            <div class="apartment-details">
                                                <span class="price">$<?php echo number_format($item['data']['price']); ?>/month</span>
                                                <span class="details"><?php echo $item['data']['beds']; ?> bed, <?php echo $item['data']['baths']; ?> bath, <?php echo $item['data']['sqft']; ?> sqft</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    






                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Gallery CTA -->
    <section class="gallery-cta">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">See It In Person</h2>
                <p class="cta-description">Schedule a tour to experience our beautiful apartments and amenities firsthand</p>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    <script>
        // Gallery filtering functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const galleryItems = document.querySelectorAll('.gallery-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const filter = this.getAttribute('data-filter');
                    
                    // Update active button
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Filter gallery items
                    galleryItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            item.style.animation = 'fadeIn 0.5s ease-in-out';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });

            // Lightbox configuration
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'albumLabel': 'Image %1 of %2'
            });
        });
    </script>
</body>
</html>
