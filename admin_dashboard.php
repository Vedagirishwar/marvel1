<?php
session_start();
include "db.php";

/* 🔒 PROTECT PAGE */
if(!isset($_SESSION['admin_id'])){
    header("Location: login.html");
    exit();
}

$admin = $_SESSION['admin_name'];

/* 📊 STATS */

// 👥 Total Users
$userResult = mysqli_query($conn,"SELECT COUNT(*) as total FROM users");
$userData = mysqli_fetch_assoc($userResult);
$totalUsers = $userData['total'];

// 🦸 Total Heroes
$heroResult = mysqli_query($conn,"SELECT COUNT(*) as total FROM heroes");
$heroData = mysqli_fetch_assoc($heroResult);
$totalHeroes = $heroData['total'];

// 📦 Total Orders
$orderResult = mysqli_query($conn,"SELECT COUNT(*) as total FROM orders");
$orderData = mysqli_fetch_assoc($orderResult);
$totalOrders = $orderData['total'];

// 💰 Total Revenue
$revenueResult = mysqli_query($conn,"SELECT SUM(total) as revenue FROM orders");
$revenueData = mysqli_fetch_assoc($revenueResult);
$totalRevenue = $revenueData['revenue'] ?? 0;

// 📅 Today's Orders
$todayOrdersResult = mysqli_query($conn,"
SELECT COUNT(*) as total FROM orders 
WHERE DATE(created_at)=CURDATE()
");
$todayOrdersData = mysqli_fetch_assoc($todayOrdersResult);
$todayOrders = $todayOrdersData['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Marvel</title>

<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>

*{margin:0; padding:0; box-sizing:border-box;}

body{
font-family:Arial;
background:#000;
color:white;
display:flex;
}

/* SIDEBAR */

.sidebar{
width:220px;
height:100vh;
background:#111;
border-right:2px solid #e62429;
box-shadow:0 0 20px #e62429;
padding:20px;
}

.sidebar h2{
color:#e62429;
font-family:'Bebas Neue';
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin:10px 0;
background:#222;
border-radius:6px;
transition:0.3s;
}

.sidebar a:hover{
background:#e62429;
box-shadow:0 0 10px #e62429;
}

/* MAIN */

.main{
flex:1;
padding:30px;
}

/* HEADER */

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.header h1{
font-family:'Bebas Neue';
color:#e62429;
}

/* CARDS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:20px;
}

.card{
background:#111;
padding:20px;
border-radius:10px;
border:1px solid #333;
text-align:center;
transition:0.3s;
}

.card:hover{
transform:scale(1.05);
box-shadow:0 0 20px #e62429;
}

.card h3{
color:#e62429;
margin-bottom:10px;
}

/* LOGOUT BUTTON */

.logout{
background:#e62429;
padding:10px 15px;
border:none;
color:white;
cursor:pointer;
border-radius:5px;
}

.logout:hover{
background:#ff2a30;
box-shadow:0 0 10px #e62429;
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>ADMIN</h2>

    <a href="admin_dashboard.php">🏠 Dashboard</a>
    <a href="admin_add_hero.php">➕ Add Hero</a>
    <a href="admin_manage_heroes.php">🛠 Manage Heroes</a>
    <a href="#">👥 Manage Users</a>
    <a href="#">⚙ Settings</a>
    <a href="admin_add_news.php">📰 Add News</a>
    <a href="admin_manage_news.php">🛠 Manage News</a>
    <a href="admin_add_product.php">🛒 Add Product</a>
    <a href="admin_manage_products.php">📦 Manage Products</a>
    <a href="admin_orders.php">📦 Manage Orders</a>
    <a href="admin_add_comic.php">📚 Add Comic</a>
    <a href="admin_manage_comics.php">🛠 Manage Comics</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="header">
        <h1>Welcome, <?php echo $admin; ?> 🛡</h1>

        <form action="logout.php" method="post">
            <button class="logout">Logout</button>
        </form>
    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <h3>Total Users</h3>
            <p><?php echo $totalUsers; ?></p>
        </div>

        <div class="card">
            <h3>Total Heroes</h3>
            <p><?php echo $totalHeroes; ?></p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p><?php echo $totalOrders; ?></p>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <p>₹ <?php echo $totalRevenue; ?></p>
        </div>

        <div class="card">
            <h3>Today's Orders</h3>
            <p><?php echo $todayOrders; ?></p>
        </div>

        <div class="card">
            <h3>System Status</h3>
            <p>🟢 Running</p>
        </div>

    </div>

</div>

</body>
</html>