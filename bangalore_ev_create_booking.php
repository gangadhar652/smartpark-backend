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
include "bangalore_ev_db.php";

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
    exit();
}

$area = $data['area_name'] ?? '';
$day = $data['booking_day'] ?? '';
$date = $data['booking_date'] ?? '';
$date_display = $data['booking_date_display'] ?? '';
$slot = $data['time_slot'] ?? '';
$duration = intval($data['duration_hours'] ?? 6);
$vehicle = $data['vehicle_number'] ?? '';

if (empty($area) || empty($day) || empty($date) || empty($date_display) || empty($slot) || empty($vehicle)) {
    ob_clean();
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required. Received: area=" . ($area ?: "empty") . ", day=" . ($day ?: "empty") . ", date=" . ($date ?: "empty") . ", date_display=" . ($date_display ?: "empty") . ", slot=" . ($slot ?: "empty") . ", vehicle=" . ($vehicle ?: "empty")
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit();
}

// Check if required columns exist
$required_columns = ['area_name', 'booking_day', 'booking_date', 'booking_date_display', 'time_slot', 'duration_hours', 'vehicle_number'];
$missing_columns = [];
foreach ($required_columns as $col) {
    $check = $conn->query("SHOW COLUMNS FROM bangalore_ev_bookings LIKE '$col'");
    if ($check->num_rows == 0) {
        $missing_columns[] = $col;
    }
}

if (!empty($missing_columns)) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database table missing columns: " . implode(', ', $missing_columns) . ". Please run BANGALORE_EV_SIMPLE_SETUP.sql in phpMyAdmin"
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $conn->close();
    exit();
}

// Prepare statement
$stmt = $conn->prepare("INSERT INTO bangalore_ev_bookings (area_name, booking_day, booking_date, booking_date_display, time_slot, duration_hours, vehicle_number) VALUES (?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    ob_clean();
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Failed to prepare statement: " . $conn->error . ". Check if all columns exist."
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $conn->close();
    exit();
}

$stmt->bind_param("sssssis", $area, $day, $date, $date_display, $slot, $duration, $vehicle);

ob_clean();
if ($stmt->execute()) {
    $booking_id = $conn->insert_id;
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Booking Confirmed",
        "booking_id" => $booking_id
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    error_log("Bangalore EV booking inserted: ID=$booking_id, Area=$area, Day=$day, Date=$date");
} else {
    $error_msg = $stmt->error;
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Booking failed: " . $error_msg
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    error_log("Bangalore EV booking failed: " . $error_msg);
}

$stmt->close();
$conn->close();
exit();
?>









