<?php

//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");

//if user Actually clicked Add Post Button
if(isset($_POST)) {
    
	// New way using prepared statements. This is safe from SQL INJECTION. Should consider to update to this method when many people are using this method.


//$stmt = $conn->prepare("INSERT INTO job_post(id_company, jobtitle, description, minimumsalary, maximumsalary, experience, qualification,skills) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?)");

//$stmt->bind_param($_SESSION['id_company'], $jobtitle, $description, $minimumsalary, $maximumsalary, $experience, $qualification, $skills);

	$quali = mysqli_real_escape_string($conn, $_POST['quali']);
	$course = mysqli_real_escape_string($conn, $_POST['course']);
	$university = mysqli_real_escape_string($conn, $_POST['university']);
	$univ_name = mysqli_real_escape_string($conn, $_POST['univ_name']);
	$cname = mysqli_real_escape_string($conn, $_POST['cname']);
	$board = mysqli_real_escape_string($conn, $_POST['board']);
	$researchfield = mysqli_real_escape_string($conn, $_POST['researchfield']);
	$yop = mysqli_real_escape_string($conn, $_POST['yop']);
	$coursetype = mysqli_real_escape_string($conn, $_POST['coursetype']);
	$course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
	$ins_name = mysqli_real_escape_string($conn, $_POST['ins_name']);
	if(!empty($_POST['specialization_dropdown'])) {
    $specialization = $_POST['specialization_dropdown'];
} else {
    $specialization = $_POST['specialization_input'];
}


	//if($stmt->execute()) {
		//If data Inserted successfully then redirect to dashboard
		//$_SESSION['jobPostSuccess'] = true;
		//header("Location: index.php");
		//exit();
	//} else {
		//If data failed to insert then show that error. Note: This condition should not come unless we as a developer make mistake or someone tries to hack their way in and mess up :D
		//echo "Error ";
	//}

	//$stmt->close();

	//THIS IS NOT SAFE FROM SQL INJECTION BUT OK TO USE WITH SMALL TO MEDIUM SIZE AUDIENCE

	//Insert Job Post Query 
echo $sql = "INSERT INTO education(id_user, quali, course, specialization, university, researchfield, univ_name, cname, board, coursetype, yop, course_name, ins_name) 
	 VALUES 
	 ('$_SESSION[id_user]', '$quali', '$course', '$specialization', '$university', '$researchfield', '$univ_name', '$cname', '$board', '$coursetype', '$yop', '$course_name', '$ins_name')";
		
	if($conn->query($sql)===TRUE)
	{
		header("Location:viewprofile.php?#education");
	}
		
	 
		 }
