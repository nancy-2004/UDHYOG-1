<?php
#this is Login form page , if user is already logged in then we will not allow user to access this page by executing isset($_SESSION["uid"])
#if below statment return true then we will send user to their profile.php page
if(isset($_SESSION["uid"])){
	header("location:profile.php");
}
//in action.php page if user click on "ready to checkout" button that time we will pass data in a form from action.php page
if (isset($_POST["login_user_with_product"])) {
	//this is product list array
	$product_list = $_POST["product_id"];
	//here we are converting array into json format because array cannot be store in cookie
	$json_e = json_encode($product_list);
	//here we are creating cookie and name of cookie is product_list
	setcookie("product_list",$json_e,strtotime("+1 day"),"/","","",TRUE);
	

}
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta content="width=device-width, initial-scale=1.0" name="viewport">
		<title>Job Flash | udhyog</title>
		
		<meta name="google-site-verification" content="-bQcql4qPkKXR7fRY8QSdvLUhpFrjqQwz1taR9zTUec" />
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta name="keywords" content="Jobs , Recruitment , Job Search, Employment , Job Vacancies, Jobs in Chennai,Jobs in Chennai For Fresher, Jobs in india, Job Portal,Job Portal in india ">
        <!-- Search Engine -->
        <meta name="description" content="Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com Connect with 20,000+ employers. Apply to Millions of job opportunities across top companies, industr…">
        <meta name="image" content="https://www.udhyog.com/img/favicon.jpg">
        <!-- Schema.org for Google -->
        <meta itemprop="name" content="udhyog">
        <meta itemprop="description" content="Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com Connect with 20,000+ employers. Apply to Millions of job opportunities across top companies, industr…">
        <meta itemprop="image" content="https://www.udhyog.com/img/favicon.jpg">
        <!-- Twitter -->
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="udhyog">
        <meta name="twitter:description" content="Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com Connect with 20,000+ employers. Apply to Millions of job opportunities across top companies, industr…">
        <meta name="twitter:image:src" content="img/favicon.jpg">
        <!-- Open Graph general (Facebook, Pinterest & Google+) -->
        <meta name="og:title" content="udhyog">
        <meta name="og:description" content="Jobs - Recruitment - Job Search - Employment - Job Vacancies - udhyog.com Connect with 20,000+ employers. Apply to Millions of job opportunities across top companies, industr…">
        <meta name="og:image" content="img/favicon.jpg">
        <meta name="og:url" content="https://www.udhyog.com">
        <meta name="og:site_name" content="udhyog">
        <meta name="og:type" content="website">

        <!-- Favicons -->
        <link href="../img/favicon.jpg" rel="icon">
        <link href="img/apple-touch-icon.png" rel="apple-touch-icon">
      
		<link rel="stylesheet" href="css/bootstrap.min.css"/>
		<link rel="stylesheet" type="text/css" href="style.css">
		<link rel="stylesheet" type="text/css" href="../css/resumedatabase.css">
		<link href="../css/style.css" rel="stylesheet">		
		<link href="../css/font-awesome/css/font-awesome.min.css" rel="stylesheet">
		<link href="../css/ionicons/css/ionicons.min.css" rel="stylesheet">
		<link href="../css/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">		
		<link href="../css/ionicons/css/ionicons.min.css" rel="stylesheet">	
		<link rel="stylesheet" href="../css/plugins.css">
		<link rel="stylesheet" href="../css/main.css">
		<script src="js/jquery2.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="main.js"></script>
		<script src="../css/sticky/sticky.js"></script>
		<script src="../css/easing/easing.min.js"></script>
		<script src="../css/superfish/hoverIntent.js"></script>
        <script src="../css/superfish/superfish.min.js"></script>
		<script src="../css/owlcarousel/owl.carousel.min.js"></script>
		<script src="../css/wow/wow.min.js"></script>
		<style>
		@media (min-width: 320px) and (max-width: 480px)
		 {
			 ul.nav.navbar-nav.navbar-right.nav-menu {
    display: inline-grid;
    padding: 18px;
}
div#collapse {
    background: rgba(52, 59, 64, 0.9);;
}
.navbar-inverse .navbar-nav>li>a 
{
	color:#fff!important;
}
		 }
		.navbar-inverse .navbar-nav>li>a
		{
		color:#555;
		}
		.navbar-inverse .navbar-toggle .icon-bar {
    background-color: #fff;
}
.navbar-toggle {
	background-color: #000;
}
		#nav-menu-container
		{
			float:none;
		}
		.navbar
		{
			background: #fff!important;
            box-shadow: 0px 6px 9px 0px rgba(0, 0, 0, 0.06);
			border-bottom: solid 1px #e0e0e0;
		}
		ul.nav-menu.nav.navbar-nav.navbar-left {
    padding: 10px 8px;
		}
		
		


#services .box .icon {
	float:none;
    text-align: center!important;
	margin-bottom: 15px;
}
#services .box p {
    font-size: 14px;
    margin-left:0px!important;    
    text-align: center;
	margin-top: 30px;	
}
#services .box {
	padding: 5px!important;
    font-size: 14px;
    margin-left:0px!important;    
    text-align: center;	
	border-radius: 50%;
	height: 200px;
    width: 200px;
}
#services .box .icon i:before {
    background: #0c2e8a;
    background: linear-gradient(45deg, #00c0ef 0%, #00c0ef 100%);
	background-clip: border-box;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
#services .box .icon i {   
    margin-top: 48px;
}
.table>tbody>tr>td
{
	padding: 14px!important;
}
.table-bordered>thead>tr>th
{
	padding: 18px!important;
}
ul.step li
{
	padding:5px;
	list-style-type:none;
	font-size: 12px;
    font-weight: 700;
	margin-left: -35px;

}
.badge {    
    padding: 3px 7px;
    font-size: 16px;
    color: #fff;   
    background-color:red;
    border-radius: 10px;
}
		</style>
	</head>
<body>
<div class="wait overlay">
	<div class="loader"></div>
</div>
	<div class="navbar navbar-inverse navbar-fixed-top">
		<div class="container-fluid">	
			<div class="navbar-header">
				<h1><a href="https://www.udhyog.com/index.php"><img src="../../img/udhyog.png" alt="jobs" title="Jobs , Recruitment , Job Search, Employment , Job Vacancies"></a></h1>
			</div>
			<ul class="nav navbar-nav navbar-right nav-menu">			
				
				<li class="menu-has-children"><a href="https://www.udhyog.com/login-company.php" >POST A JOB</a></li>
				 <li class="menu-has-children"><a href="#">JOBSEEKER <span class="caret"></span></a>
					<ul class="dropdown-menu">
					  <li><a href="https://www.udhyog.com/register-candidates.php" >JobSeeker Register</a> </li>
					  <li><a href="https://www.udhyog.com/login-candidates.php" >JobSeeker Login</a></li>              
					</ul>
				 </li>
				 <li class="menu-has-children"><a href="#">EMPLOYER <span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li><a href="https://www.udhyog.com/register-company.php" >Employer Register</a></li>
              <li><a href="https://www.udhyog.com/login-company.php" >Employer Login</a></li>              
            </ul>
          </li>
          
           <li class="menu-has-children"><a href="#">SERVICES <span class="caret"></span></a>
            <ul class="dropdown-menu">
				<li class="menu-has-children" ><a href="#">EMPLOYERS<span class="caret" style="position: absolute; right: 0;margin-top: 4px;margin-right: 15px;border-top: 4px solid transparent; border-bottom: 4px solid transparent;
    border-left: 4px dashed;"></span></a>
					<ul>
								<li><a href="https://www.udhyog.com/resume-database/" >Resume Database </a></li>
            						<li><a href="../index.php">Jobs Flash</a></li>
            						<li><a href="https://www.udhyog.com/contactus.php" >Head Hunting</a></li>  
            						<li><a href="https://www.udhyog.com/rec_hiresupport.php" >Hiring Support</a></li>
            						<li><a href="https://www.udhyog.com/rec_staff.php" >Staffing Solution</a></li>
            						<li><a href="https://www.udhyog.com/contactus.php" >Back Ground Verification</a></li>
            						<li class="divider"></li>
            						<li class="dropdown-header"><b>OTHERS</b></li>
            						<li><a href="https://www.udhyog.com/contactus.php" >Contact Us</a></li>
                					<li><a href="https://www.udhyog.com/contactus.php" >FAQ</a></li>
					</ul>
				</li>
			
				<li class="menu-has-children"><a href="#">JOBSEEKERS <span class="caret" style="position: absolute; right: 0;
    margin-top: 4px;
    margin-right: 15px;
    border-top: 4px solid transparent;
    border-bottom: 4px solid transparent;
    border-left: 4px dashed;"></span></a>
				<ul>
								<li><a href="http://resume.udhyog.com/index.php" >Resume Writing</a></li>
                					<li><a href="http://resume.udhyog.com/job-reference/" >Job Reference</a></li>
                					<li><a href="https://www.udhyog.com/job_certificationcourse.php" >Certification Courses</a></li>
                					<li class="divider"></li>
                					<li class="dropdown-header"><b>OTHERS</b></li>
                					<li><a href="https://www.udhyog.com/contactus.php" >Contact Us</a></li>
                					<li><a href="https://www.udhyog.com/contactus.php" >FAQ</a></li>
				</ul>
			</li>
			<li class="menu-has-children"><a href="Trainer/index.php">TRAINING<span class="caret" style="position: absolute; right: 0;
    margin-top: 4px;
    margin-right: 15px;
    border-top: 4px solid transparent;
    border-bottom: 4px solid transparent;
    border-left: 4px dashed;"></span></a>
				    	<ul>
    							<li><a href="https://www.udhyog.com/job_interviewskill.php" >Interview Skill Up</a></li>
            							<li><a href="https://www.udhyog.com/job_induspage.php" >Industrial Awareness </a></li>
            							<li><a href="https://www.udhyog.com/job_presentskill.php" >Presentation Skill Up</a></li>
            							<li><a href="https://www.udhyog.com/job_techpage.php" >Technical Skill Up</a></li>
                                        <li><a href="https://www.udhyog.com/job_softskill.php" >Soft Skill Up</a></li>
    				    </ul>
				
				
				</li>
			</ul>
          </li>
          
		  <li class="menu-has-children"><a href="#">BLOG <span class="caret"></span></a>
            <ul class="dropdown-menu">
			               <li><a href="https://www.udhyog.com/blog_interview.php" >Interview Tips</a></li>
    						<li><a href="https://www.udhyog.com/blog_hrarticles.php" >HR Articles</a></li>
    						<li><a href="https://www.udhyog.com/contactus.php" >Govt. Notifications</a></li>
    						<li><a href="https://www.udhyog.com/contactus.php" >Registration Form</a></li>
    						<li><a href="https://www.udhyog.com/contactus.php" >Testimonials</a></li>					
						
            </ul>
          </li>
          <li class="menu-has-children"><a href="#" class="dropdown-toggle" data-toggle="dropdown">VAS <span class="caret"></span></a>
           <ul class="dropdown-menu">
                    <li class="dropdown-header"><b>VALUE ADDED SERVICES&nbsp;(VAS)</b></li>
				<li><a href="https://www.udhyog.com/brand.php" > Branding / Advertisement</a></li>
                            <li><a href="https://www.udhyog.com/contactus.php" > Educational Trust</a></li>
            				<li><a href="https://www.udhyog.com/contactus.php" > CSR Activities</a></li>
            				<li><a href="https://www.udhyog.com/contactus.php" > Campus Interview</a></li>
            </ul>
          </li>
		  
		  <li><a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-shopping-cart" style="color:#00c0ef;font-size:24px;"></span><span class="badge">0</span></a>
					<div class="dropdown-menu" style="width:400px;padding: 0px 0!important;">
						<div class="panel panel-primary">
							<div class="panel-heading" style="background:#333;">
								<div class="row">
									<center><div class="col-md-2">S No</div>									
									<div class="col-md-5">Product Level</div>
									<div class="col-md-5">Price in ₹.</div></center>
									
								</div>
							</div>
							<div class="panel-body">
								<div id="cart_product">
								<!--<div class="row">
									<div class="col-md-3">Sl.No</div>
									<div class="col-md-3">Product Image</div>
									<div class="col-md-3">Product Name</div>
									<div class="col-md-3">Price in $.</div>
								</div>-->
								</div>
							</div>
							
						</div>
					</div>
				</li>
				
			</ul>
		</div>
	</div>
	<p><br/></p>
	<p><br/></p>
	<p><br/></p>
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-2"></div>
			<div class="col-md-8" id="signup_msg">
				<!--Alert from signup form-->
			</div>
			<div class="col-md-2"></div>
		</div>
		<div class="row">
			<div class="col-md-4"></div>
			<div class="col-md-4">
				<div class="panel panel-primary">
					<div class="panel-heading">Customer Login Form</div>
					<div class="panel-body">
						<!--User Login Form-->
						<form onsubmit="return false" id="login">
							<label for="email">Email</label>
							<input type="email" class="form-control" name="email" id="email" required/>
							<label for="email">Password</label>
							<input type="password" class="form-control" name="password" id="password" required/>
							<p><br/></p>
							<a href="#" style="color:#333; list-style:none;">Forgotten Password</a><input type="submit" class="btn btn-success" style="float:right;" Value="Login">
							<!--If user dont have an account then he/she will click on create account button-->
							<div><a href="#">Create a new account?</a></div>						
						</form>
				</div>
				<div class="panel-footer"><div id="e_msg"></div></div>
			</div>
		</div>
		<div class="col-md-4"></div>
	</div>
	</div>
	<?php include('../footer.php');?>
</body>
</html>






















