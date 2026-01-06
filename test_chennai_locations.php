<?php
// Test script to check Chennai locations database
header("Content-Type: text/html; charset=utf-8");

echo "<h2>Chennai Locations Database Test</h2>";

// Test database connection
include "chennai_db.php";

if (!$conn || $conn->connect_error) {
    echo "<p style='color:red;'>❌ Database connection failed: " . ($conn->connect_error ?? "Unknown error") . "</p>";
    exit;
}

echo "<p style='color:green;'>✅ Database connection successful</p>";

// Check if table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'chennai_locations'");
if ($tableCheck->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'chennai_locations' does NOT exist!</p>";
    echo "<p>Please run the SQL script: <code>chennai_setup.sql</code></p>";
    exit;
}

echo "<p style='color:green;'>✅ Table 'chennai_locations' exists</p>";

// Check table structure
echo "<h3>Table Structure:</h3>";
$structure = $conn->query("DESCRIBE chennai_locations");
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

// Check row count
$countResult = $conn->query("SELECT COUNT(*) as count FROM chennai_locations");
$count = $countResult->fetch_assoc()['count'];
echo "<h3>Row Count: $count</h3>";

if ($count == 0) {
    echo "<p style='color:red;'>❌ Table is EMPTY! No locations found.</p>";
    echo "<p>Please run the SQL script: <code>chennai_setup.sql</code> to insert data.</p>";
} else {
    echo "<p style='color:green;'>✅ Found $count locations</p>";
}

// Display all locations
$res = $conn->query("SELECT * FROM chennai_locations ORDER BY name");
echo "<h3>All Locations:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Name</th><th>Subtitle</th><th>Spots</th><th>Slots</th><th>EV Slots</th><th>Price</th><th>Rating</th></tr>";

while ($row = $res->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . ($row['id'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['name'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['subtitle'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['spots'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['slots'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['ev_slots'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['price'] ?? 'NULL') . "</td>";
    echo "<td>" . ($row['rating'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test API endpoint response
echo "<h3>API Response Test:</h3>";
echo "<pre>";
ob_start();
include "chennai_locations.php";
$apiOutput = ob_get_clean();
echo htmlspecialchars($apiOutput);
echo "</pre>";

$conn->close();
?>










