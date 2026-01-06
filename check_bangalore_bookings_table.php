<?php
header("Content-Type: text/html; charset=utf-8");
echo "<h2>Check Bangalore Bookings Table</h2>";

include "bangalore_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connected</p>";

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'bangalore_bookings'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'bangalore_bookings' does NOT exist!</p>";
    echo "<p>Please run the setup SQL script: <code>FIX_BANGALORE_BOOKINGS_NOW.sql</code> in phpMyAdmin.</p>";
    exit;
}

echo "<p style='color:green;'>✅ Table 'bangalore_bookings' exists</p>";

// Check required columns
$required_columns = ['area_name', 'booking_day', 'booking_date', 'booking_date_display', 'time_slot', 'duration_hours', 'vehicle_number'];
$missing_columns = [];
$existing_columns = [];

$result = $conn->query("DESCRIBE bangalore_bookings");
while ($row = $result->fetch_assoc()) {
    $existing_columns[] = $row['Field'];
}

echo "<h3>Table Structure:</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #4CAF50; color: white;'><th>Column</th><th>Type</th><th>Null</th><th>Key</th></tr>";
$result = $conn->query("DESCRIBE bangalore_bookings");
while ($row = $result->fetch_assoc()) {
    $colName = $row['Field'];
    $isRequired = in_array($colName, $required_columns);
    $color = $isRequired ? 'green' : 'black';
    echo "<tr>";
    echo "<td style='color:$color;'><strong>" . $row['Field'] . "</strong></td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . ($row['Key'] ?: '-') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check for missing columns
foreach ($required_columns as $col) {
    if (!in_array($col, $existing_columns)) {
        $missing_columns[] = $col;
    }
}

if (empty($missing_columns)) {
    echo "<p style='color:green;'><strong>✅ All required columns exist! Table is ready.</strong></p>";
} else {
    echo "<p style='color:red;'><strong>❌ Missing columns: " . implode(', ', $missing_columns) . "</strong></p>";
    echo "<p>Please run: <code>FIX_BANGALORE_BOOKINGS_NOW.sql</code> in phpMyAdmin</p>";
}

$conn->close();
?>










