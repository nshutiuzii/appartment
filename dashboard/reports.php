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

// Get report data
$monthlyRevenue = $bookingModel->getMonthlyRevenue();
$yearlyRevenue = $bookingModel->getYearlyRevenue();
$occupancyRate = $apartmentModel->getOccupancyRate();
$maintenanceStats = $maintenanceModel->getMaintenanceStatistics();
$topPerformingRooms = $apartmentModel->getTopPerformingRooms(5);
$recentBookings = $bookingModel->getRecentBookings(10);

// Handle report generation
$reportData = null;
$reportType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_report'])) {
    $reportType = $_POST['report_type'];
    $startDate = $_POST['start_date'];
    $endDate = $_POST['end_date'];
    
    switch ($reportType) {
        case 'occupancy':
            $reportData = $bookingModel->getOccupancyReport($startDate, $endDate);
            break;
        case 'revenue':
            $reportData = $bookingModel->getRevenueReport($startDate, $endDate);
            break;
        case 'maintenance':
            $reportData = $maintenanceModel->getMaintenanceReport($startDate, $endDate);
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Apartment Management Dashboard</title>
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
                        <li class="nav-item active">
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
                <h1>Reports & Analytics</h1>
                <p>Generate comprehensive reports and view key performance metrics</p>
            </div>

            <!-- Key Metrics Overview -->
            <section class="metrics-overview">
                <div class="metrics-grid">
                    <div class="metric-card revenue">
                        <div class="metric-icon">💰</div>
                        <div class="metric-content">
                            <h3>Monthly Revenue</h3>
                            <div class="metric-value">$<?php echo number_format($monthlyRevenue, 0); ?></div>
                        </div>
                    </div>
                    
                    <div class="metric-card occupancy">
                        <div class="metric-icon">📊</div>
                        <div class="metric-content">
                            <h3>Occupancy Rate</h3>
                            <div class="metric-value"><?php echo $occupancyRate; ?>%</div>
                        </div>
                    </div>
                    
                    <div class="metric-card maintenance">
                        <div class="metric-icon">⚠️</div>
                        <div class="metric-content">
                            <h3>Open Maintenance</h3>
                            <div class="metric-value"><?php echo $maintenanceStats['open_requests']; ?></div>
                        </div>
                    </div>
                    
                    <div class="metric-card bookings">
                        <div class="metric-icon">📅</div>
                        <div class="metric-content">
                            <h3>Recent Bookings</h3>
                            <div class="metric-value"><?php echo count($recentBookings); ?></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Report Generator -->
            <section class="report-generator">
                <h2>Generate Reports</h2>
                <form method="POST" class="report-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="report_type">Report Type</label>
                            <select name="report_type" id="report_type" required>
                                <option value="">Select report type...</option>
                                <option value="occupancy">Occupancy Report</option>
                                <option value="revenue">Revenue Report</option>
                                <option value="maintenance">Maintenance Report</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="start_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" name="end_date" id="end_date" required>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" name="generate_report" class="btn btn-primary">Generate Report</button>
                        </div>
                    </div>
                </form>
            </section>

            <!-- Generated Report Display -->
            <?php if ($reportData && $reportType): ?>
                <section class="generated-report">
                    <h2><?php echo ucfirst($reportType); ?> Report</h2>
                    <p>Period: <?php echo date('M j, Y', strtotime($_POST['start_date'])); ?> - <?php echo date('M j, Y', strtotime($_POST['end_date'])); ?></p>
                    
                    <?php if ($reportType === 'occupancy'): ?>
                        <div class="report-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Total Rooms</th>
                                        <th>Occupied</th>
                                        <th>Available</th>
                                        <th>Occupancy Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $row): ?>
                                        <tr>
                                            <td><?php echo date('M j, Y', strtotime($row['date'])); ?></td>
                                            <td><?php echo $row['total_rooms']; ?></td>
                                            <td><?php echo $row['occupied']; ?></td>
                                            <td><?php echo $row['available']; ?></td>
                                            <td><?php echo round($row['occupancy_rate'], 1); ?>%</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php elseif ($reportType === 'revenue'): ?>
                        <div class="report-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Bookings</th>
                                        <th>Revenue</th>
                                        <th>Average per Booking</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $row): ?>
                                        <tr>
                                            <td><?php echo date('M j, Y', strtotime($row['date'])); ?></td>
                                            <td><?php echo $row['bookings']; ?></td>
                                            <td>$<?php echo number_format($row['revenue'], 2); ?></td>
                                            <td>$<?php echo number_format($row['avg_revenue'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php elseif ($reportType === 'maintenance'): ?>
                        <div class="report-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Open Requests</th>
                                        <th>Completed</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $row): ?>
                                        <tr>
                                            <td><?php echo ucfirst($row['category']); ?></td>
                                            <td><?php echo $row['open_requests']; ?></td>
                                            <td><?php echo $row['completed']; ?></td>
                                            <td><?php echo $row['total']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <!-- Top Performing Rooms -->
            <section class="top-performing-rooms">
                <h2>Top Performing Rooms</h2>
                <div class="rooms-list">
                    <?php foreach ($topPerformingRooms as $room): ?>
                        <div class="room-performance-card">
                            <div class="room-info">
                                <h3><?php echo htmlspecialchars($room['title']); ?></h3>
                                <span class="room-code"><?php echo htmlspecialchars($room['apartment_code']); ?></span>
                            </div>
                            <div class="performance-metrics">
                                <div class="metric">
                                    <span class="label">Revenue:</span>
                                    <span class="value">$<?php echo number_format($room['total_revenue'], 2); ?></span>
                                </div>
                                <div class="metric">
                                    <span class="label">Bookings:</span>
                                    <span class="value"><?php echo $room['total_bookings']; ?></span>
                                </div>
                                <div class="metric">
                                    <span class="label">Occupancy:</span>
                                    <span class="value"><?php echo round($room['occupancy_rate'], 1); ?>%</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>
    </div>

    <script src="dashboard.js"></script>
    <script>
        // Set default dates for report generation
        const today = new Date();
        const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));
        
        document.getElementById('end_date').value = today.toISOString().split('T')[0];
        document.getElementById('start_date').value = thirtyDaysAgo.toISOString().split('T')[0];
        
        // Ensure end date is not before start date
        document.getElementById('start_date').addEventListener('change', function() {
            const startDate = this.value;
            const endDateInput = document.getElementById('end_date');
            if (startDate && endDateInput.value && startDate > endDateInput.value) {
                endDateInput.value = startDate;
            }
        });
        
        document.getElementById('end_date').addEventListener('change', function() {
            const endDate = this.value;
            const startDateInput = document.getElementById('start_date');
            if (endDate && startDateInput.value && endDate < startDateInput.value) {
                startDateInput.value = endDate;
            }
        });
    </script>
</body>
</html>
