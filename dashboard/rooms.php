<?php
session_start();
require_once '../database/config.php';
require_once '../database/ApartmentModel.php';

// Initialize model
$apartmentModel = new ApartmentModel();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                try {
                    $apartmentData = [
                        'apartment_code' => $_POST['apartment_code'],
                        'title' => $_POST['title'],
                        'description' => $_POST['description'],
                        'price' => $_POST['price'],
                        'beds' => $_POST['beds'],
                        'baths' => $_POST['baths'],
                        'sqft' => $_POST['sqft'],
                        'location' => $_POST['location'],
                        'status' => $_POST['status']
                    ];
                    
                    $apartmentModel->createApartment($apartmentData);
                    $message = 'Room created successfully!';
                    $messageType = 'success';
                } catch (Exception $e) {
                    $message = 'Error creating room: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
                
            case 'update':
                try {
                    $apartmentData = [
                        'title' => $_POST['title'],
                        'description' => $_POST['description'],
                        'price' => $_POST['price'],
                        'beds' => $_POST['beds'],
                        'baths' => $_POST['baths'],
                        'sqft' => $_POST['sqft'],
                        'location' => $_POST['location'],
                        'status' => $_POST['status']
                    ];
                    
                    $apartmentModel->updateApartment($_POST['id'], $apartmentData);
                    $message = 'Room updated successfully!';
                    $messageType = 'success';
                } catch (Exception $e) {
                    $message = 'Error updating room: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
                
            case 'delete':
                try {
                    $apartmentModel->deleteApartment($_POST['id']);
                    $message = 'Room deleted successfully!';
                    $messageType = 'success';
                } catch (Exception $e) {
                    $message = 'Error deleting room: ' . $e->getMessage();
                    $messageType = 'error';
                }
                break;
        }
    }
}

// Get all apartments for display
$apartments = $apartmentModel->getAllApartments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms Management - Apartment Dashboard</title>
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
                        <li class="nav-item active">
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

        <!-- Main Content -->
        <main class="main-content">
            <div class="content-header">
                <h1>Rooms Management</h1>
                <button class="btn btn-primary" onclick="openCreateModal()">+ Add New Room</button>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Rooms Grid -->
            <div class="rooms-grid">
                <?php foreach ($apartments as $apartment): ?>
                    <div class="room-card">
                        <div class="room-header">
                            <h3><?php echo htmlspecialchars($apartment['title']); ?></h3>
                            <span class="room-code"><?php echo htmlspecialchars($apartment['apartment_code']); ?></span>
                        </div>
                        
                        <div class="room-details">
                            <div class="detail-item">
                                <span class="label">Price:</span>
                                <span class="value">$<?php echo number_format($apartment['price'], 2); ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Beds:</span>
                                <span class="value"><?php echo $apartment['beds']; ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Baths:</span>
                                <span class="value"><?php echo $apartment['baths']; ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="label">Status:</span>
                                <span class="status-badge status-<?php echo $apartment['status']; ?>">
                                    <?php echo ucfirst($apartment['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="room-actions">
                            <button class="btn btn-secondary" onclick="editRoom(<?php echo htmlspecialchars(json_encode($apartment)); ?>)">Edit</button>
                            <button class="btn btn-danger" onclick="deleteRoom(<?php echo $apartment['id']; ?>)">Delete</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>

    <!-- Create/Edit Room Modal -->
    <div id="roomModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Add New Room</h2>
            
            <form id="roomForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="roomId">
                
                <div class="form-group">
                    <label for="apartment_code">Room Code</label>
                    <input type="text" id="apartment_code" name="apartment_code" required>
                </div>
                
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" id="price" name="price" step="0.01" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="beds">Beds</label>
                        <input type="number" id="beds" name="beds" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="baths">Baths</label>
                        <input type="number" id="baths" name="baths" min="1" step="0.5" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="sqft">Square Feet</label>
                        <input type="number" id="sqft" name="sqft" min="0">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="reserved">Reserved</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Room</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h2>Confirm Delete</h2>
            <p>Are you sure you want to delete this room? This action cannot be undone.</p>
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" id="deleteRoomId">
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
        const modal = document.getElementById('roomModal');
        const deleteModal = document.getElementById('deleteModal');
        const closeBtn = document.querySelector('.close');
        
        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Add New Room';
            document.getElementById('formAction').value = 'create';
            document.getElementById('roomForm').reset();
            modal.style.display = 'block';
        }
        
        function editRoom(apartment) {
            document.getElementById('modalTitle').textContent = 'Edit Room';
            document.getElementById('formAction').value = 'update';
            document.getElementById('roomId').value = apartment.id;
            document.getElementById('apartment_code').value = apartment.apartment_code;
            document.getElementById('title').value = apartment.title;
            document.getElementById('description').value = apartment.description;
            document.getElementById('price').value = apartment.price;
            document.getElementById('beds').value = apartment.beds;
            document.getElementById('baths').value = apartment.baths;
            document.getElementById('sqft').value = apartment.sqft;
            document.getElementById('location').value = apartment.location;
            document.getElementById('status').value = apartment.status;
            modal.style.display = 'block';
        }
        
        function deleteRoom(id) {
            document.getElementById('deleteRoomId').value = id;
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
