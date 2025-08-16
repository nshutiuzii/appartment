<?php
// =============================================================================
// APARTMENT MODEL CLASS
// =============================================================================

require_once 'config.php';

class ApartmentModel {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Get all apartments with optional filters
    public function getAllApartments($filters = []) {
        $sql = "SELECT a.*, 
                       GROUP_CONCAT(DISTINCT am.name) as amenities_list
                FROM apartments a
                LEFT JOIN apartment_amenities aa ON a.id = aa.apartment_id
                LEFT JOIN amenities am ON aa.amenity_id = am.id
                WHERE 1=1";
        
        $params = [];
        
        // Apply filters
        if (!empty($filters['status'])) {
            $sql .= " AND a.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['location'])) {
            $sql .= " AND a.location = ?";
            $params[] = $filters['location'];
        }
        
        if (!empty($filters['min_price'])) {
            $sql .= " AND a.price >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND a.price <= ?";
            $params[] = $filters['max_price'];
        }
        
        if (!empty($filters['beds'])) {
            $sql .= " AND a.beds >= ?";
            $params[] = $filters['beds'];
        }
        
        if (!empty($filters['pet_friendly'])) {
            $sql .= " AND a.pet_friendly = ?";
            $params[] = $filters['pet_friendly'];
        }
        
        $sql .= " GROUP BY a.id ORDER BY a.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Get apartment by ID
    public function getApartmentById($id) {
        $sql = "SELECT a.*, 
                       GROUP_CONCAT(DISTINCT am.name) as amenities_list
                FROM apartments a
                LEFT JOIN apartment_amenities aa ON a.id = aa.apartment_id
                LEFT JOIN amenities am ON aa.amenity_id = am.id
                WHERE a.id = ?
                GROUP BY a.id";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    // Get apartment by apartment code
    public function getApartmentByCode($code) {
        $sql = "SELECT a.*, 
                       GROUP_CONCAT(DISTINCT am.name) as amenities_list
                FROM apartments a
                LEFT JOIN apartment_amenities aa ON a.id = aa.apartment_id
                LEFT JOIN amenities am ON aa.amenity_id = am.id
                WHERE a.apartment_code = ?
                GROUP BY a.id";
        
        return $this->db->fetch($sql, [$code]);
    }
    
    // Create new apartment
    public function createApartment($data) {
        try {
            $this->db->beginTransaction();
            
            $sql = "INSERT INTO apartments (apartment_code, title, description, price, beds, baths, sqft, location, badge, floor_plan, pet_friendly, utilities, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $params = [
                $data['apartment_code'],
                $data['title'],
                $data['description'],
                $data['price'],
                $data['beds'],
                $data['baths'],
                $data['sqft'],
                $data['location'],
                $data['badge'] ?? null,
                $data['floor_plan'] ?? null,
                $data['pet_friendly'] ?? false,
                $data['utilities'] ?? null,
                $data['status'] ?? 'available'
            ];
            
            $this->db->execute($sql, $params);
            $apartmentId = $this->db->lastInsertId();
            
            // Add amenities if provided
            if (!empty($data['amenities'])) {
                $this->addApartmentAmenities($apartmentId, $data['amenities']);
            }
            
            // Add images if provided
            if (!empty($data['images'])) {
                $this->addApartmentImages($apartmentId, $data['images']);
            }
            
            $this->db->commit();
            return $apartmentId;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Update apartment
    public function updateApartment($id, $data) {
        try {
            $this->db->beginTransaction();
            
            $sql = "UPDATE apartments SET 
                    apartment_code = ?, title = ?, description = ?, price = ?, 
                    beds = ?, baths = ?, sqft = ?, location = ?, badge = ?, 
                    floor_plan = ?, pet_friendly = ?, utilities = ?, status = ?,
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?";
            
            $params = [
                $data['apartment_code'],
                $data['title'],
                $data['description'],
                $data['price'],
                $data['beds'],
                $data['baths'],
                $data['sqft'],
                $data['location'],
                $data['badge'] ?? null,
                $data['floor_plan'] ?? null,
                $data['pet_friendly'] ?? false,
                $data['utilities'] ?? null,
                $data['status'] ?? 'available',
                $id
            ];
            
            $this->db->execute($sql, $params);
            
            // Update amenities if provided
            if (isset($data['amenities'])) {
                $this->updateApartmentAmenities($id, $data['amenities']);
            }
            
            // Update images if provided
            if (isset($data['images'])) {
                $this->updateApartmentImages($id, $data['images']);
            }
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Delete apartment
    public function deleteApartment($id) {
        $sql = "DELETE FROM apartments WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    // Get available apartments
    public function getAvailableApartments() {
        return $this->getAllApartments(['status' => 'available']);
    }
    
    // Get apartments by location
    public function getApartmentsByLocation($location) {
        return $this->getAllApartments(['location' => $location]);
    }
    
    // Search apartments
    public function searchApartments($searchTerm) {
        $sql = "SELECT a.*, 
                       GROUP_CONCAT(DISTINCT am.name) as amenities_list,
                       GROUP_CONCAT(DISTINCT i.filename) as images_list
                FROM apartments a
                LEFT JOIN apartment_amenities aa ON a.id = aa.apartment_id
                LEFT JOIN amenities am ON aa.amenity_id = am.id
                LEFT JOIN images i ON a.id = i.apartment_id
                WHERE a.title LIKE ? OR a.description LIKE ? OR a.location LIKE ?
                GROUP BY a.id ORDER BY a.created_at DESC";
        
        $searchParam = "%$searchTerm%";
        return $this->db->fetchAll($sql, [$searchParam, $searchParam, $searchParam]);
    }
    
    // Add amenities to apartment
    private function addApartmentAmenities($apartmentId, $amenities) {
        // First remove existing amenities
        $this->db->execute("DELETE FROM apartment_amenities WHERE apartment_id = ?", [$apartmentId]);
        
        // Add new amenities
        foreach ($amenities as $amenityName) {
            $amenityId = $this->getAmenityIdByName($amenityName);
            if ($amenityId) {
                $this->db->execute(
                    "INSERT INTO apartment_amenities (apartment_id, amenity_id) VALUES (?, ?)",
                    [$apartmentId, $amenityId]
                );
            }
        }
    }
    
    // Update apartment amenities
    private function updateApartmentAmenities($apartmentId, $amenities) {
        $this->addApartmentAmenities($apartmentId, $amenities);
    }
    
    // Add images to apartment
    private function addApartmentImages($apartmentId, $images) {
        // First remove existing images
        $this->db->execute("DELETE FROM images WHERE apartment_id = ?", [$apartmentId]);
        
        // Add new images
        foreach ($images as $index => $image) {
            $isPrimary = ($index === 0) ? 1 : 0;
            $this->db->execute(
                "INSERT INTO images (apartment_id, filename, sort_order, is_primary) VALUES (?, ?, ?, ?)",
                [$apartmentId, $image, $index, $isPrimary]
            );
        }
    }
    
    // Update apartment images
    private function updateApartmentImages($apartmentId, $images) {
        $this->addApartmentImages($apartmentId, $images);
    }
    
    // Get amenity ID by name
    private function getAmenityIdByName($name) {
        $result = $this->db->fetch("SELECT id FROM amenities WHERE name = ?", [$name]);
        return $result ? $result['id'] : null;
    }
    
    // Get apartment statistics
    public function getApartmentStats() {
        $sql = "SELECT 
                    COUNT(*) as total_apartments,
                    SUM(CASE WHEN status = 'available' THEN 1 ELSE 0 END) as available_apartments,
                    SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) as occupied_apartments,
                    SUM(CASE WHEN status = 'maintenance' THEN 1 ELSE 0 END) as maintenance_apartments,
                    AVG(price) as average_price,
                    MIN(price) as min_price,
                    MAX(price) as max_price
                FROM apartments";
        
        return $this->db->fetch($sql);
    }
    
    // Get total apartments count
    public function getTotalApartments() {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM apartments");
        return $result ? $result['count'] : 0;
    }
    
    // Get available apartments count
    public function getAvailableApartments() {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM apartments WHERE status = 'available'");
        return $result ? $result['count'] : 0;
    }
    
    // Get occupied apartments count
    public function getOccupiedApartments() {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM apartments WHERE status = 'occupied'");
        return $result ? $result['count'] : 0;
    }
    
    // Get maintenance apartments count
    public function getMaintenanceApartments() {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM apartments WHERE status = 'maintenance'");
        return $result ? $result['count'] : 0;
    }
    
    // Get reserved apartments count
    public function getReservedRooms() {
        $result = $this->db->fetch("SELECT COUNT(*) as count FROM apartments WHERE status = 'reserved'");
        return $result ? $result['count'] : 0;
    }
    
    // Get occupancy rate
    public function getOccupancyRate() {
        $result = $this->db->fetch("SELECT 
            ROUND((SUM(CASE WHEN status = 'occupied' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1) as rate
            FROM apartments");
        return $result ? $result['rate'] : 0;
    }
    
    // Get available apartments for selection (returns full apartment data)
    public function getAvailableApartments() {
        $sql = "SELECT * FROM apartments WHERE status = 'available' ORDER BY apartment_code";
        return $this->db->fetchAll($sql);
    }
    
    // Get top performing rooms
    public function getTopPerformingRooms($limit = 5) {
        $sql = "SELECT 
                    a.id, a.apartment_code, a.title, a.price,
                    COUNT(b.id) as total_bookings,
                    SUM(b.total_amount) as total_revenue,
                    ROUND((SUM(CASE WHEN b.status = 'confirmed' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1) as occupancy_rate
                FROM apartments a
                LEFT JOIN bookings b ON a.id = b.apartment_id
                GROUP BY a.id
                ORDER BY total_revenue DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Update apartment status
    public function updateApartmentStatus($apartmentId, $status) {
        $sql = "UPDATE apartments SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $this->db->execute($sql, [$status, $apartmentId]);
    }
}
?>
