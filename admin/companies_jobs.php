<?php

session_start();

if(empty($_SESSION['id_admin'])) {
  header("Location: index.php");
  exit();
}
function countDetails($sql,$conn)
{
	$result=$conn->query($sql);
	$row=$result->fetch_assoc();
	$count=$row["counts"];
	return $count;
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
        <div class="container-fluid">       
              <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                   <div class="card">
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover dataTable js-basic-example">
                                    <thead>
                                        <tr>
											<th style="text-align:center;">Job Title</th>
											<th style="text-align:center;">Posted Date</th>
											<th style="text-align:center;">Responses</th>	
										</tr>
                                    </thead>
                                    
                                    <tbody>
                                        <?php
							            	$sql = "SELECT * from job_post where  job_post.id_company='$_GET[id]'";
									        $result = $conn->query($sql);
									        if($result->num_rows > 0) {										
									    	while($row = $result->fetch_assoc()) {
									    ?>
              		                <tr>
              		                         <td style="text-align:center;"><a href="view-job-post.php?id=<?php echo $row['id_jobpost']; ?>" > <?php $a = $row['jobtitle']; echo $foo = ucwords($a); ?></a></td>
              		                         <td style="text-align:center;"><?php  $ymd = $row['createdat']; $timestamp = strtotime($ymd);$dmy = date("d-M-Y", $timestamp); echo $dmy;?></td>
              		                        <?php
												$sql1 = "SELECT COUNT(apply_job_post.id_apply) AS totalNo FROM job_post INNER JOIN apply_job_post ON job_post.id_jobpost=apply_job_post.id_jobpost WHERE job_post.id_jobpost='$row[id_jobpost]'";
												$result1 = $conn->query($sql1);
												if($result1->num_rows > 0) {
													while($row1 = $result1->fetch_assoc()) {
											?>
											<td style="text-align:center;"><a href="job-application.php?id=<?php echo $row['id_jobpost'];?>" > <?php echo $row1['totalNo']; ?></a></td>
												<?php
												}
											}
										?> 
              		                </tr>              
                                     <?php
                                    }
                                }
                            ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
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
	<script src="js/pages/tables/jquery-datatable.js"></script>
    <!-- Demo Js -->
    <script src="js/demo.js"></script>
	
	<script src="plugins/jquery-datatable/jquery.dataTables.js"></script>
    <script src="plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
    <script src="plugins/jquery-datatable/extensions/export/dataTables.buttons.min.js"></script>
    
    <script src="plugins/jquery-datatable/extensions/export/jszip.min.js"></script>
    <script src="plugins/jquery-datatable/extensions/export/pdfmake.min.js"></script>
    <script src="plugins/jquery-datatable/extensions/export/vfs_fonts.js"></script>
    <script src="plugins/jquery-datatable/extensions/export/buttons.html5.min.js"></script>
    <script src="plugins/jquery-datatable/extensions/export/buttons.print.min.js"></script>
</body>

</html>
