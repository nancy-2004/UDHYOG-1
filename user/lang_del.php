<?php
 session_start();


if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");
$sql="delete from lang where id_lang=".$_GET["id"];
$conn->query($sql);
header("location:viewprofile.php?#language");
?>