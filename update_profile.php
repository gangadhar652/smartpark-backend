<?php
// Start output buffering early
ob_start();

// Set headers first
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_clean();
    http_response_code(200);
    exit;
}

// Clean any output before including files
ob_clean();

// Include database connection
include "db.php";

// Check connection
if (!isset($conn) || !$conn) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection not established. Please check XAMPP MySQL is running."
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($conn->connect_error) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed: " . $conn->connect_error . ". Please check XAMPP MySQL is running."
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
$vehicle_number = $data['vehicle_number'] ?? '';

// Validation
if (empty($email)) {
    ob_clean();
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Email is required to identify the user"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (empty($full_name) && empty($phone)) {
    ob_clean();
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "At least one field (name or phone) must be provided"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Check if user exists
$checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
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

// Build update query dynamically based on provided fields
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

if (!empty($vehicle_number) || isset($data['vehicle_number'])) {
    $updateFields[] = "vehicle_number = ?";
    $params[] = $vehicle_number;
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
$stmt = $conn->prepare($query);

if (!$stmt) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare statement: " . $conn->error
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $conn->close();
    exit;
}

try {
    $stmt->bind_param($types, ...$params);
    
    ob_clean();
    if ($stmt->execute()) {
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
    } else {
        http_response_code(500);
        echo json_encode([
            "status" => "error",
            "message" => "Failed to update profile: " . $stmt->error
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
    
    $stmt->close();
} catch (Exception $e) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Server error: " . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

if ($conn) {
    $conn->close();
}
exit();

