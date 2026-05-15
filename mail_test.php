<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php

session_start();
require_once(__DIR__ . "/db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ===== LOAD PHPMailer CORRECTLY ===== */
require_once(__DIR__ . '/PHPMailer/src/Exception.php');
require_once(__DIR__ . '/PHPMailer/src/PHPMailer.php');
require_once(__DIR__ . '/PHPMailer/src/SMTP.php');

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host       = 'smtp.udhyog.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@udhyog.com';
    $mail->Password   = SMTP_PASS;   // already working in activation
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('info@udhyog.com', 'Udhyog');
    $mail->addAddress('yourgmail@gmail.com'); // change to your email

    $mail->isHTML(true);
    $mail->Subject = 'Test Mail';
    $mail->Body    = '<h3>Mail is working using correct path ✅</h3>';
    $mail->AltBody = 'Mail is working';

    $mail->send();

    echo "<h2 style='color:green;'>Mail Sent Successfully ✅</h2>";

} catch (Exception $e) {
    echo "<h2 style='color:red;'>Mail Error ❌</h2>";
    echo $mail->ErrorInfo;
}
?>
