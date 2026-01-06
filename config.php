<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "smartpark";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    exit;
}
?>
