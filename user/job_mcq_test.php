<?php
session_start();
require_once("../db.php");
require_once("encrypt_helper.php");

if (empty($_SESSION['id_user'])) {
    header("Location: ../login-candidates.php");
    exit();
}

$job_id = false;
if (!empty($_GET['id'])) {
    $job_id = decryptId($_GET['id']);
    if (!$job_id && is_numeric($_GET['id'])) {
        $job_id = (int) $_GET['id'];
    }
}

if (!$job_id || !is_numeric($job_id)) {
    $_SESSION['mcq_error'] = "Invalid job test link.";
    header("Location: jobs.php");
    exit();
}

$job_id = (int) $job_id;

$stmt = $conn->prepare("
    SELECT mcq_questions, jobtitle
    FROM job_post
    WHERE id_jobpost = ?
");

if (!$stmt) {
    die("Unable to load test.");
}

$stmt->bind_param("i", $job_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['mcq_error'] = "Job not found.";
    header("Location: jobs.php");
    exit();
}

$questions = json_decode($row['mcq_questions'] ?? '', true);
if (isset($questions['questions']) && is_array($questions['questions'])) {
    $questions = $questions['questions'];
}

if (!is_array($questions) || count($questions) === 0) {
    $_SESSION['mcq_error'] = "No MCQ questions found for this job.";
    header("Location: view-job-post.php?id=" . urlencode(encryptId($job_id)));
    exit();
}

$stmtCheck = $conn->prepare("
    SELECT status
    FROM job_mcq_attempts
    WHERE id_user = ? AND id_jobpost = ?
    ORDER BY id DESC
    LIMIT 1
");

if ($stmtCheck) {
    $stmtCheck->bind_param("ii", $_SESSION['id_user'], $job_id);
    $stmtCheck->execute();
    $attemptRow = $stmtCheck->get_result()->fetch_assoc();
    $stmtCheck->close();

    if ($attemptRow) {
        if ($attemptRow['status'] === 'passed') {
            header("Location: ../apply.php?id=" . $job_id);
        } else {
            $_SESSION['mcq_error'] = "You have already attempted this test and did not pass. You are not eligible to apply.";

            $stmtSlug = $conn->prepare("
                SELECT j.jobtitle, j.joblocation, c.companyname
                FROM job_post j
                JOIN company c ON j.id_company = c.id_company
                WHERE j.id_jobpost = ?
            ");

            if ($stmtSlug) {
                $stmtSlug->bind_param("i", $job_id);
                $stmtSlug->execute();
                $slugRow = $stmtSlug->get_result()->fetch_assoc();
                $stmtSlug->close();

                if ($slugRow) {
                    $slug = createJobTitleSlug($slugRow['jobtitle'], $slugRow['companyname'], $slugRow['joblocation']);
                    header("Location: view-job-post.php?job=" . urlencode($slug));
                    exit();
                }
            }

            header("Location: view-job-post.php?id=" . urlencode(encryptId($job_id)));
        }
        exit();
    }
}

$jobTitle = htmlspecialchars($row['jobtitle'] ?? 'Job Test', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $jobTitle; ?> - MCQ Test</title>
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fb;
            color: #263238;
            font-family: Arial, sans-serif;
        }

        .test-wrap {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 16px;
        }

        .test-header,
        .question-card {
            background: #fff;
            border: 1px solid #e4e9f2;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(30, 42, 62, 0.08);
        }

        .test-header {
            padding: 24px;
            margin-bottom: 18px;
        }

        .test-header h1 {
            margin: 0 0 8px;
            font-size: 26px;
            line-height: 1.3;
        }

        .test-header p {
            margin: 0;
            color: #607d8b;
        }

        .question-card {
            padding: 22px;
            margin-bottom: 16px;
        }

        .question-count {
            color: #607d8b;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .question-text {
            font-size: 17px;
            font-weight: 700;
            line-height: 1.45;
            margin-bottom: 16px;
        }

        .option-row {
            display: block;
            border: 1px solid #dce4ef;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 10px;
            padding: 12px 14px;
            transition: border-color 0.2s ease, background 0.2s ease;
        }

        .option-row:hover {
            background: #f8fbff;
            border-color: #21c388;
        }

        .option-row input {
            margin-right: 10px;
        }

        .option-key {
            font-weight: 700;
            margin-right: 6px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
        }

        .btn-submit {
            background: #21c388;
            border: 0;
            border-radius: 6px;
            color: #fff;
            font-weight: 700;
            padding: 12px 24px;
        }

        .btn-submit:hover,
        .btn-submit:focus {
            background: #18a873;
            color: #fff;
        }

        .btn-cancel {
            background: #eef2f7;
            border-radius: 6px;
            color: #37474f;
            font-weight: 700;
            padding: 12px 20px;
            text-decoration: none;
        }

        .btn-cancel:hover,
        .btn-cancel:focus {
            color: #263238;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="test-wrap">
    <div class="test-header">
        <h1><?php echo $jobTitle; ?></h1>
        <p>Answer all questions to continue your application.</p>
    </div>

    <form method="post" action="submit_mcq_test.php">
        <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">

        <?php foreach ($questions as $index => $question): ?>
            <?php
            $questionText = htmlspecialchars($question['question'] ?? 'Question', ENT_QUOTES, 'UTF-8');
            $options = $question['options'] ?? [];
            if (!is_array($options)) {
                $options = [];
            }
            ?>
            <div class="question-card">
                <div class="question-count">Question <?php echo $index + 1; ?> of <?php echo count($questions); ?></div>
                <div class="question-text"><?php echo $questionText; ?></div>

                <?php foreach ($options as $key => $optionText): ?>
                    <?php
                    $optionKey = htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8');
                    $optionLabel = htmlspecialchars((string) $optionText, ENT_QUOTES, 'UTF-8');
                    $inputId = 'q' . $index . '_' . preg_replace('/[^A-Za-z0-9_-]/', '', (string) $key);
                    ?>
                    <label class="option-row" for="<?php echo $inputId; ?>">
                        <input
                            id="<?php echo $inputId; ?>"
                            type="radio"
                            name="answers[<?php echo $index; ?>]"
                            value="<?php echo $optionKey; ?>"
                            required
                        >
                        <span class="option-key"><?php echo $optionKey; ?>.</span>
                        <span><?php echo $optionLabel; ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div class="actions">
            <a class="btn-cancel" href="view-job-post.php?id=<?php echo urlencode(encryptId($job_id)); ?>">Back</a>
            <button type="submit" class="btn-submit">Submit Test</button>
        </div>
    </form>
</div>
</body>
</html>
