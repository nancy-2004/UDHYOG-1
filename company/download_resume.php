<?php
session_start();
require_once("../db.php");

if (empty($_SESSION['id_company'])) {
    header("Location: ../index.php");
    exit();
}

$company_id = $_SESSION['id_company'];
$user_id = $_GET['id'] ?? 0;

if (!$user_id) {
    exit("Invalid request.");
}

// Get company credits
$stmt = $conn->prepare("SELECT resume_credits, is_unlimited, is_paid, daily_downloads, last_download_date FROM company WHERE id_company = ?");
$stmt->bind_param("i", $company_id);
$stmt->execute();
$result = $stmt->get_result();
$company = $result->fetch_assoc();

// ✅ Check if company has any active plan
// if ($company['is_paid'] != 1) {
//     echo "<script>
//             alert('Please purchase a plan to download resumes.');
//             window.history.back();
//           </script>";
//     exit();
// }

$today = date('Y-m-d');

// ✅ If new day, reset only daily_downloads counter (NOT resume_credits)
if ($company['last_download_date'] !== $today) {
    $reset = $conn->prepare("UPDATE company SET daily_downloads = 0, last_download_date = ? WHERE id_company = ?");
    $reset->bind_param("si", $today, $company_id);
    $reset->execute();
    $company['daily_downloads'] = 0; // reset locally for today's check only
}

// ✅ Check daily limit (100 per day max for ALL plans)
if ($company['daily_downloads'] >= 100) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Daily Limit Reached</title>
        <style>
            body { font-family: Arial, sans-serif; background: #29C5F6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
            .box { background: #fff; border-radius: 16px; padding: 40px; text-align: center; max-width: 450px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); }
            .icon { font-size: 60px; margin-bottom: 16px; }
            h2 { color: #1a2a4a; margin-bottom: 10px; }
            p { color: #555; font-size: 15px; line-height: 1.6; }
            .reset-time { background: #eaf6fd; border-radius: 8px; padding: 10px 16px; color: #1a6fa8; font-weight: 700; margin: 16px 0; }
            .btn { display: inline-block; background: #29C5F6; color: #fff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 700; margin-top: 10px; }
        </style>
    </head>
    <body>
        <div class='box'>
            <div class='icon'>⚠️</div>
            <h2>Daily Download Limit Reached</h2>
            <p>You have reached your <strong>100 resume download limit</strong> for today.</p>
            <div class='reset-time'>⏰ Resets at midnight — try again tomorrow!</div>
            <p>Your remaining plan credits: <strong>" . ($company['is_unlimited'] == 1 ? 'Unlimited' : $company['resume_credits']) . "</strong></p>
            <a href='../resumedatabase.php' class='btn'>← Back to Resume Database</a>
        </div>
    </body>
    </html>";
    exit();
}

// ✅ Check total credits (skip for unlimited plan)
if ($company['is_unlimited'] != 1 && $company['resume_credits'] <= 0) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>No Credits Remaining</title>
        <style>
            body { font-family: Arial, sans-serif; background: #29C5F6; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
            .box { background: #fff; border-radius: 16px; padding: 40px; text-align: center; max-width: 450px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); }
            .icon { font-size: 60px; margin-bottom: 16px; }
            h2 { color: #1a2a4a; margin-bottom: 10px; }
            p { color: #555; font-size: 15px; line-height: 1.6; }
            .btn { display: inline-block; background: #29C5F6; color: #fff; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 700; margin-top: 10px; }
        </style>
    </head>
    <body>
        <div class='box'>
            <div class='icon'>❌</div>
            <h2>No Credits Remaining</h2>
            <p>Your resume credits are fully used up. Please upgrade your plan to continue.</p>
            <a href='../resumedatabase.php' class='btn'>Upgrade Plan</a>
        </div>
    </body>
    </html>";
    exit();
}

// Get resume
$stmt = $conn->prepare("SELECT firstname, exp, resume FROM users WHERE id_user = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (empty($user['resume'])) {
    echo "<script>alert('Resume not found'); window.history.back();</script>";
    exit();
}

$resumePath = "../uploads/resume/" . $user['resume'];

if (!file_exists($resumePath)) {
    echo "<script>alert('Resume file missing'); window.history.back();</script>";
    exit();
}

// ✅ Deduct credit AND increment daily downloads
// ✅ Check if this resume was already downloaded by this company
// ✅ Check if this resume was already downloaded by this company
$checkStmt = $conn->prepare("SELECT id FROM company_resume_downloads WHERE id_company = ? AND id_user = ?");
$checkStmt->bind_param("ii", $company_id, $user_id);
$checkStmt->execute();
$alreadyDownloaded = $checkStmt->get_result()->num_rows > 0;
$checkStmt->close();

if (!$alreadyDownloaded) {
    // ✅ First time downloading this resume — deduct credit and count daily download
    if ($company['is_unlimited'] != 1) {
        $update = $conn->prepare("
            UPDATE company 
            SET resume_credits = resume_credits - 1,
                daily_downloads = daily_downloads + 1,
                last_download_date = ?
            WHERE id_company = ? AND resume_credits > 0
        ");
        $update->bind_param("si", $today, $company_id);
        $update->execute();

        if ($update->affected_rows === 0) {
            exit("No credits remaining.");
        }
    } else {
        // ✅ Unlimited plan — only increment daily downloads
        $update = $conn->prepare("
            UPDATE company 
            SET daily_downloads = daily_downloads + 1,
                last_download_date = ?
            WHERE id_company = ?
        ");
        $update->bind_param("si", $today, $company_id);
        $update->execute();
    }

    // ✅ Record the download so future downloads are free
    $trackStmt = $conn->prepare("INSERT IGNORE INTO company_resume_downloads (id_company, id_user) VALUES (?, ?)");
    $trackStmt->bind_param("ii", $company_id, $user_id);
    $trackStmt->execute();
    $trackStmt->close();
}
// ✅ Already downloaded — skip everything, just serve the file

$extension = pathinfo($user['resume'], PATHINFO_EXTENSION);
$name = preg_replace('/[^A-Za-z0-9]/', '_', $user['firstname']);
$exp = $user['exp'];

$downloadName = "udhyog_" . $name . "(" . $exp . ")." . $extension;

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=\"$downloadName\"");
header("Content-Length: " . filesize($resumePath));

readfile($resumePath);
exit();
?>