<?php

//To Handle Session Variables on This Page
session_start();

//If user Not logged in then redirect them back to homepage. 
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
<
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
                margin-left: -4px !important;
            }
        }

        .custom-select-wrapper {
            position: relative;
        }

        .custom-select {
            appearance: none;
            /* remove default arrow */
            -webkit-appearance: none;
            -moz-appearance: none;

            padding-right: 45px;
            /* space for arrow */
            height: 50px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
            cursor: pointer;
        }

        /* Custom arrow */
        .custom-select-wrapper::after {
            content: "▾";
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #555;
            pointer-events: none;
            /* allows clicking select */
        }

        /* Hover + focus UI */
        .custom-select:hover {
            border-color: #2196f3;
        }

        .custom-select:focus {
            border-color: #2196f3;
            box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.15);
        }

        .language-card {
            background: #fff;
            /* border: 1px solid #e0e0e0;
            border-radius: 10px; */
            padding: 20px 15px;
            margin-bottom: 20px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 600;
            color: #666;
            margin-bottom: 6px;
            display: block;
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

        .skill-pills {
            display: flex;
            gap: 4px;
            /* justify-content: center; */
            align-items: center;
        }

        .skill-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 20px;
            border: 1px solid #cfcfcf;
            cursor: pointer;
            font-size: 14px;
            background: #f9f9f9;
            color: #333;
            transition: all 0.2s ease;
        }

        /* Hide default checkbox */
        .skill-pill input {
            display: none;
        }

        /* Checked state */
        .skill-pill input:checked+span,
        .skill-pill input:checked {
            background: transparent;
        }

        /* Trick: use :has() for modern browsers */
        .skill-pill:has(input:checked) {
            background: #2196f3;
            color: #fff;
            border-color: #2196f3;
        }

        /* Hover */
        .skill-pill:hover {
            border-color: #2196f3;
        }

        /* Buttons */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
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

                            <!--<li class="dropdown">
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
                    <ul class="list">
                        <div class="progress">
                            <div class="progress-bar progress-bar-info progress-bar-striped active" role="progressbar" aria-valuenow="20" aria-valuemin="0"
                                aria-valuemax="100" style="width:<?php echo $xx; ?>%">
                                <span class="sr-only"><?php echo $xx; ?>% Complete (success)</span> <?php echo $xx; ?>%
                            </div>
                        </div>
                        <li>
                            <a href="../index.php">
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
                        <div class="card" style="padding: 20px;">
                            <div class="header">
                                <h2 class="col-blue">Add Languages</h2>
                            </div>
                                                      <div class="body">
                                <form method="post" action="addlang.php">
                                    <div id="language-rows-container">
                                        <div class="row clearfix language-card">
                                            <div class="col-sm-4">
                                                <label class="field-label">Language</label>
                                                <div class="form-group custom-select-wrapper">
                                                    <select class="form-control custom-select" name="language[]" required>
                                                        <option value="">-- Select language --</option>
                                                        <?php
                                                        $sql = "SELECT * from languages";
                                                        $result = $conn->query($sql);
                                                        while ($row = $result->fetch_assoc()) {
                                                            echo "<option value='{$row['langname']}'>{$row['langname']}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-sm-4">
                                                <label class="field-label">Skills</label>
                                                <div class="skill-pills">
                                                    <label class="skill-pill">
                                                        <input type="checkbox" name="reading[0]" value="1"> Read
                                                    </label>
                                                    <label class="skill-pill">
                                                        <input type="checkbox" name="writing[0]" value="1"> Write
                                                    </label>
                                                    <label class="skill-pill">
                                                        <input type="checkbox" name="speak[0]" value="1"> Speak
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="col-sm-4">
                                                <label class="field-label">Proficiency</label>
                                                <div class="form-group custom-select-wrapper">
                                                    <select class="form-control custom-select" name="proficiency[]" required>
                                                        <option value="">-- Select level --</option>
                                                        <option>Beginner</option>
                                                        <option>Proficient</option>
                                                        <option>Expert</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Buttons inside form but outside rows container - properly contained -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="pull-right">
                                                    <div class="btn-box">
                                                        <button class="cancel-btn waves-effect" onclick="javascript:history.back();return false;" type="button">CANCEL</button>
                                                        <button type="button" class="cancel-btn waves-effect" onclick="addLanguageRow()">+ ADD</button>
                                                        <button class="save-btn waves-effect" type="submit">SAVE</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script src="plugins/jquery/jquery.min.js"></script>

        <!-- Bootstrap Core Js -->
        <script src="plugins/bootstrap/js/bootstrap.js"></script>

        <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>
        <!-- Waves Effect Plugin Js -->
        <script src="plugins/node-waves/waves.js"></script>

        <!-- Custom Js -->
        <script src="js/admin.js"></script>
        <script src="js/pages/index.js"></script>
        <!-- Demo Js -->
        <script src="js/demo.js"></script>
        <script>
function addLanguageRow() {
    const container = document.getElementById('language-rows-container');
    const rowCount = container.querySelectorAll('.language-card').length; // next index
    const clone = container.querySelector('.language-card').cloneNode(true);

    // Reset values
    clone.querySelectorAll('select').forEach(s => s.value = '');
    clone.querySelectorAll('input[type="checkbox"]').forEach(cb => {
        cb.checked = false;
        // Update name to use the new row index
        const baseName = cb.name.replace(/\[\d+\]/, '');
        cb.name = `${baseName}[${rowCount}]`;
    });

    // Also update select names
    clone.querySelectorAll('select').forEach(s => {
        const baseName = s.name.replace(/\[\]/, '').replace(/\[\d+\]/, '');
        s.name = `${baseName}[${rowCount}]`;
    });

    container.appendChild(clone);
}
</script>
    </body>


    </html>