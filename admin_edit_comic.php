<?php
include "db.php";

$id=$_GET['id'];

$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM comics WHERE id=$id"));

$msg="";

if(isset($_POST['update'])){

$title=$_POST['title'];
$hero=$_POST['hero'];
$issue=$_POST['issue'];
$desc=$_POST['desc'];

$image=$_FILES['image']['name'];

if($image!=""){
$tmp=$_FILES['image']['tmp_name'];
$ext=strtolower(pathinfo($image, PATHINFO_EXTENSION));

if(in_array($ext,['jpg','jpeg','png'])){
$newName=time().".".$ext;
move_uploaded_file($tmp,"images/".$newName);

mysqli_query($conn,"UPDATE comics SET 
title='$title',
hero='$hero',
issue_no='$issue',
description='$desc',
cover_image='$newName'
WHERE id=$id");
}else{
$msg="Invalid image format!";
}
}else{

mysqli_query($conn,"UPDATE comics SET 
title='$title',
hero='$hero',
issue_no='$issue',
description='$desc'
WHERE id=$id");
}

$msg="✔ Updated!";
}
?>

<form method="POST" enctype="multipart/form-data">

<input name="title" value="<?php echo $data['title']; ?>">
<input name="hero" value="<?php echo $data['hero']; ?>">
<input name="issue" value="<?php echo $data['issue_no']; ?>">

<textarea name="desc"><?php echo $data['description']; ?></textarea>

<input type="file" name="image">

<button name="update">Update</button>

</form>

<p><?php echo $msg; ?></p>