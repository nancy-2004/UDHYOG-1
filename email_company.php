<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("db.php");
if (isset($_GET['email'])) {

    $email = mysqli_real_escape_string($conn, $_GET['email']);

    // Get user details
    $stmt = $conn->prepare("SELECT hash, companyname FROM company WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {

        $hash = $row['hash'];
        $company = $row['companyname'];

        // ✅ Activation Email (sent when button clicked)
        $message = '
        <html>
        <body style="font-family:Arial,sans-serif;background:#f6f6f6;padding:20px;">
            <div style="max-width:600px;margin:auto;background:#ffffff;padding:20px;border-radius:6px;">
                <h2 style="color:#2c3e50;">Verify Your Account</h2>
                <p>Dear <strong>'.$company.'</strong>,</p>
                <p>Please click the button below to verify your account:</p>

                <a href="https://www.udhyog.com/email_company.php?code='.$hash.'"
                   style="background:#29C5F6;color:#fff;padding:10px 15px;
                          text-decoration:none;border-radius:5px;">
                   Verify Account
                </a>

                <p>If you did not request this, please ignore this email.</p>
            </div>
        </body>
        </html>';

        $headers = "From: info@udhyog.com\r\n";
        $headers .= "Reply-To: contactus@udhyog.com\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        // ✅ Send email every time button clicked
        mail($email, "Verify Your Udhyog Account", $message, $headers);

        $_SESSION['msg'] = "Verification email sent! Check your inbox.";
        header("Location: login-company.php");
        exit;

    } else {
        $_SESSION['msg'] = "Email not found!";
        header("Location: login-company.php");
        exit;
    }
}

if (isset($_GET['code'])) {

    $code = mysqli_real_escape_string($conn, $_GET['code']);

    // Check activation code
    $stmt = $conn->prepare("SELECT email, companyname FROM company WHERE hash=? LIMIT 1");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {

        // Activate account
        $active = 1;
        $stmt2 = $conn->prepare("UPDATE company SET active=? WHERE hash=?");
        $stmt2->bind_param("is", $active, $code);
        $stmt2->execute();

        $email = $row['email'];
        $company = $row['companyname'];

        // Email Body (HTML)
        $message = '
        <html>
        <head>
            <title>Account Activated</title>
        </head>
        <body style="font-family:Arial,sans-serif;background:#f6f6f6;padding:20px;">
            <div style="max-width:600px;margin:auto;background:#ffffff;padding:20px;border-radius:6px;">
                <h2 style="color:#2c3e50;">Account Activated 🎉</h2>
                <p>Dear <strong>'.$company.'</strong>,</p>
                <p>Your company account on <b>Udhyog.com</b> has been successfully activated.</p>
                <p>You can now log in and start posting jobs.</p>
                <br>
                <a href="https://udhyog.com/login-company.php"
                   style="background:#3498db;color:#fff;padding:10px 15px;
                          text-decoration:none;border-radius:4px;">
                   Login Now
                </a>
                <br><br>
                <p>Regards,<br><b>Udhyog Team</b></p>
                <hr>
                <p style="font-size:12px;color:#777;">
                Udhyog Solutions Pvt Ltd<br>
                Chennai, India<br>
                Support: contactus@udhyog.com
                </p>
            </div>
        </body>
        </html>';

        // Email headers
        $headers = "From: info@udhyog.com\r\n";
        $headers .= "Reply-To: contactus@udhyog.com\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

        // Send email
        mail($email, "Your Udhyog account is now active", $message, $headers);

        $_SESSION['msg'] = "Account activated successfully!";
        header("Location: login-company.php?status=activated");
        exit;

    } else {

        $_SESSION['msg'] = "Invalid or expired activation link.";
        header("Location: error.php");
        exit;
    }

} else {
    header("Location: index.php");
    exit;
}
?>