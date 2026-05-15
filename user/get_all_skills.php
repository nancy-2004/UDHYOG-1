<?php
require_once("../db.php");

$skills = [];

// Fetch from existing user skills


// Fetch from job_skillset and expand each row into individual skills
$sql2 = "SELECT skills FROM job_skillset";
$result2 = $conn->query($sql2);
if ($result2 && $result2->num_rows > 0) {
    while ($row = $result2->fetch_assoc()) {
        $splitSkills = explode(",", $row['skills']);
        foreach ($splitSkills as $skill) {
            $skill = trim($skill);
            if (!empty($skill)) {
                $skills[] = $skill;
            }
        }
    }
}

// Remove duplicates and return as a flat JSON array
$skills = array_values(array_unique($skills));
sort($skills);

echo json_encode($skills);
?>