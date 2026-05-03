<?php
session_start();
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Marvel Store</title>

<style>
body{font-family:Poppins;margin:0;background:#f5f5f5;}
.navbar{display:flex;justify-content:space-between;padding:15px 40px;background:white;}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px;padding:30px;}
.card{background:white;padding:10px;border-radius:10px;}
.card img{width:100%;height:250px;object-fit:cover;}
</style>

</head>

<body>
    
<div class="navbar">
<h2>MARVEL STORE</h2>

<div>
<a href="home.php" style="margin-right:20px;text-decoration:none;color:black;">Home</a>
<a href="cart.php" style="text-decoration:none;color:black;">Cart</a>
</div>

</div>

<form method="GET" style="text-align:center;margin:20px;">
<input type="text" name="search" placeholder="Search">
<button>Search</button>
</form>

<div class="grid">

<?php
$q="SELECT * FROM products";

if(!empty($_GET['search'])){
$s=$_GET['search'];
$q.=" WHERE name LIKE '%$s%'";
}

$res=mysqli_query($conn,$q);

while($row=mysqli_fetch_assoc($res)){
echo '
<div class="card">
<a href="product_detail.php?id='.$row['id'].'">
<img src="images/'.$row['image'].'">
<h3>'.$row['name'].'</h3>
<p>₹'.$row['price'].'</p>
</a>
</div>';
}
?>

</div>

</body>
</html>