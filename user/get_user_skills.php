<?php
include "../db.php";
session_start();

if(!isset($_SESSION['id_user'])){
    echo json_encode(["error" => "Session not set"]);
    exit;
}

$user_id = $_SESSION['id_user'];

$userQuery = mysqli_query($conn, "SELECT designation FROM users WHERE id_user = '$user_id'");

if(!$userQuery){
    echo json_encode(["error" => mysqli_error($conn)]);
    exit;
}

$userData = mysqli_fetch_assoc($userQuery);

if(!$userData){
    echo json_encode(["error" => "User not found"]);
    exit;
}

$designation = $userData['designation'];

if(empty($designation)){
    echo json_encode(["error" => "Designation empty"]);
    exit;
}

$jobQuery = mysqli_query($conn, "SELECT jobid FROM job_title_master WHERE title = '$designation'");

if(!$jobQuery){
    echo json_encode(["error" => mysqli_error($conn)]);
    exit;
}

$jobData = mysqli_fetch_assoc($jobQuery);

if(!$jobData){
    echo json_encode(["error" => "No job title match"]);
    exit;
}

$jobid = $jobData['jobid'];

$skillQuery = mysqli_query($conn, "SELECT skills FROM job_skillset WHERE jobid = '$jobid'");

if(!$skillQuery){
    echo json_encode(["error" => mysqli_error($conn)]);
    exit;
}

$skills = [];

while($row = mysqli_fetch_assoc($skillQuery)){
    $skills[] = $row['skills'];
}

echo json_encode($skills);
exit;
?>