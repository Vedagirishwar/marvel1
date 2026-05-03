<?php
include "db.php";

$id = $_GET['id'];

$order = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM orders WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice</title>

<style>
body{font-family:Arial;background:#fff;color:#000;padding:30px;}
.header{text-align:center;}
.box{border:1px solid #ccc;padding:20px;margin-top:20px;}
.item{display:flex;justify-content:space-between;margin-top:10px;}
</style>

</head>

<body>

<div class="header">
<h1>GAMEX STORE</h1>
<p>GSTIN: 29ABCDE1234F1Z5</p>
</div>

<div class="box">
<h3>Invoice #<?php echo $order['id']; ?></h3>

<p>
<b>Name:</b> <?php echo $order['name']; ?><br>
<b>Phone:</b> <?php echo $order['phone']; ?><br>
<b>Address:</b> <?php echo $order['address']; ?>, <?php echo $order['city']; ?> - <?php echo $order['pincode']; ?>
</p>

<hr>

<?php

$items=mysqli_query($conn,"SELECT * FROM order_items WHERE order_id=$id");

$total = 0;

while($i=mysqli_fetch_assoc($items)){

$line = $i['price'] * $i['qty'];
$total += $line;

echo '<div class="item">';
echo '<span>'.$i['product_name'].' (x'.$i['qty'].')</span>';
echo '<span>₹'.$line.'</span>';
echo '</div>';
}
?>

<hr>

<h3>Total: ₹<?php echo $total; ?></h3>

</div>

<script>
window.print();
</script>

</body>
</html>