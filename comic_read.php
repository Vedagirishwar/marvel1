<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM comics WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>

<html>
<head>
<title><?php echo $row['title']; ?></title>

<style>

body{
margin:0;
font-family:Arial;
background:#0b0b0b;
color:white;
}

/* TOP BAR */

.topbar{
background:#111;
padding:12px 20px;
display:flex;
justify-content:space-between;
align-items:center;
}

.title{
color:#e62429;
font-size:20px;
font-weight:bold;
}

.buttons a{
margin-left:10px;
padding:8px 14px;
background:#e62429;
color:white;
text-decoration:none;
border-radius:5px;
}

.buttons a:hover{
background:#b71c1c;
}

/* READER */

.reader{
width:100%;
height:90vh;
}

/* PDF VIEWER */

iframe{
width:100%;
height:100%;
border:none;
}

/* FULLSCREEN BUTTON */

.fullscreen{
position:fixed;
bottom:20px;
right:20px;
background:red;
color:white;
padding:10px 15px;
border:none;
border-radius:6px;
cursor:pointer;
}

</style>

<script>

function goFullScreen(){
let iframe = document.getElementById("comicFrame");

if(iframe.requestFullscreen){
iframe.requestFullscreen();
}
}

</script>

</head>

<body>

<div class="topbar">

<div class="title">
<?php echo $row['title']; ?>
</div>

<div class="buttons">

<a href="comics/<?php echo $row['pdf_file']; ?>" target="_blank">Open</a>

<a href="comics/<?php echo $row['pdf_file']; ?>" download>Download</a>

<a href="comics.php">Back</a>

</div>

</div>

<div class="reader">

<iframe id="comicFrame"
src="comics/<?php echo $row['pdf_file']; ?>#toolbar=1">
</iframe>

</div>

<button class="fullscreen" onclick="goFullScreen()">
Fullscreen
</button>

</body>
</html>
