<?php

//To Handle Session Variables on This Page
session_start();

//Including Database Connection From db.php file to avoid rewriting in all files
require_once("db.php");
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
 
</head>
<style>

.nav-tabs {
    margin-bottom: 15px;
}
.sign-with {
    margin-top: 25px;
    padding: 20px;
}
div#OR {
    height: 30px;
    width: 30px;
    border: 1px solid #C2C2C2;
    border-radius: 50%;
    font-weight: bold;
    line-height: 28px;
    text-align: center;
    font-size: 12px;
    float: right;
    position: absolute;
    right: -16px;
    top: 40%;
    z-index: 1;
    background: #DFDFDF;
}
.modal-content {
    position: absolute;
}
#about .content ul li {
    padding-bottom: 10px;
    padding-left: 3.88571429em;
    text-indent: -0.85714em;
}
body
{
	background:#eee;
	color:#000;
}
#about .box {
    padding: 17px;
    margin-bottom: 8px;
    box-shadow: 10px 10px 10px rgba(73, 78, 92, 0.1);
    background: #fff;
    transition: 0.4s;
}
#about .content h3 {
  color: #555;
  font-weight: 300;
  font-size: 35px;
  line-height: 0px !important;
  font-style: italic;
}
h2
{
	margin:0px!important;
}

#services .box h4 {    
    margin-bottom: 0px!important;    
}
.nav>li>a {
    position: relative;
    display: block;
    padding: 10px 15px;
}
.nav-tabs>li.active>a, .nav-tabs>li.active>a:focus, .nav-tabs>li.active>a:hover {
    color: #555;
    cursor: default;
    background-color: #fff;
    border: 1px solid #ddd;
    border-bottom-color: transparent;
}
.nav-tabs>li>a:hover {
    border-color: #eee #eee #ddd;
}
span {
    
    display: block;
    color: #666;
	font-weight: 700;
}
.txtTab a {
    padding: 10px 20px;
    float: left;
    background: #fff;
    font-size: 16px;
    font-weight: 600;
    box-shadow: -1px -5px 8px -2px rgba(0,0,0,.6);
    height: 36px;
    margin: 0 15px 0 0;
}
#services {
    padding: 0px 0 0 9px!important;
}
#about {
    padding: 90px 0 60px 0;
}
#services .box p {
    font-size: 14px;
    margin-left: 19px;
    margin-bottom: 0px;
    line-height: 24px;
	color:#555;
	font-weight:500;
	text-align:justify;
}
.columns {
    margin-bottom:20px;
    cursor:pointer;
}
.columns:hover .header { background-color:#1c79d4;border-top-left-radius: 10px; border-top-right-radius: 10px; }
.columns:hover .button{ background-color:#1c79d4;}
.columns:hover .grey {font-size:15px; color:#4CAF50; }
.columns:hover .price { color:#9d87fb;border-top-left-radius: 10px;border-top-right-radius: 10px;}

.price {
    list-style-type: none;
    border: 1px solid #eee;
    margin: 0;
    padding: 0;
    -webkit-transition: 0.3s;
    transition: 0.3s;
    overflow: hidden;
    margin-top:15px;
}
.price:hover {
    box-shadow: 25px 8px 25px 0 rgba(0,0,0,0.2)
}

.price .header {
    background-color: #00c0ef;
    color: white;
    font-size: 18px;
    transition: all .2s ease-in-out;
}

.price li {
    border-bottom: 1px solid #eee;
    padding:14px;
    text-align: center;

}

.button {
    background-color:#00c0ef;
    border: none;
    color: white;
    padding:8px 15px;
    text-align: center;
    text-decoration: none;
    font-size: 18px;
    transition: all .2s ease-in-out;
    border-radius:10px;
    margin-bottom:20px;
}
.button:hover {
    color: #ffffff;
    text-decoration: none;
}
@media only screen and (max-width: 600px) {
    .columns {
        width: 100%;
    }
}
@media only screen and (min-device-width : 768px) and (max-device-width : 1024px) {
	
 .active-tb {
 position: relative;
 -webkit-box-shadow: 0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 -moz-box-shadow:    0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 box-shadow:         0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 transform: scale(0.9);
 border:0;
 -webkit-transition: 0.4s ease;
 -moz-transition: 0.4s ease;
 -o-transition: 0.4s ease;
 transition: 0.4s ease;
 z-index:13;
}
.active-tb:hover {
 position: relative;
 -webkit-box-shadow: 0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 -moz-box-shadow:    0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 box-shadow:         0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 transform: scale(1.1);
 border:0;
 z-index:15;
}
.button {
    background-color:#00c0ef;
    border: none;
    color: white;
    padding:8px 15px;
    text-align: center;
    text-decoration: none;
    font-size: 18px;
    transition: all .2s ease-in-out;
    border-radius:10px;
}
}
 @media screen and (max-width : 480px) {
 #about .content img {
    margin-left: -44px!important;
}
.active-tb {
 position: relative;
 -webkit-box-shadow: 0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 -moz-box-shadow:    0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 box-shadow:         0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 transform: scale(0.95);
 border:0;
 -webkit-transition: 0.4s ease;
 -moz-transition: 0.4s ease;
 -o-transition: 0.4s ease;
 transition: 0.4s ease;
 z-index:13;
}
.active-tb:hover {
 position: relative;
 -webkit-box-shadow: 0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 -moz-box-shadow:    0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 box-shadow:         0px 2px 10px 0px rgba(50, 50, 50, 0.5);
 transform: scale(1.05);
 border:0;
 z-index:15;
}
.button {
    background-color:#00c0ef;
    border: none;
    color: white;
    padding:8px 15px;
    text-align: center;
    text-decoration: none;
    font-size: 18px;
    transition: all .2s ease-in-out;
    border-radius:10px;
}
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
 
  <main id="main">
    <section id="about">
	<div class="container">	
    <div class="row">
	 <div id="home">
    	<div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/hrauto.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/hrautomation.pdf"  style="color:red;">HR AUTOMATION</a></center>						
					</div>				
	    </div>
        <div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/Hiring Styles.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/Hiring Styles.pdf"  style="color:red;">HIRING STYLES</a></center>						
					</div>				
	    </div>
        <div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/Future_of_HR.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/Future_of_HR.pdf"  style="color:red;">FUTURE_OF_HR</a></center>						
					</div>				
	    </div>
        <div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/hiring-tactics-for-any-budget.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/hiring-tactics-for-any-budget.pdf"  style="color:red;">HIRING-TACTICS</a></center>						
					</div>				
	    </div>
		<div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/lts-create-the-perfect-profile.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/lts-create-the-perfect-profile.pdf" style="color:red;">PERFECT-PROFILE</a></center>						
					</div>				
	    </div>
		<div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/onboarding-checklist-ebook-final.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/onboarding-checklist-ebook-final.pdf"  style="color:red;">ONBOARDING</a></center>						
					</div>				
	    </div>				
		 </div>
		 <div id="city" style="display:none;">
        <div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/UltimateRecruiting.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/UltimateRecruiting.pdf"  style="color:red;">ULTIMATE RECRUITE</a></center>						
					</div>				
	    </div>
        <div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/workplace learning report.png" class="img-responsive" alt="">
						</p>						
							<center><a href="uploads/arc/workplace learning report.pdf"  style="color:red;">WORK PLACE</a></center>						
		</div>		
	    </div>	
		 <div class="col-lg-2">
    				<div class="cuadro_intro_hover " style="background-color:#cccccc;">
						<p style="text-align:center; margin-top:20px;">
							<img src="uploads/arc/image.png" class="img-responsive" alt="">
						</p>						
							<center><a href="" data-toggle="modal" data-target="#myModal" style="color:#f442dc;">ADD MORE</a></center>						
		</div>		
	    </div>	
		</div>
    </div>
	<br>
		
	<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
			 <b>HR ARTICLES</b>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>              
            </div>
            <div class="modal-body">
                <div class="row">
					    <?php			
						 if(isset($_POST["save"]))	
							{
											
										$name = mysqli_real_escape_string($conn, $_POST['name']);
										$email = mysqli_real_escape_string($conn, $_POST['email']); 
										$contactno= mysqli_real_escape_string($conn, $_POST['contactno']);
										$subject = mysqli_real_escape_string($conn, $_POST['subject']);
						
						
								$target_dir = "uploads/arc/";
								$base = basename($_FILES['resume']['name']); 
								//$target_file = $target_dir .random_string(5).basename($_FILES["resume"]["name"]);
								
								$uploadOk = 1;
								$resumeFileType = pathinfo($base,PATHINFO_EXTENSION);
								$file = uniqid() . "." . $resumeFileType;
								$filename = $target_dir .$file;  

								if ($_FILES["resume"]["size"] < 500000)
								{
									echo "<script>alert('Sorry, your  Articles size is too large.');</script>";
									
									$uploadOk = 0;
								}
								if($resumeFileType != "pdf") 
								{
									echo "<script>alert('Sorry, only PDF files are allowed.');</script>";
									
									$uploadOk = 0;
								}
								if ($uploadOk == 0) 
								{
									echo "<script>alert('Sorry, your articles was not uploaded.');</script>";
								} 
								else 
									
								{					
									if (move_uploaded_file($_FILES["resume"]["tmp_name"], $filename)) 
									{
									$sql = "INSERT INTO hr_articles(name,email,contactno,subject,resume) VALUES 
									('$name','$email','$contactno','$subject','$file')";
									if($conn->query($sql))
									{
									echo "<script>alert('Your article will be published by 24 hours, after screening by our Admin Team');</script>";			
									}												
									} 
									else 
									{
										echo "<script>alert('Sorry, there was an error uploading your Articles.');</script>";
										
									}
								}
							
							}
			
		?>
                    <div class="col-md-12">  
                                <form role="form" action="" method="post" class="form-horizontal"  enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="email" class="col-sm-2 control-label">
                                       Name</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="name" id="name" placeholder="Your Name" />
										<span id="error_name" class="text-danger"></span>
									</div>									
                                </div>
                                <div class="form-group">
                                    <label for="password" class="col-sm-2 control-label">
                                        Email</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" />
										<span id="error_email" class="text-danger"></span>
									</div>									
                                </div>
								<div class="form-group">
                                    <label for="password" class="col-sm-2 control-label">
                                        Contact Number</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="contactno" id="contactno" maxlength="10" placeholder="Enter your contact no" />
										<span id="error_phone" class="text-danger"></span>
									</div>									
                                </div>
								<div class="form-group">
                                    <label for="password" class="col-sm-2 control-label">
                                        Subject</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" />
										<span id="error_subject" class="text-danger"></span>
									</div>									
                                </div>
								<div class="form-group">
                                    <label for="password" class="col-sm-2 control-label">
                                        Upload File</label>
                                    <div class="col-sm-10">
										<input type="file" name="resume" id="message" class="form-control" required >                                        
										<span id="error_message" class="text-danger"></span>
								   </div>									
                                </div>								
                                <div class="row">                                    
                                    <div class="col-sm-10">
                                        <button type="submit" class="btn btn-primary btn-sm pull-right" id="submit" name="save">
                                            upload</button>                                        
                                    </div>
                                </div>
                                </form>       
                    </div>                    
                </div>
            </div>
        </div>
    </div>
</div>

		 <a href="#city" class="nav-toggle btn btn-primary pull-right">+ See More</a>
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

  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script src="js/jquery.twbsPagination.min.js"></script>
<script>
$(document).ready(function () {
    $('.nav-toggle').click(function () {
        var collapse_content_selector = $(this).attr('href');
        var toggle_switch = $(this);
        $(collapse_content_selector).toggle(function () {
            if ($(this).css('display') == 'none') {
				 $('html, body').animate({
              scrollTop: $("#about").offset().top
        });  
             toggle_switch.html('+ See More');  
            } else {
				 $('html, body').animate({
              scrollTop: $("#about").offset().top
        });  
                toggle_switch.html('See Less');
            }
        });
    });	
});
</script>
<script>
$(document).ready(function(){
		$flag=1;
    	$("#name").focusout(function(){
    		if($(this).val()==''){
        		$(this).css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			 $("#error_name").text("* You have to enter your name!");
        	}
        	else
        	{
        		$(this).css("border-color", "#2eb82e");
        		$('#submit').attr('disabled',false);
        		$("#error_name").text("");

        	}
       });
        $("#email").focusout(function(){
    		if($(this).val()==''){
        		$(this).css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			$("#error_email").text("* You have to enter your email!");
        	}
        	else
        	{
        		$(this).css("border-color", "#2eb82e");
        		$('#submit').attr('disabled',false);
        		$("#error_email").text("");
        	}
       });       
       
        $("#contactno").focusout(function(){
            $pho =$("#contactno").val();
    		if($(this).val()==''){
        		$(this).css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			$("#error_phone").text("* You have to enter your Phone Number!");
        	}
        	else if ($pho.length!=10)
        	{   
                    $(this).css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			$("#error_phone").text("* Lenght of Phone Number Should Be Ten");
        	}
        	else if(!$.isNumeric($pho))
        	{
        	        $(this).css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			$("#error_phone").text("* Phone Number Should Be Numeric");  
        	}
        	else{
        		$(this).css({"border-color":"#2eb82e"});
        		$('#submit').attr('disabled',false);
        		$("#error_phone").text("");
        	}

    	});
		 $("#subject").focusout(function(){
    		if($(this).val()==''){
        		$(this).css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			$("#error_subject").text("* You have to enter your Subject!");
        	}
        	else
        	{
        		$(this).css("border-color", "#2eb82e");
        		$('#submit').attr('disabled',false);
        		$("#error_subject").text("");
        	}
       });    
	   $("#message").focusout(function(){
    		if($(this).val()==''){
        		$(this).css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			$("#error_message").text("* You have to upload your HR Articles only PDF File!");
        	}
        	else
        	{
        		$(this).css("border-color", "#2eb82e");
        		$('#submit').attr('disabled',false);
        		$("#error_message").text("");
        	}
       });    

   		$( "#submit" ).click(function() {
   			if($("#name" ).val()=='')
   			{
        		$("#name").css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			 $("#error_name").text("* You have to enter your name!");
        	}
        	if($("#email" ).val()=='')
   			{
        		$("#email").css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			 $("#error_email").text("* You have to enter your email!");
        	}
   			if($("#subject" ).val()=='')
   			{
        		$("#subject").css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			 $("#error_subject").text("* You have to enter Subject!");
        	}
			if($("#message" ).val()=='')
   			{
        		$("#message").css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			 $("#error_message").text("* You have to upload HR Articles only PDF File!");
        	}
        	if($("#contactno" ).val()=='')
   			{
        		$("#contactno").css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			 $("#error_phone").text("* You have to enter your Phone Number!");
        	}
			});	
			
	});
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
