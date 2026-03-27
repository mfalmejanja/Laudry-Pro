<?php

$conn = new mysqli("localhost","root","","laundry_db");

$totalOrders = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];

$pendingOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Pending'")->fetch_assoc()['total'];

$completedOrders = $conn->query("SELECT COUNT(*) as total FROM orders WHERE status='Completed'")->fetch_assoc()['total'];

$revenue = $conn->query("SELECT SUM(price) as total FROM orders WHERE status='Completed'")->fetch_assoc()['total'];

$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != ''){
    $result = $conn->query("SELECT * FROM orders 
                            WHERE customer_name LIKE '%$search%' 
                            OR service LIKE '%$search%'");
}else{
    $result = $conn->query("SELECT * FROM orders");
}

?>

<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<style>

.navbar{
background:#1f2937;
padding:15px;
display:flex;
justify-content:center;
gap:40px;
}

.navbar a{
color:white;
text-decoration:none;
font-size:16px;
font-weight:bold;
}

.navbar a:hover{
color:#38bdf8;
}

</style>

<div style="text-align:right; margin:20px;">
    <a href="logout.php">
        <button style="padding:10px 20px; background:#e74c3c; color:white; border:none; border-radius:6px; cursor:pointer;">
            Logout
        </button>
    </a>
</div>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="navbar">

<a href="index.html">Home</a>
<a href="order.html">Place Order</a>
<a href="track_order.php">Track Order</a>
<a href="admin.php">Admin</a>

</div>

<h1 class="admin-title">Laundry Admin Dashboard</h1>

<div class="dashboard-cards">

<div class="card">
<h3>Total Orders</h3>
<p><?php echo $totalOrders; ?></p>
</div>

<div class="card">
<h3>Pending</h3>
<p><?php echo $pendingOrders; ?></p>
</div>

<div class="card">
<h3>Completed</h3>
<p><?php echo $completedOrders; ?></p>
</div>

<div class="card">
<h3>Revenue</h3>
<p>KES <?php echo $revenue ? $revenue : 0; ?></p>
</div>

</div>

<div class="header">
Laundry Admin Dashboard
</div>

<div class="container">

<div class="admin-title">
Customer Orders
</div>


<form method="GET" style="margin-bottom:20px; text-align:center;">
    <input type="text" name="search" placeholder="Search by Customer or Service" style="padding:8px 12px; width:250px; border-radius:6px; border:1px solid #ccc;">
    <button type="submit" style="padding:8px 12px; background:#2c7be5; color:white; border:none; border-radius:6px; cursor:pointer;">Search</button>
</form>

<div class="table-responsive">
<table>

<tr>

<th>ID</th>
<th>Customer</th>
<th>Phone</th>
<th>Service</th>
<th>Weight</th>
<th>Price</th>
<th>Payment Method</th>
<th>Status</th>
<th>Actions</th>

</tr>

<?php

while($row = $result->fetch_assoc()){

echo "<tr>";

echo "<td>".$row['id']."</td>";
echo "<td>".$row['customer_name']."</td>";
echo "<td>".$row['phone']."</td>";
echo "<td>".$row['service']."</td>";
echo "<td>".$row['weight']." Kg</td>";
echo "<td>KES ".$row['price']."</td>";
echo "<td>".$row['payment_method']."</td>";
echo "<td>";
if($row['status'] == 'Pending'){
    echo "<span class='status-pending'>Pending</span>";
}else{
    echo "<span class='status-completed'>Completed</span>";
}
echo "</td>";

echo "<td>
<a href='complete_order.php?id=".$row['id']."'>
<button class='admin-btn complete'>Complete</button>
</a>
<a href='delete_order.php?id=".$row['id']."'>
<button class='admin-btn delete'>Delete</button>
</a>
</td>";

echo "</tr>";

}

?>

</table>

</div>

</body>

</html>