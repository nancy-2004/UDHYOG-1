<?php

//To Handle Session Variables on This Page
session_start();

//If user Not logged in then redirect them back to homepage. 
if(empty($_SESSION['id_company'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");
require_once("encrypt_helper.php");

$raw_id = $_GET['id'] ?? '';

// If no id but job title slug is given, look up the id by title
if (empty($raw_id) && !empty($_GET['job'])) {
    $id_jobpost = decodeJobSlug($_GET['job']);
    if (!$id_jobpost || !is_numeric($id_jobpost)) {
        $id_jobpost = findJobPostIdByDescriptionSlug($conn, $_GET['job'], $_SESSION['id_company']);
    }
    if (!$id_jobpost || !is_numeric($id_jobpost)) {
        header("Location: index.php");
        exit();
    }
} else {
    $id_jobpost = decryptId($raw_id);
    if (!$id_jobpost || !is_numeric($id_jobpost)) {
        header("Location: index.php");
        exit();
    }
}
?>
<?php
$stmt_job = $conn->prepare("SELECT description FROM job_post WHERE id_jobpost = ?");
$stmt_job->bind_param("i", $id_jobpost);
$stmt_job->execute();
$res_job = $stmt_job->get_result();
$job_row = $res_job->fetch_assoc();

$publicBasePath = dirname(dirname($_SERVER['SCRIPT_NAME']));
$publicBasePath = $publicBasePath === '/' ? '' : rtrim(str_replace('\\', '/', $publicBasePath), '/');
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$stmt_title = $conn->prepare("SELECT j.jobtitle, j.joblocation, c.companyname 
                              FROM job_post j 
                              JOIN company c ON j.id_company = c.id_company 
                              WHERE j.id_jobpost = ?");
$stmt_title->bind_param("i", $id_jobpost);
$stmt_title->execute();
$res_title = $stmt_title->get_result();
$title_row = $res_title->fetch_assoc();
$publicJobUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . $publicBasePath . '/user/view-job-post.php?job=' . urlencode(createJobTitleSlug($title_row['jobtitle'], $title_row['companyname'], $title_row['joblocation']));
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
			.active-one
				{
					 background-image: -moz-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
			  background-image: -webkit-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
			  background-image: -ms-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
							}
				.nav-link::after 
				{					
					display:none;
				}
				.sidebar .single-blog h3 { 
				  text-align:center!important;
				}
				.sidebar .single-slidebar h3 {
				margin-bottom: 20px;
				background: black;
				color: #fff;			
				text-align: center;
				font-size:18px;
				padding:10px;
				}
				
				b
				{
					color: #09c;
				}
				h4
				{
					font-size:14px;
					font-weight:400;
					color:#000;
				}
				.single-blog ul li
            	{
            		padding:8px!important;
            	}	
				
		</style>
		<body>

			  <header id="header" id="home">
			  <?php
						
						$sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
						$result = $conn->query($sql);
						if($result->num_rows > 0) {
						while($row = $result->fetch_assoc()) {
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
							    <li><a href="https://www.udhyog.com/Resume%20database/index.php" >Resume Database</a></li>
								<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php" >Jobs Flash</a></li>
								<li><a href="../contactus.php" >Head Hunting</a></li>
								<li><a href="../rec_hiresupport.php" >Hiring Support</a></li>
								<li><a href="../rec_staff.php" >Staffing Solution</a></li>
								<li><a href="../contactus.php" >Back Ground Verification</a></li>
								<li class="divider"></li>
    							<li class="dropdown-header">OTHERS</li>
    							<li><a href="../contactus.php" >Contact Us</a></li>
    							<li><a href="../contactus.php" >FAQ</a></li>
				            </ul>
				          </li>
						  <li class="menu-has-children"><a href="">BLOG</a>
				            <ul>
								<li><a href="../blog_interview.php" >Interview Tips</a></li>
								<li><a href="../blog_hrarticles.php" >HR Articles</a></li>
								<li><a href="../contactus.php" >Govt. Notifications</a></li>
								<li><a href="../contactus.php" >Registration Form</a></li>
								<li><a href="../contactus.php" >Testimonials</a></li>
				            </ul>
				          </li>
						  <li class="menu-has-children"><a href="">VAS</a>
				            <ul>
				                <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
								<li><a href="../brand.php" >Branding / Advertisement</a></li>
								<li><a href="../contactus.php" >Campus Interview</a></li>
								<li><a href="../contactus.php" >Internship</a></li>
								<li><a href="../contactus.php" > Education Trust</a></li>
								<li><a href="../contactus.php" >CSR Activities</a></li>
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

			<!-- Start post Area -->
			<section class="post-area section-gap">
				<div class="container">
					<div class="row justify-content-center d-flex">
						<div class="col-lg-3 sidebar">
							<div class="single-slidebar">								
								<ul class="cat-list">
									<li><a class="justify-content-between d-flex active-one" href="index.php"><p class="address"><span class="fa fa-bars"></span> &nbsp; Dashboard</p></a></li>
									<li><a class="justify-content-between d-flex" href="edit-company.php"><p class="address"><span class="fa fa-edit"></span>&nbsp; Edit Profile</p></a></li>
									<li><a class="justify-content-between d-flex" href="create-job-post.php"><p class="address"> <span class="fa fa-file"></span>&nbsp; Create a Job Post </p></a></li>
									<li><a class="justify-content-between d-flex" href="setting.php"><p class="address"><span class="fa fa-cog"></span>&nbsp; Settings</p></a></li>
									<li><a class="justify-content-between d-flex" onclick='return checkDelete()' href="../logout.php"><p class="address"><span class="fa fa-sign-out"></span>&nbsp; Logout</p></a></li>

                  <div class="alert alert-info">
                       Available Credits: <?php echo $company['resume_credits']; ?>
                  </div>
									</ul>
							</div>

							<div class="single-slidebar">
								<h3>Top rated candidates</h3>
								<div class="active-relatedjob-carusel">
									<?php
                					    $sql = "SELECT * FROM users ORDER BY  id_user DESC";
                						$result = $conn->query($sql);
                						if($result->num_rows > 0) {
                						while($row = $result->fetch_assoc()) {
                					?>
								<div class="single-rated">
										<img class="img-fluid" src="img/r1.jpg" alt="">
										<h4><?php echo $row['firstname']; ?></h4>
										<h6><?php $a= $row['designation']; echo $foo = strtoupper($a);?></h6>
										<p><b>Skills:</b><?php echo $row['skills']; ?></p>
										<p><b>Location:</b> <?php echo $row['loc'];?> </p>
										<p class="address"><b>Exp:</b></span> <?php echo $row['exp']; ?></p>
										<a href="resumesearch.php" class="btns text-uppercase">View Candidate</a>
									</div>
									
						<?php
						}
						}
						?>
																							
								</div>
							</div>		
						</div>
						<div class="col-lg-6 post-list">	
						 <a href="index.php" class="btn btn-primary" style="float:right;">Back</a>
<button onclick="copyLink()" class="btn btn-secondary" style="float:right; margin-right:8px;" id="copyBtn">
    <i class="fa fa-copy"></i> Copy Link
</button>
<br><br>
							<?php
							  $sql = "SELECT * FROM job_post WHERE id_company='$_SESSION[id_company]' AND id_jobpost='$id_jobpost'";

								$result = $conn->query($sql);								
									if($result->num_rows > 0) {
										while($row = $result->fetch_assoc()) 
										{
							?>
								<div class="container mt-5 mb-5 single-post">

    <!-- ================= Job Header Card ================= -->
    <div class="card shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start">

                <div>
                    <h4 class="mb-2">
                        <b>
                            <?php $a = $row['jobtitle']; echo $foo = ucwords($a); ?>
                        </b>

                        <?php
                            if ($row['job_status'] == 1) {
                                echo '<span class="badge bg-danger ms-2">Inactive</span>';
                            }
                        ?>
                    </h4>

                    <h6 class="text-muted mb-2">
                        <?php $a= $_SESSION['name']; echo $foo = ucfirst($a); ?>
                    </h6>

                    <p class="text-muted mb-0">
                        <span class="me-3">
                            <i class="fa fa-briefcase"></i>
                            <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?>
                        </span>

                        <span>
                            <i class="fa fa-map-marker"></i>
                            <?php $a= $row['joblocation']; echo $foo = ucfirst($a);?>
                        </span>
                    </p>
                </div>

                <div>
                    <a href="edit-job-post.php?id=<?php echo $row['id_jobpost']; ?>" 
                       class="btn btn-sm btn-primary">
                       Edit Job
                    </a>
                </div>

            </div>

            <hr>

            <p class="text-muted">
                <?php echo stripcslashes($row['description']); ?>
            </p>

        </div>
    </div>


    <!-- ================= Job Details Card ================= -->
    <div class="card shadow-sm single-post" style="border-radius:12px;">
        <div class="card-body">

            <h5 class="mb-4"><strong>Job Details</strong></h5>

            <div class="row mb-3">
                <div class="col-md-4"><strong>Salary</strong></div>
                <div class="col-md-8">
                    <?php echo $row['currency']; ?>
                    <?php $price= $row['min_salary']; echo number_format($price);?> -
                    <?php $price= $row['max_salary']; echo number_format($price);?>
                    <?php echo $row['exp_annum'];?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4"><strong>Industry</strong></div>
                <div class="col-md-8">
                    <?php echo $row['industrytype']; ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4"><strong>Functional Area</strong></div>
                <div class="col-md-8">
                    <?php echo $row['fun_area']; ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4"><strong>Role</strong></div>
                <div class="col-md-8">
                    <?php echo $row['role']; ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4"><strong>Employment Type</strong></div>
                <div class="col-md-8">
                    <?php echo $row['jobtype']; ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4"><strong>Keyskills</strong></div>
                <div class="col-md-8">
                    <?php $a = $row['skills']; echo $foo = ucfirst($a); ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4"><strong>Education</strong></div>
                <div class="col-md-8">
                    <?php echo $row['qualification']; ?>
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
						<div class="col-lg-3 sidebar">
							<div class="single-slidebar">
								<h3>Top Employers</h3>
								<div class="blog-list">
									<div class="single-blog">								
										<ul>       
											<li><center><a href="https://secuero.in/" >
													<img src="../img/securo.gif" width="120" >
												</a></center></li>
											<li><center><a href="http://rimplasia.com/" >
													<img src="../img/rimpl.gif" width="120">
												</a></center></li>											
											
											<li><center><a href="https://www.dawninfosystem.com/" >
													<img src="../img/dawn.gif" width="120"></a></center>
											</li>
										</ul>
										
									</div>																											
								</div>
							</div>			
							<div class="single-slidebar">
								<h3>Candidate Location</h3>
								<ul class="cat-list">
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Chennai</p><span>17827</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Pune</p><span>14257</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Bangalore</p><span>3863</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Delhi</p><span>3624</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Noida</p><span>4127</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Hyderabad</p><span>9227</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Mumbai</p><span>5679</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Gujarat</p><span>6552</span></a></li>
									<li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'><p>Kolkata</p><span>9532</span></a></li>
								</ul>
							</div>							
						</div>
					</div>
				</div>	
			</section>
			<!-- End post Area -->
				
			<!-- start footer Area -->		
			<footer class="footer-area section-gap">
				<div class="container">
					<div class="row">
						<div class="col-md-3  col-sm-6">
							<div class="single-footer-widget">
								<h6>INFORMATION</h6>
								<ul class="footer-nav">
									<li><a href="http://www.dawninfosystem.com/" title="dawninfosystem" ><i class="fa fa-angle-double-right"></i> About Us</a></li>
									<li><a href="../termservice.php" title=""  ><i class="fa fa-angle-double-right"></i> Terms &amp; Conditions</a></li>
									<li><a href="../privacypolicy.php" title="" ><i class="fa fa-angle-double-right"></i> Privacy Policy</a></li>
									<li><a href="../contactus.php" title="" ><i class="fa fa-angle-double-right"></i> Contact Us</a></li>
									<li><a href="../faq.php" title="" ><i class="fa fa-angle-double-right"></i> FAQs</a></li>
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
									<li><a href="../resume_write.php"><i class="fa fa-angle-double-right"></i>	Resume Writing</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Job Reference</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Industrial Awareness </a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Technical Skill Up</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Interview Skill Up</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Presentation Skill Up</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Soft Skill Up</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Certification Courses</a></li>
								</ul> 
							</div>
						</div>
						<div class="col-md-3 col-sm-6">
							<div class="single-footer-widget">
								<h6>RECRUITERS</h6>
								<ul class="footer-nav">
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Jobs Flash</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Hiring Support</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Head Hunting</a></li>                            
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Branding</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Resume Database </a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Staffing Solution</a></li>			
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> FAQ</a></li>
									<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Contact Us</a></li>
								</ul>
							</div>
						</div>
						<div class="col-md-3 col-sm-6">
							<div class="single-footer-widget">
								<h6>BLOG</h6>
								<ul class="footer-nav">
									<li><a href="#"><i class="fa fa-angle-double-right"></i> Interview Tips</a></li>
                                	<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> HR Articles</a></li>
                                    <li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Newsletter</a></li>
                                	<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Testimonials</a></li>
                                	<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Employee Engagement</a></li>
                                	<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Govt. Notifications Skill Up</a></li>
                                	<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Trainers Blog</a></li>
                                	<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Experts Opinion</a></li>
                                	<li><a href="contactus.php" ><i class="fa fa-angle-double-right"></i> Registration Form</a></li>	
								</ul>
							</div>
						</div>				
					</div>

					<div class="row footer-bottom d-flex justify-content-between">
						<p class="col-lg-8 col-sm-12 footer-text m-0 text-white">							
						&copy; Copyright 2018. All Rights Reserved<a href="https://www.udhyog.com/"> UDHYOG.com </a>
						</p>
						<div class="col-lg-4 col-sm-12 footer-social">
                            <a href="https://twitter.com/udhyogjobsite"  class="twitter"><i class="fa fa-twitter"></i></a>
                            <a href="https://www.facebook.com/udhyog.jobsite.5"   class="facebook"><i class="fa fa-facebook"></i></a>
                            <a href="https://www.instagram.com/udhyogjob/"   class="instagram"><i class="fa fa-instagram"></i></a>
                            <a href="https://t.me/udhyogjobs"   class="google-plus"><i class="fa fa-telegram"></i></a>
                            <a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/"   class="linkedin"><i class="fa fa-linkedin"></i></a>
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
	                    function checkDelete()
                            {		
                            return confirm('Are you sure you want to Logout?');
                            	}
            </script>
            <script language="JavaScript" type="text/javascript">
					function checkDelete1(){
						return confirm('Are you looking for more DataBase!!!,  Please Mail us to dataservice@udhyog.com');

					}
			</script>

			<!-- Modern UI Interactions -->
			<script src="../js/modern-ui-interactions.js"></script>
			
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
<script>
function copyLink() {
    var jobseekerUrl = "<?php echo htmlspecialchars($publicJobUrl, ENT_QUOTES); ?>";

    function showCopied() {
        var btn = document.getElementById('copyBtn');
        btn.innerHTML = '<i class="fa fa-check"></i> Copied!';
        btn.classList.remove('btn-secondary');
        btn.classList.add('btn-success');
        setTimeout(function() {
            btn.innerHTML = '<i class="fa fa-copy"></i> Copy Link';
            btn.classList.remove('btn-success');
            btn.classList.add('btn-secondary');
        }, 2000);
    }

    function fallbackCopy() {
        var temp = document.createElement('textarea');
        temp.value = jobseekerUrl;
        temp.style.position = 'fixed';
        temp.style.opacity = '0';
        document.body.appendChild(temp);
        temp.focus();
        temp.select();
        try { document.execCommand('copy'); showCopied(); } catch(e) {}
        document.body.removeChild(temp);
    }

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(jobseekerUrl).then(showCopied).catch(fallbackCopy);
    } else {
        fallbackCopy();
    }
}
</script>
		</body>
	</html>