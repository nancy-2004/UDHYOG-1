<?php
session_start();

if (empty($_SESSION['id_company'])) {
	header("Location: ../index.php");
	exit();
}

require_once("../db.php");

if (!isset($_GET['id'])) {
	header("Location: index.php");
	exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id_user = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
	echo "Candidate Not Found";
	exit();
}

$user = $result->fetch_assoc();
?>

<?php
$company_id = $_SESSION['id_company'];
$stmt = $conn->prepare("SELECT resume_credits FROM company WHERE id_company = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();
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
	<!-- meta character set -->
	<meta charset="UTF-8">
	<!-- Site Title -->
	<title>udhyog</title>

	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
	<!--
			CSS
			============================================= -->
	<link rel="stylesheet" href="css/linearicons.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/magnific-popup.css">
	<link rel="stylesheet" href="css/nice-select.css">
	<link rel="stylesheet" href="css/animate.min.css">
	<link rel="stylesheet" href="css/owl.carousel.css">
	<link rel="stylesheet" href="css/main.css">
	<link rel="stylesheet" href="css/viewjob.css">
	<link href="fonts/font-awesome.min.css" rel="stylesheet">

	<!-- Modern UI Enhancements -->
	<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
	<link href="../css/loading-screen.css" rel="stylesheet">
	<link href="css/credits-widget.css" rel="stylesheet">
</head>
<style>
	.active-one {
		background-image: -moz-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
		background-image: -webkit-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
		background-image: -ms-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
	}

	.nav-link::after {
		display: none;
	}

	.sidebar .single-blog h3 {
		text-align: center !important;
	}

	.sidebar .single-slidebar h3 {
		margin-bottom: 20px;
		background: black;
		color: #fff;
		text-align: center;
		font-size: 18px;
		padding: 10px;
	}

	b {
		color: #09c;
	}

	h4 {
		font-size: 14px;
		font-weight: 400;
		color: #000;
	}

	.single-blog ul li {
		padding: 8px !important;
	}

	.profile-card {
		background: #fff;
		padding: 35px;
		border-radius: 12px;
		box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
		margin-top: 40px;
	}

	.profile-header {
		border-bottom: 1px solid #eee;
		margin-bottom: 25px;
		padding-bottom: 15px;
	}

	.profile-header h2 {
		font-weight: 700;
		margin-bottom: 5px;
	}

	.skill-badge {
		background: #00c0ef;
		color: #fff;
		padding: 6px 14px;
		border-radius: 20px;
		margin: 4px;
		display: inline-block;
		font-size: 12px;
	}

	.info-label {
		font-weight: 600;
		color: #444;
	}

	.action-btn {
		min-width: 140px;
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
</style>

<body>

	<header id="header" id="home">
		<?php

		$sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
		$result = $conn->query($sql);
		if ($result->num_rows > 0) {
			while ($row = $result->fetch_assoc()) {
		?>
				<div class="container">
					<div class="row align-items-center justify-content-between d-flex">
						<div id="logo">
							<h1><img src="../img/udhyog.png" alt="udhyog" title="udhyog" /></h1>
						</div>
						<nav id="nav-menu-container">
							<ul class="nav-menu">
								<li class="menu-active"><a href="create-job-post.php">POST A JOB</a></li>
								<li class="menu-has-children"><a href="#">CV Desk</a>
									<ul>
										<li><a href="resumesearch.php">Resume Search</a></li>

									</ul>
								</li>
								<li class="menu-has-children"><a href="#">SERVICES</a>
									<ul>
										<li><a href="https://www.udhyog.com/Resume%20database/index.php">Resume Database</a></li>
										<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
										<li><a href="../contactus.php">Head Hunting</a></li>
										<li><a href="../rec_hiresupport.php">Hiring Support</a></li>
										<li><a href="../rec_staff.php">Staffing Solution</a></li>
										<li><a href="../contactus.php">Back Ground Verification</a></li>
										<li class="divider"></li>
										<li class="dropdown-header">OTHERS</li>
										<li><a href="../contactus.php">Contact Us</a></li>
										<li><a href="../contactus.php">FAQ</a></li>
									</ul>
								</li>
								<li class="menu-has-children"><a href="">BLOG</a>
									<ul>
										<li><a href="../blog_interview.php">Interview Tips</a></li>
										<li><a href="../blog_hrarticles.php">HR Articles</a></li>
										<li><a href="../contactus.php">Govt. Notifications</a></li>
										<li><a href="../contactus.php">Registration Form</a></li>
										<li><a href="../contactus.php">Testimonials</a></li>
									</ul>
								</li>
								<li class="menu-has-children"><a href="">VAS</a>
									<ul>
										<li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
										<li><a href="../brand.php">Branding / Advertisement</a></li>
										<li><a href="../contactus.php">Campus Interview</a></li>
										<li><a href="../contactus.php">Internship</a></li>
										<li><a href="../contactus.php"> Education Trust</a></li>
										<li><a href="../contactus.php">CSR Activities</a></li>
									</ul>
								</li>

								<?php include("credits-widget.php"); ?>
								<li class="menu-has-children">
									<a class="nav-link p-0" href="#">
										<?php
										$companyLogo = "../uploads/logo/" . $row['logo'];

										if (!empty($row['logo']) && file_exists($companyLogo)) {
										?>
											<img src="<?php echo $companyLogo; ?>"
												class="rounded-circle"
												alt="Company Logo"
												height="35" style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
										<?php
										} else {
										?>
											<img src="./img/image.png"
												alt="udhyog"
												height="20" width="20">
										<?php
										}
										?>
									</a>
									<ul>
										<li><a href="index.php">Dashboard</a></li>
										<li><a href="edit-company.php">Edit Profile</a></li>
										<li><a href="create-job-post.php">Create job post</a></li>
										<li><a href="setting.php">Settings</a></li>
										<li><a href="../logout.php">Logout</a></li>
										<div class="alert alert-info">
											Available Credits: <?php echo $company['resume_credits']; ?>
										</div>
									</ul>
								</li>
						<?php
					}
				}
						?>
							</ul>
						</nav><!-- #nav-menu-container -->
					</div>
				</div>
	</header>

	</head>

	<body>

		<!-- ===================== YOUR SAME HEADER ===================== -->





		<!-- ===================== PROFILE SECTION ===================== -->
		<section class="section-gap">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-10">

						<div class="profile-card">

							<!-- ================= HEADER ================= -->
							<div class="profile-header text-center">
								<h2><?php echo ucwords($user['firstname']); ?></h2>
								<h5 class="text-muted"><?php echo $user['designation']; ?></h5>
							</div>

							<!-- ================= BASIC INFO ================= -->
							<div class="row mb-4">
								<div class="col-md-4">
									<p><span class="info-label">Experience:</span><br>
										<?php echo $user['exp']; ?></p>
								</div>

								<div class="col-md-4">
									<p><span class="info-label">Location:</span><br>
										<?php echo $user['loc']; ?></p>
								</div>

								<!-- <div class="col-md-4">
        <p><span class="info-label">Email:</span><br>
        <?php echo $user['email']; ?></p>
    </div> -->
							</div>

							<hr>

							<!-- ================= CONTACT DETAILS ================= -->
							<div class="mb-4">
								<h5 class="mb-3">Contact Information</h5>
								<p><span class="info-label">Address:</span><br>
									<?php echo $user['address']; ?></p>

								<?php if (!empty($user['mobile'])) { ?>
									<p><span class="info-label">Mobile:</span> <?php echo $user['mobile']; ?></p>
								<?php } ?>
							</div>

							<hr>

							<!-- ================= SKILLS ================= -->
							<div class="mb-4">
								<h5 class="mb-3">Skills</h5>
								<?php
								$skills = explode(",", $user['skills']);
								foreach ($skills as $skill) {
									echo "<span class='skill-badge'>" . trim($skill) . "</span>";
								}
								?>
							</div>

							<hr>

							<!-- ================= EDUCATION ================= -->
							<?php if (!empty($user['qualification'])) { ?>
								<div class="mb-4">
									<h5 class="mb-3">Education</h5>
									<p><?php echo $user['qualification']; ?></p>
								</div>
								<hr>
							<?php } ?>

							<!-- ================= ABOUT / SUMMARY ================= -->
							<?php if (!empty($user['aboutme'])) { ?>
								<div class="mb-4">
									<h5 class="mb-3">Professional Summary</h5>
									<p><?php echo nl2br($user['aboutme']); ?></p>
								</div>
								<hr>
							<?php } ?>

							<!-- ================= ACTION BUTTONS ================= -->
							<div class="d-flex flex-column flex-sm-row justify-content-center">
								<a href="index.php" class="btn btn-secondary action-btn mb-2 mb-sm-0 mr-sm-2">Back</a>

								<!-- <a href="mailto:<?php echo $user['email']; ?>" 
       class="btn btn-info action-btn mb-2 mb-sm-0 mr-sm-2">Contact</a> -->

								<?php if (!empty($user['resume'])) { ?>
									<button type="button"
										class="btn btn-success action-btn mb-2 mb-sm-0 mr-sm-2"
										data-toggle="modal"
										data-target="#creditModal">
										Download Resume
									</button>
								<?php } ?>
							</div>

						</div>

					</div>
				</div>
			</div>
		</section>


		<!-- ===================== YOUR SAME FOOTER ===================== -->


		<!-- start footer Area -->
		<footer class="footer-area section-gap">
			<div class="container">
				<div class="row">
					<div class="col-md-3  col-sm-6">
						<div class="single-footer-widget">
							<h6>INFORMATION</h6>
							<ul class="footer-nav">
								<li><a href="http://www.dawninfosystem.com/" title="dawninfosystem"><i class="fa fa-angle-double-right"></i> About Us</a></li>
								<li><a href="../termservice.php" title=""><i class="fa fa-angle-double-right"></i> Terms &amp; Conditions</a></li>
								<li><a href="../privacypolicy.php" title=""><i class="fa fa-angle-double-right"></i> Privacy Policy</a></li>
								<li><a href="../contactus.php" title=""><i class="fa fa-angle-double-right"></i> Contact Us</a></li>
								<li><a href="../faq.php" title=""><i class="fa fa-angle-double-right"></i> FAQs</a></li>
							</ul>
						</div>
					</div>
					<div class="col-md-3 col-sm-6">
						<div class="single-footer-widget">
							<h6>Job Seekers</h6>
							<ul class="footer-nav">
								<li><a href="register-candidates.php" title="JobSeeker Register"><i class="fa fa-angle-double-right"></i> Register Now</a></li>
								<li><a href="#"><i class="fa fa-angle-double-right"></i> Search Jobs</a></li>
								<li><a href="../login-candidates.php" title=""><i class="fa fa-angle-double-right"></i> Login</a></li>
								<li><a href="../contactus.php" title=""><i class="fa fa-angle-double-right"></i> Udhyog Blogs</a></li>
								<li><a href="../resume_write.php"><i class="fa fa-angle-double-right"></i> Resume Writing</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Job Reference</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Industrial Awareness </a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Technical Skill Up</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Interview Skill Up</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Presentation Skill Up</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Soft Skill Up</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Certification Courses</a></li>
							</ul>
						</div>
					</div>
					<div class="col-md-3 col-sm-6">
						<div class="single-footer-widget">
							<h6>RECRUITERS</h6>
							<ul class="footer-nav">
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Jobs Flash</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Hiring Support</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Head Hunting</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Branding</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Resume Database </a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Staffing Solution</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> FAQ</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Contact Us</a></li>
							</ul>
						</div>
					</div>
					<div class="col-md-3 col-sm-6">
						<div class="single-footer-widget">
							<h6>BLOG</h6>
							<ul class="footer-nav">
								<li><a href="#"><i class="fa fa-angle-double-right"></i> Interview Tips</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> HR Articles</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Newsletter</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Testimonials</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Employee Engagement</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Govt. Notifications Skill Up</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Trainers Blog</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Experts Opinion</a></li>
								<li><a href="contactus.php"><i class="fa fa-angle-double-right"></i> Registration Form</a></li>
							</ul>
						</div>
					</div>
				</div>

				<div class="row footer-bottom d-flex justify-content-between">
					<p class="col-lg-8 col-sm-12 footer-text m-0 text-white">
						&copy; Copyright 2018. All Rights Reserved<a href="https://www.udhyog.com/"> UDHYOG.com </a>
					</p>
					<div class="col-lg-4 col-sm-12 footer-social">
						<a href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
						<a href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
						<a href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
						<a href="https://t.me/udhyogjobs" class="google-plus"><i class="fa fa-telegram"></i></a>
						<a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
					</div>
				</div>
			</div>
		</footer>
		<!-- End footer Area -->

		<script src="js/vendor/jquery-2.2.4.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
		<script src="js/vendor/bootstrap.min.js"></script>
		<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
		<script src="js/easing.min.js"></script>
		<script src="js/hoverIntent.js"></script>
		<script src="js/superfish.min.js"></script>
		<script src="js/jquery.ajaxchimp.min.js"></script>
		<script src="js/jquery.magnific-popup.min.js"></script>
		<script src="js/owl.carousel.min.js"></script>
		<script src="js/jquery.sticky.js"></script>
		<script src="js/jquery.nice-select.min.js"></script>
		<script src="js/parallax.min.js"></script>
		<script src="js/mail-script.js"></script>
		<script src="js/credits-widget.js"></script>
		<script src="js/main.js"></script>
		<script language="JavaScript" type="text/javascript">
			function checkDelete() {
				return confirm('Are you sure you want to Logout?');
			}
		</script>
		<script language="JavaScript" type="text/javascript">
			function checkDelete1() {
				return confirm('Are you looking for more DataBase!!!,  Please Mail us to dataservice@udhyog.com');

			}
		</script>

		<!-- Modern UI Interactions -->
		<script src="../js/modern-ui-interactions.js"></script>
		<script src="js/vendor/jquery-2.2.4.min.js"></script>
		<script src="js/vendor/bootstrap.min.js"></script>


		<!-- Credit Confirmation Modal -->
		<div class="modal fade" id="creditModal" tabindex="-1">
			<div class="modal-dialog">
				<div class="modal-content">

					<div class="modal-header bg-info text-white">
						<h5 class="modal-title">Resume Credit Usage</h5>
						<button type="button" class="close" data-dismiss="modal">&times;</button>
					</div>

					<div class="modal-body text-center">
						<p><strong>Available Credits:</strong> <?php echo $company['resume_credits']; ?>/25</p>
						<!-- <p><strong>Total Credits:</strong> <?php echo $company['resume_credits']; ?></p>
        <p><strong>After Download Remaining:</strong> 
           <?php echo max(0, $company['resume_credits'] - 1); ?>
        </p> -->

						<?php if ($company['resume_credits'] <= 0) { ?>
							<div class="alert alert-danger">
								No Resume Credits Left!
							</div>
						<?php } ?>
					</div>

					<div class="modal-footer">
						<?php if ($company['resume_credits'] > 0) { ?>
							<a href="download_resume.php?id=<?php echo $user['id_user']; ?>"
								class="btn btn-success">
								Confirm & Download
							</a>
						<?php } ?>
						<button type="button" class="btn btn-secondary" data-dismiss="modal">
							Cancel
						</button>
					</div>

				</div>
			</div>
		</div>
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
	</body>

</html>
