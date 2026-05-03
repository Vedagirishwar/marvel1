<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}

$username = $_SESSION['username'];
$hero = $_POST['hero'];   // because form uses POST

mysqli_query($conn,"
INSERT INTO favourites (username, hero)
VALUES ('$username','$hero')
");

header("Location: favourites.php");
exit();
?>