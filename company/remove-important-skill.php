<?php
include '../db.php'; // path correct ah check pannunga

$jobpost_id = $_POST['jobpost_id'];
$skill = $_POST['skill'];

$conn->query("DELETE FROM job_important_skills 
              WHERE jobpost_id='$jobpost_id' 
              AND important_skills='$skill'");

echo "Removed";
?>