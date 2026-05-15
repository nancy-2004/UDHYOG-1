<?php 
session_start();
require_once("../db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>

	    <!-- ==============================================
		Title and Meta Tags
		=============================================== -->
		<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>udhyog | Trainer Register</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="description" content="Add your business website description here">
        <meta name="keywords" content="Add your, business, website, keywords, here">
        <meta name="author" content="Add your business, website, author here">
		
		<!-- ==============================================
		Favicons
		=============================================== --> 
		<link href="../img/favicon.png" rel="icon">
        <link href="../img/apple-touch-icon.png" rel="apple-touch-icon">
		<link rel="icon" href="assets/img/logo.jpg">
		
	    <!-- ==============================================
		CSS
		=============================================== -->
        <!-- Style-->
        <link type="text/css" href="assets/css/style.css" rel="stylesheet" />
		
		<link href="assets/css/style1.css" rel="stylesheet">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/main.css">
		<link rel="stylesheet" href="assets/css/theme.css">
	<style>
	#footer {
                    background: #0e0e0e;
                    border-top: 4px solid #0e0e0e;
                    font-size: 0.9em;
                    margin-top: 0px!important;
                    padding: 30px 0 0;
                    position: relative;
                    clear: both;
		    	}
	.nav-menu a {
    padding: 14px 14px;
	}
	.nav-menu ul li a {
    padding: 6px;
	}
	</style>

  <!-- Modern UI Enhancements -->
  <link href="../css/modern-ui-enhancements.css" rel="stylesheet">
  <link href="../css/loading-screen.css" rel="stylesheet">
  <link href="../css/login-register-modern.css" rel="stylesheet">
  </head>
  <body>

      <header id="header">
    <div class="container">

      <div id="logo" class="pull-left">
        <h1><a href="https://www.udhyog.com/index.php"><img src="assets/img/udhyog.png" alt="jobs" title="Jobs , Recruitment , Job Search, Employment , Job Vacancies"></a></h1>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-has-children"><a href="https://www.udhyog.com/login-company.php" >POST A JOB</a></li>
          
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
			<li class="menu-has-children"><a href="#">TRAINING</a>
				 <ul>
    						<li><a href="index.php" >Interview Skill Up</a></li>
    						<li><a href="index.php" >Industrial Awareness </a></li>
    						<li><a href="index.php" >Presentation Skill Up</a></li>
    						<li><a href="index.php" >Technical Skill Up</a></li>
                            <li><a href="index.php" >Soft Skill Up</a></li>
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
          
        </ul>
      </nav>
    </div>
  </header>  	    
	
	<section class="dashboard section-padding">
	  <div class="container">
		<div class="section-header1">
          <h1>Trainer Registration</h1>        </div>
	   <div class="row">
	    <div class="col-sm-9 col-md-9">	
		  <div class="job-box">
		   <div class="job-header">		    
		   </div>
			<form method="post"  action="addtrainer.php" id="registerCompanies" enctype="multipart/form-data">
              <div class="row">
			  
			  <div class="col-md-6">
						<div class="form-group">
						    <label> Name<span class="required"> </span></label>
								<input class="form-control " type="text"  name="name" placeholder="Enter your name" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label> Email<span class="required"> </span></label>
							<input class="form-control " type="text"  name="email" placeholder="Enter your Email ID" required>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label> Password<span class="required"> </span></label>
							<input class="form-control " type="password" id="password3" name="pass" placeholder="Enter your password" required>
							
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label> Confirm Password<span class="required"> </span></label>
							<input class="form-control " type="password" id="confirm3" name="cpass"  placeholder="Enter Confirm Password" required>
							<span id="confirm-message3" class="confirm-message"></span>
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group">
						    <label> Contact No<span class="required"> </span></label>
							<input class="form-control " type="text" id="contactno" name="cno"  minlength="10" maxlength="15" placeholder= "Phone Number *" required>
						</div>
					</div>					
					
					<div class="col-md-6">
						<div class="form-group" >
						    <label> Address<span class="required"></span></label>
							<input class="form-control " type="text" name="address"  placeholder= "Enter your address *" required>
							
						</div>
					</div>
					
					<!--<div class="col-md-6">
						<label> Training Hour Completion<span class="required"> </span></label>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">									
									<input class="form-control " type="text" name="thour" placeholder="" required>
								</div>
							</div>
							<div class="col-md-6">
									<div class="form-group">										
										<select class="form-control" name="duration">
											 <option value="hour">Hour</option>	
											 <option value="day">Day</option>	
											 <option value="week">Week</option>	
											 <option value="month">Month</option>	
										</select>
									</div>
							</div>				
						</div>						
					</div>--->
					<div class="col-md-6">
						<div class="form-group" >
						    <label> Sector<span class="required"></span></label>
							<select class="form-control" name="sector" id="dep">
								<option value="">Select Sector</option>
                                                    <option value="1">Agriculture</option>
                                                    <option value="2">AGRICULTURE</option>
                                                    <option value="3">Agriculture  Others</option>
                                                    <option value="4">ALLIED HEALTH CARE</option>
                                                    <option value="5">APICULTURE</option>
                                                    <option value="6">Apparel</option>
                                                    <option value="7">AUTOMOBILE Others</option>
                                                    <option value="8">Automotive</option>
                                                    <option value="9">AUTOMOTIVE  REPAIR</option>                                                    
                                                    <option value="10">BANKING &amp; ACCOUNTING</option>
                                                    <option value="11">Beautician Others</option>
                                                    <option value="12">Beauty and welness</option>
                                                    <option value="13">BEAUTY CULTURE &amp; HAIR DRESSING</option>
                                                    <option value="14">BFSI</option>
                                                    <option value="15">BUSINESS &amp; COMMERCE</option>
                                                    <option value="16">Capital Goods</option>                                                    
                                                    <option value="17">CHEMICAL</option>
                                                    <option value="18">Construction</option>
                                                    <option value="19">CONSTRUCTION EQUIPMENT</option>
                                                    <option value="20">CONSTRUCTION MES</option>
                                                    <option value="21">COUNSELLING SKILL</option>
                                                    <option value="22">COURIER &amp; LOGISTICS</option>
                                                    <option value="23">Domestic Worker</option>
                                                    <option value="24">Domestic Workers Sector</option>
                                                    <option value="25">ELECTRICAL</option>                                                    
                                                    <option value="26">Electronics</option>
                                                    <option value="27">ELECTRONICS</option>
                                                    <option value="28">Electronics Others</option>
                                                    <option value="29">FABRICATION</option>
                                                    <option value="30">FASHION DESIGN</option>                                                    
                                                    <option value="31">FIRE AND SAFETY ENGINEERING</option>
                                                    <option value="32">Food Processing</option>
                                                    <option value="33">FOOD PROCESSING &amp; PRESERVATION</option>
                                                    <option value="34">FRAGRANCE, FLAVOUR &amp; PERFUME</option>
                                                    <option value="35">Furniture &amp; Fitting</option>
                                                    <option value="36">GARMENT MAKING</option>
                                                    <option value="37">GARMENT MAKING Others</option>
                                                    <option value="38">GEM AND JEWELLERY</option>
                                                    <option value="39">Gems and  jewellery Others</option>
                                                    <option value="40">Gems&amp;Jewellery</option>
                                                    <option value="41">Green jobs</option>
                                                    <option value="42">Handicrafts</option>
                                                    <option value="43">Handloom Others</option>
                                                    <option value="44">HANDMADE PAPER &amp; PAPER PRODUCTS</option>
                                                    <option value="45">Health Care</option>
                                                    <option value="46">Health Care Others</option>
                                                    <option value="47">HOME DECOR  ART JEWELLERY</option>
                                                    <option value="48">HOSPITALITY</option>
                                                    <option value="49">INDIAN SWEETS, SNACKS AND FOOD</option>
                                                    <option value="50">INDUSTRIAL ELECTRICAL</option>
                                                    <option value="51">INFORMATION AND COMMUNICATION TECHNOLOGY</option>
                                                    <option value="52">Infrastrucutre</option>
                                                    <option value="53">Instrumentation Automation Surveillance and Communication</option>
                                                    <option value="54">INSURANCE</option>
                                                    <option value="55">Iron &amp; Steel</option>
                                                    <option value="56">IT/ITEs</option>
                                                    <option value="57">IT ITEs Others</option>
                                                    <option value="58">JUTE DIVERSIFIED PRODUCTS SECTOR</option>
                                                    <option value="59">JUTE SECTOR</option>
                                                    <option value="60">KHADI</option>
                                                    <option value="61">Leather</option>
                                                    <option value="62">Leather Others</option>
                                                    <option value="63">LEATHER &amp; SPORTS GOODS</option>
                                                    <option value="64">Life Science</option>
                                                    <option value="65">Logistics</option>
                                                    <option value="66">Logistics Others</option>                               
                                                    <option value="67">MATERIAL HANDLING</option>
                                                    <option value="68">MATERIAL MANAGEMENT</option>
                                                    <option value="69">MEDIA</option>
                                                    <option value="70">Media &amp; Entertainment</option>
                                                    <option value="71">MEDIA Others</option>
                                                    <option value="72">MEDICAL AND NURSING</option>
                                                    <option value="73">Mining</option>                                                    
                                                    <option value="74">NUTRITION &amp; HEALTH EDUCATION</option>
                                                    <option value="75">PAINT</option>
                                                    <option value="76">PLASTIC ENGINEERING Others</option>
                                                    <option value="77">PLASTIC  PROCESSING</option>
                                                    <option value="78">Plumbing</option>                                               
                                                    <option value="79">PRINTING</option>
                                                    <option value="80">PROCESS INSTRUMENTATION</option>
                                                    <option value="81">PRODUCTION AND MANUFACTURING</option>
                                                    <option value="82">REFRIGERATION &amp;  AIR CONDITIONING</option>
                                                    <option value="83">RENEWABLE ENERGY</option>
                                                    <option value="84">Retail</option>
                                                    <option value="85">RETAIL MES</option>
                                                    <option value="86">Rubber</option>
                                                    <option value="87">Security</option>
                                                    <option value="88">SECURITY</option>
                                                    <option value="89">SECURITY Others</option>
                                                    <option value="90">SERICULTURE</option>                                                    
                                                    <option value="91">SOFT SKILLS</option>
                                                    <option value="92">SPA &amp; WELLNESS</option>                                             
                                                    <option value="93">Sport ssc</option>
                                                    <option value="94">Telecom</option>
                                                    <option value="95">TELECOM MES</option>
                                                    <option value="96">Telecom Others</option>
                                                    <option value="97">TEXTILE  COTTON SPINNING</option>
                                                    <option value="98">Textiles</option>                                                    
                                                    <option value="99">TEXTILES  HDPE/PP</option>
                                                    <option value="100">TEXTILES  KNITTING</option>                                                    
                                                    <option value="101">TEXTILES  WEAVING</option>
                                                    <option value="102">TEXTILES  WEAVING PREPARATION</option>
                                                    <option value="103">TEXTILES  WINDING</option>
                                                    <option value="104">Tourisum &amp; Hospitality</option>
                                                    <option value="105">TOY MAKING</option>
                                                    <option value="106">TRAVEL &amp; TOURISM</option>
                                                    <option value="107">WOOD WORK</option>												
							</select> 
							
						</div>
					</div>
					<div class="col-md-6">
						<div class="form-group" >
						    <label> Trade<span class="required"></span></label>
							<select class="form-control chosen-select" name="trade" id="courses">
								<option value="">Select Trade</option>
																		
							</select> 
							
						</div>
					</div>
					
					<!---<div class="col-md-6">
						<label> Cost Of Training<span class="required"> </span></label>
						<div class="row">
							<div class="col-md-4">
									<div class="form-group">										
										<select class="form-control" name="cot">
											 <option value="AED">AED</option>
											 <option value="Dinar">Dinar</option>
											 <option value="Dollar">Dollar</option>
											 <option value="Euro">Euro</option>
											 <option value="INR">INR</option>
											 <option value="Ruble">Ruble</option>
										</select>
									</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">									
									<input class="form-control" type="text" name="amt" placeholder="0.00">
								</div>
							</div>
							<div class="col-md-4">
									<div class="form-group">										
										<select class="form-control" name="cotduration">
											 <option value="hour">Hour</option>	
											 <option value="day">Day</option>	
											 <option value="week">Week</option>	
											 <option value="month">Month</option>	
										</select>
									</div>
							</div>				
						</div>						
					</div>
					<div class="col-md-6">
						<div class="form-group">
						     <label> KYC(PAN,Aadharcard,Passport - Any one )<span class="required"> </span></label>
							<input type="file" name="image" class="form-control" required>
						</div>
					</div>--->
					
					<div class="col-md-12">
						<div class="form-group">
						     <label> About Trainer<span class="required"> </span></label>
							<textarea class="form-control" rows="7" name="about" placeholder="Provide a maximum 250 character detailed description"></textarea>
						</div>
					</div>
					
					
					
					
					<div class="col-md-6">
						<div class="form-group">
						     <label> Upload Image <span class="required"> </span></label>
							<input class="form-control " type="file" name="certificate" class="btn btn-primary">
						</div>
					</div>
					
					<br>
					<div class="col-md-12">
						<div class="form-group"><br><br>
							<input type="checkbox" > I accept<a href="#" > terms & conditions</a>
						</div>                         
					</div>
					
					<div class="col-md-12">
						<div class="form-group" style="text-align:center;">
							<button type="submit" name="save" class="btn btn-primary " value="save">Register Now</button>
						</div>
					</div>
           </form>
          </div>		
	    </div>
	 </div>
			
			<div class="col-md-3">
			</div>
	    </div>
	 </div>
	</section>	
	
		<footer class="nb-footer wow fadeInUp">
                <?php include "footer.php"; ?>
        </footer>
	
     <a id="scrollup">Scroll</a>

 <script src="assets/jquery/jquery.min.js"></script>
  <script src="assets/jquery/jquery-migrate.min.js"></script>
  <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/easing/easing.min.js"></script>
  <script src="assets/superfish/hoverIntent.js"></script>
  <script src="assets/superfish/superfish.min.js"></script>
  <script src="assets/wow/wow.min.js"></script>
  <script src="assets/owlcarousel/owl.carousel.min.js"></script>
  <script src="assets/magnific-popup/magnific-popup.min.js"></script>
  <script src="assets/sticky/sticky.js"></script>

  <!-- Template Main Javascript File -->
  <script src="assets/js/main.js"></script>
  
 <script src="assets/js/kafe.js"></script>
  
   <script src="assets/js/chosen/chosen.jquery.min.js"></script>
	
<script>
	$(document).ready(function(){	
			$("#dep").change(function(){
				var a=$(this).val();
				str="<option value=''>Select Trade</option>";
				if(a==1)
				{	str+='<option value="2221">Pulses Cultivator</option>';
					str+='<option value="2228">Gardener</option>';
					str+='<option value="2237">Micro irrigation technician</option>';
					str+='<option value="2238">Tractor operator</option>';
					str+='<option value="2240">Dairy Farmer</option>';
					str+='<option value="2241">Dairy Worker</option>';
					str+='<option value="2242">Broiler Poultry Farm Supervisor</option>';
					str+='<option value="2243">Broiler Poultry Farm Worker</option>';
					str+='<option value="2255">Agriculture Extension Service Provider</option>';
					str+='<option value="2257">Agriculture Field Officer</option>';
					str+='<option value="2258">Coconut Grower</option>';
					str+='<option value="2263">Veterinary Field Assistant</option>';
					str+='<option value="2266">Animal Health Worker</option>';
					str+='<option value="2275">Organic Grower</option>';
					str+='<option value="4512">Aquascaping assistant designer</option>';
					str+='<option value="4541">Florist</option>';
					str+='<option value="4545">Mushroom Grower  small entrepreneur</option>';
					str+='<option value="4546">Medicial Plants Grower</option>';
					str+='<option value="4547">Vermicompost producer</option>';					
				}
				if(a==2)
				{
					str+='<option value="4240">Basic Cultivation of cereal crops</option>';
					str+='<option value="4243">Landscaping and Floriculture</option>';
					str+='<option value="4244">Fruit Cultivation</option>';
					str+='<option value="4245">Seed Production</option>';
					str+='<option value="4246">Mushroom Cultivation</option>';
					str+='<option value="4247">Bio Fertilizer</option>';
					str+='<option value="4248">Medicinal Plant</option>';
					str+='<option value="4249">Vermiculturing &amp; Vermicomposting</option>';
					str+='<option value="4250">Preservation of Fruits &amp; Vegetables</option>';
					str+='<option value="4251">Entrepreneurship Development in Agri Business</option>';
                    
				}
				if(a==3)
				{					
					str+='<option value="4483">Feed Technician</option>';
					str+='<option value="4484">ornamental Fish Technician</option>';
					str+='<option value="4485">Aquascaping Assistant Designer</option>';
					str+='<option value="4489">Pest Controller</option>';
					str+='<option value="4490">Urban Pest Management</option>';
					str+='<option value="4491">Use of Biocides Semio Chemicals &amp; Natural Bio Control agents for Pest Management</option>';
					str+='<option value="4492">Warehouse Management</option>';
					str+='<option value="4493">Fumigation Methods and Precaution</option>';
					str+='<option value="4494">Dairy Plant Operation and Management</option>';
					str+='<option value="4496">Hatchery Operation and Management</option>';
					str+='<option value="4497">Poultry vaccinator</option>';
					str+='<option value="4498">Concentrate feed preparation technique</option>';
					str+='<option value="4499">Feed mill plant operation and management</option>';
					str+='<option value="4500">Clean Meat Production Technology</option>';
					str+='<option value="4501">Value Added meat products preparation technique</option>';
					str+='<option value="4502">Live Stock Vaccinator</option>';
					str+='<option value="4503">Bio Security management Technique in Livestock and poultry Farms</option>';
					str+='<option value="4504">Animal Care Taker</option>';
					str+='<option value="4514">Processing of Fishes and thier by products</option>';
					str+='<option value="4515">Municipal Soild Waste Management Training</option>';
                    
				}
				if(a==4)
				{					
					str+='<option value="4400">General Duty Attendant (GDA)</option>';
					str+='<option value="4401">General duty Attendant (GDA)   Supervisor</option>';
					str+='<option value="4402">Geriatric Assistant</option>';
				}
				if(a==5)
				{					
					str+='<option value="4400">Basic Bee keeping Assistant</option>';
				}
				if(a==6)
				{					
					str+='<option value="2464">Sewing Machine Operator</option>';
					str+='<option value="2465">Fabric Checker</option>';
					str+='<option value="2466">Measurement Checker</option>';
					str+='<option value="2467">Inline Checker</option>';
					str+='<option value="2470">Sampling Tailor</option>';
					str+='<option value="2471">Fashion Designer</option>';
					str+='<option value="2472">Merchandiser</option>';
					str+='<option value="2473">Embroidery Machine Operator</option>';
					str+='<option value="2474">Advance Pattern Maker (CAD CAM)</option>';
					str+='<option value="2475">Hand Embroiderer</option>';
					str+='<option value="2477">Q C Executive Sewing Line</option>';
					str+='<option value="2479">Export Assistant</option>';
					str+='<option value="2481">Industrial Engineer (IE) Executive</option>';
					str+='<option value="2482">Machine Maintenance Mechanic (Sewing Machin</option>';
					str+='<option value="2483">Specialized Sewing Machine Operator</option>';
					str+='<option value="2484">Production Supervisor (Sewing)</option>';
					str+='<option value="2488">Sampling Coordinator</option>';
					str+='<option value="2489">Pattern Master</option>';
					str+='<option value="2490">Assistant Fashion Designer</option>';
					str+='<option value="2491">Hand Embroiderer (Addawala)</option>';
					str+='<option value="2494">Self Employed Tailoring</option>';
					str+='<option value="2495">Merchandiser   Made ups &amp; Home Furnishing</option>';
					str+='<option value="2501">Finisher</option>';
					str+='<option value="2504">Assistant Designer  Home Furnishing</option>';
					str+='<option value="2506">Line Supervisor Stitching</option>';
					str+='<option value="2508">Sewing Machine Operator  Knits</option>';
				}
				if(a==7)
				{					
					str+='<option value="4519">Advanced Building Information Modelling</option>';					
				}
				if(a==8)
				{					
					str+='<option value="2276">Auto Component Assembly Fitter</option>';
					str+='<option value="2279">Casting Technician Level 3</option>';
					str+='<option value="2280">Melting Assistant / Helper</option>';
					str+='<option value="2282">Forging Operator</option>';
					str+='<option value="2283">Foundry Assistant/ Casting Assistant</option>';
					str+='<option value="2288">Machining Assistant</option>';
					str+='<option value="2289">Maintenance Technician Mechanical L4</option>';
					str+='<option value="2290">Maintenance Technician Electrical L4</option>';
					str+='<option value="2292">Manager Maintenance Mechanical &amp; Electrical</option>';
					str+='<option value="2296">Manager Vendor Development</option>';
					str+='<option value="2301">Plastic Moulding Operator/ Technician</option>';
					str+='<option value="2307">Process Design Engineer</option>';
					str+='<option value="2314">Casting Technician  Sand Moulding</option>';
					str+='<option value="2318">Tool Designer</option>';
					str+='<option value="2319">Tool Room operator/ Technician</option>';
					str+='<option value="2320">Vehicle Assembly Fitter/ Technician</option>';
					str+='<option value="2321">Vendor Development Executive</option>';
					str+='<option value="2322">Welding Assistant</option>';
					str+='<option value="2323">Welding Technician Level 4</option>';
					str+='<option value="2324">Welding Technician Level 3</option>';
					str+='<option value="2329">Casting Supervisor</option>';
					str+='<option value="2334">Machine shop supervisor</option>';
					str+='<option value="2335">Machine Setter / Master Technician</option>';
					str+='<option value="2345">Maintenance Technician  Electrical  L3</option>';
					str+='<option value="2346">Maintenance Technician  Mechanical  L3</option>';
					str+='<option value="2347">Maintenance Assistant</option>';
					str+='<option value="2348">Automation Specialist</option>';
					str+='<option value="2349">CNC Operator / Machining Technician L3</option>';
					str+='<option value="2350">CNC Operator / Machining Technician L4</option>';
					str+='<option value="2351">Lathe Operator</option>';
					str+='<option value="2356">Prototyping Manager</option>';
					str+='<option value="2365">Modeller</option>';
					str+='<option value="2366">Draughtsman/Draughtsperson</option>';
					str+='<option value="2367">Product Design Engineer</option>';
					str+='<option value="2368">Product Design Manager L7</option>';
					str+='<option value="2375">LMV Driver Level 3</option>';
					str+='<option value="2376">Commercial Vehicle Driver Level 4</option>';
					str+='<option value="2379">Forklift Operator (Driver)</option>';
					str+='<option value="2380">Taxi Driver</option>';
					str+='<option value="2381">Driver Trainer</option>';
					str+='<option value="2382">2W  Delivery Associate</option>';
					str+='<option value="2387">Customer Relationship Executive</option>';
					str+='<option value="2394">Sales Consultant (Automotive finance)</option>';
					str+='<option value="2398">Sales Consultant Level 4</option>';
					str+='<option value="2403">Sales Representative</option>';
					str+='<option value="2417">Regional Retail Finance &amp; InsuranceManager</option>';
					str+='<option value="2422">SHOWROOM HOSTESS / HOST</option>';
					str+='<option value="2424">Accessory Fitter</option>';
					str+='<option value="2426">Auto Body Technician Level 3</option>';
					str+='<option value="2427">Auto Body Technician Level 4</option>';
					str+='<option value="2428">Automotive Service Technician (Two and Three W</option>';
					str+='<option value="2431">Automotive Service Technician Level 3</option>';
					str+='<option value="2432">Automotive Service Technician Level 4</option>';
					str+='<option value="2439">Repair Painter  Auto body L 3</option>';
					str+='<option value="2441">Quality Controller</option>';
					str+='<option value="2445">Spare parts Operations Executive Level 3</option>';
					str+='<option value="4533">Machining and Quality Technician</option>';
					str+='<option value="4543">Welding and Quality Technician</option>';				
					
				}
				if(a==9)
				{					
					str+='<option value="3853">Basic Automotive Servicing 2 wheeler 3 wheeler</option>';
					str+='<option value="3854">Basic Automotive Servicing 4 wheeler</option>';
					str+='<option value="3855">Driver cum Mechanic</option>';
					str+='<option value="3856">Bicycle and Tricycle repair</option>';
					str+='<option value="3857">Repair &amp; Overhauling of 2 wheelers &amp; 3 wheeler</option>';
					str+='<option value="3858">Repair &amp; Overhauling of Chasis systems (LMV &amp; HMV)</option>';
					str+='<option value="3859">Repairing of Auto Electrical, Electronic and Air Conditioning System</option>';
					str+='<option value="3861">Auto Body Repair Denting &amp; Painting</option>';
					str+='<option value="3862">Basic Car Servicing</option>';
					str+='<option value="3863">Automotive Service &amp; Repair advance level 1</option>';
					str+='<option value="3864">Automotive Service &amp; Repair advance level 2</option>';
					str+='<option value="3865">Automotive Service &amp; Repair advance level 3</option>';
									
				}
				if(a==10)
				{					
					str+='<option value="3866">Accounting</option>';
					str+='<option value="3867">Banking Associate</option>';
					str+='<option value="3868">Banking Sales Representative</option>';
					str+='<option value="4428">Banking Associate</option>';									}
				if(a==11)
				{					
					str+='<option value="4507">Beautician</option>';													
				}
				if(a==12)
				{					
					str+='<option value="2510">Spa Therapist</option>';
					str+='<option value="2511">Assistant Beauty/Wellness Consultant</option>';
					str+='<option value="2512">Pedicurist and Manicurist</option>';
					str+='<option value="2514">Assistant Hair Stylist</option>';
					str+='<option value="2515">Hair Stylist</option>';
					str+='<option value="2516">Hair Advisor</option>';
					str+='<option value="2517">Bridal Fashion and Photographic Makeup Artist</option>';
					str+='<option value="2518">Assistant Beauty Therapist</option>';
					str+='<option value="2519">Beauty Therapist</option>';
					str+='<option value="2520">Beauty Advisor</option>';
					str+='<option value="2524">Haircare Trainer</option>';
					str+='<option value="2525">Senior Beauty Therapist</option>';
					str+='<option value="2526">Aesthetician</option>';
					str+='<option value="2527">Skincare Trainer</option>';
					str+='<option value="2528">Mehendi Specialist</option>';
					str+='<option value="2530">Senior Prosthetic and Media Make Up Artist</option>';
					str+='<option value="2531">Make Up Trainer</option>';
					str+='<option value="2548">Spa Trainer</option>';
					str+='<option value="2550">Colorist</option>';	
				}
				if(a==13)
				{					
					str+='<option value="3871">Beauty Therapy and Hair Styling level One</option>';
					str+='<option value="3872">Integrated Course in Hair, Skin and Make Up</option>';
					str+='<option value="3873">Nail Technology</option>';
					str+='<option value="3874">Bridal Make up Artist</option>';
					str+='<option value="3875">Beauty Advisor</option>';
				}
				if(a==14)
				{					
					str+='<option value="2556">Business Correspondent</option>';
					str+='<option value="2558">Life Insurance Agent</option>';
					str+='<option value="2561">Accounts Executive Receivables &amp; Payable)</option>';
					str+='<option value="2562">Accounts Executive (Recording, Reporting)</option>';
					str+='<option value="2563">Accounts Executive (Payroll)</option>';
					str+='<option value="2564">Accounts Executive (Statutory Compliance)</option>';								
				}
				if(a==15)
				{					
					str+='<option value="4290">Small Office/ Home Office Coordinator</option>';
					str+='<option value="4291">Junior Marketing Associate</option>';
					str+='<option value="4292">Junior Human Resource Associate</option>';
					str+='<option value="4293">Junior Finance associate</option>';
					str+='<option value="4294">Small Office/ Home Office entrepreneur</option>';
					str+='<option value="4296">Human Resource Associate</option>';
					
				}
				if(a==16)
				{					
					str+='<option value="2567">Quality Inspector Forged, casted or Machined Components</option>';
					str+='<option value="2568">Fitter  Mechanical Assembly</option>';
					str+='<option value="2569">CNC Operator  Vertical Machining Centre</option>';
					str+='<option value="2570">CNC Setter cum operator Vertical Machining Centre</option>';
					str+='<option value="2571">CNC Operator - Turning</option>';
					str+='<option value="2572">Operator Conventional Milling</option>';
					str+='<option value="2573">Operator  Conventional Turning</option>';
					str+='<option value="2575">Draughtsman  Mechanical</option>';
					str+='<option value="2579">CNC Setter cum operator   Turning</option>';
					str+='<option value="2580">Metal Inert Gas / Metal Active Gas /Gas Metal Arc Welder (MIG/MAG/GMAW)</option>';
					str+='<option value="2581">Maintenance Fitter   Mechanical</option>';
					str+='<option value="2583">CNC Operator   Grinding Machine Centre</option>';
					str+='<option value="2584">CNC Programmer</option>';
					str+='<option value="2586">Fitter   Electrical and Electronic Assembly</option>';
					str+='<option value="2587">Service Engineer   Breakdown Service</option>';
					str+='<option value="2589">Service Engineer   Installation</option>';
					str+='<option value="2590">Service Engineer   Installation and Commissioning</option>';
					str+='<option value="2591">Fitter   Fabrication</option>';
					str+='<option value="2592">Operator   Broaching Machine</option>';
					str+='<option value="2593">Calibration Technician</option>';
					str+='<option value="2607">Manual Metal Arc Welder</option>';
					str+='<option value="2618">Technician Instrumentation</option>';
					str+='<option value="4525">Service Engineer - Breakdown Service </option>';
					
					
									
				}
				if(a==17)
				{					
					str+='<option value="3883">Process Attendant Chemical Plant</option>';
					str+='<option value="3884">Instrument Attendant Chemical Plant</option>';
					
									
				}
				if(a==18)
				{					
					str+='<option value="2622">Mason General</option>';
					str+='<option value="2623">Mason Tiling</option>';
					str+='<option value="2625">Mason Marble, Granite and Stone</option>';
					str+='<option value="2627">Bar Bender and Steel Fixer</option>';
					str+='<option value="2629">Foreman Reinforcement</option>';
					str+='<option value="2633">Assistant Electrician</option>';
					str+='<option value="2634">Supervisor   Structure</option>';
					str+='<option value="2636">Quality Technician</option>';
					str+='<option value="2646">Assistant Surveyor</option>';
					str+='<option value="2647">Surveyor</option>';
					str+='<option value="2664">Draughtsman</option>';
					str+='<option value="2678">Construction Painter and Decorator</option>';
					str+='<option value="2690">Helper Mason</option>';
					str+='<option value="2691">Assistant Mason</option>';
					str+='<option value="2696">Assistant Bar Bender &amp; Steel Fixer</option>';
					str+='<option value="2700">Chargehand Shuttering Carpenter   Conventional</option>';
					str+='<option value="2708">Helper Electrician</option>';
					
									
				}
				if(a==19)
				{					
					str+='<option value="4406">Wheel Tractor  Backhoe Loader Machine Operator</option>';
					str+='<option value="4407">Excavator Operator</option>';									
				}
				if(a==20)
				{					
					str+='<option value="4137">3D ADVANCED Designer Using ProE</option>';
					str+='<option value="4139">Assistant Bar Bender &amp; Steel Fixer</option>';
					str+='<option value="4141">Assistant Plumber</option>';
					str+='<option value="4142">Assistant Works Supervisor</option>';
					str+='<option value="4143">Bar  Bender</option>';
					str+='<option value="4144">Building Carpenter</option>';
					str+='<option value="4147">Jumior Land Surveyor</option>';
					str+='<option value="4149">Mason</option>';
					str+='<option value="4150">Plumber</option>';
					str+='<option value="4151">Scaffolder</option>';
					str+='<option value="4155">Architecture &amp; Civil 2D Drafting with AUTOCAD</option>';
					str+='<option value="4156">Architectural Drafting &amp; Basic 3D Design with AUTODESK REVIT</option>';
					str+='<option value="4157">Advanced Architectural Drafting &amp; 3D Desingn with AUTODESK REVIT</option>';
					str+='<option value="4158">3D Visualisation in Architecture</option>';
					str+='<option value="4165">Glass Fitter</option>';
					str+='<option value="4486">Electrical Fitter</option>';						
				}
				if(a==21)
				{					
					str+='<option value="4409">Assistant Counselor</option>';
					str+='<option value="4412">Family &amp; Marriage Counselor</option>';
					str+='<option value="4413">Career &amp; Guidance Counselor</option>';
					str+='<option value="4415">Tele Counselor</option>';
					str+='<option value="4416">Trauma &amp; Disaster Management Counselor</option>';
				}
				if(a==22)
				{					
					str+='<option value="4264">Office Assistant</option>';
					str+='<option value="4265">Operation Supervisor/ Executive</option>';
					str+='<option value="4267">Forklift Operator</option>';
				}
				if(a==23)
				{					
					str+='<option value="2711">Child Care taker</option>';
					str+='<option value="2712">General Housekeeper</option>';
					str+='<option value="2713">General Housekeeper cum cook</option>';
				}
				if(a==24)
				{					
					str+='<option value="4538">General Housekeeper</option>';
					str+='<option value="4539">Child CareTaker</option>';
					str+='<option value="4540">Housekeeper Cum Cook</option>';
				}
				if(a==25)
				{					
					str+='<option value="3885">Electrician Domestic</option>';
					str+='<option value="3886">Electrician Transmission Line</option>';
					str+='<option value="3887">Electrical Winder</option>';
				}if(a==26)
				{					
					str+='<option value="2730">Business Development Executive</option>';
					str+='<option value="2731">VLSI Design Engineer</option>';
					str+='<option value="2735">Embedded Software Engineer</option>';
					str+='<option value="2748">TV Repair Technician</option>';
					str+='<option value="2749">Field Technician   AC</option>';
					str+='<option value="2750">Field Technician   Refrigerator</option>';
					str+='<option value="2751">Field Technician   Other Home Appliances</option>';
					str+='<option value="2752">Field Engineer  RACW</option>';
					str+='<option value="2753">Field Technician   Washing Machine</option>';
					str+='<option value="2769">Electrical Design Developer</option>';
					str+='<option value="2770">Sales Executive IT Hardware</option>';
					str+='<option value="2773">Disk Duplicator</option>';
					str+='<option value="2777">Field Technician   Computing and Peripherals</option>';
					str+='<option value="2781">CCTV Installation Technician</option>';
					str+='<option value="2782">Field Technician   Networking and Storage</option>';
					str+='<option value="2784">Access Controls Installation Technician</option>';
					str+='<option value="2785">Installation Technician   Computing and Peripherals</option>';
					str+='<option value="2800">Solar Module Assembly Technician</option>';
					str+='<option value="2802">Solar Panel Installation Technician</option>';
					str+='<option value="2808">Electrical Technician</option>';
					str+='<option value="2818">Draftsman</option>';
					str+='<option value="2819">Field Technician   UPS and Inverter</option>';
					str+='<option value="2820">Area Sales Officer</option>';
					str+='<option value="2822">Wireman   Control Panel</option>';
					str+='<option value="2825">Assembly Operator   PLC</option>';
					str+='<option value="2826">Electrical Assembly Operator - Control Panel</option>';
					str+='<option value="2834">Assembly Operator   PMD and X Ray</option>';
					str+='<option value="2837">PCB Assembly Operator</option>';
					str+='<option value="2839">Installation and Service Engineer</option>';
					str+='<option value="2841">DTH Set Top Box Installation &amp; Service Technician</option>';
					str+='<option value="2844">Mobile Phone Hardware Repair Technician</option>';
					str+='<option value="2845">FPGA Design Engineer</option>';
				}
				if(a==27)
				{					
					str+='<option value="3894">Repair &amp; Maintenance of Domestic Electronic Appliances</option>';
					str+='<option value="3895">Repair &amp; Maintenance of Office Electronic Equipment</option>';
					str+='<option value="3896">Repair &amp; maintenance of Personal electronic devices</option>';
									
				}
				if(a==28)
				{					
					str+='<option value="4481">Certificate Course in Embedded Software</option>';
					str+='<option value="4482">Certificate Course in Electronics Packaging</option>';
					str+='<option value="4517">Embedded Hardware Developer</option>';
									
				}
				if(a==29)
				{					
					str+='<option value="3901">Arc and Gas Welder</option>';
					str+='<option value="3902">TIG Welder</option>';
					str+='<option value="3903">CO2 Welder</option>';
					str+='<option value="3904">Welder (Repair &amp; Maintenance)</option>';
					str+='<option value="3905">Pipe Welder (TIG &amp; MMAW)</option>';
					str+='<option value="3906">Sheet Metal Worker (Panels, Cabins &amp; Ducts)</option>';
					str+='<option value="4487">Pipe Fabrication</option>';
					str+='<option value="4488">Structural Fabrication</option>';
				}
				if(a==30)
				{					
					str+='<option value="3950">Assistant Fashion Sales &amp; Showroom Representative</option>';
					str+='<option value="3951">Apparel Ornamentalist Grade I</option>';
					str+='<option value="3955">Accessories Designing</option>';
					str+='<option value="3956">Advance fashion design</option>';
					str+='<option value="3957">fashion design technology</option>';
					str+='<option value="3958">Retail Sales Associates</option>';
					str+='<option value="3959">Software application in fashion design</option>';
					str+='<option value="3962">Merchandising</option>';
					str+='<option value="3963">Export Documentation and procedure</option>';
					
				}
				if(a==31)
				{					
					str+='<option value="4288">Assistant Fire Operator</option>';
					str+='<option value="4289">Fire and Rescue Operator</option>';
					
					
				}
				if(a==32)
				{					
					str+='<option value="2859">Food Products Packaging Technician</option>';	
					str+='<option value="2861">Pickle Making Technician</option>';	
					str+='<option value="2862">Jam, Jelly and Ketchup Processing Technician</option>';	
					str+='<option value="2871">Pulse Processing Technician</option>';	
					str+='<option value="2872">Dairy Products Processor</option>';	
					str+='<option value="2875">Ice Cream Processing Technician</option>';	
					str+='<option value="2876">Fish and Sea Food Processing Technician</option>';	
					str+='<option value="2877">Assistant Lab Technician   Food and Agricultural</option>';	
					
					
				}
				if(a==33)
				{					
					str+='<option value="4189">Fruits &amp; Vegetables Processing</option>';	
					str+='<option value="4190">Baker &amp; Confectioner</option>';	
					str+='<option value="4193">Meat and Meat products</option>';	
					str+='<option value="4198">Processing of Fishes and their By  products</option>';	
					str+='<option value="4200">Food Beverages Techniques</option>';	
					str+='<option value="4201">Slaughter house practices and processing of Meat products</option>';	
					str+='<option value="4211">Food Supply Chain Management</option>';	
					str+='<option value="4223">Microbial Analysis and Food Safety</option>';	
					
					
				}if(a==34)
				{					
					str+='<option value="4378">Perfume Blender</option>';	
					
				}if(a==35)
				{					
					str+='<option value="2881">Carpenter Wooden Furniture</option>';	
					
				}if(a==36)
				{
					str+='<option value="3907">Hand Embroider</option>';	
					str+='<option value="3908">Zig Zag Machine Embroidery</option>';	
					str+='<option value="3910">Industrial Sewing Machine Technician</option>';	
					str+='<option value="3911">Computerized Embroidery Techniques</option>';	
					str+='<option value="3914">Ornamentalist  Bead work for Garments</option>';	
					str+='<option value="3916">Traditional Embroidery</option>';	
					str+='<option value="3917">Zardosi Work</option>';	
					str+='<option value="3918">Ornamentalist   Hand Work specialist  Applique</option>';	
					str+='<option value="3919">Ornamentalist   Hand Work specialist  Patch Work</option>';	
					str+='<option value="3920">Ornamentalist   Hand Work specialist Combination of different skills</option>';	
					str+='<option value="3921">Advance Apparel Manufacturing</option>';	
					str+='<option value="3923">Apparel CAD/CAM</option>';	
					str+='<option value="3927">Apparel pattern making &amp;CAD</option>';	
					str+='<option value="3928">Textile  design technology</option>';	
					str+='<option value="3929">Apparel production supervision</option>';	
					str+='<option value="3930">Apparel export merchandising</option>';	
					str+='<option value="3931">Apparel pattern making Basic</option>';	
					str+='<option value="3936">Garment Construction Techniques</option>';	
					str+='<option value="3938">Apparel quality &amp; compliance</option>';	
					str+='<option value="3940">Tailor (Basic Sewing Operator)</option>';	
					str+='<option value="3941">Surface Ornamentation Techniques</option>';	
					str+='<option value="3942">Industrial Sewing Machine Operator</option>';	
					str+='<option value="3943">Shirt, Kurta &amp; Safari Making</option>';	
					str+='<option value="3944">Trouser and Pyjama Making</option>';	
					str+='<option value="3945">Jacket, Jodhpuri &amp; Sherwani making</option>';	
					str+='<option value="3946">Jacket, Jodhpuri &amp; Sherwani making (with drafting &amp; Cutting)</option>';	
					str+='<option value="3947">Drafting in fabric &amp; Cutting  shirt, safari and kurta</option>';	
					str+='<option value="3949">Drafting &amp; Cutting   Jacket &amp; Jodhpuri</option>';	
									
				}if(a==37)
				{					
					str+='<option value="4474">Sewing Machine Operator</option>';	
					str+='<option value="4475">Pattern Making With Soft skill</option>';	
					str+='<option value="4476">Embroidery - Hand &amp; Machine operator with Soft skill</option>';	
					str+='<option value="4477">Quality Checker with Soft skill</option>';	
					str+='<option value="4478">Computer Aided Design with Soft skill</option>';	
					str+='<option value="4506">Ready mades Garment Making</option>';	
					str+='<option value="4530">Tailoring &amp; blowse designing embroidery</option>';	
					
				}if(a==38)
				{					
					str+='<option value="3967">Foundation Course for Jewellery</option>';	
					str+='<option value="3973">Enameling</option>';	
					str+='<option value="3977">Finishing &amp; Polishing of Jewellery Pieces</option>';	
					str+='<option value="3978">Manual Jewellery Design</option>';	
					str+='<option value="3980">Jewellery CAD design using Matrix</option>';	
					str+='<option value="3985">Jewellery in Organized Retail Management</option>';	
					str+='<option value="3991">Jewellery Designer</option>';	
					str+='<option value="3997">Jewellery Designer</option>';	
					str+='<option value="3999">Constume Jewellery Maker</option>';	
				
					
				}if(a==39)
				{					
					str+='<option value="4537">Jewellery Foundation and Appraisal</option>';	
					
				}if(a==40)
				{					
					str+='<option value="3967">Foundation Course for Jewellery</option>';	
					str+='<option value="3973">Enameling</option>';	
					str+='<option value="3977">Finishing &amp; Polishing of Jewellery Pieces</option>';	
					str+='<option value="3978">Manual Jewellery Design</option>';	
					str+='<option value="3980">Jewellery CAD design using Matrix</option>';	
					str+='<option value="3985">Jewellery in Organized Retail Management</option>';	
					str+='<option value="3991">Jewellery Designer</option>';	
					str+='<option value="3997">Jewellery Designer</option>';	
					str+='<option value="3999">Constume Jewellery Maker</option>';	
					
				}if(a==41)
				{					
					str+='<option value="2886">Solar PV Installer (Suryamitra)</option>';	
					str+='<option value="2887">Wastewater Treatment Plant Technician</option>';	
					str+='<option value="2889">Solar PV Installer   Electrical</option>';	
					str+='<option value="2890">Solar PV Installer   Civil</option>';		
					
				}if(a==42)
				{					
					str+='<option value="3012">Hand Rolled Agarbatti Maker</option>';	
					str+='<option value="3019">Agarbatti Packer</option>';	
					str+='<option value="3060">Paper Mache Art Promoter</option>';	
					str+='<option value="3074">Modeller (Ceramics)</option>';	
					str+='<option value="3080">Threading / Drilling Operator</option>';	
					str+='<option value="3085">Painter</option>';	
					str+='<option value="3104">Crochet Lace Tailor</option>';	
					str+='<option value="4429">Terracotta</option>';	
					str+='<option value="4549">Jute Product Maker</option>';
				}if(a==43)
				{					
					str+='<option value="4463">Handloom Weaving</option>';
					str+='<option value="4464">Pedloom Weaving</option>';
					str+='<option value="4465">Dyeing</option>';
					str+='<option value="4466">Design Development Programme</option>';
					str+='<option value="4467">Salesmanship Training</option>';
					str+='<option value="4468">Managerial Strategies</option>';
					str+='<option value="4469">Spinning Related Training</option>';
					str+='<option value="4470">Power loom Weaving</option>';
					str+='<option value="4471">Surface Ornamentation</option>';
					str+='<option value="4472">Quality Checker</option>';
					str+='<option value="4473">Operator Basic</option>';
					
				}if(a==44)
				{					
					str+='<option value="4316">Paper Cutter</option>';				
					
				}if(a==45)
				{					
					str+='<option value="2977">Assistant Physiotherapist</option>';	
					str+='<option value="2979">Dental Assistant</option>';					
					str+='<option value="2980">Anaesthesia Technician</option>';
					str+='<option value="2983">Blood Bank Technician</option>';
					str+='<option value="2985">Basic Health Volunteer [equivalent to Accredited Social Health Activist(ASHA)]</option>';
					str+='<option value="2986">Dialysis Technician</option>';
					str+='<option value="2987">Diet Assistant</option>';
					str+='<option value="2988">Emergency Medical Technician   Advanced</option>';
					str+='<option value="2989">Emergency Medical Technician   Basic</option>';
					str+='<option value="2990">General Duty Assistant</option>';
					str+='<option value="2992">Home Health Aide</option>';
					str+='<option value="2993">Medical Equipment Technician</option>';
					str+='<option value="2994">Medical Laboratory Technician</option>';
					str+='<option value="2995">Medical Records &amp; health Information Technician</option>';
					str+='<option value="2997">Operating Theatre Technician</option>';
					str+='<option value="2998">Pharmacy Assistant</option>';
					str+='<option value="3000">Radiology Technician</option>';
					str+='<option value="3001">Refractionist</option>';
					str+='<option value="3003">Vision Technician</option>';
					str+='<option value="3004">X  ray Technician</option>';
					str+='<option value="4516">Front line health Worker</option>';
					
				}if(a==46)
				{					
					str+='<option value="4510">Health Sector</option>';	
					
				}if(a==47)
				{					
					str+='<option value="4389">Imitation Jewellery Kit Maker</option>';
					str+='<option value="4390">Kundan Jewellery Maker</option>';
					str+='<option value="4391">Kundan Jewellery Set maker</option>';
					str+='<option value="4393">Bridal Jewellery Set maker</option>';
					
				}if(a==48)
				{					
					str+='<option value="4000">Cook (General)</option>';
					str+='<option value="4001">Cook (Continental)</option>';
					str+='<option value="4002">Cook (Indian Cuisine)</option>';
					str+='<option value="4003">Housekeeper</option>';
					str+='<option value="4004">Hospitality Assistant</option>';
					str+='<option value="4005">Household Services (General)</option>';
					str+='<option value="4006">Baker</option>';
					str+='<option value="4007">Bartender</option>';
					str+='<option value="4008">Food &amp; beverages Service</option>';
					str+='<option value="4009">Front office cum receptionist</option>';
					
				}if(a==49)
				{					
					str+='<option value="4129">Attendant Ethnic Indian Sweets, Snacks &amp; Food</option>';	
					
				}if(a==50)
				{					
					str+='<option value="3888">Electrician Industrial</option>';	
					
				}if(a==51)
				{					
					str+='<option value="4010">Accounts Assistant using Tally</option>';
					str+='<option value="4011">DTP and Print Publishing Assistant</option>';
					str+='<option value="4012">Computer Hardware Assistant</option>';
					str+='<option value="4013">Computer Network Assistant</option>';
					str+='<option value="4014">BPO  Non Voice</option>';
					str+='<option value="4015">BPO Voice</option>';
					str+='<option value="4016">Web Designing and Publishing Assistant</option>';
					str+='<option value="4017">Animation and Multimedia Assistant</option>';
					str+='<option value="4018">Media Developer Assistant</option>';	
					
				}if(a==52)
				{					
					str+='<option value="3107">Mechanic (Electrical/Electronics/Instrumentation)</option>';
					str+='<option value="3116">Junior Operator Crane</option>';
					str+='<option value="3119">Excavator Operator</option>';
					str+='<option value="3122">Supervisor Maintenance (Infrastructure Equipment)</option>';
					str+='<option value="3123">Supervisor (Plant &amp; Machinery)</option>';
					str+='<option value="4544">Backhoe Loader Operator</option>';
					
				}if(a==53)
				{					
					str+='<option value="4536">Industrial Automation Specialist</option>';	
					
				}if(a==54)
				{					
					str+='<option value="4277">Insurance Sales Associate</option>';	
					
				}if(a==55)
				{					
					str+='<option value="3124">Machinist</option>';	
					str+='<option value="3127">Fitter Electrical Assembly</option>';	
					str+='<option value="3137">EOT/ Overhead crane operator</option>';	
					
				}
				
				if(a==56)
				{					
					str+='<option value="3177">Associate Customer Care (Non Voice)</option>';	
					str+='<option value="3178">Associate   Desktop Publishing(DTP)</option>';	
					str+='<option value="3182">Associate Learning</option>';	
					str+='<option value="3183">Associate Medical Transcription</option>';	
					str+='<option value="3187">Document Coder/Processor</option>';	
					str+='<option value="3188">Legal Associate</option>';	
					str+='<option value="3193">Engineer Product Lifecycle Management</option>';	
					str+='<option value="3194">Engineer Trainee</option>';	
					str+='<option value="3195">Hardware Engineer</option>';	
					str+='<option value="3196">Management Trainee   Marketing</option>';	
					str+='<option value="3197">Market Research Associate</option>';	
					str+='<option value="3199">Research Associate</option>';	
					str+='<option value="3200">Software Engineer</option>';	
					str+='<option value="3203">Test Engineer   Software</option>';	
					str+='<option value="3205">Application Maintenance Engineer</option>';	
					str+='<option value="3207">Engineer Technical Support(Level 1)</option>';	
					str+='<option value="3208">Engineer Trainee</option>';	
					str+='<option value="3209">Infrastructure Engineer</option>';	
					str+='<option value="3210">Junior Data Associate</option>';
					str+='<option value="3212">Media Developer</option>';
					str+='<option value="3213">QA Engineer</option>';
					str+='<option value="3215">Security Analyst</option>';
					str+='<option value="3216">Software Developer</option>';
					str+='<option value="3219">UI Developer</option>';
					str+='<option value="3220">Web Developer</option>';
					str+='<option value="3222">Design Engineer</option>';
					str+='<option value="3224">Engineer Software Transition</option>';
					str+='<option value="3227">Management Trainee</option>';
					str+='<option value="3229">Media Developer</option>';
					str+='<option value="3232">Sales/Pre Sales Executive</option>';
					str+='<option value="3233">Software Developer</option>';
					str+='<option value="3234">Support Engineer</option>';
					str+='<option value="3235">Technical Support Executive Non Voice</option>';
					str+='<option value="3236">Technical Support Executive Voice</option>';
					str+='<option value="3238">Test Engineer</option>';
					str+='<option value="3239">CRM Domestic Voice</option>';
					str+='<option value="3240">Domestic Data entry Operator</option>';
					str+='<option value="3241">Collections Executive</option>';
					str+='<option value="3242">CRM Domestic Non  Voice</option>';
					str+='<option value="3243">Domestic Biometric data operator</option>';
					str+='<option value="3244">Domestic IT helpdesk Attendant</option>';
					str+='<option value="3245">Junior Software Developer</option>';
					str+='<option value="3246">Master Trainer for Software Developer</option>';
					
				}
				if(a==57)
				{					
					str+='<option value="4430">Young Engineer Program  YEP IT</option>';
					str+='<option value="4431">Young Graduate Program  YGP IT</option>';
					str+='<option value="4432">Young Graduate Program  YGP Banking</option>';
					str+='<option value="4433">Young Graduate Program</option>';
					str+='<option value="4435">EMC Certified Cloud Infrastructure and Services Associate</option>';
					str+='<option value="4436">EMC Certified Data Science and Big Data Analytics Associate</option>';
					str+='<option value="4438">Autodesk Certified Professional on Autodesk Revit Two Thousand Fifteen</option>';
					str+='<option value="4439">Autodesk Certified Professional on AutoCAD Two Thousand Fifteen</option>';
					str+='<option value="4440">VMware Certified Associate on Data Centre Virtualization</option>';
					str+='<option value="4441">Cisco Certified Network Associate</option>';
					str+='<option value="4442">Microsoft Certified Technology Associate</option>';
					str+='<option value="4443">Oracle Certified Java Associate</option>';
					str+='<option value="4444">Oracle Certified Java Mobile Application Developer</option>';
					str+='<option value="4447">Advanced IT and ITES Training in IT Infrastructure and Services</option>';
					str+='<option value="4453">Advanced course in Structural Engineering</option>';
					str+='<option value="4454">Advanced course in Plant 3D</option>';
					str+='<option value="4455">Advanced course Digital Prototyoing</option>';
					str+='<option value="4456">Advanced course in Fusion 360</option>';
					str+='<option value="4457">Digital Prototyping</option>';
					str+='<option value="4458">Advanced Certificate Professional in Inventor</option>';
					str+='<option value="4459">Advanced Certificate Professional in Auto CAD 2015</option>';
					str+='<option value="4479">Certificate Course in Professional Networking</option>';
					str+='<option value="4480">Certificate Course in Website Design Using Dreamweaver</option>';
					str+='<option value="4513">Animation and Multimedia</option>';
					str+='<option value="4520">Certificate Course in Embedded Systems</option>';
					str+='<option value="4521">Certificate course in GST</option>';
					str+='<option value="4527">Computer</option>';
					str+='<option value="4528">Laptop Servicing</option>';
					str+='<option value="4529">Mobile Servicing</option>';
					str+='<option value="4531">Computer software and Hardware</option>';
				}if(a==58)
				{					
					str+='<option value="4285">Jute braided Product Maker</option>';
					str+='<option value="4286">Designer cum Maker of Fabric Bags</option>';
					str+='<option value="4287">Designer cum Maker  Decorative items</option>';
					
				}if(a==59)
				{					
					str+='<option value="4282">Jute spreader/ softener (feeder/ receiver/ Pliers)</option>';	
					str+='<option value="4284">Jute Drawing Operator</option>';
				}if(a==60)
				{					
					str+='<option value="4019">Spinning on new model Charkha</option>';	
					str+='<option value="4020">Plain Weaving on Frame Loom</option>';
					
				}if(a==61)
				{					
					str+='<option value="3255">Helper  Finishing Operations</option>';
					str+='<option value="3260">Helper Upper Making</option>';
					str+='<option value="3261">Cutter Footwear</option>';
					str+='<option value="3263">Helper Finishing</option>';
					str+='<option value="3264">Stitching Operator</option>';
					str+='<option value="3265">Pre  Assembly Operator</option>';
					str+='<option value="3266">Skiving Operator ( Machine)</option>';
					str+='<option value="3267">Lasting Operator</option>';
					str+='<option value="3268">Moulding Operator</option>';
					str+='<option value="3269">Stitcher Goods and Garments</option>';
					str+='<option value="3271">Helper  Parts Making</option>';
					str+='<option value="3272">Cutter  Goods and Garments</option>';
					str+='<option value="3277">Finishing Operator  Post Lasting</option>';
					str+='<option value="3282">Pattern Cutter Footwear</option>';
					str+='<option value="3291">Skiving Operator (by hand)</option>';
					str+='<option value="3292">Pattern Cutter Goods and Garments</option>';
					str+='<option value="3296">CAD CAM Operator  Garments</option>';
					
				}if(a==62)
				{					
					str+='<option value="4434">Pasting Attachers and Folders</option>';
					str+='<option value="4451">Fashion Designing</option>';
					str+='<option value="4452">Retail Management</option>';
					str+='<option value="4508">Shoe Upper leather case</option>';
					str+='<option value="4509">Cutting and Tailoring</option>';	
					
				}if(a==63)
				{					
					str+='<option value="4227">Leather &amp; Rexene Goods Maker</option>';	
					str+='<option value="4229">Leather Garments Maker</option>';	
					str+='<option value="4238">Leather Footwear Machine Operators(Clicking)</option>';	
					
				}if(a==64)
				{					
					str+='<option value="3338">Manufacturing Assistant/ Helper   Life Sciences</option>';
					str+='<option value="3341">Maintenance Assistant/ Helper   Life Sciences</option>';
					str+='<option value="3349">Medical Sales Representative</option>';
					str+='<option value="3350">Fitter Mechanical   Life Sciences</option>';
					str+='<option value="3359">Lab Technician/ Assistant   Life Sciences</option>';
					str+='<option value="3360">Research Associate/ Associate Scientist   Product Development</option>';
					str+='<option value="3379">Telesales Executive   Life Sciences</option>';
					str+='<option value="3382">Business Development Executive   Life Sciences</option>';
					str+='<option value="3388">Licensing Manager   Life Sciences</option>';
					
				}if(a==65)
				{					
					str+='<option value="3301">Warehouse Picker</option>';
					str+='<option value="3302">Kitting and Labelling</option>';
					str+='<option value="3304">Warehouse Packer</option>';
					str+='<option value="3305">Inventory Clerk</option>';
					str+='<option value="3309">Receiving Assistant</option>';
					str+='<option value="3311">Loading Supervisor</option>';
					str+='<option value="3315">Transport Coordinator</option>';
					str+='<option value="3317">Consignment Booking Assistant</option>';
					str+='<option value="3318">Consignment Tracking Executive</option>';
					str+='<option value="3319">Documentation Assistant</option>';
				}if(a==66)
				{					
					str+='<option value="4446">Smart  Drivepreneur</option>';	
					str+='<option value="4505">Light Vehicle driving with badge</option>';	
					
				}if(a==67)
				{					
					str+='<option value="4422">Pick &amp; Carry Crane operator</option>';	
					
				}if(a==68)
				{					
					str+='<option value="4298">Store Attendant</option>';
					str+='<option value="4304">Logistic Management Associate</option>';
					str+='<option value="4305">Material Management Associate</option>';
					str+='<option value="4307">Purchase Management Associate</option>';
					str+='<option value="4308">Store Management Associate</option>';
					str+='<option value="4309">Supply Management Associate</option>';
					
				}if(a==69)
				{					
					str+='<option value="4183">Digital Camera Photography</option>';
					str+='<option value="4184">Videography</option>';
					str+='<option value="4185">Mass Communication</option>';
					str+='<option value="4186">Digital Audio Recording</option>';
					str+='<option value="4187">Lighting Assistant</option>';
					str+='<option value="4188">Assistant Video Editor</option>';
					
				}if(a==70)
				{					
					str+='<option value="3396">Assistant Camera man</option>';
					str+='<option value="3398">Camera Operator</option>';
					str+='<option value="3399">animator</option>';
					str+='<option value="3405">Make up artist</option>';
					str+='<option value="3406">Hairdresser</option>';
					str+='<option value="3409">Character Designer</option>';
					str+='<option value="3410">Layout designer</option>';
					str+='<option value="3411">Lighting Artist</option>';
					str+='<option value="3414">Director of Photography</option>';
					str+='<option value="3417">Editor</option>';
					str+='<option value="3418">VFX Editor</option>';
					str+='<option value="3419">Colourist</option>';
					str+='<option value="3421">Roto Artist</option>';
					str+='<option value="3422">Compositor</option>';
					str+='<option value="3424">Script Writer</option>';
					str+='<option value="3425">Script Researcher</option>';
					str+='<option value="3429">Modeller</option>';
					str+='<option value="3430">Rigging Artist</option>';
					str+='<option value="3431">Texturing Artist</option>';
					str+='<option value="3433">Sound Engineer</option>';
					str+='<option value="3434">Sound Assistant</option>';
					str+='<option value="3435">Sound Editor4</option>';
					str+='<option value="3436">Voice Over Artist</option>';
					str+='<option value="3443">Accounts Director</option>';
					str+='<option value="3444">Accounts Executive</option>';
					str+='<option value="3445">Animation Director</option>';
					str+='<option value="3446">Live Action Director</option>';
					
				}if(a==71)
				{					
					str+='<option value="4448">AVID Digital Non-linear Editing</option>';
					str+='<option value="4449">FCP - Digital Non-linear Editing</option>';
					str+='<option value="4450">Multimedia</option>';
					
				}if(a==72)
				{					
					str+='<option value="4021">Bedside Assistant</option>';
					str+='<option value="4022">Basic of Anatomy &amp; Physiology</option>';
					str+='<option value="4023">Dietician Assistant</option>';
					str+='<option value="4024">Inoculator</option>';
					str+='<option value="4025">Vaccination Technician</option>';
					str+='<option value="4027">Midwifery Assistant</option>';
					str+='<option value="4028">Operation Theatre Technician</option>';
					str+='<option value="4034">Therapeutic Massage Technician</option>';
					str+='<option value="4036">EMG Technician</option>';
					str+='<option value="4038">Dental Ceramic Assistant</option>';
					str+='<option value="4039">Dental Ceramic Technician</option>';
					str+='<option value="4040">Dental Hygiene Assistant</option>';
					str+='<option value="4041">Dental Mechanic</option>';
					str+='<option value="4044">Pharmacy Assistant</option>';
					str+='<option value="4045">Basic Testing Equipments (Pharmacy)</option>';
					str+='<option value="4046">Yoga Therapist</option>';
					str+='<option value="4047">Advanced Yoga Therapist</option>';
					str+='<option value="4048">Naturotherapist  I</option>';
					str+='<option value="4051">Dialysis Assistant</option>';
					str+='<option value="4052">Medical Record Technician</option>';
					str+='<option value="4053">Health Care Multipurpose Worker</option>';
					str+='<option value="4054">Nursing Aides</option>';
					str+='<option value="4055">Infection Control Assistant</option>';
					str+='<option value="4057">Laboratory Assistant</option>';
					str+='<option value="4058">Dialysis Technician</option>';
					str+='<option value="4059">Radiology Technician</option>';
					str+='<option value="4060">Central Sterile Supply Department (CSSD) Technician</option>';
					str+='<option value="4061">Operation Theatre (OT) Technician</option>';
					str+='<option value="4062">Laboratory Technician</option>';	
					
				}if(a==73)
				{					
					str+='<option value="3467">Mine Machinist</option>';	
					str+='<option value="3483">Welder</option>';	
					
				}if(a==74)
				{					
					str+='<option value="4424">Certificate in Child Care &amp; food Planning</option>';
					str+='<option value="4425">Certificate in Community Nutrition &amp; Health Education</option>';
					str+='<option value="4426">Certificate course in Diet and Wellness Counseling</option>';
					
				}if(a==75)
				{					
					str+='<option value="4131">Painter Assistant/helper</option>';
					str+='<option value="4132">Wall Painter</option>';
					str+='<option value="4133">Wood Painter</option>';
					str+='<option value="4134">Metal Surface Painter</option>';
					str+='<option value="4135">Spray Painter</option>';
					str+='<option value="4136">Painter(Application, Testing, Handling and Storing)</option>';
					
				}if(a==76)
				{					
					str+='<option value="4460">Machine Operator Tool Room MO TR</option>';
					str+='<option value="4461">Machine Operator - Electrical Discharge Machine(MO - EDM)</option>';
					str+='<option value="4462">Machine Operator - Plastic Processing (MO - PP)</option>';
					str+='<option value="4522">Machine Operator Assistant-Plastic Processing</option>';
					str+='<option value="4523">Machine Operator- CNC Lathe</option>';
					str+='<option value="4535">Machine Operator Assistant   Injection Moulding</option>';
					
				}if(a==77)
				{					
					str+='<option value="4065">Basic  Fitting &amp; Measurement</option>';
					str+='<option value="4066">Basic Electrical Joints &amp; Fitting</option>';
					str+='<option value="4067">Plastic Mould assistant for injection moulding</option>';
					str+='<option value="4069">Injection Moulding Machine Operations (IMMO)</option>';
					str+='<option value="4072">Blow &amp; Roto Moulding Machine Operations (BRMO)</option>';
					str+='<option value="4078">Testing &amp; quality for plastics materials &amp; products (TQC)</option>';
					str+='<option value="4081">advanced plastics mould manucafacturing (APMM)</option>';
					str+='<option value="4082">CNC lathe programming &amp; operation for plastics industries (CNC L)</option>';
					str+='<option value="4083">CNC milling programming &amp; operation for plastics industries (CNC M)</option>';
					str+='<option value="4084">plastics product and mould design(PPMD)</option>';
					
				}if(a==78)
				{					
					str+='<option value="3484">Plumber (General)</option>';
					str+='<option value="3485">Plumbing mason</option>';
					str+='<option value="3486">Plumber (Pipeline)</option>';
					str+='<option value="3487">Plumber (Maintenance and servicing)</option>';
					str+='<option value="3488">Plumbing Supervisor</option>';
					str+='<option value="3489">Plumber (Maintenance and servicing Assistant)</option>';
					str+='<option value="3490">Plumber General (Assistant)</option>';
					str+='<option value="3491">Plumber General (helper)</option>';
					str+='<option value="3501">Plumbing site engineer</option>';
					str+='<option value="3502">Plumbing Foreman</option>';
					str+='<option value="3503">Plumber (operations)</option>';
					str+='<option value="3504">Plumber (Pumps and E/M Mechanic)</option>';
					str+='<option value="3506">Plumber (Welder)</option>';
					
				}if(a==79)
				{					
					str+='<option value="4085">Book Binder</option>';	
					str+='<option value="4086">Supervisor Book Binding</option>';	
					str+='<option value="4087">Printing Operator</option>';	
					
				}if(a==80)
				{					
					str+='<option value="4089">Instrumentation Panel fabrication and installation of pipe line</option>';	
					str+='<option value="4090">Process instrumentation machinery and equipment mechanic</option>';	
				
					
				}if(a==81)
				{					
					str+='<option value="4096">Turning</option>';
					str+='<option value="4097">CNC Turning</option>';
					str+='<option value="4098">Milling</option>';
					str+='<option value="4099">CNC Milling</option>';
					str+='<option value="4100">Drafting (Mechanical)</option>';
					str+='<option value="4103">Quality Inspector</option>';
					str+='<option value="4108">Automotive Manufacturing (Basic)</option>';	
					
				}if(a==82)
				{					
					str+='<option value="4112">Repair and Maintenance of Central Air Conditioning Plant</option>';
					str+='<option value="4113">Refrigeration/ Air Conditioning/ ventilation Mechanic (electrical Control)</option>';
					str+='<option value="4114">Repair and Maintenance of Refrigerator</option>';
					str+='<option value="4115">Repair &amp; maintenance of Automobile Air Conditioning</option>';
					str+='<option value="4116">Repair &amp; maintenance of Coolers</option>';
					str+='<option value="4117">Repair and maintenance of Window and Split A.C</option>';
					
				}if(a==83)
				{					
					str+='<option value="3889">Solar electric System Installer &amp; Service Provider</option>';	
					str+='<option value="3890">Solar Hot Water syatem installer (Domestic system upto 2000L)  including servicing</option>';	
					str+='<option value="3892">Assistant Solar PV Technician</option>';	
					str+='<option value="3893">Solar PV Technician</option>';					
					
				}if(a==84)
				{					
					str+='<option value="3520">Cashier</option>';
					str+='<option value="3521">Sales Associate</option>';
					str+='<option value="3522">Stores Ops Assistant</option>';
					str+='<option value="3523">Trainee Associate</option>';
					str+='<option value="3524">Small Scale Retail Entrepreneur</option>';
					str+='<option value="3526">Retail Entrepreneur</option>';
					str+='<option value="3527">Self Employed Retail Entrepreneur</option>';
					str+='<option value="3528">Distributor Salesman</option>';
					str+='<option value="3529">Team Leader</option>';
					str+='<option value="3530">Departmental Manager</option>';
					
				}if(a==85)
				{					
					str+='<option value="4118">Sales Person ( Retail)</option>';	
					str+='<option value="4119">Senior Sales Person ( Retail)</option>';	
					str+='<option value="4120">Retail Operations</option>';	
					str+='<option value="4121">Sales Person (Door to Door)</option>';						
					
				}if(a==86)
				{					
					str+='<option value="3566">QA Supervisor</option>';
					str+='<option value="4550">Machine Operator Assistant  Plastics Processing</option>';
					str+='<option value="4551">Machine Operator and  Programmer  CNC Lathe</option>';
					str+='<option value="4552">Machine Operator  Plastics Processing</option>';
					str+='<option value="4553">Machine Operator Tool Room</option>';
					str+='<option value="4554">Machine Operator Assistant   Injection Moulding</option>';
					
				}if(a==87)
				{					
					str+='<option value="3683">Unarmed Security Guard</option>';	
					
				}if(a==88)
				{					
					str+='<option value="4168">Industrial Security Guard</option>';	
					str+='<option value="4170">Security Guard(General)</option>';	
					str+='<option value="4173">Security Guard(General) &amp; Industrial Security Guard</option>';	
					str+='<option value="4176">Security Guard</option>';
					
					
				}
				if(a==89)
				{					
					str+='<option value="4518">Defence Service Training</option>';	
					
				}
				if(a==90)
				{					
					str+='<option value="4360">Silk Handicrafts Maker</option>';	
					
				}
				if(a==91)
				{					
					str+='<option value="4257">Soft Skills for Base Line Staff in Service sector</option>';	
					str+='<option value="4258">Spoken English and Communication Skill</option>';	
					str+='<option value="4259">Soft Skills for Front Line Assistant</option>';	
					str+='<option value="4260">Soft Skills for Supervisors</option>';	
						
					
				}
				if(a==92)
				{					
					str+='<option value="3876">Spa Therapy Level 1</option>';	
					str+='<option value="3877">Spa Therapy Level 2</option>';	
					str+='<option value="3878">Ayurveda Spa Therapist</option>';	
					str+='<option value="3879">Spa Management</option>';	
					
				}
				if(a==93)
				{					
					str+='<option value="3679">Fitness Trainer</option>';	
										
				}
				if(a==94)
				{					
					str+='<option value="3693">Customer Care Executive (Repair Centre)</option>';
					str+='<option value="3695">In Store Promoter</option>';
					str+='<option value="3696">Handset Repair Engineer</option>';
					str+='<option value="3697">Optical Fiber Splicer</option>';
					str+='<option value="3698">Optical Fiber Technician</option>';
					str+='<option value="3703">Network Management Engineer</option>';
					str+='<option value="3706">Field Maintenance Engineer</option>';
					str+='<option value="3707">Infrastructure Engineer</option>';
					str+='<option value="3708">Transmission Engineer</option>';
					str+='<option value="3711">Tower Technician</option>';
					str+='<option value="3712">Field Sales Executive</option>';
					str+='<option value="3714">Customer Care Executive (Call Centre)</option>';
					str+='<option value="3715">Customer Care Executive (Relationship Centre)</option>';
					str+='<option value="3718">Broadband Technician</option>';
					str+='<option value="3719">Telecom Terminal Equipment Application Developer (Android Application)</option>';
					str+='<option value="3721">ICT Engineer</option><option value="4524">Network Engnieer</option>';
				
					
				}
				if(a==95)
				{					
					str+='<option value="4399">Telecom DTH Installation Technician</option>';	
					
				}
				if(a==96)
				{					
					str+='<option value="4445">Telecom Services</option>';	
					
				}
				if(a==97)
				{					
					str+='<option value="4317">Draw Frame Tenter</option>';	
					
				}
				if(a==98)
				{					
					str+='<option value="3730">Ring Frame Tenter</option>';
					str+='<option value="3732">Autoconer Tenter</option>';
					str+='<option value="3739">Speed Frame Operator   Tenter &amp; Doffer</option>';
					str+='<option value="3745">Packing Checker</option>';
					str+='<option value="3754">Sizing Machine Operator</option>';
					str+='<option value="3755">Size Mixer</option>';
					str+='<option value="3757">Fabric Checker</option>';
					str+='<option value="3762">Shuttleless Loom Weaver - Rapier</option>';
					str+='<option value="3764">Knitting Machine Operator   Circular Knitting</option>';
					str+='<option value="3765">Knitting Machine Operator   Flat Bed Knitting</option>';
					str+='<option value="3774">Continuous Range Operator</option>';
					str+='<option value="3775">Soft Flow Dyeing Machine Operator</option>';
					str+='<option value="3787">Two Shaft Handloom Weaver</option>';
					str+='<option value="4542">Textile Designer Handloom Jacquard</option>';
				}
				if(a==99)
				{					
					str+='<option value="4357">Heavy Duty Tailor</option>';	
					
				}
				if(a==100)
				{					
					str+='<option value="4354">Hand knitter   Flat Knitting</option>';	
					
				}
				if(a==101)
				{					
					str+='<option value="4332">Weaver   4 looms  Plain Power loom</option>';	
					
				}
				if(a==102)
				{					
					str+='<option value="4330">Front Attendant  Multi Cylinder Sizing</option>';	
					
				}
				if(a==103)
				{					
					str+='<option value="4317">Draw Frame Tenter</option>';	
					
				}
				if(a==104)
				{					
					str+='<option value="3801">Cleaner   Pest Controller</option>';
					str+='<option value="3805">Counter Sale Executive</option>';
					str+='<option value="3807">Meet &amp; Greet officer</option>';
					str+='<option value="3810">F&amp;B Service Trainee</option>';
					str+='<option value="3812">Facility Store Keeper</option>';
					str+='<option value="3813">Facility Supervisor</option>';
					str+='<option value="3814">Food &amp; Beverage Service Steward</option>';
					str+='<option value="3815">Front Office Associate</option>';
					str+='<option value="3816">Front Office Executive</option>';
					str+='<option value="3820">Home Delivery Boy</option>';
					str+='<option value="3821">Housekeeping Attendant (Manual Cleaning)</option>';
					str+='<option value="3822">Housekeeping Executive</option>';
					str+='<option value="3824">Housekeeping Supervisor</option>';
					str+='<option value="3825">Kitchen Helper</option>';
					str+='<option value="3826">Kitchen Steward</option>';
					str+='<option value="3831">Multi cuisine Cook</option>';
					str+='<option value="3838">Street Food Vendor</option>';
					str+='<option value="3842">Ticketing Consultant</option>';
					str+='<option value="3844">Tour Guide</option>';
					
				}
				if(a==105)
				{					
					str+='<option value="4122">Pattern &amp; Mould Maker ( Soft Toy)</option>';
					str+='<option value="4123">Cutter &amp; Fixer of Toys Parts (Soft Toy)</option>';
					str+='<option value="4124">General Sewing m/c Operator ( Soft Toy)</option>';
					str+='<option value="4126">Finisher &amp; Painter ( Soft Toy)</option>';
					str+='<option value="4128">Special Sewing m/c Operator ( Soft Toy)</option>';
					
				}
				if(a==106)
				{					
					str+='<option value="4252">Ticket Reservation Assistant</option>';	
					str+='<option value="4253">Tour  Assistant</option>';	
					str+='<option value="4254">Tour Agent and  Travel  Operator</option>';	
					str+='<option value="4255">Tour Guide for International Tourist</option>';	
					str+='<option value="4256">Tourism &amp; Travel Executive</option>';	
						
					
				}
				if(a==107)
				{					
					str+='<option value="4181">Basic Wood Work</option>';	
					str+='<option value="4182">Wooden Furniture</option>';	
					
				}
				
				$("#courses").html(str);
			});
		});
	</script>

  <!-- Modern UI Interactions -->
  <script src="../js/modern-ui-interactions.js"></script>
  </body>
</html>