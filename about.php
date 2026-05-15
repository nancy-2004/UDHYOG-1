<?php
session_start();
require_once("db.php");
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
	<link rel="icon" type="image/png" sizes="32x32" href="img/favicon.png">
	<link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
	<!-- meta character set -->
	<meta charset="UTF-8">
	<!-- Site Title -->
	<title>udhyog</title>

	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
	<!--
			CSS
			============================================= -->
	<link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<!-- Libraries CSS Files -->
	<link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link href="lib/animate/animate.min.css" rel="stylesheet">
	<link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
	<link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
	<link href="lib/magnific-popup/magnific-popup.css" rel="stylesheet">
	<link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">

	<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
	<link href="../css/loading-screen.css" rel="stylesheet">
	<!-- Main Stylesheet File -->
	<link href="css/style.css" rel="stylesheet">
	<link href="css/theme.css" rel="stylesheet">
	<!-- All Plugin Css -->
	<link rel="stylesheet" href="css1/plugins.css">
	<link rel="stylesheet" href="css1/main.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css">
	<!-- Modern UI Enhancements -->
	<link rel="stylesheet" href="css/modern-ui-enhancements.css">
</head>
<style>
	h1 {

		margin: 12px;
	}

	.companies {
		margin-top: 0px !important;
	}

	.company-logo1 img {
		max-width: 200px;
		max-height: 200px;
	}

	.company-logo img {
		max-width: 200px;
		max-height: 200px;
	}

	.center-block {
		display: block;
	}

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

	}

	div.bmsTop ul li {
		display: inline;
		overflow: hidden;
	}

	div.bmsTop ul li a {
		padding: 10px;
	}

	.silver {
		color: #C0C0C0;
	}

	.bronze {
		color: #cd7f32;
	}

	.gold {
		color: #FFD700;
	}

	.platinum {
		color: #a0b2c6;
	}

	.diamond {
		color: #b9f2ff;
	}

	.pagination {
		display: none;
	}

	.sf-arrows .sf-with-ul {
		padding-right: 22px;
		text-decoration: none !important;
	}

	.sf-arrows .sf-with-ul {

		text-decoration: none !important;
	}

	.company-content {
		padding-left: 15px;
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

	.nav-menu ul {
		margin: 19px 0 0 0;
	}

	@media (min-width: 320px) and (max-width: 480px) {
		div.bmsTop {
			list-style-type: none;
			display: block;
			background: transparent;
			padding: 10px 15px 8px;
			margin-bottom: 10px;

		}

		div.bmsTop ul li {
			display: inline;
			overflow: hidden;

		}

		div.bmsTop ul li a {
			padding: 10px;

		}

		div.bmsTop ul li a img {
			padding: 3px;

		}

	}

	@media (min-width: 768px) and (max-width: 1024px) {
		div.bmsTop {
			list-style-type: none;
			display: block;
			background: transparent;
			padding: 10px 15px 8px;
			margin-bottom: 10px;

		}

		div.bmsTop ul li {
			display: inline;
			overflow: hidden;

		}

		div.bmsTop ul li a {
			padding: 10px;

		}

		div.bmsTop ul li a img {
			padding: 3px;
		}

	}

	.package-box {
		margin-top: 30px;
	}

	h2#ui-id-1 {
		color: #fff;
		background: #2196f3;
		padding: 15px;
		box-shadow: 0px 4px 10px 0px rgba(158, 157, 157, 0.98);
		-moz-box-shadow: 0px 4px 10px 0px rgba(158, 157, 157, 0.98);
		-webkit-box-shadow: 0px 4px 10px 0px rgba(158, 157, 157, 0.98);
	}

	#accordion i {
		float: right;
		margin-right: 15px;
	}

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

	.my-float {
		margin-top: 10px;
	}


	.glow-badge {
		font-size: 1rem;
		padding: 6px 12px;
		animation: glow 1.5s infinite alternate;
	}

	/* Soft glow animation */
	@keyframes glow {
		from {
			box-shadow: 0 0 5px rgba(40, 167, 69, 0.5);
		}

		to {
			box-shadow: 0 0 15px rgba(40, 167, 69, 0.9);
		}
	}


	.menu-has-children:hover .arrow-toggle i {
		transform: rotate(180deg);
		transition: transform 0.2s ease;
	}

	.nav-menu a {
		padding: 10px !important;
	}

	.jobs-section {
		padding: 40px;
	}

	@media (max-width: 767px) {
		.jobs-section {
			padding: 0;
		}
	}

	@media (max-width: 767px) {
		.job-meta {
			justify-content: flex-start !important;
		}

		.sf-arrows .sf-with-ul:after {
			display: none !important;
		}

		.sf-arrows .sf-with-ul:after {
			display: none !important;
		}

	}

	/* HERO SECTION */
	.about-hero {
		background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
			url('img/banner.jpg.jpeg') center/cover no-repeat;
		color: #fff;
		padding: 120px 20px;
		text-align: center;
	}

	.about-hero h1 {
		font-size: 42px;
		font-weight: 700;
	}

	.about-hero p {
		font-size: 18px;
		margin-top: 20px;
	}

	/* SECTION SPACING */
	.section-padding {
		padding: 80px 0;
	}

	/* CARD STYLE */
	.card-box {
		background: #fff;
		padding: 20px;
		height: 150px;
		border-radius: 10px;
		box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
		margin-bottom: 30px;
		transition: 0.3s;
		text-align: center;
	}

	.card-box:hover {
		transform: translateY(-5px);
	}

	.card-box img {
		width: 100%;
		border-radius: 8px;
		margin-bottom: 15px;
	}

	/* COUNTER SECTION */
	.counter-section {
		background: #00bcd4;
		color: #fff;
		padding: 70px 0;
		text-align: center;
	}

	.counter-section h2 {
		font-size: 40px;
		font-weight: bold;
	}

	.counter-section p {
		font-size: 16px;
	}

	/* ICON STYLE */
	.why-icon {
		font-size: 50px;
		margin-bottom: 20px;
	}

	.who-we-are p {
		font-size: 18px;
		/* Increase font size */
		line-height: 30px;
		/* Better readability */
		margin-bottom: 20px;
		/* Gap between paragraphs */
	}
</style>


<body>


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
					<a target="_blank" href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
					<a target="_blank" href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
					<a target="_blank" href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
					<a target="_blank" href="https://t.me/udhyogjobs" class="telegram"><i class="fa fa-telegram"></i></a>
					<a target="_blank" href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
					<a target="_blank" href="https://www.youtube.com/watch?v=P6MLtAeYqKA/" class="youtube"><i class="fa fa-youtube"></i></a>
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
															alt="Company logo" style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
												<?php }
										} ?> </a>
													<ul>
														<li><a href="company/index.php">Dashboard</a></li>
														<li><a href="company/edit-company.php">Edit Profile</a></li>
														<li><a href="company/create-job-post.php">Create job post</a></li>
														<li><a href="company/setting.php">Settings</a></li>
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
	<section class="about-hero">
		<div class="container">
			<h1 style="color: #fff;">India’s Fastest Growing Talent Network</h1>
			<p>Hire Elite Talent. Unlock Career Growth. Instantly.</p>
		</div>
	</section>


	<!-- WHO WE ARE -->
	<section class="section-padding">
		<div class="container">
			<div class="row">

				<div class="col-md-6">
					<img src="img/who_we_are.jpg.jpeg" class="img-responsive img-rounded" style="height: 400px;">
				</div>

				<div class="col-md-6 who-we-are" style="display: flex; flex-direction: column; justify-content: center; ">
					<h2><b>Who We Are</b></h2>
					<p>
						<a href="index.php">UDHYOG.COM</a> is a professionally managed job portal committed
						to transforming how employers and candidates connect.
					</p>
					<p>
						With deep industry insight and structured hiring support,
						we ensure the right talent meets the right opportunity.
					</p>
					<p>
						From factory floors to corporate offices — we power every
						stage of hiring.
					</p>
				</div>


			</div>
		</div>
	</section>


	<!-- INDUSTRIES -->
	<section class="section-padding" style="background:#f8f9fa;">
		<div class="container text-center">
			<h2><b>One Platform. Endless Opportunities.</b></h2>
			<br><br>
			<div class="row justify-content-center">

				<div class="col-md-4">
					<div class="card-box">
						<i class="fa fa-industry category-icon" style="font-size:30px; color:#00bcd4;"></i>
						<h4 class="mt-4">Manufacturing & Core Industries</h4>
					</div>
				</div>

				<div class="col-md-4">
					<div class="card-box">
						<i class="fa fa-laptop category-icon" style="font-size:30px; color:#00bcd4;"></i>
						<h4 class="mt-4">IT & Emerging Technologies</h4>
					</div>
				</div>

				<div class="col-md-4">
					<div class="card-box">
						<i class="fa fa-line-chart category-icon" style="font-size:30px; color:#00bcd4;"></i>
						<h4 class="mt-4">Sales & Business Development</h4>
					</div>
				</div>

				<div class="col-md-4">
					<div class="card-box">
						<i class="fa fa-building category-icon" style="font-size:30px; color:#00bcd4;"></i>
						<h4 class="mt-4">Engineering & Infrastructure</h4>
					</div>
				</div>

				<div class="col-md-4">
					<div class="card-box">
						<i class="fa fa-wrench category-icon" style="font-size:30px; color:#00bcd4;"></i>
						<h4 class="mt-4">Skilled Trades & Technical Roles</h4>
					</div>
				</div>

			</div>



		</div>
		</div>
	</section>


	<!-- WHY UDHYOG -->
	<section class="section-padding">
		<div class="container text-center">
			<h2><b>Why UDHYOG.COM?</b></h2>
			<br><br>

			<div class="row">

				<div class="col-md-4">
					<i class="material-icons why-icon" style="color:#00bcd4;">trending_up</i>
					<h4>Technology + Human Expertise</h4>
					<p>Ensuring measurable hiring outcomes.</p>
				</div>

				<div class="col-md-4">
					<i class="material-icons why-icon" style="color:#4caf50;">people</i>
					<h4>Dedicated Recruitment Support </h4>
					<p>We focus on measurable impact.</p>
				</div>

				<div class="col-md-4">
					<i class="material-icons why-icon" style="color:#ff9800;">work</i>
					<h4>Multi-Industry Talent Pool</h4>
					<p>Verified Employer Listings</p>
				</div>

			</div>
		</div>
	</section>


	<!-- COUNTER SECTION -->
	<section class="counter-section">
		<div class="container">
			<div class="row">

				<div class="col-md-4">
					<h2>5L+</h2>
					<p style="font-size: 24px;">Registered Professionals</p>
				</div>

				<div class="col-md-4">
					<h2>70%</h2>
					<p style="font-size: 24px;">Faster Shortlisting Process</p>
				</div>

				<div class="col-md-4">
					<h2>500+</h2>
					<p style="font-size: 24px;">Hiring Companies</p>
				</div>

			</div>
		</div>
	</section>
	<footer class="nb-footer wow fadeInUp">
		<?php include "footer.php"; ?>
	</footer>

	<a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
</body>

</html>