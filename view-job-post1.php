<?php

//To Handle Session Variables on This Page
session_start();
if (isset($_SESSION['views']))
  $_SESSION['views'] = $_SESSION['views'] + 1;
else
  $_SESSION['views'] = 1;

function indianFormat($num) {
    $num = (int)str_replace(',', '', $num);
    if ($num >= 1000) {
        $lastThree = $num % 1000;
        $remaining = floor($num / 1000);
        $lastThree = str_pad($lastThree, 3, '0', STR_PAD_LEFT);
        $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
        return $remaining . ',' . $lastThree;
    }
    return $num;
}


//Including Database Connection From db.php file to avoid rewriting in all files
require_once("db.php");
require_once("company/encrypt_helper.php");

function resolvePublicJobPostId($conn) {
    if (!empty($_GET['job'])) {
        $jobSlug = trim($_GET['job']);

        $decodedId = decodeJobSlug($jobSlug);
        if ($decodedId && is_numeric($decodedId)) {
            return (int) $decodedId;
        }

        $parts = explode('-', $jobSlug);
        $lastPart = end($parts);
        if (is_numeric($lastPart)) {
            return (int) $lastPart;
        }

        $matchedId = findJobPostIdByDescriptionSlug($conn, $jobSlug);
        if ($matchedId && is_numeric($matchedId)) {
            return (int) $matchedId;
        }

        $matchedId = findJobPostIdByTitleSlug($conn, $jobSlug);
        if ($matchedId && is_numeric($matchedId)) {
            return (int) $matchedId;
        }
    }

    if (!empty($_GET['id'])) {
        if (is_numeric($_GET['id'])) {
            return (int) $_GET['id'];
        }

        $decodedId = decryptId($_GET['id']);
        if ($decodedId && is_numeric($decodedId)) {
            return (int) $decodedId;
        }
    }

    return 0;
}

$public_job_id = resolvePublicJobPostId($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>udhyog</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link rel="icon" type="image/png" sizes="32x32" href="img/favicon.png">
  <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">

  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Libraries CSS Files -->
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/magnific-popup/magnific-popup.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <!-- Main Stylesheet File -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/theme.css" rel="stylesheet">
  <!-- All Plugin Css -->
  <link rel="stylesheet" href="css1/plugins.css">
  <link rel="stylesheet" href="css1/main.css">

  <link rel="stylesheet" href="css/modern-ui-enhancements.css">
  <?php
// Get job data for meta tags early
$meta_job_id = $public_job_id;

$meta_row = null;
if ($meta_job_id) {
    $meta_sql = "SELECT job_post.*, company.companyname, company.logo 
                 FROM job_post 
                 LEFT JOIN company ON job_post.id_company = company.id_company 
                 WHERE id_jobpost = '$meta_job_id'";
    $meta_result = $conn->query($meta_sql);
    if ($meta_result && $meta_result->num_rows > 0) {
        $meta_row = $meta_result->fetch_assoc();
    }
}

$og_title    = $meta_row ? $meta_row['jobtitle'] . ' - ' . $meta_row['joblocation'] . ' - ' . $meta_row['companyname'] : 'Job Opening - Udhyog';
$og_desc     = $meta_row ? strip_tags(substr($meta_row['description'], 0, 150)) . ' Apply Now!' : 'Find jobs on Udhyog.com';
$og_image    = $meta_row && !empty($meta_row['logo']) ? 'https://www.udhyog.com/uploads/logo/' . $meta_row['logo'] : 'https://www.udhyog.com/img/udhyog.png';
$og_url      = 'https://www.udhyog.com/' . $_SERVER['REQUEST_URI'];
?>

<!-- Open Graph Meta Tags -->
<meta property="og:type"        content="website">
<meta property="og:title"       content="<?php echo htmlspecialchars($og_title); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($og_desc); ?>">
<meta property="og:image"       content="<?php echo $og_image; ?>">
<meta property="og:url"         content="<?php echo $og_url; ?>">
<meta property="og:site_name"   content="Udhyog.com">

<!-- Twitter Card -->
<meta name="twitter:card"        content="summary">
<meta name="twitter:title"       content="<?php echo htmlspecialchars($og_title); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($og_desc); ?>">
<meta name="twitter:image"       content="<?php echo $og_image; ?>">

<!-- Page Title -->
<title><?php echo htmlspecialchars($og_title); ?></title>

</head>
<style>
  .content {
    margin-left: 270px;
  }

  #about .about-img {
    margin-left: 80px;
  }

  .cls {
    text-align: justify;
    line-height: 27px;
  }

  .dropdown-header {
    font-size: 15px;
    color: black;
    font-weight: 700 !important;

  }

  .btn-primary {
    margin: 10px;
  }

  body {
    background: #f4f5f7;
  }

  .job-page-wrapper {
    max-width: 900px;
    margin: 40px auto;
  }

  /* ================= TOP CARD ================= */

  .job-summary-card {
    background: #fff;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
  }

  .job-title {
    font-weight: 600;
    font-size: 20px;
  }

  .company-row {
    margin-top: 5px;
    color: #666;
  }

  .rating {
    color: #ffb400;
    margin-left: 10px;
    font-size: 14px;
  }

  .reviews {
    color: #777;
    margin-left: 4px;
  }

  .job-meta {
    margin-top: 12px;
    color: #555;
  }

  .job-meta span {
    margin-right: 20px;
  }

  .job-location {
    margin-top: 6px;
    color: #666;
  }

  .company-logo {
    height: 60px;
    border-radius: 10px;
    margin-bottom: 15px;
  }

  .apply-buttons .btn {
    display: block;
    margin-bottom: 8px;
    width: 170px;
  }

  .job-extra-row {
    background: #fff;
    margin-top: 10px;
    border-radius: 12px;
    font-size: 14px;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  @media (max-width: 768px) {
    .job-extra-row {
      flex-direction: column;
      align-items: flex-start;
      /* optional: left-align items */
      gap: 8px;
      /* optional spacing between items */
    }
  }

  /* ================= DESCRIPTION CARD ================= */

  .job-description-card {
    background: #fff;
    border-radius: 16px;
    padding: 25px;
    margin-top: 20px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
  }

  .job-description {
    overflow-wrap: anywhere;
  }

  .section-title {
    margin-top: 20px;
    font-weight: 600;
  }

  .info-grid p {
    margin: 5px 0;
  }

  .skill-pill {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    background: #f1f2f6;
    font-size: 13px;
    margin: 5px 5px 0 0;
  }

  .skill-pill {
    display: inline-block;
    padding: 6px 12px;
    margin: 5px;
    border-radius: 20px;
    background: #f1f1f1;
    /* normal skill color */
    font-size: 13px;
  }

  .skill-pill.important-skill {
    background: #00c0ef;
    /* important skill color */
    color: #fff;
  }
   @media (min-width: 992px) {
    .nav-menu>li:nth-last-child(-n+3)>ul {
      left: auto !important;
      right: 0 !important;
    }
  }

  .menu-has-children .menu-has-children>ul {
    left: auto;
    right: 100%;
  }
  .job-meta {
    margin-top: 12px;
    color: #555;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
</style>

<body id="body">

  <!--==========================
    Top Bar
  ============================-->
  <section id="topbar" class="d-none d-lg-block">
    <div class="container clearfix">
      <div class="contact-info float-left">
        <i class="fa fa-envelope-o"></i> <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a>
        <i class="fa fa-phone"></i>9840684189
      </div>
      <div class="social-links float-right">
        <a href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
        <a href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
        <a href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
        <a href="https://t.me/udhyogjobs" class="google-plus"><i class="fa fa-telegram"></i></a>
        <a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
      </div>
    </div>
  </section>

  <!--==========================
    Header
  ============================-->
  <header id="header">
    <div class="container">

      <div id="logo" class="pull-left">
        <h1><a href="index.php"><img src="img/udhyog.png" alt="jobs" title="Jobs , Recruitment , Job Search, Employment , Job Vacancies"></a></h1>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <?php if (empty($_SESSION['id_user']) && empty($_SESSION['id_company'])) { ?>
            <li><a href="login-company.php">POST A JOB</a></li>

            <li class="menu-has-children"><a href="#">JOBSEEKER</a>
              <ul>
                <li><a href="register-candidates.php">JobSeeker Register</a></li>
                <li><a href="login-candidates.php">JobSeeker Login</a></li>
              </ul>
            </li>

            <li class="menu-has-children"><a href="#">EMPLOYER</a>
              <ul>
                <li><a href="register-company.php">Employer Register</a></li>
                <li><a href="login-company.php">Employer Login</a></li>
              </ul>
            </li>

            <li class="menu-has-children"><a href="#">SERVICES</a>
              <ul>
                <li class="menu-has-children"><a href="#">EMPLOYERS</a>
                  <ul>
                    <li><a href="Resume database/index.php">Resume Database </a></li>
                    <li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                    <li><a href="contactus.php">Head Hunting</a></li>
                    <li><a href="rec_hiresupport.php">Hiring Support</a></li>
                    <li><a href="rec_staff.php">Staffing Solution</a></li>
                    <li><a href="contactus.php">Back Ground Verification</a></li>
                    <li class="divider"></li>
                    <li class="dropdown-header"><b>OTHERS</b></li>
                    <li><a href="contactus.php">Contact Us</a></li>
                    <li><a href="contactus.php">FAQ</a></li>
                  </ul>
                </li>

                <li class="menu-has-children"><a href="#">JOBSEEKERS</a>
                  <ul>
                    <li><a href="Resume/index.php">Resume Writing</a></li>
                    <li><a href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                    <li><a href="job_certificationcourse.php">Certification Courses</a></li>
                    <li class="divider"></li>
                    <li class="dropdown-header"><b>OTHERS</b></li>
                    <li><a href="contactus.php">Contact Us</a></li>
                    <li><a href="contactus.php">FAQ</a></li>
                  </ul>
                </li>
                <li class="menu-has-children"><a href="#">TRAINING</a>
                  <ul>
                    <li><a href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                    <li><a href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                    <li><a href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                    <li><a href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                    <li><a href="http://trainer.udhyog.com/">Soft Skill Up</a></li>
                  </ul>


                </li>
              </ul>
            </li>

            <li class="menu-has-children"><a href="#">BLOG</a>
              <ul>
                <li><a href="blog_interview.php">Interview Tips</a></li>
                <li><a href="blog_hrarticles.php">HR Articles</a></li>
                <li><a href="contactus.php">Govt. Notifications</a></li>
                <li><a href="contactus.php">Registration Form</a></li>
                <li><a href="contactus.php">Testimonials</a></li>

              </ul>
            </li>
            <li class="menu-has-children"><a href="#">VAS</a>
              <ul>
                <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                <li><a href="brand.php"> Branding / Advertisement</a></li>
                <li><a href="contactus.php"> Campus Interview</a></li>
                <li><a href="contactus.php"> Internship</a></li>
                <li><a href="contactus.php"> Educational Trust</a></li>
                <li><a href="contactus.php"> CSR Activities</a></li>

              </ul>
            </li>
            <li class="menu-has-children"><a href="#">LOGIN</a>
              <ul>
                <li><a href="login-candidates.php">JobSeeker Login</a></li>
                <li><a href="login-company.php">Employer login</a></li>
              </ul>
            </li>
            <?php } else {

            if (isset($_SESSION['id_user'])) {
            ?>
              <li><a href="login-company.php">POST A JOB</a></li>
              <li class="menu-has-children"><a href="#">JOBSEEKER</a>
                <ul>
                  <li><a href="register-candidates.php">JobSeeker Register</a></li>
                  <li><a href="login-candidates.php">JobSeeker Login</a></li>
                </ul>
              </li>
              <li class="menu-has-children"><a href="#">EMPLOYER</a>
                <ul>
                  <li><a href="register-company.php">Employer Register</a></li>
                  <li><a href="login-company.php">Employer Login</a></li>
                </ul>
              </li>
              <li class="menu-has-children"><a href="#">SERVICES</a>
                <ul>
                  <li class="menu-has-children"><a href="#">EMPLOYERS</a>
                    <ul>

                      <li><a href="Resume database/index.php">Resume Database </a></li>
                      <li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                      <li><a href="contactus.php">Head Hunting</a></li>
                      <li><a href="rec_hiresupport.php">Hiring Support</a></li>
                      <li><a href="rec_staff.php">Staffing Solution</a></li>
                      <li><a href="contactus.php">Back Ground Verification</a></li>
                      <li class="divider"></li>
                      <li class="dropdown-header">OTHERS</li>
                      <li><a href="contactus.php">Contact Us</a></li>
                      <li><a href="contactus.php">FAQ</a></li>
                    </ul>
                  </li>

                  <li class="menu-has-children"><a href="#">JOBSEEKERS</a>
                    <ul>
                      <li><a href="Resume/index.php">Resume Writing</a></li>
                      <li><a href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                      <li><a href="job_certificationcourse.php">Certification Courses</a></li>
                      <li class="divider"></li>
                      <li class="dropdown-header">OTHERS</li>
                      <li><a href="contactus.php">Contact Us</a></li>
                      <li><a href="contactus.php">FAQ</a></li>
                    </ul>
                  </li>
                  <li class="menu-has-children"><a href="#">TRAINING</a>
                    <ul>
                      <li><a href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                      <li><a href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                      <li><a href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                      <li><a href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                      <li><a href="http://trainer.udhyog.com/">Soft Skill Up</a></li>

                    </ul>
                  </li>
                </ul>
              </li>
              <li class="menu-has-children"><a href="#">BLOG</a>
                <ul>
                  <li><a href="blog_interview.php">Interview Tips</a></li>
                  <li><a href="blog_hrarticles.php">HR Articles</a></li>
                  <li><a href="contactus.php">Govt. Notifications</a></li>
                  <li><a href="contactus.php">Registration Form</a></li>
                  <li><a href="contactus.php">Testimonials</a></li>

                </ul>
              </li>
              <li class="menu-has-children"><a href="#">VAS</a>
                <ul>
                  <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                  <li><a href="brand.php"> Branding / Advertisement</a></li>
                  <li><a href="contactus.php"> Educational Trust</a></li>
                  <li><a href="contactus.php"> CSR Activities</a></li>
                  <li><a href="contactus.php"> Campus Interview</a></li>
                </ul>
              </li>
              <?php

              $sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
              $result = $conn->query($sql);
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
              ?>
                  <li class="menu-has-children"><a href="#">Hi, <?php echo $row['firstname']; ?><?php }
                                                                                            } ?> </a>
                    <ul>
                      <li><a href="resume_service.php">Order</a></li>
                      <li><a href="index.php">Dashboard</a></li>
                      <li><a href="viewprofile.php">View profile</a></li>
                      <li><a href="jobs.php">Jobs</a></li>
                      <li><a href="settings.php">Settings</a></li>
                      <li><a href="../logout.php">Logout</a></li>
                    </ul>

                  </li>

                  <?php } else {

                  if (isset($_SESSION['id_company'])) {
                  ?>
                    <li><a href="login-company.php">POST A JOB</a></li>
                    <li class="menu-has-children"><a href="#">JOBSEEKER</a>
                      <ul>
                        <li><a href="register-candidates.php">JobSeeker Register</a></li>
                        <li><a href="login-candidates.php">JobSeeker Login</a></li>
                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">EMPLOYER</a>
                      <ul>
                        <li><a href="register-company.php">Employer Register</a></li>
                        <li><a href="login-company.php">Employer Login</a></li>
                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">SERVICES</a>
                      <ul>
                        <li class="menu-has-children"><a href="#">EMPLOYERS</a>
                          <ul>

                            <li><a href="Resume database/index.php">Resume Database </a></li>
                            <li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                            <li><a href="contactus.php">Head Hunting</a></li>
                            <li><a href="rec_hiresupport.php">Hiring Support</a></li>
                            <li><a href="rec_staff.php">Staffing Solution</a></li>
                            <li><a href="contactus.php">Back Ground Verification</a></li>
                            <li class="divider"></li>
                            <li class="dropdown-header">OTHERS</li>
                            <li><a href="contactus.php">Contact Us</a></li>
                            <li><a href="contactus.php">FAQ</a></li>
                          </ul>
                        </li>

                        <li class="menu-has-children"><a href="#">JOBSEEKERS</a>
                          <ul>
                            <li><a href="Resume/index.php">Resume Writing</a></li>
                            <li><a href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                            <li><a href="job_certificationcourse.php">Certification Courses</a></li>
                            <li class="divider"></li>
                            <li class="dropdown-header">OTHERS</li>
                            <li><a href="contactus.php">Contact Us</a></li>
                            <li><a href="contactus.php">FAQ</a></li>
                          </ul>
                        </li>
                        <li class="menu-has-children"><a href="#">TRAINING</a>
                          <ul>
                            <li><a href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                            <li><a href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                            <li><a href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                            <li><a href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                            <li><a href="http://trainer.udhyog.com/">Soft Skill Up</a></li>

                          </ul>
                        </li>
                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">BLOG</a>
                      <ul>
                        <li><a href="blog_interview.php">Interview Tips</a></li>
                        <li><a href="blog_hrarticles.php">HR Articles</a></li>
                        <li><a href="contactus.php">Govt. Notifications</a></li>
                        <li><a href="contactus.php">Registration Form</a></li>
                        <li><a href="contactus.php">Testimonials</a></li>

                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">VAS</a>
                      <ul>
                        <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                        <li><a href="brand.php"> Branding / Advertisement</a></li>
                        <li><a href="contactus.php"> Educational Trust</a></li>
                        <li><a href="contactus.php"> CSR Activities</a></li>
                        <li><a href="contactus.php"> Campus Interview</a></li>
                      </ul>
                    </li>

                    <?php

                    $sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                      while ($row = $result->fetch_assoc()) {
                    ?>
                        <li class="menu-has-children"><a href="#">
                            <img src="../uploads/logo/<?php echo $row['logo']; ?>"
                              onerror="this.onerror=null;this.src='./img/office.png';"
                              class="rounded-circle z-depth-0"
                              style="width: 35px; height: 35px; object-fit: cover; margin-right: 8px;">
                        <?php }
                    } ?> </a>
                          <ul>
                            <li><a href="company/index.php">Dashboard</a></li>
                            <li><a href="company/edit-company.php">Edit Profile</a></li>
                            <li><a href="company/create-job-post.php">Create job post</a></li>
                            <li><a href="company/setting.php">Setting</a></li>
                            <li><a href="../logout.php">Logout</a></li>
                          </ul>

                        </li>
                  <?php }
                }
              } ?>


        </ul>
      </nav>
    </div>
  </header>





  <main id="main">




    <?php

$sql = "SELECT * FROM job_post 
    LEFT JOIN company 
    ON job_post.id_company = company.id_company 
    WHERE id_jobpost='" . intval($public_job_id) . "'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
    ?>

        <?php
        $id = $row['id_jobpost'];

        $importantSkills = [];

        $sqlImp = "SELECT important_skills 
           FROM job_important_skills
           WHERE jobpost_id = '$id'";

        $resultImp = $conn->query($sqlImp);

        if ($resultImp && $resultImp->num_rows > 0) {
          $impRow = $resultImp->fetch_assoc();
          $importantSkills = array_map('trim', explode(',', strtolower($impRow['important_skills'])));
        }

        $query = "SELECT COUNT(*) AS total FROM apply_job_post WHERE id_jobpost = '$id'";
        $result = mysqli_query($conn, $query);
        $countRow = mysqli_fetch_assoc($result);
        $totalApplicants = $countRow['total'];

        // Convert to 100+, 200+, etc
        if ($totalApplicants >= 100) {
          $displayCount = floor($totalApplicants / 100) * 100 . "+";
        } else {
          $displayCount = $totalApplicants;
        }
        ?>


        <div class="job-page-wrapper">

          <!-- ================= TOP SUMMARY CARD ================= -->
          <div class="job-summary-card">

            <div class="summary-left">
              <h4 class="job-title">
                <?php echo $row['jobtitle']; ?> - <?php echo $row['joblocation']; ?>
              </h4>

              <div class="company-row">
                <span class="company-name">
                  <?php echo $row['companyname']; ?>
                </span>

              </div>

            <div class="job-meta">
    <span>
        <i class="fa fa-briefcase"></i>
        <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?>
    </span>

    <span>
        <?php if ($row['currency'] === 'INR'): ?>
            <span style="font-size:13px; margin-right:3px;">₹</span>
            <?php echo indianFormat($row['min_salary']); ?> - <?php echo indianFormat($row['max_salary']); ?> (<?php echo $row['exp_annum']; ?>)
        <?php elseif ($row['currency'] === 'Dollar'): ?>
            <i class="fa fa-usd"></i> <?php echo $row['currency']; ?> <?php echo indianFormat($row['min_salary']); ?> - <?php echo indianFormat($row['max_salary']); ?> (<?php echo $row['exp_annum']; ?>)
        <?php else: ?>
            <i class="fa fa-money"></i> <?php echo indianFormat($row['min_salary']); ?> - <?php echo indianFormat($row['max_salary']); ?> (<?php echo $row['exp_annum']; ?>)
        <?php endif; ?>
    </span>

    <span>
        <i class="fa fa-map-marker"></i>
        <?php echo $row['joblocation']; ?>
    </span>
</div>



              <div class="job-extra-row">
                <div class="flex flex-col md:flex-row gap-4">
                  <span>Posted: <?php echo date("d M Y", strtotime($row['createdat'])); ?></span>
                  <span class="ml-2 mr-2"> | Openings: <?php echo $row['hire']; ?></span>
                  <span class="ml-2 mr-2">
                    | Applicants: <?php echo $displayCount; ?>
                  </span>

                </div>
         <div class="mt-6">
  <a href="register-candidates.php" class="btn btn-secondary">
    Register to apply
  </a>
  <a href="login-candidates.php?redirect=<?php echo urlencode('view-job-post.php?id=' . $row['id_jobpost']); ?>" class="btn btn-primary">
    Apply
  </a>
<?php
$desc_slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', trim(substr(strip_tags(stripcslashes($row['description'])), 0, 50))));
$desc_slug = trim($desc_slug, '-');
$job_id = $row['id_jobpost'];
?>
<button onclick="copyLink()" class="btn btn-default" id="copyBtn" style="margin:10px;">
    <i class="fa fa-copy"></i> Copy Link
</button>
</div>
              </div>
            </div>


          </div>

          <!-- Divider Row -->



          <!-- ================= DESCRIPTION CARD ================= -->

          <div class="job-description-card">

            <h5 class="mt-4">Job Description</h5>
            <div class="job-description">
              <?php echo $row['description']; ?>
            </div>


            <h5 class="section-title">Required Candidate profile</h6>


              <div class="info-grid">
                <p><strong>Role:</strong> <?php echo $row['role']; ?></p>
                <p><strong>Industry Type:</strong> <?php echo $row['industrytype']; ?></p>
                <p><strong>Job Type:</strong> <?php echo $row['jobtype']; ?></p>
                <p><strong>Functional Area:</strong> <?php echo $row['fun_area']; ?></p>
                <p><strong>Education:</strong> <?php echo $row['qualification']; ?></p>
                <p><strong>Languages Known:</strong> <?php echo $row['languagesknown']; ?></p>
              </div>

              <h6 class="section-title">Key Skills</h6>

              <div class="skills-wrapper">
                <?php

                $skills = array_map('trim', explode(",", $row['skills']));

                $importantList = [];
                $otherList = [];

                // split skills
                foreach ($skills as $skill) {

                  if (in_array(strtolower($skill), $importantSkills)) {
                    $importantList[] = $skill;
                  } else {
                    $otherList[] = $skill;
                  }
                }

                // important skills first
                $finalSkills = array_merge($importantList, $otherList);

                // display
                foreach ($finalSkills as $skill) {

                  if (in_array(strtolower($skill), $importantSkills)) {
                    echo "<span class='skill-pill important-skill'>$skill</span>";
                  } else {
                    echo "<span class='skill-pill'>$skill</span>";
                  }
                }

                ?>
              </div>

          </div>

        </div>


        <?php
      }
} else {
      $get_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
      $sql = "SELECT * FROM job_post INNER JOIN consultant ON job_post.id_consultant=consultant.id_consultant WHERE id_jobpost='$get_id'";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
        ?>

          <section id="about" class="wow fadeInUp">
            <div class="container">
              <div class="row">
                <div class="col-md-9 bg-white padding-2">
                  <div class="pull-left">

                    <h2><b><?php echo $row['jobtitle']; ?></b></h2>
                  </div>
                  <div class="pull-right">
                    <a href="user1/recom_jobs.php" class="btn btn-primary"><i class="fa fa-arrow-circle-left"></i> Back</a>
                  </div>
                  <div class="clearfix"></div>
                  <hr>
                  <div>
                    <p><span class="margin-right-10"><i class="fa fa-location-arrow text-green"></i> <?php echo $row['city']; ?></span> <i class="fa fa-calendar text-green"></i> <?php echo date("d-M-Y", strtotime($row['createdat'])); ?></p>
                  </div>
                  <h1>Job Description:</h1>
                  <div class="cls">
                    <?php
                    echo $row['description'];


                    ?>
                  </div><br>
                  <div>
                    <p><em style="color:#999;">Industry Type: </em><span><?php echo $row['industry']; ?></span></p>
                    <p><em style="color:#999;">Employment Type: </em><span><?php echo $row['jobtype']; ?></span></p>
                    <p><em style="color:#999;">Salary: </em><span><?php echo $row['maximumsalary']; ?></span></p>
                    <p><em style="color:#999;">Job Locatioin: </em><span><?php echo $row['joblocation']; ?></span></p>
                    <p><em style="color:#999;">Skills: </em><span><?php echo $row['skills']; ?></span></p>
                    <p><em style="color:#999;">Qualification: </em><span><?php echo $row['qualification']; ?></span></p>
                    <p><em style="color:#999;">Experience: </em><span><?php echo $row['exp']; ?> Years</span></p>

                  </div>
                  <?php
                  if (isset($_SESSION["id_user"]) && empty($_SESSION['consultantLogged'])) { ?>
                    <div>
                      <a href="apply.php?id=<?php echo $row['id_jobpost']; ?>" class="btn btn-success btn-flat margin-top-50">APPLY FOR THIS JOB</a>
                    </div>
                  <?php } ?>


                </div>
                <!--<div class="col-md-3">
            <div class="thumbnail">
              <img src="uploads/logo/<?php echo $row['logo']; ?>" alt="companylogo">
              <div class="caption text-center">
                <h3><?php echo $row['consultantname']; ?></h3>
                <p><a href="#" class="btn btn-primary btn-flat" role="button">More Info</a>
                <hr>
                <div class="row">
                  <div class="col-md-4"><a href=""><i class="fa fa-address-card-o"></i> Apply</a></div>
                  <div class="col-md-4"><a href=""><i class="fa fa-warning"></i> Report</a></div>
                  <div class="col-md-4"><a href=""><i class="fa fa-envelope"></i> Email</a></div>
                </div>
              </div>
            </div>
          </div>---->
              </div>
            </div>
          </section>

    <?php
        }
      }
    }
    ?>

  </main>



  <footer class="nb-footer wow fadeInUp">
    <?php include "footer.php"; ?>
  </footer>

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <!-- JavaScript Libraries -->
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/magnific-popup/magnific-popup.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>

  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>

  <script>
    $(document).ready(function() {
      if ($(window).width() < 768) {
        $('.menu-has-children > a').on('click', function(e) {
          e.preventDefault();

          var parent = $(this).parent();

          parent.toggleClass('active');
          parent.children('ul').slideToggle(300);

          // Close other open menus
          parent.siblings('.menu-has-children').removeClass('active')
            .children('ul').slideUp(300);
        });
      }
    });
  </script>
<script>
function copyLink() {
    var jobSlug = "<?php echo $desc_slug . '-' . $job_id; ?>";
   var basePath = "<?php $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'); echo $basePath === '' || $basePath === '.' ? '' : $basePath; ?>";
   var jobUrl = window.location.protocol + '//' + window.location.host + basePath + '/view-job-post1.php?job=' + jobSlug;

    function showCopied() {
        var btn = document.getElementById('copyBtn');
        btn.innerHTML = '<i class="fa fa-check"></i> Copied!';
        btn.classList.remove('btn-default');
        btn.classList.add('btn-success');
        setTimeout(function() {
            btn.innerHTML = '<i class="fa fa-copy"></i> Copy Link';
            btn.classList.remove('btn-success');
            btn.classList.add('btn-default');
        }, 2000);
    }

    function fallbackCopy() {
        var temp = document.createElement('textarea');
        temp.value = jobUrl;
        temp.style.position = 'fixed';
        temp.style.opacity = '0';
        document.body.appendChild(temp);
        temp.focus();
        temp.select();
        try { document.execCommand('copy'); showCopied(); } catch(e) {}
        document.body.removeChild(temp);
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(jobUrl).then(showCopied).catch(fallbackCopy);
    } else {
        fallbackCopy();
    }
}
</script>

</body>

</html>
