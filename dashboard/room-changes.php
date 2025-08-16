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
        $currentBookingId = $_POST['current_booking_id'];
        $newApartmentId = $_POST['new_apartment_id'];
        $reason = $_POST['reason'];
        $effectiveDate = $_POST['effective_date'];
        
        // Get current booking details
        $currentBooking = $bookingModel->getBookingById($currentBookingId);
        if (!$currentBooking) {
            throw new Exception('Current booking not found');
        }
        
        // Check if new apartment is available
        $newApartment = $apartmentModel->getApartmentById($newApartmentId);
        if (!$newApartment || $newApartment['status'] !== 'available') {
            throw new Exception('New room is not available');
        }
        
        // Process room change
        $roomChangeData = [
            'booking_id' => $currentBookingId,
            'old_apartment_id' => $currentBooking['apartment_id'],
            'new_apartment_id' => $newApartmentId,
            'reason' => $reason,
            'effective_date' => $effectiveDate,
            'processed_by' => 1 // Assuming current user ID
        ];
        
        $bookingModel->processRoomChange($roomChangeData);
        
        // Update apartment statuses
        $apartmentModel->updateApartmentStatus($currentBooking['apartment_id'], 'available');
        $apartmentModel->updateApartmentStatus($newApartmentId, 'occupied');
        
        $message = 'Room change processed successfully!';
        $messageType = 'success';
        
    } catch (Exception $e) {
        $message = 'Error processing room change: ' . $e->getMessage();
        $messageType = 'error';
    }
}

// Get current occupants for room changes
$currentOccupants = $bookingModel->getCurrentOccupancy();
$availableRooms = $apartmentModel->getAvailableApartments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Changes - Apartment Management Dashboard</title>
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
                        <li class="nav-item">
                            <a href="check-out.php" class="nav-link">
                                <div class="nav-icon">📉</div>
                                <div class="nav-content">
                                    <span class="nav-title">Check Out</span>
                                    <span class="nav-desc">Process guest check-outs and departures</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item active">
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
                <h1>Room Changes</h1>
                <p>Handle guest room transfers and reassignments</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Current Occupants for Room Changes -->
            <section class="current-occupants">
                <h2>Current Occupants</h2>
                <p>Select a guest to process a room change</p>
                
                <?php if (empty($currentOccupants)): ?>
                    <div class="no-data">
                        <p>No guests currently checked in.</p>
                    </div>
                <?php else: ?>
                    <div class="occupants-grid">
                        <?php foreach ($currentOccupants as $occupant): ?>
                            <div class="occupant-card">
                                <div class="occupant-header">
                                    <h3><?php echo htmlspecialchars($occupant['first_name'] . ' ' . $occupant['last_name']); ?></h3>
                                    <span class="booking-id">#<?php echo $occupant['id']; ?></span>
                                </div>
                                
                                <div class="occupant-details">
                                    <div class="detail-item">
                                        <span class="label">Current Room:</span>
                                        <span class="value"><?php echo htmlspecialchars($occupant['apartment_code'] . ' - ' . $occupant['apartment_title']); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Check-in:</span>
                                        <span class="value"><?php echo date('M j, Y', strtotime($occupant['check_in_date'])); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Check-out:</span>
                                        <span class="value"><?php echo date('M j, Y', strtotime($occupant['check_out_date'])); ?></span>
                                    </div>
                                </div>
                                
                                <div class="occupant-actions">
                                    <button class="btn btn-primary" onclick="openRoomChangeModal(<?php echo htmlspecialchars(json_encode($occupant)); ?>)">
                                        Change Room
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Available Rooms -->
            <section class="available-rooms">
                <h2>Available Rooms</h2>
                <p>Rooms available for transfers</p>
                
                <?php if (empty($availableRooms)): ?>
                    <div class="no-data">
                        <p>No rooms currently available.</p>
                    </div>
                <?php else: ?>
                    <div class="rooms-grid">
                        <?php foreach ($availableRooms as $room): ?>
                            <div class="room-card">
                                <div class="room-header">
                                    <h3><?php echo htmlspecialchars($room['title']); ?></h3>
                                    <span class="room-code"><?php echo htmlspecialchars($room['apartment_code']); ?></span>
                                </div>
                                
                                <div class="room-details">
                                    <div class="detail-item">
                                        <span class="label">Price:</span>
                                        <span class="value">$<?php echo number_format($room['price'], 2); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Beds:</span>
                                        <span class="value"><?php echo $room['beds']; ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Baths:</span>
                                        <span class="value"><?php echo $room['baths']; ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Status:</span>
                                        <span class="status-badge status-<?php echo $room['status']; ?>">
                                            <?php echo ucfirst($room['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <!-- Room Change Modal -->
    <div id="roomChangeModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Process Room Change</h2>
            
            <form method="POST" class="room-change-form">
                <input type="hidden" name="current_booking_id" id="currentBookingId">
                
                <div class="form-group">
                    <label for="guest_name">Guest Name</label>
                    <input type="text" id="guest_name" readonly>
                </div>
                
                <div class="form-group">
                    <label for="current_room">Current Room</label>
                    <input type="text" id="current_room" readonly>
                </div>
                
                <div class="form-group">
                    <label for="new_apartment_id">New Room *</label>
                    <select name="new_apartment_id" id="new_apartment_id" required>
                        <option value="">Select a new room...</option>
                        <?php foreach ($availableRooms as $room): ?>
                            <option value="<?php echo $room['id']; ?>">
                                <?php echo htmlspecialchars($room['apartment_code'] . ' - ' . $room['title'] . ' ($' . number_format($room['price'], 2) . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="effective_date">Effective Date *</label>
                    <input type="date" name="effective_date" id="effective_date" required>
                </div>
                
                <div class="form-group">
                    <label for="reason">Reason for Change *</label>
                    <select name="reason" id="reason" required>
                        <option value="">Select a reason...</option>
                        <option value="guest_request">Guest Request</option>
                        <option value="maintenance">Maintenance Issue</option>
                        <option value="upgrade">Room Upgrade</option>
                        <option value="downgrade">Room Downgrade</option>
                        <option value="operational">Operational Need</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeRoomChangeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Process Room Change</button>
                </div>
            </form>
        </div>
    </div>

    <script src="dashboard.js"></script>
    <script>
        // Modal functionality
        const roomChangeModal = document.getElementById('roomChangeModal');
        const closeBtn = document.querySelector('.close');
        
        function openRoomChangeModal(occupant) {
            document.getElementById('currentBookingId').value = occupant.id;
            document.getElementById('guest_name').value = occupant.first_name + ' ' + occupant.last_name;
            document.getElementById('current_room').value = occupant.apartment_code + ' - ' + occupant.apartment_title;
            document.getElementById('effective_date').value = new Date().toISOString().split('T')[0];
            roomChangeModal.style.display = 'block';
        }
        
        function closeRoomChangeModal() {
            roomChangeModal.style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target === roomChangeModal) {
                closeRoomChangeModal();
            }
        }
        
        // Close modal when clicking X
        closeBtn.onclick = closeRoomChangeModal;
    </script>
</body>
</html>
