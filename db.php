<?php

// Your Mysql Config
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "udyogh";

// $servername = "localhost";
// $username = "u815853083_udhyog";
// $password = "8op~@$/l&gv#@Ou0DoC=";
// $dbname = "udhyog_update";

//UAT Server

// $servername = "localhost";
// $username = "u815853083_udhyog";
// $password = "8op~@$/l&gv#@Ou0DoC=";
// $dbname = "u815853083_udhyog";

//Live Server

// $servername = "localhost";
// $username = "udhyogusername";
// $password = "udhyogpassword";
// $dbname = "udhyog_db";


//Create New Database Connection
$conn = new mysqli($servername, $username, $password, $dbname);

//Check Connection
if($conn->connect_error) {
	die("Connection Failed: ". $conn->connect_error);
}

date_default_timezone_set("Asia/Kolkata");

