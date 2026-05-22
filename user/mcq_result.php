<?php
session_start();
require_once("../db.php");
require_once("encrypt_helper.php");

if (empty($_SESSION['mcq_result'])) {
    header("Location: jobs.php");
    exit();
}

$result  = $_SESSION['mcq_result'];
$score   = $result['score'];
$total   = $result['total'];
$status  = $result['status'];
$job_id  = $result['job_id'];

// Clear so user can't refresh and reuse
unset($_SESSION['mcq_result']);

// Get job info for slug and title
$stmtSlug = $conn->prepare("
    SELECT j.jobtitle, j.joblocation, c.companyname 
    FROM job_post j 
    JOIN company c ON j.id_company = c.id_company 
    WHERE j.id_jobpost = ?
");
$stmtSlug->bind_param("i", $job_id);
$stmtSlug->execute();
$slugRow  = $stmtSlug->get_result()->fetch_assoc();
$slug     = createJobTitleSlug($slugRow['jobtitle'], $slugRow['companyname'], $slugRow['joblocation']);
$jobTitle = $slugRow['jobtitle'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>MCQ Test Result</title>
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">
    <style>
        body { background: #f5f5f5; }

        .result-box {
            max-width: 600px;
            margin: 80px auto;
            background: #fff;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .score-circle {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            color: #fff;
        }

        .passed-circle { background: linear-gradient(135deg, #28a745, #20c997); }
        .failed-circle { background: linear-gradient(135deg, #dc3545, #ff6b6b); }

        .result-title {
            font-size: 26px;
            font-weight: bold;
            margin: 15px 0 8px;
        }

        .passed-title { color: #28a745; }
        .failed-title { color: #dc3545; }

        .result-subtitle {
            color: #666;
            font-size: 15px;
            margin-bottom: 25px;
        }

        .btn-go {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 6px;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-go:hover {
            transform: translateY(-2px);
            color: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-passed { background: linear-gradient(135deg, #28a745, #20c997); }
        .btn-failed { background: linear-gradient(135deg, #17a2b8, #138496); }
    </style>
</head>
<body>

<div class="result-box">

    <?php if ($status === 'passed'): ?>

        <div class="score-circle passed-circle">
            <?php echo $score; ?>/<?php echo $total; ?>
        </div>

        <div class="result-title passed-title">
             Congratulations!
        </div>

        <div class="result-subtitle">
            You scored <strong><?php echo $score; ?> out of <?php echo $total; ?></strong> 
            and passed the test.<br>
            Your application for 
            <strong><?php echo htmlspecialchars($jobTitle); ?></strong> 
            will now be submitted.
        </div>

        <!-- This goes to apply.php which handles the actual application insert -->
        <a href="../apply.php?id=<?php echo $job_id; ?>" class="btn-go btn-passed">
            Complete My Application →
        </a>

    <?php else: ?>

        <div class="score-circle failed-circle">
            <?php echo $score; ?>/<?php echo $total; ?>
        </div>

        <div class="result-title failed-title">
            Better Luck Next Time
        </div>

        <div class="result-subtitle">
            You scored <strong><?php echo $score; ?> out of <?php echo $total; ?></strong>.<br>
            Minimum <strong>5 correct answers</strong> are required to apply for this job.
        </div>

        <a href="view-job-post.php?job=<?php echo $slug; ?>" class="btn-go btn-failed">
            ← Back to Job
        </a>

    <?php endif; ?>

</div>

</body>
</html>