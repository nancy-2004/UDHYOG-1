<?php

session_start();
if (empty($_SESSION['id_company'])) {
	header("Location: ../index.php");
	exit();
}

require_once("../db.php");

if (isset($_POST["submit"])) {
	$jobtitle = $_POST["jobtitle"];
	$description = $_POST["description"];
	$qualification = $_POST["qualification"];
	$skills = $_POST["skills"];
	$joblocation = $_POST["joblocation"];
	$hire = $_POST["hire"];
	$languagesknown = $_POST["languagesknown"];
	$email = $_POST["email"];
	$address = $_POST["address"];
	$jobtype = $_POST["jobtype"];
	$industrytype = $_POST["industrytype"];
	$currency = $_POST["currency"];
	$min_salary = $_POST["min_salary"];
	$max_salary = $_POST["max_salary"];
	$exp_annum = $_POST["exp_annum"];
	$exp_from = $_POST["exp_from"];
	$exp_to = $_POST["exp_to"];
	$fun_area = $_POST["fun_area"];
	$role = $_POST["role"];
	$job_reason = $_POST["job_reason"];
	$job_status = $_POST["job_status"];
	date_default_timezone_set('Asia/Kolkata'); // change according timezone
	$currentTime = date('d-m-Y h:i:s A', time());

	echo $sql = "update job_post set 
    jobtitle='{$jobtitle}',
    description='{$description}',
    qualification='{$qualification}',
    skills='{$skills}',
    joblocation='{$joblocation}',
    hire='{$hire}',
    languagesknown='{$languagesknown}',
    email='{$email}',
    address='{$address}',
    jobtype='{$jobtype}',
    industrytype='{$industrytype}',
    currency='{$currency}',
    min_salary='{$min_salary}',
    max_salary='{$max_salary}',
    exp_annum='{$exp_annum}',
    exp_from='{$exp_from}',
    exp_to='{$exp_to}',
    fun_area='{$fun_area}',
    role='{$role}',
    job_reason='{$job_reason}',
	updationDate='{$currentTime}',
	job_status='1'

    where id_company='$_SESSION[id_company]' AND id_jobpost='{$_GET["id"]}' ";
	if ($conn->query($sql)) {
		header('Location: index.php?id=' . $_GET['id']);
	} else {
		echo "<div class='alert alert-danger'>Save Failed</div>";
	}
}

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
	<link rel="stylesheet" href="css/credits-widget.css">
</head>
<style>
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

	span.form-group-addon {
		margin-left: 15px;
		margin-top: 5px;
		font-weight: 700;
		color: black;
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

	.sidebar .owl-dot {
		display: none;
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
		padding: 20px 20px !important;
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

	.menu-has-children ul .dropdown-header {
		margin-left: -10px !important;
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
							</ul>
							<ul class="navbar-nav  nav-flex-icons nav-menu">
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

	<section class="contact-page-area section-gap">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 sidebar">
					<div class="single-slidebar">
						<ul class="cat-list">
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
								Available Credits: <?php echo $company['resume_credits']; ?>
							</div>
						</ul>
					</div>
					<div class="single-slidebar">
						<h2>Candidate Location</h2>
						<ul class="cat-list">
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
				<div class="col-lg-6 sidebar">
					<div class="single-slidebar">
						<form method="post" action='<?php echo $_SERVER["REQUEST_URI"]; ?>' autocomplete="off">
							<?php
							//Sql to get logged in user details.
							$sql = "SELECT * FROM job_post WHERE id_jobpost='{$_GET["id"]}'";
							$result = $conn->query($sql);
							//If user exists then show his details.
							if ($result->num_rows > 0) {
								while ($row = $result->fetch_assoc()) {
							?>
									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<div class="form-line">
													<center>
														<h5>Deactivate Job</h5>
													</center><br>

													<label>Please let us know the reason?</label>
													<ol>
														<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Filled through udhyog.com Job Posting">&nbsp;Filled through udhyog.com Job Posting</li>
														<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Filled through udhyog.com DataBase">&nbsp;Filled through udhyog.com DataBase</li>
														<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position not filled but sufficient response(s) from udhyog.com">&nbsp;Position not filled but sufficient response(s) from udhyog.com </li>
														<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position not filled because of less response(s) from udhyog.com">&nbsp;Position not filled because of less response(s) from udhyog.com </li>
														<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position not filled because of irrelevant response(s) from udhyog.com">&nbsp;Position not filled because of irrelevant response(s) from udhyog.com </li>
														<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Position On Hold OR Position Cancelled by the Client">&nbsp;Position "On Hold"/Position Cancelled by the Client </li>
														<li style="font-size:12px;color:#002;"><input type="radio" name="job_reason" value="Other Reason">&nbsp;Other Reason </li>
													</ol>
												</div>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<label>Job Status</label>
												<div class="form-line">
													<input type="text" id="testInput" class="form-control" data-role="tagsinput" name="job_status" placeholder="Skills Required*" value="<?php echo $row['job_status']; ?>">

												</div>
											</div>
										</div>

										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>Job Title</label>
													<input type="text" class="form-control" name="jobtitle" placeholder="Enter Job Title" value="<?php echo $row['jobtitle']; ?>">

												</div>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>Website</label>
													<input class="form-control" type="text" placeholder="Enter Your Website" value="<?php echo $row['website']; ?>" disabled>
												</div>
											</div>
										</div>
										<div class="col-md-12" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>Description</label>
													<textarea class="form-control" id="description" Placeholder="Roles and Responsibilities" name="description"><?php echo $row['description']; ?></textarea>
												</div>
											</div>
										</div>

										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>Email</label>
													<input class="form-control" type="text" name="email" placeholder="Enter Your email" value="<?php echo $row['email']; ?>">
												</div>
											</div>
										</div>

										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>Qualification</label>
													<input class="form-control" type="text" name="qualification" value="<?php echo $row['qualification']; ?>" placeholder="Enter Qualifications">
												</div>
											</div>
										</div>

										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>Office Address</label>
													<input type="text" class="form-control" name="address" value="<?php echo $row['address']; ?>">
												</div>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>Languages Knowns</label>
													<input class="form-control" type="text" name="languagesknown" class="form-control" placeholder="Enter languages" value="<?php echo $row['languagesknown']; ?>">
												</div>
											</div>
										</div>

										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<label>Skills</label>
												<div class="form-line">
													<input type="text" id="testInput" class="form-control" data-role="tagsinput" name="skills" placeholder="Skills Required*" value="<?php echo $row['skills']; ?>">

												</div>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<div class="form-line">
													<label>No Of Vacancy?</label>
													<input class="form-control" type="number" min="1" name="hire" placeholder="No Of Hire" value="<?php echo $row['hire']; ?>">
												</div>
											</div>
										</div>
										<div class="col-md-12" style="display:none;">
											<div class="form-group">
												<label>Job Location</label>
												<select class="form-control" name="joblocation">
													<optgroup label="National Location">
														<?php
														$sql = "SELECT * FROM national_loc";
														$result = $conn->query($sql);
														if ($result->num_rows > 0) {
															while ($row1 = $result->fetch_assoc()) {
																$sel = ($row1['location'] == $row['joblocation']) ? 'selected' : '';
																echo "<option value='" . $row1['location'] . "' data-id='" . $row1['nati_id'] . "' $sel>" . $row1['location'] . "</option>";
															}
														}
														?>
													</optgroup>
													<optgroup label="International Location">
														<?php
														$sql = "SELECT * FROM internat_loc";
														$result = $conn->query($sql);
														if ($result->num_rows > 0) {
															while ($row2 = $result->fetch_assoc()) {
																$sel = ($row2['loc'] == $row['joblocation']) ? 'selected' : '';
																echo "<option value='" . $row2['loc'] . "' data-id='" . $row2['inter_id'] . "' $sel>" . $row2['loc'] . "</option>";
																//	echo "<option value='".$row2['loc']."' data-id='".$row2['inter_id']."'>".$row2['loc']."</option>";
															}
														}
														?>
													</optgroup>

												</select>
											</div>
										</div>
										<div class="col-md-12" style="display:none;">
											<label>Salary Details</label>
											<div class="row">
												<div class="col-md-3">
													<div class="form-group">
														<select class="form-control " name="currency">
															<option value="<?php echo $row['currency']; ?>"><?php echo $row['currency']; ?></option>
															<option value="AED">AED</option>
															<option value="Dinar">Dinar</option>
															<option value="Dollar">Dollar</option>
															<option value="Euro">Euro</option>
															<option value="INR">INR</option>
															<option value="Ruble">Ruble</option>
														</select>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<div class="form-line">
															<input class="form-control" type="text" name="min_salary" placeholder="Ex:50000" value="<?php echo $row['min_salary']; ?>">

														</div>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<div class="form-line">
															<input class="form-control" type="text" name="max_salary" placeholder="Ex:60000" value="<?php echo $row['max_salary']; ?>">

														</div>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<select class="form-control " name="exp_annum">
															<option value="<?php echo $row['exp_annum']; ?>"><?php echo $row['exp_annum']; ?></option>
															<option value="Per Year">Peryear</option>
															</option>
															<option value="Per Month">Per Month</option>
															<option value="Per Week">Per Week</option>
															<option value="Per Day">Per Day</option>
															<option value="Per Hour">Per Hour</option>
														</select>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-12" style="display:none;">
											<label>Experience</label>
											<div class="row">
												<span class="form-group-addon">From</span>
												<div class="col-md-5">
													<div class="form-group">
														<select class="form-control" name="exp_from">
															<option value="<?php echo $row['exp_from']; ?>"><?php echo $row['exp_from']; ?></option>
															<option value="0">0 year</option>
															<option value="1">1</option>
															<option value="2">2</option>
															<option value="3">3</option>
															<option value="4">4</option>
															<option value="5">5</option>
															<option value="6">6</option>
															<option value="7">7</option>
															<option value="8">8</option>
															<option value="9">9</option>
															<option value="10">10</option>
															<option value="11">11</option>
															<option value="12">12</option>
															<option value="13">13</option>
															<option value="14">14</option>
															<option value="15">15</option>
														</select>
													</div>
												</div>
												<span class="form-group-addon">To</span>
												<div class="col-md-5">
													<div class="form-group">
														<select class="form-control" name="exp_to">
															<option value="<?php echo $row['exp_to']; ?>"><?php echo $row['exp_to']; ?></option>
															<option value="0">0 year</option>
															<option value="1">1</option>
															<option value="2">2</option>
															<option value="3">3</option>
															<option value="4">4</option>
															<option value="5">5</option>
															<option value="6">6</option>
															<option value="7">7</option>
															<option value="8">8</option>
															<option value="9">9</option>
															<option value="10">10</option>
															<option value="11">11</option>
															<option value="12">12</option>
															<option value="13">13</option>
															<option value="14">14</option>
															<option value="15">15</option>
															<option value="16">16</option>
															<option value="17">17</option>
															<option value="18">18</option>
															<option value="19">19</option>
															<option value="20">20</option>
															<option value="21">21</option>
															<option value="22">22</option>
															<option value="23">23</option>
															<option value="24">24</option>
															<option value="25">25</option>
														</select>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<label>Industry Type</label>
												<select class="form-control" name="industrytype">
													<option value="">Select</option>
													<?php
													$sql = "SELECT * FROM industry";
													$result = $conn->query($sql);
													if ($result->num_rows > 0) {
														while ($row2 = $result->fetch_assoc()) {
															$sel = ($row2['industryname'] == $row['industrytype']) ? 'selected' : '';
															echo "<option value='" . $row2['industryname'] . "' data-id='" . $row2['indusid'] . "' $sel>" . $row2['industryname'] . "</option>";
														}
													}
													?>
												</select>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<label>Job Type</label>
												<select class="form-control " name="jobtype">
													<option value="FullTime" <?php echo ($row['jobtype'] == 'FullTime') ? 'selected' : ''; ?>>Full Time</option>
													<option value="PartTime" <?php echo ($row['jobtype'] == 'PartTime') ? 'selected' : ''; ?>>Part Time</option>
													<option value="FreeLancer" <?php echo ($row['jobtype'] == 'FreeLancer') ? 'selected' : ''; ?>>Free Lancer</option>
												</select>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<label>Funtional Area</label>
												<select class="form-control" name="fun_area">
													<option value="">Select</option>
													<?php
													$sql = "SELECT * FROM fun_area";
													$result = $conn->query($sql);
													if ($result->num_rows > 0) {
														while ($row3 = $result->fetch_assoc()) {
															$sel = ($row3['fun_area'] == $row['fun_area']) ? 'selected' : '';
															echo "<option value='" . $row3['fun_area'] . "' data-id='" . $row3['fun_id'] . "' $sel>" . $row3['fun_area'] . "</option>";
														}
													}
													?>
												</select>
											</div>
										</div>
										<div class="col-md-6" style="display:none;">
											<div class="form-group">
												<label>Role</label>
												<select class="form-control " name="role">
													<option value="">Select</option>
													<?php
													$sql = "SELECT * FROM role_accounts";
													$result = $conn->query($sql);
													if ($result->num_rows > 0) {
														while ($row4 = $result->fetch_assoc()) {
															$sel = ($row4['accountlist'] == $row['role']) ? 'selected' : '';
															echo "<option value='" . $row4['accountlist'] . "' data-id='" . $row4['id_acc'] . "' $sel>" . $row4['accountlist'] . "</option>";
														}
													}
													?>
												</select>

											</div>
										</div>
										<div class="col-md-12">
											<div class="form-group">
												<div class="text-right">
													<button class="btn btn-danger" onclick="javascript:history.back();return false;" type="cancel">CANCEL</button>
													<button class="btn btn-primary" name="submit" type="submit">UPDATE</button>
												</div>
											</div>
										</div>
									</div>
						</form>
					</div>
				</div>
				<div class="col-lg-3 sidebar">
					<div class="single-slidebar">
						<h3>Top rated candidates</h3>
						<div class="active-relatedjob-carusel">
							<?php
									$sql = "SELECT * FROM users";
									$result = $conn->query($sql);
									if ($result->num_rows > 0) {
										while ($row = $result->fetch_assoc()) {
							?>
									<div class="single-rated">
										<h4 style="font-size:14px;"><?php $a = $row['firstname'];
																								echo $foo = ucwords($a); ?></h4>
										<p style="font-size:12px;margin-bottom: 0rem;"><?php $a = $row['designation'];
																																		echo $foo = strtoupper($a); ?></p>
										<p style="font-size:12px;margin-bottom: 0rem;">Skills: <?php echo $row['skills']; ?></p>
										<p style="font-size:12px;margin-bottom: 0rem;">Location: <?php $a = $row['loc'];
																																							echo $foo = ucwords($a); ?> </p>
										<p style="font-size:14px;margin-bottom: 0rem;">Exp:</span> <?php echo $row['exp']; ?></p>
										<center><a href="resumesearch.php" class="btns text-uppercase">View Candidate</a></center>
									</div>
							<?php
										}
									}
							?>

						</div>
					</div>


					<div class="single-slidebar">
						<h2>Top Employers</h2>
						<div class="blog-list">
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
			</div>
		</div>
<?php
								}
							}
?>
</div>
	</section>
	<!-- End contact-page Area -->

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
							<li><a href="login-candidates.php" title=""><i class="fa fa-angle-double-right"></i> Login</a></li>
							<li><a href="index.php" title=""><i class="fa fa-angle-double-right"></i> Udhyog Blogs</a></li>
							<li><a href="resume_write.php"><i class="fa fa-angle-double-right"></i> Resume Writing</a></li>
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
