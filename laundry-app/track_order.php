<?php
$conn = new mysqli("localhost","root","","laundry_db");

$order_found = false;
$order = [];
$error = "";

if(isset($_POST['track'])){
    $order_id = $_POST['order_id'];

    $result = $conn->query("SELECT * FROM orders WHERE id='$order_id'");

    if($result->num_rows > 0){
        $order_found = true;
        $order = $result->fetch_assoc();
    } 
    else{
        $error = "Order not found!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Track Your Order</title>

<link rel="stylesheet" href="style.css">

<style>

/* PAGE */

body{
margin:0;
font-family:Arial, Helvetica, sans-serif;
background:linear-gradient(135deg,#eef2ff,#f8fafc);
}

/* NAVBAR */

.navbar{
background:#1f2937;
padding:18px;
display:flex;
justify-content:center;
gap:50px;
box-shadow:0 2px 10px rgba(0,0,0,0.2);
}

.navbar a{
color:white;
text-decoration:none;
font-size:16px;
font-weight:bold;
transition:0.3s;
}

.navbar a:hover{
color:#38bdf8;
}

/* PAGE TITLE */

.page-title{
text-align:center;
margin-top:40px;
font-size:30px;
font-weight:bold;
color:#1e293b;
}

/* MAIN CONTAINER */

.container{
display:flex;
justify-content:center;
margin-top:30px;
}

/* CARD */

.track-card{
background:white;
padding:35px;
border-radius:12px;
width:420px;
box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

/* INPUT */

.track-card input{
width:100%;
padding:12px;
margin-top:10px;
margin-bottom:15px;
border-radius:6px;
border:1px solid #cbd5e1;
}

/* BUTTON */

.track-card button{
width:100%;
padding:12px;
background:#2563eb;
color:white;
border:none;
border-radius:6px;
font-size:15px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

.track-card button:hover{
background:#1d4ed8;
}

/* ERROR */

.error{
color:red;
text-align:center;
margin-bottom:10px;
}

/* ORDER INFO */

.order-info{
margin-top:20px;
padding:18px;
background:#f1f5f9;
border-radius:8px;
}

.order-info p{
margin:8px 0;
}

/* STATUS */

.order-status.pending{
color:#f59e0b;
font-weight:bold;
}

.order-status.completed{
color:#22c55e;
font-weight:bold;
}

/* PRINT BUTTON */

.print-btn{
margin-top:15px;
width:100%;
padding:12px;
background:#10b981;
color:white;
border:none;
border-radius:6px;
font-size:15px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

.print-btn:hover{
background:#059669;
}

</style>

<script>
function printReceipt() {
    var content = document.getElementById('receipt').innerHTML;
    var mywindow = window.open('', 'Print', 'height=700,width=800');
    mywindow.document.write('<html><head><title>Receipt</title>');
    mywindow.document.write('<style>');
    mywindow.document.write('body{font-family:Arial, Helvetica, sans-serif;padding:20px;background:#f8fafc;}');
    mywindow.document.write('.receipt-card{background:white;padding:30px;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,0.1);max-width:600px;margin:auto;}');
    mywindow.document.write('h2{text-align:center;color:#1e293b;margin-bottom:20px;}');
    mywindow.document.write('.order-row{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0;}');
    mywindow.document.write('.order-row:last-child{border-bottom:none;}');
    mywindow.document.write('.total-row{font-weight:bold;font-size:18px;margin-top:10px;display:flex;justify-content:space-between;padding-top:10px;border-top:2px solid #1d4ed8;}');
    mywindow.document.write('.order-status.pending{color:#f59e0b;font-weight:bold;}');
    mywindow.document.write('.order-status.completed{color:#22c55e;font-weight:bold;}');
    mywindow.document.write('</style>');
    mywindow.document.write('</head><body>');
    mywindow.document.write('<div class="receipt-card">');
    mywindow.document.write('<h2>Smart Laundry Receipt</h2>');
    mywindow.document.write(content);
    mywindow.document.write('</div>');
    mywindow.document.write('</body></html>');
    mywindow.document.close();
    mywindow.focus();
    mywindow.print();
    mywindow.close();
}
</script>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<a href="index.html">Home</a>
<a href="order.html">Place Order</a>
<a href="track_order.php">Track Order</a>
<a href="admin.php">Admin</a>

</div>

<!-- TITLE -->

<div class="page-title">
Track Your Laundry Order
</div>

<!-- MAIN CARD -->

<div class="container">

<div class="track-card">

<?php if($error!=""){ echo "<div class='error'>$error</div>"; } ?>

<form method="POST">

<input type="number" name="order_id" placeholder="Enter your Order ID" required>

<button type="submit" name="track">Track Order</button>

</form>

<?php if($order_found){ ?>

<div class="order-info" id="receipt">

<p class="order-row"><strong>Order ID:</strong> <span><?php echo $order['id']; ?></span></p>
<p class="order-row"><strong>Customer Name:</strong> <span><?php echo $order['customer_name']; ?></span></p>
<p class="order-row"><strong>Service:</strong> <span><?php echo $order['service']; ?></span></p>
<p class="order-row"><strong>Weight:</strong> <span><?php echo $order['weight']; ?> kg</span></p>
<p class="order-row"><strong>Price:</strong> <span>KES <?php echo $order['price']; ?></span></p>
<p class="order-row"><strong>Status:</strong> 
<span class="order-status <?php echo strtolower($order['status']); ?>">
<?php echo $order['status']; ?></span></p>

<div class="total-row">
<span>Total</span>
<span>KES <?php echo $order['price']; ?></span>
</div>

</div>

<button class="print-btn" onclick="printReceipt()">Print Receipt</button>

<?php } ?>

</div>

</div>

</body>

</html>