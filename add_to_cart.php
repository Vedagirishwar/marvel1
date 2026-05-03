<?php
session_start();
include "db.php";

/* TEMP USER */
$user = 1;

$id = $_POST['id'];
$size = $_POST['size'];
$color = $_POST['color'];

mysqli_query($conn,"INSERT INTO cart(user_id,product_id,quantity,size,color)
VALUES('$user','$id',1,'$size','$color')");

header("Location: cart.php");
?>