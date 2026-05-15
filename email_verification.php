<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once("db.php");

if (isset($_GET['code'])) {

    $code = $_GET['code'];

    // Check activation code
    $stmt = $conn->prepare("SELECT id_user, email, firstname, active FROM users WHERE hash=? LIMIT 1");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {

        if ($row['active'] == 0) {

            // Activate account
            $active = 1;
            $stmt2 = $conn->prepare("UPDATE users SET active=? WHERE hash=?");
            $stmt2->bind_param("is", $active, $code);
            $stmt2->execute();

            $email = $row['email'];
            $name = $row['firstname'];

            // Email body
            $message = '
            <html>
            <body style="font-family:Arial,sans-serif;background:#f6f6f6;padding:20px;">
                <div style="max-width:600px;margin:auto;background:#ffffff;padding:20px;border-radius:6px;">
                    <h2 style="color:#2c3e50;">Account Activated 🎉</h2>
                    <p>Dear <strong>'.$name.'</strong>,</p>
                    <p>Your Udhyog account has been successfully verified.</p>
                    <p>You can now log in and apply for jobs.</p>
                    <br>
                    <a href="https://udhyog.com/login-candidates.php"
                       style="background:#28a745;color:#fff;padding:10px 15px;
                              text-decoration:none;border-radius:4px;">
                       Login Now
                    </a>
                    <br><br>
                    <p>Regards,<br><b>Udhyog Team</b></p>
                </div>
            </body>
            </html>';

            $headers = "From: info@udhyog.com\r\n";
            $headers .= "Reply-To: contactus@udhyog.com\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

            mail($email, "Your Udhyog account is now active", $message, $headers);

            $_SESSION['msg'] = "Your account has been activated successfully!";
            header("Location: login-candidates.php?status=activated");
            exit;

        } else {

            $_SESSION['msg'] = "Your account is already active.";
            header("Location: login-candidates.php");
            exit;
        }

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
