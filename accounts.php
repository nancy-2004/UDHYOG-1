<?php

session_start();
require_once("db.php");

	echo $sql = "SELECT * FROM role_accounts WHERE fun_id='$_POST[id]'";
	$result = $conn->query($sql);	
	if($result->num_rows > 0) {		
		while($row = $result->fetch_assoc()) {
			echo '<option value="'.$row["accountlist"].'" data-id="'.$row["id_acc"].'">'.$row["accountlist"].'</option>';
			}	
		} 	
 	$conn->close();
