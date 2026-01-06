<?php
// Check Hyderabad bookings table structure
header("Content-Type: text/html; charset=utf-8");

echo "<h2>Hyderabad Bookings Table Check</h2>";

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
    echo "<p>Run: <code>HYDERABAD_SIMPLE_SETUP.sql</code> in phpMyAdmin</p>";
    exit;
}

echo "<p style='color:green;'>✅ Table exists</p>";

// Check columns
$columns = [];
$result = $conn->query("DESCRIBE hyderabad_bookings");
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

$required = ['area_name', 'booking_day', 'booking_date', 'booking_date_display', 'time_slot', 'duration_hours', 'vehicle_number'];
$missing = [];

foreach ($required as $col) {
    if (!in_array($col, $columns)) {
        $missing[] = $col;
    }
}

if (empty($missing)) {
    echo "<p style='color:green;'>✅ All required columns exist</p>";
    echo "<p>Columns: " . implode(", ", $columns) . "</p>";
} else {
    echo "<p style='color:red;'>❌ Missing columns: " . implode(", ", $missing) . "</p>";
    echo "<p>Run: <code>FIX_HYDERABAD_TABLE.sql</code> in phpMyAdmin</p>";
}

echo "<h3>Table Structure:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Column</th><th>Type</th><th>Null</th></tr>";
$result = $conn->query("DESCRIBE hyderabad_bookings");
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>










