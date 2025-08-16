<?php
// =============================================================================
// AMENITIES API ENDPOINT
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

class AmenityAPI {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Get all amenities
    public function getAllAmenities($filters = []) {
        $sql = "SELECT * FROM amenities WHERE 1=1";
        $params = [];
        
        // Apply filters
        if (!empty($filters['category'])) {
            $sql .= " AND category = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['is_active'])) {
            $sql .= " AND is_active = ?";
            $params[] = $filters['is_active'];
        }
        
        $sql .= " ORDER BY name ASC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Get amenity by ID
    public function getAmenityById($id) {
        $sql = "SELECT * FROM amenities WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    // Create new amenity
    public function createAmenity($data) {
        $sql = "INSERT INTO amenities (name, category, icon, description, is_active) 
                VALUES (?, ?, ?, ?, ?)";
        
        $params = [
            $data['name'],
            $data['category'],
            $data['icon'] ?? null,
            $data['description'] ?? null,
            $data['is_active'] ?? true
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    // Update amenity
    public function updateAmenity($id, $data) {
        $sql = "UPDATE amenities SET 
                name = ?, category = ?, icon = ?, description = ?, is_active = ?
                WHERE id = ?";
        
        $params = [
            $data['name'],
            $data['category'],
            $data['icon'] ?? null,
            $data['description'] ?? null,
            $data['is_active'] ?? true,
            $id
        ];
        
        return $this->db->execute($sql, $params);
    }
    
    // Delete amenity
    public function deleteAmenity($id) {
        // Check if amenity is used by any apartments
        $usageCheck = $this->db->fetch(
            "SELECT COUNT(*) as count FROM apartment_amenities WHERE amenity_id = ?",
            [$id]
        );
        
        if ($usageCheck['count'] > 0) {
            throw new Exception("Cannot delete amenity: it is currently used by apartments");
        }
        
        $sql = "DELETE FROM amenities WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    // Get amenities by category
    public function getAmenitiesByCategory($category) {
        $sql = "SELECT * FROM amenities WHERE category = ? AND is_active = TRUE ORDER BY name ASC";
        return $this->db->fetchAll($sql, [$category]);
    }
    
    // Get amenity statistics
    public function getAmenityStats() {
        $sql = "SELECT 
                    COUNT(*) as total_amenities,
                    SUM(CASE WHEN is_active = TRUE THEN 1 ELSE 0 END) as active_amenities,
                    SUM(CASE WHEN category = 'building' THEN 1 ELSE 0 END) as building_amenities,
                    SUM(CASE WHEN category = 'apartment' THEN 1 ELSE 0 END) as apartment_amenities,
                    SUM(CASE WHEN category = 'outdoor' THEN 1 ELSE 0 END) as outdoor_amenities
                FROM amenities";
        
        return $this->db->fetch($sql);
    }
}

// Initialize API
$amenityAPI = new AmenityAPI();

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $pathParts = explode('/', trim($path, '/'));
    
    // Get the last part of the path (amenity ID)
    $identifier = end($pathParts);
    
    switch ($method) {
        case 'GET':
            if ($identifier === 'amenities') {
                // Get all amenities with optional filters
                $filters = [];
                
                if (isset($_GET['category'])) $filters['category'] = $_GET['category'];
                if (isset($_GET['is_active'])) $filters['is_active'] = $_GET['is_active'] === 'true';
                
                $amenities = $amenityAPI->getAllAmenities($filters);
                echo json_encode(['success' => true, 'data' => $amenities]);
                
            } elseif ($identifier === 'stats') {
                // Get amenity statistics
                $stats = $amenityAPI->getAmenityStats();
                echo json_encode(['success' => true, 'data' => $stats]);
                
            } elseif (is_numeric($identifier)) {
                // Get amenity by ID
                $amenity = $amenityAPI->getAmenityById($identifier);
                if (!$amenity) {
                    throw new Exception('Amenity not found');
                }
                echo json_encode(['success' => true, 'data' => $amenity]);
                
            } else {
                // Get amenities by category
                $amenities = $amenityAPI->getAmenitiesByCategory($identifier);
                echo json_encode(['success' => true, 'data' => $amenities]);
            }
            break;
            
        case 'POST':
            // Create new amenity
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Invalid JSON input');
            }
            
            // Validate required fields
            if (empty($input['name']) || empty($input['category'])) {
                throw new Exception('Name and category are required');
            }
            
            $amenityId = $amenityAPI->createAmenity($input);
            echo json_encode(['success' => true, 'data' => ['id' => $amenityId]]);
            break;
            
        case 'PUT':
            // Update amenity
            if (!is_numeric($identifier)) {
                throw new Exception('Invalid amenity ID');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                throw new Exception('Invalid JSON input');
            }
            
            $result = $amenityAPI->updateAmenity($identifier, $input);
            echo json_encode(['success' => true, 'data' => ['updated' => $result]]);
            break;
            
        case 'DELETE':
            // Delete amenity
            if (!is_numeric($identifier)) {
                throw new Exception('Invalid amenity ID');
            }
            
            $result = $amenityAPI->deleteAmenity($identifier);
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
