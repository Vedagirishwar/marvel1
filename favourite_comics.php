<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id=$_SESSION['user_id'];

/* Fetch favourite comics */
$fav_q=mysqli_query($conn,"
SELECT c.* FROM comics c
JOIN favourite_comics f ON f.comic_id=c.id
WHERE f.user_id='$user_id'
ORDER BY c.title
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Favourite Comics</title>

<style>

body{
background:#0b0b0b;
color:white;
font-family:Arial;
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
font-size:24px;
font-weight:bold;
}

.nav-links a{
color:white;
margin-left:20px;
text-decoration:none;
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
padding:15px;
border-radius:10px;
text-align:center;
}

.card img{
width:200px;
height:260px;
object-fit:cover;
border-radius:8px;
}

.btn{
background:red;
padding:6px 12px;
color:white;
text-decoration:none;
border-radius:5px;
display:inline-block;
margin-top:10px;
}

h1{
text-align:center;
margin-top:20px;
color:#e62429;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">MARVEL</div>

<div class="nav-links">
<a href="home.php">Home</a>
<a href="comics.php">Comics</a>
<a href="news.php">News</a>
<a href="favourite_comics.php">Favourite Comics</a>
</div>

</div>

<h1>Your Favourite Comics</h1>

<div class="grid">

<?php while($row=mysqli_fetch_assoc($fav_q)){ ?>

<div class="card">

<img src="<?php echo $row['cover_image']; ?>">

<h3>
<?php echo $row['title']; ?>  
Issue <?php echo $row['issue_number']; ?>
</h3>

<a class="btn" href="comic_read.php?id=<?php echo $row['id']; ?>">
Read Comic
</a>

</div>

<?php } ?>

</div>

</body>
</html>