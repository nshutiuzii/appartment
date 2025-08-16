<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Units - Golden Apartment</title>
    <meta name="description" content="Browse our available apartment units. Find your perfect home with modern amenities and prime location in Kigali.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Available Units - Golden Apartment">
    <meta property="og:description" content="Browse our available apartment units with modern amenities and prime location.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com/apartments.php">
    <meta property="og:image" content="images/apartments/apt-001-1.jpg">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Available Units - Golden Apartment">
    <meta name="twitter:description" content="Browse our available apartment units with modern amenities.">
    <meta name="twitter:image" content="images/apartments/apt-001-1.jpg">
    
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
        "@type": "ItemList",
        "name": "Available Units - Golden Apartment",
        "description": "Browse available apartment units with modern amenities",
        "url": "https://yourdomain.com/apartments",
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
                        <a href="contact.php" class="nav-link">Contact</a>
                    </li>
                </ul>
            </div>
            
            <div class="navbar-cta">
                <a href="book-online.php" class="btn btn-primary">Book Online</a>
                <a href="dashboard/admin-dashboard.php" class="btn btn-secondary" style="margin-left: 10px;">Admin</a>
            </div>
            
            <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle navigation menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Hero Section -->
        <section class="hero-section apartments-hero">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">Available Units</h1>
                    <p class="hero-subtitle">Find your perfect home with modern amenities and prime location in Kigali</p>
                </div>
            </div>
        </section>

        <!-- Filters Section -->
        <section class="filters-section">
            <div class="container">
                <div class="filters-container">
                    <div class="filter-group">
                        <label for="locationFilter">Location</label>
                        <select id="locationFilter">
                            <option value="">All Locations</option>
                            <option value="Downtown">Downtown</option>
                            <option value="Midtown">Midtown</option>
                            <option value="Uptown">Uptown</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="bedsFilter">Bedrooms</label>
                        <select id="bedsFilter">
                            <option value="">All</option>
                            <option value="0">Studio</option>
                            <option value="1">1 Bedroom</option>
                            <option value="2">2 Bedrooms</option>
                            <option value="3">3+ Bedrooms</option>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="priceMinFilter">Min Price</label>
                        <input type="number" id="priceMinFilter" placeholder="Min Price" min="0">
                    </div>
                    
                    <div class="filter-group">
                        <label for="priceMaxFilter">Max Price</label>
                        <input type="number" id="priceMaxFilter" placeholder="Max Price" min="0">
                    </div>
                    
                    <div class="filter-group">
                        <label for="petFilter">Pet Friendly</label>
                        <select id="petFilter">
                            <option value="">All</option>
                            <option value="true">Yes</option>
                            <option value="false">No</option>
                        </select>
                    </div>
                    
                    <button class="btn btn-primary" onclick="applyFilters()">Apply Filters</button>
                    <button class="btn btn-secondary" onclick="clearFilters()">Clear Filters</button>
                </div>
            </div>
        </section>

        <!-- Listings Section -->
        <section class="listings-section">
            <div class="container">
                <div class="listings-header">
                    <h2>Available Apartments</h2>
                    <div class="listings-controls">
                        <div class="view-toggle">
                            <button class="view-btn active" data-view="grid">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-btn" data-view="list">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                        <div class="sort-controls">
                            <label for="sortSelect">Sort by:</label>
                            <select id="sortSelect">
                                <option value="price-asc">Price: Low to High</option>
                                <option value="price-desc">Price: High to Low</option>
                                <option value="beds-desc">Bedrooms: High to Low</option>
                                <option value="beds-asc">Bedrooms: Low to High</option>
                                <option value="newest">Newest First</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="listings-container" id="listingsContainer">
                    <!-- Listings will be loaded here from database -->
                    <div class="loading-spinner">
                        <div class="spinner"></div>
                        <p>Loading apartments...</p>
                    </div>
                </div>
                
                <div class="listings-pagination" id="pagination" style="display: none;">
                    <!-- Pagination will be added here -->
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Golden Apartment</h3>
                    <p>Comfort & Convenience in Every Detail</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="apartments.php">Apartments</a></li>
                        <li><a href="amenities.php">Amenities</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <p><i class="fas fa-phone"></i> +250 788 646 692</p>
                    <p><i class="fas fa-envelope"></i> info@goldenappartment.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Gisozi, Kigali, Rwanda</p>
                </div>
                
                <div class="footer-section">
                    <h4>Newsletter</h4>
                    <p>Subscribe for updates and special offers</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Enter your email" required>
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 Golden Apartment. All rights reserved.</p>
                <div class="footer-links">
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="terms.php">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="js/listings.js"></script>
    <script>
        // Initialize listings with database integration
        document.addEventListener('DOMContentLoaded', function() {
            // Load apartments from database API
            loadApartmentsFromDatabase();
        });

        async function loadApartmentsFromDatabase() {
            try {
                const response = await fetch('/api/apartments');
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        // Update the listings with database data
                        window.apartmentListings = new ApartmentListings();
                        window.apartmentListings.listings = data.data;
                        window.apartmentListings.filteredListings = [...data.data];
                        window.apartmentListings.renderListings();
                        window.apartmentListings.updateResultsCount();
                    }
                } else {
                    // Fallback to JSON file if API fails
                    console.log('API failed, using fallback data');
                }
            } catch (error) {
                console.error('Error loading from database:', error);
                // Fallback to JSON file if API fails
            }
        }

        function applyFilters() {
            if (window.apartmentListings) {
                window.apartmentListings.applyFilters();
            }
        }

        function clearFilters() {
            if (window.apartmentListings) {
                window.apartmentListings.clearFilters();
            }
        }
    </script>
</body>
</html>
