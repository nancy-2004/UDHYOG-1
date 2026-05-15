	<?php 
			//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");
			
						if(isset($_POST["submit"]))
						{
							
							
							$position=$_POST["position"];
							$currentcompany=$_POST["currentcompany"];
							$start_date=$_POST["start_date"];
							$res_date=$_POST["res_date"];
							$skill=$_POST["skill"];
							$cur_location=$_POST["cur_location"];
						   $sql="update experience set position='{$position}',currentcompany='{$currentcompany}',start_date='{$start_date}',res_date='{$res_date}',skill='{$skill}',
							cur_location='{$cur_location}' where id_exp='{$_GET["id"]}' ";
							if($conn->query($sql))
							{
								header("Location: viewprofile.php");
				            
							}
							else
							{
								echo "<div class='alert alert-danger'>Save Failed</div>";
							}
						}
						
					