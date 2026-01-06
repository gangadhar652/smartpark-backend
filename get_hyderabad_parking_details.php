<?php
$conn = new mysqli("localhost", "root", "", "smartpark");

if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    exit();
}
?>
