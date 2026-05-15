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
  color: #040404;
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
	font-size:13px;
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
  ============================--> <header id="header">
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
  </header>

  <main id="main">
		 <section id="clients" class="wow fadeInUp">
				<div class="container">
					<div class="col-lg-12">
					<center><span  style="color:green;font-size:20px;font-family: roboto,serif; ">Privacy & Policy </span><span class="pull-right btn btn-primary" ><a href="#" id="close-window" style="color:white;">Close &times;</a></span></center>	
		<h2>Udhyog.com</h2>
  <p>Last Updated:16-03-2026</p>
  <p>Udhyog.com ("Udhyog", "we", "our", or "us") is committed to protecting the privacy and personal data of job seekers, employers, and all users who access or use the Udhyog platform. This Privacy Policy describes how we collect, use, store, share, and protect personal information in accordance with applicable laws and industry best practices.</p>
  <p>By accessing or using <a href="http://www.udhyog.com">www.udhyog.com</a>, you consent to the practices described in this Privacy Policy.</p>

  <hr>

  <h3>1. Scope of the Privacy Policy</h3>
  <p>This Privacy Policy applies to:</p>
  <ul>
    <li>Visitors of the Udhyog website</li>
    <li>Job seekers who create profiles</li>
    <li>Employers who post jobs or access candidate databases</li>
    <li>Recruiters and corporate partners</li>
    <li>Users of Udhyog mobile or web applications</li>
  </ul>

  <hr>

  <h3>2. Information We Collect</h3>
  <p><strong>Personal Information</strong></p>
  <ul>
    <li>Name</li>
    <li>Email address</li>
    <li>Phone number</li>
    <li>Address / location</li>
    <li>Resume / CV</li>
    <li>Education details</li>
    <li>Employment history</li>
    <li>Skills and professional qualifications</li>
  </ul>
  <p><strong>Employer Information</strong></p>
  <ul>
    <li>Company name</li>
    <li>Company contact details</li>
    <li>Job descriptions</li>
    <li>Hiring preferences</li>
  </ul>
  <p><strong>Technical Information</strong></p>
  <ul>
    <li>IP address</li>
    <li>Device type</li>
    <li>Browser type</li>
    <li>Cookies and usage data</li>
    <li>Log files and analytics</li>
  </ul>
  <p><strong>Sensitive Personal Information (if voluntarily provided)</strong></p>
  <ul>
    <li>Identification documents</li>
    <li>Financial information for paid services</li>
    <li>Other information required for employment verification</li>
  </ul>

  <hr>

  <h3>3. Purpose of Data Collection</h3>
  <ul>
    <li>To create and manage user accounts</li>
    <li>To connect job seekers with potential employers</li>
    <li>To allow employers to search candidate profiles</li>
    <li>To facilitate job applications and recruitment processes</li>
    <li>To provide customer support</li>
    <li>To improve our platform and services</li>
    <li>To prevent fraud or misuse</li>
    <li>To comply with legal and regulatory obligations</li>
  </ul>

  <hr>

  <h3>4. Consent and User Control</h3>
  <p>We collect and process personal data only with user consent or as permitted by applicable law. Users have the right to:</p>
  <ul>
    <li>Access their personal information</li>
    <li>Update or correct their information</li>
    <li>Withdraw consent</li>
    <li>Request deletion of their data</li>
  </ul>
  <p>Users can manage their personal information through their Udhyog account settings.</p>

  <hr>

  <h3>5. Data Sharing and Disclosure</h3>
  <p><strong>Employers and Recruiters</strong><br>When job seekers apply for jobs or make their profile searchable.</p>
  <p><strong>Service Providers</strong><br>Third-party vendors who support platform operations such as cloud hosting, analytics services, payment gateways, and messaging services.</p>
  <p><strong>Legal Authorities</strong><br>If required by law, government authorities, or court orders.</p>
  <p>Udhyog does <strong>not sell personal data to third parties</strong>.</p>

  <hr>

  <h3>6. Data Security</h3>
  <p>Udhyog implements reasonable security measures including:</p>
  <ul>
    <li>Encryption protocols</li>
    <li>Secure servers</li>
    <li>Access control mechanisms</li>
    <li>Periodic security audits</li>
    <li>Monitoring systems for unauthorized access</li>
  </ul>

  <hr>

  <h3>7. Data Retention</h3>
  <p>We retain personal information only for as long as necessary to provide services, comply with legal obligations, resolve disputes, and enforce our agreements. Inactive accounts or outdated data may be deleted or anonymized after a reasonable period.</p>

  <hr>

  <h3>8. Cookies and Tracking Technologies</h3>
  <p>Udhyog uses cookies and similar technologies to improve website functionality, analyze user behavior, personalize user experience, and enhance platform performance. Users may disable cookies through browser settings, although some services may be affected.</p>

  <hr>

  <h3>9. Third-Party Links</h3>
  <p>Udhyog may contain links to external websites. We are not responsible for the privacy practices of such websites. Users should review their respective privacy policies.</p>

  <hr>

  <h3>10. Children's Privacy</h3>
  <p>Udhyog services are intended for individuals <strong>18 years or older</strong>. We do not knowingly collect personal data from minors.</p>

  <hr>

  <h3>11. Data Breach Notification</h3>
  <p>In the event of a data breach affecting personal data, Udhyog will:</p>
  <ul>
    <li>Promptly investigate the incident</li>
    <li>Notify affected users where required</li>
    <li>Inform relevant regulatory authorities as per applicable law</li>
  </ul>

  <hr>

  <h3>12. International Data Transfers</h3>
  <p>User data may be processed or stored on servers located outside India where necessary, subject to applicable data protection laws and safeguards.</p>

  <hr>

  <h3>13. User Responsibilities</h3>
  <ul>
    <li>Maintaining confidentiality of account credentials</li>
    <li>Ensuring accuracy of their information</li>
    <li>Complying with applicable laws while using the platform</li>
  </ul>

  <hr>

  <h3>14. Grievance Officer</h3>
  <p>
    <strong>Grievance Officer</strong><br>
    Udhyog.com<br>
    Email: <a href="mailto:support@udhyog.com">support@udhyog.com</a><br>
    Address: [Insert Company Address]
  </p>

  <hr>

  <h3>15. Updates to This Privacy Policy</h3>
  <p>Udhyog may update this Privacy Policy periodically to reflect legal changes, technological advancements, and service improvements. Updated policies will be posted on this page.</p>

  <hr>

  <h3>16. Contact Us</h3>
  <p>
    <strong>Email:</strong> <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a><br>
    <strong>Website:</strong> <a href="http://www.udhyog.com">www.udhyog.com</a>
  </p>

  <hr><hr>

  <h1>EMPLOYER AGREEMENT</h1>
  <ul>
    <li>Post lawful job opportunities</li>
    <li>Protect candidate confidentiality</li>
    <li>Avoid misuse of candidate data</li>
    <li>Comply with labour and employment laws</li>
  </ul>
  <p>Udhyog.com may <strong>remove job postings or suspend employer accounts</strong> violating these obligations.</p>

  <hr>

  <h1>JOB SEEKER AGREEMENT</h1>
  <ul>
    <li>Provide truthful professional information</li>
    <li>Maintain account security</li>
    <li>Use the platform only for lawful job search purposes</li>
  </ul>
  <p>Udhyog.com does <strong>not guarantee employment outcomes</strong>.</p>

  <hr>

  <h1>WEBSITE DISCLAIMER</h1>
  <p>The content available on Udhyog.com is provided for <strong>general recruitment purposes only</strong>. Udhyog.com does not guarantee:</p>
  <ul>
    <li>Job placement</li>
    <li>Employer credibility</li>
    <li>Candidate suitability</li>
    <li>Hiring decisions</li>
  </ul>
  <p>Users should conduct their own <strong>verification and due diligence</strong>.</p>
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
