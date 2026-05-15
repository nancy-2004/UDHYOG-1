<?php
session_start();
require_once("db.php");

?>

<?php
function timeAgo($datetime, $job_status)
{

    // If job inactive
    if ($job_status != 0) {
        return [
            "text" => "Inactive",
            "class" => "inactive"
        ];
    }

    if (!$datetime) {
        return [
            "text" => "Active",
            "class" => "active"
        ];
    }

    $created = new DateTime($datetime, new DateTimeZone("Asia/Kolkata"));
    $now = new DateTime("now", new DateTimeZone("Asia/Kolkata"));

    $diff = $now->getTimestamp() - $created->getTimestamp();

    if ($diff < 60) {
        $text = "Just now";
    } else {

        $minutes = floor($diff / 60);

        if ($minutes < 60) {
            $text = $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago";
        } else {

            $hours = floor($minutes / 60);

            if ($hours < 24) {
                $text = $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
            } else {

                $days = floor($hours / 24);

                if ($days < 30) {
                    $text = $days . " day" . ($days > 1 ? "s" : "") . " ago";
                } else {

                    $months = floor($days / 30);

                    if ($months < 12) {
                        $text = $months . " month" . ($months > 1 ? "s" : "") . " ago";
                    } else {

                        $years = floor($months / 12);
                        $text = $years . " year" . ($years > 1 ? "s" : "") . " ago";
                    }
                }
            }
        }
    }

    return [
        "text" => "Posted $text - Active",
        "class" => $job_status == 1 ? "active" : "old"
    ];
}


?>
<html>

<head></head>

<style>
    /* Modern styling for search results */
    a:hover {
        text-decoration: none;
    }

    .center-block1 {
        display: block;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        padding: 15px;
        background: #f9fafb;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .center-block1:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .center-block {
        display: block;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    .company-logo img {
        display: block;
        border: 1px solid #e5e7eb;
        margin-bottom: 15px;
        border-radius: 4px;
    }

    .company-logo1 img {
        height: auto;
        max-height: 96px;
        width: 60%;
        object-fit: contain;
    }

    .company-logo img {
        height: 55px;
        width: 100%;
        object-fit: cover;
    }

    a.center-block1 {
        font-size: 16px;
        color: #1f2937;
        text-transform: capitalize;
        font-weight: 700;
    }

    .section-headers h2 {
        font-size: 18px;
        color: #00c0ef;
        font-weight: 700;
        position: relative;
        text-shadow: none;
    }

    .section-header {
        margin-bottom: 0px !important;
    }

    /* Job listing cards */
    .companies {
        margin-bottom: 15px;
    }

    .company-list {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 2px solid #f0f0f0;
    }

    .company-list:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.15);
        transform: translateY(-4px);
        border-color: #00c0ef;
    }

    .company-content h3 {
        color: #1f2937;
        margin-bottom: 10px;
    }

    .company-content h3 a {
        color: #00c0ef;
        transition: all 0.3s ease;
    }

    .company-content h3 a:hover {
        color: #0099cc;
    }

    .full-time {
        background: linear-gradient(135deg, #00c0ef 0%, #0099cc 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-left: 10px;
    }

    .company-name,
    .company-location,
    .package {
        display: inline-block;
        margin-right: 15px;
        color: #6b7280;
        font-size: 14px;
    }

    .company-name i,
    .company-location i,
    .package i {
        margin-right: 5px;
        color: #00c0ef;
    }

    /* Clickable card styles */
    .card-body[onclick] {
        transition: all 0.3s ease;
    }

    .card-body[onclick]:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
    }

    .card.hover-lift:has(.card-body[onclick]):hover {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .job-type {
        display: inline-block;
        padding: 4px 10px;
        background: #e8f7fb;
        color: #00c0ef;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .job-meta.active {
        color: #00c0ef;
        /* green */
    }

    .job-meta.inactive {
        color: #dc3545;
        /* red */
    }

    .posted-time.active {
        color: #28a745;
        /* Green */
    }

    .posted-time.inactive {
        color: #dc3545;
        /* Red */
    }

    .posted-time {
        font-family: Calibri, sans-serif;
        font-size: 12px;
        font-weight: 600;
        /* margin-top: 8px; */
    }


    /* Responsive */
    @media (max-width: 767px) {
        .company-list {
            padding: 15px;
        }

        .company-logo1 img {
            max-height: 80px;
        }
    }

    @media (max-width: 767px) {
        .job-type {
            margin-top: 6px;
        }
    }
    #recent_jobs {
    scroll-margin-top: 80px;
}
.popular-card .company-logo img {
    display: none;
}

.popular-card .company-logo {
    border: none !important;
    box-shadow: none !important;
    padding: 0 !important;
    margin: 0 !important;
}
/* ── Job card layout ── */
.job-title {
    color: #00c0ef;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    font-size: 15px;
    text-transform: uppercase;
}

.job-title:hover { text-decoration: underline; }

.jobcard { position: relative; }

.jobcard h4 { position: relative; }

.jobcard h4::after {
    content: '';
    position: absolute;
    bottom: 10px;
    width: 60px;
    height: 1px;
    background: linear-gradient(90deg, #00c0ef 0%, #0099cc 100%);
    border-radius: 2px;
}

.jobcard.inactive {
    background: #f2f2f2;
    opacity: 0.85;
}

.posted-time.active { color: #28a745; }
.posted-time.inactive { color: #dc3545; }

/* ── Mobile ── */
@media (max-width: 767px) {

    /* Title row: title left, badge right */
  /* Title row: title left, badge right */
.d-flex.flex-column.flex-md-row {
    flex-direction: row !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
}
    .jobcard {
        flex: 1 !important;
        min-width: 0 !important;
    }

    .jobcard h4 { margin-bottom: 4px !important; }

    /* Badge to the right */
    .job-type {
        margin-top: 0 !important;
        margin-left: 10px !important;
        flex-shrink: 0 !important;
        align-self: flex-start !important;
        white-space: nowrap !important;
    }

    /* Meta items left aligned */
    .job-meta {
        text-align: left !important;
        display: block !important;
        margin-top: 6px !important;
    }

    .job-meta-item {
        display: block !important;
        text-align: left !important;
        margin-bottom: 4px !important;
        font-size: 13px !important;
        line-height: 1.6 !important;
    }

    .job-meta-item b { font-size: 13px !important; }

    /* Last row: salary left, posted time right */
    .d-flex.flex-column.flex-md-row:last-of-type {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
        margin-top: 6px !important;
    }

    /* Posted time pill to the right */
    .posted-time {
        display: inline-block !important;
        width: auto !important;
        padding: 3px 8px !important;
        border-radius: 12px !important;
        font-size: 10px !important;
        font-weight: 600 !important;
        background: transparent !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        margin-left: 10px !important;
        margin-top: 0 !important;
    }
}


</style>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 ">
                <center>
                    <h4>OUR TOP BRANDS</h4>
                </center>
     <?php
    $brands = [
        [
            "img"  => "img/image1.png",
            "url"  => "https://www.rimplasia.com/",
            "name" => "Rimplasia",
            "services" => [
                ["label" => "Operation & Maintenance",   "link" => "https://www.rimplasia.com/operation&maintenance.php"],
                ["label" => "Facility Management",       "link" => "https://www.rimplasia.com/facilitymanagement.php"],
                ["label" => "Environmental Management",  "link" => "https://www.rimplasia.com/environmentmanagement.php"],
                ["label" => "Property Management",       "link" => "https://www.rimplasia.com/propertymanagement.php"],
                ["label" => "Turnkey Projects",          "link" => "https://www.rimplasia.com/engineeringservices.php"],
                ["label" => "Shutdown Jobs",             "link" => "https://www.rimplasia.com/shutdownjobs.php"],
            ]
        ],
        [
            "img"  => "img/image2.png",
            "url"  => "http://www.dawngroups.com/",
            "name" => "Dawn Groups",
            "services" => [
                ["label" => "Project Management",   "link" => "http://www.dawngroups.com/"],
                ["label" => "Business Consultancy", "link" => "http://www.dawngroups.com/"],
                ["label" => "Recruitment",          "link" => "http://www.dawngroups.com/"],
            ]
        ],
        [
            "img"  => "img/image3.png",
            "url"  => "https://www.secuero.in/",
            "name" => "Secuero",
            "services" => [
                ["label" => "Security Services",         "link" => "https://www.secuero.in/"],
                ["label" => "Security Services for Bouncer", "link" => "https://www.secuero.in/"],
                ["label" => "Manned Guarding",           "link" => "https://www.secuero.in/"],
                ["label" => "Facility Management",       "link" => "https://www.secuero.in/"],
                ["label" => "Safety & Security Training","link" => "https://www.secuero.in/"],
            ]
        ],
        [
            "img"  => "img/image4.png",
            "url"  => "http://www.bootsindia.com/",
            "name" => "Boots India",
            "services" => [
                ["label" => "Safety Shoes",    "link" => "http://www.bootsindia.com/"],
                ["label" => "Casual Shoes",    "link" => "http://www.bootsindia.com/"],
                ["label" => "Executive Shoes", "link" => "http://www.bootsindia.com/"],
            ]
        ],
    ];

    foreach ($brands as $index => $brand) { ?>
        <div class="card hover-lift brand-flip-card" data-index="<?php echo $index; ?>" style="margin-bottom: 15px; min-height: 90px;">
            <div class="card-body" style="padding: 12px 15px;">

                <!-- LOGO SIDE -->
                <div class="brand-logo-side" style="text-align: center;">
                    <a target="_blank" href="<?php echo $brand['url']; ?>">
                        <img src="<?php echo $brand['img']; ?>" style="max-width:100%; max-height:70px; object-fit:contain;">
                    </a>
                </div>

                <!-- SERVICES SIDE -->
                <div class="brand-services-side" style="display:none;">
                    <p style="font-size:12px; font-weight:700; color:#37a1f5; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.5px;">
                    </p>
                    <?php foreach ($brand['services'] as $service) { ?>
                        <div style="margin-bottom:3px;">
                            <a href="<?php echo $service['link']; ?>" target="_blank"
                           style="font-size:16px; font-weight:700; text-transform:uppercase; color:#00c0ef; text-decoration:none; display:flex; align-items:center; gap:5px;">
                                <?php echo $service['label']; ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>

            </div>
        </div>
    <?php } ?>

    <br><br>

    <!-- Employer's of the Day continues below... -->
				<div class="section-headers">
					<center>
						<h2>Employer's of the Day</h2>
					</center>
				</div>
				<?php
				$sql = "SELECT * FROM company WHERE active='1' ORDER BY id_company DESC LIMIT 0,10 ";
				$result = $conn->query($sql);
				if ($result->num_rows > 0) {
					while ($row = $result->fetch_assoc()) {
				?>
						<div class="card hover-lift" style="margin-bottom: 15px;">
							<div class="card-body" style="padding: 15px; text-align: center;">
								<a target="_blank" href="<?php echo $row['website']; ?>" class="center-block1" style="display: block; font-weight: 600; color: #1f2937; text-decoration: none;">
									<?php echo $row['companyname']; ?>
								</a>
							</div>
						</div>
				<?php
					}
				}
				?>


                <div class="section-headers">
                    <center>
                        <h2>Employer of the Day</h2>
                    </center>
                </div>
                <?php
                $sql = "SELECT * FROM company where active='1' ORDER BY id_company DESC LIMIT 0,10";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <div class="card hover-lift" style="margin-bottom: 15px;">
                            <div class="card-body" style="padding: 15px; text-align: center;">
                                <a target="_blank" href="<?php echo $row['website']; ?>" class="center-block1" style="display: block; font-weight: 600; color: #1f2937; text-decoration: none;">
                                    <?php echo $row['companyname']; ?>
                                </a>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>

            </div>
            <div id="recent_jobs" class="col-lg-6 col-sm-12">
                <center>
                    <h4>RECENT JOBS</h4>
                </center>
                <?php
                $limit = 10;

                if (isset($_GET["page"])) {
                    $page = $_GET['page'];
                    //echo $page;
                } else {
                    $page = 1;
                }

                $start_from = ($page - 1) * $limit;

                $conditions = [];

                // ✅ Always show only active jobs
                $conditions[] = "job_status = 0";

                if (!empty($_GET['search'])) {
                    $search = $conn->real_escape_string($_GET['search']);
                    $conditions[] = "jobtitle LIKE '%$search%'";
                }

                if (!empty($_GET['exp'])) {
                    $totalMonths = (int) $_GET['exp'];
                    $expYears = $totalMonths / 12;
                    $conditions[] = "exp_from <= $expYears AND exp_to >= $expYears";
                }

                if (!empty($_GET['loc'])) {
                    $loca = $conn->real_escape_string($_GET['loc']);
                    $conditions[] = "joblocation LIKE '%$loca%'";
                }

                $sql = "SELECT * FROM job_post";

                if (!empty($conditions)) {
                    $sql .= " WHERE " . implode(" AND ", $conditions);
                }
$sql .= " ORDER BY 
GREATEST(
    COALESCE(NULLIF(updationdate, '0000-00-00 00:00:00'), '1970-01-01'),
    COALESCE(createdat, '1970-01-01')
) DESC
LIMIT $start_from, $limit";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $sql1 = "SELECT * FROM company WHERE id_company='$row[id_company]'";
                        $result1 = $conn->query($sql1);
                        if ($result1->num_rows > 0) {
                            while ($row1 = $result1->fetch_assoc()) {
                ?>

                                <div class="card hover-lift" style="margin-bottom: 20px;">
                                    <div style="margin: 8px;" onclick="window.location.href='view-job-post1.php?id=<?php echo $row['id_jobpost']; ?>'" style="cursor: pointer;">
                                        <div class="d-flex flex-column flex-md-row   justify-content-between align-items-center">
                                            <div class="jobcard">
                                                <h4 style="margin-bottom: 10px;">
                                                    <a href="view-job-post1.php?id=<?php echo $row['id_jobpost']; ?>" onclick="event.stopPropagation();" style="color: #00c0ef; text-decoration: none;">
                                                        <?php echo $row['jobtitle']; ?>
                                                    </a>
                                                </h4>
                                            </div>
                                            <div style="font-family: Calibri, sans-serif; font-size: clamp(10px, 1.8vw, 11px); font-weight: bold; text-align: center;" class="text-sm-right">
                                                <span class="full-time"><?php $a = $row['jobtype'];
                                                                        echo $foo = ucfirst($a); ?></span>
                                            </div>

                                        </div>
                                        <div class="job-meta" style="margin-top: 15px;">
                                            <span class="job-meta-item"><i class="fa fa-briefcase"></i> <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?></span>
                                            <span class="job-meta-item"><i class="fa fa-map-marker"></i> <?php echo $row['joblocation']; ?></span>
                                        </div>
                                        <div class="job-meta" style="font-family: Calibri, sans-serif; font-size: clamp(9px, 1.5vw, 10px); text-align: left;margin-top: 8px;">
                                            <span class="job-meta-item"><i class="fa fa-check-circle-o"></i> <?php echo $row['skills']; ?></span>
                                        </div>
                                        <div class="d-flex flex-column flex-md-row align-items-start align-md-center justify-content-between">
                                            <div class="job-meta" style="font-family: Calibri, sans-serif; font-size: clamp(9px, 1.5vw, 10px); text-align: left;">
<span class="job-meta-item">
    <?php
    if ($row['currency'] === 'INR') {
        echo '<i class="fa fa-inr"></i>';
    } elseif ($row['currency'] === 'Dollar') {
        echo '<i class="fa fa-usd"></i>';
    } elseif ($row['currency'] === 'Euro') {
        echo '<i class="fa fa-eur"></i>';
    } else {
        echo '<i class="fa fa-money"></i>';
    }
    ?>

    <b>
        <?php
        $price = number_format($row['min_salary']);
        $price2 = number_format($row['max_salary']);
        echo "$price - $price2 " . $row['exp_annum'];
        ?>
    </b>
</span>
                                            </div>
                                            <div style="font-family: Calibri, sans-serif; font-size: clamp(14px, 2vw, 15px); font-weight: bold; text-align: left; margin-top: 8px;" class="job-meta">
                                                <span class="job-type job-meta">

                                                    <?php
                                                    $displayDate = (!empty($row['updationdate']) && $row['updationdate'] != '0000-00-00 00:00:00')
                                                        ? $row['updationdate']
                                                        : $row['createdat'];

                                                    $timeData = timeAgo($displayDate, $row['job_status']);
                                                    ?>

                                                    <div class="posted-time <?php echo $timeData['class']; ?>">

                                                        <?php if ($timeData['class'] == 'active') { ?>
                                                            <i class="fa fa-clock-o"></i>
                                                        <?php } ?>

                                                        <?php echo $timeData['text']; ?>
                                                    </div>


                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                <?php
                            }
                        }
                    }
                } else {
                    echo "<br>";
                    echo "<br>";
                    echo "<br>";
                    echo '<center><span style="color:red;">No results found !...</span> </center>';
                }

                ?>
            </div>
            <div class="col-lg-3">
                <center>
                    <h4>HOT JOBS</h4>
                </center>


                <?php
                $sql = "SELECT jp.*
        FROM job_post jp
        JOIN (
            SELECT jobtitle, MAX(id_jobpost) as latest_id
            FROM job_post
            WHERE job_status='0'
            GROUP BY jobtitle
            ORDER BY COUNT(*) DESC
            LIMIT 5
        ) popular
        ON jp.id_jobpost = popular.latest_id";

                $result = $conn->query($sql);

                $totaljobs = [];
                while ($row = $result->fetch_assoc()) {
                    $totaljobs[] = $row;
                }

                foreach ($totaljobs as $index => $row) {
                ?>

                    <div class="card hover-lift popular-card" data-index="<?php echo $index; ?>" style="margin-bottom: 15px;">
                        <div class="card-body" style="padding: 15px; text-align: center;">
                            <div class="company-logo">

                                <a href="view-job-post1.php?id=<?php echo urlencode($row['id_jobpost']); ?>" target="_blank">

                                    <p class="jobtitle" style="font-weight:bold; color:black;"></p>

                                    <p class="experience"></p>

                                    <p class="skills" style="word-break: break-word;"></p>

                                </a>

                            </div>
                        </div>
                    </div>

                <?php } ?> <br>
                <div class="section-headers">
                    <center>
                        <h2>Candidate of the Day</h2>
                    </center>
                </div>

                <?php
                $sql = "SELECT * FROM users ORDER BY id_user DESC LIMIT 0,5";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <div class="card hover-lift" style="margin-bottom: 15px;">
                            <div class="card-body" style="padding: 15px;">
                                <p style="font-size: 16px; font-weight: 700; color: #1f2937; margin-bottom: 8px;">
                                    <?php $a = $row['firstname'];
                                    echo $foo = ucwords($a); ?>
                                </p>
                                <p style="font-size: 14px; font-weight: 600; color: #00c0ef; margin-bottom: 10px;">
                                    <?php $a = $row['designation'];
                                    echo $foo = ucwords($a); ?>
                                </p>
                                <div class="job-meta" style="margin-bottom: 8px;">
                                    <span class="job-meta-item" style="font-size: 13px;">
                                        <i class="fa fa-graduation-cap"></i> <?php echo $row['quali']; ?>
                                    </span>
                                </div>
                                <div class="job-meta" style="margin-bottom: 8px;">
                                    <span class="job-meta-item" style="font-size: 13px;">
                                        <i class="fa fa-check-circle"></i> <?php $a = $row['skills'];
                                                                            echo ucfirst($a); ?>
                                    </span>
                                </div>
                                <div class="job-meta" style="margin-bottom: 8px;">
                                    <span class="job-meta-item" style="font-size: 13px;">
                                        <i class="fa fa-map-marker"></i> <?php $a = $row['loc'];
                                                                            echo $foo = ucwords($a); ?>
                                    </span>
                                </div>
                                <div class="job-meta">
                                    <span class="job-meta-item" style="font-size: 13px;">
                                        <i class="fa fa-briefcase"></i> <?php echo $row['exp']; ?> Years
                                    </span>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <script>
        let totaljobs = <?php echo json_encode($totaljobs); ?>;

        document.querySelectorAll(".popular-card").forEach((card) => {

            let index = card.dataset.index;
            let each_job = totaljobs[index];

            let mode = 0;

            function changeContent() {

                if (mode == 0) {

                    card.querySelector(".jobtitle").innerText = each_job.jobtitle;
                    card.querySelector(".experience").innerText = "EXP: " + each_job.exp_from + "to" + each_job.exp_to;
                    card.querySelector(".skills").innerText = "";

                    // card.querySelector(".jobtitle").innerText = "Skills";
                    // card.querySelector(".experience").innerText = "";
                    // card.querySelector(".skills").innerText = job.skills;

                    mode = 1;

                } else {

                    card.querySelector(".jobtitle").innerText = "Skills";
                    card.querySelector(".experience").innerText = "";
                    card.querySelector(".skills").innerText = each_job.skills;

                    // card.querySelector(".jobtitle").innerText = job.jobtitle;
                    // card.querySelector(".experience").innerText = "EXP: " + job.exp_from + "to" + job.exp_to;
                    // card.querySelector(".skills").innerText = "";

                    mode = 0;

                }

            }

            changeContent();

            setInterval(changeContent, 3000);

        });
    </script>
<?php if (!empty($_GET['search']) || !empty($_GET['exp']) || !empty($_GET['loc'])): ?>
<script>
    if (!window.location.hash) {
        window.location.hash = 'recent_jobs';
    }
</script>
<script>
document.querySelectorAll(".brand-flip-card").forEach((card, cardIndex) => {
    const logoSide     = card.querySelector(".brand-logo-side");
    const servicesSide = card.querySelector(".brand-services-side");
    const allServices  = card.querySelectorAll(".brand-services-side > div");

    let currentService = 0;
    let showingLogo    = true;

    // Hide all service items initially
    allServices.forEach(s => s.style.display = "none");

    function tick() {
        if (showingLogo) {
            // Currently showing logo → switch to next service point
            logoSide.style.display     = "none";
            servicesSide.style.display = "block";

            // Hide all, show only current
            allServices.forEach(s => {
                s.style.display   = "none";
                s.style.opacity   = "0";
                s.style.transform = "translateX(-10px)";
            });

            const current = allServices[currentService];
            if (current) {
                current.style.display    = "flex";
                current.style.transition = "opacity 0.4s ease, transform 0.4s ease";
                setTimeout(() => {
                    current.style.opacity   = "1";
                    current.style.transform = "translateX(0)";
                }, 30);
            }

            currentService = (currentService + 1) % allServices.length;
            showingLogo = false;

        } else {
            // Currently showing a service → go back to logo
            servicesSide.style.display = "none";
            logoSide.style.display     = "block";
            showingLogo = true;
        }
    }

    // Stagger start per card
    setTimeout(() => {
        tick();
        setInterval(tick, 4000);
    }, cardIndex * 600);
});
</script>
<?php endif; ?>

</body>

</html>