```php
<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
header("Location: login.php");
}

$username=$_SESSION['username'];

$query=mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");
$user=mysqli_fetch_assoc($query);

if(isset($_POST['name'])){
$name=$_POST['name'];

mysqli_query($conn,"UPDATE users SET fullname='$name' WHERE username='$username'");
header("Location: profile.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Profile</title>

<style>

body{
font-family:Poppins;
background:#0b0b0b;
color:white;
text-align:center;
padding-top:100px;
}

.profile-box{
background:#141414;
width:420px;
margin:auto;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px red;
}

input{
padding:10px;
width:80%;
margin-top:10px;
border:none;
border-radius:5px;
}

button{
padding:10px 15px;
background:red;
border:none;
color:white;
margin-top:10px;
cursor:pointer;
border-radius:5px;
}

.back-btn{
background:#333;
margin-right:10px;
}

.nav-buttons{
margin-top:20px;
}

</style>

</head>

<body>

<div class="profile-box">

<h2><?php echo $user['username']; ?></h2>

<p><b>Full Name:</b> <?php echo $user['fullname']; ?></p>

<p><b>Joined:</b> <?php echo $user['created_at']; ?></p>

<form method="POST">

<input type="text" name="name" placeholder="Edit Full Name">

<br>

<button>Update Name</button>

</form>

<div class="nav-buttons">

<a href="home.php">
<button class="back-btn">🏠 Back to Home</button>
</a>

<button onclick="history.back()">⬅ Go Back</button>

</div>

</div>

</body>
</html>
```
