<?php

//To Handle Session Variables on This Page
session_start();

if(empty($_SESSION['id_admin'])) {
  header("Location: ../index.php");
  exit();
}


//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");


  
$sql1 = "SELECT * FROM job_post INNER JOIN company ON job_post.id_company=company.id_company WHERE id_jobpost='$_GET[id]'";
$result1 = $conn->query($sql1);
if($result1->num_rows > 0) 
{
  $row = $result1->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>udhyog</title>
    <!-- Favicon-->
    <link rel="icon" href="../img/favicon.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- Custom Css -->
    <link href="css/style.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="css/themes/all-themes.css" rel="stylesheet" />
	
	<link href="plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">
</head>
<style>
.theme-purple .navbar {
    background-color: #9d87fb;
}
.navbar-brand {
	padding:0px!important;
}
img
 {     border: none!important; } 
 a {
    color: #337ab7;
     text-decoration: none!important;
}
blockquote {
	 border-left: 3px solid #df3aec!important;
	 padding: 2px 18px!important;
 }
 .m-b-25 {
    margin-bottom: 25px;
    height:30px;
}
.bg-white {
    background-color: #ffffff !important;
    color: #414794;
}
p.m-t-10.m-b-30 {
    line-height: 32px!important;
}

.pull-right
{
    padding:20px;
}
a.btn.btn-primary {
    padding: 5px 20px!important;
}
</style>
<body class="theme-purple">
   <!--- <div class="page-loader-wrapper">
        <div class="loader">
            <div class="preloader">
                <div class="spinner-layer pl-red">
                    <div class="circle-clipper left">
                        <div class="circle"></div>
                    </div>
                    <div class="circle-clipper right">
                        <div class="circle"></div>
                    </div>
                </div>
            </div>
            <p>Please wait...</p>
        </div>
    </div>-->
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>    
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a class="navbar-brand" href="index.php"><img src="images/udhyog.png"></a>
				<a href="javascript:void(0);" class="bars"></a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">				                
                </ul>
            </div>
        </div>
    </nav>
   <!-- #Top Bar -->
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <div class="menu">
                <ul class="list">                    
                    <li >
                        <a href="index.php">
                            <i class="material-icons">dashboard</i>
                            <span>Dashboard</span>
                        </a>
                    </li>		
					<li>
                        <a href="active-jobs.php">
                            <i class="material-icons">offline_pin</i>
                            <span>Active Jobs</span>
                        </a>
                    </li>
                    <li>
                        <a href="applications.php">
                            <i class="material-icons">account_box</i>
                            <span>Applications</span>
                        </a>
                    </li>
                    <li class="active">
                        <a href="companies.php">
                            <i class="material-icons">note_add</i>
                            <span>Companies</span>
                        </a>
                    </li>               
                    <li>
                        <a href="../logout.php">
                            <i class="material-icons col-red">logout</i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </aside>
    </section>
    <section class="content">
        <div class="container">
			<div class="row">			
			 <div class="col-md-7 bg-white padding-2">
            <div class="pull-left test">
              <h2><b><?php $a = $row['jobtitle']; 	echo $foo = strtoupper($a); ?></b></h2>
            </div>
           <div class="pull-right">
              <a href="companies.php" class="btn btn-primary"><i class="fa fa-arrow-circle-left"></i> Back</a>
            </div>
            <div class="clearfix"></div>
            <hr>
            <div>
              <p><span class="margin-right-10"><i class="fa fa-location-arrow text-green"></i> <?php echo $row['city']; ?></span> <i class="fa fa-calendar text-green"></i> <?php echo date("d-M-Y", strtotime($row['createdat'])); ?></p>              
            </div>
			<div class="body">
							
                        <p><b>Description  : </b><?php echo stripcslashes($row['description']); ?></p>
                            <blockquote class="m-b-25">
                                <p><b>Experience : </b><?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?> </p>
                            </blockquote>
							
                            <blockquote class="m-b-25">
                                <p><b>Maximum Salary : </b><?php echo $row['currency']; ?> <?php echo $row['min_salary']; ?> - <?php echo $row['max_salary']; ?> <?php echo $row['exp_annum']; ?></p>
                            </blockquote>

							 <blockquote class="m-b-25">
                                <p><b>Qualification : </b> <?php echo $row['qualification']; ?></p>
                            </blockquote>   
							<blockquote class="m-b-25">
                                <p><b>Skills : </b><?php echo $row['skills']; ?></b></p>
                            </blockquote>
							<blockquote class="m-b-25">
                                <p><b>Job Type : </b><?php echo $row['jobtype']; ?></b></p>
                            </blockquote>
							<blockquote class="m-b-25">
                                <p><b>Industry Type : </b><?php echo $row['industrytype']; ?></b></p>
                            </blockquote>
							<blockquote class="m-b-25">
                                <p><b>Position : </b><?php echo $row['hire']; ?></b></p>
                            </blockquote>
							<blockquote class="m-b-25">
                                <p><b>Languages Known : </b><?php echo $row['languagesknown']; ?></p>
                            </blockquote>							
                        </div>
		</div>
			<div class="col-md-3">
            <div class="thumbnail">
              <img src="../uploads/logo/<?php echo $row['logo']; ?>" alt="companylogo">
              <div class="caption text-center">
                <h3><?php echo $row['companyname']; ?></h3>
                <hr>
              </div>
            </div>
          </div>
			</div>
		
		</div>
    </section>

    <script src="../lib/jquery/jquery.min.js"></script>
  <script src="../lib/jquery/jquery-migrate.min.js"></script>
  <script src="../lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../lib/easing/easing.min.js"></script>
  <script src="../lib/superfish/hoverIntent.js"></script>
  <script src="../lib/superfish/superfish.min.js"></script>
  <script src="../lib/wow/wow.min.js"></script>
  <script src="../lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="../lib/magnific-popup/magnific-popup.min.js"></script>
  <script src="../lib/sticky/sticky.js"></script>

  <!-- Contact Form JavaScript File -->
  <script src="contactform/contactform.js"></script>

  <!-- Template Main Javascript File -->
  <script src="js/main.js"></script>

	
	
</body>

</html>
