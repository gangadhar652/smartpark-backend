<?php
// Debug script to test booking storage
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: text/html; charset=utf-8");

echo "<h2>Debug: Chennai Booking Storage</h2>";

// Test 1: Database Connection
echo "<h3>1. Testing Database Connection</h3>";
include "chennai_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed: " . ($conn->connect_error ?? "Connection not established") . "</p>";
    echo "<p>Check: XAMPP MySQL is running, database name is 'smartpark', username is 'root'</p>";
    exit;
}
echo "<p style='color:green;'>✅ Database connected</p>";

// Test 2: Check if table exists
echo "<h3>2. Checking Table Exists</h3>";
$tableCheck = $conn->query("SHOW TABLES LIKE 'chennai_bookings'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'chennai_bookings' does NOT exist!</p>";
    echo "<p>Run: <code>SIMPLE_SETUP.sql</code> in phpMyAdmin</p>";
    exit;
}
echo "<p style='color:green;'>✅ Table exists</p>";

// Test 3: Check table structure
echo "<h3>3. Checking Table Structure</h3>";
$columns = [];
$result = $conn->query("DESCRIBE chennai_bookings");
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
}

$required = ['area_name', 'booking_day', 'booking_date', 'booking_date_display', 'time_slot', 'duration_hours', 'vehicle_number', 'qr_code'];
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
    echo "<p>Run: <code>SIMPLE_SETUP.sql</code> in phpMyAdmin</p>";
    exit;
}

// Test 4: Test INSERT
echo "<h3>4. Testing INSERT Operation</h3>";
$testArea = "Test Area";
$testDay = "Mon";
$testDate = date('Y-m-d');
$testDateDisplay = date('d M');
$testSlot = "Morning";
$testDuration = 6;
$testVehicle = "TEST 01 AB 1234";
$testQR = "TEST" . rand(10000, 99999);

$stmt = $conn->prepare("INSERT INTO chennai_bookings (area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, qr_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    echo "<p style='color:red;'>❌ Failed to prepare statement: " . $conn->error . "</p>";
    exit;
}

$stmt->bind_param("sssssiss", $testArea, $testDay, $testDate, $testDateDisplay, $testSlot, $testDuration, $testVehicle, $testQR);

if ($stmt->execute()) {
    $insertId = $conn->insert_id;
    echo "<p style='color:green;'>✅ Test INSERT successful! ID: $insertId</p>";
    
    // Delete test record
    $conn->query("DELETE FROM chennai_bookings WHERE id = $insertId");
    echo "<p>Test record deleted.</p>";
} else {
    echo "<p style='color:red;'>❌ INSERT failed: " . $stmt->error . "</p>";
    exit;
}

$stmt->close();

// Test 5: Check API endpoint
echo "<h3>5. Testing API Endpoint</h3>";
echo "<p>API File: <code>chennai_create_booking.php</code></p>";

if (!file_exists("chennai_create_booking.php")) {
    echo "<p style='color:red;'>❌ File chennai_create_booking.php not found!</p>";
} else {
    echo "<p style='color:green;'>✅ File exists</p>";
    
    // Check file permissions
    if (is_readable("chennai_create_booking.php")) {
        echo "<p style='color:green;'>✅ File is readable</p>";
    } else {
        echo "<p style='color:red;'>❌ File is not readable</p>";
    }
}

// Test 6: Check current bookings
echo "<h3>6. Current Bookings in Database</h3>";
$result = $conn->query("SELECT COUNT(*) as total FROM chennai_bookings");
$count = $result->fetch_assoc()['total'];
echo "<p><strong>Total bookings: $count</strong></p>";

if ($count > 0) {
    echo "<p>Latest 5 bookings:</p>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Area</th><th>Day</th><th>Date</th><th>Time</th><th>Vehicle</th><th>QR Code</th></tr>";
    $result = $conn->query("SELECT * FROM chennai_bookings ORDER BY id DESC LIMIT 5");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['area_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_day']) . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['time_slot']) . "</td>";
        echo "<td>" . htmlspecialchars($row['vehicle_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['qr_code']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:orange;'>⚠️ No bookings found. Make a booking from Android app.</p>";
}

$conn->close();

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If all tests pass ✅, check Android app API URL in ApiClient.kt</li>";
echo "<li>Check XAMPP Apache is running</li>";
echo "<li>Test API endpoint: Use Postman or check Android app logs</li>";
echo "<li>View bookings: <a href='view_chennai_bookings.php'>view_chennai_bookings.php</a></li>";
echo "</ol>";
?>










