<?php
require_once("db.php");

if (isset($_POST['save'])) {

  $name = $_POST['name'];
  $email = $_POST['email'];
  $contactno = $_POST['contactno'];
  $description = $_POST['title'];
  $message = $_POST['message'];

  $sql = "INSERT INTO contact(name,email,contactno,description,message)
VALUES('$name','$email','$contactno','$description','$message')";

  if ($conn->query($sql) == TRUE) {

    $to = "rithika.mdq@gmail.com";
    $subject = "New Contact Message - Udhyog";

    $headers = "";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers = "From: info@udhyog.com\r\n";


    $msg = "
<html>
<body style='font-family:Arial;background:#f5f5f5;padding:20px;'>

<center>
<table width='600' style='background:#ffffff;border:1px solid #ddd;padding:20px;'>

<tr>
<td style='background:#9d87fb;color:white;padding:12px;font-size:20px;'>
<b>Udhyog Contact Form</b>
</td>
</tr>

<tr>
<td style='padding:20px;'>

<p><b>Name:</b> $name</p>

<p><b>Email:</b> $email</p>

<p><b>Phone:</b> $contactno</p>

<p><b>Subject:</b> $description</p>

<p><b>Message:</b><br>$message</p>

</td>
</tr>

</table>
</center>

</body>
</html>
";

    if (mail($to, $subject, $msg, $headers)) {
      echo "<script>alert('Message Sent Successfully');</script>";
    } else {
      echo "<script>alert('Mail sending failed');</script>";
    }
  }
}
