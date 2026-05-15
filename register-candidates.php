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
	<meta name="description" content="Register as a job seeker on Udhyog.com. Post your resume online, create your professional profile, and get discovered by top employers. Free registration for job seekers across India.">
	<meta name="image" content="https://www.udhyog.com/img/favicon.jpg">
	<meta itemprop="name" content="Job Seeker Registration - Udhyog Job Portal">
	<meta itemprop="description" content="Register as a job seeker on Udhyog.com. Post your resume online, create your professional profile, and get discovered by top employers. Free registration for job seekers across India.">
	<meta itemprop="image" content="https://www.udhyog.com/img/favicon.jpg">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="Job Seeker Registration - Post Resume Online | Udhyog">
	<meta name="twitter:description" content="Register free and create your professional profile. Get discovered by 20,000+ employers. Upload your resume and start your job search today!">
	<meta name="twitter:image" content="https://www.udhyog.com/img/favicon.jpg">
	<meta name="twitter:site" content="@udhyogjobsite">
	<meta property="og:title" content="Job Seeker Registration - Post Resume Online | Udhyog">
	<meta property="og:description" content="Register free and create your professional profile. Get discovered by 20,000+ employers. Upload your resume and start your job search today!">
	<meta property="og:image" content="https://www.udhyog.com/img/favicon.jpg">
	<meta property="og:url" content="https://www.udhyog.com/register-candidates.php">
	<meta property="og:site_name" content="Udhyog Job Portal">
	<meta property="og:type" content="website">
	<meta property="og:locale" content="en_IN">

	<link href="img/favicon.png" rel="icon">
	<link href="img/apple-touch-icon.png" rel="apple-touch-icon">
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">
	<link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<link href="lib/animate/animate.min.css" rel="stylesheet">
	<link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
	<link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
	<link href="lib/magnific-popup/magnific-popup.css" rel="stylesheet">
	<link href="lib/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet">
	<link href="js/chosen/chosen.css" rel="stylesheet">
	<link href="css/style.css" rel="stylesheet">
	<link href="css/theme.css" rel="stylesheet">
	<link rel="stylesheet" href="css1/plugins.css">
	<link rel="stylesheet" href="css1/main.css">
	<link rel="stylesheet" href="css/modern-ui-enhancements.css">
	<link rel="stylesheet" href="css/login-register-modern.css">

	<!-- ── Select2 CSS ── -->
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
	    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>

<style>
	.dropdown-header {
		font-size: 14px;
		color: black;
		font-weight: 800 !important;
		padding: 3px 0px;
	}
	.nav-menu ul { margin: 19px 0 0 0; }
	select { height: 45px !important; }
	.chosen-container-single .chosen-single { padding: 7px; height: 40px; }
	.chosen-container-single .chosen-single div { top: 12px; }
	.chosen-container-multi .chosen-choices li.search-field input[type="text"] { height: 45px !important; padding: 12px; }
	body { background: #ddd !important; font-family: "roboto", sans-serif !important; }
	input::-webkit-input-placeholder { color: #a59999 !important; }
	input:-moz-placeholder { color: #a59999 !important; }
	.test_vas { font-size: 12px; font-weight: 800; }
	.btn-info { color: black; background-color: #c6cfd2; border-color: #c6cfd2; width: 337px; }
	.bootstrap-tagsinput { width: 100% !important; min-height: 38px !important; height: auto !important; white-space: normal !important; overflow: visible !important; }
	.bootstrap-tagsinput .tag { display: inline-block !important; margin: 5px 5px 5px 0; background-color: deepskyblue; color: #fff; font-size: 70%; font-weight: bold; }
	.bootstrap-tagsinput input { width: auto !important; max-width: 100% !important; }
	.company-logo1 { padding: 10px; box-shadow: 5px 5px 23px 0px #888; color: #000; font-size: 18px; border-radius: 14px; }
	.required { color: red; }
	.sf-arrows .sf-with-ul::after { display: none !important; }
	.menu-has-children:hover .arrow-toggle i { transform: rotate(180deg); transition: transform 0.2s ease; }
	.nav-menu a { padding: 10px !important; }
	.terms-label { display: flex; align-items: center; font-size: 12px; font-weight: 800;padding-left:15px; }
	.terms-checkbox { margin-right: 2px; transform: scale(1.3); }
	.job-card i { color: #1e88e5; }
	@media (min-width: 992px) {
		.nav-menu > li:nth-last-child(-n+3) > ul { left: auto !important; right: 0 !important; }
		.menu-has-children .menu-has-children > ul { left: auto; right: 100%; }
	}

	/* ── Select2 designation overrides ── */
	.select2-container--default .select2-selection--single {
		height: 45px !important;
		border: 1px solid #ced4da;
		border-radius: 4px;
		padding: 6px 10px;
		font-size: 14px;
	}
	.select2-container--default .select2-selection--single .select2-selection__rendered {
		line-height: 32px;
		color: #495057;
		padding-left: 2px;
	}
	.select2-container--default .select2-selection--single .select2-selection__arrow {
		height: 43px;
	}
	.select2-container--default .select2-selection--single .select2-selection__placeholder {
		color: #a59999;
	}
	.select2-dropdown {
		border: 1px solid #ced4da;
		border-radius: 4px;
		box-shadow: 0 4px 16px rgba(0,0,0,0.12);
		font-size: 14px;
	}
	.select2-container--default .select2-results__option--highlighted[aria-selected] {
		background-color: #29C8E8;
		color: #fff;
	}
	.select2-container--default .select2-search--dropdown .select2-search__field {
		border: 1px solid #ced4da;
		border-radius: 3px;
		padding: 6px 8px;
		font-size: 13px;
	}
	.select2-container { width: 100% !important; }

	#otpModalOverlay {
		display: none;
		position: fixed;
		inset: 0;
		background: rgba(10, 20, 40, 0.72);
		backdrop-filter: blur(6px);
		-webkit-backdrop-filter: blur(6px);
		z-index: 99999;
		align-items: center;
		justify-content: center;
		animation: overlayIn .25s ease;
	}
	#otpModalOverlay.active { display: flex; }

	@keyframes overlayIn {
		from { opacity: 0; }
		to   { opacity: 1; }
	}

	.otp-modal {
		background: #fff;
		border-radius: 20px;
		padding: 40px 36px 32px;
		width: 100%;
		max-width: 400px;
		margin: 16px;
		box-shadow: 0 24px 64px rgba(0,0,0,.22);
		position: relative;
		animation: modalPop .32s cubic-bezier(.34,1.56,.64,1) both;
		text-align: center;
	}

	@keyframes modalPop {
		from { transform: scale(.88) translateY(20px); opacity: 0; }
		to   { transform: scale(1)   translateY(0);    opacity: 1; }
	}

	.otp-close-btn {
		position: absolute;
		top: 14px; right: 18px;
		background: none; border: none;
		font-size: 20px; color: #aaa;
		cursor: pointer; line-height: 1;
		transition: color .15s;
	}
	.otp-close-btn:hover { color: #333; }

	.otp-icon-wrap {
		width: 62px; height: 62px;
		background: linear-gradient(135deg, #29C8E8 0%, #0a74da 100%);
		border-radius: 18px;
		display: flex; align-items: center; justify-content: center;
		margin: 0 auto 18px;
		box-shadow: 0 8px 24px rgba(10,116,218,.28);
	}
	.otp-icon-wrap i { font-size: 26px; color: #fff; }

	.otp-modal h3 {
		font-size: 20px;
		font-weight: 800;
		color: #1a1f2e;
		margin-bottom: 6px;
		font-family: 'Raleway', sans-serif;
		letter-spacing: -.2px;
	}

	.otp-modal p.otp-desc {
		font-size: 13px;
		color: #6b7280;
		margin-bottom: 28px;
		line-height: 1.55;
	}
	.otp-modal p.otp-desc strong { color: #1a1f2e; }

	.otp-inputs {
		display: flex;
		justify-content: center;
		gap: 12px;
		margin-bottom: 8px;
	}

	.otp-digit {
		width: 58px;
		height: 62px;
		border: 2px solid #dde2ea;
		border-radius: 12px;
		font-size: 26px;
		font-weight: 800;
		text-align: center;
		color: #1a1f2e;
		background: #f8fafc;
		outline: none;
		transition: border-color .18s, box-shadow .18s, transform .14s, background .18s;
		font-family: 'Montserrat', sans-serif;
		caret-color: transparent;
	}
	.otp-digit:focus {
		border-color: #0a74da;
		box-shadow: 0 0 0 4px rgba(10,116,218,.13);
		background: #fff;
		transform: translateY(-3px) scale(1.06);
	}
	.otp-digit.otp-filled  { border-color: #29C8E8; background: #f0fbff; }
	.otp-digit.otp-error   { border-color: #ef4444; background: #fff5f5; animation: otpShake .38s ease; }
	.otp-digit.otp-success { border-color: #22c55e; background: #f0fdf4; }

	@keyframes otpShake {
		0%,100% { transform: translateX(0); }
		20%      { transform: translateX(-5px); }
		40%      { transform: translateX(5px); }
		60%      { transform: translateX(-3px); }
		80%      { transform: translateX(3px); }
	}

	.otp-status {
		min-height: 18px;
		font-size: 12.5px;
		font-weight: 600;
		margin-bottom: 20px;
		transition: color .2s;
	}
	.otp-status.err { color: #ef4444; }
	.otp-status.ok  { color: #22c55e; }

	.otp-verify-btn {
		width: 100%;
		padding: 13px;
		background: linear-gradient(135deg, #0a74da 0%, #0558a8 100%);
		color: #fff;
		border: none;
		border-radius: 12px;
		font-size: 15px;
		font-weight: 700;
		cursor: pointer;
		letter-spacing: .2px;
		transition: opacity .2s, transform .14s, box-shadow .2s;
		box-shadow: 0 4px 16px rgba(10,116,218,.3);
		font-family: 'Raleway', sans-serif;
	}
	.otp-verify-btn:hover   { opacity: .9; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(10,116,218,.38); }
	.otp-verify-btn:active  { transform: translateY(0); }
	.otp-verify-btn:disabled{ opacity: .5; cursor: not-allowed; transform: none; }

	.otp-resend-row {
		margin-top: 16px;
		font-size: 12.5px;
		color: #6b7280;
	}
	.otp-resend-row button {
		background: none; border: none;
		color: #0a74da; font-weight: 700;
		cursor: pointer; padding: 0;
		font-size: 12.5px; font-family: inherit;
	}
	.otp-resend-row button:disabled { color: #aaa; cursor: default; }
	.otp-resend-row button:not(:disabled):hover { text-decoration: underline; }
	#otpTimer { font-weight: 700; color: #0a74da; }

	.otp-success-inner {
		display: none;
		flex-direction: column;
		align-items: center;
		padding: 8px 0 4px;
	}
	.otp-success-inner.show { display: flex; }

	.otp-check-circle {
		width: 72px; height: 72px;
		border-radius: 50%;
		background: linear-gradient(135deg, #29C8E8, #22c55e);
		display: flex; align-items: center; justify-content: center;
		margin-bottom: 16px;
		animation: popBounce .45s cubic-bezier(.22,.61,.36,1) both;
		box-shadow: 0 8px 24px rgba(34,197,94,.28);
	}
	@keyframes popBounce {
		from { transform: scale(0); opacity: 0; }
		to   { transform: scale(1); opacity: 1; }
	}
	.otp-check-circle i { font-size: 32px; color: #fff; }
	.otp-success-inner h4 { font-size: 18px; font-weight: 800; color: #1a1f2e; margin-bottom: 6px; font-family: 'Raleway', sans-serif; }
	.otp-success-inner p  { font-size: 13px; color: #6b7280; }

	@media (max-width: 480px) {
		.otp-modal { padding: 32px 20px 28px; }
		.otp-digit { width: 50px; height: 56px; font-size: 22px; border-radius: 10px; }
		.otp-inputs { gap: 8px; }
	}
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

	<header id="header">
		<div class="container">
			<div id="logo" class="pull-left">
				<h1><a href="index.php"><img src="img/udhyog.png" alt="Udhyog Job Portal - India's Premier Job Search Platform" title="Udhyog - Find Jobs, Recruitment, Employment Opportunities"></a></h1>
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
									<li><a href="contactus.php">Educational Trust</a></li>
									<li><a href="contactus.php">CSR Activities</a></li>
									<li><a href="contactus.php">Campus Interview</a></li>
								</ul>
							</li>
							<?php
							$sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
							$result = $conn->query($sql);
							if ($result->num_rows > 0) {
								while ($row = $result->fetch_assoc()) { ?>
									<li class="menu-has-children"><a href="#">Hi, <?php echo $row['firstname']; ?><?php } } ?></a>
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
							if (isset($_SESSION['id_company'])) { ?>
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
										<li><a href="contactus.php">Educational Trust</a></li>
										<li><a href="contactus.php">CSR Activities</a></li>
										<li><a href="contactus.php">Campus Interview</a></li>
									</ul>
								</li>
								<?php
								$sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
								$result = $conn->query($sql);
								if ($result->num_rows > 0) {
									while ($row = $result->fetch_assoc()) { ?>
										<li class="menu-has-children"><a href="#">
											<img src="../uploads/logo/<?php echo $row['logo']; ?>" class="rounded-circle z-depth-0"
												alt="Company logo" height="35" style="width:30px;height:30px;object-fit:cover;margin-right:8px;">
										<?php } } ?></a>
											<ul>
												<li><a href="company/index.php">Dashboard</a></li>
												<li><a href="company/edit-company.php">Edit Profile</a></li>
												<li><a href="company/create-job-post.php">Create job post</a></li>
												<li><a href="company/setting.php">Settings</a></li>
												<li><a href="../logout.php">Logout</a></li>
											</ul>
										</li>
						<?php } } } ?>
				</ul>
			</nav>
		</div>
	</header>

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

							<!-- Name -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Name<span class="required">*</span></label>
									<input class="form-control" type="text" id="fname" name="fname" placeholder="Enter your name" required>
								</div>
							</div>

							<!-- Email -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Email<span class="required">*</span></label>
									<input class="form-control" type="text" id="email" name="email" placeholder="Enter your Email ID" required>
								</div>
							</div>

							<!-- Password -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Password<span class="required">*</span></label>
									<input class="form-control" type="password" id="password3" name="password" placeholder="Enter your password" required>
								</div>
							</div>

							<!-- Confirm Password -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Confirm Password<span class="required">*</span></label>
									<input class="form-control" type="password" id="confirm3" name="cpassword" placeholder="Enter Confirm Password" required>
									<span id="confirm-message3" class="confirm-message"></span>
								</div>
							</div>

							<!-- Contact No -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Contact No<span class="required">*</span></label>
									<input class="form-control" type="text" id="contactno" name="contactno" minlength="10" maxlength="15" placeholder="Phone Number *" required>
								</div>
							</div>

							<!-- ══════════════════════════════════════════════
							     DESIGNATION — Select2 with free-text typing
							══════════════════════════════════════════════ -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Designation<span class="required">*</span></label>
									<select id="designation" name="designation" style="width:100%;">
										<!-- blank first option is REQUIRED for Select2 placeholder to work -->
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
									<span id="error_designation" class="text-danger" style="font-size:12px;"></span>
								</div>
							</div>
							<!-- ══════════════════════════════════════════════ -->

							<!-- Qualification -->
							<div class="col-md-6">
								<div class="form-group">
									<label>High Qualification<span class="required">*</span></label>
									<select class="form-control chosen-select" name="quali" id="quali">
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
							</div>

							<!-- Specialization (dynamic) -->
							<div class="col-md-6" id="accDiv2" style="display:none;">
								<div class="form-group">
									<label>Specialization<span class="required">*</span></label>
									<select class="form-control" id="coursespec" name="specialization">
										<option value="">Specialization</option>
									</select>
								</div>
							</div>

							<!-- Experience -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Experience<span class="required">*</span></label>
									<select class="form-control chosen-select" id="exp" name="exp">
										<option value="-">Select Experience</option>
										<option value="Fresher">Fresher</option>
										<?php for ($i = 1; $i <= 30; $i++) { echo "<option value='{$i} yr" . ($i > 1 ? 's' : '') . "'>{$i} year" . ($i > 1 ? 's' : '') . "</option>"; } ?>
										<option value="30+ yrs">30+</option>
									</select>
									<select name="exp_month" class="form-control mt-2">
										<option value="">Months</option>
										<?php for ($i = 0; $i <= 12; $i++) { echo "<option value='{$i}'>{$i} month" . ($i != 1 ? 's' : '') . "</option>"; } ?>
									</select>
								</div>
							</div>

							<!-- Skills -->
							<div class="col-md-6" style="margin-top:-42px;">
								<div class="form-group">
									<label>Skill<span class="required">*</span></label>
									<input type="text" id="testInput" class="form-control" data-role="tagsinput" name="skills" placeholder="Skill: HR, Accounts" required>
									<small style="color:red;">* Please add atleast 5 skills</small>
								</div>
							</div>

							<!-- Location -->
							<div class="col-md-6">
								<div class="form-group">
									<label>Location<span class="required">*</span></label>
									<select class="form-control chosen-select" id="location" name="loc">
										<option value="" disabled selected hidden>Select Location</option>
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

							<!-- Other location -->
							<div class="col-md-6" id="specialization2" style="display:none;">
								<div class="form-group">
									<input type="text" class="form-control" placeholder="Enter Location*" name="loc_other">
								</div>
							</div>

							<!-- Resume Upload -->
							<div class="col-md-6">
								<div class="form-group">
									<label><b>Resume Upload - 200KB max</b></label>
									<input type="file" name="resume" class="btn btn-info">
								</div>
							</div>

							<!-- Terms -->
							<div class="col-md-6">
								<div class="form-group terms-container">
									<label class="terms-label">
										<input type="checkbox" class="terms-checkbox" required>
										<span>I accept <a href="termservice.php">terms &amp; conditions</a></span>
									</label>
								</div>
							</div>
							<!-- Google reCAPTCHA - ADD THIS -->
<div class="col-md-12">
    <div class="form-group">
        <div class="g-recaptcha" data-sitekey=6LcWdposAAAAAEU0Yr5NF4fzpFyrQPEH-qem6Onl></div>
        <div id="captchaError" style="color: red; font-size: 12px; margin-top: 5px; display: none;">
            Please verify that you are not a robot
        </div>
		  <input type="hidden" id="recaptchaResponse" name="recaptcha_response" value="">
    </div>
</div>
							

							<!-- Submit -->
							<div class="offset-md-4 col-md-4 offset-md-4">
								<div class="form-group">
									<button type="submit" class="btn btn-flat btn-primary">Register Now</button>
								</div>
							</div>
						</div>

						<?php if (isset($_SESSION['registerError'])) { ?>
							<div class="form-group">
								<label style="color:red;">Email Already Exists! Choose A Different Email!</label>
							</div>
						<?php unset($_SESSION['registerError']); } ?>

						<?php if (isset($_SESSION['uploadError'])) { ?>
							<div class="form-group">
								<label style="color:red;"><?php echo $_SESSION['uploadError']; ?></label>
							</div>
						<?php unset($_SESSION['uploadError']); } ?>
					</form>
				</div>

				<!-- ── Right sidebar ── -->
				<div class="col-md-4">
					<?php
					$sql = "SELECT * FROM job_post";
					$result = $conn->query($sql);
					$totalno = ($result->num_rows > 0) ? 25000 + $result->num_rows : 0;
					?>
					<div class="box">
						<center><span class="company-logo1"><b><?php echo $totalno; ?> + Hot Jobs</b></span>
							<center><br>
								<span class="description">Get best matched Opportunities<br>in your Mail Box</span><br>
								<center><a href="register-candidates.php"><b style="color:#00c0ef;">Register Now!</b></a></center>
					</div>
					<div class="box">
						<?php
						$sql = "SELECT * FROM job_post ORDER BY id_jobpost DESC LIMIT 0,1";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) { ?>
								<center>
									<h5 style="text-transform:capitalize;"><?php echo ucfirst($row['jobtitle']); ?></h5>
									<div style="display:inline-flex;flex-direction:column;align-items:flex-start;gap:8px;">
										<span style="display:flex;align-items:flex-start;">
											<i class="fa fa-briefcase" style="color:#29C8E8;flex-shrink:0;margin-top:2px;margin-right:6px;"></i>
											<span>Exp: <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?></span>
										</span>
										<span style="display:flex;align-items:flex-start;">
											<i class="fa fa-map-marker" style="color:#29C8E8;flex-shrink:0;margin-top:2px;margin-right:6px;"></i>
											<span><?php echo $row['joblocation']; ?></span>
										</span>
										<span style="display:flex;align-items:flex-start;">
											<i class="fa fa-check-circle-o" style="color:#29C8E8;flex-shrink:0;margin-top:2px;margin-right:6px;"></i>
											<span><?php echo $row['skills']; ?></span>
										</span>
										<span style="display:flex;align-items:baseline;">
											<?php if ($row['currency'] == 'INR' || $row['currency'] == '₹'): ?>
												<span style="color:#29C8E8;flex-shrink:0;font-size:13px;margin-right:6px;">₹</span>
												<span><?php echo number_format($row['min_salary']); ?> - <?php echo number_format($row['max_salary']); ?> <?php echo $row['exp_annum']; ?></span>
											<?php else: ?>
												<i class="fa fa-money" style="color:#29C8E8;flex-shrink:0;margin-top:2px;margin-right:6px;"></i>
												<span><?php echo $row['currency']; ?><?php echo number_format($row['min_salary']); ?> - <?php echo number_format($row['max_salary']); ?> <?php echo $row['exp_annum']; ?></span>
											<?php endif; ?>
										</span>
									</div>
								</center>
						<?php } } ?>
					</div>
					<div class="box">
						<center><span>Helpline</span>
							<center><h4 class="title">9840684189</h4>
								<center><span>Office Timing</span>
									<center><h4 class="title">(10 AM to 6 PM)</h4>
										<center><span>Queries</span>
											<center><a href="mailto:helpdesk@udhyog.com">helpdesk@udhyog.com</a></center>
					</div>
					<div class="box">
						<center><span>Your Career Guide</span>
							<center><a href="blog_interview.php">udhyog blog</a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<footer class="nb-footer wow fadeInUp">
		<?php include "footer.php"; ?>
	</footer>

	<a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

	<!-- OTP Modal -->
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
				<p>Redirecting to login&hellip;</p>
			</div>
		</div>
	</div>

	<!-- ── JS Libraries ── -->
	<script src="lib/jquery/jquery.min.js"></script>
	<script src="lib/jquery/jquery-migrate.min.js"></script>

	<!-- ── Select2 JS (must come after jQuery) ── -->
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
	<script src="lib/easing/easing.min.js"></script>
	<script src="lib/superfish/hoverIntent.js"></script>
	<script src="lib/superfish/superfish.min.js"></script>
	<script src="lib/wow/wow.min.js"></script>
	<script src="lib/owlcarousel/owl.carousel.min.js"></script>
	<script src="lib/magnific-popup/magnific-popup.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.5.1/chosen.jquery.min.js"></script>
	<script src="lib/bootstrap-tagsinput/bootstrap-tagsinput.min.js"></script>
	<script src="lib/sticky/sticky.js"></script>
	<script src="js/main.js"></script>
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

	<script>
		// Chosen for all .chosen-select fields (NOT designation — that uses Select2)
		$(".chosen-select").chosen();
		$("#testInput").tagsinput({ maxTags: 100 });
	</script>
	

	<!-- ═══════════════════════════════════════════════════════
	     SELECT2 — Designation field with free-text + filter
	═══════════════════════════════════════════════════════ -->
	<script>
	$(document).ready(function () {

		$('#designation').select2({
			tags: true,                          // allows free-text entry
			placeholder: "Type or select a designation",
			allowClear: true,
			width: '100%',
			language: {
				noResults: function () {
					return "No match — your typed value will be used";
				}
			},
			createTag: function (params) {
				var term = $.trim(params.term);
				if (term === '') return null;

				// Check if term already exists (case-insensitive)
				var found = false;
				$('#designation option').each(function () {
					if ($(this).val().toLowerCase() === term.toLowerCase()) {
						found = true;
						return false;
					}
				});

				if (!found) {
					return {
						id: term,
						text: term,
						newOption: true
					};
				}
				return null;
			},
			templateResult: function (data) {
				if (data.loading) return data.text;
				if (data.newOption) {
					return $('<span>').text(data.text)
						.append(' <span style="font-size:10px;background:#29C8E8;color:#fff;padding:1px 7px;border-radius:3px;font-weight:700;margin-left:4px;">New</span>');
				}
				return data.text;
			}
		});

		// Inline validation feedback
		$('#designation').on('change', function () {
			if (!$(this).val()) {
				$('#error_designation').text('* Please select or enter a designation');
			} else {
				$('#error_designation').text('');
			}
		});

	});
	</script>

	<!-- ═══════════════════════════════════════════════════════
	     PASSWORD MATCH CHECK
	═══════════════════════════════════════════════════════ -->
	<script>
	$(document).ready(function () {

		function validate() {
			var pw  = $('#password3').val();
			var cf  = $('#confirm3').val();
			var msg = $('#confirm-message3');

			if (cf.length === 0) { msg.html(""); return; }

			if (pw === cf) {
				$('#confirm3').css('color','#66cc66');
				msg.css('color','#66cc66').html("Passwords Match!");
			} else {
				$('#confirm3').css('color','#0e1010');
				msg.css('color','#ff6666').html("Passwords Do Not Match!");
			}
		}

		$('#confirm3').keyup(function () {
			var pw = $('#password3').val();
			var cf = $('#confirm3').val();
			if (cf.length < pw.length) { $('#confirm-message3').html(""); return; }
			validate();
		});

		$('#confirm3').blur(function () { validate(); });

	});
	</script>

	<!-- ═══════════════════════════════════════════════════════
	     DYNAMIC DROPDOWNS + SKILL AUTOCOMPLETE + MOBILE NAV
	═══════════════════════════════════════════════════════ -->
	<script>
		// Toggle "other" location box
		$("#location").change(function () {
			$("#specialization2").toggle($(this).val() == "Other National Location");
		});

		// Qualification → specialization dynamic load
		$("#quali").on("change", function () {
			var id = $(this).find(':selected').attr("data-id");
			$("#coursespec").find('option:not(:first)').remove();
			if (id) {
				$.post("specilization.php", { id: id }).done(function (data) {
					$("#coursespec").append(data);
				});
				$('#accDiv2').show();
			} else {
				$('#accDiv2').hide();
			}
		});

		// Skill autocomplete based on selected designation
	$(document).on("focus", ".bootstrap-tagsinput input", function () {
    var $input = $(this);

    // Initialize autocomplete only once
    if (!$input.data('ui-autocomplete')) {
        $input.autocomplete({
            minLength: 0,
            source: function (request, response) {
                var des = $("#designation").val();
                if (!des) { response([]); return; }
                $.ajax({
                    url: "get_skills.php",
                    type: "GET",
                    dataType: "json",
                    data: { designation: des },
                    success: function (data) {
                        response($.grep(data, function (item) {
                            return item.toLowerCase().startsWith(request.term.toLowerCase());
                        }));
                    }
                });
            }
        });
    }

    // Show dropdown immediately on click/focus
    $input.autocomplete("search", "");
});

		// Mobile nav toggle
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

		// Custom file validation popup
		function showPopup(message) {
			$("body").append(`<div id="customPopup" style="position:fixed;inset:0;background:rgba(0,0,0,.6);display:flex;justify-content:center;align-items:center;z-index:9999;">
				<div style="background:#fff;padding:25px;border-radius:10px;width:90%;max-width:400px;text-align:center;">
					<h5 style="color:red;margin-bottom:15px;">${message}</h5>
					<button onclick="document.getElementById('customPopup').remove()" style="padding:8px 20px;background:#007bff;color:#fff;border:none;border-radius:5px;cursor:pointer;">OK</button>
				</div></div>`);
		}
	</script>

    <!-- ═══════════════════════════════════════════════════════
     FORM INTERCEPT + OTP MODAL LOGIC
═══════════════════════════════════════════════════════ -->
<script>
(function () {
	const digits       = [document.getElementById('d1'), document.getElementById('d2'), document.getElementById('d3'), document.getElementById('d4')];
	const overlay      = document.getElementById('otpModalOverlay');
	const statusEl     = document.getElementById('otpStatus');
	const verifyBtn    = document.getElementById('otpVerifyBtn');
	const resendBtn    = document.getElementById('otpResendBtn');
	const timerEl      = document.getElementById('otpTimer');
	const phoneDisplay = document.getElementById('otpPhoneDisplay');
	const mainContent  = document.getElementById('otpMainContent');
	const successInner = document.getElementById('otpSuccessInner');
	let   timerInterval;

	function setStatus(msg, type) { statusEl.textContent = msg; statusEl.className = 'otp-status ' + type; }
	function clearStatus()        { statusEl.textContent = ''; statusEl.className = 'otp-status'; }
	function getPhone()           { return document.getElementById('contactno').value.trim().replace(/\D/g, ''); }

	// ── Send OTP via MSG91 ────────────────────────────────────
	function sendOtp(mobile) {
		const data = new FormData();
		data.append('mobile', mobile);
		fetch('send_otp.php', { method: 'POST', body: data })
			.then(r => r.json())
			.then(res => {
				if (res.type === 'success') {
					setStatus('OTP sent to your mobile number.', 'ok');
					setTimeout(clearStatus, 3000);
				} else {
					setStatus(res.message || 'Failed to send OTP.', 'err');
				}
			})
			.catch(() => setStatus('Network error. Please try again.', 'err'));
	}

	// ── Resend OTP via MSG91 ──────────────────────────────────
	function resendOtp(mobile) {
		const data = new FormData();
		data.append('mobile', mobile);
		fetch('resend_otp.php', { method: 'POST', body: data })
			.then(r => r.json())
			.then(res => {
				if (res.type === 'success') {
					setStatus('OTP resent successfully.', 'ok');
					setTimeout(clearStatus, 3000);
				} else {
					setStatus(res.message || 'Failed to resend OTP.', 'err');
				}
			})
			.catch(() => setStatus('Network error. Please try again.', 'err'));
	}

	// ── Open Modal ────────────────────────────────────────────
	function openOtpModal() {
		const phone  = getPhone();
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
		sendOtp(phone);   // ← THIS is what triggers the real SMS
	}

	function closeOtpModal() {
		overlay.classList.remove('active');
		document.body.style.overflow = '';
		clearInterval(timerInterval);
	}

	// ── Form Submit Intercept ─────────────────────────────────
	document.getElementById('registerCandidates').addEventListener('submit', function (e) {
		e.preventDefault();

		// 1. Designation check
		const desig = document.getElementById('designation').value;
		if (!desig) {
			document.getElementById('error_designation').textContent = '* Please select or enter a designation';
			document.getElementById('designation').scrollIntoView({ behavior: 'smooth', block: 'center' });
			return;
		}

		// 2. reCAPTCHA check
		const captcha = grecaptcha.getResponse();
		if (captcha.length === 0) {
			document.getElementById('captchaError').style.display = 'block';
			document.querySelector('.g-recaptcha').scrollIntoView({ behavior: 'smooth', block: 'center' });
			return;
		} else {
			document.getElementById('captchaError').style.display = 'none';
			document.getElementById('recaptchaResponse').value = captcha;
		}

		// 3. Skill count check
		const skillVal = document.getElementById('testInput').value;
		const skills   = skillVal.split(',').map(s => s.trim()).filter(Boolean);
		if (skills.length < 5) {
			alert('Please enter at least 5 skills.');
			document.getElementById('testInput').focus();
			return;
		}

		// 4. File validation
		const fileInput = document.querySelector("input[name='resume']");
		if (fileInput && fileInput.value !== '') {
			const file    = fileInput.files[0];
			const allowed = ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
			if (!allowed.includes(file.type)) { showPopup("Only PDF and DOC files are allowed!"); return; }
			if (file.size > 200000)            { showPopup("Resume must be less than 200KB!");   return; }
		}
		
	alert('Please check your inbox AND spam/junk folder for the account activation email from Udhyog.com');

		// 5. All good → open OTP modal + send SMS
		openOtpModal();
	});

	// ── Close handlers ────────────────────────────────────────
	overlay.addEventListener('click', function (e) { if (e.target === overlay) closeOtpModal(); });
	document.getElementById('otpCloseBtn').addEventListener('click', closeOtpModal);

	// ── Digit box logic ───────────────────────────────────────
	digits.forEach(function (box, idx) {
		box.addEventListener('input', function () {
			box.value = box.value.replace(/\D/g, '');
			if (box.value) {
				box.classList.add('otp-filled'); box.classList.remove('otp-error');
				if (idx < digits.length - 1) digits[idx + 1].focus();
			} else { box.classList.remove('otp-filled'); }
			clearStatus();
		});
		box.addEventListener('keydown', function (e) {
			if (e.key === 'Backspace' && !box.value && idx > 0) {
				digits[idx - 1].focus(); digits[idx - 1].value = ''; digits[idx - 1].classList.remove('otp-filled');
			}
			if (e.key === 'Enter') doVerify();
		});
		box.addEventListener('paste', function (e) {
			e.preventDefault();
			const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
			[...pasted].forEach((ch, i) => { if (i < digits.length) { digits[i].value = ch; digits[i].classList.add('otp-filled'); } });
			digits[Math.min(pasted.length, digits.length - 1)].focus();
		});
	});

	// ── Verify ────────────────────────────────────────────────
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
		data.append('otp',    entered);
		data.append('mobile', getPhone());

		fetch('verify_otp.php', { method: 'POST', body: data })
			.then(r => r.json())
			.then(res => {
				if (res.type === 'success') {
					digits.forEach(d => { d.classList.remove('otp-error','otp-filled'); d.classList.add('otp-success'); });
					setStatus('OTP verified! Submitting…', 'ok');
					clearInterval(timerInterval);
					setTimeout(() => { mainContent.style.display = 'none'; successInner.classList.add('show'); }, 350);
					// ✅ Submit actual form after OTP verified
					setTimeout(() => { document.getElementById('registerCandidates').submit(); }, 2000);
				} else {
					digits.forEach(d => { d.classList.add('otp-error'); d.classList.remove('otp-filled'); });
					setStatus(res.message || 'Incorrect OTP. Please try again.', 'err');
					verifyBtn.disabled = false;
					setTimeout(() => { digits.forEach(d => { d.value=''; d.classList.remove('otp-error'); }); digits[0].focus(); }, 500);
				}
			})
			.catch(() => { setStatus('Network error. Please try again.', 'err'); verifyBtn.disabled = false; });
	}

	// ── Timer ─────────────────────────────────────────────────
	function startTimer() {
		clearInterval(timerInterval);
		let secs = 30;
		timerEl.textContent = secs + 's';
		resendBtn.disabled = true;
		timerInterval = setInterval(function () {
			secs--;
			timerEl.textContent = secs + 's';
			if (secs <= 0) { clearInterval(timerInterval); timerEl.textContent = ''; resendBtn.disabled = false; }
		}, 1000);
	}

	resendBtn.addEventListener('click', function () {
		digits.forEach(d => { d.value=''; d.className='otp-digit'; });
		digits[0].focus();
		clearStatus();
		startTimer();
		resendOtp(getPhone());
	});

})();
</script>


	<script src="js/modern-ui-interactions.js"></script>

</body>
</html>