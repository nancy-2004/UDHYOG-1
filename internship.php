	<?php
session_start();
require_once("db.php");
require('constant.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>udhyog</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">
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
  <!-- Main Stylesheet File -->
  <link href="css/style.css" rel="stylesheet">
  <link href="css/theme.css" rel="stylesheet">
  <!-- All Plugin Css --> 
  <link rel="stylesheet" href="css1/plugins.css">
  <link rel="stylesheet" href="css1/main.css">
  
  <link href="js/chosen/chosen.css" rel="stylesheet"> 
</head>
<style>
.chosen-container .chosen-results li.group-result{
    background:#e5e0e0;
    color:#000;
   
    }
	option {
    background-color:#fff;
    color: #666!important;
}
.dropdown-header {
    font-size: 15px;
    color: black;
    font-weight: 700!important;
    
}
.sf-arrows .sf-with-ul {
    padding-right: 22px;
    text-decoration: none!important;
}
.sf-arrows .sf-with-ul {

    text-decoration: none!important;
}
.content
{
	margin-left:270px;
	
}
#about .about-img {  
   margin-left:80px;
}
input#go {
    background-color: #e0e0e0;
    color: #4e75e8; 
		padding:5px;
  border:1px solid #111;
}
.callout {
  position: fixed;
  bottom: 35px;
  right: 20px;
  margin-left: 20px;
  max-width: 300px;
  z-index:1;
}

.callout-header {
  padding: 25px 15px;
  background: #555;
  font-size: 30px;
  color: white;
}

.callout-container {
  padding: 15px;
  background-color: #ccc;
  color: black
}

.closebtn {
  position: absolute;
  top: 5px;
  right: 15px;
  color: white;
  font-size: 30px;
  cursor: pointer;
}

.closebtn:hover {
  color: lightgrey;
}
input#go:hover {
    background-color: lavendar;
    color: #4c9ed9;
		padding:6px;
    border:1px solid #e20f7d;
}

#clients .owl-dot
 {
	 display:none!important;
}
.main-banner .btn.seub-btn {
    background: #00c0ef;
	}
	.brows-btn  {
    background: #00c0ef;
	}
	.counter {
    background: #00c0ef!important;
    padding: 60px 0;
}
.owl-theme .owl-controls .owl-page.active span, .owl-theme .owl-controls.clickable .owl-page:hover span {
    border: 4px solid #00c0ef;
}
nav.navbar.bootsnav li.dropdown ul.dropdown-menu>li>a {
    padding: 10px 6px!important;
}
nav.navbar.bootsnav li.dropdown ul.dropdown-menu>li>a:hover {
   background:FFA500;
}
#header {
border-bottom: solid 1px #e0e0e0;
}
</style>
<body id="body">

  <!--==========================
    Top Bar
  ============================-->
  <section id="topbar" class="d-none d-lg-block">
    <div class="container clearfix">
      <div class="contact-info float-left">
        <i class="fa fa-envelope-o"></i> <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a>
        <i class="fa fa-phone"></i>9840684189
      </div>
     <div class="social-links float-right">
        <a href="https://twitter.com/udhyogjobsite"  class="twitter"><i class="fa fa-twitter"></i></a>
        <a href="https://www.facebook.com/udhyog.jobsite.5"   class="facebook"><i class="fa fa-facebook"></i></a>
        <a href="https://www.instagram.com/udhyogjob/"   class="instagram"><i class="fa fa-instagram"></i></a>
        <a href="https://t.me/udhyogjobs"   class="google-plus"><i class="fa fa-telegram"></i></a>
        <a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/"   class="linkedin"><i class="fa fa-linkedin"></i></a>
      </div>
    </div>
  </section>

  <!--==========================
    Header
  ============================--> 
  <header id="header">
    <div class="container">

      <div id="logo" class="pull-left">
        <h1><a href="index.php"><img src="img/udhyog.png" alt="jobs" title="Jobs , Recruitment , Job Search, Employment , Job Vacancies"></a></h1>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
            <?php if(empty($_SESSION['id_user']) && empty($_SESSION['id_company'])) { ?>
          <li class="menu-has-children"><a href="login-company.php" >POST A JOB</a></li>
          
		  <li class="menu-has-children"><a href="#">JOBSEEKER</a>
            <ul>
              <li><a href="register-candidates.php" >JobSeeker Register</a></li>
              <li><a href="login-candidates.php" >JobSeeker Login</a></li>              
            </ul>
          </li>
          
		  <li class="menu-has-children"><a href="#">EMPLOYER</a>
            <ul>
              <li><a href="register-company.php" >Employer Register</a></li>
              <li><a href="login-company.php" >Employer Login</a></li>              
            </ul>
          </li>
          
          <li class="menu-has-children"><a href="#">SERVICES</a>
            <ul>
				<li class="menu-has-children" ><a href="#">EMPLOYERS</a>
					<ul>
								<li><a href="Resume database/index.php" >Resume Database </a></li>
								<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php" >Jobs Flash</a></li>
								<li><a href="contactus.php" >Head Hunting</a></li>  
								<li><a href="rec_hiresupport.php" >Hiring Support</a></li>
								<li><a href="rec_staff.php" >Staffing Solution</a></li>
								<li><a href="contactus.php" >Back Ground Verification</a></li>
								<li class="divider"></li>
							    <li class="dropdown-header"><b>OTHERS</b></li>
							    <li><a href="contactus.php" >Contact Us</a></li>
    							<li><a href="contactus.php" >FAQ</a></li>
					</ul>
				</li>
			
				<li class="menu-has-children"><a href="#">JOBSEEKERS</a>
				<ul>
								<li><a href="Resume/index.php"  >Resume Writing</a></li>
    							<li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
    							<li><a href="job_certificationcourse.php" >Certification Courses</a></li>
    					        <li class="divider"></li>
    							<li class="dropdown-header"><b>OTHERS</b></li>
    							<li><a href="contactus.php" >Contact Us</a></li>
    							<li><a href="contactus.php" >FAQ</a></li>
				</ul>
			</li>
			<li class="menu-has-children"><a href="#">TRAINING</a>
				    	<ul>
    							<li><a href="http://trainer.udhyog.com/" >Interview Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Industrial Awareness </a></li>
    							<li><a href="http://trainer.udhyog.com/" >Presentation Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Technical Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/" >Soft Skill Up</a></li>
    				    </ul>
				
				
				</li>
			</ul>
          </li>
          
		  <li class="menu-has-children"><a href="#">BLOG</a>
            <ul>
			                <li><a href="blog_interview.php" >Interview Tips</a></li>
							<li><a href="blog_hrarticles.php" >HR Articles</a></li>
							<li><a href="contactus.php" >Govt. Notifications</a></li>
							<li><a href="contactus.php" >Registration Form</a></li>
							<li><a href="contactus.php" >Testimonials</a></li>						
						
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">VAS</a>
            <ul>
                    <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
					<li><a href="brand.php" > Branding / Advertisement</a></li>
					<li><a href="contactus.php" > Campus Interview</a></li>
					<li><a href="contactus.php" > Internship</a></li>
                    <li><a href="contactus.php" > Educational Trust</a></li>
					<li><a href="contactus.php" > CSR Activities</a></li>
							
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">LOGIN</a>
            <ul>
              <li><a href="login-candidates.php" >JobSeeker Login</a></li>
              <li><a href="login-company.php" >Employer login</a></li>
            </ul>
          </li>
          <?php } else { 

            if(isset($_SESSION['id_user']))  { 
          ?>        
          <li class="menu-has-children"><a href="login-company.php" >POST A JOB</a></li>
          <li class="menu-has-children"><a href="#">JOBSEEKER</a>
            <ul>
              <li><a href="register-candidates.php" >JobSeeker Register</a></li>
              <li><a href="login-candidates.php" >JobSeeker Login</a></li>              
            </ul>
          </li>
		  <li class="menu-has-children"><a href="#">EMPLOYER</a>
            <ul>
              <li><a href="register-company.php" >Employer Register</a></li>
              <li><a href="login-company.php" >Employer Login</a></li>              
            </ul>
          </li>
            <li class="menu-has-children"><a href="#">SERVICES</a>
            <ul>
				<li class="menu-has-children" ><a href="#">EMPLOYERS</a>
					<ul>
								
							<li><a href="Resume database/index.php" >Resume Database </a></li>
							<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php" >Jobs Flash</a></li>
							<li><a href="contactus.php" >Head Hunting</a></li>  
							<li><a href="rec_hiresupport.php" >Hiring Support</a></li>
							<li><a href="rec_staff.php" >Staffing Solution</a></li>
							<li><a href="contactus.php" >Back Ground Verification</a></li>
							<li class="divider"></li>
							<li class="dropdown-header">OTHERS</li>
							<li><a href="contactus.php" >Contact Us</a></li>
    						<li><a href="contactus.php" >FAQ</a></li>
					</ul>
				</li>
			
				<li class="menu-has-children"><a href="#">JOBSEEKERS</a>
				    <ul>
						    <li><a href="Resume/index.php"  >Resume Writing</a></li>
    						<li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
    						<li><a href="job_certificationcourse.php" >Certification Courses</a></li>
    					    <li class="divider"></li>
    						<li class="dropdown-header">OTHERS</li>
    						<li><a href="contactus.php" >Contact Us</a></li>
    						<li><a href="contactus.php" >FAQ</a></li>
				    </ul>
			    </li>
			      <li class="menu-has-children"><a href="#">TRAINING</a>
			        <ul>
			                    <li><a href="http://trainer.udhyog.com/" >Interview Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Industrial Awareness </a></li>
    							<li><a href="http://trainer.udhyog.com/" >Presentation Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Technical Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/" >Soft Skill Up</a></li>
			            
			        </ul>
			     </li>
			</ul>
            </li>
		  <li class="menu-has-children"><a href="#">BLOG</a>
            <ul>
			                <li><a href="blog_interview.php" >Interview Tips</a></li>
							<li><a href="blog_hrarticles.php" >HR Articles</a></li>
							<li><a href="contactus.php" >Govt. Notifications</a></li>
							<li><a href="contactus.php" >Registration Form</a></li>
							<li><a href="contactus.php" >Testimonials</a></li>						
						
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">VAS</a>
            <ul>
                    <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
					<li><a href="brand.php" > Branding / Advertisement</a></li>
                            <li><a href="contactus.php" > Educational Trust</a></li>
							<li><a href="contactus.php" > CSR Activities</a></li>
							<li><a href="contactus.php" > Campus Interview</a></li>
            </ul>
          </li>
          <?php
						
						$sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
						$result = $conn->query($sql);
						if($result->num_rows > 0) {
						while($row = $result->fetch_assoc()) {
					?>
          <li class="menu-has-children"><a href="#">Hi, <?php echo $row['firstname'];?><?php } }?> </a>
                        <ul>
                            <li><a href="resume_service.php">Order</a></li>
							<li><a href="index.php">Dashboard</a></li>
							<li><a href="viewprofile.php" >View profile</a></li>
							<li><a href="jobs.php">Jobs</a></li>
							<li><a href="settings.php">Settings</a></li>
							<li><a href="../logout.php">Logout</a></li>
                        </ul>
          
                    </li>
                   
          <?php } else {
              
               if(isset($_SESSION['id_company']))  { 
          ?>        
          <li class="menu-has-children"><a href="login-company.php" >POST A JOB</a></li>
          <li class="menu-has-children"><a href="#">JOBSEEKER</a>
            <ul>
              <li><a href="register-candidates.php" >JobSeeker Register</a></li>
              <li><a href="login-candidates.php" >JobSeeker Login</a></li>              
            </ul>
          </li>
		  <li class="menu-has-children"><a href="#">EMPLOYER</a>
            <ul>
              <li><a href="register-company.php" >Employer Register</a></li>
              <li><a href="login-company.php" >Employer Login</a></li>              
            </ul>
          </li>
            <li class="menu-has-children"><a href="#">SERVICES</a>
            <ul>
				<li class="menu-has-children" ><a href="#">EMPLOYERS</a>
					<ul>
								
							<li><a href="Resume database/index.php" >Resume Database </a></li>
							<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php" >Jobs Flash</a></li>
							<li><a href="contactus.php" >Head Hunting</a></li>  
							<li><a href="rec_hiresupport.php" >Hiring Support</a></li>
							<li><a href="rec_staff.php" >Staffing Solution</a></li>
							<li><a href="contactus.php" >Back Ground Verification</a></li>
							<li class="divider"></li>
							<li class="dropdown-header">OTHERS</li>
							<li><a href="contactus.php" >Contact Us</a></li>
    						<li><a href="contactus.php" >FAQ</a></li>
					</ul>
				</li>
			
				<li class="menu-has-children"><a href="#">JOBSEEKERS</a>
				    <ul>
						    <li><a href="Resume/index.php"  >Resume Writing</a></li>
    						<li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
    						<li><a href="job_certificationcourse.php" >Certification Courses</a></li>
    					    <li class="divider"></li>
    						<li class="dropdown-header">OTHERS</li>
    						<li><a href="contactus.php" >Contact Us</a></li>
    						<li><a href="contactus.php" >FAQ</a></li>
				    </ul>
			    </li>
			      <li class="menu-has-children"><a href="#">TRAINING</a>
			        <ul>
			                    <li><a href="http://trainer.udhyog.com/" >Interview Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Industrial Awareness </a></li>
    							<li><a href="http://trainer.udhyog.com/" >Presentation Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Technical Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/" >Soft Skill Up</a></li>
			            
			        </ul>
			     </li>
			</ul>
            </li>
		  <li class="menu-has-children"><a href="#">BLOG</a>
            <ul>
			                <li><a href="blog_interview.php" >Interview Tips</a></li>
							<li><a href="blog_hrarticles.php" >HR Articles</a></li>
							<li><a href="contactus.php" >Govt. Notifications</a></li>
							<li><a href="contactus.php" >Registration Form</a></li>
							<li><a href="contactus.php" >Testimonials</a></li>						
						
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">VAS</a>
            <ul>
                    <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
					<li><a href="brand.php" > Branding / Advertisement</a></li>
                            <li><a href="contactus.php" > Educational Trust</a></li>
							<li><a href="contactus.php" > CSR Activities</a></li>
							<li><a href="contactus.php" > Campus Interview</a></li>
            </ul>
          </li>
          
                    <?php
						
						$sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
						$result = $conn->query($sql);
						if($result->num_rows > 0) {
						while($row = $result->fetch_assoc()) {
					?>
                 <li class="menu-has-children"><a href="#">
								   <img src="../uploads/logo/<?php echo $row['logo']; ?>" class="rounded-circle z-depth-0"
									alt="Company logo" height="35" style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
								<?php } }?> </a>
                        <ul>
								<li><a href="company/index.php">Dashboard</a></li>
								<li><a href="company/edit-company.php">Edit Profile</a></li>
								<li><a href="company/create-job-post.php">Create job post</a></li>
								<li><a href="company/setting.php">Setting</a></li>
								<li><a href="../logout.php">Logout</a></li>	
				        </ul>
          
                    </li>
          <?php } } }?>
        
          
        </ul>
      </nav>
    </div>
  </header><!-- #header -->

<style>
.box {
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 10px 10px 15px rgba(73, 78, 92, 0.1);
    background: #fff;
    transition: 0.4s;
}
    #contact
    {
        background:#f3f3f3;
    }
    #header {
border-bottom: solid 1px #e0e0e0;
}
#contact .form button[type="submit"] {
    background: #2196F3;
}

select{
	height:45px!important;
}
.chosen-container-single .chosen-single {
	padding:7px;
    height: 40px;
}
.chosen-container-single .chosen-single div {
	top:12px;
}
.chosen-container-multi .chosen-choices li.search-field input[type="text"] 
{
	height:45px!important;
	padding: 12px;
}

</style>

  <main id="main">

	    <section id="contact" class="wow fadeInUp">
        <div class="container">
          <div class="row">
              <div class="col-md-9 box">
	        <center><h2>Internship Registration</h2></center>
	        <form method="post" id="registerCandidates" action="adduser.php" enctype="multipart/form-data">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group">
						    <label> Name<span class="required"> </span></label>
								<input class="form-control " type="text" id="fname" name="fname" placeholder="Enter your name" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label> Email<span class="required"> </span></label>
							<input class="form-control " type="text" id="email" name="email" placeholder="Enter your Email ID" required>
						</div>
					</div>  
						  
					<div class="col-md-6">
						<div class="form-group">
						    <label> Contact No<span class="required"> </span></label>
							<input class="form-control " type="text" id="contactno" name="contactno"  minlength="10" maxlength="15" placeholder= "Phone Number *" required>
						</div>
					</div>					
					<div class="col-md-6">
						<div class="form-group" >
						    <label> Qualification<span class="required"></span></label>
							<select class="form-control chosen-select" name="quali" id="quali">
								<option>Select Qualification</option>																	
								<option value="Aviation">Aviation</option>
								<option value="Bachelor in Hotel Management (B.H.M)">Bachelor in Hotel Management (B.H.M)</option>
								<option value="Bachelor of Architecture (B.Arch)">Bachelor of Architecture (B.Arch)</option>	
								<option value="Bachelor of Arts (B.A)">Bachelor of Arts (B.A)</option>
								<option value="Bachelor of Ayurvedic Medicine and Surgery (BAMS)">Bachelor of Ayurvedic Medicine and Surgery (BAMS)</option>
								<option value="Bachelor of Business Administration (B.B.A)">Bachelor of Business Administration (B.B.A)</option>
								<option value="Bachelor of Commerce (B.Com)">Bachelor of Commerce (B.Com)</option>
								<option value="Bachelor Of Computer Application (B.C.A)">Bachelor Of Computer Application (B.C.A)</option>
								<option value="Bachelor of Dental Surgery (B.D.S)">Bachelor of Dental Surgery (B.D.S)</option>
								<option value="Bachelor of Education (B.Ed)">Bachelor of Education (B.Ed)</option>
								<option value="Bachelor of Homeopathic Medicine and Surgery (BHMS)">Bachelor of Homeopathic Medicine and Surgery (BHMS)</option>
								<option value="Bachelor Of Pharmacy (B.Pharm)">Bachelor Of Pharmacy (B.Pharm)</option>
								<option value="Bachelor of Science (B.Sc)">Bachelor of Science (B.Sc)</option>
								<option value="Bachelor of Social Work (B.S.W)">Bachelor of Social Work (B.S.W)</option>
								<option value="Bachelor Of Technology (B.Tech/B.E)">Bachelor Of Technology (B.Tech/B.E)</option>
								<option value="Bachelor of Veterinary Science (B.V.Sc)">Bachelor of Veterinary Science (B.V.Sc)</option>
								<option value="Bachelors of Law (B.L/L.L.B)">Bachelors of Law (B.L/L.L.B)</option>
								<option value="Certification/Professional qualification">Certification/Professional qualification</option>
								<option value="Chartered Accountancy (C.A)">Chartered Accountancy (C.A)</option>
								<option value="Chartered Accountancy Inter (C.A Inter)">Chartered Accountancy Inter (C.A Inter)</option>
								<option value="Company Secretary">Company Secretary</option>
								<option value="Company Secretary Inter (C.S Inter)">Company Secretary Inter (C.S Inter)</option>
								<option value="Diploma">Diploma</option>
								<option value="Doctor of Medicine (M.D/M.S)">Doctor of Medicine (M.D/M.S)</option>
								<option value="Doctor of Social Work (D.S.W)">Doctor of Social Work (D.S.W)</option>
								<option value="ICWA">ICWA</option>
								<option value="ICWA Inter">ICWA Inter</option>
								<option value="ITC/NTC/Vocational">ITC/NTC/Vocational</option>
								<option value="Master in Computer Application (M.C.A)">Master in Computer Application (M.C.A)</option>
								<option value="Master in Computer Management (M.C.M)">Master in Computer Management (M.C.M)</option>
								<option value="Master Of Business Administration (M.B.A)">Master Of Business Administration (M.B.A)</option>
								<option value="Master of Commerce (M.Com)">Master of Commerce (M.Com)</option>
								<option value="Master of Dental Surgery (M.D.S)">Master of Dental Surgery (M.D.S)</option>
								<option value="Master of Education (M.Ed)">Master of Education (M.Ed)</option>
								<option value="Master of Law (M.L/L.L.M)">Master of Law (M.L/L.L.M)</option>
								<option value="Master of Pharmacy (M.Pharm)">Master of Pharmacy (M.Pharm)</option>
								<option value="Master of Philosophy (M.Phil)">Master of Philosophy (M.Phil)</option>
								<option value="Master of Social Work (M.S.W)">Master of Social Work (M.S.W)</option>
								<option value="Master of Veterinary Science (M.V.Sc)">Master of Veterinary Science (M.V.Sc)</option>
								<option value="Masters in Arts (M.A)">Masters in Arts (M.A)</option>
								<option value="Masters in Technology (M.Tech/M.E/M.Sc)">Masters in Technology (M.Tech/M.E/M.Sc)</option>
								<option value="Masters of Architecture (M.Arch)">Masters of Architecture (M.Arch)</option>
								<option value="MBBS">MBBS</option>
								<option value="PGDM">PGDM</option>
								<option value="PhD">PhD</option>
								<option value="Post Graduate Diploma in Computer Applications (PGDCA)">Post Graduate Diploma in Computer Applications (PGDCA)</option>
								<option value="Post Graduate Programme in Management for Executives (PGPX)">Post Graduate Programme in Management for Executives (PGPX)</option>
								<option value="Others">Others</option>
								
							</select> 	
							
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group" >
						    <label> University<span class="required"></span></label>
							<select class="form-control chosen-select" name="quali" id="quali">
								<option value="-">Select University</option>																	
									<?php
										echo $sql="SELECT * FROM universityname";
										$result=$conn->query($sql);
				
										if($result->num_rows > 0) {
											while($row = $result->fetch_assoc()) {
											echo "<option value='".$row['universityname']."' data-id='".$row['univid']."'>".$row['universityname']."</option>";
											}
										}
									?>														
							</select> 
							
						</div>
					</div>
					
					<div class="col-md-6">
						<div class="form-group">	
						    <label> Location <span class="required"> </span></label>
							<select class="form-control chosen-select" id="location" name="loc">
								<option value="-">Select Location</option>
								<optgroup  label="Top Metropoliton Cities">											
											<option value="Ahmedabad">Ahmedabad</option>
											<option value="Bengaluru/Bangalore">Bengaluru/Bangalore</option>
											<option value="Chandigarh">Chandigarh</option>
											<option value="Chennai">Chennai</option>
											<option value="Delhi">Delhi</option>
											<option value="Delhi/NCR">Delhi/NCR</option>
											<option value="Gurgaon">Gurgaon</option>
											<option value="Hyderabad">Hyderabad</option>
											<option value="Kolkata">Kolkata</option>
											<option value="Mumbai">Mumbai</option>
											<option value="Noida">Noida</option>
											<option value="Pune">Pune</option>
										</optgroup> 	
										
										<optgroup  label="Andhra Pradesh">												
											<option value="Anantapur">Anantapur</option>
											<option value="Chitoor">Chitoor</option>
											<option value="Eluru">Eluru</option>
											<option value="Gannavaram">Gannavaram</option>
											<option value="Guntakal">Guntakal</option>
											<option value="Guntur">Guntur</option>
											<option value="Kadapa/Cuddapah">Kadapa/Cuddapah</option>
											<option value="Kakinada">Kakinada</option>
											<option value="Kurnool">Kurnool</option>
											<option value="Machilipatnam">Machilipatnam</option>
											<option value="Nandyal">Nandyal</option>
											<option value="Nellore">Nellore</option>
											<option value="Ongole">Ongole</option>
											<option value="Rajahmundry">Rajahmundry</option>
											<option value="Tada">Tada</option>
											<option value="Secunderabad">Secunderabad</option>
											<option value="Tirupati">Tirupati</option>
											<option value="Vijayawada">Vijayawada</option>
											<option value="Vizianagaram">Vizianagaram</option>
											<option value="Visakhapatnam">Visakhapatnam</option>
											<option value="Andhra Pradesh - Other">Andhra Pradesh - Other</option>
										</optgroup> 	
										
										<optgroup  label="Arunachal Pradesh">													
											<option value="Itanagar">Itanagar</option>
											<option value="Arunachal Pradesh - Other">Arunachal Pradesh - Other</option>
										</optgroup> 	
										
										<optgroup  label="Assam">	
											<option value="Dibrugarh">Dibrugarh</option>
											<option value="Guwahati">Guwahati</option>
											<option value="Silchar">Silchar</option>
											<option value="Assam - Other">Assam - Other</option>
										</optgroup> 	
										
										<optgroup  label="Bihar">
											<option value="Bhagalpur">Bhagalpur</option>
											<option value="Patna">Patna</option>
											<option value="Bihar - Other ">Bihar - Other </option>
										</optgroup>
										
										<optgroup  label="Chhattisgarh">
											<option value="Bhillai">Bhillai</option>
											<option value="Bilaspur">Bilaspur</option>
											<option value="Korba">Korba</option>
											<option value="Raipur">Raipur</option>
											<option value="Raigarh">Raigarh</option>
											<option value="Chhattisgarh - Other">Chhattisgarh - Other</option>
										</optgroup>
										
										<optgroup  label="Goa">
											<option value="Panaji">Panaji</option>
											<option value="Panjim">Panjim</option>
											<option value="Vasco Da Gama">Vasco Da Gama</option>
											<option value="Goa - Other">Goa - Other</option>
										</optgroup>
										
										<optgroup  label="Gujarat">
											<option value="Ahmedabad">Ahmedabad</option>
											<option value="Anand">Anand</option>
											<option value="Ankleshwar">Ankleshwar</option>
											<option value="Baroda">Baroda</option>
											<option value="Bharuch">Bharuch</option>
											<option value="Bhavnagar">Bhavnagar</option>
											<option value="Bhuj">Bhuj</option>
											<option value="Dahej">Dahej</option>
											<option value="Gandhidham">Gandhidham</option>
											<option value="Gandhinagar">Gandhinagar</option>
											<option value="Gir">Gir</option>
											<option value="Jamnagar">Jamnagar</option>
											<option value="Kandla">Kandla</option>
											<option value="Porbandar">Porbandar</option>
											<option value="Mehsana">Mehsana</option>
											<option value="Rajkot">Rajkot</option>
											<option value="Surat">Surat</option>
											<option value="Vadodara">Vadodara</option>
											<option value="Valsad">Valsad</option>
											<option value="Vapi">Vapi</option>
											<option value="Gujarat - Other">Gujarat - Other</option>
										</optgroup>
										
										<optgroup  label="Haryana">
											<option value="Ambala">Ambala</option>
											<option value="Chandigarh">Chandigarh</option>
											<option value="Faridabad">Faridabad</option>
											<option value="Gurgaon">Gurgaon</option>
											<option value="Hisar">Hisar</option>
											<option value="Karnal">Karnal</option>
											<option value="Kurukshetra">Kurukshetra</option>
											<option value="Panipat">Panipat</option>
											<option value="Rohtak">Rohtak</option>
											<option value="Haryana - Other">Haryana - Other</option>
										</optgroup>
										
										<optgroup  label="Himachal Pradesh">
											<option value="Baddi">Baddi</option>
											<option value="Dalhousie">Dalhousie</option>
											<option value="Dharmasala">Dharmasala</option>
											<option value="Kulu/Manali">Kulu/Manali</option>
											<option value="Shimla">Shimla</option>
											<option value="Himachal Pradesh - Other ">Himachal Pradesh - Other </option>
										</optgroup>
										
										<optgroup  label="Jammu &amp; Kashmir">
											<option value="Jammu">Jammu</option>
											<option value="Srinagar">Srinagar</option>
											<option value="Jammu and Kashmir - Other">Jammu and Kashmir - Other</option>
										</optgroup>
										
										<optgroup  label="Jharkhand">
											<option value="Bokaro">Bokaro</option>
											<option value="Dhanbad">Dhanbad</option>
											<option value="Jamshedpur">Jamshedpur</option>
											<option value="Ranchi">Ranchi</option>
											<option value="Jharkhand - Other">Jharkhand - Other</option>
										</optgroup>
										
										<optgroup  label="Karnataka">
											<option value="Bengaluru / Bangalore">Bengaluru / Bangalore</option>
											<option value="Belgaum">Belgaum</option>
											<option value="Bellary">Bellary</option>
											<option value="Bidar">Bidar</option>
											<option value="Davangere">Davangere</option>
											<option value="Dharwad">Dharwad</option>
											<option value="Gulbarga">Gulbarga</option>
											<option value="Hubli">Hubli</option>
											<option value="Kolar">Kolar</option>
											<option value="Mangalore">Mangalore</option>
											<option value="Mysore">Mysore</option>
											<option value="Karnataka - Other">Karnataka - Other</option>
										</optgroup>
										
										<optgroup  label="Kerala">
											<option value="Calicut">Calicut</option>
											<option value="Cochin">Cochin</option>
											<option value="Ernakulam">Ernakulam</option>
											<option value="Idukki">Idukki</option>
											<option value="Kannur">Kannur</option>
											<option value="Kasargode">Kasargode</option>
											<option value="Kochi">Kochi</option>
											<option value="Kollam">Kollam</option>
											<option value="Kottayam">Kottayam</option>
											<option value="Kozhikode">Kozhikode</option>
											<option value="Malappuram">Malappuram</option>
											<option value="Palakkad">Palakkad</option>
											<option value="Palghat">Palghat</option>
											<option value="Pathanamthitta">Pathanamthitta</option>
											<option value="Thrissur">Thrissur</option>
											<option value="Trivandrum">Trivandrum</option>
											<option value="Wayanad">Wayanad</option>
											<option value="Kerala - Other">Kerala - Other</option>
										</optgroup>
										
										<optgroup  label="Madhya Pradesh">
											<option value="Bhopal">Bhopal</option>
											<option value="Gwalior">Gwalior</option>
											<option value="Indore">Indore</option>
											<option value="Jabalpur">Jabalpur</option>
											<option value="Katni">Katni</option>
											<option value="Ujjain">Ujjain</option>
											<option value="Madhya Pradesh - Other">Madhya Pradesh - Other</option>
										</optgroup>
										
										<optgroup  label="Madhya Pradesh">
											<option value="Maharashtra">Maharashtra</option>
											<option value="Ahmednagar">Ahmednagar</option>
											<option value="Aurangabad">Aurangabad</option>
											<option value="Chandrapur">Chandrapur</option>
											<option value="Jalgaon">Jalgaon</option>
											<option value="Kolhapur">Kolhapur</option>
											<option value="Khopoli">Khopoli</option>
											<option value="Mumbai">Mumbai</option>
											<option value="Mumbai Suburbs">Mumbai Suburbs</option>
											<option value="Nagpur">Nagpur</option>
											<option value="Nasik">Nasik</option>
											<option value="Navi Mumbai">Navi Mumbai</option>
											<option value="Pune">Pune</option>
											<option value="Ratnagiri">Ratnagiri</option>
											<option value="Solapur">Solapur</option>
											<option value="Vasai">Vasai</option>
											<option value="Maharashtra - Other">Maharashtra - Other</option>
										</optgroup>
										
										<optgroup  label="Manipur">
											<option value="Imphal">Imphal</option>
											<option value="Manipur - Other">Manipur - Other</option>
										</optgroup>
										
										<optgroup  label="Meghalaya">
											<option value="Shillong">Shillong</option>
											<option value="Meghalaya - Other">Meghalaya - Other</option>
										</optgroup>
										
										<optgroup  label="Mizoram">
											<option value="Aizawl">Aizawl</option>
											<option value="Mizoram - Other">Mizoram - Other</option>
										</optgroup>
										
										<optgroup  label="Nagaland">
											<option value="Dimapur">Dimapur</option>
											<option value="Nagaland - Other">Nagaland - Other</option>
										</optgroup>
										
										<optgroup  label="Orissa">	
											<option value="Bhubaneshwar">Bhubaneshwar</option>
											<option value="Cuttack">Cuttack</option>
											<option value="Jharsuguda">Jharsuguda</option>
											<option value="Paradeep">Paradeep</option>
											<option value="Puri">Puri</option>
											<option value="Rourkela">Rourkela</option>
											<option value="Sambalpur">Sambalpur</option>
											<option value="Orissa - Other">Orissa - Other</option>
										</optgroup>
										
										<optgroup  label="Punjab">
											<option value="Amritsar">Amritsar</option>
											<option value="Bathinda">Bathinda</option>
											<option value="Chandigarh">Chandigarh</option>
											<option value="Jalandhar">Jalandhar</option>
											<option value="Ludhiana">Ludhiana</option>
											<option value="Mohali">Mohali</option>
											<option value="Pathankot">Pathankot</option>
											<option value="Patiala">Patiala</option>
											<option value="Punjab - Other">Punjab - Other</option>
										</optgroup>
										
										<optgroup  label="Rajasthan">
											<option value="Ajmer">Ajmer</option>
											<option value="Barmer">Barmer</option>
											<option value="Bhilwara">Bhilwara</option>
											<option value="Jaipur">Jaipur</option>
											<option value="Jaisalmer">Jaisalmer</option>
											<option value="Jodhpur">Jodhpur</option>
											<option value="Kota">Kota</option>
											<option value="Neemrana">Neemrana</option>
											<option value="Udaipur">Udaipur</option>
											<option value="Rajasthan - Other">Rajasthan - Other</option>
										</optgroup>
										
										<optgroup  label="Sikkim">
											<option value="Gangtok">Gangtok</option>
											<option value="Sikkim - Other">Sikkim - Other</option>
										</optgroup>
										
										<optgroup  label="Tamil Nadu">
											<option value="Chennai">Chennai</option>
											<option value="Coimbatore">Coimbatore</option>
											<option value="Cuddalore">Cuddalore</option>
											<option value="Erode">Erode</option>
											<option value="Hosur">Hosur</option>
											<option value="Madurai">Madurai</option>
											<option value="Nagercoil">Nagercoil</option>
											<option value="Ooty">Ooty</option>
											<option value="Salem">Salem</option>
											<option value="Thanjavur">Thanjavur</option>
											<option value="Trichy">Trichy</option>
											<option value="Tuticorin">Tuticorin</option>
											<option value="Vellore">Vellore</option>
											<option value="Tirunelveli">Tirunelveli</option>
											<option value="Tamil Nadu - Other">Tamil Nadu - Other</option>											
										</optgroup>
										
										<optgroup  label="Telangana">	
											<option value="Adilabad">Adilabad</option>
											<option value="Bhadrachalam">Bhadrachalam</option>
											<option value="Godavarikhani">Godavarikhani</option>
											<option value="Hanumakonda">Hanumakonda</option>
											<option value="Hyderabad">Hyderabad</option>
											<option value="Karimnagar">Karimnagar</option>
											<option value="Khammam">Khammam</option>
											<option value="Kodad">Kodad</option>
											<option value="Kothagudem">Kothagudem</option>
											<option value="Mahaboobnagar/Mahabubnagar">Mahaboobnagar/Mahabubnagar</option>
											<option value="Mancherial">Mancherial</option>
											<option value="Medak">Medak</option>
											<option value="Nalgonda">Nalgonda</option>
											<option value="Nizamabad">Nizamabad</option>
											<option value="Rangareddy">Rangareddy</option>
											<option value="Razole">Razole</option>
											<option value="Sangareddy">Sangareddy</option>
											<option value="Siddipet">Siddipet</option>
											<option value="Suryapet">Suryapet</option>
											<option value="Tuni">Tuni</option>
											<option value="Warangal">Warangal</option>
											<option value="Telangana - Other">Telangana - Other</option>
										</optgroup>
										
										<optgroup  label="Tripura">
											<option value="Agartala">Agartala</option>
											<option value="Tripura - Other">Tripura - Other</option>
										</optgroup>
										
										<optgroup  label="Union Territories">
											<option value="Chandigarh">Chandigarh</option>
											<option value="Dadra &amp; Nagar Haveli">Dadra &amp; Nagar Haveli</option>
											<option value="Daman &amp; Diu">Daman &amp; Diu</option>
											<option value="Delhi">Delhi</option>
											<option value="Lakshadweep">Lakshadweep</option>
											<option value="Pondicherry">Pondicherry</option>
										</optgroup>
										
										<optgroup  label="Uttar Pradesh">
											<option value="Agra">Agra</option>
											<option value="Aligarh">Aligarh</option>
											<option value="Allahabad">Allahabad</option>
											<option value="Bareilly">Bareilly</option>
											<option value="Bijnor">Bijnor</option>
											<option value="Faizabad">Faizabad</option>
											<option value="Ghaziabad">Ghaziabad</option>
											<option value="Gorakhpur">Gorakhpur</option>
											<option value="Greater Noida">Greater Noida</option>
											<option value="Kanpur">Kanpur</option>
											<option value="Lucknow">Lucknow</option>
											<option value="Mathura">Mathura</option>
											<option value="Meerut">Meerut</option>
											<option value="Moradabad">Moradabad</option>
											<option value="Noida">Noida</option>
											<option value="Saharanpur">Saharanpur</option>
											<option value="Varanasi">Varanasi</option>
											<option value="Uttar Pradesh - Other">Uttar Pradesh - Other</option>
										</optgroup>
										
										<optgroup  label="Uttaranchal">
											<option value="Dehradun">Dehradun</option>
											<option value="Haldwani">Haldwani</option>
											<option value="Kashipur">Kashipur</option>
											<option value="Roorkee">Roorkee</option>
											<option value="Uttaranchal - Other">Uttaranchal - Other</option>
										</optgroup>
										
										<optgroup  label="West Bengal">
											<option value="Asansol">Asansol</option>
											<option value="Burdwan">Burdwan</option>
											<option value="Durgapur">Durgapur</option>
											<option value="Haldia">Haldia</option>
											<option value="Kharagpur">Kharagpur</option>
											<option value="Kolkata">Kolkata</option>
											<option value="Siliguri">Siliguri</option>
											<option value="West Bengal - Other">West Bengal - Other</option>
											
										</optgroup>
										
										<optgroup  label="International Locations">
											<option value="Australia">Australia</option>
											<option value="Austria">Austria</option>
											<option value="Bahrain">Bahrain</option>
											<option value="Bangladesh">Bangladesh</option>
											<option value="Belgium">Belgium</option>
											<option value="Canada">Canada</option>
											<option value="China">China</option>
											<option value="Doha">Doha</option>
											<option value="Dubai">Dubai</option>
											<option value="France">France</option>
											<option value="Germany">Germany</option>
											<option value="Greece">Greece</option>
											<option value="Hong Kong">Hong Kong</option>
											<option value="Iceland">Iceland</option>
											<option value="India">India</option>
											<option value="Indonesia">Indonesia</option>
											<option value="Ireland">Ireland</option>
											<option value="Italy">Italy</option>
											<option value="Japan">Japan</option>
											<option value="Kenya">Kenya</option>
											<option value="Kuwait">Kuwait</option>
											<option value="Lebanon">Lebanon</option>
											<option value="Libya">Libya</option>
											<option value="Malaysia">Malaysia</option>
											<option value="Maldives">Maldives</option>
											<option value="Mauritius">Mauritius</option>
											<option value="Mexico">Mexico</option>
											<option value="Nepal">Nepal</option>
											<option value="Netherlands">Netherlands</option>
											<option value="New Zealand">New Zealand</option>
											<option value="Oman">Oman</option>
											<option value="Pakistan">Pakistan</option>
											<option value="Poland">Poland</option>
											<option value="Qatar">Qatar</option>
											<option value="Quilon">Quilon</option>
											<option value="Russia">Russia</option>
											<option value="Saudi Arabia">Saudi Arabia</option>
											<option value="Singapore">Singapore</option>
											<option value="South Africa">South Africa</option>
											<option value="South Korea">South Korea</option>
											<option value="Spain">Spain</option>
											<option value="Sri Lanka">Sri Lanka</option>
											<option value="Sweden">Sweden</option>
											<option value="Switzerland">Switzerland</option>
											<option value="Thailand">Thailand</option>
											<option value="United Arab Emirates (UAE)">United Arab Emirates (UAE)</option>
											<option value="United Kingdom (UK)">United Kingdom (UK)</option>
											<option value="United States (US)">United States (US)</option>
											<option value="Yemen">Yemen</option>
											<option value="Zimbabwe">Zimbabwe</option>
											<option value="Other International Location">Other International Location</option>
										
										</optgroup>
									
							</select>          
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label> Area of Interest<span class="required"> </span></label>
								<input class="form-control " type="text" id="fname" name="fname" placeholder="Sales,Marketig,IT,Engineering" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label> Aadhar No<span class="required"> </span></label>
								<input class="form-control " type="text" id="fname" name="fname" placeholder="Enter your AadharNo" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label><b>Upload Photo</b><span class="required"></span></label>
							<input type="file" name="resume" class=" btn btn-info"   required>
						</div> 
					</div> 	
					<div class="col-md-6">
						<div class="form-group">
						    <label><b>Bonafide Upload-200KB max</b><span class="required"></span></label>
							<input type="file" name="resume" class=" btn btn-info"   required>
						</div> 
					</div>
					
					
					<div class="col-md-">
						<div class="form-group">
							<label></label><br><br>
							    <input type="checkbox" > I accept<a href="termservice.php" > terms & conditions</a>
						</div>                         
					</div>  
					<div class="col-md-12">
    					<div class="form-group">
    						<center><button class="btn btn-flat btn-primary">Register Now</button></center>
    					</div>
                    </div> 
				</div> 
			</form>
		
		</div>
		
		<div class="col-md-3">
		    <div class="box">
				<center><span >Contact No:</span><center>
			  <h4 class="title">044 -3007 3007</a></h4>
             <center><span >Address</span><center>
			  <h6 class="title">Anna Nagar East,Chennai</a></h6>
			  <center><span >Queries</span><center>
			   <center><a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a></center>
            </div>
		 </div>   
		</div>
        </div>
    
    </section>
	<footer class="nb-footer wow fadeInUp">
<?php include "footer.php"; ?>
</footer>
  </main>
  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <!-- JavaScript Libraries -->
  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/magnific-popup/magnific-popup.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>  
  <script src='https://www.google.com/recaptcha/api.js'></script>	
  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script src="js/chosen/chosen.jquery.min.js"></script>
<script>
 $(".chosen-select").chosen();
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
