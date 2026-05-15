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


?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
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

    <!-- Morris Chart Css-->
    <link href="plugins/morrisjs/morris.css" rel="stylesheet" />

    <!-- Custom Css -->
    <link href="css/style.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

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

    .col-cyan {
        position: absolute;
        margin-left: -11px;
        color: #e4103f !important;
    }

    .sidebar .menu .list a:hover {
        text-decoration: none !important;
        background: #9E9E9E;
    }

    a {
        text-decoration: none !important;
    }

    a:hover {
        color: blue;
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

    .modal-dialog.modal-notify.modal-info .modal-header {
        background-color: #00c0ef;
    }

    .modal-dialog.modal-notify .heading {
        margin: 0;
        padding: .3rem;
        font-size: 2rem;
        color: #fff;
    }

    .modal-content {
        margin-top: 60px;
    }

    .modal .modal-header {
        padding: 8px 25px 5px 25px;

    }

    @media (max-width: 767px) {
        .navbar .dropdown-menu {
            margin-left: -4px !important;
        }
    }

    .unsubscribe-section {
        margin-top: 30px;
    }

    .unsubscribe-section .card {
        border: 2px solid #f44336;
        box-shadow: 0 2px 10px rgba(244, 67, 54, 0.1);
    }

    /* .unsubscribe-section .card .body {
        padding: 30px;
    } */

    .unsubscribe-section label {
        font-size: 16px;
        font-weight: 500;
        margin-left: 10px;
    }

    .unsubscribe-section .btn-danger {
        margin-top: 20px;
        padding: 12px 40px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .unsubscribe-section .btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
    }

    /* Grey + blur backdrop */
    .modal-backdrop.show {
        background-color: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(6px);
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

    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a href="index.php" class="navbar-brand"><img src="images/udhyog_logo.png"></a>
                <a href="javascript:void(0);" class="bars"></a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">TRAINING<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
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

                            <!--- <li class="dropdown">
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
                        <a href="picture.php"><img src="<?php echo $row['image_url']; ?>" width="85" height="85" alt="User" /><i class="material-icons col-cyan">create</i></a>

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
                            <div class="email"><?php $a = $row['email'];
                                                echo $foo = strtolower($a); ?></div>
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
                    <li>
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
                    <li class="active">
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

            <!-- #Footer -->
        </aside>


    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row clearfix">

                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8" style="margin: 0 auto; float: none;">
                    <div class="card">
                        <div class="body">
                            <div>
                                <ul class="nav nav-tabs" role="tablist">
                                    <li class="active" role="presentation"><a href="#change_password_settings" aria-controls="settings" role="tab" data-toggle="tab">Change Password</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane fade in active" id="change_password_settings">
                                        <form class="form-horizontal" id="changePassword" action="change-password.php" method="post">

                                            <div class="form-group">
                                                <label for="NewPassword" class="col-sm-3 control-label">New Password</label>
                                                <div class="col-sm-9">
                                                    <div class="form-line">
                                                        <input type="password" class="form-control" id="NewPassword" name="password" placeholder="New Password" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="NewPasswordConfirm" class="col-sm-3 control-label">New Password (Confirm)</label>
                                                <div class="col-sm-9">
                                                    <div class="form-line">
                                                        <input type="password" class="form-control" id="NewPasswordConfirm" name="password" placeholder="New Password (Confirm)" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <div class="col-sm-offset-3 col-sm-9">
                                                    <button type="submit" class="btn btn-primary">SUBMIT</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unsubscribe Section -->
            <div class="row clearfix unsubscribe-section">
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8" style="margin: 0 auto; float: none;">
                    <div class="card">
                        <div class="body">
                            <form action="deactivate-account.php" method="post">
                                <div class="text-center">
                                    <h4 style="color: #f44336; margin-bottom: 20px;"><i class="material-icons" style="vertical-align: middle;">warning</i> Account Deactivation</h4>
                                    <div style="margin-bottom: 20px;">
                                        <input type="checkbox" id="terms_condition_check" class="chk-col-red filled-in" />
                                        <label for="terms_condition_check" required>I Want To Unsubscribe</label>
                                    </div>

                                    <button type="button" class="btn btn-danger btn-flat btn-lg" data-toggle="modal" data-target="#modalPoll-1">
                                        <div style="display: flex; align-items:center;">
                                            <i class="material-icons" style="vertical-align: middle;">delete_forever</i>
                                            <span>Unsubscribe</span>
                                        </div>

                                    </button>
                                </div>


                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal: modalPoll -->
            <div class="modal fade right" id="modalPoll-1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-full-height modal-right modal-notify modal-info" role="document">
                    <div class="modal-content">
                        <!--Header-->
                        <div class="modal-header">
                            <p class="heading lead">Feedback request
                            </p>
                        </div>

                        <!--Body-->
                        <div class="modal-body">
                            <div class="text-center">
                                <i class="far fa-file-alt fa-4x mb-3 animated rotateIn"></i>
                                <p>
                                    <strong>Dear <?php echo $row['firstname']; ?>, Sure you want to leave?</strong>
                                </p>
                        <?php
                    }
                }
                        ?>
                        <p>On deleting your account, all your profile details will be lost.
                        </p>
                        <p> Please tell us why you want to delete your account</p>

                            </div>

                            <hr>

                            <div class="form-check mb-4">
                                <input class="form-check-input" name="reason" type="radio" id="radio-179" value="I am not interested">
                                <label class="form-check-label" for="radio-179">I am not interested</label>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" name="reason" type="radio" id="radio-279" value="I am not receving relavent jobs">
                                <label class="form-check-label" for="radio-279">I am not receving relavent jobs.</label>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" name="reason" type="radio" id="radio-379" value="I am getting too many emails">
                                <label class="form-check-label" for="radio-379">I am getting too many emails</label>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" name="reason" type="radio" id="radio-479" value="Found a new Job">
                                <label class="form-check-label" for="radio-479">Found a new Job</label>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" name="reason" type="radio" id="radio-579" value="Not getting good response">
                                <label class="form-check-label" for="radio-579">Not getting good response</label>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" name="reason" type="radio" id="radio-679" value="Site is not up to my expectations">
                                <label class="form-check-label" for="radio-679">Site is not up to my expectations</label>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" name="reason" type="radio" id="radio-879" value="Others">
                                <label class="form-check-label" for="radio-879">Others</label>
                            </div>
                            <!--Basic textarea-->

                            <div class="md-form" id="dvPinNo" style="display: none">
                                <textarea class="form-control" name="other_reason" id="txtPinNo"></textarea>
                            </div>

                        </div>

                        <!--Footer-->
                        <div class="modal-footer justify-content-center">
                            <button type="submit" class="btn btn-default btn-flat btn-lg" data-dismiss="modal">Cancel </button>
                            <button class="btn btn-danger btn-flat btn-lg">Delete account</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row clearfix">
            <div class="col-xs-12">
                <div class="card">
                    <div class="body">
                        <footer class="main-footer" style="margin-left: 0px;">
                            <div class="text-center">
                                <strong>© Copyright 2018.</strong> All Rights Reserved <a href="https://udhyog.com/">UDHYOG.com</a>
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

    <!-- Modern UI Interactions -->
    <script src="../js/modern-ui-interactions.js"></script>
</body>
<script language="JavaScript" type="text/javascript">
    $(function() {
        $("input[name='reason']").click(function() {
            if ($("#radio-879").is(":checked")) {
                $("#dvPinNo").show();
            } else {
                $("#dvPinNo").hide();
            }
        });
    });
</script>

</html>