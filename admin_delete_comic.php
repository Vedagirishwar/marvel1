<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM comics WHERE id=$id");

header("Location: admin_manage_comics.php");
?>