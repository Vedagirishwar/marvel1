<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$comic_id = intval($_GET['id']);

mysqli_query($conn,"
INSERT IGNORE INTO favourite_comics (user_id, comic_id)
VALUES ('$user_id','$comic_id')
");

header("Location: favourite_comics.php");
exit();
?>