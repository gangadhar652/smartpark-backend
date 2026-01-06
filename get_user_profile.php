<?php
// Get user profile by email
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
$stmt->execute();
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

// Get booking count - match by vehicle_number since booking tables don't have email column
$bookingCount = 0;
$vehicleNumber = $user['vehicle_number'] ?? '';

if (!empty($vehicleNumber)) {
    try {
        // Try each booking table separately - match by vehicle_number
        $tables = ['chennai_bookings', 'hyderabad_bookings', 'bangalore_bookings', 'mumbai_bookings', 
                   'mumbai_ev_bookings', 'delhi_ev_bookings', 'bangalore_ev_bookings', 'pune_ev_bookings'];
        
        foreach ($tables as $table) {
            // Check if table exists
            $tableCheck = $conn->query("SHOW TABLES LIKE '$table'");
            if ($tableCheck && $tableCheck->num_rows > 0) {
                // Check if vehicle_number column exists
                $columnCheck = $conn->query("SHOW COLUMNS FROM `$table` LIKE 'vehicle_number'");
                if ($columnCheck && $columnCheck->num_rows > 0) {
                    $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM `$table` WHERE vehicle_number = ?");
                    if ($checkStmt) {
                        $checkStmt->bind_param("s", $vehicleNumber);
                        if ($checkStmt->execute()) {
                            $checkResult = $checkStmt->get_result();
                            if ($checkResult) {
                                $checkRow = $checkResult->fetch_assoc();
                                $bookingCount += $checkRow['count'] ?? 0;
                            }
                        }
                        $checkStmt->close();
                    }
                }
            }
        }
    } catch (Exception $e) {
        // Ignore booking count errors - just use 0
        $bookingCount = 0;
    }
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
        "points" => 0, // Can be calculated later
        "rating" => "4.9" // Default rating
    ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$conn->close();
exit;

