<?php
// =============================================================================
// DATABASE INTEGRATION FOR BOOK-ONLINE PAGE
// =============================================================================
require_once 'database/config.php';
require_once 'database/ApartmentModel.php';

// Initialize models
$apartmentModel = new ApartmentModel();

// Get all available apartments for room type options
$allApartments = $apartmentModel->getAllApartments(['status' => 'available']);

// Group apartments by bedroom count for room type options
$roomTypeOptions = [];
foreach ($allApartments as $apartment) {
    $bedCount = $apartment['beds'];
    if (!isset($roomTypeOptions[$bedCount])) {
        $roomTypeOptions[$bedCount] = [
            'label' => $bedCount === 0 ? 'Studio' : $bedCount . ' Bedroom' . ($bedCount > 1 ? 's' : ''),
            'value' => $bedCount === 0 ? 'studio' : $bedCount . 'bedroom',
            'count' => 0,
            'price_range' => []
        ];
    }
    $roomTypeOptions[$bedCount]['count']++;
    $roomTypeOptions[$bedCount]['price_range'][] = $apartment['price'];
}

// Calculate price ranges for each room type
foreach ($roomTypeOptions as $bedCount => &$option) {
    if (!empty($option['price_range'])) {
        $minPrice = min($option['price_range']);
        $maxPrice = max($option['price_range']);
        $option['price_display'] = $minPrice === $maxPrice 
            ? '$' . number_format($minPrice) . '/month'
            : '$' . number_format($minPrice) . ' - $' . number_format($maxPrice) . '/month';
    }
}

// Handle form submission
$formSubmitted = false;
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Debug: Log form data
        error_log("Form submitted with data: " . print_r($_POST, true));
        
        // Validate required fields
        $requiredFields = ['moveInDate', 'leaseTerm', 'roomType', 'firstName', 'lastName', 'email', 'phone', 'monthlyIncome', 'agreeTerms'];
        $missingFields = [];
        
        foreach ($requiredFields as $field) {
            if (empty($_POST[$field])) {
                $missingFields[] = $field;
            }
        }
        
        if (!empty($missingFields)) {
            throw new Exception('Please fill in all required fields: ' . implode(', ', $missingFields));
        }
        
        // Validate email
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }
        
        // Validate phone (basic validation)
        if (!preg_match('/^[\+]?[1-9][\d]{0,15}$/', preg_replace('/[^0-9+]/', '', $_POST['phone']))) {
            throw new Exception('Please enter a valid phone number.');
        }
        
        // Validate move-in date (must be future date)
        $moveInDate = new DateTime($_POST['moveInDate']);
        $today = new DateTime();
        if ($moveInDate <= $today) {
            throw new Exception('Move-in date must be a future date.');
        }
        
        // Prepare booking data
        $bookingData = [
            'move_in_date' => $_POST['moveInDate'],
            'lease_term' => $_POST['leaseTerm'],
            'room_type' => $_POST['roomType'],
            'floor_preference' => $_POST['floorPreference'] ?: null,
            'special_requests' => $_POST['specialRequests'] ?: null,
            'first_name' => $_POST['firstName'],
            'last_name' => $_POST['lastName'],
            'email' => $_POST['email'],
            'phone' => $_POST['phone'],
            'current_address' => $_POST['currentAddress'] ?: null,
            'employer' => $_POST['employer'] ?: null,
            'monthly_income' => $_POST['monthlyIncome'],
            'employment_length' => $_POST['employmentLength'] ?: null,
            'additional_applicants' => isset($_POST['additionalApplicants']) ? 1 : 0,
            'has_pets' => isset($_POST['hasPets']) ? 1 : 0,
            'marketing_opt_in' => isset($_POST['marketingOptIn']) ? 1 : 0,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Save to database
        try {
            $db = Database::getInstance()->getConnection();
            error_log("Database connection established successfully");
            
            $sql = "INSERT INTO bookings (
                move_in_date, lease_term, room_type, floor_preference, special_requests,
                first_name, last_name, email, phone, current_address, employer,
                monthly_income, employment_length, additional_applicants, has_pets,
                marketing_opt_in, status, created_at
            ) VALUES (
                :move_in_date, :lease_term, :room_type, :floor_preference, :special_requests,
                :first_name, :last_name, :email, :phone, :current_address, :employer,
                :monthly_income, :employment_length, :additional_applicants, :has_pets,
                :marketing_opt_in, :status, :created_at
            )";
            
            error_log("SQL Query: " . $sql);
            error_log("Booking data: " . print_r($bookingData, true));
            
            $stmt = $db->prepare($sql);
            if (!$stmt) {
                $errorInfo = $db->errorInfo();
                throw new Exception('Failed to prepare statement: ' . print_r($errorInfo, true));
            }
            
            $result = $stmt->execute($bookingData);
            if (!$result) {
                $errorInfo = $stmt->errorInfo();
                throw new Exception('Failed to execute statement: ' . print_r($errorInfo, true));
            }
            
            $insertId = $db->lastInsertId();
            error_log("Booking inserted successfully with ID: " . $insertId);
            
            $formSubmitted = true;
            $successMessage = 'Thank you! Your booking request has been submitted successfully. We will contact you within 24 hours to confirm your reservation and discuss next steps.';
            
            // Clear form data
            $_POST = [];
            
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            throw new Exception('Database error: ' . $e->getMessage());
        }
        
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}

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
    <title>Book Online — Golden Apartment</title>
    <meta name="description" content="Book your apartment online with Golden Apartment. Easy reservation process for your new home.">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Book Online — Golden Apartment">
    <meta property="og:description" content="Book your apartment online with Golden Apartment. Easy reservation process.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://yourdomain.com">
    <meta property="og:image" content="images/hero/hero-main.jpg">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Book Online">
    <meta name="twitter:description" content="Book your apartment online with Golden Apartment.">
    <meta name="twitter:image" content="images/hero/hero-main.jpg">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link rel="stylesheet" href="css/main.css">
    
    <!-- Custom styles for messages -->
    <style>
        .message-section {
            padding: 2rem 0;
            margin: 1rem 0;
        }
        
        .message-section.success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .message-section.error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .message-content {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .message-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .message-section h2 {
            margin-bottom: 1rem;
            color: inherit;
        }
        
        .message-section p {
            font-size: 1.1rem;
            margin: 0;
        }
    </style>
    
    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "Book Online",
        "description": "Book your apartment online with Golden Apartment",
        "url": "https://yourdomain.com/book-online.php"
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
                <a href="book-online.php" class="btn btn-primary active">Book Online</a>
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
                <h1 class="page-title">Book Your Apartment Online</h1>
                <p class="page-subtitle">Secure your new home with our easy online booking process</p>
                <nav class="breadcrumb">
                    <a href="index.php">Home</a>
                    <span class="breadcrumb-separator">/</span>
                    <span class="breadcrumb-current">Book Online</span>
                </nav>
            </div>
        </div>
    </section>

    <!-- Success/Error Messages -->
    <?php if ($formSubmitted && $successMessage): ?>
        <section class="message-section success">
            <div class="container">
                <div class="message-content">
                    <div class="message-icon">✅</div>
                    <h2>Booking Submitted Successfully!</h2>
                    <p><?php echo htmlspecialchars($successMessage); ?></p>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <section class="message-section error">
            <div class="container">
                <div class="message-content">
                    <div class="message-icon">❌</div>
                    <h2>Booking Submission Error</h2>
                    <p><?php echo htmlspecialchars($errorMessage); ?></p>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Booking Form Section -->
    <section class="booking-section">
        <div class="container">
            <div class="booking-content">
                <div class="booking-info">
                    <h2>Why Book Online?</h2>
                    <ul class="benefits-list">
                        <li>
                            <span class="benefit-icon">⚡</span>
                            <div class="benefit-content">
                                <h4>Instant Confirmation</h4>
                                <p>Get immediate confirmation of your reservation</p>
                            </div>
                        </li>
                        <li>
                            <span class="benefit-icon">🔒</span>
                            <div class="benefit-content">
                                <h4>Secure Process</h4>
                                <p>Your information is protected with bank-level security</p>
                            </div>
                        </li>
                        <li>
                            <span class="benefit-icon">📱</span>
                            <div class="benefit-content">
                                <h4>24/7 Availability</h4>
                                <p>Book anytime, anywhere - no waiting for office hours</p>
                            </div>
                        </li>
                        <li>
                            <span class="benefit-icon">💳</span>
                            <div class="benefit-content">
                                <h4>Easy Payment</h4>
                                <p>Multiple payment options for your convenience</p>
                            </div>
                        </li>
                    </ul>
                </div>
                
                <div class="booking-form-container">
                    <form class="booking-form" id="bookingForm">
                        <h3>Reservation Details</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="moveInDate" class="form-label">Move-in Date *</label>
                                <input type="date" id="moveInDate" name="moveInDate" class="form-input" 
                                       value="<?php echo htmlspecialchars($_POST['moveInDate'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="leaseTerm" class="form-label">Lease Term *</label>
                                <select id="leaseTerm" name="leaseTerm" class="form-select" required>
                                    <option value="">Select Lease Term</option>
                                    <option value="6" <?php echo ($_POST['leaseTerm'] ?? '') === '6' ? 'selected' : ''; ?>>6 Months</option>
                                    <option value="12" <?php echo ($_POST['leaseTerm'] ?? '') === '12' ? 'selected' : ''; ?>>12 Months</option>
                                    <option value="15" <?php echo ($_POST['leaseTerm'] ?? '') === '15' ? 'selected' : ''; ?>>15 Months</option>
                                    <option value="18" <?php echo ($_POST['leaseTerm'] ?? '') === '18' ? 'selected' : ''; ?>>18 Months</option>
                                    <option value="24" <?php echo ($_POST['leaseTerm'] ?? '') === '24' ? 'selected' : ''; ?>>24 Months</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="roomType" class="form-label">Room Type *</label>
                                <select id="roomType" name="roomType" class="form-select" required>
                                    <option value="">Select Room Type</option>
                                    <?php if (!$dbError && !empty($roomTypeOptions)): ?>
                                        <?php ksort($roomTypeOptions); foreach ($roomTypeOptions as $bedCount => $option): ?>
                                            <option value="<?php echo htmlspecialchars($option['value']); ?>" 
                                                    data-price="<?php echo htmlspecialchars($option['price_display']); ?>"
                                                    data-count="<?php echo $option['count']; ?>">
                                                <?php echo htmlspecialchars($option['label']); ?> 
                                                (<?php echo $option['count']; ?> available - <?php echo htmlspecialchars($option['price_display']); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="studio">Studio</option>
                                        <option value="1bedroom">1 Bedroom</option>
                                        <option value="2bedroom">2 Bedroom</option>
                                        <option value="3bedroom">3 Bedroom</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="floorPreference" class="form-label">Floor Preference</label>
                                <select id="floorPreference" name="floorPreference" class="form-select">
                                    <option value="">Any Floor</option>
                                    <option value="low" <?php echo ($_POST['floorPreference'] ?? '') === 'low' ? 'selected' : ''; ?>>Low (1-3)</option>
                                    <option value="mid" <?php echo ($_POST['floorPreference'] ?? '') === 'mid' ? 'selected' : ''; ?>>Mid (4-8)</option>
                                    <option value="high" <?php echo ($_POST['floorPreference'] ?? '') === 'high' ? 'selected' : ''; ?>>High (9+)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="specialRequests" class="form-label">Special Requests</label>
                            <textarea id="specialRequests" name="specialRequests" class="form-input" rows="3" placeholder="Any specific requirements or preferences..."><?php echo htmlspecialchars($_POST['specialRequests'] ?? ''); ?></textarea>
                        </div>
                        
                        <h3>Personal Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName" class="form-label">First Name *</label>
                                <input type="text" id="firstName" name="firstName" class="form-input" 
                                       value="<?php echo htmlspecialchars($_POST['firstName'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="lastName" class="form-label">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" class="form-input" 
                                       value="<?php echo htmlspecialchars($_POST['lastName'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-input" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" class="form-input" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="currentAddress" class="form-label">Current Address</label>
                            <textarea id="currentAddress" name="currentAddress" class="form-input" rows="2" placeholder="Your current residential address..."><?php echo htmlspecialchars($_POST['currentAddress'] ?? ''); ?></textarea>
                        </div>
                        
                        <h3>Employment & Income</h3>
                        
                        <div class="form-group">
                            <label for="employer" class="form-label">Current Employer</label>
                            <input type="text" id="employer" name="employer" class="form-input" 
                                   value="<?php echo htmlspecialchars($_POST['employer'] ?? ''); ?>" placeholder="Company name">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="monthlyIncome" class="form-label">Monthly Income *</label>
                                <select id="monthlyIncome" name="monthlyIncome" class="form-select" required>
                                    <option value="">Select Income Range</option>
                                    <option value="under2500" <?php echo ($_POST['monthlyIncome'] ?? '') === 'under2500' ? 'selected' : ''; ?>>Under $2,500</option>
                                    <option value="2500-4000" <?php echo ($_POST['monthlyIncome'] ?? '') === '2500-4000' ? 'selected' : ''; ?>>$2,500 - $4,000</option>
                                    <option value="4000-6000" <?php echo ($_POST['monthlyIncome'] ?? '') === '4000-6000' ? 'selected' : ''; ?>>$4,000 - $6,000</option>
                                    <option value="6000-8000" <?php echo ($_POST['monthlyIncome'] ?? '') === '6000-8000' ? 'selected' : ''; ?>>$6,000 - $8,000</option>
                                    <option value="over8000" <?php echo ($_POST['monthlyIncome'] ?? '') === 'over8000' ? 'selected' : ''; ?>>Over $8,000</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="employmentLength" class="form-label">Employment Length</label>
                                <select id="employmentLength" name="employmentLength" class="form-select">
                                    <option value="">Select Length</option>
                                    <option value="under6months" <?php echo ($_POST['employmentLength'] ?? '') === 'under6months' ? 'selected' : ''; ?>>Under 6 months</option>
                                    <option value="6-12months" <?php echo ($_POST['employmentLength'] ?? '') === '6-12months' ? 'selected' : ''; ?>>6-12 months</option>
                                    <option value="1-2years" <?php echo ($_POST['employmentLength'] ?? '') === '1-2years' ? 'selected' : ''; ?>>1-2 years</option>
                                    <option value="2-5years" <?php echo ($_POST['employmentLength'] ?? '') === '2-5years' ? 'selected' : ''; ?>>2-5 years</option>
                                    <option value="over5years" <?php echo ($_POST['employmentLength'] ?? '') === 'over5years' ? 'selected' : ''; ?>>Over 5 years</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Additional Applicants</label>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="additionalApplicants" value="yes" 
                                           <?php echo isset($_POST['additionalApplicants']) ? 'checked' : ''; ?>>
                                    <span class="checkmark"></span>
                                    I will have additional applicants (roommates, co-signers, etc.)
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Pets</label>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="hasPets" value="yes" 
                                           <?php echo isset($_POST['hasPets']) ? 'checked' : ''; ?>>
                                    <span class="checkmark"></span>
                                    I have pets that will be living with me
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Terms & Conditions *</label>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="agreeTerms" value="yes" 
                                           <?php echo isset($_POST['agreeTerms']) ? 'checked' : ''; ?> required>
                                    <span class="checkmark"></span>
                                    I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and <a href="privacy.php" target="_blank">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Marketing Communications</label>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="marketingOptIn" value="yes" 
                                           <?php echo isset($_POST['marketingOptIn']) ? 'checked' : ''; ?>>
                                    <span class="checkmark"></span>
                                    I would like to receive updates about special offers and community events
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary btn-full">Submit Booking Request</button>
                        </div>
                        
                        <p class="form-note">* Required fields. We'll contact you within 24 hours to confirm your reservation and discuss next steps.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- What Happens Next -->
    <section class="next-steps">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">What Happens Next?</h2>
                <p class="section-subtitle">Your journey to your new home</p>
            </div>
            
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Submit Your Request</h3>
                    <p>Fill out the booking form above with your preferences and personal information.</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Confirmation Call</h3>
                    <p>We'll call you within 24 hours to confirm details and answer any questions.</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Application Process</h3>
                    <p>Complete the formal rental application and provide required documentation.</p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3>Approval & Move-in</h3>
                    <p>Once approved, we'll schedule your move-in date and welcome you home!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Support -->
    <section class="contact-support">
        <div class="container">
            <div class="support-content">
                <h2>Need Help with Your Booking?</h2>
                <p>Our team is here to assist you with any questions about the booking process.</p>
                <div class="support-options">
                    <a href="tel:0788646692" class="btn btn-secondary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        Call Us
                    </a>
                    <a href="contact.php" class="btn btn-outline">
                        <span>✉️</span>
                        Send Message
                    </a>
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
    <script src="js/listings.js"></script>
    <script src="js/testimonials.js"></script>
</body>
</html>
