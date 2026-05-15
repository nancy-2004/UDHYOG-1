<?php

//To Handle Session Variables on This Page
session_start();


//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");
if (empty($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit();
}
// ✅ Already-applied check
$already_applied = false;
if (isset($_SESSION['id_user']) && isset($_GET['id'])) {
    $id_jobpost = (int)$_GET['id'];
    $id_user    = (int)$_SESSION['id_user'];
    $sql_check  = "SELECT id FROM job_apply 
                   WHERE id_jobpost = $id_jobpost 
                   AND id_user = $id_user";
    $res_check  = $conn->query($sql_check);
    $already_applied = ($res_check && $res_check->num_rows > 0);
}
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
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <!-- <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no"> -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
    <!-- Toastr -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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

    .single-job-post:last-child {
        border-bottom: 1px solid #e3e3e3;
    }

    .single-job-post {
        box-shadow: 0 0 6px 1px #ddd;
        display: flex;
        margin-bottom: 30px;
        padding: 10px;
        position: relative;
    }

    .img-icon {
        align-items: center;
        display: flex;
    }

    .address {
        padding: 10px;
        width: 100%;
        border-radius: 8px;
        transition: background 0.3s ease;
    }

    .address:hover {
        background: #f5f9ff;
    }



    .address a {
        text-decoration: none !important;
    }

    .button-box {

        align-items: flex-end;
        width: 115px;
    }

    a.button {
        border-radius: 5px;
        color: white;
        display: inline-block;
        font-family: "roboto sans-serif";
        font-size: 12px;
        line-height: 32px;
        overflow: hidden;
        padding: 0 23px;
        position: relative;
        text-transform: uppercase;
        z-index: 1;
        cursor: pointer;
        float: right;

    }

    .button-black {
        background: #00c0ef;
    }

    #search-box {
        position: relative;
        width: 100%;
        margin: 0;
    }

    #search-form {
        height: 50px;
        border: 1px solid #999;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        background-color: #fff;
        overflow: hidden;
        margin-left: 40px;
        margin-right: 40px;
    }

    #search-text {
        font-size: 14px;
        color: #ddd;
        border-width: 0;
        background: transparent;
    }

    #search-box input[type="text"] {
        width: 90%;
        padding: 15px 0 12px 1em;
        color: #333;
        outline: none;

    }

    #search-button {
        position: absolute;
        top: 0;
        right: 0;
        height: 50px;
        width: 80px;
        font-size: 14px;
        color: #fff;
        text-align: center;
        line-height: 42px;
        border-width: 0;
        background-color: #00c0ef;
        -webkit-border-radius: 0px 5px 5px 0px;
        -moz-border-radius: 0px 5px 5px 0px;
        border-radius: 0px 5px 5px 0px;
        cursor: pointer;
        margin-right: 40px;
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

    .dropdown:hover>.dropdown-menu,
    .dropdown-menu:hover {
        display: block;
    }

    .dropdown-menu {
        margin-top: 0;
        transition: opacity 0.2s ease;
    }

    /* Pagination Styles */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        padding: 20px 0;
        margin: 0 auto;
        list-style: none;
    }

    .pagination li {
        display: inline-block;
        margin: 5px 3px;
    }

    .pagination li a,
    .pagination li span {
        display: block;
        padding: 8px 12px;
        min-width: 40px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 4px;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
        background: #fff;
    }

    .pagination li a:hover {
        background: #00c0ef;
        color: #fff;
        border-color: #00c0ef;
    }

    .pagination li.active span {
        background: #00c0ef;
        color: #fff;
        border-color: #00c0ef;
    }

    .pagination li.disabled span {
        color: #ccc;
        cursor: not-allowed;
    }



    @media (max-width: 767px) {
        p {
            margin: 0 0 0px !important;
        }

        .navbar .dropdown-menu {
            margin-left: -4px !important;
        }

        #search-box {
            position: relative;
            width: 100%;
            margin: 0;
        }

        #search-form {
            height: 50px;
            border: 1px solid #999;
            -webkit-border-radius: 5px;
            -moz-border-radius: 5px;
            border-radius: 5px;
            background-color: #fff;
            overflow: hidden;
            margin-left: 15px;
            margin-right: 15px;
        }

        #search-text {
            font-size: 14px;
            color: #ddd;
            border-width: 0;
            background: transparent;
        }

        #search-box input[type="text"] {
            width: 90%;
            padding: 15px 0 12px 1em;
            color: #333;
            outline: none;

        }

        #search-button {
            position: absolute;
            top: 0;
            right: 0;
            height: 50px;
            width: 100px;
            font-size: 14px;
            color: #fff;
            text-align: center;
            line-height: 42px;
            border-width: 0;
            background-color: #3182fb;
            -webkit-border-radius: 0px 5px 5px 0px;
            -moz-border-radius: 0px 5px 5px 0px;
            border-radius: 0px 5px 5px 0px;
            cursor: pointer;
            margin-right: 10px;
        }

        .button-box {
            width: 80px;

        }

        a.button {
            border-radius: 5px;
            color: white;
            display: inline-block;
            font-family: "roboto sans-serif";
            font-size: 10px;
            line-height: 20px;
            overflow: hidden;
            padding: 0 12px;
            position: relative;
            text-transform: uppercase;
            z-index: 1;
            cursor: pointer;
            float: right;


        }

        .button-black {
            background: #9d87fb;
        }

        .address {
            /* padding-left: 5px; */
            width: 100%;
        }

        /* Pagination mobile styles */
        .pagination {
            padding: 15px 10px;
        }

        .pagination li {
            margin: 3px 2px;
        }

        .pagination li a,
        .pagination li span {
            padding: 6px 10px;
            min-width: 35px;
            font-size: 14px;
        }
    }

    .pagination>li:first-child>a,
    .pagination>li:last-child>a {

        height: auto !important;
        border-radius: 5px !important;

    }
</style>

<body class="theme-purple">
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

                            <li><a href="../blog_interview.php">Interview Tips</a></li>
                            <li><a href="../blog_hrarticles.php">HR Articles</a></li>
                            <li><a href="../contactus.php">Govt. Notification</a></li>
                            <li><a href="../contactus.php">Registration Form</a></li>
                            <li><a href="../contactus.php">Testimonials</a></li>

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
                            <div class="email"> <?php $a = $row['email'];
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

                    <li>
                        <a href="viewprofile.php">
                            <i class="material-icons">account_box</i>
                            <span>View Profile</span>
                        </a>
                    </li>

                    <li class="active">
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
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                        <h2 class="text-center col-blue hidden-xs">SEARCH JOBS</h2>
                        <h4 class="text-center col-blue visible-xs">SEARCH JOBS</h4>


                        <div id='search-box'>
                            <form action='/search' id='search-form' method='get' target='_top'>
                                <input id='search-text' name='q' placeholder='Search' type='text' />
                                <button id='search-button' type='submit'>
                                    <span>Search</span>
                                </button>
                            </form>
                        </div>
                        <br>

                        <div class="margin-bottom-20">
                            <?php

                            $limit = 5;

                            $sql = "SELECT COUNT(id_jobpost) AS id FROM job_post";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $total_records = $row['id'];
                                $total_pages = ceil($total_records / $limit);
                            } else {
                                $total_pages = 1;
                            }

                            ?>
                        </div>

                        <!-- Pagination at top -->
                        <div class="text-center">
                            <ul class="pagination text-center" id="pagination"></ul>
                        </div>

                        <div id="target-content">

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
                                <strong>© Copyright 2018.</strong> All Rights Reserved <a href="#">UDHYOG.com</a>
                            </div>

                        </footer>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- /.content-wrapper -->



    <!-- jQuery 3 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <!-- Pagination Plugin - Load early -->
    <script src="js/jquery.twbsPagination.min.js"></script>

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

    <script>
        function Pagination() {
            // Destroy existing pagination if it exists
            if ($("#pagination").data("twbs-pagination")) {
                $("#pagination").twbsPagination('destroy');
            }

            $("#pagination").twbsPagination({
                totalPages: <?php echo $total_pages; ?>,
                visible: 5,
                startPage: 1,
                initiateStartPageClick: true,
                onPageClick: function(e, page) {
                    e.preventDefault();
                    $("#target-content").html('<div class="text-center"><i class="material-icons" style="font-size:48px;">hourglass_empty</i><p>Loading...</p></div>');
                    $("#target-content").load("jobpagination.php?page=" + page);
                    //                     $("#target-content").load(
                    //     "jobpagination.php?page=" + page,
                    //     function (response) {
                    //         if ($.trim(response) === "") {
                    //             // No data on this page → go back one page
                    //             $("#pagination").twbsPagination('show', page - 1);
                    //         }
                    //     }
                    // );

                }
            });
        }
    </script>

    <script>
        $(document).ready(function() {
            // Wait for DOM to be fully loaded
            setTimeout(function() {
                Pagination();
            }, 100);
        });
    </script>

    <script>
        $("#search-button").on("click", function(e) {
            e.preventDefault();
            var searchResult = $("#search-text").val();
            var filter = "search-text";
            if (searchResult != "") {
                if ($("#pagination").data("twbs-pagination")) {
                    $("#pagination").twbsPagination('destroy');
                }
                Search(searchResult, filter);
            } else {
                if ($("#pagination").data("twbs-pagination")) {
                    $("#pagination").twbsPagination('destroy');
                }
                Pagination();
            }
        });
    </script>

    <script>
        $(".experienceSearch").on("click", function(e) {
            e.preventDefault();
            var searchResult = $(this).data("target");
            var filter = "experience";
            if (searchResult != "") {
                if ($("#pagination").data("twbs-pagination")) {
                    $("#pagination").twbsPagination('destroy');
                }
                Search(searchResult, filter);
            } else {
                if ($("#pagination").data("twbs-pagination")) {
                    $("#pagination").twbsPagination('destroy');
                }
                Pagination();
            }
        });
    </script>

    <script>
        $(".citySearch").on("click", function(e) {
            e.preventDefault();
            var searchResult = $(this).data("target");
            var filter = "city";
            if (searchResult != "") {
                if ($("#pagination").data("twbs-pagination")) {
                    $("#pagination").twbsPagination('destroy');
                }
                Search(searchResult, filter);
            } else {
                if ($("#pagination").data("twbs-pagination")) {
                    $("#pagination").twbsPagination('destroy');
                }
                Pagination();
            }
        });
    </script>

    <script>
        function Search(val, filter) {

            val = encodeURIComponent(val);

            // Destroy pagination
            if ($("#pagination").data("twbs-pagination")) {
                $("#pagination").twbsPagination('destroy');
            }

            // Show searching loader
            $("#target-content").html(
                '<div class="text-center"><i class="material-icons" style="font-size:48px;">search</i><p>Searching...</p></div>'
            );

            // Load first page of search result
            $("#target-content").load(
                "search.php?page=1&search=" + val + "&filter=" + filter
            );
        }
    </script>


    <!-- Modern UI Interactions - Load last to avoid conflicts -->
    <script>
        // Wrap modern UI to avoid conflicts with pagination
        if (typeof modernUIInteractions === 'undefined') {
            var modernUIInteractions = true;
        }
    </script>
    <script src="../js/modern-ui-interactions.js"></script>
    <!-- <?php
$stmt_slug = $conn->prepare("SELECT description FROM job_post WHERE id_jobpost = ?");
$stmt_slug->bind_param("i", $job_id);
$stmt_slug->execute();
$res_slug = $stmt_slug->get_result();
$slug_row = $res_slug->fetch_assoc();
$clean_desc = $slug_row ? strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', trim(substr(strip_tags(stripcslashes($slug_row['description'])), 0, 50)))) : '';
$clean_desc = trim($clean_desc, '-');
$clean_slug = $clean_desc . '-' . $job_id;
?>
<script>
if (window.history && window.history.replaceState) {
    var cleanUrl = window.location.protocol + '//' + window.location.host + '/udhyog-master/user/view-job-post.php?job=<?php echo $clean_slug; ?>';
    window.history.replaceState(null, '', cleanUrl);
}
</script> -->
</body>

</html>