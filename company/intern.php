<?php
session_start();  
if(empty($_SESSION['id_company'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");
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
			<link rel="stylesheet" href="css/credits-widget.css">
			<link rel="stylesheet" href="https://cdn.datatables.net/1.10.15/css/jquery.dataTables.min.css">
		</head>
		<style>
        
		     .sidebar .owl-dot 
                {
                display:none;
                }
				.table>thead>tr>th 
				{
					border-bottom: 1px solid #fff!important;				
				}
				.card-title {
					 margin-bottom: 0rem!important; 
				}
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
				.show-all
				{
					float:right;
				}
				.edit {
					color: #A7A7A7;
				}
				.edit:hover {
					color: red;
				}
				.sidebar .single-blog h3 { 
				  text-align:center!important;
				}
				.sidebar .single-slidebar h3 {
				margin-bottom: 20px;
				background: #00c0ef;
				color: #fff;			
				text-align: center;
				font-size:16px;
				padding:10px;
				}
				
					.sidebar .single-blog h2 { 
				  text-align:center!important;
				}
				.sidebar .single-slidebar h2 {
				margin-bottom: 20px;
				background: #000;
				color: #fff;			
				text-align: center;
				font-size:16px;
				padding:10px;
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
                    color:#555;
                }
                .sidebar .single-rated .btns:hover {
                    background-color: #e9ecef;
                    color:#000;
                    border:1px solid #e9ecef;
                }
                .test
                {
                background:#00c0ef;
                }
                .active-relatedjob-carusel.owl-carousel.owl-theme.owl-loaded {
                    height: 200px;
                }
                .sidebar .single-slidebar {
   
    padding: 20px 20px!important;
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
								<li><a href="../rec_jobflash.php" >Jobs Flash</a></li>
								<li><a href="../rec_resumedatabase.php" >Resume Database</a></li>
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
								<li><a href="../contactus.php" >Educational Trust</a></li>
								<li><a href="../contactus.php" >CSR Activities</a></li>
								<li><a href="../contactus.php" >Campus Interview</a></li>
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
						<div class="col-lg-3 col-md-3 col-sm-3 sidebar">
							<div class="single-slidebar">								
								<ul class="cat-list">
									<li><a class="justify-content-between d-flex" href="index.php"><p class="address" style="color:#000;"><span class="fa fa-bars"></span> &nbsp; Dashboard</p></a></li>
									<li><a class="justify-content-between d-flex" href="edit-company.php"><p class="address" style="color:#000;"><span class="fa fa-edit"></span>&nbsp; Edit Profile</p></a></li>
									<li><a class="justify-content-between d-flex" href="create-job-post.php"><p class="address" style="color:#000;"> <span class="fa fa-file"></span>&nbsp; Create a Job Post </p></a></li>
									<li><a class="justify-content-between d-flex active-one" href="intern.php"><p class="address" style="color:#000;"><span class="fa fa-bars"></span> &nbsp; Intern</p></a></li>
									<li><a class="justify-content-between d-flex" href="setting.php"><p class="address" style="color:#000;"><span class="fa fa-cog"></span>&nbsp; Settings</p></a></li>
									<li><a class="justify-content-between d-flex divclass" onclick='return checkDelete()'  href="../logout.php"><p class="address" style="color:#000;"><span class="fa fa-sign-out"></span>&nbsp; Logout</p></a></li>

<div class="alert alert-info">
    Available Credits: <?php echo $company['resume_credits']; ?>
</div>
								
								</ul>
							</div>
							<div class="single-slidebar">
								<h2>Job Location</h2>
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
							<div class="single-slidebar">
								<h3>Hot Jobs</h3>
								<div class="blog-list">
									<div class="single-blog">								
										<ul>       
											<li><a href="http://rimplasia.com/secuero/" >
													<img src="../img/securo.gif" width="150">
												</a></li>
											<li><a href="#" >
													<img src="../img/rimpl.gif" width="150">
												</a></li>
										</ul>
									</div>																											
								</div>
							</div>			
						</div>
						<div class="col-lg-6 post-list">
						    <div class="row">
            						<div class="col-lg-4 col-md-6">
            							<div class="single-feature">
            								<h5>Opportunity Posted</h5>
            								<p>
            									10
            								</p>
            							</div>
            						</div>
            						<div class="col-lg-4 col-md-6">
            							<div class="single-feature">
            								<h5>Total Applications</h5>
            								<p>
            									2
            								</p>
            							</div>
            						</div>
            						<div class="col-lg-4 col-md-6">
            							<div class="single-feature">
            								<h5>Total Selected</h5>
            								<p>
            									1
            								</p>
            							</div>
            						</div>
            				</div>
            				<br>
            				<div class="row">
            				     <div class="col-lg-8"></div>
            				    <div class="col-lg-4">
            							<a href="create-job-post.php" class="btns text-uppercase" >Post New Intenship</a>
            					</div>
            				    
            				</div>	
							<div class="card card-default card-table">
								<div class="card-header test">
									<div class="row">
										<div class="col col-xs-6">
											<h4 class="card-title" style="text-align:center;">Current Internships</h4>
										</div>                        
									</div>
								</div>
								<div class="card-block">
									<table id="mytable" class="table table-borderless table-hover table-responsive">
										<thead style="background:#e9ecef;color:#000;">
										<tr>                            
											<th width="50%">Opportunity</th>											
											<th class="col-text" style="text-align:center;">Posted On</th>
											<th class="col-text" style="text-align:center;">Total Applicant</th>
											
										</tr>
										</thead>
										<tbody>
		                                    <?php
                                                $sql="select * from job_post  where id_company='$_SESSION[id_company]'";
        									    $result = $conn->query($sql);
        								    	if($result->num_rows > 0) {										
        										while($row = $result->fetch_assoc()) {
                                            ?>
										<tr>                            
										<td><p><a href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"> <?php $a = $row['jobtitle']; echo $foo = ucwords($a); ?></a>
    										<span><a href="edit-job-post.php?id=<?php echo $row['id_jobpost']; ?>" class="edit" ><i class="fa fa-pencil" style="color:#00bcd4;padding-left:5px;"></i> </a></span></p>
    										<p>Application DeadLine:<?php
                                            $ymd = $row['createdat'];
                                            $d = strtotime($row['createdat']);
                                            $dmy = date("d-m-y", $d);
                                            echo $dmy;
                                            ?></p>
    										<p>Number of positions : <?php echo $row['hire'];?> </p>
										</td>	
											<td style="text-align:center;"><?php
                                            $ymd = $row['createdat'];
                                            $d = strtotime($row['createdat']);
                                            $dmy = date("d-m-y", $d);
                                            echo $dmy;
                                            ?></td>
											<?php
												$sql1 = "SELECT COUNT(apply_job_post.id_apply) AS totalNo FROM job_post INNER JOIN apply_job_post ON job_post.id_jobpost=apply_job_post.id_jobpost WHERE job_post.id_jobpost='$row[id_jobpost]'";
												$result1 = $conn->query($sql1);
												if($result1->num_rows > 0) {
													while($row1 = $result1->fetch_assoc()) {
											?>
											<td style="text-align:center;"><a href="job-application.php?id=<?php echo $row['id_jobpost'];?>"> <?php echo $row1['totalNo']; ?></a></td>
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
								<h3>Top rated candidates</h3>
								<div class="active-relatedjob-carusel">
									<?php
						     			$sql = "SELECT * FROM users ORDER BY  id_user DESC";
                						$result = $conn->query($sql);
                						if($result->num_rows > 0) {
                						while($row = $result->fetch_assoc()) {
					                ?>
									<div class="single-rated">
										<h4 style="font-size:14px;"><?php $a= $row['firstname']; echo $foo = ucwords($a); ?></h4>
										<p style="font-size:12px;margin-bottom: 0rem;"><?php $a= $row['designation']; echo $foo = strtoupper($a);?></p>
										<p style="font-size:12px;margin-bottom: 0rem;">Skills: <?php echo $row['skills']; ?></p>
										<p style="font-size:12px;margin-bottom: 0rem;">Location: <?php $a= $row['loc']; echo $foo = ucwords($a);?> </p>
										<p style="font-size:14px;margin-bottom: 0rem;" >Exp:</span> <?php echo $row['exp']; ?></p>
									    <center><a href="resumesearch.php" class="btns text-uppercase">View Candidate</a></center>	
									</div>
            						    <?php
            						        }
            						    }
            						?>
								</div>
							</div>
							<div class="single-slidebar">
								<h2>Candidate Location</h2>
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
			<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>		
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
		<script src="https://cdn.datatables.net/1.10.15/js/jquery.dataTables.min.js"></script>
			
			<script >
  $(function () {
    $('#mytable').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'info'        : true,
	   'order': [[ 1, 'asc' ]]
       
    });
  });
</script>
<script language="JavaScript" type="text/javascript">
		function checkDelete(){
			return confirm('Are you sure you want to Logout?');
						
		}
</script>
		
		<script language="JavaScript" type="text/javascript">
					function checkDelete1(){
						return confirm('Are you looking for more DataBase!!!,  Please Mail us to dataservice@udhyog.com');
						
					}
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


