<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include "db.php";

/* Read JSON input */
$data = json_decode(file_get_contents("php://input"), true);

$fullName = $data['full_name'] ?? '';
$email    = $data['email'] ?? '';
$phone    = $data['phone'] ?? '';
$vehicle  = $data['vehicle_number'] ?? '';
$password = $data['password'] ?? '';

/* Validation */
if (empty($fullName) || empty($email) || empty($phone) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required"
    ]);
    exit;
}

/* Check if email already exists */
$check = $conn->prepare("SELECT email FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Email already registered"
    ]);
    exit;
}

/* Hash password */
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

/* Insert user */
$stmt = $conn->prepare(
    "INSERT INTO users (full_name, email, phone, vehicle_number, password)
     VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param("sssss", $fullName, $email, $phone, $vehicle, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Signup successful"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Signup failed"
    ]);
}

$conn->close();
?>
