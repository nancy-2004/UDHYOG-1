<?php

session_start();
require_once("db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<title>Job Seeker Registration - Post Resume Online - Udhyog.com</title>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta name="keywords" content="post resume online, submit CV, job seeker registration, create job profile, upload resume, job application, candidate registration, free job registration, career profile, job seeker account">
	<!-- Search Engine -->
	<meta name="description" content="Register as a job seeker on Udhyog.com. Post your resume online, create your professional profile, and get discovered by top employers. Free registration for job seekers across India.">
	<meta name="image" content="https://www.udhyog.com/img/favicon.jpg">
	<!-- Schema.org for Google -->
	<meta itemprop="name" content="Job Seeker Registration - Udhyog Job Portal">
	<meta itemprop="description" content="Register as a job seeker on Udhyog.com. Post your resume online, create your professional profile, and get discovered by top employers. Free registration for job seekers across India.">
	<meta itemprop="image" content="https://www.udhyog.com/img/favicon.jpg">
	<!-- Twitter -->
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="Job Seeker Registration - Post Resume Online | Udhyog">
	<meta name="twitter:description" content="Register free and create your professional profile. Get discovered by 1,000+ employers. Upload your resume and start your job search today!">
	<meta name="twitter:image" content="https://www.udhyog.com/img/favicon.jpg">
	<meta name="twitter:site" content="@udhyogjobsite">
	<!-- Open Graph general (Facebook, Pinterest & Google+) -->
	<meta property="og:title" content="Job Seeker Registration - Post Resume Online | Udhyog">
	<meta property="og:description" content="Register free and create your professional profile. Get discovered by 1,000+ employers. Upload your resume and start your job search today!">
	<meta property="og:image" content="https://www.udhyog.com/img/favicon.jpg">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<meta property="og:url" content="https://www.udhyog.com/register-candidates.php">
	<meta property="og:site_name" content="Udhyog Job Portal">
	<meta property="og:type" content="website">
	<meta property="og:locale" content="en_IN">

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

	<!-- Bootstrap Tagsinput Css -->
	<link href="lib/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet">
	<link href="js/chosen/chosen.css" rel="stylesheet">
	<!-- Main Stylesheet File -->
	<link href="css/style.css" rel="stylesheet">
	<link href="css/theme.css" rel="stylesheet">


	<link rel="stylesheet" href="css1/plugins.css">
	<link rel="stylesheet" href="css1/main.css">
	<!-- Modern UI Enhancements -->
	<link rel="stylesheet" href="css/modern-ui-enhancements.css">
	<link rel="stylesheet" href="css/login-register-modern.css">
	<!-- <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css"> -->
</head>
<style>
	.dropdown-header {
		font-size: 14px;
		color: black;
		font-weight: 800 !important;
		padding: 3px 0px;
	}

	.nav-menu ul {
		margin: 19px 0 0 0;
	}

	select {
		height: 45px !important;
	}

	.chosen-container-single .chosen-single {
		padding: 7px;
		height: 40px;
	}

	.chosen-container-single .chosen-single div {
		top: 12px;
	}

	.chosen-container-multi .chosen-choices li.search-field input[type="text"] {
		height: 45px !important;
		padding: 12px;
	}

	body {
		background: #ddd !important;
		font-family: "roboto", sans-serif !important;
	}

	input::-webkit-input-placeholder {
		color: #a59999 !important;
	}

	input:-moz-placeholder {
		color: #a59999 !important;
	}

	.test_vas {
		font-size: 12px;
		font-weight: 800;

	}

	.btn-info {
		color: black;
		background-color: #c6cfd2;
		border-color: #c6cfd2;
		width: 337px;
	}

	/* FORCE tags to wrap */
	.bootstrap-tagsinput {
		width: 100% !important;
		min-height: 38px !important;
		height: auto !important;
		white-space: normal !important;
		/* 🔥 THIS IS KEY */
		overflow: visible !important;
		/* 🔥 THIS IS KEY */
	}

	/* Ensure tags wrap correctly */
	.bootstrap-tagsinput .tag {
		display: inline-block !important;
		margin: 5px 5px 5px 0;
		background-color: deepskyblue;
		color: #fff;
		font-size: 70%;
		font-weight: bold;
	}

	/* Fix input width inside tagsinput */
	.bootstrap-tagsinput input {
		width: auto !important;
		max-width: 100% !important;
	}





	.company-logo1 {
		padding: 10px;
		box-shadow: 5px 5px 23px 0px #888;
		color: #000;
		font-size: 18px;
		border-radius: 14px;
	}

	.required {
		color: red;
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

	#dropdown {
		background: white;
		max-height: 200px;
		overflow-y: auto;
	}

	#dropdown div {
		padding: 8px;
		cursor: pointer;
	}

	#dropdown div:hover {
		background: #f1f1f1;
	}

	.skill-tag {
		background: #0d6efd;
		color: white;
		padding: 4px 10px;
		border-radius: 20px;
		font-size: 13px;
		display: flex;
		align-items: center;
	}

	.skill-tag span {
		margin-left: 6px;
		cursor: pointer;
	}

	#skills {
		display: flex;
		flex-wrap: wrap;
		gap: 8px;
		align-items: center;
		height: auto;
		padding: 5px;
		border: none;
	}

	.skill-tag {
		display: inline-flex;
		align-items: center;
		background: #0d6efd;
		color: #fff;
		padding: 5px 10px;
		border-radius: 20px;
		font-size: 14px;
		cursor: pointer;
		white-space: nowrap;
	}

	.skill-tag span {
		margin-left: 6px;
		font-weight: bold;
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
				<h1><a href="index.php"><img src="img/udhyog.png" alt="Udhyog Job Portal - India's Premier Job Search Platform" title="Udhyog - Find Jobs, Recruitment, Employment Opportunities"></a></h1>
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
															alt="Company logo" height="35" style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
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

	<section id="services">
		<div class="section-header1">
			<h1>Jobseeker Registration</h1>
		</div>
		<div class="container">
			<div class="row">
				<div class="col-md-8 box">
					<label class="required">All the Fields are Mandatory</label>
					<form method="post" id="registerCandidates" action="adduser.php" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label> Name<span class="required">*</span></label>
									<input class="form-control " type="text" id="fname" name="fname" placeholder="Enter your name" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Email<span class="required">*</span></label>
									<input class="form-control " type="text" id="email" name="email" placeholder="Enter your Email ID" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Password<span class="required">*</span></label>
									<input class="form-control " type="password" id="password3" name="password" placeholder="Enter your password" required>

								</div>

							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Confirm Password<span class="required">*</span></label>
									<input class="form-control " type="password" id="confirm3" name="cpassword" placeholder="Enter Confirm Password" required>
									<span id="confirm-message3" class="confirm-message"></span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Contact No<span class="required">*</span></label>
									<input class="form-control " type="text" id="contactno" name="contactno" minlength="10" maxlength="15" placeholder="Phone Number *" required>
								</div>
							</div>
							<!---<div class="col-md-6" style="display:none;">
						<div class="form-group">
							<input class="form-control " type="text" id="contactno" name="city"  minlength="10" maxlength="10" placeholder= "Phone Number *" required>
						</div>
					</div>
						<div class="col-md-6" style="display:none;">
						<div class="form-group">
							<input class="form-control " type="text" id="contactno" name="state"  minlength="10" maxlength="10" placeholder= "Phone Number *" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label for="name">Address</label>
						  <input class="form-control " type="text" id="address" name="address" placeholder="Enter address (optional)">
						</div>
					</div>
					<div class="col-md-6">		
						<div class="form-group">
						<label>Gender</label>
							<select class="form-control  " id="gender" name="gender">
								<option Value="">Select</option>
								<option Value="MALE">Male</option>
								<option Value="FEMALE">Female</option>
								<option Value="FEMALE">Third Gender</option>
							</select>
						</div>  
					</div>		  
					<div class="col-md-6">
						<div class="form-group">
						<label>Marital Status</label>
							<select class="form-control  " id="materialstatus" name="materialstatus">
								<option value="-">Select</option>
								<option value="Married">Married</option>
								<option value="unmarried">UnMarried</option>
							</select>
						</div> 
					</div>
					<div class="col-md-6">
						<div class="form-group">
							<input class="form-control " type="date" id="dob" min="1960-01-01" max="2005-01-31"  name="dob" placeholder="Date Of Birth">
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
								<input class="form-control " type="text" id="age" name="age" placeholder="Age " readonly>
						</div>
					</div>--->

							<div class="col-md-6">
								<div class="form-group">
									<label> Designation<span class="required">*</span></label>
									<input class="form-control " type="text" name="designation" placeholder="Designation">
								</div>
							</div>
							<!--<div class="col-md-6">
						<div class="form-group">                 
							<select class="form-control chosen-select" id="industry" name="industry">
								<option value="-">Select Industry</option>
									<?php
									$sql = "SELECT * FROM industry";
									$result = $conn->query($sql);

									if ($result->num_rows > 0) {
										while ($row = $result->fetch_assoc()) {
											echo "<option value='" . $row['industryname'] . "' data-id='" . $row['indusid'] . "'>" . $row['industryname'] . "</option>";
										}
									}
									?>
							</select>                
						</div>
					</div>
					<div class="col-md-6" id="specialization" style="display: none;">
						<div class="form-group" >																
							<input type="text" class="form-control" placeholder="Enter Industry" name="industryother">
						</div>
					</div>					
					<div class="col-md-6">
						<div class="form-group"> 
							<select class="form-control chosen-select" id="functional" name="fun_area" >
								<option value="-">Select Functional Area</option>
								<?php
								$sql = "SELECT * FROM fun_area";
								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									while ($row = $result->fetch_assoc()) {
										echo "<option value='" . $row['fun_area'] . "' data-id='" . $row['fun_id'] . "'>" . $row['fun_area'] . "</option>";
									}
								}
								?>
							</select>                
						</div> 
					</div>			
					
					<div class="col-md-6" id="funothers" style="display:none;">	
						<div class="form-group">                     									
							<input type="text" class="form-control" placeholder="Enter Functional Area" name="funother">
                        </div>
					</div>
					<div class="col-md-6" id="accDiv" style="display:none;">
						<div  class="form-group">
						    <label> Role</label>
							<select class="form-control" id="role" name="role" >
									<option value="" >Select Role</option>
							</select>
						</div>							
					</div>--->
							<div class="col-md-6">
								<div class="form-group">
									<label> High Qualification<span class="required">*</span></label>
									<select class="form-control chosen-select" name="quali" id="quali">
										<option value="-">Select Qualification</option>
										<?php
										echo $sql = "SELECT * FROM quali";
										$result = $conn->query($sql);

										if ($result->num_rows > 0) {
											while ($row = $result->fetch_assoc()) {
												echo "<option value='" . $row['qu_name'] . "' data-id='" . $row['qu_id'] . "'>" . $row['qu_name'] . "</option>";
											}
										}
										?>
									</select>

								</div>
							</div>

							<div class="col-md-6" id="accDiv2" style="display:none;">
								<div class="form-group">
									<label> Specialization <span class="required">*</span> </label>
									<select class="form-control" id="coursespec" name="specialization">
										<option value="">Specialization</option>
									</select>
								</div>
							</div>

							<!--<div class="col-md-6">
						<div class="form-group">
						    <label> Qualification<span class="required"></span></label>
							<input class="form-control " type="text"  name="quali" placeholder="High qualification*" >
						</div>
					</div>--->
							<div class="col-md-6">
								<div class="form-group">
									<label> Experience<span class="required">*</span></label>
									<select class="form-control chosen-select" id="exp" name="exp">
										<option value="-">Select Experience</option>
										<option value="Fresher">Fresher</option>
										<option value="1 yr">1 year</option>
										<option value="2 yrs">2 year</option>
										<option value="3 yrs">3 year</option>
										<option value="4 yrs">4 year</option>
										<option value="5 yrs">5 year</option>
										<option value="6 yrs">6 year</option>
										<option value="7 yrs">7 year</option>
										<option value="8 yrs">8 year</option>
										<option value="9 yrs">9 year</option>
										<option value="10 yrs">10 year</option>
										<option value="11 yrs">11 year</option>
										<option value="12 yrs">12 year</option>
										<option value="13 yrs">13 year</option>
										<option value="14 yrs">14 year</option>
										<option value="15 yrs">15 year</option>
										<option value="16 yrs">16 year</option>
										<option value="17 yrs">17 year</option>
										<option value="18 yrs">18 year</option>
										<option value="19 yrs">19 year</option>
										<option value="20 yrs">20 year</option>
										<option value="21 yrs">21 year</option>
										<option value="22 yrs">22 year</option>
										<option value="23 yrs">23 year</option>
										<option value="24 yrs">24 year</option>
										<option value="25 yrs">25 year</option>
										<option value="26 yrs">26 year</option>
										<option value="27 yrs">27 year</option>
										<option value="28 yrs">28 year</option>
										<option value="29 yrs">29 year</option>
										<option value="30 yrs">30 year</option>
										<option value="30+ yrs">30+</option>
									</select>

									<select name="exp_month" class="form-control mt-2">
										<option value="">Months</option>
										<option value="0">0 month</option>
										<option value="1">1 month</option>
										<option value="2">2 month</option>
										<option value="3">3 month</option>
										<option value="4">4 month</option>
										<option value="5">5 month</option>
										<option value="6">6 month</option>
										<option value="7">7 month</option>
										<option value="8">8 month</option>
										<option value="9">9 month</option>
										<option value="10">10 month</option>
										<option value="11">11 month</option>
										<option value="12">12 month</option>
									</select>
								</div>
							</div>

							<div class="col-md-6 ">
								<div class="form-group position-relative">
									<label>Skill</label>
									<input type="hidden" name="skills" id="skillsHidden">


									<div id="skills" class="form-control mb-1"
										style="min-height:45px;"></div>

									<input type="text"
										id="testInput"
										class="form-control"
										placeholder="Type Role (Ex: Software Developer)">

									<div id="dropdown"
										style="position:absolute; width:100%; background:#fff;
                           border:1px solid #ccc; display:none; z-index:999;">
									</div>
								</div>


							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Location <span class="required">*</span></label>
									<select class="form-control chosen-select" id="location" name="loc">
										<option value="-">Select Location</option>
										<optgroup label="National Location">
											<?php
											$sql = "SELECT * FROM national_loc";
											$result = $conn->query($sql);

											if ($result->num_rows > 0) {
												while ($row = $result->fetch_assoc()) {
													echo "<option value='" . $row['location'] . "' data-id='" . $row['nati_id'] . "'>" . $row['location'] . "</option>";
												}
											}
											?>
										</optgroup>
										<optgroup label="International Location">
											<?php
											$sql = "SELECT * FROM internat_loc";
											$result = $conn->query($sql);
											if ($result->num_rows > 0) {
												while ($row = $result->fetch_assoc()) {
													echo "<option value='" . $row['loc'] . "' data-id='" . $row['inter_id'] . "'>" . $row['loc'] . "</option>";
												}
											}
											?>
										</optgroup>
									</select>
								</div>
							</div>
							<div class="col-md-6" id="specialization2" style="display:none;">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Enter Location*" name="loc_other">
								</div>
							</div>
							<!--<div class="col-md-6">		  		
						<div class="form-group">
							<input class="form-control " type="text" id="aadharno" name="aadharno"  placeholder="Aadhar No(optional)">
						</div>
					</div>
					<div class="col-md-6">	   
					    <div class="form-group">
							<input class="form-control " type="text" id="pancardno" name="pancardno"  placeholder="Pan Card No(optional)">
						</div>
					</div>-->
							<div class="col-md-6">
								<div class="form-group">
									<label><b>Resume Upload-200KB max</b><span class="required">*</span></label>
									<input type="file" name="resume" class=" btn btn-info" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label><input type="checkbox"> I accept<a href="termservice.php"> terms & conditions</a></label>
								</div>
							</div>
							<div class="form-group">
								<button class="btn btn-flat btn-primary">Register Now</button>
							</div>

						</div>
						<?php
						//If User already registered with this email then show error message.
						if (isset($_SESSION['registerError'])) {
						?>
							<div class="form-group">
								<label style="color: red;">Email Already Exists! Choose A Different Email!</label>
							</div>
						<?php
							unset($_SESSION['registerError']);
						}
						?>

						<?php if (isset($_SESSION['uploadError'])) { ?>
							<div class="form-group">
								<label style="color: red;"><?php echo $_SESSION['uploadError']; ?></label>
							</div>
						<?php unset($_SESSION['uploadError']);
						} ?>

					</form>
				</div><!--Row--->

				<div class="col-md-4">
					<?php
					$sql = "SELECT * FROM job_post";
					$result = $conn->query($sql);
					if ($result->num_rows > 0) {
						$totalno = 25000 + $result->num_rows;
					} else {
						$totalno = 0;
					}
					?>
					<div class="box">
						<center><span class="company-logo1"><b><?php echo $totalno; ?> + Hot Jobs</b></span>
							<center><br>
								<span class="description">Get best matched Opportunities<br> in your Mail Box</span><br>
								<center><a href="register-candidates.php"><b style="color:#00c0ef;">Register Now!</b></a></center>
					</div>
					<div class="box">
						<?php

						$sql = "SELECT * FROM job_post ORDER BY id_jobpost DESC LIMIT 0,1";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {

						?>

								<center>
									<h5><?php $a = $row['jobtitle'];
											echo $foo = ucfirst($a); ?></h5>
									<span><i class="fa fa-briefcase"></i> Exp:<?php echo $row['exp_from']; ?> -<?php echo $row['exp_to']; ?> <span><i class="fa fa-map-marker"></i> <?php echo $row['joblocation']; ?></span></span><br><br>
									<span><i class="fa fa-check-circle-o"></i> <?php echo $row['skills']; ?></span><br><br>
									<span class="package"><i class="fa fa-money"></i> <?php echo $row['currency']; ?> <?php $price = $row['min_salary'];
																																																		echo number_format($price); ?> - <?php $price = $row['max_salary'];
																																																																			echo number_format($price); ?> <?php echo $row['exp_annum']; ?></span>
								</center>

						<?php

							}
						}
						?>
					</div>

					<div class="box">
						<center><span>Helpline</span>
							<center>
								<h4 class="title">9840684189</a></h4>
								<center><span>Office Timing</span>
									<center>
										<h4 class="title">(10 AM to 6 PM )</a></h4>
										<center><span>Queries</span>
											<center>
												<center><a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a></center>
					</div>
					<div class="box">
						<center><span>Your Career Guide</span>
							<center>
								<a href="blog_interview.php">udhyog blog</a>
					</div>
				</div>
			</div><!-- Row -->
		</div><!-- Container -->
	</section>
	<!--==========================
    Footer
  ============================-->
	<footer class="nb-footer wow fadeInUp">
		<?php include "footer.php"; ?>
	</footer>

	<a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

	<script src="lib/jquery/jquery.min.js"></script>
	<script src="lib/jquery/jquery-migrate.min.js"></script>
	<script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="lib/easing/easing.min.js"></script>
	<script src="lib/superfish/hoverIntent.js"></script>
	<script src="lib/superfish/superfish.min.js"></script>
	<script src="lib/wow/wow.min.js"></script>
	<script src="lib/owlcarousel/owl.carousel.min.js"></script>
	<script src="lib/magnific-popup/magnific-popup.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.5.1/chosen.jquery.min.js"></script>
	<!-- Bootstrap Tags Input Plugin Js -->
	<script src="lib/bootstrap-tagsinput/bootstrap-tagsinput.min.js"></script>

	<script src="lib/sticky/sticky.js"></script>
	<!-- Template Main Javascript File -->
	<script src="js/main.js"></script>
	<script>
		$(".chosen-select").chosen();
	</script>
	<!-- <script>
		$("#testInput").tagsinput({
			maxTags: 100
		});
	</script> -->
	<script type="text/javascript">
		$(document).ready(function() {
			$('#dob').on('change', function() {
				var today = new Date();
				var birthDate = new Date($(this).val());
				var age = today.getFullYear() - birthDate.getFullYear();
				var m = today.getMonth() - birthDate.getMonth();
				if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
					age--;
				}
				$('#age').val(age);
			});
			$('#registerCandidates [type="password"]').keyup(function() {
				//Store the field objects into variables ...
				var password = $('#password3');
				var confirm = $('#confirm3');
				var message = $('#confirm-message3');

				//Set the colors we will be using ...
				var good_color = "#66cc66";
				var bad_color = "#ff6666";
				if (password.val() == confirm.val()) {
					confirm.css('color', good_color);
					message.css('color', good_color).html("Passwords Match!");

				} else {
					confirm.css('color', bad_color);
					message.css('color', bad_color).html("Passwords Do Not Match!");
				}
			});

		});
	</script>
	<script>
		$("#functional").on("change", function() {
			var id = $(this).find(':selected').attr("data-id");
			$("#role").find('option:not(:first)').remove();
			if (id != '') {
				$.post("accounts.php", {
					id: id
				}).done(function(data) {
					$("#role").append(data);
				});
				$('#accDiv').show();
			} else {
				$('#accDiv').hide();
			}
		});
	</script>
	<script>
		$("#funothers").hide();
		$("#functional").change(function() {
			var univid = $(this).val();
			if (univid == "Other") {
				$("#role").hide();
				$("#funothers").show();
			} else {
				$("#funothers").hide();
				$("#role").show();
			}
		});
	</script>
	<script>
		$("#specialization2").hide();
		$("#location").change(function() {
			var univid = $(this).val();
			if (univid == "Other National Location") {
				$("#specialization2").show();
			} else {
				$("#specialization2").hide();
			}
		});
	</script>
	<script>
		$("#specialization").hide();
		$("#industry").change(function() {
			var univid = $(this).val();
			if (univid == "Others") {
				$("#specialization").show();

			} else {
				$("#specialization").hide();

			}
		});
	</script>
	<script>
		$("#quali").on("change", function() {
			var id = $(this).find(':selected').attr("data-id");
			$("#coursespec").find('option:not(:first)').remove();
			if (id != '') {
				$.post("specilization.php", {
					id: id
				}).done(function(data) {
					$("#coursespec").append(data);
				});
				$('#accDiv2').show();
			} else {
				$('#accDiv2').hide();
			}
		});
	</script>


	<script type="text/javascript">
		$(document).ready(function() {
			$('#dob').on('change', function() {
				var today = new Date();
				var birthDate = new Date($(this).val());
				var age = today.getFullYear() - birthDate.getFullYear();
				var m = today.getMonth() - birthDate.getMonth();
				if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
					age--;
				}
				$('#age').val(age);
			});
			$('#registerCandidates [type="password"]').keyup(function() {
				//Store the field objects into variables ...
				var password = $('#password3');
				var confirm = $('#confirm3');
				var message = $('#confirm-message3');

				//Set the colors we will be using ...
				var good_color = "#66cc66";
				var bad_color = "#ff6666";
				if (password.val() == confirm.val()) {
					confirm.css('color', good_color);
					message.css('color', good_color).html("Passwords Match!");

				} else {
					confirm.css('color', bad_color);
					message.css('color', bad_color).html("Passwords Do Not Match!");
				}
			});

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

					// Close other open menus
					parent.siblings('.menu-has-children').removeClass('active')
						.children('ul').slideUp(300);
				});
			}
		});
	</script>

	<script>
		// 	document.addEventListener("DOMContentLoaded", function() {

		// 		const roleSkills = {

		// 			// 🔹 SALES & BUSINESS
		// 			"sales executive": [
		// 				"Lead Generation",
		// 				"Cold Calling",
		// 				"Negotiation",
		// 				"CRM Software",
		// 				"Target Achievement",
		// 				"Client Handling",
		// 				"Product Demonstration",
		// 				"Market Research",
		// 				"Communication Skills",
		// 				"Closing Sales"
		// 			],

		// 			"business development executive": [
		// 				"Lead Generation",
		// 				"B2B Sales",
		// 				"Client Acquisition",
		// 				"Proposal Writing",
		// 				"Negotiation",
		// 				"Market Research",
		// 				"CRM Tools",
		// 				"Revenue Growth"
		// 			],

		// 			"area sales manager": [
		// 				"Territory Management",
		// 				"Sales Strategy",
		// 				"Team Handling",
		// 				"Revenue Planning",
		// 				"Distributor Management",
		// 				"Target Planning"
		// 			],

		// 			"relationship manager": [
		// 				"Client Relationship Management",
		// 				"Customer Retention",
		// 				"Upselling",
		// 				"Cross Selling",
		// 				"Communication",
		// 				"Account Handling"
		// 			],

		// 			"account manager": [
		// 				"Account Management",
		// 				"Client Communication",
		// 				"Contract Negotiation",
		// 				"Revenue Growth",
		// 				"CRM Software"
		// 			],

		// 			"telecaller": [
		// 				"Cold Calling",
		// 				"Lead Conversion",
		// 				"Communication Skills",
		// 				"CRM Entry",
		// 				"Follow-up Skills"
		// 			],

		// 			"marketing executive": [
		// 				"Digital Marketing",
		// 				"SEO",
		// 				"Social Media Marketing",
		// 				"Campaign Management",
		// 				"Market Analysis",
		// 				"Brand Promotion"
		// 			],

		// 			// 🔹 SOFTWARE / IT
		// 			"software developer": [
		// 				"Java",
		// 				"Python",
		// 				"C#",
		// 				"OOP Concepts",
		// 				"REST API",
		// 				"SQL",
		// 				"Git",
		// 				"Debugging"
		// 			],

		// 			"full stack developer": [
		// 				"HTML",
		// 				"CSS",
		// 				"JavaScript",
		// 				"React",
		// 				"Node.js",
		// 				"Express.js",
		// 				"MongoDB",
		// 				"API Integration"
		// 			],

		// 			"frontend developer": [
		// 				"HTML",
		// 				"CSS",
		// 				"JavaScript",
		// 				"React",
		// 				"Bootstrap",
		// 				"UI Development"
		// 			],

		// 			"backend developer": [
		// 				"Node.js",
		// 				"PHP",
		// 				"Python",
		// 				"SQL",
		// 				"API Development",
		// 				"Server Management"
		// 			],

		// 			"devops engineer": [
		// 				"CI/CD",
		// 				"Docker",
		// 				"Kubernetes",
		// 				"Jenkins",
		// 				"Linux",
		// 				"AWS",
		// 				"Terraform"
		// 			],

		// 			"qa engineer": [
		// 				"Manual Testing",
		// 				"Automation Testing",
		// 				"Selenium",
		// 				"Test Cases",
		// 				"Bug Tracking",
		// 				"API Testing"
		// 			],

		// 			// 🔹 DATA / AI
		// 			"data analyst": [
		// 				"SQL",
		// 				"Excel",
		// 				"Power BI",
		// 				"Tableau",
		// 				"Data Cleaning",
		// 				"Reporting"
		// 			],

		// 			"data engineer": [
		// 				"Python",
		// 				"ETL",
		// 				"SQL",
		// 				"Data Warehousing",
		// 				"Apache Spark",
		// 				"AWS"
		// 			],

		// 			"data scientist": [
		// 				"Python",
		// 				"Machine Learning",
		// 				"Statistics",
		// 				"Deep Learning",
		// 				"Data Visualization",
		// 				"Model Building"
		// 			],

		// 			"business analyst": [
		// 				"Requirement Gathering",
		// 				"Documentation",
		// 				"SQL",
		// 				"Stakeholder Communication",
		// 				"Process Analysis"
		// 			],

		// 			// 🔹 FINANCE
		// 			"accountant": [
		// 				"Tally",
		// 				"GST Filing",
		// 				"Bookkeeping",
		// 				"Financial Reporting",
		// 				"Taxation"
		// 			],

		// 			"finance executive": [
		// 				"Financial Analysis",
		// 				"Budgeting",
		// 				"GST",
		// 				"Invoice Processing",
		// 				"Accounts Payable"
		// 			],

		// 			// 🔹 HR
		// 			"hr executive": [
		// 				"Recruitment",
		// 				"Payroll Processing",
		// 				"Employee Relations",
		// 				"HR Policies",
		// 				"Documentation"
		// 			],

		// 			"hr recruiter": [
		// 				"Talent Acquisition",
		// 				"Interview Scheduling",
		// 				"Screening",
		// 				"Sourcing",
		// 				"LinkedIn Hiring"
		// 			],

		// 			// 🔹 ENGINEERING
		// 			"mechanical engineer": [
		// 				"AutoCAD",
		// 				"SolidWorks",
		// 				"Maintenance",
		// 				"Production Planning",
		// 				"Quality Control"
		// 			],

		// 			"electrical engineer": [
		// 				"Electrical Maintenance",
		// 				"PLC",
		// 				"Wiring",
		// 				"Control Panels",
		// 				"Troubleshooting"
		// 			],

		// 			"production engineer": [
		// 				"Production Planning",
		// 				"Lean Manufacturing",
		// 				"Quality Assurance",
		// 				"Process Improvement"
		// 			],

		// 			// 🔹 HEALTHCARE
		// 			"staff nurse": [
		// 				"Patient Care",
		// 				"IV Administration",
		// 				"Emergency Handling",
		// 				"Medical Records",
		// 				"Communication"
		// 			],

		// 			"lab technician": [
		// 				"Sample Collection",
		// 				"Lab Equipment Handling",
		// 				"Medical Testing",
		// 				"Documentation"
		// 			],

		// 			// 🔹 OPERATIONS
		// 			"operations manager": [
		// 				"Team Management",
		// 				"Process Optimization",
		// 				"Budgeting",
		// 				"Vendor Management"
		// 			],

		// 			"logistics coordinator": [
		// 				"Inventory Management",
		// 				"Dispatch Planning",
		// 				"Vendor Coordination",
		// 				"Supply Chain"
		// 			],

		// 			// 🔹 SUPPORT
		// 			"customer service representative": [
		// 				"Customer Handling",
		// 				"Communication",
		// 				"Problem Solving",
		// 				"CRM Software",
		// 				"Call Handling"
		// 			],

		// 			"graphic designer": [
		// 				"Photoshop",
		// 				"Illustrator",
		// 				"Canva",
		// 				"Brand Design",
		// 				"Creativity"
		// 			],

		// 			"driver": [
		// 				"Valid Driving License",
		// 				"Route Knowledge",
		// 				"Vehicle Maintenance",
		// 				"Time Management"
		// 			],

		// 			"electrician": [
		// 				"Wiring",
		// 				"Electrical Maintenance",
		// 				"Troubleshooting",
		// 				"Safety Standards"
		// 			]
		// 		};


		// 		const input = document.getElementById("testInput");
		// 		const dropdown = document.getElementById("dropdown");
		// 		const selectedDiv = document.getElementById("skills");

		// 		let selectedSkills = [];
		// 		let activeSkills = [];

		// 		input.addEventListener("input", function() {

		// 			const value = this.value.toLowerCase().trim();
		// 			dropdown.innerHTML = "";
		// 			dropdown.style.display = "none";

		// 			for (let role in roleSkills) {
		// 				if (role.includes(value)) {
		// 					activeSkills = roleSkills[role];
		// 					showDropdown(activeSkills);
		// 					return;
		// 				}
		// 			}

		// 			if (activeSkills.length > 0) {
		// 				const filtered = activeSkills.filter(skill =>
		// 					skill.toLowerCase().includes(value) &&
		// 					!selectedSkills.includes(skill)
		// 				);
		// 				showDropdown(filtered);
		// 			}

		// 		});

		// 		input.addEventListener("keydown", function(e) {
		// 			if (e.key === "Enter") {
		// 				e.preventDefault();
		// 				const customSkill = this.value.trim();

		// 				if (customSkill !== "" && !selectedSkills.includes(customSkill)) {
		// 					addSkill(customSkill);
		// 				}
		// 			}
		// 		});


		// 		function showDropdown(list) {

		// 			if (!list || list.length === 0) return;

		// 			list.forEach(skill => {
		// 				const div = document.createElement("div");
		// 				div.innerText = skill;
		// 				div.style.padding = "8px";
		// 				div.style.cursor = "pointer";

		// 				div.onclick = function() {
		// 					addSkill(skill);
		// 				};

		// 				dropdown.appendChild(div);
		// 			});

		// 			dropdown.style.display = "block";
		// 		}

		// 		function updateHiddenInput() {
		// 			document.getElementById("skillsHidden").value = selectedSkills.join(",");
		// 		}

		// 		function addSkill(skill) {

		// 			if (selectedSkills.includes(skill)) return;

		// 			selectedSkills.push(skill.trim());
		// 			updateHiddenInput();

		// 			const tag = document.createElement("div");
		// 			tag.className = "skill-tag";
		// 			tag.innerHTML = skill + "<span>✕</span>";

		// 			tag.onclick = function() {
		// 				selectedSkills = selectedSkills.filter(s => s !== skill);
		// 				tag.remove();
		// 			};

		// 			selectedDiv.appendChild(tag);

		// 			input.value = "";
		// 			dropdown.style.display = "none";
		// 		}
		// 	});
		// 
	</script>

	<script>
		$(document).on("focus", ".bootstrap-tagsinput input", function() {

			$(this).autocomplete({
				minLength: 0,
				source: function(request, response) {

					var designationValue = $("#designation").val();

					if (designationValue == "") {
						response([]);
						return;
					}

					$.ajax({
						url: "get_skills.php",
						type: "GET",
						dataType: "json",
						data: {
							designation: designationValue
						},
						success: function(data) {

							var filtered = $.grep(data, function(item) {
								return item.toLowerCase()
									.startsWith(request.term.toLowerCase());
							});

							response(filtered);
						}
					});
				}
			});

		});
	</script>


	<script>
		$("#registerCandidates").on("submit", function(e) {

			var fileInput = $("input[name='resume']");

			if (fileInput.val() !== "") {

				var file = fileInput[0].files[0];

				var allowedTypes = [
					'application/pdf',
					'application/msword',
					'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
				];

				if ($.inArray(file.type, allowedTypes) === -1) {
					e.preventDefault();
					showPopup("Only PDF and DOC files are allowed!");
					return false;
				}

				if (file.size > 200000) { // 200KB
					e.preventDefault();
					showPopup("Resume must be less than 200KB!");
					return false;
				}
			}

		});
	</script>
	<script>
		function showPopup(message) {

			var popupHTML = `
        <div id="customPopup" style="
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.6);
            display:flex;
            justify-content:center;
            align-items:center;
            z-index:9999;">
            
            <div style="
                background:#fff;
                padding:25px;
                border-radius:10px;
                width:90%;
                max-width:400px;
                text-align:center;">
                
                <h5 style="color:red; margin-bottom:15px;">${message}</h5>
                
                <button onclick="document.getElementById('customPopup').remove()"
                    style="
                        padding:8px 20px;
                        background:#007bff;
                        color:#fff;
                        border:none;
                        border-radius:5px;
                        cursor:pointer;">
                    OK
                </button>
            </div>
        </div>
    `;

			$("body").append(popupHTML);
		}
	</script>


</body>

</html>