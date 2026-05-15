<?php
session_start();
require_once("db.php");
?>


<?php



// ✅ ADD THIS FUNCTION HERE

function timeAgo($datetime)
{
  $timestamp = strtotime($datetime);
  $currentTime = time(); // uses system timezone
  $diff = $currentTime - $timestamp;

  if ($diff < 60) {
    return "Just now";
  }

  $minutes = floor($diff / 60);
  if ($minutes < 60) {
    return $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago";
  }

  $hours = floor($minutes / 60);
  if ($hours < 24) {
    return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
  }

  $days = floor($hours / 24);
  if ($days < 30) {
    return $days . " day" . ($days > 1 ? "s" : "") . " ago";
  }

  $months = floor($days / 30);
  if ($months < 12) {
    return $months . " month" . ($months > 1 ? "s" : "") . " ago";
  }

  $years = floor($months / 12);
  return $years . " year" . ($years > 1 ? "s" : "") . " ago";
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <!-- COMMON TAGS -->
  <meta charset="utf-8">
  <title>Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com </title>
  <meta name="google-site-verification" content="-bQcql4qPkKXR7fRY8QSdvLUhpFrjqQwz1taR9zTUec" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="keywords" content="jobs in India, job search, employment opportunities, career portal, job vacancies, recruitment, fresher jobs, experienced jobs, job portal India, online job search, job listings, career opportunities, job openings, employment portal, job site India, job board, career search, job finder, recruitment portal, job marketplace">
  <!-- Search Engine -->
  <meta name="description" content="Udhyog.com - India's leading job portal connecting job seekers with 20,000+ employers. Search and apply to millions of job opportunities across top companies, industries and locations. Find your dream job today!">
  <meta name="image" content="https://www.udhyog.com/img/favicon.jpg">
  <!-- Schema.org for Google -->
  <meta itemprop="name" content="Udhyog - India's Premier Job Portal">
  <meta itemprop="description" content="Udhyog.com - India's leading job portal connecting job seekers with 20,000+ employers. Search and apply to millions of job opportunities across top companies, industries and locations. Find your dream job today!">
  <meta itemprop="image" content="https://www.udhyog.com/img/favicon.jpg">
  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Udhyog - India's Premier Job Portal | Find Jobs & Career Opportunities">
  <meta name="twitter:description" content="Connect with 1,000+ employers. Apply to millions of job opportunities across top companies. Register free and find your dream job today!">
  <meta name="twitter:image" content="https://www.udhyog.com/img/favicon.jpg">
  <meta name="twitter:site" content="@udhyogjobsite">
  <!-- Open Graph general (Facebook, Pinterest & Google+) -->
  <meta property="og:title" content="Udhyog - India's Premier Job Portal | Find Jobs & Career Opportunities">
  <meta property="og:description" content="Connect with 1,000+ employers. Apply to millions of job opportunities across top companies. Register free and find your dream job today!">
  <meta property="og:image" content="https://www.udhyog.com/img/favicon.jpg">
  <meta property="og:url" content="https://www.udhyog.com">
  <meta property="og:site_name" content="Udhyog Job Portal">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_IN">

  <!-- Favicons -->
  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">
  <!-- Bootstrap CSS File -->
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
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css">
  <!-- Modern UI Enhancements -->
  <link rel="stylesheet" href="css/modern-ui-enhancements.css">
  <!-- <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css"> -->



  <script data-ad-client="ca-pub-2172532281995074" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>

  <!-- Structured Data for SEO -->
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Udhyog Job Portal",
      "url": "https://www.udhyog.com",
      "description": "India's leading job portal connecting job seekers with employers",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://www.udhyog.com/search?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
  </script>
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Udhyog",
      "url": "https://www.udhyog.com",
      "logo": "https://www.udhyog.com/img/udhyog.png",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+91-44-79667735",
        "contactType": "Customer Service",
        "email": "contactus@udhyog.com",
        "areaServed": "IN",
        "availableLanguage": "English"
      },
      "sameAs": [
        "https://www.facebook.com/udhyog.jobsite.5",
        "https://twitter.com/udhyogjobsite",
        "https://www.linkedin.com/in/udhyog-jobsite-667b2417b/",
        "https://www.instagram.com/udhyogjob/",
        "https://t.me/udhyogjobs"
      ]
    }
  </script>

</head>
<style>
  h1 { margin: 12px; }

  .companies { margin-top: 0px !important; }

  .company-logo1 img { max-width: 200px; max-height: 200px; }
  .company-logo img  { max-width: 200px; max-height: 200px; }
  .center-block { display: block; }

  .dropdown-header {
    font-size: 14px;
    color: black;
    font-weight: 800 !important;
    padding: 3px 0px;
  }

  div.bmsTop {
    list-style-type: none;
    display: block;
    background: transparent;
    padding: 10px 15px 8px;
    margin-bottom: 10px;
    overflow: hidden;
  }

  div.bmsTop ul {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 10px;
  }

  div.bmsTop ul li:first-child {
    width: 100%;
    text-align: center;
    margin-bottom: 5px;
  }

  div.bmsTop ul li {
    display: flex !important;
    align-items: center;
    justify-content: center;
  }

  div.bmsTop ul li a { padding: 10px; }

  div.bmsTop ul li a img {
    max-width: 120px;
    max-height: 60px;
    object-fit: contain;
    padding: 4px;
  }

  .silver   { color: #C0C0C0; }
  .bronze   { color: #cd7f32; }
  .gold     { color: #FFD700; }
  .platinum { color: #a0b2c6; }
  .diamond  { color: #b9f2ff; }

  .pagination { display: none; }

  .sf-arrows .sf-with-ul {
    padding-right: 22px;
    text-decoration: none !important;
  }

  .company-content { padding-left: 15px; }
  #about .about-img { margin-left: 80px; }

  input#go {
    background-color: #e0e0e0;
    color: #4e75e8;
    padding: 5px;
    border: 1px solid #111;
  }

  input#go:hover {
    color: #4c9ed9;
    padding: 6px;
    border: 1px solid #e20f7d;
  }

  .callout {
    position: fixed;
    bottom: 35px;
    right: 20px;
    margin-left: 20px;
    max-width: 300px;
    z-index: 1;
  }

  .callout-header {
    padding: 25px 15px;
    background: #555;
    font-size: 30px;
    color: white;
  }

  .callout-container {
    padding: 15px;
    background-color: #ccc;
    color: black;
  }

  .closebtn {
    position: absolute;
    top: 5px;
    right: 15px;
    color: white;
    font-size: 30px;
    cursor: pointer;
  }

  .closebtn:hover { color: lightgrey; }

  #clients .owl-dot { display: none !important; }

  .main-banner .btn.seub-btn,
  .searchBtn {
    background: #00c0ef;
    color: #fff;
    font-weight: 600;
    padding: 16px 25px;
    border-radius: 12px;
    width: 100%;
    border: none;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .brows-btn { background: #00c0ef; }

  .counter {
    background: #00c0ef !important;
    padding: 60px 0;
  }

  .owl-theme .owl-controls .owl-page.active span,
  .owl-theme .owl-controls.clickable .owl-page:hover span {
    border: 4px solid #00c0ef;
  }

  nav.navbar.bootsnav li.dropdown ul.dropdown-menu > li > a {
    padding: 10px 6px !important;
  }

  #header { border-bottom: solid 1px #e0e0e0; }

  .nav-menu ul { margin: 19px 0 0 0; }
  .nav-menu a  { padding: 10px !important; }

  .jobs-section { padding: 40px; }

  .package-box { margin-top: 30px; }

  h2#ui-id-1 {
    color: #fff;
    background: #2196f3;
    padding: 15px;
    box-shadow: 0px 4px 10px 0px rgba(158,157,157,0.98);
  }

  #accordion i { float: right; margin-right: 15px; }

  .float {
    position: fixed;
    width: 50px;
    height: 50px;
    bottom: 600px;
    right: 5px;
    background-color: #0fe627;
    color: #FFF;
    border-radius: 50px;
    text-align: center;
    font-size: 30px;
    box-shadow: 2px 2px 3px #999;
    z-index: 100;
    margin-right: 25px;
  }

  .my-float { margin-top: 10px; }

  .glow-badge {
    font-size: 1rem;
    padding: 6px 12px;
    animation: glow 1.5s infinite alternate;
  }
  .main-banner {
  position: relative;
}

.main-banner::before {
  content: '';
  position: absolute;
  inset: 0;                                    
  background: url(img/bg.jpeg) no-repeat center / cover;
  filter: brightness(0.7);                    
  z-index: 0;
}

.main-banner .container {
  position: relative;
  z-index: 1;                                  
}
```



  @keyframes glow {
    from { box-shadow: 0 0 5px rgba(40,167,69,0.5); }
    to   { box-shadow: 0 0 15px rgba(40,167,69,0.9); }
  }

  .menu-has-children:hover .arrow-toggle i {
    transform: rotate(180deg);
    transition: transform 0.2s ease;
  }

  /* =============================================
     DESKTOP / TABLET
  ============================================= */
  @media (min-width: 992px) {
    .nav-menu > li:nth-last-child(-n+3) > ul {
      left: auto !important;
      right: 0 !important;
    }
  }

  @media (min-width: 768px) and (max-width: 1024px) {
    div.bmsTop ul li a img { padding: 3px; }
  }

  /* =============================================
     MOBILE — single clean block
  ============================================= */
  @media (max-width: 767px) {

    .jobs-section { padding: 0; }

    div.bmsTop ul { gap: 8px; }

    div.bmsTop ul li a img {
      max-width: 90px;
      max-height: 50px;
    }

    /* Button row stacks vertically, centered */
    .register-btn-row {
      flex-direction: column !important;
      align-items: center !important;
      padding: 0 20px !important;
      gap: 10px !important;
    }

.register-btn-row > div {
  width: 100% !important;
  display: flex !important;
  justify-content: center !important;
  align-items: center !important;
  padding-left: 0 !important;
  position: relative !important;
}

    .register-btn-row .btn {
      width: 210px !important;
      min-width: 210px !important;
    }

  
@media (max-width: 767px) {
    .dropdown-header {
        color: #999 !important;
        font-size: 11px !important;
        padding-left: 20px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
    }
}





</style>

<body onload="myFunction()">



  <!--==========================
    Top Bar
  ============================-->
  <section id="topbar" class="d-none d-lg-block">
    <div class="container">
      <div class="d-flex flex-row justify-content-between">
        <div class="contact-info d-flex justify-content-center align-items-center">
          <i class="fa fa-envelope-o"></i> <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a>
          <i class="fa fa-phone"></i> 9840684189
        </div>
        <div class="social-links ">
       <a target="_blank" 
   href="https://www.youtube.com/watch?v=P6MLtAeYqKA/"   
   class="youtube" 
   title="Click here to know how to register">
   <i class="fa fa-youtube"></i>

   <a target="_blank" 
   href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/"  
   class="linkedin" 
   title="Click here to connect with us">
   <i class="fa fa-linkedin"></i>
</a>
   <a target="_blank" 
   href="https://www.instagram.com/udhyogjob/"  
   class="instagram" 
   title="Click here to follow & view job updates">
   <i class="fa fa-instagram"></i>
</a>
</a>
    <a target="_blank" 
   href="https://www.facebook.com/udhyog.jobsite.5"  
   class="facebook" 
   title="Click here to join our job community">
   <i class="fa fa-facebook"></i>
</a>
</a>
   <a target="_blank" 
   href="https://twitter.com/udhyogjobsite" 
   class="twitter" 
   title="Click here to join our job community">
   <i class="fa fa-twitter"></i>
</a>

   <a target="_blank" 
   href="https://t.me/udhyogjobs"
   class="telegram" 
   title="Click here for real time job alerts">
   <i class="fa fa-telegram"></i>
</a>

         
        </div>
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
            <li><a target="_blank" href="login-company.php">POST A JOB</a></li>

            <li class="menu-has-children"><a href="#">JOBSEEKER </a>
              <ul>
                <li><a target="_blank" href="register-candidates.php">JobSeeker Register</a></li>
                <li><a target="_blank" href="login-candidates.php">JobSeeker Login</a></li>
              </ul>
            </li>

            <li class="menu-has-children"><a href="#">EMPLOYER </a>
              <ul>
                <li><a target="_blank" href="register-company.php">Employer Register</a></li>
                <li><a target="_blank" href="login-company.php">Employer Login</a></li>
              </ul>
            </li>

            <li class="menu-has-children"><a href="#">SERVICES </a>
              <ul>
                <li class="menu-has-children"><a href="#">EMPLOYERS</a>
                  <ul>
                    <li><a target="_blank" href="resumedatabase.php">Resume Database </a></li>
                    <li><a target="_blank" href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                    <li><a target="_blank" href="contactus.php">Head Hunting</a></li>
                    <li><a target="_blank" href="rec_hiresupport.php">Hiring Support</a></li>
                    <li><a target="_blank" href="rec_staff.php">Staffing Solution</a></li>
                    <li><a target="_blank" href="contactus.php">Back Ground Verification</a></li>
                    <li class="divider"></li>
                    <li class="dropdown-header"><b>OTHERS</b></li>
                    <li><a target="_blank" href="contactus.php">Contact Us</a></li>
                    <li><a target="_blank" href="contactus.php">FAQ</a></li>
                  </ul>
                </li>

                <li class="menu-has-children"><a href="#">JOBSEEKERS</a>
                  <ul>
                    <li><a target="_blank" href="Resume/index.php">Resume Writing</a></li>
                    <li><a target="_blank" href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                    <li><a target="_blank" href="job_certificationcourse.php">Certification Courses</a></li>
                    <li class="divider"></li>
                    <li class="dropdown-header"><b>OTHERS</b></li>
                    <li><a target="_blank" href="contactus.php">Contact Us</a></li>
                    <li><a target="_blank" href="contactus.php">FAQ</a></li>
                  </ul>
                </li>
                <li class="menu-has-children"><a href="#">TRAINING</a>
                  <ul>
                    <li><a target="_blank" href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                    <li><a target="_blank" href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                    <li><a target="_blank" href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                    <li><a target="_blank" href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                    <li><a target="_blank" href="http://trainer.udhyog.com/">Soft Skill Up</a></li>
                  </ul>


                </li>
              </ul>
            </li>

            <li class="menu-has-children"><a href="#">BLOG </a>
              <ul>
                <li><a target="_blank" href="blog_interview.php">Interview Tips</a></li>
                <li><a target="_blank" href="blog_hrarticles.php">HR Articles</a></li>
                <li><a target="_blank" href="contactus.php">Govt. Notifications</a></li>
                <li><a target="_blank" href="contactus.php">Registration Form</a></li>
                <li><a target="_blank" href="contactus.php">Testimonials</a></li>

              </ul>
            </li>
            <li class="menu-has-children"><a href="#">VAS </a>
              <ul>
                <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                <li><a target="_blank" href="brand.php"> Branding / Advertisement</a></li>
                <li><a target="_blank" href="contactus.php"> Campus Interview</a></li>
                <li><a target="_blank" href="contactus.php"> Internship</a></li>
                <li><a target="_blank" href="contactus.php"> Educational Trust</a></li>
                <li><a target="_blank" href="contactus.php"> CSR Activities</a></li>

              </ul>
            </li>
            <li class="menu-has-children"><a href="#">LOGIN </a>
              <ul>
                <li><a target="_blank" href="login-candidates.php">JobSeeker Login</a></li>
                <li><a target="_blank" href="login-company.php">Employer login</a></li>
              </ul>
            </li>
            <?php } else {

            if (isset($_SESSION['id_user'])) {
            ?>
              <li><a href="login-company.php">POST A JOB</a></li>
              <li class="menu-has-children"><a href="#">JOBSEEKER </a>
                <ul>
                  <li><a target="_blank" href="register-candidates.php">JobSeeker Register</a></li>
                  <li><a target="_blank" href="login-candidates.php">JobSeeker Login</a></li>
                </ul>
              </li>
              <li class="menu-has-children"><a href="#">EMPLOYER </a>
                <ul>
                  <li><a target="_blank" href="register-company.php">Employer Register</a></li>
                  <li><a target="_blank" href="login-company.php">Employer Login</a></li>
                </ul>
              </li>
              <li class="menu-has-children"><a href="#">SERVICES </a>
                <ul>
                  <li class="menu-has-children"><a href="#">EMPLOYERS</a>
                    <ul>
                      <li><a target="_blank" href="resumedatabase.php">Resume Database </a></li>
                      <li><a target="_blank" href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                      <li><a target="_blank" href="contactus.php">Head Hunting</a></li>
                      <li><a target="_blank" href="rec_hiresupport.php">Hiring Support</a></li>
                      <li><a target="_blank" href="rec_staff.php">Staffing Solution</a></li>
                      <li><a target="_blank" href="contactus.php">Back Ground Verification</a></li>
                      <li class="divider"></li>
                      <li class="dropdown-header">OTHERS</li>
                      <li><a target="_blank" href="contactus.php">Contact Us</a></li>
                      <li><a target="_blank" href="contactus.php">FAQ</a></li>
                    </ul>
                  </li>

                  <li class="menu-has-children"><a href="#">JOBSEEKERS</a>
                    <ul>
                      <li><a target="_blank" href="Resume/index.php">Resume Writing</a></li>
                      <li><a target="_blank" href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                      <li><a target="_blank" href="job_certificationcourse.php">Certification Courses</a></li>
                      <li class="divider"></li>
                      <li class="dropdown-header">OTHERS</li>
                      <li><a target="_blank" href="contactus.php">Contact Us</a></li>
                      <li><a target="_blank" href="contactus.php">FAQ</a></li>
                    </ul>
                  </li>
                  <li class="menu-has-children"><a href="#">TRAINING</a>
                    <ul>
                      <li><a target="_blank" href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                      <li><a target="_blank" href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                      <li><a target="_blank" href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                      <li><a target="_blank" href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                      <li><a target="_blank" href="http://trainer.udhyog.com/">Soft Skill Up</a></li>

                    </ul>
                  </li>
                </ul>
              </li>
              <li class="menu-has-children"><a href="#">BLOG </a>
                <ul>
                  <li><a target="_blank" href="blog_interview.php">Interview Tips</a></li>
                  <li><a target="_blank" href="blog_hrarticles.php">HR Articles</a></li>
                  <li><a target="_blank" href="contactus.php">Govt. Notifications</a></li>
                  <li><a target="_blank" href="contactus.php">Registration Form</a></li>
                  <li><a target="_blank" href="contactus.php">Testimonials</a></li>

                </ul>
              </li>
              <li class="menu-has-children"><a href="#">VAS </a>
                <ul>
                  <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                  <li><a target="_blank" href="brand.php"> Branding / Advertisement</a></li>
                  <li><a target="_blank" href="contactus.php"> Educational Trust</a></li>
                  <li><a target="_blank" href="contactus.php"> CSR Activities</a></li>
                  <li><a target="_blank" href="contactus.php"> Campus Interview</a></li>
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
                      <li><a target="_blank" href="resume_service.php">Order</a></li>
                      <li><a target="_blank" href="index.php">Dashboard</a></li>
                      <li><a target="_blank" href="viewprofile.php">View profile</a></li>
                      <li><a target="_blank" href="jobs.php">Jobs</a></li>
                      <li><a target="_blank" href="settings.php">Settings</a></li>
                      <li><a target="_blank" href="../logout.php">Logout</a></li>
                    </ul>

                  </li>

                  <?php } else {

                  if (isset($_SESSION['id_company'])) {
                  ?>
                    <li><a target="_blank" href="login-company.php">POST A JOB</a></li>
                    <li class="menu-has-children"><a href="#">JOBSEEKER </a>
                      <ul>
                        <li><a target="_blank" href="register-candidates.php">JobSeeker Register</a></li>
                        <li><a target="_blank" href="login-candidates.php">JobSeeker Login</a></li>
                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">EMPLOYER </a>
                      <ul>
                        <li><a target="_blank" href="register-company.php">Employer Register</a></li>
                        <li><a target="_blank" href="login-company.php">Employer Login</a></li>
                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">SERVICES </a>
                      <ul>
                        <li class="menu-has-children"><a href="#">EMPLOYERS</a>
                          <ul>

                            <li><a target="_blank" href="resumedatabase.php">Resume Database </a></li>
                            <li><a target="_blank" href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                            <li><a target="_blank" href="contactus.php">Head Hunting</a></li>
                            <li><a target="_blank" href="rec_hiresupport.php">Hiring Support</a></li>
                            <li><a target="_blank" href="rec_staff.php">Staffing Solution</a></li>
                            <li><a target="_blank" href="contactus.php">Back Ground Verification</a></li>
                            <li class="divider"></li>
                            <li class="dropdown-header">OTHERS</li>
                            <li><a target="_blank" href="contactus.php">Contact Us</a></li>
                            <li><a target="_blank" href="contactus.php">FAQ</a></li>
                          </ul>
                        </li>

                        <li class="menu-has-children"><a href="#">JOBSEEKERS</a>
                          <ul>
                            <li><a target="_blank" href="Resume/index.php">Resume Writing</a></li>
                            <li><a target="_blank" href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                            <li><a target="_blank" href="job_certificationcourse.php">Certification Courses</a></li>
                            <li class="divider"></li>
                            <li class="dropdown-header">OTHERS</li>
                            <li><a target="_blank" href="contactus.php">Contact Us</a></li>
                            <li><a target="_blank" href="contactus.php">FAQ</a></li>
                          </ul>
                        </li>
                        <li class="menu-has-children"><a href="#">TRAINING</a>
                          <ul>
                            <li><a target="_blank" href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                            <li><a target="_blank" href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                            <li><a target="_blank" href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                            <li><a target="_blank" href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                            <li><a target="_blank" href="http://trainer.udhyog.com/">Soft Skill Up</a></li>

                          </ul>
                        </li>
                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">BLOG </a>
                      <ul>
                        <li><a target="_blank" href="blog_interview.php">Interview Tips</a></li>
                        <li><a target="_blank" href="blog_hrarticles.php">HR Articles</a></li>
                        <li><a target="_blank" href="contactus.php">Govt. Notifications</a></li>
                        <li><a target="_blank" href="contactus.php">Registration Form</a></li>
                        <li><a target="_blank" href="contactus.php">Testimonials</a></li>

                      </ul>
                    </li>
                    <li class="menu-has-children"><a href="#">VAS </a>
                      <ul>
                        <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                        <li><a target="_blank" href="brand.php"> Branding / Advertisement</a></li>
                        <li><a target="_blank" href="contactus.php"> Educational Trust</a></li>
                        <li><a target="_blank" href="contactus.php"> CSR Activities</a></li>
                        <li><a target="_blank" href="contactus.php"> Campus Interview</a></li>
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
                              style="width: 35px; height: 30px; object-fit: cover; margin-right: 8px;">
                        <?php }
                    } ?> </a>
                          <ul>
                            <li><a target="_blank" href="company/index.php">Dashboard</a></li>
                            <li><a target="_blank" href="company/edit-company.php">Edit Profile</a></li>
                            <li><a target="_blank" href="company/create-job-post.php">Create job post</a></li>
                            <li><a target="_blank" href="company/setting.php">Settings</a></li>
                            <li><a target="_blank" href="../logout.php">Logout</a></li>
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


 <section class="main-banner" style="background:#242c36 url(img/bg.jpeg) no-repeat; background-size: cover; background-position: center; padding-top: 20px !important; padding-bottom: 20px !important; min-height: unset !important;">
<style>
.main-banner .caption { margin-top: 0 !important; padding-top: 0 !important; }
.main-banner .caption h2 { margin-top: 0 !important; padding-top: 0 !important; }


</style>
  <div class="container" style="padding-top: 15px; padding-bottom: 15px;">
  <div class="register-btn-row" style="margin-bottom: 5px; margin-top: 0px; display: flex; align-items: center; justify-content: center; gap: 10px; padding: 0 15px;">

  <div style="display: flex; align-items: center; justify-content: center; gap: 6px;">
    <a target="_blank" href="register-candidates.php"
      class="btn seeub-btn d-flex justify-content-center align-items-center"
      aria-label="Register as Job Seeker"
      style="background:#ffffff !important; color:#000000 !important; border:1px solid #000000; width:fit-content; white-space:nowrap;">
      <i class="fa fa-user-plus" style="color:#000000 !important;"></i>
      JobSeeker Register
    </a>
</div>

  <div style="display: flex; align-items: center; justify-content: center;">
    <a target="_blank" href="register-company.php"
      class="btn seeub-btn d-flex justify-content-center align-items-center"
      aria-label="Register as Employer"
      style="background:#ffffff !important; color:#000000 !important; border:1px solid #000000; width:fit-content; white-space:nowrap;">
      <i class="fa fa-building" style="color:#000000 !important;"></i>
      Employer Register
    </a>
  </div>

</div>


        <div class="caption" style="margin-top: 5px !important; padding-top: 0 !important;">
          <h2 style="font-size:45px;">Redefining your Profession</h2>

          <form role="search" aria-label="Job Search Form">
            <fieldset>
              <div class="col-md-4 col-sm-10 no-pad">
                <input type="text" class="form-control border-right searchBar" placeholder="Skills, Designation, Keywords" aria-label="Search by skills or job title" />
              </div>

              <div class="col-md-2 col-sm-3 no-pad mx-md-2">
                <select class="selectpicker border-right exp" name="experience">
                  <option value="">Experience</option>

                  <?php
                  for ($year = 0; $year <= 10; $year++) {
                    for ($month = 0; $month <= 11; $month++) {

                      $totalMonths = ($year * 12) + $month;

                      echo "<option value='$totalMonths'>";
                      if($year==0 && $month==0){
                        echo "Fresher";
                      } else {
                      printf("%2d Year  %2d Month", $year, $month);
                      }
                      echo "</option>";
                    }
                  }
                  ?>
                </select>

              </div>



              <div class="col-md-3 col-sm-3 no-pad">
                <select class="selectpicker loc" aria-label="Select job location">
                  <option value="">Location</option>
                  <?php
                  $sql = "SELECT * FROM national_loc";
                  $result = $conn->query($sql);

                  if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                      echo "<option value='" . $row['location'] . "' data-id='" . $row['nati_id'] . "'>" . $row['location'] . "</option>";
                    }
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-2 col-sm-2 no-pad ml-md-3">
                <input type="submit" class="btn seub-btn searchBtn" value="Search Jobs" aria-label="Search for jobs" />
              </div>
            </fieldset>
          </form>
        </div>
        <h4 class="text-white text-center" style="margin-top: 5px !important;">
          Registration is
          <span class="badge  bg-success glow-badge">FREE</span>
          – Join thousands of job seekers today!
        </h4>

      </div>
    </section>

    <section class="jobs">
      <div class="bmsTop">
        <ul>
          <li style="font-size: 15px; font-weight: bold; margin-left: 15px;">Top Recruiters:</li>
          <li><a target="_blank" href="#" aria-label="Top Recruiter Company">
              <img src="img/7.gif" alt="Top Recruiter Company Logo" loading="lazy">
            </a></li>
          <li><a target="_blank" href="http://www.sunindustriesglobal.com/" rel="noopener" aria-label="Sun Industries Global">
              <img src="img/3.gif" alt="Sun Industries Global Logo" loading="lazy"></a>
          </li>
          <li><a target="_blank" href="https://drumbuffer.com/career.php" rel="noopener" aria-label="Drum Buffer Careers">
              <img src="img/4.gif" alt="Drum Buffer Company Logo" loading="lazy"></a>
          </li>
          <li><a target="_blank" href="#" aria-label="Featured Recruiter">
              <img src="img/1.gif" alt="Featured Recruiter Logo" loading="lazy">
            </a>
          </li>

          <li><a target="_blank" href="http://www.ukfacilityservices.in/clients" rel="noopener" aria-label="UK Facility Services">
              <img src="img/2.gif" alt="UK Facility Services Logo" loading="lazy"></a>
          </li>
        </ul>
      </div>
      <div class="container-fluid job-section" id="jobs">
        <div class="margin-bottom-20">
          <?php

          $limit = 5;

          $sql = "SELECT COUNT(id_jobpost) AS id FROM job_post WHERE job_status = 0";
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

        <div id="target-content"></div>
        <div>
          <ul class="pagination text-center" id="pagination"></ul>
        </div>
        <div class="row">
          <a target="_blank" href="login-candidates.php" class="btn brows-btn">Browse All Jobs </a>
        </div>
      </div>
    </section>
    <section class="counter">
      <div class="container">
        <div class="col-md-3 col-sm-3 mt-4">
          <div class="counter-text">
            <span aria-hidden="true" class="icon-briefcase"></span>
            <?php
            $sql = "SELECT * FROM job_post WHERE job_status = 0";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
              $totalno = 25000 + $result->num_rows;
            } else {
              $totalno = 0;
            }
            ?>
            <h3><?php echo $totalno; ?></h3>
            <p>Jobs Posted</p>
          </div>
        </div>

        <div class="col-md-3 col-sm-3">
          <div class="counter-text">
            <span class="box1"><span aria-hidden="true" class="icon-expand"></span></span>
            <?php
            $sql = "SELECT * FROM company WHERE active='1'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
              $totalno = 2000 + $result->num_rows;
            } else {
              $totalno = 0;
            }
            ?>
            <h3><?php echo $totalno; ?></h3>
            <p>All Companies</p>
          </div>
        </div>

        <div class="col-md-3 col-sm-3">
          <div class="counter-text">
            <span class="box1"><span aria-hidden="true" class="icon-expand"></span></span>
            <?php
            $sql = "SELECT * FROM users WHERE resume!=''";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
              $totalno = 202000 + $result->num_rows;
            } else {
              $totalno = 0;
            }
            ?>
            <h3><?php echo $totalno; ?></h3>

            <p>Total Candidates</p>
          </div>
        </div>

        <div class="col-md-3 col-sm-3">
          <div class="counter-text">
            <span class="box1"><span aria-hidden="true" class="icon-expand"></span></span>
            <?php
            $sql = "SELECT * FROM users WHERE active='1'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
              $totalno = 201000 + $result->num_rows;
            } else {
              $totalno = 0;
            }
            ?>
            <h3><?php echo $totalno; ?></h3>
            <p>Happy Candidates</p>
          </div>
        </div>
      </div>
    </section>


    <!--	<section class="pricind">
			<div class="container">
		            <div id="accordion">                   
						<h2 class="section-header" > OUR ELITE RECRUITMENT PACKAGES FOR EMPLOYERS<i class="fa fa-caret-down" aria-hidden="true"></i></h2>
                      <div style="height: 100% !important;">
							<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-cog" aria-hidden="true"></i>
							<h3>Basic Package </h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Junior Level<br> (One Positions)</li>
							<li>Experience: 0 to 5 Yrs </li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.15,000 <sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
						<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/4D1A2F9033A9D8BF91729CB8211B0516'  ><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star-half-o silver" aria-hidden="true"></i>
							<h3>Silver Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Junior Positions<br>(2 Position)</li>
							<li>Experience: 0 to 5 Yrs </li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.25,000 <sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
							<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/23C31C42A658C7232362D1DDCFB5E666' ><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star-half-o bronze" aria-hidden="true"></i>
							<h3>Bronze Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Middle Level<br> (2 Positions)</li>
							<li>Experience: 5 to 10 Yrs </li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.40,000 <sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
						<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/B5FF3985937C9009D90388DB8078CACD' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star-half-o gold" aria-hidden="true"></i>
							<h3>Gold Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Senior Level<br>(2 Position)</li>
							<li>Experience: 10 to 15 Yrs</li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.75,000<sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
							<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/504BCA3E4D2858BC6E10D6E5C9701911' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star platinum" aria-hidden="true"></i>
							<h3>Platinum Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For CXO Level<br>(One Position)</li>
							<li>Experience: 15 Yrs+</li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.1,00,000<sub>/ 6 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
							<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/C2CB9505D378999D0AB0735F1FB229D7' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
							
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-cube diamond" aria-hidden="true"></i>
							<h3>Diamond Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>10 Positions<br>(One Year)</li>
							<li>Experience: 0 to 15 Yrs</li>
							<li>Unlimited Replacement Guarantee </li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.2,00,000<sub>/ 1 Year</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
						<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/85D4DA4CFCECF5D67DAA8F930D251335' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
						
					</div>
				</div>
				
				<!--<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star platinum" aria-hidden="true"></i>
							<h3>Branding Package</h3>
						</div>
						<!--<div class="package-info">
							<ul>
							<li>For CXO Level<br>(One Position)</li>
							<li>Experience: 15 Yrs+</li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.75,000</h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
							<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/7F234D5B2C355BE166A814D938365EE5'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
							
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-cube diamond" aria-hidden="true"></i>
							<h3>Branding Package</h3>
						</div>
						<!--<div class="package-info">
							<ul>
							<li>10 Positions<br>(One Year)</li>
							<li>Experience: 0 to 15 Yrs</li>
							<li>Unlimited Replacement Guarantee </li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.50,000</h2>
						</div>
					<p>( GST & Transaction Fee - Extra )</p>
						<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/E58F774653C8C440E34074E05EB28796'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
						
					</div>
				</div>
				</div>                   
                                          
                    </div>
                    </div>
    </section>--->

    <!--	<section class="pricind">
			<div class="container">
			    <div class="section-header">
                    <h2>Our Elite Recruitment Packages For Employers</h2>
                </div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-cog" aria-hidden="true"></i>
							<h3>Basic Package </h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Junior Level<br> (One Positions)</li>
							<li>Experience: 0 to 5 Yrs </li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.15,000 <sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
						<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/4D1A2F9033A9D8BF91729CB8211B0516'  ><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star-half-o silver" aria-hidden="true"></i>
							<h3>Silver Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Junior Positions<br>(2 Position)</li>
							<li>Experience: 0 to 5 Yrs </li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.25,000 <sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
							<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/23C31C42A658C7232362D1DDCFB5E666' ><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star-half-o bronze" aria-hidden="true"></i>
							<h3>Bronze Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Middle Level<br> (2 Positions)</li>
							<li>Experience: 5 to 10 Yrs </li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.40,000 <sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
						<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/B5FF3985937C9009D90388DB8078CACD' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star-half-o gold" aria-hidden="true"></i>
							<h3>Gold Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For Senior Level<br>(2 Position)</li>
							<li>Experience: 10 to 15 Yrs</li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.75,000<sub>/ 3 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
							<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/504BCA3E4D2858BC6E10D6E5C9701911' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-star platinum" aria-hidden="true"></i>
							<h3>Platinum Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>For CXO Level<br>(One Position)</li>
							<li>Experience: 15 Yrs+</li>
							<li>Unlimited Replacement Guarantee</li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.1,00,000<sub>/ 6 Month</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
							<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/C2CB9505D378999D0AB0735F1FB229D7' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
							
					</div>
				</div>
				<div class="col-md-4 col-sm-4">
					<div class="package-box">
						<div class="package-header">
							<i class="fa fa-cube diamond" aria-hidden="true"></i>
							<h3>Diamond Package</h3>
						</div>
						<div class="package-info">
							<ul>
							<li>10 Positions<br>(One Year)</li>
							<li>Experience: 0 to 15 Yrs</li>
							<li>Unlimited Replacement Guarantee </li>							
							</ul>
						</div>
						<div class="package-price">
							<h2>Rs.2,00,000<sub>/ 1 Year</sub></h2>
						</div>
						<p>( GST & Transaction Fee - Extra )</p>
						<div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/85D4DA4CFCECF5D67DAA8F930D251335' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> 
						
					</div>
				</div>
			</div>
		</section>--->

    <section id="testimonials" class="wow fadeInUp">
      <div class="container">
        <div class="section-header">
          <h2>Testimonials</h2>
        </div>
        <div class="owl-carousel testimonials-carousel">

          <div class="testimonial-item">
            <p class="text-justify">
              <!-- <img src="img/quote-sign-left.png" class="quote-sign-left" alt=""> -->
              <b>Minimum effort, easy to use</b><br>
              K.V. Prabu & Co has been using Udhyog.com for many years. They provide us with an effortless service experience and that is why we continue to use them. The team have always been a pleasure to deal with as they are friendly and often offer alternative solutions to help us achieve our recruitment needs.

              <!-- <img src="img/quote-sign-right.png" class="quote-sign-right" alt=""> -->
            </p>
            <h3>Prabu</h3>
            <h4>Auditor</h4>
            <br>
          </div>

          <div class="testimonial-item">
            <p class="text-justify">
              <!-- <img src="img/quote-sign-left.png" class="quote-sign-left" alt=""> -->
              <b>Only recruitment website we use</b><br>
              Udhyog.com are the only recruitment web site that we use. Any job we have put up on the site has got an immediate response & we have filled 90% of the positions with excellent candidates. Overall an excellent recruitment service.I would highly recommend Udhyog.com.

              <!-- <img src="img/quote-sign-right.png" class="quote-sign-right" alt=""> -->
            </p>
            <h3>Shaffi Ahmed</h3>
            <h4>MD - Boots India</h4>
          </div>

          <div class="testimonial-item">
            <p class="text-justify">
              <!-- <img src="img/quote-sign-left.png" class="quote-sign-left" alt=""> -->
              <b>Delighted with our first experience</b><br>
              We were delighted with our first experience of using Udhyog.com. We filled the 2 roles of semi-senior accountant and trainee accountant within 3 weeks of starting the process. We found the system straightforward, our contact very helpful and the screening process very useful.

              <!-- <img src="img/quote-sign-right.png" class="quote-sign-right" alt=""> -->
            </p>

            <h3>Peter Jerome</h3>
            <h4>Rome Clothing Private Ltd</h4>
          </div>

          <div class="testimonial-item">
            <p class="text-justify">
              <!-- <img src="img/quote-sign-left.png" class="quote-sign-left" alt=""> -->
              <b>Friendly, polite and professional</b><br>
              We needed to recruit staff quickly and found Udhyog.com the best medium for qualified candidates. Within two hours of going live we had received more applications than the other online recruitment sites over the previous two weeks. All candidates recruited came as a result of your site.

              <!-- <img src="img/quote-sign-right.png" class="quote-sign-right" alt=""> -->
            </p>

            <h3>Guru Prasath</h3>
            <h4>Advocate</h4>
          </div>

          <div class="testimonial-item">
            <p class="text-justify">
              <!-- <img src="img/quote-sign-left.png" class="quote-sign-left" alt=""> -->
              <b>Response was phenomenal</b><br>
              We used Udhyog.com. recently, for the first time, and the response was phenomenal compared to newspapers. We are so happy that we have found the right tool for our recruitment requirements.<br><br><br>
              <!-- <img src="img/quote-sign-right.png" class="quote-sign-right" alt=""> -->
            </p>

            <h3>Vijay Ananth</h3>
            <h4>CEO - Anchor Enterprises</h4>
          </div>
          <div class="testimonial-item">
            <p class="text-justify">
              <!-- <img src="img/quote-sign-left.png" class="quote-sign-left" alt=""> -->
              <b>Efficient and professional service</b><br>
              The site is very user friendly, and has provided Snap-on with a large number of high quality candidates for some of our more specialized roles. The team working at Udhyog.com are friendly, efficient and maintain a high standard of professionalism. <br>
              <!-- <img src="img/quote-sign-right.png" class="quote-sign-right" alt=""> -->
            </p>
            <h3>Y.Srikanth</h3>
            <h4>CEO - Wellth Solution</h4>
          </div>
        </div>
      </div>

      </div>

      </div>
    </section>
    <section id="clients" class="wow fadeInUp">
      <div class="container">
        <div class="owl-carousel owl-theme">
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/1.jpg" class="img-responsive" alt="logo1"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/2.jpg" class="img-responsive" alt="logo2"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/3.png" class="img-responsive" alt="logo3"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/4.png" class="img-responsive" alt="logo4"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/5.jpg" class="img-responsive" alt="logo5"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/6.jpg" class="img-responsive" alt="logo6"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/7.jpg" class="img-responsive" alt="logo7"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/8.jpg" class="img-responsive" alt="logo8"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/9.jpg" class="img-responsive" alt="logo9"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/10.jpg" class="img-responsive" alt="logo10"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/11.jpg" class="img-responsive" alt="logo11"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/12.jpg" class="img-responsive" alt="logo12"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/13.jpg" class="img-responsive" alt="logo13"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/14.png" class="img-responsive" alt="logo14"></a></h4>
          </div>
          <div class="item">
            <h4><a target="_blank" href="login-candidates.php"><img src="img/client/15.jpeg" class="img-responsive" alt="logo15"></a></h4>
          </div>
          <!--<div class="item"><h4><img src="img/clients/3.jpg" class="img-responsive" alt="logo13"></h4></div>
           <div class="item"><h4><img src="img/clients/4.jpg" class="img-responsive" alt="logo14"></h4></div>
           <div class="item"><h4><img src="img/clients/5.jpg" class="img-responsive" alt="logo15"></h4></div>
           <div class="item"><h4><img src="img/clients/6.jpg" class="img-responsive" alt="logo16"></h4></div>
           <div class="item"><h4><img src="img/clients/7.jpg" class="img-responsive" alt="logo17"></h4></div>
           <div class="item"><h4><img src="img/clients/8.jpg" class="img-responsive" alt="logo18"></h4></div>
           <div class="item"><h4><img src="img/clients/9.jpg" class="img-responsive" alt="logo19"></h4></div>
           <div class="item"><h4><img src="img/clients/10.jpg" class="img-responsive" alt="logo20"></h4></div>
           <div class="item"><h4><img src="img/clients/11.jpg" class="img-responsive" alt="logo21"></h4></div>
           <div class="item"><h4><img src="img/clients/12.jpg" class="img-responsive" alt="logo22"></h4></div>
		       <div class="item"><h4><img src="img/clients/13.jpg" class="img-responsive" alt="logo23"></h4></div>
           <div class="item"><h4><img src="img/clients/15.jpg" class="img-responsive" alt="logo25"></h4></div>
           <div class="item"><h4><img src="img/clients/16.jpg" class="img-responsive" alt="logo26"></h4></div>
           <div class="item"><h4><img src="img/clients/17.jpg" class="img-responsive" alt="logo27"></h4></div>
           <div class="item"><h4><img src="img/clients/18.jpg" class="img-responsive" alt="logo28"></h4></div>
           <div class="item"><h4><img src="img/clients/19.jpg" class="img-responsive" alt="logo29"></h4></div>
           <div class="item"><h4><img src="img/clients/20.jpg" class="img-responsive" alt="logo30"></h4></div>
           <div class="item"><h4><img src="img/clients/21.jpg" class="img-responsive" alt="logo31"></h4></div>
           <div class="item"><h4><img src="img/clients/22.jpg" class="img-responsive" alt="logo32"></h4></div>
           <div class="item"><h4><img src="img/clients/23.jpg" class="img-responsive" alt="logo33"></h4></div>
           <div class="item"><h4><img src="img/clients/24.jpg" class="img-responsive" alt="logo34"></h4></div>
           <div class="item"><h4><img src="img/clients/25.jpg" class="img-responsive" alt="logo35"></h4></div>
           <div class="item"><h4><img src="img/clients/26.jpg" class="img-responsive" alt="logo36"></h4></div>
           <div class="item"><h4><img src="img/clients/27.png" class="img-responsive" alt="logo37"></h4></div>
		       <div class="item"><h4><img src="img/clients/28.png" class="img-responsive" alt="logo38"></h4></div>
           <div class="item"><h4><img src="img/clients/29.png" class="img-responsive" alt="logo39"></h4></div>
           <div class="item"><h4><img src="img/clients/30.png" class="img-responsive" alt="logo40"></h4></div>
           <div class="item"><h4><img src="img/clients/31.png" class="img-responsive" alt="logo41"></h4></div>
           <div class="item"><h4><img src="img/clients/32.png" class="img-responsive" alt="logo42"></h4></div>
           <div class="item"><h4><img src="img/clients/33.png" class="img-responsive" alt="logo43"></h4></div>
           <div class="item"><h4><img src="img/clients/34.png" class="img-responsive" alt="logo44"></h4></div>
           <div class="item"><h4><img src="img/clients/35.png" class="img-responsive" alt="logo45"></h4></div>
           <div class="item"><h4><img src="img/clients/36.png" class="img-responsive" alt="logo46"></h4></div>
           <div class="item"><h4><img src="img/clients/37.png" class="img-responsive" alt="logo47"></h4></div>
           <div class="item"><h4><img src="img/clients/38.png" class="img-responsive" alt="logo48"></h4></div>
           <div class="item"><h4><img src="img/clients/39.png" class="img-responsive" alt="logo49"></h4></div>
           <div class="item"><h4><img src="img/clients/40.png" class="img-responsive" alt="logo50"></h4></div>
           <div class="item"><h4><img src="img/clients/42.png" class="img-responsive" alt="logo52"></h4></div>
           <div class="item"><h4><img src="img/clients/43.png" class="img-responsive" alt="logo53"></h4></div>
           <div class="item"><h4><img src="img/clients/44.png" class="img-responsive" alt="logo54"></h4></div>
           <div class="item"><h4><img src="img/clients/45.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/46.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/47.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/48.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/49.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/50.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/51.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/52.png" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/54.gif" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/55.gif" class="img-responsive" alt="logo1"></h4></div>
           <div class="item"><h4><img src="img/clients/56.jpg" class="img-responsive" alt="logo1"></h4></div>  -->
        </div>
      </div>
    </section>

    <footer class="nb-footer wow fadeInUp">
      <?php include "footer.php"; ?>
    </footer>

    <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
  </main>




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

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script src="js/jquery.twbsPagination.min.js"></script>
  <script src="https://code.jquery.com/ui/1.12.0-beta.1/jquery-ui.min.js" integrity="sha256-WyjlLy3rvVSitHOXMctYkMCOU6GAletPg+qniNKLCQM=" crossorigin="anonymous"></script>




  <script>
    jQuery(function() {
      jQuery("#accordion").accordion({
        header: "h2",
        collapsible: true,
        active: false,
        heightStyle: "content",
        autoHeight: false
      });
    });
    jQuery('.section-header').click(function() {
      jQuery("i", this).toggleClass("fa-caret-up fa-caret-down");
    });
  </script>

  <script>
    $(document).ready(function() {
      var owl = $('.owl-carousel');
      owl.owlCarousel({
        items: 6,
        loop: true,
        autoplay: true,
        slideTransition: 'linear',
        autoplayTimeout: 0,
        autoplaySpeed: 3000,
        autoplayHoverPause: true,
        checkVisibility: true,
        responsiveClass: true,
        responsive: {
          0: {
            items: 2,
            nav: false
          },
          600: {
            items: 4,
            nav: false
          },
          1000: {
            items: 6,
            nav: false,
            loop: true
          }
        }
      });
    });
  </script>
  <script>
    var firstLoadMain = true;

    function Pagination() {
      firstLoadMain = true; // reset
      $("#pagination").twbsPagination({
        totalPages: <?php echo $total_pages; ?>,
        visible: 5,
        onPageClick: function(e, page) {
          e.preventDefault();
          $("#target-content").html("loading....");
          // $("#target-content").load("jobpagination.php?page=" + page);
          $("#target-content").load("jobpagination.php?page=" + page, function() {

            if (firstLoadMain) {
              firstLoadMain = false;
              return;
            }

          });

        }
      });
    }
  </script>

  <script>
    $(function() {
      Pagination();
    });
  </script>



  <script>
    $(".searchBtn").on("click", function(e) {
      e.preventDefault();
      // ✅ Direct scroll immediately
      // document.getElementById("recent_jobs").scrollIntoView({
      //   behavior: "smooth"
      // });

      var searchResult = $(".searchBar").val();
      var searchResult1 = $(".exp").val();
      var searchResult3 = $(".loc").val();
      //var filter = "searchBar";
      //	alert(searchResult);

      if (searchResult !== "" || searchResult1 !== "" || searchResult3 !== "") {
        $("#pagination").twbsPagination('destroy');
        Search(searchResult, searchResult1, searchResult3);
      } else {
        $("#pagination").twbsPagination('destroy');
        Pagination();
      }

    });
  </script>

  <script>
    var firstLoadSearch = true;

    function Search(s, s1, s2) {
      firstLoadSearch = true;
      $("#pagination").twbsPagination({
        totalPages: <?php echo $total_pages; ?>,
        visible: 5,
        onPageClick: function(e, page) {
          e.preventDefault();
          document.getElementById("recent_jobs").scrollIntoView({
            behavior: "smooth"
          });

          //val = encodeURIComponent(val);
          var url = "search.php?page=" + page +
            "&search=" + encodeURIComponent(s) +
            "&exp=" + encodeURIComponent(s1) +
            "&loc=" + encodeURIComponent(s2);
          //	alert(url);
          $("#target-content").html("loading....");
          // $("#target-content").load(url);
          $("#target-content").load(url);

        }
      });
    }
  </script>
  <!--<script> 
       
 function myFunction() {
  
  myWindow1 = window.open("https://www.udhyog.com/login-candidates.php", "myWindow1", "toolbar=yes,scrollbars=yes,resizable=yes,top=500,left=500,width=250,height=250,");
  myWindow1.document.write("<html><head><title>Employee of the Week</title></head><body><a href='https://www.udhyog.com/login-candidates.php' target='_blank'> <img src='https://www.udhyog.com/job1.jpg'></a></body></html> ");
  

  myWindow2 = window.open("https://www.udhyog.com/login-candidates.php", "myWindow2", "toolbar=yes,scrollbars=yes,resizable=yes,top=500,left=780,width=250,height=250,");
  myWindow2.document.write("<html><head><title>Employee of the Week</title></head><body><a href='https://www.udhyog.com/login-candidates.php' target='_blank'> <img src='https://www.udhyog.com/job2.jpg'></a></body></html> ");

 }
</script> -->

  <!-- Modern UI Interactions -->
  <!-- <script src="js/modern-ui-interactions.js"></script> -->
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
    $(document).ready(function() {
      if ($(window).width() < 768) {
        $('.nav-menu .menu-has-children > a').on('click', function(e) {
          e.preventDefault();
          $(this).siblings('ul').slideToggle();
        });
      }
    });
  </script>
</body>

</html>