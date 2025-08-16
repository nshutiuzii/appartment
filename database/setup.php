<?php
// =============================================================================
// DATABASE SETUP SCRIPT
// =============================================================================

echo "=== APARTMENT WEBSITE DATABASE SETUP ===\n\n";

// Check if PDO MySQL extension is available
if (!extension_loaded('pdo_mysql')) {
    die("ERROR: PDO MySQL extension is not available. Please install it first.\n");
}

echo "✓ PDO MySQL extension is available\n";

// Database configuration
$host = 'localhost';
$dbname = 'apartment_website';
$username = 'root';  // Change this to your MySQL username
$password = '';      // Change this to your MySQL password

echo "Attempting to connect to MySQL...\n";

try {
    // Connect to MySQL server (without specifying database)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ Connected to MySQL server successfully\n";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '$dbname' created/verified successfully\n";
    
    // Select the database
    $pdo->exec("USE `$dbname`");
    echo "✓ Database '$dbname' selected\n";
    
    // Read and execute the schema file
    $schemaFile = __DIR__ . '/schema.sql';
    if (file_exists($schemaFile)) {
        echo "Reading schema file...\n";
        $schema = file_get_contents($schemaFile);
        
        // Remove the CREATE DATABASE and USE statements since we already handled them
        $schema = preg_replace('/CREATE DATABASE.*?;/i', '', $schema);
        $schema = preg_replace('/USE.*?;/i', '', $schema);
        
        // Split the schema into individual statements
        $statements = array_filter(array_map('trim', explode(';', $schema)));
        
        echo "Executing schema statements...\n";
        $successCount = 0;
        $totalCount = count($statements);
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                try {
                    $pdo->exec($statement);
                    $successCount++;
                    echo "  ✓ Executed statement $successCount/$totalCount\n";
                } catch (PDOException $e) {
                    echo "  ⚠ Warning: " . $e->getMessage() . "\n";
                }
            }
        }
        
        echo "✓ Schema execution completed ($successCount/$totalCount statements successful)\n";
        
    } else {
        echo "⚠ Warning: Schema file not found at $schemaFile\n";
    }
    
    // Test the database connection using our config
    echo "\nTesting database connection using our configuration...\n";
    
    // Include our config file
    require_once 'config.php';
    
    if (testDatabaseConnection()) {
        echo "✓ Database connection test successful\n";
        
        // Test some basic queries
        echo "\nTesting basic database operations...\n";
        
        try {
            $db = db();
            
            // Test apartments query
            $apartments = $db->fetchAll("SELECT COUNT(*) as count FROM apartments");
            echo "✓ Apartments table: " . $apartments[0]['count'] . " records found\n";
            
            // Test amenities query
            $amenities = $db->fetchAll("SELECT COUNT(*) as count FROM amenities");
            echo "✓ Amenities table: " . $amenities[0]['count'] . " records found\n";
            
            // Test users query
            $users = $db->fetchAll("SELECT COUNT(*) as count FROM users");
            echo "✓ Users table: " . $users[0]['count'] . " records found\n";
            
        } catch (Exception $e) {
            echo "⚠ Warning: " . $e->getMessage() . "\n";
        }
        
    } else {
        echo "✗ Database connection test failed\n";
    }
    
    echo "\n=== SETUP COMPLETED ===\n";
    echo "Your apartment website database is ready!\n";
    echo "\nDefault admin credentials:\n";
    echo "Username: admin\n";
    echo "Password: password\n";
    echo "\nIMPORTANT: Change these credentials after first login!\n";
    
} catch (PDOException $e) {
    die("ERROR: " . $e->getMessage() . "\n");
}

echo "\n";
?>
