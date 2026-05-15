<?php

//To Handle Session Variables on This Page
session_start();

//If user Not logged in then redirect them back to homepage. 
if (empty($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit();
}
function countDetails($sql, $conn)
{
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $count = 25000 + $row["counts"];
    return $count;
}
function countDetails1($sql, $conn)
{
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $count = $row["counts"];
    return $count;
}
function countDetails2($sql, $conn)
{
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $count = $row["counts"];
    return $count;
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
    $xx = $xx + 20;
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
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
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
    .theme-purple .sidebar .menu .list li.active {
        background: #3a4248;
    }

    .theme-purple .sidebar .menu .list li.active> :first-child span {
        color: #fff;
    }

    .theme-purple .sidebar .menu .list li.active> :first-child i {
        color: #00c0ef;
    }

    .theme-purple .nav>li>a {
        color: #555;
    }

    .theme-purple .navbar {
        background-color: #ffffff;
    }

    .navbar-brand {
        padding: 0px !important;
    }

    img {
        border: none !important;
    }

    .col-cyan {
        position: absolute;
        margin-left: -11px;
        color: #e4103f !important;
    }

    .modal-header .close {
        margin-top: -27px;
    }

    .modal .modal-header {

        padding: 20px 25px 5px 25px;
    }

    .info-box {
        cursor: pointer !important;
    }

    .info-box .content .text1 {
        font-size: 18px;
        margin-top: 11px;
        font-weight: 800;
    }

    .modal .modal-content {
        margin-top: 250px !important;

    }

    .close {
        opacity: 1 !important;

    }

    .sidebar .menu .list a:hover {
        text-decoration: none !important;
        background: #20a8d8;
    }

    a {
        text-decoration: none !important;
    }

    a:hover {
        color: blue;
    }

    .nav-menu ul {
        margin: 4px 0 0 0;
        padding: 10px;
        box-shadow: 0px 0px 30px rgba(127, 137, 161, 0.25);
        background: #fff;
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

    hr {
        margin-bottom: 0px !important;

    }

    .dropdown:hover>.dropdown-menu,
    .dropdown-menu:hover {
        display: block;
    }

    .dropdown-menu {
        margin-top: 0;
        transition: opacity 0.2s ease;
    }

    .progress .progress-bar-info {
        width: <?php echo $percent; ?>;
    }

    @media (max-width: 767px) {
        .navbar .dropdown-menu {
            margin-left: -4px !important;
        }
    }
</style>

<body class="theme-purple">
    < <div class="page-loader-wrapper">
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
        <!-- #END# Overlay For Sidebars -->
        <!-- Search Bar -->


        <!-- #END# Search Bar -->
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
                        <li class="active">
                            <a href="#">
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
                    <!-- Task Info -->
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="header" style="background:#00c0ef;">
                                <center>
                                    <h2 style="color:#fff;font-size:20px;">Udhyog Services</h2>
                                </center>
                            </div>
                            <div class="body">
                                <div class="table-responsive">

                                    <table class="table table-hover dashboard-task-infos">
                                        <tr>
                                            <th>SERVICE NAME</th>
                                            <th>QTY</th>
                                            <th>AMOUNT</th>
                                            <th>DATE OF PURCHASE</th>
                                            <th>STATUS</th>

                                        </tr>
                                        <?php


                                        $sql = "SELECT * FROM products  INNER JOIN 
					 orders ON products.product_id =orders.product_id 
					 WHERE 
					 orders.id_user='$_SESSION[id_user]'";
                                        $result = $conn->query($sql);
                                        if ($result->num_rows > 0) {

                                            while ($row = $result->fetch_assoc()) {

                                                echo "
						 <tr>
						<td>{$row["product_title"]}</td>
						<td>{$row["qty"]}</td>
						<td>{$row["product_price"]}</td>
                        <td>{$row["createdat"]}</td>
                        <td>{$row["p_status"]}</td>
							
							
						 </tr>
						 ";
                                            }
                                        } else {
                                            echo "
					 <tr>
					 <td></td>
					  <td></td>
					   <td><center>No record  Found</center></td>
					    <td></td>
					     <td></td>
					 </tr>
					 ";
                                        }

                                        echo "</table>";





                                        ?>


                                </div>
                            </div>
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

        <!-- Jquery CountTo Plugin Js -->
        <script src="plugins/jquery-countto/jquery.countTo.js"></script>

        <!-- Morris Plugin Js -->
        <script src="plugins/raphael/raphael.min.js"></script>
        <script src="plugins/morrisjs/morris.js"></script>

        <!-- ChartJs -->
        <script src="plugins/chartjs/Chart.bundle.js"></script>

        <!-- Flot Charts Plugin Js -->
        <script src="plugins/flot-charts/jquery.flot.js"></script>
        <script src="plugins/flot-charts/jquery.flot.resize.js"></script>
        <script src="plugins/flot-charts/jquery.flot.pie.js"></script>
        <script src="plugins/flot-charts/jquery.flot.categories.js"></script>
        <script src="plugins/flot-charts/jquery.flot.time.js"></script>

        <!-- Sparkline Chart Plugin Js -->
        <script src="plugins/jquery-sparkline/jquery.sparkline.js"></script>

        <!-- Custom Js -->
        <script src="js/admin.js"></script>
        <script src="js/pages/index.js"></script>

        <!-- Demo Js -->
        <script src="js/demo.js"></script>

        <!-- Modern UI Interactions -->
        <script src="../js/modern-ui-interactions.js"></script>
</body>

</html>