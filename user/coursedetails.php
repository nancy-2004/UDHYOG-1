<?php 
require_once("../db.php");

if(isset($_POST["id"])) {

    $id = intval($_POST["id"]);

    echo '<option value="-"> --Please select-- </option>';

    $sql = "SELECT * FROM courseregistration WHERE courid = $id";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<option value="'.$row['courseid'].'">'.$row['coursename'].'</option>';
        }
    }
}
?>
