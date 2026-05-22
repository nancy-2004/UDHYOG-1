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
$stmt = $conn->prepare("SELECT resume_credits, name, is_paid,is_unlimited,plan_credits FROM company WHERE id_company = ?");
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
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<!-- Chosen CSS -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css" />
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

	<!-- Chosen JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
	<link href="js/multiselect/jquery.multiselect.css" rel="stylesheet" type="text/css">
	<!--
			CSS
			============================================= -->
	<link rel="stylesheet" href="css/linearicons.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/magnific-popup.css">
	<link rel="stylesheet" href="css/nice-select.css">
	<link rel="stylesheet" href="css/animate.min.css">
	<script src="js/jquery.magnific-popup.min.js"></script>
	<link rel="stylesheet"
		href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
	<link rel="stylesheet" href="css/main.css">
	<link rel="stylesheet" href="css/jobpost.css">
	<link rel="stylesheet" href="css/index.css">

	<link href="js/bootstrap-tagsinput/bootstrap-tagsinput.css" rel="stylesheet">
	<script src="js/tinymce/tinymce.min.js"></script>
	<script src="js/tinymce/placeholder/plugin.js"></script>
	<link href="../css/style.css" rel="stylesheet">
	<link href="../css/theme.css" rel="stylesheet">
	<script>
		tinymce.PluginManager.add('placeholder', function(editor) {
			editor.on('init', function() {
				var label = new Label;
				onBlur();
				tinymce.DOM.bind(label.el, 'click', onFocus);
				editor.on('focus', onFocus);
				editor.on('blur', onBlur);
				editor.on('change', onBlur);
				editor.on('setContent', onBlur);

				function onFocus() {
					if (!editor.settings.readonly === true) {
						label.hide();
					}
					editor.execCommand('mceFocus', false);
				}

				function onBlur() {
					if (editor.getContent() == '') {
						label.show();
					} else {
						label.hide();
					}
				}
			});
			var Label = function() {
				var placeholder_text = editor.getElement().getAttribute("placeholder") || editor.settings.placeholder;
				var placeholder_attrs = editor.settings.placeholder_attrs || {
					style: {
						position: 'absolute',
						top: '2px',
						left: 0,
						color: '#aaaaaa',
						padding: '.25%',
						margin: '5px',
						width: '80%',
						'font-size': '17px !important;',
						overflow: 'hidden',
						'white-space': 'pre-wrap'
					}
				};
				var contentAreaContainer = editor.getContentAreaContainer();
				tinymce.DOM.setStyle(contentAreaContainer, 'position', 'relative');
				this.el = tinymce.DOM.add(contentAreaContainer, "label", placeholder_attrs, placeholder_text);
			}
			Label.prototype.hide = function() {
				tinymce.DOM.setStyle(this.el, 'display', 'none');
			}
			Label.prototype.show = function() {
				tinymce.DOM.setStyle(this.el, 'display', '');
			}
		});

		tinymce.init({
			selector: ".EditorControl",
			menubar: false,
			plugins: "lists",
			toolbar: "bold italic | bullist numlist",
			branding: false,
			statusbar: false,
			height: 250,

			setup: function(editor) {

				const maxChars = 500;

				function enforceLimit() {

					let text = editor.getContent({
						format: "text"
					});

					if (text.length > maxChars) {

						let trimmed = text.substring(0, maxChars);

						editor.setContent(trimmed);
						editor.selection.select(editor.getBody(), true);
						editor.selection.collapse(false);
					}

					document.getElementById("charCount").innerText =
						Math.min(text.length, maxChars) + " / " + maxChars;
				}

				editor.on("input", enforceLimit);
				editor.on("keyup", enforceLimit);
				editor.on("paste", function() {
					setTimeout(enforceLimit, 50);
				});

			}
		});
	</script>
	<style>
		.ms-options-wrap > .ms-options > ul input[type="checkbox"] {
    left: 4px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    position: absolute !important;
    margin: 0 !important;
}

.ms-options-wrap > .ms-options > ul label {
    padding: 6px 8px 6px 28px !important;
    display: flex !important;
    align-items: center !important;
    position: relative !important;
    margin: 1px 0;
    font-family: inherit;
    color: #000;
	font-size:12px;
}

		.ms-options-wrap>.ms-options>ul label:hover {
			background-color: #035190;
			color: #fff;
		}

		.ms-options-wrap>.ms-options>ul>li.optgroup+li.optgroup {
			border-top: 1px solid #fff;
		}

		.ms-options-wrap>.ms-options>ul>li.optgroup .label {

			padding: 3px 0px 0 7px;
			background: burlywood;
			color: black;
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

		.single-blog ul li {
			padding: 8px;
		}

		.sidebar .single-slidebar h3 {
			margin-bottom: 20px;
			background: #00c0ef;
			color: #fff;
			text-align: center;
			font-size: 18px;
			padding: 10px;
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

		.test {
			background: #00c0ef;
		}

		.section-gap {
			padding: 50px 20px !important;
		}

		.sidebar .single-slidebar {
			background: none !important;
			padding: 0px !important;
		}

		.post-list .single-post {
			background: none;
			padding: 0px;
		}

		select.form-control:not([size]):not([multiple]) {
			height: auto !important;
		}


		.chosen-container {
			width: 100% !important;
		}

		.no-arrow>a::before {
			display: none !important;
		}

		/* Container */
		.skills-container {
			border: 1px solid #dcdcdc;
			border-radius: 8px;
			padding: 8px;
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			min-height: 48px;
			transition: 0.3s;
			background: #fff;
		}

		.skills-container:focus-within {
			border-color: #0d6efd;
			box-shadow: 0 0 0 2px rgba(13, 110, 253, .15);
		}

		/* Input */
		.skills-input {
			border: none;
			outline: none;
			flex: 1;
			min-width: 150px;
			font-size: 14px;
			padding: 6px;
		}

		/* Tags wrapper */
		.tags-wrapper {
			display: flex;
			flex-wrap: wrap;
		}

		/* Individual Tag */
		.skill-tag {
			background: #eef4ff;
			color: #0d6efd;
			padding: 6px 12px;
			border-radius: 20px;
			margin: 4px;
			font-size: 13px;
			display: flex;
			align-items: center;
			font-weight: 500;
			transition: 0.2s;
		}

		.skill-tag:hover {
			background: #dbe8ff;
		}

		/* Remove button */
		.skill-tag span {
			margin-left: 8px;
			cursor: pointer;
			font-weight: bold;
			font-size: 20px;
		}

		/* Dropdown */
		.skills-dropdown {
			position: absolute;
			background: #fff;
			width: 100%;
			border-radius: 6px;
			margin-top: 5px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
			z-index: 1000;
		}

		.skill-tag {
			display: inline-block;
			padding: 6px 10px;
			margin: 5px;
			background: #f1f1f1;
			border-radius: 20px;
		}

		/* .important-star {
			margin-left: 8px;
			cursor: pointer;
			color: gold;
			font-size: 16px;
		} */

		.remove-skill {
			margin-left: 6px;
			cursor: pointer;
			color: red;
		}

		.important-star {
			font-size: 30px;
			margin-left: 8px;
			cursor: pointer;
			color: #bbb;
			transition: 0.2s ease;
		}

		.important-star:hover {
			transform: scale(1.2);
			/* hover zoom effect */
		}

		.important-star.active {
			color: #00c0ef;
			/* selected color */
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
		.suggest-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 20px;
    border: 1.5px solid #a0bfef;
    background: #fff;
    color: #1a4faa;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    user-select: none;
}
.suggest-pill:hover {
    background: #e8f0fe;
    border-color: #0d6efd;
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(13,110,253,0.15);
}
.suggest-pill.added {
    background: #e8f0fe;
    border-color: #0d6efd;
    color: #0d6efd;
    opacity: 0.5;
    pointer-events: none;
}
.suggest-pill .pill-plus {
    font-size: 15px;
    font-weight: bold;
    color: #0d6efd;
}
	</style>

	<!-- Modern UI Enhancements -->
	<link href="../css/modern-ui-enhancements.css" rel="stylesheet">
	<link href="../css/loading-screen.css" rel="stylesheet">
	<link href="css/credits-widget.css" rel="stylesheet">
</head>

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
				<div class="col-lg-3 col-md-3 col-sm-3 sidebar">
					<div class="single-slidebar">
						<ul class="cat-list card hover-lift">
							<li><a class="justify-content-between d-flex" href="index.php">
									<p class="address"><span class="fa fa-bars"></span> &nbsp; Dashboard</p>
								</a></li>
							<li><a class="justify-content-between d-flex" href="edit-company.php">
									<p class="address"><span class="fa fa-edit"></span>&nbsp; Edit Profile</p>
								</a></li>
							<li><a class="justify-content-between d-flex active-one" href="create-job-post.php">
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
				<div class="col-lg-6 post-list">
					<div class="single-post">
						<div class="card hover-lift">
							<div class="header mb-20">
								<h2>Create Job Post </h2>
							</div>
							<form action="addpost.php" method="post" role="form" autocomplete="on">
								<input type="hidden" id="mcqRawData" name="mcq_raw">
								<?php
								$sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
								$result = $conn->query($sql);
								if ($result->num_rows > 0) {
									while ($row = $result->fetch_assoc()) {
								?>

										<div class="form-group">
											<div class="form-line">
												<input class="form-control" type="text" id="jobtitle" name="jobtitle" placeholder="Job Title" autocomplete="off">
												<div id="jobtitle_list"></div>
												<span id="error_jobtitle" class="text-danger"></span>
											</div>
										</div>
										<div class="form-group">
											<div class="form-line">
												<input class="form-control" id="website" name="website" placeholder="Website">
												<span id="error_website" class="text-danger"></span>
											</div>
										</div>
										<div class="form-group">
											<div class="form-line">
												<input type="hidden" class="form-control" name="email" id="email" placeholder="Email" value="<?php echo $row['email']; ?>">
											</div>
										</div>
										<!--<div class="form-group">										
                                        <div class="form-line">											
                                            <input type="text" class="form-control" id="qualification"  name="qualification" placeholder="Qualification Required">
											<span id="error_qualification" class="text-danger"></span>
                                        </div>
                                    </div>-->
										<div class="form-group">
											<label>Specify UG/PG Qualifications</label>
											<div class="form-line">
												<select class=" form-control" multiple id="langOpt2" name="qualification[]">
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
														<option value="B.Tech/B.E - Apparel Technology">B.Tech/B.E - Apparel Technology</option>
														<option value="B.Tech/B.E - Applied Electronics And Instrumentation">B.Tech/B.E - Applied Electronics And Instrumentation</option>
														<option value="B.Tech/B.E - Artificial Intelligence">B.Tech/B.E - Artificial Intelligence</option>
														<option value="B.Tech/B.E - Artificial Intelligence And Data Science">B.Tech/B.E - Artificial Intelligence And Data Science</option>
														<option value="B.Tech/B.E - Artificial Intelligence And Machine Learning">B.Tech/B.E - Artificial Intelligence And Machine Learning</option>
														<option value="B.Tech/B.E - Aviation Technology">B.Tech/B.E - Aviation Technology</option>
														<option value="B.Tech/B.E - Bio-Chemistry/Bio-Technology">B.Tech/B.E - Bio-Chemistry/Bio-Technology</option>
														<option value="B.Tech/B.E - Bioinformatics">B.Tech/B.E - Bioinformatics</option>
														<option value="B.Tech/B.E - Biomedical Engineering">B.Tech/B.E - Biomedical Engineering</option>
														<option value="B.Tech/B.E - Ceramics">B.Tech/B.E - Ceramics</option>
														<option value="B.Tech/B.E - Chemical">B.Tech/B.E - Chemical</option>
														<option value="B.Tech/B.E - Civil">B.Tech/B.E - Civil</option>
														<option value="B.Tech/B.E - Computer Science and Engineering (CSE)">B.Tech/B.E - Computer Science and Engineering (CSE)</option>
														<option value="B.Tech/B.E - Computer Science and Business System">B.Tech/B.E - Computer Science and Business System</option>
														<option value="B.Tech/B.E - Cyber Security">B.Tech/B.E - Cyber Security</option>
														<option value="B.Tech/B.E - Dairy Technology">B.Tech/B.E - Dairy Technology</option>
														<option value="B.Tech/B.E - Data Science">B.Tech/B.E - Data Science</option>
														<option value="B.Tech/B.E - Electrical">B.Tech/B.E - Electrical</option>
														<option value="B.Tech/B.E - Electrical and Electronics Engineering (EEE)">B.Tech/B.E - Electrical and Electronics Engineering (EEE)</option>
														<option value="B.Tech/B.E - Electronics">B.Tech/B.E - Electronics</option>
														<option value="B.Tech/B.E - Electronics and Communication Engineering (ECE)">B.Tech/B.E - Electronics and Communication Engineering (ECE)</option>
														<option value="B.Tech/B.E - Electronics And Computer Engineering">B.Tech/B.E - Electronics And Computer Engineering</option>
														<option value="B.Tech/B.E - Electronics And Instrumentation Engineering">B.Tech/B.E - Electronics And Instrumentation Engineering</option>
														<option value="B.Tech/B.E - Electronics and Telecommunication Engineering">B.Tech/B.E - Electronics and Telecommunication Engineering</option>
														<option value="B.Tech/B.E - Energy and Power Engineering">B.Tech/B.E - Energy and Power Engineering</option>
														<option value="B.Tech/B.E - Engineering Physics">B.Tech/B.E - Engineering Physics</option>
														<option value="B.Tech/B.E - Environmental Engineering">B.Tech/B.E - Environmental Engineering</option>
														<option value="B.Tech/B.E - Fashion Technology">B.Tech/B.E - Fashion Technology</option>
														<option value="B.Tech/B.E - Food Technology">B.Tech/B.E - Food Technology</option>
														<option value="B.Tech/B.E - Geoinformatics">B.Tech/B.E - Geoinformatics</option>
														<option value="B.Tech/B.E - Information Science">B.Tech/B.E - Information Science</option>
														<option value="B.Tech/B.E - Information Technology">B.Tech/B.E - Information Technology</option>
														<option value="B.Tech/B.E - Instrumentation and Control Engineering">B.Tech/B.E - Instrumentation and Control Engineering</option>
														<option value="B.Tech/B.E - Leather Technology">B.Tech/B.E - Leather Technology</option>
														<option value="B.Tech/B.E - Manufacturing Engineering">B.Tech/B.E - Manufacturing Engineering</option>
														<option value="B.Tech/B.E - Marine Engineering">B.Tech/B.E - Marine Engineering</option>
														<option value="B.Tech/B.E - Materials Science And Engineering">B.Tech/B.E - Materials Science And Engineering</option>
														<option value="B.Tech/B.E - Mechanical Engineering">B.Tech/B.E - Mechanical Engineering</option>
														<option value="B.Tech/B.E - Mechatronics">B.Tech/B.E - Mechatronics</option>
														<option value="B.Tech/B.E - Medical Electronics">B.Tech/B.E - Medical Electronics</option>
														<option value="B.Tech/B.E - Metallurgical Engineering">B.Tech/B.E - Metallurgical Engineering</option>
														<option value="B.Tech/B.E - Mineral Engineering">B.Tech/B.E - Mineral Engineering</option>
														<option value="B.Tech/B.E - Mining Engineering">B.Tech/B.E - Mining Engineering</option>
														<option value="B.Tech/B.E - Nuclear Engineering">B.Tech/B.E - Nuclear Engineering</option>
														<option value="B.Tech/B.E - Paint and Oil Technology">B.Tech/B.E - Paint and Oil Technology</option>
														<option value="B.Tech/B.E - Petroleum Engineering">B.Tech/B.E - Petroleum Engineering</option>
														<option value="B.Tech/B.E - Pharmaceutical Technology">B.Tech/B.E - Pharmaceutical Technology</option>
														<option value="B.Tech/B.E - Plastics Technology">B.Tech/B.E - Plastics Technology</option>
														<option value="B.Tech/B.E - Printing Technology">B.Tech/B.E - Printing Technology</option>
														<option value="B.Tech/B.E - Production and Industrial Engineering">B.Tech/B.E - Production and Industrial Engineering</option>
														<option value="B.Tech/B.E - Robotics and Automation Engineering">B.Tech/B.E - Robotics and Automation Engineering</option>
														<option value="B.Tech/B.E - Rubber And Plastics Technology">B.Tech/B.E - Rubber And Plastics Technology</option>
														<option value="B.Tech/B.E - Textile Engineering">B.Tech/B.E - Textile Engineering</option>
														<option value="B.Tech/B.E - Other Specialization">B.Tech/B.E - Other Specialization</option>
													</optgroup>
													<optgroup label="B.U.M.S - Specialization">
														<option value="B.U.M.S - Any Specialization">B.U.M.S - Any Specialization</option>
														<option value="B.U.M.S - Unani Medicine">B.U.M.S - Unani Medicine</option>
														<option value="B.U.M.S - Other">B.U.M.S - Other</option>
													</optgroup>
													<optgroup label="BAMS - Specialization">
														<option value="BAMS - Any Specialization">BAMS - Any Specialization</option>
														<option value="BAMS - Ayurveda">BAMS - Ayurveda</option>
														<option value="BAMS - Other">BAMS - Other</option>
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
													<optgroup label="BVSC - Specialization">
														<option value="BVSC - Veterinary Science">BVSC - Veterinary Science</option>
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
														<option value="Diploma - Export/Import">Diploma - Export/Import</option>
														<option value="Diploma - Fashion Designing/Other Designing">Diploma - Fashion Designing/Other Designing</option>
														<option value="Diploma - Graphic/ Web Designing">Diploma - Graphic/ Web Designing</option>
														<option value="Diploma - Hotel Management">Diploma - Hotel Management</option>
														<option value="Diploma - Insurance">Diploma - Insurance</option>
														<option value="Diploma - Management">Diploma - Management</option>
														<option value="Diploma - Mechanical">Diploma - Mechanical</option>
														<option value="Diploma - Tourism">Diploma - Tourism</option>
														<option value="Diploma - Visual Arts">Diploma - Visual Arts</option>
														<option value="Diploma - Vocational Course">Diploma - Vocational Course</option>
														<option value="Diploma - Other Specialization">Diploma - Other Specialization</option>
													</optgroup>
													<optgroup label="MBBS - Specialization">
														<option value="MBBS - Medicine">MBBS - Medicine</option>
													</optgroup>

													<optgroup label="LLB - Specialization">
														<option value="LLB - Law">LLB - Law</option>
													</optgroup>
													<optgroup label="BFA  - Specialization">
														<option value="BFA - Any Specialization">BFA - Any Specialization</option>
														<option value="BFA - Art History">BFA - Art History</option>
														<option value="BFA - Painting">BFA - Painting</option>
														<option value="BFA - Printmaking">BFA - Printmaking</option>
														<option value="BFA - Sculpture">BFA - Sculpture</option>
														<option value="BFA - Visual Communication">BFA - Visual Communication</option>
														<option value="BFA - Other">BFA - Other</option>
													</optgroup>
													<optgroup label="Other - Specialization">
														<option value="Other Graduate Specialization">Other Graduate Specialization</option>
													</optgroup>
													<optgroup label="MBA/PGDM Specialization">
														<option value="MBA/PGDM - Any Specialization">MBA/PGDM -Any Specialization</option>
														<option value="MBA/PGDM - Hospitality Management">MBA/PGDM - Hospitality Management</option>
														<option value="MBA/PGDM - Advertising/Mass Communication">MBA/PGDM - Advertising/Mass Communication</option>
														<option value="MBA/PGDM - Finance">MBA/PGDM - Finance</option>
														<option value="MBA/PGDM - HR/Industrial Relations">MBA/PGDM - HR/Industrial Relations</option>
														<option value="MBA/PGDM - Information Technology">MBA/PGDM - Information Technology</option>
														<option value="MBA/PGDM - International Business">MBA/PGDM - International Business</option>
														<option value="MBA/PGDM - Marketing">MBA/PGDM - Marketing</option>
														<option value="MBA/PGDM - Systems">MBA/PGDM - Systems</option>
														<option value="MBA/PGDM - Other Management">MBA/PGDM - Other Management</option>
													</optgroup>
													<optgroup label="M.Tech Specialization">
														<option value="M.Tech - Any Specialization">M.Tech - Any Specialization</option>
														<option value="M.Tech - Agriculture">M.Tech - Agriculture</option>
														<option value="M.Tech - Automobile">M.Tech - Automobile</option>
														<option value="M.Tech - Aviation">M.Tech - Aviation</option>
														<option value="M.Tech - Bio-Chemistry/Bio-Technology">M.Tech - Bio-Chemistry/Bio-Technology</option>
														<option value="M.Tech - Biomedical">M.Tech - Biomedical</option>
														<option value="M.Tech - Ceramics">M.Tech - Ceramics</option>
														<option value="M.Tech - Chemical">M.Tech - Chemical</option>
														<option value="M.Tech - Civil">M.Tech - Civil</option>
														<option value="M.Tech - Computers">M.Tech - Computers</option>
														<option value="M.Tech - Electrical">M.Tech - Electrical</option>
														<option value="M.Tech - Electronics/Telecommunication">M.Tech - Electronics/Telecommunication</option>
														<option value="M.Tech - Energy">M.Tech - Energy</option>
														<option value="M.Tech - Environmental">M.Tech - Environmental</option>
														<option value="M.Tech - Instrumentation">M.Tech - Instrumentation</option>
														<option value="M.Tech - Marine">M.Tech - Marine</option>
														<option value="M.Tech - Mechanical">M.Tech - Mechanical</option>
														<option value="M.Tech - Metallurgy">M.Tech - Metallurgy</option>
														<option value="M.Tech - Mineral">M.Tech - Mineral</option>
														<option value="M.Tech - Mining">M.Tech - Mining</option>
														<option value="M.Tech - Nuclear">M.Tech - Nuclear</option>
														<option value="M.Tech - Paint/Oil">M.Tech - Paint/Oil</option>
														<option value="M.Tech - Petroleum">M.Tech - Petroleum</option>
														<option value="M.Tech - Plastics">M.Tech - Plastics</option>
														<option value="M.Tech - Production/Industrial">M.Tech - Production/Industrial</option>
														<option value="M.Tech - Textile">M.Tech - Textile</option>
														<option value="M.Tech - Other Engineering">M.Tech - Other Engineering</option>
													</optgroup>
													<optgroup label="MCA Specialization">
														<option value="MCA - Computers">MCA - Computers</option>
													</optgroup>
													<optgroup label="M.Sc Specialization">
														<option value="M.Sc - Any Specialization">M.Sc - Any Specialization</option>
														<option value="M.Sc - Aerospace Engineering">M.Sc - Aerospace Engineering</option>
														<option value="M.Sc - Astronautical Engineering">M.Sc - Astronautical Engineering</option>
														<option value="M.Sc - Agriculture">M.Sc - Agriculture</option>
														<option value="M.Sc - Anthropology">M.Sc - Anthropology</option>
														<option value="M.Sc - Bio-Chemistry">M.Sc - Bio-Chemistry</option>
														<option value="M.Sc - Biology">M.Sc - Biology</option>
														<option value="M.Sc - Botany">M.Sc - Botany</option>
														<option value="M.Sc - Biotechnology">M.Sc - Biotechnology</option>
														<option value="M.Sc - Chemical Engineering &amp; Materials Science">M.Sc - Chemical Engineering &amp; Materials Science</option>
														<option value="M.Sc - Civil &amp; Environmental Engineering">M.Sc - Civil &amp; Environmental Engineering</option>
														<option value="M.Sc - Cyber Security Engineering">M.Sc - Cyber Security Engineering</option>
														<option value="M.Sc - Chemistry">M.Sc - Chemistry</option>
														<option value="M.Sc - Computers">M.Sc - Computers</option>
														<option value="M.Sc - Dairy Technology">M.Sc - Dairy Technology</option>
														<option value="M.Sc - Data Informatics">M.Sc - Data Informatics</option>
														<option value="M.Sc - Electrical Engineering">M.Sc - Electrical Engineering</option>
														<option value="M.Sc - Electronics &amp; Embedded Technology">M.Sc - Electronics &amp; Embedded Technology</option>
														<option value="M.Sc - Electronics">M.Sc - Electronics</option>
														<option value="M.Sc - Environmental science">M.Sc - Environmental science</option>
														<option value="M.Sc - Food Technology">M.Sc - Food Technology</option>
														<option value="M.Sc - Geology">M.Sc - Geology</option>
														<option value="M.Sc - Home science">M.Sc - Home science</option>
														<option value="M.Sc - Hospitality Administration">M.Sc - Hospitality Administration</option>
														<option value="M.Sc - Industrial &amp; Systems Engineering">M.Sc - Industrial &amp; Systems Engineering</option>
														<option value="M.Sc - Marine Engineering">M.Sc - Marine Engineering</option>
														<option value="M.Sc - Maths">M.Sc - Maths</option>
														<option value="M.Sc - Mechanical Engineering">M.Sc - Mechanical Engineering</option>
														<option value="M.Sc - Mechatronics">M.Sc - Mechatronics</option>
														<option value="M.Sc - Microbiology">M.Sc - Microbiology</option>
														<option value="M.Sc - Nursing">M.Sc - Nursing</option>
														<option value="M.Sc - Optometry">M.Sc - Optometry</option>
														<option value="M.Sc - Organic Chemistry">M.Sc - Organic Chemistry</option>
														<option value="M.Sc - Petroleum Engineering">M.Sc - Petroleum Engineering</option>
														<option value="M.Sc - Physics">M.Sc - Physics</option>
														<option value="M.Sc - Statistics">M.Sc - Statistics</option>
														<option value="M.Sc - Systems Architecting and Engineering">M.Sc - Systems Architecting and Engineering</option>
														<option value="M.Sc - Veterinary Science">M.Sc - Veterinary Science</option>
														<option value="M.Sc - Zoology">M.Sc - Zoology</option>
														<option value="M.Sc - Other">M.Sc - Other</option>
													</optgroup>
													<optgroup label="Any PG Couse">
														<option value="Any PG Couse - Any Specialization">Any PG Couse - Any Specialization</option>
													</optgroup>
													<optgroup label="Post Graduation Not Required">
														<option value="Post Graduation  - None">Post Graduation - None</option>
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
													<optgroup label="DM Specialization">
														<option value="DM - Any Specialization">DM - Any Specialization</option>
														<option value="DM - Cardiac -Anaes">DM - Cardiac -Anaes</option>
														<option value="DM - Cardiology">DM - Cardiology</option>
														<option value="DM - Child &amp; Adolescent Psychiatry">DM - Child &amp; Adolescent Psychiatry</option>
														<option value="DM - Clinical Haematology">DM - Clinical Haematology</option>
														<option value="DM - Clinical Immunology">DM - Clinical Immunology</option>
														<option value="DM - Clinical Pharmacology">DM - Clinical Pharmacology</option>
														<option value="DM - Critical Care Medicine">DM - Critical Care Medicine</option>
														<option value="DM - Endocrinology">DM - Endocrinology</option>
														<option value="DM - Gastroenterology">DM - Gastroenterology</option>
														<option value="DM - Geriatric Mental Health">DM - Geriatric Mental Health</option>
														<option value="DM - Haematology Pathology">DM - Haematology Pathology</option>
														<option value="DM - Hepatology">DM - Hepatology</option>
														<option value="DM - Immunology">DM - Immunology</option>
														<option value="DM - Infectious Diseases">DM - Infectious Diseases</option>
														<option value="DM - Medical Genetics">DM - Medical Genetics</option>
														<option value="DM - Neonatology">DM - Neonatology</option>
														<option value="DM - Nephrology">DM - Nephrology</option>
														<option value="DM - Neuro Anaesthesia">DM - Neuro Anaesthesia</option>
														<option value="DM - Neuro Radiology">DM - Neuro Radiology</option>
														<option value="DM - Neurology">DM - Neurology</option>
														<option value="DM - Oncology">DM - Oncology</option>
														<option value="DM - Organ Transplant Anaesthesia &amp; Critical Care">DM - Organ Transplant Anaesthesia &amp; Critical Care</option>
														<option value="DM - Pediatric Cardiology">DM - Pediatric Cardiology</option>
														<option value="DM - Pediatric Gastroenterology">DM - Pediatric Gastroenterology</option>
														<option value="DM - Pediatric Anaesthesia">DM - Pediatric Anaesthesia</option>
														<option value="DM - Pediatric Hepatology">DM - Pediatric Hepatology</option>
														<option value="DM - Pediatric Nephrology">DM - Pediatric Nephrology</option>
														<option value="DM - Pediatric Oncology">DM - Pediatric Oncology</option>
														<option value="DM - Pulmonary Med. &amp; Critical Care Med.">DM - Pulmonary Med. &amp; Critical Care Med.</option>
														<option value="DM - Pulmonary Medicine">DM - Pulmonary Medicine</option>
														<option value="DM - Reproductive Medicine">DM - Reproductive Medicine</option>
														<option value="DM - Rheumatology">DM - Rheumatology</option>
														<option value="DM - Virology">DM - Virology</option>
														<option value="DM - Other">DM - Other</option>
													</optgroup>
													<optgroup label="ICWA Specialization">
														<option value="ICWA - ICWA (CMA)">ICWA - ICWA (CMA)</option>
													</optgroup>
													<optgroup label="Integrated PG Specialization">
														<option value="Integrated PG - Any Specialization ">Integrated PG - Any Specialization</option>
														<option value="Integrated PG - Journalism / Mass Communication">Integrated PG - Journalism / Mass Communication</option>
														<option value="Integrated PG - Management">Integrated PG - Management</option>
														<option value="Integrated PG - PR/ Advertising">Integrated PG - PR/ Advertising</option>
														<option value="Integrated PG - Tourism">Integrated PG - Tourism</option>
														<option value="Integrated PG - Other">Integrated PG - Other</option>
													</optgroup>
													<optgroup label="LLM Specialization">
														<option value="LLM - ">LLM - Law</option>
													</optgroup>
													<optgroup label="M.A Specialization">
														<option value="M.A - Any Specialization">M.A - Any Specialization</option>
														<option value="M.A - Anthropology">M.A - Anthropology</option>
														<option value="M.A - Arts &amp; Humanities">M.A - Arts &amp; Humanities</option>
														<option value="M.A - Communication">M.A - Communication</option>
														<option value="M.A - Economics">M.A - Economics</option>
														<option value="M.A - English">M.A - English</option>
														<option value="M.A - Film">M.A - Film</option>
														<option value="M.A - Fine arts">M.A - Fine arts</option>
														<option value="M.A - Hindi">M.A - Hindi</option>
														<option value="M.A - History">M.A - History</option>
														<option value="M.A - Journalism">M.A - Journalism</option>
														<option value="M.A - Maths">M.A - Maths</option>
														<option value="M.A - Political Science">M.A - Political Science</option>
														<option value="M.A - PR/ Advertising">M.A - PR/ Advertising</option>
														<option value="M.A - Psychology">M.A - Psychology</option>
														<option value="M.A - Sociology">M.A - Sociology</option>
														<option value="M.A - Statistics">M.A - Statistics</option>
														<option value="M.A - Other">M.A - Other</option>
													</optgroup>
													<optgroup label="M.Arch Specialization">
														<option value="M.Arch - Architecture">M.Arch - Architecture</option>
													</optgroup>
													<optgroup label="M.Ch Specialization">
														<option value="M.Ch - Any Specialization ">M.Ch - Any Specialization</option>
														<option value="M.Ch - Burns &amp; Plastic Surgery">M.Ch - Burns &amp; Plastic Surgery</option>
														<option value="M.Ch - Cardio Thoracic and Vascular Surgery">M.Ch - Cardio Thoracic and Vascular Surgery</option>
														<option value="M.Ch - Cardio Thoracic Surgery">M.Ch - Cardio Thoracic Surgery</option>
														<option value="M.Ch - Endocrine Surgery">M.Ch - Endocrine Surgery</option>
														<option value="M.Ch - Gynaecological Oncology">M.Ch - Gynaecological Oncology</option>
														<option value="M.Ch - Hand &amp; Micro Surgery">M.Ch - Hand &amp; Micro Surgery</option>
														<option value="M.Ch - Hand Surgery">M.Ch - Hand Surgery</option>
														<option value="M.Ch - Hepato Pancreato Biliary Surgery">M.Ch - Hepato Pancreato Biliary Surgery</option>
														<option value="M.Ch - Neuro Surgery">M.Ch - Neuro Surgery</option>
														<option value="M.Ch - Oncology">M.Ch - Oncology</option>
														<option value="M.Ch - Pediatric Cardio-Thoracic Vascular Surgery">M.Ch - Pediatric Cardio-Thoracic Vascular Surgery</option>
														<option value="M.Ch - Pediatric Surgery">M.Ch - Pediatric Surgery</option>
														<option value="M.Ch - Plastic &amp; Reconstructive Surgery">M.Ch - Plastic &amp; Reconstructive Surgery</option>
														<option value="M.Ch - Plastic Surgery">M.Ch - Plastic Surgery</option>
														<option value="M.Ch - Surgical Gastroenterology/G.I. Surgery">M.Ch - Surgical Gastroenterology/G.I. Surgery</option>
														<option value="M.Ch - Surgical Oncology">M.Ch - Surgical Oncology</option>
														<option value="M.Ch - Thoracic Surgery">M.Ch - Thoracic Surgery</option>
														<option value="M.Ch - Urology">M.Ch - Urology</option>
														<option value="M.Ch - Urology/Genito -Urinary Surgery">M.Ch - Urology/Genito -Urinary Surgery</option>
														<option value="M.Ch - Vascular Surgery">M.Ch - Vascular Surgery</option>
														<option value="M.Ch - Other">M.Ch - Other</option>
													</optgroup>
													<optgroup label="M.Com Specialization">
														<option value="M.Com - ">M.Com -Commerce</option>
													</optgroup>
													<optgroup label="M.Des. Specialization">
														<option value="M.Des. - Any Specialization">M.Des. - Any Specialization</option>
														<option value="M.Des. - Animation Film Design">M.Des. - Animation Film Design</option>
														<option value="M.Des. - Apparel Design">M.Des. - Apparel Design</option>
														<option value="M.Des. - Ceramic &amp; Glass Design">M.Des. - Ceramic &amp; Glass Design</option>
														<option value="M.Des. - Design for Retail Experience">M.Des. - Design for Retail Experience</option>
														<option value="M.Des. - Digital Game Design">M.Des. - Digital Game Design</option>
														<option value="M.Des. - Film and Video Communication">M.Des. - Film and Video Communication</option>
														<option value="M.Des. - Furniture Design">M.Des. - Furniture Design</option>
														<option value="M.Des. - Graphic Design">M.Des. - Graphic Design</option>
														<option value="M.Des. - Information Design">M.Des. - Information Design</option>
														<option value="M.Des. - Interaction Design">M.Des. - Interaction Design</option>
														<option value="M.Des. - Lifestyle Accessory Design">M.Des. - Lifestyle Accessory Design</option>
														<option value="M.Des. - New Media Design">M.Des. - New Media Design</option>
														<option value="M.Des. - Photography Design">M.Des. - Photography Design</option>
														<option value="M.Des. - Product Design">M.Des. - Product Design</option>
														<option value="M.Des. - Strategic Design Management">M.Des. - Strategic Design Management</option>
														<option value="M.Des. - Textile Design">M.Des. - Textile Design</option>
														<option value="M.Des. - Toy &amp; Game Design">M.Des. - Toy &amp; Game Design</option>
														<option value="M.Des. - Transportation &amp; Automobile Design">M.Des. - Transportation &amp; Automobile Design</option>
														<option value="M.Des. - Universal Design">M.Des. - Universal Design</option>
														<option value="M.Des. - Other">M.Des. - Other</option>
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
													<optgroup label="MFA Specialization">
														<option value="MFA - Any Specialization">MFA - Any Specialization</option>
														<option value="MFA - Printmaking">MFA - Printmaking</option>
														<option value="MFA - Sculpture">MFA - Sculpture</option>
														<option value="MFA - Visual Communication">MFA - Visual Communication</option>
														<option value="MFA - Other">MFA - Other</option>
													</optgroup>
													<optgroup label="M.S/M.D Specialization">
														<option value="M.S/M.D - Any Specialization">M.S/M.D - Any Specialization</option>
														<option value="M.S/M.D - Anaesthesiology">M.S/M.D - Anaesthesiology</option>
														<option value="M.S/M.D - Anatomy">M.S/M.D - Anatomy</option>
														<option value="M.S/M.D - Aviation Medicine/Aerospace Medicine">M.S/M.D - Aviation Medicine/Aerospace Medicine</option>
														<option value="M.S/M.D - Ayurveda">M.S/M.D - Ayurveda</option>
														<option value="M.S/M.D - Bio-Chemistry">M.S/M.D - Bio-Chemistry</option>
														<option value="M.S/M.D - Bio-Physics">M.S/M.D - Bio-Physics</option>
														<option value="M.S/M.D - Blood Banking &amp; Immuno. Haem./Imm. Haem. &amp; Blood Trans.">M.S/M.D - Blood Banking &amp; Immuno. Haem./Imm. Haem. &amp; Blood Trans.</option>
														<option value="M.S/M.D - Cardiology">M.S/M.D - Cardiology</option>
														<option value="M.S/M.D - CCM">M.S/M.D - CCM</option>
														<option value="M.S/M.D - Dermatology">M.S/M.D - Dermatology</option>
														<option value="M.S/M.D - Emergency Medicine">M.S/M.D - Emergency Medicine</option>
														<option value="M.S/M.D - ENT">M.S/M.D - ENT</option>
														<option value="M.S/M.D - Forensic Medicine/Forensic Medicine &amp; Toxicology">M.S/M.D - Forensic Medicine/Forensic Medicine &amp; Toxicology</option>
														<option value="M.S/M.D - General Surgery">M.S/M.D - General Surgery</option>
														<option value="M.S/M.D - Geriatrics">M.S/M.D - Geriatrics</option>
														<option value="M.S/M.D - General Practitioner">M.S/M.D - General Practitioner</option>
														<option value="M.S/M.D - Gyneocology">M.S/M.D - Gyneocology</option>
														<option value="M.S/M.D - Hepatology">M.S/M.D - Hepatology</option>
														<option value="M.S/M.D - Health Administration">M.S/M.D - Health Administration</option>
														<option value="M.S/M.D - Hospital Administration">M.S/M.D - Hospital Administration</option>
														<option value="M.S/M.D - Immunology">M.S/M.D - Immunology</option>
														<option value="M.S/M.D - Lab Medicine">M.S/M.D - Lab Medicine</option>
														<option value="M.S/M.D - Maternity &amp; Child Health">M.S/M.D - Maternity &amp; Child Health</option>
														<option value="M.S/M.D - Medical Genetics">M.S/M.D - Medical Genetics</option>
														<option value="M.S/M.D - Microbiology">M.S/M.D - Microbiology</option>
														<option value="M.S/M.D - Neonatal">M.S/M.D - Neonatal</option>
														<option value="M.S/M.D - Nephrology">M.S/M.D - Nephrology</option>
														<option value="M.S/M.D - Neuro Surgery">M.S/M.D - Neuro Surgery</option>
														<option value="M.S/M.D - Nuclear Medicine">M.S/M.D - Nuclear Medicine</option>
														<option value="M.S/M.D - P.S.M">M.S/M.D - P.S.M</option>
														<option value="M.S/M.D - Palliative Medicine">M.S/M.D - Palliative Medicine</option>
														<option value="M.S/M.D - Pediatrics">M.S/M.D - Pediatrics</option>
														<option value="M.S/M.D - Pharmacology">M.S/M.D - Pharmacology</option>
														<option value="M.S/M.D - Physical Medicine &amp; Rehabilitation">M.S/M.D - Physical Medicine &amp; Rehabilitation</option>
														<option value="M.S/M.D - Psychiatry">M.S/M.D - Psychiatry</option>
														<option value="M.S/M.D - Public Health (Epidemiology)">M.S/M.D - Public Health (Epidemiology)</option>
														<option value="M.S/M.D - Pulmonary Medicine">M.S/M.D - Pulmonary Medicine</option>
														<option value="M.S/M.D - R&amp;D">M.S/M.D - R&amp;D</option>
														<option value="M.S/M.D - Radiotherapy">M.S/M.D - Radiotherapy</option>
														<option value="M.S/M.D - Rheumatology">M.S/M.D - Rheumatology</option>
														<option value="M.S/M.D - Social &amp; Preventive Medicine / Community Medicine">M.S/M.D - Social &amp; Preventive Medicine / Community Medicine</option>
														<option value="M.S/M.D - Sports Medicine">M.S/M.D - Sports Medicine</option>
														<option value="M.S/M.D - Thoracic Medicine">M.S/M.D - Thoracic Medicine</option>
														<option value="M.S/M.D - Traumatology and Surgery">M.S/M.D - Traumatology and Surgery</option>
														<option value="M.S/M.D - Tropical Medicine">M.S/M.D - Tropical Medicine</option>
														<option value="M.S/M.D - Tuberculosis &amp; Respiratory Diseases / Pulmonary Medicine">M.S/M.D - Tuberculosis &amp; Respiratory Diseases / Pulmonary Medicine</option>
														<option value="M.S/M.D - Unani">M.S/M.D - Unani</option>
														<option value="M.S/M.D - Urology">M.S/M.D - Urology</option>
														<option value="M.S/M.D - Obstretrics">M.S/M.D - Obstretrics</option>
														<option value="M.S/M.D - Oncology">M.S/M.D - Oncology</option>
														<option value="M.S/M.D - Opthalmology">M.S/M.D - Opthalmology</option>
														<option value="M.S/M.D - Orthopaedic">M.S/M.D - Orthopaedic</option>
														<option value="M.S/M.D - Pathology">M.S/M.D - Pathology</option>
														<option value="M.S/M.D - psychology">M.S/M.D - psychology</option>
														<option value="M.S/M.D - Radiology">M.S/M.D - Radiology</option>
														<option value="M.S/M.D - Venereology">M.S/M.D - Venereology</option>
														<option value="M.S/M.D - Other">M.S/M.D - Other</option>
													</optgroup>
													<optgroup label="MVSC Specialization">
														<option value="MVSC - Veterinary Science">MVSC - Veterinary Science</option>
													</optgroup>
													<optgroup label="PG Diploma Specialization">
														<option value="PG Diploma - Any Specialization">PG Diploma - Any Specialization</option>
														<option value="PG Diploma - Chemical">PG Diploma - Chemical</option>
														<option value="PG Diploma - Civil">PG Diploma - Civil</option>
														<option value="PG Diploma - Computers">PG Diploma - Computers</option>
														<option value="PG Diploma - Electrical">PG Diploma - Electrical</option>
														<option value="PG Diploma - Electronics">PG Diploma - Electronics</option>
														<option value="PG Diploma - Mechanical">PG Diploma - Mechanical</option>
														<option value="PG Diploma - Other">PG Diploma - Other</option>
													</optgroup>
													<optgroup label="Other Postgraduate Specialization">
														<option value="Other Postgraduate">Other Postgraduate</option>
													</optgroup>
													<optgroup label="Any Doctorate">
														<option value="Any Doctorate - Any Specialization">Any Doctorate- Any Specialization</option>
													</optgroup>
													<optgroup label="Ph.D Specialization">
														<option value="Ph.D - Advertising/Mass Communication">Ph.D - Advertising/Mass Communication</option>
														<option value="Ph.D - Agriculture">Ph.D - Agriculture</option>
														<option value="Ph.D - Anthropology">Ph.D - Anthropology</option>
														<option value="Ph.D - Architecture">Ph.D - Architecture</option>
														<option value="Ph.D - Arts &amp; Humanities">Ph.D - Arts &amp; Humanities</option>
														<option value="Ph.D - Automobile">Ph.D - Automobile</option>
														<option value="Ph.D - Astrophysics">Ph.D - Astrophysics</option>
														<option value="Ph.D - Aviation">Ph.D - Aviation</option>
														<option value="Ph.D - Biophysics">Ph.D - Biophysics</option>
														<option value="Ph.D - Botany">Ph.D - Botany</option>
														<option value="Ph.D - Bio-Chemistry/Bio-Technology">Ph.D - Bio-Chemistry/Bio-Technology</option>
														<option value="Ph.D - Biomedical">Ph.D - Biomedical</option>
														<option value="Ph.D - Biotechnology">Ph.D - Biotechnology</option>
														<option value="Ph.D - Ceramics">Ph.D - Ceramics</option>
														<option value="Ph.D - Chemical">Ph.D - Chemical</option>
														<option value="Ph.D - Chemistry">Ph.D - Chemistry</option>
														<option value="Ph.D - Civil">Ph.D - Civil</option>
														<option value="Ph.D - Commerce">Ph.D - Commerce</option>
														<option value="Ph.D - Communication">Ph.D - Communication</option>
														<option value="Ph.D - Computers">Ph.D - Computers</option>
														<option value="Ph.D - Dairy Technology">Ph.D - Dairy Technology</option>
														<option value="Ph.D - Dermatology">Ph.D - Dermatology</option>
														<option value="Ph.D - Economics">Ph.D - Economics</option>
														<option value="Ph.D - Electrical">Ph.D - Electrical</option>
														<option value="Ph.D - Electronics/Telecommunication">Ph.D - Electronics/Telecommunication</option>
														<option value="Ph.D - Energy">Ph.D - Energy</option>
														<option value="Ph.D - ENT">Ph.D - ENT</option>
														<option value="Ph.D - Environmental">Ph.D - Environmental</option>
														<option value="Ph.D - Education">Ph.D - Education</option>
														<option value="Ph.D - Fashion Designing/Other Designing">Ph.D - Fashion Designing/Other Designing</option>
														<option value="Ph.D - Film">Ph.D - Film</option>
														<option value="Ph.D - Finance">Ph.D - Finance</option>
														<option value="Ph.D - Fine arts">Ph.D - Fine arts</option>
														<option value="Ph.D - Food Technology">Ph.D - Food Technology</option>
														<option value="Ph.D - Genetics">Ph.D - Genetics</option>
														<option value="Ph.D - Home Science">Ph.D - Home Science</option>
														<option value="Ph.D - Hotel Management">Ph.D - Hotel Management</option>
														<option value="Ph.D - History">Ph.D - History</option>
														<option value="Ph.D - HR/Industrial Relations">Ph.D - HR/Industrial Relations</option>
														<option value="Ph.D - Immunology">Ph.D - Immunology</option>
														<option value="Ph.D - International Business">Ph.D - International Business</option>
														<option value="Ph.D - Instrumentation">Ph.D - Instrumentation</option>
														<option value="Ph.D - Journalism">Ph.D - Journalism</option>
														<option value="Ph.D - Law">Ph.D - Law</option>
														<option value="Ph.D - Literature">Ph.D - Literature</option>
														<option value="Ph.D - Linguistics">Ph.D - Linguistics</option>
														<option value="Ph.D - Music">Ph.D - Music</option>
														<option value="Ph.D - Marine">Ph.D - Marine</option>
														<option value="Ph.D - Marketing">Ph.D - Marketing</option>
														<option value="Ph.D - Maths">Ph.D - Maths</option>
														<option value="Ph.D - Mechanical">Ph.D - Mechanical</option>
														<option value="Ph.D - Medicine">Ph.D - Medicine</option>
														<option value="Ph.D - Metallurgy">Ph.D - Metallurgy</option>
														<option value="Ph.D - Microbiology">Ph.D - Microbiology</option>
														<option value="Ph.D - Mineral">Ph.D - Mineral</option>
														<option value="Ph.D - Mining">Ph.D - Mining</option>
														<option value="Ph.D - Neonatal">Ph.D - Neonatal</option>
														<option value="Ph.D - Nuclear">Ph.D - Nuclear</option>
														<option value="Ph.D - Nursing">Ph.D - Nursing</option>
														<option value="Ph.D - Obstetrics">Ph.D - Obstetrics</option>
														<option value="Ph.D - Paint/Oil">Ph.D - Paint/Oil</option>
														<option value="Ph.D - Pathology">Ph.D - Pathology</option>
														<option value="Ph.D - Petroleum">Ph.D - Petroleum</option>
														<option value="Ph.D - Pediatrics">Ph.D - Pediatrics</option>
														<option value="Ph.D - Pharmacy">Ph.D - Pharmacy</option>
														<option value="Ph.D - Philosophy">Ph.D - Philosophy</option>
														<option value="Ph.D - Physical Education">Ph.D - Physical Education</option>
														<option value="Ph.D - Physics">Ph.D - Physics</option>
														<option value="Ph.D - Plastics">Ph.D - Plastics</option>
														<option value="Ph.D - Political Science">Ph.D - Political Science</option>
														<option value="Ph.D - Production/Industrial">Ph.D - Production/Industrial</option>
														<option value="Ph.D - Psychiatry">Ph.D - Psychiatry</option>
														<option value="Ph.D - Psychology">Ph.D - Psychology</option>
														<option value="Ph.D - Radiology">Ph.D - Radiology</option>
														<option value="Ph.D - Rheumatology">Ph.D - Rheumatology</option>
														<option value="Ph.D - Sanskrit">Ph.D - Sanskrit</option>
														<option value="Ph.D - Sociology">Ph.D - Sociology</option>
														<option value="Ph.D - Special Education">Ph.D - Special Education</option>
														<option value="Ph.D - Statistics">Ph.D - Statistics</option>
														<option value="Ph.D - Systems">Ph.D - Systems</option>
														<option value="Ph.D - Textile">Ph.D - Textile</option>
														<option value="Ph.D - Vocational Courses">Ph.D - Vocational Courses</option>
														<option value="Ph.D - Other Arts">Ph.D - Other Arts</option>
														<option value="Ph.D - Other Doctorate">Ph.D - Other Doctorate</option>
														<option value="Ph.D - Other Engineering">Ph.D - Other Engineering</option>
														<option value="Ph.D - Other Management">Ph.D - Other Management</option>
														<option value="Ph.D - Other Science">Ph.D - Other Science</option>
														<option value="Ph.D - Zoology">Ph.D - Zoology</option>
														<option value="Ph.D - Other">Ph.D - Other</option>
													</optgroup>
													<optgroup label="M.Phil. Specialization">
														<option value="M.Phil. - Advertising/Mass Communication">M.Phil. - Advertising/Mass Communication</option>
														<option value="M.Phil. - Agriculture">M.Phil. - Agriculture</option>
														<option value="M.Phil. - Anthropology">M.Phil. - Anthropology</option>
														<option value="M.Phil. - Architecture">M.Phil. - Architecture</option>
														<option value="M.Phil. - Arts &amp; Humanities">M.Phil. - Arts &amp; Humanities</option>
														<option value="M.Phil. - Automobile">M.Phil. - Automobile</option>
														<option value="M.Phil. - Astrophysics">M.Phil. - Astrophysics</option>
														<option value="M.Phil. - Aviation">M.Phil. - Aviation</option>
														<option value="M.Phil. - Biophysics">M.Phil. - Biophysics</option>
														<option value="M.Phil. - Botany">M.Phil. - Botany</option>
														<option value="M.Phil. - Bio-Chemistry/Bio-Technology">M.Phil. - Bio-Chemistry/Bio-Technology</option>
														<option value="M.Phil. - Biomedical">M.Phil. - Biomedical</option>
														<option value="M.Phil. - Biotechnology">M.Phil. - Biotechnology</option>
														<option value="M.Phil. - Ceramics">M.Phil. - Ceramics</option>
														<option value="M.Phil. - Chemical">M.Phil. - Chemical</option>
														<option value="M.Phil. - Chemistry">M.Phil. - Chemistry</option>
														<option value="M.Phil. - Civil">M.Phil. - Civil</option>
														<option value="M.Phil. - Commerce">M.Phil. - Commerce</option>
														<option value="M.Phil. - Communication">M.Phil. - Communication</option>
														<option value="M.Phil. - Computers">M.Phil. - Computers</option>
														<option value="M.Phil. - Dairy Technology">M.Phil. - Dairy Technology</option>
														<option value="M.Phil. - Dermatology">M.Phil. - Dermatology</option>
														<option value="M.Phil. - Economics">M.Phil. - Economics</option>
														<option value="M.Phil. - Electrical">M.Phil. - Electrical</option>
														<option value="M.Phil. - Electronics/Telecommunication">M.Phil. - Electronics/Telecommunication</option>
														<option value="M.Phil. - Energy">M.Phil. - Energy</option>
														<option value="M.Phil. - ENT">M.Phil. - ENT</option>
														<option value="M.Phil. - Environmental">M.Phil. - Environmental</option>
														<option value="M.Phil. - Education">M.Phil. - Education</option>
														<option value="M.Phil. - Fashion Designing/Other Designing">M.Phil. - Fashion Designing/Other Designing</option>
														<option value="M.Phil. - Film">M.Phil. - Film</option>
														<option value="M.Phil. - Finance">M.Phil. - Finance</option>
														<option value="M.Phil. - Fine arts">M.Phil. - Fine arts</option>
														<option value="M.Phil. - Food Technology">M.Phil. - Food Technology</option>
														<option value="M.Phil. - Genetics">M.Phil. - Genetics</option>
														<option value="M.Phil. - Home Science">M.Phil. - Home Science</option>
														<option value="M.Phil. - Hotel Management">M.Phil. - Hotel Management</option>
														<option value="M.Phil. - History">M.Phil. - History</option>
														<option value="M.Phil. - HR/Industrial Relations">M.Phil. - HR/Industrial Relations</option>
														<option value="M.Phil. - Immunology">M.Phil. - Immunology</option>
														<option value="M.Phil. - International Business">M.Phil. - International Business</option>
														<option value="M.Phil. - Instrumentation">M.Phil. - Instrumentation</option>
														<option value="M.Phil. - Journalism">M.Phil. - Journalism</option>
														<option value="M.Phil. - Law">M.Phil. - Law</option>
														<option value="M.Phil. - Literature">M.Phil. - Literature</option>
														<option value="M.Phil. - Linguistics">M.Phil. - Linguistics</option>
														<option value="M.Phil. - Marine">M.Phil. - Marine</option>
														<option value="M.Phil. - Marketing">M.Phil. - Marketing</option>
														<option value="M.Phil. - Maths">M.Phil. - Maths</option>
														<option value="M.Phil. - Mechanical">M.Phil. - Mechanical</option>
														<option value="M.Phil. - Medicine">M.Phil. - Medicine</option>
														<option value="M.Phil. - Metallurgy">M.Phil. - Metallurgy</option>
														<option value="M.Phil. - Microbiology">M.Phil. - Microbiology</option>
														<option value="M.Phil. - Mineral">M.Phil. - Mineral</option>
														<option value="M.Phil. - Mining">M.Phil. - Mining</option>
														<option value="M.Phil. - Music">M.Phil. - Music</option>
														<option value="M.Phil. - Neonatal">M.Phil. - Neonatal</option>
														<option value="M.Phil. - Nuclear">M.Phil. - Nuclear</option>
														<option value="M.Phil. - Nursing">M.Phil. - Nursing</option>
														<option value="M.Phil. - Obstetrics">M.Phil. - Obstetrics</option>
														<option value="M.Phil. - Paint/Oil">M.Phil. - Paint/Oil</option>
														<option value="M.Phil. - Pathology">M.Phil. - Pathology</option>
														<option value="M.Phil. - Petroleum">M.Phil. - Petroleum</option>
														<option value="M.Phil. - Pediatrics">M.Phil. - Pediatrics</option>
														<option value="M.Phil. - Pharmacy">M.Phil. - Pharmacy</option>
														<option value="M.Phil. - Philosophy">M.Phil. - Philosophy</option>
														<option value="M.Phil. - Physical Education">M.Phil. - Physical Education</option>
														<option value="M.Phil. - Physics">M.Phil. - Physics</option>
														<option value="M.Phil. - Plastics">M.Phil. - Plastics</option>
														<option value="M.Phil. - Political Science">M.Phil. - Political Science</option>
														<option value="M.Phil. - Production/Industrial">M.Phil. - Production/Industrial</option>
														<option value="M.Phil. - Psychiatry">M.Phil. - Psychiatry</option>
														<option value="M.Phil. - Psychology">M.Phil. - Psychology</option>
														<option value="M.Phil. - Radiology">M.Phil. - Radiology</option>
														<option value="M.Phil. - Rheumatology">M.Phil. - Rheumatology</option>
														<option value="M.Phil. - Sanskrit">M.Phil. - Sanskrit</option>
														<option value="M.Phil. - Sociology">M.Phil. - Sociology</option>
														<option value="M.Phil. - Special Education">M.Phil. - Special Education</option>
														<option value="M.Phil. - Statistics">M.Phil. - Statistics</option>
														<option value="M.Phil. - Systems">M.Phil. - Systems</option>
														<option value="M.Phil. - Textile">M.Phil. - Textile</option>
														<option value="M.Phil. - Vocational Courses">M.Phil. - Vocational Courses</option>
														<option value="M.Phil. - Other Arts">M.Phil. - Other Arts</option>
														<option value="M.Phil. - Other Doctorate">M.Phil. - Other Doctorate</option>
														<option value="M.Phil. - Other Engineering">M.Phil. - Other Engineering</option>
														<option value="M.Phil. - Other Management">M.Phil. - Other Management</option>
														<option value="M.Phil. - Other Science">M.Phil. - Other Science</option>
														<option value="M.Phil. - Zoology">M.Phil. - Zoology</option>
														<option value="M.Phil. - Other">M.Phil. - Other</option>
													</optgroup>
													<optgroup label="Other Doctorate Specialization">
														<option value="Other Doctorate">Other Doctorate</option>
													</optgroup>
												</select>
											</div>
										</div>

										<!-- <div class="form-group">
											<label>Key Skills</label>
											<input type="text"
												class="form-control"
												id="jobskill"
												name="skills"
												placeholder="Enter skills separated by commas (Ex: PHP, Laravel, React)">
										</div> -->

										<!-- <div class="form-group">
											<label>Key Skills</label>

											<div class="position-relative">
												<input type="text"
													class="form-control"
													id="jobskill"

													placeholder="Type a skill (Ex: JavaScript, Sales, Tally)">

												<div id="skillDropdown"
													class="border bg-white w-100"
													style="position:absolute; z-index:1000; display:none; max-height:200px; overflow-y:auto;">
												</div>
											</div>

											<div id="selectedSkills" class="mt-2"></div>

											<input type="hidden" name="skills" id="skillsHidden">
										</div> -->

		<div class="form-group">
    <label class="form-label">Key Skills</label>

    <!-- Suggestion pills — auto appear based on job title -->
   <div id="skill-suggestions" style="display:none; background:#f8f9ff; border:1.5px solid #c8d8f0; border-radius:10px; padding:12px; margin-bottom:10px;">
    <small style="font-size:12px; color:#888; display:block; margin-bottom:8px;">Suggested skills — click to add</small>
    <div id="suggestion-pills" style="display:flex; flex-wrap:wrap; gap:8px;"></div>
    <div id="show-more-row" style="display:none; text-align:right; margin-top:6px;">
        <span id="show-more-btn" style="font-size:12px; color:#0d6efd; cursor:pointer; font-weight:600;">Show more ▾</span>
    </div>
</div>

    <!-- Tag input box -->
    <div class="skills-container" id="skills-container">
        <div id="skill-tags" class="tags-wrapper"></div>
        <input type="text"
            id="jobskill"
            class="skills-input"
            placeholder="Or type a skill and press Enter"
            autocomplete="off">
    </div>

    <input type="hidden" name="skills" id="skillsHidden">
    <input type="hidden" name="important_skills" id="hiddenImportantSkills">
</div>



										<div class="form-group">
											<div class="form-line">
												<input class="form-control" type="hidden" name="address" id="address" value="<?php echo $row['address']; ?>" placeholder="Enter Address">
												<span id="error_address" class="text-danger"></span>
											</div>
										</div>
										<div class="form-group">
											<div class="form-line">
												<label>No of Vacancies</label>
												<input type="number" class="form-control " min="1" name="hire" id="hire" placeholder="Hire">
												<span id="error_hire" class="text-danger"></span>
											</div>
										</div>
										<div class="form-group">
											<select class="form-control" id="jobtype" name="jobtype">
												<option value="">Select Job Type </option>
												<option value="fulltime">Full Time</option>
												<option value="parttime">Part Time</option>
												<option value="freelancer">FREELANCER</option>
											</select>
											<span id="error_jobtype" class="text-danger"></span>
										</div>
										<div class="form-group ">
											<select class="form-control chosen-select location" id="location" name="joblocation">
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
											<span id="error_location" class="text-danger"></span>
										</div>

										<div>
											<div class="form-group" id="localityField" style="display:none;">

												<label>Select / Type Localities (Max 3)</label>

												<select id="localities" name="localities[]" multiple style="width:100%"></select>

											</div>
										</div>
										<div class="form-group" id="specialization2" style="display:none;">
											<div class="form-line">
												<input type="text" class="form-control" placeholder="Enter Location*" name="loc_other">
											</div>
										</div>
										<div class="form-group">
											<select class="form-control chosen-select" id="industry" name="industrytype">
												<option value="">Select Industry Type</option>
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
											<span id="error_industry" class="text-danger"></span>
										</div>
										<div class="form-group" id="specialization" style="display: none;">
											<div class="form-line">
												<input type="text" class="form-control" placeholder="Enter Industry*" name="industry">
											</div>
										</div>
										<div class="form-group">
											<select class="form-control chosen-select" id="functional" name="fun_area">
												<option value="">Select Funtional Area </option>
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
											<span id="error_functional" class="text-danger"></span>
										</div>
										<div class="form-group" id="accDiv" style="display: none;">
											<select class="form-control" id="role" name="role">
												<option value="Not mentioned">Select Role</option>
											</select>
										</div>
										<div class="form-group" id="funothers" style="display: none;">
											<div class="form-line">
												<input type="text" class="form-control" placeholder="Enter Functional Area*" name="funother">
											</div>
										</div>
										<div class="form-group">
											<div class="form-line">
												<label>Job Description</label>
												<textarea class="EditorControl" name="description" placeholder="Job Description:<br><br><br>Responsibilities:"></textarea>
												<div id="charCount">0 / 500</div>


												<!-- <textarea class="EditorControl"  name="description" placeholder="Job Description:<br><br><br>Responsibilities:"></textarea>											-->
											</div>
										</div>
										<div class="form-group">
											<select class=" form-control chosen-select" id="lang" data-placeholder="Select languages" name="languagesknown[]" multiple>

												<?php
												$sql = "SELECT * FROM languages";
												$result = $conn->query($sql);
												if ($result->num_rows > 0) {
													while ($row = $result->fetch_assoc()) {
														echo "<option value='" . $row['langname'] . "' data-id='" . $row['id_lan'] . "'>" . $row['langname'] . "</option>";
													}
												}
												?>
											</select>
											<span id="error_lang" class="text-danger"></span>
										</div>

										<!-- <div class="form-group">
    <div class="form-line">
		<div class="col-12">
												<label>Phone Number</label>
											</div>
      <input
        class="form-control"
        type="phone"
        name="phone"
        id="phone"
        
      >
      <span id="phone_error" class="text-danger"></span>
    </div>
  </div> -->


										<div class="row">
											<div class="col-sm-12">
												<label>Experience</label>
											</div>
											<div class="col-sm-6 form-group">
												<select class="form-control" name="exp_from" id="exp_from">
													<option value=""> - Minimum - </option>
													<option value="0">0</option>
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
												<span id="error_exp" class="text-danger"></span>
											</div>
											<div class="col-sm-6 form-group">
												<select class="form-control" name="exp_to" id="exp_to">
													<option value=""> - Maximum - </option>
													<option value="0 yrs">0</option>
													<option value="1 yrs">1</option>
													<option value="2 yrs">2</option>
													<option value="3 yrs">3</option>
													<option value="4 yrs">4</option>
													<option value="5 yrs">5</option>
													<option value="6 yrs">6</option>
													<option value="7 yrs">7</option>
													<option value="8 yrs">8</option>
													<option value="9 yrs">9</option>
													<option value="10 yrs">10</option>
													<option value="11 yrs">11</option>
													<option value="12 yrs">12</option>
													<option value="13 yrs">13</option>
													<option value="14 yrs">14</option>
													<option value="15 yrs">15</option>
													<option value="16 yrs">16</option>
													<option value="17 yrs">17</option>
													<option value="18 yrs">18</option>
													<option value="19 yrs">19</option>
													<option value="20 yrs">20</option>
													<option value="21 yrs">21</option>
													<option value="22 yrs">22</option>
													<option value="23 yrs">23</option>
													<option value="24 yrs">24</option>
													<option value="25 yrs">25</option>
													<option value="26 yrs">26</option>
													<option value="27 yrs">27</option>
													<option value="28 yrs">28</option>
													<option value="29 yrs">29</option>
													<option value="30 yrs">30</option>
													<option value="31 yrs">31</option>
													<option value="32 yrs">32</option>
													<option value="33 yrs">33</option>
													<option value="34 yrs">34</option>
													<option value="35 yrs">35</option>
												</select>
											</div>
											<span id="error_exp1" class="text-danger"></span>
										</div>
										<div class="row">
											<div class="col-sm-12">
												<label>What is the salary for this job?</label>
											</div>
											<div class="col-sm-4">
												<div class="form-group">
													<select class="form-control" name="currency" id="currency">
														<option value="">Select Currency</option>
														<option value="AED">AED</option>
														<option value="Dinar">Dinar</option>
														<option value="Dollar">Dollar</option>
														<option value="Euro">Euro</option>
														<option value="INR">INR</option>
														<option value="Ruble">Ruble</option>

													</select>
													<span id="error_currency" class="text-danger"> </span>
												</div>
											</div>
											<div class="col-sm-3">
												<div class="form-group">
													<div class="form-line">
														<input class="form-control salary-input" type="text" id="minsalary" name="min_salary" onkeypress="return isNumber(event)" placeholder="Ex:50,000">
														<span id="error_minsalary" class="text-danger"> </span>
													</div>
												</div>
											</div>
											<div class="col-sm-3">
												<div class="form-group">
													<div class="form-line">
														<input class="form-control salary-input" type="text" id="maxsalary" name="max_salary" placeholder="Ex:60,000" onkeypress="return isNumber(event)">
														<span id="error_maxsalary" class="text-danger"> </span>
													</div>
												</div>
											</div>
											<div class="col-sm-3">
												<div class="form-group">
													<select class="form-control" name="exp_annum" id="exp_annum">
														<option value="">Select</option>
														<option value="per year">per year</option>
														<option value="per month">per month</option>
														<option value="per week">per week</option>
														<option value="per day">per day</option>
														<option value="per hour">per hour</option>
													</select>
												</div>
											</div>
											<span id="error_annum" class="text-danger"></span>
										</div>
										<div class="form-group">
											<span id="error_jobskill_submit" style="color:#FF0000; font-size:13px; display:none;">
												* Please select at least one skill!
											</span>
											<div class="text-right">
												<button class="btn btn-info" type="submit" id="submit" name="submit">SUBMIT</button>
											</div>
										</div>
								<?php
									}
								}
								?>
							</form>
						</div>
					</div>
				</div>
				<div class="col-lg-3 sidebar">
					<div class="single-slidebar">

						<div class="card hover-lift">
							<h3>Top rated candidates</h3>
							<div class="active-relatedjob-carusel owl-carousel owl-theme">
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
	<!-- End post Area -->
	<footer class="nb-footer wow fadeInUp">
		<?php include "footer.php"; ?>
	</footer>
	<!-- <script src="js/vendor/jquery-2.2.4.min.js"></script> -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="js/vendor/bootstrap.min.js"></script>
	<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
	<script src="js/easing.min.js"></script>
	<script src="js/hoverIntent.js"></script>
	<script src="js/superfish.min.js"></script>
	<script src="js/jquery.ajaxchimp.min.js"></script>


	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
	<script src="js/jquery.sticky.js"></script>
	<script src="js/jquery.nice-select.min.js"></script>
	<script src="js/parallax.min.js"></script>
	<script src="js/mail-script.js"></script>
	<script src="js/credits-widget.js"></script>
	<script src="js/main.js"></script>
	<script src="js/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>
	<script src="js/multiselect/jquery.multiselect.js"></script>
	<script src="js/typeahead.js"></script>
	<script>
		document.querySelectorAll(".salary-input").forEach(function(input) {

			input.addEventListener("input", function(e) {

				let value = this.value.replace(/,/g, '').replace(/\D/g, '');

				if (value) {
					this.value = Number(value).toLocaleString('en-IN');
				} else {
					this.value = "";
				}

			});

		});

		$(document).ready(function() {

			$("#localities").select2({

				tags: true,
				placeholder: "Select or type locality",
				maximumSelectionLength: 3,
				width: '100%'

			});

		});

	$("#location").change(function() {
    var location = $(this).val();
    
    // Only show localities for these 3 cities
    var citiesWithLocalities = ["Chennai", "Hyderabad", "Bangalore","Chengalpattu"];
    
    // Check if selected location matches any of the 3 cities
    var matched = citiesWithLocalities.find(function(city) {
        return location.toLowerCase().includes(city.toLowerCase());
    });
    
    if (matched) {
        $("#localityField").show();
        $.ajax({
            url: "get_localities.php",
            type: "POST",
            data: { location: location },
            success: function(data) {
                $("#localities").html(data).trigger('change');
            }
        });
    } else {
        $("#localityField").hide();
        $("#localities").html("").trigger('change');
    }
});


		$(document).ready(function() {
			$flag = 1;
	$('#jobtitle').keyup(function() {
    var query = $(this).val();
    if (query != '') {
        $.ajax({
            url: "Jobtitlemaster.php",
            method: "POST",
            data: { query: query },
            success: function(data) {
                var list = JSON.parse(data);
                var html = '<ul class="list-group">';
                list.forEach(function(item) {
                    html += '<li class="list-group-item title-item">' + item + '</li>';
                });
                html += '</ul>';
                $('#jobtitle_list').html(html).fadeIn();
            }
        });

        // Clear suggestions when user starts typing a new title
        cachedSkills = [];
        $('#suggestion-pills').html('');
        $('#skill-suggestions').hide();

    } else {
        // ✅ Field is empty — clear everything
        cachedSkills = [];
        $('#suggestion-pills').html('');
        $('#skill-suggestions').hide();
        $('#jobtitle_list').hide();
    }
});
//  });		$(document).on('click', '.title-item', function() {
// // 				$('#jobtitle').val($(this).text());
// // 				$('#jobtitle_list').fadeOut();
// // 			});


	var skillsArray = [];
var importantSkills = [];
var cachedSkills = [];

// Fetch skills when job title is selected from suggestion list
$(document).on('click', '.title-item', function() {
    var title = $(this).text().trim();
    $('#jobtitle').val(title);
    $('#jobtitle_list').fadeOut();
    fetchAndShowSuggestions(title);
});

// Fetch skills when job title field loses focus


function fetchAndShowSuggestions(jobTitle) {
    if (!jobTitle) return;

    // ✅ Clear old suggestions immediately when title changes
    cachedSkills = [];
    $('#suggestion-pills').html('');
    $('#skill-suggestions').hide();

    $.ajax({
        url: 'get_job_masterskills.php',
        method: 'POST',
        data: { query: jobTitle },
        success: function(data) {
            try {
                cachedSkills = JSON.parse(data);
                renderSuggestionPills();
            } catch(e) {}
        }
    });
}

function renderSuggestionPills() {
    if (cachedSkills.length === 0) return;

    var visible = cachedSkills.slice(0, 8);
    var hidden = cachedSkills.slice(8);
    var isExpanded = false;

    var html = '';
    cachedSkills.forEach(function(skill, i) {
        var isAdded = skillsArray.includes(skill);
        html +=
            '<span class="suggest-pill' + (isAdded ? ' added' : '') + '"' +
            ' data-skill="' + skill + '"' +
            (i >= 8 ? ' style="display:none;"' : '') + '>' +
                '<span class="pill-plus">' + (isAdded ? '✓' : '+') + '</span>' +
                skill +
            '</span>';
    });

    $('#suggestion-pills').html(html);

    if (hidden.length > 0) {
        $('#show-more-row').show();
        $('#show-more-btn').text('Show more ▾');
    } else {
        $('#show-more-row').hide();
    }

    $('#show-more-btn').off('click').on('click', function() {
        if (!isExpanded) {
            $('#suggestion-pills .suggest-pill').show();
            $('#show-more-btn').text('Show less ▴');
            isExpanded = true;
        } else {
            $('#suggestion-pills .suggest-pill').each(function(i) {
                if (i >= 8) $(this).hide();
            });
            $('#show-more-btn').text('Show more ▾');
            isExpanded = false;
        }
    });

    $('#skill-suggestions').slideDown(250);
}

// Click pill → add skill tag
$(document).on('click', '.suggest-pill', function() {
    var skill = $(this).data('skill');
    addSkill(skill);
    $(this).addClass('added').find('.pill-plus').text('✓');
});

// Enter key → add typed skill
$('#jobskill').on('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        var skill = $(this).val().trim();
        if (skill !== '') {
            addSkill(skill);
            $(this).val('');
        }
    }
});


			// Common function to add skill
		function addSkill(skill) {
    if (skill === '' || skillsArray.includes(skill)) return;
    skillsArray.push(skill);
    $('#skill-tags').append(
        '<div class="skill-tag" data-skill="' + skill + '">' +
            '<span class="important-star" data-skill="' + skill + '">&#9734;</span>' +
            ' ' + skill + ' ' +
            '<span class="remove-skill">&times;</span>' +
        '</div>'
    );
    updateHiddenInput();
    $('.suggest-pill[data-skill="' + skill + '"]').addClass('added').find('.pill-plus').text('✓');
}


			// ⭐ Important Star Click (NO AJAX NOW)
			$(document).on('click', '.important-star', function() {

				var skill = $(this).data('skill');
				var star = $(this);

				if (importantSkills.includes(skill)) {

					importantSkills = importantSkills.filter(s => s !== skill);
					star.html('&#9734;').removeClass('active'); // empty star

				} else {

					if (importantSkills.length >= 5) {
						alert("Maximum 5 important skills only allowed");
						return;
					}

					importantSkills.push(skill);
					star.html('&#9733;').addClass('active'); // filled star
				}

				updateHiddenInput();
			});


			// Remove skill completely
		$(document).on('click', '.remove-skill', function() {
    var parent = $(this).closest('.skill-tag');
    var skill = parent.data('skill');
    skillsArray = skillsArray.filter(s => s !== skill);
    importantSkills = importantSkills.filter(s => s !== skill);
    parent.remove();
    updateHiddenInput();
    // Restore suggestion pill
    $('.suggest-pill[data-skill="' + skill + '"]').removeClass('added').find('.pill-plus').text('+');
});


			// Update hidden inputs
			function updateHiddenInput() {
				$('#skillsHidden').val(skillsArray.join(','));
				$('#hiddenImportantSkills').val(importantSkills.join(','));
			}


			// $("#jobtitle").focusout(function() {
			// 	if ($(this).val() == '') {
			// 		$(this).css("border-color", "#FF0000");
			// 		$('#submit').attr('disabled', true);
			// 		$("#error_jobtitle").text("* Please enter a Job Title !");
			// 	} else {
			// 		$(this).css("border-color", "#2eb82e");
			// 		$('#submit').attr('disabled', false);
			// 		$("#error_jobtitle").text("");

			// 	}
			// });
			$("#website").focusout(function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_website").text("* Please enter a website!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_website").text("");
				}
			});
			$("#qualification").focusout(function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_qualification").text("* Please enter a qualification!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_qualification").text("");
				}
			});
			$("#jobskill").focusout(function() {

				if ($("#skillsHidden").val() == '') {

					$("#jobskill").css("border-color", "#FF0000");

					$("#error_jobskill").text("* Please enter some keywords for this job!");

				} else {

					$("#jobskill").css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_jobskill").text("");

				}

			});

			$("#address").focusout(function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_address").text("* Please enter a address!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_address").text("");

				}
			});
			$("#hire").focusout(function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_hire").text("* Please enter a No of Vacancy!!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_hire").text("");

				}
			});
			// $("#jobtype").change(function(){
			$(document).on("change focusout", '#jobtype', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_jobtype").text("* Please select Job type!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_jobtype").text("");

				}
			});
			$(document).on("change focusout", '#location', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_location").text("* Please select Location from the list.!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_location").text("");

				}
			});
			$(document).on("change focusout", '#industry', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_industry").text("* Please select industry from the list.!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_industry").text("");

				}
			});
			$(document).on("change focusout", '#functional', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_functional").text("* Please select Functional Area from the list.!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_functional").text("");

				}
			});
			$(document).ready(function() {

				$('#location').select2({
					placeholder: "Select Location",
					allowClear: true,
					width: '100%'
				});

			});

			$(document).on("change focusout", '#lang', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_lang").text("* Please select languages from the list.!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_lang").text("");
				}
			});
			$(document).on("change focusout", '#exp_from', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_exp").text("");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_exp").text("");

				}
			});
			$(document).on("change focusout", '#exp_to', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_exp1").text("* Please specify the experience range for this job!");
				} else {
					var minExp = parseInt($('#exp_from').val());
					var maxExp = parseInt($('#exp_to').val());

					if (minExp > maxExp) {
						$(this).css("border-color", "#FF0000");
						$('#exp_from').css("border-color", "#FF0000");
						$('#submit').attr('disabled', true);
						$("#error_exp1").text("* Minimum experience cannot be greater than Maximum experience!");
					} else {
						$(this).css("border-color", "#2eb82e");
						$('#exp_from').css("border-color", "#2eb82e");
						$('#submit').attr('disabled', false);
						$("#error_exp1").text("");
					}
				}
			});


			$(document).on("change focusout", '#exp_from', function() {
				var minExp = parseInt($('#exp_from').val());
				var maxExp = parseInt($('#exp_to').val());

				if ($('#exp_to').val() != '' && minExp > maxExp) {
					$(this).css("border-color", "#FF0000");
					$('#exp_to').css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_exp1").text("* Minimum experience cannot be greater than Maximum experience!");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#exp_to').css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_exp1").text("");
				}
			});
			$(document).on("change focusout", '#currency', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_currency").text("");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_currency").text("");

				}
			});
			$(document).on("change focusout", '#minsalary', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_minsalary").text("");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_minsalary").text("");

				}
			});
			$(document).on("change focusout", '#maxsalary', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_maxsalary").text("");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_maxsalary").text("");

				}
			});
			$(document).on("change focusout", '#exp_annum', function() {
				if ($(this).val() == '') {
					$(this).css("border-color", "#FF0000");
					$('#submit').attr('disabled', true);
					$("#error_annum").text("");
				} else {
					$(this).css("border-color", "#2eb82e");
					$('#submit').attr('disabled', false);
					$("#error_annum").text("");

				}
			});

			$("#submit").click(function(e) {
    e.preventDefault();

    let hasError = false;

    function showError(fieldId, errorId, message) {
        $("#" + fieldId).css("border-color", "#FF0000");
        $("#" + errorId).text(message);
        if (!hasError) {
            $("html, body").animate({ scrollTop: $("#" + fieldId).offset().top - 100 }, 400);
            $("#" + fieldId).focus();
        }
        hasError = true;
    }

    function clearError(fieldId, errorId) {
        $("#" + fieldId).css("border-color", "");
        $("#" + errorId).text("");
    }

    if ($("#jobtitle").val() == '') { showError("jobtitle", "error_jobtitle", "* Please enter a Job Title!"); } else { clearError("jobtitle", "error_jobtitle"); }
    if ($("#website").val() == '') { showError("website", "error_website", "* Please enter a website!"); } else { clearError("website", "error_website"); }
    if ($("#skillsHidden").val() == '') { $("#jobskill").css("border-color", "#FF0000"); $("#error_jobskill_submit").show(); hasError = true; } else { $("#jobskill").css("border-color", ""); $("#error_jobskill_submit").hide(); }
    if ($("#hire").val() == '') { showError("hire", "error_hire", "* Please enter No of Vacancy!"); } else { clearError("hire", "error_hire"); }
    if ($("#jobtype").val() == '') { showError("jobtype", "error_jobtype", "* Please select a Job Type!"); } else { clearError("jobtype", "error_jobtype"); }
    if ($("#location").val() == '') { showError("location", "error_location", "* Please select Location!"); } else { clearError("location", "error_location"); }
    if ($("#industry").val() == '') { showError("industry", "error_industry", "* Please select Industry!"); } else { clearError("industry", "error_industry"); }
    if ($("#functional").val() == '') { showError("functional", "error_functional", "* Please select Functional Area!"); } else { clearError("functional", "error_functional"); }
    if ($("#lang").val() == '') { showError("lang", "error_lang", "* Please select Languages!"); } else { clearError("lang", "error_lang"); }
    if ($("#exp_from").val() == '') { showError("exp_from", "error_exp", "* Please enter min experience!"); } else { clearError("exp_from", "error_exp"); }
    if ($("#exp_to").val() == '') { showError("exp_to", "error_exp1", "* Please enter max experience!"); } else { clearError("exp_to", "error_exp1"); }
    if ($("#currency").val() == '') { showError("currency", "error_currency", "* Please select Currency!"); } else { clearError("currency", "error_currency"); }
    if ($("#minsalary").val().replace(/,/g,'') === '') { showError("minsalary", "error_minsalary", "* Min salary required!"); } else { clearError("minsalary", "error_minsalary"); }
    if ($("#maxsalary").val().replace(/,/g,'') === '') { showError("maxsalary", "error_maxsalary", "* Max salary required!"); } else { clearError("maxsalary", "error_maxsalary"); }
    if ($("#exp_annum").val() == '') { showError("exp_annum", "error_annum", "* Please select salary period!"); } else { clearError("exp_annum", "error_annum"); }

    if (hasError) return;

    // ✅ All valid — call Gemini AI
    var description = '';
    if (typeof tinymce !== 'undefined' && tinymce.get('description') !== null) {
        description = tinymce.get('description').getContent({format: 'text'});
    }

    $("#aiLoadingOverlay").fadeIn(300);

    $.ajax({
        url: 'generate_mcq.php',
        method: 'POST',
		 dataType: 'json', 
        data: {
            jobtitle:    $("#jobtitle").val(),
            description: description,
            skills:      $("#skillsHidden").val(),
            qualification: $("#langOpt2").val() ? $("#langOpt2").val().join(', ') : '',
            industrytype: $("#industry").val(),
            fun_area:    $("#functional").val(),
            exp_from:    $("#exp_from").val(),
            exp_to:      $("#exp_to").val()
        },
success: function(data) {
    $("#aiLoadingOverlay").fadeOut(300);
    try {
        if (data.error) { alert('AI Error: ' + data.error); return; }

                var html = '';
                data.questions.forEach(function(q, i) {
                    html += '<div class="mcq-card">';
                    html += '<div class="q-num">Question ' + (i+1) + ' of 10</div>';
                    html += '<div class="q-text">' + q.question + '</div>';
                    ['A','B','C','D'].forEach(function(opt) {
                        html += '<div class="mcq-option"><strong>' + opt + '.</strong> ' + q.options[opt] + '</div>';
                    });
                    html += '<div class="mcq-answer">✔ Correct Answer: ' + q.answer + ' — ' + q.options[q.answer] + '</div>';
                    html += '</div>';
                });

                $('#mcqContent').html(html);
                $('#mcqRawData').val(JSON.stringify(data.questions));
                $("#mcqOverlay").fadeIn(400);
                $("html,body").animate({scrollTop:0}, 300);

            } catch(err) {
                alert('Failed to parse AI response. Please try again.');
                console.error(err, response);
            }
        },
        error: function() {
            $("#aiLoadingOverlay").fadeOut(300);
            alert('Failed to connect to AI. Please check your API key and try again.');
        }
    });
});

// Approve — submit form with MCQ data
// Approve — submit form with MCQ data
$("#approveBtn").click(function() {
    // Remove any previously appended hidden inputs to avoid duplicates
    $("input[name='mcq_data']").remove();
    $("input[name='ai_approved']").remove();

    // ✅ Properly sync TinyMCE content to the textarea
    if (typeof tinymce !== 'undefined') {
        tinymce.editors.forEach(function(editor) {
            editor.save(); // saves content back to the underlying textarea
        });
    }

    var mcqRaw = $("#mcqRawData").val();
    if (!mcqRaw) {
        alert('MCQ data is missing. Please try submitting again.');
        return;
    }

    var form = $("form[action='addpost.php']");

    $('<input>').attr({
        type: 'hidden',
        name: 'mcq_data',
        value: mcqRaw
    }).appendTo(form);

    $('<input>').attr({
        type: 'hidden',
        name: 'ai_approved',
        value: '1'
    }).appendTo(form);

    // ✅ Clean salary values before submit (strip commas)
    var minVal = $("#minsalary").val().replace(/,/g, '');
    var maxVal = $("#maxsalary").val().replace(/,/g, '');
    $("#minsalary").val(minVal);
    $("#maxsalary").val(maxVal);

    // Submit the form without being blocked by the button named/id "submit".
    HTMLFormElement.prototype.submit.call(form[0]);
});

// Reject — close modal and go back to form
$("#rejectBtn").click(function() {
    if (confirm('Reject these questions and go back to the form?')) {
        $("#mcqOverlay").fadeOut(300);
    }
});

        }); // ← closes $(document).ready
    // 


			// 	let hasError = false;

			// 	// Helper function - marks error + focuses first error field
			// 	function showError(fieldId, errorId, message) {
			// 		$("#" + fieldId).css("border-color", "#FF0000");
			// 		$("#" + errorId).text(message);
			// 		if (!hasError) {
			// 			// ✅ Scroll and focus to FIRST error field only
			// 			$("html, body").animate({
			// 				scrollTop: $("#" + fieldId).offset().top - 100
			// 			}, 400);
			// 			$("#" + fieldId).focus();
			// 		}
			// 		hasError = true;
			// 	}

			// 	function clearError(fieldId, errorId) {
			// 		$("#" + fieldId).css("border-color", "");
			// 		$("#" + errorId).text("");
			// 	}

			// 	// Validate each field
			// 	if ($("#jobtitle").val() == '') {
			// 		showError("jobtitle", "error_jobtitle", "* Please enter a Job Title!");
			// 	} else {
			// 		clearError("jobtitle", "error_jobtitle");
			// 	}

			// 	if ($("#website").val() == '') {
			// 		showError("website", "error_website", "* Please enter a website!");
			// 	} else {
			// 		clearError("website", "error_website");
			// 	}

			// 	if ($("#qualification").val() == '') {
			// 		showError("qualification", "error_qualification", "* Please enter a qualification!");
			// 	} else {
			// 		clearError("qualification", "error_qualification");
			// 	}

			// 	if ($("#skillsHidden").val() == '') {
			// 		$("#jobskill").css("border-color", "#FF0000");
			// 		$("#error_jobskill_submit").show(); // ✅ Show near submit
			// 		hasError = true;
			// 	} else {
			// 		$("#jobskill").css("border-color", "");
			// 		$("#error_jobskill_submit").hide(); // ✅ Hide when skill is selected
			// 	}

			// 	if ($("#address").val() == '') {
			// 		showError("address", "error_address", "* Please enter an address!");
			// 	} else {
			// 		clearError("address", "error_address");
			// 	}

			// 	if ($("#hire").val() == '') {
			// 		showError("hire", "error_hire", "* Please enter No of Vacancy!");
			// 	} else {
			// 		clearError("hire", "error_hire");
			// 	}

			// 	if ($("#jobtype").val() == '') {
			// 		showError("jobtype", "error_jobtype", "* Please select a Job Type!");
			// 	} else {
			// 		clearError("jobtype", "error_jobtype");
			// 	}

			// 	if ($("#location").val() == '') {
			// 		showError("location", "error_location", "* Please select Location from the list!");
			// 	} else {
			// 		clearError("location", "error_location");
			// 	}

			// 	if ($("#industry").val() == '') {
			// 		showError("industry", "error_industry", "* Please select your industry from the list!");
			// 	} else {
			// 		clearError("industry", "error_industry");
			// 	}

			// 	if ($("#functional").val() == '') {
			// 		showError("functional", "error_functional", "* Please select your functional area from the list!");
			// 	} else {
			// 		clearError("functional", "error_functional");
			// 	}

			// 	if ($("#lang").val() == '') {
			// 		showError("lang", "error_lang", "* Please select your languages from the list!");
			// 	} else {
			// 		clearError("lang", "error_lang");
			// 	}

			// 	if ($("#exp_from").val() == '') {
			// 		showError("exp_from", "error_exp", "* Please enter experience from!");
			// 	} else {
			// 		clearError("exp_from", "error_exp");
			// 	}

			// 	if ($("#exp_to").val() == '') {
			// 		showError("exp_to", "error_exp1", "* Please specify the experience range!");
			// 	} else {
			// 		clearError("exp_to", "error_exp1");
			// 	}

			// 	if ($("#currency").val() == '') {
			// 		showError("currency", "error_currency", "* Please select a currency!");
			// 	} else {
			// 		clearError("currency", "error_currency");
			// 	}

			// 	var minSalary = $("#minsalary").val().replace(/,/g, '');
			// 	var maxSalary = $("#maxsalary").val().replace(/,/g, '');

			// 	if (minSalary === '') {
			// 		showError("minsalary", "error_minsalary", "* Minimum salary is required!");
			// 	} else {
			// 		clearError("minsalary", "error_minsalary");
			// 	}

			// 	if (maxSalary === '') {
			// 		showError("maxsalary", "error_maxsalary", "* Maximum salary is required!");
			// 	} else {
			// 		clearError("maxsalary", "error_maxsalary");
			// 	}

			// 	if ($("#exp_annum").val() == '') {
			// 		showError("exp_annum", "error_annum", "* Please enter minimum salary for this job!");
			// 	} else {
			// 		clearError("exp_annum", "error_annum");
			// 	}
			// 	console.log("hasError value:", hasError);
			// 	console.log($("#skillsHidden").val());
			// 	// ✅ Only submit if no errors
			// 	if (hasError) {
			// 		e.preventDefault();
			// 	} else {
			// 		$("#submit").closest("form").submit();
			// 	}

			// 
		
	<!-- </script> -->
	<script>
		$("#skills").tagsinput({
			maxTags: 15
		});
	</script>

	<script>
		function isNumber(evt) {
			evt = (evt) ? evt : window.event;
			var charCode = (evt.which) ? evt.which : evt.keyCode;
			if (charCode > 31 && (charCode < 48 || charCode > 57)) {
				return false;
			}
			return true;
		}
	</script>

	<script>
		$("#specialization2").hide();
		$(".location").change(function() {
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
		$(".industry").change(function() {
			var univid = $(this).val();
			if (univid == "Others") {
				$("#specialization").show();

			} else {
				$("#specialization").hide();
			}
		});
	</script>

	<script>
		$("#funothers").hide();
		$(".functional").change(function() {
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
		$("#functional").on("change", function() {
			var id = $(this).find(':selected').attr("data-id");
			$("#role").find('option:not(:first)').remove();
			if (id != '') {
				$.post("../accounts.php", {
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
		$('#langOpt2').multiselect({
			columns: 1,
			placeholder: 'Educational Qualification',
			search: true
		});
		$('#lang').multiselect({
			columns: 3,
			placeholder: 'Select Languages',
			search: true
		});
	</script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




	<!-- Modern UI Interactions -->
	<script src="../js/modern-ui-interactions.js"></script>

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
	<!-- ========== AI MCQ MODAL ========== -->
<div id="mcqOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; overflow-y:auto;">
  <div style="background:#fff; max-width:800px; margin:40px auto; border-radius:12px; padding:30px; position:relative;">
    <div style="background:linear-gradient(135deg,#00c0ef,#0074d9); color:#fff; padding:20px 25px; border-radius:8px; margin-bottom:25px;">
      <h3 style="margin:0; font-size:20px;"> Interview Questions</h3>
      <p style="margin:5px 0 0; opacity:0.85; font-size:13px;">Review the questions generated for this job post. Approve to save or Reject to go back.</p>
    </div>
    <div id="mcqContent"></div>
    <div style="display:flex; gap:15px; justify-content:center; margin-top:30px;">
      <button type="button" id="approveBtn" style="background:#28a745; color:#fff; border:none; padding:12px 40px; border-radius:6px; font-size:16px; font-weight:600; cursor:pointer;">✔ Approve & Post Job</button>
      <button type="button" id="rejectBtn" style="background:#dc3545; color:#fff; border:none; padding:12px 40px; border-radius:6px; font-size:16px; font-weight:600; cursor:pointer;">✘ Reject & Go Back</button>
    </div>
  </div>
</div>

<!-- Loading Overlay -->
<div id="aiLoadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9998; text-align:center;">
  <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); color:#fff;">
    <!-- <div style="font-size:50px; animation:spin 1s linear infinite;">⚙️</div> -->
    <p style="font-size:18px; margin-top:15px; font-weight:600;">Generating Questions...</p>
    <p style="font-size:13px; opacity:0.8;">Please wait while we generate the questions for you..</p>
  </div>
</div>

<style>
@keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
.mcq-card { background:#f8f9ff; border:1.5px solid #dce4f5; border-radius:10px; padding:18px; margin-bottom:18px; }
.mcq-card .q-num { color:#0074d9; font-weight:700; font-size:13px; margin-bottom:6px; }
.mcq-card .q-text { font-size:15px; font-weight:600; color:#222; margin-bottom:12px; }
.mcq-option { padding:8px 14px; border-radius:6px; margin:4px 0; font-size:14px; background:#fff; border:1px solid #ddd; }
.mcq-answer { margin-top:10px; padding:8px 14px; background:#e8f5e9; border-left:4px solid #28a745; border-radius:4px; font-size:13px; color:#1b5e20; font-weight:600; }
</style>

</body>

</html>
