<?php

//To Handle Session Variables on This Page
session_start();

//If user Not logged in then redirect them back to homepage. 
if(empty($_SESSION['id_company'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");
?>

<?php
$company_id = $_SESSION['id_company'];
$stmt = $conn->prepare("SELECT resume_credits FROM company WHERE id_company = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();

// Pagination setup
$per_page = 3;
$current_page = isset($_GET['pg']) ? (int)$_GET['pg'] : 1;
if ($current_page < 1) $current_page = 1;
$offset = ($current_page - 1) * $per_page;
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// MCQ score filter
$score_filter = isset($_GET['score']) && $_GET['score'] !== '' ? (int)$_GET['score'] : '';

// Always LEFT JOIN so pre-MCQ applicants (no row in job_mcq_attempts) are never lost
$score_join = "LEFT JOIN job_mcq_attempts jma 
               ON jma.id_user = apply_job_post.id_user 
               AND jma.id_jobpost = apply_job_post.id_jobpost";

if ($score_filter !== '') {
    // Exact score selected: show that score only + pre-MCQ applicants always
    $score_condition = "AND (
        (jma.status = 'passed' AND jma.score = $score_filter)
        OR jma.id IS NULL
    )";
} else {
    // Default: show passed applicants + pre-MCQ applicants (failed always hidden)
    $score_condition = "AND (jma.status = 'passed' OR jma.id IS NULL)";
}

// Count with filter applied
$count_sql = "SELECT COUNT(*) as total 
              FROM apply_job_post 
              $score_join
              WHERE apply_job_post.id_company='" . (int)$_SESSION['id_company'] . "' 
              AND apply_job_post.id_jobpost='$job_id'
              $score_condition";
$count_result = $conn->query($count_sql);
$total_rows   = $count_result->fetch_assoc()['total'];
$total_pages  = ceil($total_rows / $per_page);
?>

<!DOCTYPE html>
<html lang="zxx" class="no-js">
<head>
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon-->
    <link rel="shortcut icon" href="../img/favicon.png">
    <!-- Author Meta -->
    <meta name="author" content="codepixer">
    <!-- Meta Description -->
    <meta name="description" content="">
    <!-- Meta Keyword -->
    <meta name="keywords" content="">
    <!-- meta character set -->
    <meta charset="UTF-8">
    <!-- Site Title -->
    <title>udhyog</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet"> 
    <link rel="stylesheet" href="css/linearicons.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/nice-select.css">					
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/jobapplication.css">
    <link href="https://cdn.datatables.net/1.10.12/css/jquery.dataTables.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.dataTables.css" rel="stylesheet" />
    <link href="../css/modern-ui-enhancements.css" rel="stylesheet">
    <link href="../css/loading-screen.css" rel="stylesheet">
</head>
<style>
<style>
    .single-blog ul li { padding: 8px; }
    .dataTables_filter { display: none; }
    .dataTables_wrapper { padding: 0; background-color: transparent; margin-bottom: 10px; }
    .sidebar .single-rated .btns { background-color: #e9ecef; color:#555; }
    .sidebar .single-rated .btns:hover { background-color: #e9ecef; color:#000; border:1px solid #e9ecef; }
    .active-relatedjob-carusel.owl-carousel.owl-theme.owl-loaded { height: 200px; }
    .sidebar .single-slidebar { padding: 20px 20px !important; }
    .sidebar .single-slidebar h3 { margin-bottom: 20px; background: #00c0ef; color: #fff; text-align: center; font-size:18px; padding:10px; }
    .sidebar .single-blog h2 { text-align:center !important; }
    .sidebar .single-slidebar h2 { margin-bottom: 20px; background: #000; color: #fff; text-align: center; font-size:16px; padding:10px; }

    .single-post, .single-post .bottom-meta, .single-post .user-details,
    .single-post .comment-wrap, .single-post .social-wrap,
    .post-list, .status-wrap { overflow: visible !important; }

    .status-wrap { width: 100%; padding: 8px 15px; margin-top: 5px; background-color: #f5f5f5; border-top: 1px solid #eee; border-radius: 0 0 4px 4px; }
    .post-area * { overflow: visible; }
    .post-area .single-post { overflow: visible !important; position: relative; }

    .status-wrap select.form-control {
        display: block !important; width: 100% !important; height: 38px !important;
        position: relative !important; z-index: 9999 !important;
        background-color: #fff !important;
        -webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;
    }
    .status-wrap select { position: relative !important; z-index: 9999 !important; }
    .status-wrap .nice-select { display: none !important; }

    .section-gap { padding: 50px 20px !important; }

    /* ── Pagination ── */
    .pagination-wrap { text-align: center; margin: 25px 0; }
    .pagination-wrap a { display: inline-block; padding: 8px 14px; margin: 3px; background: #00c0ef; color: #fff; border-radius: 4px; text-decoration: none; font-size: 14px; transition: background 0.2s; }
    .pagination-wrap a:hover { background: #0099cc; color: #fff; text-decoration: none; }
    .pagination-wrap a.active-page { background: #49e4fa; font-weight: bold; }
    .pagination-wrap .page-info { margin-top: 8px; color: #666; font-size: 13px; }

    /* ── Sidebar padding balance ── */
    .post-area .col-lg-3.sidebar:last-child { padding-right: 10px !important; padding-left: 10px !important; }
    .post-area .col-lg-3.sidebar:first-child { padding-left: 10px !important; padding-right: 10px !important; }
    .post-area .col-lg-5.post-list { padding-left: 15px !important; padding-right: 15px !important; }
    .post-area .single-slidebar { margin-bottom: 20px; }

    /* ── Desktop layout ── */
    @media (min-width: 992px) {
        .post-area .col-lg-3 { flex: 0 0 22% !important; max-width: 22% !important; }
        .post-area .col-lg-5 { flex: 0 0 56% !important; max-width: 56% !important; }
        .post-area .container-fluid > .row { flex-wrap: nowrap !important; }
    }

    /* ── Mobile layout ── */
    @media (max-width: 767px) {
        .section-gap { padding: 20px 10px !important; }
        .single-post { margin-bottom: 15px; }
        .pagination-wrap a { padding: 8px 14px !important; font-size: 13px !important; }

        .post-area .container-fluid > .row {
            flex-wrap: wrap !important;
            flex-direction: column !important;
        }
        .post-area .col-lg-3,
        .post-area .col-lg-5 {
            flex: 0 0 100% !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        .post-area .col-lg-3:last-child {
            position: static !important;
        }

        /* ── Mobile nav drawer ── */
        #nav-menu-container {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 75% !important;
            max-width: 280px !important;
            height: 100vh !important;
            background: #242c36 !important;
            z-index: 9999 !important;
            overflow-y: auto !important;
            transform: translateX(-110%) !important;
            transition: transform 0.3s ease !important;
            padding: 50px 0 20px !important;
            display: block !important;
            visibility: hidden !important;
        }
        #nav-menu-container.mobile-open {
            transform: translateX(0) !important;
            visibility: visible !important;
        }
        #nav-menu-container .nav-menu {
            padding: 0 !important;
            margin: 0 !important;
            list-style: none !important;
        }
        #nav-menu-container .nav-menu > li > a {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 13px 20px !important;
            color: #fff !important;
            font-size: 13px !important;
            border-bottom: 1px solid rgba(255,255,255,0.08) !important;
            text-decoration: none !important;
        }
        #nav-menu-container .nav-menu > li > a:hover {
            background: rgba(255,255,255,0.05) !important;
        }
        #nav-menu-container .nav-menu ul {
            display: none;
            background: rgba(0,0,0,0.25) !important;
            padding: 0 !important;
            list-style: none !important;
        }
        #nav-menu-container .nav-menu ul li a {
            padding: 10px 32px !important;
            color: #bbb !important;
            display: block !important;
            font-size: 12px !important;
            border-bottom: 1px solid rgba(255,255,255,0.04) !important;
            text-decoration: none !important;
        }
        #nav-menu-container .nav-menu ul li a:hover { color: #00c0ef !important; }

        /* Close × button */
        #mobile-nav-close {
            position: absolute;
            top: 12px;
            right: 14px;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            z-index: 10000;
            line-height: 1;
        }

        /* Dark overlay */
        .mobile-nav-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.55);
            z-index: 9998;
        }
        .mobile-nav-overlay.active { display: block; }

        /* Hamburger button */
        #mobile-menu-btn {
            display: flex !important;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: none;
            border: 1px solid #ddd;
            border-radius: 4px;
            cursor: pointer;
            font-size: 20px;
            color: #333;
            margin-left: auto;
        }

        /* Header row on mobile */
        header .container-fluid .row {
            flex-wrap: nowrap !important;
            justify-content: space-between !important;
            align-items: center !important;
        }
    }
    /* Fix last nav item dropdown overflow */
.nav-menu > li:last-child > ul {
    right: 0 !important;
    left: auto !important;
}

.nav-menu > li:nth-last-child(2) > ul {
    right: -20px !important;  /* adjust this value as needed */
    left: auto !important;
}
    <style>
    .single-blog ul li { padding: 8px; }
    .dataTables_filter { display: none; }
    .dataTables_wrapper { padding: 0; background-color: transparent; margin-bottom: 10px; }
    .sidebar .single-rated .btns { background-color: #e9ecef; color:#555; }
    .sidebar .single-rated .btns:hover { background-color: #e9ecef; color:#000; border:1px solid #e9ecef; }
    .active-relatedjob-carusel.owl-carousel.owl-theme.owl-loaded { height: 200px; }
    .sidebar .single-slidebar { padding: 20px 20px !important; }
    .sidebar .single-slidebar h3 { margin-bottom:20px; background:#00c0ef; color:#fff; text-align:center; font-size:18px; padding:10px; }
    .sidebar .single-blog h2 { text-align:center !important; }
    .sidebar .single-slidebar h2 { margin-bottom:20px; background:#000; color:#fff; text-align:center; font-size:16px; padding:10px; }

    .single-post, .single-post .bottom-meta, .single-post .user-details,
    .single-post .comment-wrap, .single-post .social-wrap,
    .post-list, .status-wrap { overflow: visible !important; }

    .status-wrap { width:100%; padding:8px 15px; margin-top:5px; background-color:#f5f5f5; border-top:1px solid #eee; border-radius:0 0 4px 4px; }
    .post-area * { overflow: visible; }
    .post-area .single-post { overflow: visible !important; position: relative; }

    .status-wrap select.form-control {
        display: block !important; width: 100% !important; height: 38px !important;
        position: relative !important; z-index: 100 !important;
        background-color: #fff !important;
        -webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important;
    }
    .status-wrap select { position: relative !important; z-index: 100 !important; }
    .status-wrap .nice-select { display: none !important; }
    .section-gap { padding: 50px 20px !important; }

    /* Pagination */
    .pagination-wrap { text-align: center; margin: 25px 0; }
    .pagination-wrap a { display:inline-block; padding:8px 14px; margin:3px; background:#00c0ef; color:#fff; border-radius:4px; text-decoration:none; font-size:14px; transition:background 0.2s; }
    .pagination-wrap a:hover { background:#0099cc; }
    .pagination-wrap a.active-page { background:#49e4fa; font-weight:bold; }
    .pagination-wrap .page-info { margin-top:8px; color:#666; font-size:13px; }

    /* Sidebar balance */
    .post-area .col-lg-3.sidebar:last-child { padding-right:10px !important; padding-left:10px !important; }
    .post-area .col-lg-3.sidebar:first-child { padding-left:10px !important; padding-right:10px !important; }
    .post-area .col-lg-5.post-list { padding-left:15px !important; padding-right:15px !important; }
    .post-area .single-slidebar { margin-bottom: 20px; }

    /* Desktop */
    @media (min-width: 992px) {
        .post-area .col-lg-3 { flex: 0 0 22% !important; max-width: 22% !important; }
        .post-area .col-lg-5 { flex: 0 0 56% !important; max-width: 56% !important; }
        .post-area .container-fluid > .row { flex-wrap: nowrap !important; }
    }

    /* Mobile overlay */
    .mobile-nav-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.55);
        z-index: 9998;
    }
    .mobile-nav-overlay.active { display: block; }

    
    @media (max-width: 767px) {
        .section-gap { padding: 20px 10px !important; }
        .single-post { margin-bottom: 15px; }
        .pagination-wrap a { padding: 8px 14px !important; font-size: 13px !important; }

        .post-area .container-fluid > .row {
            flex-wrap: wrap !important;
            flex-direction: column !important;
        }
        .post-area .col-lg-3,
        .post-area .col-lg-5 {
            flex: 0 0 100% !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        .post-area .col-lg-3:last-child { position: static !important; }

        
        #nav-menu-container {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 75% !important;
            max-width: 280px !important;
            height: 100vh !important;
            background: #242c36 !important;
            z-index: 9999 !important;
            overflow-y: auto !important;
            transform: translateX(-110%) !important;
            transition: transform 0.3s ease !important;
            padding: 50px 0 20px !important;
            display: block !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }
        #nav-menu-container.mobile-open {
            transform: translateX(0) !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        #nav-menu-container .nav-menu {
            padding: 0 !important; margin: 0 !important; list-style: none !important;
        }
        #nav-menu-container .nav-menu > li > a {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 13px 20px !important;
            color: #fff !important;
            font-size: 13px !important;
            border-bottom: 1px solid rgba(255,255,255,0.08) !important;
            text-decoration: none !important;
        }
        #nav-menu-container .nav-menu > li > a:hover {
            background: rgba(255,255,255,0.05) !important;
        }
        #nav-menu-container .nav-menu ul {
            display: none;
            background: rgba(0,0,0,0.25) !important;
            padding: 0 !important;
            list-style: none !important;
        }
        #nav-menu-container .nav-menu ul li a {
            padding: 10px 32px !important;
            color: #bbb !important;
            display: block !important;
            font-size: 12px !important;
            border-bottom: 1px solid rgba(255,255,255,0.04) !important;
            text-decoration: none !important;
        }
        #nav-menu-container .nav-menu ul li a:hover { color: #00c0ef !important; }

        #mobile-nav-close {
            position: absolute;
            top: 12px; right: 14px;
            color: #fff; font-size: 24px;
            cursor: pointer;
            background: none; border: none;
            z-index: 10000; line-height: 1;
        }
        #mobile-menu-btn {
            display: flex !important;
            align-items: center; justify-content: center;
            width: 38px; height: 38px;
            background: none;
            border: 1px solid #ddd; border-radius: 4px;
            cursor: pointer; font-size: 20px; color: #333;
            margin-left: auto;
        }
        header .container-fluid .row,
        header .container .row {
            flex-wrap: nowrap !important;
            justify-content: space-between !important;
            align-items: center !important;
        }

        /* ── KEY FIX: Status select stays below nav ── */
        .status-wrap select.form-control {
            z-index: 100 !important;
            position: relative !important;
        }
        .post-area, .post-area * {
            z-index: auto !important;
        }
        .single-post {
            position: relative !important;
            z-index: 1 !important;
        }
    }
    /* Fix last nav item dropdown overflow */
.nav-menu > li:last-child > ul {
    right: 0 !important;
    left: auto !important;
}
/* Hide the fake nice-select arrow on score filter */
select[name="score"] + .nice-select {
    display: none !important;
}
#score-filter + .nice-select { display: none !important; }
#score-filter { 
    color: #333 !important; 
    font-family: 'Poppins', sans-serif !important;
    -webkit-appearance: menulist !important; 
    appearance: auto !important;
}
/* Nuclear option - hide ALL nice-select fake elements near score filter */
#score-filter ~ .nice-select,
#score-filter + .nice-select,
form .nice-select {
    display: none !important;
    visibility: hidden !important;
    width: 0 !important;
    height: 0 !important;
    overflow: hidden !important;
    position: absolute !important;
}

/* Make the real select fully visible */
#score-filter {
    display: inline-block !important;
    visibility: visible !important;
    opacity: 1 !important;
    color: #333 !important;
    font-family: 'Poppins', sans-serif !important;
    -webkit-appearance: menulist !important;
    appearance: auto !important;
    width: auto !important;
    height: 36px !important;
}
</style>


<body>
    <header id="header" id="home">
        <?php
        $sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
        $result = $conn->query($sql);
        if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
        <div class="container-fluid">
            <div class="row align-items-center justify-content-between d-flex">
                <div id="logo">
                    <h1><img src="../img/udhyog.png" alt="udhyog" title="udhyog" /></h1>
                </div>
                <nav id="nav-menu-container">
                    <ul class="nav-menu">
                        <li class="menu-active"><a href="create-job-post.php">POST A JOB</a></li>	
                        <li class="menu-has-children"><a href="#">CV Desk</a>
                            <ul>
                                <li><a href="resumesearch.php">Resume Search</a></li>
                            </ul>
                        </li>
                        <li class="menu-has-children"><a href="#">SERVICES</a>
                            <ul>
                                <li><a href="https://www.udhyog.com/Resume%20database/index.php">Resume Database</a></li>
                                <li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                                <li><a href="../contactus.php">Head Hunting</a></li>
                                <li><a href="../rec_hiresupport.php">Hiring Support</a></li>
                                <li><a href="../rec_staff.php">Staffing Solution</a></li>
                                <li><a href="../contactus.php">Back Ground Verification</a></li>
                                <li class="divider"></li>
                                <li class="dropdown-header">OTHERS</li>
                                <li><a href="../contactus.php">Contact Us</a></li>
                                <li><a href="../contactus.php">FAQ</a></li>
                            </ul>
                        </li>
                        <li class="menu-has-children"><a href="">BLOG</a>
                            <ul>
                                <li><a href="../blog_interview.php">Interview Tips</a></li>
                                <li><a href="../blog_hrarticles.php">HR Articles</a></li>
                                <li><a href="../contactus.php">Govt. Notifications</a></li>
                                <li><a href="../contactus.php">Registration Form</a></li>
                                <li><a href="../contactus.php">Testimonials</a></li>
                            </ul>
                        </li>
                        <li class="menu-has-children"><a href="">VAS</a>
                            <ul>
                                <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                                <li><a href="../brand.php">Branding / Advertisement</a></li>
                                <li><a href="../contactus.php">Campus Interview</a></li>
                                <li><a href="../contactus.php">Internship</a></li>
                                <li><a href="../contactus.php">Education Trust</a></li>
                                <li><a href="../contactus.php">CSR Activities</a></li>
                            </ul>
                        </li>					                 				          
                        <li class="menu-has-children">
                            <a class="nav-link p-0" href="#">
                                <?php
                                $companyLogo = "../uploads/logo/" . $row['logo'];
                                if (!empty($row['logo']) && file_exists($companyLogo)) {
                                ?>
                                    <img src="<?php echo $companyLogo; ?>"
                                         class="rounded-circle"
                                         alt="Company Logo"
                                         style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
                                <?php } else { ?>
                                    <img src="./img/image.png" alt="udhyog" height="20" width="20">
                                <?php } ?>
                            </a>
                            <ul>
                                <li><a href="index.php">Dashboard</a></li>
                                <li><a href="edit-company.php">Edit Profile</a></li>
                                <li><a href="create-job-post.php">Create job post</a></li>
                                <li><a href="setting.php">Settings</a></li>
                                <li><a href="../logout.php">Logout</a></li>
                                <div class="alert alert-info">
                                    Available Credits: <?php echo $company['resume_credits']; ?>
                                </div>
                            </ul>
                        </li>
                    <?php
                    }
                }
                ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    
    <!-- Start post Area -->
    <section class="post-area section-gap">
        <div class="container-fluid">
            <div class="row d-flex flex-nowrap align-items-start" style="padding: 0 10px;">

                <!-- Left Sidebar -->
                <div class="col-lg-3 col-md-12 col-12 sidebar">
                    <div class="single-slidebar">								
                        <ul class="cat-list">
                            <li><a class="justify-content-between d-flex active-one" href="index.php"><p class="address"><span class="fa fa-bars"></span> &nbsp; Dashboard</p></a></li>
                            <li><a class="justify-content-between d-flex" href="edit-company.php"><p class="address"><span class="fa fa-edit"></span>&nbsp; Edit Profile</p></a></li>
                            <li><a class="justify-content-between d-flex" href="create-job-post.php"><p class="address"><span class="fa fa-file"></span>&nbsp; Create a Job Post</p></a></li>
                            <li><a class="justify-content-between d-flex" href="setting.php"><p class="address"><span class="fa fa-cog"></span>&nbsp; Settings</p></a></li>
                            <li><a class="justify-content-between d-flex" href="../logout.php"><p class="address"><span class="fa fa-sign-out"></span>&nbsp; Logout</p></a></li>
                            <div class="alert alert-info">
                                Available Credits: <?php echo $company['resume_credits']; ?>
                            </div>
                        </ul>
                    </div>
                    
                    <div class="single-slidebar">
                        <h2>Top Employers</h2>
                        <div class="blog-list">
                            <div class="single-blog">								
                                <ul>       
                                    <li><center><a href="https://secuero.in/"><img src="../img/securo.gif" width="120"></a></center></li>
                                    <li><center><a href="http://rimplasia.com/"><img src="../img/rimpl.gif" width="120"></a></center></li>
                                    <li><center><a href="https://www.dawninfosystem.com/"><img src="../img/dawn.gif" width="120"></a></center></li>
                                </ul>
                            </div>																											
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-5 post-list">

                    <!-- Hidden DataTable for export -->
                    <table id="mytable" class="table table-borderless table-hover table-responsive" style="display:none;">
                        <thead>
                            <tr>                            
                                <th class="col-text">Candidate Name</th>											
                                <th class="col-text">Experience</th>
                                <th class="col-text">Current Designation</th>
                                <th class="col-text">Functional Area</th>
                                <th class="col-text">Industry</th>
                                <th class="col-text">Current Location</th>
                                <th class="col-text">Education</th>
                                <th class="col-text">Phone call Status</th>
                                <th class="col-text">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Full list for export (no pagination limit)
                  $sql_export = "SELECT apply_job_post.*, job_post.*, users.*,
                      jma.score AS mcq_score, jma.status AS mcq_status
               FROM job_post 
               INNER JOIN apply_job_post ON job_post.id_jobpost = apply_job_post.id_jobpost  
               INNER JOIN users ON users.id_user = apply_job_post.id_user
               LEFT JOIN job_mcq_attempts jma 
                   ON jma.id_user = apply_job_post.id_user 
                   AND jma.id_jobpost = apply_job_post.id_jobpost
               WHERE apply_job_post.id_company='" . (int)$_SESSION['id_company'] . "' 
               AND apply_job_post.id_jobpost='$job_id'
               $score_condition
               ORDER BY jma.score DESC";
$result_export = $conn->query($sql_export);
if($result_export->num_rows > 0) {
    while($row = $result_export->fetch_assoc()) {
                            ?>
                            <tr>                            
                                <td><h6><a href="user-application.php?id=<?php echo $row['id_user']; ?>&id_jobpost=<?php echo $row['id_jobpost']; ?>"><?php echo $row['firstname']; ?> - Download Resume</a></h6></td>	
                                <td style="text-align:center;"><?php echo $row['exp']; ?></td>											
                                <td style="text-align:center;"><?php echo $row['designation']; ?></td>
                                <td style="text-align:center;"><?php echo $row['fun_area']; ?></td>
                                <td style="text-align:center;"><?php echo $row['industry']; ?></td>
                                <td style="text-align:center;"><?php echo $row['joblocation']; ?></td>
                                <td style="text-align:center;"><?php echo $row['quali']; ?></td>
                                <td style="text-align:center;"><?php echo $row['contactno']; ?></td>
                                <td style="text-align:center;"><?php echo $row['status']; ?></td>
                            </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>

                    <?php
                    ?>
                    <!-- // Paginated query for card display -->
 <!-- MCQ Score Filter UI -->
<div style="background:#fff; border:1px solid #e4e9f2; border-radius:8px; padding:14px 18px; margin-bottom:16px;">
    <form method="GET" action="" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <input type="hidden" name="id" value="<?php echo $job_id; ?>">
        <label style="font-weight:600; margin:0; color:#263238;">Filter by Test Scores:</label>
<select name="score" id="score-filter" class="form-control"
        style="width:auto; display:inline-block; height:36px; border-radius:4px; 
               color:#333 !important; background-color:#fff !important;
               font-family:'Poppins',sans-serif !important;
               -webkit-appearance:menulist !important; appearance:auto !important;">
            <option value="">All Applicants</option>
            <?php for ($s = 10; $s >= 1; $s--): ?>
                <option value="<?php echo $s; ?>" <?php if($score_filter === $s) echo 'selected'; ?>>
                    Score: <?php echo $s; ?>/10
                </option>
            <?php endfor; ?>
        </select>
        <button type="submit" 
                style="background:#21c388; color:#fff; font-weight:600; border:0; 
                       padding:7px 18px; border-radius:4px; cursor:pointer; height:36px;">
            Apply
        </button>
        <?php if($score_filter !== ''): ?>
            <a href="?id=<?php echo $job_id; ?>" 
               style="color:#dc3545; font-size:13px; text-decoration:none;">✕ Clear</a>
        <?php endif; ?>
    </form>
</div>

<?php
// Paginated query for card display
$sql = "SELECT apply_job_post.*, job_post.*, users.*,
               jma.score AS mcq_score, jma.status AS mcq_status
        FROM job_post 
        INNER JOIN apply_job_post ON job_post.id_jobpost = apply_job_post.id_jobpost  
        INNER JOIN users ON users.id_user = apply_job_post.id_user
        LEFT JOIN job_mcq_attempts jma 
            ON jma.id_user = apply_job_post.id_user 
            AND jma.id_jobpost = apply_job_post.id_jobpost
        WHERE apply_job_post.id_company='" . (int)$_SESSION['id_company'] . "' 
        AND apply_job_post.id_jobpost='$job_id'
        $score_condition
        ORDER BY jma.score DESC
        LIMIT $per_page OFFSET $offset";
$result = $conn->query($sql);

if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="single-post" id="example">								
                       <h6>
    <a href="user-application.php?id=<?php echo $row['id_user']; ?>&id_jobpost=<?php echo $row['id_jobpost']; ?>">
        <?php echo $row['firstname']; ?> - Download Resume
    </a>
    <?php if (!is_null($row['mcq_score'])): ?>
        <span style="display:inline-block;
            background:<?php echo $row['mcq_score'] >= 9 ? '#28a745' : ($row['mcq_score'] >= 7 ? '#21c388' : '#17a2b8'); ?>;
            color:#fff; font-size:11px; font-weight:700;
            padding:2px 9px; border-radius:12px; margin-left:8px; vertical-align:middle;">
            SCORE: <?php echo $row['mcq_score']; ?>/10
        </span>
    <?php else: ?>
        <span style="display:inline-block; background:#adb5bd;
            color:#fff; font-size:11px; font-weight:700;
            padding:2px 9px; border-radius:12px; margin-left:8px; vertical-align:middle;"
            title="Previous Applicants">
            Pre-MCQ
        </span>
    <?php endif; ?>
</h6>
                        <p><?php echo $row['loc']; ?></p>
                        <div class="bottom-meta">
                            <div class="user-details row align-items-center">
                                <div class="comment-wrap col-lg-6">
                                    <p>Exp: <span style="color:#000;"><?php echo $row['exp']; ?></span></p>
                                    <p>Current Designation: <span style="color:#000;"><?php echo $row['designation']; ?></span></p>
                                    <p>Functional Area: <span style="color:#000;"><?php echo $row['fun_area']; ?></span></p>
                                    <p>Industry: <span style="color:#000;"><?php echo $row['industry']; ?></span></p>
                                </div>
                                <div class="social-wrap col-lg-6">
                                    <p>Job Location: <span style="color:#000;"><?php echo $row['joblocation']; ?></span></p>
                                    <p>Education: <span style="color:#000;"><?php echo $row['quali']; ?></span></p>
                                </div>
                                <div class="status-wrap col-lg-12">
                                    <p style="margin-bottom:5px;"><span style="color:#000; font-weight:600;">Status</span></p>
                                    <select 
                                        class="form-control no-nice-select status-select" 
                                        data-user="<?php echo $row['id_user']; ?>" 
                                        data-jobpost="<?php echo $row['id_jobpost']; ?>"
                                        style="display:block!important;width:100%!important;height:38px!important;
                                               padding:6px 12px!important;font-size:14px!important;color:#333!important;
                                               background-color:#fff!important;border:1px solid #ccc!important;
                                               border-radius:4px!important;-webkit-appearance:menulist!important;
                                               appearance:auto!important;z-index:9999!important;position:relative!important;">
                                        <option value="0" <?php if($row['status']==0) echo 'selected'; ?>>Awaiting Review</option>
                                        <option value="1" <?php if($row['status']==1) echo 'selected'; ?>>Reviewed</option>
                                        <option value="2" <?php if($row['status']==2) echo 'selected'; ?>>Phone Screened</option>
                                        <option value="3" <?php if($row['status']==3) echo 'selected'; ?>>Interviewed</option>
                                        <option value="4" <?php if($row['status']==4) echo 'selected'; ?>>Offer Made</option>
                                        <option value="5" <?php if($row['status']==5) echo 'selected'; ?>>Rejected</option>
                                        <option value="6" <?php if($row['status']==6) echo 'selected'; ?>>Hired</option>
                                    </select>
                                    <small class="status-msg" style="color:green;"></small>
                                </div>
                            </div>
                        </div>
                    </div>	
                    <?php
                        }
                    } else {
                        echo '<div class="single-post">
                                <div class="bottom-meta">
                                    <div class="text-center">
                                        <i class="fa fa-ban" aria-hidden="true"></i> SORRY !!! No Result found
                                    </div>
                                </div>
                              </div>';
                    }
                    ?>

                    <!-- Pagination -->
<?php if ($total_pages >= 1): ?>
<div class="pagination-wrap">
    <?php if ($current_page > 1): ?>
        <a href="?id=<?php echo $job_id; ?>&score=<?php echo $score_filter; ?>&pg=<?php echo $current_page - 1; ?>">&laquo; Prev</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?id=<?php echo $job_id; ?>&score=<?php echo $score_filter; ?>&pg=<?php echo $i; ?>"
           class="<?php echo $i == $current_page ? 'active-page' : ''; ?>">
            <?php echo $i; ?>
        </a>
    <?php endfor; ?>

    <?php if ($current_page < $total_pages): ?>
        <a href="?id=<?php echo $job_id; ?>&score=<?php echo $score_filter; ?>&pg=<?php echo $current_page + 1; ?>">Next &raquo;</a>
    <?php endif; ?>

    <div class="page-info">
        Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>
        (<?php echo $total_rows; ?> total applicants)
    </div>
</div>
<?php endif; ?>

                </div>

                <!-- Right Sidebar -->
                <div class="col-lg-3 col-md-12 col-12 sidebar">
                    <div class="single-slidebar">
                        <h3>Top rated candidates</h3>
                        <div class="active-relatedjob-carusel">
                            <?php						
                            $sql = "SELECT * FROM users";
                            $result = $conn->query($sql);
                            if($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                            ?>
                            <div class="single-rated">
                                <h4 style="font-size:14px;"><?php $a= $row['firstname']; echo $foo = ucwords($a); ?></h4>
                                <p style="font-size:12px;margin-bottom: 0rem;"><?php $a= $row['designation']; echo $foo = strtoupper($a); ?></p>
                                <p style="font-size:12px;margin-bottom: 0rem;">Skills: <?php echo $row['skills']; ?></p>
                                <p style="font-size:12px;margin-bottom: 0rem;">Location: <?php $a= $row['loc']; echo $foo = ucwords($a); ?></p>
                                <p style="font-size:14px;margin-bottom: 0rem;">Exp: <?php echo $row['exp']; ?></p>
                                <center><a href="resumesearch.php" class="btns text-uppercase">View Candidate</a></center>
                            </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div class="single-slidebar">
                        <h2>Candidate Location</h2>
                        <ul class="cat-list">
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Chennai</p><span>17827</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Pune</p><span>14257</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Bangalore</p><span>3863</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Delhi</p><span>3624</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Noida</p><span>4127</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Hyderabad</p><span>9227</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Mumbai</p><span>5679</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Gujarat</p><span>6552</span></a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Kolkata</p><span>9532</span></a></li>
                        </ul>
                    </div>							
                </div>

            </div>
        </div>	
    </section>
    
    <footer class="footer-area section-gap">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="single-footer-widget">
                        <h6>INFORMATION</h6>
                        <ul class="footer-nav">
                            <li><a href="http://www.dawninfosystem.com/"><i class="fa fa-angle-double-right"></i> About Us</a></li>
                            <li><a href="../termservice.php"><i class="fa fa-angle-double-right"></i> Terms &amp; Conditions</a></li>
                            <li><a href="../privacypolicy.php"><i class="fa fa-angle-double-right"></i> Privacy Policy</a></li>
                            <li><a href="../contactus.php"><i class="fa fa-angle-double-right"></i> Contact Us</a></li>
                            <li><a href="../faq.php"><i class="fa fa-angle-double-right"></i> FAQs</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="single-footer-widget">
                        <h6>Job Seekers</h6>
                        <ul class="footer-nav">
                            <li><a href="register-candidates.php"><i class="fa fa-angle-double-right"></i> Register Now</a></li>
                            <li><a href="#"><i class="fa fa-angle-double-right"></i> Search Jobs</a></li>
                            <li><a href="login-candidates.php"><i class="fa fa-angle-double-right"></i> Login</a></li>
                        </ul> 
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="single-footer-widget">
                        <h6>RECRUITERS</h6>
                        <ul class="footer-nav">
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Jobs Flash</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Hiring Support</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Head Hunting</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Branding</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Resume Database</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Staffing Solution</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> FAQ</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="single-footer-widget">
                        <h6>BLOG</h6>
                        <ul class="footer-nav">
                            <li><a href="#"><i class="fa fa-angle-double-right"></i> Interview Tips</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> HR Articles</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Newsletter</a></li>
                            <li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Testimonials</a></li>
                        </ul>
                    </div>
                </div>				
            </div>
            <div class="row footer-bottom d-flex justify-content-between">
                <p class="col-lg-8 col-sm-12 footer-text m-0 text-white">
                    &copy; Copyright 2018. All Rights Reserved <a href="https://www.udhyog.com/">UDHYOG.com</a>
                </p>
                <div class="col-lg-4 col-sm-12 footer-social">
                    <a href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
                    <a href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
                    <a href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
                    <a href="https://t.me/udhyogjobs" class="google-plus"><i class="fa fa-telegram"></i></a>
                    <a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="js/vendor/jquery-2.2.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="js/vendor/bootstrap.min.js"></script>			
    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
    <script src="js/easing.min.js"></script>			
    <script src="js/hoverIntent.js"></script>
    <script src="js/superfish.min.js"></script>	
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>	
    <script src="js/owl.carousel.min.js"></script>			
    <script src="js/jquery.sticky.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>			
    <script src="js/parallax.min.js"></script>		
    <script src="js/mail-script.js"></script>	
    <script src="js/main.js"></script>	
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.4.2/js/buttons.html5.min.js"></script>

    <script>
 $('#mytable').DataTable({
    dom: 'Brt',
    paging: false,
    info: false,
    searching: false,
    buttons: [{
        extend: 'pdf',
        title: 'Applicants',
        filename: 'Download responses'
    }, {
        extend: 'excel',
        title: 'Download responses',
        filename: 'Download responses'
    }]
});
    </script>

    <script language="JavaScript" type="text/javascript">
    function checkDelete1(){
        return confirm('Are you looking for more DataBase!!!,  Please Mail us to dataservice@udhyog.com');
    }
    </script>

    <script>
   $(document).ready(function() {
  if ($(window).width() < 768) {

    // Add overlay div
    $('body').append('<div class="mobile-nav-overlay"></div>');

    // Toggle menu open/close
    $('.navbar-toggle, #mobile-menu-btn').on('click', function() {
      $('#nav-menu-container').toggleClass('mobile-open');
      $('.mobile-nav-overlay').toggleClass('active');
    });

    // Close on overlay click
    $(document).on('click', '.mobile-nav-overlay', function() {
      $('#nav-menu-container').removeClass('mobile-open');
      $('.mobile-nav-overlay').removeClass('active');
    });

    // Submenu toggle
    $('.menu-has-children > a').on('click', function(e) {
      e.preventDefault();
      var parent = $(this).parent();
      parent.toggleClass('active');
      parent.children('ul').slideToggle(300);
      parent.siblings('.menu-has-children').removeClass('active')
            .children('ul').slideUp(300);
    });
  }
});
    </script>

    <script src="../js/modern-ui-interactions.js"></script>

    <script>
    $(document).ready(function() {
        // Destroy nice-select on status dropdowns
function destroyNiceSelect() {
    // Target BOTH status selects AND the score filter select
    $('.status-wrap select, select[name="score"]').each(function() {
        $(this).next('.nice-select').remove();
        $(this).css({
            'display': 'block',
            'visibility': 'visible',
            'opacity': '1',
            'position': 'relative',
            'z-index': '9999',
            '-webkit-appearance': 'menulist',
            'appearance': 'auto',
            'height': '38px',
            'color': '#333',
            'background-color': '#fff',
            'padding': '6px 12px',
            'border': '1px solid #ccc',
            'border-radius': '4px',
            'width': '100%',
            'font-family': 'Poppins, sans-serif',
            'font-size': '14px'
        });
    });
}
        destroyNiceSelect();
        setTimeout(destroyNiceSelect, 100);
        setTimeout(destroyNiceSelect, 300);
        setTimeout(destroyNiceSelect, 600);

        // Save status on change
        $(document).on('change', '.status-select', function() {
            var status     = $(this).val();
            var id_user    = $(this).data('user');
            var id_jobpost = $(this).data('jobpost');
            var $msg       = $(this).siblings('.status-msg');

            $.ajax({
                url: 'update-status.php',
                type: 'POST',
                data: { status: status, id_user: id_user, id_jobpost: id_jobpost },
                success: function() {
                    $msg.text('✓ Saved').css('color', 'green');
                    setTimeout(function() { $msg.text(''); }, 2000);
                },
                error: function() {
                    $msg.text('✗ Error').css('color', 'red');
                }
            });
        });

        // Initialize carousel
        $('.active-relatedjob-carusel').owlCarousel({
            loop: true,
            margin: 10,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 3000,
            items: 1,
            navText: ['<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>']
        });
    });
    </script>

</body>
</html>