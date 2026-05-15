	<?php

	//To Handle Session Variables on This Page
	session_start();

	//If user Not logged in then redirect them back to homepage. 
	if (empty($_SESSION['id_company'])) {
		header("Location: ../index.php");
		exit();
	}

	require_once("../db.php");
	?>

	<?php
	$company_id = $_SESSION['id_company'];
	$stmt = $conn->prepare("SELECT resume_credits,is_unlimited,is_paid,plan_credits FROM company WHERE id_company = ?");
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
		<link rel="stylesheet" href="css/index.css">
		<link href="../css/style.css" rel="stylesheet">
		<link href="../css/theme.css" rel="stylesheet">

		<!-- Modern UI Enhancements -->
		<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
		<link href="../css/loading-screen.css" rel="stylesheet">
		<link href="css/credits-widget.css" rel="stylesheet">
	</head>
	<style>
		.sidebar .single-blog h2 {
			text-align: center !important;
		}

		.sidebar .single-slidebar h2 {
			margin-bottom: 20px;
			background: #000;
			color: #fff;
			text-align: center;
			font-size: 16px;
			padding: 10px;
		}

		.sidebar .owl-dot {
			display: none;
		}

		textarea::placeholder {
			color: red;
			font-size: 12px;
		}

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
			background: #00c0ef;
			color: #fff;
			text-align: center;
			font-size: 18px;
			padding: 10px;
		}

		.single-blog ul li {
			padding: 8px;
		}

		.sidebar .single-rated .btns {
			background-color: #e9ecef;
			color: #555;
		}

		.sidebar .single-rated .btns:hover {
			background-color: #e9ecef;
			color: #000;
			border: 1px solid #e9ecef;
		}

		.active-relatedjob-carusel.owl-carousel.owl-theme.owl-loaded {
			height: 200px;
		}

		.sidebar .single-slidebar {
			background: none !important;
			padding: 0px !important;

		}

		.section-gap {
			padding: 50px 20px !important;
		}

		.no-arrow>a::before {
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
											<li><a href="resumedatabase.php">Resume Database</a></li>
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
									<li class="menu-has-children no-arrow">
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
<?php
$total_credits = $company['plan_credits'];
$used_credits  = $total_credits - $company['resume_credits'];
$avail_credits = $company['resume_credits'];
?>

<div style="font-size:14px; line-height:28px;">

    <?php if(strtolower($total_credits) == 'unlimited') { ?>
        
        <div><strong>Available Credits:</strong> Unlimited!</div>

    <?php } else { ?>

        <div><strong>Total Credits:</strong> <?php echo $total_credits; ?></div>
        
        <div><strong>Used Credits:</strong> <?php echo $used_credits; ?></div>
        
        <div><strong>Available Credits:</strong> <?php echo $avail_credits; ?></div>

    <?php } ?>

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

		<section class="contact-page-area section-gap">
			<div class="container-fluid">
				<div class="row justify-content-center d-flex">
					<div class="col-lg-3 col-md-3 col-sm-3 sidebar">
						<div class="single-slidebar">
							<ul class="cat-list card hover-lift">
								<li><a class="justify-content-between d-flex" href="index.php">
										<p class="address"><span class="fa fa-bars"></span> &nbsp; Dashboard</p>
									</a></li>
								<li><a class="justify-content-between d-flex active-one" href="edit-company.php">
										<p class="address"><span class="fa fa-edit"></span>&nbsp; Edit Profile</p>
									</a></li>
								<li><a class="justify-content-between d-flex" href="create-job-post.php">
										<p class="address"> <span class="fa fa-file"></span>&nbsp; Create a Job Post </p>
									</a></li>
								<li><a class="justify-content-between d-flex" href="setting.php">
										<p class="address"><span class="fa fa-cog"></span>&nbsp; Settings</p>
									</a></li>
								<li><a class="justify-content-between d-flex" onclick='return checkDelete()' href="../logout.php">
										<p class="address"><span class="fa fa-sign-out"></span>&nbsp; Logout</p>
									</a></li>

								<div class="alert alert-info">
			<?php
$total_credits = $company['plan_credits'];
$used_credits  = $total_credits - $company['resume_credits'];
$avail_credits = $company['resume_credits'];
?>

<div style="font-size:14px; line-height:28px;">

    <?php if(strtolower($total_credits) == 'unlimited') { ?>
        
        <div><strong>Available Credits:</strong> Unlimited!</div>

    <?php } else { ?>

        <div><strong>Total Credits:</strong> <?php echo $total_credits; ?></div>
        
        <div><strong>Used Credits:</strong> <?php echo $used_credits; ?></div>
        
        <div><strong>Available Credits:</strong> <?php echo $avail_credits; ?></div>

    <?php } ?>

</div>
							</ul>
						</div>
						<div class="single-slidebar">

							<div class="blog-list card hover-lift">
								<h3>Top Employers</h3>
								<div class="single-blog">
									<ul>
										<li>
											<center><a href="https://secuero.in/">
													<img src="../img/securo.gif" width="120">
												</a></center>
										</li>
										<li>
											<center><a href="http://rimplasia.com/">
													<img src="../img/rimpl.gif" width="120">
												</a></center>
										</li>

										<li>
											<center><a href="https://www.dawninfosystem.com/">
													<img src="../img/dawn.gif" width="120"></a></center>
										</li>
									</ul>

								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-6 sidebar">
						<div class="single-slidebar">
							<div class="card hover-lift">
								<div class="header mb-20">
									<h3>Edit Company Details</h3>
								</div>
								<form action="update-company.php" method="post" enctype="multipart/form-data">
									<?php
									//Sql to get logged in user details.
									$sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
									$result = $conn->query($sql);

									//If user exists then show his details.
									if ($result->num_rows > 0) {
										while ($row = $result->fetch_assoc()) {
									?>
											<div class="row">
												<div class="col-lg-6 form-group">
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>" placeholder="Contact person name">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" value="<?php echo $row['companyname']; ?>" disabled>
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" name="designation" value="<?php echo $row['designation']; ?>" placeholder="Designation">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" name="website" value="<?php echo $row['website']; ?>" placeholder="https://example.com">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="email" class="form-control" placeholder="Email" value="<?php echo $row['email']; ?>" disabled>

														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<textarea class="form-control" placeholder="About Company" name="aboutme"><?php echo $row['aboutme']; ?></textarea>
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<textarea class="form-control" name="address" placeholder="Office address"><?php echo $row['address']; ?></textarea>
														</div>
													</div>
													<div class="form-group">
														<label>Upload Company Logo</label>

														<!-- Hidden File Input -->
														<input type="file" name="image" id="logoUpload" style="display: none;" accept="image/*">

														<!-- Custom Button -->
														<button type="button" class="btn btn-primary" onclick="document.getElementById('logoUpload').click();">
															Upload Company Logo
														</button>

														<!-- Show Selected File Name -->
														<span id="fileName" style="margin-left:10px;"></span>

														<br><br>

														<?php if ($row['logo'] != "") { ?>
															<img src="../uploads/logo/<?php echo $row['logo']; ?>"
																class="img-responsive"
																style="max-height: 100px; max-width: 200px;">
														<?php } ?>
													</div>

													<script>
														document.getElementById("logoUpload").addEventListener("change", function() {
															document.getElementById("fileName").textContent = this.files[0]?.name || "";
														});
													</script>

												</div>
												<div class="col-lg-6 form-group">

													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" name="industry" value="<?php echo $row['industry']; ?>" placeholder="Industry Type">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" name="contactno" maxlength="10" value="<?php echo $row['contactno']; ?>" placeholder="Contact Number">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" name="landline" maxlength="11" value="<?php echo $row['landline']; ?>" placeholder="landline">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" name="country" placeholder="Country" value="<?php echo $row['country']; ?>" placeholder="Country">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" id="state" name="state" value="<?php echo $row['state']; ?>" placeholder="State">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input type="text" class="form-control" id="city" name="city" value="<?php echo $row['city']; ?>" placeholder="city">
														</div>
													</div>
													<div class="form-group">
														<div class="form-line">
															<input class="form-control" type="text" name="gst" placeholder="15 Digit GST IN" value="<?php echo $row['gst']; ?>">
														</div>
													</div>
												</div>
												<div class="col-md-12">
													<div class="form-group">
														<div class="pull-right">
															<button class="btn btn-danger waves-effect " onclick="javascript:history.back();return false;" type="cancel">CANCEL</button>
															<button class="btn btn-primary waves-effect " type="submit">UPDATE</button>
														</div>
													</div>
												</div>
											</div>
							</div>
							</form>
						</div>
					</div>
					<div class="col-lg-3 sidebar">
						<div class="single-slidebar">

							<div class="card hover-lift">
								<h3>Top rated candidates</h3>
								<div class="active-relatedjob-carusel">
									<?php
											$sql = "SELECT * FROM users ORDER BY  id_user DESC";
											$result = $conn->query($sql);
											if ($result->num_rows > 0) {
												while ($row = $result->fetch_assoc()) {
									?>
											<div class="single-rated">
												<h4 style="font-size:14px;"><?php $a = $row['firstname'];
																										echo $foo = ucwords($a); ?></h4>
												<p style="font-size:14px;margin-bottom: 0rem;"><?php $a = $row['designation'];
																																				echo $foo = strtoupper($a); ?></p>
												<p style="font-size:14px;margin-bottom: 0rem;">Skills: <?php echo $row['skills']; ?></p>
												<p style="font-size:14px;margin-bottom: 0rem;">Location: <?php $a = $row['loc'];
																																									echo $foo = ucwords($a); ?> </p>
												<p style="font-size:14px;margin-bottom: 0rem;">Exp:</span> <?php echo $row['exp']; ?></p>
												<center><a href="view-candidate.php?id=<?php echo $row['id_user']; ?>" class="btns text-uppercase">View Candidate</a></center>
											</div>
									<?php
												}
											}
									?>
								</div>
							</div>

						</div>
						<div class="single-slidebar">

							<ul class="cat-list card hover-lift ">
								<h3>Candidate Location</h3>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Chennai</p><span>17827</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Pune</p><span>14257</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Bangalore</p><span>3863</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Delhi</p><span>3624</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Noida</p><span>4127</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Hyderabad</p><span>9227</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Mumbai</p><span>5679</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Gujarat</p><span>6552</span>
									</a></li>
								<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
										<p>Kolkata</p><span>9532</span>
									</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
	<?php
										}
									}
	?>
	</div>
		</section>
		<!-- End contact-page Area -->

		<footer class="nb-footer wow fadeInUp">
			<?php include "footer.php"; ?>
		</footer>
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
