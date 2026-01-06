<?php
// Test the booking API endpoint directly
header("Content-Type: text/html; charset=utf-8");

echo "<h2>Test Booking API Endpoint</h2>";

// Simulate a POST request with JSON data
$testData = [
    'area_name' => 'T Nagar',
    'booking_day' => 'Mon',
    'booking_date' => date('Y-m-d'),
    'booking_date_display' => date('d M'),
    'time_slot' => 'Morning',
    'duration_hours' => 6,
    'vehicle_number' => 'TN 01 AB 1234'
];

echo "<h3>Test Data:</h3>";
echo "<pre>";
print_r($testData);
echo "</pre>";

echo "<h3>API Response:</h3>";

// Use cURL to test the API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost/smartpark/chennai_create_booking.php");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen(json_encode($testData))
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<p><strong>HTTP Code:</strong> $httpCode</p>";
echo "<p><strong>Response:</strong></p>";
echo "<pre>";
echo htmlspecialchars($response);
echo "</pre>";

// Try to decode JSON
$jsonData = json_decode($response, true);
if ($jsonData) {
    echo "<h3>Parsed Response:</h3>";
    echo "<pre>";
    print_r($jsonData);
    echo "</pre>";
    
    if (isset($jsonData['status']) && $jsonData['status'] == 'success') {
        echo "<p style='color:green;'>✅ Booking created successfully!</p>";
        echo "<p>Booking ID: " . ($jsonData['booking_id'] ?? 'N/A') . "</p>";
        echo "<p>QR Code: " . ($jsonData['qr_code'] ?? 'N/A') . "</p>";
        echo "<p><a href='view_chennai_bookings.php'>View all bookings</a></p>";
    } else {
        echo "<p style='color:red;'>❌ Booking failed: " . ($jsonData['message'] ?? 'Unknown error') . "</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Invalid JSON response</p>";
    echo "<p>Response might contain errors. Check XAMPP error logs.</p>";
}
?>










