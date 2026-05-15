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
  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">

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
  
  <link rel="stylesheet" href="css1/plugins.css">
  <link rel="stylesheet" href="css1/main.css">
  
</head>
<style>
.dropdown-header {
    font-size: 15px;
    color: black;
    font-weight: 700!important;
    
}
#services .box {
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 10px 10px 10px rgba(73, 78, 92, 0.1);
    background: #f1e4e4;
    transition: 0.4s;
}
#about .content h3 {
  color: #555;
  font-weight: 300;
  font-size: 35px;
  line-height: 0px !important;
  font-style: italic;
}
#services .box p {
    font-size: 14px;
    margin-left: 19px;
    margin-bottom: 0px;
    line-height: 24px;
	color:#388e3c;
}
body {
     font-family: roboto,serif;
     font-weight: 400;
}

.hd4
{
font: 400 15px arial;
font-family:roboto,serif;
padding: 9px;
}
.hd6
{
font: 400 15px roboto,serif;
margin-top: 6px;
padding: 9px;
}
.hp1
{
	font-size:12px;
	padding-left: 9px;
}
.hp{
 text-align: justify;
 margin-left:10px;
 font-family:roboto,serif;
 font-size:13px;
     
 }
 h5
 {
	 margin:0px;
 }
 h6
 {
	 margin:0px;
 }
 p {
    padding: 0;
    margin: 0 0 10px 0;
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
  </header>
  
  <main id="main">
		 <section id="clients" class="wow fadeInUp">
				<div class="container">
					<div class="col-lg-12">
						
						<center><span  style="color:black;font-size:20px;font-family: roboto,serif; ">Terms & Conditions </span><span class="pull-right btn btn-primary"><a href="#" id="close-window" style="color:white;">Close &times;</a></span></center>
<br>
 
<h1 style="font-size: 22px;">TERMS OF USE</h1>
  <h2 style="font-size:21px;">Udhyog.com</h2>
  <p>Last Updated:16-03-2026</p>

  <hr>

  <h3>1. Introduction</h3>
  <p>Welcome to <strong>Udhyog.com</strong>, an online employment marketplace that connects <strong>job seekers and employers</strong>.</p>
  <p>These Terms of Use govern access to and use of:</p>
  <ul>
    <li>Udhyog.com website</li>
    <li>Mobile applications</li>
    <li>Related digital services</li>
  </ul>
  <p>(collectively referred to as the <strong>"Platform"</strong>).</p>
  <p>By accessing or using the Platform, you agree to be legally bound by these Terms. If you do not agree with these Terms, you must discontinue use of the Platform immediately.</p>
  <p>Udhyog.com operates as a <strong>technology platform facilitating employment connections</strong> and does not act as an employer, recruiter, or employment agency unless explicitly stated.</p>

  <hr>

  <h3>2. Definitions</h3>
  <p><strong>Platform</strong><br>The Udhyog.com website, applications, and related services.</p>
  <p><strong>User</strong><br>Any individual or entity accessing the Platform.</p>
  <p><strong>Job Seeker</strong><br>A user seeking employment opportunities.</p>
  <p><strong>Employer / Recruiter</strong><br>Any company, consultant, or individual posting job opportunities.</p>
  <p><strong>Content</strong><br>Includes resumes, job listings, text, images, company information, videos, and other materials uploaded to the Platform.</p>
  <p><strong>Services</strong><br>All digital recruitment services offered through Udhyog.com.</p>

  <hr>

  <h3>3. Eligibility</h3>
  <p>To use Udhyog.com, users must:</p>
  <ul>
    <li>Be <strong>at least 18 years old</strong></li>
    <li>Have the <strong>legal capacity to enter a binding agreement</strong></li>
    <li>Provide <strong>accurate and complete information</strong></li>
  </ul>
  <p>Users representing companies must confirm they have the <strong>authority to act on behalf of their organization</strong>.</p>
  <p>Udhyog.com reserves the right to <strong>verify identity and reject registrations</strong> where necessary.</p>

  <hr>

  <h3>4. Account Registration</h3>
  <p>Certain services require creating an account. Users agree to:</p>
  <ul>
    <li>Provide <strong>accurate information</strong></li>
    <li>Keep login credentials confidential</li>
    <li>Be responsible for activities conducted under their account</li>
  </ul>
  <p>Users must immediately notify Udhyog.com of any <strong>unauthorized access or security breach</strong>.</p>
  <p>Udhyog.com reserves the right to <strong>suspend or terminate accounts</strong> suspected of misuse, fraud, or policy violations.</p>

  <hr>

  <h3>5. Services Offered</h3>
  <p>Udhyog.com provides an <strong>online recruitment platform</strong> that enables:</p>
  <p><strong>Job Seekers to:</strong></p>
  <ul>
    <li>Create professional profiles</li>
    <li>Upload resumes</li>
    <li>Apply for jobs</li>
    <li>Receive job alerts</li>
  </ul>
  <p><strong>Employers to:</strong></p>
  <ul>
    <li>Post job opportunities</li>
    <li>Search candidate profiles</li>
    <li>Communicate with job seekers</li>
  </ul>
  <p>Udhyog.com acts <strong>only as a technology intermediary</strong> and <strong>does not guarantee</strong>:</p>
  <ul>
    <li>Job placement</li>
    <li>Candidate selection</li>
    <li>Employer credibility</li>
    <li>Employment outcomes</li>
  </ul>

  <hr>

  <h3>6. User Responsibilities</h3>
  <p>Users agree <strong>not to</strong>:</p>
  <ul>
    <li>Upload false or misleading information</li>
    <li>Post unlawful, offensive, defamatory, or harmful content</li>
    <li>Violate intellectual property rights</li>
    <li>Attempt unauthorized access to the platform</li>
    <li>Use automated scraping or bots</li>
    <li>Distribute spam or unsolicited messages</li>
    <li>Impersonate another person or organization</li>
  </ul>
  <p>Udhyog.com reserves the right to <strong>remove or restrict content that violates these policies</strong>.</p>

  <hr>

  <h3>7. Employer Responsibilities</h3>
  <p>Employers using Udhyog.com agree to:</p>
  <ul>
    <li>Post <strong>genuine job opportunities</strong></li>
    <li>Provide <strong>accurate job descriptions</strong></li>
    <li>Comply with <strong>Indian labour laws</strong></li>
    <li>Avoid <strong>discriminatory hiring practices</strong>, unless legally justified</li>
    <li><strong>Not charge job seekers for employment opportunities</strong></li>
  </ul>
  <p>Employers must <strong>not misuse candidate data</strong> for unrelated marketing, resale, or data harvesting.</p>
  <p>Udhyog.com may <strong>suspend employer accounts</strong> that post fraudulent jobs, request money from candidates, or violate employment regulations.</p>

  <hr>

  <h3>8. Resume Database</h3>
  <p>Job seekers may upload resumes and professional information to the Platform.</p>
  <p>By uploading content, users grant Udhyog.com a <strong>limited license to</strong> store, process, display, and share resumes with potential employers for recruitment purposes.</p>
  <p>Users remain responsible for the <strong>accuracy and legality of submitted information</strong>.</p>
  <p>Udhyog.com does <strong>not guarantee that employers will contact job seekers</strong>.</p>

  <hr>

  <h3>9. Data Privacy &amp; Protection</h3>
  <p>Udhyog.com collects and processes personal information in accordance with:</p>
  <ul>
    <li><strong>Digital Personal Data Protection Act, 2023 (India)</strong></li>
    <li><strong>Information Technology Act</strong></li>
    <li>Applicable privacy regulations</li>
  </ul>
  <p>Personal data may be used to provide recruitment services, improve platform functionality, send job alerts and service updates, and enhance matching algorithms.</p>
  <p>Users may request <strong>data access, correction, or deletion</strong> subject to legal limitations.</p>

  <hr>

  <h3>10. Artificial Intelligence &amp; Automated Systems</h3>
  <p>Udhyog.com may use <strong>AI-driven tools and automated algorithms</strong> to recommend jobs, match candidates with employers, detect fraudulent activity, and improve platform experience.</p>
  <p>These tools assist decision-making but <strong>do not guarantee employment outcomes</strong>.</p>

  <hr>

  <h3>11. Intellectual Property</h3>
  <p>All platform materials including logos, trademarks, software, website design, and content structure are owned by <strong>Udhyog.com or its licensors</strong>.</p>
  <p>Users may not reproduce, copy, distribute, or commercially exploit platform materials without written permission.</p>

  <hr>

  <h3>12. Limitation of Liability</h3>
  <p>Udhyog.com is <strong>not responsible for</strong>:</p>
  <ul>
    <li>Accuracy of job listings</li>
    <li>Employer credibility</li>
    <li>Candidate authenticity</li>
    <li>Hiring decisions made by employers</li>
    <li>Disputes between employers and job seekers</li>
    <li>Financial losses arising from job offers</li>
  </ul>
  <p>Users interact with the Platform <strong>at their own risk</strong>.</p>

  <hr>

  <h3>13. Fraud Prevention &amp; Safety</h3>
  <p>Users should remain cautious during recruitment interactions. Udhyog.com strongly advises:</p>
  <ul>
    <li>Never pay money for job offers</li>
    <li>Verify employer legitimacy</li>
    <li>Report suspicious listings</li>
  </ul>
  <p>Udhyog.com is <strong>not liable for fraudulent activities conducted outside the Platform</strong>.</p>

  <hr>

  <h3>14. Suspension or Termination</h3>
  <p>Udhyog.com may suspend or terminate access if users violate these Terms, engage in fraud or misrepresentation, misuse platform data, or compromise system security.</p>

  <hr>

  <h3>15. Platform Availability</h3>
  <p>Udhyog.com strives to maintain reliable services but does not guarantee uninterrupted access, error-free operation, or continuous platform availability. Maintenance or upgrades may temporarily affect accessibility.</p>

  <hr>

  <h3>16. Changes to Terms</h3>
  <p>Udhyog.com may update these Terms periodically. Users will be notified through the website or email. Continued use of the Platform constitutes <strong>acceptance of revised Terms</strong>.</p>

  <hr>

  <h3>17. Governing Law &amp; Jurisdiction</h3>
  <p>These Terms are governed by the <strong>laws of India</strong>. Any disputes shall be subject to the jurisdiction of the courts located in <strong> Chennai</strong>.</p>

  <hr><hr>
					</div>       

      </div>
    </section>
    
   <footer class="nb-footer wow fadeInUp">
                <?php include "footer.php"; ?>
    </footer>

  </main>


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
  <script src="lib/sticky/sticky.js"></script>

  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script type="text/javascript">
  document.getElementById("close-window").addEventListener("click", function(){ 
       window.close();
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
