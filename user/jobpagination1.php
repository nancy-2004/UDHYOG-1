<?php

session_start();
if (empty($_SESSION['id_user'])) {
  header("Location: ../index.php");
  exit();
}

require_once("../db.php");

$limit = 5;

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
        CASE 
            WHEN updationdate IS NULL 
                 OR updationdate = '0000-00-00 00:00:00'
            THEN createdat
            ELSE updationdate
        END DESC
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
                $formattedSkills .= "<span style='margin:3px;display:inline-block;color:#00c0ef;'>$skill</span>";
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
        <div class="card p-3 shadow-sm" style="padding: 8px;">
          <h4 class="card-title text-primary text-uppercase mb-3">
            <a href="../view-job-post.php?id=<?php echo $row['id_jobpost']; ?>" class="text-decoration-none">
              <?php echo strtoupper($row['jobtitle']); ?>
            </a>
          </h4>

          <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 10px;">
            <div class="fw-bold"><b>Experience</b></div>
            <div>:</div>
            <div><?php echo $row['exp_from']; ?> - <?php echo $row['exp_to']; ?></div>
          </div>

          <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 10px;">
            <div class="fw-bold"><b>Salary</b></div>
            <div>:</div>
            <div><?php echo $row['currency']; ?> <?php echo number_format($row['min_salary']); ?> - <?php echo number_format($row['max_salary']); ?> / <?php echo $row['exp_annum']; ?></div>
          </div>

          <div style="display: flex; align-items: center; gap: 6px;margin-bottom: 10px;">
            <div class="fw-bold"><b>Core Skill</b></div>
            <div>:</div>
            <div style="display: flex; flex-wrap:wrap;"><?php echo $formattedSkills; ?></div>
          </div>

          <div style="display: flex; align-items: center; gap: 6px; margin-bottom: 10px;">
            <div class="fw-bold"><b>Location</b></div>
            <div>:</div>
            <div><?php echo $row1['city']; ?></div>
          </div>

          <div class="mt-3">
            <a href="../view-job-post.php?id=<?php echo $row['id_jobpost']; ?>"
              class="btn btn-primary text-uppercase w-100">
              Apply Now
            </a>
          </div>
        </div>
<?php
      }
    }
  }
}


$conn->close();
