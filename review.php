<?php
session_start();
include "db.php";

$user=$_SESSION['user'];

mysqli_query($conn,"INSERT INTO reviews(product_id,user_id,rating,comment)
VALUES('".$_POST['product_id']."','$user','".$_POST['rating']."','".$_POST['comment']."')");

header("Location: product_detail.php?id=".$_POST['product_id']);
?>