<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM heroes");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Heroes</title>

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:Arial;
background:#000;
color:white;
}

.header{
background:#111;
padding:15px;
text-align:center;
border-bottom:2px solid #e62429;
}

.header h2{
color:#e62429;
font-family:'Bebas Neue';
}

.container{
padding:20px;
}

.hero{
background:#111;
padding:15px;
margin-bottom:15px;
border-radius:8px;
display:flex;
align-items:center;
justify-content:space-between;
border:1px solid #333;
}

.hero img{
width:60px;
height:60px;
border-radius:6px;
object-fit:cover;
}

.actions a{
margin-left:10px;
text-decoration:none;
padding:6px 10px;
border-radius:5px;
}

.edit{
background:#00bcd4;
color:black;
}

.delete{
background:#e62429;
color:white;
}

.actions a:hover{
opacity:0.8;
}

.back{
text-align:center;
margin-top:20px;
}

.back a{
color:#e62429;
text-decoration:none;
}

</style>
</head>

<body>

<div class="header">
<h2>MANAGE HEROES</h2>
</div>

<div class="container">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="hero">

<div style="display:flex;align-items:center;gap:10px;">
<img src="images/<?php echo $row['image']; ?>">
<div>
<b><?php echo $row['name']; ?></b><br>
<small><?php echo $row['hero_key']; ?></small>
</div>
</div>

<div class="actions">
<a class="edit" href="admin_edit_hero.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="delete" href="delete_hero.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this hero?')">Delete</a>
</div>

</div>

<?php } ?>

</div>

<div class="back">
<a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

</body>
</html>