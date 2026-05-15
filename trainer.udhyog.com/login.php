<!DOCTYPE html>
<html lang="en"> 

<head>

	    <!-- ==============================================
		Title and Meta Tags
		=============================================== -->
		<meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>udhyog | Trainer Login</title>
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
		<!-- ==============================================
		Feauture Detection
		=============================================== -->
		<script src="assets/js/modernizr-custom.html"></script>

		<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
		<!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->

  <!-- Modern UI Enhancements -->
  <link href="../css/modern-ui-enhancements.css" rel="stylesheet">
  <link href="../css/loading-screen.css" rel="stylesheet">
  <link href="../css/login-register-modern.css" rel="stylesheet">
  </head>

  <body>

     <!-- ==============================================
     Navigation Section
     =============================================== -->  
     <header class="tr-header">
      <nav class="navbar navbar-default">
       <div class="container-fluid">
	    <div class="navbar-header">
		 <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse">
		  <span class="sr-only">Toggle navigation</span>
		  <span class="icon-bar"></span>
		  <span class="icon-bar"></span>
		  <span class="icon-bar"></span>
		 </button>
		 <a class="navbar-brand" href="index.html"><img src="assets/img/udhyog.png" alt="Image" /></a>
		</div><!-- /.navbar-header -->
		<div class="navbar-left">
		 <div class="collapse navbar-collapse" id="navbar-collapse">
		  <ul class="nav navbar-nav">
		   <li><a href="hire.html">GoHire</a></li>
		   <li><a href="work.html">GoWork</a></li>
		   <li><a href="pricing.html">Pricing</a></li>
		   <li><a href="how.html">How it works</a></li>
		  </ul>
		 </div>
		</div><!-- /.navbar-left -->
		<div class="navbar-right">                          
		 <ul class="nav navbar-nav">
		  <li><i class="fa fa-user"></i></li>
		  <li class="active"><a href="login.html">Sign In/ Register </a></li>
		  
		 <li class="dropdown mega-avatar">
		  <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
		   <span class="avatar w-32"><img src="assets/img/users/2.jpg" class="img-resonsive img-circle" width="25" height="25" alt="..."></span>
		   <!-- hidden-xs hides the username on small devices so only the image appears. -->
		   <span>
			Alex Grantte
		   </span>
		  </a>
		  <div class="dropdown-menu w dropdown-menu-scale pull-right">
		   <a class="dropdown-item" href="dashboard.html"><span>Dashboard</span></a> 
		   <a class="dropdown-item" href="profile.html"><span>Profile</span></a> 
		   <a class="dropdown-item" href="editprofile.html"><span>Settings</span></a> 
		   <a class="dropdown-item" href="#">Sign out</a>
		  </div>
		 </li><!-- /navbar-item -->	
		 
		 </ul><!-- /.sign-in -->   
		 <a href="addjob.html" class="kafe-btn kafe-btn-mint-small">Post a Job</a>
		</div><!-- /.nav-right -->
       </div><!-- /.container -->
      </nav><!-- /.navbar -->
     </header><!-- Page Header -->  
 	 
     <!-- ==============================================
	 Header
	 =============================================== -->	 
	 <header class="header-login top-page">
      <div class="container">
	   <div class="content">
				<div class="row">
	   
	    <div class="main main-signup col-lg-12">
	     <div class="col-lg-6">			
	     	
		  <div class="form-sign">
		   <form method="post">
		    <div class="form-head">
			 <h1>Log in and get to work</h1>
			</div>			  
			  <div class="margin-space"></div>
            <div class="form-body">            	
            	
			 <div class="form-row">
			  <div class="form-controls">
			   <input name="email" placeholder="Email" class="field" type="text">
			  </div><!-- /.form-controls -->
			 </div><!-- /.form-row -->

			 <div class="form-row">
			  <div class="form-controls">
			   <input name="password" placeholder="Password" class="field" type="password">
			  </div><!-- /.form-controls -->
			 </div><!-- /.form-row -->
			 
			 <div class="form-row">
			  <div class="material-switch pull-left">
			   <input id="someSwitchOptionSuccess" name="remember" type="checkbox"/>
			   <label for="someSwitchOptionSuccess" class="label-success"></label>
			   <span>Remember Me</span>
			  </div>
			 </div><!-- /.form-row -->
			 
		    </div><!-- /.form-body -->

			<div class="form-foot">
			 <div class="form-actions">					
              <input type="hidden" name="token" value="<?php echo Token::generate(); ?>" />
			  <input value="Login" class="kafe-btn kafe-btn-default full-width" type="submit">
			  <div class="margin-space"></div>
			  <a href="register.html" class="kafe-btn kafe-btn-danger full-width">Register</a>
			 </div><!-- /.form-actions -->
             <div class="form-head">
			  <a href="#" class="more-link">Forgot Password?</a>
			 </div>
			</div><!-- /.form-foot -->
		   </form>
		   
		  </div><!-- /.form-sign -->
	     </div><!-- /.col-lg-6 -->
		 
		 <div class="col-lg-6">			
	     	
		  <div class="form-sign">
		   <form method="post">
		    <div class="form-head">
			 <h1>Log in and get to work</h1>
			</div>			  
			  <div class="margin-space"></div>
            <div class="form-body">            	
            	
			 <div class="form-row">
			  <div class="form-controls">
			   <input name="email" placeholder="Email" class="field" type="text">
			  </div><!-- /.form-controls -->
			 </div><!-- /.form-row -->

			 <div class="form-row">
			  <div class="form-controls">
			   <input name="password" placeholder="Password" class="field" type="password">
			  </div><!-- /.form-controls -->
			 </div><!-- /.form-row -->
			 
			 <div class="form-row">
			  <div class="material-switch pull-left">
			   <input id="someSwitchOptionSuccess" name="remember" type="checkbox"/>
			   <label for="someSwitchOptionSuccess" class="label-success"></label>
			   <span>Remember Me</span>
			  </div>
			 </div><!-- /.form-row -->
			 
		    </div><!-- /.form-body -->

			<div class="form-foot">
			 <div class="form-actions">					
              <input type="hidden" name="token" value="<?php echo Token::generate(); ?>" />
			  <input value="Login" class="kafe-btn kafe-btn-default full-width" type="submit">
			  <div class="margin-space"></div>
			  <a href="register.html" class="kafe-btn kafe-btn-danger full-width">Register</a>
			 </div><!-- /.form-actions -->
             <div class="form-head">
			  <a href="#" class="more-link">Forgot Password?</a>
			 </div>
			</div><!-- /.form-foot -->
		   </form>
		   
		  </div><!-- /.form-sign -->
	     </div>
        </div>
		
	   </div>

       </div><!-- /.content -->
	  </div><!-- /.container -->
     </header><!-- /header -->
	 
	 <!-- ==============================================
	 Footer Section
	 =============================================== -->
	 <footer class="footerWhite">

      <!-- COPY RIGHT -->
      <div class="clearfix copyRight">
       <div class="container">
        <div class="row">
         
		 <div class="col-xs-12">
          <div class="copyRightWrapper">
           <div class="row">
				 <div class="col-sm-12 col-xs-12">
							<center>  <p>© Copyright 2018. All Rights Reserved <a href="../index.php">UDHYOG.com</a></p></center>
				 </div>
           
           </div><!-- /row -->
          </div><!-- /copyRightWrapper -->
         </div><!-- /col-xs-2 -->

        </div><!-- /row -->
       </div><!-- /container -->
      </div><!-- /copyRight -->
	  
    </footer>	
	
     <a id="scrollup">Scroll</a>


	 <!-- ==============================================
	 Scripts
	 =============================================== -->
     <script src="assets/js/jquery-3.2.1.min.js"></script>
	<script src="assets/js/bootstrap.min.js"></script>
	<script src="assets/js/kafe.js"></script>

  <!-- Modern UI Interactions -->
  <script src="../js/modern-ui-interactions.js"></script>
  </body>

<!-- Mirrored from themashabrand.com/templates/Kafe/Kafe-v4/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 11 Oct 2019 08:56:59 GMT -->
</html>