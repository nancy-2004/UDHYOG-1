<?php
include '../db.php'; // path correct ah check pannunga

$jobpost_id = $_POST['jobpost_id'];
$skill = $_POST['skill'];

// Limit check
$countQuery = $conn->query("SELECT COUNT(*) as total 
                            FROM job_important_skills 
                            WHERE jobpost_id='$jobpost_id'");

$count = $countQuery->fetch_assoc()['total'];

if ($count >= 5) {
    echo "Limit Reached";
    exit;
}

// Already exists check
$check = $conn->query("SELECT * FROM job_important_skills 
                       WHERE jobpost_id='$jobpost_id' 
                       AND important_skills='$skill'");

if ($check->num_rows == 0) {

    $conn->query("INSERT INTO job_important_skills 
                  (jobpost_id, important_skills) 
                  VALUES ('$jobpost_id','$skill')");

    echo "Saved";
} else {
    echo "Already Exists";
}
?>