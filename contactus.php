<?php
session_start();
require_once("db.php");
require('constant.php');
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
																																														} ?>  </a>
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
															alt="Company logo" height="35"  style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
												<?php }
										} ?>  </a>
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
	</style>

	<main id="main">

		<section id="contact" class="wow fadeInUp">
			<div class="container">
				<div class="section-header">
					<h2>Contact Us</h2>
				</div>
			</div>

			<div class="container" >
				<div class="row">
					<div class="col-md-9 box">
						<div id="message">

							<form id="frmContact" action="" method="POST" novalidate="novalidate">
								<div id="mail-status"></div>
								<br>
								<div class="form-group col-md-6">
									<input type="text" id="name" name="name" placeholder="Enter your name here" title="Please enter your name" class="form-control required" aria-required="true" required>
								</div>

								<div class="form-group col-md-6 ">
									<input type="text" id="email" name="email" placeholder="Enter your email address here" title="Please enter your email address" class="form-control required email" aria-required="true" required>
								</div>

								<div class="form-group col-md-6">
									<input type="text" id="phone" name="phone" placeholder="Enter your phone number here" title="Please enter your phone number" class="form-control required phone" aria-required="true" required>
								</div>

								<div class="form-group col-md-6">
									<input type="text" id="comment-cubject" name="subject" class="form-control" title="Please enter your subject" placeholder="Enter your subject here"></textarea>
								</div>
								<div class="form-group col-md-12">
									<textarea id="comment-content" name="content" class="form-control" title="Please enter your comment" placeholder="Enter your comments here"></textarea>
								</div>
								<div class="form-group col-md-12">
									<div class="g-recaptcha" data-sitekey="<?php echo SITE_KEY; ?>"></div>
								</div>
								<div class="text-center"><button type="Submit" class="btn- btn-primary" id="send-message">Send Message</button></div>

							</form>
							<div id="loader-icon" style="display:none;"><img src="img/preloader.gif" /></div>
						</div>
					</div>
					<div class="col-md-3">
						<div class="box">
							<center><span>Contact No:</span>
								<center>
									<h4 class="title">9840684189</a></h4>
									<center><span>Address</span>
										<center>
											<h6 class="title">Anna Nagar East,Chennai</a></h6>
											<center><span>Queries</span>
												<center>
													<center><a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a></center>
						</div>

					</div>
				</div>
			</div>
		</section>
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
 $(document).ready(function () {
    if ($(window).width() < 768) {
        $('.menu-has-children > a').on('click', function (e) {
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
</body>

</html>