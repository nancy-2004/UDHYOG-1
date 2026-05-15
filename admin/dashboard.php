<?php

session_start();

if(empty($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit();
}

require_once("../db.php");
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

    <!-- Modern UI Enhancements -->
    <link href="../css/modern-ui-enhancements.css" rel="stylesheet">
    <link href="../css/loading-screen.css" rel="stylesheet">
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
 .bg-white {
    background-color: #e8e1d3 !important;
    color: #615b5b;
}
.info-box-icon {
    border-top-left-radius: 2px;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    border-bottom-left-radius: 2px;
    display: block;
    float: left;
    height: 90px;
    width: 90px;
    text-align: center;
    font-size: 45px;
    line-height: 90px;
    background: rgba(0,0,0,0.2);
}
.info-box-icon {
    
    text-align: center;
    font-size: 45px;
}
.test
{
	font-size:47px;
	color: bisque;
}
.info-box-text {
    text-transform: uppercase;
}
.info-box-content {
    padding: 12px 10px!important;
    margin-left: 20px!important;
    cursor:pointer!important;
}
.info-box-number {
    display: block;
    font-weight: bold;
    font-size: 18px;
}
a:hover
{
    text-decoration:none;
}
</style>
<body >
    
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>
    <!-- #END# Overlay For Sidebars -->
    <!-- Search Bar -->
    
 
    <!-- #END# Search Bar -->
    <!-- Top Bar -->
    <nav class="navbar" style="background-color: white;">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a class="navbar-brand" href="index.php"><img src="images/udhyog_logo-Photo.png"></a>
				<a href="javascript:void(0);" class="bars"></a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">           
                    
                   
                
            </div>
        </div>
    </nav>
   <!-- #Top Bar -->
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">           
            <div class="menu">
                <ul class="list">                    
                    <li class="active">
                        <a href="index.php">
                            <i class="material-icons">dashboard</i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <li>
                        <a href="resume_order.php">
                            <i class="material-icons">ballot</i>
                            <span>Udhyog Services</span>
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
                            <span>Job Seekers</span>
                        </a>
                    </li>
                    <li>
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
            <!-- #Menu -->
            <!-- Footer -->
            
            <!-- #Footer -->
        </aside>
       
       
    </section>

    <section class="content card hover-lift">
        <div class="container-fluid">           
                <div class="col-md-12">
            <h3>Job Portal Statistics</h3>
            <div class="row">
              <div class="col-md-6">
                  <a href="companies.php">
                <div class="info-box ">
                  <span class="info-box-icon bg-green"><i class="material-icons test">how_to_reg</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Active Company Registered</span>
                    <?php
                      $sql = "SELECT * FROM company WHERE active='1'";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div> 
                 </a>
              </div>
              <div class="col-md-6">
                  <a href="pending_company.php">
                <div class="info-box ">
                  <span class="info-box-icon bg-orange"><i class="material-icons test">help</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Pending Company Approval</span>
                    <?php
                      $sql = "SELECT * FROM company WHERE active='2'";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                    
                  </div>
                </div> 
                </a>
              </div>         
             
              <div class="col-md-6">
                  <a href="active-jobs.php">
                <div class="info-box">
                  <span class="info-box-icon bg-blue"><i class="material-icons test">group_add</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Total Job Posts</span><br>
                    <?php
                      $sql = "SELECT * FROM job_post";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div>
                </a>
              </div>
              <div class="col-md-6">
                  <a href="applyjobs.php">
                <div class="info-box">
                  <span class="info-box-icon bg-indigo"><i class="material-icons test">forum</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Total Applications(Apply)</span>
                    <?php
                      $sql = "SELECT * FROM apply_job_post";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div>
                </a>
              </div>
              <div class="col-md-6">
                  <a href="applications.php">
                <div class="info-box">
                  <span class="info-box-icon bg-green"><i class="material-icons test">account_circle</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Registered Candidates</span>
                    <?php
                      $sql = "SELECT * FROM users";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div>
                </a>
              </div>
              
              <div class="col-md-6">
                  <a href="active_candidates.php">
                <div class="info-box">
                  <span class="info-box-icon bg-green"><i class="material-icons test">how_to_reg</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Active Candidates</span>
                    <?php
                      $sql = "SELECT * FROM users WHERE active='1'";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div>
                </a>
              </div>
              <div class="col-md-6">
                  <a href="pending_candidates.php">
                <div class="info-box">
                  <span class="info-box-icon bg-orange"><i class="material-icons test">help</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Pending Candidates</span>
                    <?php
                      $sql = "SELECT * FROM users WHERE active='0'";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div>
                </a>
              </div>
              <div class="col-md-6">
                  <a href="reject-user.php">
                <div class="info-box ">
                  <span class="info-box-icon bg-red"><i class="material-icons test">mood_bad</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Reject candidates Feedback</span>
                    <?php
                      $sql = "SELECT * FROM users WHERE active='2'";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div> 
                 </a>
              </div>
               
            </div>

          </div>           
        </div>
    </section>
    
     <section class="content card hover-lift" >
        <div class="container-fluid">           
                <div class="col-md-12">
            <center><h3>Services</h3></center>
            <div class="row">
              <div class="col-md-6">
                  <a href="articles.php">
                <div class="info-box ">
                  <span class="info-box-icon bg-red"><i class="material-icons test">bookmarks</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">HR ARTICLES</span>
                    <?php
                      $sql = "SELECT * FROM hr_articles";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div> 
                 </a>
              </div>
              
              <div class="col-md-6">
                  <a href="resume_order.php">
                <div class="info-box">
                  <span class="info-box-icon bg-green"><i class="material-icons test">help</i></span>
                  <div class="info-box-content">
                    <span class="info-box-text">Resume Services</span>
                    <?php
                      $sql = "SELECT * FROM orders";
                      $result = $conn->query($sql);
                      if($result->num_rows > 0) {
                        $totalno = $result->num_rows;
                      } else {
                        $totalno = 0;
                      }
                    ?>
                    <span class="info-box-number"><?php echo $totalno; ?></span>
                  </div>
                </div>
                </a>
              </div>
              
            </div>
          </div>           
        </div>
    </section>

    <!-- Jquery Core Js -->
    <script src="plugins/jquery/jquery.min.js"></script>

    <!-- Bootstrap Core Js -->
    <script src="plugins/bootstrap/js/bootstrap.js"></script>

    <!-- Select Plugin Js -->
    <script src="plugins/bootstrap-select/js/bootstrap-select.js"></script>

    <!-- Slimscroll Plugin Js -->
    <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="plugins/node-waves/waves.js"></script>

    <!-- Custom Js -->
    <script src="js/admin.js"></script>

    <!-- Demo Js -->
    <script src="js/demo.js"></script>

    <!-- Modern UI Interactions -->
    <script src="../js/modern-ui-interactions.js"></script>
</body>

</html>
