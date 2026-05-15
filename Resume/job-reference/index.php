<?php
session_start();
if(isset($_SESSION["id_user"])){
	header("location:profile.php");
}
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta content="width=device-width, initial-scale=1.0" name="viewport">
		<title>Job Reference | udhyog</title>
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
        
        
        <link href="img/favicon.jpg" rel="icon">
        <link href="img/apple-touch-icon.png" rel="apple-touch-icon">
  
		
		<link rel="stylesheet" href="css/bootstrap.min.css"/>
		<link rel="stylesheet" type="text/css" href="css/style.css">
		<link rel="stylesheet" type="text/css" href="../theme.css">
		<link rel="stylesheet" type="text/css" href="css/resumedatabase.css">
		<link rel="stylesheet" type="text/css" href="css/table.css">
		
		
		<link href="css/style.css" rel="stylesheet">		
		<link href="css/font-awesome/css/font-awesome.min.css" rel="stylesheet">
		<link rel="stylesheet" href="css/plugins.css">
		<link rel="stylesheet" href="css/main.css">
		<script src="js/jquery2.js"></script>
		<script src="js/bootstrap.min.js"></script>
		<script src="main.js"></script>
		<script src="css/sticky/sticky.js"></script>
		 <script src="css/easing/easing.min.js"></script>
		 <script src="css/superfish/hoverIntent.js"></script>
        <script src="css/superfish/superfish.min.js"></script>
        
       <style>
       	#footer {
                    background: #0e0e0e;
                    border-top: 4px solid #0e0e0e;
                    font-size: 0.9em;
                    margin-top: 0px!important;
                    padding: 70px 0 0;
                    position: relative;
                    clear: both;
		    	}

		.nav-menu > li {
  margin-left: 10px;
  padding-top: 8px;
}
		 @media (max-width: 768px) 
		 {
			 ul.nav.navbar-nav.navbar-right.nav-menu {
    display: inline-grid;
    padding: 10px 22px 10px 15px;
}
div#collapse {
    background: rgba(52, 59, 64, 0.9);;
}
.navbar-inverse .navbar-nav>li>a 
{
	color:#fff!important;
}
ul.dropdown-menu {
    margin-left: 100px;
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
	margin-bottom: 10px!important;
}
#services .box p {
    font-size: 14px;
    margin-left:0px!important;    
    text-align: center;
	margin-top: 10px;	
}
.section-header h2::before {
    width: 220px;
   background: #00c0ef;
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
	list-style-type:none;
	font-size: 13px;
    font-weight: 500;
	text-align:left;
	padding-left: 25px;
}

#services .box {
     padding: 0px!important; 
    margin-bottom: -2px;
    box-shadow: none;
    background: none;
    transition: 0.4s;
}
#services .box:hover {
    box-shadow: none; 
}
.section-header p {
    padding: 5px;
}
#services .box .icon i:before {   
    background: linear-gradient(45deg, #000 0%, #000 100%);
	background-clip: border-box;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.badge {    
    padding: 3px 7px;
    font-size: 16px;
    color: #fff;   
    background-color:#d9534f;
    border-radius: 10px;
}
.panel-primary {
    border-color: #fff;
}
#services .box .icon i 
{
	font-size:44px;
}
#services .box .icon i {margin-top: 20px;}

.box > .icon {position: relative; }
.box > .icon > .image { position: relative; z-index: 2; margin: auto; width: 80px; height: 80px; border: 5px solid white; line-height: 80px; border-radius: 50%; background: #00c0ef; vertical-align: middle; }
.box > .icon:hover > .image { background: #fff; }
.box > .icon > .image > i { font-size: 30px !important; color: #fff !important; }
.box > .icon:hover > .image > i { color: white !important; }
.box > .icon > .info { margin-top: -15px; background: #fff; border-radius: 18px; padding: 15px 0 10px 0;box-shadow: 0px 0px 10px 10px rgba(107,121,124,0.2); }
.box > .icon:hover > .info { background: #fff; border-color: #00c0ef; color: #636e7b; }
.box > .icon > .info > h3.title { font-family: "Roboto",sans-serif !important; font-size: 16px; color: #222; font-weight: 500; }
.box > .icon > .info > p { font-family: "Roboto",sans-serif !important; font-size: 13px; color: #666; line-height: 1.5em; margin: 20px;}
.box > .icon:hover > .info > h3.title, .box > .icon:hover > .info > p, .box > 
</style>
	</head>
<body>
<div class="wait overlay">
	<div class="loader"></div>
</div>

	<div class="navbar navbar-inverse navbar-fixed-top">
		<div class="container-fluid">	
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#collapse" aria-expanded="false">
					<span class="sr-only">navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<h1><a href="https://www.udhyog.com/"><img src="../../img/udhyog.png" alt="jobs" title="Jobs , Recruitment , Job Search, Employment , Job Vacancies"></a></h1>
			</div>
		<div class="collapse navbar-collapse" id="collapse">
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
				<li class="menu-has-children" ><a href="#">EMPLOYERS<span class="caret" style="position: absolute; right: 0;
    margin-top: 4px;
    margin-right: 15px;
    border-top: 4px solid transparent;
    border-bottom: 4px solid transparent;
    border-left: 4px dashed;"></span></a>
					<ul>
								<li><a href="https://www.udhyog.com/Resume%20database/index.php" >Resume Database</a></li>
								<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php" >Jobs Flash </a></li>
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
								<li><a href="../index.php" >Resume Writing</a></li>
    							<li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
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
    					        <li><a href="http://trainer.udhyog.com/" >Interview Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Industrial Awareness </a></li>
    							<li><a href="http://trainer.udhyog.com/" >Presentation Skill Up</a></li>
    							<li><a href="http://trainer.udhyog.com/" >Technical Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/" >Soft Skill Up</a></li>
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
		  <li class="menu-has-children"><a href="#" class="dropdown-toggle" data-toggle="dropdown">LOGIN</a>
					<ul class="dropdown-menu">
						<div style="width:400px;">
							<div class="panel panel-primary">
								<div class="panel-heading">Login</div>
								<div class="panel-heading">
									<form onsubmit="return false" id="login">
										<label for="email">Email</label>
										<input type="email" class="form-control" name="email" id="email" required/>
										<label for="email">Password</label>
										<input type="password" class="form-control" name="password" id="password" required/>
										<p><br/></p>
										<a href="#" style="color:white; list-style:none;">Forgotten Password</a><input type="submit" class="btn btn-success" style="float:right;">
									</form>
								</div>
								<div class="panel-footer" id="e_msg"></div>
							</div>
						</div>
					</ul>
				</li>
				<li><a href="#" class="dropdown-toggle" data-toggle="dropdown"><span class="fa fa-shopping-cart" style="color:#00c0ef;font-size:24px;"></span><span class="badge">0</span></a>
					<div class="dropdown-menu" style="width:400px;padding: 0px 0!important;">
						<div class="panel panel-primary">
							<div class="panel-heading" style="background:#333;border-color:#fff;">
								<div class="row">
									<center><div class="col-md-2">Sl.No</div>									
									<div class="col-md-5">Product Level</div>
									<div class="col-md-5">Price in ₹</div></center>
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
</div>	
	<p><br/></p>
	<p><br/></p>	
	
	<div class="container-fluid">
		<img src="img/cover.png" class="img-responsive">
	</div>
<br>	
	
		
		<div class="container">
			<div class="col-md-offset-1 col-md-10 col-xs-12">
				<div class="row">
					<div class="col-md-12 col-xs-12" id="product_msg">
					</div>
				</div>
				<div class="panel panel-default " style="border-color:#fff;">					
					<div class="panel-body">
						<div id="get_product">
							<!--Here we get product jquery Ajax Request-->
						</div>
						<!--<div class="col-md-4">
							<div class="panel panel-info">
								<div class="panel-heading">Samsung Galaxy</div>
								<div class="panel-body">
									<img src="product_images/images.JPG"/>
								</div>
								<div class="panel-heading">$.500.00
									<button style="float:right;" class="btn btn-danger btn-xs">AddToCart</button>
								</div>
							</div>
						</div> -->
					</div>
					
				</div>
			</div>
			<div class="col-md-1"></div>
		</div>
		
		
		
	 <section class="features_table " style="background:#e9ecec;border-bottom: 1px solid #d8d4d4;"  >
        <div class="container ">
			<div class="col-sm-1"></div>
			
        	<div class="col-sm-6 col-8 col-xs-12" style="margin-left:21px;">
            	<div class="features-table box" style="box-shadow: 0px 0px 10px 10px rgba(107,121,124,0.2);">
                	<ul>
                    	<h1>Benefits of buying Job Reference from Udhyog</h1>
                    	<li>Free profile competes with 2 million profiles </li>
                        <li>Resume Flash will be done to lakhs of Recruiters</li>
                        <li>Core skill  will be highlighted, to ease the Recruiters to log on to your CV</li>
                        <li>Exploring of Confidential Jobs posted by Recruiters</li>
                        <li>Will enable personalized messages to Hot Recruiters </li>
                        <li>Professional guidance will be given to improve the Resume to reach Recruiters</li>
                        <li>Improvised Resume will ease out for the Potential interview calls</li>                        
                    </ul>
                </div>
            </div>
            <div class="col-sm-2 col-2 col-xs-12" style="margin-left:-22px;">
                <div class="features-table-free" style="box-shadow: 0px 0px 10px 10px rgba(107,121,124,0.2);">
                	<ul>
                    	<h1>Free</h1>
                        <li><i class="fa fa-check"></i></li>                       
                        <li><i class="fa fa-times"></i></li>                        
                        <li><i class="fa fa-times"></i></li>                        
                        <li><i class="fa fa-times"></i></li>                        
                        <li><i class="fa fa-times"></i></li>                        
                        <li><i class="fa fa-times"></i></li>                        
                        <li><i class="fa fa-times"></i></li>                        
                    </ul>
                </div>
            
            </div>

            <div class="col-sm-2 col-2 col-xs-12" style="margin-left:-22px;">
             	 <div class="features-table-paid" style="box-shadow: 0px 0px 10px 10px rgba(107,121,124,0.2);">
                	<ul>
                    	<h1>Paid</h1>
                       <li><i class="fa fa-check"></i></li> 
                        <li><i class="fa fa-check"></i></li>
                        <li><i class="fa fa-check"></i></li>
                        <li><i class="fa fa-check"></i></li>
                        <li><i class="fa fa-check"></i></li>
                        <li><i class="fa fa-check"></i></li>
                        <li><i class="fa fa-check"></i></li>   
                    </ul>
                </div>
            </div>
			 <div class="col-sm-1"></div>
        </div>    
    </section>
    
    
	 <section class="features_table" id="services"  >
	      <div class="container ">
	     <div class="section-header">
          <h2>How it works?</h2>          
        </div>
        <div class="row">
       
			<div class="col-sm-1"></div>
			
        	<div class="col-xs-12 col-sm-6 col-lg-3">
            		<div class="box">							
				<div class="icon">
					<div class="image"><i class="fa fa-newspaper-o"></i></div>
					<div class="info">						
						<ul class="step">
				  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Profile Improvisation</li>
				  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Highlight on the Core skill</li>
				  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Professional guidance</li>
				  </ul>		
						
					</div>
				</div>				
			</div> 
            </div>
            <div class="col-xs-12 col-sm-6 col-lg-3"style="margin-left:21px;">
                <div class="box">							
				<div class="icon">
					<div class="image"><i class="fa fa-line-chart"></i></div>
					<div class="info">
						<ul class="step">
			  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Rank Higher</li>
			  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Resume to reach Recruiters</li>
			  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Potential interview calls</li>
			  </ul>	
					</div>
				</div>
				
			</div> 
            
            </div>

            <div class="col-xs-12 col-sm-6 col-lg-3"style="margin-left:21px;">
             	 <div class="box">							
				<div class="icon">
					<div class="image"><i class="fa fa-users"></i></div>
					<div class="info">
						<ul class="step">
			  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Access to more Recruiters</li>
			  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Expect for better response</li>
			  <li><i class="fa fa-chevron-circle-right" aria-hidden="true" style="font-size: 14px;color: #FF9800;"></i> &nbsp;Over 70% of hiring activity</li>
			  </ul>				
					</div>
				</div>				
			</div> 
            </div>
			 <div class="col-sm-1"></div>
        </div>    
    </section>

	
	<section id="services" class="wow fadeInUp" style="background:#e2e2e2;">
      <div class="container">
        <div class="col-md-8">
        <div class="section-header">
          <h4>Benefits of Job Reference</h4>
          <p style="font-size:14px;line-height: 15px;">Featured profile will always have high interview calls. </p><br>
          <p style="font-size:14px;line-height: 15px;">Through udhyog data base your CV will be Ranked higher. </p>
         <br> <p style="font-size:14px;line-height: 15px;">Increased visiblity when the recuriter search of the relevant Resume.</p>
		  <br> <p style="font-size:14px;line-height: 15px;">Star rating will be provided on acctive job seeker.</p>
		</div>
       </div>
       <div class="col-md-4">
           <div class="box wow fadeInRight" data-wow-delay="0.2s" style="box-shadow: 10px 10px 15px rgba(73, 78, 92, 0.1);background: #fff!important;">
              <div class="icon" style="transform: rotate(370deg);"><i class="fa fa-phone" aria-hidden="true"></i></div>
              <center><p >Call Back</p><p style="margin-top: 0px">10 AM to 6 PM </p>
              <h4 style="margin-bottom: 0px;">044 3007 3007</h4></center>
            </div>
       </div>
      </div>	  
    </section>	

	<?php include('../footer.php');?>
</body>
</html>
















































