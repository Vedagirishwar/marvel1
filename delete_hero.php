<?php
session_start();
include "db.php";

/* 🔒 Only admin can delete */
if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

/* ✅ Secure ID */
if(isset($_GET['id'])){

$id = intval($_GET['id']); // prevents SQL injection

mysqli_query($conn,"DELETE FROM heroes WHERE id=$id");

}

header("Location: admin_manage_heroes.php");
exit();
?>