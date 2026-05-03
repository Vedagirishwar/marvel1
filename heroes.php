<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Marvel Heroes</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>

body{
font-family:Poppins;
background:#0b0b0b;
color:white;
margin:0;
}

.navbar{
background:#111;
padding:15px 40px;
display:flex;
justify-content:space-between;
border-bottom:2px solid red;
align-items:center;
}

.logo{
color:red;
font-size:24px;
font-weight:bold;
}

.navbar a{
color:white;
text-decoration:none;
margin-left:20px;
}

.navbar a:hover{
color:red;
}

.search-box{
text-align:center;
margin-top:20px;
}

.search-box input{
padding:10px;
width:300px;
border-radius:6px;
border:none;
}

.hero-grid{
padding:40px;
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

.btn{
background:red;
border:none;
padding:10px;
color:white;
margin-top:10px;
cursor:pointer;
border-radius:5px;
width:100%;
}

</style>

</head>

<body>

<div class="navbar">
<div class="logo">MARVEL</div>
<div>
<a href="home.php">Home</a>
<a href="heroes.php">Heroes</a>
<a href="comics.php">Comics</a>
<a href="news.php">News</a>
<a href="favourites.php">Favourites</a>
<a href="logout.php">Logout</a>
</div>
</div>

<h1 style="text-align:center;color:red;">Marvel Heroes</h1>

<div class="search-box">
<input type="text" id="heroSearch" placeholder="Search Hero...">
</div>

<div class="hero-grid" id="heroGrid">

<?php

$sql = "SELECT * FROM heroes";
$result = mysqli_query($conn,$sql);

while($hero = mysqli_fetch_assoc($result)){

echo '

<div class="hero-card">

<a href="hero_detail.php?hero='.$hero['hero_key'].'">

<img src="images/'.$hero['image'].'">

<h3>'.$hero['name'].'</h3>

</a>

<form method="POST" action="add_favourite.php">
<input type="hidden" name="hero" value="'.$hero['name'].'">
<button class="btn">❤ Favourite</button>
</form>

</div>

';

}

?>

</div>

<script>

let search=document.getElementById("heroSearch");

search.addEventListener("keyup",function(){

let value=this.value.toLowerCase();
let cards=document.querySelectorAll(".hero-card");

cards.forEach(function(card){

let hero=card.querySelector("h3").textContent.toLowerCase();

if(hero.includes(value)){
card.style.display="block";
}else{
card.style.display="none";
}

});

});

</script>

</body>
</html>