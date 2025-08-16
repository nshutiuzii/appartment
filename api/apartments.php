<?php
// =============================================================================
// APARTMENTS API ENDPOINT
// =============================================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../database/config.php';
require_once '../database/ApartmentModel.php';

$apartmentModel = new ApartmentModel();

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $pathParts = explode('/', trim($path, '/'));
    
    // Get the last part of the path (apartment ID or code)
    $identifier = end($pathParts);
    
    switch ($method) {
        case 'GET':
            if ($identifier === 'apartments') {
                // Get all apartments with optional filters
                $filters = [];
                
                if (isset($_GET['status'])) $filters['status'] = $_GET['status'];
                if (isset($_GET['location'])) $filters['location'] = $_GET['location'];
                if (isset($_GET['min_price'])) $filters['min_price'] = (float)$_GET['min_price'];
                if (isset($_GET['max_price'])) $filters['max_price'] = (float)$_GET['max_price'];
                if (isset($_GET['beds'])) $filters['beds'] = (int)$_GET['beds'];
                if (isset($_GET['pet_friendly'])) $filters['pet_friendly'] = $_GET['pet_friendly'] === 'true';
                
                $apartments = $apartmentModel->getAllApartments($filters);
                echo json_encode(['success' => true, 'data' => $apartments]);
                
            } elseif ($identifier === 'available') {
                // Get available apartments only
                $apartments = $apartmentModel->getAvailableApartments();
                echo json_encode(['success' => true, 'data' => $apartments]);
                
            } elseif ($identifier === 'stats') {
                // Get apartment statistics
                $stats = $apartmentModel->getApartmentStats();
                echo json_encode(['success' => true, 'data' => $stats]);
                
            } elseif ($identifier === 'search') {
                // Search apartments
                $searchTerm = $_GET['q'] ?? '';
                if (empty($searchTerm)) {
                    throw new Exception('Search term is required');
                }
                
                $apartments = $apartmentModel->searchApartments($searchTerm);
                echo json_encode(['success' => true, 'data' => $apartments]);
                
            } elseif (is_numeric($identifier)) {
                // Get apartment by ID
                $apartment = $apartmentModel->getApartmentById($identifier);
                if (!$apartment) {
                    throw new Exception('Apartment not found');
                }
                echo json_encode(['success' => true, 'data' => $apartment]);
                
            } else {
                // Get apartment by apartment code
                $apartment = $apartmentModel->getApartmentByCode($identifier);
                if (!$apartment) {
                    throw new Exception('Apartment not found');
                }
                echo json_encode(['success' => true, 'data' => $apartment]);
            }
            break;
            
        case 'POST':
            // Create new apartment
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Invalid JSON input');
            }
            
            // Validate required fields
            $requiredFields = ['apartment_code', 'title', 'description', 'price', 'beds', 'baths'];
            foreach ($requiredFields as $field) {
                if (empty($input[$field])) {
                    throw new Exception("Missing required field: $field");
                }
            }
            
            $apartmentId = $apartmentModel->createApartment($input);
            echo json_encode(['success' => true, 'data' => ['id' => $apartmentId]]);
            break;
            
        case 'PUT':
            // Update apartment
            if (!is_numeric($identifier)) {
                throw new Exception('Invalid apartment ID');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Invalid JSON input');
            }
            
            $result = $apartmentModel->updateApartment($identifier, $input);
            echo json_encode(['success' => true, 'data' => ['updated' => $result]]);
            break;
            
        case 'DELETE':
            // Delete apartment
            if (!is_numeric($identifier)) {
                throw new Exception('Invalid apartment ID');
            }
            
            $result = $apartmentModel->deleteApartment($identifier);
            echo json_encode(['success' => true, 'data' => ['deleted' => $result]]);
            break;
            
        default:
            throw new Exception('Method not allowed');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>
