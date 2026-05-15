<?php


session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}


require_once("../db.php");


if(isset($_POST)) {
    
	

	$course = mysqli_real_escape_string($conn, $_POST['course']);
	$quali = mysqli_real_escape_string($conn, $_POST['quali']);
	$courseothers = mysqli_real_escape_string($conn, $_POST['courseothers']);
	$board = mysqli_real_escape_string($conn, $_POST['board']);
	$boardothers = mysqli_real_escape_string($conn, $_POST['boardothers']);
	$yop = mysqli_real_escape_string($conn, $_POST['yop']);
	$coursetype = mysqli_real_escape_string($conn, $_POST['coursetype']);
	

	$sql = "INSERT INTO diploma(id_user, quali,course,courseothers,board,boardothers, yop,coursetype) 
	 VALUES 
	 ('$_SESSION[id_user]','$course','$quali', '$courseothers', '$board','$boardothers','$yop','$coursetype')";
		
	if($conn->query($sql)===TRUE)
	{
		//echo "<script>alert('Data insert Successfully')</script>";
		header("Location:index.php");
	}
	}
		
	 
		 
