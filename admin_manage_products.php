<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$res=mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Products</title>

<style>
body{background:#000;color:white;font-family:Arial;}
.container{width:90%;margin:auto;padding:20px;}
.card{background:#111;padding:15px;margin-bottom:15px;border-radius:8px;display:flex;justify-content:space-between;align-items:center;border:1px solid #333;}
.card img{width:70px;height:70px;object-fit:cover;border-radius:5px;}
.actions a{margin-left:10px;padding:6px 10px;border-radius:5px;text-decoration:none;}
.edit{background:cyan;color:black;}
.delete{background:red;color:white;}
</style>

</head>
<body>

<div class="container">

<h2>Manage Products</h2>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<div class="card">

<div style="display:flex;gap:10px;align-items:center;">
<img src="images/<?php echo $row['image']; ?>">
<div>
<b><?php echo $row['name']; ?></b><br>
₹<?php echo $row['price']; ?>
</div>
</div>

<div class="actions">
<a class="edit" href="admin_edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="delete" href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete product?')">Delete</a>
</div>

</div>

<?php } ?>

</div>

</body>
</html>