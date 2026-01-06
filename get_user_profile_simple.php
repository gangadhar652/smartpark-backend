<?php
// Simplified version - Get user profile by email
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include "db.php";

if (!isset($conn) || !$conn || $conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Get email from query parameter or POST data
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $email = $_GET['email'] ?? '';
} else {
    $raw_input = file_get_contents("php://input");
    $data = json_decode($raw_input, true);
    $email = $data['email'] ?? '';
}

if (empty($email)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "Email is required"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Get user profile
$stmt = $conn->prepare("SELECT full_name, email, phone, vehicle_number, created_at FROM users WHERE email = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare statement: " . $conn->error
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$stmt->bind_param("s", $email);
if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to execute: " . $stmt->error
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $stmt->close();
    exit;
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $stmt->close();
    $conn->close();
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// Get booking count - simplified to avoid errors
$bookingCount = 0;
try {
    // Try to get count from get_all_bookings.php logic or count manually
    $bookingStmt = $conn->prepare("SELECT COUNT(*) as count FROM chennai_bookings WHERE email = ?");
    if ($bookingStmt) {
        $bookingStmt->bind_param("s", $email);
        $bookingStmt->execute();
        $bookingResult = $bookingStmt->get_result();
        if ($bookingResult) {
            $bookingRow = $bookingResult->fetch_assoc();
            $bookingCount += $bookingRow['count'] ?? 0;
        }
        $bookingStmt->close();
    }
} catch (Exception $e) {
    // Ignore booking count errors
}

http_response_code(200);
echo json_encode([
    "status" => "success",
    "data" => [
        "full_name" => $user['full_name'],
        "email" => $user['email'],
        "phone" => $user['phone'],
        "vehicle_number" => $user['vehicle_number'] ?? "",
        "bookings_count" => $bookingCount,
        "points" => 0,
        "rating" => "4.9"
    ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$conn->close();
exit;


