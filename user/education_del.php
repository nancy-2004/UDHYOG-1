<?php
 session_start();


if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");
$sql="delete from education where id_edu=".$_GET["id"];
$conn->query($sql);
header("location:viewprofile.php?#education");
?>