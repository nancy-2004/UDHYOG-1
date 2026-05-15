<?php

//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_company'])) {
  header("Location: ../index.php");
  exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");

//if user Actually clicked update profile button
if(isset($_POST)) {
	
	//Escape Special Characters	
	$jobtitle = mysqli_real_escape_string($conn, $_POST['jobtitle']);
	$description = mysqli_real_escape_string($conn, $_POST['description']);
	$maximumsalary = mysqli_real_escape_string($conn, $_POST['maximumsalary']);
	$exp = mysqli_real_escape_string($conn, $_POST['exp']);
	$qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
	$skills = mysqli_real_escape_string($conn, $_POST['skills']);
	$jobtype = mysqli_real_escape_string($conn, $_POST['jobtype']);
	$industrytype = mysqli_real_escape_string($conn, $_POST['industrytype']);
	$joblocation = mysqli_real_escape_string($conn, $_POST['joblocation']);
	$hire = mysqli_real_escape_string($conn, $_POST['hire']);
	$languagesknown = mysqli_real_escape_string($conn, $_POST['languagesknown']);
	
	//Update User Details Query
	//Update User Details Query
	$sql = "UPDATE job_post SET jobtitle='$jobtitle', exp='$exp',description='$description',
	maximumsalary='$maximumsalary',qualification='$qualification',skills='$skills',jobtype='$jobtype',industrytype='$industrytype',
	joblocation='$joblocation',hire='$hire',languagesknown='$languagesknown' where id_jobpost='$_SESSION[id_company]'";

	if($conn->query($sql) === TRUE) {
		echo $_SESSION['name'] = $companyname;
		//If data Updated successfully then redirect to dashboard
		header("Location: index.php");
		exit();
	} else {
		echo "Error ". $sql . "<br>" . $conn->error;
	}
	//Close database connection. Not compulsory but good practice.
	$conn->close();

} else {
	//redirect them back to dashboard page if they didn't click update button
	header("Location: edit-job-post.php");
	exit();
}
?>