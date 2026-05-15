<?php

session_start();

if(empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}
require_once("../db.php");

$sql = "SELECT * FROM tbl_demo5 WHERE id_user='$_SESSION[id_user]'";
$result = $conn->query($sql);						
$image=mysqli_fetch_array($result);	
$xx=10;					

$sql_user = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
$resultUser = $conn->query($sql_user);					
$UserInfo=mysqli_fetch_array($resultUser);
$xx=$xx+5;

$sql_personal = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
$resultpersonal = $conn->query($sql_personal);					
$Userpersonal=mysqli_fetch_array($resultpersonal);
$xx=$xx+25;
		
			
$sql_exp="Select *	From experience WHERE id_user='$_SESSION[id_user]' ORDER BY (start_mon) desc ";
$resultExp=$conn->query($sql_exp);
 if($resultExp->num_rows>0)
				  { 
			  $xx=$xx+20;
while($Exp=$resultExp->fetch_assoc())
		{
				$ExpResult[]=$Exp;
		}
 }
 
  
 $sql_edu="Select * From education WHERE id_user='$_SESSION[id_user]'  ORDER BY (yop) desc";
$resultEdu=$conn->query($sql_edu);
 if($resultEdu->num_rows>0)
				  { 
			  $xx=$xx+20;
while($Edu=$resultEdu->fetch_assoc())
		{
				$EduResult[]=$Edu;
		}
 }
 
 
 
 
 $sql_lan="Select *	From lang WHERE id_user='$_SESSION[id_user]'";
$resultLan=$conn->query($sql_lan);
 if($resultLan->num_rows>0)
				  { 
			  $xx=$xx+10;
while($Lan=$resultLan->fetch_assoc())
		{
				$LanResult[]=$Lan;
		}
 }
 
 
 $sql_pro="Select *	From projects WHERE id_user='$_SESSION[id_user]'";
$resultPro=$conn->query($sql_pro);
 if($resultPro->num_rows>0)
				  { 
			  $xx=$xx+10;
while($Pro=$resultPro->fetch_assoc())
		{
				$ProResult[]=$Pro;
		}
 }
 


$sql_skill = "SELECT * FROM itskill WHERE id_user='$_SESSION[id_user]'";
$resultSkill = $conn->query($sql_skill);

if ($resultSkill->num_rows > 0) {
    $xx += 10;
}


 	
						if(isset($_POST["submit"]))
						{
						
							$position=$_POST["position"];
							$currentcompany=$_POST["currentcompany"];
							$start_mon=$_POST["start_mon"];
							$start_year=$_POST["start_year"];
							$res_mon=$_POST["res_mon"];
							$res_year=$_POST["res_year"];
							$res1_date=$_POST["res1_date"];
							$skill=$_POST["skill"];
							$cur_location=$_POST["cur_location"];
						   $sql="update experience set position='{$position}',currentcompany='{$currentcompany}',start_mon='{$start_mon}',start_year='{$start_year}', res_mon='{$res_mon}',res_year='{$res_year}',res1_date='{$res1_date}',skill='{$skill}',
							cur_location='{$cur_location}'  where id_user='$_SESSION[id_user]' AND  id_exp='{$_GET["id"]}' ";
							if($conn->query($sql))
							{
								header('Location: viewprofile.php?#experience');
							}
							else
							{
								echo "<div class='alert alert-danger'>Save Failed</div>";
							}
						}
						
					?>						
					

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>udhyog</title>
    <!-- Favicon-->
    <link rel="icon" href="favicon.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- Sweet Alert Css -->
    <link href="plugins/sweetalert/sweetalert.css" rel="stylesheet" />

    <!-- Custom Css -->
    <link href="css/style.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="css/themes/all-themes.css" rel="stylesheet" />

    <!-- Modern UI Enhancements -->
    <link href="../css/modern-ui-enhancements.css" rel="stylesheet">
    <link href="../css/loading-screen.css" rel="stylesheet">
</head>
<style>
.theme-purple .bars {
    color: #00c0ef;
}
.navbar .navbar-toggle {
    color:#00c0ef ;
}
.theme-purple .sidebar .menu .list li.active
{
    background: #3a4248;
 }
 
 .theme-purple .sidebar .menu .list li.active > :first-child span 
 {
    color: #fff ; 
 }

 .theme-purple .sidebar .menu .list li.active > :first-child i
 {
 color:#00c0ef;
 }
.theme-purple .nav > li > a {
  color: #555; }
.theme-purple .navbar {
    background-color: #ffffff;
}
.navbar-brand
{
	padding:0px!important;
}
.sidebar .menu .list a:hover {
	 text-decoration:none!important;
	 background:#9E9E9E;
 }
 .dropdown-menu ul.menu li 
{
	list-style-type:none;
}
.dropdown-menu .header {
	    min-width: 195px!important;
}
.dropdown-menu ul.menu li a
 {
	padding: 10px;
    color: #b1a9a9;
    transition: 0.3s;
    display: block;
    font-size: 13px;
    text-transform: none;
	
}
.dropdown-menu ul.menu li a:hover
 { 
	color: black;
	background:#b1a9a9;
}
@media (max-width: 767px) {
	.navbar .dropdown-menu {
    margin-left: -4px!important; }
}
</style>
<body class="theme-purple">
    <div class="overlay"></div>
    
   <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a class="navbar-brand" href="index.php"><img src="images/udhyog_logo.png"></a>
				<a href="javascript:void(0);" class="bars"></a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button"><b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">TRANING<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b></a>
                            <ul class="dropdown-menu">
                                <ul class="menu">
                                    <li><a href="http://trainer.udhyog.com/" >Interview Skill Up</a></li>
                                    <li><a href="http://trainer.udhyog.com/" >Industrial Awareness </a></li>
                                    <li><a href="http://trainer.udhyog.com/" >Presentation Skill Up</a></li>
    							    <li><a href="http://trainer.udhyog.com/" >Technical Skill Up</a></li>
    						    	<li><a href="http://trainer.udhyog.com/" >Soft Skill Up</a></li>
                                 </ul>
                            </ul>
                        </li>
						<li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button"><b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">JOBSEEKER<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b></a>
                            <ul class="dropdown-menu">
                                <ul class="menu">
                                    <li><a href="https://www.udhyog.com/Resume/index.php" >Resume Writing</a></li>
                                    <li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
                                    <li><a href="../job_certificationcourse.php" >Certification Courses</a></li>
                                 </ul>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button"><b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">BLOG<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b></a>
                            <ul class="dropdown-menu">
                                <ul class="menu">
                                    <li><a href="../blog_interview.php" >Interview Tips</a></li>
									<li><a href="../blog_hrarticles.php" >HR Articles</a></li>
									<li><a href="../contactus.php" >Govt. Notification</a></li>
									<li><a href="../contactus.php" >Registration Form</a></li>
									<li><a href="../contactus.php" >Testimonials</a></li>
                                 </ul>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button"><b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">VAS<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b></a>
                            <ul class="dropdown-menu">
                                <ul class="menu">
                                    <li><a href="../brand.php" >Branding / Advertisement</a></li>
                                    <li><a href="../contactus.php" >Campus Interview</a></li>
                                    <li><a href="../contactus.php" >Internship</a></li>
                                    <li><a href="../contactus.php" >Educational Trust</a></li>
                                    <li><a href="../contactus.php" >CSR Activities</a></li>
                                 </ul>
                            </ul>
                        </li>
			
			             <?php
						
						$sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
						$result = $conn->query($sql);
						if($result->num_rows > 0) {
						while($row = $result->fetch_assoc()) {
					?>
			        <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                           <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">Hi, <?php $a = $Userpersonal['firstname'];echo $foo = ucfirst($a); ?><i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b>
                            <?php } }?>
                        </a>
                         <ul class="dropdown-menu">                           
                            <li class="body">
                                <ul class="menu">
                                    <li><a href="resume_service.php">Order</a></li>
									<li><a href="index.php">My application</a></li>
									<li><a href="viewprofile.php" >View profile</a></li>
									<li><a href="jobs.php">Jobs</a></li>
									<li><a href="settings.php">Settings</a></li>
									<li><a href="../logout.php">Logout</a></li>
                                </ul>
                            </li>
                            
                        </ul>
                    </li>
                    <!---<li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons">notifications</i>
                            <span class="label-count">7</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">NOTIFICATIONS</li>
                            <li class="body">
                                <ul class="menu">
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-light-green">
                                                <i class="material-icons">person_add</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Job Recommendations</h4> 5
                                                
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-cyan">
                                                <i class="material-icons">add_shopping_cart</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Application Status</h4> 01
                                                
                                                    
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-red">
                                                <i class="material-icons">delete_forever</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Pending Actions</h4> 73
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>--->
                </ul>
            </div>
        </div>
    </nav>
    <!-- #Top Bar -->
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <?php

                    $sql = "SELECT * FROM tbl_demo5 
                    WHERE id_user='$_SESSION[id_user]' 
                    ORDER BY id DESC 
                    LIMIT 1";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                    ?>
				
                <div class="image">
                    <img src="<?php echo $row['image_url']; ?>" width="85" height="85" alt="User" />
					<?php
					}
						
						?>
				</div>
				<?php
						
						$sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
						$result = $conn->query($sql);
						if($result->num_rows > 0) {
						while($row = $result->fetch_assoc()) {
					?>
				
                <div class="info-container">
                    <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $row['firstname']; ?></div>
                    <div class="email">	<?php  $a = $row['email']; echo $foo = strtolower($a);?></div>
                    <div class="designation"><?php echo $row['designation']; ?></div>
                    
                </div>
				
            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <div class="menu">
                <ul class="list">
                    <div class="progress">					
                         <div class="progress-bar progress-bar-info progress-bar-striped active" role="progressbar" aria-valuenow="20" aria-valuemin="0"
                              aria-valuemax="100" style="width:<?php echo $xx; ?>%">
                             <span class="sr-only"><?php echo $xx; ?>% Complete (success)</span> <?php echo $xx; ?>%
                         </div>
                     </div>
                    <li>
                        <a href="index.php">
                            <i class="material-icons">home</i>
                            <span>My Application</span>
                        </a>
                    </li>
                    <li>
                        <a href="resume_service.php">
                            <i class="material-icons">ballot</i>
                            <span>Udhyog Service</span>
                        </a>
                    </li>
					 <li >
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">account_box</i>
                            <span>Resume</span>
                        </a>
                        <ul class="ml-menu">
                            <li><a href="../uploads/resume/<?php echo $row['resume']; ?>"  download="MyUploadedResume"><i class="material-icons">book</i><span>My Resume</span>    <i class="material-icons  col-blue">file_download</i>
							
							</a>						
										<?php
										}
									}
								?>
							</li>
                       
						 <li>
								<a href="download_resume.php" >
									<i class="material-icons ">book</i>
									<span >Udhyog resume</span>
								</a>
								<ul class="ml-menu">
									<li>
									   <a href="../uploads/resume/ "><?php echo $row['resume']; ?></a>
									</li>
								</ul>
										
							</li>
                        </ul>
					</li>                    
					
                    <li class="active">
                        <a href="viewprofile.php">
                            <i class="material-icons">account_box</i>
                            <span>View Profile</span>
                        </a>
                    </li>
                    <!--<li >
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">account_box</i>
                            <span>Edit Profile</span>
                        </a>
                        <ul class="ml-menu">
                            <li>
                                <a href="personaldetails.php">Personal Details</a>
                            </li>
							
                            <li>
                                <a href="experience.php">Work Experience</a>
                            </li>
                            <li>
                                <a href="update_edu.php">Education Details</a>
                            </li>
                            <li>
                                <a href="add-lang.php">language Known</a>
                            </li>
                            <li>
                                <a href="projects.php">Projects</a>
                            </li>
                        </ul>
                    </li>-->
                    <li>
                        <a href="jobs.php">
                            <i class="material-icons">forum</i>
                            <span>Jobs</span>
                        </a>
                    </li>
                   
                    <li>
                        <a href="settings.php">
                            <i class="material-icons">settings</i>
                            <span>Settings</span>
                        </a>
                    </li>
                  
                    <li>
                        <a href="../logout.php">
                            <i class="material-icons col-red">logout</i>
                            <span>Logout</span>
                        </a>
                    </li>
                    
                </ul>
            </div>
            <!-- #Menu -->
            <!-- Footer -->
            
            <!-- #Footer -->
        </aside>
       
       
    </section>


    <section class="content">
        <div class="container-fluid">
            <div class="row clearfix">
				<form  method="post" action="" autocomplete="off">
					<?php
					//Sql to get logged in user details.
					$sql = "SELECT * FROM experience WHERE id_exp='{$_GET["id"]}'";
					$result = $conn->query($sql);
					
					//If user exists then show his details.
					if($result->num_rows > 0) {
					while($row = $result->fetch_assoc()) {
					?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="body">
                            
                            <div class="row clearfix">
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="form-line">
											<label>Current Position</label>
											<input type="text" class="form-control"  name="position" placeholder="Enter Current Position" value="<?php echo $row['position']; ?>">
                                            
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-6">
                                    <div class="form-group">
                                        <div class="form-line">
											<label>Current Company</label>
                                            <input type="text" class="form-control" name="currentcompany" placeholder="Current Company Name" value="<?php echo $row['currentcompany']; ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <div class="form-line">
											<select class="form-control" name="start_mon">
        											  <option value="<?php echo $row['start_mon'];?>"><?php echo $row['start_mon'];?></option>
        											  <option value="Jan" <?php echo ( $row['start_mon'] == 'Jan') ? 'selected' : '' ;?> >Jan</option>
        											  <option value="Feb" <?php echo ( $row['start_mon'] == 'Feb') ? 'selected' : '' ;?> >Feb</option>
        											  <option value="Mar" <?php echo ( $row['start_mon'] == 'Mar') ? 'selected' : '' ;?>>Mar</option>
													  <option value="Apr" <?php echo ( $row['start_mon'] == 'Apr') ? 'selected' : '' ;?> >Apr</option>
        											  <option value="June" <?php echo ( $row['start_mon'] == 'June') ? 'selected' : '' ;?> >June</option>
        											  <option value="July" <?php echo ( $row['start_mon'] == 'July') ? 'selected' : '' ;?> >July</option>
													  <option value="Aug" <?php echo ( $row['start_mon'] == 'Aug') ? 'selected' : '' ;?> >Aug</option>
        											  <option value="Sep" <?php echo ( $row['start_mon'] == 'Sep') ? 'selected' : '' ;?> >Sep</option>
        											  <option value="Oct" <?php echo ( $row['start_mon'] == 'Oct') ? 'selected' : '' ;?> >Oct</option>
													  <option value="Nov" <?php echo ( $row['start_mon'] == 'Nov') ? 'selected' : '' ;?> >Nov</option>
        											  <option value="Dec" <?php echo ( $row['start_mon'] == 'Dec') ? 'selected' : '' ;?> >Dec</option>
        											  
        										</select>
											
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-3">
                                    <div class="form-group">
                                        <div class="form-line">											
                                            <select class="form-control" name="start_year">
        											  <option value="<?php echo $row['start_year'];?>"><?php echo $row['start_year'];?></option>
        											  <?php 								 
											 		 for($i=1960;$i<=date('Y');$i++)
													   {
														 echo '<option value='.$i.'>'.$i.'</option>';
								
														}
														?>        											  
        										</select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-3 news">
                                    <div class="form-group">
                                        <div class="form-line">
											<select class="form-control show-tick" name="res_mon"> 
													<option value="<?php echo $row['res_mon'];?>"><?php echo $row['res_mon'];?></option>
        											  <option value="Jan" <?php echo ( $row['res_mon'] == 'Jan') ? 'selected' : '' ;?> >Jan</option>
        											  <option value="Feb" <?php echo ( $row['res_mon'] == 'Feb') ? 'selected' : '' ;?> >Feb</option>
        											  <option value="Mar" <?php echo ( $row['res_mon'] == 'Mar') ? 'selected' : '' ;?>>Mar</option>
													  <option value="Apr" <?php echo ( $row['res_mon'] == 'Apr') ? 'selected' : '' ;?> >Apr</option>
        											  <option value="June" <?php echo ( $row['res_mon'] == 'June') ? 'selected' : '' ;?> >June</option>
        											  <option value="July" <?php echo ( $row['res_mon'] == 'July') ? 'selected' : '' ;?> >July</option>
													  <option value="Aug" <?php echo ( $row['res_mon'] == 'Aug') ? 'selected' : '' ;?> >Aug</option>
        											  <option value="Sep" <?php echo ( $row['res_mon'] == 'Sep') ? 'selected' : '' ;?> >Sep</option>
        											  <option value="Oct" <?php echo ( $row['res_mon'] == 'Oct') ? 'selected' : '' ;?> >Oct</option>
													  <option value="Nov" <?php echo ( $row['res_mon'] == 'Nov') ? 'selected' : '' ;?> >Nov</option>
        											  <option value="Dec" <?php echo ( $row['res_mon'] == 'Dec') ? 'selected' : '' ;?> >Dec</option>
        											  
        										</select>
											
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-3 news">
                                    <div class="form-group">
                                        <div class="form-line">											
                                            <select class="form-control show-tick" name="res_year">
        											  <option value="<?php echo $row['res_year'];?>"><?php echo $row['res_year'];?></option>
        											  <?php 								 
											 		 for($i=1960;$i<=date('Y');$i++)
													   {
														 echo '<option value='.$i.'>'.$i.'</option>';
								
														}
														?>        											  
        										</select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-6 news">
                                    <div class="form-group">
                                        <div class="form-line">											
                                            <input type="text" class="form-control" name="res1_date" placeholder="Enter Your Skill" value="<?php echo $row['res1_date']; ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="form-line">
											<label>Skills</label>
                                            <input class="form-control" type="text"  name="skill" value="<?php echo $row['skill']; ?>" placeholder="Enter Your Skills">
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-6">
                                    <div class="form-group">
                                        <label>Location</label>
    										<select class="form-control" name="cur_location" >
                    									<?php
        													$sql="SELECT * FROM national_loc";
        													$result=$conn->query($sql);
        													if($result->num_rows > 0) {
        														while($row1 = $result->fetch_assoc()) {
        														    $sel = ($row1['location'] == $row['cur_location']) ? 'selected' : '';
        														echo "<option value='".$row1['location']."' data-id='".$row1['nati_id']."' $sel>".$row1['location']."</option>";
        														}
        													}
    												    ?>
    										</select> 
                                    </div>
                                </div>

								<div class="col-md-12">
                                    <div class="form-group">
										<div class="pull-right">
										<button class="btn btn-lg btn-danger waves-effect" onclick="javascript:history.back();return false;"  type="cancel">CANCEL</button>
                                        <button class="btn btn-lg btn-primary waves-effect" name="submit" type="submit">UPDATE</button>
                                    </div>
                                    </div>
                                </div>
								  
                            </div>
							
                    </div>
                </div>
				
            </div>
							<?php
							}
						  }
						?> 
			 </form>
        </div>
        </div>
		
    </section>
	
	

    <!-- Jquery Core Js -->
    <script src="plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core Js -->
    <script src="plugins/bootstrap/js/bootstrap.js"></script>

   
    <!-- Slimscroll Plugin Js -->
    <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="plugins/node-waves/waves.js"></script>

    <!-- Custom Js -->
    <script src="js/admin.js"></script>

    <!-- Demo Js -->
    <script src="js/demo.js"></script>
	<script>
	$(document).ready(function(){																	
	    $('.show-tick').each(function() {
                if ($(this).val()=='')
                  $(this).parents(".news").hide();
                 
            });	
            $(function() {
					  $('input[type="text"]').each(function() {
						  var value = $(this).val();
						  if(value < 1) {    
							 $(this).parents(".news").hide();		 
						  }
					  });        
				 });	
			});
	</script>

	<!-- Modern UI Interactions -->
	<script src="../js/modern-ui-interactions.js"></script>
</body>

</html>
