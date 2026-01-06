<?php
include "hyderabad_db.php";

$res = $conn->query("SELECT * FROM hyderabad_locations");
$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "locations" => $data
]);
?>
