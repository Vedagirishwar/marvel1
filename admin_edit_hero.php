<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM heroes WHERE id=$id");
$data = mysqli_fetch_assoc($result);

$errors = [];

if(isset($_POST['update'])){

$key = trim($_POST['key']);
$name = trim($_POST['name']);
$desc = trim($_POST['desc']);
$trailer = trim($_POST['trailer']);
$comics = trim($_POST['comics']);

/* FIELD VALIDATION */

if($key=="") $errors[]="Hero Key required";
if($name=="") $errors[]="Hero Name required";
if($desc=="") $errors[]="Description required";
if($trailer=="") $errors[]="Trailer link required";
if($comics=="") $errors[]="Comics name required";

/* IMAGE OPTIONAL */
$image = $data['image'];

if(!empty($_FILES['image']['name'])){

$imgName = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];
$ext = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));

if(!in_array($ext,["jpg","jpeg","png"])){
    $errors[]="Only JPG, JPEG, PNG allowed";
}else{
    move_uploaded_file($tmp,"images/".$imgName);
    $image = $imgName;
}

}

/* IF NO ERRORS → UPDATE */

if(empty($errors)){

mysqli_query($conn,"UPDATE heroes SET 
hero_key='$key',
name='$name',
image='$image',
description='$desc',
trailer='$trailer',
comics='$comics'
WHERE id=$id");

header("Location: admin_manage_heroes.php");
exit();

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Hero</title>

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>
body{
background:#000;
color:white;
font-family:Arial;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:#111;
padding:30px;
width:400px;
border-radius:12px;
border:2px solid #e62429;
box-shadow:0 0 20px #e62429;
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

.error{
color:#ff4444;
margin-top:10px;
}

</style>
</head>

<body>

<div class="box">

<h2>EDIT HERO</h2>

<form method="POST" enctype="multipart/form-data">

<input name="key" value="<?php echo $data['hero_key']; ?>">
<input name="name" value="<?php echo $data['name']; ?>">

<input type="file" name="image">

<textarea name="desc"><?php echo $data['description']; ?></textarea>

<input name="trailer" value="<?php echo $data['trailer']; ?>">
<input name="comics" value="<?php echo $data['comics']; ?>">

<button name="update">Update Hero</button>

</form>

<?php
if(!empty($errors)){
    echo "<div class='error'>";
    foreach($errors as $e){
        echo "⚠ ".$e."<br>";
    }
    echo "</div>";
}
?>

</div>

</body>
</html>