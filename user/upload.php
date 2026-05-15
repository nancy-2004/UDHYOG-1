<?php
session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}
	require_once('../db.php');
	$fileinfo=PATHINFO($_FILES["image"]["name"]);
	$newFilename=$fileinfo['filename'] ."_". time() . "." . $fileinfo['extension'];
	move_uploaded_file($_FILES["image"]["tmp_name"],"upload/" . $newFilename);
	$location="upload/" . $newFilename;
 
	mysqli_query($conn,"insert into tbl_demo5 (id_user,image_url) values ('$_SESSION[id_user]','$location')");
	
	header('location:viewprofile.php?#photo');
?>