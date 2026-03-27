<?php
$conn = new mysqli("localhost","root","","laundry_db");

$result = $conn->query("SELECT * FROM reviews WHERE status='approved' ORDER BY id DESC");

$reviews = [];

while($row = $result->fetch_assoc()){
    $reviews[] = $row;
}

echo json_encode($reviews);

$conn->close();
?>