<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$errors=[];
$success="";

if(isset($_POST['add'])){

$name=trim($_POST['name']);
$price=trim($_POST['price']);
$desc=trim($_POST['desc']);

if($name=="") $errors[]="Product name required";
if($price=="" || !is_numeric($price)) $errors[]="Valid price required";
if($desc=="") $errors[]="Description required";

if(empty($_FILES['image']['name'])){
    $errors[]="Product image required";
}

if(empty($errors)){

$img=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

$ext=strtolower(pathinfo($img,PATHINFO_EXTENSION));

if(!in_array($ext,["jpg","jpeg","png"])){
    $errors[]="Only JPG/PNG allowed";
}else{

move_uploaded_file($tmp,"images/".$img);

mysqli_query($conn,"INSERT INTO products(name,price,image,description)
VALUES('$name','$price','$img','$desc')");

$success="✔ Product Added!";
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body{margin:0;font-family:Arial;background:#000;color:white;display:flex;justify-content:center;align-items:center;height:100vh;}
.box{background:#111;padding:30px;width:400px;border:2px solid red;border-radius:10px;box-shadow:0 0 20px red;}
h2{text-align:center;color:red;}
input,textarea{width:100%;margin-top:10px;padding:10px;background:#222;color:white;border:1px solid #444;border-radius:5px;}
button{width:100%;margin-top:15px;padding:12px;background:red;border:none;color:white;font-weight:bold;cursor:pointer;}
button:hover{background:#ff2a30;}
.error{color:#ff4444;}
.success{color:#00ff9c;text-align:center;}
.back{text-align:center;margin-top:10px;}
.back a{color:red;text-decoration:none;}
</style>

</head>
<body>

<div class="box">

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

<input name="name" placeholder="Product Name">

<input name="price" placeholder="Price">

<input type="file" name="image">

<textarea name="desc" placeholder="Description"></textarea>

<button name="add">Add Product</button>

</form>

<?php
foreach($errors as $e){
echo "<div class='error'>⚠ $e</div>";
}
if($success){
echo "<div class='success'>$success</div>";
}
?>

<div class="back">
<a href="admin_dashboard.php">⬅ Back</a>
</div>

</div>

</body>
</html>