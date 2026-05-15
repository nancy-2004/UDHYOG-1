<?php

session_start();

if(empty($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit();
}

require_once("../db.php");

if(isset($_GET)) {

	$sql = "DELETE FROM contactus WHERE id_contact='$_GET[id]'";
	if($conn->query($sql)) {		
		header("Location: contactus.php");
		exit();
	} else {
		echo "Error";
	}
}