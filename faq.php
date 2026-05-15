
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>udhyog</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <<!-- Favicons -->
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
  
  <link rel="stylesheet" href="css/reset.css"> <!-- CSS reset -->
	  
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
    background: #fff;
    transition: 0.4s;
}

#services .box p {
    font-size: 14px;
    margin-left: 19px;
    margin-bottom: 0px;
    line-height: 24px;
	color:#388e3c;
}
#services .box h4 {
    margin-left: 9px;
    font-weight: 700;
    margin-bottom: 8px;
    font-size: 19px;
    padding: 5px;
}
body {
     font-family: roboto,serif;
     font-weight: 400;
	 background:#eee;
}
.btn-primary
{
	cursor:text!important;
	margin-left: 15px;
}
.test {
    background: cadetblue;
    padding: 25px;
}
.btn
{
	padding:10px!important;
	line-height: 0px!important;
}	
p
{	margin:0px!important;
	padding-left:15px!important;
	padding-top:5px!important;
}
    .list_style {
    padding-left: 15px;
    padding-top: 5px;
}
footer ul li {
  
    font-size: 16px;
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
		 <section id="services" class="wow fadeInUp">
			<div class="container test">			
				<div class="row">		
					<div class="col-lg-8">					
						<div id="accordion" >
						<center><h2>Frequently Asked Questions(FAQs)</h2></center>
						<div class="card">
							<div class="card-header" id="headingOne">
							<h5 class="mb-0">
								<button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
								Q: How to Register?
								</button>
							</h5>
							</div>						
							<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
							<div class="card-body">
								<button type="button" class="btn btn-primary btn-xs">Answer :</button>
								<p>Your details such as email and phone number are required to create an account, as we use them to communicate with you. Recruiters also need these details for reaching out to you with jobs.</p>
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingTwo">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
								Q: How long it takes for the Verification?
								</button>
							</h5>
							</div>
							<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
							<div class="card-body">
								<button type="button" class="btn btn-primary btn-xs">Answer :</button>
								<p>
								All information and documents you submit for account verification are reviewed through our automated or manual verification methods. Depending on which method can be used to verify your details, account verification times can vary..</p>
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingThree">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">	Q: How to Login?</button>
							</h5>
							</div>
							<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
							<div class="card-body">
								<button type="button" class="btn btn-primary btn-xs">Answer :</button>
								<p>
								
								</p>
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingFour">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">	Q: How to Retrieve my password?</button>
							</h5>
							</div>
							<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
							<div class="card-body">
								<button type="button" class="btn btn-primary btn-xs">Answer :</button>
								<p>
									If you have forgotten the password of your account, you need to reset it.</p>
									<p>To reset your password:</p>
									<p>
                                                    <ol>
                                                        <li class="list_style">1. Click on the Forgot Password? link on the Login Page. </li>
                                                        <li class="list_style">2. Enter either your user name or the e-mail address with which you created your profile. Click Go.</li>
                                                        <li class="list_style">3. We send an email to your registered email address with forget Password link.Then Change your password and click submit button </li>                                                        
                                                        <li class="list_style">4. This takes you to a page where you can enter the new password for logging into your account.</li>
                                                    </ol>    
                                                </p>
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingFive">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">	Q: Can I download resume from the site without uploading my resume?</button>
							</h5>
							</div>
							<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
							<div class="card-body">
								<button type="button" class="btn btn-primary btn-xs">Answer :</button>
								<p>
									If you have forgotten the password of your account, you need to reset it.</p>
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingsix">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">	Q: Can I improve my resume?
</button>
							</h5>
							</div>
							<div id="collapsesix" class="collapse" aria-labelledby="headingsix" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingseven">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseseven" aria-expanded="false" aria-controls="collapseseven">	Q: Can I get Training to improve my interview skills?</button>
							</h5>
							</div>
							<div id="collapseseven" class="collapse" aria-labelledby="headingseven" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingeight">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseeight" aria-expanded="false" aria-controls="collapseeight">	Q: How to reach Udhyog office?</button>
							</h5>
							</div>
							<div id="collapseeight" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingnine">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsenine" aria-expanded="false" aria-controls="collapsenine">	Q: How to approach for the right job?</button>
							</h5>
							</div>
							<div id="collapsenine" class="collapse" aria-labelledby="headingnine" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingten">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseten" aria-expanded="false" aria-controls="collapseten">	Q: How to find right candidates for the right job?</button>
							</h5>
							</div>
							<div id="collapseten" class="collapse" aria-labelledby="headingten" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingele">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseele" aria-expanded="false" aria-controls="collapseele">	Q: How to do payments?</button>
							</h5>
							</div>
							<div id="collapseele" class="collapse" aria-labelledby="headingele" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingtwl">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsetwl" aria-expanded="false" aria-controls="collapsetwl">	Q: Can I get guarantee on the Payment towards requested service?</button>
							</h5>
							</div>
							<div id="collapsetwl" class="collapse" aria-labelledby="headingtwl" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingthi">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsethi" aria-expanded="false" aria-controls="collapsethi">	Q: Can I pay after the satisfied service?</button>
							</h5>
							</div>
							<div id="collapsethi" class="collapse" aria-labelledby="headingthi" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingfourt">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsefourt" aria-expanded="false" aria-controls="collapsefourt">	Q: How to download resumes?</button>
							</h5>
							</div>
							<div id="collapsefourt" class="collapse" aria-labelledby="headingfourt" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingfif">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsefif" aria-expanded="false" aria-controls="collapsefif">	Q: How to delete my account?</button>
							</h5>
							</div>
							<div id="collapsefif" class="collapse" aria-labelledby="headingfif" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingsixt">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsesixt" aria-expanded="false" aria-controls="collapsesixt">	Q: What kind of services of Udhyog?</button>
							</h5>
							</div>
							<div id="collapsesixt" class="collapse" aria-labelledby="headingsixt" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>						
						<div class="card">
							<div class="card-header" id="headingseve">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseseve" aria-expanded="false" aria-controls="collapseseve">	Q: Can I post my services in Udhyog?</button>
							</h5>
							</div>
							<div id="collapseseve" class="collapse" aria-labelledby="headingseve" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingeig">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseeig" aria-expanded="false" aria-controls="collapseeig">	Q: Can I develop my company brand through Udhyog?
</button>
							</h5>
							</div>
							<div id="collapseeig" class="collapse" aria-labelledby="headingeig" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingnin">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsenin" aria-expanded="false" aria-controls="collapsenin">	Q: How can I confirm the status of service availed?</button>
							</h5>
							</div>
							<div id="collapsenin" class="collapse" aria-labelledby="headingnin" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						<div class="card">
							<div class="card-header" id="headingtwenty">
							<h5 class="mb-0">
								<button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapsetwenty" aria-expanded="false" aria-controls="collapsetwenty">	Q: What is you refund policy if I am not satisfied?</button>
							</h5>
							</div>
							<div id="collapsetwenty" class="collapse" aria-labelledby="headingtwenty" data-parent="#accordion">
							<div class="card-body">
								Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
							</div>
							</div>
						</div>
						
						</div>	
					</div>						
					<div class="col-lg-4">
					<br><br>
						<div class="box">					
									<center><b>Write to us,</b><center>
									<center><a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a></center>
									<center><span >Call us,</span><center>
                    			    <h4 class="title">044 -3007 3007</a></h4>
                                    <center><span >Working Time</span><center>
                    			    <h4 class="title">(10 AM to 6 PM )</a></h4>
                    			    <center><span >(Mon ~ Sat)</span><center>
						</div>
						<div class="box">	
				<center><span >Helpline</span><center>
			  <h4 class="title">044 -3007 3007</a></h4>
             <center><span >Office Timing</span><center>
			  <h4 class="title">(10 AM to 6 PM )</a></h4>
			  <center><span >Queries</span><center>
			   <center><a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a></center>
			  
            </div>
					</div>
				</div>
			</div>
					
					
 </section>
 <br>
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
