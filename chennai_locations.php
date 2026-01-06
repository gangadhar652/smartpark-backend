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

$res = $conn->query("SELECT * FROM chennai_locations ORDER BY name");
$data = [];

if ($res) {
    while($row = $res->fetch_assoc()){
        $data[] = $row;
    }
} else {
    ob_clean();
    echo json_encode([
        "status" => "error",
        "message" => "Query failed: " . $conn->error,
        "locations" => []
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $conn->close();
    exit();
}

ob_clean();
echo json_encode([
    "status" => "success",
    "locations" => $data,
    "count" => count($data)
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$conn->close();
exit();
?>
