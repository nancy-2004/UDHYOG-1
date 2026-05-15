<?php
 session_start();


if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");
$sql="delete from projects where id_projects=".$_GET["id"];
$conn->query($sql);
header("location:viewprofile.php?#projects");
?>