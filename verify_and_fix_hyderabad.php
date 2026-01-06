<?php
// Verify and fix Hyderabad bookings table
header("Content-Type: text/html; charset=utf-8");

echo "<h2>Verify and Fix Hyderabad Bookings Table</h2>";

include "hyderabad_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connected</p>";

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'hyderabad_bookings'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'hyderabad_bookings' does NOT exist!</p>";
    echo "<p>Creating table...</p>";
    
    $createSQL = "CREATE TABLE hyderabad_bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        area_name VARCHAR(100) NOT NULL,
        booking_day VARCHAR(10) NOT NULL,
        booking_date DATE NOT NULL,
        booking_date_display VARCHAR(50) NOT NULL,
        time_slot VARCHAR(100) NOT NULL,
        duration_hours INT DEFAULT 6,
        vehicle_number VARCHAR(50) NOT NULL,
        status VARCHAR(20) DEFAULT 'confirmed',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if ($conn->query($createSQL)) {
        echo "<p style='color:green;'>✅ Table created successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Failed to create table: " . $conn->error . "</p>";
        exit;
    }
} else {
    echo "<p style='color:green;'>✅ Table exists</p>";
}

// Check and add missing columns
$columns = [];
$result = $conn->query("DESCRIBE hyderabad_bookings");
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

echo "<h3>Current Columns:</h3>";
echo "<p>" . implode(", ", $columns) . "</p>";

$required = [
    'area_name' => 'VARCHAR(100)',
    'booking_day' => 'VARCHAR(10)',
    'booking_date_display' => 'VARCHAR(50)'
];

$added = [];

foreach ($required as $col => $type) {
    if (!in_array($col, $columns)) {
        echo "<p>Adding column: <strong>$col</strong>...</p>";
        
        $position = '';
        if ($col == 'area_name') {
            $position = 'AFTER id';
        } elseif ($col == 'booking_day') {
            $position = 'AFTER area_name';
        } elseif ($col == 'booking_date_display') {
            $position = 'AFTER booking_date';
        }
        
        $alterSQL = "ALTER TABLE hyderabad_bookings ADD COLUMN $col $type $position";
        
        if ($conn->query($alterSQL)) {
            echo "<p style='color:green;'>✅ Column '$col' added successfully!</p>";
            $added[] = $col;
        } else {
            echo "<p style='color:red;'>❌ Failed to add column '$col': " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:green;'>✅ Column '$col' already exists</p>";
    }
}

if (empty($added)) {
    echo "<p style='color:green;'><strong>✅ All required columns exist! No changes needed.</strong></p>";
} else {
    echo "<p style='color:green;'><strong>✅ Added columns: " . implode(", ", $added) . "</strong></p>";
}

// Show final table structure
echo "<h3>Final Table Structure:</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #4CAF50; color: white;'><th>Column</th><th>Type</th><th>Null</th><th>Key</th></tr>";
$result = $conn->query("DESCRIBE hyderabad_bookings");
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td><strong>" . $row['Field'] . "</strong></td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . ($row['Key'] ?: '-') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test insert
echo "<h3>Test Insert:</h3>";
$testSQL = "INSERT INTO hyderabad_bookings (area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number) 
            VALUES ('Test Area', 'Mon', CURDATE(), DATE_FORMAT(CURDATE(), '%d %b'), 'Morning', 6, 'TEST123')";
            
if ($conn->query($testSQL)) {
    $testId = $conn->insert_id;
    echo "<p style='color:green;'>✅ Test insert successful! ID: $testId</p>";
    
    // Delete test record
    $conn->query("DELETE FROM hyderabad_bookings WHERE id = $testId");
    echo "<p>Test record deleted.</p>";
} else {
    echo "<p style='color:red;'>❌ Test insert failed: " . $conn->error . "</p>";
}

$conn->close();

echo "<hr>";
echo "<p><strong>✅ Table is now ready for bookings!</strong></p>";
echo "<p>Try making a booking from your Android app now.</p>";
?>










