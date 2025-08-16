-- =============================================================================
-- CREATE BOOKINGS TABLE FOR BOOK-ONLINE FUNCTIONALITY
-- =============================================================================

-- Create the bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    move_in_date DATE NOT NULL,
    lease_term INT NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    floor_preference VARCHAR(20),
    special_requests TEXT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    current_address TEXT,
    employer VARCHAR(255),
    monthly_income VARCHAR(50) NOT NULL,
    employment_length VARCHAR(50),
    additional_applicants BOOLEAN DEFAULT FALSE,
    has_pets BOOLEAN DEFAULT FALSE,
    marketing_opt_in BOOLEAN DEFAULT FALSE,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Add indexes for better performance
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_room_type (room_type),
    INDEX idx_move_in_date (move_in_date)
);

-- Add some sample data for testing (optional)
INSERT INTO bookings (
    move_in_date, 
    lease_term, 
    room_type, 
    floor_preference, 
    special_requests,
    first_name, 
    last_name, 
    email, 
    phone, 
    current_address, 
    employer,
    monthly_income, 
    employment_length, 
    additional_applicants, 
    has_pets, 
    marketing_opt_in, 
    status
) VALUES 
(
    DATE_ADD(CURDATE(), INTERVAL 30 DAY), 
    12, 
    '1bedroom', 
    'mid', 
    'Sample booking for testing purposes',
    'John', 
    'Doe', 
    'john.doe@example.com', 
    '+1234567890', 
    '123 Sample Street, Sample City', 
    'Sample Company',
    '4000-6000', 
    '1-2years', 
    TRUE, 
    FALSE, 
    TRUE, 
    'pending'
),
(
    DATE_ADD(CURDATE(), INTERVAL 45 DAY), 
    24, 
    '2bedroom', 
    'high', 
    'Looking for a quiet apartment',
    'Jane', 
    'Smith', 
    'jane.smith@example.com', 
    '+1987654321', 
    '456 Another Street, Another City', 
    'Another Company',
    '6000-8000', 
    '2-5years', 
    FALSE, 
    TRUE, 
    FALSE, 
    'pending'
);

-- Show the table structure
DESCRIBE bookings;

-- Show sample data
SELECT * FROM bookings;
