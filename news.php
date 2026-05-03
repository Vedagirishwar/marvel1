<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM news ORDER BY id DESC");
$latest = mysqli_query($conn,"SELECT * FROM news ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<title>Marvel News</title>

<style>

body{
font-family:Arial;
background:#0b0b0b;
color:white;
margin:0;
}

/* NAVBAR */

.navbar{
background:#111;
padding:15px 40px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
color:red;
font-size:26px;
font-weight:bold;
}

.nav-links a{
color:white;
margin-left:20px;
text-decoration:none;
}

.nav-links a:hover{
color:red;
}

/* 🔥 BREAKING NEWS TICKER */

.breaking{
background:#e62429;
padding:10px;
overflow:hidden;
}

.breaking span{
display:inline-block;
white-space:nowrap;
animation:scroll 25s linear infinite;
font-weight:bold;
}

@keyframes scroll{
0%{transform:translateX(100%)}
100%{transform:translateX(-100%)}
}

/* TITLE */

h1{
text-align:center;
color:#e62429;
margin:30px;
}

/* MAIN */

.main{
display:flex;
width:90%;
margin:auto;
gap:30px;
}

/* NEWS GRID */

.news-container{
flex:3;
display:grid;
grid-template-columns:repeat(2,1fr);
gap:25px;
}

.news-box{
background:#1a1a1a;
border-radius:10px;
overflow:hidden;
box-shadow:0 0 12px rgba(255,0,0,0.4);
transition:0.3s;
}

.news-box:hover{
transform:scale(1.05);
}

.news-box img{
width:100%;
height:200px;
object-fit:cover;
}

.news-content{
padding:15px;
}

.news-content h3{
color:#ff3c3c;
}

.news-content p{
color:#ccc;
font-size:14px;
}

.read-btn{
display:inline-block;
margin-top:10px;
padding:6px 12px;
background:#e62429;
color:white;
text-decoration:none;
border-radius:5px;
}

.read-btn:hover{
background:#b71c1c;
}

/* SIDEBAR */

.sidebar{
flex:1;
background:#141414;
padding:20px;
border-radius:10px;
}

.sidebar h2{
color:#e62429;
}

.sidebar a{
display:block;
color:#ccc;
margin-bottom:12px;
text-decoration:none;
}

.sidebar a:hover{
color:white;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
<div class="logo">MARVEL</div>

<div class="nav-links">
<a href="home.php">Home</a>
<a href="news.php">News</a>
<a href="#">Characters</a>
<a href="logout.php">Logout</a>
</div>
</div>

<!-- 🔥 BREAKING NEWS (DYNAMIC FROM DB) -->
<div class="breaking">
<span>
<?php
$breaking = mysqli_query($conn,"SELECT title FROM news ORDER BY id DESC LIMIT 5");
while($b=mysqli_fetch_assoc($breaking)){
    echo $b['title'] . " | ";
}
?>
</span>
</div>

<!-- TITLE -->
<h1>Latest Marvel News</h1>

<div class="main">

<!-- LEFT SIDE -->
<div class="news-container">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="news-box">

<img src="images/<?php echo $row['image']; ?>">

<div class="news-content">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['short_desc']; ?></p>

<!-- ✅ WORKING LINK -->
<a class="read-btn" href="news_detail.php?id=<?php echo $row['id']; ?>">Read More</a>

</div>

</div>

<?php } ?>

</div>

<!-- RIGHT SIDEBAR -->
<div class="sidebar">

<h2>Latest News</h2>

<?php while($l=mysqli_fetch_assoc($latest)){ ?>

<!-- ✅ WORKING LINK -->
<a href="news_detail.php?id=<?php echo $l['id']; ?>">
• <?php echo $l['title']; ?>
</a>

<?php } ?>

</div>

</div>

</body>
</html>