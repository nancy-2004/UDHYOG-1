<?php
session_start();
if (empty($_SESSION['id_company'])) {
	header("Location: ../index.php");
	exit();
}

require_once("../db.php");
require_once("encrypt_helper.php");
?>


<?php
$company_id = $_SESSION['id_company'];
$stmt = $conn->prepare("SELECT resume_credits, is_paid, plan_credits, is_unlimited FROM company WHERE id_company = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();
?>

<?php
$plan_expired = false;
if ($company['is_paid'] != 1 && !empty($company['plan_expiry'])) {
    $plan_expired = true;
}
?>


<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
	<!-- Mobile Specific Meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Favicon-->
	<link href="../img/favicon.png" rel="icon">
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
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
	<link href="../css/style.css" rel="stylesheet">
	<link href="../css/theme.css" rel="stylesheet">
	<!-- Modern UI Enhancements -->
	<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
	<link href="../css/loading-screen.css" rel="stylesheet">
	<link href="css/credits-widget.css" rel="stylesheet">
</head>
<style>
	.sidebar .owl-dot {
		display: none;
	}

	.table>thead>tr>th {
		border-bottom: 1px solid #fff !important;
	}

	.card-title {
		margin-bottom: 0rem !important;
	}

	.active-one {
		background-image: -moz-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
		background-image: -webkit-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
		background-image: -ms-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
	}

	.nav-link::after {
		display: none;
	}

	.show-all {
		float: right;
	}

	.edit {
		color: #A7A7A7;
		font-size: 11px;
	}

	.edit:hover {
		color: red;
	}

	.sidebar .single-blog h3 {
		text-align: center !important;
	}

	.sidebar .single-slidebar h3 {
		margin-bottom: 20px;
		background: #00c0ef;
		color: #fff;
		text-align: center;
		font-size: 16px;
		padding: 10px;
	}

	.sidebar .single-slidebar {
		background: none !important;
		padding: 0px !important;

	}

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

	.dataTables_wrapper .dataTables_filter input {
		margin-left: 0.5em;
		margin-top: 7px;
		background: #e8e1e1;
		width: 250px;
		border-radius: 13px;
		margin-right: 15px;
	}

	table.dataTable thead th {
		padding: 10px 16.5px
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

	.test {
		background: #00c0ef;
	}

	.active-relatedjob-carusel.owl-carousel.owl-theme.owl-loaded {
		height: 200px;
	}



	html {
		font-family: "roboto", helvetica;
		position: relative;
		height: 100%;
		font-size: 100%;
		line-height: 1.5;
		color: #444;
	}

	h2 {
		margin: 1.75em 0 0;
		font-size: 5vw;
	}

	h3 {
		font-size: 1.3em;
	}

	.v-center {
		height: 100vh;
		width: 100%;
		display: table;
		position: relative;
		text-align: center;
	}

	.btn {
		padding: 0.35em 1.5em;
		background-color: #00c0ef;
		border: 1px solid #00c0ef;
		color: #fff;
		text-decoration: none;
		display: inline;
		border-radius: 4px;
		-webkit-transition: background-color 1s ease;
		-moz-transition: background-color 1s ease;
		transition: background-color 1s ease;
	}

	.btn:hover {
		background-color: #00c0ef;
		color: #fff;
		-webkit-transition: background-color 1s ease;
		-moz-transition: background-color 1s ease;
		transition: background-color 1s ease;
	}

	.btn-small {
		padding: .75em 1em;
		font-size: 14px;
	}

	.v-center>div {
		display: table-cell;
		vertical-align: middle;
		position: relative;
		top: -10%;
	}

	.modal-box {
		display: none;
		position: absolute;
		z-index: 1000;
		width: 98%;
		background: white;
		border-bottom: 1px solid #aaa;
		border-radius: 4px;
		box-shadow: 0 3px 9px rgba(0, 0, 0, 0.5);
		border: 1px solid rgba(0, 0, 0, 0.1);
		background-clip: padding-box;
	}

	@media (min-width: 32em) {

		.modal-box {
			width: 98%;
		}
	}

	.modal-box header,
	.modal-box .modal-header {
		padding: 1.25em 1.5em;
		border-bottom: 1px solid #ddd;
	}

	.modal-box header h3,
	.modal-box header h4,
	.modal-box .modal-header h3,
	.modal-box .modal-header h4 {
		margin: 0;
	}

	.modal-box .modal-body {
		padding: 1em 1.5em;
	}


	.modal-overlay {
		opacity: 0;
		filter: alpha(opacity=0);
		position: absolute;
		top: 0;
		left: 0;
		z-index: 900;
		width: 100%;
		height: 100%;
		background: rgba(0, 0, 0, 0.3) !important;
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
	<!-- Loader -->
	<div id="pageLoader" style="
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:white;
display:flex;
justify-content:center;
align-items:center;
z-index:9999;
font-size:20px;
font-weight:bold;">
		Loading...
	</div>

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
										<li><a href="../resumedatabase.php">Resume Database</a></li>
										<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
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
												style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
										<?php
										} else {
										?>
											<img src="./img/image.png" alt="udhyog"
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

	<!-- Start post Area -->
	<section class="post-area section-gap">
		<div class="container-fluid">
			<div class="row justify-content-center d-flex">
				<div class="col-lg-3 col-md-12 col-12 sidebar">
					<div class="single-slidebar">
						<ul class="cat-list card hover-lift">
							<li><a class="justify-content-between d-flex active-one" href="index.php">
									<p class="address" style="color:#000;"><span class="fa fa-bars"></span> &nbsp; Dashboard</p>
								</a></li>
							<li><a class="justify-content-between d-flex" href="edit-company.php">
									<p class="address" style="color:#000;"><span class="fa fa-edit"></span>&nbsp; Edit Profile</p>
								</a></li>
							<li><a class="justify-content-between d-flex" href="create-job-post.php">
									<p class="address" style="color:#000;"> <span class="fa fa-file"></span>&nbsp; Create a Job Post </p>
								</a></li>
							<!--<li><a class="justify-content-between d-flex" href="intern.php"><p class="address" style="color:#000;"> <span class="fa fa-file"></span>&nbsp; Intern</p></a></li>-->
							<li><a class="justify-content-between d-flex" href="setting.php">
									<p class="address" style="color:#000;"><span class="fa fa-cog"></span>&nbsp; Settings</p>
								</a></li>
							<li><a class="justify-content-between d-flex divclass" onclick='return checkDelete()' href="../logout.php">
									<p class="address" style="color:#000;"><span class="fa fa-sign-out"></span>&nbsp; Logout</p>
								</a></li>

							<div class="alert alert-info">
<?php
$total_credits = $company['plan_credits'];

if ($company['is_unlimited'] == 1) {
    $total_credits  = 'Unlimited';
    $used_credits   = 'N/A';
    $avail_credits  = 'Unlimited';
} else {
    $used_credits  = $total_credits - $company['resume_credits'];
    $avail_credits = $company['resume_credits'];
}
?>

<div style="font-size:14px; line-height:28px;">

    <?php if ($company['is_unlimited'] == 1) { ?>

        <div><strong>Available Credits:</strong> Unlimited!</div>

    <?php } else { ?>

        <div><strong>Total Credits:</strong> <?php echo $total_credits; ?></div>
        <div><strong>Used Credits:</strong> <?php echo $used_credits; ?></div>
        <div><strong>Available Credits:</strong> <?php echo $avail_credits; ?></div>

    <?php } ?>

</div>

							</div>
						</ul>
					</div>
					<div class="single-slidebar ">

						<ul class="cat-list card hover-lift">
							<h3>Job Location</h3>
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
					<div class="single-slidebar">
						<div class="blog-list card hover-lift">
							<h3>Hot Jobs</h3>
							<div class="single-blog">
								<ul>
									<li><a href="https://www.secuero.in/">
											<img src="../img/securo.gif" width="150">
										</a></li>
									<li><a href="https://www.rimplasia.com/">
											<img src="../img/rimpl.gif" width="150">
										</a></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-6 post-list">
					<div id="popup1" class="modal-box">
						<header> <a href="#" class="js-modal-close close">×</a>
							<h3>Deactivate Job</h3>
						</header>
						<div class="modal-body">
							<p>Please let us know why are you deactivate this job:</p>
							<form method="post" action="" autocomplete="off">
								<ol>
									<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Filled through udhyog.com Job Posting">&nbsp;Filled through udhyog.com Job Posting</li>
									<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Filled through udhyog.com DataBase">&nbsp;Filled through udhyog.com DataBase</li>
									<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position not filled but sufficient response(s) from udhyog.com">&nbsp;Position not filled but sufficient response(s) from udhyog.com </li>
									<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position not filled because of less response(s) from udhyog.com">&nbsp;Position not filled because of less response(s) from udhyog.com </li>
									<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position not filled because of irrelevant response(s) from udhyog.com">&nbsp;Position not filled because of irrelevant response(s) from udhyog.com </li>
									<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position 'On Hold'/Position Cancelled by the Client">&nbsp;Position "On Hold"/Position Cancelled by the Client </li>
									<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Other Reason">&nbsp;Other Reason </li>

								</ol>
								<button type="submit" name="save" class="btn btn-primary btn-sm pull-right" value="save">Submit</button>
								<br>
							</form>
							<footer></footer>
						</div>
					</div>
					<div class="card card-default card-table">
						<div class="card-header test">
							<div class="row">
								<div class="col col-xs-6">
									<h4 class="card-title" style="text-align:center;">Recently Posted Jobs</h4>
								</div>
							</div>
						</div>
						<div class="card-block">
							<table id="mytable" class="table table-borderless table-hover table-responsive">
								<thead style="background:#e9ecef;color:#000;">
									<tr>
										<th hidden>S.no</th>
										<th width="50%">Jobtitle</th>
										<th class="col-text" style="text-align:center;">Posted On</th>
										<th class="col-text" style="text-align:center;">Responses</th>

									</tr>
								</thead>
								<tbody>
									<?php
									$sql = "SELECT * 
        FROM job_post
        WHERE job_post.id_company='$_SESSION[id_company]'
        ORDER BY createdat DESC";
									$result = $conn->query($sql);
									if ($result->num_rows > 0) {
										while ($row = $result->fetch_assoc()) {

									?>
											<tr>
												<td hidden><?php echo $row['id_jobpost']; ?></td>
					<td style="font-size:12px;"><a target="_blank" href="view-job-post.php?id=<?php echo urlencode(encryptId($row['id_jobpost'])); ?>">
<?php echo ucwords($row['jobtitle']); ?></a>

												<span style="color:red;">

													<?php
													if ($row['job_status'] == 0) {
														echo '<div class="pull-right"><strong class="text-orange"></strong></div>';

													?>

												</span>
												<br>
												<a href='edit-job-post.php?id=<?php echo urlencode(encryptId($row["id_jobpost"])); ?>' class='edit'>Edit</a>

                                                <a href='deactivate.php?id=<?php echo urlencode(encryptId($row["id_jobpost"])); ?>' class="edit">Deactivate</a>
													<!--<a class="js-open-modal edit" href="#" data-modal-id="popup1"> Deactivate</a>-->

													<span style="color:red;">

													<?php
														} else if ($row['job_status'] == 1) {
															echo '<div class="pull-right" style="font-size: 11px;">Inactive</div>';

													?>

													</span>
													<br>
													<a href='repost.php?id=<?php echo $row["id_jobpost"]; ?>' class='edit'>Repost</a>

												<?php }
												?>
												</td>
												<td style="text-align:center;font-size:12px;"><?php echo date("d-M-Y", strtotime($row['createdat'])); ?>
												</td>
												<?php
												$sql1 = "SELECT COUNT(apply_job_post.id_apply) AS totalNo FROM job_post INNER JOIN apply_job_post ON job_post.id_jobpost=apply_job_post.id_jobpost WHERE job_post.id_jobpost='$row[id_jobpost]'";
												$result1 = $conn->query($sql1);
												if ($result1->num_rows > 0) {
													while ($row1 = $result1->fetch_assoc()) {
												?>
														<td style="text-align:center;font-size:12px;"><a href="job-application.php?id=<?php echo $row['id_jobpost']; ?>"> <?php echo $row1['totalNo']; ?></a></td>
												<?php
													}
												}
												?>

											</tr>
									<?php
										}
									}

									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<div class="col-lg-3 sidebar">
					<div class="single-slidebar">

						<div class="card hover-lift">
							<h3>Top rated candidates</h3>
							<div class="active-relatedjob-carusel ">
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
											<center> <a href="view-candidate.php?id=<?php echo $row['id_user']; ?>" class="btns text-uppercase">View Candidate</a></center>
										</div>
								<?php
									}
								}
								?>
							</div>
						</div>

					</div>
					<div class="single-slidebar">

						<ul class="cat-list card hover-lift">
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
	</section>
	<footer class="nb-footer wow fadeInUp">
		<?php include "footer.php"; ?>
	</footer>
	<!-- End footer Area -->
	<script>
		window.addEventListener("load", function() {
			document.getElementById("pageLoader").style.display = "none";
		});
	</script>
	<script src="js/vendor/jquery-2.2.4.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
	<script async type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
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
	<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
	<script>
		$(document).ready(function() {
			$('#mytable').DataTable({
				paging: true,
				lengthChange: false,
				searching: true,
				info: true,
				ordering: false
			});
		});
	</script>
	<script>
		$(function() {

			var appendthis = ("<div class='modal-overlay js-modal-close'></div>");

			$('a[data-modal-id]').click(function(e) {
				e.preventDefault();
				$("body").append(appendthis);
				$(".modal-overlay").fadeTo(500, 0.7);
				//$(".js-modalbox").fadeIn(500);
				var modalBox = $(this).attr('data-modal-id');
				$('#' + modalBox).fadeIn($(this).data());
			});


			$(".js-modal-close, .modal-overlay").click(function() {
				$(".modal-box, .modal-overlay").fadeOut(500, function() {
					$(".modal-overlay").remove();
				});

			});

			$(window).resize(function() {
				$(".modal-box").css({
					top: ($(window).height() - $(".modal-box").outerHeight()) / 48,
					left: ($(window).width() - $(".modal-box").outerWidth()) / 24
				});
			});

			$(window).resize();

		});
	</script>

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
	<!-- Modern UI Interactions -->
	<script src="../js/modern-ui-interactions.js"></script>
	<?php
$planCredits = [
  'Basic'            => ['resumes' => '200', 'duration' => '1 Month'],
  'Smart Hiring'     => ['resumes' => '500', 'duration' => '3 Months'],
  'Premium Hiring'   => ['resumes' => '1,000', 'duration' => '6 Months'],
  'Enterprise Hiring'=> ['resumes' => 'Unlimited', 'duration' => '12 Months'],
];
$activatedPlan = isset($_GET['plan_activated']) ? $_GET['plan_activated'] : '';
$planInfo = isset($planCredits[$activatedPlan]) ? $planCredits[$activatedPlan] : null;
?>

<?php if ($planInfo): ?>
<div id="creditPopupOverlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:99999;display:flex;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:16px;max-width:380px;width:90%;padding:30px 28px;text-align:center;position:relative;">
    <div style="font-size:40px;margin-bottom:10px;">🎉</div>
    <h3 style="color:#1a2a4a;font-size:18px;font-weight:900;margin:0 0 6px;"><?php echo htmlspecialchars($activatedPlan); ?> Activated!</h3>
    <p style="color:#555;font-size:13px;margin:0 0 16px;">Your plan credits are now live on your account.</p>

    <div style="background:#eaf6fd;border:1.5px solid #7ecff0;border-radius:10px;padding:14px 16px;margin-bottom:18px;text-align:left;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <span style="font-size:13px;color:#555;">Resume Access</span>
        <span style="font-size:16px;font-weight:900;color:#29C5F6;"><?php echo $planInfo['resumes']; ?> Resumes</span>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <span style="font-size:13px;color:#555;">Validity</span>
        <span style="font-size:14px;font-weight:700;color:#1a2a4a;"><?php echo $planInfo['duration']; ?></span>
      </div>

<div style="margin-top:10px;">
      <div id="creditCountdownBar" style="height:4px;background:#29C5F6;border-radius:4px;width:100%;transition:width 0.1s linear;"></div>
    </div>
  </div>
</div>

<script>
(function(){
  var seconds = 3;
  var bar = document.getElementById('creditCountdownBar');
  var overlay = document.getElementById('creditPopupOverlay');

  
  window.history.replaceState({}, document.title, window.location.pathname);

  var interval = setInterval(function(){
    seconds -= 0.1;
    var pct = (seconds / 3) * 100;
    bar.style.width = Math.max(pct, 0) + '%';
    if (seconds <= 0) {
      clearInterval(interval);
      overlay.style.display = 'none';
    }
  }, 100);
})();
</script>

<?php endif; ?>
	
</body>

</html>
