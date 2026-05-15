<?php
session_start();
require_once("db.php"); 
require('constant.php');

$current_plan = '';

if (isset($_SESSION['id_company'])) {
    $sql = "SELECT plan, is_paid FROM company WHERE id_company='" . $_SESSION['id_company'] . "'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['is_paid'] == 1) {
            $current_plan = $row['plan'];
        }
    }
}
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
	<!-- Modern UI Enhancements -->
	<link rel="stylesheet" href="css/modern-ui-enhancements.css">
	<!-- <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css"> -->
	 <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<style>
	.dropdown-header {
		font-size: 15px;
		color: black;
		font-weight: 700 !important;

	}

	.sf-arrows .sf-with-ul {
		padding-right: 22px;
		text-decoration: none !important;
	}

	.sf-arrows .sf-with-ul {

		text-decoration: none !important;
	}

	.content {
		margin-left: 270px;

	}

	#about .about-img {
		margin-left: 80px;
	}

	input#go {
		background-color: #e0e0e0;
		color: #4e75e8;
		padding: 5px;
		border: 1px solid #111;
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
		color: black
	}

	.closebtn {
		position: absolute;
		top: 5px;
		right: 15px;
		color: white;
		font-size: 30px;
		cursor: pointer;
	}

	.closebtn:hover {
		color: lightgrey;
	}

	input#go:hover {
		background-color: lavendar;
		color: #4c9ed9;
		padding: 6px;
		border: 1px solid #e20f7d;
	}

	#clients .owl-dot {
		display: none !important;
	}

	.main-banner .btn.seub-btn {
		background: #00c0ef;
	}

	.brows-btn {
		background: #00c0ef;
	}

	.counter {
		background: #00c0ef !important;
		padding: 60px 0;
	}

	.owl-theme .owl-controls .owl-page.active span,
	.owl-theme .owl-controls.clickable .owl-page:hover span {
		border: 4px solid #00c0ef;
	}

	nav.navbar.bootsnav li.dropdown ul.dropdown-menu>li>a {
		padding: 10px 6px !important;
	}

	nav.navbar.bootsnav li.dropdown ul.dropdown-menu>li>a:hover {
		background: FFA500;
	}

	#header {
		border-bottom: solid 1px #e0e0e0;
	}

	.sf-arrows .sf-with-ul::after {
		display: none !important;

	}

	.menu-has-children:hover .arrow-toggle i {
		transform: rotate(180deg);
		transition: transform 0.2s ease;
	}

	.nav-menu a {
		padding: 10px !important;
	}

	.section-header h2::before {
		display: none !important;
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
 .rw-section {
  min-height: calc(100vh - 50px);
  background: #29C5F6;
  display: flex;
  align-items: flex-start;  /* move box to top */
  justify-content: center;
  padding: 15px 15px 15px; /* add top space */
}
 
    .rw-box {
      background:  #FFFFFF;
      border-radius: 16px;
      max-width: 1100px;
      width: 100%;
      padding: 10px 10px 10px;
      position: relative;
      box-shadow: 0 6px 32px rgba(60, 30, 100, 0.10);
    }
 
    .rw-close {
      position: absolute;
      top: 18px;
      right: 20px;
      color: #3D9DD6;
      font-size: 16px;
      font-weight: 700;
      text-decoration: none;
      font-family: Arial, sans-serif;
      letter-spacing: 0.3px;
    }
    .rw-close:hover { text-decoration: underline; }
 
    .rw-title {
      font-size: 20px;
      font-weight: 900;
      color: #111;
      letter-spacing: 1.5px;
      margin-bottom: 4px;
      font-family: Arial, sans-serif;
      text-transform: uppercase;
	  text-align:center;
    }
 
    .rw-list {
      list-style: none;
      margin-bottom: 40px;
      padding: 0;
	  align-items:center;
    }
    .rw-list p {
      display: flex;
      align-items: center;
      gap: 14px;
      font-size: 17px;
      color: #1a1a2e;
      padding: 4px 70px;
      line-height: 1.5;
      font-family: Georgia, serif;
      margin: 0;
    }
    .rw-list p::before {
      content: "\25A0";
      font-size: 12px;
      color: #1a1a2e;
      margin-top: 5px;
      flex-shrink: 0;
	  align-items:center;
    }
 
    .pricing-row {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
      margin-top: 10px;
    }
 
    .pricing-card {
      text-align: center;
      min-width: 180px;
      flex: 1;
      max-width: 220px;
    }
 
    .level-btn {
      background: #29C5F6;
      color: #fff;
      border-radius: 12px;
      padding: 16px 20px 14px;
      font-weight: 800;
      font-size: 13px;
      display: block;
      width: 100%;
      border: none;
      cursor: pointer;
      line-height: 1.3;
      margin-bottom: 14px;
      font-family: Arial, sans-serif;
      letter-spacing: 0.3px;
    }
    .level-btn:hover { background: #16206a; }
    .level-btn .sub {
      font-size: 13px;
      font-weight: 500;
      display: block;
      margin-top: 3px;
      opacity: 0.92;
    }
 
    .original-price {
      display: block;
      text-decoration: line-through;
      color: #666;
      font-size: 16px;
      font-weight: 600;
      font-family: Arial, sans-serif;
      margin-bottom: 2px;
    }
 
    .discounted-price {
      display: block;
      font-size: 28px;
      font-weight: 900;
      color: #1a1a2e;
      font-family: Arial, sans-serif;
      margin-bottom: 2px;
    }
 
    .discount-label {
      display: block;
      font-size: 13px;
      color: #555;
      font-family: Arial, sans-serif;
    }
 
    .card-features {
      background: #d8d0f0;
      border-radius: 10px;
      padding: 12px 14px;
      text-align: left;
      margin-top: 8px;
      max-width: 100%;
      width: 100%;
    }
    .card-features ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
  .card-features ul li {
  font-size: 12px;
  color: #1a2a4a;
  padding: 2px 0;        /* reduce vertical spacing */
  line-height: 1.1;      /* tighter line height */
  margin: 0;
  display: flex;
  align-items: center;   /* aligns tick and text properly */
  gap: 4px;              /* small gap between icon & text */
}
 
    @media (max-width: 640px) {
      .rw-box { padding: 36px 20px 36px; }
      .rw-title { font-size: 22px; }
      .rw-list p { font-size: 15px;  padding: 0;}

      .pricing-card { min-width: 130px; }
      .level-btn { font-size: 13px; padding: 12px 10px 10px; }
      .discounted-price { font-size: 22px; }
    }
	@media (max-width: 600px) {
  .pricing-cards-wrapper > div {
    width: 90% !important;
    min-width: 90% !important;
    max-width: 100% !important;
  }
}
/* Tab responsiveness - 2 cards per row */
/* Tablet: 2 cards per row */
@media (min-width: 768px) and (max-width: 991px) {
  .pricing-cards-wrapper {
    display: flex !important;
    flex-wrap: wrap !important;
    justify-content: center !important;
    gap: 20px !important;
  }
  
  .pricing-cards-wrapper > div {
    width: calc(50% - 20px) !important;
    min-width: 200px !important;
    max-width: 280px !important;
    flex: 0 0 auto !important;
  }
}
#loadingOverlay {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.45);
  z-index: 99999;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}
.spinner {
  width: 54px; height: 54px;
  border: 6px solid #fff;
  border-top: 6px solid #29C5F6;
  border-radius: 50%;
  animation: spin 0.85s linear infinite;
}
.spinner-label {
  color: #fff;
  margin-top: 16px;
  font-size: 15px;
  font-weight: 700;
  font-family: Arial, sans-serif;
  letter-spacing: 0.5px;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}

</style>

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
				<div class="social-links ">
					<a href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
					<a href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
					<a href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
					<a href="https://t.me/udhyogjobs" class="telegram"><i class="fa fa-telegram"></i></a>
					<a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
					<a href="https://www.youtube.com/watch?v=P6MLtAeYqKA/" class="youtube"><i class="fa fa-youtube"></i></a>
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
						<li><a href="login-company.php">POST A JOB</a></li>

						<li class="menu-has-children"><a href="#">JOBSEEKER </a>
							<ul>
								<li><a href="register-candidates.php">JobSeeker Register</a></li>
								<li><a href="login-candidates.php">JobSeeker Login</a></li>
							</ul>
						</li>

						<li class="menu-has-children"><a href="#">EMPLOYER </a>
							<ul>
								<li><a href="register-company.php">Employer Register</a></li>
								<li><a href="login-company.php">Employer Login</a></li>
							</ul>
						</li>

						<li class="menu-has-children"><a href="#">SERVICES </a>
							<ul>
								<li class="menu-has-children"><a href="#">EMPLOYERS</a>
									<ul>
										<li><a href="resumedatabase.php">Resume Database </a></li>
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

						<li class="menu-has-children"><a href="#">BLOG </a>
							<ul>
								<li><a href="blog_interview.php">Interview Tips</a></li>
								<li><a href="blog_hrarticles.php">HR Articles</a></li>
								<li><a href="contactus.php">Govt. Notifications</a></li>
								<li><a href="contactus.php">Registration Form</a></li>
								<li><a href="contactus.php">Testimonials</a></li>

							</ul>
						</li>
						<li class="menu-has-children"><a href="#">VAS </a>
							<ul>
								<li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
								<li><a href="brand.php"> Branding / Advertisement</a></li>
								<li><a href="contactus.php"> Campus Interview</a></li>
								<li><a href="contactus.php"> Internship</a></li>
								<li><a href="contactus.php"> Educational Trust</a></li>
								<li><a href="contactus.php"> CSR Activities</a></li>

							</ul>
						</li>
						<li class="menu-has-children"><a href="#">LOGIN </a>
							<ul>
								<li><a href="login-candidates.php">JobSeeker Login</a></li>
								<li><a href="login-company.php">Employer login</a></li>
							</ul>
						</li>
						<?php } else {

						if (isset($_SESSION['id_user'])) {
						?>
							<li><a href="login-company.php">POST A JOB</a></li>
							<li class="menu-has-children"><a href="#">JOBSEEKER </a>
								<ul>
									<li><a href="register-candidates.php">JobSeeker Register</a></li>
									<li><a href="login-candidates.php">JobSeeker Login</a></li>
								</ul>
							</li>
							<li class="menu-has-children"><a href="#">EMPLOYER </a>
								<ul>
									<li><a href="register-company.php">Employer Register</a></li>
									<li><a href="login-company.php">Employer Login</a></li>
								</ul>
							</li>
							<li class="menu-has-children"><a href="#">SERVICES </a>
								<ul>
									<li class="menu-has-children"><a href="#">EMPLOYERS</a>
										<ul>

											<li><a href="resumedatabase.php">Resume Database </a></li>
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
							<li class="menu-has-children"><a href="#">BLOG </a>
								<ul>
									<li><a href="blog_interview.php">Interview Tips</a></li>
									<li><a href="blog_hrarticles.php">HR Articles</a></li>
									<li><a href="contactus.php">Govt. Notifications</a></li>
									<li><a href="contactus.php">Registration Form</a></li>
									<li><a href="contactus.php">Testimonials</a></li>

								</ul>
							</li>
							<li class="menu-has-children"><a href="#">VAS </a>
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
										<li class="menu-has-children"><a href="#">JOBSEEKER </a>
											<ul>
												<li><a href="register-candidates.php">JobSeeker Register</a></li>
												<li><a href="login-candidates.php">JobSeeker Login</a></li>
											</ul>
										</li>
										<li class="menu-has-children"><a href="#">EMPLOYER </a>
											<ul>
												<li><a href="register-company.php">Employer Register</a></li>
												<li><a href="login-company.php">Employer Login</a></li>
											</ul>
										</li>
										<li class="menu-has-children"><a href="#">SERVICES </a>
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
										<li class="menu-has-children"><a href="#">BLOG </a>
											<ul>
												<li><a href="blog_interview.php">Interview Tips</a></li>
												<li><a href="blog_hrarticles.php">HR Articles</a></li>
												<li><a href="contactus.php">Govt. Notifications</a></li>
												<li><a href="contactus.php">Registration Form</a></li>
												<li><a href="contactus.php">Testimonials</a></li>

											</ul>
										</li>
										<li class="menu-has-children"><a href="#">VAS </a>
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
														<img src="../uploads/logo/<?php echo $row['logo']; ?>" class="rounded-circle z-depth-0"
															alt="Company logo" height="35" style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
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
	</header><!-- #header -->

	<style>
		.box {
			padding: 25px;
			margin-bottom: 25px;
			box-shadow: 10px 10px 15px rgba(73, 78, 92, 0.1);
			background: #fff;
			transition: 0.4s;
		}

		#contact {
			background: #f3f3f3;
		}

		#header {
			border-bottom: solid 1px #e0e0e0;
		}

		#contact .form button[type="submit"] {
			background: #2196F3;
		}

		#mail-status {
			padding: 12px 20px;
			width: 50%;
			display: none;
			font-size: 1em;
			font-family: "Georgia", Times, serif;
			color: #fff;
		}

		.error {
			background-color: red;
			margin-bottom: 40px;
		}

		.success {
			background-color: #48e0a4;
		}

		.g-recaptcha {
			margin: 0 0 25px 0;
		}

		.section-header {
			margin-bottom: 30px !important;
		}
		.subheading{
			    display: flex;
      align-items: center;
      gap: 14px;
      font-size: 17px;
      color: #1a1a2e;
      padding: 4px 70px;
      line-height: 1.5;
      font-family: Georgia, serif;
      margin: 0;
		}
		

	</style>
	
	
 <div class="rw-section">
    <div class="rw-box">
      <a href="index.php" class="rw-close">Close x</a>
      <h2 class="rw-title">CVDex</h2>
 
 <div class="pricing-cards-wrapper" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 16px; padding: 10px 10px 10px; font-family: Arial, sans-serif;">
  <!-- Card 1 - Basic -->
  <div style="background: #eaf6fd; border: 2px solid #7ecff0; border-radius: 18px; width: 185px; min-width: 185px; flex: 1; max-width: 225px; display: flex; flex-direction: column; align-items: center; padding: 0 0 16px; position: relative;">
    <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: #eaf6fd; border: 2px solid #29C5F6; border-radius: 20px; padding: 3px 14px; font-size: 11px; font-weight: 800; color: #1a6fa8; letter-spacing: 1px; white-space: nowrap;">OFFER</div>
   <div style="font-size: 13px; font-weight: 900; color: #1a2a4a; margin-top: 28px; text-align: center; line-height: 1.2;">BASIC</div>
  <div style="font-size: 10px; color: #000000; text-decoration: line-through; margin-top: 6px;">₹4999</div>
    <div style="background: #29C5F6; color: #fff; font-size: 14px; font-weight: 900; border-radius: 8px; padding: 5px 12px; margin: 5px 0; width: 85%; text-align: center; box-sizing: border-box;">₹2999</div>
	 <div style="font-size: 10px; color: #444; margin: 2px 0 2px;">+GST</div>

    <div style="font-size: 12.5px; color: #444; margin: 3px 0 4px;">Duration: (1 Month)</div>
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="30" style="margin: 3px 0 7px; filter: invert(30%) sepia(80%) saturate(400%) hue-rotate(180deg) brightness(90%);">
    <ul style="list-style: none; padding: 0 12px; margin: 0 0 12px; width: 100%; box-sizing: border-box;">
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 2px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Get 200 Resume Access</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 2px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Limited Resume Filters</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 2px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Basic Resume Access</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 2px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Suitable for small hiring needs</li>
    </ul>
   <a href="#" onclick="showBuyModal('Basic', '₹2999')" style="display: block; background: #29C5F6; color: #fff; font-weight: 800; font-size: 10px; padding: 10px 0; border-radius: 8px; text-decoration: none; text-align: center; letter-spacing: 0.5px; width: 85%; margin-top: auto;">BUY NOW</a>
  </div>

  <!-- Card 2 - Smart Hiring -->
  <div style="background: #eaf6fd; border: 2px solid #7ecff0; border-radius: 18px; width: 185px; min-width: 185px; flex: 1; max-width: 225px; display: flex; flex-direction: column; align-items: center; padding: 0 0 16px; position: relative;">
    <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: #eaf6fd; border: 2px solid #29C5F6; border-radius: 20px; padding: 3px 12px; font-size: 11px; font-weight: 800; color: #1a6fa8; letter-spacing: 1px; white-space: nowrap;">OFFER</div>
    <div style="font-size: 13px; font-weight: 900; color: #1b2b4a; margin-top: 25px; text-align: center; line-height: 1.2;">SMART HIRING</div>
    <div style="font-size: 10px; color: #000000; text-decoration: line-through; margin-top: 6px;">₹9999</div>
    <div style="background: #29C5F6; color: #fff; font-size: 14px; font-weight: 900; border-radius: 8px; padding: 5px 12px; margin: 5px 0; width: 85%; text-align: center; box-sizing: border-box;">₹5999</div>
	 <div style="font-size: 10px; color: #444; margin: 2px 0 2px;">+GST</div>
    <div style="font-size: 12.5px; color: #000000; margin: 3px 0 4px;">Duration: (3 Months)</div>
    <img src="https://cdn-icons-png.flaticon.com/512/3281/3281289.png" width="30" style="margin: 4px 0 10px; filter: invert(30%) sepia(80%) saturate(400%) hue-rotate(180deg) brightness(90%);">
    <ul style="list-style: none; padding: 0 12px; margin: 0 0 12px; width: 100%; box-sizing: border-box;">
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Get 500 Resume Access</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> AI Candidate Matching</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Smart Alerts & Notifications</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span>Candidate Communication Tools</li>
    </ul>
  <a href="#" onclick="showBuyModal('Smart Hiring', '₹5999')" style="display: block; background: #29C5F6; color: #fff; font-weight: 800; font-size: 10px; padding: 10px 0; border-radius: 8px; text-decoration: none; text-align: center; letter-spacing: 0.5px; width: 85%; margin-top: auto;">BUY NOW</a>
  </div>

  <!-- Card 3 - Premium Hiring -->
  <div style="background: #eaf6fd; border: 2px solid #7ecff0; border-radius: 18px; width: 185px; min-width: 185px; flex: 1; max-width: 225px; display: flex; flex-direction: column; align-items: center; padding: 0 0 16px; position: relative;">
    <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: #eaf6fd; border: 2px solid #29C5F6; border-radius: 20px; padding: 3px 12px; font-size: 11px; font-weight: 800; color: #1a6fa8; letter-spacing: 1px; white-space: nowrap;">OFFER</div>
    <div style="font-size: 13px; font-weight: 900; color: #1b2b4a; margin-top: 25px; text-align: center; line-height: 1.2;">PREMIUM HIRING</div>
    <div style="font-size: 10px; color: #000000; text-decoration: line-through; margin-top: 6px;">₹12,000</div>
    <div style="background: #29C5F6; color: #fff; font-size: 14px; font-weight: 900; border-radius: 8px; padding: 5px 12px; margin: 5px 0; width: 85%; text-align: center; box-sizing: border-box;">₹10,999</div>
	 <div style="font-size: 10px; color: #444; margin: 2px 0 2px;">+GST</div>
    <div style="font-size: 12.5px; color: #000000; margin: 3px 0 4px;">Duration: (6 Months)</div>
    <img src="https://cdn-icons-png.flaticon.com/512/3281/3281289.png" width="30" style="margin: 4px 0 10px; filter: invert(30%) sepia(80%) saturate(400%) hue-rotate(180deg) brightness(90%);">
    <ul style="list-style: none; padding: 0 12px; margin: 0 0 12px; width: 100%; box-sizing: border-box;">
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Get 1000 Resume Access</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Advanced Resume Filters</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Recruitment Analysis</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span>Bulk actions (Download and shortlist)</li>
    </ul>
  <a href="#" onclick="showBuyModal('Premium Hiring', '₹14,999')" style="display: block; background: #29C5F6; color: #fff; font-weight: 800; font-size: 10px; padding: 10px 0; border-radius: 8px; text-decoration: none; text-align: center; letter-spacing: 0.5px; width: 85%; margin-top: auto;">BUY NOW</a>
  </div>

  <!-- Card 4 - Enterprise Hiring -->
  <div style="background: #eaf6fd; border: 2px solid #7ecff0; border-radius: 18px; width: 185px; min-width: 185px; flex: 1; max-width: 225px; display: flex; flex-direction: column; align-items: center; padding: 0 0 16px; position: relative;">
    <div style="position: absolute; top: -14px; left: 50%; transform: translateX(-50%); background: #eaf6fd; border: 2px solid #29C5F6; border-radius: 20px; padding: 3px 12px; font-size: 11px; font-weight: 800; color: #1a6fa8; letter-spacing: 1px; white-space: nowrap;">LIMITED OFFER</div>
    <div style="font-size: 13px; font-weight: 900; color: #1a2a4a; margin-top: 28px; text-align: center; line-height: 1.2;">ENTERPRISE HIRING</div>
    <div style="font-size: 10px; color: #000000; text-decoration: line-through; margin-top: 6px;">₹29,999</div>
    <div style="background: #29C5F6; color: #fff; font-size: 14px; font-weight: 900; border-radius: 8px; padding: 5px 12px; margin: 5px 0; width: 85%; text-align: center; box-sizing: border-box;">₹19,999</div>
	 <div style="font-size: 10px; color: #444; margin: 2px 0 2px;">+GST</div>
    <div style="font-size: 12.5px; color: #444; margin: 3px 0 4px;">Duration: (12 Months)</div>
    <img src="https://cdn-icons-png.flaticon.com/512/2910/2910791.png" width="30" style="margin: 4px 0 10px; filter: invert(30%) sepia(80%) saturate(400%) hue-rotate(180deg) brightness(90%);">
    <ul style="list-style: none; padding: 0 12px; margin: 0 0 12px; width: 100%; box-sizing: border-box;">
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> <span>Unlimited Resume Access</span></li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Full AI-Powered Hiring</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Employer Branding Features</li>
      <li style="font-size: 12px; color: #1a2a4a; padding: 5px 0; display: flex; align-items: flex-start; gap: 6px; border-top: 1px solid #c5e8f7;"><span style="color:#29C5F6; font-size:14px; font-weight:900; flex-shrink:0; margin-top:1px;">✔</span> Priority Candidate Access</li>
    </ul>
  <a href="#" onclick="showBuyModal('Enterprise Hiring', '₹19,999')" style="display: block; background: #29C5F6; color: #fff; font-weight: 800; font-size: 10px; padding: 10px 0; border-radius: 8px; text-decoration: none; text-align: center; letter-spacing: 0.2px; width: 85%; margin-top: auto;">BUY NOW</a>

</div>
      </div>
	  <div class="subheading">
		 <p><strong>HIRING LIFESTYLE</strong></p>
</div>


     <div class="rw-list">
  <p>Sourcing of best candidate by accessing to Unlimited Data base. Reach out millions of Job Seekers</p>
  <p>Search &amp; Identify right candidates to fit into desire job.</p>
  <p>Candidates communication will be done on various modes to ensure the proper reach via Email/Phone/SMS</p>
  <p>Proper care will be taken to schedule the candidate to reach for the interview through our exclusive executives</p>
  <p>Exclusive dashboard will ensures the candidates tracker</p>
  <p>Proper databank will guide to find out the History of job posting</p>
  <p>Exclusive scheduler will support you for the interview processes</p>
</div>
        
      </div>
 
    </div>
  </div>
   
  <!-- JavaScript Libraries -->
  <script src="../lib/jquery/jquery.min.js"></script>
  <script src="../lib/jquery/jquery-migrate.min.js"></script>
  <script src="../lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../lib/easing/easing.min.js"></script>
  <script src="../lib/superfish/hoverIntent.js"></script>
  <script src="../lib/superfish/superfish.min.js"></script>
  <script src="../lib/wow/wow.min.js"></script>
  <script src="../lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="../lib/magnific-popup/magnific-popup.min.js"></script>
  <script src="../lib/sticky/sticky.js"></script>
  <script src="../js/main.js"></script>
 
		<footer class="nb-footer wow fadeInUp">
			<?php include "footer.php"; ?>
		</footer>
	</main>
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
	<script src='https://www.google.com/recaptcha/api.js'></script>
	<!-- Template Main Javascript File -->
	<script src="js/main.js"></script>

	<script>
		$(document).ready(function(e) {
			$("#frmContact").on('submit', (function(e) {
				e.preventDefault();
				$("#mail-status").hide();
				$('#send-message').hide();
				$('#loader-icon').show();
				$.ajax({
					url: "contact.php",
					type: "POST",
					dataType: 'json',
					data: {
						"name": $('input[name="name"]').val(),
						"email": $('input[name="email"]').val(),
						"phone": $('input[name="phone"]').val(),
						"subject": $('input[name="subject"]').val(),
						"content": $('textarea[name="content"]').val(),
						"g-recaptcha-response": $('textarea[id="g-recaptcha-response"]').val()
					},
					success: function(response) {
						$("#mail-status").show();
						$('#loader-icon').hide();
						if (response.type == "error") {
							$('#send-message').show();
							$("#mail-status").attr("class", "error");
						} else if (response.type == "message") {
							$('#send-message').hide();
							$("#mail-status").attr("class", "success");
						}
						$("#mail-status").html(response.text);
					},
					error: function() {}
				});
			}));
		});
	</script>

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
    <!-- Buy Now Modal -->
<!-- Modal 1: Plan Details -->
<div id="buyModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:#fff; border-radius:14px; max-width:360px; width:90%; padding:20px 22px; text-align:center; position:relative; box-shadow: 0 8px 32px rgba(0,0,0,0.18);">
    <button onclick="closeBuyModal()" style="position:absolute; top:10px; right:14px; background:none; border:none; font-size:18px; cursor:pointer; color:#888;">&times;</button>

    <h3 id="modalPlanName" style="color:#1a2a4a; font-size:16px; font-weight:900; margin:0 0 8px;"></h3>
    <p id="modalPlanPrice" style="font-size:22px; font-weight:900; color:#29C5F6; margin:0 0 6px;"></p>
    <p style="font-size:12px; margin-bottom:15px;">+18% GST</p>
    <div id="resumetext" style="font-size:13px; font-weight:700; color:#29C5F6; margin-bottom:10px;"></div>

    <div id="policyMessageContainer" style="background:#eaf6fd; border:1.5px solid #7ecff0; border-radius:8px; padding:10px 12px; margin-bottom:12px; text-align:left;">
      <p style="margin:0 0 4px; font-weight:800; color:#1a2a4a; font-size:12px;">Important Policy:</p>
      <p id="policyText" style="margin:0; font-size:12px; color:#333; line-height:1.5;"></p>
    </div>

    <p style="font-size:11px; color:#666; margin-bottom:14px;">
      Clicking <strong>Confirm Purchase</strong> will activate your plan credits for your account.
    </p>

    <div style="display:flex; gap:10px; justify-content:center;">
      <button onclick="showSummaryModal()" style="background:#29C5F6; color:#fff; font-weight:800; font-size:13px; padding:9px 22px; border-radius:8px; border:none; cursor:pointer;">Confirm Purchase</button>
      <button onclick="closeBuyModal()" style="background:#f0f0f0; color:#444; font-weight:700; font-size:13px; padding:9px 22px; border-radius:8px; border:none; cursor:pointer;">Cancel</button>
    </div>
  </div>
</div>

<!-- Modal 2: Payment Summary -->
<div id="summaryModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:#fff; border-radius:14px; max-width:400px; width:90%; padding:24px 22px; position:relative; box-shadow: 0 8px 32px rgba(0,0,0,0.18);">
    <button onclick="closeSummaryModal()" style="position:absolute; top:10px; right:14px; background:none; border:none; font-size:18px; cursor:pointer; color:#888;">&#x2715;</button>

    <p id="modalPlanLabel" style="font-size:11px; font-weight:700; color:#888; letter-spacing:1px; text-transform:uppercase; margin:0 0 4px; text-align:center;"></p>
    <p id="modalTotalTop" style="font-size:26px; font-weight:900; color:#29C5F6; margin:0 0 16px; text-align:center;"></p>

    <div style="background:#f5f7fa; border-radius:10px; padding:14px 16px; margin-bottom:14px;">
      <p style="font-size:13px; font-weight:700; color:#1a2a4a; margin:0 0 10px;">Payment Summary</p>
      <div style="display:flex; justify-content:space-between; font-size:13px; color:#555; margin-bottom:6px;">
        <span id="creditLabel">Credits</span><span id="subtotalAmt"></span>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:13px; color:#555; margin-bottom:10px;">
        <span>GST (18%)</span><span id="gstAmt"></span>
      </div>
      <div style="border-top:1px solid #ddd; padding-top:8px; display:flex; justify-content:space-between; font-size:14px; font-weight:700; color:#1a2a4a;">
        <span>Total amount</span><span id="totalAmt"></span>
      </div>
    </div>

<?php
$gstNumber = '';
$companyName = '';
if (isset($_SESSION['id_company'])) {
$gstSql = "SELECT gst, companyname FROM company WHERE id_company = '" . $_SESSION['id_company'] . "'";
$gstResult = $conn->query($gstSql);
if ($gstResult && $gstResult->num_rows > 0) {
    $gstRow = $gstResult->fetch_assoc();
    $gstNumber = trim($gstRow['gst'] ?? '');
    $companyName = trim($gstRow['companyname'] ?? '');
}
}
$hasGst = !empty($gstNumber) && strtolower($gstNumber) !== 'gstunregistered';
?>

<div id="gstInvoiceBox" style="background:#f5f7fa; border-radius:10px; padding:12px 16px; margin-bottom:12px; <?php echo $hasGst ? '' : 'display:none;'; ?>">
  <p style="font-size:12px; font-weight:700; color:#888; margin:0 0 6px;">I need a GST Invoice</p>
  <p style="font-size:12px; font-weight:700; color:#1a2a4a; margin:0;"><?php echo htmlspecialchars($gstNumber); ?></p>
</div>

<label style="display:flex; align-items:center; gap:8px; font-size:12px; color:#666; margin-bottom:16px; cursor:pointer;">
  <input type="checkbox" id="noGstChk" onchange="toggleGstBox(this)" <?php echo $hasGst ? '' : 'checked'; ?>> 
  <?php echo $hasGst ? "No, I don't need GST Invoice" : "I'm GST Unregistered"; ?>
</label>

    <div id="buySuccess" style="display:none; background:#d4edda; color:#155724; border-radius:8px; padding:10px; margin-bottom:12px; font-weight:600; font-size:13px;">&#x2705; Credits activated! Redirecting to dashboard...</div>
    <div id="buyError" style="display:none; background:#f8d7da; color:#721c24; border-radius:8px; padding:10px; margin-bottom:12px; font-weight:600; font-size:13px;">Please <a href="login-company.php">Login</a> to proceed payment.</div>

    <div style="display:flex; gap:10px;">
      <button id="confirmBuyBtn" onclick="confirmPurchase()" style="flex:1; background:#29C5F6; color:#fff; font-weight:800; font-size:13px; padding:11px 0; border-radius:8px; border:none; cursor:pointer;">Pay now</button>
      <button onclick="closeSummaryModal()" style="flex:1; background:#f0f0f0; color:#444; font-weight:700; font-size:13px; padding:11px 0; border-radius:8px; border:none; cursor:pointer;">Cancel</button>
    </div>
  </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  var activePlan = "<?php echo $current_plan; ?>";
  var selectedPlan = '';

  var planData = {
    'Basic':             { credits: 200,  subtotal: 2999,  gst: 539.82,   total: 3538.82,  paise: 353882,  duration: '1 Month'   },
    'Smart Hiring':      { credits: 500,  subtotal: 5999,  gst: 1079.82,  total: 7078.82,  paise: 707882,  duration: '3 Months'  },
    'Premium Hiring':    { credits: 1000, subtotal: 10999, gst: 1979.82,  total: 12978.82, paise: 1297882, duration: '6 Months'  },
    'Enterprise Hiring': { credits: null, subtotal: 19999, gst: 3599.82,  total: 23598.82, paise: 2359882, duration: '12 Months' }
  };

  function fmt(n) {
    return '₹' + n.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
  }

  function disableActivePlanButton() {
    if (!activePlan) return;
    document.querySelectorAll('a[onclick]').forEach(function(btn) {
      var oc = btn.getAttribute('onclick');
      if (oc && oc.indexOf("'" + activePlan + "'") !== -1) {
        btn.style.background = '#aaa';
        btn.style.cursor = 'not-allowed';
        btn.style.pointerEvents = 'none';
        btn.textContent = 'ACTIVE PLAN';
      }
    });
  }
  disableActivePlanButton();

  function showBuyModal(plan, price) {
    selectedPlan = plan;
    document.getElementById('modalPlanName').textContent = plan + ' Plan';
    document.getElementById('modalPlanPrice').textContent = price;

    var resumeText = '';
    var policyMsg = '';
    if (plan === 'Basic') {
      resumeText = 'Access up to 200 resumes for 1 month';
      policyMsg = 'Employers can access or download a maximum of <strong>100 resumes per day</strong>.';
    } else if (plan === 'Smart Hiring') {
      resumeText = 'Access up to 500 resumes for 3 months';
      policyMsg = 'Employers can access or download a maximum of <strong>100 resumes per day</strong>.';
    } else if (plan === 'Premium Hiring') {
      resumeText = 'Access up to 1000 resumes for 6 months';
      policyMsg = 'Employers can access or download a maximum of <strong>100 resumes per day</strong>.';
    } else if (plan === 'Enterprise Hiring') {
      resumeText = 'Unlimited resume access for 12 months';
      policyMsg = 'Employers can access or download <strong>100 resumes per day</strong>.';
    }

    document.getElementById('resumetext').textContent = resumeText;
    document.getElementById('policyText').innerHTML = policyMsg;
    document.getElementById('buyModal').style.display = 'flex';
  }

  function closeBuyModal() {
    document.getElementById('buyModal').style.display = 'none';
  }

  function showSummaryModal() {
    var d = planData[selectedPlan];
    document.getElementById('buyModal').style.display = 'none';
    document.getElementById('modalPlanLabel').textContent = selectedPlan + ' Plan · ' + d.duration;
    document.getElementById('modalTotalTop').textContent = fmt(d.total);
    document.getElementById('creditLabel').textContent = d.credits ? 'Credits (' + d.credits + ')' : 'Unlimited Access';
    document.getElementById('subtotalAmt').textContent = fmt(d.subtotal);
    document.getElementById('gstAmt').textContent = fmt(d.gst);
    document.getElementById('totalAmt').textContent = fmt(d.total);
    var hasGst = <?php echo $hasGst ? 'true' : 'false'; ?>;
document.getElementById('noGstChk').checked = !hasGst;
document.getElementById('gstInvoiceBox').style.display = hasGst ? 'block' : 'none';
   
    document.getElementById('buySuccess').style.display = 'none';
    document.getElementById('buyError').style.display = 'none';
    document.getElementById('confirmBuyBtn').disabled = false;
    document.getElementById('confirmBuyBtn').textContent = 'Pay now';
    document.getElementById('summaryModal').style.display = 'flex';
  }

  function closeSummaryModal() {
    document.getElementById('summaryModal').style.display = 'none';
  }

  function toggleGstBox(chk) {
    document.getElementById('gstInvoiceBox').style.display = chk.checked ? 'none' : 'block';
  }

  function confirmPurchase() {
    document.getElementById('confirmBuyBtn').disabled = true;
    document.getElementById('confirmBuyBtn').textContent = 'Loading...please wait..';

    $.ajax({
      url: 'create_order.php',
      type: 'POST',
      data: { plan: selectedPlan },
      dataType: 'json',
      success: function(res) {
        if (!res.success) {
          document.getElementById('buyError').style.display = 'block';
          document.getElementById('buyError').innerHTML = res.message || 'Please <a href="login-company.php">Login</a> to proceed payment.';
          document.getElementById('confirmBuyBtn').disabled = false;
          document.getElementById('confirmBuyBtn').textContent = 'Pay now';
          return;
        }

        var d = planData[selectedPlan];
        var options = {
          key: 'rzp_test_Se8CaofokrbnEw',
          amount: d.paise,
          currency: 'INR',
          name: 'Udhyog.com - CVDex',
          description: selectedPlan + ' | Total (incl. GST): ' + fmt(d.total),
          order_id: res.order_id,
          theme: { color: '#29C5F6' },
          handler: function(response) {
            $.ajax({
              url: 'verify_payment.php',
              type: 'POST',
              data: {
                razorpay_order_id:   response.razorpay_order_id,
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_signature:  response.razorpay_signature,
                plan: selectedPlan
              },
              dataType: 'json',
              success: function(vres) {
                if (vres.success) {
                  document.getElementById('buySuccess').style.display = 'block';
                  setTimeout(function() {
                    window.location.href = 'company/index.php?plan_activated=' + encodeURIComponent(selectedPlan);
                  }, 2000);
                } else {
                  document.getElementById('buyError').style.display = 'block';
                  document.getElementById('buyError').textContent = 'Payment verification failed. Contact support.';
                }
              }
            });
          },
          modal: {
            ondismiss: function() {
              document.getElementById('confirmBuyBtn').disabled = false;
              document.getElementById('confirmBuyBtn').textContent = 'Pay now';
            }
          }
        };

        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function(response) {
          document.getElementById('buyError').style.display = 'block';
          document.getElementById('buyError').textContent = 'Payment failed: ' + response.error.description;
          document.getElementById('confirmBuyBtn').disabled = false;
          document.getElementById('confirmBuyBtn').textContent = 'Pay now';
        });
        rzp.open();
      },
      error: function() {
        document.getElementById('buyError').style.display = 'block';
        document.getElementById('confirmBuyBtn').disabled = false;
        document.getElementById('confirmBuyBtn').textContent = 'Pay now';
      }
    });
  }

  document.getElementById('summaryModal').addEventListener('click', function(e) {
    if (e.target === this) closeSummaryModal();
  });
  document.getElementById('buyModal').addEventListener('click', function(e) {
    if (e.target === this) closeBuyModal();
  });
</script>
</body>

</html>