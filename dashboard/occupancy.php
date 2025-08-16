<?php
session_start();
require_once '../database/config.php';
require_once '../database/ApartmentModel.php';
require_once '../database/BookingModel.php';

// Initialize models
$apartmentModel = new ApartmentModel();
$bookingModel = new BookingModel();

// Get occupancy statistics
$totalRooms = $apartmentModel->getTotalRooms();
$availableRooms = $apartmentModel->getAvailableRooms();
$occupiedRooms = $apartmentModel->getOccupiedRooms();
$maintenanceRooms = $apartmentModel->getMaintenanceRooms();
$reservedRooms = $apartmentModel->getReservedRooms();

// Get current occupancy details
$currentOccupancy = $bookingModel->getCurrentOccupancy();
$upcomingCheckIns = $bookingModel->getUpcomingCheckIns(7);
$upcomingCheckOuts = $bookingModel->getUpcomingCheckOuts(7);

// Calculate occupancy percentage
$occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Occupancy Tracking - Apartment Dashboard</title>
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
                        <li class="nav-item active">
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
                <h1>Occupancy Tracking</h1>
                <p>Monitor room availability and occupancy status</p>
            </div>

            <!-- Occupancy Overview -->
            <section class="occupancy-overview">
                <div class="overview-cards">
                    <div class="overview-card total">
                        <div class="card-icon">🏢</div>
                        <div class="card-content">
                            <h3>Total Rooms</h3>
                            <div class="card-value"><?php echo $totalRooms; ?></div>
                        </div>
                    </div>
                    
                    <div class="overview-card available">
                        <div class="card-icon">✅</div>
                        <div class="card-content">
                            <h3>Available</h3>
                            <div class="card-value"><?php echo $availableRooms; ?></div>
                        </div>
                    </div>
                    
                    <div class="overview-card occupied">
                        <div class="card-icon">👥</div>
                        <div class="card-content">
                            <h3>Occupied</h3>
                            <div class="card-value"><?php echo $occupiedRooms; ?></div>
                        </div>
                    </div>
                    
                    <div class="overview-card maintenance">
                        <div class="card-icon">⚠️</div>
                        <div class="card-content">
                            <h3>Maintenance</h3>
                            <div class="card-value"><?php echo $maintenanceRooms; ?></div>
                        </div>
                    </div>
                    
                    <div class="overview-card reserved">
                        <div class="card-icon">📅</div>
                        <div class="card-content">
                            <h3>Reserved</h3>
                            <div class="card-value"><?php echo $reservedRooms; ?></div>
                        </div>
                    </div>
                </div>
                
                <div class="occupancy-rate">
                    <h3>Current Occupancy Rate</h3>
                    <div class="rate-display">
                        <div class="rate-circle">
                            <span class="rate-percentage"><?php echo $occupancyRate; ?>%</span>
                        </div>
                        <div class="rate-info">
                            <p><?php echo $occupiedRooms; ?> of <?php echo $totalRooms; ?> rooms occupied</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Current Occupancy Details -->
            <section class="current-occupancy">
                <h2>Current Occupancy</h2>
                
                <?php if (empty($currentOccupancy)): ?>
                    <div class="no-data">
                        <p>No rooms currently occupied.</p>
                    </div>
                <?php else: ?>
                    <div class="occupancy-list">
                        <?php foreach ($currentOccupancy as $occupant): ?>
                            <div class="occupant-item">
                                <div class="occupant-info">
                                    <div class="guest-name">
                                        <?php echo htmlspecialchars($occupant['first_name'] . ' ' . $occupant['last_name']); ?>
                                    </div>
                                    <div class="room-info">
                                        <?php echo htmlspecialchars($occupant['apartment_code'] . ' - ' . $occupant['apartment_title']); ?>
                                    </div>
                                    <div class="stay-duration">
                                        <span class="checkin-date">
                                            <strong>Check-in:</strong> <?php echo date('M j, Y', strtotime($occupant['check_in_date'])); ?>
                                        </span>
                                        <span class="checkout-date">
                                            <strong>Check-out:</strong> <?php echo date('M j, Y', strtotime($occupant['check_out_date'])); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="occupant-actions">
                                    <button class="btn btn-secondary" onclick="window.location.href='check-out.php'">
                                        Process Check-out
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Upcoming Changes -->
            <section class="upcoming-changes">
                <div class="changes-row">
                    <div class="changes-column">
                        <h3>Upcoming Check-ins</h3>
                        <p>Next 7 days</p>
                        
                        <?php if (empty($upcomingCheckIns)): ?>
                            <div class="no-data">
                                <p>No upcoming check-ins.</p>
                            </div>
                        <?php else: ?>
                            <div class="changes-list">
                                <?php foreach ($upcomingCheckIns as $checkin): ?>
                                    <div class="change-item">
                                        <div class="change-guest">
                                            <?php echo htmlspecialchars($checkin['first_name'] . ' ' . $checkin['last_name']); ?>
                                        </div>
                                        <div class="change-room">
                                            <?php echo htmlspecialchars($checkin['apartment_code']); ?>
                                        </div>
                                        <div class="change-date">
                                            <?php echo date('M j', strtotime($checkin['check_in_date'])); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="changes-column">
                        <h3>Upcoming Check-outs</h3>
                        <p>Next 7 days</p>
                        
                        <?php if (empty($upcomingCheckOuts)): ?>
                            <div class="no-data">
                                <p>No upcoming check-outs.</p>
                            </div>
                        <?php else: ?>
                            <div class="changes-list">
                                <?php foreach ($upcomingCheckOuts as $checkout): ?>
                                    <div class="change-item">
                                        <div class="change-guest">
                                            <?php echo htmlspecialchars($checkout['first_name'] . ' ' . $checkout['last_name']); ?>
                                        </div>
                                        <div class="change-room">
                                            <?php echo htmlspecialchars($checkout['apartment_code']); ?>
                                        </div>
                                        <div class="change-date">
                                            <?php echo date('M j', strtotime($checkout['check_out_date'])); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="dashboard.js"></script>
</body>
</html>
