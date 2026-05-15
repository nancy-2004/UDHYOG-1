<?php


session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}


require_once("../db.php");


if(isset($_POST)) {
    
	

	$skills= mysqli_real_escape_string($conn, $_POST['skills']);
	
	

    $sql = "INSERT INTO  itskill(id_user, skills)
	 VALUES 
	 ('$_SESSION[id_user]','$skills')";
		
	if($conn->query($sql)===TRUE)
	{
		header("Location:index.php");
	}
		
	 
		 }
