<?php
// =============================================================================
// MAINTENANCE MODEL CLASS
// =============================================================================

require_once 'config.php';

class MaintenanceModel {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Create new maintenance request
    public function createMaintenanceRequest($data) {
        $sql = "INSERT INTO maintenance_requests (apartment_id, tenant_id, reported_by, title, description, priority, status, category, scheduled_date, notes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['apartment_id'] ?? null,
            $data['tenant_id'] ?? null,
            $data['reported_by'],
            $data['title'],
            $data['description'],
            $data['priority'] ?? 'medium',
            $data['status'] ?? 'open',
            $data['category'] ?? 'other',
            $data['scheduled_date'] ?? null,
            $data['notes'] ?? null
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    // Get maintenance request by ID
    public function getMaintenanceRequestById($id) {
        $sql = "SELECT mr.*, 
                       a.apartment_code, a.title as apartment_title, a.location,
                       t.first_name as tenant_first_name, t.last_name as tenant_last_name,
                       u.first_name as reported_by_name, u.last_name as reported_by_last_name,
                       au.first_name as assigned_to_name, au.last_name as assigned_to_last_name
                FROM maintenance_requests mr
                LEFT JOIN apartments a ON mr.apartment_id = a.id
                LEFT JOIN tenants t ON mr.tenant_id = t.id
                JOIN users u ON mr.reported_by = u.id
                LEFT JOIN users au ON mr.assigned_to = au.id
                WHERE mr.id = ?";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    // Get all maintenance requests with filters
    public function getAllMaintenanceRequests($filters = []) {
        $sql = "SELECT mr.*, 
                       a.apartment_code, a.title as apartment_title, a.location,
                       t.first_name as tenant_first_name, t.last_name as tenant_last_name,
                       u.first_name as reported_by_name, u.last_name as reported_by_last_name,
                       au.first_name as assigned_to_name, au.last_name as assigned_to_last_name
                FROM maintenance_requests mr
                LEFT JOIN apartments a ON mr.apartment_id = a.id
                LEFT JOIN tenants t ON mr.tenant_id = t.id
                JOIN users u ON mr.reported_by = u.id
                LEFT JOIN users au ON mr.assigned_to = au.id
                WHERE 1=1";
        
        $params = [];
        
        // Apply filters
        if (!empty($filters['status'])) {
            $sql .= " AND mr.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['priority'])) {
            $sql .= " AND mr.priority = ?";
            $params[] = $filters['priority'];
        }
        
        if (!empty($filters['category'])) {
            $sql .= " AND mr.category = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['apartment_id'])) {
            $sql .= " AND mr.apartment_id = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['assigned_to'])) {
            $sql .= " AND mr.assigned_to = ?";
            $params[] = $filters['assigned_to'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND mr.created_at >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND mr.created_at <= ?";
            $params[] = $filters['date_to'];
        }
        
        $sql .= " ORDER BY 
                    CASE mr.priority 
                        WHEN 'urgent' THEN 1 
                        WHEN 'high' THEN 2 
                        WHEN 'medium' THEN 3 
                        WHEN 'low' THEN 4 
                    END,
                    mr.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Update maintenance request
    public function updateMaintenanceRequest($id, $data) {
        $sql = "UPDATE maintenance_requests SET 
                apartment_id = ?, tenant_id = ?, title = ?, description = ?, 
                priority = ?, status = ?, category = ?, scheduled_date = ?, 
                completed_date = ?, assigned_to = ?, cost = ?, notes = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";
        
        $params = [
            $data['apartment_id'] ?? null,
            $data['tenant_id'] ?? null,
            $data['title'],
            $data['description'],
            $data['priority'],
            $data['status'],
            $data['category'],
            $data['scheduled_date'] ?? null,
            $data['completed_date'] ?? null,
            $data['assigned_to'] ?? null,
            $data['cost'] ?? null,
            $data['notes'] ?? null,
            $id
        ];
        
        return $this->db->execute($sql, $params);
    }
    
    // Update maintenance request status
    public function updateMaintenanceStatus($id, $status, $completedDate = null) {
        $sql = "UPDATE maintenance_requests SET 
                status = ?, completed_date = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?";
        
        $params = [$status, $completedDate, $id];
        
        // If status is completed and no completed_date provided, use current date
        if ($status === 'completed' && !$completedDate) {
            $params[1] = date('Y-m-d H:i:s');
        }
        
        return $this->db->execute($sql, $params);
    }
    
    // Assign maintenance request to staff
    public function assignMaintenanceRequest($id, $assignedTo) {
        $sql = "UPDATE maintenance_requests SET 
                assigned_to = ?, updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?";
        
        return $this->db->execute($sql, [$assignedTo, $id]);
    }
    
    // Get maintenance statistics
    public function getMaintenanceStats() {
        $sql = "SELECT 
                    COUNT(*) as total_requests,
                    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_requests,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_requests,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_requests,
                    SUM(CASE WHEN priority = 'urgent' THEN 1 ELSE 0 END) as urgent_requests,
                    SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as high_priority_requests,
                    AVG(CASE WHEN status = 'completed' AND completed_date IS NOT NULL 
                             THEN TIMESTAMPDIFF(HOUR, created_at, completed_date) 
                        END) as avg_completion_hours,
                    SUM(CASE WHEN cost IS NOT NULL THEN cost ELSE 0 END) as total_cost
                FROM maintenance_requests";
        
        return $this->db->fetch($sql);
    }
    
    // Get maintenance requests by category
    public function getMaintenanceByCategory() {
        $sql = "SELECT 
                    category,
                    COUNT(*) as count,
                    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_count,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count
                FROM maintenance_requests 
                GROUP BY category 
                ORDER BY count DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get maintenance requests by priority
    public function getMaintenanceByPriority() {
        $sql = "SELECT 
                    priority,
                    COUNT(*) as count,
                    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_count,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count
                FROM maintenance_requests 
                GROUP BY priority 
                ORDER BY 
                    CASE priority 
                        WHEN 'urgent' THEN 1 
                        WHEN 'high' THEN 2 
                        WHEN 'medium' THEN 3 
                        WHEN 'low' THEN 4 
                    END";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get overdue maintenance requests
    public function getOverdueMaintenanceRequests() {
        $sql = "SELECT mr.*, 
                       a.apartment_code, a.title as apartment_title,
                       t.first_name as tenant_first_name, t.last_name as tenant_last_name
                FROM maintenance_requests mr
                LEFT JOIN apartments a ON mr.apartment_id = a.id
                LEFT JOIN tenants t ON mr.tenant_id = t.id
                WHERE mr.status IN ('open', 'in_progress') 
                AND mr.scheduled_date < NOW()
                ORDER BY mr.scheduled_date ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get maintenance requests for specific apartment
    public function getMaintenanceForApartment($apartmentId) {
        $sql = "SELECT mr.*, 
                       t.first_name as tenant_first_name, t.last_name as tenant_last_name,
                       u.first_name as reported_by_name, u.last_name as reported_by_last_name,
                       au.first_name as assigned_to_name, au.last_name as assigned_to_last_name
                FROM maintenance_requests mr
                LEFT JOIN tenants t ON mr.tenant_id = t.id
                JOIN users u ON mr.reported_by = u.id
                LEFT JOIN users au ON mr.assigned_to = au.id
                WHERE mr.apartment_id = ?
                ORDER BY mr.created_at DESC";
        
        return $this->db->fetchAll($sql, [$apartmentId]);
    }
    
    // Get maintenance requests for specific tenant
    public function getMaintenanceForTenant($tenantId) {
        $sql = "SELECT mr.*, 
                       a.apartment_code, a.title as apartment_title, a.location,
                       u.first_name as reported_by_name, u.last_name as reported_by_last_name,
                       au.first_name as assigned_to_name, au.last_name as assigned_to_last_name
                FROM maintenance_requests mr
                JOIN apartments a ON mr.apartment_id = a.id
                JOIN users u ON mr.reported_by = u.id
                LEFT JOIN users au ON mr.assigned_to = au.id
                WHERE mr.tenant_id = ?
                ORDER BY mr.created_at DESC";
        
        return $this->db->fetchAll($sql, [$tenantId]);
    }
    
    // Delete maintenance request
    public function deleteMaintenanceRequest($id) {
        $sql = "DELETE FROM maintenance_requests WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
    
    // Get recent maintenance requests
    public function getRecentMaintenanceRequests($limit = 10) {
        $sql = "SELECT mr.*, 
                       a.apartment_code, a.title as apartment_title, a.location,
                       t.first_name as tenant_first_name, t.last_name as tenant_last_name,
                       u.first_name as reported_by_name, u.last_name as reported_by_last_name,
                       au.first_name as assigned_to_name, au.last_name as assigned_by_last_name
                FROM maintenance_requests mr
                LEFT JOIN apartments a ON mr.apartment_id = a.id
                LEFT JOIN tenants t ON mr.tenant_id = t.id
                JOIN users u ON mr.reported_by = u.id
                LEFT JOIN au ON mr.assigned_to = au.id
                ORDER BY mr.created_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Get maintenance alerts (high priority open requests)
    public function getMaintenanceAlerts() {
        $sql = "SELECT mr.*, 
                       a.apartment_code, a.title as apartment_title
                FROM maintenance_requests mr
                LEFT JOIN apartments a ON mr.apartment_id = a.id
                WHERE mr.status IN ('open', 'in_progress') 
                AND mr.priority IN ('high', 'urgent')
                ORDER BY mr.priority DESC, mr.created_at ASC
                LIMIT 10";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get maintenance statistics
    public function getMaintenanceStatistics() {
        $sql = "SELECT 
                    COUNT(*) as total_requests,
                    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_requests,
                    SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_requests,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_requests,
                    SUM(CASE WHEN priority = 'urgent' THEN 1 ELSE 0 END) as urgent_requests,
                    SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as high_requests
                FROM maintenance_requests";
        
        return $this->db->fetch($sql);
    }
    
    // Get maintenance report
    public function getMaintenanceReport($startDate, $endDate) {
        $sql = "SELECT 
                    category,
                    SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) as open_requests,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    COUNT(*) as total
                FROM maintenance_requests 
                WHERE created_at BETWEEN ? AND ?
                GROUP BY category
                ORDER BY total DESC";
        
        return $this->db->fetchAll($sql, [$startDate, $endDate]);
    }
}
?>
