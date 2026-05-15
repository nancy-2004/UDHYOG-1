<?php
session_start();

if (empty($_SESSION['id_company'])) {
    echo 'unauthorized';
    exit();
}

require_once("../db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status     = intval($_POST['status']);
    $id_user    = intval($_POST['id_user']);
    $id_jobpost = intval($_POST['id_jobpost']);

    $stmt = $conn->prepare("UPDATE apply_job_post SET status = ? WHERE id_user = ? AND id_jobpost = ?");
    $stmt->bind_param("iii", $status, $id_user, $id_jobpost);

    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'error';
    }
    $stmt->close();
}
$conn->close();
?>
```
