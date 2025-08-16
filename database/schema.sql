-- =============================================================================
-- APARTMENT WEBSITE DATABASE SCHEMA
-- =============================================================================

-- Create database
CREATE DATABASE IF NOT EXISTS apartment_website;
USE apartment_website;

-- =============================================================================
-- CORE TABLES
-- =============================================================================

-- Users table (for admin dashboard, staff, and potential tenant accounts)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('admin', 'staff', 'tenant') DEFAULT 'staff',
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Apartments table (main apartment listings)
CREATE TABLE apartments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    apartment_code VARCHAR(20) UNIQUE NOT NULL, -- e.g., "apt-001"
    title VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    beds INT NOT NULL DEFAULT 0,
    baths INT NOT NULL DEFAULT 1,
    sqft INT,
    available BOOLEAN DEFAULT TRUE,
    location VARCHAR(100),
    badge VARCHAR(50),
    floor_plan VARCHAR(50),
    move_in_date DATE,
    lease_term VARCHAR(50),
    pet_friendly BOOLEAN DEFAULT FALSE,
    utilities TEXT,
    image VARCHAR(255),
    status ENUM('available', 'occupied', 'maintenance', 'reserved') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Amenities table
CREATE TABLE amenities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    category ENUM('building', 'apartment', 'outdoor') DEFAULT 'building',
    icon VARCHAR(100),
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE
);

-- Apartment-Amenities relationship table
CREATE TABLE apartment_amenities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    apartment_id INT NOT NULL,
    amenity_id INT NOT NULL,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE CASCADE,
    FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE,
    UNIQUE KEY unique_apartment_amenity (apartment_id, amenity_id)
);

-- Images table
CREATE TABLE images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    apartment_id INT,
    filename VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255),
    is_primary BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE CASCADE
);

-- =============================================================================
-- BOOKING & OCCUPANCY TABLES
-- =============================================================================

-- Tenants table
CREATE TABLE tenants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    apartment_id INT NOT NULL,
    tenant_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL,
    deposit_amount DECIMAL(10,2),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE CASCADE,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- Occupancy history
CREATE TABLE occupancy_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    apartment_id INT NOT NULL,
    tenant_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE,
    is_current BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE CASCADE,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE
);

-- =============================================================================
-- MAINTENANCE & ROOM CHANGES TABLES
-- =============================================================================

-- Maintenance requests
CREATE TABLE maintenance_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    apartment_id INT,
    tenant_id INT,
    reported_by INT NOT NULL, -- user_id who reported
    title VARCHAR(200) NOT NULL,
    description TEXT,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('open', 'in_progress', 'completed', 'cancelled') DEFAULT 'open',
    category ENUM('plumbing', 'electrical', 'hvac', 'appliance', 'structural', 'other') DEFAULT 'other',
    scheduled_date DATETIME,
    completed_date DATETIME,
    assigned_to INT, -- user_id of staff assigned
    cost DECIMAL(10,2),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (apartment_id) REFERENCES apartments(id) ON DELETE SET NULL,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE SET NULL,
    FOREIGN KEY (reported_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- Room changes
CREATE TABLE room_changes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tenant_id INT NOT NULL,
    current_apartment_id INT NOT NULL,
    new_apartment_id INT NOT NULL,
    requested_date DATE NOT NULL,
    change_date DATE,
    reason TEXT,
    status ENUM('pending', 'approved', 'completed', 'denied') DEFAULT 'pending',
    approved_by INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    FOREIGN KEY (current_apartment_id) REFERENCES apartments(id) ON DELETE CASCADE,
    FOREIGN KEY (new_apartment_id) REFERENCES apartments(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
);

-- =============================================================================
-- CONTACT & INQUIRY TABLES
-- =============================================================================

-- Contact form submissions
CREATE TABLE contact_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    preferred_contact ENUM('email', 'phone') DEFAULT 'email',
    tour_type ENUM('virtual', 'in_person') DEFAULT 'in_person',
    move_in_date DATE,
    status ENUM('new', 'contacted', 'scheduled', 'converted', 'closed') DEFAULT 'new',
    assigned_to INT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- Newsletter subscriptions
CREATE TABLE newsletter_subscriptions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at TIMESTAMP NULL
);

-- =============================================================================
-- REPORTS & ANALYTICS TABLES
-- =============================================================================

-- Occupancy reports
CREATE TABLE occupancy_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_date DATE NOT NULL,
    total_apartments INT NOT NULL,
    occupied_apartments INT NOT NULL,
    available_apartments INT NOT NULL,
    maintenance_apartments INT NOT NULL,
    occupancy_rate DECIMAL(5,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Revenue reports
CREATE TABLE revenue_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_month INT NOT NULL,
    report_year INT NOT NULL,
    total_revenue DECIMAL(12,2) NOT NULL,
    total_expenses DECIMAL(12,2) NOT NULL,
    net_profit DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_month_year (report_month, report_year)
);

-- =============================================================================
-- INDEXES FOR PERFORMANCE
-- =============================================================================

-- Apartments indexes
CREATE INDEX idx_apartments_status ON apartments(status);
CREATE INDEX idx_apartments_location ON apartments(location);
CREATE INDEX idx_apartments_price ON apartments(price);
CREATE INDEX idx_apartments_beds ON apartments(beds);

-- Bookings indexes
CREATE INDEX idx_bookings_dates ON bookings(check_in_date, check_out_date);
CREATE INDEX idx_bookings_status ON bookings(status);

-- Maintenance indexes
CREATE INDEX idx_maintenance_status ON maintenance_requests(status);
CREATE INDEX idx_maintenance_priority ON maintenance_requests(priority);
CREATE INDEX idx_maintenance_category ON maintenance_requests(category);

-- Contact indexes
CREATE INDEX idx_contact_status ON contact_submissions(status);
CREATE INDEX idx_contact_date ON contact_submissions(created_at);

-- =============================================================================
-- ADDITIONAL TABLES
-- =============================================================================

-- Testimonials table
CREATE TABLE testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resident_name VARCHAR(100) NOT NULL,
    apartment_type VARCHAR(100),
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    testimonial_text TEXT NOT NULL,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =============================================================================
-- SAMPLE DATA INSERTION
-- =============================================================================

-- Insert default admin user
INSERT INTO users (username, email, password_hash, first_name, last_name, role) VALUES
('admin', 'admin@apartment.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', 'admin');

-- Insert sample amenities
INSERT INTO amenities (name, category, icon, description) VALUES
('WiFi', 'building', 'wifi.svg', 'High-speed fiber internet throughout the property'),
('Pool', 'building', 'pool.svg', 'Resort-style heated pool with sundeck'),
('Fitness Center', 'building', 'fitness.svg', '24/7 state-of-the-art fitness equipment'),
('Parking', 'building', 'parking.svg', 'Secure covered parking with electric charging'),
('Security', 'building', 'security.svg', 'Gated community with 24/7 security monitoring'),
('Pet Friendly', 'building', 'dog.svg', 'Dog park and pet washing station'),
('In-unit Laundry', 'apartment', 'laundry.svg', 'Washer and dryer in every apartment'),
('Balcony', 'apartment', 'balcony.svg', 'Private balcony with city views'),
('Hardwood Floors', 'apartment', 'floor.svg', 'Premium hardwood flooring throughout'),
('Modern Appliances', 'apartment', 'appliance.svg', 'Stainless steel appliances included');

-- Insert sample apartments (matching your JSON data)
INSERT INTO apartments (apartment_code, title, description, price, beds, baths, sqft, location, badge, floor_plan, pet_friendly, utilities, image) VALUES
('apt-001', 'Modern 1BR Apartment', 'Spacious 1-bedroom with city views, hardwood floors, and modern appliances. Perfect for professionals or students.', 1800.00, 1, 1, 750, 'Downtown', 'New', '1BR-A', TRUE, 'Water included', 'room1.jpg'),
('apt-002', 'Luxury 2BR Corner Unit', 'Premium 2-bedroom corner unit with floor-to-ceiling windows, gourmet kitchen, and walk-in closet.', 2800.00, 2, 2, 1100, 'Midtown', 'Premium', '2BR-B', TRUE, 'Water and trash included', 'room2.jpg'),
('apt-003', 'Cozy Studio Apartment', 'Efficiently designed studio with built-in storage, modern fixtures, and great natural light.', 1400.00, 0, 1, 500, 'Uptown', 'Available', 'Studio-A', FALSE, 'Water included', 'room3.jpg'),
('apt-004', 'Spacious 3BR Family Unit', 'Large 3-bedroom apartment perfect for families, featuring open floor plan and private balcony.', 3500.00, 3, 2, 1400, 'Downtown', 'Family', '3BR-A', TRUE, 'Water and trash included', 'two.jpg'),
('apt-005', 'Penthouse 1BR with Terrace', 'Exclusive penthouse with private terrace, panoramic city views, and luxury finishes throughout.', 4200.00, 1, 1, 900, 'Downtown', 'Luxury', '1BR-Penthouse', TRUE, 'All utilities included', 'three.jpg'),
('apt-006', 'Premium Studio Deluxe', 'Luxury studio with premium finishes, corner location, and upgraded appliances. Perfect for discerning professionals.', 1600.00, 0, 1, 550, 'Midtown', 'Premium', 'Studio-Deluxe', TRUE, 'Water and trash included', 'one.jpg'),
('apt-007', 'Deluxe 1BR with Balcony', 'High-end 1-bedroom with luxury appliances, stunning city views, and private balcony.', 2000.00, 1, 1, 750, 'Downtown', 'Deluxe', '1BR-Deluxe', TRUE, 'Water and trash included', 'two.jpg'),
('apt-008', 'Executive 2BR Suite', 'Executive 2-bedroom suite with premium finishes, walk-in closet, and city skyline views.', 3200.00, 2, 2, 1200, 'Downtown', 'Executive', '2BR-Executive', TRUE, 'All utilities included', 'room2.jpg');

-- Insert apartment-amenity relationships
INSERT INTO apartment_amenities (apartment_id, amenity_id) VALUES
(1, 7), (1, 8), (1, 9), (1, 10), -- apt-001 amenities
(2, 3), (2, 4), (2, 5), (2, 8), (2, 10), -- apt-002 amenities
(3, 8), (3, 9), (3, 10), -- apt-003 amenities
(4, 8), (4, 9), (4, 10), -- apt-004 amenities
(5, 8), (5, 9), (5, 10), -- apt-005 amenities
(6, 8), (6, 9), (6, 10), -- apt-006 amenities
(7, 8), (7, 9), (7, 10), -- apt-007 amenities
(8, 3), (8, 8), (8, 9), (8, 10); -- apt-008 amenities

-- Insert sample testimonials
INSERT INTO testimonials (resident_name, apartment_type, rating, testimonial_text, is_featured, is_active) VALUES
('Sarah Johnson', '1BR Resident', 5, 'The amenities here are incredible. I love the pool and fitness center. The staff is always helpful and friendly.', TRUE, TRUE),
('Michael Chen', '2BR Resident', 5, 'Perfect location, modern design, and great value. I couldn\'t be happier with my decision to move here.', TRUE, TRUE),
('Emily Rodriguez', 'Studio Resident', 5, 'The maintenance team is amazing. Any issues are resolved quickly and professionally. Highly recommend!', TRUE, TRUE),
('David Kim', '1BR Resident', 4, 'Great community feel and the amenities are top-notch. The location is perfect for my commute.', FALSE, TRUE),
('Lisa Thompson', '3BR Resident', 5, 'Perfect for our family. Spacious rooms and great neighborhood. The kids love the pool area.', FALSE, TRUE);
