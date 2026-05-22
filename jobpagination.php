<?php
// function indianFormat($num) {
//     $num = (int)str_replace(',', '', $num);
//     if ($num >= 10000000) {
//         return number_format($num / 10000000, 2) . ' Cr';
//     } elseif ($num >= 100000) {
//         return number_format($num / 100000, 2) . ' L';
//     } elseif ($num >= 1000) {
//         $lastThree = $num % 1000;
//         $remaining = floor($num / 1000);
//         $lastThree = str_pad($lastThree, 3, '0', STR_PAD_LEFT);
//         $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
//         return $remaining . ',' . $lastThree;
//     }
//     return $num;
// }
function indianFormat($num) {
    $num = (int)str_replace(',', '', $num);
    if ($num >= 1000) {
        $lastThree = $num % 1000;
        $remaining = floor($num / 1000);
        $lastThree = str_pad($lastThree, 3, '0', STR_PAD_LEFT);
        $remaining = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $remaining);
        return $remaining . ',' . $lastThree;
    }
    return $num;
}
date_default_timezone_set("Asia/Kolkata");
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
	a:hover {
		text-decoration: none;
	}

	.center-block1 {
		display: block;
		padding: 15px;

	}

	.center-block1 {
		background: #37a1f5;
	}


	.center-block {
		display: block;


	}

	.company-logo img {
		display: block;
		border: 1px solid #d6d0d0;
		/* margin-bottom:15px; */

	}

	.company-logo1 img {
		height: 96px;
		width: 60%;
	}

	a.center-block1 {
		font-size: 15px;
		color: #fff;
		text-transform: capitalize;
		font-weight: 700;
		font-family: arial black;

	}

	.section-headers h2 {
		font-size: 16px;
		color: #242c36;
		font-weight: 700;
		position: relative;
		font-family: arial black;
		text-shadow: 2px 2px 4px #fff;
	}

	.section-header {
		margin-bottom: 0px !important;
	}

	.company-content p span {
		font-size: 13px;
	}

	p {
		margin: 0 0 1px !important;
	}
.card {
    box-shadow: none !important;
    transition: none !important;
}

.card:hover {
    box-shadow: none !important;
    transform: none !important;
}

.card.hover-lift {
    cursor: pointer;
}

.popular-card {
    min-height: 120px;
    height: 120px;
    overflow: hidden;
}

.popular-card .card-body {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
	

	.job-title {
		color: #00c0ef;
		text-decoration: none;
		font-weight: 500;

		font-size: 15px;
		font-weight: bold;
		text-transform: uppercase;
		text-decoration: none;
	}

	.job-title:hover {
		text-decoration: underline;
	}

	.job-type {
		display: inline-block;
		padding: 4px 10px;
		background: linear-gradient(135deg, #00c0ef 0%, #0099cc 100%);
		color: white;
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

	.jobcard h4 {
		position: relative;
	}

	.jobcard h4::after {
		content: '';
		position: absolute;
		bottom: 10px;
		/* left: 10%;
		transform: translateX(-50%); */
		width: 60px;
		height: 1px;
		background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%);
		border-radius: 2px;
	}

	.posted-time {
		font-family: Calibri, sans-serif;
		font-size: 12px;
		font-weight: 600;
		/* margin-top: 8px; */
	}

	.jobcard.inactive {
		background: #f2f2f2;
		/* Light gray */
		opacity: 0.85;
		/* Optional slight fade */
	}


	.posted-time.active {
		color: #28a745;
		/* Green */
	}

	.posted-time.inactive {
		color: #dc3545;
		/* Red */
	}



	/* Mobile spacing */
	@media (max-width: 767px) {
		.job-type {
			margin-top: 6px;
		}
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
@media (max-width: 767px) {
    /* Title row: title left, badge RIGHT */
    .d-flex.flex-column.flex-md-row:first-of-type {
        flex-direction: row !important;
        align-items: flex-start !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
    }

    .jobcard {
        flex: 1 !important;
        min-width: 0 !important;
    }

    .jobcard h4 {
        margin-bottom: 4px !important;
    }

    /* Badge to the RIGHT */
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
    }

    .job-meta-item {
        display: block !important;
        text-align: left !important;
        margin-bottom: 4px !important;
        font-size: 13px !important;
    }

    /* Last row: salary left, posted time RIGHT */
    .d-flex.flex-column.flex-md-row:last-of-type {
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        flex-wrap: nowrap !important;
        margin-top: 6px !important;
    }

  .posted-time {
       .posted-time {
        font-size: 10px !important;
        padding: 3px 8px !important;
        border-radius: 12px !important;
        display: inline-block !important;
        width: auto !important;
    }
}
	
	
</style>


<body>
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-3">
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
        <div class="card hover-lift brand-flip-card" data-index="<?php echo $index; ?>" style="margin-bottom: 15px; height: 100px; overflow: hidden;">
    <div class="card-body" style="padding: 12px 15px; height: 100%; display: flex; align-items: center;text-align:center;justify-content: center;">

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


			</div>
			<script>
				var timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
				document.cookie = "user_timezone=" + timezone;
			</script>
			<div id="recent_jobs" class="col-lg-6 col-sm-12 w-full">
				<center>
					<h4>RECENT JOBS</h4>
					<!-- <p><?php
									echo date_default_timezone_get();
									?></p> -->
				</center>
				<?php
				$limit = 10;
				if (isset($_GET["page"])) {
					$page = $_GET['page'];
				} else {
					$page = 1;
				}
				$start_from = ($page - 1) * $limit;
				$sql = "SELECT * 
    FROM job_post
    WHERE job_status = 0
    ORDER BY 
        GREATEST(
            COALESCE(createdat, '1970-01-01 00:00:00'),
            CASE 
                WHEN updationdate IS NULL OR updationdate = '0000-00-00 00:00:00' 
                THEN '1970-01-01 00:00:00'
                ELSE updationdate 
            END
        ) DESC
        LIMIT $start_from, $limit";
				$result = $conn->query($sql);
				if ($result->num_rows > 0) {
					while ($row = $result->fetch_assoc()) {
						$importantSkills = [];

						$sqlImp = "SELECT important_skills 
           FROM job_important_skills 
           WHERE jobpost_id = '" . $row['id_jobpost'] . "'";

						$resultImp = $conn->query($sqlImp);

						if ($resultImp && $resultImp->num_rows > 0) {
							$impRow = $resultImp->fetch_assoc();
							$importantSkillsData = $impRow['important_skills'];

							$importantSkills = array_map('trim', explode(',', strtolower($importantSkillsData)));
						}

						$skillsData = isset($row['skills']) ? $row['skills'] : '';
						$skills = array_map('trim', explode(',', $skillsData));

						$importantList = [];
						$otherList = [];

						// 🔥 Separate important and other skills
						foreach ($skills as $skill) {

							if (in_array(strtolower($skill), $importantSkills)) {
								$importantList[] = $skill;
							} else {
								$otherList[] = $skill;
							}
						}

						// 🔥 Important skills first
						$finalSkills = array_merge($importantList, $otherList);

						$formattedSkills = '';

						foreach ($finalSkills as $index => $skill) {
    $skillFormatted = ucwords(strtolower(trim($skill)));
    if (in_array(strtolower($skill), $importantSkills)) {
        $formattedSkills .= "<span style='color:grey;'>$skillFormatted</span>";
    } else {
        $formattedSkills .= "<span style='margin:3px;display:inline-block;'>$skillFormatted</span>";
    }
    
    if ($index < count($finalSkills) - 1) {
        $formattedSkills .= ", ";
    }
}

						$sql1 = "SELECT * FROM company WHERE id_company='$row[id_company]'";
						$result1 = $conn->query($sql1);
						if ($result1->num_rows > 0) {
							while ($row1 = $result1->fetch_assoc()) {
				?>

								<div class="card  hover-lift <?php echo ($row['job_status'] != 0) ? 'inactive' : ''; ?>" style="margin-bottom: 20px;">
									<div style="margin: 8px; cursor: pointer;" onclick="window.open('view-job-post1.php?id=<?php echo $row['id_jobpost']; ?>', '_blank')">

										<div class="d-flex flex-column flex-md-row align-items-start justify-content-between" style="margin-top: 8px; gap: 4px;">
											<div class="jobcard">
												<h4 style="margin-bottom: 10px;"> <a style="font-family: Calibri, sans-serif; font-size: clamp(14px, 2vw, 15px); font-weight: bold; text-align: left;" href="view-job-post1.php?id=<?php echo $row['id_jobpost']; ?>"
														onclick="event.stopPropagation();"
														class="job-title">
														<?php echo ucfirst(strtolower($row['jobtitle'])); ?>
													</a> </h4>
											</div>

											<div style="font-family: Calibri, sans-serif; font-size: clamp(14px, 2vw, 15px); font-weight: bold; text-align: left; margin-top: 8px;" class="job-meta">
												<span class="job-type">
													<?php echo ucfirst(strtolower($row['jobtype'])); ?>
												</span>


											</div>


										</div>




												<div class="job-meta" style="margin-top: 15px; text-align: left;">
											<span class="job-meta-item"><i class="fa fa-briefcase"></i> <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?> </span>
											<span class="job-meta-item"><i class="fa fa-map-marker"></i> <?php echo ucwords(strtolower($row['joblocation'])); ?></span>
										</div>


										<div class="job-meta" style="font-family: Calibri, sans-serif; font-size: clamp(9px, 1.5vw, 10px); text-align: left;margin-top: 8px;">
											<span class="job-meta-item"><i class="fa fa-check-circle-o"></i> <?php echo $formattedSkills; ?></span>
										</div>
										<div class="d-flex flex-column flex-md-row align-items-start justify-content-between" style="margin-top: 8px;">
											<div class="job-meta" style="font-family: Calibri, sans-serif; font-size: clamp(9px, 1.5vw, 10px); text-align: left;">
												<span class="job-meta-item">
													<?php if ($row['currency'] === 'INR'): ?>
														<span style="font-size:13px; margin-right:2px;color:#29C8E8;font-weight:bold">₹</span><b><?php echo indianFormat($row['min_salary']); ?> - <?php echo indianFormat($row['max_salary']);?> (<?php echo $row['exp_annum']; ?>)</b>
													<?php elseif ($row['currency'] === 'Dollar'): ?>
														<i class="fa fa-usd"></i> <b><?php echo $row['currency']; ?> <?php echo indianFormat($row['min_salary']); ?> - <?php echo indianFormat($row['max_salary']); ?> (<?php echo $row['exp_annum']; ?>)</b>
													<?php else: ?>
														<i class="fa fa-money"></i> <b><?php echo indianFormat($row['min_salary']); ?> - <?php echo indianFormat($row['max_salary']); ?> - <?php echo indianFormat($row['min_salary']); ?> - (<?php echo indianFormat($row['max_salary']); ?>)</b>
													<?php endif; ?>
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
				}

				?>
			</div>


			<div class="col-lg-3">
				<center>
					<h4>HOT JOBS</h4>
				</center>

				<?php
$sql = "SELECT jp.*, popular.job_count
        FROM job_post jp
        JOIN (
            SELECT jobtitle, MAX(id_jobpost) as latest_id, COUNT(*) as job_count
            FROM job_post
            WHERE job_status='0'
            AND createdat >= DATE_SUB(NOW(), INTERVAL 1 YEAR)
            GROUP BY jobtitle
            ORDER BY job_count DESC
            LIMIT 5
        ) popular
        ON jp.id_jobpost = popular.latest_id
        ORDER BY popular.job_count DESC";
				$result = $conn->query($sql);

				$jobs = [];
				while ($row = $result->fetch_assoc()) {
					$jobs[] = $row;
				}

				foreach ($jobs as $index => $row) {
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

				<?php } ?>
				<br>
			<div class="section-headers">
	<center>
		<h2>Recent Candidates</h2>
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
			<?php echo ucwords($row['firstname']); ?>
		</p>
		<p style="font-size: 14px; font-weight: 600; color: #00c0ef; margin-bottom: 10px;">
			<?php echo ucwords($row['designation']); ?>
		</p>
		<div class="job-meta" style="margin-bottom: 8px;">
			<span class="job-meta-item" style="font-size: 13px;">
				<i class="fa fa-graduation-cap"></i> <?php echo $row['quali']; ?>
			</span>
		</div>
		<div class="job-meta" style="margin-bottom: 8px;">
			<span class="job-meta-item" style="font-size: 13px;">
				<i class="fa fa-check-circle"></i> 
				<?php 
				$skills = $row['skills'];
				if (!empty($skills)) {
					$skillsArray = array_map('trim', explode(',', $skills));
					$displaySkills = array_slice($skillsArray, 0, 3);
					$formattedSkills = array_map(function($skill) {
						return ucfirst(strtolower($skill));
					}, $displaySkills);
					echo implode(', ', $formattedSkills);
					if (count($skillsArray) > 3) {
						echo '...';
					}
				}
				?>
			</span>
		</div>
		<div class="job-meta" style="margin-bottom: 8px;">
			<span class="job-meta-item" style="font-size: 13px;">
				<i class="fa fa-map-marker"></i> <?php echo ucwords($row['loc']); ?>
			</span>
		</div>
		<div class="job-meta">
			<span class="job-meta-item" style="font-size: 13px;">
				<i class="fa fa-briefcase"></i> <?php echo $row['exp']; ?>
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
		let jobs = <?php echo json_encode($jobs); ?>;

		document.querySelectorAll(".popular-card").forEach((card) => {

			let index = card.dataset.index;
			let job = jobs[index];

			let mode = 0;

function changeContent() {
    if (mode == 0) {
        // Format job title - first letter of each word capital, rest lowercase
        let formattedTitle = job.jobtitle.toLowerCase().replace(/\b\w/g, function(char) {
            return char.toUpperCase();
        });
        card.querySelector(".jobtitle").innerText = formattedTitle;
        card.querySelector(".experience").innerText = "EXP: " + job.exp_from + " to " + job.exp_to;
        card.querySelector(".skills").innerText = "";
        mode = 1;
    } else {
        card.querySelector(".jobtitle").innerText = "Skills";
        card.querySelector(".experience").innerText = "";
        let skillsArr = job.skills ? job.skills.split(',').map(s => s.trim()) : [];
        let displaySkills = skillsArr.slice(0, 3);
        if (skillsArr.length > 5) displaySkills.push('...');
        // Format skills - first letter of each word capital, rest lowercase
        let formattedSkills = displaySkills.map(skill => {
            return skill.toLowerCase().replace(/\b\w/g, function(char) {
                return char.toUpperCase();
            });
        });
        card.querySelector(".skills").innerText = formattedSkills.join(', ');
        mode = 0;
    }
}

			changeContent();

			setInterval(changeContent, 3000);

		});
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
	
	

</html>