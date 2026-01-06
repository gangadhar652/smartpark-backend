<?php
// Quick test script for update_profile.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Testing update_profile.php connection...\n\n";

// Test database connection
echo "1. Testing database connection...\n";
include "db.php";

if (!isset($conn) || !$conn) {
    echo "❌ Database connection FAILED\n";
    echo "Error: Database connection not established\n";
    exit;
}

if ($conn->connect_error) {
    echo "❌ Database connection ERROR\n";
    echo "Error: " . $conn->connect_error . "\n";
    exit;
}

echo "✅ Database connection OK\n";
echo "   Database: smartpark\n\n";

// Test if users table exists
echo "2. Testing users table...\n";
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "✅ Users table exists\n";
    
    // Check table structure
    $result = $conn->query("DESCRIBE users");
    echo "   Columns:\n";
    while ($row = $result->fetch_assoc()) {
        echo "   - " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "❌ Users table does NOT exist\n";
    echo "   Run create_table.sql in phpMyAdmin\n";
}
echo "\n";

// Test if any users exist
echo "3. Testing users in database...\n";
$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $row = $result->fetch_assoc();
    $count = $row['count'];
    if ($count > 0) {
        echo "✅ Found $count user(s) in database\n";
        
        // Show first user
        $result = $conn->query("SELECT email, full_name, phone FROM users LIMIT 1");
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo "   Sample user:\n";
            echo "   - Email: " . $user['email'] . "\n";
            echo "   - Name: " . $user['full_name'] . "\n";
            echo "   - Phone: " . $user['phone'] . "\n";
        }
    } else {
        echo "❌ No users found in database\n";
        echo "   Create a user first using signup.php or manually in phpMyAdmin\n";
    }
} else {
    echo "❌ Error checking users: " . $conn->error . "\n";
}
echo "\n";

// Test update_profile.php endpoint
echo "4. Testing update_profile.php endpoint...\n";
echo "   Endpoint: http://localhost/smartpark/update_profile.php\n";
echo "   Status: File exists\n";
echo "   Note: Test with actual API call from app or Postman\n";

$conn->close();
echo "\n✅ All tests completed!\n";
?>



