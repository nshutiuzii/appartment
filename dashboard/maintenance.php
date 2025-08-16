<?php
session_start();
require_once '../database/config.php';
require_once '../database/MaintenanceModel.php';
require_once '../database/ApartmentModel.php';

// Initialize models
$maintenanceModel = new MaintenanceModel();
$apartmentModel = new ApartmentModel();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                try {
                    $maintenanceData = [
                        'apartment_id' => $_POST['apartment_id'] ?: null,
                        'tenant_id' => $_POST['tenant_id'] ?: null,
                        'reported_by' => 1, // Assuming current user ID
                        'title' => $_POST['title'],
                        'description' => $_POST['description'],
                        'priority' => $_POST['priority'],
                        'status' => 'open',
                        'category' => $_POST['category'],
                        'scheduled_date' => $_POST['scheduled_date'] ?: null,
                        'notes' => $_POST['notes']
                    ];
                    
                    $maintenanceModel->createMaintenanceRequest($maintenanceData);
                    $message = 'Maintenance request created successfully!';
                    $messageType = 'success';
                } catch (Exception $e) {
                    $message = 'Error creating maintenance request: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
                
            case 'update':
                try {
                    $maintenanceData = [
                        'title' => $_POST['title'],
                        'description' => $_POST['description'],
                        'priority' => $_POST['priority'],
                        'status' => $_POST['status'],
                        'category' => $_POST['category'],
                        'scheduled_date' => $_POST['scheduled_date'] ?: null,
                        'assigned_to' => $_POST['assigned_to'] ?: null,
                        'notes' => $_POST['notes']
                    ];
                    
                    $maintenanceModel->updateMaintenanceRequest($_POST['id'], $maintenanceData);
                    $message = 'Maintenance request updated successfully!';
                    $messageType = 'success';
                } catch (Exception $e) {
                    $message = 'Error updating maintenance request: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
                
            case 'delete':
                try {
                    $maintenanceModel->deleteMaintenanceRequest($_POST['id']);
                    $message = 'Maintenance request deleted successfully!';
                    $messageType = 'success';
                } catch (Exception $e) {
                    $message = 'Error deleting maintenance request: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
        }
    }
}

// Get all maintenance requests
$maintenanceRequests = $maintenanceModel->getAllMaintenanceRequests();
$apartments = $apartmentModel->getAllApartments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance - Apartment Management Dashboard</title>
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
                        <li class="nav-item active">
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
                <h1>Maintenance Management</h1>
                <button class="btn btn-primary" onclick="openCreateModal()">+ New Maintenance Request</button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Maintenance Requests -->
            <div class="maintenance-requests">
                <h2>Maintenance Requests</h2>
                
                <?php if (empty($maintenanceRequests)): ?>
                    <div class="no-data">
                        <p>No maintenance requests found.</p>
                    </div>
                <?php else: ?>
                    <div class="requests-grid">
                        <?php foreach ($maintenanceRequests as $request): ?>
                            <div class="request-card priority-<?php echo $request['priority']; ?>">
                                <div class="request-header">
                                    <h3><?php echo htmlspecialchars($request['title']); ?></h3>
                                    <span class="request-id">#<?php echo $request['id']; ?></span>
                                </div>
                                
                                <div class="request-details">
                                    <div class="detail-item">
                                        <span class="label">Category:</span>
                                        <span class="value"><?php echo ucfirst($request['category']); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Priority:</span>
                                        <span class="priority-badge priority-<?php echo $request['priority']; ?>">
                                            <?php echo ucfirst($request['priority']); ?>
                                        </span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="label">Status:</span>
                                        <span class="status-badge status-<?php echo $request['status']; ?>">
                                            <?php echo ucfirst($request['status']); ?>
                                        </span>
                                    </div>
                                    <?php if ($request['apartment_code']): ?>
                                        <div class="detail-item">
                                            <span class="label">Room:</span>
                                            <span class="value"><?php echo htmlspecialchars($request['apartment_code']); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="detail-item">
                                        <span class="label">Reported:</span>
                                        <span class="value"><?php echo date('M j, Y', strtotime($request['created_at'])); ?></span>
                                    </div>
                                </div>
                                
                                <div class="request-description">
                                    <p><?php echo htmlspecialchars($request['description']); ?></p>
                                </div>
                                
                                <div class="request-actions">
                                    <button class="btn btn-secondary" onclick="editRequest(<?php echo htmlspecialchars(json_encode($request)); ?>)">Edit</button>
                                    <button class="btn btn-danger" onclick="deleteRequest(<?php echo $request['id']; ?>)">Delete</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Create/Edit Maintenance Request Modal -->
    <div id="maintenanceModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">New Maintenance Request</h2>
            
            <form id="maintenanceForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="requestId">
                
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Category *</label>
                        <select id="category" name="category" required>
                            <option value="plumbing">Plumbing</option>
                            <option value="electrical">Electrical</option>
                            <option value="hvac">HVAC</option>
                            <option value="appliance">Appliance</option>
                            <option value="structural">Structural</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority">Priority *</label>
                        <select id="priority" name="priority" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="apartment_id">Room (Optional)</label>
                        <select id="apartment_id" name="apartment_id">
                            <option value="">Select a room...</option>
                            <?php foreach ($apartments as $apartment): ?>
                                <option value="<?php echo $apartment['id']; ?>">
                                    <?php echo htmlspecialchars($apartment['apartment_code'] . ' - ' . $apartment['title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="scheduled_date">Scheduled Date (Optional)</label>
                        <input type="date" id="scheduled_date" name="scheduled_date">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="notes">Additional Notes</label>
                    <textarea id="notes" name="notes" rows="2"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Request</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h2>Confirm Delete</h2>
            <p>Are you sure you want to delete this maintenance request? This action cannot be undone.</p>
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" id="deleteRequestId">
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script src="dashboard.js"></script>
    <script>
        // Modal functionality
        const modal = document.getElementById('maintenanceModal');
        const deleteModal = document.getElementById('deleteModal');
        const closeBtn = document.querySelector('.close');
        
        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'New Maintenance Request';
            document.getElementById('formAction').value = 'create';
            document.getElementById('maintenanceForm').reset();
            modal.style.display = 'block';
        }
        
        function editRequest(request) {
            document.getElementById('modalTitle').textContent = 'Edit Maintenance Request';
            document.getElementById('formAction').value = 'update';
            document.getElementById('requestId').value = request.id;
            document.getElementById('title').value = request.title;
            document.getElementById('description').value = request.description;
            document.getElementById('category').value = request.category;
            document.getElementById('priority').value = request.priority;
            document.getElementById('apartment_id').value = request.apartment_id || '';
            document.getElementById('scheduled_date').value = request.scheduled_date || '';
            document.getElementById('notes').value = request.notes || '';
            modal.style.display = 'block';
        }
        
        function deleteRequest(id) {
            document.getElementById('deleteRequestId').value = id;
            deleteModal.style.display = 'block';
        }
        
        function closeModal() {
            modal.style.display = 'none';
        }
        
        function closeDeleteModal() {
            deleteModal.style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target === modal) {
                closeModal();
            }
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        }
        
        // Close modal when clicking X
        closeBtn.onclick = closeModal;
    </script>
</body>
</html>
