<?php
// =============================================================================
// CONTACT MODEL CLASS
// =============================================================================

require_once 'config.php';

class ContactModel {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Create new contact submission
    public function createContactSubmission($data) {
        $sql = "INSERT INTO contact_submissions (name, email, phone, message, preferred_contact, tour_type, move_in_date, status, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['message'],
            $data['preferred_contact'] ?? 'email',
            $data['tour_type'] ?? 'in_person',
            $data['move_in_date'] ?? null,
            $data['status'] ?? 'new',
            $data['notes'] ?? null
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    // Get contact submission by ID
    public function getContactSubmissionById($id) {
        $sql = "SELECT cs.*, 
                       u.first_name as assigned_to_name, u.last_name as assigned_to_last_name
                FROM contact_submissions cs
                LEFT JOIN users u ON cs.assigned_to = u.id
                WHERE cs.id = ?";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    // Get all contact submissions with filters
    public function getAllContactSubmissions($filters = []) {
        $sql = "SELECT cs.*, 
                       u.first_name as assigned_to_name, u.last_name as assigned_to_last_name
                FROM contact_submissions cs
                LEFT JOIN users u ON cs.assigned_to = u.id
                WHERE 1=1";
        
        $params = [];
        
        // Apply filters
        if (!empty($filters['status'])) {
            $sql .= " AND cs.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['assigned_to'])) {
            $sql .= " AND cs.assigned_to = ?";
            $params[] = $filters['assigned_to'];
        }
        
        if (!empty($filters['tour_type'])) {
            $sql .= " AND cs.tour_type = ?";
            $params[] = $filters['tour_type'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND cs.created_at >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND cs.created_at <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (cs.name LIKE ? OR cs.email LIKE ? OR cs.message LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $sql .= " ORDER BY cs.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Update contact submission
    public function updateContactSubmission($id, $data) {
        $sql = "UPDATE contact_submissions SET 
                name = ?, email = ?, phone = ?, message = ?, 
                preferred_contact = ?, tour_type = ?, move_in_date = ?, 
                status = ?, assigned_to = ?, notes = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";
        
        $params = [
            $data['name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['message'],
            $data['preferred_contact'],
            $data['tour_type'],
            $data['move_in_date'] ?? null,
            $data['status'],
            $data['assigned_to'] ?? null,
            $data['notes'] ?? null,
            $id
        ];
        
        return $this->db->execute($sql, $params);
    }
    
    // Update contact submission status
    public function updateContactStatus($id, $status) {
        $sql = "UPDATE contact_submissions SET 
                status = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?";
        
        return $this->db->execute($sql, [$status, $id]);
    }
    
    // Assign contact submission to staff
    public function assignContactSubmission($id, $assignedTo) {
        $sql = "UPDATE contact_submissions SET 
                assigned_to = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?";
        
        return $this->db->execute($sql, [$assignedTo, $id]);
    }
    
    // Get contact submission statistics
    public function getContactStats() {
        $sql = "SELECT 
                    COUNT(*) as total_submissions,
                    SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_submissions,
                    SUM(CASE WHEN status = 'contacted' THEN 1 ELSE 0 END) as contacted_submissions,
                    SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled_submissions,
                    SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted_submissions,
                    SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) as closed_submissions,
                    SUM(CASE WHEN tour_type = 'virtual' THEN 1 ELSE 0 END) as virtual_tours,
                    SUM(CASE WHEN tour_type = 'in_person' THEN 1 ELSE 0 END) as in_person_tours,
                    AVG(CASE WHEN status IN ('contacted', 'scheduled', 'converted') 
                             THEN TIMESTAMPDIFF(HOUR, created_at, updated_at) 
                        END) as avg_response_time_hours
                FROM contact_submissions";
        
        return $this->db->fetch($sql);
    }
    
    // Get contact submissions by status
    public function getContactSubmissionsByStatus() {
        $sql = "SELECT 
                    status,
                    COUNT(*) as count,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as last_7_days,
                    COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) as last_30_days
                FROM contact_submissions 
                GROUP BY status 
                ORDER BY count DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get contact submissions by tour type
    public function getContactSubmissionsByTourType() {
        $sql = "SELECT 
                    tour_type,
                    COUNT(*) as count,
                    COUNT(CASE WHEN status = 'converted' THEN 1 END) as converted_count,
                    ROUND((COUNT(CASE WHEN status = 'converted' THEN 1 END) / COUNT(*)) * 100, 2) as conversion_rate
                FROM contact_submissions 
                GROUP BY tour_type";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get recent contact submissions
    public function getRecentContactSubmissions($limit = 10) {
        $sql = "SELECT cs.*, 
                       u.first_name as assigned_to_name, u.last_name as assigned_to_last_name
                FROM contact_submissions cs
                LEFT JOIN users u ON cs.assigned_to = u.id
                ORDER BY cs.created_at DESC 
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Get unassigned contact submissions
    public function getUnassignedContactSubmissions() {
        $sql = "SELECT * FROM contact_submissions 
                WHERE assigned_to IS NULL AND status = 'new'
                ORDER BY created_at ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get contact submissions for specific staff member
    public function getContactSubmissionsForStaff($staffId) {
        $sql = "SELECT * FROM contact_submissions 
                WHERE assigned_to = ?
                ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, [$staffId]);
    }
    
    // Search contact submissions
    public function searchContactSubmissions($searchTerm) {
        $sql = "SELECT cs.*, 
                       u.first_name as assigned_to_name, u.last_name as assigned_to_last_name
                FROM contact_submissions cs
                LEFT JOIN users u ON cs.assigned_to = u.id
                WHERE cs.name LIKE ? OR cs.email LIKE ? OR cs.message LIKE ?
                ORDER BY cs.created_at DESC";
        
        $searchParam = "%$searchTerm%";
        return $this->db->fetchAll($sql, [$searchParam, $searchParam, $searchParam]);
    }
    
    // Delete contact submission
    public function deleteContactSubmission($id) {
        $sql = "DELETE FROM contact_submissions WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    // Get contact submission trends (daily for last 30 days)
    public function getContactSubmissionTrends() {
        $sql = "SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as submissions,
                    COUNT(CASE WHEN status = 'converted' THEN 1 END) as conversions
                FROM contact_submissions 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY DATE(created_at)
                ORDER BY date";
        
        return $this->db->fetchAll($sql);
    }
}
?>
