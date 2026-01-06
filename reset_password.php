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
$newPassword = isset($data['new_password']) ? trim($data['new_password']) : '';

// Validation
if (empty($email) || empty($otp) || empty($newPassword)) {
    sendJson(["status" => "error", "message" => "Email, OTP, and new password are required"]);
}

// Validate password length
if (strlen($newPassword) < 6) {
    sendJson(["status" => "error", "message" => "Password must be at least 6 characters"]);
}

// Check if password_resets table exists
$tableCheck = $conn->query("SHOW TABLES LIKE 'password_resets'");
if (!$tableCheck || $tableCheck->num_rows == 0) {
    sendJson(["status" => "error", "message" => "Password reset table does not exist"]);
}

// Verify OTP - check if it exists and was recently used (within last 10 minutes)
$verifyStmt = $conn->prepare(
    "SELECT id, email, otp, expires_at, used, created_at 
     FROM password_resets 
     WHERE email = ? AND otp = ?
     ORDER BY created_at DESC 
     LIMIT 1"
);

if (!$verifyStmt) {
    sendJson(["status" => "error", "message" => "Database query failed: " . $conn->error]);
}

$verifyStmt->bind_param("ss", $email, $otp);
$verifyStmt->execute();
$otpResult = $verifyStmt->get_result();

if ($otpResult->num_rows === 0) {
    sendJson(["status" => "error", "message" => "Invalid OTP. Please verify OTP first."]);
}

$otpRecord = $otpResult->fetch_assoc();

// Check if OTP was used (allow if used within last 10 minutes)
$createdAt = strtotime($otpRecord['created_at']);
$now = time();
$timeDiff = $now - $createdAt;

if ($otpRecord['used'] == 1 && $timeDiff > 600) {
    // OTP was used more than 10 minutes ago
    sendJson(["status" => "error", "message" => "OTP has expired. Please request a new one."]);
}

// Check if OTP has expired
$expiresAt = strtotime($otpRecord['expires_at']);
if ($now > $expiresAt) {
    sendJson(["status" => "error", "message" => "OTP has expired. Please request a new one."]);
}

// Check if user exists
$checkUser = $conn->prepare("SELECT email FROM users WHERE email = ?");
if (!$checkUser) {
    sendJson(["status" => "error", "message" => "Database query failed: " . $conn->error]);
}

$checkUser->bind_param("s", $email);
$checkUser->execute();
$userResult = $checkUser->get_result();

if ($userResult->num_rows === 0) {
    sendJson(["status" => "error", "message" => "User not found"]);
}

// Hash new password
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

if ($hashedPassword === false) {
    sendJson(["status" => "error", "message" => "Failed to hash password"]);
}

// Update password
$updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
if (!$updateStmt) {
    sendJson(["status" => "error", "message" => "Failed to prepare update statement: " . $conn->error]);
}

$updateStmt->bind_param("ss", $hashedPassword, $email);

if (!$updateStmt->execute()) {
    sendJson(["status" => "error", "message" => "Failed to reset password: " . $updateStmt->error]);
}

// Mark all OTPs for this email as used
$markUsedStmt = $conn->prepare("UPDATE password_resets SET used = 1 WHERE email = ?");
if ($markUsedStmt) {
    $markUsedStmt->bind_param("s", $email);
    $markUsedStmt->execute();
}

// Delete expired OTPs (cleanup)
$deleteExpired = $conn->prepare("DELETE FROM password_resets WHERE expires_at < NOW()");
if ($deleteExpired) {
    $deleteExpired->execute();
}

// Success
sendJson([
    "status" => "success",
    "message" => "Password reset successfully"
]);

$conn->close();
?>
