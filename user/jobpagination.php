<?php

use Faker\Provider\Color;

session_start();


require_once("../db.php");
require_once("encrypt_helper.php");



$limit = 5;


date_default_timezone_set('Asia/Kolkata');
function timeAgo($datetime)
{

    if (empty($datetime)) {
        return ['text' => 'Just now', 'class' => 'active'];
    }

    $timestamp = strtotime($datetime);
    $currentTime = time();
    $diff = $currentTime - $timestamp;

    if ($diff < 0) {
        return ['text' => 'Just now', 'class' => 'active'];
    }

    if ($diff < 60) {
        return ['text' => "Just now", 'class' => 'active'];
    }

    $minutes = floor($diff / 60);
    if ($minutes < 60) {
        return [
            'text' => $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago",
            'class' => 'active'
        ];
    }

    $hours = floor($minutes / 60);
    if ($hours < 24) {
        return [
            'text' => $hours . " hour" . ($hours > 1 ? "s" : "") . " ago",
            'class' => 'active'
        ];
    }

    $days = floor($hours / 24);
    if ($days < 30) {
        return [
            'text' => $days . " day" . ($days > 1 ? "s" : "") . " ago",
            'class' => 'old'
        ];
    }

    $months = floor($days / 30);
    if ($months < 12) {
        return [
            'text' => $months . " month" . ($months > 1 ? "s" : "") . " ago",
            'class' => 'old'
        ];
    }

    $years = floor($months / 12);

    return [
        'text' => $years . " year" . ($years > 1 ? "s" : "") . " ago",
        'class' => 'old'
    ];
}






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
        $id = $row['id_jobpost'];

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

            if (in_array(strtolower($skill), $importantSkills)) {
                $formattedSkills .= "<span style='color:#00c0ef;'>$skill</span>";
            } else {
                $formattedSkills .= "<span style='margin:3px;display:inline-block;'>$skill</span>";
            }

            if ($index < count($finalSkills) - 1) {
                $formattedSkills .= ", ";
            }
        }
        $sql1 = "SELECT * FROM company WHERE  id_company='$row[id_company]'";
        $result1 = $conn->query($sql1);
        if ($result1->num_rows > 0) {
            while ($row1 = $result1->fetch_assoc()) {
?>
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="single-job-post" onclick="window.location.href='view-job-post.php?id=<?php echo encryptId($row['id_jobpost']); ?>'" style="cursor: pointer;">
                        <!--<div class="img-icon">
                                                <img src="../uploads/logo/<?php echo $row1['logo']; ?>" alt="Attachment Image">
                                            </div>-->
                        <div class="address">
                            <h4><a target="_blank" href="view-job-post.php?id=<?php echo encryptId($row['id_jobpost']); ?>" onclick="event.stopPropagation();"><?php $a = $row['jobtitle'];
                                                                                                                                                    echo $foo = strtoupper($a); ?></a></h4>




                            <?php

                            $jobStatus = isset($row['job_status']) ? (int)$row['job_status'] : 1;

                            $timestamp = strtotime($row['createdat']);
                            $daysPassed = floor((time() - $timestamp) / (60 * 60 * 24));

                            $isActive = ($jobStatus == 0 && $daysPassed <= 60);

                            $timeData = timeAgo($row['createdat']);

                            ?>
                            <p style="font-weight:600; 
                             color:<?php echo $isActive ? '#28a745' : '#dc3545'; ?>;">

                                Posted <?php echo $timeData['text']; ?>
                                -
                                <?php echo $isActive ? 'Active' : 'Inactive'; ?>

                            </p>
                            <p><b>Experience</b> : <?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?> </p>
                            <p><b>Salary</b> : <?php echo $row['currency']; ?> <?php $price = $row['min_salary'];
                                                                                echo number_format($price); ?> - <?php $price = $row['max_salary'];
                                                                                                                    echo number_format($price); ?> <?php echo $row['exp_annum']; ?></p>
                            <p><b>Skills</b> : <?php echo $formattedSkills; ?></p>
                            <p><b>Location</b> : <?php echo $row['joblocation']; ?></p>
                        </div>
                    </div>
                </div>


<?php
            }
        }
    }
}
$conn->close();
