<?php
session_start();
if (empty($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit();
}
require_once("../db.php");
$sql = "SELECT * FROM tbl_demo5 WHERE id_user='$_SESSION[id_user]'";
$result = $conn->query($sql);
$image = mysqli_fetch_array($result);
$xx = 10;

$sql_user = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
$resultUser = $conn->query($sql_user);
$UserInfo = mysqli_fetch_array($resultUser);
$xx = $xx + 5;

$sql_personal = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
$resultpersonal = $conn->query($sql_personal);
$Userpersonal = mysqli_fetch_array($resultpersonal);
$xx = $xx + 25;


$sql_exp = "Select *	From experience WHERE id_user='$_SESSION[id_user]' ORDER BY (start_mon) desc ";
$resultExp = $conn->query($sql_exp);
if ($resultExp->num_rows > 0) {
    $xx = $xx + 20;
    while ($Exp = $resultExp->fetch_assoc()) {
        $ExpResult[] = $Exp;
    }
}


$sql_edu = "SELECT e.*, c.type AS quali_name 
FROM education e
LEFT JOIN course c ON e.quali = c.courid
WHERE e.id_user='$_SESSION[id_user]' 
ORDER BY e.yop DESC";
$resultEdu = $conn->query($sql_edu);
if ($resultEdu->num_rows > 0) {
    $xx = $xx + 10;
    while ($Edu = $resultEdu->fetch_assoc()) {
        $EduResult[] = $Edu;
    }
}

$sql_skill = "SELECT * FROM itskill WHERE id_user='$_SESSION[id_user]'";
$resultSkill = $conn->query($sql_skill);

if ($resultSkill->num_rows > 0) {
    while ($Skill = $resultSkill->fetch_assoc()) {
        $SkillResult[] = $Skill;
    }
}



$sql_lan = "Select *	From lang WHERE id_user='$_SESSION[id_user]'";
$resultLan = $conn->query($sql_lan);
if ($resultLan->num_rows > 0) {
    $xx = $xx + 10;
    while ($Lan = $resultLan->fetch_assoc()) {
        $LanResult[] = $Lan;
    }
}


$sql_pro = "Select *	From projects WHERE id_user='$_SESSION[id_user]'";
$resultPro = $conn->query($sql_pro);
if ($resultPro->num_rows > 0) {
    $xx = $xx + 10;
    while ($Pro = $resultPro->fetch_assoc()) {
        $ProResult[] = $Pro;
    }
}


$sql_skill = "SELECT * FROM itskill WHERE id_user='$_SESSION[id_user]'";
$resultSkill = $conn->query($sql_skill);

if ($resultSkill->num_rows > 0) {
    $xx += 10;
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

    <!-- Custom Css -->
    <link href="css/style.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="css/themes/all-themes.css" rel="stylesheet" />

    <!-- Modern UI Enhancements -->
    <link href="../css/modern-ui-enhancements.css" rel="stylesheet">
    <link href="../css/loading-screen.css" rel="stylesheet">
</head>
<style>
    .card {
        margin-bottom: 20px !important;
    }

    .theme-purple .bars {
        color: #00c0ef;
    }

    .navbar .navbar-toggle {
        color: #00c0ef;
    }

    .theme-purple .sidebar .menu .list li.active {
        background: #3a4248;
    }

    .theme-purple .sidebar .menu .list li.active> :first-child span {
        color: #fff;
    }

    .theme-purple .sidebar .menu .list li.active> :first-child i {
        color: #00c0ef;
    }

    .theme-purple .navbar {
        background-color: #ffffff;
    }

    .theme-purple .nav>li>a {
        color: #555;
    }

    .navbar-brand {
        padding: 0px !important;
    }

    a:hover {

        text-decoration: none;
    }

    .col-cyan {
        position: absolute;
        margin-left: -11px;
        color: #e4103f !important;
    }

    .sidebar .user-info .info-container .name {

        text-transform: uppercase;
    }

    .sidebar .user-info .info-container .designation {
        font-size: 12px;
        text-transform: uppercase;
    }

    .dropdown-menu ul.menu li {
        list-style-type: none;
    }

    .dropdown-menu .header {
        min-width: 195px !important;
    }

    .dropdown-menu ul.menu li a {
        padding: 10px;
        color: #b1a9a9;
        transition: 0.3s;
        display: block;
        font-size: 13px;
        text-transform: none;

    }

    .dropdown-menu ul.menu li a:hover {
        color: black;
        background: #b1a9a9;
    }

    .dropdown:hover>.dropdown-menu,
    .dropdown-menu:hover {
        display: block;
    }

    .dropdown-menu {
        margin-top: 0;
        transition: opacity 0.2s ease;
    }

    @media (max-width: 767px) {
        .navbar .dropdown-menu {
            margin-left: -6px !important;
        }
    }

    .card .header {
        display: flex;
        justify-content: space-between;
        color: #555;
        border-bottom: 1px solid rgba(204, 204, 204, 0.35);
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
                        <a href="javascript:void(0);" class="dropdown-toggle" style="display: flex; gap: 2px; align-items: center; justify-content: center; " data-toggle="dropdown" role="button">
                            <span style="font-family: Roboto,sans-serif;font-size:14px; font-weight:bold;">TRANING</span>
                            <i style="font-size:14px;" class="material-icons">arrow_drop_down</i>
                        </a>
                        <ul class="dropdown-menu">

                            <li><a href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                            <li><a href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                            <li><a href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                            <li><a href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                            <li><a href="http://trainer.udhyog.com/">Soft Skill Up</a></li>

                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" style="display: flex; gap: 2px; align-items: center; justify-content: center; " data-toggle="dropdown" role="button">
                            <span style="font-family: Roboto,sans-serif;font-size:14px; font-weight:bold;">JOBSEEKER</span>
                            <i style="font-size:14px;" class="material-icons">arrow_drop_down</i>
                        </a>
                        <ul class="dropdown-menu">

                            <li><a href="https://www.udhyog.com/Resume/index.php">Resume Writing</a></li>
                            <li><a href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                            <li><a href="../job_certificationcourse.php">Certification Courses</a></li>

                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" style="display: flex; gap: 2px; align-items: center; justify-content: center;" data-toggle="dropdown" role="button">
                            <span style="font-family: Roboto,sans-serif;font-size:14px; font-weight:bold;">
                                BLOG
                            </span>
                            <i style="font-size:14px;" class="material-icons">arrow_drop_down</i>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="body">

                            <li><a href="../blog_interview.php">Interview Tips</a></li>
                            <li><a href="../blog_hrarticles.php">HR Articles</a></li>
                            <li><a href="../contactus.php">Govt. Notification</a></li>
                            <li><a href="../contactus.php">Registration Form</a></li>
                            <li><a href="../contactus.php">Testimonials</a></li>

                    </li>

                </ul>
                </li>
                <li class="dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle" style="display: flex; gap: 2px; align-items: center; justify-content: center;" data-toggle="dropdown" role="button">
                        <span style="font-family: Roboto,sans-serif;font-size:14px; font-weight:bold;">VAS</span>
                        <i style="font-size:14px;" class="material-icons">arrow_drop_down</i>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                        <li class="body">

                        <li><a href="../brand.php">Branding / Advertisement</a></li>
                        <li><a href="../contactus.php">Campus Interview</a></li>
                        <li><a href="../contactus.php">Internship</a></li>
                        <li><a href="../contactus.php">Educational Trust</a></li>
                        <li><a href="../contactus.php">CSR Activities</a></li>

                </li>

                </ul>
                </li>
                <?php

                $sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <li class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-toggle" style="display: flex; gap: 2px; align-items: center; justify-content: center;" data-toggle="dropdown" role="button">
                                <span style="font-family: Roboto,sans-serif;font-size:14px; font-weight:bold;">Hi, <?php $a = $Userpersonal['firstname'];
                                                                                                                    echo $foo = ucfirst($a); ?></span>
                                <i style="font-size:14px;" class="material-icons">arrow_drop_down</i>
                        <?php }
                } ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="body">

                                <li><a href="resume_service.php">Order</a></li>
                                <li><a href="index.php">My application</a></li>
                                <li><a href="viewprofile.php">View profile</a></li>
                                <li><a href="jobs.php">Jobs</a></li>
                                <li><a href="settings.php">Settings</a></li>
                                <li><a href="../logout.php">Logout</a></li>

                        </li>

                        </ul>
                        </l i>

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
                            <a href="update_pic.php"><img src="<?php echo $row['image_url']; ?>" width="85" height="85" alt="User" /><i class="material-icons col-cyan">create</i></a>

                    <?php
                        
                    }
                    ?>
                </div>
                <?php

                $sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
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
                        <a href="resume_service.php">
                            <i class="material-icons">ballot</i>
                            <span>Udhyog Service</span>
                        </a>
                    </li>


                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">account_box</i>
                            <span>Resume</span>
                        </a>
                        <ul class="ml-menu">
                            <li><?php
                                $originalFile = $row['resume'];
                                $fileExtension = pathinfo($originalFile, PATHINFO_EXTENSION);

                                // DB values
                                $name = $row['firstname'];
                                $experience = $row['exp'];

                                // Clean special characters (optional but recommended)
                                $name = preg_replace('/[^A-Za-z0-9]/', '', $name);
                                $experience = preg_replace('/[^A-Za-z0-9]/', '', $experience);

                                // Final download name
                                $downloadFileName = "udhyog_" . $name . "(" . $experience . ")." . $fileExtension;
                                ?>

                                <a href="../uploads/resume/<?php echo $originalFile; ?>"
                                    download="<?php echo $downloadFileName; ?>">

                                    <i class="material-icons">book</i>
                                    <span>My Resume</span>
                                    <i class="material-icons col-blue">file_download</i>
                                </a>

                        <?php
                    }
                }
                        ?>
                            </li>

                            <li>
                                <a href="download_resume.php">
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
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header" id="photo">
                            <h2 class="col-blue">PROFILE PHOTO
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="update_pic.php"><b class="col-blue" style="margin-top: 4px; font-size: 14px;">ADD PHOTO</b></a>
                                </li>
                            </ul>
                        </div>
<div class="image">
    <center>
        <?php
        $sql_pic = "SELECT * FROM tbl_demo5 WHERE id_user='$_SESSION[id_user]' ORDER BY id DESC LIMIT 1";
        $result_pic = $conn->query($sql_pic);

        if ($result_pic->num_rows > 0) {
            $row_pic = $result_pic->fetch_assoc();
            $pic_src = $row_pic['image_url'];
        } else {
            $pic_src = 'user.svg';
        }
        ?>

     
        <a href="update_pic.php">
            <img src="<?php echo $pic_src; ?>"
                 width="80"
                 height="80"
                 style="border-radius:50%; object-fit:cover; cursor:pointer;"
                 alt="User">
        </a>
    </center>
</div>

                                </center>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="resumetitle">
                    <div class="card">
                        <div class="header">
                            <h2 class="col-blue">
                                RESUME TITLE
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons col-blue">create</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="resumetitle.php"><b class="col-blue">Edit</b></a></li>

                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <p style="text-transform: capitalize;">
                                <?php echo $UserInfo['resumeheadline']; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Body Copy -->
            <!-- Headings -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="personaldetails">
                    <div class="card">
                        <div class="header">
                            <h2 class="col-blue">
                                PERSONAL DETAILS

                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons col-blue">create</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="personaldetails.php"><b class="col-blue">Edit</b></a></li>

                                </li>
                            </ul>
                        </div>
                        <div class="body">

                            <div class="row">

                                <!-- LEFT COLUMN -->
                                <div class="col-12 col-md-6">

                                    <div class="mb-2"><strong class="text-muted">Name:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['firstname']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Mobile No:</strong>
                                        <span class="fw-bold text-dark">
                                            +91 <?php echo $Userpersonal['contactno']; ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Email:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo $Userpersonal['email']; ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Father's Name:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['f_name']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Gender:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['gender']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Industry Type:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['industry']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Location:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['loc']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Key Skills:</strong>
                                        <span class="badge bg-primary fs-6">
                                            <?php echo ucfirst($Userpersonal['skills']); ?>
                                        </span>
                                    </div>

                                </div>


                                <!-- RIGHT COLUMN -->
                                <div class="col-12 col-md-6">

                                    <div class="mb-2"><strong class="text-muted">Address:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo $Userpersonal['address']; ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Designation:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo $Userpersonal['designation']; ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Date of Birth:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php
                                            if (!empty($Userpersonal['dob']) && $Userpersonal['dob'] !== '0000-00-00') {
                                                echo date("d/m/Y", strtotime($Userpersonal['dob']));
                                            } else {
                                                echo "Not specified";
                                            }
                                            ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Mother's Name:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['m_name']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Functional Area:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['fun_area']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Role:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['role']); ?>
                                        </span>
                                    </div>

                                    <div class="mb-2"><strong class="text-muted">Marital Status:</strong>
                                        <span class="fw-bold text-dark">
                                            <?php echo ucfirst($Userpersonal['materialstatus']); ?>
                                        </span>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Headings -->
            <!-- Text Styles -->

            <div class="card">
                <div class="header" id="experience">
                    <h2 class="col-blue">EXPERIENCE </h2>
                    <ul class="header-dropdown m-r--5">
                        <li class="dropdown">
                            <a href="work-experience.php"><b class="col-blue">ADD EMPLOYMENT</b></a>
                        </li>
                    </ul>
                </div>

                <div class="body">


                    <div class="table-responsive">

                        <?php

                        if ($resultExp->num_rows > 0) {
                            echo "<table class='table  table-bordered table-striped '>
						<tr>
								 
						<th><center>POSITION</center></th>			 
						<th><center>COMPANY</center></th>			 
						<th><center>JOIN DATE</center></th>			 
						<th><center>RELEAVING DATE</center></th>			 
						<th><center>SKILLS</center></th>			 
						<th><center>LOCATION</center></th>
						<th><center>UPLOAD<br>(Optional)</center></th>
						<th><center>EDIT</center></th>			 
						<th><center>DELETE</center></th>			 
								
						</tr>	
						";

                            foreach ($ExpResult as $Res) {

                                //$ymd = $row['start_date'];
                                // $timestamp = strtotime($ymd);
                                // $dmy = date("d-m-Y", $timestamp);

                                //$ymd1 = $row['res1_date'];
                                //$timestamp1 = strtotime($ymd1);
                                // $dmy1 = date("d-M-Y", $timestamp1);



                                $months = [
                                    'Jan' => 1,
                                    'Feb' => 2,
                                    'Mar' => 3,
                                    'Apr' => 4,
                                    'May' => 5,
                                    'Jun' => 6,
                                    'Jul' => 7,
                                    'Aug' => 8,
                                    'Sep' => 9,
                                    'Oct' => 10,
                                    'Nov' => 11,
                                    'Dec' => 12
                                ];



                                $startMonth = $months[$Res['start_mon']];
                                $startYear  = $Res['start_year'];

                                $startDate = new DateTime("$startYear-$startMonth-01");

                                /* CURRENT JOB CHECK */
                                if (empty($Res['res_mon']) && empty($Res['res_year'])) {
                                    $endDate = new DateTime();           // Today
                                    $endText = "Till Date";
                                } else {
                                    $endMonth = $months[$Res['res_mon']];
                                    $endYear  = $Res['res_year'];
                                    $endDate  = new DateTime("$endYear-$endMonth-01");
                                    $endText  = $Res['res_mon'] . " " . $Res['res_year'];
                                }

                                $diff = $startDate->diff($endDate);

                                $experienceParts = [];

                                if ($diff->y > 0) {
                                    $experienceParts[] = $diff->y . " year" . ($diff->y > 1 ? "s" : "");
                                }

                                if ($diff->m > 0) {
                                    $experienceParts[] = $diff->m . " month" . ($diff->m > 1 ? "s" : "");
                                }

                                $experience = implode(" ", $experienceParts);




                                echo "
						 <tr>
							<td>{$Res["position"]}</td>
							<td>{$Res["currentcompany"]}</td>
					 <td><center>{$Res["start_mon"]}  {$Res["start_year"]} </center></td>
                            

							<td><center> {$Res["res1_date"]}{$Res["res_mon"]}  {$Res["res_year"]} </center> </td>
							<td>{$Res["skill"]}</td>
							<td>{$Res["cur_location"]}</td>
							<td></td>
							<td><center><a href='experience.php?id={$Res["id_exp"]}' class='material-icons col-blue'>create</a></center></td> 
							<td><center><a href='experience_del.php?id={$Res["id_exp"]}'class='material-icons col-red' onclick='return checkDelete()' >close</a></center></td> 
							
							
						 </tr>
						 ";
                            }
                            echo "</table>";
                        }


                        ?>
                    </div>
                </div>
            </div>

            <!-- #END# Text Styles -->
            <!-- Blockquotes -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card" id="education">
                        <div class="header">
                            <h2 class="col-blue">
                                EDUCATION
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="addeducation.php"><b class="col-blue">ADD EDUCATION</b></a>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <?php

                                if ($resultEdu->num_rows > 0) {

                                    echo "<table class='table table-bordered table-striped  '>
						<tr>
								 
						<th><center>EDUCATION</center></th>			 
						<th><center>UNIVERSITY/BOARD/INSTITUTE</center></th>	
						<th><center>PASSED OUT</center></th>
						<th><center>UPLOAD<br>(Optional)</center></th>
						<th><center>EDIT</center></th>			 
						<th><center>DELETE</center></th>			 
								
						</tr>	
						";

                                    foreach ($EduResult as $Result) {

                                        echo "
						 <tr>
							<td> {$Result["course"]}</td>
							<td>{$Result["university"]},{$Result["ins_name"]} {$Result["board"]}  {$Result["univ_name"]} </td>
							<td><center>{$Result["yop"]}</center></td>	
							<td></td>	
							<td><center><a href='update_edu.php?id={$Result["id_edu"]}' class='material-icons col-blue'>create</a></center></td> 
							<td><center><a href='education_del.php?id={$Result["id_edu"]}'class='material-icons col-red closebtn' onclick='return checkDelete()'>close</a></center></td> 
							
							
						 </tr>
						 ";
                                    }
                                    echo "</table>";
                                }


                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card" id="skills">
                        <div class="header">
                            <h2 class="col-blue">
                                SKILLS
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="add_skill.php"><b class="col-blue">ADD SKILL</b></a>
                                </li>
                            </ul>
                        </div>

                        <div class="body">
                            <div class="table-responsive">

                                <?php
                                if (!empty($SkillResult)) {

                                    echo "<table class='table table-bordered table-striped'>
                                <tr>
                                    <th><center>SKILLS</center></th>
                                    <th><center>EDIT</center></th>
                                    <th><center>DELETE</center></th>
                                </tr>";

                                    foreach ($SkillResult as $Result) {

                                        echo "
                                <tr>
                                    <td>{$Result["skills"]}</td>

                                    <td>
                                        <center>
                                            <a href='update_skill.php?id={$Result["id"]}' 
                                               class='material-icons col-blue'>
                                               create
                                            </a>
                                        </center>
                                    </td>

                                    <td>
                                        <center>
                                            <a href='skill_del.php?id={$Result["id"]}' 
                                               class='material-icons col-red closebtn'
                                               onclick='return checkDelete()'>
                                               close
                                            </a>
                                        </center>
                                    </td>
                                </tr>
                            ";
                                    }

                                    echo "</table>";
                                } else {
                                    echo "<p>No skills added yet.</p>";
                                }
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="language">
                    <div class="card">
                        <div class="header">
                            <h2 class="col-blue">
                                LANGUAGES
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="add-lang.php"><b class="col-blue">ADD LANGUAGES</b></a>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class=" table-responsive">
                                <?php

                                if ($resultLan->num_rows > 0) {

                                    echo "<table class='table table-bordered table-striped  '>
						<tr>
								 
						<th><center>LANGUAGE</center></th>			 
						<th><center>READ</center></th>	
						<th><center>WRITE</center></th>
						<th><center>SPEAK</center></th>	
						<th><center>PROFICIENCY</center></th>									 
						<th><center>DELETE</center></th>			 
								
						</tr>	
						";

                                    foreach ($LanResult as $Result1) {

                     $reading  = ($Result1["reading"]  == "on") ? "<span style='color:green; font-size:18px;'>✓</span>" : "";
$writing  = ($Result1["writing"]  == "on") ? "<span style='color:green; font-size:18px;'>✓</span>" : "";
$speaking = ($Result1["speak"]    == "on") ? "<span style='color:green; font-size:18px;'>✓</span>" : "";

echo "
 <tr>
    <td><center>{$Result1["language"]}</center></td>
    <td><center>{$reading}</center></td>
    <td><center>{$writing}</center></td>						
    <td><center>{$speaking}</center></td>						
    <td><center>{$Result1["proficiency"]}</center></td>						
    <td><center><a href='lang_del.php?id={$Result1["id_lang"]}'class='material-icons col-red' onclick='return checkDelete()'>close</a></center></td> 
 </tr>
";
                                    }
                                    echo "</table>";
                                }


                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header" id="projects">
                            <h2 class="col-blue">
                                PROJECTS
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="projects.php"><b class="col-blue">ADD PROJECTS</b></a>
                                </li>
                            </ul>
                        </div>
                        <div class="body table-responsive">
                            <?php

                            if ($resultPro->num_rows > 0) {

                                echo "<table class='table table-bordered table-striped  '>
						<tr>
								 
						<th><center>DETAILS</center></th>			 
						<th><center>ROLE</center></th>	
						<th><center>ACTIVITIES</center></th>	
						<th><center> DURATION </center></th>	
						<th><center>COMPANY/COLLEGE</center></th>	
						<th><center>EDIT</center></th>			 
						<th><center>DELETE</center></th>			 
								
						</tr>	
						";

                                foreach ($ProResult as $Result2) {

                                    echo "
						 <tr>
							<td>{$Result2["p_title"]}</td>
							<td>{$Result2["role"]}</td>
							<td>{$Result2["role_desc"]}</td>		
							<td>{$Result2["p_duration"]}-{$Result2["p_duration1"]}</td>						
							<td>{$Result2["p_location"]}</td>						
							<td><center><a href='update_pro.php?id={$Result2["id_projects"]}' class='material-icons col-blue'>create</a></center></td> 
							<td><center><a href='pro_del.php?id={$Result2["id_projects"]}'class='material-icons col-red ' onclick='return checkDelete()'>close</a></center></td> 
						 </tr>
						 ";
                                }
                                echo "</table>";
                            }


                            ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="form-group">
            <a href="download_resume.php">
                <center><button class="btn btn-lg btn-primary waves-effect" type="submit">DOWNLOAD RESUME</button></center>
            </a>
        </div>
        <div class="row clearfix">
            <div class="col-xs-12">
                <div class="card">
                    <div class="body">
                        <footer class="main-footer" style="margin-left: 0px;">
                            <div class="text-center">
                                <strong>© Copyright 2018.</strong> All Rights Reserved <a href="#">UDHYOG.com</a>
                            </div>

                        </footer>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Jquery Core Js -->
    <script src="plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core Js -->
    <script src="plugins/bootstrap/js/bootstrap.js"></script>

    <!-- Select Plugin Js -->
    <script src="plugins/bootstrap-select/js/bootstrap-select.js"></script>

    <!-- Slimscroll Plugin Js -->
    <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="plugins/node-waves/waves.js"></script>

    <!-- Custom Js -->
    <script src="js/admin.js"></script>
    <script src="js/pages/index.js"></script>
    <!-- Demo Js -->
    <script src="js/demo.js"></script>
    <script language="JavaScript" type="text/javascript">
        function checkDelete() {
            return confirm('Are you sure want to Delete?');
        }
    </script>

    <!-- Modern UI Interactions -->
    <script src="../js/modern-ui-interactions.js"></script>
</body>


</html>