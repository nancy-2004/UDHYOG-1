<?php

//To Handle Session Variables on This Page
session_start();

if (empty($_SESSION['id_user'])) {
    header("Location: ../index.php");
    exit();
}
//Including Database Connection From db.php file to avoid rewriting in all files
require_once("../db.php");
$sql = "SELECT * FROM tbl_demo5 WHERE id_user='$_SESSION[id_user]'";
$result = $conn->query($sql);
$image = mysqli_fetch_array($result);
$xx = 10;

$sql_user = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
$resultUser = $conn->query($sql_user);
$UserInfo = mysqli_fetch_array($resultUser);
$xx = $xx + 5;

$sql_personal = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
$resultpersonal = $conn->query($sql_personal);
$Userpersonal = mysqli_fetch_array($resultpersonal);
$xx = $xx + 25;


$sql_exp = "Select *	From experience WHERE id_user='$_SESSION[id_user]' ORDER BY (start_mon) desc ";
$resultExp = $conn->query($sql_exp);
if ($resultExp->num_rows > 0) {
    $xx = $xx + 20;
    while ($Exp = $resultExp->fetch_assoc()) {
        $ExpResult[] = $Exp;
    }
}


$sql_edu = "Select * From education WHERE id_user='$_SESSION[id_user]'  ORDER BY (yop) desc";
$resultEdu = $conn->query($sql_edu);
if ($resultEdu->num_rows > 0) {
    $xx = $xx + 20;
    while ($Edu = $resultEdu->fetch_assoc()) {
        $EduResult[] = $Edu;
    }
}




$sql_lan = "Select *	From lang WHERE id_user='$_SESSION[id_user]'";
$resultLan = $conn->query($sql_lan);
if ($resultLan->num_rows > 0) {
    $xx = $xx + 10;
    while ($Lan = $resultLan->fetch_assoc()) {
        $LanResult[] = $Lan;
    }
}


$sql_pro = "Select *	From projects WHERE id_user='$_SESSION[id_user]'";
$resultPro = $conn->query($sql_pro);
if ($resultPro->num_rows > 0) {
    $xx = $xx + 10;
    while ($Pro = $resultPro->fetch_assoc()) {
        $ProResult[] = $Pro;
    }
}


$sql_skill = "SELECT * FROM itskill WHERE id_user='$_SESSION[id_user]'";
$resultSkill = $conn->query($sql_skill);

if ($resultSkill->num_rows > 0) {
    $xx += 10;
}



?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="css/AdminLTE.min.css">
    <link rel="stylesheet" href="css/_all-skins.min.css">
    <!-- Custom -->
    <link rel="stylesheet" href="css/custom.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

    <!-- Google Font -->

    <title>udhyog</title>
    <!-- Favicon-->
    <link rel="icon" href="favicon.png" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <!-- Bootstrap Core Css -->
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">

    <!-- Waves Effect Css -->
    <link href="plugins/node-waves/waves.css" rel="stylesheet" />

    <!-- Animation Css -->
    <link href="plugins/animate-css/animate.css" rel="stylesheet" />

    <!-- Morris Chart Css-->
    <link href="plugins/morrisjs/morris.css" rel="stylesheet" />

    <!-- Custom Css -->
    <link href="css/style.css" rel="stylesheet">

    <!-- AdminBSB Themes. You can choose a theme from css/themes instead of get all themes -->
    <link href="css/themes/all-themes.css" rel="stylesheet" />
</head>
<style>
    .theme-purple .bars {
        color: #00c0ef;
    }

    .navbar .navbar-toggle {
        color: #00c0ef;
    }

    .theme-purple .sidebar .menu .list li.active> :first-child i,
    .theme-purple .sidebar .menu .list li.active> :first-child span {
        color: #00c0ef;
    }

    .theme-purple .navbar {
        background-color: #fff;
    }

    .navbar-brand {
        padding: 0px !important;
    }

    /* .single-job-post:last-child {
    border-bottom: 1px solid #e3e3e3;
}

.img-icon {
    align-items: center;
    display: flex;
}
.address {
 padding-left: 30px;
 padding-right: 30px; 
    width: 100%;
}
.address a
{
	text-decoration:none!important;
}
.button-box {
    display: flex;
    align-items: flex-end;
    width: 213px;
}
a.button {
    border-radius: 5px;
    color: black;
    display: inline-block;
    font-family: "roboto sans-serif";
    font-size: 12px;
    line-height: 32px;
    overflow: hidden;
    padding: 0 23px;
    position: absolute;
    text-transform: uppercase;
    z-index: 1;
    cursor: pointer;
	
} */

    /* .single-job-post {
    box-shadow: 0 0 6px 1px #ddd;
 
    padding: 10px;
    position: relative;
} */
    .button-black {
        background: #00c0ef;
    }

    #search-box {
        position: relative;
        width: 100%;
        margin: 0;
    }

    #search-form {
        height: 50px;
        border: 1px solid #999;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
        border-radius: 5px;
        background-color: #fff;
        overflow: hidden;
        margin-left: 40px;
        margin-right: 40px;
    }

    #search-text {
        font-size: 14px;
        color: #ddd;
        border-width: 0;
        background: transparent;
    }

    #search-box input[type="text"] {
        width: 90%;
        padding: 15px 0 12px 1em;
        color: #333;
        outline: none;

    }

    #search-button {
        position: absolute;
        top: 0;
        right: 0;
        height: 50px;
        width: 80px;
        font-size: 14px;
        color: #fff;
        text-align: center;
        line-height: 42px;
        border-width: 0;
        background-color: #3182fb;
        -webkit-border-radius: 0px 5px 5px 0px;
        -moz-border-radius: 0px 5px 5px 0px;
        border-radius: 0px 5px 5px 0px;
        cursor: pointer;
        margin-right: 40px;
    }

    .col-cyan {
        position: absolute;
        margin-left: -11px;
        color: #e4103f !important;
    }

    a {
        text-decoration: none !important;
    }

    .dropdown-menu ul.menu li {
        list-style-type: none;
    }

    .dropdown-menu .header {
        min-width: 195px !important;
    }

    .dropdown-menu ul.menu li a {
        padding: 10px;
        color: #b1a9a9;
        transition: 0.3s;
        display: block;
        font-size: 13px;
        text-transform: none;

    }

    .dropdown-menu ul.menu li a:hover {
        color: black;
        background: #b1a9a9;
    }
</style>

<body class="theme-purple">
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
    <nav class="navbar">
        <div class="container-fluid">
            <div class="navbar-header">
                <a href="javascript:void(0);" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar-collapse" aria-expanded="false"></a>
                <a class="navbar-brand" href="index.php"><img src="images/udhyog.png"></a>
                <a href="javascript:void(0);" class="bars"></a>
            </div>
            <div class="collapse navbar-collapse" id="navbar-collapse">
                <ul class="nav navbar-nav navbar-right">
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">TRANING<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <ul class="menu">
                                <li><a href="http://trainer.udhyog.com/">Interview Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/">Industrial Awareness </a></li>
                                <li><a href="http://trainer.udhyog.com/">Presentation Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/">Technical Skill Up</a></li>
                                <li><a href="http://trainer.udhyog.com/">Soft Skill Up</a></li>
                            </ul>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">JOBSEEKER<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <ul class="menu">
                                <li><a href="https://www.udhyog.com/Resume/index.php">Resume Writing</a></li>
                                <li><a href="https://www.udhyog.com/Resume/job-reference/index.php">Job Reference</a></li>
                                <li><a href="../job_certificationcourse.php">Certification Courses</a></li>
                            </ul>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">BLOG<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">

                            <ul class="menu">
                                <li><a href="../blog_interview.php">Interview Tips</a></li>
                                <li><a href="../blog_hrarticles.php">HR Articles</a></li>
                                <li><a href="../contactus.php">Govt. Notification</a></li>
                                <li><a href="../contactus.php">Registration Form</a></li>
                                <li><a href="../contactus.php">Testimonials</a></li>
                            </ul>


                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">VAS<i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                            <ul class="menu">
                                <li><a href="../brand.php">Branding / Advertisement</a></li>
                                <li><a href="../contactus.php">Campus Interview</a></li>
                                <li><a href="../contactus.php">Internship</a></li>
                                <li><a href="../contactus.php">Educational Trust</a></li>
                                <li><a href="../contactus.php">CSR Activities</a></li>
                            </ul>
                        </ul>
                    </li>
                    <?php

                    $sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>
                            <li class="dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                                    <b style="font-family: Roboto,sans-serif;font-size:14px;padding-top: 19px;">Hi, <?php $a = $Userpersonal['firstname'];
                                                                                                                    echo $foo = ucfirst($a); ?><i style="font-size:14px;" class="material-icons">arrow_drop_down</i></b>
                            <?php }
                    } ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li class="body">
                                        <ul class="menu">
                                            <li><a href="resume_service.php">Order</a></li>
                                            <li><a href="index.php">My application</a></li>
                                            <li><a href="viewprofile.php">View profile</a></li>
                                            <li><a href="jobs.php">Jobs</a></li>
                                            <li><a href="settings.php">Settings</a></li>
                                            <li><a href="../logout.php">Logout</a></li>
                                        </ul>
                                    </li>

                                </ul>
                            </li>




                            <!---<li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button">
                            <i class="material-icons">notifications</i>
                            <span class="label-count">7</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li class="header">NOTIFICATIONS</li>
                            <li class="body">
                                <ul class="menu">
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-light-green">
                                                <i class="material-icons">person_add</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Job Recommendations</h4> 5
                                                
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-cyan">
                                                <i class="material-icons">add_shopping_cart</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Application Status</h4> 01
                                                
                                                    
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);">
                                            <div class="icon-circle bg-red">
                                                <i class="material-icons">delete_forever</i>
                                            </div>
                                            <div class="menu-info">
                                                <h4>Pending Actions</h4> 73
                                                
                                            </div>
                                        </a>
                                    </li>
                                   
                                   
                                    
                                </ul>
                            </li>
                            
                        </ul>
                    </li>--->


                </ul>
            </div>
        </div>
    </nav>
    <section>
        <!-- Left Sidebar -->
        <aside id="leftsidebar" class="sidebar">
            <!-- User Info -->
            <div class="user-info">
                <?php

                $sql = "SELECT * FROM tbl_demo5 
                    WHERE id_user='$_SESSION[id_user]' 
                    ORDER BY id DESC 
                    LIMIT 1";

                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                ?>

                    <div class="image">
                        <a href="picture.php"><img src="<?php echo $row['image_url']; ?>" width="85" height="85" alt="User" /><i class="material-icons col-cyan">create</i></a>
                    <?php
                }

                    ?>
                    </div>
                    <?php

                    $sql = "SELECT * FROM users WHERE id_user='$_SESSION[id_user]'";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                    ?>

                            <div class="info-container">
                                <div class="name" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?php echo $_SESSION['name']; ?></div>
                                <div class="email"><?php echo $row['email']; ?></div>
                                <div class="email"><?php echo $row['designation']; ?></div>

                            </div>

            </div>
            <!-- #User Info -->
            <!-- Menu -->
            <div class="menu">
                <ul class="list">
                    <div class="progress">
                        <div class="progress-bar progress-bar-info progress-bar-striped active" role="progressbar" aria-valuenow="20" aria-valuemin="0"
                            aria-valuemax="100" style="width:<?php echo $xx; ?>%">
                            <span class="sr-only"><?php echo $xx; ?>% Complete (success)</span> <?php echo $xx; ?>%
                        </div>
                    </div>
                    <li>
                        <a href="index.php">
                            <i class="material-icons">home</i>
                            <span>My Application</span>
                        </a>
                    </li>
                    <li>
                        <a href="resume_service.php">
                            <i class="material-icons">ballot</i>
                            <span> Udhyog Service</span>
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0);" class="menu-toggle">
                            <i class="material-icons">account_box</i>
                            <span>Resume</span>
                        </a>
                        <ul class="ml-menu">
                            <li><?php
                                $originalFile = $row['resume'];
                                $fileExtension = pathinfo($originalFile, PATHINFO_EXTENSION);

                                // DB values
                                $name = $row['firstname'];
                                $experience = $row['exp'];

                                // Clean special characters (optional but recommended)
                                $name = preg_replace('/[^A-Za-z0-9]/', '', $name);
                                $experience = preg_replace('/[^A-Za-z0-9]/', '', $experience);

                                // Final download name
                                $downloadFileName = "udhyog_" . $name . "(" . $experience . ")." . $fileExtension;
                                ?>

                                <a href="../uploads/resume/<?php echo $originalFile; ?>"
                                    download="<?php echo $downloadFileName; ?>">

                                    <i class="material-icons">book</i>
                                    <span>My Resume</span>
                                    <i class="material-icons col-blue">file_download</i>
                                </a>

                        <?php
                        }
                    }
                        ?>
                            </li>

                            <li>
                                <a href="download_resume.php">
                                    <i class="material-icons">book</i>
                                    <span>Udhyog Resume</span>
                                </a>
                                <ul class="ml-menu">
                                    <li>
                                        <a href="../uploads/resume/ "><?php echo $row['resume']; ?></a>
                                    </li>
                                </ul>

                            </li>

                        </ul>
                    </li>


                    <li>
                        <a href="viewprofile.php">
                            <i class="material-icons">account_box</i>
                            <span>View Profile</span>
                        </a>
                    </li>

                    <li class="active">
                        <a href="jobs.php">
                            <i class="material-icons">forum</i>
                            <span>Jobs</span>
                        </a>
                    </li>

                    <li>
                        <a href="settings.php">
                            <i class="material-icons">settings</i>
                            <span>Settings</span>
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

                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 ">

                    <div class="card">
                        <h3 style="padding: 14px;">Job recommendations for you</h3>


                        <br>

                        <div class="margin-bottom-20">
                            <?php

                            $limit = 5;

                            $sql = "SELECT COUNT(id_jobpost) AS id FROM job_post";
                            $result = $conn->query($sql);
                            if ($result->num_rows > 0) {

                                $row = $result->fetch_assoc();
                                $total_records = $row['id'];
                                $total_pages = ceil($total_records / $limit);
                            } else {
                                $total_pages = 1;
                            }

                            ?>
                        </div>
                        <div id="target-content">

                        </div>
                        <div class="text-center">
                            <ul class="pagination text-center" id="pagination"></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- /.content-wrapper -->

    <footer class="main-footer" style="margin-left: 0px;">
        <div class="text-center">
            <strong>Copyright &copy; 2016-2017 <a href="#">udhyog.com</a></strong> All rights
            reserved.
        </div>
    </footer>





    <!-- jQuery 3 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <!-- Bootstrap 3.3.7 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>

    <script src="js/jquery.twbsPagination.min.js"></script>

    <!-- Select Plugin Js -->
    <script src="plugins/bootstrap-select/js/bootstrap-select.js"></script>

    <!-- Slimscroll Plugin Js -->
    <script src="plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

    <!-- Waves Effect Plugin Js -->
    <script src="plugins/node-waves/waves.js"></script>

    <!-- Jquery CountTo Plugin Js -->
    <script src="plugins/jquery-countto/jquery.countTo.js"></script>

    <!-- Morris Plugin Js -->
    <script src="plugins/raphael/raphael.min.js"></script>
    <script src="plugins/morrisjs/morris.js"></script>

    <!-- ChartJs -->
    <script src="plugins/chartjs/Chart.bundle.js"></script>

    <!-- Flot Charts Plugin Js -->
    <script src="plugins/flot-charts/jquery.flot.js"></script>
    <script src="plugins/flot-charts/jquery.flot.resize.js"></script>
    <script src="plugins/flot-charts/jquery.flot.pie.js"></script>
    <script src="plugins/flot-charts/jquery.flot.categories.js"></script>
    <script src="plugins/flot-charts/jquery.flot.time.js"></script>

    <!-- Sparkline Chart Plugin Js -->
    <script src="plugins/jquery-sparkline/jquery.sparkline.js"></script>

    <!-- Custom Js -->
    <script src="js/admin.js"></script>
    <script src="js/pages/index.js"></script>

    <!-- Demo Js -->
    <script src="js/demo.js"></script>

    <script>
        function Pagination() {
            $("#pagination").twbsPagination({
                totalPages: <?php echo $total_pages; ?>,
                visible: 5,
                onPageClick: function(e, page) {
                    e.preventDefault();
                    $("#target-content").html("loading....");
                    $("#target-content").load("jobpagination1.php?page=" + page);
                }
            });
        }
    </script>

    <script>
        $(function() {
            Pagination();
        });
    </script>



</body>

</html>