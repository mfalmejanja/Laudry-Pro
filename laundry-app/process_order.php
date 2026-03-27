<?php
session_start();

// Connect to database
$conn = new mysqli("localhost","root","","laundry_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $customer_name = $conn->real_escape_string($_POST['customer_name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $services_data = $_POST['services_data'] ?? '';
$services = json_decode($services_data, true);

// Safety check
if(empty($services)){
    die("Please select at least one service.");
}

// Keep SAME variables
$service = "";
$weight = 0;
$price = 0;

// Build values using SAME variable names
foreach($services as $srv){

    $service .= $srv['service'] . " (" . $srv['weight'] . "kg), ";

    $weight += $srv['weight'];

    $price += $srv['price'];
}   
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $mpesa_phone = isset($_POST['mpesa_phone']) ? $conn->real_escape_string($_POST['mpesa_phone']) : null;
    $card_number = isset($_POST['card_number']) ? $conn->real_escape_string($_POST['card_number']) : null;
    $paypal_email = isset($_POST['paypal_email']) ? $conn->real_escape_string($_POST['paypal_email']) : null;

    // Calculate price
    $status = "Pending";

    // Insert order into database using prepared statement
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, phone, service, weight, price, status, payment_method, mpesa_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdssss", $customer_name, $phone, $service, $weight, $price, $status, $payment_method, $mpesa_phone);

    if($stmt->execute()) {
        echo "<script>
        alert('Order placed successfully!');
        window.location.href='index.html';
        </script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>