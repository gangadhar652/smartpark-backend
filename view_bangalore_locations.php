<?php
header("Content-Type: text/html; charset=utf-8");
echo "<h2>Bangalore Locations</h2>";

include "bangalore_db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connected</p>";

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'bangalore_locations'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'bangalore_locations' does NOT exist!</p>";
    echo "<p>Please run the setup SQL script: <code>bangalore_locations_setup.sql</code> in phpMyAdmin.</p>";
    exit;
}

echo "<p style='color:green;'>✅ Table 'bangalore_locations' exists</p>";

// Count total locations
$countResult = $conn->query("SELECT COUNT(*) as total FROM bangalore_locations");
$countRow = $countResult->fetch_assoc();
$count = $countRow['total'];

echo "<p>Total Bangalore Locations: <strong>$count</strong></p>";

if ($count == 0) {
    echo "<p style='color:orange;'>⚠️ No locations found in database.</p>";
    echo "<p>Please run the setup SQL script to insert location data.</p>";
} else {
    // Display all locations
    echo "<h3>All Locations:</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background-color: #4CAF50; color: white;'>";
    echo "<th>ID</th>";
    echo "<th>Name</th>";
    echo "<th>Subtitle</th>";
    echo "<th>Spots</th>";
    echo "<th>Slots</th>";
    echo "<th>EV Slots</th>";
    echo "<th>Price</th>";
    echo "<th>Rating</th>";
    echo "<th>Reviews</th>";
    echo "<th>Status</th>";
    echo "<th>Created At</th>";
    echo "</tr>";

    $result = $conn->query("SELECT * FROM bangalore_locations ORDER BY name ASC");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td><strong>" . htmlspecialchars($row['name']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($row['subtitle'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['spots'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['slots'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['ev_slots'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['price'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['rating'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['reviews'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['status'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['created_at'] ?? 'N/A') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Test API endpoint
echo "<hr>";
echo "<h3>Test API Endpoint:</h3>";
echo "<p><a href='bangalore_locations.php' target='_blank'>View JSON Response</a></p>";

$conn->close();
?>










