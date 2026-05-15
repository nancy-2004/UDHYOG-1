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

    <!-- Colorpicker Css -->
    <link href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.css" rel="stylesheet" />

    <!-- Dropzone Css -->
    <link href="plugins/dropzone/dropzone.css" rel="stylesheet">

    <!-- Multi Select Css -->
    <link href="plugins/multi-select/css/multi-select.css" rel="stylesheet">

    <!-- Bootstrap Spinner Css -->
    <link href="plugins/jquery-spinner/css/bootstrap-spinner.css" rel="stylesheet">

    <!-- Bootstrap Tagsinput Css -->
    <link href="plugins/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet">

    <!-- Bootstrap Select Css -->
    <link href="plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />

    <!-- noUISlider Css -->
    <link href="plugins/nouislider/nouislider.min.css" rel="stylesheet" />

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
                            <ul class="menu">
                                <li><a href="../blog_interview.php">Interview Tips</a></li>
                                <li><a href="../blog_hrarticles.php">HR Articles</a></li>
                                <li><a href="../contactus.php">Govt. Notification</a></li>
                                <li><a href="../contactus.php">Registration Form</a></li>
                                <li><a href="../contactus.php">Testimonials</a></li>
                            </ul>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">VAS<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <ul class="menu">
                                <li><a href="../brand.php">Branding / Advertisement</a></li>
                                <li><a href="../contactus.php">Campus Interview</a></li>
                                <li><a href="../contactus.php">Internship</a></li>
                                <li><a href="../contactus.php">Educational Trust</a></li>
                                <li><a href="../contactus.php">CSR Activities</a></li>
                            </ul>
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
                            <li><a href="../uploads/resume/<?php echo $row['resume']; ?>" download="MyUploadedResume"><i class="material-icons">book</i><span>My Resume</span> <i class="material-icons  col-blue">file_download</i>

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
            <h2>EDUCATION DETAILS</h2>

            <!-- Advanced Select -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card" style="padding: 20px;">
                        <div class="header">
                            <h2 class="col-blue">Add Education</h2>
                        </div>
                        <div class="body">
                            <form method="post" action="add_edu.php">
                                <div class="row clearfix" style="margin-top: 10px;">
                                    <div class="col-lg-12 col-md-6 col-sm-12 col-xs-12">
                              <div class="form-group">
    <p><b>Course</b></p>
    <select class="form-control chosen-select" name="course" id="course">
										<option value="-">Select Qualification</option>
										<option value="8th/10th/12th pass">8th/10th/12th pass</option>
										<option value="Graduation Not Required">Graduation Not Required</option>
										<option value="Any Graduate- Any Specialization">Any Graduate- Any Specialization</option>

										<optgroup label="B.A Specialization">
											<option value="B.A - Arts&amp;Humanities">B.A - Arts&amp;Humanities</option>
											<option value="B.A - Communication">B.A - Communication</option>
											<option value="B.A - Economics">B.A - Economics</option>
											<option value="B.A - English">B.A - English</option>
											<option value="B.A - Film">B.A - Film</option>
											<option value="B.A - Fine Arts">B.A - Fine Arts</option>
											<option value="B.A - Hindi">B.A - Hindi</option>
											<option value="B.A - History">B.A - History</option>
											<option value="B.A - Hotel Management">B.A - Hotel Management</option>
											<option value="B.A - Journalism">B.A - Journalism</option>
											<option value="B.A - Pass Course">B.A - Pass Course</option>
											<option value="B.A - Political Science">B.A - Political Science</option>
											<option value="B.A - PR/Advertising">B.A - PR/Advertising</option>
											<option value="B.A - Psychology">B.A - Psychology</option>
											<option value="B.A - Sanskrit">B.A - Sanskrit</option>
											<option value="B.A - Sociology">B.A - Sociology</option>
											<option value="B.A - Statistics">B.A - Statistics</option>
											<option value="B.A - Vocational Course">B.A - Vocational Course</option>
											<option value="B.A - Other Specialization">B.A - Other Specialization</option>
											<option value="B.Arch - Architecture">B.Arch - Architecture</option>
											<option value="B.B.A/B.M.S -Management">B.B.A/B.M.S -Management</option>
										</optgroup>

										<optgroup label="B.Com - Specialization">
											<option value="B.Com -Commerce">B.Com -Commerce</option>
										</optgroup>

										<optgroup label="B.Des - Specialization">
											<option value="B.Des - Any Specialization">B.Des - Any Specialization</option>
											<option value="B.Des - Animation Film Design">B.Des - Animation Film Design</option>
											<option value="B.Des - Ceramic &amp; Glass Design">B.Des - Ceramic &amp; Glass Design</option>
											<option value="B.Des - Exhibition Design">B.Des - Exhibition Design</option>
											<option value="B.Des - Film and Video Communication">B.Des - Film and Video Communication</option>
											<option value="B.Des - Furniture Design">B.Des - Furniture Design</option>
											<option value="B.Des - Graphic Design">B.Des - Graphic Design</option>
											<option value="B.Des - Product Design">B.Des - Product Design</option>
											<option value="B.Des - Textile Design">B.Des - Textile Design</option>
											<option value="B.Des - Other">B.Des - Other</option>
										</optgroup>

										<optgroup label="B.Ed - Specialization">
											<option value="B.Ed - Education">B.Ed - Education</option>
										</optgroup>

										<optgroup label="B.El.Ed - Specialization">
											<option value="B.El.Ed - Any Specialization">B.El.Ed - Any Specialization</option>
											<option value="B.El.Ed - Elementary Education">B.El.Ed - Elementary Education</option>
											<option value="B.El.Ed - Other">B.El.Ed - Other</option>
										</optgroup>

										<optgroup label="B.P.Ed - Specialization">
											<option value="B.P.Ed - Any Specialization">B.P.Ed - Any Specialization</option>
											<option value="B.P.Ed - Physical Education">B.P.Ed - Physical Education</option>
											<option value="B.P.Ed - Other">B.P.Ed - Other</option>
										</optgroup>

										<optgroup label="B.Pharma - Specialization">
											<option value="B.Pharma - Pharmacy">B.Pharma - Pharmacy</option>
										</optgroup>

										<optgroup label="B.Sc - Specialization">
											<option value="B.Sc - Any Specialization">B.Sc - Any Specialization</option>
											<option value="B.Sc - Agriculture">B.Sc - Agriculture</option>
											<option value="B.Sc - Anthropology">B.Sc - Anthropology</option>
											<option value="B.Sc - Bio-Chemistry">B.Sc - Bio-Chemistry</option>
											<option value="B.Sc - Biology">B.Sc - Biology</option>
											<option value="B.Sc - Botany">B.Sc - Botany</option>
											<option value="B.Sc - Chemistry">B.Sc - Chemistry</option>
											<option value="B.Sc - Computers">B.Sc - Computers</option>
											<option value="B.Sc - Dairy Technology">B.Sc - Dairy Technology</option>
											<option value="B.Sc - Electronics">B.Sc - Electronics</option>
											<option value="B.Sc - Environmental science">B.Sc - Environmental science</option>
											<option value="B.Sc - Food Technology">B.Sc - Food Technology</option>
											<option value="B.Sc - Geology">B.Sc - Geology</option>
											<option value="B.Sc - Home science">B.Sc - Home science</option>
											<option value="B.Sc - Hospitality and Hotel Management">B.Sc - Hospitality and Hotel Management</option>
											<option value="B.Sc - Maths">B.Sc - Maths</option>
											<option value="B.Sc - Microbiology">B.Sc - Microbiology</option>
											<option value="B.Sc - Nursing">B.Sc - Nursing</option>
											<option value="B.Sc - Optometry">B.Sc - Optometry</option>
											<option value="B.Sc - Physics">B.Sc - Physics</option>
											<option value="B.Sc - Statistics">B.Sc - Statistics</option>
											<option value="B.Sc - Zoology">B.Sc - Zoology</option>
											<option value="B.Sc - General">B.Sc - General</option>
											<option value="B.Sc - Other Specialization">B.Sc - Other Specialization</option>
										</optgroup>

										<optgroup label="B.Tech/B.E - Specialization">
											<option value="B.Tech/B.E - Any Specialization">B.Tech/B.E - Any Specialization</option>
											<option value="B.Tech/B.E - Aerospace Engineering">B.Tech/B.E - Aerospace Engineering</option>
											<option value="B.Tech/B.E - Aeronautical">B.Tech/B.E - Aeronautical</option>
											<option value="B.Tech/B.E - Agricultural Engineering">B.Tech/B.E - Agricultural Engineering</option>
											<option value="B.Tech/B.E - Artificial Intelligence">B.Tech/B.E - Artificial Intelligence</option>
											<option value="B.Tech/B.E - Artificial Intelligence And Data Science">B.Tech/B.E - Artificial Intelligence And Data Science</option>
											<option value="B.Tech/B.E - Artificial Intelligence And Machine Learning">B.Tech/B.E - Artificial Intelligence And Machine Learning</option>
											<option value="B.Tech/B.E - Bio-Chemistry/Bio-Technology">B.Tech/B.E - Bio-Chemistry/Bio-Technology</option>
											<option value="B.Tech/B.E - Biomedical Engineering">B.Tech/B.E - Biomedical Engineering</option>
											<option value="B.Tech/B.E - Chemical">B.Tech/B.E - Chemical</option>
											<option value="B.Tech/B.E - Civil">B.Tech/B.E - Civil</option>
											<option value="B.Tech/B.E - Computer Science and Engineering (CSE)">B.Tech/B.E - Computer Science and Engineering (CSE)</option>
											<option value="B.Tech/B.E - Cyber Security">B.Tech/B.E - Cyber Security</option>
											<option value="B.Tech/B.E - Data Science">B.Tech/B.E - Data Science</option>
											<option value="B.Tech/B.E - Electrical">B.Tech/B.E - Electrical</option>
											<option value="B.Tech/B.E - Electrical and Electronics Engineering (EEE)">B.Tech/B.E - Electrical and Electronics Engineering (EEE)</option>
											<option value="B.Tech/B.E - Electronics and Communication Engineering (ECE)">B.Tech/B.E - Electronics and Communication Engineering (ECE)</option>
											<option value="B.Tech/B.E - Information Technology">B.Tech/B.E - Information Technology</option>
											<option value="B.Tech/B.E - Mechanical Engineering">B.Tech/B.E - Mechanical Engineering</option>
											<option value="B.Tech/B.E - Mechatronics">B.Tech/B.E - Mechatronics</option>
											<option value="B.Tech/B.E - Metallurgical Engineering">B.Tech/B.E - Metallurgical Engineering</option>
											<option value="B.Tech/B.E - Robotics and Automation Engineering">B.Tech/B.E - Robotics and Automation Engineering</option>
											<option value="B.Tech/B.E - Other Specialization">B.Tech/B.E - Other Specialization</option>
										</optgroup>

										<optgroup label="BCA - Specialization">
											<option value="BCA - Computers">BCA - Computers</option>
										</optgroup>

										<optgroup label="BDS - Specialization">
											<option value="BDS - Dentistry">BDS - Dentistry</option>
										</optgroup>

										<optgroup label="BHM - Specialization">
											<option value="BHM- Hotel Management">BHM- Hotel Management</option>
										</optgroup>

										<optgroup label="BHMS - Specialization">
											<option value="BHMS - Any Specialization">BHMS - Any Specialization</option>
											<option value="BHMS - Homeopathy">BHMS - Homeopathy</option>
											<option value="BHMS - Other">BHMS - Other</option>
										</optgroup>

										<optgroup label="BAMS - Specialization">
											<option value="BAMS - Any Specialization">BAMS - Any Specialization</option>
											<option value="BAMS - Ayurveda">BAMS - Ayurveda</option>
											<option value="BAMS - Other">BAMS - Other</option>
										</optgroup>

										<optgroup label="BVSC - Specialization">
											<option value="BVSC - Veterinary Science">BVSC - Veterinary Science</option>
										</optgroup>

										<optgroup label="MBBS - Specialization">
											<option value="MBBS - Medicine">MBBS - Medicine</option>
										</optgroup>

										<optgroup label="LLB - Specialization">
											<option value="LLB - Law">LLB - Law</option>
										</optgroup>

										<optgroup label="BFA - Specialization">
											<option value="BFA - Any Specialization">BFA - Any Specialization</option>
											<option value="BFA - Art History">BFA - Art History</option>
											<option value="BFA - Painting">BFA - Painting</option>
											<option value="BFA - Printmaking">BFA - Printmaking</option>
											<option value="BFA - Sculpture">BFA - Sculpture</option>
											<option value="BFA - Visual Communication">BFA - Visual Communication</option>
											<option value="BFA - Other">BFA - Other</option>
										</optgroup>

										<optgroup label="Diploma - Specialization">
											<option value="Diploma - Any Specialization">Diploma - Any Specialization</option>
											<option value="Diploma - Architecture">Diploma - Architecture</option>
											<option value="Diploma - Chemical">Diploma - Chemical</option>
											<option value="Diploma - Civil">Diploma - Civil</option>
											<option value="Diploma - Computers">Diploma - Computers</option>
											<option value="Diploma - Electrical">Diploma - Electrical</option>
											<option value="Diploma - Electronics/Telecommunication">Diploma - Electronics/Telecommunication</option>
											<option value="Diploma - Engineering">Diploma - Engineering</option>
											<option value="Diploma - Fashion Designing/Other Designing">Diploma - Fashion Designing/Other Designing</option>
											<option value="Diploma - Hotel Management">Diploma - Hotel Management</option>
											<option value="Diploma - Management">Diploma - Management</option>
											<option value="Diploma - Mechanical">Diploma - Mechanical</option>
											<option value="Diploma - Other Specialization">Diploma - Other Specialization</option>
										</optgroup>

										<optgroup label="Other Graduate Specialization">
											<option value="Other Graduate Specialization">Other Graduate Specialization</option>
										</optgroup>

										<optgroup label="MBA/PGDM Specialization">
											<option value="MBA/PGDM - Any Specialization">MBA/PGDM - Any Specialization</option>
											<option value="MBA/PGDM - Finance">MBA/PGDM - Finance</option>
											<option value="MBA/PGDM - HR/Industrial Relations">MBA/PGDM - HR/Industrial Relations</option>
											<option value="MBA/PGDM - Information Technology">MBA/PGDM - Information Technology</option>
											<option value="MBA/PGDM - International Business">MBA/PGDM - International Business</option>
											<option value="MBA/PGDM - Marketing">MBA/PGDM - Marketing</option>
											<option value="MBA/PGDM - Other Management">MBA/PGDM - Other Management</option>
										</optgroup>

										<optgroup label="MCA Specialization">
											<option value="MCA - Computers">MCA - Computers</option>
										</optgroup>

										<optgroup label="M.Tech Specialization">
											<option value="M.Tech - Any Specialization">M.Tech - Any Specialization</option>
											<option value="M.Tech - Chemical">M.Tech - Chemical</option>
											<option value="M.Tech - Civil">M.Tech - Civil</option>
											<option value="M.Tech - Computers">M.Tech - Computers</option>
											<option value="M.Tech - Electrical">M.Tech - Electrical</option>
											<option value="M.Tech - Electronics/Telecommunication">M.Tech - Electronics/Telecommunication</option>
											<option value="M.Tech - Mechanical">M.Tech - Mechanical</option>
											<option value="M.Tech - Other Engineering">M.Tech - Other Engineering</option>
										</optgroup>

										<optgroup label="M.Sc Specialization">
											<option value="M.Sc - Any Specialization">M.Sc - Any Specialization</option>
											<option value="M.Sc - Agriculture">M.Sc - Agriculture</option>
											<option value="M.Sc - Bio-Chemistry">M.Sc - Bio-Chemistry</option>
											<option value="M.Sc - Biology">M.Sc - Biology</option>
											<option value="M.Sc - Biotechnology">M.Sc - Biotechnology</option>
											<option value="M.Sc - Chemistry">M.Sc - Chemistry</option>
											<option value="M.Sc - Computers">M.Sc - Computers</option>
											<option value="M.Sc - Electronics">M.Sc - Electronics</option>
											<option value="M.Sc - Environmental science">M.Sc - Environmental science</option>
											<option value="M.Sc - Maths">M.Sc - Maths</option>
											<option value="M.Sc - Microbiology">M.Sc - Microbiology</option>
											<option value="M.Sc - Nursing">M.Sc - Nursing</option>
											<option value="M.Sc - Physics">M.Sc - Physics</option>
											<option value="M.Sc - Statistics">M.Sc - Statistics</option>
											<option value="M.Sc - Zoology">M.Sc - Zoology</option>
											<option value="M.Sc - Other">M.Sc - Other</option>
										</optgroup>

										<optgroup label="M.A Specialization">
											<option value="M.A - Any Specialization">M.A - Any Specialization</option>
											<option value="M.A - Economics">M.A - Economics</option>
											<option value="M.A - English">M.A - English</option>
											<option value="M.A - Hindi">M.A - Hindi</option>
											<option value="M.A - History">M.A - History</option>
											<option value="M.A - Journalism">M.A - Journalism</option>
											<option value="M.A - Political Science">M.A - Political Science</option>
											<option value="M.A - Psychology">M.A - Psychology</option>
											<option value="M.A - Sociology">M.A - Sociology</option>
											<option value="M.A - Other">M.A - Other</option>
										</optgroup>

										<optgroup label="M.Com Specialization">
											<option value="M.Com - Commerce">M.Com - Commerce</option>
										</optgroup>

										<optgroup label="M.Ed Specialization">
											<option value="M.Ed - Education">M.Ed - Education</option>
										</optgroup>

										<optgroup label="M.Pharma Specialization">
											<option value="M.Pharma - Pharmacy">M.Pharma - Pharmacy</option>
										</optgroup>

										<optgroup label="MDS Specialization">
											<option value="MDS - Any Specialization">MDS - Any Specialization</option>
											<option value="MDS - Dentistry">MDS - Dentistry</option>
											<option value="MDS - Other">MDS - Other</option>
										</optgroup>

										<optgroup label="M.S/M.D Specialization">
											<option value="M.S/M.D - Any Specialization">M.S/M.D - Any Specialization</option>
											<option value="M.S/M.D - Anaesthesiology">M.S/M.D - Anaesthesiology</option>
											<option value="M.S/M.D - Dermatology">M.S/M.D - Dermatology</option>
											<option value="M.S/M.D - ENT">M.S/M.D - ENT</option>
											<option value="M.S/M.D - General Surgery">M.S/M.D - General Surgery</option>
											<option value="M.S/M.D - Gyneocology">M.S/M.D - Gyneocology</option>
											<option value="M.S/M.D - Nephrology">M.S/M.D - Nephrology</option>
											<option value="M.S/M.D - Neurology">M.S/M.D - Neurology</option>
											<option value="M.S/M.D - Oncology">M.S/M.D - Oncology</option>
											<option value="M.S/M.D - Orthopaedic">M.S/M.D - Orthopaedic</option>
											<option value="M.S/M.D - Pathology">M.S/M.D - Pathology</option>
											<option value="M.S/M.D - Pediatrics">M.S/M.D - Pediatrics</option>
											<option value="M.S/M.D - Psychiatry">M.S/M.D - Psychiatry</option>
											<option value="M.S/M.D - Radiology">M.S/M.D - Radiology</option>
											<option value="M.S/M.D - Other">M.S/M.D - Other</option>
										</optgroup>

										<optgroup label="M.Ch Specialization">
											<option value="M.Ch - Any Specialization">M.Ch - Any Specialization</option>
											<option value="M.Ch - Neuro Surgery">M.Ch - Neuro Surgery</option>
											<option value="M.Ch - Oncology">M.Ch - Oncology</option>
											<option value="M.Ch - Pediatric Surgery">M.Ch - Pediatric Surgery</option>
											<option value="M.Ch - Urology">M.Ch - Urology</option>
											<option value="M.Ch - Other">M.Ch - Other</option>
										</optgroup>

										<optgroup label="LLM Specialization">
											<option value="LLM - Law">LLM - Law</option>
										</optgroup>

										<optgroup label="MFA Specialization">
											<option value="MFA - Any Specialization">MFA - Any Specialization</option>
											<option value="MFA - Printmaking">MFA - Printmaking</option>
											<option value="MFA - Sculpture">MFA - Sculpture</option>
											<option value="MFA - Visual Communication">MFA - Visual Communication</option>
											<option value="MFA - Other">MFA - Other</option>
										</optgroup>

										<optgroup label="PG Diploma Specialization">
											<option value="PG Diploma - Any Specialization">PG Diploma - Any Specialization</option>
											<option value="PG Diploma - Computers">PG Diploma - Computers</option>
											<option value="PG Diploma - Electrical">PG Diploma - Electrical</option>
											<option value="PG Diploma - Electronics">PG Diploma - Electronics</option>
											<option value="PG Diploma - Mechanical">PG Diploma - Mechanical</option>
											<option value="PG Diploma - Other">PG Diploma - Other</option>
										</optgroup>

										<optgroup label="Any PG Course">
											<option value="Any PG Couse - Any Specialization">Any PG Course - Any Specialization</option>
										</optgroup>

										<optgroup label="Post Graduation Not Required">
											<option value="Post Graduation - None">Post Graduation - None</option>
										</optgroup>

										<optgroup label="CA Specialization">
											<option value="CA">CA</option>
											<option value="CA - First Attempt">CA - First Attempt</option>
											<option value="CA - Pursuing">CA - Pursuing</option>
											<option value="CA - Second Attempt">CA - Second Attempt</option>
										</optgroup>

										<optgroup label="CS Specialization">
											<option value="CS">CS</option>
										</optgroup>

										<optgroup label="ICWA Specialization">
											<option value="ICWA - ICWA (CMA)">ICWA - ICWA (CMA)</option>
										</optgroup>

										<optgroup label="Integrated PG Specialization">
											<option value="Integrated PG - Any Specialization">Integrated PG - Any Specialization</option>
											<option value="Integrated PG - Management">Integrated PG - Management</option>
											<option value="Integrated PG - Other">Integrated PG - Other</option>
										</optgroup>

										<optgroup label="Ph.D Specialization">
											<option value="Ph.D - Any Specialization">Ph.D - Any Specialization</option>
											<option value="Ph.D - Agriculture">Ph.D - Agriculture</option>
											<option value="Ph.D - Chemistry">Ph.D - Chemistry</option>
											<option value="Ph.D - Civil">Ph.D - Civil</option>
											<option value="Ph.D - Computers">Ph.D - Computers</option>
											<option value="Ph.D - Economics">Ph.D - Economics</option>
											<option value="Ph.D - Electrical">Ph.D - Electrical</option>
											<option value="Ph.D - Law">Ph.D - Law</option>
											<option value="Ph.D - Maths">Ph.D - Maths</option>
											<option value="Ph.D - Mechanical">Ph.D - Mechanical</option>
											<option value="Ph.D - Medicine">Ph.D - Medicine</option>
											<option value="Ph.D - Microbiology">Ph.D - Microbiology</option>
											<option value="Ph.D - Physics">Ph.D - Physics</option>
											<option value="Ph.D - Psychology">Ph.D - Psychology</option>
											<option value="Ph.D - Other">Ph.D - Other</option>
										</optgroup>

										<optgroup label="M.Phil. Specialization">
											<option value="M.Phil. - Any Specialization">M.Phil. - Any Specialization</option>
											<option value="M.Phil. - Chemistry">M.Phil. - Chemistry</option>
											<option value="M.Phil. - Computers">M.Phil. - Computers</option>
											<option value="M.Phil. - Economics">M.Phil. - Economics</option>
											<option value="M.Phil. - English">M.Phil. - English</option>
											<option value="M.Phil. - Maths">M.Phil. - Maths</option>
											<option value="M.Phil. - Physics">M.Phil. - Physics</option>
											<option value="M.Phil. - Other">M.Phil. - Other</option>
										</optgroup>

										<optgroup label="Any Doctorate">
											<option value="Any Doctorate - Any Specialization">Any Doctorate - Any Specialization</option>
										</optgroup>

										<optgroup label="Other Doctorate Specialization">
											<option value="Other Doctorate">Other Doctorate</option>
										</optgroup>
									</select>
</div>
<!-- <div class="form-group" id="specialization5" style="display:none;">
    <label>Specialization</label>
    <input type="text" class="form-control" 
           id="specInput"
           name="specialization_input"
           placeholder="Specialization (Ex: Computer Science)">
</div> -->


                                        <div class="form-group" id="univ">
                                            <p>
                                                <b>University / Institution</b>
                                            </p>
                                            <select class="form-control show-tick" id="university" name="university">
                                                <option value="">-- Please select --</option>
                                                <?php
                                                $sql = "SELECT univid,universityname from universityname";
                                                $result = $conn->query($sql);

                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo '<option value="' . $row['universityname'] . '">' . $row['universityname'] . '</option>';
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>
                                        <div class="form-group" id="specialization2">
                                            <div class="form-line">

                                                <input type="text" class="form-control" placeholder="Enter University/Institute Name" name="univ_name">
                                            </div>
                                        </div>
                                        <div class="form-group" id="specialization3">
                                            <div class="form-line">

                                                <input type="text" class="form-control" placeholder="Enter course Name" name="course_name">
                                            </div>
                                        </div>
                                        <div class="form-group" id="specialization4">
                                            <div class="form-line">
                                                <input type="text" class="form-control" placeholder="Enter University/Institute Name" name="ins_name">
                                            </div>
                                        </div>
                                        <div class="form-group" id="boardd">
                                            <p>
                                                <b>Board</b>
                                            </p>
                                            <select class="form-control show-tick" name="board">
                                                <option value="">-- Please select --</option>
                                                <?php
                                                $sql = "SELECT * from board";
                                                $result = $conn->query($sql);

                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo "<option value='" . $row['boardname'] . "' data-id='" . $row['boardid'] . "'>" . $row['boardname'] . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <p>
                                                <b>Type</b>
                                            </p>
                                            <select class="form-control show-tick" name="coursetype" required>
                                                <option value="">-- Please select --</option>
                                                <option select="">Select</option>
                                                <option select="fulltime">Full Time</option>
                                                <option select="parttime">Part Time</option>
                                                <option select="freelancer">Correspondence/Distance learning</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <p>
                                                <b>Year Of Passing</b>
                                            </p>
                                            <select class="form-control show-tick" name="yop" required>
                                                <option value="-">select</option>
                                                <?php


                                                for ($i = 1955; $i <= date('Y'); $i++) {
                                                    echo '<option value=' . $i . '>' . $i . '</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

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
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>


    </section>

    <!-- Jquery Core Js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
    <!-- Bootstrap Core Js -->
    <script src="plugins/bootstrap/js/bootstrap.js"></script>


    <!-- Slimscroll Plugin Js -->
    <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Bootstrap Colorpicker Js -->
    <script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.js"></script>

    <!-- Dropzone Plugin Js -->
    <script src="plugins/dropzone/dropzone.js"></script>

    <!-- Input Mask Plugin Js -->
    <script src="plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

    <!-- Jquery Spinner Plugin Js -->
    <script src="plugins/jquery-spinner/js/jquery.spinner.js"></script>

    <!-- Bootstrap Tags Input Plugin Js -->
    <script src="plugins/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>

    <!-- noUISlider Plugin Js -->
    <script src="plugins/nouislider/nouislider.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="plugins/node-waves/waves.js"></script>

    <!-- Custom Js -->
    <script src="js/admin.js"></script>
    <script src="js/pages/forms/advanced-form-elements.js"></script>

    <!-- Demo Js -->
    <script src="js/demo.js"></script>
    <script>

$(document).ready(function() {
    $("#boardd").hide();
    $("#univ").hide();
    $("#specialization2").hide();
    $("#specialization3").hide();
    $("#specialization4").hide();

    $("#course").change(function() {
        var val = $(this).val().toLowerCase();

        // Show university for degree/PG courses
        if (val.indexOf("b.a") === 0 || val.indexOf("b.sc") === 0 || 
            val.indexOf("b.tech") === 0 || val.indexOf("b.com") === 0 ||
            val.indexOf("bca") === 0 || val.indexOf("bba") === 0 ||
            val.indexOf("b.b.a") === 0 || val.indexOf("mba") === 0 ||
            val.indexOf("m.a") === 0 || val.indexOf("m.sc") === 0 ||
            val.indexOf("m.tech") === 0 || val.indexOf("m.com") === 0 ||
            val.indexOf("mca") === 0 || val.indexOf("m.phil") === 0 ||
            val.indexOf("ph.d") === 0 || val.indexOf("mbbs") === 0 ||
            val.indexOf("bds") === 0 || val.indexOf("llb") === 0 ||
            val.indexOf("llm") === 0 || val.indexOf("b.arch") === 0 ||
            val.indexOf("b.ed") === 0 || val.indexOf("m.ed") === 0 ||
            val.indexOf("b.pharma") === 0 || val.indexOf("m.pharma") === 0 ||
            val.indexOf("pg diploma") === 0 || val.indexOf("any pg") === 0 ||
            val.indexOf("any graduate") === 0 || val.indexOf("integrated pg") === 0 ||
            val.indexOf("mfa") === 0 || val.indexOf("bfa") === 0 ||
            val.indexOf("bhm") === 0 || val.indexOf("bams") === 0 ||
            val.indexOf("bhms") === 0 || val.indexOf("bvsc") === 0 ||
            val.indexOf("mds") === 0 || val.indexOf("m.s") === 0 ||
            val.indexOf("m.ch") === 0 || val.indexOf("b.des") === 0 ||
            val.indexOf("b.el.ed") === 0 || val.indexOf("b.p.ed") === 0 ||
            val.indexOf("ca") === 0 || val.indexOf("cs") === 0 ||
            val.indexOf("icwa") === 0) {
            $("#univ").show();
            $("#boardd").show();

        // Show board for school-level
        } else if (val.indexOf("8th") === 0 || val.indexOf("diploma") === 0) {
            $("#boardd").show();
            $("#univ").hide();

        } else {
            $("#univ").hide();
            $("#boardd").hide();
        }
    });

    $("#university").change(function() {
        if ($(this).val() == "Others") {
            $("#specialization2").show();
        } else {
            $("#specialization2").hide();
        }
    });
});

    </script>

</body>

</html>