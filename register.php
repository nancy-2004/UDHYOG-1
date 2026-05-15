<?php
require_once("db.php");
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<title> Resume Manager - Post Resume Online - Submit your CV - udhyog.com </title>
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta name="keywords" content="Jobs , Recruitment , Job Search, Employment , Job Vacancies, Jobs in Chennai,Jobs in Chennai For Fresher, Jobs in india, Job Portal ">
	<!-- Search Engine -->
	<meta name="keywords" content="Jobs , Recruitment , Job Search, Employment , Job Vacancies, Jobs in Chennai,Jobs in Chennai For Fresher, Jobs in india, Job Portal ">
	<meta name="image" content="https://www.udhyog.com/img/favicon.jpg">
	<!-- Schema.org for Google -->
	<meta itemprop="name" content="udhyog">
	<meta itemprop="description" content="Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com Connect with 20,000+ employers. Apply to Millions of job opportunities across top companies, industr…">
	<meta itemprop="image" content="https://www.udhyog.com/img/favicon.jpg">
	<!-- Twitter -->
	<meta name="twitter:card" content="summary">
	<meta name="twitter:title" content="udhyog">
	<meta name="twitter:description" content="Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com Connect with 20,000+ employers. Apply to Millions of job opportunities across top companies, industr…">
	<meta name="twitter:image:src" content="img/favicon.jpg">
	<!-- Open Graph general (Facebook, Pinterest & Google+) -->
	<meta property="og:title" content="Udhyog">
	<meta property="og:description" content="Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com Connect with 20,000+ employers. Apply to Millions of job opportunities across top companies, industr…">
	<meta property="og:image" content="https://www.udhyog.com/img/favicon.jpg">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="630">
	<meta property="og:url" content="https://www.udhyog.com">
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
	<link href="../company1/plugins/chosen/chosen.css" rel="stylesheet">
	<!-- Main Stylesheet File -->
	<link href="css/style.css" rel="stylesheet">
	<link href="css/theme.css" rel="stylesheet">


	<link rel="stylesheet" href="css1/plugins.css">
	<link rel="stylesheet" href="css1/main.css">
</head>
<style>
	@media only screen and (min-device-width : 320px) and (max-device-width : 480px) {
		h1 {
			font-size: 20px;
		}

		select {
			height: 45px !important;
		}

	}

	body {
		background: #e1e1e1;
	}

	.dropdown-header {
		font-size: 15px;
		color: black;
		font-weight: 700 !important;
	}

	.nav-menu ul {
		margin: 24px 0 0 0;
	}

	select {
		height: 45px !important;
	}
</style>

<body id="body">

	<section id="services">

		<div class="container">
			<div class="row">

				<div class="col-md-offset-2 col-md-8 box">
					<center>
						<h1>Enter Your Details Here</h1>
					</center>
					<form method="post" id="registerCandidates" action="reg_user.php" enctype="multipart/form-data">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="myName">Name *</label>
									<input name="fname" class="form-control" type="text" placeholder="Enter your Name" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="age">Email *</label>
									<input name="email" class="form-control" type="email" placeholder="Enter your Email address" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Password<span class="required"> </span></label>
									<input class="form-control " type="password" id="password3" name="password" placeholder="Enter your password" required>

								</div>

							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Confirm Password<span class="required"> </span></label>
									<input class="form-control " type="password" id="confirm3" name="cpassword" placeholder="Enter Confirm Password" required>
									<span id="confirm-message3" class="confirm-message"></span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="phone">Phone Number *</label>
									<input type="text" name="contactno" class="form-control" minlength="10" placeholder="Enter your contact number" required>

								</div>

							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Education *</label>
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
							<div class="col-md-6">
								<div class="form-group">
									<label>Total Experience *</label>
									<select class="form-control" name="exp">
										<option value="Fresher">Fresher</option>
										<option value="1 yrs">1 yrs</option>
										<option value="2 yrs">2 yrs</option>
										<option value="3 yrs">3 yrs</option>
										<option value="4 yrs">4 yrs</option>
										<option value="5 yrs">5 yrs</option>
										<option value="6 yrs">6 yrs</option>
										<option value="7 yrs">7 yrs</option>
										<option value="8 yrs">8 yrs</option>
										<option value="9 yrs">9 yrs</option>
										<option value="10 yrs">10 yrs</option>
										<option value="11 yrs">11 yrs</option>
										<option value="12 yrs">12 yrs</option>
										<option value="13 yrs">13 yrs</option>
										<option value="14 yrs">14 yrs</option>
										<option value="15 yrs">15 yrs</option>
										<option value="16 yrs">16 yrs</option>
										<option value="17 yrs">17 yrs</option>
										<option value="18 yrs">18 yrs</option>
										<option value="19 yrs">19 yrs</option>
										<option value="20 yrs">20 yrs</option>
										<option value="21 yrs">21 yrs</option>
										<option value="22 yrs">22 yrs</option>
										<option value="23 yrs">23 yrs</option>
										<option value="24 yrs">24 yrs</option>
										<option value="25 yrs">25 yrs</option>
										<option value="26 yrs">26 yrs</option>
										<option value="27 yrs">27 yrs</option>
										<option value="28 yrs">28 yrs</option>
										<option value="29 yrs">29 yrs</option>
										<option value="30 yrs">30 yrs</option>
										<option value="30 yrs">30+ yrs</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Skills *</label>
									<input type="text" name="skills" class="form-control" placeholder="php,mysql" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Previous /current Company name *</label>
									<input type="text" name="companyname" class="form-control" placeholder="Current Company Name" required>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Previous /current Company Designation *</label>
									<input type="text" name="designation" class="form-control" placeholder="Current Designation">
								</div>
							</div>
							<div class="col-md-6">
								<label>Current CTC *</label>
								<div class="row">
									<div class="form-group col-md-6">
										<select class="form-control" name="ctc_lac">
											<option value="0 Lac">0 Lac</option>
											<option value="1 Lac">1 Lac</option>
											<option value="2 Lac">2 Lac</option>
											<option value="3 Lac">3 Lac</option>
											<option value="4 Lac">4 Lac</option>
											<option value="5 Lac">5 Lac</option>
											<option value="6 Lac">6 Lac</option>
											<option value="7 Lac">7 Lac</option>
											<option value="8 Lac">8 Lac</option>
											<option value="9 Lac">9 Lac</option>
											<option value="10 Lac">10 Lac</option>
											<option value="11 Lac">11 Lac</option>
											<option value="12 Lac">12 Lac</option>
											<option value="13 Lac">13 Lac</option>
											<option value="14 Lac">14 Lac</option>
											<option value="15 Lac">15 Lac</option>
											<option value="16 Lac">16 Lac</option>
											<option value="17 Lac">17 Lac</option>
											<option value="18 Lac">18 Lac</option>
											<option value="19 Lac">19 Lac</option>
											<option value="20 Lac">20 Lac</option>
											<option value="21 Lac">21 Lac</option>
											<option value="22 Lac">22 Lac</option>
											<option value="23 Lac">23 Lac</option>
											<option value="24 Lac">24 Lac</option>
											<option value="25 Lac">25 Lac</option>
											<option value="26 Lac">26 Lac</option>
											<option value="27 Lac">27 Lac</option>
											<option value="28 Lac">28 Lac</option>
											<option value="29 Lac">29 Lac</option>
											<option value="30 Lac">30 Lac</option>
											<option value="31 Lac">31 Lac</option>
											<option value="32 Lac">32 Lac</option>
											<option value="33 Lac">33 Lac</option>
											<option value="34 Lac">34 Lac</option>
											<option value="35 Lac">35 Lac</option>
											<option value="36 Lac">36 Lac</option>
											<option value="37 Lac">37 Lac</option>
											<option value="38 Lac">38 Lac</option>
											<option value="39 Lac">39 Lac</option>
											<option value="40 Lac">40 Lac</option>
											<option value="41 Lac">41 Lac</option>
											<option value="42 Lac">42 Lac</option>
											<option value="43 Lac">43 Lac</option>
											<option value="44 Lac">44 Lac</option>
											<option value="45 Lac">45 Lac</option>
											<option value="46 Lac">46 Lac</option>
											<option value="47 Lac">47 Lac</option>
											<option value="48 Lac">48 Lac</option>
											<option value="49 Lac">49 Lac</option>
											<option value="50 Lac">50 Lac</option>
											<option value="50+ Lac">50+ Lac</option>
										</select>

									</div>
									<div class="form-group col-md-6">
										<select class="form-control" name="ctc_tho">
											<option value="0 Thousand">0 Thousand</option>
											<option value="5 Thousands">5 Thousands </option>
											<option value="10 Thousands">10 Thousands</option>
											<option value="15 Thousands">15 Thousands</option>
											<option value="20 Thousands">20 Thousands</option>
											<option value="25 Thousands">25 Thousands</option>
											<option value="30 Thousands">30 Thousands</option>
											<option value="35 Thousands">35 Thousands</option>
											<option value="40 Thousands">40 Thousands</option>
											<option value="45 Thousands">45 Thousands</option>
											<option value="50 Thousands">50 Thousands</option>
											<option value="55 Thousands">55 Thousands</option>
											<option value="60 Thousands">60 Thousands</option>
											<option value="65 Thousands">65 Thousands</option>
											<option value="70 Thousands">70 Thousands</option>
											<option value="75 Thousands">75 Thousands</option>
											<option value="80 Thousands">80 Thousands</option>
											<option value="85 Thousands">85 Thousands</option>
											<option value="90 Thousands">90 Thousands</option>
											<option value="95 Thousands">95 Thousands</option>
											<option value="100 Thousands">100 Thousands</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<label>Expected CTC *</label>
								<div class="row">
									<div class="form-group col-sm-6">
										<select class="form-control" name="exp_lac">
											<option value="0 Lac">0 Lac</option>
											<option value="1 Lac">1 Lac</option>
											<option value="2 Lac">2 Lac</option>
											<option value="3 Lac">3 Lac</option>
											<option value="4 Lac">4 Lac</option>
											<option value="5 Lac">5 Lac</option>
											<option value="6 Lac">6 Lac</option>
											<option value="7 Lac">7 Lac</option>
											<option value="8 Lac">8 Lac</option>
											<option value="9 Lac">9 Lac</option>
											<option value="10 Lac">10 Lac</option>
											<option value="11 Lac">11 Lac</option>
											<option value="12 Lac">12 Lac</option>
											<option value="13 Lac">13 Lac</option>
											<option value="14 Lac">14 Lac</option>
											<option value="15 Lac">15 Lac</option>
											<option value="16 Lac">16 Lac</option>
											<option value="17 Lac">17 Lac</option>
											<option value="18 Lac">18 Lac</option>
											<option value="19 Lac">19 Lac</option>
											<option value="20 Lac">20 Lac</option>
											<option value="21 Lac">21 Lac</option>
											<option value="22 Lac">22 Lac</option>
											<option value="23 Lac">23 Lac</option>
											<option value="24 Lac">24 Lac</option>
											<option value="25 Lac">25 Lac</option>
											<option value="26 Lac">26 Lac</option>
											<option value="27 Lac">27 Lac</option>
											<option value="28 Lac">28 Lac</option>
											<option value="29 Lac">29 Lac</option>
											<option value="30 Lac">30 Lac</option>
											<option value="31 Lac">31 Lac</option>
											<option value="32 Lac">32 Lac</option>
											<option value="33 Lac">33 Lac</option>
											<option value="34 Lac">34 Lac</option>
											<option value="35 Lac">35 Lac</option>
											<option value="36 Lac">36 Lac</option>
											<option value="37 Lac">37 Lac</option>
											<option value="38 Lac">38 Lac</option>
											<option value="39 Lac">39 Lac</option>
											<option value="40 Lac">40 Lac</option>
											<option value="41 Lac">41 Lac</option>
											<option value="42 Lac">42 Lac</option>
											<option value="43 Lac">43 Lac</option>
											<option value="44 Lac">44 Lac</option>
											<option value="45 Lac">45 Lac</option>
											<option value="46 Lac">46 Lac</option>
											<option value="47 Lac">47 Lac</option>
											<option value="48 Lac">48 Lac</option>
											<option value="49 Lac">49 Lac</option>
											<option value="50 Lac">50 Lac</option>
											<option value="50+ Lac">50+ Lac</option>
										</select>
									</div>
									<div class="form-group col-sm-6">
										<select class="form-control" name="exp_tho">
											<option value="0 Thousand">0 Thousand</option>
											<option value="5 Thousands">5 Thousands </option>
											<option value="10 Thousands">10 Thousands</option>
											<option value="15 Thousands">15 Thousands</option>
											<option value="20 Thousands">20 Thousands</option>
											<option value="25 Thousands">25 Thousands</option>
											<option value="30 Thousands">30 Thousands</option>
											<option value="35 Thousands">35 Thousands</option>
											<option value="40 Thousands">40 Thousands</option>
											<option value="45 Thousands">45 Thousands</option>
											<option value="50 Thousands">50 Thousands</option>
											<option value="55 Thousands">55 Thousands</option>
											<option value="60 Thousands">60 Thousands</option>
											<option value="65 Thousands">65 Thousands</option>
											<option value="70 Thousands">70 Thousands</option>
											<option value="75 Thousands">75 Thousands</option>
											<option value="80 Thousands">80 Thousands</option>
											<option value="85 Thousands">85 Thousands</option>
											<option value="90 Thousands">90 Thousands</option>
											<option value="95 Thousands">95 Thousands</option>
											<option value="100 Thousands">100 Thousands</option>
										</select>
									</div>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Notice Period *</label>
									<select class="form-control" name="no_period">
										<option value="">-- Please select --</option>
										<option value="15 days">15 Days</option>
										<option value="1 Month">1 Month</option>
										<option value="2 Month">2 Month</option>
										<option value="3 Month">3 Month</option>
										<option value="Already In Notice Period">Already In Notice Period</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label> Location <span class="required"> </span></label>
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
							<div class="col-md-6">
								<div class="form-group">
									<label><b>File Format pdf, word -200KB max</b></label>
									<input type="file" name="resume" class=" btn btn-primary" required placeholder="Upload Your CV">
								</div>
							</div>
						</div>
						<button id="submit" type="submit" value="submit" class="btn btn-primary">Submit</button>
					</form>
				</div>
			</div><!-- Row -->
		</div><!-- Container -->
	</section>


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
</body>

</html>