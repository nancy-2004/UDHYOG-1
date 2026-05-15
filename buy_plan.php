<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

session_start();
require_once("db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';

header('Content-Type: application/json');

if (empty($_SESSION['id_company'])) {
    ob_end_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Please <a href="login-company.php" style="color:#007bff; text-decoration:underline; font-weight:700;">Login</a> to proceed with payment.'
    ]);
    exit;
}

$company_id = (int)$_SESSION['id_company'];
$plan = trim($_POST['plan'] ?? '');

if (empty($plan)) {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid plan']);
    exit();
}

$today = date('Y-m-d');

if ($plan === 'Basic') {
    $credits = 200; $unlimited = 0;
    $expiry = date('Y-m-d', strtotime('+1 month'));
} else if ($plan === 'Smart Hiring') {
    $credits = 500; $unlimited = 0;
    $expiry = date('Y-m-d', strtotime('+3 months'));
} else if ($plan === 'Premium Hiring') {
    $credits = 1000; $unlimited = 0;
    $expiry = date('Y-m-d', strtotime('+6 months'));
} else if ($plan === 'Enterprise Hiring') {
    $credits = 0; $unlimited = 1;
    $expiry = date('Y-m-d', strtotime('+12 months'));
} else {
    $credits = 100; $unlimited = 0;
    $expiry = date('Y-m-d', strtotime('+1 month'));
}

$stmt = $conn->prepare("UPDATE company SET resume_credits = ?, plan_credits = ?, is_paid = 1, is_unlimited = ?, last_reset_date = ?, plan_expiry = ?, plan = ? WHERE id_company = ?");
$stmt->bind_param("iiisssi", $credits, $credits, $unlimited, $today, $expiry, $plan, $company_id);

if ($stmt->execute()) {

    $s = $conn->prepare("SELECT companyname, email FROM company WHERE id_company = ?");
    $s->bind_param("i", $company_id);
    $s->execute();
    $row = $s->get_result()->fetch_assoc();
    $company_name  = $row['companyname'] ?? 'Unknown';
    $company_email = $row['email'] ?? '';
    $date = date('d-m-Y H:i:s');

    // ========== MAILER HELPER FUNCTION ==========
    function sendMail($to, $subject, $body) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'info@udhyog.com';
            $mail->Password   = 'Udhyog@2026';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('info@udhyog.com', 'Udhyog');
            $mail->addAddress($to);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            $mail->send();
        } catch (Exception $e) {
            error_log("Mailer Error: " . $mail->ErrorInfo);
        }
    }

    // ========== ADMIN EMAIL ==========
    $admin_body = "<html><body style='font-family:Arial,sans-serif;'>
        <h2 style='color:#29C5F6;'>CVDex Plan Activated</h2>
        <table cellpadding='8' border='1' style='border-collapse:collapse;'>
            <tr><td><strong>Company</strong></td><td>{$company_name}</td></tr>
            <tr><td><strong>Plan</strong></td><td>{$plan}</td></tr>
            <tr><td><strong>Credits</strong></td><td>{$credits}</td></tr>
            <tr><td><strong>Date</strong></td><td>{$date}</td></tr>
        </table>
    </body></html>";
    sendMail("hrddispl@gmail.com", "CVDex - New Plan Purchased by {$company_name}", $admin_body);

    // ========== BUYER EMAIL ==========
    if (!empty($company_email)) {
        $display_credits = ($unlimited == 1) ? 'Unlimited' : $credits;
        $buyer_body = "<html><body style='font-family:Arial,sans-serif;'>
            <h2 style='color:#29C5F6;'>Your Plan is Active, {$company_name}!</h2>
            <p>Thank you for purchasing the <strong>{$plan}</strong> plan.</p>
            <table cellpadding='8' border='1' style='border-collapse:collapse;'>
                <tr><td><strong>Plan</strong></td><td>{$plan}</td></tr>
                <tr><td><strong>Credits</strong></td><td>{$display_credits}</td></tr>
                <tr><td><strong>Activated On</strong></td><td>{$date}</td></tr>
            </table>
            <p>Visit your <a href='https://www.udhyog.com/company/index.php'>dashboard</a> to start accessing resumes.</p>
            <p>Regards,<br><strong>Udhyog Team</strong></p>
        </body></html>";
        sendMail($company_email, "Your CVDex Plan is Now Active!", $buyer_body);
    }

    ob_end_clean();
    echo json_encode(['success' => true, 'message' => 'Credits updated']);

} else {
    ob_end_clean();
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
exit();
?>