<?php
session_start();
require_once("db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once(__DIR__ . '/PHPMailer/src/Exception.php');
require_once(__DIR__ . '/PHPMailer/src/PHPMailer.php');
require_once(__DIR__ . '/PHPMailer/src/SMTP.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register-company.php");
    exit();
}

// ========== 1. reCAPTCHA CHECK ==========
// $recaptcha_response = isset($_POST['recaptcha_response']) ? $_POST['recaptcha_response'] : '';

// if (empty($recaptcha_response)) {
//     $_SESSION['registerError'] = "Please verify that you are not a robot.";
//     header("Location: register-company.php");
//     exit();
// }

// $secret_key    = '6Lc99uUsAAAAAOi8OsYTXDyPr8LQqirO9mhXnnWF';
// $verify_url    = 'https://www.google.com/recaptcha/api/siteverify';
// $response      = file_get_contents($verify_url . '?secret=' . $secret_key . '&response=' . $recaptcha_response);
// $response_data = json_decode($response);

// if (!$response_data->success) {
//     $_SESSION['registerError'] = "reCAPTCHA verification failed. Please try again.";
//     header("Location: register-company.php");
//     exit();
// }

// ========== 2. ESCAPE ALL INPUTS ==========
$companyname = mysqli_real_escape_string($conn, $_POST['companyname']);
$email       = mysqli_real_escape_string($conn, $_POST['email']);
$website     = mysqli_real_escape_string($conn, $_POST['website']);
$industry    = mysqli_real_escape_string($conn, $_POST['industry']);
$address     = mysqli_real_escape_string($conn, $_POST['address']);
$aboutme     = mysqli_real_escape_string($conn, $_POST['aboutme']);
$name        = mysqli_real_escape_string($conn, $_POST['name']);
$designation = mysqli_real_escape_string($conn, $_POST['designation']);
$contactno   = mysqli_real_escape_string($conn, $_POST['contactno']);
$landline    = mysqli_real_escape_string($conn, $_POST['landline']);
$country     = mysqli_real_escape_string($conn, $_POST['country']);
$state       = mysqli_real_escape_string($conn, $_POST['state']);
$city        = mysqli_real_escape_string($conn, $_POST['city']);
$gst         = mysqli_real_escape_string($conn, $_POST['gst']);
$referred_by = mysqli_real_escape_string($conn, $_POST['referred_by']);

// ========== 3. PASSWORD ENCRYPTION ==========
$password = mysqli_real_escape_string($conn, $_POST['password']);
$password = base64_encode(strrev(md5($password)));

// ========== 4. CHECK EMAIL DUPLICATE ==========
$result = $conn->query("SELECT email FROM company WHERE email='$email'");
if ($result->num_rows > 0) {
    $_SESSION['registerError'] = "Email Already Exists! Please use a different email.";
    header("Location: register-company.php");
    exit();
}

// ========== 5. CHECK MOBILE DUPLICATE ==========
$result = $conn->query("SELECT contactno FROM company WHERE contactno='$contactno'");
if ($result->num_rows > 0) {
    $_SESSION['registerError'] = "Mobile Number Already Registered! Please use a different mobile number.";
    header("Location: register-company.php");
    exit();
}

// ========== 6. INSERT ==========
$sql = "INSERT INTO company 
(companyname, email, website, industry, address, aboutme, name, designation, 
 contactno, landline, country, state, city, gst, password, is_verified, logo, hash, referred_by)
VALUES (
    '$companyname', '$email', '$website', '$industry', '$address', '$aboutme', 
    '$name', '$designation', '$contactno', '$landline', '$country', '$state', 
    '$city', '$gst', '$password', 1, '', '', '$referred_by'
)";

if ($conn->query($sql)) {

    // ========== 7. SEND WELCOME EMAIL VIA PHPMAILER ==========
    try {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'celshiyanancy@gmail.com'; // Gmail used to send
        $mail->Password   = 'ifmjgadthcpwmlns';        // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('services@udhyog.com', 'Udhyog'); // shown to recipient
        $mail->addReplyTo('services@udhyog.com', 'Udhyog');
        $mail->addAddress($email, $companyname);
        $mail->isHTML(true);

        $mail->Subject = 'Welcome to Udhyog.com - Registration Successful';
        $mail->Body    = '
        <html>
        <body style="font-family:Arial,sans-serif;background:#f6f6f6;padding:20px;">
            <div style="max-width:600px;margin:auto;background:#ffffff;padding:20px;border-radius:6px;">
                <h2 style="color:#2c3e50;">Welcome Onboard to <strong>Udhyog.com</strong></h2>
                <p>Dear <strong>' . htmlspecialchars($companyname) . '</strong>,</p>
                <p>Thank you for registering as an employer on <strong>Udhyog.com</strong>. Your account will be activated within 24 hours.</p>
                <p>We appreciate you choosing <strong>Udhyog.com</strong> as your recruitment partner.</p>
                <p>If you need any assistance, please feel free to contact us at contactus@udhyog.com.</p>
                <p>📞 9840684189</p>
                <p>Note: Please check your inbox as well as your spam/junk folder for the email from Udhyog.com.</p>
                <p>If you find it in the spam folder, kindly mark it as "Report not as spam" to ensure you receive future emails in your inbox.</p>
                <p>Thanks &amp; regards,</p>
                <p><strong>Udhyog.com Team</strong></p>
            </div>
        </body>
        </html>';

        $mail->AltBody = "Welcome to Udhyog.com!\n\nDear {$companyname},\n\nThank you for registering. Your account will be activated within 24 hours.\n\nIf you need assistance, contact us at contactus@udhyog.com or call 9840684189.\n\nThanks & regards,\nUdhyog.com Team";

        $mail->send();
        error_log("Welcome mail sent successfully to {$email}");

    } catch (Exception $e) {
        error_log("Welcome mail failed for {$email}: " . $mail->ErrorInfo);
        // Don't block registration if mail fails
    }

    // ========== 8. REDIRECT TO LOGIN ==========
    $_SESSION['registerCompleted'] = true;
    header("Location: login-company.php");
    exit();

} else {
    $_SESSION['registerError'] = "Registration failed: " . $conn->error;
    header("Location: register-company.php");
    exit();
}

$conn->close();
?>