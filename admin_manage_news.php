<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM news ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage News</title>

<style>
body{background:#000;color:white;font-family:Arial;}
.container{width:90%;margin:auto;padding:20px;}
.news{background:#111;padding:15px;margin-bottom:15px;border-radius:8px;display:flex;justify-content:space-between;}
img{width:80px;height:60px;object-fit:cover;}
a{margin-left:10px;text-decoration:none;padding:5px 10px;border-radius:5px;}
.edit{background:cyan;color:black;}
.delete{background:red;color:white;}
</style>

</head>
<body>

<div class="container">

<h2>Manage News</h2>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="news">

<div>
<img src="images/<?php echo $row['image']; ?>">
<b><?php echo $row['title']; ?></b>
</div>

<div>
<a class="edit" href="admin_edit_news.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="delete" href="delete_news.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
</div>

</div>

<?php } ?>

</div>

</body>
</html>