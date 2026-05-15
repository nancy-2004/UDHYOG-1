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
	$firstname = mysqli_real_escape_string($conn, $_POST['fname']);
	$address = mysqli_real_escape_string($conn, $_POST['address']);
	$contactno = mysqli_real_escape_string($conn, $_POST['contactno']);
	$designation = mysqli_real_escape_string($conn, $_POST['designation']);
	$materialstatus = mysqli_real_escape_string($conn, $_POST['materialstatus']);
	$f_name = mysqli_real_escape_string($conn, $_POST['f_name']);
	$m_name = mysqli_real_escape_string($conn, $_POST['m_name']);
	
	$fun_area= mysqli_real_escape_string($conn, $_POST['fun_area']);
    $role= mysqli_real_escape_string($conn, $_POST['role']);
    $industry= mysqli_real_escape_string($conn, $_POST['industry']);
    $loc= mysqli_real_escape_string($conn, $_POST['loc']);
    $gender=mysqli_real_escape_string($conn, $_POST['gender']);
	$dob=mysqli_real_escape_string($conn, $_POST['dob']);
	

	$uploadOk = true;

	if(is_uploaded_file ( $_FILES['resume']['tmp_name'] )) {

		$folder_dir = "../uploads/resume/";

		$base = basename($_FILES['resume']['name']); 

		$resumeFileType = pathinfo($base, PATHINFO_EXTENSION); 

		$file = uniqid() . "." . $resumeFileType;   

		$filename = $folder_dir .$file;  

		if(file_exists($_FILES['resume']['tmp_name'])) { 
			
			if($resumeFileType == "doc" || $resumeFileType == "docx" || $resumeFileType == "pdf")  
				{

				if($_FILES['resume']['size'] < 500000) { // File size is less than 5MB

					move_uploaded_file($_FILES["resume"]["tmp_name"], $filename);

				} else {
					$_SESSION['uploadError'] = "Wrong Size. Max Size Allowed : 5MB";
					header("Location: edit-profile.php");
					exit();
				}
			} else {
				$_SESSION['uploadError'] = "Wrong Format. Only PDF Allowed";
				header("Location: edit-profile.php");
				exit();
			}
		}
	} else {
		$uploadOk = false;
	}

	//Update User Details Query
	 
  $sql = "UPDATE users SET firstname='$firstname', gender='$gender', designation='$designation', address='$address',contactno='$contactno', f_name='$f_name', m_name='$m_name',  materialstatus='$materialstatus', fun_area='$fun_area', role='$role', industry='$industry', loc='$loc', dob='$dob'";

	if($uploadOk == true) {
			$sql = $sql . ", resume='$file'";
	}

	$sql .= " WHERE id_user='$_SESSION[id_user]'";

	if($conn->query($sql) === TRUE) {
		$_SESSION['name'] = $firstname.' '.$lastname;
		//If data Updated successfully then redirect to dashboard
		header("Location: viewprofile.php?#personaldetails");
		exit();
	} else {
		echo "Error ". $sql . "<br>" . $conn->error;
	}
	//Close database connection. Not compulsory but good practice.
	$conn->close();

} else {
	//redirect them back to dashboard page if they didn't click update button
	header("Location: edit-profile.php?#personaldetails");
	exit();
}