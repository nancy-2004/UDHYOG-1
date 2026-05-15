<?php
 session_start();


if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");
$sql="delete from experience where id_exp=".$_GET["id"];
$conn->query($sql);
header("location:viewprofile.php?#experience");
?>