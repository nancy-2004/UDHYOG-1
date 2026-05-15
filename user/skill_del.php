<?php
session_start();
require_once("../db.php");

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "DELETE FROM itskill 
            WHERE id='$id' 
            AND id_user='$_SESSION[id_user]'";

    if ($conn->query($sql) === TRUE) {
        header("Location: viewprofile.php");
        exit();
    }
}
?>
