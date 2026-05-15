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

	<link href="plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css" rel="stylesheet">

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
 a {
    color: #337ab7;
     text-decoration: none!important;
}
</style>
<body>
    <div class="page-loader-wrapper">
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
    </div>
    <!-- #END# Page Loader -->
    <!-- Overlay For Sidebars -->
    <div class="overlay"></div>    
    <nav class="navbar" style="background-color: white;">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a class="navbar-brand" href="index.php"><img src="images/udhyog_logo.png"></a>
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
            
            <!-- #User Info -->
            <!-- Menu -->
            <div class="menu">
                <ul class="list">                    
                    <li >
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
					
                    <li class="active">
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
    <section class="content">
        <div class="container-fluid">       
              <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>Candidates Database</h2>                            
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table id="dataTables-example" class="table table-bordered table-striped table-hover dataTable js-exportable">
                                    <thead>
                                        <tr>                                            
											<th hidden>S.no</th>
											<th>Candidate</th>
											<th>Email</th>
											<th>Highest Qualification</th>
											<th>Contact Number</th>
											<th>Gender</th>
											<th>Skills</th>
											<th>Designation</th>
											<th>City</th>
											<th>Active</th>
											<th>Date</th>
											<th>Download Resume</th>						
											<th>Delete</th>						
											
											
										</tr>
                                    </thead>                                   
                                    <tbody>
                                    <?php
                       $sql = "SELECT * FROM users";
                            $result = $conn->query($sql);

                            if($result->num_rows > 0) {
                              while($row = $result->fetch_assoc()) 
                              {     

                                $skills = $row['skills'];
                                $skills = explode(',', $skills);
                      ?>
					
              		   <tr>
              		    <td hidden><?php $a = $row['id_user']; 	echo $foo = strtoupper($a); ?></td>
                        <td><?php $a = $row['firstname']; 	echo $foo = strtoupper($a); ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['quali']; ?></td>
                        <td><?php echo $row['contactno']; ?></td>
                        <td><?php echo $row['gender']; ?></td>
                        <td>
                          <?php
                          foreach ($skills as $value) {
                            echo ' <span class="label label-success">'.$value.'</span>';
                          }
                          ?>
                        </td>
                        <td><?php echo $row['designation']; ?></td>
                        <td><?php echo $row['loc']; ?></td>
                        <td><?php 

							if($row['active'] == 0) {
								echo '<div><span class="label bg-orange">Pending </span></div>';
								} else if ($row['active'] == 1) {
								echo '<div><span class="label bg-green">Active</span></div>';
							} else if ($row['active'] == 2) {
								echo '<div><span class="label bg-red">Rejected</span></div> ';
							}
							?>
						</td>	
						<td><?php
                                            $ymd = $row['createdat'];
                                            $d = strtotime($row['createdat']);
                                            $dmy = date("d-m-Y", $d);
                                            echo $dmy;?></td>
                        <?php if($row['resume'] != '') { ?>
                        <td><center><a href="../uploads/resume/<?php echo $row['resume']; ?>"  download="<?php echo $row['firstname'];?>"><span class="material-icons">file_download</span>							
							</a>			</center></td>
                        <?php } else { ?>
                        <td>No Resume Uploaded</td>
                        <?php } ?>
                        <td><center><a href="delete-candidate.php?id=<?php echo $row['id_user']; ?>" onclick="return checkDelete();"><i class="material-icons col-red">delete</i></a></center></td>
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
    <script>
        function checkDelete(){
            return confirm('Are you sure want to Delete?');
        }

		$(document).ready(function() {
			$('#dataTables-example').DataTable().order([0, 'desc']).draw();
		});
	</script>

	<!-- Modern UI Interactions -->
	<script src="../js/modern-ui-interactions.js"></script>
</body>

</html>
