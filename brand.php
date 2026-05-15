<?php
session_start();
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
#about .content ul li {
    padding-bottom: 10px;
    padding-left: 1.28571429em;
    text-indent: -0.85714em;
}
body
{
	background:#eee;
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
    font-size: 11px;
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
    padding: 40px 0 30px 0 !important;
}
#services .box p {
    font-size: 14px;
    margin-left: 19px;
    margin-bottom: 0px;
    line-height: 24px;
	color:#636e7b;
	font-weight:500;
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
    font-size: 20px;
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
									alt="Company logo" height="35"  style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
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
  <div class="col-lg-6  content" id="services"> 
  <div class="box test">
          <center><h2>BRANDING</h2></center>
          </div> 
  <div class="tab-content">
	<div class="box fadeInRight" data-wow-delay="0.2s">
    <div id="home" class="tab-pane fade in active content">
	<p>Branding helps people differentiate between competition and quickly judge quality of one’s product or service.</p> 
	<p>Our portal is an excellent platform to build your <b>brand</b> and to showcase your  Company, Product, Work culture, Job Openings and Contacts.
</p>
	<br>
		<ul>
              <li><i class="ion-android-arrow-dropright-circle"></i> Our home page will have your website to reach out thousands of employers as well millions of job seekers.</li>
              <li><i class="ion-android-arrow-dropright-circle"></i> Customize your job listing with company logo to stand out.</li>
              <li><i class="ion-android-arrow-dropright-circle"></i> Create a unique job posting with customized templates as we guide,</li>
              <li><i class="ion-android-arrow-dropright-circle"></i> Reach out to the most relevant jobseekers with Targeted Banners.</li>              
            </ul>
    </div>         
  </div>
  </div>
</div>
    <div class="col-lg-6  content" id="services">
	        <div class="box wow fadeInLeft" data-wow-delay="0.2s">
		        <div class="row">	
                    <div class="col-md-4 col-sm-4 col-xs-12 ">
                        <div class="columns">
                            <ul class="price active-tb">
                                <li class="header">Entry Level</li>
                                <li class="grey">&#8377; 2,999<span>(Inclusive of all taxes)</span> </li><br>
                                <center> <b>Featured Advertisement</b> </center><br>
                                <li class="highlight"><i class="ion-android-checkmark-circle"></i>1 Month</li><br>
                                <li class="grey"><div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/6F1732D16B97E609DEE89C43E6072240' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <div class="columns">
                             <ul class="price active-tb">
                                <li class="header">Middle Level</li>
                                <li class="grey">&#8377; 4,999<span>(Inclusive of all taxes)</span> </li><br>
                                <center><b>Featured Advertisement</b></center><br>
                                <li class="highlight"><i class="ion-android-checkmark-circle"></i>3 Month</li><br>
                                <li class="grey"><div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/D398258F129DB24A0C6D4FF7C195F502' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-4 col-xs-12">
					<div class="columns">
                             <ul class="price active-tb">
                                <li class="header">Senior Level</li>
                                <li class="grey">&#8377; 5,999<span>(Inclusive of all taxes)</span> </li><br>
                                <center><b>Featured Advertisement</b></center><br>
                                <li class="highlight"><i class="ion-android-checkmark-circle"></i>6 Month</li><br>
                                <li class="grey"><div class='pm-button'><a href='https://www.payumoney.com/paybypayumoney/#/B9598EE4594D8B6826B1BC8363C74412' target='_blank'><img src='https://www.payumoney.com/media/images/payby_payumoney/new_buttons/21.png' /></a></div> </li> 
                                </ul>
                        </div> 
                    </div>
	            </div>	             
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

  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script src="js/jquery.twbsPagination.min.js"></script>
  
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
