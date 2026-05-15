<?php
session_start(); 
require_once("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Employer Registration - Post Jobs Online - Udhyog.com</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="keywords" content="employer registration, post jobs online, company registration, recruiter registration, hiring portal, job posting, employer account, recruitment portal India">
  <meta name="description" content="Register as an employer on Udhyog.com. Post jobs, search resumes, manage applications, and hire top talent across India. Free employer registration.">
  <meta name="image" content="https://www.udhyog.com/img/favicon.jpg">
  <meta itemprop="name" content="Employer Registration - Udhyog Job Portal">
  <meta itemprop="description" content="Register as an employer on Udhyog.com. Post jobs, search resumes, manage applications, and hire top talent across India.">
  <meta itemprop="image" content="https://www.udhyog.com/img/favicon.jpg">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Employer Registration - Post Jobs Online | Udhyog">
  <meta name="twitter:description" content="Register free and start posting jobs. Access 200,000+ candidates. Find the right talent for your company today!">
  <meta name="twitter:image" content="https://www.udhyog.com/img/favicon.jpg">
  <meta name="twitter:site" content="@udhyogjobsite">
  <meta property="og:title" content="Employer Registration - Post Jobs Online | Udhyog">
  <meta property="og:description" content="Register free and start posting jobs. Access 200,000+ candidates. Find the right talent for your company today!">
  <meta property="og:image" content="https://www.udhyog.com/img/favicon.jpg">
  <meta property="og:url" content="https://www.udhyog.com/register-company.php">
  <meta property="og:site_name" content="Udhyog Job Portal">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_IN">

  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="js/chosen/chosen.css" rel="stylesheet">
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/magnific-popup/magnific-popup.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link href="css/theme.css" rel="stylesheet">
  <link rel="stylesheet" href="css1/plugins.css">
  <link rel="stylesheet" href="css1/main.css">
  <link rel="stylesheet" href="css/modern-ui-enhancements.css">
  <link rel="stylesheet" href="css/login-register-modern.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
  <!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
</head>

<style>
  .dropdown-header { font-size:14px; color:black; font-weight:800!important; padding:3px 0px; }
  .nav-menu ul { margin:19px 0 0 0; }
  select { height:45px!important; }
  .chosen-container-single .chosen-single { padding:7px; height:40px; }
  .chosen-container-single .chosen-single div { top:12px; }
  .chosen-container-multi .chosen-choices li.search-field input[type="text"] { height:45px!important; padding:12px; }
  body { background:#ddd!important; font-family:"roboto",sans-serif!important; }
  input::-webkit-input-placeholder { color:#a59999!important; }
  input:-moz-placeholder { color:#a59999!important; }
  .company-logo1 { padding:10px; box-shadow:5px 5px 23px 0px #555; color:#000; font-size:18px; border-radius:14px; }
  .sf-arrows .sf-with-ul::after { display:none!important; }
  .menu-has-children:hover .arrow-toggle i { transform:rotate(180deg); transition:transform 0.2s ease; }
  .nav-menu a { padding:10px!important; }
  .terms-label { display:flex; align-items:center; font-size:14px; font-weight:900; }
  .terms-checkbox { margin-right:22px; transform:scale(1.3); }
  .required { color:red; }
  @media (min-width:992px) {
    .nav-menu>li:nth-last-child(-n+3)>ul { left:auto!important; right:0!important; }
    .menu-has-children .menu-has-children>ul { left:auto; right:100%; }
  }

  /* Select2 overrides */
  .select2-container--default .select2-selection--single { height:45px!important; border:1px solid #ced4da; border-radius:4px; padding:6px 10px; font-size:14px; }
  .select2-container--default .select2-selection--single .select2-selection__rendered { line-height:32px; color:#495057; padding-left:2px; }
  .select2-container--default .select2-selection--single .select2-selection__arrow { height:43px; }
  .select2-container--default .select2-selection--single .select2-selection__placeholder { color:#a59999; }
  .select2-dropdown { border:1px solid #ced4da; border-radius:4px; box-shadow:0 4px 16px rgba(0,0,0,0.12); font-size:14px; }
  .select2-container--default .select2-results__option--highlighted[aria-selected] { background-color:#29C8E8; color:#fff; }
  .select2-container--default .select2-search--dropdown .select2-search__field { border:1px solid #ced4da; border-radius:3px; padding:6px 8px; font-size:13px; }
  .select2-container { width:100%!important; }

  /* ===== OTP MODAL CSS 
  #otpModalOverlay { display:none; position:fixed; inset:0; background:rgba(10,20,40,0.72); backdrop-filter:blur(6px); -webkit-backdrop-filter:blur(6px); z-index:99999; align-items:center; justify-content:center; animation:overlayIn .25s ease; }
  #otpModalOverlay.active { display:flex; }
  @keyframes overlayIn { from{opacity:0} to{opacity:1} }
  .otp-modal { background:#fff; border-radius:20px; padding:40px 36px 32px; width:100%; max-width:400px; margin:16px; box-shadow:0 24px 64px rgba(0,0,0,.22); position:relative; text-align:center; animation:modalPop .32s cubic-bezier(.34,1.56,.64,1) both; }
  @keyframes modalPop { from{transform:scale(.88) translateY(20px);opacity:0} to{transform:scale(1) translateY(0);opacity:1} }
  .otp-close-btn { position:absolute; top:14px; right:18px; background:none; border:none; font-size:20px; color:#aaa; cursor:pointer; line-height:1; transition:color .15s; }
  .otp-close-btn:hover { color:#333; }
  .otp-icon-wrap { width:62px; height:62px; background:linear-gradient(135deg,#29C8E8 0%,#0a74da 100%); border-radius:18px; display:flex; align-items:center; justify-content:center; margin:0 auto 18px; box-shadow:0 8px 24px rgba(10,116,218,.28); }
  .otp-icon-wrap i { font-size:26px; color:#fff; }
  .otp-modal h3 { font-size:20px; font-weight:800; color:#1a1f2e; margin-bottom:6px; font-family:'Raleway',sans-serif; }
  .otp-modal p.otp-desc { font-size:13px; color:#6b7280; margin-bottom:28px; line-height:1.55; }
  .otp-modal p.otp-desc strong { color:#1a1f2e; }
  .otp-inputs { display:flex; justify-content:center; gap:12px; margin-bottom:8px; }
  .otp-digit { width:58px; height:62px; border:2px solid #dde2ea; border-radius:12px; font-size:26px; font-weight:800; text-align:center; color:#1a1f2e; background:#f8fafc; outline:none; transition:border-color .18s,box-shadow .18s,transform .14s,background .18s; font-family:'Montserrat',sans-serif; caret-color:transparent; }
  .otp-digit:focus { border-color:#0a74da; box-shadow:0 0 0 4px rgba(10,116,218,.13); background:#fff; transform:translateY(-3px) scale(1.06); }
  .otp-digit.otp-filled { border-color:#29C8E8; background:#f0fbff; }
  .otp-digit.otp-error { border-color:#ef4444; background:#fff5f5; animation:otpShake .38s ease; }
  .otp-digit.otp-success { border-color:#22c55e; background:#f0fdf4; }
  @keyframes otpShake { 0%,100%{transform:translateX(0)} 20%{transform:translateX(-5px)} 40%{transform:translateX(5px)} 60%{transform:translateX(-3px)} 80%{transform:translateX(3px)} }
  .otp-status { min-height:18px; font-size:12.5px; font-weight:600; margin-bottom:20px; transition:color .2s; }
  .otp-status.err { color:#ef4444; }
  .otp-status.ok { color:#22c55e; }
  .otp-verify-btn { width:100%; padding:13px; background:linear-gradient(135deg,#0a74da 0%,#0558a8 100%); color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer; letter-spacing:.2px; transition:opacity .2s,transform .14s,box-shadow .2s; box-shadow:0 4px 16px rgba(10,116,218,.3); font-family:'Raleway',sans-serif; }
  .otp-verify-btn:hover { opacity:.9; transform:translateY(-1px); box-shadow:0 6px 20px rgba(10,116,218,.38); }
  .otp-verify-btn:active { transform:translateY(0); }
  .otp-verify-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; }
  .otp-resend-row { margin-top:16px; font-size:12.5px; color:#6b7280; }
  .otp-resend-row button { background:none; border:none; color:#0a74da; font-weight:700; cursor:pointer; padding:0; font-size:12.5px; font-family:inherit; }
  .otp-resend-row button:disabled { color:#aaa; cursor:default; }
  .otp-resend-row button:not(:disabled):hover { text-decoration:underline; }
  #otpTimer { font-weight:700; color:#0a74da; }
  .otp-success-inner { display:none; flex-direction:column; align-items:center; padding:8px 0 4px; }
  .otp-success-inner.show { display:flex; }
  .otp-check-circle { width:72px; height:72px; border-radius:50%; background:linear-gradient(135deg,#29C8E8,#22c55e); display:flex; align-items:center; justify-content:center; margin-bottom:16px; animation:popBounce .45s cubic-bezier(.22,.61,.36,1) both; box-shadow:0 8px 24px rgba(34,197,94,.28); }
  @keyframes popBounce { from{transform:scale(0);opacity:0} to{transform:scale(1);opacity:1} }
  .otp-check-circle i { font-size:32px; color:#fff; }
  .otp-success-inner h4 { font-size:18px; font-weight:800; color:#1a1f2e; margin-bottom:6px; font-family:'Raleway',sans-serif; }
  .otp-success-inner p { font-size:13px; color:#6b7280; }
  @media (max-width:480px) {
    .otp-modal { padding:32px 20px 28px; }
    .otp-digit { width:50px; height:56px; font-size:22px; border-radius:10px; }
    .otp-inputs { gap:8px; }
  }
  ===== END OTP MODAL CSS ===== */

  .text-danger { color:#dc2626; font-size:12px; margin-top:8px; }
</style>

<body id="body">

  <section id="topbar" class="d-none d-lg-block">
    <div class="container">
      <div class="d-flex flex-row justify-content-between">
        <div class="contact-info d-flex justify-content-center align-items-center">
          <i class="fa fa-envelope-o"></i> <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a>
          <i class="fa fa-phone"></i> 9840684189
        </div>
        <div class="social-links">
          <a target="_blank" href="https://www.youtube.com/watch?v=P6MLtAeYqKA/" class="youtube"><i class="fa fa-youtube"></i></a>
          <a target="_blank" href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
          <a target="_blank" href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
          <a target="_blank" href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
          <a target="_blank" href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
          <a target="_blank" href="https://t.me/udhyogjobs" class="telegram"><i class="fa fa-telegram"></i></a>
        </div>
      </div>
    </div>
  </section>

  <header id="header">
    <div class="container">
      <div id="logo" class="pull-left">
        <h1><a href="index.php"><img src="img/udhyog.png" alt="Udhyog Job Portal"></a></h1>
      </div>
      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <?php if (empty($_SESSION['id_user']) && empty($_SESSION['id_company'])) { ?>
            <li class="menu-has-children"><a href="login-company.php">POST A JOB</a></li>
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
              <li class="menu-has-children"><a href="login-company.php">POST A JOB</a></li>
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
              <?php
              $sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
              $result = $conn->query($sql);
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) { ?>
                  <li class="menu-has-children"><a href="#">Hi, <?php echo $row['firstname']; ?></a>
                    <ul>
                      <li><a href="resume_service.php">Order</a></li>
                      <li><a href="index.php">Dashboard</a></li>
                      <li><a href="viewprofile.php">View profile</a></li>
                      <li><a href="jobs.php">Jobs</a></li>
                      <li><a href="settings.php">Settings</a></li>
                      <li><a href="../logout.php">Logout</a></li>
                    </ul>
                  </li>
              <?php } } ?>
            <?php } else if (isset($_SESSION['id_company'])) { ?>
              <li class="menu-has-children"><a href="login-company.php">POST A JOB</a></li>
              <?php
              $sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
              $result = $conn->query($sql);
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) { ?>
                  <li class="menu-has-children"><a href="#">
                    <img src="../uploads/logo/<?php echo $row['logo']; ?>" class="rounded-circle z-depth-0" alt="Company logo" height="35" style="width:30px;height:30px;object-fit:cover;margin-right:8px;">
                  </a>
                    <ul>
                      <li><a href="company/index.php">Dashboard</a></li>
                      <li><a href="company/edit-company.php">Edit Profile</a></li>
                      <li><a href="company/create-job-post.php">Create job post</a></li>
                      <li><a href="company/setting.php">Settings</a></li>
                      <li><a href="../logout.php">Logout</a></li>
                    </ul>
                  </li>
              <?php } }
            }
          } ?>
        </ul>
      </nav>
    </div>
  </header>

  <section id="services">
    <div class="section-header1">
      <h1>New Employer Registration</h1>
    </div>
    <div class="container">
      <div class="row">
        <div class="col-md-8 box">
          <label class="required">All the Fields marked * are Mandatory</label>
          <form method="post" action="addcompany.php" id="registerCompanies" enctype="multipart/form-data">
            <div class="row">

              <div class="col-md-6">
                <div class="form-group">
                  <label>Company Name<span class="required">*</span></label>
                  <input type="text" name="companyname" id="companyname"
                         class="form-control" placeholder="Company Name*" required />
                  <small style="color:#BFB6B7; font-size:11px; display:block; margin-top:3px;">
                    Registered Company Name (as per records)
                  </small>
                  <span id="companynameMsg" style="font-size:12px; margin-top:4px; display:block;"></span>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Company Email<span class="required">*</span></label>
                  <input class="form-control" type="email" name="email" id="companyEmail" placeholder="Company Email*" required>
<span id="emailMsg" style="font-size:12px; margin-top:4px; display:block;"></span>
              </div>
</div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Password<span class="required">*</span></label>
                  <input class="form-control" type="password" name="password" id="password3" placeholder="Password*" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Confirm Password<span class="required">*</span></label>
                  <input class="form-control" type="password" name="cpassword" id="confirm3" placeholder="Confirm Password*" required>
                  <span id="confirm-message3" class="confirm-message"></span>
                </div>
              </div>

              <div id="passwordError" class="alert alert-danger" style="display:none; margin-top:10px;">Password Mismatch!!</div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Website</label>
                  <input type="text" class="form-control" name="website" id="website" placeholder="Website" />
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Industry Type<span class="required">*</span></label>
             <select class="form-control chosen-select" id="industry" name="industry">
  <option value="">Select Industry type/sector</option>

  <?php
    $sql = "SELECT * FROM industry";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<option value='".$row['industryname']."'>".$row['industryname']."</option>";
      }
    }
  ?>
</select>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Office Address<span class="required">*</span></label>
                  <textarea class="form-control" id="address" name="address" placeholder="Office Address" required></textarea>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>About Company<span class="required">*</span></label>
                  <textarea class="form-control" id="aboutme" name="aboutme" placeholder="Brief info about your company" maxlength="250" required></textarea>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Contact Person Name<span class="required">*</span></label>
                  <input type="text" class="form-control" name="name" id="name" placeholder="Contact Person Name*" required />
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Designation<span class="required">*</span></label>
                  <select id="designation" name="designation" style="width:100%;">
                    <option value=""></option>
                    <?php
                      $sql = "SELECT title FROM job_title_master WHERE status = 1 ORDER BY title ASC";
                      $result = $conn->query($sql);
                      if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                          echo "<option value='" . htmlspecialchars($row['title']) . "'>"
                             . htmlspecialchars($row['title']) . "</option>";
                        }
                      }
                    ?>
                  </select>
                  <span id="error_designation" class="text-danger"></span>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Mobile Number<span class="required">*</span></label>
                 <input type="text" class="form-control" name="contactno" id="contactno" placeholder="Mobile Number*" required />
<span id="contactnoMsg" style="font-size:12px; margin-top:4px; display:block;"></span>
              </div>
</div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Landline</label>
                  <input type="text" class="form-control" name="landline" id="landline" placeholder="Landline eg:044-12345678"/>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Country<span class="required">*</span></label>
                  <select class="form-control chosen-select" id="country" name="country">
                    <option value="-">Select Country</option>
                    <?php
                      $sql = "SELECT * FROM countries";
                      $result = $conn->query($sql);
                      if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                          echo "<option value='".$row['name']."' data-id='".$row['id']."'>".$row['name']."</option>";
                        }
                      }
                    ?>
                  </select>
                </div>
              </div>

              <div class="col-md-6" style="display:none;" id="stateDiv">
                <div class="form-group">
                  <label>State<span class="required">*</span></label>
                  <select class="form-control" id="state" name="state">
                    <option value="" selected>Select State</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6" id="cityDiv" style="display:none;">
                <div class="form-group">
                  <label>City<span class="required">*</span></label>
                  <select class="form-control" id="city" name="city">
                    <option selected>Select City</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>GST Registration</label>
                  <div>
                    <input type="radio" id="chkNo" name="gst" value="gstunregistered" checked> GST Unregistered &nbsp;&nbsp;
                    <input type="radio" id="chkYes" name="gst" value="gstregistered"> GST Registered
                  </div>
                </div>
              </div>

              <div class="col-md-6" id="dvPassport" style="display:none;">
                <div class="form-group">
                  <label>GST Number</label>
                  <input class="form-control" type="text" name="gst_number" placeholder="15 Digit GST IN">
                </div>
              </div>
              

              <div class="col-md-6">
                <div class="form-group terms-container">
                  <label class="terms-label">
                    <input type="checkbox" class="terms-checkbox" required>
                    <span>I accept <a href="termservice.php">terms &amp; conditions</a></span>
                  </label>
                </div>
              </div>
            
<div class="col-md-6">
  <div class="form-group">
    <label>Referred By<span class="required">*</span></label>
   <select class="form-control" id="referred_by" name="referred_by">

      <option value="">-- Select --</option>
      <option value="Friend / Colleague">Friend / Colleague</option>
      <option value="Social Media">Social Media</option>
      <option value="Google Search">Google Search</option>
      <option value="Advertisement">Advertisement</option>
      <option value="Consultant / Agency">Consultant / Agency</option>
      <option value="BNI">BNI</option>
      <option value="Rotary">Rotary</option>
      <option value="Others">Others</option>
    </select>
  </div>
</div>

              <!-- <div class="col-md-12">
                <div class="form-group">
                  <div class="g-recaptcha" data-sitekey="6Lc99uUsAAAAACJjzfgQNFjU867jdMeO9VlzLhjO"></div>
                  <div id="captchaErrorMsg" style="color:red; font-size:12px; margin-top:5px; display:none;">
                    Please verify that you are not a robot
                  </div>
                  <input type="hidden" id="recaptchaResponse" name="recaptcha_response" value="">
                </div>
              </div> -->

              <div class="offset-md-4 col-md-4 offset-md-4">
                <div class="form-group">
                  <button type="submit" class="btn btn-flat btn-primary">Register Now</button>
                </div>
              </div>

            </div>

            <?php if (isset($_SESSION['registerError'])) { ?>
              <div class="form-group">
                <label style="color:red;"><?php echo $_SESSION['registerError']; unset($_SESSION['registerError']); ?></label>
              </div>
            <?php } ?>

          </form>
        </div>

        <div class="col-md-4">
          <?php
            $sql = "SELECT * FROM users WHERE is_verified='1'";
            $result = $conn->query($sql);
            $totalno = ($result->num_rows > 0) ? 201000 + $result->num_rows : 0;
          ?>
          <div class="box">
            <center><span class="company-logo1"><b><?php echo $totalno; ?> + Job Seekers</b></span></center><br>
            <span class="description">Get best matched candidates<br>delivered to your inbox</span><br>
            <center><a href="register-company.php"><b style="color:#00c0ef;">Register Now!</b></a></center>
          </div>
          <div class="box">
            <center><span>Helpline</span></center>
            <h4 class="title" style="text-align:center;">9840684189</h4>
            <center><span>Office Timing</span></center>
            <h4 class="title" style="text-align:center;">(10 AM to 6 PM)</h4>
            <center><span>Queries</span></center>
            <center><a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a></center>
          </div>
          <div class="box">
            <center><span>Your Professional Guide</span></center>
            <center><a href="blog_hrarticles.php">HR Blog</a></center>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ===== OTP Modal HTML 
  <div id="otpModalOverlay">
    <div class="otp-modal" role="dialog" aria-modal="true" aria-labelledby="otpModalTitle">
      <button class="otp-close-btn" id="otpCloseBtn" aria-label="Close">&times;</button>
      <div id="otpMainContent">
        <h3 id="otpModalTitle">OTP Verification</h3>
        <p class="otp-desc">
          Enter the 4-digit code sent to<br>
          <strong id="otpPhoneDisplay">your registered number</strong>
        </p>
        <div class="otp-inputs" id="otpInputs">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d1">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d2">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d3">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d4">
        </div>
        <div class="otp-status" id="otpStatus"></div>
        <button class="otp-verify-btn" id="otpVerifyBtn">Verify &amp; Continue</button>
        <div class="otp-resend-row">
          Didn't receive it?
          <button id="otpResendBtn" disabled>Resend OTP</button>
          &nbsp;in&nbsp;<span id="otpTimer">30s</span>
        </div>
      </div>
      <div class="otp-success-inner" id="otpSuccessInner">
        <h4>Verified Successfully!</h4>
        <p>Redirecting to login...</p>
      </div>
    </div>
  </div>
  ===== END OTP Modal HTML ===== -->

  <footer class="nb-footer wow fadeInUp">
    <?php include "footer.php"; ?>
  </footer>

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <!-- JS Libraries -->
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/magnific-popup/magnific-popup.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.5.1/chosen.jquery.min.js"></script>
  <script src="js/main.js"></script>

  <script>
   // Initialize all chosen-selects EXCEPT referred_by with Chosen
$(".chosen-select").not('#referred_by').chosen();

// Initialize referred_by with Select2
$('#referred_by').select2({
  placeholder: "-- Select --",
  allowClear: true,
  width: '100%'
});
  </script>
  <script>
    (function () {
  const inp = document.getElementById('contactno');
  const msg = document.getElementById('contactnoMsg');

  function setMsg(text, color) {
    msg.textContent = text;
    msg.style.color = color;
  }

  inp.addEventListener('blur', function () {
    const val = inp.value.trim();

    // basic validation
    if (val.length !== 10 || !/^[0-9]+$/.test(val)) {
      setMsg('⚠ Enter valid 10-digit mobile number.', '#dc2626');
      return;
    }

    setMsg('Checking...', '#6b7280');

    const data = new FormData();
    data.append('contactno', val);

    fetch('check_mobile.php', {
      method: 'POST',
      body: data
    })
    .then(res => res.json())
    .then(res => {
      if (res.exists) {
        setMsg(' Mobile number already registered!', '#dc2626');
        inp.focus();
      } else {
        setMsg('', ''); // ✅ no message if available
      }
    })
    .catch(() => setMsg('', ''));
  });

  inp.addEventListener('input', function () {
    if (msg.textContent) setMsg('', '');
  });
})();
    </script>
  <script>
(function () {
  const emailInput = document.getElementById('companyEmail');
  const msg = document.getElementById('emailMsg');
  const form = document.getElementById('registerCompanies');

  function showError(text) {
    msg.textContent = text;
    msg.style.color = '#dc2626'; // red
    emailInput.style.border = '2px solid #dc2626';
  }

  function clearError() {
    msg.textContent = '';
    emailInput.style.border = '';
  }

  function lockSubmit() {
    form.querySelector('button[type="submit"]').disabled = true;
  }

  function unlockSubmit() {
    form.querySelector('button[type="submit"]').disabled = false;
  }

  emailInput.addEventListener('blur', function () {
    const email = emailInput.value.trim();
    if (email === "") return;

    const data = new FormData();
    data.append('email', email);

    fetch('check_email.php', {
      method: 'POST',
      body: data
    })
    .then(res => res.json())
    .then(data => {
      if (data.exists) {
        showError("Email already registered!");
        lockSubmit();   // 🚫 block form submit
      } else {
        clearError();   // ✅ no message
        unlockSubmit();
      }
    })
    .catch(() => {});
  });

  emailInput.addEventListener('input', function () {
    clearError();
    unlockSubmit();
  });

})();
</script>

  <!-- Select2 for Designation -->
  <script>
  $(document).ready(function () {
    $('#designation').select2({
      tags: true,
      placeholder: "Type or select a designation",
      allowClear: true,
      width: '100%',
      language: { noResults: function () { return "No match — your typed value will be used"; } },
      createTag: function (params) {
        var term = $.trim(params.term);
        if (term === '') return null;
        var found = false;
        $('#designation option').each(function () {
          if ($(this).val().toLowerCase() === term.toLowerCase()) { found = true; return false; }
        });
        if (!found) return { id: term, text: term, newOption: true };
        return null;
      },
      templateResult: function (data) {
        if (data.loading) return data.text;
        if (data.newOption) {
          return $('<span>').text(data.text).append(' <span style="font-size:10px;background:#29C8E8;color:#fff;padding:1px 7px;border-radius:3px;font-weight:700;margin-left:4px;">New</span>');
        }
        return data.text;
      }
    });
 $('#designation').on('change', function () {
      if (!$(this).val()) { $('#error_designation').text('* Please select or enter a designation'); }
      else { $('#error_designation').text(''); }
    });

   
    $('#industry').on('change', function () {
      if ($(this).val()) {
        $('#industry-error-msg').remove();
        $('#industry').next('.chosen-container').find('.chosen-single').css({
          'border': '', 'border-radius': '', 'background': ''
        });
      }
    });

  
    $('#country').on('change', function () {
      var val = $(this).val();
      if (val && val !== '-') {
        $('#country-error-msg').remove();
        $('#country').next('.chosen-container').find('.chosen-single').css({
          'border': '', 'border-radius': '', 'background': ''
        });
      }
    });

   
    $('#state').on('change', function () {
      if ($(this).val()) {
        $('#state-error-msg').remove();
        $(this).css({ 'border': '', 'background': '' });
      }
    });

    
    $('#city').on('change', function () {
      if ($(this).val()) {
        $('#city-error-msg').remove();
        $(this).css({ 'border': '', 'background': '' });
      }
    });

  });
 
    $('#referred_by').on('change', function () {
      if ($(this).val()) {
        $('#referredby-error-msg').remove();
        $(this).css({ 'border': '', 'background': '' });
      }
    });
      

  </script>

  <!-- Country/State/City -->
  <script>
    $("#country").on("change", function () {
      var id = $(this).find(':selected').attr("data-id");
      $("#state").find('option:not(:first)').remove();
      if (id) { $.post("state.php", { id: id }).done(function (data) { $("#state").append(data); }); $('#stateDiv').show(); }
      else { $('#stateDiv').hide(); $('#cityDiv').hide(); }
    });
    $("#state").on("change", function () {
      var id = $(this).find(':selected').attr("data-id");
      $("#city").find('option:not(:first)').remove();
      if (id) { $.post("city.php", { id: id }).done(function (data) { $("#city").append(data); }); $('#cityDiv').show(); }
      else { $('#cityDiv').hide(); }
    });
  </script>

  <!-- Password match -->
  <script>
  $(document).ready(function () {
    function validate() {
      var pw = $('#password3').val(); var cf = $('#confirm3').val(); var msg = $('#confirm-message3');
      if (cf.length === 0) { msg.html(""); return; }
      if (pw === cf) { $('#confirm3').css('color','#66cc66'); msg.css('color','#66cc66').html("Passwords Match!"); $('#passwordError').hide(); }
      else { $('#confirm3').css('color','#0e1010'); msg.css('color','#ff6666').html("Passwords Do Not Match!"); }
    }
    $('#confirm3').keyup(function () { validate(); });
    $('#confirm3').blur(function () { validate(); });
  });
  </script>

  <!-- GST toggle -->
  <script>
    $(function () { $("input[name='gst']").click(function () { $("#dvPassport").toggle($("#chkYes").is(":checked")); }); });
  </script>

  <!-- Mobile nav -->
  <script>
    $(document).ready(function () {
      if ($(window).width() < 768) {
        $('.menu-has-children > a').on('click', function (e) {
          e.preventDefault();
          var parent = $(this).parent();
          parent.toggleClass('active').children('ul').slideToggle(300);
          parent.siblings('.menu-has-children').removeClass('active').children('ul').slideUp(300);
        });
      }
    });
  </script>

  <!-- ═══════════════════════════════════════════════════════
       FORM SUBMIT VALIDATION (OTP logic removed)
  ═══════════════════════════════════════════════════════ -->
  <script>
  document.getElementById('registerCompanies').addEventListener('submit', function (e) {

    // 1. Password match
    if (document.getElementById('password3').value !== document.getElementById('confirm3').value) {
      e.preventDefault();
      document.getElementById('passwordError').style.display = 'block';
      document.getElementById('passwordError').scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // 2. Designation check
var desVal = $('#designation').val();

if (!desVal || desVal.trim() === '') {
  e.preventDefault();
  $('#error_designation').text('* Please select or enter a designation');

  // Scroll properly to Select2 UI
  $('.select2-container').scrollIntoView;
  document.querySelector('.select2-container').scrollIntoView({
    behavior: 'smooth',
    block: 'center'
  });

  return;
}
    // 2.5 Industry validation
// 2.5 Industry validation
    var industry = $('#industry').val();
    if (!industry || $.trim(industry) === '') {
      e.preventDefault();

      $('#industry-error-msg').remove();
      $('#industry').closest('.form-group').append(
        '<span id="industry-error-msg" style="color:#dc2626;font-size:12px;margin-top:6px;display:block;font-weight:600;">⚠ Please select an Industry Type.</span>'
      );
      $('#industry').next('.chosen-container').find('.chosen-single').css({
        'border': '2px solid #dc2626',
        'border-radius': '4px',
        'background': '#fff5f5'
      });

      // scroll to the label above the field for better visibility
      $('#industry').closest('.col-md-6')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

      return false;
    }
    // 2.6 Country validation
    var country = $('#country').val();
    if (!country || $.trim(country) === '' || country === '-') {
      e.preventDefault();

      $('#country-error-msg').remove();
      $('#country').closest('.form-group').append(
        '<span id="country-error-msg" style="color:#dc2626;font-size:12px;margin-top:6px;display:block;font-weight:600;">⚠ Please select a Country.</span>'
      );
      $('#country').next('.chosen-container').find('.chosen-single').css({
        'border': '2px solid #dc2626',
        'border-radius': '4px',
        'background': '#fff5f5'
      });

      $('#country').closest('.col-md-6')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

      return false;
    }
   // 2.7 State validation (only if stateDiv is visible)
    if ($('#stateDiv').is(':visible')) {
      var state = $('#state').val();
      if (!state || $.trim(state) === '' || state === 'Select State') {
        e.preventDefault();
        $('#state-error-msg').remove();
        $('#state').closest('.form-group').append(
          '<span id="state-error-msg" style="color:#dc2626;font-size:12px;margin-top:6px;display:block;font-weight:600;">⚠ Please select a State.</span>'
        );
        $('#state').css({ 'border': '2px solid #dc2626', 'background': '#fff5f5' });
        $('#stateDiv')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
      }
    }

    // 2.8 City validation (only if cityDiv is visible)
    if ($('#cityDiv').is(':visible')) {
      var city = $('#city').val();
      if (!city || $.trim(city) === '' || city === 'Select City') {
        e.preventDefault();
        $('#city-error-msg').remove();
        $('#city').closest('.form-group').append(
          '<span id="city-error-msg" style="color:#dc2626;font-size:12px;margin-top:6px;display:block;font-weight:600;">⚠ Please select a City.</span>'
        );
        $('#city').css({ 'border': '2px solid #dc2626', 'background': '#fff5f5' });
        $('#cityDiv')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
      }
    }
    // 2.9 Referred By validation
    var referredBy = $('#referred_by').val();
    if (!referredBy || $.trim(referredBy) === '') {
      e.preventDefault();

      $('#referredby-error-msg').remove();
      $('#referred_by').closest('.form-group').append(
        '<span id="referredby-error-msg" style="color:#dc2626;font-size:12px;margin-top:6px;display:block;font-weight:600;">⚠ Please select how you heard about us.</span>'
      );
      $('#referred_by').css({ 'border': '2px solid #dc2626', 'background': '#fff5f5' });
      $('#referred_by').closest('.col-md-6')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });

      return false;
    }
    

    // 3. reCAPTCHA check
   

    // All validations passed — form submits normally to addcompany.php

  });

  /* ===== OTP MODAL JS 
  (function () {
    let otpVerified = false;
    const digits = [document.getElementById('d1'), document.getElementById('d2'), document.getElementById('d3'), document.getElementById('d4')];
    const overlay = document.getElementById('otpModalOverlay');
    const statusEl = document.getElementById('otpStatus');
    const verifyBtn = document.getElementById('otpVerifyBtn');
    const resendBtn = document.getElementById('otpResendBtn');
    const timerEl = document.getElementById('otpTimer');
    const phoneDisplay = document.getElementById('otpPhoneDisplay');
    const mainContent = document.getElementById('otpMainContent');
    const successInner = document.getElementById('otpSuccessInner');
    let timerInterval;
    function setStatus(msg, type) { statusEl.textContent = msg; statusEl.className = 'otp-status ' + type; }
    function clearStatus() { statusEl.textContent = ''; statusEl.className = 'otp-status'; }
    function getPhone() { return document.getElementById('contactno').value.trim().replace(/\D/g, ''); }
    function sendOtp(mobile) {
      const data = new FormData();
      data.append('mobile', mobile);
      fetch('send_otp.php', { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
          if (res.type === 'success') { setStatus('OTP sent to your mobile number.', 'ok'); setTimeout(clearStatus, 3000); }
          else { setStatus(res.message || 'Failed to send OTP.', 'err'); }
        })
    }
    function resendOtp(mobile) {
      const data = new FormData();
      data.append('mobile', mobile);
      fetch('resend_otp.php', { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
          if (res.type === 'success') { setStatus('OTP resent successfully.', 'ok'); setTimeout(clearStatus, 3000); }
          else { setStatus(res.message || 'Failed to resend OTP.', 'err'); }
        })
        .catch(() => setStatus('Network error. Please try again.', 'err'));
    }
    function openOtpModal() {
      const phone = getPhone();
      const masked = phone.length >= 4 ? 'XXXXXX' + phone.slice(-4) : phone;
      phoneDisplay.textContent = masked;
      digits.forEach(d => { d.value = ''; d.className = 'otp-digit'; });
      clearStatus();
      verifyBtn.disabled = false;
      mainContent.style.display = 'block';
      successInner.classList.remove('show');
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
      setTimeout(() => digits[0].focus(), 120);
      startTimer();
      sendOtp(phone);
    }
    function closeOtpModal() {
      overlay.classList.remove('active');
      document.body.style.overflow = '';
      clearInterval(timerInterval);
    }
    document.getElementById('registerCompanies').addEventListener('submit', function (e) {
      e.preventDefault();
      if (otpVerified) { this.submit(); return; }
      if (document.getElementById('password3').value !== document.getElementById('confirm3').value) {
        document.getElementById('passwordError').style.display = 'block';
        document.getElementById('passwordError').scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
      }
      var desVal = document.getElementById('designation').value;
      if (!desVal || desVal.trim() === '') {
        document.getElementById('error_designation').textContent = '* Please select or enter a designation';
        document.getElementById('designation').focus();
        return;
      }
      var recaptchaResponse = grecaptcha.getResponse();
      if (recaptchaResponse.length === 0) {
        document.getElementById('captchaErrorMsg').style.display = 'block';
        document.querySelector('.g-recaptcha').scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
      } else {
        document.getElementById('captchaErrorMsg').style.display = 'none';
        document.getElementById('recaptchaResponse').value = recaptchaResponse;
      }
      alert('Please check your inbox as well as your spam/junk folder for the email from Udhyog.com. If you find it in the spam folder, kindly mark it as "Not Spam" to ensure you receive future emails in your inbox.');
      openOtpModal();
    });
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closeOtpModal(); });
    document.getElementById('otpCloseBtn').addEventListener('click', closeOtpModal);
    digits.forEach(function (box, idx) {
      box.addEventListener('input', function () {
        box.value = box.value.replace(/\D/g, '');
        if (box.value) { box.classList.add('otp-filled'); box.classList.remove('otp-error'); if (idx < digits.length - 1) digits[idx + 1].focus(); }
        else { box.classList.remove('otp-filled'); }
        clearStatus();
      });
      box.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace' && !box.value && idx > 0) { digits[idx - 1].focus(); digits[idx - 1].value = ''; digits[idx - 1].classList.remove('otp-filled'); }
        if (e.key === 'Enter') doVerify();
      });
      box.addEventListener('paste', function (e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
        [...pasted].forEach((ch, i) => { if (i < digits.length) { digits[i].value = ch; digits[i].classList.add('otp-filled'); } });
        digits[Math.min(pasted.length, digits.length - 1)].focus();
      });
    });
    verifyBtn.addEventListener('click', doVerify);
    function doVerify() {
      const entered = digits.map(d => d.value).join('');
      if (entered.length < 4) {
        digits.forEach(d => { if (!d.value) d.classList.add('otp-error'); });
        setStatus('Please enter all 4 digits.', 'err');
        setTimeout(() => digits.forEach(d => d.classList.remove('otp-error')), 500);
        return;
      }
      verifyBtn.disabled = true;
      setStatus('Verifying…', '');
      const data = new FormData();
      data.append('otp', entered);
      data.append('mobile', getPhone());
      fetch('verify_otp.php', { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
          if (res.type === 'success') {
            otpVerified = true;
            digits.forEach(d => { d.classList.remove('otp-error', 'otp-filled'); d.classList.add('otp-success'); });
            setStatus('OTP verified! Submitting…', 'ok');
            clearInterval(timerInterval);
            setTimeout(() => { mainContent.style.display = 'none'; successInner.classList.add('show'); }, 350);
            setTimeout(() => { document.getElementById('registerCompanies').submit(); }, 2000);
          } else {
            digits.forEach(d => { d.classList.add('otp-error'); d.classList.remove('otp-filled'); });
            setStatus(res.message || 'Incorrect OTP. Please try again.', 'err');
            verifyBtn.disabled = false;
            setTimeout(() => { digits.forEach(d => { d.value = ''; d.classList.remove('otp-error'); }); digits[0].focus(); }, 500);
          }
        })
        .catch(() => { setStatus('Network error. Please try again.', 'err'); verifyBtn.disabled = false; });
    }
    function startTimer() {
      clearInterval(timerInterval);
      let secs = 30;
      timerEl.textContent = secs + 's';
      timerEl.style.display = '';
      resendBtn.disabled = true;
      timerInterval = setInterval(function () {
        secs--;
        timerEl.textContent = secs + 's';
        if (secs <= 0) { clearInterval(timerInterval); timerEl.textContent = ''; resendBtn.disabled = false; }
      }, 1000);
    }
    resendBtn.addEventListener('click', function () {
      digits.forEach(d => { d.value = ''; d.className = 'otp-digit'; });
      digits[0].focus();
      clearStatus();
      startTimer();
      resendOtp(getPhone());
    });
  })();
  ===== END OTP MODAL JS ===== */
  </script>

  <script src="js/modern-ui-interactions.js"></script>

  <script>
  (function () {
    const inp = document.getElementById('companyname');
    const msg = document.getElementById('companynameMsg');

    function setMsg(text, color) {
      msg.textContent = text;
      msg.style.color = color;
    }

    inp.addEventListener('blur', function () {
      const val = inp.value.trim();

      if (val.length > 0 && val.length < 6) {
        setMsg('⚠ Company name must be at least 6 characters.', '#dc2626');
        return;
      }

      if (val.length < 6) { setMsg('', ''); return; }

    
      const data = new FormData();
      data.append('companyname', val);

      fetch('check_company.php', { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
          if (res.exists) {
            setMsg(' This company name is already registered.', '#dc2626');
            inp.focus();
          } 
          
        })
        .catch(() => setMsg('', ''));
    });

    inp.addEventListener('input', function () {
      if (msg.textContent) setMsg('', '');
    });
  })();
  </script>

  <script>
(function () {
    const companyInput = document.getElementById('companyname');
    const form = document.getElementById('registerCompanies');

    function getOtherFields() {
      return form.querySelectorAll('input:not(#companyname), select, textarea, button[type="submit"]');
    }

    function lockFields() {
      getOtherFields().forEach(function (el) {
        el.disabled = true;
        el.style.opacity = '0.5';
        el.style.cursor = 'not-allowed';
        el.style.pointerEvents = 'none';
      });
    }

    function unlockFields() {
      getOtherFields().forEach(function (el) {
        el.disabled = false;
        el.style.opacity = '';
        el.style.cursor = '';
        el.style.pointerEvents = '';
      });
    }

    companyInput.addEventListener('input', function () {
      const val = companyInput.value.trim();
      if (val.length >= 6) {
        unlockFields();
        $('#designation').trigger('change.select2');
        $('.chosen-select').trigger('chosen:updated');
      } else if (val.length > 0) {
        lockFields();
      } else {
        unlockFields();
      }
    });

  })();
  
  </script>

</body>
</html>