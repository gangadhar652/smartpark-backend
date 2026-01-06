<?php
include "hyderabad_db.php";


$data = json_decode(file_get_contents("php://input"), true);

$qr = "QR" . rand(10000,99999);

$conn->query("
INSERT INTO hyderabad_bookings
(parking_id, vehicle_number, duration_hours, booking_date, time_slot, qr_code)
VALUES
('{$data['parking_id']}',
 '{$data['vehicle_number']}',
 '{$data['duration_hours']}',
 '{$data['booking_date']}',
 '{$data['time_slot']}',
 '$qr')
");

echo json_encode([
    "status"=>"success",
    "message"=>"Booking Confirmed",
    "qr_code"=>$qr
]);
?>
