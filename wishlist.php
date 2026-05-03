<?php include "db.php"; $user=1; ?>
<link rel="stylesheet" href="style.css">

<h1>Wishlist ❤️</h1>

<div class="grid">
<?php
$q=mysqli_query($conn,"SELECT * FROM wishlist w JOIN products p ON w.product_id=p.id WHERE user_id=$user");
while($row=mysqli_fetch_assoc($q)){
echo '
<div class="card">
<img src="images/'.$row['image'].'">
<h3>'.$row['name'].'</h3>
<p class="price">₹'.$row['price'].'</p>
</div>';
}
?>
</div>