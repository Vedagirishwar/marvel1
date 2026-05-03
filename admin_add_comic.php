<?php
session_start();
include "db.php";

$msg="";

if(isset($_POST['add'])){

$title=trim($_POST['title']);
$hero=trim($_POST['hero']);
$issue=trim($_POST['issue']);
$desc=trim($_POST['desc']);

/* IMAGE */
$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

/* VALIDATION */
if($title=="" || $hero=="" || $issue==""){
$msg="⚠ All fields required!";
}
elseif($image==""){
$msg="⚠ Please upload image!";
}
else{

$ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

if(!in_array($ext,['jpg','jpeg','png'])){
$msg="⚠ Only JPG/PNG allowed!";
}else{

$newName = time().".".$ext;
move_uploaded_file($tmp,"images/".$newName);

mysqli_query($conn,"INSERT INTO comics(title,hero,cover_image,issue_no,description)
VALUES('$title','$hero','$newName','$issue','$desc')");

$msg="✔ Comic Added Successfully!";
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Comic</title>

<style>
body{background:#000;color:white;font-family:Arial;}
.box{width:400px;margin:50px auto;background:#111;padding:20px;border-radius:10px;box-shadow:0 0 20px red;}
input,textarea{width:100%;padding:10px;margin-top:10px;background:#222;border:none;color:white;}
button{width:100%;padding:10px;margin-top:15px;background:red;color:white;border:none;}
.msg{text-align:center;margin-top:10px;color:yellow;}
</style>

</head>
<body>

<div class="box">

<h2 style="color:red;text-align:center;">Add Comic</h2>

<form method="POST" enctype="multipart/form-data">

<input name="title" placeholder="Comic Title">
<input name="hero" placeholder="Hero Name">
<input name="issue" placeholder="Issue Number">

<textarea name="desc" placeholder="Description"></textarea>

<input type="file" name="image">

<button name="add">Add Comic</button>

</form>

<div class="msg"><?php echo $msg; ?></div>

</div>

</body>
</html>