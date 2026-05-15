<?php

session_start();
if (empty($_SESSION['id_company'])) {
    header("Location: ../index.php");
    exit();
}
require_once("../db.php");
require_once("encrypt_helper.php"); // already included? skip this line

// Decrypt the id from URL
$id = isset($_GET['id']) ? decryptId(urldecode($_GET['id'])) : '';

if (empty($id)) {
    header("Location: index.php");
    exit();
}

if (isset($_POST["submit"])) {
    $jobtitle = $_POST["jobtitle"];
    $description = $_POST["description"];
    // $qualification=$_POST["qualification"];
    $skills = $_POST["skills"];
    $joblocation = $_POST["joblocation"];
    $hire = $_POST["hire"];
    $languagesknown = "";
    if (!empty($_POST['languagesknown']) && is_array($_POST['languagesknown'])) {
        $languagesknown = implode(',', $_POST['languagesknown']);
    }
    $email = $_POST["email"];
    $address = $_POST["address"];
    $jobtype = $_POST["jobtype"];
    $industrytype = $_POST["industrytype"];
    $currency = $_POST["currency"];
    $min_salary = $_POST["min_salary"];
    $max_salary = $_POST["max_salary"];
    $exp_annum = $_POST["exp_annum"];
    $exp_from = $_POST["exp_from"];
    $exp_to = $_POST["exp_to"];
    $fun_area = $_POST["fun_area"];
    $role = $_POST["role"];

    // ADD THIS NEW CODE - Handle qualifications
    if (!empty($_POST['custom_qualification'])) {
        // Use custom qualification
        $qualification = $_POST['custom_qualification'];
    } elseif (!empty($_POST['qualification']) && is_array($_POST['qualification'])) {
        // Use dropdown selections
        $qualification = implode(', ', $_POST['qualification']);
    } else {
        $qualification = ''; // Empty if not set
    }

    // Handle multiple skills properly
    $skills = isset($_POST['skills'])
        ? mysqli_real_escape_string($conn, trim($_POST['skills']))
        : '';



    $sql = "update job_post set 
    jobtitle='{$jobtitle}',
    description='{$description}',
	qualification='{$qualification}',
    skills='{$skills}',
    joblocation='{$joblocation}',
    hire='{$hire}',
    languagesknown='{$languagesknown}',
    email='{$email}',
    address='{$address}',
    jobtype='{$jobtype}',
    industrytype='{$industrytype}',
    currency='{$currency}',
    min_salary='{$min_salary}',
    max_salary='{$max_salary}',
    exp_annum='{$exp_annum}',
    exp_from='{$exp_from}',
    exp_to='{$exp_to}',
    fun_area='{$fun_area}',
     role='{$role}'
   where id_company='$_SESSION[id_company]' AND id_jobpost='{$id}' ";
    if ($conn->query($sql)) {
       header('Location: view-job-post.php?id=' . urlencode(encryptId($id)));
    } else {
        echo "<div class='alert alert-danger'>Save Failed</div>";
    }
}


// $id = $_GET['id'];

// CHANGE THIS LINE: Fetch from job_post table instead of users
$sql = "SELECT * FROM job_post WHERE id_jobpost='$id' AND id_company='{$_SESSION['id_company']}'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

// Convert saved skills string to array (EDIT page)
$selectedSkills = [];

if (!empty($row['skills'])) {
    $selectedSkills = array_map('trim', explode(',', $row['skills']));
}


// Prepare saved qualifications for dropdown
$savedQualifications = [];
$customQual = $row['qualification'] ?? '';
if (!empty($row['qualification'])) {
    $qualificationStr = $row['qualification'];

    // Check if it's likely from dropdown (contains common dropdown values)
    $commonDropdownValues = ["8th/10th/12th pass", "Graduation Not Required", "Any Graduate", "B.A", "B.Com", "B.Sc", "B.Tech", "MBA", "M.Tech", "Diploma"];

    $isFromDropdown = false;
    foreach ($commonDropdownValues as $value) {
        if (strpos($qualificationStr, $value) !== false) {
            $isFromDropdown = true;
            // Try to split by comma to get individual qualifications
            $parts = explode(',', $qualificationStr);
            foreach ($parts as $part) {
                $part = trim($part);
                if (!empty($part)) {
                    $savedQualifications[] = $part;
                }
            }
            break;
        }
    }

    if (!$isFromDropdown) {
        // It's a custom qualification
        $customQual = $qualificationStr;
    } else {
        // It's from dropdown
        $customQual = '';
    }
}

// Convert saved languages string to array (EDIT page)
$selectedLanguages = [];

if (!empty($row['languagesknown'])) {
    $selectedLanguages = explode(',', $row['languagesknown']);
}

?>

<?php
$company_id = $_SESSION['id_company'];
$stmt = $conn->prepare("SELECT resume_credits,is_unlimited,is_paid,plan_credits FROM company WHERE id_company = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();
?>
<?php
function isSelected($value, $savedQualifications = [])
{
    if (is_array($savedQualifications) && in_array($value, $savedQualifications)) {
        return 'selected';
    }
    return '';
}
?>



<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon-->
    <link rel="shortcut icon" href="../img/favicon.png">
    <!-- Author Meta -->
    <meta name="author" content="codepixer">
    <!-- Meta Description -->
    <meta name="description" content="">
    <!-- Meta Keyword -->
    <meta name="keywords" content="">
    <!-- meta character set -->
    <meta charset="UTF-8">
    <!-- Site Title -->
    <title>udhyog</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.min.css">

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
    <!--
			CSS
			============================================= -->
    <link rel="stylesheet" href="css/linearicons.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/animate.min.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/main.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/theme.css" rel="stylesheet">

    <!-- Modern UI Enhancements -->
    <link href="../css/modern-ui-enhancements.css" rel="stylesheet">
    <link href="../css/loading-screen.css" rel="stylesheet">
    <link href="css/credits-widget.css" rel="stylesheet">
</head>
<style>
    textarea::placeholder {
        color: red;
        font-size: 12px;
    }

    .active-one {
        background-image: -moz-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
        background-image: -webkit-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
        background-image: -ms-linear-gradient(0deg, #87ddda 0%, #00c0ef 100%);
    }

    .nav-link::after {
        display: none;
    }

    span.form-group-addon {
        margin-left: 15px;
        margin-top: 5px;
        font-weight: 700;
        color: black;
    }

    .sidebar .single-blog h3 {
        text-align: center !important;
    }

    .sidebar .single-slidebar h3 {
        margin-bottom: 20px;
        background: #00c0ef;
        color: #fff;
        text-align: center;
        font-size: 18px;
        padding: 10px;
    }

    .sidebar .owl-dot {
        display: none;
    }

    .single-blog ul li {
        padding: 8px;
    }

    .sidebar .single-rated .btns {
        background-color: #e9ecef;
        color: #555;
    }

    .sidebar .single-rated .btns:hover {
        background-color: #e9ecef;
        color: #000;
        border: 1px solid #e9ecef;
    }

    .active-relatedjob-carusel.owl-carousel.owl-theme.owl-loaded {
        height: 200px;
    }

    .sidebar .single-slidebar {
        padding: 20px 20px !important;
    }

    .sidebar .single-blog h2 {
        text-align: center !important;
    }

    .sidebar .single-slidebar h2 {
        margin-bottom: 20px;
        background: #000;
        color: #fff;
        text-align: center;
        font-size: 16px;
        padding: 10px;
    }

    /* Container */
    .skills-container {
        border: 1px solid #dcdcdc;
        border-radius: 8px;
        padding: 8px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        min-height: 48px;
        transition: 0.3s;
        background: #fff;
    }

    .skills-container:focus-within {
        border-color: #0d6efd;
        box-shadow: 0 0 0 2px rgba(13, 110, 253, .15);
    }

    /* Input */
    .skills-input {
        border: none;
        outline: none;
        flex: 1;
        min-width: 150px;
        font-size: 14px;
        padding: 6px;
    }

    /* Tags wrapper */
    .tags-wrapper {
        display: flex;
        flex-wrap: wrap;
    }

    /* Individual Tag */
    .skill-tag {
        background: #eef4ff;
        color: #0d6efd;
        padding: 6px 12px;
        border-radius: 20px;
        margin: 4px;
        font-size: 13px;
        display: flex;
        align-items: center;
        font-weight: 500;
        transition: 0.2s;
    }

    .skill-tag:hover {
        background: #dbe8ff;
    }

    /* Remove button */
    .skill-tag span {
        margin-left: 8px;
        cursor: pointer;
        font-weight: bold;
        font-size: 20px;
    }

    /* Dropdown */
    .skills-dropdown {
        position: absolute;
        background: #fff;
        width: 100%;
        border-radius: 6px;
        margin-top: 5px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        z-index: 1000;
    }

    .skill-tag {
        display: inline-block;
        padding: 6px 10px;
        margin: 5px;
        background: #f1f1f1;
        border-radius: 20px;
    }

    /* .important-star {
			margin-left: 8px;
			cursor: pointer;
			color: gold;
			font-size: 16px;
		} */

    .remove-skill {
        margin-left: 6px;
        cursor: pointer;
        color: red;
    }

    .important-star {
        font-size: 30px;
        margin-left: 8px;
        cursor: pointer;
        color: #bbb;
        transition: 0.2s ease;
    }

    .important-star:hover {
        transform: scale(1.2);
        /* hover zoom effect */
    }

    .important-star.active {
        color: #00c0ef;
        /* selected color */
    }

    @media (min-width: 992px) {
        .nav-menu>li:nth-last-child(-n+3)>ul {
            left: auto !important;
            right: 0 !important;
        }
    }

    .menu-has-children .menu-has-children>ul {
        left: auto;
        right: 100%;
    }
</style>

<body>
    <header id="header" id="home">
        <?php

        $sql = "SELECT * FROM company WHERE id_company='$_SESSION[id_company]'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="container">
                    <div class="row align-items-center justify-content-between d-flex">
                        <div id="logo">
                            <h1><img src="../img/udhyog.png" alt="udhyog" title="udhyog" /></h1>
                        </div>
                        <nav id="nav-menu-container">
                            <ul class="nav-menu">
                                <li class="menu-active"><a href="create-job-post.php">POST A JOB</a></li>
                                <li class="menu-has-children"><a href="#">CV Desk</a>
                                    <ul>
                                        <li><a href="resumesearch.php">Resume Search</a></li>

                                    </ul>
                                </li>
                                <li class="menu-has-children"><a href="#">SERVICES</a>
                                    <ul>
                                        <li><a href="../resumedatabase.php">Resume Database</a></li>
                                        <li><a href="https://www.udhyog.com/Resume%20database/job-flash/index.php">Jobs Flash</a></li>
                                        <li><a href="../contactus.php">Head Hunting</a></li>
                                        <li><a href="../rec_hiresupport.php">Hiring Support</a></li>
                                        <li><a href="../rec_staff.php">Staffing Solution</a></li>
                                        <li><a href="../contactus.php">Back Ground Verification</a></li>
                                        <li class="divider"></li>
                                        <li class="dropdown-header">OTHERS</li>
                                        <li><a href="../contactus.php">Contact Us</a></li>
                                        <li><a href="../contactus.php">FAQ</a></li>
                                    </ul>
                                </li>
                                <li class="menu-has-children"><a href="">BLOG</a>
                                    <ul>
                                        <li><a href="../blog_interview.php">Interview Tips</a></li>
                                        <li><a href="../blog_hrarticles.php">HR Articles</a></li>
                                        <li><a href="../contactus.php">Govt. Notifications</a></li>
                                        <li><a href="../contactus.php">Registration Form</a></li>
                                        <li><a href="../contactus.php">Testimonials</a></li>
                                    </ul>
                                </li>
                                <li class="menu-has-children"><a href="">VAS</a>
                                    <ul>
                                        <li class="dropdown-header">VALUE ADDED SERVICES&nbsp;(VAS)</li>
                                        <li><a href="../brand.php">Branding / Advertisement</a></li>
                                        <li><a href="../contactus.php">Campus Interview</a></li>
                                        <li><a href="../contactus.php">Internship</a></li>
                                        <li><a href="../contactus.php"> Education Trust</a></li>
                                        <li><a href="../contactus.php">CSR Activities</a></li>
                                    </ul>
                                </li>

                                <?php include("credits-widget.php"); ?>
                                <li class="menu-has-children">
                                    <a class="nav-link p-0" href="#">
                                        <?php
                                        $companyLogo = "../uploads/logo/" . $row['logo'];

                                        if (!empty($row['logo']) && file_exists($companyLogo)) {
                                        ?>
                                            <img src="<?php echo $companyLogo; ?>"
                                                class="rounded-circle"
                                                alt="Company Logo"
                                                height="35" style="width: 30px; height: 30px; object-fit: cover; margin-right: 8px;">
                                        <?php
                                        } else {
                                        ?>
                                            <img src="./img/image.png"
                                                alt="udhyog"
                                                height="20" width="20">
                                        <?php
                                        }
                                        ?>
                                    </a>
                                    <ul>
                                        <li><a href="index.php">Dashboard</a></li>
                                        <li><a href="edit-company.php">Edit Profile</a></li>
                                        <li><a href="create-job-post.php">Create job post</a></li>
                                        <li><a href="setting.php">Settings</a></li>
                                        <li><a href="../logout.php">Logout</a></li>


                                    </ul>
                                </li>
                        <?php
                    }
                }
                        ?>
                            </ul>
                        </nav><!-- #nav-menu-container -->
                    </div>
                </div>
    </header>

    <section class="contact-page-area section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 sidebar">
                    <div class="single-slidebar">
                        <ul class="cat-list">
                            <li><a class="justify-content-between d-flex" href="index.php">
                                    <p class="address"><span class="fa fa-bars"></span> &nbsp; Dashboard</p>
                                </a></li>
                            <li><a class="justify-content-between d-flex active-one" href="edit-company.php">
                                    <p class="address"><span class="fa fa-edit"></span>&nbsp; Edit Profile</p>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="create-job-post.php">
                                    <p class="address"> <span class="fa fa-file"></span>&nbsp; Create a Job Post </p>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="setting.php">
                                    <p class="address"><span class="fa fa-cog"></span>&nbsp; Settings</p>
                                </a></li>
                            <li><a class="justify-content-between d-flex" onclick='return checkDelete()' href="../logout.php">
                                    <p class="address"><span class="fa fa-sign-out"></span>&nbsp; Logout</p>
                                </a></li>

								<div class="alert alert-info">
<?php
$total_credits = $company['plan_credits'];
$used_credits  = $total_credits - $company['resume_credits'];
$avail_credits = $company['resume_credits'];
?>

<div style="font-size:14px; line-height:28px;">

    <?php if(strtolower($total_credits) == 'unlimited') { ?>
        
        <div><strong>Available Credits:</strong> Unlimited!</div>

    <?php } else { ?>

        <div><strong>Total Credits:</strong> <?php echo $total_credits; ?></div>
        
        <div><strong>Used Credits:</strong> <?php echo $used_credits; ?></div>
        
        <div><strong>Available Credits:</strong> <?php echo $avail_credits; ?></div>

    <?php } ?>

</div>


                        </ul>
                    </div>
                    <div class="single-slidebar">
                        <h2>Candidate Location</h2>
                        <ul class="cat-list">
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Chennai</p><span>17827</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Pune</p><span>14257</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Bangalore</p><span>3863</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Delhi</p><span>3624</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Noida</p><span>4127</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Hyderabad</p><span>9227</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Mumbai</p><span>5679</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Gujarat</p><span>6552</span>
                                </a></li>
                            <li><a class="justify-content-between d-flex" href="" onclick='return checkDelete1()'>
                                    <p>Kolkata</p><span>9532</span>
                                </a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 sidebar">
                    <div class="single-slidebar">
                        <form method="post" action='<?php echo $_SERVER["REQUEST_URI"]; ?>' autocomplete="off">
                            <?php
                            //Sql to get logged in user details.
                            $sql = "SELECT * FROM job_post WHERE id_jobpost='{$id}'";
                            $result = $conn->query($sql);
                            //If user exists then show his details.
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                            ?>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label>Job Title</label>
                                                    <input type="text" class="form-control" id="jobtitle" name="jobtitle" placeholder="Enter Job Title" value="<?php echo $row['jobtitle']; ?>">
                                                    <div id="jobtitle_list"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label>Website</label>
                                                    <input class="form-control" type="text" placeholder="Enter Your Website" value="<?php echo $row['website']; ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label>Description</label>
                                                    <textarea class="form-control" id="description" Placeholder="Roles and Responsibilities" name="description"><?php echo strip_tags($row['description']); ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="form-line">
											<label>Phone</label>
                                            <input class="form-control" type="number" name="phone"   placeholder="Enter Your Phone" value="<?php echo $row['phone']; ?>">
                                        </div>
                                    </div>
                                </div> -->

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label>Email</label>
                                                    <input class="form-control" type="text" name="email" placeholder="Enter Your email" value="<?php echo $row['email']; ?>">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-12">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Qualifications</label>
                                                    <div class="row">
                                                        <!-- Custom input field -->
                                                        <!-- <div class="col-md-12">
                <div class="form-group">
                    <div class="form-line">
                        <input class="form-control" type="text" id="customQualification" 
                               name="custom_qualification" 
                               value="<?php echo htmlspecialchars($customQual); ?>" 
                               placeholder="Enter custom qualification (or use dropdown below)">
                    </div>
                </div>
            </div> -->

                                                        <!-- OR separator -->
                                                        <!-- <div class="col-md-12 text-center" style="margin: 10px 0;">
                <strong style="color: #666;">OR select from dropdown:</strong>
            </div>
             -->
                                                        <!-- Dropdown selection -->

                                                        <div class="form-line">
                                                            <select class="form-control chosen-select" multiple id="langOpt2" name="qualification[]">
                                                                option value="8th/10th/12th pass" <?php echo isSelected('8th/10th/12th pass', $savedQualifications); ?>>8th/10th/12th pass</option>
                                                                <option value="Graduation Not Required" <?php echo isSelected('Graduation Not Required', $savedQualifications); ?>>Graduation Not Required</option>
                                                                <option value="Any Graduate- Any Specialization" <?php echo isSelected('Any Graduate- Any Specialization', $savedQualifications); ?>>Any Graduate- Any Specialization</option>
                                                                <optgroup label="B.A Specialization">
                                                                    <option value="B.A - Arts&amp;Humanities" <?php echo isSelected('B.A - Arts&amp;Humanities', $savedQualifications); ?>>B.A - Arts&amp;Humanities</option>
                                                                    <option value="B.A - Communication" <?php echo isSelected('B.A - Communication', $savedQualifications); ?>>B.A - Communication</option>
                                                                    <option value="B.A - Economics" <?php echo isSelected('B.A - Economics', $savedQualifications); ?>>B.A - Economics</option>
                                                                    <option value="B.A - English" <?php echo isSelected('B.A - English', $savedQualifications); ?>>B.A - English</option>
                                                                    <option value="B.A - Film" <?php echo isSelected('B.A - Film', $savedQualifications); ?>>B.A - Film</option>
                                                                    <option value="B.A - Fine Arts" <?php echo isSelected('B.A - Fine Arts', $savedQualifications); ?>>B.A - Fine Arts</option>
                                                                    <option value="B.A - Hindi" <?php echo isSelected('B.A - Hindi', $savedQualifications); ?>>B.A - Hindi</option>
                                                                    <option value="B.A - History" <?php echo isSelected('B.A - History', $savedQualifications); ?>>B.A - History</option>
                                                                    <option value="B.A - Hotel Management" <?php echo isSelected('B.A - Hotel Management', $savedQualifications); ?>>B.A - Hotel Management</option>
                                                                    <option value="B.A - Journalism" <?php echo isSelected('B.A - Journalism', $savedQualifications); ?>>B.A - Journalism</option>
                                                                    <option value="B.A - Pass Course" <?php echo isSelected('B.A - Pass Course', $savedQualifications); ?>>B.A - Pass Course</option>
                                                                    <option value="B.A - Political Science" <?php echo isSelected('B.A - Political Science', $savedQualifications); ?>>B.A - Political Science</option>
                                                                    <option value="B.A - PR/Advertising" <?php echo isSelected('B.A - PR/Advertising', $savedQualifications); ?>>B.A - PR/Advertising</option>
                                                                    <option value="B.A - Psychology" <?php echo isSelected('B.A - Psychology', $savedQualifications); ?>>B.A - Psychology</option>
                                                                    <option value="B.A - Sanskrit" <?php echo isSelected('B.A - Sanskrit', $savedQualifications); ?>>B.A - Sanskrit</option>
                                                                    <option value="B.A - Sociology" <?php echo isSelected('B.A - Sociology', $savedQualifications); ?>>B.A - Sociology</option>
                                                                    <option value="B.A - Statistics" <?php echo isSelected('B.A - Statistics', $savedQualifications); ?>>B.A - Statistics</option>
                                                                    <option value="B.A - Vocational Course" <?php echo isSelected('B.A - Vocational Course', $savedQualifications); ?>>B.A - Vocational Course</option>
                                                                    <option value="B.A - Other Specialization" <?php echo isSelected('B.A - Other Specialization', $savedQualifications); ?>>B.A - Other Specialization</option>
                                                                    <option value="B.Arch - Architecture" <?php echo isSelected('B.Arch - Architecture', $savedQualifications); ?>>B.Arch - Architecture</option>
                                                                    <option value="B.B.A/B.M.S -Management" <?php echo isSelected('B.B.A/B.M.S -Management', $savedQualifications); ?>>B.B.A/B.M.S -Management</option>
                                                                </optgroup>
                                                                <optgroup label="B.Com - Specialization">
                                                                    <option value="B.Com -Commerce" <?php echo isSelected('B.Com -Commerce', $savedQualifications); ?>>B.Com -Commerce</option>
                                                                </optgroup>
                                                                <optgroup label="B.Des - Specialization">
                                                                    <option value="B.Des - Any Specialization" <?php echo isSelected('B.Des - Any Specialization', $savedQualifications); ?>>B.Des - Any Specialization</option>
                                                                    <option value="B.Des - Animation Film Design" <?php echo isSelected('B.Des - Animation Film Design', $savedQualifications); ?>>B.Des - Animation Film Design</option>
                                                                    <option value="B.Des - Ceramic &amp; Glass Design" <?php echo isSelected('B.Des - Ceramic &amp; Glass Design', $savedQualifications); ?>>B.Des - Ceramic &amp; Glass Design</option>
                                                                    <option value="B.Des - Exhibition Design" <?php echo isSelected('B.Des - Exhibition Design', $savedQualifications); ?>>B.Des - Exhibition Design</option>
                                                                    <option value="B.Des - Film and Video Communication" <?php echo isSelected('B.Des - Film and Video Communication', $savedQualifications); ?>>B.Des - Film and Video Communication</option>
                                                                    <option value="B.Des - Furniture Design" <?php echo isSelected('B.Des - Furniture Design', $savedQualifications); ?>>B.Des - Furniture Design</option>
                                                                    <option value="B.Des - Graphic Design" <?php echo isSelected('B.Des - Graphic Design', $savedQualifications); ?>>B.Des - Graphic Design</option>
                                                                    <option value="B.Des - Product Design" <?php echo isSelected('B.Des - Product Design', $savedQualifications); ?>>B.Des - Product Design</option>
                                                                    <option value="B.Des - Textile Design" <?php echo isSelected('B.Des - Textile Design', $savedQualifications); ?>>B.Des - Textile Design</option>
                                                                    <option value="B.Des - Other" <?php echo isSelected('B.Des - Other', $savedQualifications); ?>>B.Des - Other</option>
                                                                </optgroup>
                                                                <optgroup label="B.Ed - Specialization">
                                                                    <option value="B.Ed - Education" <?php echo isSelected('B.Ed - Education', $savedQualifications); ?>>B.Ed - Education</option>
                                                                </optgroup>
                                                                <optgroup label="B.El.Ed - Specialization">
                                                                    <option value="B.El.Ed - Any Specialization" <?php echo isSelected('B.El.Ed - Any Specialization', $savedQualifications); ?>>B.El.Ed - Any Specialization</option>
                                                                    <option value="B.El.Ed - Elementary Education" <?php echo isSelected('B.El.Ed - Elementary Education', $savedQualifications); ?>>B.El.Ed - Elementary Education</option>
                                                                    <option value="B.El.Ed - Other" <?php echo isSelected('B.El.Ed - Other', $savedQualifications); ?>>B.El.Ed - Other</option>
                                                                </optgroup>
                                                                <optgroup label="B.P.Ed - Specialization">
                                                                    <option value="B.P.Ed - Any Specialization" <?php echo isSelected('B.P.Ed - Any Specialization', $savedQualifications); ?>>B.P.Ed - Any Specialization</option>
                                                                    <option value="B.P.Ed - Physical Education" <?php echo isSelected('B.P.Ed - Physical Education', $savedQualifications); ?>>B.P.Ed - Physical Education</option>
                                                                    <option value="B.P.Ed - Other" <?php echo isSelected('B.P.Ed - Other', $savedQualifications); ?>>B.P.Ed - Other</option>
                                                                </optgroup>
                                                                <optgroup label="B.Pharma - Specialization">
                                                                    <option value="B.Pharma - Pharmacy" <?php echo isSelected('B.Pharma - Pharmacy', $savedQualifications); ?>>B.Pharma - Pharmacy</option>
                                                                </optgroup>
                                                                <optgroup label="B.Sc - Specialization">
                                                                    <option value="B.Sc - Any Specialization" <?php echo isSelected('B.Sc - Any Specialization', $savedQualifications); ?>>B.Sc - Any Specialization</option>
                                                                    <option value="B.Sc - Agriculture" <?php echo isSelected('B.Sc - Agriculture', $savedQualifications); ?>>B.Sc - Agriculture</option>
                                                                    <option value="B.Sc - Anthropology" <?php echo isSelected('B.Sc - Anthropology', $savedQualifications); ?>>B.Sc - Anthropology</option>
                                                                    <option value="B.Sc - Bio-Chemistry" <?php echo isSelected('B.Sc - Bio-Chemistry', $savedQualifications); ?>>B.Sc - Bio-Chemistry</option>
                                                                    <option value="B.Sc - Biology" <?php echo isSelected('B.Sc - Biology', $savedQualifications); ?>>B.Sc - Biology</option>
                                                                    <option value="B.Sc - Botany" <?php echo isSelected('B.Sc - Botany', $savedQualifications); ?>>B.Sc - Botany</option>
                                                                    <option value="B.Sc - Chemistry" <?php echo isSelected('B.Sc - Chemistry', $savedQualifications); ?>>B.Sc - Chemistry</option>
                                                                    <option value="B.Sc - Computers" <?php echo isSelected('B.Sc - Computers', $savedQualifications); ?>>B.Sc - Computers</option>
                                                                    <option value="B.Sc - Dairy Technology" <?php echo isSelected('B.Sc - Dairy Technology', $savedQualifications); ?>>B.Sc - Dairy Technology</option>
                                                                    <option value="B.Sc - Electronics" <?php echo isSelected('B.Sc - Electronics', $savedQualifications); ?>>B.Sc - Electronics</option>
                                                                    <option value="B.Sc - Environmental science" <?php echo isSelected('B.Sc - Environmental science', $savedQualifications); ?>>B.Sc - Environmental science</option>
                                                                    <option value="B.Sc - Food Technology" <?php echo isSelected('B.Sc - Food Technology', $savedQualifications); ?>>B.Sc - Food Technology</option>
                                                                    <option value="B.Sc - Geology" <?php echo isSelected('B.Sc - Geology', $savedQualifications); ?>>B.Sc - Geology</option>
                                                                    <option value="B.Sc - Home science" <?php echo isSelected('B.Sc - Home science', $savedQualifications); ?>>B.Sc - Home science</option>
                                                                    <option value="B.Sc - Hospitality and Hotel Management" <?php echo isSelected('B.Sc - Hospitality and Hotel Management', $savedQualifications); ?>>B.Sc - Hospitality and Hotel Management</option>
                                                                    <option value="B.Sc - Maths" <?php echo isSelected('B.Sc - Maths', $savedQualifications); ?>>B.Sc - Maths</option>
                                                                    <option value="B.Sc - Microbiology" <?php echo isSelected('B.Sc - Microbiology', $savedQualifications); ?>>B.Sc - Microbiology</option>
                                                                    <option value="B.Sc - Nursing" <?php echo isSelected('B.Sc - Nursing', $savedQualifications); ?>>B.Sc - Nursing</option>
                                                                    <option value="B.Sc - Optometry" <?php echo isSelected('B.Sc - Optometry', $savedQualifications); ?>>B.Sc - Optometry</option>
                                                                    <option value="B.Sc - Physics" <?php echo isSelected('B.Sc - Physics', $savedQualifications); ?>>B.Sc - Physics</option>
                                                                    <option value="B.Sc - Statistics" <?php echo isSelected('B.Sc - Statistics', $savedQualifications); ?>>B.Sc - Statistics</option>
                                                                    <option value="B.Sc - Zoology" <?php echo isSelected('B.Sc - Zoology', $savedQualifications); ?>>B.Sc - Zoology</option>
                                                                    <option value="B.Sc - General" <?php echo isSelected('B.Sc - General', $savedQualifications); ?>>B.Sc - General</option>
                                                                    <option value="B.Sc - Other Specialization" <?php echo isSelected('B.Sc - Other Specialization', $savedQualifications); ?>>B.Sc - Other Specialization</option>
                                                                </optgroup>
                                                                <optgroup label="B.Tech/B.E - Specialization">
                                                                    <option value="B.Tech/B.E - Any Specialization" <?php echo isSelected('B.Tech/B.E - Any Specialization', $savedQualifications); ?>>B.Tech/B.E - Any Specialization</option>
                                                                    <option value="B.Tech/B.E - Agriculture" <?php echo isSelected('B.Tech/B.E - Agriculture', $savedQualifications); ?>>B.Tech/B.E - Agriculture</option>
                                                                    <option value="B.Tech/B.E - Automobile" <?php echo isSelected('B.Tech/B.E - Automobile', $savedQualifications); ?>>B.Tech/B.E - Automobile</option>
                                                                    <option value="B.Tech/B.E - Aviation" <?php echo isSelected('B.Tech/B.E - Aviation', $savedQualifications); ?>>B.Tech/B.E - Aviation</option>
                                                                    <option value="B.Tech/B.E - Bio-Chemistry/Bio-Technology" <?php echo isSelected('B.Tech/B.E - Bio-Chemistry/Bio-Technology', $savedQualifications); ?>>B.Tech/B.E - Bio-Chemistry/Bio-Technology</option>
                                                                    <option value="B.Tech/B.E - Biomedical" <?php echo isSelected('B.Tech/B.E - Biomedical', $savedQualifications); ?>>B.Tech/B.E - Biomedical</option>
                                                                    <option value="B.Tech/B.E - Ceramics" <?php echo isSelected('B.Tech/B.E - Ceramics', $savedQualifications); ?>>B.Tech/B.E - Ceramics</option>
                                                                    <option value="B.Tech/B.E - Chemical" <?php echo isSelected('B.Tech/B.E - Chemical', $savedQualifications); ?>>B.Tech/B.E - Chemical</option>
                                                                    <option value="B.Tech/B.E - Civil" <?php echo isSelected('B.Tech/B.E - Civil', $savedQualifications); ?>>B.Tech/B.E - Civil</option>
                                                                    <option value="B.Tech/B.E - Computers" <?php echo isSelected('B.Tech/B.E - Computers', $savedQualifications); ?>>B.Tech/B.E - Computers</option>
                                                                    <option value="B.Tech/B.E - Electrical" <?php echo isSelected('B.Tech/B.E - Electrical', $savedQualifications); ?>>B.Tech/B.E - Electrical</option>
                                                                    <option value="B.Tech/B.E - Electronics/Telecommunication" <?php echo isSelected('B.Tech/B.E - Electronics/Telecommunication', $savedQualifications); ?>>B.Tech/B.E - Electronics/Telecommunication</option>
                                                                    <option value="B.Tech/B.E - Energy" <?php echo isSelected('B.Tech/B.E - Energy', $savedQualifications); ?>>B.Tech/B.E - Energy</option>
                                                                    <option value="B.Tech/B.E - Environmental" <?php echo isSelected('B.Tech/B.E - Environmental', $savedQualifications); ?>>B.Tech/B.E - Environmental</option>
                                                                    <option value="B.Tech/B.E - Instrumentation" <?php echo isSelected('B.Tech/B.E - Instrumentation', $savedQualifications); ?>>B.Tech/B.E - Instrumentation</option>
                                                                    <option value="B.Tech/B.E - Marine" <?php echo isSelected('B.Tech/B.E - Marine', $savedQualifications); ?>>B.Tech/B.E - Marine</option>
                                                                    <option value="B.Tech/B.E - Mechanical" <?php echo isSelected('B.Tech/B.E - Mechanical', $savedQualifications); ?>>B.Tech/B.E - Mechanical</option>
                                                                    <option value="B.Tech/B.E - Metallurgy" <?php echo isSelected('B.Tech/B.E - Metallurgy', $savedQualifications); ?>>B.Tech/B.E - Metallurgy</option>
                                                                    <option value="B.Tech/B.E - Mineral" <?php echo isSelected('B.Tech/B.E - Mineral', $savedQualifications); ?>>B.Tech/B.E - Mineral</option>
                                                                    <option value="B.Tech/B.E - Mining" <?php echo isSelected('B.Tech/B.E - Mining', $savedQualifications); ?>>B.Tech/B.E - Mining</option>
                                                                    <option value="B.Tech/B.E - Nuclear" <?php echo isSelected('B.Tech/B.E - Nuclear', $savedQualifications); ?>>B.Tech/B.E - Nuclear</option>
                                                                    <option value="B.Tech/B.E - Paint/Oil" <?php echo isSelected('B.Tech/B.E - Paint/Oil', $savedQualifications); ?>>B.Tech/B.E - Paint/Oil</option>
                                                                    <option value="B.Tech/B.E - Petroleum" <?php echo isSelected('B.Tech/B.E - Petroleum', $savedQualifications); ?>>B.Tech/B.E - Petroleum</option>
                                                                    <option value="B.Tech/B.E - Plastics" <?php echo isSelected('B.Tech/B.E - Plastics', $savedQualifications); ?>>B.Tech/B.E - Plastics</option>
                                                                    <option value="B.Tech/B.E - Production/Industrial" <?php echo isSelected('B.Tech/B.E - Production/Industrial', $savedQualifications); ?>>B.Tech/B.E - Production/Industrial</option>
                                                                    <option value="B.Tech/B.E - Textile" <?php echo isSelected('B.Tech/B.E - Textile', $savedQualifications); ?>>B.Tech/B.E - Textile</option>
                                                                    <option value="B.Tech/B.E - Other Specialization" <?php echo isSelected('B.Tech/B.E - Other Specialization', $savedQualifications); ?>>B.Tech/B.E - Other Specialization</option>
                                                                </optgroup>
                                                                <optgroup label="B.U.M.S - Specialization">
                                                                    <option value="B.U.M.S - Any Specialization" <?php echo isSelected('B.U.M.S - Any Specialization', $savedQualifications); ?>>B.U.M.S - Any Specialization</option>
                                                                    <option value="B.U.M.S - Unani Medicine" <?php echo isSelected('B.U.M.S - Unani Medicine', $savedQualifications); ?>>B.U.M.S - Unani Medicine</option>
                                                                    <option value="B.U.M.S - Other" <?php echo isSelected('B.U.M.S - Other', $savedQualifications); ?>>B.U.M.S - Other</option>
                                                                </optgroup>
                                                                <optgroup label="BAMS - Specialization">
                                                                    <option value="BAMS - Any Specialization" <?php echo isSelected('BAMS - Any Specialization', $savedQualifications); ?>>BAMS - Any Specialization</option>
                                                                    <option value="BAMS - Ayurveda" <?php echo isSelected('BAMS - Ayurveda', $savedQualifications); ?>>BAMS - Ayurveda</option>
                                                                    <option value="BAMS - Other" <?php echo isSelected('BAMS - Other', $savedQualifications); ?>>BAMS - Other</option>
                                                                </optgroup>
                                                                <optgroup label="BCA - Specialization">
                                                                    <option value="BCA - Computers" <?php echo isSelected('BCA - Computers', $savedQualifications); ?>>BCA - Computers</option>
                                                                </optgroup>
                                                                <optgroup label="BDS - Specialization">
                                                                    <option value="BDS - Dentistry" <?php echo isSelected('BDS - Dentistry', $savedQualifications); ?>>BDS - Dentistry</option>
                                                                </optgroup>
                                                                <optgroup label="BHM - Specialization">
                                                                    <option value="BHM- Hotel Management" <?php echo isSelected('BHM- Hotel Management', $savedQualifications); ?>>BHM- Hotel Management</option>
                                                                </optgroup>
                                                                <optgroup label="BHMS - Specialization">
                                                                    <option value="BHMS - Any Specialization" <?php echo isSelected('BHMS - Any Specialization', $savedQualifications); ?>>BHMS - Any Specialization</option>
                                                                    <option value="BHMS - Homeopathy" <?php echo isSelected('BHMS - Homeopathy', $savedQualifications); ?>>BHMS - Homeopathy</option>
                                                                    <option value="BHMS - Other" <?php echo isSelected('BHMS - Other', $savedQualifications); ?>>BHMS - Other</option>
                                                                </optgroup>
                                                                <optgroup label="BVSC - Specialization">
                                                                    <option value="BVSC - Veterinary Science" <?php echo isSelected('BVSC - Veterinary Science', $savedQualifications); ?>>BVSC - Veterinary Science</option>
                                                                </optgroup>
                                                                <optgroup label="Diploma - Specialization">
                                                                    <option value="Diploma - Any Specialization" <?php echo isSelected('Diploma - Any Specialization', $savedQualifications); ?>>Diploma - Any Specialization</option>
                                                                    <option value="Diploma - Architecture" <?php echo isSelected('Diploma - Architecture', $savedQualifications); ?>>Diploma - Architecture</option>
                                                                    <option value="Diploma - Chemical" <?php echo isSelected('Diploma - Chemical', $savedQualifications); ?>>Diploma - Chemical</option>
                                                                    <option value="Diploma - Civil" <?php echo isSelected('Diploma - Civil', $savedQualifications); ?>>Diploma - Civil</option>
                                                                    <option value="Diploma - Computers" <?php echo isSelected('Diploma - Computers', $savedQualifications); ?>>Diploma - Computers</option>
                                                                    <option value="Diploma - Electrical" <?php echo isSelected('Diploma - Electrical', $savedQualifications); ?>>Diploma - Electrical</option>
                                                                    <option value="Diploma - Electronics/Telecommunication" <?php echo isSelected('Diploma - Electronics/Telecommunication', $savedQualifications); ?>>Diploma - Electronics/Telecommunication</option>
                                                                    <option value="Diploma - Engineering" <?php echo isSelected('Diploma - Engineering', $savedQualifications); ?>>Diploma - Engineering</option>
                                                                    <option value="Diploma - Export/Import" <?php echo isSelected('Diploma - Export/Import', $savedQualifications); ?>>Diploma - Export/Import</option>
                                                                    <option value="Diploma - Fashion Designing/Other Designing" <?php echo isSelected('Diploma - Fashion Designing/Other Designing', $savedQualifications); ?>>Diploma - Fashion Designing/Other Designing</option>
                                                                    <option value="Diploma - Graphic/ Web Designing" <?php echo isSelected('Diploma - Graphic/ Web Designing', $savedQualifications); ?>>Diploma - Graphic/ Web Designing</option>
                                                                    <option value="Diploma - Hotel Management" <?php echo isSelected('Diploma - Hotel Management', $savedQualifications); ?>>Diploma - Hotel Management</option>
                                                                    <option value="Diploma - Insurance" <?php echo isSelected('Diploma - Insurance', $savedQualifications); ?>>Diploma - Insurance</option>
                                                                    <option value="Diploma - Management" <?php echo isSelected('Diploma - Management', $savedQualifications); ?>>Diploma - Management</option>
                                                                    <option value="Diploma - Mechanical" <?php echo isSelected('Diploma - Mechanical', $savedQualifications); ?>>Diploma - Mechanical</option>
                                                                    <option value="Diploma - Tourism" <?php echo isSelected('Diploma - Tourism', $savedQualifications); ?>>Diploma - Tourism</option>
                                                                    <option value="Diploma - Visual Arts" <?php echo isSelected('Diploma - Visual Arts', $savedQualifications); ?>>Diploma - Visual Arts</option>
                                                                    <option value="Diploma - Vocational Course" <?php echo isSelected('Diploma - Vocational Course', $savedQualifications); ?>>Diploma - Vocational Course</option>
                                                                    <option value="Diploma - Other Specialization" <?php echo isSelected('Diploma - Other Specialization', $savedQualifications); ?>>Diploma - Other Specialization</option>
                                                                </optgroup>
                                                                <optgroup label="MBBS - Specialization">
                                                                    <option value="MBBS - Medicine" <?php echo isSelected('MBBS - Medicine', $savedQualifications); ?>>MBBS - Medicine</option>
                                                                </optgroup>
                                                                <optgroup label="LLB - Specialization">
                                                                    <option value="LLB - Law" <?php echo isSelected('LLB - Law', $savedQualifications); ?>>LLB - Law</option>
                                                                </optgroup>
                                                                <optgroup label="BFA  - Specialization">
                                                                    <option value="BFA - Any Specialization" <?php echo isSelected('BFA - Any Specialization', $savedQualifications); ?>>BFA - Any Specialization</option>
                                                                    <option value="BFA - Art History" <?php echo isSelected('BFA - Art History', $savedQualifications); ?>>BFA - Art History</option>
                                                                    <option value="BFA - Painting" <?php echo isSelected('BFA - Painting', $savedQualifications); ?>>BFA - Painting</option>
                                                                    <option value="BFA - Printmaking" <?php echo isSelected('BFA - Printmaking', $savedQualifications); ?>>BFA - Printmaking</option>
                                                                    <option value="BFA - Sculpture" <?php echo isSelected('BFA - Sculpture', $savedQualifications); ?>>BFA - Sculpture</option>
                                                                    <option value="BFA - Visual Communication" <?php echo isSelected('BFA - Visual Communication', $savedQualifications); ?>>BFA - Visual Communication</option>
                                                                    <option value="BFA - Other" <?php echo isSelected('BFA - Other', $savedQualifications); ?>>BFA - Other</option>
                                                                </optgroup>
                                                                <optgroup label="Other - Specialization">
                                                                    <option value="Other Graduate Specialization" <?php echo isSelected('Other Graduate Specialization', $savedQualifications); ?>>Other Graduate Specialization</option>
                                                                </optgroup>
                                                                <optgroup label="MBA/PGDM Specialization">
                                                                    <option value="MBA/PGDM - Any Specialization" <?php echo isSelected('MBA/PGDM - Any Specialization', $savedQualifications); ?>>MBA/PGDM -Any Specialization</option>
                                                                    <option value="MBA/PGDM - Hospitality Management" <?php echo isSelected('MBA/PGDM - Hospitality Management', $savedQualifications); ?>>MBA/PGDM - Hospitality Management</option>
                                                                    <option value="MBA/PGDM - Advertising/Mass Communication" <?php echo isSelected('MBA/PGDM - Advertising/Mass Communication', $savedQualifications); ?>>MBA/PGDM - Advertising/Mass Communication</option>
                                                                    <option value="MBA/PGDM - Finance" <?php echo isSelected('MBA/PGDM - Finance', $savedQualifications); ?>>MBA/PGDM - Finance</option>
                                                                    <option value="MBA/PGDM - HR/Industrial Relations" <?php echo isSelected('MBA/PGDM - HR/Industrial Relations', $savedQualifications); ?>>MBA/PGDM - HR/Industrial Relations</option>
                                                                    <option value="MBA/PGDM - Information Technology" <?php echo isSelected('MBA/PGDM - Information Technology', $savedQualifications); ?>>MBA/PGDM - Information Technology</option>
                                                                    <option value="MBA/PGDM - International Business" <?php echo isSelected('MBA/PGDM - International Business', $savedQualifications); ?>>MBA/PGDM - International Business</option>
                                                                    <option value="MBA/PGDM - Marketing" <?php echo isSelected('MBA/PGDM - Marketing', $savedQualifications); ?>>MBA/PGDM - Marketing</option>
                                                                    <option value="MBA/PGDM - Systems" <?php echo isSelected('MBA/PGDM - Systems', $savedQualifications); ?>>MBA/PGDM - Systems</option>
                                                                    <option value="MBA/PGDM - Other Management" <?php echo isSelected('MBA/PGDM - Other Management', $savedQualifications); ?>>MBA/PGDM - Other Management</option>
                                                                </optgroup>
                                                                <optgroup label="M.Tech Specialization">
                                                                    <option value="M.Tech - Any Specialization" <?php echo isSelected('M.Tech - Any Specialization', $savedQualifications); ?>>M.Tech - Any Specialization</option>
                                                                    <option value="M.Tech - Agriculture" <?php echo isSelected('M.Tech - Agriculture', $savedQualifications); ?>>M.Tech - Agriculture</option>
                                                                    <option value="M.Tech - Automobile" <?php echo isSelected('M.Tech - Automobile', $savedQualifications); ?>>M.Tech - Automobile</option>
                                                                    <option value="M.Tech - Aviation" <?php echo isSelected('M.Tech - Aviation', $savedQualifications); ?>>M.Tech - Aviation</option>
                                                                    <option value="M.Tech - Bio-Chemistry/Bio-Technology" <?php echo isSelected('M.Tech - Bio-Chemistry/Bio-Technology', $savedQualifications); ?>>M.Tech - Bio-Chemistry/Bio-Technology</option>
                                                                    <option value="M.Tech - Biomedical" <?php echo isSelected('M.Tech - Biomedical', $savedQualifications); ?>>M.Tech - Biomedical</option>
                                                                    <option value="M.Tech - Ceramics" <?php echo isSelected('M.Tech - Ceramics', $savedQualifications); ?>>M.Tech - Ceramics</option>
                                                                    <option value="M.Tech - Chemical" <?php echo isSelected('M.Tech - Chemical', $savedQualifications); ?>>M.Tech - Chemical</option>
                                                                    <option value="M.Tech - Civil" <?php echo isSelected('M.Tech - Civil', $savedQualifications); ?>>M.Tech - Civil</option>
                                                                    <option value="M.Tech - Computers" <?php echo isSelected('M.Tech - Computers', $savedQualifications); ?>>M.Tech - Computers</option>
                                                                    <option value="M.Tech - Electrical" <?php echo isSelected('M.Tech - Electrical', $savedQualifications); ?>>M.Tech - Electrical</option>
                                                                    <option value="M.Tech - Electronics/Telecommunication" <?php echo isSelected('M.Tech - Electronics/Telecommunication', $savedQualifications); ?>>M.Tech - Electronics/Telecommunication</option>
                                                                    <option value="M.Tech - Energy" <?php echo isSelected('M.Tech - Energy', $savedQualifications); ?>>M.Tech - Energy</option>
                                                                    <option value="M.Tech - Environmental" <?php echo isSelected('M.Tech - Environmental', $savedQualifications); ?>>M.Tech - Environmental</option>
                                                                    <option value="M.Tech - Instrumentation" <?php echo isSelected('M.Tech - Instrumentation', $savedQualifications); ?>>M.Tech - Instrumentation</option>
                                                                    <option value="M.Tech - Marine" <?php echo isSelected('M.Tech - Marine', $savedQualifications); ?>>M.Tech - Marine</option>
                                                                    <option value="M.Tech - Mechanical" <?php echo isSelected('M.Tech - Mechanical', $savedQualifications); ?>>M.Tech - Mechanical</option>
                                                                    <option value="M.Tech - Metallurgy" <?php echo isSelected('M.Tech - Metallurgy', $savedQualifications); ?>>M.Tech - Metallurgy</option>
                                                                    <option value="M.Tech - Mineral" <?php echo isSelected('M.Tech - Mineral', $savedQualifications); ?>>M.Tech - Mineral</option>
                                                                    <option value="M.Tech - Mining" <?php echo isSelected('M.Tech - Mining', $savedQualifications); ?>>M.Tech - Mining</option>
                                                                    <option value="M.Tech - Nuclear" <?php echo isSelected('M.Tech - Nuclear', $savedQualifications); ?>>M.Tech - Nuclear</option>
                                                                    <option value="M.Tech - Paint/Oil" <?php echo isSelected('M.Tech - Paint/Oil', $savedQualifications); ?>>M.Tech - Paint/Oil</option>
                                                                    <option value="M.Tech - Petroleum" <?php echo isSelected('M.Tech - Petroleum', $savedQualifications); ?>>M.Tech - Petroleum</option>
                                                                    <option value="M.Tech - Plastics" <?php echo isSelected('M.Tech - Plastics', $savedQualifications); ?>>M.Tech - Plastics</option>
                                                                    <option value="M.Tech - Production/Industrial" <?php echo isSelected('M.Tech - Production/Industrial', $savedQualifications); ?>>M.Tech - Production/Industrial</option>
                                                                    <option value="M.Tech - Textile" <?php echo isSelected('M.Tech - Textile', $savedQualifications); ?>>M.Tech - Textile</option>
                                                                    <option value="M.Tech - Other Engineering" <?php echo isSelected('M.Tech - Other Engineering', $savedQualifications); ?>>M.Tech - Other Engineering</option>
                                                                </optgroup>
                                                                <optgroup label="MCA Specialization">
                                                                    <option value="MCA - Computers" <?php echo isSelected('MCA - Computers', $savedQualifications); ?>>MCA - Computers</option>
                                                                </optgroup>
                                                                <optgroup label="M.Sc Specialization">
                                                                    <option value="M.Sc - Any Specialization" <?php echo isSelected('M.Sc - Any Specialization', $savedQualifications); ?>>M.Sc - Any Specialization</option>
                                                                    <option value="M.Sc - Aerospace Engineering" <?php echo isSelected('M.Sc - Aerospace Engineering', $savedQualifications); ?>>M.Sc - Aerospace Engineering</option>
                                                                    <option value="M.Sc - Astronautical Engineering" <?php echo isSelected('M.Sc - Astronautical Engineering', $savedQualifications); ?>>M.Sc - Astronautical Engineering</option>
                                                                    <option value="M.Sc - Agriculture" <?php echo isSelected('M.Sc - Agriculture', $savedQualifications); ?>>M.Sc - Agriculture</option>
                                                                    <option value="M.Sc - Anthropology" <?php echo isSelected('M.Sc - Anthropology', $savedQualifications); ?>>M.Sc - Anthropology</option>
                                                                    <option value="M.Sc - Bio-Chemistry" <?php echo isSelected('M.Sc - Bio-Chemistry', $savedQualifications); ?>>M.Sc - Bio-Chemistry</option>
                                                                    <option value="M.Sc - Biology" <?php echo isSelected('M.Sc - Biology', $savedQualifications); ?>>M.Sc - Biology</option>
                                                                    <option value="M.Sc - Botany" <?php echo isSelected('M.Sc - Botany', $savedQualifications); ?>>M.Sc - Botany</option>
                                                                    <option value="M.Sc - Biotechnology" <?php echo isSelected('M.Sc - Biotechnology', $savedQualifications); ?>>M.Sc - Biotechnology</option>
                                                                    <option value="M.Sc - Chemical Engineering &amp; Materials Science" <?php echo isSelected('M.Sc - Chemical Engineering &amp; Materials Science', $savedQualifications); ?>>M.Sc - Chemical Engineering &amp; Materials Science</option>
                                                                    <option value="M.Sc - Civil &amp; Environmental Engineering" <?php echo isSelected('M.Sc - Civil &amp; Environmental Engineering', $savedQualifications); ?>>M.Sc - Civil &amp; Environmental Engineering</option>
                                                                    <option value="M.Sc - Cyber Security Engineering" <?php echo isSelected('M.Sc - Cyber Security Engineering', $savedQualifications); ?>>M.Sc - Cyber Security Engineering</option>
                                                                    <option value="M.Sc - Chemistry" <?php echo isSelected('M.Sc - Chemistry', $savedQualifications); ?>>M.Sc - Chemistry</option>
                                                                    <option value="M.Sc - Computers" <?php echo isSelected('M.Sc - Computers', $savedQualifications); ?>>M.Sc - Computers</option>
                                                                    <option value="M.Sc - Dairy Technology" <?php echo isSelected('M.Sc - Dairy Technology', $savedQualifications); ?>>M.Sc - Dairy Technology</option>
                                                                    <option value="M.Sc - Data Informatics" <?php echo isSelected('M.Sc - Data Informatics', $savedQualifications); ?>>M.Sc - Data Informatics</option>
                                                                    <option value="M.Sc - Electrical Engineering" <?php echo isSelected('M.Sc - Electrical Engineering', $savedQualifications); ?>>M.Sc - Electrical Engineering</option>
                                                                    <option value="M.Sc - Electronics &amp; Embedded Technology" <?php echo isSelected('M.Sc - Electronics &amp; Embedded Technology', $savedQualifications); ?>>M.Sc - Electronics &amp; Embedded Technology</option>
                                                                    <option value="M.Sc - Electronics" <?php echo isSelected('M.Sc - Electronics', $savedQualifications); ?>>M.Sc - Electronics</option>
                                                                    <option value="M.Sc - Environmental science" <?php echo isSelected('M.Sc - Environmental science', $savedQualifications); ?>>M.Sc - Environmental science</option>
                                                                    <option value="M.Sc - Food Technology" <?php echo isSelected('M.Sc - Food Technology', $savedQualifications); ?>>M.Sc - Food Technology</option>
                                                                    <option value="M.Sc - Geology" <?php echo isSelected('M.Sc - Geology', $savedQualifications); ?>>M.Sc - Geology</option>
                                                                    <option value="M.Sc - Home science" <?php echo isSelected('M.Sc - Home science', $savedQualifications); ?>>M.Sc - Home science</option>
                                                                    <option value="M.Sc - Hospitality Administration" <?php echo isSelected('M.Sc - Hospitality Administration', $savedQualifications); ?>>M.Sc - Hospitality Administration</option>
                                                                    <option value="M.Sc - Industrial &amp; Systems Engineering" <?php echo isSelected('M.Sc - Industrial &amp; Systems Engineering', $savedQualifications); ?>>M.Sc - Industrial &amp; Systems Engineering</option>
                                                                    <option value="M.Sc - Marine Engineering" <?php echo isSelected('M.Sc - Marine Engineering', $savedQualifications); ?>>M.Sc - Marine Engineering</option>
                                                                    <option value="M.Sc - Maths" <?php echo isSelected('M.Sc - Maths', $savedQualifications); ?>>M.Sc - Maths</option>
                                                                    <option value="M.Sc - Mechanical Engineering" <?php echo isSelected('M.Sc - Mechanical Engineering', $savedQualifications); ?>>M.Sc - Mechanical Engineering</option>
                                                                    <option value="M.Sc - Mechatronics" <?php echo isSelected('M.Sc - Mechatronics', $savedQualifications); ?>>M.Sc - Mechatronics</option>
                                                                    <option value="M.Sc - Microbiology" <?php echo isSelected('M.Sc - Microbiology', $savedQualifications); ?>>M.Sc - Microbiology</option>
                                                                    <option value="M.Sc - Nursing" <?php echo isSelected('M.Sc - Nursing', $savedQualifications); ?>>M.Sc - Nursing</option>
                                                                    <option value="M.Sc - Optometry" <?php echo isSelected('M.Sc - Optometry', $savedQualifications); ?>>M.Sc - Optometry</option>
                                                                    <option value="M.Sc - Organic Chemistry" <?php echo isSelected('M.Sc - Organic Chemistry', $savedQualifications); ?>>M.Sc - Organic Chemistry</option>
                                                                    <option value="M.Sc - Petroleum Engineering" <?php echo isSelected('M.Sc - Petroleum Engineering', $savedQualifications); ?>>M.Sc - Petroleum Engineering</option>
                                                                    <option value="M.Sc - Physics" <?php echo isSelected('M.Sc - Physics', $savedQualifications); ?>>M.Sc - Physics</option>
                                                                    <option value="M.Sc - Statistics" <?php echo isSelected('M.Sc - Statistics', $savedQualifications); ?>>M.Sc - Statistics</option>
                                                                    <option value="M.Sc - Systems Architecting and Engineering" <?php echo isSelected('M.Sc - Systems Architecting and Engineering', $savedQualifications); ?>>M.Sc - Systems Architecting and Engineering</option>
                                                                    <option value="M.Sc - Veterinary Science" <?php echo isSelected('M.Sc - Veterinary Science', $savedQualifications); ?>>M.Sc - Veterinary Science</option>
                                                                    <option value="M.Sc - Zoology" <?php echo isSelected('M.Sc - Zoology', $savedQualifications); ?>>M.Sc - Zoology</option>
                                                                    <option value="M.Sc - Other" <?php echo isSelected('M.Sc - Other', $savedQualifications); ?>>M.Sc - Other</option>
                                                                </optgroup>
                                                                <optgroup label="Any PG Couse">
                                                                    <option value="Any PG Couse - Any Specialization" <?php echo isSelected('Any PG Couse - Any Specialization', $savedQualifications); ?>>Any PG Couse - Any Specialization</option>
                                                                </optgroup>
                                                                <optgroup label="Post Graduation Not Required">
                                                                    <option value="Post Graduation  - None" <?php echo isSelected('Post Graduation  - None', $savedQualifications); ?>>Post Graduation - None</option>
                                                                </optgroup>
                                                                <optgroup label="CA Specialization">
                                                                    <option value="CA" <?php echo isSelected('CA', $savedQualifications); ?>>CA</option>
                                                                    <option value="CA - First Attempt" <?php echo isSelected('CA - First Attempt', $savedQualifications); ?>>CA - First Attempt</option>
                                                                    <option value="CA - Pursuing" <?php echo isSelected('CA - Pursuing', $savedQualifications); ?>>CA - Pursuing</option>
                                                                    <option value="CA - Second Attempt" <?php echo isSelected('CA - Second Attempt', $savedQualifications); ?>>CA - Second Attempt</option>
                                                                </optgroup>
                                                                <optgroup label="CS Specialization">
                                                                    <option value="CS" <?php echo isSelected('CS', $savedQualifications); ?>>CS</option>
                                                                </optgroup>
                                                                <optgroup label="DM Specialization">
                                                                    <option value="DM - Any Specialization" <?php echo isSelected('DM - Any Specialization', $savedQualifications); ?>>DM - Any Specialization</option>
                                                                    <option value="DM - Cardiac -Anaes" <?php echo isSelected('DM - Cardiac -Anaes', $savedQualifications); ?>>DM - Cardiac -Anaes</option>
                                                                    <option value="DM - Cardiology" <?php echo isSelected('DM - Cardiology', $savedQualifications); ?>>DM - Cardiology</option>
                                                                    <option value="DM - Child &amp; Adolescent Psychiatry" <?php echo isSelected('DM - Child &amp; Adolescent Psychiatry', $savedQualifications); ?>>DM - Child &amp; Adolescent Psychiatry</option>
                                                                    <option value="DM - Clinical Haematology" <?php echo isSelected('DM - Clinical Haematology', $savedQualifications); ?>>DM - Clinical Haematology</option>
                                                                    <option value="DM - Clinical Immunology" <?php echo isSelected('DM - Clinical Immunology', $savedQualifications); ?>>DM - Clinical Immunology</option>
                                                                    <option value="DM - Clinical Pharmacology" <?php echo isSelected('DM - Clinical Pharmacology', $savedQualifications); ?>>DM - Clinical Pharmacology</option>
                                                                    <option value="DM - Critical Care Medicine" <?php echo isSelected('DM - Critical Care Medicine', $savedQualifications); ?>>DM - Critical Care Medicine</option>
                                                                    <option value="DM - Endocrinology" <?php echo isSelected('DM - Endocrinology', $savedQualifications); ?>>DM - Endocrinology</option>
                                                                    <option value="DM - Gastroenterology" <?php echo isSelected('DM - Gastroenterology', $savedQualifications); ?>>DM - Gastroenterology</option>
                                                                    <option value="DM - Geriatric Mental Health" <?php echo isSelected('DM - Geriatric Mental Health', $savedQualifications); ?>>DM - Geriatric Mental Health</option>
                                                                    <option value="DM - Haematology Pathology" <?php echo isSelected('DM - Haematology Pathology', $savedQualifications); ?>>DM - Haematology Pathology</option>
                                                                    <option value="DM - Hepatology" <?php echo isSelected('DM - Hepatology', $savedQualifications); ?>>DM - Hepatology</option>
                                                                    <option value="DM - Immunology" <?php echo isSelected('DM - Immunology', $savedQualifications); ?>>DM - Immunology</option>
                                                                    <option value="DM - Infectious Diseases" <?php echo isSelected('DM - Infectious Diseases', $savedQualifications); ?>>DM - Infectious Diseases</option>
                                                                    <option value="DM - Medical Genetics" <?php echo isSelected('DM - Medical Genetics', $savedQualifications); ?>>DM - Medical Genetics</option>
                                                                    <option value="DM - Neonatology" <?php echo isSelected('DM - Neonatology', $savedQualifications); ?>>DM - Neonatology</option>
                                                                    <option value="DM - Nephrology" <?php echo isSelected('DM - Nephrology', $savedQualifications); ?>>DM - Nephrology</option>
                                                                    <option value="DM - Neuro Anaesthesia" <?php echo isSelected('DM - Neuro Anaesthesia', $savedQualifications); ?>>DM - Neuro Anaesthesia</option>
                                                                    <option value="DM - Neuro Radiology" <?php echo isSelected('DM - Neuro Radiology', $savedQualifications); ?>>DM - Neuro Radiology</option>
                                                                    <option value="DM - Neurology" <?php echo isSelected('DM - Neurology', $savedQualifications); ?>>DM - Neurology</option>
                                                                    <option value="DM - Oncology" <?php echo isSelected('DM - Oncology', $savedQualifications); ?>>DM - Oncology</option>
                                                                    <option value="DM - Organ Transplant Anaesthesia &amp; Critical Care" <?php echo isSelected('DM - Organ Transplant Anaesthesia &amp; Critical Care', $savedQualifications); ?>>DM - Organ Transplant Anaesthesia &amp; Critical Care</option>
                                                                    <option value="DM - Pediatric Cardiology" <?php echo isSelected('DM - Pediatric Cardiology', $savedQualifications); ?>>DM - Pediatric Cardiology</option>
                                                                    <option value="DM - Pediatric Gastroenterology" <?php echo isSelected('DM - Pediatric Gastroenterology', $savedQualifications); ?>>DM - Pediatric Gastroenterology</option>
                                                                    <option value="DM - Pediatric Anaesthesia" <?php echo isSelected('DM - Pediatric Anaesthesia', $savedQualifications); ?>>DM - Pediatric Anaesthesia</option>
                                                                    <option value="DM - Pediatric Hepatology" <?php echo isSelected('DM - Pediatric Hepatology', $savedQualifications); ?>>DM - Pediatric Hepatology</option>
                                                                    <option value="DM - Pediatric Nephrology" <?php echo isSelected('DM - Pediatric Nephrology', $savedQualifications); ?>>DM - Pediatric Nephrology</option>
                                                                    <option value="DM - Pediatric Oncology" <?php echo isSelected('DM - Pediatric Oncology', $savedQualifications); ?>>DM - Pediatric Oncology</option>
                                                                    <option value="DM - Pulmonary Med. &amp; Critical Care Med." <?php echo isSelected('DM - Pulmonary Med. &amp; Critical Care Med.', $savedQualifications); ?>>DM - Pulmonary Med. &amp; Critical Care Med.</option>
                                                                    <option value="DM - Pulmonary Medicine" <?php echo isSelected('DM - Pulmonary Medicine', $savedQualifications); ?>>DM - Pulmonary Medicine</option>
                                                                    <option value="DM - Reproductive Medicine" <?php echo isSelected('DM - Reproductive Medicine', $savedQualifications); ?>>DM - Reproductive Medicine</option>
                                                                    <option value="DM - Rheumatology" <?php echo isSelected('DM - Rheumatology', $savedQualifications); ?>>DM - Rheumatology</option>
                                                                    <option value="DM - Virology" <?php echo isSelected('DM - Virology', $savedQualifications); ?>>DM - Virology</option>
                                                                    <option value="DM - Other" <?php echo isSelected('DM - Other', $savedQualifications); ?>>DM - Other</option>
                                                                </optgroup>
                                                                <optgroup label="ICWA Specialization">
                                                                    <option value="ICWA - ICWA (CMA)" <?php echo isSelected('ICWA - ICWA (CMA)', $savedQualifications); ?>>ICWA - ICWA (CMA)</option>
                                                                </optgroup>
                                                                <optgroup label="Integrated PG Specialization">
                                                                    <option value="Integrated PG - Any Specialization " <?php echo isSelected('Integrated PG - Any Specialization ', $savedQualifications); ?>>Integrated PG - Any Specialization</option>
                                                                    <option value="Integrated PG - Journalism / Mass Communication" <?php echo isSelected('Integrated PG - Journalism / Mass Communication', $savedQualifications); ?>>Integrated PG - Journalism / Mass Communication</option>
                                                                    <option value="Integrated PG - Management" <?php echo isSelected('Integrated PG - Management', $savedQualifications); ?>>Integrated PG - Management</option>
                                                                    <option value="Integrated PG - PR/ Advertising" <?php echo isSelected('Integrated PG - PR/ Advertising', $savedQualifications); ?>>Integrated PG - PR/ Advertising</option>
                                                                    <option value="Integrated PG - Tourism" <?php echo isSelected('Integrated PG - Tourism', $savedQualifications); ?>>Integrated PG - Tourism</option>
                                                                    <option value="Integrated PG - Other" <?php echo isSelected('Integrated PG - Other', $savedQualifications); ?>>Integrated PG - Other</option>
                                                                </optgroup>
                                                                <optgroup label="LLM Specialization">
                                                                    <option value="LLM - " <?php echo isSelected('LLM - ', $savedQualifications); ?>>LLM - Law</option>
                                                                </optgroup>
                                                                <optgroup label="M.A Specialization">
                                                                    <option value="M.A - Any Specialization" <?php echo isSelected('M.A - Any Specialization', $savedQualifications); ?>>M.A - Any Specialization</option>
                                                                    <option value="M.A - Anthropology" <?php echo isSelected('M.A - Anthropology', $savedQualifications); ?>>M.A - Anthropology</option>
                                                                    <option value="M.A - Arts &amp; Humanities" <?php echo isSelected('M.A - Arts &amp; Humanities', $savedQualifications); ?>>M.A - Arts &amp; Humanities</option>
                                                                    <option value="M.A - Communication" <?php echo isSelected('M.A - Communication', $savedQualifications); ?>>M.A - Communication</option>
                                                                    <option value="M.A - Economics" <?php echo isSelected('M.A - Economics', $savedQualifications); ?>>M.A - Economics</option>
                                                                    <option value="M.A - English" <?php echo isSelected('M.A - English', $savedQualifications); ?>>M.A - English</option>
                                                                    <option value="M.A - Film" <?php echo isSelected('M.A - Film', $savedQualifications); ?>>M.A - Film</option>
                                                                    <option value="M.A - Fine arts" <?php echo isSelected('M.A - Fine arts', $savedQualifications); ?>>M.A - Fine arts</option>
                                                                    <option value="M.A - Hindi" <?php echo isSelected('M.A - Hindi', $savedQualifications); ?>>M.A - Hindi</option>
                                                                    <option value="M.A - History" <?php echo isSelected('M.A - History', $savedQualifications); ?>>M.A - History</option>
                                                                    <option value="M.A - Journalism" <?php echo isSelected('M.A - Journalism', $savedQualifications); ?>>M.A - Journalism</option>
                                                                    <option value="M.A - Maths" <?php echo isSelected('M.A - Maths', $savedQualifications); ?>>M.A - Maths</option>
                                                                    <option value="M.A - Political Science" <?php echo isSelected('M.A - Political Science', $savedQualifications); ?>>M.A - Political Science</option>
                                                                    <option value="M.A - PR/ Advertising" <?php echo isSelected('M.A - PR/ Advertising', $savedQualifications); ?>>M.A - PR/ Advertising</option>
                                                                    <option value="M.A - Psychology" <?php echo isSelected('M.A - Psychology', $savedQualifications); ?>>M.A - Psychology</option>
                                                                    <option value="M.A - Sociology" <?php echo isSelected('M.A - Sociology', $savedQualifications); ?>>M.A - Sociology</option>
                                                                    <option value="M.A - Statistics" <?php echo isSelected('M.A - Statistics', $savedQualifications); ?>>M.A - Statistics</option>
                                                                    <option value="M.A - Other" <?php echo isSelected('M.A - Other', $savedQualifications); ?>>M.A - Other</option>
                                                                </optgroup>
                                                                <optgroup label="M.Arch Specialization">
                                                                    <option value="M.Arch - Architecture" <?php echo isSelected('M.Arch - Architecture', $savedQualifications); ?>>M.Arch - Architecture</option>
                                                                </optgroup>
                                                                <optgroup label="M.Ch Specialization">
                                                                    <option value="M.Ch - Any Specialization " <?php echo isSelected('M.Ch - Any Specialization ', $savedQualifications); ?>>M.Ch - Any Specialization</option>
                                                                    <option value="M.Ch - Burns &amp; Plastic Surgery" <?php echo isSelected('M.Ch - Burns &amp; Plastic Surgery', $savedQualifications); ?>>M.Ch - Burns &amp; Plastic Surgery</option>
                                                                    <option value="M.Ch - Cardio Thoracic and Vascular Surgery" <?php echo isSelected('M.Ch - Cardio Thoracic and Vascular Surgery', $savedQualifications); ?>>M.Ch - Cardio Thoracic and Vascular Surgery</option>
                                                                    <option value="M.Ch - Cardio Thoracic Surgery" <?php echo isSelected('M.Ch - Cardio Thoracic Surgery', $savedQualifications); ?>>M.Ch - Cardio Thoracic Surgery</option>
                                                                    <option value="M.Ch - Endocrine Surgery" <?php echo isSelected('M.Ch - Endocrine Surgery', $savedQualifications); ?>>M.Ch - Endocrine Surgery</option>
                                                                    <option value="M.Ch - Gynaecological Oncology" <?php echo isSelected('M.Ch - Gynaecological Oncology', $savedQualifications); ?>>M.Ch - Gynaecological Oncology</option>
                                                                    <option value="M.Ch - Hand &amp; Micro Surgery" <?php echo isSelected('M.Ch - Hand &amp; Micro Surgery', $savedQualifications); ?>>M.Ch - Hand &amp; Micro Surgery</option>
                                                                    <option value="M.Ch - Hand Surgery" <?php echo isSelected('M.Ch - Hand Surgery', $savedQualifications); ?>>M.Ch - Hand Surgery</option>
                                                                    <option value="M.Ch - Hepato Pancreato Biliary Surgery" <?php echo isSelected('M.Ch - Hepato Pancreato Biliary Surgery', $savedQualifications); ?>>M.Ch - Hepato Pancreato Biliary Surgery</option>
                                                                    <option value="M.Ch - Neuro Surgery" <?php echo isSelected('M.Ch - Neuro Surgery', $savedQualifications); ?>>M.Ch - Neuro Surgery</option>
                                                                    <option value="M.Ch - Oncology" <?php echo isSelected('M.Ch - Oncology', $savedQualifications); ?>>M.Ch - Oncology</option>
                                                                    <option value="M.Ch - Pediatric Cardio-Thoracic Vascular Surgery" <?php echo isSelected('M.Ch - Pediatric Cardio-Thoracic Vascular Surgery', $savedQualifications); ?>>M.Ch - Pediatric Cardio-Thoracic Vascular Surgery</option>
                                                                    <option value="M.Ch - Pediatric Surgery" <?php echo isSelected('M.Ch - Pediatric Surgery', $savedQualifications); ?>>M.Ch - Pediatric Surgery</option>
                                                                    <option value="M.Ch - Plastic &amp; Reconstructive Surgery" <?php echo isSelected('M.Ch - Plastic &amp; Reconstructive Surgery', $savedQualifications); ?>>M.Ch - Plastic &amp; Reconstructive Surgery</option>
                                                                    <option value="M.Ch - Plastic Surgery" <?php echo isSelected('M.Ch - Plastic Surgery', $savedQualifications); ?>>M.Ch - Plastic Surgery</option>
                                                                    <option value="M.Ch - Surgical Gastroenterology/G.I. Surgery" <?php echo isSelected('M.Ch - Surgical Gastroenterology/G.I. Surgery', $savedQualifications); ?>>M.Ch - Surgical Gastroenterology/G.I. Surgery</option>
                                                                    <option value="M.Ch - Surgical Oncology" <?php echo isSelected('M.Ch - Surgical Oncology', $savedQualifications); ?>>M.Ch - Surgical Oncology</option>
                                                                    <option value="M.Ch - Thoracic Surgery" <?php echo isSelected('M.Ch - Thoracic Surgery', $savedQualifications); ?>>M.Ch - Thoracic Surgery</option>
                                                                    <option value="M.Ch - Urology" <?php echo isSelected('M.Ch - Urology', $savedQualifications); ?>>M.Ch - Urology</option>
                                                                    <option value="M.Ch - Urology/Genito -Urinary Surgery" <?php echo isSelected('M.Ch - Urology/Genito -Urinary Surgery', $savedQualifications); ?>>M.Ch - Urology/Genito -Urinary Surgery</option>
                                                                    <option value="M.Ch - Vascular Surgery" <?php echo isSelected('M.Ch - Vascular Surgery', $savedQualifications); ?>>M.Ch - Vascular Surgery</option>
                                                                    <option value="M.Ch - Other" <?php echo isSelected('M.Ch - Other', $savedQualifications); ?>>M.Ch - Other</option>
                                                                </optgroup>
                                                                <optgroup label="M.Com Specialization">
                                                                    <option value="M.Com - " <?php echo isSelected('M.Com - ', $savedQualifications); ?>>M.Com -Commerce</option>
                                                                </optgroup>
                                                                <optgroup label="M.Des. Specialization">
                                                                    <option value="M.Des. - Any Specialization" <?php echo isSelected('M.Des. - Any Specialization', $savedQualifications); ?>>M.Des. - Any Specialization</option>
                                                                    <option value="M.Des. - Animation Film Design" <?php echo isSelected('M.Des. - Animation Film Design', $savedQualifications); ?>>M.Des. - Animation Film Design</option>
                                                                    <option value="M.Des. - Apparel Design" <?php echo isSelected('M.Des. - Apparel Design', $savedQualifications); ?>>M.Des. - Apparel Design</option>
                                                                    <option value="M.Des. - Ceramic &amp; Glass Design" <?php echo isSelected('M.Des. - Ceramic &amp; Glass Design', $savedQualifications); ?>>M.Des. - Ceramic &amp; Glass Design</option>
                                                                    <option value="M.Des. - Design for Retail Experience" <?php echo isSelected('M.Des. - Design for Retail Experience', $savedQualifications); ?>>M.Des. - Design for Retail Experience</option>
                                                                    <option value="M.Des. - Digital Game Design" <?php echo isSelected('M.Des. - Digital Game Design', $savedQualifications); ?>>M.Des. - Digital Game Design</option>
                                                                    <option value="M.Des. - Film and Video Communication" <?php echo isSelected('M.Des. - Film and Video Communication', $savedQualifications); ?>>M.Des. - Film and Video Communication</option>
                                                                    <option value="M.Des. - Furniture Design" <?php echo isSelected('M.Des. - Furniture Design', $savedQualifications); ?>>M.Des. - Furniture Design</option>
                                                                    <option value="M.Des. - Graphic Design" <?php echo isSelected('M.Des. - Graphic Design', $savedQualifications); ?>>M.Des. - Graphic Design</option>
                                                                    <option value="M.Des. - Information Design" <?php echo isSelected('M.Des. - Information Design', $savedQualifications); ?>>M.Des. - Information Design</option>
                                                                    <option value="M.Des. - Interaction Design" <?php echo isSelected('M.Des. - Interaction Design', $savedQualifications); ?>>M.Des. - Interaction Design</option>
                                                                    <option value="M.Des. - Lifestyle Accessory Design" <?php echo isSelected('M.Des. - Lifestyle Accessory Design', $savedQualifications); ?>>M.Des. - Lifestyle Accessory Design</option>
                                                                    <option value="M.Des. - New Media Design" <?php echo isSelected('M.Des. - New Media Design', $savedQualifications); ?>>M.Des. - New Media Design</option>
                                                                    <option value="M.Des. - Photography Design" <?php echo isSelected('M.Des. - Photography Design', $savedQualifications); ?>>M.Des. - Photography Design</option>
                                                                    <option value="M.Des. - Product Design" <?php echo isSelected('M.Des. - Product Design', $savedQualifications); ?>>M.Des. - Product Design</option>
                                                                    <option value="M.Des. - Strategic Design Management" <?php echo isSelected('M.Des. - Strategic Design Management', $savedQualifications); ?>>M.Des. - Strategic Design Management</option>
                                                                    <option value="M.Des. - Textile Design" <?php echo isSelected('M.Des. - Textile Design', $savedQualifications); ?>>M.Des. - Textile Design</option>
                                                                    <option value="M.Des. - Toy &amp; Game Design" <?php echo isSelected('M.Des. - Toy &amp; Game Design', $savedQualifications); ?>>M.Des. - Toy &amp; Game Design</option>
                                                                    <option value="M.Des. - Transportation &amp; Automobile Design" <?php echo isSelected('M.Des. - Transportation &amp; Automobile Design', $savedQualifications); ?>>M.Des. - Transportation &amp; Automobile Design</option>
                                                                    <option value="M.Des. - Universal Design" <?php echo isSelected('M.Des. - Universal Design', $savedQualifications); ?>>M.Des. - Universal Design</option>
                                                                    <option value="M.Des. - Other" <?php echo isSelected('M.Des. - Other', $savedQualifications); ?>>M.Des. - Other</option>
                                                                </optgroup>
                                                                <optgroup label="M.Ed Specialization">
                                                                    <option value="M.Ed - Education" <?php echo isSelected('M.Ed - Education', $savedQualifications); ?>>M.Ed - Education</option>
                                                                </optgroup>
                                                                <optgroup label="M.Pharma Specialization">
                                                                    <option value="M.Pharma - Pharmacy" <?php echo isSelected('M.Pharma - Pharmacy', $savedQualifications); ?>>M.Pharma - Pharmacy</option>
                                                                </optgroup>
                                                                <optgroup label="MDS Specialization">
                                                                    <option value="MDS - Any Specialization" <?php echo isSelected('MDS - Any Specialization', $savedQualifications); ?>>MDS - Any Specialization</option>
                                                                    <option value="MDS - Dentistry" <?php echo isSelected('MDS - Dentistry', $savedQualifications); ?>>MDS - Dentistry</option>
                                                                    <option value="MDS - Other" <?php echo isSelected('MDS - Other', $savedQualifications); ?>>MDS - Other</option>
                                                                </optgroup>
                                                                <optgroup label="MFA Specialization">
                                                                    <option value="MFA - Any Specialization" <?php echo isSelected('MFA - Any Specialization', $savedQualifications); ?>>MFA - Any Specialization</option>
                                                                    <option value="MFA - Printmaking" <?php echo isSelected('MFA - Printmaking', $savedQualifications); ?>>MFA - Printmaking</option>
                                                                    <option value="MFA - Sculpture" <?php echo isSelected('MFA - Sculpture', $savedQualifications); ?>>MFA - Sculpture</option>
                                                                    <option value="MFA - Visual Communication" <?php echo isSelected('MFA - Visual Communication', $savedQualifications); ?>>MFA - Visual Communication</option>
                                                                    <option value="MFA - Other" <?php echo isSelected('MFA - Other', $savedQualifications); ?>>MFA - Other</option>
                                                                </optgroup>
                                                                <optgroup label="M.S/M.D Specialization">
                                                                    <option value="M.S/M.D - Any Specialization" <?php echo isSelected('M.S/M.D - Any Specialization', $savedQualifications); ?>>M.S/M.D - Any Specialization</option>
                                                                    <option value="M.S/M.D - Anaesthesiology" <?php echo isSelected('M.S/M.D - Anaesthesiology', $savedQualifications); ?>>M.S/M.D - Anaesthesiology</option>
                                                                    <option value="M.S/M.D - Anatomy" <?php echo isSelected('M.S/M.D - Anatomy', $savedQualifications); ?>>M.S/M.D - Anatomy</option>
                                                                    <option value="M.S/M.D - Aviation Medicine/Aerospace Medicine" <?php echo isSelected('M.S/M.D - Aviation Medicine/Aerospace Medicine', $savedQualifications); ?>>M.S/M.D - Aviation Medicine/Aerospace Medicine</option>
                                                                    <option value="M.S/M.D - Ayurveda" <?php echo isSelected('M.S/M.D - Ayurveda', $savedQualifications); ?>>M.S/M.D - Ayurveda</option>
                                                                    <option value="M.S/M.D - Bio-Chemistry" <?php echo isSelected('M.S/M.D - Bio-Chemistry', $savedQualifications); ?>>M.S/M.D - Bio-Chemistry</option>
                                                                    <option value="M.S/M.D - Bio-Physics" <?php echo isSelected('M.S/M.D - Bio-Physics', $savedQualifications); ?>>M.S/M.D - Bio-Physics</option>
                                                                    <option value="M.S/M.D - Blood Banking &amp; Immuno. Haem./Imm. Haem. &amp; Blood Trans." <?php echo isSelected('M.S/M.D - Blood Banking &amp; Immuno. Haem./Imm. Haem. &amp; Blood Trans.', $savedQualifications); ?>>M.S/M.D - Blood Banking &amp; Immuno. Haem./Imm. Haem. &amp; Blood Trans.</option>
                                                                    <option value="M.S/M.D - Cardiology" <?php echo isSelected('M.S/M.D - Cardiology', $savedQualifications); ?>>M.S/M.D - Cardiology</option>
                                                                    <option value="M.S/M.D - CCM" <?php echo isSelected('M.S/M.D - CCM', $savedQualifications); ?>>M.S/M.D - CCM</option>
                                                                    <option value="M.S/M.D - Dermatology" <?php echo isSelected('M.S/M.D - Dermatology', $savedQualifications); ?>>M.S/M.D - Dermatology</option>
                                                                    <option value="M.S/M.D - Emergency Medicine" <?php echo isSelected('M.S/M.D - Emergency Medicine', $savedQualifications); ?>>M.S/M.D - Emergency Medicine</option>
                                                                    <option value="M.S/M.D - ENT" <?php echo isSelected('M.S/M.D - ENT', $savedQualifications); ?>>M.S/M.D - ENT</option>
                                                                    <option value="M.S/M.D - Forensic Medicine/Forensic Medicine &amp; Toxicology" <?php echo isSelected('M.S/M.D - Forensic Medicine/Forensic Medicine &amp; Toxicology', $savedQualifications); ?>>M.S/M.D - Forensic Medicine/Forensic Medicine &amp; Toxicology</option>
                                                                    <option value="M.S/M.D - General Surgery" <?php echo isSelected('M.S/M.D - General Surgery', $savedQualifications); ?>>M.S/M.D - General Surgery</option>
                                                                    <option value="M.S/M.D - Geriatrics" <?php echo isSelected('M.S/M.D - Geriatrics', $savedQualifications); ?>>M.S/M.D - Geriatrics</option>
                                                                    <option value="M.S/M.D - General Practitioner" <?php echo isSelected('M.S/M.D - General Practitioner', $savedQualifications); ?>>M.S/M.D - General Practitioner</option>
                                                                    <option value="M.S/M.D - Gyneocology" <?php echo isSelected('M.S/M.D - Gyneocology', $savedQualifications); ?>>M.S/M.D - Gyneocology</option>
                                                                    <option value="M.S/M.D - Hepatology" <?php echo isSelected('M.S/M.D - Hepatology', $savedQualifications); ?>>M.S/M.D - Hepatology</option>
                                                                    <option value="M.S/M.D - Health Administration" <?php echo isSelected('M.S/M.D - Health Administration', $savedQualifications); ?>>M.S/M.D - Health Administration</option>
                                                                    <option value="M.S/M.D - Hospital Administration" <?php echo isSelected('M.S/M.D - Hospital Administration', $savedQualifications); ?>>M.S/M.D - Hospital Administration</option>
                                                                    <option value="M.S/M.D - Immunology" <?php echo isSelected('M.S/M.D - Immunology', $savedQualifications); ?>>M.S/M.D - Immunology</option>
                                                                    <option value="M.S/M.D - Lab Medicine" <?php echo isSelected('M.S/M.D - Lab Medicine', $savedQualifications); ?>>M.S/M.D - Lab Medicine</option>
                                                                    <option value="M.S/M.D - Maternity &amp; Child Health" <?php echo isSelected('M.S/M.D - Maternity &amp; Child Health', $savedQualifications); ?>>M.S/M.D - Maternity &amp; Child Health</option>
                                                                    <option value="M.S/M.D - Medical Genetics" <?php echo isSelected('M.S/M.D - Medical Genetics', $savedQualifications); ?>>M.S/M.D - Medical Genetics</option>
                                                                    <option value="M.S/M.D - Microbiology" <?php echo isSelected('M.S/M.D - Microbiology', $savedQualifications); ?>>M.S/M.D - Microbiology</option>
                                                                    <option value="M.S/M.D - Neonatal" <?php echo isSelected('M.S/M.D - Neonatal', $savedQualifications); ?>>M.S/M.D - Neonatal</option>
                                                                    <option value="M.S/M.D - Nephrology" <?php echo isSelected('M.S/M.D - Nephrology', $savedQualifications); ?>>M.S/M.D - Nephrology</option>
                                                                    <option value="M.S/M.D - Neuro Surgery" <?php echo isSelected('M.S/M.D - Neuro Surgery', $savedQualifications); ?>>M.S/M.D - Neuro Surgery</option>
                                                                    <option value="M.S/M.D - Nuclear Medicine" <?php echo isSelected('M.S/M.D - Nuclear Medicine', $savedQualifications); ?>>M.S/M.D - Nuclear Medicine</option>
                                                                    <option value="M.S/M.D - P.S.M" <?php echo isSelected('M.S/M.D - P.S.M', $savedQualifications); ?>>M.S/M.D - P.S.M</option>
                                                                    <option value="M.S/M.D - Palliative Medicine" <?php echo isSelected('M.S/M.D - Palliative Medicine', $savedQualifications); ?>>M.S/M.D - Palliative Medicine</option>
                                                                    <option value="M.S/M.D - Pediatrics" <?php echo isSelected('M.S/M.D - Pediatrics', $savedQualifications); ?>>M.S/M.D - Pediatrics</option>
                                                                    <option value="M.S/M.D - Pharmacology" <?php echo isSelected('M.S/M.D - Pharmacology', $savedQualifications); ?>>M.S/M.D - Pharmacology</option>
                                                                    <option value="M.S/M.D - Physical Medicine &amp; Rehabilitation" <?php echo isSelected('M.S/M.D - Physical Medicine &amp; Rehabilitation', $savedQualifications); ?>>M.S/M.D - Physical Medicine &amp; Rehabilitation</option>
                                                                    <option value="M.S/M.D - Psychiatry" <?php echo isSelected('M.S/M.D - Psychiatry', $savedQualifications); ?>>M.S/M.D - Psychiatry</option>
                                                                    <option value="M.S/M.D - Public Health (Epidemiology)" <?php echo isSelected('M.S/M.D - Public Health (Epidemiology)', $savedQualifications); ?>>M.S/M.D - Public Health (Epidemiology)</option>
                                                                    <option value="M.S/M.D - Pulmonary Medicine" <?php echo isSelected('M.S/M.D - Pulmonary Medicine', $savedQualifications); ?>>M.S/M.D - Pulmonary Medicine</option>
                                                                    <option value="M.S/M.D - R&amp;D" <?php echo isSelected('M.S/M.D - R&amp;D', $savedQualifications); ?>>M.S/M.D - R&amp;D</option>
                                                                    <option value="M.S/M.D - Radiotherapy" <?php echo isSelected('M.S/M.D - Radiotherapy', $savedQualifications); ?>>M.S/M.D - Radiotherapy</option>
                                                                    <option value="M.S/M.D - Rheumatology" <?php echo isSelected('M.S/M.D - Rheumatology', $savedQualifications); ?>>M.S/M.D - Rheumatology</option>
                                                                    <option value="M.S/M.D - Social &amp; Preventive Medicine / Community Medicine" <?php echo isSelected('M.S/M.D - Social &amp; Preventive Medicine / Community Medicine', $savedQualifications); ?>>M.S/M.D - Social &amp; Preventive Medicine / Community Medicine</option>
                                                                    <option value="M.S/M.D - Sports Medicine" <?php echo isSelected('M.S/M.D - Sports Medicine', $savedQualifications); ?>>M.S/M.D - Sports Medicine</option>
                                                                    <option value="M.S/M.D - Thoracic Medicine" <?php echo isSelected('M.S/M.D - Thoracic Medicine', $savedQualifications); ?>>M.S/M.D - Thoracic Medicine</option>
                                                                    <option value="M.S/M.D - Traumatology and Surgery" <?php echo isSelected('M.S/M.D - Traumatology and Surgery', $savedQualifications); ?>>M.S/M.D - Traumatology and Surgery</option>
                                                                    <option value="M.S/M.D - Tropical Medicine" <?php echo isSelected('M.S/M.D - Tropical Medicine', $savedQualifications); ?>>M.S/M.D - Tropical Medicine</option>
                                                                    <option value="M.S/M.D - Tuberculosis &amp; Respiratory Diseases / Pulmonary Medicine" <?php echo isSelected('M.S/M.D - Tuberculosis &amp; Respiratory Diseases / Pulmonary Medicine', $savedQualifications); ?>>M.S/M.D - Tuberculosis &amp; Respiratory Diseases / Pulmonary Medicine</option>
                                                                    <option value="M.S/M.D - Unani" <?php echo isSelected('M.S/M.D - Unani', $savedQualifications); ?>>M.S/M.D - Unani</option>
                                                                    <option value="M.S/M.D - Urology" <?php echo isSelected('M.S/M.D - Urology', $savedQualifications); ?>>M.S/M.D - Urology</option>
                                                                    <option value="M.S/M.D - Obstretrics" <?php echo isSelected('M.S/M.D - Obstretrics', $savedQualifications); ?>>M.S/M.D - Obstretrics</option>
                                                                    <option value="M.S/M.D - Oncology" <?php echo isSelected('M.S/M.D - Oncology', $savedQualifications); ?>>M.S/M.D - Oncology</option>
                                                                    <option value="M.S/M.D - Opthalmology" <?php echo isSelected('M.S/M.D - Opthalmology', $savedQualifications); ?>>M.S/M.D - Opthalmology</option>
                                                                    <option value="M.S/M.D - Orthopaedic" <?php echo isSelected('M.S/M.D - Orthopaedic', $savedQualifications); ?>>M.S/M.D - Orthopaedic</option>
                                                                    <option value="M.S/M.D - Pathology" <?php echo isSelected('M.S/M.D - Pathology', $savedQualifications); ?>>M.S/M.D - Pathology</option>
                                                                    <option value="M.S/M.D - psychology" <?php echo isSelected('M.S/M.D - psychology', $savedQualifications); ?>>M.S/M.D - psychology</option>
                                                                    <option value="M.S/M.D - Radiology" <?php echo isSelected('M.S/M.D - Radiology', $savedQualifications); ?>>M.S/M.D - Radiology</option>
                                                                    <option value="M.S/M.D - Venereology" <?php echo isSelected('M.S/M.D - Venereology', $savedQualifications); ?>>M.S/M.D - Venereology</option>
                                                                    <option value="M.S/M.D - Other" <?php echo isSelected('M.S/M.D - Other', $savedQualifications); ?>>M.S/M.D - Other</option>
                                                                </optgroup>
                                                                <optgroup label="MVSC Specialization">
                                                                    <option value="MVSC - Veterinary Science" <?php echo isSelected('MVSC - Veterinary Science', $savedQualifications); ?>>MVSC - Veterinary Science</option>
                                                                </optgroup>
                                                                <optgroup label="PG Diploma Specialization">
                                                                    <option value="PG Diploma - Any Specialization" <?php echo isSelected('PG Diploma - Any Specialization', $savedQualifications); ?>>PG Diploma - Any Specialization</option>
                                                                    <option value="PG Diploma - Chemical" <?php echo isSelected('PG Diploma - Chemical', $savedQualifications); ?>>PG Diploma - Chemical</option>
                                                                    <option value="PG Diploma - Civil" <?php echo isSelected('PG Diploma - Civil', $savedQualifications); ?>>PG Diploma - Civil</option>
                                                                    <option value="PG Diploma - Computers" <?php echo isSelected('PG Diploma - Computers', $savedQualifications); ?>>PG Diploma - Computers</option>
                                                                    <option value="PG Diploma - Electrical" <?php echo isSelected('PG Diploma - Electrical', $savedQualifications); ?>>PG Diploma - Electrical</option>
                                                                    <option value="PG Diploma - Electronics" <?php echo isSelected('PG Diploma - Electronics', $savedQualifications); ?>>PG Diploma - Electronics</option>
                                                                    <option value="PG Diploma - Mechanical" <?php echo isSelected('PG Diploma - Mechanical', $savedQualifications); ?>>PG Diploma - Mechanical</option>
                                                                    <option value="PG Diploma - Other" <?php echo isSelected('PG Diploma - Other', $savedQualifications); ?>>PG Diploma - Other</option>
                                                                </optgroup>
                                                                <optgroup label="Other Postgraduate Specialization">
                                                                    <option value="Other Postgraduate" <?php echo isSelected('Other Postgraduate', $savedQualifications); ?>>Other Postgraduate</option>
                                                                </optgroup>
                                                                <optgroup label="Any Doctorate">
                                                                    <option value="Any Doctorate - Any Specialization" <?php echo isSelected('Any Doctorate - Any Specialization', $savedQualifications); ?>>Any Doctorate- Any Specialization</option>
                                                                </optgroup>
                                                                <optgroup label="Ph.D Specialization">
                                                                    <option value="Ph.D - Advertising/Mass Communication" <?php echo isSelected('Ph.D - Advertising/Mass Communication', $savedQualifications); ?>>Ph.D - Advertising/Mass Communication</option>
                                                                    <option value="Ph.D - Agriculture" <?php echo isSelected('Ph.D - Agriculture', $savedQualifications); ?>>Ph.D - Agriculture</option>
                                                                    <option value="Ph.D - Anthropology" <?php echo isSelected('Ph.D - Anthropology', $savedQualifications); ?>>Ph.D - Anthropology</option>
                                                                    <option value="Ph.D - Architecture" <?php echo isSelected('Ph.D - Architecture', $savedQualifications); ?>>Ph.D - Architecture</option>
                                                                    <option value="Ph.D - Arts &amp; Humanities" <?php echo isSelected('Ph.D - Arts &amp; Humanities', $savedQualifications); ?>>Ph.D - Arts &amp; Humanities</option>
                                                                    <option value="Ph.D - Automobile" <?php echo isSelected('Ph.D - Automobile', $savedQualifications); ?>>Ph.D - Automobile</option>
                                                                    <option value="Ph.D - Astrophysics" <?php echo isSelected('Ph.D - Astrophysics', $savedQualifications); ?>>Ph.D - Astrophysics</option>
                                                                    <option value="Ph.D - Aviation" <?php echo isSelected('Ph.D - Aviation', $savedQualifications); ?>>Ph.D - Aviation</option>
                                                                    <option value="Ph.D - Biophysics" <?php echo isSelected('Ph.D - Biophysics', $savedQualifications); ?>>Ph.D - Biophysics</option>
                                                                    <option value="Ph.D - Botany" <?php echo isSelected('Ph.D - Botany', $savedQualifications); ?>>Ph.D - Botany</option>
                                                                    <option value="Ph.D - Bio-Chemistry/Bio-Technology" <?php echo isSelected('Ph.D - Bio-Chemistry/Bio-Technology', $savedQualifications); ?>>Ph.D - Bio-Chemistry/Bio-Technology</option>
                                                                    <option value="Ph.D - Biomedical" <?php echo isSelected('Ph.D - Biomedical', $savedQualifications); ?>>Ph.D - Biomedical</option>
                                                                    <option value="Ph.D - Biotechnology" <?php echo isSelected('Ph.D - Biotechnology', $savedQualifications); ?>>Ph.D - Biotechnology</option>
                                                                    <option value="Ph.D - Ceramics" <?php echo isSelected('Ph.D - Ceramics', $savedQualifications); ?>>Ph.D - Ceramics</option>
                                                                    <option value="Ph.D - Chemical" <?php echo isSelected('Ph.D - Chemical', $savedQualifications); ?>>Ph.D - Chemical</option>
                                                                    <option value="Ph.D - Chemistry" <?php echo isSelected('Ph.D - Chemistry', $savedQualifications); ?>>Ph.D - Chemistry</option>
                                                                    <option value="Ph.D - Civil" <?php echo isSelected('Ph.D - Civil', $savedQualifications); ?>>Ph.D - Civil</option>
                                                                    <option value="Ph.D - Commerce" <?php echo isSelected('Ph.D - Commerce', $savedQualifications); ?>>Ph.D - Commerce</option>
                                                                    <option value="Ph.D - Communication" <?php echo isSelected('Ph.D - Communication', $savedQualifications); ?>>Ph.D - Communication</option>
                                                                    <option value="Ph.D - Computers" <?php echo isSelected('Ph.D - Computers', $savedQualifications); ?>>Ph.D - Computers</option>
                                                                    <option value="Ph.D - Dairy Technology" <?php echo isSelected('Ph.D - Dairy Technology', $savedQualifications); ?>>Ph.D - Dairy Technology</option>
                                                                    <option value="Ph.D - Dermatology" <?php echo isSelected('Ph.D - Dermatology', $savedQualifications); ?>>Ph.D - Dermatology</option>
                                                                    <option value="Ph.D - Economics" <?php echo isSelected('Ph.D - Economics', $savedQualifications); ?>>Ph.D - Economics</option>
                                                                    <option value="Ph.D - Electrical" <?php echo isSelected('Ph.D - Electrical', $savedQualifications); ?>>Ph.D - Electrical</option>
                                                                    <option value="Ph.D - Electronics/Telecommunication" <?php echo isSelected('Ph.D - Electronics/Telecommunication', $savedQualifications); ?>>Ph.D - Electronics/Telecommunication</option>
                                                                    <option value="Ph.D - Energy" <?php echo isSelected('Ph.D - Energy', $savedQualifications); ?>>Ph.D - Energy</option>
                                                                    <option value="Ph.D - ENT" <?php echo isSelected('Ph.D - ENT', $savedQualifications); ?>>Ph.D - ENT</option>
                                                                    <option value="Ph.D - Environmental" <?php echo isSelected('Ph.D - Environmental', $savedQualifications); ?>>Ph.D - Environmental</option>
                                                                    <option value="Ph.D - Education" <?php echo isSelected('Ph.D - Education', $savedQualifications); ?>>Ph.D - Education</option>
                                                                    <option value="Ph.D - Fashion Designing/Other Designing" <?php echo isSelected('Ph.D - Fashion Designing/Other Designing', $savedQualifications); ?>>Ph.D - Fashion Designing/Other Designing</option>
                                                                    <option value="Ph.D - Film" <?php echo isSelected('Ph.D - Film', $savedQualifications); ?>>Ph.D - Film</option>
                                                                    <option value="Ph.D - Finance" <?php echo isSelected('Ph.D - Finance', $savedQualifications); ?>>Ph.D - Finance</option>
                                                                    <option value="Ph.D - Fine arts" <?php echo isSelected('Ph.D - Fine arts', $savedQualifications); ?>>Ph.D - Fine arts</option>
                                                                    <option value="Ph.D - Food Technology" <?php echo isSelected('Ph.D - Food Technology', $savedQualifications); ?>>Ph.D - Food Technology</option>
                                                                    <option value="Ph.D - Genetics" <?php echo isSelected('Ph.D - Genetics', $savedQualifications); ?>>Ph.D - Genetics</option>
                                                                    <option value="Ph.D - Home Science" <?php echo isSelected('Ph.D - Home Science', $savedQualifications); ?>>Ph.D - Home Science</option>
                                                                    <option value="Ph.D - Hotel Management" <?php echo isSelected('Ph.D - Hotel Management', $savedQualifications); ?>>Ph.D - Hotel Management</option>
                                                                    <option value="Ph.D - History" <?php echo isSelected('Ph.D - History', $savedQualifications); ?>>Ph.D - History</option>
                                                                    <option value="Ph.D - HR/Industrial Relations" <?php echo isSelected('Ph.D - HR/Industrial Relations', $savedQualifications); ?>>Ph.D - HR/Industrial Relations</option>
                                                                    <option value="Ph.D - Immunology" <?php echo isSelected('Ph.D - Immunology', $savedQualifications); ?>>Ph.D - Immunology</option>
                                                                    <option value="Ph.D - International Business" <?php echo isSelected('Ph.D - International Business', $savedQualifications); ?>>Ph.D - International Business</option>
                                                                    <option value="Ph.D - Instrumentation" <?php echo isSelected('Ph.D - Instrumentation', $savedQualifications); ?>>Ph.D - Instrumentation</option>
                                                                    <option value="Ph.D - Journalism" <?php echo isSelected('Ph.D - Journalism', $savedQualifications); ?>>Ph.D - Journalism</option>
                                                                    <option value="Ph.D - Law" <?php echo isSelected('Ph.D - Law', $savedQualifications); ?>>Ph.D - Law</option>
                                                                    <option value="Ph.D - Literature" <?php echo isSelected('Ph.D - Literature', $savedQualifications); ?>>Ph.D - Literature</option>
                                                                    <option value="Ph.D - Linguistics" <?php echo isSelected('Ph.D - Linguistics', $savedQualifications); ?>>Ph.D - Linguistics</option>
                                                                    <option value="Ph.D - Music" <?php echo isSelected('Ph.D - Music', $savedQualifications); ?>>Ph.D - Music</option>
                                                                    <option value="Ph.D - Marine" <?php echo isSelected('Ph.D - Marine', $savedQualifications); ?>>Ph.D - Marine</option>
                                                                    <option value="Ph.D - Marketing" <?php echo isSelected('Ph.D - Marketing', $savedQualifications); ?>>Ph.D - Marketing</option>
                                                                    <option value="Ph.D - Maths" <?php echo isSelected('Ph.D - Maths', $savedQualifications); ?>>Ph.D - Maths</option>
                                                                    <option value="Ph.D - Mechanical" <?php echo isSelected('Ph.D - Mechanical', $savedQualifications); ?>>Ph.D - Mechanical</option>
                                                                    <option value="Ph.D - Medicine" <?php echo isSelected('Ph.D - Medicine', $savedQualifications); ?>>Ph.D - Medicine</option>
                                                                    <option value="Ph.D - Metallurgy" <?php echo isSelected('Ph.D - Metallurgy', $savedQualifications); ?>>Ph.D - Metallurgy</option>
                                                                    <option value="Ph.D - Microbiology" <?php echo isSelected('Ph.D - Microbiology', $savedQualifications); ?>>Ph.D - Microbiology</option>
                                                                    <option value="Ph.D - Mineral" <?php echo isSelected('Ph.D - Mineral', $savedQualifications); ?>>Ph.D - Mineral</option>
                                                                    <option value="Ph.D - Mining" <?php echo isSelected('Ph.D - Mining', $savedQualifications); ?>>Ph.D - Mining</option>
                                                                    <option value="Ph.D - Neonatal" <?php echo isSelected('Ph.D - Neonatal', $savedQualifications); ?>>Ph.D - Neonatal</option>
                                                                    <option value="Ph.D - Nuclear" <?php echo isSelected('Ph.D - Nuclear', $savedQualifications); ?>>Ph.D - Nuclear</option>
                                                                    <option value="Ph.D - Nursing" <?php echo isSelected('Ph.D - Nursing', $savedQualifications); ?>>Ph.D - Nursing</option>
                                                                    <option value="Ph.D - Obstetrics" <?php echo isSelected('Ph.D - Obstetrics', $savedQualifications); ?>>Ph.D - Obstetrics</option>
                                                                    <option value="Ph.D - Paint/Oil" <?php echo isSelected('Ph.D - Paint/Oil', $savedQualifications); ?>>Ph.D - Paint/Oil</option>
                                                                    <option value="Ph.D - Pathology" <?php echo isSelected('Ph.D - Pathology', $savedQualifications); ?>>Ph.D - Pathology</option>
                                                                    <option value="Ph.D - Petroleum" <?php echo isSelected('Ph.D - Petroleum', $savedQualifications); ?>>Ph.D - Petroleum</option>
                                                                    <option value="Ph.D - Pediatrics" <?php echo isSelected('Ph.D - Pediatrics', $savedQualifications); ?>>Ph.D - Pediatrics</option>
                                                                    <option value="Ph.D - Pharmacy" <?php echo isSelected('Ph.D - Pharmacy', $savedQualifications); ?>>Ph.D - Pharmacy</option>
                                                                    <option value="Ph.D - Philosophy" <?php echo isSelected('Ph.D - Philosophy', $savedQualifications); ?>>Ph.D - Philosophy</option>
                                                                    <option value="Ph.D - Physical Education" <?php echo isSelected('Ph.D - Physical Education', $savedQualifications); ?>>Ph.D - Physical Education</option>
                                                                    <option value="Ph.D - Physics" <?php echo isSelected('Ph.D - Physics', $savedQualifications); ?>>Ph.D - Physics</option>
                                                                    <option value="Ph.D - Plastics" <?php echo isSelected('Ph.D - Plastics', $savedQualifications); ?>>Ph.D - Plastics</option>
                                                                    <option value="Ph.D - Political Science" <?php echo isSelected('Ph.D - Political Science', $savedQualifications); ?>>Ph.D - Political Science</option>
                                                                    <option value="Ph.D - Production/Industrial" <?php echo isSelected('Ph.D - Production/Industrial', $savedQualifications); ?>>Ph.D - Production/Industrial</option>
                                                                    <option value="Ph.D - Psychiatry" <?php echo isSelected('Ph.D - Psychiatry', $savedQualifications); ?>>Ph.D - Psychiatry</option>
                                                                    <option value="Ph.D - Psychology" <?php echo isSelected('Ph.D - Psychology', $savedQualifications); ?>>Ph.D - Psychology</option>
                                                                    <option value="Ph.D - Radiology" <?php echo isSelected('Ph.D - Radiology', $savedQualifications); ?>>Ph.D - Radiology</option>
                                                                    <option value="Ph.D - Rheumatology" <?php echo isSelected('Ph.D - Rheumatology', $savedQualifications); ?>>Ph.D - Rheumatology</option>
                                                                    <option value="Ph.D - Sanskrit" <?php echo isSelected('Ph.D - Sanskrit', $savedQualifications); ?>>Ph.D - Sanskrit</option>
                                                                    <option value="Ph.D - Sociology" <?php echo isSelected('Ph.D - Sociology', $savedQualifications); ?>>Ph.D - Sociology</option>
                                                                    <option value="Ph.D - Special Education" <?php echo isSelected('Ph.D - Special Education', $savedQualifications); ?>>Ph.D - Special Education</option>
                                                                    <option value="Ph.D - Statistics" <?php echo isSelected('Ph.D - Statistics', $savedQualifications); ?>>Ph.D - Statistics</option>
                                                                    <option value="Ph.D - Systems" <?php echo isSelected('Ph.D - Systems', $savedQualifications); ?>>Ph.D - Systems</option>
                                                                    <option value="Ph.D - Textile" <?php echo isSelected('Ph.D - Textile', $savedQualifications); ?>>Ph.D - Textile</option>
                                                                    <option value="Ph.D - Vocational Courses" <?php echo isSelected('Ph.D - Vocational Courses', $savedQualifications); ?>>Ph.D - Vocational Courses</option>
                                                                    <option value="Ph.D - Other Arts" <?php echo isSelected('Ph.D - Other Arts', $savedQualifications); ?>>Ph.D - Other Arts</option>
                                                                    <option value="Ph.D - Other Doctorate" <?php echo isSelected('Ph.D - Other Doctorate', $savedQualifications); ?>>Ph.D - Other Doctorate</option>
                                                                    <option value="Ph.D - Other Engineering" <?php echo isSelected('Ph.D - Other Engineering', $savedQualifications); ?>>Ph.D - Other Engineering</option>
                                                                    <option value="Ph.D - Other Management" <?php echo isSelected('Ph.D - Other Management', $savedQualifications); ?>>Ph.D - Other Management</option>
                                                                    <option value="Ph.D - Other Science" <?php echo isSelected('Ph.D - Other Science', $savedQualifications); ?>>Ph.D - Other Science</option>
                                                                    <option value="Ph.D - Zoology" <?php echo isSelected('Ph.D - Zoology', $savedQualifications); ?>>Ph.D - Zoology</option>
                                                                    <option value="Ph.D - Other" <?php echo isSelected('Ph.D - Other', $savedQualifications); ?>>Ph.D - Other</option>
                                                                </optgroup>
                                                                <optgroup label="M.Phil. Specialization">
                                                                    <option value="M.Phil. - Advertising/Mass Communication" <?php echo isSelected('M.Phil. - Advertising/Mass Communication', $savedQualifications); ?>>M.Phil. - Advertising/Mass Communication</option>
                                                                    <option value="M.Phil. - Agriculture" <?php echo isSelected('M.Phil. - Agriculture', $savedQualifications); ?>>M.Phil. - Agriculture</option>
                                                                    <option value="M.Phil. - Anthropology" <?php echo isSelected('M.Phil. - Anthropology', $savedQualifications); ?>>M.Phil. - Anthropology</option>
                                                                    <option value="M.Phil. - Architecture" <?php echo isSelected('M.Phil. - Architecture', $savedQualifications); ?>>M.Phil. - Architecture</option>
                                                                    <option value="M.Phil. - Arts &amp; Humanities" <?php echo isSelected('M.Phil. - Arts &amp; Humanities', $savedQualifications); ?>>M.Phil. - Arts &amp; Humanities</option>
                                                                    <option value="M.Phil. - Automobile" <?php echo isSelected('M.Phil. - Automobile', $savedQualifications); ?>>M.Phil. - Automobile</option>
                                                                    <option value="M.Phil. - Astrophysics" <?php echo isSelected('M.Phil. - Astrophysics', $savedQualifications); ?>>M.Phil. - Astrophysics</option>
                                                                    <option value="M.Phil. - Aviation" <?php echo isSelected('M.Phil. - Aviation', $savedQualifications); ?>>M.Phil. - Aviation</option>
                                                                    <option value="M.Phil. - Biophysics" <?php echo isSelected('M.Phil. - Biophysics', $savedQualifications); ?>>M.Phil. - Biophysics</option>
                                                                    <option value="M.Phil. - Botany" <?php echo isSelected('M.Phil. - Botany', $savedQualifications); ?>>M.Phil. - Botany</option>
                                                                    <option value="M.Phil. - Bio-Chemistry/Bio-Technology" <?php echo isSelected('M.Phil. - Bio-Chemistry/Bio-Technology', $savedQualifications); ?>>M.Phil. - Bio-Chemistry/Bio-Technology</option>
                                                                    <option value="M.Phil. - Biomedical" <?php echo isSelected('M.Phil. - Biomedical', $savedQualifications); ?>>M.Phil. - Biomedical</option>
                                                                    <option value="M.Phil. - Biotechnology" <?php echo isSelected('M.Phil. - Biotechnology', $savedQualifications); ?>>M.Phil. - Biotechnology</option>
                                                                    <option value="M.Phil. - Ceramics" <?php echo isSelected('M.Phil. - Ceramics', $savedQualifications); ?>>M.Phil. - Ceramics</option>
                                                                    <option value="M.Phil. - Chemical" <?php echo isSelected('M.Phil. - Chemical', $savedQualifications); ?>>M.Phil. - Chemical</option>
                                                                    <option value="M.Phil. - Chemistry" <?php echo isSelected('M.Phil. - Chemistry', $savedQualifications); ?>>M.Phil. - Chemistry</option>
                                                                    <option value="M.Phil. - Civil" <?php echo isSelected('M.Phil. - Civil', $savedQualifications); ?>>M.Phil. - Civil</option>
                                                                    <option value="M.Phil. - Commerce" <?php echo isSelected('M.Phil. - Commerce', $savedQualifications); ?>>M.Phil. - Commerce</option>
                                                                    <option value="M.Phil. - Communication" <?php echo isSelected('M.Phil. - Communication', $savedQualifications); ?>>M.Phil. - Communication</option>
                                                                    <option value="M.Phil. - Computers" <?php echo isSelected('M.Phil. - Computers', $savedQualifications); ?>>M.Phil. - Computers</option>
                                                                    <option value="M.Phil. - Dairy Technology" <?php echo isSelected('M.Phil. - Dairy Technology', $savedQualifications); ?>>M.Phil. - Dairy Technology</option>
                                                                    <option value="M.Phil. - Dermatology" <?php echo isSelected('M.Phil. - Dermatology', $savedQualifications); ?>>M.Phil. - Dermatology</option>
                                                                    <option value="M.Phil. - Economics" <?php echo isSelected('M.Phil. - Economics', $savedQualifications); ?>>M.Phil. - Economics</option>
                                                                    <option value="M.Phil. - Electrical" <?php echo isSelected('M.Phil. - Electrical', $savedQualifications); ?>>M.Phil. - Electrical</option>
                                                                    <option value="M.Phil. - Electronics/Telecommunication" <?php echo isSelected('M.Phil. - Electronics/Telecommunication', $savedQualifications); ?>>M.Phil. - Electronics/Telecommunication</option>
                                                                    <option value="M.Phil. - Energy" <?php echo isSelected('M.Phil. - Energy', $savedQualifications); ?>>M.Phil. - Energy</option>
                                                                    <option value="M.Phil. - ENT" <?php echo isSelected('M.Phil. - ENT', $savedQualifications); ?>>M.Phil. - ENT</option>
                                                                    <option value="M.Phil. - Environmental" <?php echo isSelected('M.Phil. - Environmental', $savedQualifications); ?>>M.Phil. - Environmental</option>
                                                                    <option value="M.Phil. - Education" <?php echo isSelected('M.Phil. - Education', $savedQualifications); ?>>M.Phil. - Education</option>
                                                                    <option value="M.Phil. - Fashion Designing/Other Designing" <?php echo isSelected('M.Phil. - Fashion Designing/Other Designing', $savedQualifications); ?>>M.Phil. - Fashion Designing/Other Designing</option>
                                                                    <option value="M.Phil. - Film" <?php echo isSelected('M.Phil. - Film', $savedQualifications); ?>>M.Phil. - Film</option>
                                                                    <option value="M.Phil. - Finance" <?php echo isSelected('M.Phil. - Finance', $savedQualifications); ?>>M.Phil. - Finance</option>
                                                                    <option value="M.Phil. - Fine arts" <?php echo isSelected('M.Phil. - Fine arts', $savedQualifications); ?>>M.Phil. - Fine arts</option>
                                                                    <option value="M.Phil. - Food Technology" <?php echo isSelected('M.Phil. - Food Technology', $savedQualifications); ?>>M.Phil. - Food Technology</option>
                                                                    <option value="M.Phil. - Genetics" <?php echo isSelected('M.Phil. - Genetics', $savedQualifications); ?>>M.Phil. - Genetics</option>
                                                                    <option value="M.Phil. - Home Science" <?php echo isSelected('M.Phil. - Home Science', $savedQualifications); ?>>M.Phil. - Home Science</option>
                                                                    <option value="M.Phil. - Hotel Management" <?php echo isSelected('M.Phil. - Hotel Management', $savedQualifications); ?>>M.Phil. - Hotel Management</option>
                                                                    <option value="M.Phil. - History" <?php echo isSelected('M.Phil. - History', $savedQualifications); ?>>M.Phil. - History</option>
                                                                    <option value="M.Phil. - HR/Industrial Relations" <?php echo isSelected('M.Phil. - HR/Industrial Relations', $savedQualifications); ?>>M.Phil. - HR/Industrial Relations</option>
                                                                    <option value="M.Phil. - Immunology" <?php echo isSelected('M.Phil. - Immunology', $savedQualifications); ?>>M.Phil. - Immunology</option>
                                                                    <option value="M.Phil. - International Business" <?php echo isSelected('M.Phil. - International Business', $savedQualifications); ?>>M.Phil. - International Business</option>
                                                                    <option value="M.Phil. - Instrumentation" <?php echo isSelected('M.Phil. - Instrumentation', $savedQualifications); ?>>M.Phil. - Instrumentation</option>
                                                                    <option value="M.Phil. - Journalism" <?php echo isSelected('M.Phil. - Journalism', $savedQualifications); ?>>M.Phil. - Journalism</option>
                                                                    <option value="M.Phil. - Law" <?php echo isSelected('M.Phil. - Law', $savedQualifications); ?>>M.Phil. - Law</option>
                                                                    <option value="M.Phil. - Literature" <?php echo isSelected('M.Phil. - Literature', $savedQualifications); ?>>M.Phil. - Literature</option>
                                                                    <option value="M.Phil. - Linguistics" <?php echo isSelected('M.Phil. - Linguistics', $savedQualifications); ?>>M.Phil. - Linguistics</option>
                                                                    <option value="M.Phil. - Marine" <?php echo isSelected('M.Phil. - Marine', $savedQualifications); ?>>M.Phil. - Marine</option>
                                                                    <option value="M.Phil. - Marketing" <?php echo isSelected('M.Phil. - Marketing', $savedQualifications); ?>>M.Phil. - Marketing</option>
                                                                    <option value="M.Phil. - Maths" <?php echo isSelected('M.Phil. - Maths', $savedQualifications); ?>>M.Phil. - Maths</option>
                                                                    <option value="M.Phil. - Mechanical" <?php echo isSelected('M.Phil. - Mechanical', $savedQualifications); ?>>M.Phil. - Mechanical</option>
                                                                    <option value="M.Phil. - Medicine" <?php echo isSelected('M.Phil. - Medicine', $savedQualifications); ?>>M.Phil. - Medicine</option>
                                                                    <option value="M.Phil. - Metallurgy" <?php echo isSelected('M.Phil. - Metallurgy', $savedQualifications); ?>>M.Phil. - Metallurgy</option>
                                                                    <option value="M.Phil. - Microbiology" <?php echo isSelected('M.Phil. - Microbiology', $savedQualifications); ?>>M.Phil. - Microbiology</option>
                                                                    <option value="M.Phil. - Mineral" <?php echo isSelected('M.Phil. - Mineral', $savedQualifications); ?>>M.Phil. - Mineral</option>
                                                                    <option value="M.Phil. - Mining" <?php echo isSelected('M.Phil. - Mining', $savedQualifications); ?>>M.Phil. - Mining</option>
                                                                    <option value="M.Phil. - Music" <?php echo isSelected('M.Phil. - Music', $savedQualifications); ?>>M.Phil. - Music</option>
                                                                    <option value="M.Phil. - Neonatal" <?php echo isSelected('M.Phil. - Neonatal', $savedQualifications); ?>>M.Phil. - Neonatal</option>
                                                                    <option value="M.Phil. - Nuclear" <?php echo isSelected('M.Phil. - Nuclear', $savedQualifications); ?>>M.Phil. - Nuclear</option>
                                                                    <option value="M.Phil. - Nursing" <?php echo isSelected('M.Phil. - Nursing', $savedQualifications); ?>>M.Phil. - Nursing</option>
                                                                    <option value="M.Phil. - Obstetrics" <?php echo isSelected('M.Phil. - Obstetrics', $savedQualifications); ?>>M.Phil. - Obstetrics</option>
                                                                    <option value="M.Phil. - Paint/Oil" <?php echo isSelected('M.Phil. - Paint/Oil', $savedQualifications); ?>>M.Phil. - Paint/Oil</option>
                                                                    <option value="M.Phil. - Pathology" <?php echo isSelected('M.Phil. - Pathology', $savedQualifications); ?>>M.Phil. - Pathology</option>
                                                                    <option value="M.Phil. - Petroleum" <?php echo isSelected('M.Phil. - Petroleum', $savedQualifications); ?>>M.Phil. - Petroleum</option>
                                                                    <option value="M.Phil. - Pediatrics" <?php echo isSelected('M.Phil. - Pediatrics', $savedQualifications); ?>>M.Phil. - Pediatrics</option>
                                                                    <option value="M.Phil. - Pharmacy" <?php echo isSelected('M.Phil. - Pharmacy', $savedQualifications); ?>>M.Phil. - Pharmacy</option>
                                                                    <option value="M.Phil. - Philosophy" <?php echo isSelected('M.Phil. - Philosophy', $savedQualifications); ?>>M.Phil. - Philosophy</option>
                                                                    <option value="M.Phil. - Physical Education" <?php echo isSelected('M.Phil. - Physical Education', $savedQualifications); ?>>M.Phil. - Physical Education</option>
                                                                    <option value="M.Phil. - Physics" <?php echo isSelected('M.Phil. - Physics', $savedQualifications); ?>>M.Phil. - Physics</option>
                                                                    <option value="M.Phil. - Plastics" <?php echo isSelected('M.Phil. - Plastics', $savedQualifications); ?>>M.Phil. - Plastics</option>
                                                                    <option value="M.Phil. - Political Science" <?php echo isSelected('M.Phil. - Political Science', $savedQualifications); ?>>M.Phil. - Political Science</option>
                                                                    <option value="M.Phil. - Production/Industrial" <?php echo isSelected('M.Phil. - Production/Industrial', $savedQualifications); ?>>M.Phil. - Production/Industrial</option>
                                                                    <option value="M.Phil. - Psychiatry" <?php echo isSelected('M.Phil. - Psychiatry', $savedQualifications); ?>>M.Phil. - Psychiatry</option>
                                                                    <option value="M.Phil. - Psychology" <?php echo isSelected('M.Phil. - Psychology', $savedQualifications); ?>>M.Phil. - Psychology</option>
                                                                    <option value="M.Phil. - Radiology" <?php echo isSelected('M.Phil. - Radiology', $savedQualifications); ?>>M.Phil. - Radiology</option>
                                                                    <option value="M.Phil. - Rheumatology" <?php echo isSelected('M.Phil. - Rheumatology', $savedQualifications); ?>>M.Phil. - Rheumatology</option>
                                                                    <option value="M.Phil. - Sanskrit" <?php echo isSelected('M.Phil. - Sanskrit', $savedQualifications); ?>>M.Phil. - Sanskrit</option>
                                                                    <option value="M.Phil. - Sociology" <?php echo isSelected('M.Phil. - Sociology', $savedQualifications); ?>>M.Phil. - Sociology</option>
                                                                    <option value="M.Phil. - Special Education" <?php echo isSelected('M.Phil. - Special Education', $savedQualifications); ?>>M.Phil. - Special Education</option>
                                                                    <option value="M.Phil. - Statistics" <?php echo isSelected('M.Phil. - Statistics', $savedQualifications); ?>>M.Phil. - Statistics</option>
                                                                    <option value="M.Phil. - Systems" <?php echo isSelected('M.Phil. - Systems', $savedQualifications); ?>>M.Phil. - Systems</option>
                                                                    <option value="M.Phil. - Textile" <?php echo isSelected('M.Phil. - Textile', $savedQualifications); ?>>M.Phil. - Textile</option>
                                                                    <option value="M.Phil. - Vocational Courses" <?php echo isSelected('M.Phil. - Vocational Courses', $savedQualifications); ?>>M.Phil. - Vocational Courses</option>
                                                                    <option value="M.Phil. - Other Arts" <?php echo isSelected('M.Phil. - Other Arts', $savedQualifications); ?>>M.Phil. - Other Arts</option>
                                                                    <option value="M.Phil. - Other Doctorate" <?php echo isSelected('M.Phil. - Other Doctorate', $savedQualifications); ?>>M.Phil. - Other Doctorate</option>
                                                                    <option value="M.Phil. - Other Engineering" <?php echo isSelected('M.Phil. - Other Engineering', $savedQualifications); ?>>M.Phil. - Other Engineering</option>
                                                                    <option value="M.Phil. - Other Management" <?php echo isSelected('M.Phil. - Other Management', $savedQualifications); ?>>M.Phil. - Other Management</option>
                                                                    <option value="M.Phil. - Other Science" <?php echo isSelected('M.Phil. - Other Science', $savedQualifications); ?>>M.Phil. - Other Science</option>
                                                                    <option value="M.Phil. - Zoology" <?php echo isSelected('M.Phil. - Zoology', $savedQualifications); ?>>M.Phil. - Zoology</option>
                                                                    <option value="M.Phil. - Other" <?php echo isSelected('M.Phil. - Other', $savedQualifications); ?>>M.Phil. - Other</option>
                                                                </optgroup>
                                                                <optgroup label="Other Doctorate Specialization">
                                                                    <option value="Other Doctorate" <?php echo isSelected('Other Doctorate', $savedQualifications); ?>>Other Doctorate</option>
                                                                </optgroup>
                                                                <!-- Continue adding isSelected() to all your options -->
                                                                <!-- You'll need to add <?php echo isSelected('value', $savedQualifications); ?> to each option -->
                                                            </select>
                                                            <small class="help-block">Hold Ctrl/Cmd to select multiple qualifications</small>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="form-group">

                                                <label>Office Address</label>
                                                <input type="text" class="form-control" name="address" value="<?php echo $row['address']; ?>">

                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Languages Known</label>
                                                <select
                                                    class="form-control chosen-select"
                                                    id="lang"
                                                    name="languagesknown[]"
                                                    multiple
                                                    data-placeholder="Select languages">
                                                    <?php
                                                    $sql = "SELECT * FROM languages";
                                                    $result = $conn->query($sql);

                                                    if ($result->num_rows > 0) {
                                                        while ($lang = $result->fetch_assoc()) {

                                                            $selected = in_array($lang['langname'], $selectedLanguages)
                                                                ? "selected"
                                                                : "";

                                                            echo "<option value='{$lang['langname']}' $selected>
                        {$lang['langname']}
                      </option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <span id="error_lang" class="text-danger"></span>
                                            </div>

                                        </div>
                                        <div class="col-md-12 my-2">
                                            <label>Skills</label>
                                            <div class="skills-container">
                                                <div id="skill-tags" class="tags-wrapper"></div>
                                                <input type="text"
    id="jobskill"
    class="skills-input"
    placeholder="Enter skills separated by commas (Ex: PHP, Laravel, React)"
    value="<?php echo htmlspecialchars($row['skills']); ?>">
                                            </div>
                                            <input type="hidden" name="skills" id="hiddenSkills">
                                            <input type="hidden" name="important_skills" id="hiddenImportantSkills">
                                            <div id="jobskill_list" class="skills-dropdown"></div>
                                        </div>




                                        <div class="col-md-12 mt-2">
                                            <div class="form-group">
                                                <div class="form-line">
                                                    <label>No Of Vacancy?</label>
                                                    <input class="form-control" type="number" min="1" name="hire" placeholder="No Of Hire" value="<?php echo $row['hire']; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Job Location</label>
                                                <select class="form-control py-1" name="joblocation">
                                                    <optgroup label="National Location">
                                                        <?php
                                                        $sql = "SELECT * FROM national_loc";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row1 = $result->fetch_assoc()) {
                                                                $sel = ($row1['location'] == $row['joblocation']) ? 'selected' : '';
                                                                echo "<option value='" . $row1['location'] . "' data-id='" . $row1['nati_id'] . "' $sel>" . $row1['location'] . "</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </optgroup>
                                                    <optgroup label="International Location">
                                                        <?php
                                                        $sql = "SELECT * FROM internat_loc";
                                                        $result = $conn->query($sql);
                                                        if ($result->num_rows > 0) {
                                                            while ($row2 = $result->fetch_assoc()) {
                                                                $sel = ($row2['loc'] == $row['joblocation']) ? 'selected' : '';
                                                                echo "<option value='" . $row2['loc'] . "' data-id='" . $row2['inter_id'] . "' $sel>" . $row2['loc'] . "</option>";
                                                                //	echo "<option value='".$row2['loc']."' data-id='".$row2['inter_id']."'>".$row2['loc']."</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </optgroup>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label>Salary Details</label>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <select class="form-control py-2" name="currency">
                                                            <option value="<?php echo $row['currency']; ?>"><?php echo $row['currency']; ?></option>
                                                            <option value="AED">AED</option>
                                                            <option value="Dinar">Dinar</option>
                                                            <option value="Dollar">Dollar</option>
                                                            <option value="Euro">Euro</option>
                                                            <option value="INR">INR</option>
                                                            <option value="Ruble">Ruble</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input class="form-control" type="text" name="min_salary" placeholder="Ex:50000" value="<?php echo $row['min_salary']; ?>">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <div class="form-line">
                                                            <input class="form-control" type="text" name="max_salary" placeholder="Ex:60000" value="<?php echo $row['max_salary']; ?>">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <select class="form-control p-2" name="exp_annum">
                                                            <option value="<?php echo $row['exp_annum']; ?>"><?php echo $row['exp_annum']; ?></option>
                                                            <option value="Per Year">Peryear</option>
                                                            </option>
                                                            <option value="Per Month">Per Month</option>
                                                            <option value="Per Week">Per Week</option>
                                                            <option value="Per Day">Per Day</option>
                                                            <option value="Per Hour">Per Hour</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <label>Experience</label>
                                            <div class="row">
                                                <span class="form-group-addon">From</span>
                                                <div class="col-md-5">
                                                    <div class="form-group">
                                                        <select class="form-control py-1" name="exp_from">
                                                            <option value="<?php echo $row['exp_from']; ?>"><?php echo $row['exp_from']; ?></option>
                                                            <option value="0">0 year</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                            <option value="6">6</option>
                                                            <option value="7">7</option>
                                                            <option value="8">8</option>
                                                            <option value="9">9</option>
                                                            <option value="10">10</option>
                                                            <option value="11">11</option>
                                                            <option value="12">12</option>
                                                            <option value="13">13</option>
                                                            <option value="14">14</option>
                                                            <option value="15">15</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <span class="form-group-addon">To</span>
                                                <div class="col-md-5">
                                                    <div class="form-group">
                                                        <select class="form-control py-1" name="exp_to">
                                                            <option value="<?php echo $row['exp_to']; ?>"><?php echo $row['exp_to']; ?></option>
                                                            <option value="0">0 year</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                            <option value="6">6</option>
                                                            <option value="7">7</option>
                                                            <option value="8">8</option>
                                                            <option value="9">9</option>
                                                            <option value="10">10</option>
                                                            <option value="11">11</option>
                                                            <option value="12">12</option>
                                                            <option value="13">13</option>
                                                            <option value="14">14</option>
                                                            <option value="15">15</option>
                                                            <option value="16">16</option>
                                                            <option value="17">17</option>
                                                            <option value="18">18</option>
                                                            <option value="19">19</option>
                                                            <option value="20">20</option>
                                                            <option value="21">21</option>
                                                            <option value="22">22</option>
                                                            <option value="23">23</option>
                                                            <option value="24">24</option>
                                                            <option value="25">25</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Industry Type</label>
                                                <select class="form-control  py-1" name="industrytype">
                                                    <option value="">Select</option>
                                                    <?php
                                                    $sql = "SELECT * FROM industry";
                                                    $result = $conn->query($sql);
                                                    if ($result->num_rows > 0) {
                                                        while ($row2 = $result->fetch_assoc()) {
                                                            $sel = ($row2['industryname'] == $row['industrytype']) ? 'selected' : '';
                                                            echo "<option value='" . $row2['industryname'] . "' data-id='" . $row2['indusid'] . "' $sel>" . $row2['industryname'] . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Job Type</label>
                                                <select class="form-control py-1" name="jobtype">
                                                    <option value="FullTime" <?php echo ($row['jobtype'] == 'FullTime') ? 'selected' : ''; ?>>Full Time</option>
                                                    <option value="PartTime" <?php echo ($row['jobtype'] == 'PartTime') ? 'selected' : ''; ?>>Part Time</option>
                                                    <option value="FreeLancer" <?php echo ($row['jobtype'] == 'FreeLancer') ? 'selected' : ''; ?>>Free Lancer</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Funtional Area</label>
                                                <select class="form-control py-1" name="fun_area">
                                                    <option value="">Select</option>
                                                    <?php
                                                    $sql = "SELECT * FROM fun_area";
                                                    $result = $conn->query($sql);
                                                    if ($result->num_rows > 0) {
                                                        while ($row3 = $result->fetch_assoc()) {
                                                            $sel = ($row3['fun_area'] == $row['fun_area']) ? 'selected' : '';
                                                            echo "<option value='" . $row3['fun_area'] . "' data-id='" . $row3['fun_id'] . "' $sel>" . $row3['fun_area'] . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Role</label>
                                                <select class="form-control py-1" name="role">
                                                    <option value="">Select</option>
                                                    <?php
                                                    $sql = "SELECT * FROM role_accounts";
                                                    $result = $conn->query($sql);
                                                    if ($result->num_rows > 0) {
                                                        while ($row4 = $result->fetch_assoc()) {
                                                            $sel = ($row4['accountlist'] == $row['role']) ? 'selected' : '';
                                                            echo "<option value='" . $row4['accountlist'] . "' data-id='" . $row4['id_acc'] . "' $sel>" . $row4['accountlist'] . "</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="text-right">
                                                    <button class="btn btn-danger" onclick="javascript:history.back();return false;" type="cancel">CANCEL</button>
                                                    <button class="btn btn-primary" name="submit" type="submit">UPDATE</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-3 sidebar">
                    <div class="single-slidebar">
                        <h3>Top rated candidates</h3>
                        <div class="active-relatedjob-carusel">
                            <?php
                                    $sql = "SELECT * FROM users";
                                    $result = $conn->query($sql);
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                            ?>
                                    <div class="single-rated">
                                        <h4 style="font-size:14px;"><?php $a = $row['firstname'];
                                                                    echo $foo = ucwords($a); ?></h4>
                                        <p style="font-size:12px;margin-bottom: 0rem;"><?php $a = $row['designation'];
                                                                                        echo $foo = strtoupper($a); ?></p>
                                        <p style="font-size:12px;margin-bottom: 0rem;">Skills: <?php echo $row['skills']; ?></p>
                                        <p style="font-size:12px;margin-bottom: 0rem;">Location: <?php $a = $row['loc'];
                                                                                                    echo $foo = ucwords($a); ?> </p>
                                        <p style="font-size:14px;margin-bottom: 0rem;">Exp:</span> <?php echo $row['exp']; ?></p>
                                        <center><a href="view-candidate.php?id=<?php echo $row['id_user']; ?>" class="btns text-uppercase">View Candidate</a></center>
                                    </div>
                            <?php
                                        }
                                    }
                            ?>

                        </div>
                    </div>


                    <div class="single-slidebar">
                        <h2>Top Employers</h2>
                        <div class="blog-list">
                            <div class="single-blog">
                                <ul>
                                    <li>
                                        <center><a href="https://secuero.in/">
                                                <img src="../img/securo.gif" width="120">
                                            </a></center>
                                    </li>
                                    <li>
                                        <center><a href="http://rimplasia.com/">
                                                <img src="../img/rimpl.gif" width="120">
                                            </a></center>
                                    </li>

                                    <li>
                                        <center><a href="https://www.dawninfosystem.com/">
                                                <img src="../img/dawn.gif" width="120"></a></center>
                                    </li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
                                }
                            }
?>
</div>
    </section>
    <!-- End contact-page Area -->

    <!-- start footer Area -->
    <footer class="nb-footer wow fadeInUp">
        <?php include "footer.php"; ?>
    </footer>
    <!-- End footer Area -->

    <script src="js/vendor/jquery-2.2.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="js/vendor/bootstrap.min.js"></script>
    <script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBhOdIF3Y9382fqJYt5I_sswSrEw5eihAA"></script>
    <script src="js/easing.min.js"></script>
    <script src="js/hoverIntent.js"></script>
    <script src="js/superfish.min.js"></script>
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/parallax.min.js"></script>
    <script src="js/mail-script.js"></script>
    <script src="js/main.js"></script>
    <script src="js/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>
    <script src="js/multiselect/jquery.multiselect.js"></script>
    <script src="js/typeahead.js"></script>
    <script>
        $(document).ready(function() {
            $flag = 1;
            $('#jobtitle').keyup(function() {
                var query = $(this).val();

                if (query != '') {
                    $.ajax({
                        url: "Jobtitlemaster.php",
                        method: "POST",
                        data: {
                            query: query
                        },
                        success: function(data) {
                            var list = JSON.parse(data);

                            var html = '<ul class="list-group">';
                            list.forEach(function(item) {
                                html += '<li class="list-group-item title-item">' + item + '</li>';
                            });
                            html += '</ul>';

                            $('#jobtitle_list').html(html).fadeIn();
                        }
                    });
                }
            });
            $(document).on('click', '.title-item', function() {
                $('#jobtitle').val($(this).text());
                $('#jobtitle_list').fadeOut();
            });
        })

        $('#jobskill').keyup(function() {

            var jobTitle = $('#jobtitle').val(); // ✅ Get job title value
            var skillText = $(this).val(); // (optional) typed skill text

            if (jobTitle != '') {
                $.ajax({
                    url: "get_job_masterskills.php",
                    method: "POST",
                    data: {
                        query: jobTitle, // ✅ Send job title
                    },
                    success: function(data) {
                        var list = JSON.parse(data);

                        var html = '<ul class="list-group">';
                        list.forEach(function(item) {
                            html += '<li class="list-group-item skill-item">' + item + '</li>';
                        });
                        html += '</ul>';

                        $('#jobskill_list').html(html).fadeIn();
                    }
                });
            } else {
                $('#jobskill_list').fadeOut();
            }
        });

        $(document).on('click', '.skill-item', function() {
            // $('#jobskill').val($(this).text());
            $('#jobskill_list').fadeOut();
        });
      var skillsArray = [];
var importantSkills = [];

// ✅ Pre-load existing skills from the input field on page load
$(document).ready(function() {
    var existingSkills = $('#jobskill').val();
    if (existingSkills && existingSkills.trim() !== '') {
        var skills = existingSkills.split(',');
        skills.forEach(function(skill) {
            skill = skill.trim();
            if (skill !== '') {
                addSkill(skill);
            }
        });
        // Clear the visible input after loading into tags
        $('#jobskill').val('');
    }
});
        // Skill click from dropdown
        $(document).on('click', '.skill-item', function() {

            var skill = $(this).text().trim();
            addSkill(skill);

            $('#jobskill').val('');
            $('#jobskill_list').fadeOut();
        });

        // Skill add via Enter key
        $('#jobskill').on('keydown', function(e) {

            if (e.key === "Enter") {
                e.preventDefault();

                var skill = $(this).val().trim();
                addSkill(skill);

                $(this).val('');
                $('#jobskill_list').fadeOut();
            }
        });


        // Common function to add skill
        function addSkill(skill) {

            if (skill !== '' && !skillsArray.includes(skill)) {

                skillsArray.push(skill);

                $('#skill-tags').append(
                    '<div class="skill-tag" data-skill="' + skill + '">' +
                    skill +
                    '<span class="important-star" data-skill="' + skill + '">&#9734;</span>' +
                    '<span class="remove-skill">&times;</span>' +
                    '</div>'
                );

                updateHiddenInput();
            }
        }


        // ⭐ Important Star Click (NO AJAX NOW)
        $(document).on('click', '.important-star', function() {

            var skill = $(this).data('skill');
            var star = $(this);

            if (importantSkills.includes(skill)) {

                importantSkills = importantSkills.filter(s => s !== skill);
                star.html('&#9734;').removeClass('active'); // empty star

            } else {

                if (importantSkills.length >= 5) {
                    alert("Maximum 5 important skills only allowed");
                    return;
                }

                importantSkills.push(skill);
                star.html('&#9733;').addClass('active'); // filled star
            }

            updateHiddenInput();
        });


        // Remove skill completely
        $(document).on('click', '.remove-skill', function() {

            var parent = $(this).closest('.skill-tag');
            var skill = parent.data('skill');

            skillsArray = skillsArray.filter(s => s !== skill);
            importantSkills = importantSkills.filter(s => s !== skill);

            parent.remove();
            updateHiddenInput();
        });


        // Update hidden inputs
        function updateHiddenInput() {
            $('#hiddenSkills').val(skillsArray.join(','));
            $('#hiddenImportantSkills').val(importantSkills.join(','));
        }
    </script>
    <script>
        $("#testInput").tagsinput({
            maxTags: 7
        });
    </script>
    <script>
        $("#functional").on("change", function() {
            var id = $(this).find(':selected').attr("data-id");
            $("#role").find('option:not(:first)').remove();
            if (id != '') {
                $.post("../accounts.php", {
                    id: id
                }).done(function(data) {
                    $("#role").append(data);
                });
                $('#accDiv').show();
            } else {
                $('#accDiv').hide();
            }
        });
    </script>
    <script language="JavaScript" type="text/javascript">
        function checkDelete() {
            return confirm('Are you sure you want to Logout?');
        }
    </script>
    <script language="JavaScript" type="text/javascript">
        function checkDelete1() {
            return confirm('Are you looking for more DataBase!!!,  Please Mail us to dataservice@udhyog.com');

        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.8.7/chosen.jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize chosen select
            $(".chosen-select").chosen({
                width: "100%",
                placeholder_text_multiple: "Select qualifications...",
                search_contains: true
            });

            // Pre-select dropdown values if they exist
            <?php if (!empty($savedQualifications)): ?>
                $('#langOpt2').val(<?php echo json_encode($savedQualifications); ?>).trigger('chosen:updated');
            <?php endif; ?>
        });
    </script>
    <!-- Modern UI Interactions -->
    <script src="../js/modern-ui-interactions.js"></script>
    <script src="js/credits-widget.js"></script>


    <script>
        $(document).ready(function() {
            if ($(window).width() < 768) {
                $('.menu-has-children > a').on('click', function(e) {
                    e.preventDefault();

                    var parent = $(this).parent();

                    parent.toggleClass('active');
                    parent.children('ul').slideToggle(300);

                    // Close other open menus
                    parent.siblings('.menu-has-children').removeClass('active')
                        .children('ul').slideUp(300);
                });
            }
        });
    </script>
</body>

</html>
