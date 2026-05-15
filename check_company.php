<?php
require_once("db.php");
$name = trim($_POST['companyname'] ?? '');
if ($name === '') { echo json_encode(['exists' => false]); exit; }
$stmt = $conn->prepare("SELECT id_company FROM company WHERE LOWER(companyname) = LOWER(?)");
$stmt->bind_param("s", $name);
$stmt->execute();
$stmt->store_result();
echo json_encode(['exists' => $stmt->num_rows > 0]);