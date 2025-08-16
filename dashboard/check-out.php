<?php
session_start();
require_once '../database/config.php';
require_once '../database/ApartmentModel.php';
require_once '../database/BookingModel.php';

// Initialize models
$apartmentModel = new ApartmentModel();
$bookingModel = new BookingModel();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $bookingId = $_POST['booking_id'];
        
        // Get booking details
        $booking = $bookingModel->getBookingById($bookingId);
        if (!$booking) {
            throw new Exception('Booking not found');
        }
        
        // Process check-out
        $checkoutData = [
            'actual_check_out_date' => $_POST['actual_check_out_date'],
            'status' => 'checked_out',
            'notes' => $_POST['notes'],
            'final_charges' => $_POST['final_charges'] ?? 0
        ];
        
        $bookingModel->processCheckOut($bookingId, $checkoutData);
        
        // Update apartment status to available
        $apartmentModel->updateApartmentStatus($booking['apartment_id'], 'available');
        
        $message = 'Check-out processed successfully!';
        $messageType = 'success';
        
    } catch (Exception $e) {
        $message = 'Error processing check-out: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get active bookings for check-out
$activeBookings = $bookingModel->getActiveBookings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Out - Apartment Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">🏢</div>
                    <div class="logo-text">
                        <h3>Apartment Manager</h3>
                        <span class="logo-subtitle">Property Management System</span>
                    </div>
                </div>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-header">
                        <div class="section-indicator"></div>
                        <span>Property Management</span>
                        <div class="dropdown-arrow">▼</div>
                    </div>
                    <ul class="nav-items">
                        <li class="nav-item">
                            <a href="dashboard.php" class="nav-link">
                                <div class="nav-icon">🏠</div>
                                <div class="nav-content">
                                    <span class="nav-title">Overview</span>
                                    <span class="nav-desc">Property dashboard and key metrics</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="rooms.php" class="nav-link">
                                <div class="nav-icon">🏢</div>
                                <div class="nav-content">
                                    <span class="nav-title">Rooms</span>
                                    <span class="nav-desc">Manage all rooms and categories</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="occupancy.php" class="nav-link">
                                <div class="nav-icon">📊</div>
                                <div class="nav-content">
                                    <span class="nav-title">Occupancy</span>
                                    <span class="nav-desc">Track room availability and status</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-header">
                        <div class="section-indicator"></div>
                        <span>Room Operations</span>
                        <div class="dropdown-arrow">▼</div>
                    </div>
                    <ul class="nav-items">
                        <li class="nav-item">
                            <a href="check-in.php" class="nav-link">
                                <div class="nav-icon">📈</div>
                                <div class="nav-content">
                                    <span class="nav-title">Check In</span>
                                    <span class="nav-desc">Process guest check-ins and arrivals</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item active">
                            <a href="check-out.php" class="nav-link">
                                <div class="nav-icon">📉</div>
                                <div class="nav-content">
                                    <span class="nav-title">Check Out</span>
                                    <span class="nav-desc">Process guest check-outs and departures</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="room-changes.php" class="nav-link">
                                <div class="nav-icon">🔄</div>
                                <div class="nav-content">
                                    <span class="nav-title">Room Changes</span>
                                    <span class="nav-desc">Handle room transfers and changes</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="maintenance.php" class="nav-link">
                                <div class="nav-icon">⚠️</div>
                                <div class="nav-content">
                                    <span class="nav-title">Maintenance</span>
                                    <span class="nav-desc">Schedule and track room maintenance</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="nav-section">
                    <div class="nav-section-header">
                        <div class="section-indicator"></div>
                        <span>Analytics & Control</span>
                        <div class="dropdown-arrow">▼</div>
                    </div>
                    <ul class="nav-items">
                        <li class="nav-item">
                            <a href="reports.php" class="nav-link">
                                <div class="nav-icon">📊</div>
                                <div class="nav-content">
                                    <span class="nav-title">Reports</span>
                                    <span class="nav-desc">Generate and view reports</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1>Check Out</h1>
                <p>Process guest check-outs and departures</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Active Bookings for Check-out -->
            <div class="active-bookings-section">
                <h2>Active Bookings</h2>
                <p>Select a booking to process check-out</p>
                
                <?php if (empty($activeBookings)): ?>
                    <div class="no-data">
                        <p>No active bookings found.</p>
                    </div>
                <?php else: ?>
                    <div class="bookings-grid">
                        <?php foreach ($activeBookings as $booking): ?>
                            <div class="booking-card">
                                <div class="booking-header">
                                    <h3><?php echo htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']); ?></h3>
                                    <span class="booking-id">#<?php echo $booking['id']; ?></span>
                                </div>
                                
                                <div class="booking-details">
                                    <div class="detail-item">
                                        <span class="label">Room:</span>
                                        <span class="value"><?php echo htmlspecialchars($booking['apartment_code'] . ' - ' . $booking['apartment_title']); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Check-in:</span>
                                        <span class="value"><?php echo date('M j, Y', strtotime($booking['check_in_date'])); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Check-out:</span>
                                        <span class="value"><?php echo date('M j, Y', strtotime($booking['check_out_date'])); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Total Amount:</span>
                                        <span class="value">$<?php echo number_format($booking['total_amount'], 2); ?></span>
                                    </div>
                                </div>
                                
                                <div class="booking-actions">
                                    <button class="btn btn-primary" onclick="openCheckoutModal(<?php echo htmlspecialchars(json_encode($booking)); ?>)">
                                        Process Check-out
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Check-out Modal -->
    <div id="checkoutModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Process Check-out</h2>
            
            <form method="POST" class="checkout-form">
                <input type="hidden" name="booking_id" id="checkoutBookingId">
                
                <div class="form-group">
                    <label for="guest_name">Guest Name</label>
                    <input type="text" id="guest_name" readonly>
                </div>
                
                <div class="form-group">
                    <label for="room_info">Room Information</label>
                    <input type="text" id="room_info" readonly>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="scheduled_checkout">Scheduled Check-out</label>
                        <input type="text" id="scheduled_checkout" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="actual_check_out_date">Actual Check-out Date *</label>
                        <input type="date" name="actual_check_out_date" id="actual_check_out_date" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="final_charges">Additional Charges</label>
                    <input type="number" name="final_charges" id="final_charges" step="0.01" min="0" value="0">
                </div>
                
                <div class="form-group">
                    <label for="notes">Check-out Notes</label>
                    <textarea name="notes" id="notes" rows="3" placeholder="Any notes about the check-out process..."></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeCheckoutModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Complete Check-out</button>
                </div>
            </form>
        </div>
    </div>

    <script src="dashboard.js"></script>
    <script>
        // Modal functionality
        const checkoutModal = document.getElementById('checkoutModal');
        const closeBtn = document.querySelector('.close');
        
        function openCheckoutModal(booking) {
            document.getElementById('checkoutBookingId').value = booking.id;
            document.getElementById('guest_name').value = booking.first_name + ' ' + booking.last_name;
            document.getElementById('room_info').value = booking.apartment_code + ' - ' + booking.apartment_title;
            document.getElementById('scheduled_checkout').value = new Date(booking.check_out_date).toLocaleDateString();
            document.getElementById('actual_check_out_date').value = new Date().toISOString().split('T')[0];
            checkoutModal.style.display = 'block';
        }
        
        function closeCheckoutModal() {
            checkoutModal.style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target === checkoutModal) {
                closeCheckoutModal();
            }
        }
        
        // Close modal when clicking X
        closeBtn.onclick = closeCheckoutModal;
    </script>
</body>
</html>
