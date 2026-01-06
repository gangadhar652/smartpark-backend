<?php
include "bangalore_db.php";

$location_id = $_POST['location_id'];
$vehicle = $_POST['vehicle_number'];
$date = $_POST['date'];
$slot = $_POST['time_slot'];
$hours = $_POST['hours'];

$qr = "QR" . rand(100000, 999999);

$conn->query("
INSERT INTO bangalore_bookings
(location_id, vehicle_number, booking_date, time_slot, duration_hours, qr_code)
VALUES
('$location_id', '$vehicle', '$date', '$slot', '$hours', '$qr')
");

echo json_encode([
    "status" => "success",
    "message" => "Booking Confirmed",
    "qr_code" => $qr
]);
?>
