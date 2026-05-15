<?php
session_start();
require_once("db.php");

if(isset($_POST['email']) && isset($_POST['password'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Generate all password formats
    $plain_md5    = md5($password);
    $base64_md5   = base64_encode(md5($password));
    $reversed_md5 = strrev(md5($password));
    $new_hash     = base64_encode(strrev(md5($password)));

    // Step 1: Check if email/contact exists (ignore password for now)
    $sql_email = "SELECT id_company, companyname, email, is_verified, active, password 
                  FROM company 
                  WHERE (email='$email' OR contactno='$email')";
    $result_email = $conn->query($sql_email);

    if($result_email->num_rows == 0) {
        // Email doesn't exist at all
        $_SESSION['companyLoginError'] = "<div class='alert alert-danger'>No account found with this email. <span class='close'>&times;</span></div>";
        header("Location: login-company.php");
        exit();
    }

    $row = $result_email->fetch_assoc();

    // Step 2: Verify password against all stored formats
    $db_password   = $row['password'];
    $password_valid = (
        $db_password === $plain_md5    ||
        $db_password === $base64_md5   ||
        $db_password === $reversed_md5 ||
        $db_password === $new_hash
    );

    if(!$password_valid) {
        // Email found but password is wrong
        $_SESSION['companyLoginError'] = "<div class='alert alert-danger'>Invalid email or password. Please try again. <span class='close'>&times;</span></div>";
        header("Location: login-company.php");
        exit();
    }

    // Step 3: Password matched — now check account status
    if($row['active'] == '2') {
        $userEmail = $row['email'];
        $_SESSION['companyLoginError'] = "
        <div style='display:flex;align-items:center;gap:12px;background:#fff8e1;border-left:5px solid #0ec4f6;border-radius:10px;padding:14px 18px;margin-bottom:20px;'>
            <span style='font-size:1.5rem;'>✉️</span>
            <div style='flex:1;font-family:Segoe UI,sans-serif;'>
                <strong style='color:#7a5c00;'>Account Not Active</strong>
                <p style='margin:2px 0 0;color:#9a7a1a;font-size:0.83rem;'>
                    Click below to receive your activation link.
                </p>
            </div>
            <a href='email_company.php?email=" . urlencode($userEmail) . "' 
               style='display:inline-flex;align-items:center;gap:6px;background:#f6c90e;color:#3d2e00;font-weight:600;font-size:0.88rem;padding:9px 18px;border-radius:7px;text-decoration:none;'>
               Verify Email
            </a>
        </div>";
        header("Location: login-company.php");
        exit();

    } else if($row['active'] == '0') {
        $_SESSION['companyLoginError'] = "<div class='alert alert-danger'>Your Account Is Rejected. Please Contact For More Info.</div>";
        header("Location: login-company.php");
        exit();

    } else if($row['active'] == '1') {
        $_SESSION['name']       = $row['companyname'];
        $_SESSION['id_company'] = $row['id_company'];
        header("Location: company/index.php");
        exit();

    } else if($row['active'] == '3') {
        $_SESSION['companyLoginError'] = "<div class='alert alert-danger'>Your Account Is Deactivated. Contact Udhyog Team For Reactivation.</div>";
        header("Location: login-company.php");
        exit();
    }

    $conn->close();
}