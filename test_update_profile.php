<?php
// Test update_profile.php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

// Test data
$testData = [
    "email" => "test@example.com",
    "full_name" => "Test User",
    "phone" => "+91 1234567890"
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/smartpark/update_profile.php");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo json_encode([
    "http_code" => $httpCode,
    "response" => $response,
    "decoded" => json_decode($response, true)
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>








