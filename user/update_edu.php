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
 
						if(isset($_POST["submit"]))
						{
							$course=$_POST["course"];
							$university=$_POST["university"];
							$board=$_POST["board"];
							$yop=$_POST["yop"];
							$coursetype=$_POST["coursetype"];
						$id_edu = $_GET['id'];
$sql="UPDATE education SET course='$course', university='$university', board='$board', yop='$yop', coursetype='$coursetype'
      WHERE id_edu='$id_edu' AND id_user='$_SESSION[id_user]'";
if($conn->query($sql))
{
    header('Location: viewprofile.php#education');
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
    <!-- Page Loader -->
    <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>
    
    <!-- Top Bar -->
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
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">TRAINING<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b>
                        </a>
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
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">JOBSEEKER<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu"> 
                            <ul class="menu">
                                <li><a href="https://www.udhyog.com/Resume/index.php" >Resume Writing</a></li>
                                <li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
                                <li><a href="../job_certificationcourse.php" >Certification Courses</a></li>
                            </ul>
                        </ul>
                    </li>
            	    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">BLOG<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">                            
                            <li class="body">
                                <ul class="menu">
                                    <li><a href="../blog_interview.php" >Interview Tips</a></li>
									<li><a href="../blog_hrarticles.php" >HR Articles</a></li>
									<li><a href="../contactus.php" >Govt. Notification</a></li>
									<li><a href="../contactus.php" >Registration Form</a></li>
									<li><a href="../contactus.php" >Testimonials</a></li>
                                </ul>
                            </li>
                            
                        </ul>
                    </li>
            		<li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">VAS<i style="font-size:14px;"class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                            <li class="body">
                                <ul class="menu">
                                    <li><a href="../brand.php" >Branding / Advertisement</a></li>
                                    <li><a href="../contactus.php" >Campus Interview</a></li>
                                    <li><a href="../contactus.php" >Internship</a></li>
                                    <li><a href="../contactus.php" >Educational Trust</a></li>
                                    <li><a href="../contactus.php" >CSR Activities</a></li>
                                </ul>
                            </li>
                                                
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
				
                <div class="image">
				<?php

                    $sql = "SELECT * FROM tbl_demo5 
                    WHERE id_user='$_SESSION[id_user]' 
                    ORDER BY id DESC 
                    LIMIT 1";

                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                    ?>
				<a href="picture.php"><img src="<?php echo $row['image_url']; ?>" width="85" height="85" alt="User" /></a>
                    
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
                    <div class="email"><?php echo $row['email']; ?></div>
                    <div class="designation"><?php echo $row['designation']; ?></div>
                    
                </div>
            </div>
           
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
                        <a href="">
                            <i class="material-icons">ballot</i>
                            <span>My Udhyog Service</span>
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
									<i class="material-icons">book</i>
									<span>Udhyog Resume</span>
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
        </aside>
    </section>


    <section class="content">
        <div class="container-fluid">
            <div class="row clearfix">
				<form  method="post" action='<?php echo $_SERVER["REQUEST_URI"];?>'autocomplete="off">
					<?php
					//Sql to get logged in user details.
					$sql = "SELECT * FROM education WHERE id_edu='{$_GET["id"]}'";
					$result = $conn->query($sql);
					
					//If user exists then show his details.
					if($result->num_rows > 0) {
					while($row = $result->fetch_assoc()) {
					?>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card" style="padding: 20px;">
                        <div class="body">
                            
                            <div class="row clearfix">
                                <div class="col-md-6 news">
                                    <div class="form-group">
                                        <div class="form-line">
<label>Course</label>
<select class="form-control show-tick" name="course">
    <option value="-">Select Qualification</option>
    <option value="8th/10th/12th pass" <?php echo ($row['course'] == '8th/10th/12th pass') ? 'selected' : ''; ?>>8th/10th/12th pass</option>


    <optgroup label="B.A Specialization">
        <option value="B.A - Arts&amp;Humanities" <?php echo ($row['course'] == 'B.A - Arts&Humanities') ? 'selected' : ''; ?>>B.A - Arts&amp;Humanities</option>
        <option value="B.A - Communication" <?php echo ($row['course'] == 'B.A - Communication') ? 'selected' : ''; ?>>B.A - Communication</option>
        <option value="B.A - Economics" <?php echo ($row['course'] == 'B.A - Economics') ? 'selected' : ''; ?>>B.A - Economics</option>
        <option value="B.A - English" <?php echo ($row['course'] == 'B.A - English') ? 'selected' : ''; ?>>B.A - English</option>
        <option value="B.A - Film" <?php echo ($row['course'] == 'B.A - Film') ? 'selected' : ''; ?>>B.A - Film</option>
        <option value="B.A - Fine Arts" <?php echo ($row['course'] == 'B.A - Fine Arts') ? 'selected' : ''; ?>>B.A - Fine Arts</option>
        <option value="B.A - Hindi" <?php echo ($row['course'] == 'B.A - Hindi') ? 'selected' : ''; ?>>B.A - Hindi</option>
        <option value="B.A - History" <?php echo ($row['course'] == 'B.A - History') ? 'selected' : ''; ?>>B.A - History</option>
        <option value="B.A - Hotel Management" <?php echo ($row['course'] == 'B.A - Hotel Management') ? 'selected' : ''; ?>>B.A - Hotel Management</option>
        <option value="B.A - Journalism" <?php echo ($row['course'] == 'B.A - Journalism') ? 'selected' : ''; ?>>B.A - Journalism</option>
        <option value="B.A - Pass Course" <?php echo ($row['course'] == 'B.A - Pass Course') ? 'selected' : ''; ?>>B.A - Pass Course</option>
        <option value="B.A - Political Science" <?php echo ($row['course'] == 'B.A - Political Science') ? 'selected' : ''; ?>>B.A - Political Science</option>
        <option value="B.A - PR/Advertising" <?php echo ($row['course'] == 'B.A - PR/Advertising') ? 'selected' : ''; ?>>B.A - PR/Advertising</option>
        <option value="B.A - Psychology" <?php echo ($row['course'] == 'B.A - Psychology') ? 'selected' : ''; ?>>B.A - Psychology</option>
        <option value="B.A - Sanskrit" <?php echo ($row['course'] == 'B.A - Sanskrit') ? 'selected' : ''; ?>>B.A - Sanskrit</option>
        <option value="B.A - Sociology" <?php echo ($row['course'] == 'B.A - Sociology') ? 'selected' : ''; ?>>B.A - Sociology</option>
        <option value="B.A - Statistics" <?php echo ($row['course'] == 'B.A - Statistics') ? 'selected' : ''; ?>>B.A - Statistics</option>
        <option value="B.A - Vocational Course" <?php echo ($row['course'] == 'B.A - Vocational Course') ? 'selected' : ''; ?>>B.A - Vocational Course</option>
        <option value="B.A - Other Specialization" <?php echo ($row['course'] == 'B.A - Other Specialization') ? 'selected' : ''; ?>>B.A - Other Specialization</option>
        <option value="B.Arch - Architecture" <?php echo ($row['course'] == 'B.Arch - Architecture') ? 'selected' : ''; ?>>B.Arch - Architecture</option>
        <option value="B.B.A/B.M.S -Management" <?php echo ($row['course'] == 'B.B.A/B.M.S -Management') ? 'selected' : ''; ?>>B.B.A/B.M.S -Management</option>
    </optgroup>

    <optgroup label="B.Com - Specialization">
        <option value="B.Com -Commerce" <?php echo ($row['course'] == 'B.Com -Commerce') ? 'selected' : ''; ?>>B.Com -Commerce</option>
    </optgroup>

    <optgroup label="B.Des - Specialization">
        <option value="B.Des - Any Specialization" <?php echo ($row['course'] == 'B.Des - Any Specialization') ? 'selected' : ''; ?>>B.Des - Any Specialization</option>
        <option value="B.Des - Animation Film Design" <?php echo ($row['course'] == 'B.Des - Animation Film Design') ? 'selected' : ''; ?>>B.Des - Animation Film Design</option>
        <option value="B.Des - Ceramic &amp; Glass Design" <?php echo ($row['course'] == 'B.Des - Ceramic & Glass Design') ? 'selected' : ''; ?>>B.Des - Ceramic &amp; Glass Design</option>
        <option value="B.Des - Exhibition Design" <?php echo ($row['course'] == 'B.Des - Exhibition Design') ? 'selected' : ''; ?>>B.Des - Exhibition Design</option>
        <option value="B.Des - Film and Video Communication" <?php echo ($row['course'] == 'B.Des - Film and Video Communication') ? 'selected' : ''; ?>>B.Des - Film and Video Communication</option>
        <option value="B.Des - Furniture Design" <?php echo ($row['course'] == 'B.Des - Furniture Design') ? 'selected' : ''; ?>>B.Des - Furniture Design</option>
        <option value="B.Des - Graphic Design" <?php echo ($row['course'] == 'B.Des - Graphic Design') ? 'selected' : ''; ?>>B.Des - Graphic Design</option>
        <option value="B.Des - Product Design" <?php echo ($row['course'] == 'B.Des - Product Design') ? 'selected' : ''; ?>>B.Des - Product Design</option>
        <option value="B.Des - Textile Design" <?php echo ($row['course'] == 'B.Des - Textile Design') ? 'selected' : ''; ?>>B.Des - Textile Design</option>
        <option value="B.Des - Other" <?php echo ($row['course'] == 'B.Des - Other') ? 'selected' : ''; ?>>B.Des - Other</option>
    </optgroup>

    <optgroup label="B.Ed - Specialization">
        <option value="B.Ed - Education" <?php echo ($row['course'] == 'B.Ed - Education') ? 'selected' : ''; ?>>B.Ed - Education</option>
    </optgroup>

    <optgroup label="B.El.Ed - Specialization">
        <option value="B.El.Ed - Any Specialization" <?php echo ($row['course'] == 'B.El.Ed - Any Specialization') ? 'selected' : ''; ?>>B.El.Ed - Any Specialization</option>
        <option value="B.El.Ed - Elementary Education" <?php echo ($row['course'] == 'B.El.Ed - Elementary Education') ? 'selected' : ''; ?>>B.El.Ed - Elementary Education</option>
        <option value="B.El.Ed - Other" <?php echo ($row['course'] == 'B.El.Ed - Other') ? 'selected' : ''; ?>>B.El.Ed - Other</option>
    </optgroup>

    <optgroup label="B.P.Ed - Specialization">
        <option value="B.P.Ed - Any Specialization" <?php echo ($row['course'] == 'B.P.Ed - Any Specialization') ? 'selected' : ''; ?>>B.P.Ed - Any Specialization</option>
        <option value="B.P.Ed - Physical Education" <?php echo ($row['course'] == 'B.P.Ed - Physical Education') ? 'selected' : ''; ?>>B.P.Ed - Physical Education</option>
        <option value="B.P.Ed - Other" <?php echo ($row['course'] == 'B.P.Ed - Other') ? 'selected' : ''; ?>>B.P.Ed - Other</option>
    </optgroup>

    <optgroup label="B.Pharma - Specialization">
        <option value="B.Pharma - Pharmacy" <?php echo ($row['course'] == 'B.Pharma - Pharmacy') ? 'selected' : ''; ?>>B.Pharma - Pharmacy</option>
    </optgroup>

    <optgroup label="B.Sc - Specialization">
        <option value="B.Sc - Any Specialization" <?php echo ($row['course'] == 'B.Sc - Any Specialization') ? 'selected' : ''; ?>>B.Sc - Any Specialization</option>
        <option value="B.Sc - Agriculture" <?php echo ($row['course'] == 'B.Sc - Agriculture') ? 'selected' : ''; ?>>B.Sc - Agriculture</option>
        <option value="B.Sc - Anthropology" <?php echo ($row['course'] == 'B.Sc - Anthropology') ? 'selected' : ''; ?>>B.Sc - Anthropology</option>
        <option value="B.Sc - Bio-Chemistry" <?php echo ($row['course'] == 'B.Sc - Bio-Chemistry') ? 'selected' : ''; ?>>B.Sc - Bio-Chemistry</option>
        <option value="B.Sc - Biology" <?php echo ($row['course'] == 'B.Sc - Biology') ? 'selected' : ''; ?>>B.Sc - Biology</option>
        <option value="B.Sc - Botany" <?php echo ($row['course'] == 'B.Sc - Botany') ? 'selected' : ''; ?>>B.Sc - Botany</option>
        <option value="B.Sc - Chemistry" <?php echo ($row['course'] == 'B.Sc - Chemistry') ? 'selected' : ''; ?>>B.Sc - Chemistry</option>
        <option value="B.Sc - Computers" <?php echo ($row['course'] == 'B.Sc - Computers') ? 'selected' : ''; ?>>B.Sc - Computers</option>
        <option value="B.Sc - Dairy Technology" <?php echo ($row['course'] == 'B.Sc - Dairy Technology') ? 'selected' : ''; ?>>B.Sc - Dairy Technology</option>
        <option value="B.Sc - Electronics" <?php echo ($row['course'] == 'B.Sc - Electronics') ? 'selected' : ''; ?>>B.Sc - Electronics</option>
        <option value="B.Sc - Environmental science" <?php echo ($row['course'] == 'B.Sc - Environmental science') ? 'selected' : ''; ?>>B.Sc - Environmental science</option>
        <option value="B.Sc - Food Technology" <?php echo ($row['course'] == 'B.Sc - Food Technology') ? 'selected' : ''; ?>>B.Sc - Food Technology</option>
        <option value="B.Sc - Geology" <?php echo ($row['course'] == 'B.Sc - Geology') ? 'selected' : ''; ?>>B.Sc - Geology</option>
        <option value="B.Sc - Home science" <?php echo ($row['course'] == 'B.Sc - Home science') ? 'selected' : ''; ?>>B.Sc - Home science</option>
        <option value="B.Sc - Hospitality and Hotel Management" <?php echo ($row['course'] == 'B.Sc - Hospitality and Hotel Management') ? 'selected' : ''; ?>>B.Sc - Hospitality and Hotel Management</option>
        <option value="B.Sc - Maths" <?php echo ($row['course'] == 'B.Sc - Maths') ? 'selected' : ''; ?>>B.Sc - Maths</option>
        <option value="B.Sc - Microbiology" <?php echo ($row['course'] == 'B.Sc - Microbiology') ? 'selected' : ''; ?>>B.Sc - Microbiology</option>
        <option value="B.Sc - Nursing" <?php echo ($row['course'] == 'B.Sc - Nursing') ? 'selected' : ''; ?>>B.Sc - Nursing</option>
        <option value="B.Sc - Optometry" <?php echo ($row['course'] == 'B.Sc - Optometry') ? 'selected' : ''; ?>>B.Sc - Optometry</option>
        <option value="B.Sc - Physics" <?php echo ($row['course'] == 'B.Sc - Physics') ? 'selected' : ''; ?>>B.Sc - Physics</option>
        <option value="B.Sc - Statistics" <?php echo ($row['course'] == 'B.Sc - Statistics') ? 'selected' : ''; ?>>B.Sc - Statistics</option>
        <option value="B.Sc - Zoology" <?php echo ($row['course'] == 'B.Sc - Zoology') ? 'selected' : ''; ?>>B.Sc - Zoology</option>
        <option value="B.Sc - General" <?php echo ($row['course'] == 'B.Sc - General') ? 'selected' : ''; ?>>B.Sc - General</option>
        <option value="B.Sc - Other Specialization" <?php echo ($row['course'] == 'B.Sc - Other Specialization') ? 'selected' : ''; ?>>B.Sc - Other Specialization</option>
    </optgroup>

    <optgroup label="B.Tech/B.E - Specialization">
        <option value="B.Tech/B.E - Any Specialization" <?php echo ($row['course'] == 'B.Tech/B.E - Any Specialization') ? 'selected' : ''; ?>>B.Tech/B.E - Any Specialization</option>
        <option value="B.Tech/B.E - Aerospace Engineering" <?php echo ($row['course'] == 'B.Tech/B.E - Aerospace Engineering') ? 'selected' : ''; ?>>B.Tech/B.E - Aerospace Engineering</option>
        <option value="B.Tech/B.E - Aeronautical" <?php echo ($row['course'] == 'B.Tech/B.E - Aeronautical') ? 'selected' : ''; ?>>B.Tech/B.E - Aeronautical</option>
        <option value="B.Tech/B.E - Agricultural Engineering" <?php echo ($row['course'] == 'B.Tech/B.E - Agricultural Engineering') ? 'selected' : ''; ?>>B.Tech/B.E - Agricultural Engineering</option>
        <option value="B.Tech/B.E - Artificial Intelligence" <?php echo ($row['course'] == 'B.Tech/B.E - Artificial Intelligence') ? 'selected' : ''; ?>>B.Tech/B.E - Artificial Intelligence</option>
        <option value="B.Tech/B.E - Artificial Intelligence And Data Science" <?php echo ($row['course'] == 'B.Tech/B.E - Artificial Intelligence And Data Science') ? 'selected' : ''; ?>>B.Tech/B.E - Artificial Intelligence And Data Science</option>
        <option value="B.Tech/B.E - Artificial Intelligence And Machine Learning" <?php echo ($row['course'] == 'B.Tech/B.E - Artificial Intelligence And Machine Learning') ? 'selected' : ''; ?>>B.Tech/B.E - Artificial Intelligence And Machine Learning</option>
        <option value="B.Tech/B.E - Bio-Chemistry/Bio-Technology" <?php echo ($row['course'] == 'B.Tech/B.E - Bio-Chemistry/Bio-Technology') ? 'selected' : ''; ?>>B.Tech/B.E - Bio-Chemistry/Bio-Technology</option>
        <option value="B.Tech/B.E - Biomedical Engineering" <?php echo ($row['course'] == 'B.Tech/B.E - Biomedical Engineering') ? 'selected' : ''; ?>>B.Tech/B.E - Biomedical Engineering</option>
        <option value="B.Tech/B.E - Chemical" <?php echo ($row['course'] == 'B.Tech/B.E - Chemical') ? 'selected' : ''; ?>>B.Tech/B.E - Chemical</option>
        <option value="B.Tech/B.E - Civil" <?php echo ($row['course'] == 'B.Tech/B.E - Civil') ? 'selected' : ''; ?>>B.Tech/B.E - Civil</option>
        <option value="B.Tech/B.E - Computer Science and Engineering (CSE)" <?php echo ($row['course'] == 'B.Tech/B.E - Computer Science and Engineering (CSE)') ? 'selected' : ''; ?>>B.Tech/B.E - Computer Science and Engineering (CSE)</option>
        <option value="B.Tech/B.E - Cyber Security" <?php echo ($row['course'] == 'B.Tech/B.E - Cyber Security') ? 'selected' : ''; ?>>B.Tech/B.E - Cyber Security</option>
        <option value="B.Tech/B.E - Data Science" <?php echo ($row['course'] == 'B.Tech/B.E - Data Science') ? 'selected' : ''; ?>>B.Tech/B.E - Data Science</option>
        <option value="B.Tech/B.E - Electrical" <?php echo ($row['course'] == 'B.Tech/B.E - Electrical') ? 'selected' : ''; ?>>B.Tech/B.E - Electrical</option>
        <option value="B.Tech/B.E - Electrical and Electronics Engineering (EEE)" <?php echo ($row['course'] == 'B.Tech/B.E - Electrical and Electronics Engineering (EEE)') ? 'selected' : ''; ?>>B.Tech/B.E - Electrical and Electronics Engineering (EEE)</option>
        <option value="B.Tech/B.E - Electronics and Communication Engineering (ECE)" <?php echo ($row['course'] == 'B.Tech/B.E - Electronics and Communication Engineering (ECE)') ? 'selected' : ''; ?>>B.Tech/B.E - Electronics and Communication Engineering (ECE)</option>
        <option value="B.Tech/B.E - Information Technology" <?php echo ($row['course'] == 'B.Tech/B.E - Information Technology') ? 'selected' : ''; ?>>B.Tech/B.E - Information Technology</option>
        <option value="B.Tech/B.E - Mechanical Engineering" <?php echo ($row['course'] == 'B.Tech/B.E - Mechanical Engineering') ? 'selected' : ''; ?>>B.Tech/B.E - Mechanical Engineering</option>
        <option value="B.Tech/B.E - Mechatronics" <?php echo ($row['course'] == 'B.Tech/B.E - Mechatronics') ? 'selected' : ''; ?>>B.Tech/B.E - Mechatronics</option>
        <option value="B.Tech/B.E - Metallurgical Engineering" <?php echo ($row['course'] == 'B.Tech/B.E - Metallurgical Engineering') ? 'selected' : ''; ?>>B.Tech/B.E - Metallurgical Engineering</option>
        <option value="B.Tech/B.E - Robotics and Automation Engineering" <?php echo ($row['course'] == 'B.Tech/B.E - Robotics and Automation Engineering') ? 'selected' : ''; ?>>B.Tech/B.E - Robotics and Automation Engineering</option>
        <option value="B.Tech/B.E - Other Specialization" <?php echo ($row['course'] == 'B.Tech/B.E - Other Specialization') ? 'selected' : ''; ?>>B.Tech/B.E - Other Specialization</option>
    </optgroup>

    <optgroup label="BCA - Specialization">
        <option value="BCA - Computers" <?php echo ($row['course'] == 'BCA - Computers') ? 'selected' : ''; ?>>BCA - Computers</option>
    </optgroup>

    <optgroup label="BDS - Specialization">
        <option value="BDS - Dentistry" <?php echo ($row['course'] == 'BDS - Dentistry') ? 'selected' : ''; ?>>BDS - Dentistry</option>
    </optgroup>

    <optgroup label="BHM - Specialization">
        <option value="BHM- Hotel Management" <?php echo ($row['course'] == 'BHM- Hotel Management') ? 'selected' : ''; ?>>BHM- Hotel Management</option>
    </optgroup>

    <optgroup label="BHMS - Specialization">
        <option value="BHMS - Any Specialization" <?php echo ($row['course'] == 'BHMS - Any Specialization') ? 'selected' : ''; ?>>BHMS - Any Specialization</option>
        <option value="BHMS - Homeopathy" <?php echo ($row['course'] == 'BHMS - Homeopathy') ? 'selected' : ''; ?>>BHMS - Homeopathy</option>
        <option value="BHMS - Other" <?php echo ($row['course'] == 'BHMS - Other') ? 'selected' : ''; ?>>BHMS - Other</option>
    </optgroup>

    <optgroup label="BAMS - Specialization">
        <option value="BAMS - Any Specialization" <?php echo ($row['course'] == 'BAMS - Any Specialization') ? 'selected' : ''; ?>>BAMS - Any Specialization</option>
        <option value="BAMS - Ayurveda" <?php echo ($row['course'] == 'BAMS - Ayurveda') ? 'selected' : ''; ?>>BAMS - Ayurveda</option>
        <option value="BAMS - Other" <?php echo ($row['course'] == 'BAMS - Other') ? 'selected' : ''; ?>>BAMS - Other</option>
    </optgroup>

    <optgroup label="BVSC - Specialization">
        <option value="BVSC - Veterinary Science" <?php echo ($row['course'] == 'BVSC - Veterinary Science') ? 'selected' : ''; ?>>BVSC - Veterinary Science</option>
    </optgroup>

    <optgroup label="MBBS - Specialization">
        <option value="MBBS - Medicine" <?php echo ($row['course'] == 'MBBS - Medicine') ? 'selected' : ''; ?>>MBBS - Medicine</option>
    </optgroup>

    <optgroup label="LLB - Specialization">
        <option value="LLB - Law" <?php echo ($row['course'] == 'LLB - Law') ? 'selected' : ''; ?>>LLB - Law</option>
    </optgroup>

    <optgroup label="BFA - Specialization">
        <option value="BFA - Any Specialization" <?php echo ($row['course'] == 'BFA - Any Specialization') ? 'selected' : ''; ?>>BFA - Any Specialization</option>
        <option value="BFA - Art History" <?php echo ($row['course'] == 'BFA - Art History') ? 'selected' : ''; ?>>BFA - Art History</option>
        <option value="BFA - Painting" <?php echo ($row['course'] == 'BFA - Painting') ? 'selected' : ''; ?>>BFA - Painting</option>
        <option value="BFA - Printmaking" <?php echo ($row['course'] == 'BFA - Printmaking') ? 'selected' : ''; ?>>BFA - Printmaking</option>
        <option value="BFA - Sculpture" <?php echo ($row['course'] == 'BFA - Sculpture') ? 'selected' : ''; ?>>BFA - Sculpture</option>
        <option value="BFA - Visual Communication" <?php echo ($row['course'] == 'BFA - Visual Communication') ? 'selected' : ''; ?>>BFA - Visual Communication</option>
        <option value="BFA - Other" <?php echo ($row['course'] == 'BFA - Other') ? 'selected' : ''; ?>>BFA - Other</option>
    </optgroup>

    <optgroup label="Diploma - Specialization">
        <option value="Diploma - Any Specialization" <?php echo ($row['course'] == 'Diploma - Any Specialization') ? 'selected' : ''; ?>>Diploma - Any Specialization</option>
        <option value="Diploma - Architecture" <?php echo ($row['course'] == 'Diploma - Architecture') ? 'selected' : ''; ?>>Diploma - Architecture</option>
        <option value="Diploma - Chemical" <?php echo ($row['course'] == 'Diploma - Chemical') ? 'selected' : ''; ?>>Diploma - Chemical</option>
        <option value="Diploma - Civil" <?php echo ($row['course'] == 'Diploma - Civil') ? 'selected' : ''; ?>>Diploma - Civil</option>
        <option value="Diploma - Computers" <?php echo ($row['course'] == 'Diploma - Computers') ? 'selected' : ''; ?>>Diploma - Computers</option>
        <option value="Diploma - Electrical" <?php echo ($row['course'] == 'Diploma - Electrical') ? 'selected' : ''; ?>>Diploma - Electrical</option>
        <option value="Diploma - Electronics/Telecommunication" <?php echo ($row['course'] == 'Diploma - Electronics/Telecommunication') ? 'selected' : ''; ?>>Diploma - Electronics/Telecommunication</option>
        <option value="Diploma - Engineering" <?php echo ($row['course'] == 'Diploma - Engineering') ? 'selected' : ''; ?>>Diploma - Engineering</option>
        <option value="Diploma - Fashion Designing/Other Designing" <?php echo ($row['course'] == 'Diploma - Fashion Designing/Other Designing') ? 'selected' : ''; ?>>Diploma - Fashion Designing/Other Designing</option>
        <option value="Diploma - Hotel Management" <?php echo ($row['course'] == 'Diploma - Hotel Management') ? 'selected' : ''; ?>>Diploma - Hotel Management</option>
        <option value="Diploma - Management" <?php echo ($row['course'] == 'Diploma - Management') ? 'selected' : ''; ?>>Diploma - Management</option>
        <option value="Diploma - Mechanical" <?php echo ($row['course'] == 'Diploma - Mechanical') ? 'selected' : ''; ?>>Diploma - Mechanical</option>
        <option value="Diploma - Other Specialization" <?php echo ($row['course'] == 'Diploma - Other Specialization') ? 'selected' : ''; ?>>Diploma - Other Specialization</option>
    </optgroup>

    <optgroup label="Other Graduate Specialization">
        <option value="Other Graduate Specialization" <?php echo ($row['course'] == 'Other Graduate Specialization') ? 'selected' : ''; ?>>Other Graduate Specialization</option>
    </optgroup>

    <optgroup label="MBA/PGDM Specialization">
        <option value="MBA/PGDM - Any Specialization" <?php echo ($row['course'] == 'MBA/PGDM - Any Specialization') ? 'selected' : ''; ?>>MBA/PGDM - Any Specialization</option>
        <option value="MBA/PGDM - Finance" <?php echo ($row['course'] == 'MBA/PGDM - Finance') ? 'selected' : ''; ?>>MBA/PGDM - Finance</option>
        <option value="MBA/PGDM - HR/Industrial Relations" <?php echo ($row['course'] == 'MBA/PGDM - HR/Industrial Relations') ? 'selected' : ''; ?>>MBA/PGDM - HR/Industrial Relations</option>
        <option value="MBA/PGDM - Information Technology" <?php echo ($row['course'] == 'MBA/PGDM - Information Technology') ? 'selected' : ''; ?>>MBA/PGDM - Information Technology</option>
        <option value="MBA/PGDM - International Business" <?php echo ($row['course'] == 'MBA/PGDM - International Business') ? 'selected' : ''; ?>>MBA/PGDM - International Business</option>
        <option value="MBA/PGDM - Marketing" <?php echo ($row['course'] == 'MBA/PGDM - Marketing') ? 'selected' : ''; ?>>MBA/PGDM - Marketing</option>
        <option value="MBA/PGDM - Other Management" <?php echo ($row['course'] == 'MBA/PGDM - Other Management') ? 'selected' : ''; ?>>MBA/PGDM - Other Management</option>
    </optgroup>

    <optgroup label="MCA Specialization">
        <option value="MCA - Computers" <?php echo ($row['course'] == 'MCA - Computers') ? 'selected' : ''; ?>>MCA - Computers</option>
    </optgroup>

    <optgroup label="M.Tech Specialization">
        <option value="M.Tech - Any Specialization" <?php echo ($row['course'] == 'M.Tech - Any Specialization') ? 'selected' : ''; ?>>M.Tech - Any Specialization</option>
        <option value="M.Tech - Chemical" <?php echo ($row['course'] == 'M.Tech - Chemical') ? 'selected' : ''; ?>>M.Tech - Chemical</option>
        <option value="M.Tech - Civil" <?php echo ($row['course'] == 'M.Tech - Civil') ? 'selected' : ''; ?>>M.Tech - Civil</option>
        <option value="M.Tech - Computers" <?php echo ($row['course'] == 'M.Tech - Computers') ? 'selected' : ''; ?>>M.Tech - Computers</option>
        <option value="M.Tech - Electrical" <?php echo ($row['course'] == 'M.Tech - Electrical') ? 'selected' : ''; ?>>M.Tech - Electrical</option>
        <option value="M.Tech - Electronics/Telecommunication" <?php echo ($row['course'] == 'M.Tech - Electronics/Telecommunication') ? 'selected' : ''; ?>>M.Tech - Electronics/Telecommunication</option>
        <option value="M.Tech - Mechanical" <?php echo ($row['course'] == 'M.Tech - Mechanical') ? 'selected' : ''; ?>>M.Tech - Mechanical</option>
        <option value="M.Tech - Other Engineering" <?php echo ($row['course'] == 'M.Tech - Other Engineering') ? 'selected' : ''; ?>>M.Tech - Other Engineering</option>
    </optgroup>

    <optgroup label="M.Sc Specialization">
        <option value="M.Sc - Any Specialization" <?php echo ($row['course'] == 'M.Sc - Any Specialization') ? 'selected' : ''; ?>>M.Sc - Any Specialization</option>
        <option value="M.Sc - Agriculture" <?php echo ($row['course'] == 'M.Sc - Agriculture') ? 'selected' : ''; ?>>M.Sc - Agriculture</option>
        <option value="M.Sc - Bio-Chemistry" <?php echo ($row['course'] == 'M.Sc - Bio-Chemistry') ? 'selected' : ''; ?>>M.Sc - Bio-Chemistry</option>
        <option value="M.Sc - Biology" <?php echo ($row['course'] == 'M.Sc - Biology') ? 'selected' : ''; ?>>M.Sc - Biology</option>
        <option value="M.Sc - Biotechnology" <?php echo ($row['course'] == 'M.Sc - Biotechnology') ? 'selected' : ''; ?>>M.Sc - Biotechnology</option>
        <option value="M.Sc - Chemistry" <?php echo ($row['course'] == 'M.Sc - Chemistry') ? 'selected' : ''; ?>>M.Sc - Chemistry</option>
        <option value="M.Sc - Computers" <?php echo ($row['course'] == 'M.Sc - Computers') ? 'selected' : ''; ?>>M.Sc - Computers</option>
        <option value="M.Sc - Electronics" <?php echo ($row['course'] == 'M.Sc - Electronics') ? 'selected' : ''; ?>>M.Sc - Electronics</option>
        <option value="M.Sc - Environmental science" <?php echo ($row['course'] == 'M.Sc - Environmental science') ? 'selected' : ''; ?>>M.Sc - Environmental science</option>
        <option value="M.Sc - Maths" <?php echo ($row['course'] == 'M.Sc - Maths') ? 'selected' : ''; ?>>M.Sc - Maths</option>
        <option value="M.Sc - Microbiology" <?php echo ($row['course'] == 'M.Sc - Microbiology') ? 'selected' : ''; ?>>M.Sc - Microbiology</option>
        <option value="M.Sc - Nursing" <?php echo ($row['course'] == 'M.Sc - Nursing') ? 'selected' : ''; ?>>M.Sc - Nursing</option>
        <option value="M.Sc - Physics" <?php echo ($row['course'] == 'M.Sc - Physics') ? 'selected' : ''; ?>>M.Sc - Physics</option>
        <option value="M.Sc - Statistics" <?php echo ($row['course'] == 'M.Sc - Statistics') ? 'selected' : ''; ?>>M.Sc - Statistics</option>
        <option value="M.Sc - Zoology" <?php echo ($row['course'] == 'M.Sc - Zoology') ? 'selected' : ''; ?>>M.Sc - Zoology</option>
        <option value="M.Sc - Other" <?php echo ($row['course'] == 'M.Sc - Other') ? 'selected' : ''; ?>>M.Sc - Other</option>
    </optgroup>

    <optgroup label="M.A Specialization">
        <option value="M.A - Any Specialization" <?php echo ($row['course'] == 'M.A - Any Specialization') ? 'selected' : ''; ?>>M.A - Any Specialization</option>
        <option value="M.A - Economics" <?php echo ($row['course'] == 'M.A - Economics') ? 'selected' : ''; ?>>M.A - Economics</option>
        <option value="M.A - English" <?php echo ($row['course'] == 'M.A - English') ? 'selected' : ''; ?>>M.A - English</option>
        <option value="M.A - Hindi" <?php echo ($row['course'] == 'M.A - Hindi') ? 'selected' : ''; ?>>M.A - Hindi</option>
        <option value="M.A - History" <?php echo ($row['course'] == 'M.A - History') ? 'selected' : ''; ?>>M.A - History</option>
        <option value="M.A - Journalism" <?php echo ($row['course'] == 'M.A - Journalism') ? 'selected' : ''; ?>>M.A - Journalism</option>
        <option value="M.A - Political Science" <?php echo ($row['course'] == 'M.A - Political Science') ? 'selected' : ''; ?>>M.A - Political Science</option>
        <option value="M.A - Psychology" <?php echo ($row['course'] == 'M.A - Psychology') ? 'selected' : ''; ?>>M.A - Psychology</option>
        <option value="M.A - Sociology" <?php echo ($row['course'] == 'M.A - Sociology') ? 'selected' : ''; ?>>M.A - Sociology</option>
        <option value="M.A - Other" <?php echo ($row['course'] == 'M.A - Other') ? 'selected' : ''; ?>>M.A - Other</option>
    </optgroup>

    <optgroup label="M.Com Specialization">
        <option value="M.Com - Commerce" <?php echo ($row['course'] == 'M.Com - Commerce') ? 'selected' : ''; ?>>M.Com - Commerce</option>
    </optgroup>

    <optgroup label="M.Ed Specialization">
        <option value="M.Ed - Education" <?php echo ($row['course'] == 'M.Ed - Education') ? 'selected' : ''; ?>>M.Ed - Education</option>
    </optgroup>

    <optgroup label="M.Pharma Specialization">
        <option value="M.Pharma - Pharmacy" <?php echo ($row['course'] == 'M.Pharma - Pharmacy') ? 'selected' : ''; ?>>M.Pharma - Pharmacy</option>
    </optgroup>

    <optgroup label="MDS Specialization">
        <option value="MDS - Any Specialization" <?php echo ($row['course'] == 'MDS - Any Specialization') ? 'selected' : ''; ?>>MDS - Any Specialization</option>
        <option value="MDS - Dentistry" <?php echo ($row['course'] == 'MDS - Dentistry') ? 'selected' : ''; ?>>MDS - Dentistry</option>
        <option value="MDS - Other" <?php echo ($row['course'] == 'MDS - Other') ? 'selected' : ''; ?>>MDS - Other</option>
    </optgroup>

    <optgroup label="M.S/M.D Specialization">
        <option value="M.S/M.D - Any Specialization" <?php echo ($row['course'] == 'M.S/M.D - Any Specialization') ? 'selected' : ''; ?>>M.S/M.D - Any Specialization</option>
        <option value="M.S/M.D - Anaesthesiology" <?php echo ($row['course'] == 'M.S/M.D - Anaesthesiology') ? 'selected' : ''; ?>>M.S/M.D - Anaesthesiology</option>
        <option value="M.S/M.D - Dermatology" <?php echo ($row['course'] == 'M.S/M.D - Dermatology') ? 'selected' : ''; ?>>M.S/M.D - Dermatology</option>
        <option value="M.S/M.D - ENT" <?php echo ($row['course'] == 'M.S/M.D - ENT') ? 'selected' : ''; ?>>M.S/M.D - ENT</option>
        <option value="M.S/M.D - General Surgery" <?php echo ($row['course'] == 'M.S/M.D - General Surgery') ? 'selected' : ''; ?>>M.S/M.D - General Surgery</option>
        <option value="M.S/M.D - Gyneocology" <?php echo ($row['course'] == 'M.S/M.D - Gyneocology') ? 'selected' : ''; ?>>M.S/M.D - Gyneocology</option>
        <option value="M.S/M.D - Nephrology" <?php echo ($row['course'] == 'M.S/M.D - Nephrology') ? 'selected' : ''; ?>>M.S/M.D - Nephrology</option>
        <option value="M.S/M.D - Neurology" <?php echo ($row['course'] == 'M.S/M.D - Neurology') ? 'selected' : ''; ?>>M.S/M.D - Neurology</option>
        <option value="M.S/M.D - Oncology" <?php echo ($row['course'] == 'M.S/M.D - Oncology') ? 'selected' : ''; ?>>M.S/M.D - Oncology</option>
        <option value="M.S/M.D - Orthopaedic" <?php echo ($row['course'] == 'M.S/M.D - Orthopaedic') ? 'selected' : ''; ?>>M.S/M.D - Orthopaedic</option>
        <option value="M.S/M.D - Pathology" <?php echo ($row['course'] == 'M.S/M.D - Pathology') ? 'selected' : ''; ?>>M.S/M.D - Pathology</option>
        <option value="M.S/M.D - Pediatrics" <?php echo ($row['course'] == 'M.S/M.D - Pediatrics') ? 'selected' : ''; ?>>M.S/M.D - Pediatrics</option>
        <option value="M.S/M.D - Psychiatry" <?php echo ($row['course'] == 'M.S/M.D - Psychiatry') ? 'selected' : ''; ?>>M.S/M.D - Psychiatry</option>
        <option value="M.S/M.D - Radiology" <?php echo ($row['course'] == 'M.S/M.D - Radiology') ? 'selected' : ''; ?>>M.S/M.D - Radiology</option>
        <option value="M.S/M.D - Other" <?php echo ($row['course'] == 'M.S/M.D - Other') ? 'selected' : ''; ?>>M.S/M.D - Other</option>
    </optgroup>

    <optgroup label="M.Ch Specialization">
        <option value="M.Ch - Any Specialization" <?php echo ($row['course'] == 'M.Ch - Any Specialization') ? 'selected' : ''; ?>>M.Ch - Any Specialization</option>
        <option value="M.Ch - Neuro Surgery" <?php echo ($row['course'] == 'M.Ch - Neuro Surgery') ? 'selected' : ''; ?>>M.Ch - Neuro Surgery</option>
        <option value="M.Ch - Oncology" <?php echo ($row['course'] == 'M.Ch - Oncology') ? 'selected' : ''; ?>>M.Ch - Oncology</option>
        <option value="M.Ch - Pediatric Surgery" <?php echo ($row['course'] == 'M.Ch - Pediatric Surgery') ? 'selected' : ''; ?>>M.Ch - Pediatric Surgery</option>
        <option value="M.Ch - Urology" <?php echo ($row['course'] == 'M.Ch - Urology') ? 'selected' : ''; ?>>M.Ch - Urology</option>
        <option value="M.Ch - Other" <?php echo ($row['course'] == 'M.Ch - Other') ? 'selected' : ''; ?>>M.Ch - Other</option>
    </optgroup>

    <optgroup label="LLM Specialization">
        <option value="LLM - Law" <?php echo ($row['course'] == 'LLM - Law') ? 'selected' : ''; ?>>LLM - Law</option>
    </optgroup>

    <optgroup label="MFA Specialization">
        <option value="MFA - Any Specialization" <?php echo ($row['course'] == 'MFA - Any Specialization') ? 'selected' : ''; ?>>MFA - Any Specialization</option>
        <option value="MFA - Printmaking" <?php echo ($row['course'] == 'MFA - Printmaking') ? 'selected' : ''; ?>>MFA - Printmaking</option>
        <option value="MFA - Sculpture" <?php echo ($row['course'] == 'MFA - Sculpture') ? 'selected' : ''; ?>>MFA - Sculpture</option>
        <option value="MFA - Visual Communication" <?php echo ($row['course'] == 'MFA - Visual Communication') ? 'selected' : ''; ?>>MFA - Visual Communication</option>
        <option value="MFA - Other" <?php echo ($row['course'] == 'MFA - Other') ? 'selected' : ''; ?>>MFA - Other</option>
    </optgroup>

    <optgroup label="PG Diploma Specialization">
        <option value="PG Diploma - Any Specialization" <?php echo ($row['course'] == 'PG Diploma - Any Specialization') ? 'selected' : ''; ?>>PG Diploma - Any Specialization</option>
        <option value="PG Diploma - Computers" <?php echo ($row['course'] == 'PG Diploma - Computers') ? 'selected' : ''; ?>>PG Diploma - Computers</option>
        <option value="PG Diploma - Electrical" <?php echo ($row['course'] == 'PG Diploma - Electrical') ? 'selected' : ''; ?>>PG Diploma - Electrical</option>
        <option value="PG Diploma - Electronics" <?php echo ($row['course'] == 'PG Diploma - Electronics') ? 'selected' : ''; ?>>PG Diploma - Electronics</option>
        <option value="PG Diploma - Mechanical" <?php echo ($row['course'] == 'PG Diploma - Mechanical') ? 'selected' : ''; ?>>PG Diploma - Mechanical</option>
        <option value="PG Diploma - Other" <?php echo ($row['course'] == 'PG Diploma - Other') ? 'selected' : ''; ?>>PG Diploma - Other</option>
    </optgroup>

    <optgroup label="Any PG Course">
        <option value="Any PG Couse - Any Specialization" <?php echo ($row['course'] == 'Any PG Couse - Any Specialization') ? 'selected' : ''; ?>>Any PG Course - Any Specialization</option>
    </optgroup>

    <optgroup label="Post Graduation Not Required">
        <option value="Post Graduation - None" <?php echo ($row['course'] == 'Post Graduation - None') ? 'selected' : ''; ?>>Post Graduation - None</option>
    </optgroup>

    <optgroup label="CA Specialization">
        <option value="CA" <?php echo ($row['course'] == 'CA') ? 'selected' : ''; ?>>CA</option>
        <option value="CA - First Attempt" <?php echo ($row['course'] == 'CA - First Attempt') ? 'selected' : ''; ?>>CA - First Attempt</option>
        <option value="CA - Pursuing" <?php echo ($row['course'] == 'CA - Pursuing') ? 'selected' : ''; ?>>CA - Pursuing</option>
        <option value="CA - Second Attempt" <?php echo ($row['course'] == 'CA - Second Attempt') ? 'selected' : ''; ?>>CA - Second Attempt</option>
    </optgroup>

    <optgroup label="CS Specialization">
        <option value="CS" <?php echo ($row['course'] == 'CS') ? 'selected' : ''; ?>>CS</option>
    </optgroup>

    <optgroup label="ICWA Specialization">
        <option value="ICWA - ICWA (CMA)" <?php echo ($row['course'] == 'ICWA - ICWA (CMA)') ? 'selected' : ''; ?>>ICWA - ICWA (CMA)</option>
    </optgroup>

    <optgroup label="Integrated PG Specialization">
        <option value="Integrated PG - Any Specialization" <?php echo ($row['course'] == 'Integrated PG - Any Specialization') ? 'selected' : ''; ?>>Integrated PG - Any Specialization</option>
        <option value="Integrated PG - Management" <?php echo ($row['course'] == 'Integrated PG - Management') ? 'selected' : ''; ?>>Integrated PG - Management</option>
        <option value="Integrated PG - Other" <?php echo ($row['course'] == 'Integrated PG - Other') ? 'selected' : ''; ?>>Integrated PG - Other</option>
    </optgroup>

    <optgroup label="Ph.D Specialization">
        <option value="Ph.D - Any Specialization" <?php echo ($row['course'] == 'Ph.D - Any Specialization') ? 'selected' : ''; ?>>Ph.D - Any Specialization</option>
        <option value="Ph.D - Agriculture" <?php echo ($row['course'] == 'Ph.D - Agriculture') ? 'selected' : ''; ?>>Ph.D - Agriculture</option>
        <option value="Ph.D - Chemistry" <?php echo ($row['course'] == 'Ph.D - Chemistry') ? 'selected' : ''; ?>>Ph.D - Chemistry</option>
        <option value="Ph.D - Civil" <?php echo ($row['course'] == 'Ph.D - Civil') ? 'selected' : ''; ?>>Ph.D - Civil</option>
        <option value="Ph.D - Computers" <?php echo ($row['course'] == 'Ph.D - Computers') ? 'selected' : ''; ?>>Ph.D - Computers</option>
        <option value="Ph.D - Economics" <?php echo ($row['course'] == 'Ph.D - Economics') ? 'selected' : ''; ?>>Ph.D - Economics</option>
        <option value="Ph.D - Electrical" <?php echo ($row['course'] == 'Ph.D - Electrical') ? 'selected' : ''; ?>>Ph.D - Electrical</option>
        <option value="Ph.D - Law" <?php echo ($row['course'] == 'Ph.D - Law') ? 'selected' : ''; ?>>Ph.D - Law</option>
        <option value="Ph.D - Maths" <?php echo ($row['course'] == 'Ph.D - Maths') ? 'selected' : ''; ?>>Ph.D - Maths</option>
        <option value="Ph.D - Mechanical" <?php echo ($row['course'] == 'Ph.D - Mechanical') ? 'selected' : ''; ?>>Ph.D - Mechanical</option>
        <option value="Ph.D - Medicine" <?php echo ($row['course'] == 'Ph.D - Medicine') ? 'selected' : ''; ?>>Ph.D - Medicine</option>
        <option value="Ph.D - Microbiology" <?php echo ($row['course'] == 'Ph.D - Microbiology') ? 'selected' : ''; ?>>Ph.D - Microbiology</option>
        <option value="Ph.D - Physics" <?php echo ($row['course'] == 'Ph.D - Physics') ? 'selected' : ''; ?>>Ph.D - Physics</option>
        <option value="Ph.D - Psychology" <?php echo ($row['course'] == 'Ph.D - Psychology') ? 'selected' : ''; ?>>Ph.D - Psychology</option>
        <option value="Ph.D - Other" <?php echo ($row['course'] == 'Ph.D - Other') ? 'selected' : ''; ?>>Ph.D - Other</option>
    </optgroup>

    <optgroup label="M.Phil. Specialization">
        <option value="M.Phil. - Any Specialization" <?php echo ($row['course'] == 'M.Phil. - Any Specialization') ? 'selected' : ''; ?>>M.Phil. - Any Specialization</option>
        <option value="M.Phil. - Chemistry" <?php echo ($row['course'] == 'M.Phil. - Chemistry') ? 'selected' : ''; ?>>M.Phil. - Chemistry</option>
        <option value="M.Phil. - Computers" <?php echo ($row['course'] == 'M.Phil. - Computers') ? 'selected' : ''; ?>>M.Phil. - Computers</option>
        <option value="M.Phil. - Economics" <?php echo ($row['course'] == 'M.Phil. - Economics') ? 'selected' : ''; ?>>M.Phil. - Economics</option>
        <option value="M.Phil. - English" <?php echo ($row['course'] == 'M.Phil. - English') ? 'selected' : ''; ?>>M.Phil. - English</option>
        <option value="M.Phil. - Maths" <?php echo ($row['course'] == 'M.Phil. - Maths') ? 'selected' : ''; ?>>M.Phil. - Maths</option>
        <option value="M.Phil. - Physics" <?php echo ($row['course'] == 'M.Phil. - Physics') ? 'selected' : ''; ?>>M.Phil. - Physics</option>
        <option value="M.Phil. - Other" <?php echo ($row['course'] == 'M.Phil. - Other') ? 'selected' : ''; ?>>M.Phil. - Other</option>
    </optgroup>

    <optgroup label="Any Doctorate">
        <option value="Any Doctorate - Any Specialization" <?php echo ($row['course'] == 'Any Doctorate - Any Specialization') ? 'selected' : ''; ?>>Any Doctorate - Any Specialization</option>
    </optgroup>

    <optgroup label="Other Doctorate Specialization">
        <option value="Other Doctorate" <?php echo ($row['course'] == 'Other Doctorate') ? 'selected' : ''; ?>>Other Doctorate</option>
    </optgroup>

</select>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-6 news">
                                    <div class="form-group">
                                        <div class="form-line">
											<label>University</label>
                                            <!--<input type="text" class="form-control"  name="university" placeholder="Enter Your University Name " value="<?php echo $row['university'];  ?>" >-->
                                            <select class="form-control show-tick" name="university" >
                                                <option value=""></option>
                                                    <?php
        													$sql="SELECT * FROM universityname";
        													$result=$conn->query($sql);
        													if($result->num_rows > 0) {
        														while($row1 = $result->fetch_assoc()) {
        														    $sel = ($row1['universityname'] == $row['university']) ? 'selected' : '';
        														echo "<option value='".$row1['universityname']."' data-id='".$row1['univid']."' $sel>".$row1['universityname']."</option>";
        														}
        													}
    												?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-6 news">
                                    <div class="form-group">
                                        <div class="form-line">
											<label>Board</label>
                                               <select class="form-control show-tick" name="board" >
                                                 <option value=""></option>
                                                    <?php
        													$sql="SELECT * FROM board";
        													$result=$conn->query($sql);
        													if($result->num_rows > 0) {
        														while($row2 = $result->fetch_assoc()) {
        														    $sel = ($row2['boardname'] == $row['board']) ? 'selected' : '';
        														echo "<option value='".$row2['boardname']."' data-id='".$row2['boardid']."' $sel>".$row2['boardname']."</option>";
        														}
        													}
    												?>
    										</select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-6 news">
                                    <div class="form-group">
                                        <div class="form-line">
											<label>Passed Out</label>
                                            <select class="form-control show-tick" name="yop" required>
                                                <option value="<?php echo $row['yop']; ?>"><?php echo $row['yop']; ?></option>
                									<?php 
                    									 for($i=1955;$i<=date('Y');$i++)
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
											<label>Passed Out</label>
                                            <!--<input type="text" class="form-control"  name="yop" placeholder="Enter Year Of Passing" value="<?php echo $row['yop']; ?>">-->
                                            <select class="form-control " name="coursetype">
        											  <option value="<?php echo $row['coursetype'];?>"><?php echo $row['coursetype'];?></option>
        											  <option value="FullTime" <?php echo ( $row['coursetype'] == 'FullTime') ? 'selected' : '' ;?> >Full Time</option>
        											  <option value="PartTime" <?php echo ( $row['coursetype'] == 'PartTime') ? 'selected' : '' ;?> >Part Time</option>
        											  <option value="FreeLancer" <?php echo ( $row['coursetype'] == 'FreeLancer') ? 'selected' : '' ;?> >Free Lancer</option>
        										</select>
                                        </div>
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
    <script src="js/pages/index.js"></script>
    <!-- Demo Js -->
    <script src="js/demo.js"></script>
    <!-- <script>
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
	</script> -->
    <script>
$(document).ready(function(){
    // Do nothing here
});
</script>

</body>

</html>
