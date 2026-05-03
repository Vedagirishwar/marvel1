<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$id = intval($_POST['id']);
$status = $_POST['status'];

mysqli_query($conn,"UPDATE orders SET status='$status' WHERE id=$id");

header("Location: admin_orders.php");
?>
