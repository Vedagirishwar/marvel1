<div class="navbar">
<div class="logo">MARVEL STORE</div>

<div>
<a href="products.php">Shop</a>
<a href="cart.php">Cart</a>

<?php if(isset($_SESSION['user'])){ ?>
<a href="logout.php">Logout</a>
<?php } else { ?>
<a href="login.php">Login</a>
<?php } ?>

</div>
</div>