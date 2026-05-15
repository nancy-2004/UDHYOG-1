<?php
require_once("../db.php");

$request = mysqli_real_escape_string($conn, $_POST["query"]);

$query = "
SELECT title 
FROM job_title_master
WHERE status = 1
AND title LIKE '%".$request."%'
ORDER BY title ASC
LIMIT 10
";

$result = mysqli_query($conn, $query);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row["title"];
}

echo json_encode($data);
?>
