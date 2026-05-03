<?php
session_start();
include "db.php";

/* CHECK ID */
if(!isset($_GET['id']) || empty($_GET['id'])){
die("Product not found");
}

$id = intval($_GET['id']);

/* FETCH PRODUCT */
$res = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");

if(mysqli_num_rows($res) == 0){
die("Invalid Product");
}

$p = mysqli_fetch_assoc($res);

/* SIZE + COLOR */
$sizes = !empty($p['size']) ? explode(",", $p['size']) : [];
$colors = !empty($p['color']) ? explode(",", $p['color']) : [];
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $p['name']; ?></title>

<style>
body{
font-family:Poppins;
background:#f5f5f5;
margin:0;
}

.container{
display:flex;
gap:50px;
padding:40px;
flex-wrap:wrap;
}

img{
width:350px;
border-radius:10px;
}

.details{
flex:1;
}

.btn{
background:#ff3f6c;
color:white;
padding:12px;
border:none;
cursor:pointer;
border-radius:6px;
}

select{
padding:8px;
margin-top:10px;
}

.review-box{
background:white;
padding:15px;
margin:10px;
border-radius:10px;
}
</style>

</head>

<body>

<div class="container">

<!-- IMAGE -->
<div>
<img src="images/<?php echo $p['image']; ?>">
</div>

<!-- DETAILS -->
<div class="details">

<h1><?php echo $p['name']; ?></h1>
<h2>₹<?php echo $p['price']; ?></h2>

<p><?php echo $p['description']; ?></p>

<form method="POST" action="add_to_cart.php">

<input type="hidden" name="id" value="<?php echo $id; ?>">

<!-- SIZE -->
<?php if($p['size_type'] != "none"){ ?>
<h3>Select Size</h3>
<select name="size" required>
<?php foreach($sizes as $s){ echo "<option>$s</option>"; } ?>
</select>
<?php } else { ?>
<input type="hidden" name="size" value="N/A">
<?php } ?>

<!-- COLOR -->
<h3>Select Color</h3>
<select name="color" required>
<?php foreach($colors as $c){ echo "<option>$c</option>"; } ?>
</select>

<br><br>
<button class="btn">Add to Cart</button>

</form>

</div>

</div>

<!-- REVIEWS -->
<h2 style="margin-left:40px;">Reviews</h2>

<?php
$r = mysqli_query($conn,"SELECT * FROM reviews WHERE product_id=$id");

while($rev = mysqli_fetch_assoc($r)){
echo "<div class='review-box'>
⭐ ".$rev['rating']." <br>
".$rev['comment']."
</div>";
}
?>

<!-- ADD REVIEW -->
<div style="margin:40px;">

<h3>Add Review</h3>

<form method="POST" action="review.php">

<input type="hidden" name="product_id" value="<?php echo $id; ?>">

<input type="number" name="rating" max="5" placeholder="Rating (1-5)" required><br><br>

<textarea name="comment" placeholder="Write review" required></textarea><br><br>

<button class="btn">Submit Review</button>

</form>

</div>

</body>
</html>