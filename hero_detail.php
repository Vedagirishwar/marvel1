<?php
include "db.php";

$hero = $_GET['hero'];

$sql = "SELECT * FROM heroes WHERE hero_key='$hero'";
$result = mysqli_query($conn,$sql);
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>Hero Details</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>

body{
margin:0;
background:#0b0b0b;
color:white;
font-family:Poppins;
}

.container{
max-width:1100px;
margin:auto;
padding:40px;
}

.hero-header{
display:flex;
gap:40px;
flex-wrap:wrap;
}

.hero-header img{
width:320px;
border-radius:10px;
}

.hero-info{
flex:1;
}

h1{
color:#e62429;
}

.stats{
margin-top:20px;
}

.bar{
background:#333;
height:10px;
border-radius:6px;
margin-bottom:10px;
}

.fill{
background:red;
height:10px;
border-radius:6px;
}

.section{
margin-top:40px;
}

iframe{
width:100%;
height:400px;
border:none;
}

.btn{
display:inline-block;
background:red;
padding:10px 16px;
color:white;
text-decoration:none;
border-radius:6px;
margin-top:15px;
}

</style>

</head>

<body>

<div class="container">

<?php if($data){ ?>

<div class="hero-header">

<img src="images/<?php echo $data['image']; ?>">

<div class="hero-info">

<h1><?php echo $data['name']; ?></h1>

<p><?php echo $data['description']; ?></p>

<div class="stats">

Strength
<div class="bar"><div class="fill" style="width:85%"></div></div>

Speed
<div class="bar"><div class="fill" style="width:75%"></div></div>

Intelligence
<div class="bar"><div class="fill" style="width:80%"></div></div>

</div>

<form method="POST" action="add_favourite.php">
<input type="hidden" name="hero" value="<?php echo $data['name']; ?>">
<button class="btn">❤ Add to Favourite</button>
</form>

</div>

</div>

<div class="section">

<h2>Trailer</h2>
<iframe src="<?php echo $data['trailer']; ?>"></iframe>

</div>

<div class="section">

<h2>Comics</h2>

<a class="btn" href="comics.php?hero=<?php echo urlencode($data['comics']); ?>">
View <?php echo $data['name']; ?> Comics
</a>

</div>

<br><br>

<a class="btn" href="heroes.php">⬅ Back to Heroes</a>

<?php } else { ?>

<h2>Hero not found</h2>

<?php } ?>

</div>

</body>
</html>