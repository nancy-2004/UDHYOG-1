<?php


session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}


require_once("../db.php");


if(isset($_POST)) {
    
	

	$quali = mysqli_real_escape_string($conn, $_POST['quali']);
	$board = mysqli_real_escape_string($conn, $_POST['board']);
	$yop = mysqli_real_escape_string($conn, $_POST['yop']);
	$coursetype = mysqli_real_escape_string($conn, $_POST['coursetype']);
	

	echo $sql = "INSERT INTO plustwo(id_user,quali, board, yop,coursetype) 
	 VALUES 
	 ('$_SESSION[id_user]', '$quali','$board', '$yop','$coursetype')";
		
	if($conn->query($sql)===TRUE)
	{
		header("Location:index.php");
	}
		
	 
		 }
