<?php
include '../db.php';

if(isset($_POST['query'])){

    $designation = $_POST['query'];

    // 1️⃣ Get jobid from job_title table
    $jobQuery = "SELECT jobid 
                 FROM job_title_master 
                 WHERE title LIKE '%".$designation."%' 
                 LIMIT 1";

    $jobResult = $conn->query($jobQuery);


    if($jobResult->num_rows > 0){

        $jobRow = $jobResult->fetch_assoc();
        $jobid = $jobRow['jobid'];

        // 2️⃣ Get mapped skills from job_skillset
        $skillQuery = "SELECT skills 
                       FROM job_skillset 
                       WHERE jobid = '".$jobid."'";

        $skillResult = $conn->query($skillQuery);

        $data = array();

      while($row = $skillResult->fetch_assoc()){

    $skillsArray = explode(",", $row['skills']);

    foreach($skillsArray as $skill){
        $data[] = trim($skill);
    }
}

echo json_encode($data);

    } else {
        echo json_encode([]);
    }
}
?>