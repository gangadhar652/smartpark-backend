<?php
// Test script to simulate a booking and verify data storage
header("Content-Type: text/html; charset=utf-8");

echo "<h2>Test Booking Storage</h2>";

include "chennai_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connected</p>";

// Test data
$testData = [
    'area_name' => 'T Nagar',
    'booking_day' => 'Mon',
    'booking_date' => date('Y-m-d'),
    'booking_date_display' => date('d M'),
    'time_slot' => 'Morning',
    'duration_hours' => 6,
    'vehicle_number' => 'TN 01 AB 1234'
];

echo "<h3>Test Data:</h3>";
echo "<pre>";
print_r($testData);
echo "</pre>";

// Check if columns exist
$checkColumns = $conn->query("SHOW COLUMNS FROM chennai_bookings LIKE 'booking_day'");
if ($checkColumns->num_rows == 0) {
    echo "<p style='color:red;'>❌ Missing 'booking_day' column. Run update_chennai_bookings_simple.sql</p>";
    exit;
}

$checkColumns = $conn->query("SHOW COLUMNS FROM chennai_bookings LIKE 'booking_date_display'");
if ($checkColumns->num_rows == 0) {
    echo "<p style='color:red;'>❌ Missing 'booking_date_display' column. Run update_chennai_bookings_simple.sql</p>";
    exit;
}

echo "<p style='color:green;'>✅ All required columns exist</p>";

// Try to insert test data
$qr_code = "TEST" . rand(10000, 99999);
$stmt = $conn->prepare("INSERT INTO chennai_bookings (area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number, qr_code) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    echo "<p style='color:red;'>❌ Failed to prepare statement: " . $conn->error . "</p>";
    exit;
}

$stmt->bind_param("sssssiss", 
    $testData['area_name'],
    $testData['booking_day'],
    $testData['booking_date'],
    $testData['booking_date_display'],
    $testData['time_slot'],
    $testData['duration_hours'],
    $testData['vehicle_number'],
    $qr_code
);

if ($stmt->execute()) {
    echo "<p style='color:green;'>✅ Test booking inserted successfully!</p>";
    echo "<p><strong>Booking ID:</strong> " . $conn->insert_id . "</p>";
    echo "<p><strong>QR Code:</strong> " . $qr_code . "</p>";
    echo "<p>View all bookings: <a href='view_chennai_bookings.php'>view_chennai_bookings.php</a></p>";
} else {
    echo "<p style='color:red;'>❌ Failed to insert: " . $stmt->error . "</p>";
}

$stmt->close();
$conn->close();
?>










