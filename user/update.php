<?php

//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");

//if user Actually clicked update profile button
if(isset($_POST)) {

	//Escape Special Characters
	
	$course = mysqli_real_escape_string($conn, $_POST['course']);
	$university = mysqli_real_escape_string($conn, $_POST['university']);
	$board = mysqli_real_escape_string($conn, $_POST['board']);
	$specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
	$yop = mysqli_real_escape_string($conn, $_POST['yop']);
	
	 
 $sql = "UPDATE education SET course='$course',specialization='$specialization', board='$board', university='$university',yop='$yop'";

	

	$sql .= " WHERE id_user='$_SESSION[id_user]'";

	if($conn->query($sql) === TRUE) {
		$_SESSION['name'] = $firstname.' '.$lastname;
		
		header("Location: viewprofile.php");
		exit();
	} else {
		echo "Error ". $sql . "<br>" . $conn->error;
	}
	//Close database connection. Not compulsory but good practice.
	$conn->close();

} else {
	//redirect them back to dashboard page if they didn't click update button
	header("Location: edit-profile.php");
	exit();
}