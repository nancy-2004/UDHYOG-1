<?php

use PHPMailer\PHPMailer\PHPMailer;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer(true);

$mail->SMTPDebug = 2;

$mail->isSMTP();
$mail->Host = 'udhyog.com';
$mail->SMTPAuth = true;

$mail->Username = 'services@udhyog.com';
$mail->Password = 'Udhyog@2026';

$mail->SMTPSecure = 'ssl';
$mail->Port = 465;

$mail->setFrom('services@udhyog.com', 'Udhyog');
$mail->addAddress('nancycelshiyag@gmail.com');

$mail->Subject = 'Test';
$mail->Body = 'Testing';

$mail->send();

echo "Done";
?>