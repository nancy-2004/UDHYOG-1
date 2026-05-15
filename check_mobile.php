<?php
require_once("db.php");

if (isset($_POST['contactno'])) {

    $contactno = mysqli_real_escape_string($conn, $_POST['contactno']);

    $sql = "SELECT id_company FROM company WHERE contactno = '$contactno'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo json_encode(['exists' => true]);
    } else {
        echo json_encode(['exists' => false]);
    }
}
?>