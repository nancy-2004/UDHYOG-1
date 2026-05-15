<?php

session_start();

if(empty($_SESSION['id_admin'])) {
	header("Location: index.php");
	exit();
}

require_once("../db.php");

if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
	header("Location: applications.php");
	exit();
}

$id_user = (int) $_GET['id'];

$deleteApplications = $conn->prepare("DELETE FROM apply_job_post WHERE id_user=?");
$deleteApplications->bind_param("i", $id_user);
$deleteApplications->execute();
$deleteApplications->close();

$deleteUser = $conn->prepare("DELETE FROM users WHERE id_user=?");
$deleteUser->bind_param("i", $id_user);

if($deleteUser->execute()) {
	$deleteUser->close();
	header("Location: applications.php");
	exit();
}

$deleteUser->close();
echo "Error";
