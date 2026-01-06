<?php
// View all Hyderabad bookings stored in database
header("Content-Type: text/html; charset=utf-8");

echo "<h2>Hyderabad Bookings - Stored Data</h2>";

include "hyderabad_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed: " . ($conn->connect_error ?? "Connection not established") . "</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connected</p>";

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'hyderabad_bookings'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'hyderabad_bookings' does NOT exist!</p>";
    echo "<p>Please run: <code>hyderabad_setup.sql</code></p>";
    exit;
}

// Get total count
$countResult = $conn->query("SELECT COUNT(*) as total FROM hyderabad_bookings");
$count = $countResult->fetch_assoc()['total'];

echo "<p><strong>Total Bookings: $count</strong></p>";

if ($count == 0) {
    echo "<p style='color:orange;'>⚠️ No bookings found in database yet.</p>";
    echo "<p>Make a booking from the Android app to see data here.</p>";
} else {
    // Display all bookings
    echo "<h3>All Bookings:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background-color: #4CAF50; color: white;'>";
    echo "<th>ID</th>";
    echo "<th>Area</th>";
    echo "<th>Day</th>";
    echo "<th>Date</th>";
    echo "<th>Date Display</th>";
    echo "<th>Time Slot</th>";
    echo "<th>Duration</th>";
    echo "<th>Vehicle</th>";
    echo "<th>Status</th>";
    echo "<th>Created At</th>";
    echo "</tr>";

    $result = $conn->query("SELECT * FROM hyderabad_bookings ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['area_name'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_day'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_date'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_date_display'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['time_slot'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['duration_hours'] ?? 'N/A') . " hrs</td>";
        echo "<td>" . htmlspecialchars($row['vehicle_number'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['status'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['created_at'] ?? 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

$conn->close();
?>










