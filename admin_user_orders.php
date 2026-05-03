<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
}

$user = $_GET['user'];
?>

<!DOCTYPE html>
<html>
<head>
<title>User Orders</title>

<style>
body{background:#000;color:white;font-family:Arial;}
.order{background:#111;margin:20px;padding:20px;border-radius:10px;}
</style>

</head>

<body>

<h1 style="text-align:center;color:red;">User Orders</h1>

<?php

$q=mysqli_query($conn,"SELECT * FROM orders WHERE user_id=$user");

while($row=mysqli_fetch_assoc($q)){

echo '<div class="order">';

echo '<h2>Order #'.$row['id'].'</h2>';
echo '<p>Total: ₹'.$row['total'].'</p>';

$items=mysqli_query($conn,"SELECT * FROM order_items WHERE order_id=".$row['id']);

while($i=mysqli_fetch_assoc($items)){
echo $i['product_name'].' - '.$i['qty'].'<br>';
}

echo '</div>';
}
?>

</body>
</html>