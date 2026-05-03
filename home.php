<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
exit();
}

$username=$_SESSION['username'];

/* 🛒 CART COUNT */
$user_id = 1;
$cart_q = mysqli_query($conn,"SELECT COUNT(*) as total FROM cart WHERE user_id=$user_id");
$cart_data = mysqli_fetch_assoc($cart_q);
$cart_count = $cart_data['total'];

$comics=mysqli_query($conn,"SELECT * FROM comics ORDER BY id DESC LIMIT 4");
?>

<!DOCTYPE html>
<html>
<head>

<title>Marvel Universe</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:Poppins;
background:#0b0b0b;
color:white;
}

/* LOADER */
#loader{
position:fixed;
width:100%;
height:100%;
background:black;
display:flex;
align-items:center;
justify-content:center;
z-index:9999;
}

#loader h1{
color:red;
font-size:60px;
letter-spacing:8px;
animation:pulse 1s infinite;
}

@keyframes pulse{
0%{opacity:0.5;}
50%{opacity:1;}
100%{opacity:0.5;}
}

/* NAVBAR */
.navbar{
background:#111;
padding:15px 40px;
display:flex;
justify-content:space-between;
border-bottom:2px solid red;
}

.logo{
color:red;
font-size:28px;
font-weight:bold;
}

/* UPDATED NAV FEATURES */
.nav-links{
display:flex;
align-items:center;
}

.nav-links a{
color:white;
margin-left:20px;
text-decoration:none;
position:relative;
}

.nav-links a:hover{
color:red;
}

/* CART BADGE */
.cart-badge{
position:absolute;
top:-8px;
right:-10px;
background:red;
color:white;
font-size:12px;
padding:2px 6px;
border-radius:50%;
}

/* DROPDOWN */
.dropdown{
position:relative;
display:inline-block;
}

.dropdown-content{
display:none;
position:absolute;
background:#222;
padding:10px;
top:100%;
left:0;
border-radius:6px;
min-width:150px;
z-index:1000;
}

.dropdown:hover .dropdown-content{
display:block;
}

.dropdown-content:hover{
display:block;
}

.dropdown-content a{
display:block;
margin:5px 0;
padding:5px;
}

.dropdown > a{
cursor:pointer;
display:inline-block;
padding-bottom:5px;
}

/* SLIDER */
.slider{
width:100%;
height:500px;
position:relative;
overflow:hidden;
}

.slide{
width:100%;
height:500px;
object-fit:cover;
position:absolute;
opacity:0;
transition:opacity 1s;
}

.slide.active{
opacity:1;
}

/* SECTION */
.section{
padding:50px 40px;
text-align:center;
}

.section h2{
color:red;
margin-bottom:25px;
}

/* GRID */
.hero-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:25px;
}

/* CARD */
.hero-card{
background:#141414;
padding:15px;
border-radius:10px;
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

/* BUTTON */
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

.more-btn{
background:#e62429;
padding:12px 25px;
color:white;
text-decoration:none;
border-radius:6px;
display:inline-block;
margin-top:25px;
}

/* SEARCH */
.search input{
padding:12px;
width:300px;
border-radius:6px;
border:none;
}

/* PROFILE */
.profile{
background:#141414;
padding:20px;
border-radius:10px;
width:250px;
position:fixed;
right:20px;
bottom:20px;
cursor:pointer;
}

/* FOOTER */
.footer{
background:#111;
padding:40px;
margin-top:60px;
border-top:2px solid red;
}

.footer-container{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:30px;
}

.footer h3{
color:#e62429;
}

.footer a{
color:#ccc;
text-decoration:none;
display:block;
margin:5px 0;
}

.footer a:hover{
color:red;
}

.footer-bottom{
text-align:center;
margin-top:20px;
color:#888;
font-size:14px;
border-top:1px solid #333;
padding-top:15px;
}

</style>

</head>

<body>

<div id="loader"><h1>MARVEL</h1></div>

<!-- NAVBAR -->
<div class="navbar">

<div class="logo">MARVEL</div>

<div class="nav-links">

<a href="home.php">Home</a>
<a href="heroes.php">Heroes</a>
<a href="comics.php">Comics</a>
<a href="news.php">News</a>

<!-- SHOP DROPDOWN -->
<div class="dropdown">
<a href="#">Shop ⬇</a>
<div class="dropdown-content">
<a href="products.php?category=Shirts">T-Shirts</a>
<a href="products.php">All Products</a>
</div>
</div>

<!-- CART -->
<a href="cart.php">
Cart
<span class="cart-badge"><?php echo $cart_count; ?></span>
</a>

<a href="orders.php">Orders</a>

<a href="favourites.php">Favourites</a>
<a href="timeline.php">Timeline</a>
<a href="logout.php">Logout</a>

</div>

</div>

<!-- SLIDER -->
<div class="slider">

<img class="slide active" src="images/avengers.jpg">
<img class="slide" src="images/spiderman_banner.jpg">
<img class="slide" src="images/ironman_banner.jpg">
<img class="slide" src="images/thor_banner.jpg">

<!-- NEW IMAGES -->
<img class="slide" src="images/hulk_banner.jpg">
<img class="slide" src="images/captain_banner.jpg">
<img class="slide" src="images/marvel_banner.jpg">

</div>

<!-- HERO SECTION -->
<div class="section">

<h2>Popular Marvel Heroes</h2>

<div class="search">
<input type="text" id="searchHero" placeholder="Search Hero...">
</div>

<div class="hero-grid">

<div class="hero-card">
<img src="images/ironman.jpg">
<h3>Iron Man</h3>
<a href="hero_detail.php?hero=ironman"><button class="btn">View Details</button></a>
</div>

<div class="hero-card">
<img src="images/spiderman.jpg">
<h3>Spider Man</h3>
<a href="hero_detail.php?hero=spiderman"><button class="btn">View Details</button></a>
</div>

<div class="hero-card">
<img src="images/thor.jpg">
<h3>Thor</h3>
<a href="hero_detail.php?hero=thor"><button class="btn">View Details</button></a>
</div>

<div class="hero-card">
<img src="images/blackpanther.jpg">
<h3>Black Panther</h3>
<a href="hero_detail.php?hero=blackpanther"><button class="btn">View Details</button></a>
</div>

</div>

<a href="heroes.php" class="more-btn">Explore More Heroes</a>

</div>

<!-- MOVIES -->
<div class="section">

<h2>Trending Marvel Movies</h2>

<div class="hero-grid">

<div class="hero-card">
<img src="images/endgame.jpg">
<h3>Avengers Endgame</h3>
<a href="https://www.youtube.com/watch?v=TcMBFSGVi1c" target="_blank"><button class="btn">Watch Trailer</button></a>
</div>

<div class="hero-card">
<img src="images/nwh.jpg">
<h3>Spider-Man No Way Home</h3>
<a href="https://www.youtube.com/watch?v=JfVOs4VSpmA" target="_blank"><button class="btn">Watch Trailer</button></a>
</div>

<div class="hero-card">
<img src="images/ragnarok.jpg">
<h3>Thor Ragnarok</h3>
<a href="https://www.youtube.com/watch?v=ue80QwXMRHg" target="_blank"><button class="btn">Watch Trailer</button></a>
</div>

</div>

</div>

<!-- COMICS -->
<div class="section">

<h2>Popular Marvel Comics</h2>

<div class="hero-grid">

<?php while($row=mysqli_fetch_assoc($comics)){ ?>

<div class="hero-card">
<img src="<?php echo $row['cover_image']; ?>">
<h3><?php echo $row['title']; ?></h3>
<p><?php echo $row['hero']; ?></p>
<a href="series.php?title=<?php echo urlencode($row['title']); ?>"><button class="btn">Read Comics</button></a>
</div>

<?php } ?>

</div>

<a href="comics.php" class="more-btn">Explore More Comics</a>

</div>

<!-- NEWS -->
<div class="section">
<h2>Marvel News</h2>
<a href="news.php" class="more-btn">View Latest News</a>
</div>

<!-- PROFILE -->
<a href="profile.php">
<div class="profile">
<h3><?php echo $username; ?></h3>
<p>View Profile</p>
</div>
</a>

<!-- FOOTER -->
<div class="footer">
<div class="footer-container">

<div>
<h3>About</h3>
<p>Marvel Universe portal built for exploring heroes, comics and Marvel updates.</p>
</div>

<div>
<h3>Quick Links</h3>
<a href="home.php">Home</a>
<a href="heroes.php">Heroes</a>
<a href="comics.php">Comics</a>
<a href="news.php">News</a>
</div>

<div>
<h3>Support</h3>
<a href="mailto:25mcad18@kristujayanti.com">25mcad18@kristujayanti.com</a>
</div>

</div>

<div class="footer-bottom">
© 2025 Marvel Universe 
</div>
</div>

<script>

/* HERO SEARCH */
let search=document.getElementById("searchHero");

search.addEventListener("keyup",function(){
let value=this.value.toLowerCase();
let cards=document.querySelectorAll(".hero-card");

cards.forEach(function(card){
let hero=card.querySelector("h3").textContent.toLowerCase();
card.style.display=hero.includes(value)?"block":"none";
});
});

/* SLIDER */
let slides=document.querySelectorAll(".slide");
let index=0;

function changeSlide(){
slides[index].classList.remove("active");
index=(index+1)%slides.length;
slides[index].classList.add("active");
}
setInterval(changeSlide,2000);

/* LOADER */
window.addEventListener("load",function(){
setTimeout(()=>{
document.getElementById("loader").style.opacity="0";
setTimeout(()=>{
document.getElementById("loader").style.display="none";
},300);
},800); // reduced time
});
</script>

</body>
</html>