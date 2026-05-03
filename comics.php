<?php
include "db.php";

$search="";
$hero="";

if(isset($_GET['search'])){
$search=$_GET['search'];
}

if(isset($_GET['hero'])){
$hero=$_GET['hero'];
}

$query="SELECT * FROM comics WHERE 1";

if($search!=""){
$query.=" AND title LIKE '%$search%'";
}

if($hero!=""){
$query.=" AND hero='$hero'";
}

/* SHOW ONLY SERIES */
$query.=" GROUP BY title";

$result=mysqli_query($conn,$query);

/* TRENDING */
$trending=mysqli_query($conn,"SELECT * FROM comics ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>

<title>Marvel Comics</title>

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

/* TITLE */

h1{
text-align:center;
color:#e62429;
margin:20px;
}

/* SEARCH */

.search-box{
text-align:center;
margin-bottom:20px;
}

.search-box input{
padding:8px;
width:250px;
}

.search-box button{
padding:8px;
background:red;
color:white;
border:none;
}

/* HERO FILTER */

.filters{
text-align:center;
margin-bottom:20px;
}

.filters a{
margin:5px;
padding:6px 12px;
background:#1a1a1a;
color:white;
text-decoration:none;
border-radius:5px;
}

/* TRENDING */

.trending{
display:flex;
overflow-x:auto;
gap:20px;
padding:20px;
}

.trending img{
width:200px;
height:260px;
object-fit:cover;
border-radius:10px;
}

/* GRID */

.grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
padding:40px;
}

.card{
background:#1a1a1a;
border-radius:10px;
overflow:hidden;
transition:0.3s;
}

.card:hover{
transform:scale(1.05);
}

.card img{
width:100%;
height:260px;
object-fit:cover;
}

.content{
padding:15px;
text-align:center;
}

.btn{
background:red;
padding:6px 12px;
color:white;
text-decoration:none;
border-radius:5px;
display:inline-block;
margin:5px;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">MARVEL</div>

<div class="nav-links">
<a href="home.php">Home</a>
<a href="news.php">News</a>
<a href="comics.php">Comics</a>
<a href="favourite_comics.php">Favourite Comics</a>
</div>

</div>

<h1>Marvel Comic Library</h1>

<!-- SEARCH -->

<div class="search-box">

<form method="GET">

<input type="text" name="search" placeholder="Search Comics...">
<button>Search</button>

</form>

</div>

<!-- HERO FILTER -->

<div class="filters">

<a href="comics.php">All</a>
<a href="comics.php?hero=Spider-Man">Spider-Man</a>
<a href="comics.php?hero=Iron Man">Iron Man</a>
<a href="comics.php?hero=Thor">Thor</a>

</div>

<!-- TRENDING -->

<h2 style="margin-left:20px;">Trending Comics</h2>

<div class="trending">

<?php while($t=mysqli_fetch_assoc($trending)){ ?>

<img src="<?php echo $t['cover_image']; ?>">

<?php } ?>

</div>

<!-- SERIES GRID -->

<div class="grid">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card">

<img src="<?php echo $row['cover_image']; ?>">

<div class="content">

<h3><?php echo $row['title']; ?></h3>

<p><?php echo $row['hero']; ?></p>

<a class="btn" href="series.php?title=<?php echo urlencode($row['title']); ?>">View Issues</a>

<a class="btn" href="add_comic_favourite.php?id=<?php echo $row['id']; ?>">
❤ Favourite
</a>

</div>

</div>

<?php } ?>

</div>

</body>
</html>