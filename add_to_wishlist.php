<?php
session_start();
include "db.php";

$username = $_SESSION['username'];
$product_id = $_POST['product_id'];

mysqli_query($conn, "INSERT INTO wishlist (username, product_id) VALUES ('$username','$product_id')");

header("Location: favourites.php");
?>