<?php
require_once("../db.php");

$request = trim($_POST["query"]);

// Predefined HR Designations (Fixed Order)
$hr_designations = [
    "HR Trainee",
    "HR Executive",
    "HR Recruiter",
    "Senior HR Executive",
    "Senior HR Recruiter",
    "HR Field Sourcing Officer (Blue Collar)"
];

$data = [];

// If user types HR
if (strtolower($request) == "hr" || stripos($request, "hr") === 0) {

    foreach ($hr_designations as $designation) {
        if (stripos($designation, $request) !== false) {
            $data[] = $designation;
        }
    }

} else {

    // Normal DB Search for other roles
    $request = mysqli_real_escape_string($conn, $request);

    $query = "
    SELECT DISTINCT TRIM(jobtitle) AS jobtitle
    FROM job_post
    WHERE jobtitle LIKE '%".$request."%'
    ORDER BY jobtitle ASC
    ";

    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)) {
        $data[] = $row["jobtitle"];
    }
}

echo json_encode($data);
?>
