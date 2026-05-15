<?php
session_start();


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
  <!-- All Plugin Css --> 
  <link rel="stylesheet" href="css1/plugins.css">
  <link rel="stylesheet" href="css1/main.css">
    <link href="js/chosen/chosen.css" rel="stylesheet"> 
</head>
<style>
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
        <i class="fa fa-phone"></i>044 3007 3007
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
            <h1><a href="index.php" class="scrollto"><img src="img/udhyog.png"></a></h1>
            <!-- Uncomment below if you prefer to use an image logo -->
            <!-- <a href="#body"><img src="img/logo.png" alt="" title="" /></a>-->
          </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
            <?php if(empty($_SESSION['id_user']) && empty($_SESSION['id_company'])) { ?>
          <li><a href="login-company.php">POST A JOB</a></li>
		  <li class="menu-has-children"><a href="#">JOBSEEKER</a>
            <ul>
              <li><a href="https://www.udhyog.com/register-candidates.php" >JobSeeker Register</a></li>
              <li><a href="https://www.udhyog.com/login-candidates.php" >JobSeeker Login</a></li>  
            </ul>
          </li>
		  <li class="menu-has-children"><a href="#">EMPLOYER</a>
            <ul>
              <li><a href="https://www.udhyog.com/register-company.php" >Employer Register</a></li>
              <li><a href="https://www.udhyog.com/login-company.php" >Employer Login</a></li>              
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">SERVICES</a>
            <ul>
				<li class="menu-has-children" ><a href="#">RECRUITERS</a>
					<ul>
					            <li><a href="https://www.udhyog.com/Resume%20database/index.php" >Resume Database </a></li>
								<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php" >Jobs Flash</a></li>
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
			
				<li class="menu-has-children"><a href="#">JOB SEEKERS</a>
				    <ul>
                                <li><a href="https://www.udhyog.com/Resume/index.php"  >Resume Writing</a></li>
    							<li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
    							<li><a href="https://www.udhyog.com/job_certificationcourse.php" >Certification Courses</a></li>
    					        <li class="divider"></li>
    							<li class="dropdown-header"><b>OTHERS</b></li>
    							<li><a href="https://www.udhyog.com/contactus.php" >Contact Us</a></li>
    							<li><a href="https://www.udhyog.com/contactus.php" >FAQ</a></li>
				    </ul>
			    </li>		
			</ul>
            </li>
		    <li class="menu-has-children"><a href="#">BLOG</a>
                <ul>
			         <li><a href="https://www.udhyog.com/blog_interview.php" >Interview Tips</a></li>
							<li><a href="https://www.udhyog.com/blog_hrarticles.php" >HR Articles</a></li>
							<li><a href="https://www.udhyog.com/contactus.php" >Govt. Notifications</a></li>
							<li><a href="https://www.udhyog.com/contactus.php" >Registration Form</a></li>
							<li><a href="https://www.udhyog.com/contactus.php" >Testimonials</a></li>									
							
                </ul>
            </li>
            <li class="menu-has-children"><a href="#">VAS</a>
                <ul>
                     <li class="dropdown-header"><b>VALUE ADDED SERVICES&nbsp;(VAS)</b></li>
					<li><a href="https://www.udhyog.com/brand.php" > Branding / Advertisement</a></li>
                    <li><a href="https://www.udhyog.com/contactus.php" > Educational Trust</a></li>
					<li><a href="https://www.udhyog.com/contactus.php" > CSR Activities</a></li>
					<li><a href="https://www.udhyog.com/contactus.php" > Campus Interview</a></li>
                </ul>
            </li>
          <li class="menu-has-children"><a href="#">LOGIN</a>
            <ul>
              <li><a href="https://www.udhyog.com/contactus.php" >Trainee Login</a></li>
              <li><a href="https://www.udhyog.com/contactus.php" >Trainer login</a></li>
            </ul>
          </li>
          <?php } else { 

            if(isset($_SESSION['id_user'])) { 
          ?>        
          <li><a href="login-company.php">POST A JOB</a></li>
		  <li class="menu-has-children"><a href="#">JOBSEEKER</a>
            <ul>
              <li><a href="https://www.udhyog.com/register-candidates.php" >JobSeeker Register</a></li>
              <li><a href="https://www.udhyog.com/login-candidates.php" >JobSeeker Login</a></li>              
            </ul>
          </li>
		  <li class="menu-has-children"><a href="#">EMPLOYER</a>
            <ul>
             <li><a href="https://www.udhyog.com/register-company.php" >Employer Register</a></li>
              <li><a href="https://www.udhyog.com/login-company.php" >Employer Login</a></li>              
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">SERVICES</a>
            <ul>
				<li class="menu-has-children" ><a href="#">RECRUITERS</a>
					<ul>
								<li><a href="https://www.udhyog.com/Resume%20database/index.php" >Resume Database </a></li>
								<li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php" >Jobs Flash</a></li>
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
			
				<li class="menu-has-children"><a href="#">JOB SEEKERS</a>
				    <ul>
							<li><a href="https://www.udhyog.com/Resume/index.php"  >Resume Writing</a></li>
    							<li><a href="https://www.udhyog.com/Resume/job-reference/index.php" >Job Reference</a></li>
    							<li><a href="https://www.udhyog.com/job_certificationcourse.php" >Certification Courses</a></li>
    					        <li class="divider"></li>
    							<li class="dropdown-header"><b>OTHERS</b></li>
    							<li><a href="https://www.udhyog.com/contactus.php" >Contact Us</a></li>
    							<li><a href="https://www.udhyog.com/contactus.php" >FAQ</a></li>
				    </ul>
			    </li>		
			</ul>
            </li>
		    <li class="menu-has-children"><a href="#">BLOG</a>
                <ul>
			          <li><a href="https://www.udhyog.com/blog_interview.php" >Interview Tips</a></li>
							<li><a href="https://www.udhyog.com/blog_hrarticles.php" >HR Articles</a></li>
							<li><a href="https://www.udhyog.com/contactus.php" >Govt. Notifications</a></li>
							<li><a href="https://www.udhyog.com/contactus.php" >Registration Form</a></li>
							<li><a href="https://www.udhyog.com/contactus.php" >Testimonials</a></li>						
                </ul>
            </li>
            <li class="menu-has-children"><a href="#">VAS</a>
                <ul>
                    <li class="dropdown-header"><b>VALUE ADDED SERVICES&nbsp;(VAS)</b></li>
					<li><a href="https://www.udhyog.com/brand.php" > Branding / Advertisement</a></li>
                    <li><a href="https://www.udhyog.com/contactus.php" > Educational Trust</a></li>
					<li><a href="https://www.udhyog.com/contactus.php" > CSR Activities</a></li>
					<li><a href="https://www.udhyog.com/contactus.php" > Campus Interview</a></li>
                </ul>
            </li>
          <?php } ?>
          <li class="menu-has-children">
            <a href="logout.php">LOGOUT</a>
          </li>
          <?php } ?>
          
        </ul>
      </nav>
    </div>
  </header><!-- #header -->

<style>
    #contact
    {
        background:white;
    }
    #header {
border-bottom: solid 1px #e0e0e0;
}
#contact .form button[type="submit"] {
    background: #2196F3;
}
</style>

  <main id="main">

	    <section id="contact" class="wow fadeInUp">
      <div class="container">
        <div class="section-header">
          <h2>Contact Us</h2>          
        </div>
      </div>
    
      <div class="container">
	    <?php			
         if(isset($_POST["save"]))	
						{
							$name= mysqli_real_escape_string($conn, $_POST['name']);
							$email= mysqli_real_escape_string($conn, $_POST['email']);
							$contactno= mysqli_real_escape_string($conn, $_POST['contactno']);
							$message= mysqli_real_escape_string($conn, $_POST['message']);
							$title= mysqli_real_escape_string($conn, $_POST['title']);
							echo $sql = "INSERT INTO contactus(name,email,contactno,message,title) VALUES 
											('$name','$email','$contactno','$message','$title')";
								if($conn->query($sql))	{
							
									$to='contactus@udhyog.com';	
									$subject='Udhyog Contact Form -' .$title. "\r\n";
									$headers .= "MIME-Version: 1.0"."\r\n";
									$headers .= 'Content-type: text/html; charset=iso-8859-1'."\r\n";
									$headers .= 'From:UDHYOG <contactus@udhyog.com>' . "\r\n" .'Reply-To:' .$email . "\r\n";											
									$ms.="<html></body><div></div></br></br>";
                                    $ms.="<div>
<table style='max-width:600px;min-width:320px;border:1px solid #e9e9e9' align='center' border='0' cellpadding='0' cellspacing='0'>
  <tbody>
  
  <tr>
    <td></td>
    <td><table border='0' cellpadding='0' cellspacing='0' width='100%' bgcolor='#eeeeee' style='border:1px dashed #dbdbdb;font-family:Arial;color:#787878;font-size:14px;line-height:18px'>
        <tbody><tr>
          <td width='29'></td>
          <td><table width='100%' border='0' cellspacing='0' cellpadding='0'>
              <tbody><tr>
                <td colspan='2' height='16'></td>
              </tr>   
              <tr>
                <td><font face='Arial, Helvetica, sans-serif' color='#787878' style='font-size:14px'>Dear udhyog,</font></td>
                <td height='45' vspace='0' hspace='0' align='left'></td>
              </tr>
             </tbody></table></td>
          <td width='50'></td>
        </tr> 
        
        <tr>
          <td></td>
          <td height='25'></td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td><table width='100%' border='0' cellspacing='0' cellpadding='0' bgcolor='#ffffff' style='border:1px solid #dfdfdf;font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>
              <tbody><tr>
                <td width='28' height='47'></td>
                <td colspan='7' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><strong>Contact Query:</strong></td>
              </tr>
              <tr valign='top'>
                <td height='25'></td>
                <td width='22'></td>
                <td width='110' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>From</td>
                <td width='20'>:</td>
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><span>$name</a></span></td>                               
                <td width='20'></td>
              </tr>
              <tr valign='top'>
                <td height='25'></td>
                <td width='22'></td>
                <td width='110' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>Email address</td>
                <td width='20'>:</td>
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><span><a href='mailto:$email' target='_blank'>$email</a><span style='font-size:1px'></span></span></td>                               
                <td width='20'></td>
              </tr>
              <tr valign='top'>
                <td height='25'></td>
                <td width='22'></td>
                <td width='110' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>Subject</td>
                <td width='20'>:</td>
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><span>$title</span></td>                               
                <td width='20'></td>
              </tr>
              <tr valign='top'>
                <td height='25'></td>
                <td width='22'></td>
                <td width='110' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>Contact No</td>
                <td width='20'>:</td>
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><span>$contactno</span></td>                               
                <td width='20'></td>
              </tr>
              <tr valign='top'>
                <td height='25'></td>
                <td width='22'></td>
                <td width='110' style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'>Message</td>
                <td width='20'>:</td>
                <td style='font-size:13px;color:#737679;font-family:Arial,Helvetica,sans-serif'><span>$message</span></td>                               
                <td width='20'></td>
              </tr>
              <tr>
                <td></td>
                <td colspan='6' bgcolor='#e7e7e7' height='1' style='font-size:1px'></td>
                <td></td>
              </tr>              
            </tbody></table></td>
          <td></td>
        </tr>
        <tr>
          <td colspan='3' height='32'></td>
        </tr>
       
        <tr>
          <td colspan='3' height='22'></td>
        </tr>
      </tbody></table></td>
    <td></td>
  </tr>
  
  
  
</tbody></table>

</div></body></html>";
									mail($to,$subject,$ms,$headers);
									echo "<script>alert('Message Send Successfully');</script>";
									echo "<script>window.location = 'index.php';</script>";								  
							}
							else
							{
								echo "<div class='alert alert-danger'>Save Failed</div>";
							}
						}

		?>
        <div class="form">          
          <form action="" method="post" role="form" class="contactForm">
            <div class="form-row">
              <div class="form-group col-md-6">
                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name"/>
                <span id="error_name" class="text-danger"></span>
              </div>
              <div class="form-group col-md-6">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your Email"/>
                <span id="error_email" class="text-danger"></span>
              </div>
           
			 <div class="form-group col-md-6">
              <input type="number" class="form-control" name="contactno" maxlength="10" id="contactno" placeholder="Your Contact Number"/>
              <span id="error_phone" class="text-danger"></span>
            </div>
            <div class="form-group col-md-6">
              <select class="form-control chosen-select" name="title" id="subject">
								<option value="-">Select Qualification</option>																	
									<?php
										echo $sql="SELECT * FROM contact_subject";
										$result=$conn->query($sql);				
										if($result->num_rows > 0) {
											while($row = $result->fetch_assoc()) {
											echo "<option value='".$row['subject']."' data-id='".$row['contact_id']."'>".$row['subject']."</option>";
											}
										}
									?>														
							</select> 
			 
              <span id="error_subject" class="text-danger"></span>
            </div>
			 </div>
            <div class="form-group">
              <textarea class="form-control" name="message" id="message" placeholder="Message"></textarea>
             <span id="error_message" class="text-danger"></span>
            </div>           
            <div class="text-center"><button type="submit" name="save" id="submit">Send Message</button></div>
          </form>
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
   <script src="js/chosen/chosen.jquery.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>  
  <script src='https://www.google.com/recaptcha/api.js'></script>
  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>
  <script src="js/jquery.twbsPagination.min.js"></script>
  <script>
 $(".chosen-select").chosen();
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
        			$("#error_message").text("* You have to enter your Message!");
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
        			 $("#error_message").text("* You have to enter Message!");
        	}
        	if($("#contactno" ).val()=='')
   			{
        		$("#contactno").css("border-color", "#FF0000");
        			$('#submit').attr('disabled',true);
        			 $("#error_phone").text("* You have to enter your Phone Number!");
        	}
			});
			
		$(".close").click(function(){
$(this).parents(".alert").hide(500);
});	
    	
	});
</script>
</body>
</html>
