<?php
// =============================================================================
// AMENITY MODEL CLASS
// =============================================================================

require_once 'config.php';

class AmenityModel {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Get all active amenities
    public function getAllAmenities() {
        $sql = "SELECT * FROM amenities WHERE is_active = TRUE ORDER BY name ASC";
        return $this->db->fetchAll($sql);
    }
    
    // Get amenities by category
    public function getAmenitiesByCategory($category) {
        $sql = "SELECT * FROM amenities WHERE category = ? AND is_active = TRUE ORDER BY name ASC";
        return $this->db->fetchAll($sql, [$category]);
    }
    
    // Get premium amenities (building amenities for display)
    public function getPremiumAmenities($limit = 6) {
        $sql = "SELECT * FROM amenities WHERE category = 'building' AND is_active = TRUE ORDER BY name ASC LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Get amenity by ID
    public function getAmenityById($id) {
        $sql = "SELECT * FROM amenities WHERE id = ? AND is_active = TRUE";
        return $this->db->fetch($sql, [$id]);
    }
    
    // Get amenities for a specific apartment
    public function getApartmentAmenities($apartmentId) {
        $sql = "SELECT am.* FROM amenities am
                INNER JOIN apartment_amenities aa ON am.id = aa.amenity_id
                WHERE aa.apartment_id = ? AND am.is_active = TRUE
                ORDER BY am.name ASC";
        return $this->db->fetchAll($sql, [$apartmentId]);
    }
    
    // Create new amenity
    public function createAmenity($data) {
        $sql = "INSERT INTO amenities (name, category, icon, description, is_active) VALUES (?, ?, ?, ?, ?)";
        return $this->db->execute($sql, [
            $data['name'],
            $data['category'],
            $data['icon'] ?? null,
            $data['description'] ?? null,
            $data['is_active'] ?? true
        ]);
    }
    
    // Update amenity
    public function updateAmenity($id, $data) {
        $sql = "UPDATE amenities SET name = ?, category = ?, icon = ?, description = ?, is_active = ? WHERE id = ?";
        return $this->db->execute($sql, [
            $data['name'],
            $data['category'],
            $data['icon'] ?? null,
            $data['description'] ?? null,
            $data['is_active'] ?? true,
            $id
        ]);
    }
    
    // Delete amenity (soft delete by setting is_active to false)
    public function deleteAmenity($id) {
        $sql = "UPDATE amenities SET is_active = FALSE WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    // Get amenity statistics
    public function getAmenityStats() {
        $sql = "SELECT 
                    category,
                    COUNT(*) as total,
                    SUM(CASE WHEN is_active = TRUE THEN 1 ELSE 0 END) as active
                FROM amenities 
                GROUP BY category";
        return $this->db->fetchAll($sql);
    }
}
?>
