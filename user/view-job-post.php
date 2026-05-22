<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

//To Handle Session Variables on This Page
session_start();
// Allow public access for WhatsApp/social media crawlers and shared links
$isLoggedIn = !empty($_SESSION['id_user']);
if (!$isLoggedIn) {
    $_SESSION['callFrom'] = $_SERVER['REQUEST_URI'];
}
// Allow public access to view job details (for preview and sharing)
// Login is required only for actions like applying, saving, etc.

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");
require_once("encrypt_helper.php");
if (!empty($_GET['id'])) {
    $job_id = decryptId($_GET['id']);
    if (!$job_id && is_numeric($_GET['id'])) {
        $job_id = (int)$_GET['id'];
    }
    if (!is_numeric($job_id)) {
        header("Location: ../index.php");
        exit();
    }
} elseif (!empty($_GET['job'])) {
    $job_id = decodeJobSlug($_GET['job']);
    if (!$job_id || !is_numeric($job_id)) {
        $job_id = findJobPostIdByDescriptionSlug($conn, $_GET['job']);
    }
    if (!$job_id || !is_numeric($job_id)) {
        $job_id = findJobPostIdByTitleSlug($conn, $_GET['job']);
    }
    if (!$job_id || !is_numeric($job_id)) {
        header("Location: ../index.php");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}


// Get user data for sidebar (only if user is logged in)
if (!empty($_SESSION['id_user'])) {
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
} else {
    $xx = 10;
}


if (!empty($_SESSION['id_user'])) {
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
}


date_default_timezone_set('Asia/Kolkata');

// Fetch job and company data for Open Graph metadata
$ogTitle = 'Udhyog Job Details';
$ogDescription = 'Explore job opportunities on Udhyog.';
$ogImage = null;
$ogUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

$stmt_og = $conn->prepare("SELECT job_post.jobtitle, job_post.joblocation, job_post.description, job_post.exp_from, job_post.exp_to, company.logo, company.companyname FROM job_post JOIN company ON job_post.id_company = company.id_company WHERE job_post.id_jobpost = ?");
if ($stmt_og) {
    $stmt_og->bind_param("i", $job_id);
    $stmt_og->execute();
    $og_result = $stmt_og->get_result();
    $og_data = $og_result->fetch_assoc();
    $stmt_og->close();
    
    if ($og_data) {
        $companyName = trim($og_data['companyname'] ?? '');
        $jobTitle = trim($og_data['jobtitle'] ?? '');
        $jobLocation = trim($og_data['joblocation'] ?? '');
        $experience = trim(($og_data['exp_from'] ?? '') . ' to ' . ($og_data['exp_to'] ?? ''));

        $titleParts = array_filter([$jobTitle, $companyName, $jobLocation]);
        $ogTitle = implode(' - ', $titleParts) . ' | Udhyog';

        $cleanDesc = trim(preg_replace('/\s+/', ' ', strip_tags($og_data['description'] ?? '')));
        $snippet = $cleanDesc ?: 'View full job details and apply on Udhyog.';
        if (strlen($snippet) > 180) {
            $snippet = substr($snippet, 0, 177) . '...';
        }

        $ogDescription = $companyName
            ? "$jobTitle opportunity at $companyName in $jobLocation. Experience: $experience. $snippet"
            : $snippet;

     if (!empty($og_data['logo']) && file_exists(__DIR__ . '/../uploads/logo/' . $og_data['logo'])) {
    $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $publicBase = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');
    $ogImage = $scheme . '://' . $_SERVER['HTTP_HOST'] . $publicBase . '/uploads/logo/' . ltrim($og_data['logo'], '/');
}
    }
}

if (empty($ogImage)) {
    $scheme = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $publicBase = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');
    $ogImage = $scheme . '://' . $_SERVER['HTTP_HOST'] . $publicBase . '/img/favicon.png';
}

function timeAgo($datetime)
{
    if (empty($datetime)) {
        return "Just now";
    }

    $timestamp = strtotime($datetime);
    if (!$timestamp) {
        return "Just now";
    }

    $difference = time() - $timestamp;

    if ($difference < 60) {
        return "a few seconds ago";
    }

    $minutes = floor($difference / 60);
    if ($minutes < 60) {
        return $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago";
    }

    $hours = floor($difference / 3600);
    if ($hours < 24) {
        return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
    }

    $days = floor($difference / 86400);
    if ($days < 7) {
        return $days . " day" . ($days > 1 ? "s" : "") . " ago";
    }

    $weeks = floor($difference / 604800);
    if ($weeks < 4) {
        return $weeks . " week" . ($weeks > 1 ? "s" : "") . " ago";
    }

    return date("d M Y", $timestamp); // fallback
}








?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($ogTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($ogDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($ogTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($ogDescription); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($ogUrl); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($ogImage); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Udhyog Job Portal">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($ogTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($ogDescription); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage); ?>">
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

    .cls {
        text-align: justify;
        /* line-height: 27px; */
    }

    .pull-right {
        margin-top: 18px !important;
    }

    .test {
        margin-top: 18px !important;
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

    .margin-top-30 {
        margin-top: 30px;
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }

    .btn-info {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-info:hover {
        background: linear-gradient(135deg, #138496 0%, #17a2b8 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
    }

    .alert-success {
        background: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 15px;
        border-radius: 5px;
    }

    /* Base button style */
    .btn-back {
        display: flex;
        gap: 4px;
        width: fit-content;
        padding: 12px;
        background: #00c0ef;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        transition: all 0.3s ease;
        /* Smooth hover animation */
    }

    /* Hover effect */
    .btn-back:hover {
        background: #00a1d6;
        /* Darker blue on hover */
        transform: translateY(-2px);
        /* Slight lift effect */
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        /* Glowing shadow */
        color: #fff;
        /* Ensure text stays white */
    }

    /* Optional icon color change on hover */
    .btn-back:hover i {
        color: #fff;
    }

    .apply-btn {
        width: fit-content;
        padding: 12px;
        display: inline-flex;
        background-color: #21c388;
        color: white;
        /* Inline-flex keeps it like a button */
        align-items: center;
        /* Vertically center icon with text */
        gap: 8px;
        /* Gap between icon and text */
        transition: all 0.3s ease;
        /* Smooth hover animation */
    }

    /* Optional hover effect */
    .apply-btn:hover {
        transform: translateY(-2px);
        color: white;
        /* Slight lift */
        box-shadow: 0 6px 15px rgba(0, 255, 0, 0.4);
        /* Glowing shadow */
    }

    .call-btn {
        width: fit-content;
        padding: 12px;
        display: inline-flex;
        background-color: #1597ac;
        color: white;
        /* Inline-flex keeps it like a button */
        align-items: center;
        /* Vertically center icon with text */
        gap: 8px;
        /* Gap between icon and text */
        transition: all 0.3s ease;
        /* Smooth hover animation */
    }

    .call-btn:hover {
        transform: translateY(-2px);
        color: white;
        /* Slight lift */
        box-shadow: 0 6px 15px #1597ac;
        /* Glowing shadow */
    }

    .job-status-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .job-status-row i {
        font-size: 18px;
    }

    .inactive-text {
        color: #dc3545;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .flex-mobile-column {
            flex-direction: column;
            align-items: flex-start;
            /* optional: left-align on mobile */
            gap: 10px;
            /* optional smaller spacing on mobile */
        }
    }
    /* When no sidebar, center the content nicely */
.no-sidebar .card {
    max-width: 900px;
    margin: 30px auto;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}
/* .no-sidebar .card {
    max-width: 900px;
    margin: 30px auto;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

/* Remove the pull-right margin override for no-sidebar */
/* .no-sidebar .pull-right {
    margin-top: 0 !important;
    float: none !important;
} */ 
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

                  

             <?php if ($isLoggedIn): ?>
<?php
$sql = "SELECT * FROM users WHERE id_user='" . $_SESSION['id_user'] . "'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc ()) {
?>
        <li class="dropdown">
            <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">
                    Hi, <?php echo ucfirst($Userpersonal['firstname']); ?>
                    <i style="font-size:14px;" class="material-icons">arrow_drop_down</i>
                </b>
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
<?php } } ?>
<?php else: ?>
       <li><a href="../login-candidates.php" style="font-family: Roboto,sans-serif;font-size:14px;padding-top:7px;"><b>LOGIN</b></a></li>
<?php endif; ?>
                                <!-- </a>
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
                            </li> -->
                </ul>
            </div>
        </div>
    </nav>
    <section>
        <!-- Left Sidebar -->
        <?php if ($isLoggedIn): ?>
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
            <!-- #Menu -->
        </aside>
<?php endif; ?>


    </section>
<section class="content <?php echo !$isLoggedIn ? 'no-sidebar' : ''; ?>" 
         <?php if (!$isLoggedIn): ?>style="margin-left: 0 !important;"<?php endif; ?>>
        <div class="container-fluid">
            <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                        <?php
                       $stmt1 = $conn->prepare("SELECT * FROM job_post INNER JOIN company ON job_post.id_company=company.id_company WHERE id_jobpost = ?");
$stmt1->bind_param("i", $job_id);
$stmt1->execute();
$result1 = $stmt1->get_result();

                        if ($result1->num_rows > 0) {
                            $row = $result1->fetch_assoc();
                        ?>
                            <div class="body">
                                <div class="pull-left test">
                                    <h2 class="col-blue"><b><?php $a = $row['jobtitle'];
                                                            echo $foo = strtoupper($a); ?></b></h2>
                                </div>
                                <div class="pull-right">
                                    <a href="jobs.php" class="btn-back">
                                        <i class="material-icons">arrow_back</i>
                                        <span>Back to Jobs</span>
                                    </a>
                                </div>
                                <div class="clearfix"></div>
                                <hr>
                                <div class="flex-mobile-column" style="display: flex; align-items: center; gap:20px;">
                                    <div>
                                      <i class="material-icons" style="vertical-align: middle;">location_on</i>
                                      <?php echo $row['joblocation']; ?>
                                    </div>
                                    <div class="job-status-row">
                                        <i class="material-icons">calendar_today</i>

                                        <?php if ($row['job_status'] == 0) { ?>
                                            <span>
                                                <b>Posted :</b>
                                                <?php echo timeAgo($row['createdat'], $row['job_status']); ?>
                                            </span>
                                        <?php } else { ?>
                                            <span class="inactive-text">
                                                <b>Status :</b> Inactive
                                            </span>
                                        <?php } ?>
                                    </div>

                                </div>
                                <div class="cls">
                                    <p class="description" style="margin-top: 10px;"> <?php echo stripcslashes($row['description']); ?>
                                    </p>
                                </div><br>
                                <div>
                                    <p style="font-weight: bold;">Industry Type : <span style="font-weight: 400;"><?php echo $row['industrytype']; ?></span></p>
                                    <p style="font-weight: bold;">Employment Type: <span style="font-weight: 400;"><?php echo $row['jobtype']; ?></span></p>
                                    <p style="font-weight: bold;">Salary: <span style="font-weight: 400;"><?php echo $row['currency']; ?> <?php echo $row['min_salary']; ?> - <?php echo $row['max_salary']; ?> <?php echo $row['exp_annum']; ?></span></p>
                                    <p style="font-weight: bold;">Job Location: <span style="font-weight: 400;"><?php echo $row['joblocation']; ?></span></p>
                                    <p style="font-weight: bold;">Skills: <span style="font-weight: 400;"><?php echo $row['skills']; ?></span></p>
                                    <p style="font-weight: bold;">Qualification: <span style="font-weight: 400;"><?php echo $row['qualification']; ?></span></p>
                                    <p style="font-weight: bold;">Experience: <span style="font-weight: 400;"><?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?></span></p>
                                </div>
                                <?php
if(isset($_SESSION['mcq_error'])){
?>

<div class="alert alert-danger" style="margin-top:20px;">
    <?php
    echo $_SESSION['mcq_error'];
    unset($_SESSION['mcq_error']);
    ?>
</div>

<?php } ?>

                                

                                <?php
                                // Check if user is logged in and has already applied
                                if (!empty($_SESSION['id_user'])) {
                                    $user_id = $_SESSION['id_user'];
                                    $stmt_check = $conn->prepare("SELECT * FROM apply_job_post WHERE id_user = ? AND id_jobpost = ?");
                                    $stmt_check->bind_param("ii", $user_id, $job_id);
                                    $stmt_check->execute();
                                    $result_check = $stmt_check->get_result();
                                    
                                    if ($result_check->num_rows > 0) {
                                ?>
                                        <div class="margin-top-30">
                                            <p class="alert alert-success"><i class="material-icons" style="vertical-align: middle;">check_circle</i> You have already applied for this job!</p>
                                        </div>
                                    <?php } else { ?>
                                        <div class="margin-top-30">
                                            <?php
$disableApply = false;

if (!empty($_SESSION['id_user'])) {

    $stmtFail = $conn->prepare("
        SELECT * FROM job_mcq_attempts 
        WHERE id_user=? 
        AND id_jobpost=? 
        AND status='failed'
    ");

    $stmtFail->bind_param("ii", $_SESSION['id_user'], $job_id);
    $stmtFail->execute();

    $failResult = $stmtFail->get_result();

    if ($failResult->num_rows > 0) {
        $disableApply = true;
    }
}
?>

<?php if ($disableApply) { ?>

<button class="pull-right apply-btn"
        disabled
        style="opacity:0.6;cursor:not-allowed;border:none;">
    <i class="material-icons">block</i>
    <span>NOT ELIGIBLE TO APPLY</span>
</button>

<?php } else { ?>

<a href="job_mcq_test.php?id=<?php echo encryptId($row['id_jobpost']); ?>"
   class="pull-right apply-btn">
    <i class="material-icons">quiz</i>
    <span>TAKE TEST & APPLY</span>
</a>

<?php } ?>
                                                <!-- class="pull-right apply-btn">
                                                <i class="material-icons">send</i>
                                                <span>APPLY FOR THIS JOB</span>
                                            </a>
                                            <a href="tel:<?php echo $row['contactno']; ?>"
                                                class="pull-right call-btn" style="margin-right: 10px;">
                                                <i class="material-icons" style="vertical-align: middle;">phone</i>
                                                <span>CALL</span>
                                            </a>
                                        </div> -->
                                    <?php } 
                                } else {
                                    // User not logged in - show login prompt
                                ?>
                                    <div class="margin-top-30">
                                        <a href="../login-candidates.php"
                                            class="pull-right apply-btn">
                                            <i class="material-icons">login</i>
                                            <span>LOGIN TO APPLY</span>
                                        </a>
                                        <a href="tel:<?php echo $row['contactno']; ?>"
                                            class="pull-right call-btn" style="margin-right: 10px;">
                                            <i class="material-icons" style="vertical-align: middle;">phone</i>
                                            <span>CALL</span>
                                        </a>
                                    </div>
                                <?php } ?>
                                <div class="clearfix"></div>
                            </div>
                        <?php

                        }
                        ?>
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



    <!-- jQuery 3 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>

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
    <script>
// Replace the URL in the browser bar with the clean slug URL
<?php
$stmt_slug = $conn->prepare("SELECT j.jobtitle, j.joblocation, c.companyname 
                             FROM job_post j 
                             JOIN company c ON j.id_company = c.id_company 
                             WHERE j.id_jobpost = ?");
$stmt_slug->bind_param("i", $job_id);
$stmt_slug->execute();
$res_slug = $stmt_slug->get_result();
$slug_row = $res_slug->fetch_assoc();
$clean_slug = $slug_row ? createJobTitleSlug($slug_row['jobtitle'], $slug_row['companyname'], $slug_row['joblocation']) : '';
$publicBasePath = rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');
$cleanUrl = $publicBasePath . '/user/view-job-post.php?job=' . $clean_slug;
?>
if (window.history && window.history.replaceState) {
    var cleanUrl = window.location.protocol + '//' + window.location.host + '<?php echo htmlspecialchars($cleanUrl, ENT_QUOTES); ?>';
    window.history.replaceState(null, '', cleanUrl);
}
</script>
</body>

</html>
