<?php
session_start();
include "db.php";

$res = mysqli_query($conn,"SELECT * FROM comics ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Comics</title>

<style>
body{background:#000;color:white;font-family:Arial;}
table{width:90%;margin:30px auto;border-collapse:collapse;}
th,td{padding:10px;border:1px solid #333;text-align:center;}
img{width:80px;height:100px;object-fit:cover;}
a{padding:5px 10px;background:red;color:white;text-decoration:none;}
</style>

</head>
<body>

<h2 style="text-align:center;color:red;">Manage Comics</h2>

<table>

<tr>
<th>Image</th>
<th>Title</th>
<th>Hero</th>
<th>Issue</th>
<th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<tr>

<td>
<img src="images/<?php echo $row['cover_image']; ?>" 
onerror="this.onerror=null;this.src='images/default.png';">
</td>

<td><?php echo $row['title']; ?></td>
<td><?php echo $row['hero']; ?></td>
<td><?php echo $row['issue_no']; ?></td>

<td>
<a href="admin_edit_comic.php?id=<?php echo $row['id']; ?>">Edit</a>
<a href="admin_delete_comic.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>