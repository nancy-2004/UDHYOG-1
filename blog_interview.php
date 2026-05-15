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
.dropdown-header {
    font-size: 15px;
    color: black;
    font-weight: 700!important;
    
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
						    <li><a href="https://www.udhyog.com/Resume/index.php"  >Resume Writing</a></li>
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
  </header>
 

  <main id="main">

    <section id="about">
   <div class="container">		
  <div class="row">
  <div class="col-lg-10  content" id="services"> 
  <div class="box test">
          <center><h2>INTERVIEW TIPS</h2></center>
          </div> 
  <div class="tab-content">  
	<div class="box fadeInRight" data-wow-delay="0.2s">
    <div id="home">		
	
			<b> 1. Practice and Prepare</b>
				<p>Review the typical job interview questions employers ask, and practice your answers. Strong answers are those that are specific but concise, drawing on concrete examples that highlight your skills and back up your resume. Your answers should also emphasize the skills that are most important to the employer and relevant to the position. Be sure to review the job listing, make a list of the requirements, and match them to your experience.</p>
				<p>Note that even the most well-prepared response will fall short if it does not answer the exact question you are being asked. While it’s important to familiarize yourself with best answers, it’s equally important to listen carefully during your interview in order to ensure your responses give the interviewer the information they are looking for.</p>
				<p>Also, have a list of your own questions to ask the employer ready. In almost every interview, you’ll be asked if you have any questions for the interviewer. It is important to have at least one or two questions prepared in order to demonstrate your interest in the organization. Otherwise, you might come across as apathetic, which is a major turnoff for hiring managers.</p> 
			<b> 2. Develop a Connection with the Interviewer</b>
				<p>In addition to indicating what you know about the company, you should also try to develop a connection with your interviewer. Know the interviewer's name, and use it during the job interview. (If you're not sure of the name, call and ask prior to the interview. And, listen very carefully during introductions. If you’re prone to forgetting names, jot it down somewhere discreet, like in small letters at the bottom of your notepad.) </p>
				<p>Ultimately, building rapport and making a personal connection with your interviewer can up your chances of getting hired. People tend to hire candidates they like and who seem to be a good fit for the company's culture.</p>
			<b> 3. Research the Company, and Show What You Know</b>
				<p>Do your homework and research the employer and the industry, so you are ready for the interview question, "What do you know about this company?" If this question is not asked, you should try to demonstrate what you know about the company on your own.</p>
				<p>You can do this by tying what you’ve learned about the company into your responses. For example, you might say, “I noticed that when you implemented a new software system last year, your customer satisfaction ratings improved dramatically. I am well-versed in the latest technologies from my experience with developing software at ABC, and appreciate a company who strives to be a leader in its industry.”</p>
				<p>You should be able to find out a lot of information about the company’s history, mission and values, staff, culture, and recent successes on its website. If the company has a blog and a social media presence, they can be useful places to look, too.</p>
			<b> 4. Get Ready Ahead of Time</b>	
				<p>Don't wait until the last minute to pick out an interview outfit, print extra copies of your resume, or find a notepad and pen. Have one good interview outfit ready, so you can interview on short notice without having to worry about what to wear. When you have an interview lined up, get everything ready the night before.</p>
				<p>Not only will planning out everything (from what shoes you will wear, to how you’ll style your hair, to what time you will leave and how you’ll get there) buy you time in the morning, it will also save you from having to make decisions, which means you can use that brain power for your interview.</p>
				<p>Make sure your interview attire is neat, tidy, and appropriate for the type of firm you are interviewing with. Bring a nice portfolio with extra copies of your resume. Include a pen and paper for note-taking.</p>
			<b> 5. Be On Time (That Means Early)</b>
				<p>Be on time for the interview. On time means five to ten minutes early. If need be, drive to the interview location ahead of time so you know exactly where you are going and how long it will take to get there. Take into account the time of your interview so you can adjust for local traffic patterns at that time. Give yourself a few extra minutes to visit the restroom, check your outfit, and calm your nerves.</p>
			<b> 6. Try to Stay Calm</b>	
				<p>During the job interview, try to relax and stay as calm as possible. Remember that your body language says as much about you as your answers to the questions. Proper preparation will allow you to exude confidence.</p>
				<p>As you answer questions, maintain eye contact with the interviewer. Be sure to pay attention to the question so that you don’t forget it, and listen to the entire question (using active listening) before you answer, so you know exactly what the interviewer is asking. Avoid cutting off the interviewer at all costs, especially when he or she is asking questions. If you need to take a moment to think about your answer, that’s totally fine, and is a better option than starting out with multiple “ums” or “uhs.”</p>
				<p>Check out these tips on avoiding job interview stress to help keep your nerves calm. If the thought of a job interview puts you in panic mode, reviewing these interview tips for introverts will be a great place to start.</p>
			<b> 7. Follow-Up After the Interview</b>	
				<p>Always follow up with a thank-you note reiterating your interest in the position. You can also include any details you may have forgotten to mention during your interview. If you interview with multiple people from the same company, send each one a personal note. Send your thank-you email within 24 hours of your interview.</p>
				<b style="color:red;">&nbsp;&nbsp;&nbsp;&nbsp;Watch Now: How Honest Should You Be in an Interview?</b>
				<ul>
					<li><i class="ion-arrow-right-c"></i>Bonus Tips</li>
					<li><i class="ion-arrow-right-c"></i>Avoid These Common Interview Mistakes</li>
					<li><i class="ion-arrow-right-c"></i>What shouldn't you do when interviewing? Here are the most common job interview mistakes, blunders, and errors a candidate looking for employment can make. Take the time to review these mistakes before your interview, so you don't have to stress out about blunders after it.</li>
				</ul>
				<b>&nbsp;&nbsp;&nbsp;&nbsp;Successfully Handle Any Type of Interview</b>
				<p><br>Review tips on how to handle interviews that are different from a typical one-on-one meeting. These include tips for phone interviews, second interviews, lunch and dinner interviews, behavioural interviews, interviewing in public, and more advice for interview success. Also review these signs that your job interview went well, so you can see what skills you may need to brush up for next time.</p>
				
    </div> 
		<div id="city" style="display:none;">		
	
			<b> 8. Practice and Prepare</b>
				<p>Review the typical job interview questions employers ask, and practice your answers. Strong answers are those that are specific but concise, drawing on concrete examples that highlight your skills and back up your resume. Your answers should also emphasize the skills that are most important to the employer and relevant to the position. Be sure to review the job listing, make a list of the requirements, and match them to your experience.</p>
				<p>Note that even the most well-prepared response will fall short if it does not answer the exact question you are being asked. While it’s important to familiarize yourself with best answers, it’s equally important to listen carefully during your interview in order to ensure your responses give the interviewer the information they are looking for.</p>
				<p>Also, have a list of your own questions to ask the employer ready. In almost every interview, you’ll be asked if you have any questions for the interviewer. It is important to have at least one or two questions prepared in order to demonstrate your interest in the organization. Otherwise, you might come across as apathetic, which is a major turnoff for hiring managers.</p> 
			<b> 9. Develop a Connection with the Interviewer</b>
				<p>In addition to indicating what you know about the company, you should also try to develop a connection with your interviewer. Know the interviewer's name, and use it during the job interview. (If you're not sure of the name, call and ask prior to the interview. And, listen very carefully during introductions. If you’re prone to forgetting names, jot it down somewhere discreet, like in small letters at the bottom of your notepad.) </p>
				<p>Ultimately, building rapport and making a personal connection with your interviewer can up your chances of getting hired. People tend to hire candidates they like and who seem to be a good fit for the company's culture.</p>
			<b> 10. Research the Company, and Show What You Know</b>
				<p>Do your homework and research the employer and the industry, so you are ready for the interview question, "What do you know about this company?" If this question is not asked, you should try to demonstrate what you know about the company on your own.</p>
				<p>You can do this by tying what you’ve learned about the company into your responses. For example, you might say, “I noticed that when you implemented a new software system last year, your customer satisfaction ratings improved dramatically. I am well-versed in the latest technologies from my experience with developing software at ABC, and appreciate a company who strives to be a leader in its industry.”</p>
				<p>You should be able to find out a lot of information about the company’s history, mission and values, staff, culture, and recent successes on its website. If the company has a blog and a social media presence, they can be useful places to look, too.</p>
			<b> 11. Get Ready Ahead of Time</b>	
				<p>Don't wait until the last minute to pick out an interview outfit, print extra copies of your resume, or find a notepad and pen. Have one good interview outfit ready, so you can interview on short notice without having to worry about what to wear. When you have an interview lined up, get everything ready the night before.</p>
				<p>Not only will planning out everything (from what shoes you will wear, to how you’ll style your hair, to what time you will leave and how you’ll get there) buy you time in the morning, it will also save you from having to make decisions, which means you can use that brain power for your interview.</p>
				<p>Make sure your interview attire is neat, tidy, and appropriate for the type of firm you are interviewing with. Bring a nice portfolio with extra copies of your resume. Include a pen and paper for note-taking.</p>
			<b> 12. Be On Time (That Means Early)</b>
				<p>Be on time for the interview. On time means five to ten minutes early. If need be, drive to the interview location ahead of time so you know exactly where you are going and how long it will take to get there. Take into account the time of your interview so you can adjust for local traffic patterns at that time. Give yourself a few extra minutes to visit the restroom, check your outfit, and calm your nerves.</p>
			<b> 13. Try to Stay Calm</b>	
				<p>During the job interview, try to relax and stay as calm as possible. Remember that your body language says as much about you as your answers to the questions. Proper preparation will allow you to exude confidence.</p>
				<p>As you answer questions, maintain eye contact with the interviewer. Be sure to pay attention to the question so that you don’t forget it, and listen to the entire question (using active listening) before you answer, so you know exactly what the interviewer is asking. Avoid cutting off the interviewer at all costs, especially when he or she is asking questions. If you need to take a moment to think about your answer, that’s totally fine, and is a better option than starting out with multiple “ums” or “uhs.”</p>
				<p>Check out these tips on avoiding job interview stress to help keep your nerves calm. If the thought of a job interview puts you in panic mode, reviewing these interview tips for introverts will be a great place to start.</p>
			<b> 14. Follow-Up After the Interview</b>	
				<p>Always follow up with a thank-you note reiterating your interest in the position. You can also include any details you may have forgotten to mention during your interview. If you interview with multiple people from the same company, send each one a personal note. Send your thank-you email within 24 hours of your interview.</p>
				<b style="color:red;">&nbsp;&nbsp;&nbsp;&nbsp;Watch Now: How Honest Should You Be in an Interview?</b>
				<ul>
					<li><i class="ion-arrow-right-c"></i>Bonus Tips</li>
					<li><i class="ion-arrow-right-c"></i>Avoid These Common Interview Mistakes</li>
					<li><i class="ion-arrow-right-c"></i>What shouldn't you do when interviewing? Here are the most common job interview mistakes, blunders, and errors a candidate looking for employment can make. Take the time to review these mistakes before your interview, so you don't have to stress out about blunders after it.</li>
				</ul>
				<b>&nbsp;&nbsp;&nbsp;&nbsp;Successfully Handle Any Type of Interview</b>
				<p><br>Review tips on how to handle interviews that are different from a typical one-on-one meeting. These include tips for phone interviews, second interviews, lunch and dinner interviews, behavioural interviews, interviewing in public, and more advice for interview success. Also review these signs that your job interview went well, so you can see what skills you may need to brush up for next time.</p>
    </div>	
  </div>
  <a href="https://www.udhyog.com/job_interviewskill.php" class="nav-toggle btn btn-primary">Interview Skill Up</a>
  <a href="#city" class="nav-toggle btn btn-primary pull-right"><b>+ Read More</b></a>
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
<script>
$(document).ready(function () {
    $('.nav-toggle').click(function () {
        var collapse_content_selector = $(this).attr('href');
        var toggle_switch = $(this);
        $(collapse_content_selector).toggle(function () {
            if ($(this).css('display') == 'none') {
                toggle_switch.html('Read More');
            } else {
                toggle_switch.html('Read Less');
            }
        });
    });

});
</script>
</body>
</html>
