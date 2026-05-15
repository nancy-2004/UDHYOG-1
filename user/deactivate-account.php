<?php


session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");

if(isset($_POST)) {
	
	$reason = mysqli_real_escape_string($conn, $_POST['reason']);
	$other_reason = mysqli_real_escape_string($conn, $_POST['other_reason']);
	
	echo $sql = "UPDATE users SET reason='$reason',other_reason='$other_reason', active='2' WHERE id_user='$_SESSION[id_user]'";

	if($conn->query($sql) == TRUE) {
		header("Location: ../logout.php");
		exit();
	} else {
		echo $conn->error;
	}
} else {
	header("Location: settings.php");
	exit();
}