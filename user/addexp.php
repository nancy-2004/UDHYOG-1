<?php

//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}


require_once("../db.php");


if(isset($_POST)) {

	$position = mysqli_real_escape_string($conn, $_POST['position']);
	$currentcompany = mysqli_real_escape_string($conn, $_POST['currentcompany']);
	$cur_location = mysqli_real_escape_string($conn, $_POST['cur_location']);
	$start_mon = mysqli_real_escape_string($conn, $_POST['start_mon']);
	$start_year = mysqli_real_escape_string($conn, $_POST['start_year']);
	$res_mon= mysqli_real_escape_string($conn, $_POST['res_mon']);
	$res_year= mysqli_real_escape_string($conn, $_POST['res_year']);
	$res1_date= mysqli_real_escape_string($conn, $_POST['res1_date']);
	$skill = mysqli_real_escape_string($conn, $_POST['skill']);
	$no_period = mysqli_real_escape_string($conn, $_POST['no_period']);
	
	$sql = "INSERT INTO experience(id_user, position, currentcompany, cur_location, start_mon, start_year, res_mon, res_year, res1_date,   skill, no_period)
	VALUES 
	 ('$_SESSION[id_user]','$position', '$currentcompany', '$cur_location', '$start_mon', '$start_year','$res_mon','$res_year', '$res1_date','$skill', '$no_period')";

	
		
	if($conn->query($sql)===TRUE)
	{
		header("Location:viewprofile.php?#experience");
	}
		
	 
		 }
