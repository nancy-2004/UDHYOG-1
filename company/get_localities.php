<?php

include "../db.php";

$location=$_POST['location'];

$city_sql="SELECT id FROM job_cities WHERE city_name='$location'";
$city_result=$conn->query($city_sql);

if($city_result->num_rows>0){

$city_row=$city_result->fetch_assoc();
$city_id=$city_row['id'];

$loc_sql="SELECT locality_name FROM job_cities_localities WHERE city_id='$city_id'";
$loc_result=$conn->query($loc_sql);

while($row=$loc_result->fetch_assoc()){

echo "<option value='".$row['locality_name']."'>".$row['locality_name']."</option>";

}

}
else{

echo "<option value=''>Type your locality</option>";

}

?>