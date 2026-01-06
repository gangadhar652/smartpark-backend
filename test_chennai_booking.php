<?php
// Test script for Chennai booking API
header("Content-Type: text/html; charset=utf-8");

echo "<h2>Chennai Booking API Test</h2>";

// Test database connection
include "chennai_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed: " . ($conn->connect_error ?? "Connection not established") . "</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connection successful</p>";

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'chennai_bookings'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'chennai_bookings' does NOT exist!</p>";
    echo "<p>Please run the SQL script: <code>chennai_setup.sql</code></p>";
    exit;
}

echo "<p style='color:green;'>✅ Table 'chennai_bookings' exists</p>";

// Check table structure
echo "<h3>Table Structure:</h3>";
$structure = $conn->query("DESCRIBE chennai_bookings");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
while ($row = $structure->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Check if booking_day and booking_date_display columns exist
$hasBookingDay = false;
$hasBookingDateDisplay = false;
$structure = $conn->query("DESCRIBE chennai_bookings");
while ($row = $structure->fetch_assoc()) {
    if ($row['Field'] == 'booking_day') $hasBookingDay = true;
    if ($row['Field'] == 'booking_date_display') $hasBookingDateDisplay = true;
}

if (!$hasBookingDay || !$hasBookingDateDisplay) {
    echo "<p style='color:red;'>❌ Missing columns! booking_day: " . ($hasBookingDay ? "✅" : "❌") . ", booking_date_display: " . ($hasBookingDateDisplay ? "✅" : "❌") . "</p>";
    echo "<p>Please run: <code>update_chennai_bookings_table.sql</code></p>";
} else {
    echo "<p style='color:green;'>✅ All required columns exist</p>";
}

// Test API endpoint with sample data
echo "<h3>Test API Endpoint:</h3>";
echo "<p>You can test the API by sending a POST request with this JSON:</p>";
echo "<pre>";
echo json_encode([
    "area_name" => "T Nagar",
    "booking_day" => "Mon",
    "booking_date" => "2024-01-15",
    "booking_date_display" => "15 Jan",
    "time_slot" => "Morning",
    "duration_hours" => 6,
    "vehicle_number" => "TN 01 AB 1234"
], JSON_PRETTY_PRINT);
echo "</pre>";

$conn->close();
?>










