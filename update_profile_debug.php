<?php
// Debug version of update_profile.php with error reporting enabled
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering
ob_start();

// Set headers
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_clean();
    http_response_code(200);
    exit;
}

ob_clean();

// Include database connection
include "db.php";

// Check connection
if (!isset($conn) || !$conn) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection not established"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($conn->connect_error) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . $conn->connect_error
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Get JSON input
$raw_input = file_get_contents("php://input");
$data = json_decode($raw_input, true);

// Check if JSON decode failed
if (json_last_error() !== JSON_ERROR_NONE) {
    ob_clean();
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON: " . json_last_error_msg()
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$email = $data['email'] ?? '';
$full_name = $data['full_name'] ?? '';
$phone = $data['phone'] ?? '';

// Validation
if (empty($email)) {
    ob_clean();
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Email is required"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Check if user exists
$checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
if (!$checkStmt) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Prepare failed: " . $conn->error
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$checkStmt->bind_param("s", $email);
if (!$checkStmt->execute()) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Execute failed: " . $checkStmt->error
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $checkStmt->close();
    exit;
}

$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows === 0) {
    ob_clean();
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $checkStmt->close();
    $conn->close();
    exit;
}

$checkStmt->close();

// Build update query
$updateFields = [];
$params = [];
$types = "";

if (!empty($full_name)) {
    $updateFields[] = "full_name = ?";
    $params[] = $full_name;
    $types .= "s";
}

if (!empty($phone)) {
    $updateFields[] = "phone = ?";
    $params[] = $phone;
    $types .= "s";
}

if (empty($updateFields)) {
    ob_clean();
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "No fields to update"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $conn->close();
    exit;
}

// Add email for WHERE clause
$params[] = $email;
$types .= "s";

$query = "UPDATE users SET " . implode(", ", $updateFields) . " WHERE email = ?";

try {
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        ob_clean();
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Failed to prepare statement: " . $conn->error . " | Query: " . $query
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $conn->close();
        exit;
    }
    
    if (!$stmt->bind_param($types, ...$params)) {
        ob_clean();
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Failed to bind parameters: " . $stmt->error
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $stmt->close();
        $conn->close();
        exit;
    }
    
    if (!$stmt->execute()) {
        ob_clean();
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Failed to execute: " . $stmt->error
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $stmt->close();
        $conn->close();
        exit;
    }
    
    ob_clean();
    if ($stmt->affected_rows > 0) {
        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "message" => "Profile updated successfully"
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } else {
        http_response_code(200);
        echo json_encode([
            "status" => "error",
            "message" => "No changes were made"
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Exception: " . $e->getMessage() . " | Line: " . $e->getLine()
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

if ($conn) {
    $conn->close();
}
exit();



