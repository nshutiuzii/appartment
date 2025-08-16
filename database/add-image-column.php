<?php
// =============================================================================
// DATABASE MIGRATION: ADD IMAGE COLUMN TO APARTMENTS TABLE
// =============================================================================

echo "=== ADDING IMAGE COLUMN TO APARTMENTS TABLE ===\n\n";

require_once 'config.php';

try {
    $db = db();
    
    // Check if image column already exists
    $result = $db->fetch("SHOW COLUMNS FROM apartments LIKE 'image'");
    
    if ($result) {
        echo "✓ Image column already exists in apartments table\n";
    } else {
        // Add image column
        $sql = "ALTER TABLE apartments ADD COLUMN image VARCHAR(255) AFTER utilities";
        $db->execute($sql);
        echo "✓ Image column added to apartments table\n";
    }
    
    // Update existing apartments with default images
    echo "\nUpdating existing apartments with default images...\n";
    
    $updateQueries = [
        "UPDATE apartments SET image = 'room1.jpg' WHERE apartment_code = 'apt-001'",
        "UPDATE apartments SET image = 'room2.jpg' WHERE apartment_code = 'apt-002'",
        "UPDATE apartments SET image = 'room3.jpg' WHERE apartment_code = 'apt-003'",
        "UPDATE apartments SET image = 'two.jpg' WHERE apartment_code = 'apt-004'",
        "UPDATE apartments SET image = 'three.jpg' WHERE apartment_code = 'apt-005'"
    ];
    
    foreach ($updateQueries as $query) {
        try {
            $db->execute($query);
            echo "✓ Updated apartment image\n";
        } catch (Exception $e) {
            echo "⚠ Warning: " . $e->getMessage() . "\n";
        }
    }
    
    // Verify the changes
    echo "\nVerifying changes...\n";
    $apartments = $db->fetchAll("SELECT apartment_code, title, image FROM apartments LIMIT 5");
    
    foreach ($apartments as $apartment) {
        echo "  " . $apartment['apartment_code'] . " - " . $apartment['title'] . " (Image: " . ($apartment['image'] ?: 'None') . ")\n";
    }
    
    echo "\n✓ Migration completed successfully!\n";
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "Please check your database connection and try again.\n";
}
?>
