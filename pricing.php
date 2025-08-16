<?php
// =============================================================================
// DATABASE INTEGRATION FOR PRICING PAGE
// =============================================================================
require_once 'database/config.php';
require_once 'database/ApartmentModel.php';

// Initialize models
$apartmentModel = new ApartmentModel();

// Get all apartments and group by bedroom count
$allApartments = $apartmentModel->getAllApartments(['status' => 'available']);

// Group apartments by bedroom count for pricing display
$pricingByBedrooms = [];
foreach ($allApartments as $apartment) {
    $bedCount = $apartment['beds'];
    if (!isset($pricingByBedrooms[$bedCount])) {
        $pricingByBedrooms[$bedCount] = [];
    }
    $pricingByBedrooms[$bedCount][] = $apartment;
}

// Calculate pricing ranges for each bedroom type
$pricingRanges = [];
foreach ($pricingByBedrooms as $bedCount => $apartments) {
    $prices = array_column($apartments, 'price');
    $sqftValues = array_column($apartments, 'sqft');
    
    $pricingRanges[$bedCount] = [
        'min_price' => min($prices),
        'max_price' => max($prices),
        'avg_price' => array_sum($prices) / count($prices),
        'min_sqft' => min($sqftValues),
        'max_sqft' => max($sqftValues),
        'count' => count($apartments),
        'apartments' => $apartments
    ];
}

// Define standard fees (could be moved to database later)
$standardFees = [
    'security_deposit' => ['name' => 'Security Deposit', 'amount' => 'One month\'s rent', 'type' => 'refundable', 'icon' => '💰'],
    'application_fee' => ['name' => 'Application Fee', 'amount' => '$50', 'type' => 'per applicant (non-refundable)', 'icon' => '🔑'],
    'pet_deposit' => ['name' => 'Pet Deposit', 'amount' => '$300', 'type' => 'per pet (refundable)', 'icon' => '🏠'],
    'admin_fee' => ['name' => 'Admin Fee', 'amount' => '$200', 'type' => 'one-time fee', 'icon' => '📱']
];

// Define current promotions (could be moved to database later)
$currentPromotions = [
    'first_month_free' => [
        'badge' => 'New',
        'title' => 'First Month Free',
        'description' => 'Sign a 12-month lease and get your first month rent-free!',
        'link' => 'contact.php'
    ],
    'no_security_deposit' => [
        'badge' => 'Limited',
        'title' => 'No Security Deposit',
        'description' => 'Move in with zero security deposit on select units',
        'link' => 'contact.php'
    ],
    'referral_bonus' => [
        'badge' => 'Special',
        'title' => 'Referral Bonus',
        'description' => 'Get $200 when you refer a friend who signs a lease',
        'link' => 'contact.php'
    ]
];

// Handle database connection errors gracefully
$dbError = false;
if (empty($allApartments)) {
    $dbError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing & Fees - Golden Apartment</title>
    <meta name="description" content="Explore our competitive pricing, unit types, and transparent fee structure. Find the perfect apartment that fits your budget.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Pricing & Fees - Golden Apartment">
    <meta property="og:description" content="Explore our competitive pricing, unit types, and transparent fee structure.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com/pricing.php">
    <meta property="og:image" content="images/pricing/pricing-hero.jpg">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Pricing & Fees - Golden Apartment">
    <meta name="twitter:description" content="Explore our competitive pricing and transparent fee structure.">
    <meta name="twitter:image" content="images/pricing/pricing-hero.jpg">
    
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
        "name": "Golden Apartment",
        "description": "Golden apartment with modern amenities",
        "offers": {
            "@type": "Offer",
            "price": "1800",
            "priceCurrency": "USD",
            "availability": "https://schema.org/InStock"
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
                        <a href="pricing.php" class="nav-link active">Pricing</a>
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
                <h1 class="page-title">Transparent Pricing</h1>
                <p class="page-subtitle">No hidden fees. Clear, competitive rates for every lifestyle and budget.</p>
                <nav class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Pricing</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Pricing Overview -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Unit Types & Pricing</h2>
                <p class="section-subtitle">Choose from our variety of floor plans designed for modern living</p>
            </div>
            
            <div class="pricing-grid">
                <?php if (!$dbError && !empty($pricingRanges)): ?>
                    <?php 
                    // Sort by bedroom count (0 = Studio, 1 = 1BR, 2 = 2BR, etc.)
                    ksort($pricingRanges);
                    $isFirst = true;
                    foreach ($pricingRanges as $bedCount => $range): 
                        // Determine if this is the most popular (most units available)
                        $isMostPopular = false;
                        if ($isFirst) {
                            $maxCount = max(array_column($pricingRanges, 'count'));
                            $isMostPopular = ($range['count'] === $maxCount);
                        }
                        $isFirst = false;
                    ?>
                        <div class="pricing-card<?php echo $isMostPopular ? ' featured' : ''; ?>">
                            <?php if ($isMostPopular): ?>
                                <div class="pricing-badge">Most Popular</div>
                            <?php endif; ?>
                            <div class="pricing-header">
                                <h3><?php echo $bedCount === 0 ? 'Studio' : $bedCount . ' Bedroom' . ($bedCount > 1 ? 's' : ''); ?></h3>
                                <div class="price">
                                    <span class="currency">$</span>
                                    <?php if ($range['min_price'] === $range['max_price']): ?>
                                        <span class="amount"><?php echo number_format($range['min_price']); ?></span>
                                    <?php else: ?>
                                        <span class="amount"><?php echo number_format($range['min_price']); ?> - <?php echo number_format($range['max_price']); ?></span>
                                    <?php endif; ?>
                                    <span class="period">/month</span>
                                </div>
                                <p class="sqft">
                                    <?php if ($range['min_sqft'] === $range['max_sqft']): ?>
                                        <?php echo number_format($range['min_sqft']); ?> sq ft
                                    <?php else: ?>
                                        <?php echo number_format($range['min_sqft']); ?> - <?php echo number_format($range['max_sqft']); ?> sq ft
                                    <?php endif; ?>
                                </p>
                                <p class="availability"><?php echo $range['count']; ?> unit<?php echo $range['count'] > 1 ? 's' : ''; ?> available</p>
                            </div>
                            <div class="pricing-features">
                                <ul>
                                    <?php 
                                    // Generate features based on bedroom count
                                    $features = [];
                                    if ($bedCount === 0) {
                                        $features = ['Efficient open layout', 'Built-in storage', 'Modern appliances', 'In-unit laundry'];
                                    } elseif ($bedCount === 1) {
                                        $features = ['Separate bedroom', 'Walk-in closet', 'Balcony/patio', 'Dishwasher'];
                                    } elseif ($bedCount === 2) {
                                        $features = ['Two full bedrooms', 'Two bathrooms', 'Dining area', 'Extra storage'];
                                    } elseif ($bedCount === 3) {
                                        $features = ['Three spacious bedrooms', 'Multiple bathrooms', 'Large living area', 'Family-friendly layout'];
                                    } else {
                                        $features = ['Multiple bedrooms', 'Premium finishes', 'Spacious layout', 'Luxury amenities'];
                                    }
                                    foreach ($features as $feature): ?>
                                        <li><?php echo htmlspecialchars($feature); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="pricing-cta">
                                <a href="rooms.php" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="pricing-card">
                        <div class="pricing-header">
                            <h3>Studio</h3>
                            <div class="price">
                                <span class="currency">$</span>
                                <span class="amount">1,200</span>
                                <span class="period">/month</span>
                            </div>
                            <p class="sqft">450 sq ft</p>
                        </div>
                        <div class="pricing-features">
                            <ul>
                                <li>Efficient open layout</li>
                                <li>Built-in storage</li>
                                <li>Modern appliances</li>
                                <li>In-unit laundry</li>
                            </ul>
                        </div>
                        <div class="pricing-cta">
                            <a href="apartment-detail.php" class="btn btn-primary">View Details</a>
                        </div>
                    </div>

                    <div class="pricing-card featured">
                        <div class="pricing-badge">Most Popular</div>
                        <div class="pricing-header">
                            <h3>1 Bedroom</h3>
                            <div class="price">
                                <span class="currency">$</span>
                                <span class="amount">1,800</span>
                                <span class="period">/month</span>
                            </div>
                            <p class="sqft">650 sq ft</p>
                        </div>
                        <div class="pricing-features">
                            <ul>
                                <li>Separate bedroom</li>
                                <li>Walk-in closet</li>
                                <li>Balcony/patio</li>
                                <li>Dishwasher</li>
                            </ul>
                        </div>
                        <div class="pricing-cta">
                            <a href="apartment-detail.php" class="btn btn-primary">View Details</a>
                        </div>
                    </div>

                    <div class="pricing-card">
                        <div class="pricing-header">
                            <h3>2 Bedroom</h3>
                            <div class="price">
                                <span class="currency">$</span>
                                <span class="amount">2,400</span>
                                <span class="period">/month</span>
                            </div>
                            <p class="sqft">900 sq ft</p>
                        </div>
                        <div class="pricing-features">
                            <ul>
                                <li>Two full bedrooms</li>
                                <li>Two bathrooms</li>
                                <li>Dining area</li>
                                <li>Extra storage</li>
                            </ul>
                        </div>
                        <div class="pricing-cta">
                            <a href="apartment-detail.php" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Fees & Deposits -->
    <section class="section section-light">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Fees & Deposits</h2>
                <p class="section-subtitle">Transparent costs with no surprises</p>
            </div>
            
            <div class="fees-grid">
                <?php if (!$dbError): ?>
                    <?php foreach ($standardFees as $feeKey => $fee): ?>
                        <div class="fee-item">
                            <div class="fee-icon"><?php echo $fee['icon']; ?></div>
                            <h4><?php echo htmlspecialchars($fee['name']); ?></h4>
                            <p><?php echo htmlspecialchars($fee['amount']); ?> <?php echo htmlspecialchars($fee['type']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="fee-item">
                        <div class="fee-icon">💰</div>
                        <h4>Security Deposit</h4>
                        <p>One month's rent (refundable)</p>
                    </div>
                    
                    <div class="fee-item">
                        <div class="fee-icon">🔑</div>
                        <h4>Application Fee</h4>
                        <p>$50 per applicant (non-refundable)</p>
                    </div>
                    
                    <div class="fee-item">
                        <div class="fee-icon">🏠</div>
                        <h4>Pet Deposit</h4>
                        <p>$300 per pet (refundable)</p>
                    </div>
                    
                    <div class="fee-item">
                        <div class="fee-icon">📱</div>
                        <h4>Admin Fee</h4>
                        <p>$200 one-time fee</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Promotions -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Current Promotions</h2>
                <p class="section-subtitle">Limited time offers to make your move even better</p>
            </div>
            
            <div class="promotions-grid">
                <?php if (!$dbError): ?>
                    <?php foreach ($currentPromotions as $promoKey => $promo): ?>
                        <div class="promotion-card">
                            <div class="promotion-badge"><?php echo htmlspecialchars($promo['badge']); ?></div>
                            <h4><?php echo htmlspecialchars($promo['title']); ?></h4>
                            <p><?php echo htmlspecialchars($promo['description']); ?></p>
                            <div class="promotion-cta">
                                <a href="<?php echo htmlspecialchars($promo['link']); ?>" class="btn btn-outline">Learn More</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Fallback content if database is not available -->
                    <div class="promotion-card">
                        <div class="promotion-badge">New</div>
                        <h4>First Month Free</h4>
                        <p>Sign a 12-month lease and get your first month rent-free!</p>
                        <div class="promotion-cta">
                            <a href="contact.php" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                    
                    <div class="promotion-card">
                        <div class="promotion-badge">Limited</div>
                        <h4>No Security Deposit</h4>
                        <p>Move in with zero security deposit on select units</p>
                        <div class="promotion-cta">
                            <a href="contact.php" class="btn btn-outline">Learn More</a>
                        </div>
                    </div>
                    
                    <div class="promotion-card">
                        <div class="promotion-badge">Special</div>
                        <h4>Referral Bonus</h4>
                        <p>Get $200 when you refer a friend who signs a lease</p>
                        <div class="promotion-cta">
                            <a href="contact.php" class="btn btn-outline">Learn More</a>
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
                <h2 class="cta-title">Ready to Find Your Perfect Home?</h2>
                <p class="cta-description">Schedule a tour today and see our apartments in person</p>
                <div class="cta-actions">
                    <a href="contact.php" class="btn btn-primary">Schedule Tour</a>
                    <a href="apartments.php" class="btn btn-outline">View All Units</a>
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

    <!-- JavaScript -->
    <script src="js/main.js"></script>
</body>
</html>
