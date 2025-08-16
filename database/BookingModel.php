<?php
// =============================================================================
// BOOKING MODEL CLASS
// =============================================================================

require_once 'config.php';

class BookingModel {
    private $db;
    
    public function __construct() {
        $this->db = db();
    }
    
    // Create new tenant
    public function createTenant($data) {
        $sql = "INSERT INTO tenants (first_name, last_name, email, phone, date_of_birth, emergency_contact_name, emergency_contact_phone) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $params = [
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['date_of_birth'] ?? null,
            $data['emergency_contact_name'] ?? null,
            $data['emergency_contact_phone'] ?? null
        ];
        
        $this->db->execute($sql, $params);
        return $this->db->lastInsertId();
    }
    
    // Get tenant by ID
    public function getTenantById($id) {
        $sql = "SELECT * FROM tenants WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    // Get tenant by email
    public function getTenantByEmail($email) {
        $sql = "SELECT * FROM tenants WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }
    
    // Update tenant
    public function updateTenant($id, $data) {
        $sql = "UPDATE tenants SET 
                first_name = ?, last_name = ?, email = ?, phone = ?, 
                date_of_birth = ?, emergency_contact_name = ?, emergency_contact_phone = ?,
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";
        
        $params = [
            $data['first_name'],
            $data['last_name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['date_of_birth'] ?? null,
            $data['emergency_contact_name'] ?? null,
            $data['emergency_contact_phone'] ?? null,
            $id
        ];
        
        return $this->db->execute($sql, $params);
    }
    
    // Create new booking
    public function createBooking($data) {
        try {
            $this->db->beginTransaction();
            
            // Check if apartment is available for the requested dates
            if (!$this->isApartmentAvailable($data['apartment_id'], $data['check_in_date'], $data['check_out_date'])) {
                throw new Exception("Apartment is not available for the selected dates");
            }
            
            $sql = "INSERT INTO bookings (apartment_id, tenant_id, check_in_date, check_out_date, status, total_amount, deposit_amount, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $params = [
                $data['apartment_id'],
                $data['tenant_id'],
                $data['check_in_date'],
                $data['check_out_date'],
                $data['status'] ?? 'pending',
                $data['total_amount'],
                $data['deposit_amount'] ?? null,
                $data['notes'] ?? null
            ];
            
            $this->db->execute($sql, $params);
            $bookingId = $this->db->lastInsertId();
            
            // Update apartment status if booking is confirmed
            if (($data['status'] ?? 'pending') === 'confirmed') {
                $this->updateApartmentStatus($data['apartment_id'], 'reserved');
            }
            
            $this->db->commit();
            return $bookingId;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Get booking by ID
    public function getBookingById($id) {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title, a.location,
                       t.first_name, t.last_name, t.email as tenant_email, t.phone as tenant_phone
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                WHERE b.id = ?";
        
        return $this->db->fetch($sql, [$id]);
    }
    
    // Get all bookings with filters
    public function getAllBookings($filters = []) {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title, a.location,
                       t.first_name, t.last_name, t.email as tenant_email
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                WHERE 1=1";
        
        $params = [];
        
        // Apply filters
        if (!empty($filters['status'])) {
            $sql .= " AND b.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['apartment_id'])) {
            $sql .= " AND b.apartment_id = ?";
            $params[] = $filters['apartment_id'];
        }
        
        if (!empty($filters['tenant_id'])) {
            $sql .= " AND b.tenant_id = ?";
            $params[] = $filters['tenant_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $sql .= " AND b.check_in_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $sql .= " AND b.check_out_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        $sql .= " ORDER BY b.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Update booking status
    public function updateBookingStatus($id, $status) {
        try {
            $this->db->beginTransaction();
            
            $sql = "UPDATE bookings SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
            $this->db->execute($sql, [$status, $id]);
            
            // Get booking details to update apartment status
            $booking = $this->getBookingById($id);
            if ($booking) {
                switch ($status) {
                    case 'checked_in':
                        $this->updateApartmentStatus($booking['apartment_id'], 'occupied');
                        $this->addOccupancyRecord($booking['apartment_id'], $booking['tenant_id'], $booking['check_in_date']);
                        break;
                    case 'checked_out':
                        $this->updateApartmentStatus($booking['apartment_id'], 'available');
                        $this->updateOccupancyRecord($booking['apartment_id'], $booking['tenant_id'], $booking['check_out_date']);
                        break;
                    case 'cancelled':
                        if ($booking['status'] === 'confirmed') {
                            $this->updateApartmentStatus($booking['apartment_id'], 'available');
                        }
                        break;
                }
            }
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Check if apartment is available for given dates
    public function isApartmentAvailable($apartmentId, $checkIn, $checkOut) {
        $sql = "SELECT COUNT(*) as count FROM bookings 
                WHERE apartment_id = ? AND status IN ('confirmed', 'checked_in') 
                AND ((check_in_date <= ? AND check_out_date >= ?) 
                     OR (check_in_date <= ? AND check_out_date >= ?) 
                     OR (check_in_date >= ? AND check_out_date <= ?))";
        
        $result = $this->db->fetch($sql, [
            $apartmentId, $checkOut, $checkIn, $checkOut, $checkIn, $checkIn, $checkOut
        ]);
        
        return $result['count'] == 0;
    }
    
    // Add occupancy record
    private function addOccupancyRecord($apartmentId, $tenantId, $checkInDate) {
        // Mark any existing current occupancy as not current
        $this->db->execute(
            "UPDATE occupancy_history SET is_current = FALSE WHERE apartment_id = ? AND is_current = TRUE",
            [$apartmentId]
        );
        
        // Add new occupancy record
        $this->db->execute(
            "INSERT INTO occupancy_history (apartment_id, tenant_id, check_in_date, is_current) VALUES (?, ?, ?, TRUE)",
            [$apartmentId, $tenantId, $checkInDate]
        );
    }
    
    // Update occupancy record
    private function updateOccupancyRecord($apartmentId, $tenantId, $checkOutDate) {
        $this->db->execute(
            "UPDATE occupancy_history SET check_out_date = ?, is_current = FALSE 
             WHERE apartment_id = ? AND tenant_id = ? AND is_current = TRUE",
            [$checkOutDate, $apartmentId, $tenantId]
        );
    }
    
    // Update apartment status
    private function updateApartmentStatus($apartmentId, $status) {
        $this->db->execute(
            "UPDATE apartments SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
            [$status, $apartmentId]
        );
    }
    
    // Get upcoming check-ins
    public function getUpcomingCheckIns($days = 7) {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title,
                       t.first_name, t.last_name, t.email, t.phone
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                WHERE b.status = 'confirmed' 
                AND b.check_in_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
                ORDER BY b.check_in_date";
        
        return $this->db->fetchAll($sql, [$days]);
    }
    
    // Get upcoming check-outs
    public function getUpcomingCheckOuts($days = 7) {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title,
                       t.first_name, t.last_name, t.email, t.phone
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                WHERE b.status = 'checked_in' 
                AND b.check_out_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
                ORDER BY b.check_out_date";
        
        return $this->db->fetchAll($sql, [$days]);
    }
    
    // Get recent bookings
    public function getRecentBookings($limit = 10) {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title,
                       CONCAT(t.first_name, ' ', t.last_name) as tenant_name,
                       t.email, t.phone
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                ORDER BY b.created_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Get monthly revenue
    public function getMonthlyRevenue($month, $year) {
        $sql = "SELECT COALESCE(SUM(total_amount), 0) as total_revenue
                FROM bookings 
                WHERE MONTH(check_in_date) = ? 
                AND YEAR(check_in_date) = ? 
                AND status IN ('confirmed', 'checked_in', 'checked_out')";
        
        $result = $this->db->fetch($sql, [$month, $year]);
        return $result ? $result['total_revenue'] : 0;
    }
    
    // Get today's check-ins
    public function getTodayCheckIns() {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title,
                       t.first_name, t.last_name, t.email, t.phone
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                WHERE b.status = 'checked_in' 
                AND DATE(b.created_at) = CURDATE()
                ORDER BY b.created_at DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    // Update apartment status
    public function updateApartmentStatus($apartmentId, $status) {
        $sql = "UPDATE apartments SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        return $this->db->execute($sql, [$status, $apartmentId]);
    }
    
    // Get monthly revenue (current month)
    public function getMonthlyRevenue() {
        $sql = "SELECT COALESCE(SUM(total_amount), 0) as total_revenue
                FROM bookings 
                WHERE MONTH(check_in_date) = MONTH(CURDATE()) 
                AND YEAR(check_in_date) = YEAR(CURDATE()) 
                AND status IN ('confirmed', 'checked_in', 'checked_out')";
        
        $result = $this->db->fetch($sql);
        return $result ? $result['total_revenue'] : 0;
    }
    
    // Get yearly revenue
    public function getYearlyRevenue() {
        $sql = "SELECT COALESCE(SUM(total_amount), 0) as total_revenue
                FROM bookings 
                WHERE YEAR(check_in_date) = YEAR(CURDATE()) 
                AND status IN ('confirmed', 'checked_in', 'checked_out')";
        
        $result = $this->db->fetch($sql);
        return $result ? $result['total_revenue'] : 0;
    }
    
    // Get check-ins today
    public function getCheckInsToday() {
        $sql = "SELECT COUNT(*) as count
                FROM bookings 
                WHERE DATE(check_in_date) = CURDATE() 
                AND status = 'checked_in'";
        
        $result = $this->db->fetch($sql);
        return $result ? $result['count'] : 0;
    }
    
    // Get recent activities
    public function getRecentActivities($limit = 5) {
        $sql = "SELECT 
                    'booking_created' as type,
                    CONCAT('New booking created for ', a.apartment_code) as description,
                    b.created_at
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                WHERE b.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                UNION ALL
                SELECT 
                    'check_in' as type,
                    CONCAT('Guest checked in to ', a.apartment_code) as description,
                    b.updated_at as created_at
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                WHERE b.status = 'checked_in' 
                AND b.updated_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                ORDER BY created_at DESC
                LIMIT ?";
        
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    // Get current occupancy
    public function getCurrentOccupancy() {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title, a.location,
                       t.first_name, t.last_name, t.email, t.phone
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                WHERE b.status = 'checked_in' 
                AND CURDATE() BETWEEN b.check_in_date AND b.check_out_date
                ORDER BY b.check_in_date DESC";
        
        return $this->db->fetchAll($sql);
    }
    
    // Get active bookings for check-out
    public function getActiveBookings() {
        $sql = "SELECT b.*, 
                       a.apartment_code, a.title as apartment_title,
                       t.first_name, t.last_name, t.email, t.phone
                FROM bookings b
                JOIN apartments a ON b.apartment_id = a.id
                JOIN tenants t ON b.tenant_id = t.id
                WHERE b.status = 'checked_in' 
                AND CURDATE() <= b.check_out_date
                ORDER BY b.check_out_date ASC";
        
        return $this->db->fetchAll($sql);
    }
    
    // Process check-out
    public function processCheckOut($bookingId, $data) {
        $sql = "UPDATE bookings SET 
                actual_check_out_date = ?, 
                status = ?, 
                notes = CONCAT(IFNULL(notes, ''), ' | Check-out notes: ', ?),
                updated_at = CURRENT_TIMESTAMP
                WHERE id = ?";
        
        return $this->db->execute($sql, [
            $data['actual_check_out_date'],
            $data['status'],
            $data['notes'] ?? '',
            $bookingId
        ]);
    }
    
    // Process room change
    public function processRoomChange($data) {
        try {
            $this->db->beginTransaction();
            
            // Update booking with new apartment
            $sql = "UPDATE bookings SET 
                    apartment_id = ?, 
                    updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?";
            
            $this->db->execute($sql, [$data['new_apartment_id'], $data['booking_id']]);
            
            // Log room change
            $sql = "INSERT INTO room_changes (booking_id, old_apartment_id, new_apartment_id, reason, effective_date, processed_by) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $this->db->execute($sql, [
                $data['booking_id'],
                $data['old_apartment_id'],
                $data['new_apartment_id'],
                $data['reason'],
                $data['effective_date'],
                $data['processed_by']
            ]);
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    // Get occupancy report
    public function getOccupancyReport($startDate, $endDate) {
        $sql = "SELECT 
                    DATE(d.date) as date,
                    COUNT(DISTINCT a.id) as total_rooms,
                    COUNT(DISTINCT CASE WHEN b.status = 'checked_in' AND d.date BETWEEN b.check_in_date AND b.check_out_date THEN a.id END) as occupied,
                    COUNT(DISTINCT CASE WHEN b.status != 'checked_in' OR d.date NOT BETWEEN b.check_in_date AND b.check_out_date THEN a.id END) as available,
                    ROUND((COUNT(DISTINCT CASE WHEN b.status = 'checked_in' AND d.date BETWEEN b.check_in_date AND b.check_out_date THEN a.id END) / COUNT(DISTINCT a.id)) * 100, 1) as occupancy_rate
                FROM (
                    SELECT CURDATE() - INTERVAL (a.a + (10 * b.a) + (100 * c.a)) DAY as date
                    FROM (SELECT 0 as a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) as a
                    CROSS JOIN (SELECT 0 as a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) as b
                    CROSS JOIN (SELECT 0 as a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) as c
                ) d
                CROSS JOIN apartments a
                LEFT JOIN bookings b ON a.id = b.apartment_id
                WHERE d.date BETWEEN ? AND ?
                GROUP BY d.date
                ORDER BY d.date";
        
        return $this->db->fetchAll($sql, [$startDate, $endDate]);
    }
    
    // Get revenue report
    public function getRevenueReport($startDate, $endDate) {
        $sql = "SELECT 
                    DATE(check_in_date) as date,
                    COUNT(*) as bookings,
                    SUM(total_amount) as revenue,
                    ROUND(AVG(total_amount), 2) as avg_revenue
                FROM bookings 
                WHERE check_in_date BETWEEN ? AND ?
                AND status IN ('confirmed', 'checked_in', 'checked_out')
                GROUP BY DATE(check_in_date)
                ORDER BY date";
        
        return $this->db->fetchAll($sql, [$startDate, $endDate]);
    }
}
?>
