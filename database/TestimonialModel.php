<?php
// =============================================================================
// TESTIMONIAL MODEL CLASS
// =============================================================================

require_once 'config.php';

class TestimonialModel {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Get all active testimonials
    public function getAllTestimonials() {
        $sql = "SELECT * FROM testimonials WHERE is_active = TRUE ORDER BY rating DESC, created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    // Get featured testimonials for homepage
    public function getFeaturedTestimonials($limit = 3) {
        $sql = "SELECT * FROM testimonials WHERE is_active = TRUE AND is_featured = TRUE ORDER BY rating DESC, created_at DESC LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Get testimonials by rating
    public function getTestimonialsByRating($rating, $limit = 10) {
        $sql = "SELECT * FROM testimonials WHERE rating >= ? AND is_active = TRUE ORDER BY created_at DESC LIMIT ?";
        return $this->db->fetchAll($sql, [$rating, $limit]);
    }
    
    // Get testimonial by ID
    public function getTestimonialById($id) {
        $sql = "SELECT * FROM testimonials WHERE id = ? AND is_active = TRUE";
        return $this->db->fetch($sql, [$id]);
    }
    
    // Create new testimonial
    public function createTestimonial($data) {
        $sql = "INSERT INTO testimonials (resident_name, apartment_type, rating, testimonial_text, is_featured, is_active) 
                VALUES (?, ?, ?, ?, ?, ?)";
        return $this->db->execute($sql, [
            $data['resident_name'],
            $data['apartment_type'] ?? null,
            $data['rating'],
            $data['testimonial_text'],
            $data['is_featured'] ?? false,
            $data['is_active'] ?? true
        ]);
    }
    
    // Update testimonial
    public function updateTestimonial($id, $data) {
        $sql = "UPDATE testimonials SET resident_name = ?, apartment_type = ?, rating = ?, testimonial_text = ?, is_featured = ?, is_active = ? WHERE id = ?";
        return $this->db->execute($sql, [
            $data['resident_name'],
            $data['apartment_type'] ?? null,
            $data['rating'],
            $data['testimonial_text'],
            $data['is_featured'] ?? false,
            $data['is_active'] ?? true,
            $id
        ]);
    }
    
    // Delete testimonial (soft delete)
    public function deleteTestimonial($id) {
        $sql = "UPDATE testimonials SET is_active = FALSE WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    // Get testimonial statistics
    public function getTestimonialStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    AVG(rating) as average_rating,
                    COUNT(CASE WHEN is_featured = TRUE THEN 1 END) as featured_count
                FROM testimonials 
                WHERE is_active = TRUE";
        return $this->db->fetch($sql);
    }
    
    // Get random testimonial
    public function getRandomTestimonial() {
        $sql = "SELECT * FROM testimonials WHERE is_active = TRUE ORDER BY RAND() LIMIT 1";
        return $this->db->fetch($sql);
    }
}
?>
