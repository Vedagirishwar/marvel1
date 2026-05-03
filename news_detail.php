<?php
include "db.php";

if(!isset($_GET['id'])){
    echo "News not found";
    exit();
}

$id = intval($_GET['id']);

$result = mysqli_query($conn,"SELECT * FROM news WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(!$row){
    echo "News not found";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $row['title']; ?></title>

<style>
body{font-family:Arial;background:#0b0b0b;color:white;margin:0;}
.container{width:70%;margin:auto;padding:40px;}

h1{color:#e62429;}
img{width:100%;max-height:400px;object-fit:cover;}

.back{
display:inline-block;
margin-top:20px;
padding:10px;
background:red;
color:white;
text-decoration:none;
}
</style>
</head>

<body>

<div class="container">

<h1><?php echo $row['title']; ?></h1>

<img src="images/<?php echo $row['image']; ?>">

<p><?php echo nl2br($row['full_desc']); ?></p>

<a class="back" href="news.php">← Back</a>

</div>

</body>
</html>