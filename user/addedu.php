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

	$course = mysqli_real_escape_string($conn, $_POST['course']);
	$researchfield = mysqli_real_escape_string($conn, $_POST['researchfield']);
	$university = mysqli_real_escape_string($conn, $_POST['university']);
	$others = mysqli_real_escape_string($conn, $_POST['others']);
	$yop = mysqli_real_escape_string($conn, $_POST['yop']);
	$coursetype = mysqli_real_escape_string($conn, $_POST['coursetype']);
	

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
$sql = "INSERT INTO phd(id_user, course, researchfield, university,others, yop,coursetype) 
	 VALUES 
	 ('$_SESSION[id_user]','$course', '$researchfield', '$university','$others', '$yop','$coursetype')";
		
	if($conn->query($sql)===TRUE)
	{
		header("Location:index.php");
	}
		
	 
		 }
