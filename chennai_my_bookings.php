<?php
include "chennai_db.php";

$res = $conn->query("SELECT * FROM chennai_bookings ORDER BY created_at DESC");
$data = [];

while($row = $res->fetch_assoc()){
    $data[] = $row;
}
echo json_encode($data);
?>
