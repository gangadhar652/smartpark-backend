<?php
header("Content-Type: text/html; charset=utf-8");
echo "<h2>Bangalore Bookings</h2>";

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
    echo "<p>Please run the setup SQL script: <code>bangalore_setup.sql</code> or <code>BANGALORE_SIMPLE_SETUP.sql</code> in phpMyAdmin.</p>";
    exit;
}

echo "<p style='color:green;'>✅ Table 'bangalore_bookings' exists</p>";

// Get column names to display
$columns_result = $conn->query("SHOW COLUMNS FROM bangalore_bookings");
$columns_to_display = [];
while ($row = $columns_result->fetch_assoc()) {
    $columns_to_display[] = $row['Field'];
}

// Count total bookings
$countResult = $conn->query("SELECT COUNT(*) as total FROM bangalore_bookings");
$countRow = $countResult->fetch_assoc();
$count = $countRow['total'];

echo "<p>Total Bangalore Bookings: <strong>$count</strong></p>";

if ($count == 0) {
    echo "<p style='color:orange;'>⚠️ No bookings found in database yet.</p>";
    echo "<p>Make a booking from the Android app to see data here.</p>";
} else {
    // Display all bookings
    echo "<h3>All Bookings:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background-color: #4CAF50; color: white;'>";
    foreach ($columns_to_display as $col) {
        echo "<th>" . htmlspecialchars(ucwords(str_replace('_', ' ', $col))) . "</th>";
    }
    echo "</tr>";

    $result = $conn->query("SELECT * FROM bangalore_bookings ORDER BY created_at DESC");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($columns_to_display as $col) {
            echo "<td>" . htmlspecialchars($row[$col] ?? 'N/A') . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

$conn->close();
?>










