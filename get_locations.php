<?php
include "config.php";

$city_id = $_GET['city_id'];

$sql = "SELECT * FROM locations WHERE city_id = $city_id";
$result = mysqli_query($conn, $sql);

$list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $list[] = $row;
}

echo json_encode([
    "status" => "success",
    "locations" => $list
]);
?>
