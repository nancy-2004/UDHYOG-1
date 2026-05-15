<?php
session_start();
if (isset($_SESSION['id_user']) || isset($_SESSION['id_company'])) {
  header("Location: index.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Employer Login - Udhyog Job Portal | Post Jobs & Hire Talent</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="keywords" content="employer login, company login, post jobs, hire candidates, recruiter login, job posting login, employer portal, recruitment login, hiring platform">
  <meta name="description" content="Login to your Udhyog employer account. Post jobs, search resumes, manage applications, and hire top talent. Secure login for employers and recruiters.">

  <!-- Favicons -->
  <link rel="icon" type="image/png" sizes="32x32" href="img/favicon.png">
  <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">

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
  <!-- Modern UI Enhancements -->
  <link rel="stylesheet" href="css/modern-ui-enhancements.css">
  <link rel="stylesheet" href="css/login-register-modern.css">
  
  <style>
    /* Password field with eye icon */
    .password-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }
    .password-wrapper .form-control {
      padding-right: 40px;
      width: 100%;
    }
    .password-toggle-icon {
      position: absolute;
      right: 12px;
      cursor: pointer;
      color: #6c757d;
      font-size: 18px;
      transition: color 0.2s ease;
      background: transparent;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10;
      padding: 0;
      height: auto;
    }
    .password-toggle-icon:hover {
      color: #3c8dbc;
    }
    .password-toggle-icon i {
      pointer-events: none;
    }
    
    .dropdown-header {
      font-size: 14px;
      color: black;
      font-weight: 800 !important;
      padding: 3px 0px;
    }

    body {
      background: linear-gradient(to top, #aaddd0, #ffffff);
      font-family: "roboto", sans-serif !important;
    }

    #services .box p {
      font-size: 14px;
      margin-left: 0px !important;
      margin-bottom: 0;
      line-height: 24px;
    }

    .btn-primary {
      color: #fff;
      background-color: #3c8dbc;
      border-color: #3c8dbc;
    }

    .nav-menu ul {
      margin: 19px 0 0 0;
    }

 
    
    .alert-success {
      color: #fff;
      background: #28a745;
      border: none;
    }

    .close {
      color: #fff;
      opacity: 1;
      float: right;
      font-size: 21px;
      font-weight: 700;
      line-height: 1;
      text-shadow: 0 1px 0 #fff;
      cursor: pointer;
    }
    
    .close:hover {
      color: #fff;
      opacity: 0.8;
    }

    .menu-has-children:hover .arrow-toggle i {
      transform: rotate(180deg);
      transition: transform 0.2s ease;
    }

    .nav-menu a {
      padding: 10px !important;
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
    
    .box .form-control {
      height: 38px !important;
      min-height: unset !important;
      padding: 6px 12px !important;
      font-size: 13px !important;
      border-radius: 8px !important;
    }

    .password-wrapper .form-control {
      padding-right: 40px !important;
    }

    .box .btn-block {
      height: 40px !important;
      min-height: unset !important;
      padding: 8px 12px !important;
      font-size: 13px !important;
      border-radius: 8px !important;
      line-height: 1.4 !important;
    }

    .box .form-group {
      margin-bottom: 8px !important;
      position: relative;
    }

    .box .form-group p {
      font-size: 11px !important;
      line-height: 1.4 !important;
      margin: 0 !important;
    }

    .box .form-group p[style] {
      font-size: 12px !important;
      margin: 2px 0 !important;
    }

    .box .form-group center a {
      font-size: 12px !important;
    }

    .box > center {
      font-size: 14px !important;
      margin-bottom: 6px !important;
      padding: 0 !important;
    }

    .box br {
      display: none !important;
    }

    @media (max-width: 767px) {
      .col-lg-8 div[style] {
        height: auto !important;
        padding-left: 15px !important;
        padding-top: 20px !important;
        padding-bottom: 20px !important;
        text-align: center !important;
        justify-content: center !important;
      }
      .col-lg-8 div[style] h3 b {
        font-size: 6vw !important;
      }
    }

    .col-lg-4 .box {
      margin-top: -23px; 
      margin-bottom: -23px; 
    }

    @media (max-width: 991px) {
      #services {
        height: 70vh !important;
        width: 100%;
        overflow: visible !important;
        padding: 20px 0 !important;
      }
      #services .container > .row {
        height: auto !important;
        align-items: flex-start !important;
      }
      .col-lg-8 {
        height: auto !important;
      }
      .col-lg-8 div[style] {
        height: auto !important;
        padding-left: 15px !important;
        padding-top: 20px !important;
        padding-bottom: 10px !important;
      }
      .col-lg-4 {
        height: auto !important;
        padding-top: 0 !important;
        padding-bottom: 20px !important;
      }
      .col-lg-4 .box {
        max-height: none !important;
        overflow-y: visible !important;
        margin-top: 0 !important;
      }
    }
    
    @media (min-width: 768px) and (max-width: 991px) {
      .col-lg-8 div[style] {
        text-align: center !important;
        justify-content: center !important;
        padding-left: 0 !important;
      }
    }
    
    @media (max-width: 767px) {
      #services {
        padding-top: 5px !important;
      }
      .col-lg-8 div[style] {
        padding-top: 5px !important;
        padding-bottom: 5px !important;
      }
      .col-lg-4 {
        padding-top: 0 !important;
        margin-top: -10px !important;
      }
    }
    
    .box {
      padding-top: 25px !important;
      padding-bottom: 15px !important;
    }

    .box > center {
      font-size: 16px !important;
      margin-top: 0 !important;
      margin-bottom: 10px !important;
      padding: 0 !important;
      line-height: 1.2 !important;
    }

    .box .form {
      padding-top: 0 !important;
      margin-top: 0 !important;
    }

    .box .form-control {
      height: 38px !important;
      min-height: unset !important;
      margin-top: 0 !important;
    }
    
    /* Alert animations */
    .alert {
      animation: slideDown 0.5s ease;
    }
    
    @keyframes slideDown {
      from {
        transform: translateY(-20px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }
    .password-toggle-icon i {
  position: relative;
  top: -10px; 
}
  </style>
</head>

<body id="body">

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
        <div class="social-links">
          <a target="_blank" href="https://www.youtube.com/watch?v=P6MLtAeYqKA/" class="youtube" title="Click here to know how to register"><i class="fa fa-youtube"></i></a>
          <a target="_blank" href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin" title="Click here to connect with us"><i class="fa fa-linkedin"></i></a>
          <a target="_blank" href="https://www.instagram.com/udhyogjob/" class="instagram" title="Click here to follow & view job updates"><i class="fa fa-instagram"></i></a>
          <a target="_blank" href="https://www.facebook.com/udhyog.jobsite.5" class="facebook" title="Click here to join our job community"><i class="fa fa-facebook"></i></a>
          <a target="_blank" href="https://twitter.com/udhyogjobsite" class="twitter" title="Click here to join our job community"><i class="fa fa-twitter"></i></a>
          <a target="_blank" href="https://t.me/udhyogjobs" class="telegram" title="Click here for real time job alerts"><i class="fa fa-telegram"></i></a>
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
        <h1><a href="index.php"><img src="img/udhyog.png" alt="Udhyog Job Portal - India's Premier Job Search Platform" title="Udhyog - Find Jobs, Recruitment, Employment Opportunities"></a></h1>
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
                    <li><a href="resumedatabase.php">Resume Database</a></li>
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
                    <li><a href="http://trainer.udhyog.com/">Industrial Awareness</a></li>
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
                <li><a href="brand.php">Branding / Advertisement</a></li>
                <li><a href="contactus.php">Campus Interview</a></li>
                <li><a href="contactus.php">Internship</a></li>
                <li><a href="contactus.php">Educational Trust</a></li>
                <li><a href="contactus.php">CSR Activities</a></li>
              </ul>
            </li>
            <li class="menu-has-children"><a href="#">LOGIN</a>
              <ul>
                <li><a href="login-candidates.php">JobSeeker Login</a></li>
                <li><a href="login-company.php">Employer login</a></li>
              </ul>
            </li>
          <?php } else {
            if (isset($_SESSION['id_user'])) { ?>
              <!-- jobseeker logged in nav items -->
            <?php } else {
              if (isset($_SESSION['id_company'])) { ?>
                <!-- company logged in nav items -->
            <?php }
            }
          } ?>
        </ul>
      </nav>
    </div>
  </header><!-- #header -->

  <main id="main">
    <section id="services">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 p">
            <div style="display:flex; align-items:center; justify-content:flex-start; height:calc(100vh - 160px); padding-left:-10px;">
              <h3 style="font-size:4vw; text-align:center;">
                <b>
                  Hire the Right Talent with 
                  <a href="https://udhyog.com/" target="_blank">Udhyog.com</a>
                </b>
              </h3>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="box">
              <center style="margin-bottom: 8px;"><b>EMPLOYER LOGIN</b></center>
              <div class="form">
                
                <!-- ✅ SUCCESS MESSAGE FOR REGISTRATION -->
                <?php if (isset($_SESSION['registerCompleted'])) { ?>
                  <div class='alert alert-success' style="background:#28a745; color:#fff;">
                    <span class='close'>&times;</span>
                    <strong>Registration Successful!</strong> Your account will be activated within 24 hours. 
                  </div>
                <?php unset($_SESSION['registerCompleted']); } ?>
                
                <!-- ✅ ACCOUNT PENDING APPROVAL MESSAGE -->
                <?php if (isset($_SESSION['companyPending'])) { ?>
                  <div class='alert alert-warning' style="background:#ffc107; color:#333;">
                    <span class='close'>&times;</span>
                    <?php echo $_SESSION['companyPending']; ?>
                  </div>
                <?php unset($_SESSION['companyPending']); } ?>
                
                <!-- ✅ INVALID CREDENTIALS ERROR -->
                <?php if (isset($_SESSION['companyLoginError'])) { ?>
                  <div class='alert alert-danger' style="background:#dc3545; color:#fff;">
                    <span class='close'>&times;</span>
                    <?php echo $_SESSION['companyLoginError']; ?>
                  </div>
                <?php unset($_SESSION['companyLoginError']); } ?>
                
                <!-- ✅ ACCOUNT NOT VERIFIED ERROR -->
                <?php if (isset($_SESSION['companyNotVerified'])) { ?>
                  <div class='alert alert-danger' style="background:#dc3545; color:#fff;">
                    <span class='close'>&times;</span>
                    <?php echo $_SESSION['companyNotVerified']; ?>
                  </div>
                <?php unset($_SESSION['companyNotVerified']); } ?>
                
                <form method="post" action="checkcompanylogin.php">
                  <div class="form-group">
                    <input type="text" name="email" class="form-control" placeholder="Email or Phone Number" required>
                  </div>
                  <div class="form-group">
                    <div class="password-wrapper">
                      <input type="password" name="password" id="password-field" class="form-control" placeholder="Password" required>
                      <button type="button" class="password-toggle-icon" id="togglePasswordBtn" aria-label="Show/Hide Password" tabindex="-1">
                        <i class="fa fa-eye-slash" id="toggleIcon"></i>
                      </button>
                    </div>
                  </div>
                  <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">LOGIN</button>
                  </div>
                  <div class="form-group">
                    <center><a href="company_forgetpassword.php" style="font-size:13px; font-weight:normal;">Forgot Password?</a></center>
                  </div>
                  <div class="form-group">
                    <p>By signing in to your account, you agree to Udhyog's <a href="termservice.php">Terms & Condition</a> and consent to our <a href="privacypolicy.php">Privacy Policy.</a></p>
                  </div>
                  <div class="form-group">
                    <center><p style="font-size:14px;">Are you a new client?</p></center>
                  </div>
                  <div class="form-group">
                    <a href="register-company.php" class="btn btn-primary btn-block btn-flat">REGISTER NOW</a>
                  </div>
                </form>

              </div><!-- /.form -->
            </div><!-- /.box -->
          </div><!-- /.col-lg-4 -->
        </div>
      </div>
    </section>
  </main>

  <!--==========================
    Footer
  ============================-->
  <footer id="footer" style="padding-top: 10px;">
    <div class="container">
      <div class="copyright" style="text-align: center; margin-top: -20px;">
        If any query, write to us - <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a><br>
        &copy; Copyright <strong><a href="index.php">udhyog.com</a></strong>. All Rights Reserved
      </div>
    </div>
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
  <script src="contactform/contactform.js"></script>
  <script src="js/main.js"></script>

  <script>
    $(document).ready(function() {
      // Close alert messages
      $(".close").click(function() {
        $(this).parents(".alert").fadeOut(500);
      });
      
      // Auto-hide alerts after 5 seconds
      setTimeout(function() {
        $(".alert").fadeOut(500);
      }, 5000);

      // Password visibility toggle functionality
      const toggleBtn = $('#togglePasswordBtn');
      const passwordField = $('#password-field');
      const toggleIcon = $('#toggleIcon');

      if (toggleBtn.length && passwordField.length) {
        toggleBtn.on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          
          const currentType = passwordField.attr('type');
          if (currentType === 'password') {
            passwordField.attr('type', 'text');
            toggleIcon.removeClass('fa-eye-slash').addClass('fa-eye');
          } else {
            passwordField.attr('type', 'password');
            toggleIcon.removeClass('fa-eye').addClass('fa-eye-slash');
          }
        });
        
        // Prevent form submission when clicking on toggle button
        toggleBtn.on('mousedown', function(e) {
          e.preventDefault();
        });
      }
    });
  </script>

  <!-- Modern UI Interactions -->
  <script src="js/modern-ui-interactions.js"></script>

  <script>
    $(document).ready(function() {
      if ($(window).width() < 768) {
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

</body>
</html>