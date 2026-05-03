<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$id=intval($_GET['id']);

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("Location: admin_manage_products.php");
?>