<?php
require_once("../db.php");

$limit = 5;

$sql = "SELECT COUNT(id_user) AS total FROM users";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo ceil($row['total'] / $limit);
?>