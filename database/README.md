# Apartment Website Database Setup

This directory contains the complete database setup for your apartment website, including the database schema, models, and API endpoints.

## 🗄️ Database Structure

The database includes the following main tables:

### Core Tables
- **users** - Admin users, staff, and tenant accounts
- **apartments** - Apartment listings with all details
- **amenities** - Building and apartment amenities
- **apartment_amenities** - Relationship between apartments and amenities
- **images** - Apartment images with ordering

### Booking & Occupancy
- **tenants** - Tenant information and contact details
- **bookings** - Apartment bookings and reservations
- **occupancy_history** - Historical occupancy records

### Maintenance & Management
- **maintenance_requests** - Maintenance requests and work orders
- **room_changes** - Tenant room change requests

### Contact & Inquiries
- **contact_submissions** - Contact form submissions
- **newsletter_subscriptions** - Newsletter signups

### Reports & Analytics
- **occupancy_reports** - Daily occupancy statistics
- **revenue_reports** - Monthly revenue tracking

## 🚀 Quick Setup

### Prerequisites
- XAMPP installed and running
- MySQL service started
- PHP with PDO MySQL extension enabled

### Step 1: Configure Database Connection
Edit `config.php` and update these values:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'apartment_website');
define('DB_USER', 'root');        // Your MySQL username
define('DB_PASS', '');            // Your MySQL password
```

### Step 2: Run Setup Script
Open your terminal/command prompt and navigate to the database directory:
```bash
cd /Applications/XAMPP/xamppfiles/htdocs/appartment/database
php setup.php
```

This script will:
- Create the database
- Execute the schema
- Insert sample data
- Test the connection

### Step 3: Verify Setup
The setup script will show you the progress and confirm when everything is ready.

## 📁 File Structure

```
database/
├── README.md              # This file
├── schema.sql            # Complete database schema
├── config.php            # Database connection configuration
├── setup.php             # Database setup script
├── ApartmentModel.php    # Apartment data operations
├── BookingModel.php      # Booking and tenant operations
├── MaintenanceModel.php  # Maintenance request operations
└── ContactModel.php      # Contact form operations
```

## 🔌 API Endpoints

### Apartments API (`/api/apartments.php`)

#### GET Requests
- `GET /api/apartments` - Get all apartments with filters
- `GET /api/apartments/available` - Get available apartments only
- `GET /api/apartments/stats` - Get apartment statistics
- `GET /api/apartments/search?q=term` - Search apartments
- `GET /api/apartments/{id}` - Get apartment by ID
- `GET /api/apartments/{code}` - Get apartment by code

#### POST Request
- `POST /api/apartments` - Create new apartment

#### PUT Request
- `PUT /api/apartments/{id}` - Update apartment

#### DELETE Request
- `DELETE /api/apartments/{id}` - Delete apartment

### Query Parameters
- `status` - Filter by status (available, occupied, maintenance, reserved)
- `location` - Filter by location
- `min_price` - Minimum price filter
- `max_price` - Maximum price filter
- `beds` - Minimum number of bedrooms
- `pet_friendly` - Filter by pet-friendly status

## 🗃️ Sample Data

The setup script includes sample data:
- 5 sample apartments with different configurations
- 10 common amenities
- Default admin user (admin/password)

## 🔐 Security Notes

1. **Change Default Credentials**: The default admin password is 'password' - change this immediately after setup
2. **Database Permissions**: Ensure your MySQL user has appropriate permissions
3. **API Security**: Consider adding authentication to API endpoints for production use

## 🛠️ Troubleshooting

### Common Issues

#### "PDO MySQL extension not available"
- Enable the PDO MySQL extension in your php.ini file
- Restart Apache after making changes

#### "Connection failed"
- Verify MySQL is running in XAMPP
- Check username/password in config.php
- Ensure MySQL service is started

#### "Access denied"
- Check MySQL user permissions
- Verify database name exists
- Ensure user has access to the database

### Testing Connection
You can test the database connection manually:
```php
<?php
require_once 'database/config.php';
if (testDatabaseConnection()) {
    echo "Database connection successful!";
} else {
    echo "Database connection failed!";
}
?>
```

## 📊 Database Features

### Advanced Queries
The models include methods for:
- Complex filtering and searching
- Relationship queries (apartments with amenities)
- Statistical calculations
- Date-based queries

### Performance
- Proper indexing on frequently queried fields
- Optimized JOIN queries
- Prepared statements for security

### Data Integrity
- Foreign key constraints
- Proper data types and lengths
- Timestamp tracking for all records

## 🔄 Updating the Database

To add new tables or modify existing ones:
1. Update `schema.sql` with your changes
2. Run the setup script again (it will handle existing data)
3. Or manually execute the new SQL statements

## 📈 Monitoring

The database includes tables for:
- Occupancy tracking
- Revenue monitoring
- Maintenance request tracking
- Contact form analytics

## 🆘 Support

If you encounter issues:
1. Check the error messages in the setup script
2. Verify MySQL is running and accessible
3. Check file permissions
4. Ensure all required PHP extensions are enabled

---

**Happy coding! 🎉**
