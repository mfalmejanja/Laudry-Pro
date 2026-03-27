<?php
$conn = new mysqli("localhost","root","","laundry_db");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$text = $_POST['text'];
$rating = $_POST['rating'];

$stmt = $conn->prepare("INSERT INTO reviews (name, review_text, rating) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $name, $text, $rating);

if($stmt->execute()){
    echo json_encode(["message"=>"Review submitted! Awaiting approval."]);
}else{
    echo json_encode(["message"=>"Error submitting review"]);
}

$stmt->close();
$conn->close();
?>