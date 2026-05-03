<?php include "db.php"; ?>
<link rel="stylesheet" href="style.css">

<div class="navbar">
<div class="logo">MARVEL</div>
<div>
<a href="products.php">Shop</a>
<a href="wishlist.php">Wishlist ❤️</a>
<a href="cart.php">Cart 🛒</a>
</div>
</div>

<img src="images/banner1.jpg" class="banner">
<img src="images/banner2.jpg" class="banner">

<h2 style="padding-left:30px;">Trending Products</h2>

<div class="grid">
<?php
$res=mysqli_query($conn,"SELECT * FROM products LIMIT 8");
while($row=mysqli_fetch_assoc($res)){
echo '
<div class="card">
<a href="product_detail.php?id='.$row['id'].'">
<img src="images/'.$row['image'].'">
<h3>'.$row['name'].'</h3>
<p class="price">₹'.$row['price'].'</p>
</a>
</div>';
}
?>
</div>