<?php
// Travel Management System - Setup Script
// Run this file once to initialize the database and create necessary directories

require_once 'database/init.php';
require_once 'config.php';

echo "<h1>Travel Management System Setup</h1>";

try {
    // Create necessary directories
    $directories = [
        'images/hotels',
        'images/flights',
        'images/general',
        'videos',
        'uploads',
        'logs'
    ];
    
    foreach ($directories as $dir) {
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
            echo "<p>✓ Created directory: $dir</p>";
        } else {
            echo "<p>✓ Directory already exists: $dir</p>";
        }
    }
    
    // Test database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<p>✓ Database connection successful</p>";
        
        // Check if tables exist
        $tables = ['users', 'hotels', 'hotel_bookings', 'flights', 'flight_bookings', 'contact_messages', 'pricing_plans', 'offers_vouchers'];
        
        foreach ($tables as $table) {
            $query = "SHOW TABLES LIKE '$table'";
            $stmt = $db->prepare($query);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                echo "<p>✓ Table '$table' exists</p>";
            } else {
                echo "<p>✗ Table '$table' missing - please run database/schema.sql</p>";
            }
        }
        
        // Check sample data
        $query = "SELECT COUNT(*) as count FROM hotels";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result['count'] > 0) {
            echo "<p>✓ Sample data loaded</p>";
        } else {
            echo "<p>⚠ No sample data found - please run database/schema.sql</p>";
        }
        
    } else {
        echo "<p>✗ Database connection failed</p>";
    }
    
    // Check file permissions
    $files_to_check = [
        'index.html',
        'css/style.css',
        'js/script.js',
        'api/hotels.php',
        'api/flights.php',
        'api/contact.php',
        'api/pricing.php'
    ];
    
    foreach ($files_to_check as $file) {
        if (file_exists($file)) {
            echo "<p>✓ File exists: $file</p>";
        } else {
            echo "<p>✗ File missing: $file</p>";
        }
    }
    
    echo "<h2>Setup Complete!</h2>";
    echo "<p>Your Travel Management System is ready to use.</p>";
    echo "<p><a href='index.html'>Go to Website</a></p>";
    
} catch (Exception $e) {
    echo "<p>✗ Setup failed: " . $e->getMessage() . "</p>";
}
?>


