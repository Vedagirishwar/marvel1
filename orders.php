<?php
session_start();
include "db.php";

$user = $_SESSION['user_id'] ?? 1;
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>

<style>
body{
margin:0;
font-family:Poppins;
background:#0b0b0b;
color:white;
}

/* NAVBAR */
.navbar{
display:flex;
justify-content:space-between;
padding:15px 40px;
background:#111;
border-bottom:2px solid red;
}

.navbar a{
color:white;
text-decoration:none;
margin-left:20px;
}

.navbar a:hover{
color:red;
}

/* ORDER CARD */
.order-card{
background:#141414;
margin:20px 30px;
padding:20px;
border-radius:12px;
box-shadow:0 0 10px rgba(255,0,0,0.2);
}

.item{
display:flex;
align-items:center;
gap:15px;
background:#1f1f1f;
padding:10px;
border-radius:8px;
margin-top:10px;
}

.item img{
width:80px;
height:80px;
object-fit:cover;
border-radius:6px;
border:2px solid red;
}

/* ✅ NEW: Invoice Button Style */
.invoice-btn{
display:inline-block;
margin-top:10px;
background:red;
padding:8px 12px;
color:white;
text-decoration:none;
border-radius:5px;
}

.invoice-btn:hover{
background:#ff2a30;
}
</style>

</head>

<body>

<div class="navbar">
<div><b>MARVEL ORDERS</b></div>

<div>
<a href="home.php">Home</a>
<a href="products.php">Shop</a>
<a href="cart.php">Cart</a>
</div>
</div>

<h1 style="padding:20px;color:red;">My Orders</h1>

<?php

$q = mysqli_query($conn,"SELECT * FROM orders WHERE user_id=$user ORDER BY id DESC");

while($row=mysqli_fetch_assoc($q)){

echo '<div class="order-card">';

echo '<h3>Order #'.$row['id'].'</h3>';

/* STATUS COLOR */
$status = $row['status'];
$color="gray";

if($status=="Processing") $color="orange";
if($status=="Shipped") $color="blue";
if($status=="Delivered") $color="green";
if($status=="Cancelled") $color="red";

echo "<p style='background:$color;padding:5px;border-radius:5px;width:fit-content;'>Status: $status</p>";

/* ITEMS */
$items = mysqli_query($conn,"SELECT * FROM order_items WHERE order_id=".$row['id']);

while($i=mysqli_fetch_assoc($items)){

echo '
<div class="item">

<img src="images/'.$i['image'].'" 
onerror="this.src=\'images/default.png\'">

<div>
<h4>'.$i['product_name'].'</h4>
<p>₹'.$i['price'].' x '.$i['qty'].'</p>
</div>

</div>';

}

/* DETAILS */
echo '<div style="margin-top:10px;">';
echo '<p><b>Total:</b> ₹'.$row['total'].'</p>';

echo '<p><b>Delivery:</b><br>
'.$row['name'].' | '.$row['phone'].'<br>
'.$row['address'].' , '.$row['city'].' - '.$row['pincode'].'</p>';

/* ✅✅ NEW: INVOICE BUTTON ADDED HERE */
echo '<a href="invoice.php?id='.$row['id'].'" target="_blank" class="invoice-btn">
📄 Download Invoice
</a>';

echo '</div>';

echo '</div>';
}
?>

</body>
</html>