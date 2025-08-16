<?php
// =============================================================================
// DATABASE TEST SCRIPT
// =============================================================================

echo "=== DATABASE TEST SCRIPT ===\n\n";

// Include the database configuration
require_once 'config.php';

try {
    echo "Testing database connection...\n";
    
    if (testDatabaseConnection()) {
        echo "✓ Database connection successful!\n\n";
        
        // Test basic operations
        $db = db();
        
        echo "Testing apartment queries...\n";
        $apartments = $db->fetchAll("SELECT COUNT(*) as count FROM apartments");
        echo "  ✓ Total apartments: " . $apartments[0]['count'] . "\n";
        
        $available = $db->fetchAll("SELECT COUNT(*) as count FROM apartments WHERE status = 'available'");
        echo "  ✓ Available apartments: " . $available[0]['count'] . "\n";
        
        echo "\nTesting amenities queries...\n";
        $amenities = $db->fetchAll("SELECT COUNT(*) as count FROM amenities");
        echo "  ✓ Total amenities: " . $amenities[0]['count'] . "\n";
        
        echo "\nTesting user queries...\n";
        $users = $db->fetchAll("SELECT COUNT(*) as count FROM users");
        echo "  ✓ Total users: " . $users[0]['count'] . "\n";
        
        echo "\nTesting apartment with amenities...\n";
        $apartmentWithAmenities = $db->fetch("
            SELECT a.title, GROUP_CONCAT(am.name) as amenities
            FROM apartments a
            LEFT JOIN apartment_amenities aa ON a.id = aa.apartment_id
            LEFT JOIN amenities am ON aa.amenity_id = am.id
            WHERE a.id = 1
            GROUP BY a.id
        ");
        
        if ($apartmentWithAmenities) {
            echo "  ✓ Sample apartment: " . $apartmentWithAmenities['title'] . "\n";
            echo "  ✓ Amenities: " . ($apartmentWithAmenities['amenities'] ?: 'None') . "\n";
        }
        
        echo "\nTesting search functionality...\n";
        $searchResults = $db->fetchAll("
            SELECT COUNT(*) as count 
            FROM apartments 
            WHERE title LIKE '%Modern%' OR description LIKE '%Modern%'
        ");
        echo "  ✓ Search results for 'Modern': " . $searchResults[0]['count'] . "\n";
        
        echo "\n=== ALL TESTS PASSED ===\n";
        echo "Your database is working correctly!\n";
        
    } else {
        echo "✗ Database connection failed!\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
} catch (PDOException $e) {
    echo "✗ Database Error: " . $e->getMessage() . "\n";
}

echo "\n";
?>
