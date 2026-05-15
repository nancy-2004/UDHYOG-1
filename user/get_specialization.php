<?php
require_once("../db.php");

if(isset($_POST['courseid'])) {

    $courseid = intval($_POST['courseid']);

    $sql = "SELECT specialization_name FROM specialization WHERE courseid = $courseid";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        echo '<option value="">-- Select Specialization --</option>';
        while($row = $result->fetch_assoc()){
            echo '<option value="'.$row['specialization_name'].'">'.$row['specialization_name'].'</option>';
        }
    } else {
        echo "";
    }
}
?>
