<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>

<title>My Favourite Heroes</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:Poppins;
background:#0b0b0b;
color:white;
}

.navbar{
background:#111;
padding:15px 40px;
display:flex;
justify-content:space-between;
border-bottom:2px solid red;
}

.navbar a{
color:white;
text-decoration:none;
margin-left:20px;
}

.container{
padding:40px;
}

h1{
text-align:center;
color:red;
margin-bottom:40px;
}

.hero-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
}

.hero-card{
background:#141414;
padding:15px;
border-radius:10px;
text-align:center;
transition:0.3s;
}

.hero-card:hover{
transform:scale(1.08);
box-shadow:0 0 15px red;
}

.hero-card img{
width:100%;
height:250px;
object-fit:cover;
border-radius:8px;
}

.hero-card h3{
margin-top:10px;
}

.hero-card a{
text-decoration:none;
color:white;
}

.btn{
background:red;
padding:8px 14px;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
margin-top:10px;
}

</style>

</head>

<body>

<div class="navbar">

<div>MARVEL HQ</div>

<div>
<a href="home.php">Home</a>
<a href="logout.php">Logout</a>
</div>

</div>

<div class="container">

<h1>My Favourite Heroes</h1>

<div class="hero-grid">

<?php

$sql = "SELECT * FROM favourites";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

$hero = $row['hero'];

/* convert hero name to image filename */
$image = strtolower(str_replace(" ","",$hero));

echo '

<div class="hero-card">

<a href="hero_detail.php?hero='.$image.'">

<img src="images/'.$image.'.jpg">

<h3>'.$hero.'</h3>

</a>

</div>

';

}

?>

</div>

</div>

</body>
</html>