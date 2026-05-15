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


$sql_edu = "Select * From education WHERE id_user='$_SESSION[id_user]'  ORDER BY (yop) desc";
$resultEdu = $conn->query($sql_edu);
if ($resultEdu->num_rows > 0) {
    $xx = $xx + 10;
    while ($Edu = $resultEdu->fetch_assoc()) {
        $EduResult[] = $Edu;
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

    .sidebar .menu .list a:hover {
        text-decoration: none !important;
        background: #9E9E9E;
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

    @media (max-width: 767px) {
        .navbar .dropdown-menu {
            margin-left: -4px !important;
        }
    }

    .btn-box {
        display: flex;
        gap: 8px;
    }

    .cancel-btn {
        background-color: #00c0ef;
        padding: 10px;
        outline: none;
        border: none;
        color: white;
    }

    .save-btn {

        padding: 10px;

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
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">TRANING<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <ul class="menu">
                                <li><a href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                                <li><a href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/">Soft Skill Up</a></li>
                            </ul>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">JOBSEEKER<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <ul class="menu">
                                <li><a href="https://www.udhyog.com/Resume/index.php">Resume Writing</a></li>
                                <li><a href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                                <li><a href="../job_certificationcourse.php">Certification Courses</a></li>
                            </ul>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">BLOG<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="body">
                                <ul class="menu">
                                    <li><a href="../blog_interview.php">Interview Tips</a></li>
                                    <li><a href="../blog_hrarticles.php">HR Articles</a></li>
                                    <li><a href="../contactus.php">Govt. Notification</a></li>
                                    <li><a href="../contactus.php">Registration Form</a></li>
                                    <li><a href="../contactus.php">Testimonials</a></li>
                                </ul>
                            </li>

                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">VAS<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                            <li class="body">
                                <ul class="menu">
                                    <li><a href="../brand.php">Branding / Advertisement</a></li>
                                    <li><a href="../contactus.php">Campus Interview</a></li>
                                    <li><a href="../contactus.php">Internship</a></li>
                                    <li><a href="../contactus.php">Educational Trust</a></li>
                                    <li><a href="../contactus.php">CSR Activities</a></li>
                                </ul>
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
                                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                                    <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">Hi, <?php $a = $Userpersonal['firstname'];
                                                                                                                    echo $foo = ucfirst($a); ?><i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                            <?php }
                    } ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="body">
                                        <ul class="menu">
                                            <li><a href="resume_service.php">Order</a></li>
                                            <li><a href="index.php">My application</a></li>
                                            <li><a href="viewprofile.php">View profile</a></li>
                                            <li><a href="jobs.php">Jobs</a></li>
                                            <li><a href="settings.php">Settings</a></li>
                                            <li><a href="../logout.php">Logout</a></li>
                                        </ul>
                                    </li>

                                </ul>
                            </li>
                            <!---- <li class="dropdown">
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
                    </li>---->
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
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>

                        <div class="info-container">
                            <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $row['firstname']; ?></div>
                            <div class="email"><?php echo $row['email']; ?></div>
                            <div class="designation"><?php echo $row['designation']; ?></div>

                        </div>
            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <div class="menu">
                <div class="progress">
                    <div class="progress-bar progress-bar-info progress-bar-striped active" role="progressbar" aria-valuenow="20" aria-valuemin="0"
                        aria-valuemax="100" style="width:<?php echo $xx; ?>%">
                        <span class="sr-only"><?php echo $xx; ?>% Complete (success)</span> <?php echo $xx; ?>%
                    </div>
                </div>
                <ul class="list">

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
                            <li><a href="../uploads/resume/<?php echo $row['resume']; ?>" download="MyUploadedResume"><i class="material-icons">book</i><span>My Resume</span> <i class="material-icons  col-blue">file_download</i>

                                </a>
                        <?php
                    }
                }
                        ?>
                            </li>

                            <li>
                                <a href="download_resume.php">
                                    <i class="material-icons ">book</i>
                                    <span>Udhyog resume</span>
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
                        <div class="header" style="display:flex;justify-content: space-between;">
                            <h2 class="col-blue">
                                Personal Details
                            </h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">create</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="">Edit</a></li>

                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <form action="update-profile.php" method="post" enctype="multipart/form-data">
                                <?php
                                //Sql to get logged in user details.
                                $sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
                                $result = $conn->query($sql);

                                //If user exists then show his details.
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                ?>
                                        <div class="row clearfix">

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Name</label>
                                                        <input type="text" class="form-control" id="fname" name="fname" placeholder="First Name" value="<?php echo $row['firstname']; ?>">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Contact Number</label>
                                                        <input type="text" class="form-control" id="contactno" name="contactno" placeholder="Contact Number" value="<?php echo $row['contactno']; ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Email address</label>
                                                        <input type="email" class="form-control" id="email" placeholder="Email" value="<?php echo $row['email']; ?>" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Gender</label>
                                                        <select class="form-control " name="gender">
                                                            <option value="">Select</option>
                                                            <option value="MALE" <?php echo ($row['gender'] == 'MALE') ? 'selected' : ''; ?>>MALE</option>
                                                            <option value="FEMALE" <?php echo ($row['gender'] == 'FEMALE') ? 'selected' : ''; ?>>FEMALE</option>
                                                            <option value="THIRDGENDER" <?php echo ($row['gender'] == 'THIRD GENDER') ? 'selected' : ''; ?>>THIRD GENDER</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Father's Name</label>
                                                        <input class="form-control" type="text" name="f_name" value="<?php echo $row['f_name']; ?>" placeholder="Father Name">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Mother's Name</label>
                                                        <input class="form-control" type="text" name="m_name" value="<?php echo $row['m_name']; ?>" placeholder="Mother Name">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Designation</label>
                                                        <input class="form-control" type="text" id="designation" name="designation" value="<?php echo $row['designation']; ?>" placeholder="Designation">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Address</label>
                                                        <textarea id="address" name="address" class="form-control" placeholder="Address"><?php echo $row['address']; ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
<div class="col-md-6">
    <div class="form-group">
        <label>Date of Birth</label>
        <?php
            $dob = $row['dob'];
            $dob_day   = $dob ? date('d', strtotime($dob)) : '';
            $dob_month = $dob ? date('m', strtotime($dob)) : '';
            $dob_year  = $dob ? date('Y', strtotime($dob)) : '';
        ?>

        <input type="hidden" name="dob_day"   id="dob_day"   value="<?php echo $dob_day; ?>">
        <input type="hidden" name="dob_month" id="dob_month" value="<?php echo $dob_month; ?>">
        <input type="hidden" name="dob_year"  id="dob_year"  value="<?php echo $dob_year; ?>">

        <div style="position:relative;">
            <input type="text" class="form-control" id="dobDisplay" readonly
                   value="<?php echo $dob ? date('d-m-Y', strtotime($dob)) : ''; ?>"
                   placeholder="DD-MM-YYYY"
                   style="cursor:pointer; background:#fff;"
                   onclick="toggleDobPicker()">

            <div id="dobPicker" style="
                display:none; position:absolute; top:42px; left:0;
                background:#fff; border:1px solid #ccc; border-radius:12px;
                padding:16px; z-index:9999; width:320px;
                box-shadow:0 4px 16px rgba(0,0,0,0.15);
                max-height:520px; overflow-y:auto;
            ">
                <!-- Header -->
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <span id="pickerTitle"
                          style="font-weight:700;font-size:14px;color:#1a73e8;">
                    </span>
                    <div>
                        <button type="button" onclick="navPrev()" style="border:none;background:none;font-size:20px;cursor:pointer;color:#555;">‹</button>
                        <button type="button" onclick="navNext()" style="border:none;background:none;font-size:20px;cursor:pointer;color:#555;">›</button>
                    </div>
                </div>

                <!-- Month Row -->
                <div id="monthStrip" style="display:flex;gap:4px;overflow-x:auto;margin-bottom:10px;padding-bottom:4px;">
                </div>

                <!-- Day Headers -->
                <div id="dayHeader" style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;margin-bottom:4px;"></div>

                <!-- Day Grid -->
                <div id="dayGrid" style="display:grid;grid-template-columns:repeat(7,1fr);gap:4px;"></div>

                <!-- Divider -->
                <hr style="margin:14px 0;border:none;border-top:1px solid #eee;">

                <!-- Year Section Label -->
                <div style="font-size:11px;color:#888;margin-bottom:8px;font-weight:600;letter-spacing:0.5px;">YEAR</div>

                <!-- Year Grid 4x4 -->
                <div id="yearGrid" style="display:grid;grid-template-columns:repeat(4,1fr);gap:5px;"></div>

                <!-- Year Page Nav -->
                <div style="display:flex;justify-content:center;gap:10px;margin-top:10px;">
                    <button type="button" onclick="yearPagePrev()" style="border:1px solid #ddd;background:#f5f5f5;padding:4px 12px;border-radius:4px;cursor:pointer;font-size:13px;">‹ Prev</button>
                    <button type="button" onclick="yearPageNext()" style="border:1px solid #ddd;background:#f5f5f5;padding:4px 12px;border-radius:4px;cursor:pointer;font-size:13px;">Next ›</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var sel = {
    d: <?php echo $dob_day   ? intval($dob_day)   : 'null'; ?>,
    m: <?php echo $dob_month ? intval($dob_month)-1 : 'null'; ?>,
    y: <?php echo $dob_year  ? intval($dob_year)  : 'null'; ?>
};

var curYear  = new Date().getFullYear();
var yearPage = Math.floor(((sel.y || curYear) - 1960) / 16);
var monthNames  = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
var dayNames    = ['Su','Mo','Tu','We','Th','Fr','Sa'];

// Styles
var cellStyle = 'text-align:center;padding:8px 2px;border-radius:6px;cursor:pointer;font-size:13px;background:#f1f3f4;color:#333;transition:background 0.15s;';
var selStyle  = 'text-align:center;padding:8px 2px;border-radius:6px;cursor:pointer;font-size:13px;background:#1a73e8;color:#fff;font-weight:700;';
var disStyle  = 'text-align:center;padding:8px 2px;border-radius:6px;font-size:13px;background:none;color:#ddd;cursor:default;';
var mCellStyle= 'padding:5px 8px;border-radius:16px;cursor:pointer;font-size:12px;background:#f1f3f4;color:#333;white-space:nowrap;border:none;';
var mSelStyle = 'padding:5px 8px;border-radius:16px;cursor:pointer;font-size:12px;background:#1a73e8;color:#fff;font-weight:700;white-space:nowrap;border:none;';

function toggleDobPicker() {
    var p = document.getElementById('dobPicker');
    if (p.style.display === 'block') { p.style.display = 'none'; return; }
    // Default display month/year to current if not set
    if (sel.m === null) sel.m = new Date().getMonth();
    if (sel.y === null) sel.y = curYear;
    p.style.display = 'block';
    render();
}

function render() {
    updateTitle();
    renderMonthStrip();
    renderDayHeader();
    renderDays();
    renderYears();
}

function updateTitle() {
    var y = sel.y || curYear;
    var m = sel.m !== null ? sel.m : new Date().getMonth();
    document.getElementById('pickerTitle').innerHTML =
        (sel.d ? String(sel.d).padStart(2,'0') + ' ' : '') +
        monthNames[m] + ', ' + y;
}

function renderMonthStrip() {
    var html = '';
    for (var i = 0; i < 12; i++) {
        html += '<button type="button" style="' + (i === sel.m ? mSelStyle : mCellStyle) + '" onclick="pickMonth(' + i + ')">' + monthNames[i] + '</button>';
    }
    document.getElementById('monthStrip').innerHTML = html;
}

function renderDayHeader() {
    var hdr = '';
    dayNames.forEach(function(d) {
        hdr += '<div style="text-align:center;font-size:11px;color:#888;padding:4px 2px;font-weight:600;">' + d + '</div>';
    });
    document.getElementById('dayHeader').innerHTML = hdr;
}

function renderDays() {
    var y = sel.y || curYear;
    var m = sel.m !== null ? sel.m : new Date().getMonth();
    var firstDay    = new Date(y, m, 1).getDay();
    var daysInMonth = new Date(y, m + 1, 0).getDate();
    var html = '';
    for (var i = 0; i < firstDay; i++) html += '<div></div>';
    for (var d = 1; d <= daysInMonth; d++) {
        html += '<div style="' + (d === sel.d ? selStyle : cellStyle) + '" onclick="pickDay(' + d + ')">' + d + '</div>';
    }
    document.getElementById('dayGrid').innerHTML = html;
}

function renderYears() {
    var base = 1960 + yearPage * 16;
    var html = '';
    for (var y = base; y < base + 16; y++) {
        if (y > curYear) {
            html += '<div style="' + disStyle + '"></div>';
        } else {
            html += '<div style="' + (y === sel.y ? selStyle : cellStyle) + '" onclick="pickYear(' + y + ')">' + y + '</div>';
        }
    }
    document.getElementById('yearGrid').innerHTML = html;
}

function pickMonth(m) {
    sel.m = m;
    sel.d = null;
    render();
    maybeClose();
}

function pickYear(y) {
    sel.y = y;
    yearPage = Math.floor((y - 1960) / 16);
    sel.d = null;
    render();
    maybeClose();
}

function maybeClose() {
 
}

function pickDay(d) {
    sel.d = d;
    render();

    // Only close and save if year is also selected
    if (sel.y !== null && sel.m !== null) {
        document.getElementById('dob_day').value   = String(d).padStart(2,'0');
        document.getElementById('dob_month').value = String(sel.m + 1).padStart(2,'0');
        document.getElementById('dob_year').value  = sel.y;
        document.getElementById('dobDisplay').value =
            String(d).padStart(2,'0') + '-' + String(sel.m + 1).padStart(2,'0') + '-' + sel.y;
        document.getElementById('dobPicker').style.display = 'none';
    }
}

function navPrev() {
    if (sel.m > 0) sel.m--;
    else { sel.m = 11; if (sel.y > 1960) sel.y--; }
    sel.d = null;
    render();
}

function navNext() {
    if (sel.m < 11) sel.m++;
    else { sel.m = 0; if (sel.y < curYear) sel.y++; }
    sel.d = null;
    render();
}

function yearPagePrev() {
    if (yearPage > 0) { yearPage--; renderYears(); }
}

function yearPageNext() {
    if (1960 + (yearPage + 1) * 16 <= curYear) { yearPage++; renderYears(); }
}

// Close on outside click
document.addEventListener('click', function(e) {
    var p   = document.getElementById('dobPicker');
    var inp = document.getElementById('dobDisplay');
    if (p && p.style.display === 'block' && !p.contains(e.target) && e.target !== inp) {
        p.style.display = 'none';
    }
}, true);

// Init
if (sel.m === null) sel.m = new Date().getMonth();
if (sel.y === null) sel.y = curYear;
</script>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Marital Status</label>
                                                        <select class="form-control " name="materialstatus">
                                                            <option value="">Select</option>
                                                            <option value="Married" <?php echo ($row['materialstatus'] == 'Married') ? 'selected' : ''; ?>>Married</option>
                                                            <option value="Unmarried" <?php echo ($row['materialstatus'] == 'unmarried') ? 'selected' : ''; ?>>Unmarried</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Location</label>
                                                    <select class="form-control" name="loc">
                                                        <option value=""><?php echo $row['loc'];  ?> </option>
                                                        <?php
                                                        $sql = "SELECT * FROM national_loc";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row3 = $result->fetch_assoc()) {
                                                                $sel = ($row3['location'] == $row['loc']) ? 'selected' : '';
                                                                echo "<option value='" . $row3['location'] . "' data-id='" . $row3['nati_id'] . "' $sel>" . $row3['location'] . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Industry Type</label>
                                                        <select class="form-control" id="industry" name="industry">
                                                            <option value="">Select Industry </option>
                                                            <?php
                                                            $sql = "SELECT * FROM industry";
                                                            $result = $conn->query($sql);
                                                            if ($result->num_rows > 0) {
                                                                while ($row2 = $result->fetch_assoc()) {
                                                                    $sel = ($row2['industryname'] == $row['industry']) ? 'selected' : '';
                                                                    echo "<option value='" . $row2['industryname'] . "' data-id='" . $row2['indusid'] . "' $sel>" . $row2['industryname'] . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="form-line">
                                                        <label>Functional Area</label>
                                                        <select class="form-control" id="functional" name="fun_area">
                                                            <option value="">Select Functional Area </option>
                                                            <?php
                                                            $sql = "SELECT * FROM fun_area";
                                                            $result = $conn->query($sql);
                                                            if ($result->num_rows > 0) {
                                                                while ($row4 = $result->fetch_assoc()) {
                                                                    $sel = ($row4['fun_area'] == $row['fun_area']) ? 'selected' : '';
                                                                    echo "<option value='" . $row4['fun_area'] . "' data-id='" . $row4['fun_id'] . "' $sel>" . $row4['fun_area'] . "</option>";
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Role</label>
                                                <div class="form-group">
                                                    <select class="form-control " name="role">
                                                        <option value="">Select Role</option>
                                                        <?php
                                                        $sql = "SELECT * FROM role_accounts";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row5 = $result->fetch_assoc()) {
                                                                $sel = ($row5['accountlist'] == $row['role']) ? 'selected' : '';
                                                                echo "<option value='" . $row5['accountlist'] . "' data-id='" . $row5['id_acc'] . "' $sel>" . $row5['accountlist'] . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input id="resumeInput" type="file" name="resume" class="btn btn-default form-control">
                                                    <?php if ($row['resume'] != "") { ?>
                                                        <h4><?php echo $row['firstname']; ?> Resume<?php $row['resume']; ?></h4>
                                                    <?php } ?>
                                                    <div class="form-text text-muted" style="margin-top: 10px;">
                                                        Allowed file types: PDF, DOC, DOCX
                                                    </div>
                                                    <div id="resumeError" class="text-danger mt-1"></div>

                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <div class="pull-right">
                                                        <div class="btn-box">
                                                            <button class="cancel-btn waves-effect" onclick="javascript:history.back();return false;" type="cancel">CANCEL</button>
                                                            <button class="save-btn waves-effect " type="submit">SAVE</button>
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

    <!-- Modern UI Interactions -->
    <script src="../js/modern-ui-interactions.js"></script>

    <script>
        document.getElementById("resumeInput").addEventListener("change", function() {

            const file = this.files[0];
            const errorDiv = document.getElementById("resumeError");
            errorDiv.innerHTML = "";

            if (!file) return;

            const allowedExtensions = ["pdf", "doc", "docx"];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            const maxSize = 5 * 1024 * 1024; // 5MB

            // File Type Check
            if (!allowedExtensions.includes(fileExtension)) {
                errorDiv.innerHTML = "Only PDF, DOC, DOCX files are allowed.";
                this.value = "";
                return;
            }

            // File Size Check
            if (file.size > maxSize) {
                errorDiv.innerHTML = "File size must be less than 5MB.";
                this.value = "";
                return;
            }
        });
    </script>
</body>

</html>