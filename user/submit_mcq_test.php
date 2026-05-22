<?php
session_start();
require_once("../db.php");
require_once("encrypt_helper.php");

if (empty($_SESSION['id_user'])) {
    header("Location: ../login-candidates.php");
    exit();
}

$user_id = $_SESSION['id_user'];
$job_id  = isset($_POST['job_id']) ? (int) $_POST['job_id'] : 0;

if ($job_id <= 0) {
    $_SESSION['mcq_error'] = "Invalid test submission.";
    header("Location: jobs.php");
    exit();
}

// Get questions
$stmt = $conn->prepare("SELECT mcq_questions FROM job_post WHERE id_jobpost=?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$row       = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['mcq_error'] = "Job not found.";
    header("Location: jobs.php");
    exit();
}

$questions = json_decode($row['mcq_questions'], true);

if (isset($questions['questions']) && is_array($questions['questions'])) {
    $questions = $questions['questions'];
}

if (!is_array($questions) || count($questions) === 0) {
    $_SESSION['mcq_error'] = "No MCQ questions found for this job.";
    header("Location: view-job-post.php?id=" . urlencode(encryptId($job_id)));
    exit();
}

$userAnswers = isset($_POST['answers']) && is_array($_POST['answers']) ? $_POST['answers'] : [];
$score       = 0;
$total       = count($questions);

foreach ($questions as $index => $q) {
    $correct  = strtolower(trim($q['answer'] ?? ''));
    $userAns  = strtolower(trim($userAnswers[$index] ?? ''));
    if ($correct === $userAns) $score++;
}

$status = $score >= 5 ? 'passed' : 'failed';

// Save attempt
$stmtInsert = $conn->prepare("INSERT INTO job_mcq_attempts (id_user, id_jobpost, score, status) VALUES (?, ?, ?, ?)");
$stmtInsert->bind_param("iiis", $user_id, $job_id, $score, $status);
$stmtInsert->execute();

// Store result in session
$_SESSION['mcq_result'] = [
    'score'  => $score,
    'total'  => $total,
    'status' => $status,
    'job_id' => $job_id
];

// Always go to result page
header("Location: mcq_result.php");
exit();
?>
