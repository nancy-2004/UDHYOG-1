<?php

session_start();
require_once("db.php");

$sql = "SELECT * FROM spec WHERE qu_id='$_POST[id]'";
	$result = $conn->query($sql);	
	if($result->num_rows > 0) {		
		while($row = $result->fetch_assoc()) {
			echo '<option value="'.$row["bo_name"].'" data-id="'.$row["qu_id"].'">'.$row["bo_name"].'</option>';
			}	
		} 	
 	$conn->close();
