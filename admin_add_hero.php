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

$key = trim($_POST['key']);
$name = trim($_POST['name']);
$desc = trim($_POST['desc']);
$trailer = trim($_POST['trailer']);
$comics = trim($_POST['comics']);

/* VALIDATION */
if($key=="") $errors[]="Hero Key is required";
if($name=="") $errors[]="Hero Name is required";
if($desc=="") $errors[]="Description is required";
if($trailer=="") $errors[]="Trailer link is required";
if($comics=="") $errors[]="Comics name is required";

if(empty($_FILES['image']['name'])){
    $errors[]="Hero image is required";
}

if(empty($errors)){

$imgName = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

if(!in_array($ext,["jpg","jpeg","png"])){
    $errors[]="Only JPG, JPEG, PNG allowed";
}else{

move_uploaded_file($tmp,"images/".$imgName);

mysqli_query($conn,"INSERT INTO heroes(hero_key,name,image,description,trailer,comics)
VALUES('$key','$name','$imgName','$desc','$trailer','$comics')");

$success = "✔ Hero Added Successfully!";
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Hero</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>
body{
margin:0;
font-family:Arial;
background:#000;
color:white;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:#111;
padding:30px;
width:420px;
border-radius:12px;
border:2px solid #e62429;
box-shadow:0 0 25px #e62429;
}

h2{
text-align:center;
color:#e62429;
font-family:'Bebas Neue';
}

input, textarea{
width:100%;
padding:10px;
margin-top:10px;
background:#222;
border:1px solid #444;
color:white;
border-radius:6px;
}

button{
width:100%;
margin-top:15px;
padding:12px;
background:#e62429;
border:none;
color:white;
font-weight:bold;
cursor:pointer;
border-radius:6px;
}

button:hover{
background:#ff2a30;
box-shadow:0 0 10px #e62429;
}

.error{
color:#ff4444;
margin-top:10px;
}

.success{
color:#00ff9c;
margin-top:10px;
text-align:center;
}

.back{
text-align:center;
margin-top:10px;
}

.back a{
color:#e62429;
text-decoration:none;
}
</style>
</head>

<body>

<div class="box">

<h2>ADD HERO</h2>

<form method="POST" enctype="multipart/form-data">

<input name="key" placeholder="Hero Key (ironman)">
<input name="name" placeholder="Hero Name">

<input type="file" name="image" accept=".jpg,.jpeg,.png">

<textarea name="desc" placeholder="Description"></textarea>

<input name="trailer" placeholder="YouTube Embed Link">
<input name="comics" placeholder="Comics Name">

<button name="add">Add Hero</button>

</form>

<?php
if(!empty($errors)){
    echo "<div class='error'>";
    foreach($errors as $e){
        echo "⚠ $e <br>";
    }
    echo "</div>";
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