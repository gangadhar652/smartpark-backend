<?php
// Test script to check what forgot_password.php returns
$url = 'http://localhost/smartpark/forgot_password.php';

$data = json_encode(['email' => 'test@example.com']);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $httpCode . "\n";
echo "Response: " . $response . "\n";
echo "Response Length: " . strlen($response) . "\n";
echo "First 100 chars: " . substr($response, 0, 100) . "\n";
echo "Is JSON: " . (json_decode($response) !== null ? "Yes" : "No") . "\n";
?>





