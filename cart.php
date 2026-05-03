<?php
session_start();
include "db.php";

$user = 1;

$q=mysqli_query($conn,"SELECT * FROM cart c 
JOIN products p ON c.product_id=p.id 
WHERE user_id=$user");

$total = 0;
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
<div class="logo">MARVEL CART</div>
<a href="products.php">← Continue Shopping</a>
</div>

<div class="container" style="width:80%;margin:auto;">

<h1>Your Cart</h1>

<?php
if(mysqli_num_rows($q) == 0){
echo "<h3>Your cart is empty 😢</h3>";
}

while($row=mysqli_fetch_assoc($q)){

$total += $row['price'];

echo '
<div style="display:flex;gap:20px;background:white;padding:15px;margin:10px;border-radius:10px;align-items:center;">

<img src="images/'.$row['image'].'" width="120">

<div>
<h3>'.$row['name'].'</h3>
<p>₹'.$row['price'].'</p>
<p>Size: '.$row['size'].' | Color: '.$row['color'].'</p>
</div>

</div>
';
}
?>

<h2>Total: ₹<?php echo $total; ?></h2>

<?php if($total > 0){ ?>
<a href="checkout.php">
<button class="btn">Proceed to Checkout</button>
</a>
<?php } ?>

</div>