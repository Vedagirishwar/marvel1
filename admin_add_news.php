<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$errors = [];
$success = "";

if(isset($_POST['add'])){

$title = trim($_POST['title']);
$short = trim($_POST['short']);
$full = trim($_POST['full']);

if($title=="") $errors[]="Title required";
if($short=="") $errors[]="Short description required";
if($full=="") $errors[]="Full description required";

if(empty($_FILES['image']['name'])){
    $errors[]="Image required";
}

if(empty($errors)){

$img = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));

if(!in_array($ext,["jpg","jpeg","png"])){
    $errors[]="Only JPG, PNG allowed";
}else{

move_uploaded_file($tmp,"images/".$img);

mysqli_query($conn,"INSERT INTO news(title,image,short_desc,full_desc)
VALUES('$title','$img','$short','$full')");

$success = "✔ News Added!";
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add News</title>
<style>
body{background:#000;color:white;font-family:Arial;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:#111;padding:30px;width:420px;border:2px solid red;border-radius:10px;}
input,textarea{width:100%;margin-top:10px;padding:10px;background:#222;color:white;border:1px solid #444;}
button{margin-top:15px;width:100%;padding:12px;background:red;color:white;border:none;}
.error{color:#ff4444;}
.success{color:#00ff9c;}
</style>
</head>
<body>

<div class="box">
<h2>Add News</h2>

<form method="POST" enctype="multipart/form-data">

<input name="title" placeholder="News Title">

<input type="file" name="image">

<textarea name="short" placeholder="Short Description"></textarea>

<textarea name="full" placeholder="Full Description"></textarea>

<button name="add">Add News</button>

</form>

<?php
foreach($errors as $e){
echo "<div class='error'>⚠ $e</div>";
}
if($success){
echo "<div class='success'>$success</div>";
}
?>

</div>

</body>
</html>