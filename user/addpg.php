<?php


session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}


require_once("../db.php");


if(isset($_POST)) {
    
	

	$course = mysqli_real_escape_string($conn, $_POST['course']);
	$others = mysqli_real_escape_string($conn, $_POST['others']);
	$university = mysqli_real_escape_string($conn, $_POST['university']);
	$universityothers = mysqli_real_escape_string($conn, $_POST['universityothers']);
	$coursetype = mysqli_real_escape_string($conn, $_POST['coursetype']);
	$yop = mysqli_real_escape_string($conn, $_POST['yop']);

	echo $sql = "INSERT INTO pg(id_user, course,others,university,universityothers, yop,coursetype) 
	 VALUES 
	 ('$_SESSION[id_user]','$course', '$others',  '$university', '$universityothers','$yop','$coursetype')";
		
	if($conn->query($sql)===TRUE)
	{
		header("Location:index.php");
	}
		
	 
		 }
