<?php
include "db.php";

$title = $_GET['title'];

$result = mysqli_query($conn,"SELECT * FROM comics WHERE title='$title' ORDER BY issue_number ASC");
?>

<!DOCTYPE html>

<html>
<head>
<title><?php echo $title; ?></title>

<style>

body{
font-family:Arial;
background:#0b0b0b;
color:white;
margin:0;
}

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
}

</style>

</head>

<body>

<h1 style="text-align:center;"><?php echo $title; ?> - Issues</h1>

<div class="grid">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card">

<img src="<?php echo $row['cover_image']; ?>">

<div class="content">

<h3>Issue <?php echo $row['issue_number']; ?></h3>

<a class="btn" href="comic_read.php?id=<?php echo $row['id']; ?>">Read</a>

</div>

</div>

<?php } ?>

</div>

</body>
</html>
