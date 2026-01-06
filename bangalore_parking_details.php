<?php
include "bangalore_db.php";

$location_id = $_GET['location_id'];

$query = $conn->query("
SELECT l.area, l.description, l.available_slots,
       p.price_per_hour, p.ev_slots, p.security,
       p.rating, p.reviews
FROM bangalore_locations l
JOIN bangalore_parking_details p
ON l.id = p.location_id
WHERE l.id = '$location_id'
");

echo json_encode([
    "status" => "success",
    "details" => $query->fetch_assoc()
]);
?>
