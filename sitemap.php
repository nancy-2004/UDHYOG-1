<?php
session_start();
require_once("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Sitemap - Udhyog Job Portal</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="description" content="Udhyog.com sitemap - Find all pages including job search, employer services, jobseeker resources, blog, training and more.">

  <link rel="icon" type="image/png" sizes="32x32" href="img/favicon.png">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="css/modern-ui-enhancements.css">

  <style>
    body {
      background: #f8f9fa;
      font-family: 'Open Sans', sans-serif;
      color: #333;
    }

    #topbar { background: #f8f8f8; border-bottom: 1px solid #e0e0e0; }

    .sitemap-hero {
      background: linear-gradient(135deg, #00c0ef 0%, #007fa3 100%);
      padding: 40px 0 30px;
      margin-bottom: 0;
    }
    .sitemap-hero h1 {
      color: #fff;
      font-size: 32px;
      font-weight: 700;
      margin: 0;
      letter-spacing: 1px;
    }
    .sitemap-hero p {
      color: rgba(255,255,255,0.85);
      margin: 6px 0 0;
      font-size: 15px;
    }
    .sitemap-hero .breadcrumb-bar {
      margin-top: 10px;
      font-size: 13px;
      color: rgba(255,255,255,0.7);
    }
    .sitemap-hero .breadcrumb-bar a { color: #fff; }
    .sitemap-hero .breadcrumb-bar span { margin: 0 6px; }

    .sitemap-section {
      padding: 40px 0 50px;
    }

    .sitemap-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 30px 40px;
      margin-top: 10px;
    }
    .sitemap-category h3 {
      font-size: 16px;
      font-weight: 700;
      color: #131211;
      margin-bottom: 12px;
      padding-bottom: 6px;
      border-bottom: 2px solid #f0f0f0;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .sitemap-category ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .sitemap-category ul li {
      margin-bottom: 5px;
      line-height: 1.5;
    }

    .sitemap-category ul li a {
      color: #00a0c8;
      font-size: 13.5px;
      text-decoration: none !important;
      transition: color 0.2s, padding-left 0.2s;
      display: inline-block;
    }

    .sitemap-category ul li a:hover {
      color: #121110;
      padding-left: 4px;
    }

    /* Sub-category header inside a list */
    .sitemap-category ul li.sub-header {
      font-weight: 700;
      color: #333;
      font-size: 13.5px;
      margin-top: 12px;
      margin-bottom: 4px;
    }

    /* ---- Divider ---- */
    .sitemap-divider {
      border: none;
      border-top: 1px solid #e5e5e5;
      margin: 30px 0;
    }

    /* ---- Footer note ---- */
    .sitemap-footer-note {
      background: #fff;
      border: 1px solid #e5e5e5;
      border-radius: 6px;
      padding: 16px 20px;
      font-size: 13px;
      color: #666;
      margin-top: 20px;
    }
    .sitemap-footer-note a { color: #00a0c8; }
    
	nav.navbar.bootsnav li.dropdown ul.dropdown-menu>li>a {
		padding: 10px 6px !important;
	}

	nav.navbar.bootsnav li.dropdown ul.dropdown-menu>li>a:hover {
		background: FFA500;
	}
	.sub-header{
		font-size:14px
	}
	.sub-header {
  font-size: 11px;
  font-weight: 800;
  color: #555;
  text-transform: uppercase;
 
}

  
  </style>
</head>

<body id="body">

  <!-- Top Bar -->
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

  <!-- Header -->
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

  <!-- Hero -->


  <!-- Sitemap Content -->
  <section class="sitemap-section">
    <div class="container">

      <div class="sitemap-grid">

        <!-- INFORMATION -->
        <div class="sitemap-category">
          <h3>Information</h3>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="http://www.dawninfosystem.com/">About Us</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="termservice.php">Terms &amp; Conditions</a></li>
            <li><a href="privacypolicy.php">Privacy Policy</a></li>
            <li><a href="faq.php">FAQs</a></li>
            <li><a href="brand.php">Branding / Advertisement</a></li>
            <li><a href="sitemap.php">Sitemap</a></li>
          </ul>
        </div>

        <!-- JOB SEEKERS -->
        <div class="sitemap-category">
          <h3>Job Seekers</h3>
          <ul>
            <li><a href="register-candidates.php">Register Now</a></li>
            <li><a href="login-candidates.php">Login</a></li>
            <li><a href="forgetpassword.php">Forgot Password</a></li>
            <li><a href="jobs.php">Search Jobs</a></li>
            <li><a href="job_certificationcourse.php">Certification Courses</a></li>
            <li class="sub-header">Jobseeker Services</li>
            <li><a href="https://www.udhyog.com/Resume/index.php">Resume Writing</a></li>
            <li><a href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
            <li><a href="contactus.php">Industrial Awareness</a></li>
            <li><a href="contactus.php">Technical Skill Up</a></li>
            <li><a href="contactus.php">Interview Skill Up</a></li>
            <li><a href="contactus.php">Presentation Skill Up</a></li>
            <li><a href="contactus.php">Soft Skill Up</a></li>
          </ul>
        </div>

        <!-- EMPLOYERS -->
        <div class="sitemap-category">
          <h3>Employers</h3>
          <ul>
            <li><a href="register-company.php">Employer Register</a></li>
            <li><a href="login-company.php">Employer Login</a></li>
            <li><a href="company_forgetpassword.php">Forgot Password</a></li>
            <li><a href="login-company.php">Post a Job</a></li>
            <li class="sub-header">Employer Services</li>
            <li><a href="https://www.udhyog.com/Resume%20database/index.php">Resume Database</a></li>
            <li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
            <li><a href="contactus.php">Head Hunting</a></li>
            <li><a href="rec_hiresupport.php">Hiring Support</a></li>
            <li><a href="rec_staff.php">Staffing Solution</a></li>
            <li><a href="contactus.php">Background Verification</a></li>
          </ul>
        </div>

        <!-- TRAINING -->
        <div class="sitemap-category">
          <h3>Training</h3>
          <ul>
            <li><a href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
            <li><a href="http://trainer.udhyog.com/">Industrial Awareness</a></li>
            <li><a href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
            <li><a href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
            <li><a href="http://trainer.udhyog.com/">Soft Skill Up</a></li>
          </ul>
        </div>

        <!-- BLOG -->
        <div class="sitemap-category">
          <h3>Blog</h3>
          <ul>
            <li><a href="blog_interview.php">Interview Tips</a></li>
            <li><a href="blog_hrarticles.php">HR Articles</a></li>
            <li><a href="contactus.php">Govt. Notifications</a></li>
            <li><a href="contactus.php">Registration Form</a></li>
            <li><a href="contactus.php">Testimonials</a></li>
            <li><a href="contactus.php">Newsletter</a></li>
            <li><a href="contactus.php">Employee Engagement</a></li>
            <li><a href="contactus.php">Trainers Blog</a></li>
            <li><a href="contactus.php">Experts Opinion</a></li>
          </ul>
        </div>

        <!-- VALUE ADDED SERVICES -->
        <div class="sitemap-category">
          <h3>Value Added Services</h3>
          <ul>
            <li><a href="brand.php">Branding / Advertisement</a></li>
            <li><a href="contactus.php">Campus Interview</a></li>
            <li><a href="contactus.php">Internship</a></li>
            <li><a href="contactus.php">Educational Trust</a></li>
            <li><a href="contactus.php">CSR Activities</a></li>
          </ul>
        </div>

        <!-- JOBSEEKER DASHBOARD -->
        <div class="sitemap-category">
          <h3>Jobseeker Dashboard</h3>
          <ul>
            <li><a href="user/index.php">My Application</a></li>
            <li><a href="user/viewprofile.php">View Profile</a></li>
            <li><a href="user/jobs.php">Jobs</a></li>
            <li><a href="user/settings.php">Settings</a></li>
            <li><a href="user/resume_service.php">Udhyog Services</a></li>
            <li><a href="user/download_resume.php">Udhyog Resume</a></li>
            <li><a href="user/recom_jobs.php">Recommended Jobs</a></li>
          </ul>
        </div>

        <!-- EMPLOYER DASHBOARD -->
        <div class="sitemap-category">
          <h3>Employer Dashboard</h3>
          <ul>
            <li><a href="company/index.php">Dashboard</a></li>
            <li><a href="company/edit-company.php">Edit Profile</a></li>
            <li><a href="company/create-job-post.php">Create Job Post</a></li>
            <li><a href="company/resumesearch.php">Resume Search</a></li>
            <li><a href="company/setting.php">Settings</a></li>
            <li><a href="logout.php">Logout</a></li>
          </ul>
        </div>

      </div>

      <hr class="sitemap-divider">

      <div class="sitemap-footer-note">
        <i class="fa fa-info-circle" style="color:#00a0c8; margin-right:6px;"></i>
        Can't find what you're looking for? <a href="contactus.php">Contact us</a> or write to us at
        <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a> &nbsp;|&nbsp;
        <a href="index.php"><i class="fa fa-home"></i> Back to Home</a>
      </div>

    </div>
  </section>

 

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>
  <script src="js/main.js"></script>
  <script src="js/modern-ui-interactions.js"></script>
  <script>
    $(document).ready(function() {
      if ($(window).width() < 768) {
        $('.menu-has-children > a').on('click', function(e) {
          e.preventDefault();
          var parent = $(this).parent();
          parent.toggleClass('active');
          parent.children('ul').slideToggle(300);
          parent.siblings('.menu-has-children').removeClass('active').children('ul').slideUp(300);
        });
      }
    });
  </script>
</body>
</html>