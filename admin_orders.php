<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

/* ✅ UPDATE STATUS */
if(isset($_POST['order_id'])){
    $id = $_POST['order_id'];
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE orders SET status='$status' WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Orders</title>

<style>
body{
background:#0b0b0b;
color:white;
font-family:Poppins;
}

h1{
color:red;
text-align:center;
}

.order-box{
background:#141414;
margin:20px;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px red;
}

.item{
display:flex;
gap:15px;
margin-top:10px;
background:#1a1a1a;
padding:10px;
border-radius:8px;
}

.item img{
width:70px;
height:70px;
object-fit:cover;
border:2px solid red;
border-radius:6px;
}

.status{
padding:5px 10px;
border-radius:5px;
font-weight:bold;
display:inline-block;
margin-top:5px;
}
</style>

</head>

<body>

<h1>🛒 Admin Orders</h1>

<?php

$q = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");

while($row = mysqli_fetch_assoc($q)){

echo '<div class="order-box">';

echo '<h3>Order #'.$row['id'].'</h3>';

/* STATUS COLOR */
$status = $row['status'];
$color="gray";

if($status=="Processing") $color="orange";
if($status=="Shipped") $color="blue";
if($status=="Delivered") $color="green";
if($status=="Cancelled") $color="red";

echo "<p class='status' style='background:$color'>Status: $status</p>";

/* CUSTOMER */
echo "<p><b>Customer:</b> ".$row['name']." (".$row['phone'].")</p>";
echo "<p><b>Address:</b> ".$row['address'].", ".$row['city']." - ".$row['pincode']."</p>";

/* ITEMS */
$items = mysqli_query($conn,"SELECT * FROM order_items WHERE order_id=".$row['id']);

while($i=mysqli_fetch_assoc($items)){

echo '
<div class="item">

<img src="images/'.$i['image'].'" 
onerror="this.src=\'images/default.png\'">

<div>
<b>'.$i['product_name'].'</b><br>
₹'.$i['price'].' x '.$i['qty'].'
</div>

</div>';

}

echo "<p><b>Total:</b> ₹".$row['total']."</p>";

/* UPDATE STATUS FORM */
echo '
<form method="POST">
<input type="hidden" name="order_id" value="'.$row['id'].'">

<select name="status">
<option>Placed</option>
<option>Processing</option>
<option>Shipped</option>
<option>Delivered</option>
<option>Cancelled</option>
</select>

<button style="background:red;color:white;border:none;padding:5px 10px;">
Update
</button>
</form>
';

echo '</div>';
}
?>

</body>
</html>