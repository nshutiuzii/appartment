<?php
session_start();
require_once '../database/config.php';
require_once '../database/ApartmentModel.php';
require_once '../database/BookingModel.php';
require_once '../database/MaintenanceModel.php';

// Initialize models
$apartmentModel = new ApartmentModel();
$bookingModel = new BookingModel();
$maintenanceModel = new MaintenanceModel();

// Get dashboard statistics
$totalRooms = $apartmentModel->getTotalRooms();
$availableRooms = $apartmentModel->getAvailableRooms();
$monthlyRevenue = $bookingModel->getMonthlyRevenue();
$checkInsToday = $bookingModel->getCheckInsToday();
$recentActivities = $bookingModel->getRecentActivities(5);
$maintenanceAlerts = $maintenanceModel->getMaintenanceAlerts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartment Dashboard - Smart Property Management</title>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <!-- Left Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">🏢</div>
                    <div class="logo-text">
                        <h3>Apartment Dashboard</h3>
                        <span class="logo-subtitle">Smart Property Management</span>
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
                        <li class="nav-item active">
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

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Dashboard Header -->
            <header class="dashboard-header">
                <div class="header-content">
                    <div class="header-title">
                        <h1>Apartment Dashboard</h1>
                        <p>Smart property management and real-time tracking</p>
                    </div>
                    
                    <div class="header-indicators">
                        <div class="indicator">
                            <div class="indicator-dot live"></div>
                            <span>Live Tracking</span>
                        </div>
                        <div class="indicator">
                            <div class="indicator-icon">🏢</div>
                            <span><?php echo $totalRooms; ?> Total Items</span>
                        </div>
                        <div class="indicator">
                            <div class="indicator-icon">📊</div>
                            <span>Real-time Updates</span>
                        </div>
                    </div>
                    
                    <div class="header-actions">
                        <div class="search-container">
                            <input type="text" class="search-input" placeholder="Search rooms, guests...">
                        </div>
                        <button class="btn btn-primary" onclick="window.location.href='rooms.php'">+ Add Room</button>
                    </div>
                </div>
            </header>

            <!-- Quick Action Cards -->
            <section class="quick-actions">
                <div class="action-cards">
                    <div class="action-card check-in" onclick="window.location.href='check-in.php'">
                        <div class="action-icon">📈</div>
                        <div class="action-content">
                            <h3>Check In</h3>
                            <p>Process guest check-ins.</p>
                        </div>
                    </div>
                    
                    <div class="action-card check-out" onclick="window.location.href='check-out.php'">
                        <div class="action-icon">📉</div>
                        <div class="action-content">
                            <h3>Check Out</h3>
                            <p>Process guest check-outs.</p>
                        </div>
                    </div>
                    
                    <div class="action-card room-changes" onclick="window.location.href='room-changes.php'">
                        <div class="action-icon">🔄</div>
                        <div class="action-content">
                            <h3>Room Changes</h3>
                            <p>Handle room transfers.</p>
                        </div>
                    </div>
                    
                    <div class="action-card maintenance" onclick="window.location.href='maintenance.php'">
                        <div class="action-icon">⚠️</div>
                        <div class="action-content">
                            <h3>Maintenance</h3>
                            <p>Schedule room maintenance.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Key Statistics Cards -->
            <section class="statistics">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <h3>Total Rooms</h3>
                            <div class="stat-icon">🏢</div>
                        </div>
                        <div class="stat-value"><?php echo $totalRooms; ?></div>
                        <div class="stat-trend">+2 from last month</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <h3>Available Rooms</h3>
                            <div class="stat-icon warning">✅</div>
                        </div>
                        <div class="stat-value"><?php echo $availableRooms; ?></div>
                        <div class="stat-trend">+3 from last month</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <h3>Monthly Revenue</h3>
                            <div class="stat-icon">💰</div>
                        </div>
                        <div class="stat-value">$<?php echo number_format($monthlyRevenue, 0); ?></div>
                        <div class="stat-trend">+15% from last month</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-header">
                            <h3>Check-ins Today</h3>
                            <div class="stat-icon">📊</div>
                        </div>
                        <div class="stat-value"><?php echo $checkInsToday; ?></div>
                        <div class="stat-trend">+2 from last month</div>
                    </div>
                </div>
            </section>

            <!-- Bottom Sections -->
            <section class="bottom-sections">
                <div class="section-row">
                    <div class="section-card recent-activities">
                        <div class="section-header">
                            <div class="section-icon">📊</div>
                            <h3>Recent Activities</h3>
                        </div>
                        <div class="section-content">
                            <?php if (!empty($recentActivities)): ?>
                                <?php foreach ($recentActivities as $activity): ?>
                                    <div class="activity-item">
                                        <span class="activity-time"><?php echo date('M j, g:i A', strtotime($activity['created_at'])); ?></span>
                                        <span class="activity-text"><?php echo htmlspecialchars($activity['description']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No recent activities</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="section-card maintenance-alerts">
                        <div class="section-header">
                            <div class="section-icon warning">⚠️</div>
                            <h3>Maintenance Alerts</h3>
                        </div>
                        <div class="section-content">
                            <?php if (!empty($maintenanceAlerts)): ?>
                                <?php foreach ($maintenanceAlerts as $alert): ?>
                                    <div class="alert-item">
                                        <span class="alert-priority <?php echo $alert['priority']; ?>"><?php echo ucfirst($alert['priority']); ?></span>
                                        <span class="alert-text"><?php echo htmlspecialchars($alert['title']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p>No maintenance alerts</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="../js/main.js"></script>
    <script src="dashboard.js"></script>
</body>
</html>
