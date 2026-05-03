<?php
session_start();
include "db.php";

if(isset($_POST['email']) && isset($_POST['password'])){

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) == 1){

$row = mysqli_fetch_assoc($result);

$_SESSION['admin_id'] = $row['id'];
$_SESSION['admin_name'] = $row['username'];

echo "success";

}else{
echo "error";
}

}else{
echo "error";
}
?>