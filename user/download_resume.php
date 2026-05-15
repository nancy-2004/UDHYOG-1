<?php


session_start();


if (empty($_SESSION['id_user'])) {
	header("Location: ../index.php");
	exit();
}

require_once("../db.php");

?>
<html>

<head>
	<title>udhyog Resume</title>

	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<!-- <link rel="stylesheet" type="text/css" href="css/scroll.css"> -->
	<link rel="stylesheet" type="text/css" href="css/column_scroll.css">
	<link rel="stylesheet" type="text/css" href="css/thin_scroll.css">
	<link rel="stylesheet" type="text/css" href="css/theme.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<link href='https://fonts.googleapis.com/css?family=Roboto:300,400,500' rel='stylesheet' type='text/css'>
	<link href='https://fonts.googleapis.com/css?family=Droid+Serif:400,700' rel='stylesheet' type='text/css'>
	<meta name="description" content="Online document editor like interface to create and save Resume">
	<meta name="keywords" content="resume,cv,maker,creator,generator,iit,guwahati,iitg">
</head>
<link rel="icon" href="favicon.png" type="image/x-icon">
<style type="text/css">
	@page {
		size: 8.5in 11in;
		margin: 2cm
	}

	img {
		border-radius: 50%;
	}

	.text {
		padding: 3px;
	}

	.text1 {
		padding: 3px;
	}

	.section-title.ruled.rule-above hr.hr-above {
		border: 0.5px solid hsl(0, 13%, 91%);
	}
</style>

<body>

	<div class="container-fluid">
		<div class="row">


			<div class="col-xs-12  col-md-offset-3 text-center" id="right">
				<div style="display:flex; justify-content:end; padding-right: 40px;
				padding-top:10px; ">
					<button style="background-color:#00c0ef; padding:4px; color:white;" onclick="downloadPDF()">Download resume</button>
				</div>


				<div id="page" class="droid" readonly>

					<div id="content" class="row" style="margin-bottom:10px;margin-top:100px;">

						<div class="col-sm-12">

							<div style="display:inline-block;" id="image_box">
								<?php

								$sql = "SELECT * FROM tbl_demo5 
                    WHERE id_user='$_SESSION[id_user]' 
                    ORDER BY id DESC 
                    LIMIT 1";

								$result = $conn->query($sql);

								if ($result->num_rows > 0) {
									$row = $result->fetch_assoc();
								?>

									<img src="<?php echo $row['image_url']; ?>" width="85" height="85">
								<?php
								}

								?>

							</div>
							<?php

							$sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
							$result = $conn->query($sql);
							if ($result->num_rows > 0) {
								while ($row = $result->fetch_assoc()) {
							?>
									<div id="contact" style="float:right; display:inline-block;" disabled>
										<div class="title"><?php echo $row['firstname']; ?> </div>
										<div class="title"><?php echo $row['designation']; ?> </div>
										<div class="title"><?php echo $row['skills']; ?> </div>

									</div>
							<?php
								}
							}
							?>
						</div>

					</div>
					<div class="section" id="sectionResumetitle">

						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>RESUME TITLE</strong></h4>
							<hr class="hr-below">
						</div>
						<?php

						$sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {
						?>
								<p>
								<div>
									<div class="text1"><?php echo $row['resumeheadline']; ?></div>

								</div>
								</p>
						<?php
							}
						}
						?>
					</div>

					<div class="section" id="sectionExperience">

						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>EXPERIENCE</strong></h4>
							<hr class="hr-below">
						</div>
						<?php

						$sql = "SELECT * FROM experience WHERE id_user='$_SESSION[id_user]' ORDER BY start_mon ASC";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {
						?>
								<p>
								<div>
									<div class="title"><?php echo $row['position']; ?> at '<?php echo $row['currentcompany']; ?>'</div>
									<div class="time right"><?php echo $row['start_mon']; ?> <?php echo $row['start_year']; ?> - <?php echo $row['res_mon']; ?> <?php echo $row['res_year']; ?><?php echo $row['res1_date']; ?></div>
									<div class="text"><?php echo $row['skill']; ?></div>
								</div>
								</p>
						<?php
							}
						}
						?>
					</div>

					<div class="section" id="sectionExperience">
						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>EDUCATION</strong></h4>
							<hr class="hr-below">
						</div>
						<?php

						$sql = "
SELECT education.*, courseregistration.coursename
FROM education
LEFT JOIN courseregistration
ON education.course = courseregistration.courseid
WHERE education.id_user='$_SESSION[id_user]'
ORDER BY education.yop DESC
";

						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {
						?>
								<p>
								<div>
									<div class="title"><?php echo $row['cname']; ?> <?php echo $row['coursename']; ?> - <span><?php echo $row['researchfield']; ?></span> <span><?php echo $row['specialization']; ?></span> <span><?php echo $row['course_name']; ?></span> </div>
									<div class="time right"><?php echo $row['yop']; ?></div>
									<div class="text1"><?php echo $row['university']; ?> <?php echo $row['univ_name']; ?> <?php echo $row['board']; ?> <?php echo $row['course_name']; ?> </div>
								</div>
								</p>
						<?php
							}
						}
						?>
					</div>

					<div class="section" id="skills">
						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>SKILLS</strong></h4>
							<hr class="hr-below">
						</div>

						<?php
						$sql = "SELECT skills FROM itskill WHERE id_user='$_SESSION[id_user]'";
						$result = $conn->query($sql);

						if ($result && $result->num_rows > 0) {

							while ($row = $result->fetch_assoc()) {

								// Split comma separated skills
								$skillArray = explode(',', $row['skills']);

								foreach ($skillArray as $skill) {
						?>
									<div class="skill-item">
										<?php echo htmlspecialchars(trim($skill)); ?>
									</div>
						<?php
								}
							}
						} else {
							echo "<p>No skills added yet.</p>";
						}
						?>
					</div>


					<div class="section" id="sectionProjects">
						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>PROJECTS</strong></h4>
							<hr class="hr-below">
						</div>
						<?php

						$sql = "SELECT * FROM projects WHERE id_user='$_SESSION[id_user]'  ORDER BY (p_duration) desc";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {
						?>
								<ul>
									<li>
										<div>
											<div class="title"><?php echo $row['p_title']; ?></div>
											<div class="time right"><?php echo $row['p_duration']; ?> - <?php echo $row['p_duration1']; ?> </div>
										</div>
										<div>
											<div class="mentor tab"><?php echo $row['role']; ?></div>
										</div>
										<div>
											<div class="mentor tab"><?php echo $row['role_desc']; ?></div>
										</div>
									</li>
								</ul>
						<?php
							}
						}
						?>
					</div>

					<div class="section" id="sectionProjects">
						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>LANGUAGE KNOWN</strong></h4>
							<hr class="hr-below">
						</div>
						<?php

						$sql = "SELECT * FROM lang WHERE id_user='$_SESSION[id_user]'";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {
						?>
								<ul>
									<li>
										<div><b><?php echo $row['language']; ?></b> (<span><?php echo $row['proficiency']; ?></span>)</div>
									</li>
								</ul>
						<?php
							}
						}
						?>
					</div>
					<div class="section" id="sectionProjects">
						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>PERSONAL DETAILS</strong></h4>
							<hr class="hr-below">
						</div>
						<?php

						$sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
						$result = $conn->query($sql);
						if ($result->num_rows > 0) {
							while ($row = $result->fetch_assoc()) {
						?>

								<div>
									<div class="text"><b>Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;:</b>&nbsp;&nbsp;<?php echo $row['firstname']; ?></div>
									<div class="text"><b>Email&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</b> &nbsp;<?php echo $row['email']; ?></div>
									<div class="text"><b>Address&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b> &nbsp;<?php echo $row['address']; ?></div>
									<div class="text"><b>Gender&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>&nbsp; <?php echo $row['gender']; ?></div>
									<div class="text"><b>Father's Name&nbsp;&nbsp;&nbsp; :</b>&nbsp;<?php echo $row['f_name']; ?></div>
									<div class="text"><b>Mother's Name&nbsp;&nbsp; :</b>&nbsp;<?php echo $row['m_name']; ?></div>
									<div class="text"><b>Date Of Birth&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; :</b>&nbsp;<?php echo date("d-m-Y", strtotime($row['dob'])); ?></div>

									<div class="text"><b>Marital Status&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </b>&nbsp;<?php echo $row['materialstatus']; ?></div>
									<div class="text"><b>Mobile No&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b>&nbsp; <?php echo $row['contactno']; ?></div>

								</div>


						<?php
							}
						}
						?>
					</div>
					<div class="section" id="sectionProjects">
						<div class="section-title ruled rule-above">
							<hr class="hr-above">
							<h4><strong>DECLARATION</strong></h4>
							<hr class="hr-below">
						</div>
						<p class="text1"> I hereby declare that all above-mentioned information is in accordance with fact or truth up to my knowledge and I bear the responsibilities for the correctness of the above mentioned particulars.</p>
						<p style="float:right;"><i>Yours Sincerely</i></p>
						<b>PLACE:</b><br><br>
						<b>DATE:</b>

					</div>

				</div>

			</div>


		</div>

	</div>

	<script type="text/javascript" src="js/pages/jquery.min.js"></script>
	<script type="text/javascript" src="js/pages/bootstrap.min.js"></script>
	<script type="text/javascript" src="js/pages/main.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
	<script>
		function downloadPDF() {

			var element = document.getElementById("content");
			<?php
			$sql = "SELECT firstname, exp FROM users WHERE id_user='$_SESSION[id_user]'";
			$result = $conn->query($sql);
			$row = $result->fetch_assoc();

			$firstname = $row['firstname'];
			$exp = $row['exp'];

			$filename = "udhyog_" . $firstname . "(" . $exp . ").pdf";
			?>

			var opt = {
				margin: 0.5,
				filename:  '<?php echo $filename; ?>',
				image: {
					type: 'jpeg',
					quality: 0.98
				},
				html2canvas: {
					scale: 2
				},
				jsPDF: {
					unit: 'in',
					format: 'a4',
					orientation: 'portrait'
				}
			};

			html2pdf().set(opt).from(element).save();
		}
	</script>

</body>

</html>