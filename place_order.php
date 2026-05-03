<?php
session_start();
include "db.php";

$user = $_SESSION['user_id'] ?? 1;

/* FORM DATA */
$name=$_POST['name'];
$phone=$_POST['phone'];
$address=$_POST['address'];
$city=$_POST['city'];
$pincode=$_POST['pincode'];
$instructions=$_POST['instructions'] ?? '';
$payment=$_POST['payment'] ?? 'COD';

/* GET CART ITEMS */
$q=mysqli_query($conn,"SELECT c.*, p.name, p.price, p.image 
FROM cart c 
JOIN products p ON c.product_id=p.id 
WHERE c.user_id=$user");

$total = 0;
$cart_items = [];

while($row=mysqli_fetch_assoc($q)){
    $qty = $row['quantity'] ?? 1;
    $total += $row['price'] * $qty;
    $cart_items[] = $row;
}

/* INSERT ORDER */
mysqli_query($conn,"INSERT INTO orders(user_id,total,payment_method,status,name,phone,address,city,pincode,instructions)
VALUES('$user','$total','$payment','Placed','$name','$phone','$address','$city','$pincode','$instructions')");

$order_id = mysqli_insert_id($conn);

/* INSERT ORDER ITEMS */
foreach($cart_items as $item){

    $qty = $item['quantity'] ?? 1;

    mysqli_query($conn,"INSERT INTO order_items(order_id,product_name,image,price,qty)
    VALUES('$order_id','".$item['name']."','".$item['image']."','".$item['price']."','$qty')");
}

/* CLEAR CART */
mysqli_query($conn,"DELETE FROM cart WHERE user_id=$user");

header("Location: orders.php");
exit();
?>