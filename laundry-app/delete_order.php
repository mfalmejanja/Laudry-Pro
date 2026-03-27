<?php

$conn = new mysqli("localhost","root","","laundry_db");

$id = $_GET['id'];

$conn->query("DELETE FROM orders WHERE id=$id");

header("Location: admin.php");

?>