<?php
// Start output buffering early
ob_start();

// Set headers first
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_clean();
    http_response_code(200);
    exit;
}

// Clean any output before including files
ob_clean();

// Include database connection
include "bangalore_db.php";

// Check connection
if (!isset($conn) || !$conn || $conn->connect_error) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . ($conn->connect_error ?? "Connection not established")
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

// Fetch all Bangalore locations
$sql = "SELECT * FROM bangalore_locations ORDER BY name ASC";
$result = $conn->query($sql);

if (!$result) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Query failed: " . $conn->error
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $conn->close();
    exit();
}

$locations = [];
while ($row = $result->fetch_assoc()) {
    $locations[] = [
        "id" => intval($row['id']),
        "name" => $row['name'],
        "subtitle" => $row['subtitle'] ?? null,
        "spots" => $row['spots'] ?? null,
        "slots" => $row['slots'] ?? null,
        "ev_slots" => $row['ev_slots'] ?? null,
        "price" => $row['price'] ?? null,
        "rating" => $row['rating'] ? floatval($row['rating']) : null,
        "reviews" => $row['reviews'] ? intval($row['reviews']) : null,
        "status" => $row['status'] ?? null
    ];
}

ob_clean();
http_response_code(200);
echo json_encode([
    "status" => "success",
    "locations" => $locations
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$conn->close();
exit();
?>
