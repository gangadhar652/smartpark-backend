<?php
header("Content-Type: text/html; charset=utf-8");
echo "<h2>Bangalore EV Bookings</h2>";

include "bangalore_ev_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connected</p>";

$tableCheck = $conn->query("SHOW TABLES LIKE 'bangalore_ev_bookings'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'bangalore_ev_bookings' does NOT exist!</p>";
    echo "<p>Run: <code>BANGALORE_EV_SIMPLE_SETUP.sql</code> in phpMyAdmin</p>";
    exit;
}
echo "<p style='color:green;'>✅ Table 'bangalore_ev_bookings' exists</p>";

$countResult = $conn->query("SELECT COUNT(*) as total FROM bangalore_ev_bookings");
$countRow = $countResult->fetch_assoc();
$count = $countRow['total'];
echo "<p>Total bookings: <strong>$count</strong></p>";

if ($count == 0) {
    echo "<p style='color:orange;'>⚠️ No bookings found in database yet.</p>";
    echo "<p>Make a booking from the Android app to see data here.</p>";
} else {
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

    $result = $conn->query("SELECT * FROM bangalore_ev_bookings ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['area_name'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_day'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_date'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_date_display'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['time_slot'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['duration_hours'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['vehicle_number'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['status'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['created_at'] ?? 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
$conn->close();
?>









