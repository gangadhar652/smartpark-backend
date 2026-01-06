<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(200);
    exit;
}

function sendJson($data) {
    ob_end_clean();
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

include "db.php";

if (!isset($conn) || !$conn) {
    sendJson(["status" => "error", "message" => "Database connection failed"]);
}

// Read JSON input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data) {
    sendJson(["status" => "error", "message" => "Invalid JSON input"]);
}

$email = isset($data['email']) ? trim($data['email']) : '';
$otp = isset($data['otp']) ? trim($data['otp']) : '';

// Validation
if (empty($email) || empty($otp)) {
    sendJson(["status" => "error", "message" => "Email and OTP are required"]);
}

// Validate OTP format (6 digits)
if (!preg_match('/^\d{6}$/', $otp)) {
    sendJson(["status" => "error", "message" => "Invalid OTP format. Must be 6 digits."]);
}

// Check if password_resets table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'password_resets'");
if (!$tableCheck || $tableCheck->num_rows == 0) {
    sendJson(["status" => "error", "message" => "Password reset table does not exist"]);
}

// First, check if OTP exists (without expiration check for debugging)
$checkStmt = $conn->prepare(
    "SELECT id, email, otp, expires_at, used, created_at 
     FROM password_resets 
     WHERE email = ? AND otp = ?
     ORDER BY created_at DESC 
     LIMIT 1"
);

if (!$checkStmt) {
    sendJson(["status" => "error", "message" => "Database query failed: " . $conn->error]);
}

$checkStmt->bind_param("ss", $email, $otp);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows === 0) {
    // Check if email exists but OTP is different
    $emailCheck = $conn->prepare("SELECT otp, expires_at, used FROM password_resets WHERE email = ? ORDER BY created_at DESC LIMIT 1");
    if ($emailCheck) {
        $emailCheck->bind_param("s", $email);
        $emailCheck->execute();
        $emailResult = $emailCheck->get_result();
        if ($emailResult->num_rows > 0) {
            $emailData = $emailResult->fetch_assoc();
            sendJson([
                "status" => "error", 
                "message" => "OTP mismatch. Please check the OTP you entered."
            ]);
        }
    }
    sendJson(["status" => "error", "message" => "Invalid OTP. Please check and try again."]);
}

$otpRecord = $checkResult->fetch_assoc();

// Check if OTP is already used
if ($otpRecord['used'] == 1) {
    sendJson(["status" => "error", "message" => "This OTP has already been used. Please request a new one."]);
}

// Check if OTP has expired
$expiresAt = strtotime($otpRecord['expires_at']);
$now = time();

if ($now > $expiresAt) {
    sendJson([
        "status" => "error", 
        "message" => "OTP has expired. Please request a new OTP."
    ]);
}

// OTP is valid - mark as used
$updateStmt = $conn->prepare("UPDATE password_resets SET used = 1 WHERE id = ?");
if ($updateStmt) {
    $updateStmt->bind_param("i", $otpRecord['id']);
    $updateStmt->execute();
}

// Success
sendJson([
    "status" => "success",
    "message" => "OTP verified successfully"
]);

$conn->close();
?>

