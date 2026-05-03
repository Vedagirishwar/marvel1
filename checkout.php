<?php
session_start();
include "db.php";

/* ✅ USER */
$user = $_SESSION['user_id'] ?? 1;

/* ✅ CALCULATE TOTAL */
$total = 0;

$q = mysqli_query($conn,"SELECT c.*, p.name, p.price, p.image 
FROM cart c 
JOIN products p ON c.product_id=p.id 
WHERE c.user_id=$user");

while($row=mysqli_fetch_assoc($q)){
    $qty = $row['quantity'] ?? 1;
    $total += $row['price'] * $qty;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:Poppins;
background:#0b0b0b;
color:white;
}

/* NAVBAR */
.navbar{
background:#111;
padding:15px 40px;
border-bottom:2px solid red;
}

.logo{
color:red;
font-size:22px;
font-weight:bold;
}

/* BOX */
.checkout-box{
max-width:450px;
margin:40px auto;
background:#111;
padding:30px;
border-radius:10px;
box-shadow:0 0 20px red;
}

input, textarea, select{
width:100%;
padding:10px;
margin-top:10px;
border-radius:5px;
border:none;
background:#222;
color:white;
}

textarea{
resize:none;
}

h2{
color:red;
text-align:center;
}

/* BUTTON */
.btn{
width:100%;
padding:12px;
margin-top:15px;
background:red;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
font-weight:bold;
}

.btn:hover{
background:#ff2a30;
}

/* PAYMENT POPUP */
#payModal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.9);
justify-content:center;
align-items:center;
}

.pay-box{
background:#111;
padding:20px;
border-radius:10px;
width:300px;
text-align:center;
box-shadow:0 0 20px red;
}

.tabs button{
margin:5px;
padding:8px;
cursor:pointer;
}

#loader{
margin-top:10px;
color:lime;
}

</style>

</head>

<body>

<div class="navbar">
<div class="logo">MARVEL PAY</div>
</div>

<div class="checkout-box">

<h2>Delivery Details</h2>

<form method="POST" action="place_order.php" id="orderForm">

<!-- 🔥 IMPORTANT -->
<input type="hidden" name="payment" id="paymentMethod" value="COD">

<input name="name" placeholder="Full Name" required>

<input type="tel" name="phone" placeholder="Phone"
pattern="[0-9]{10}" maxlength="10" required>

<textarea name="address" placeholder="Address" required></textarea>

<input name="city" placeholder="City" required>

<input name="pincode" placeholder="Pincode"
pattern="[0-9]{6}" maxlength="6" required>

<textarea name="instructions" placeholder="Delivery Instructions (optional)"></textarea>

<h3>Total: ₹<?php echo $total; ?></h3>

<button type="submit" class="btn">Place Order (COD)</button>

</form>

<br>

<button class="btn" onclick="openPayment()">Pay Online</button>

</div>

<!-- PAYMENT POPUP -->
<div id="payModal">

<div class="pay-box">

<h2>Secure Payment</h2>

<div class="tabs">
<button onclick="showCard()">Card</button>
<button onclick="showUPI()">UPI</button>
</div>

<!-- CARD -->
<div id="cardBox">

<input id="card" placeholder="Card Number">
<input id="exp" placeholder="MM/YY">
<input id="cvv" type="password" placeholder="CVV">

</div>

<!-- UPI -->
<div id="upiBox" style="display:none;">
<input id="upi" placeholder="example@upi">
</div>

<button class="btn" onclick="payNow()">Pay Now</button>
<button onclick="closePayment()">Cancel</button>

<div id="loader" style="display:none;">Processing Payment...</div>

</div>
</div>

<script>

/* OPEN/CLOSE */
function openPayment(){
document.getElementById("payModal").style.display="flex";
}
function closePayment(){
document.getElementById("payModal").style.display="none";
}

/* SWITCH */
function showCard(){
document.getElementById("cardBox").style.display="block";
document.getElementById("upiBox").style.display="none";
}
function showUPI(){
document.getElementById("cardBox").style.display="none";
document.getElementById("upiBox").style.display="block";
}

/* CARD FORMAT */
document.getElementById("card").addEventListener("input",function(){
this.value = this.value.replace(/\D/g,'').slice(0,16)
.replace(/(.{4})/g,'$1 ').trim();
});

/* EXPIRY FORMAT */
document.getElementById("exp").addEventListener("input",function(){
this.value = this.value.replace(/\D/g,'').slice(0,4)
.replace(/(\d{2})(\d{0,2})/,'$1/$2');
});

/* PAYMENT */
function payNow(){

let card = document.getElementById("card").value.replace(/\s/g,'');
let exp = document.getElementById("exp").value;
let cvv = document.getElementById("cvv").value;
let upi = document.getElementById("upi").value;

/* VALIDATION */
if(document.getElementById("cardBox").style.display !== "none"){
if(card.length != 16){ alert("Invalid Card"); return; }
if(exp.length != 5){ alert("Invalid Expiry"); return; }
if(cvv.length < 3){ alert("Invalid CVV"); return; }
}else{
if(!upi.includes("@")){ alert("Invalid UPI ID"); return; }
}

/* SET PAYMENT TYPE */
document.getElementById("paymentMethod").value = "Online";

/* LOADER */
document.getElementById("loader").style.display="block";

/* SUBMIT FORM AFTER DELAY */
setTimeout(()=>{
document.getElementById("orderForm").submit();
},2000);

}

</script>

</body>
</html>