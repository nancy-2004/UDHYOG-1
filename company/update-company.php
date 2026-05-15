<?php

//To Handle Session Variables on This Page
session_start();

if (empty($_SESSION['id_company'])) {
	header("Location: ../index.php");
	exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");

//if user Actually clicked update profile button
if (isset($_POST)) {

	//Escape Special Characters
	$name = mysqli_real_escape_string($conn, $_POST['name']);
	$designation = mysqli_real_escape_string($conn, $_POST['designation']);

	$website = trim($_POST['website']);

	if (!empty($website)) {

		// http / https illa na add pannum
		if (!preg_match("~^(?:f|ht)tps?://~i", $website)) {
			$website = "https://" . $website;
		}

		// Validate proper URL format
		if (!filter_var($website, FILTER_VALIDATE_URL)) {
			die("Invalid website URL format");
		}

		// Finally escape for DB
		$website = mysqli_real_escape_string($conn, $website);
	}

	$aboutme = mysqli_real_escape_string($conn, $_POST['aboutme']);
	$gst = mysqli_real_escape_string($conn, $_POST['gst']);
	$industry = mysqli_real_escape_string($conn, $_POST['industry']);
	$contactno = mysqli_real_escape_string($conn, $_POST['contactno']);
	$landline = mysqli_real_escape_string($conn, $_POST['landline']);
	$country = mysqli_real_escape_string($conn, $_POST['country']);
	$city = mysqli_real_escape_string($conn, $_POST['city']);
	$state = mysqli_real_escape_string($conn, $_POST['state']);
	$address = mysqli_real_escape_string($conn, $_POST['address']);

	$uploadOk = true;

	if (is_uploaded_file($_FILES['image']['tmp_name'])) {

		$folder_dir = "../uploads/logo/";

		$base = basename($_FILES['image']['name']);

		$imageFileType = pathinfo($base, PATHINFO_EXTENSION);

		$file = uniqid() . "." . $imageFileType;

		$filename = $folder_dir . $file;

		if (file_exists($_FILES['image']['tmp_name'])) {

			if ($imageFileType == "jpg" || $imageFileType == "png") {

				if ($_FILES['image']['size'] < 500000) { // File size is less than 5MB

					//If all above condition are met then copy file from server temp location to uploads folder.
					move_uploaded_file($_FILES["image"]["tmp_name"], $filename);
				} else {
					$_SESSION['uploadError'] = "Wrong Size. Max Size Allowed : 5MB";
					header("Location: edit-company.php");
					exit();
				}
			} else {
				$_SESSION['uploadError'] = "Wrong Format. Only jpg & png Allowed";
				header("Location: edit-company.php");
				exit();
			}
		}
	} else {
		$uploadOk = false;
	}



	//Update User Details Query
	$sql = "UPDATE company SET name='$name', designation='$designation', website='$website', aboutme='$aboutme', gst='$gst', industry='$industry', contactno='$contactno',  landline='$landline',  country='$country',city='$city', state='$state', address='$address' ";

	if ($uploadOk == true) {
		$sql = $sql . ", logo='$file'";
	}

	$sql = $sql . " WHERE id_company='$_SESSION[id_company]'";

	if ($conn->query($sql) === TRUE) {
		$_SESSION['name'] = $companyname;
		//If data Updated successfully then redirect to dashboard
		header("Location: index.php");
		exit();
	} else {
		echo "Error " . $sql . "<br>" . $conn->error;
	}
	//Close database connection. Not compulsory but good practice.
	$conn->close();
} else {
	//redirect them back to dashboard page if they didn't click update button
	header("Location: edit-company.php");
	exit();
}
