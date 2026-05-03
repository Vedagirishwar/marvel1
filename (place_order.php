<?php
session_start();
include "db.php";

/* ✅ USER (use session if available) */
$user = $_SESSION['user_id'] ?? 1;

/* GET FORM DATA */
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$city = $_POST['city'];
$pincode = $_POST['pincode'];
$instructions = $_POST['instructions'] ?? '';
$payment = $_POST['payment'] ?? 'COD';

/* CALCULATE TOTAL */
$total = 0;

$q = mysqli_query($conn,"SELECT c.*, p.name, p.price, p.image 
FROM cart c 
JOIN products p ON c.product_id=p.id 
WHERE c.user_id=$user");

$cart_items = [];

while($row=mysqli_fetch_assoc($q)){
    $total += $row['price'] * ($row['quantity'] ?? 1);
    $cart_items[] = $row; // store for later
}

$status = "Placed";

/* ✅ INSERT INTO ORDERS */
mysqli_query($conn,"INSERT INTO orders(user_id,total,payment_method,status,name,phone,address,city,pincode,instructions)
VALUES('$user','$total','$payment','$status','$name','$phone','$address','$city','$pincode','$instructions')");

/* 🔥 GET ORDER ID */
$order_id = mysqli_insert_id($conn);

/* ✅ INSERT INTO order_items (VERY IMPORTANT) */
foreach($cart_items as $item){

    $pname = $item['name'];
    $pimage = $item['image'];
    $price = $item['price'];
    $qty = $item['quantity'] ?? 1;

    mysqli_query($conn,"INSERT INTO order_items(order_id,product_name,image,price,qty)
    VALUES('$order_id','$pname','$pimage','$price','$qty')");
}

/* ✅ CLEAR CART */
mysqli_query($conn,"DELETE FROM cart WHERE user_id=$user");

/* REDIRECT */
header("Location: orders.php");
exit();
?>