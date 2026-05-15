<?php


session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}


require_once("../db.php");


if(isset($_POST)) {
    
	

	$p_duration= mysqli_real_escape_string($conn, $_POST['p_duration']);
	$p_duration1= mysqli_real_escape_string($conn, $_POST['p_duration1']);
	$p_title= mysqli_real_escape_string($conn, $_POST['p_title']);
	$p_location= mysqli_real_escape_string($conn, $_POST['p_location']);
	$role= mysqli_real_escape_string($conn, $_POST['role']);
	$role_other= mysqli_real_escape_string($conn, $_POST['role_other']);
	$role_desc= mysqli_real_escape_string($conn, $_POST['role_desc']);
	$skill= mysqli_real_escape_string($conn, $_POST['skill']);
	

   $sql = "INSERT INTO  projects(id_user,p_duration,p_duration1,p_title,p_location,role,role_other,role_desc,skill)
	 VALUES ('$_SESSION[id_user]','$p_duration','$p_duration1','$p_title','$p_location','$role','$role_other','$role_desc','$skill')";
		
	if($conn->query($sql)===TRUE)
	{
		header("Location:viewprofile.php?#projects");
	}
		
	 
		 }
