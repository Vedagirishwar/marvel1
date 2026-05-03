<?php
include "db.php";
$user=1;
$id=$_POST['id'];

mysqli_query($conn,"INSERT INTO wishlist(user_id,product_id) VALUES('$user','$id')");
header("Location: wishlist.php");
?>