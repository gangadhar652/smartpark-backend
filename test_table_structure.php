<?php
include "db.php";

if (!isset($conn) || $conn->connect_error) {
    die("Database connection failed");
}

echo "Checking users table structure...\n\n";

// Check if id column exists
$result = $conn->query("DESCRIBE users");
$columns = [];
$hasId = false;

while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
    if ($row['Field'] === 'id') {
        $hasId = true;
    }
    echo "Column: " . $row['Field'] . " (" . $row['Type'] . ")\n";
}

echo "\n";
echo "Has 'id' column: " . ($hasId ? "YES" : "NO") . "\n";
echo "All columns: " . implode(", ", $columns) . "\n";

// Test the query that update_profile.php uses
echo "\nTesting query: SELECT id FROM users WHERE email = ?\n";
$testEmail = "dereddygangadharreddy@gmail.com";
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
if ($stmt) {
    $stmt->bind_param("s", $testEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        echo "Query works! Found " . $result->num_rows . " row(s)\n";
    } else {
        echo "Query failed: " . $stmt->error . "\n";
    }
    $stmt->close();
} else {
    echo "Prepare failed: " . $conn->error . "\n";
}

$conn->close();
?>



