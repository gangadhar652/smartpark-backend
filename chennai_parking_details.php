<?php
ob_start();

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

ob_clean();

include "chennai_db.php";

if (!$conn || $conn->connect_error) {
    ob_clean();
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    exit();
}

$area = $_GET['area'] ?? '';

if (empty($area)) {
    ob_clean();
    echo json_encode([
        "status" => "error",
        "message" => "Area parameter is required"
    ]);
    exit();
}

$stmt = $conn->prepare("SELECT * FROM chennai_parking_details WHERE area_name = ?");
$stmt->bind_param("s", $area);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    ob_clean();
    echo json_encode([
        "status" => "error",
        "message" => "Parking details not found"
    ]);
    exit();
}

$details = $result->fetch_assoc();

ob_clean();
echo json_encode([
    "status" => "success",
    "details" => $details
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$stmt->close();
$conn->close();
exit();
?>
