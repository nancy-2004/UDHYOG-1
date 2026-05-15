<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("db.php");

// Check database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check OTP verification - ADD THIS
if (!isset($_SESSION['otp_verified']) || $_SESSION['otp_verified'] !== true) {
    $_SESSION['registerError'] = "Please verify your email/phone first";
    header("Location: register-candidates.php");
    exit;
}

if (isset($_POST) && !empty($_POST)) {
    
    // Check required fields - ADD THIS
    $required = ['fname', 'email', 'password', 'contactno', 'designation'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            $_SESSION['registerError'] = "Please fill all required fields";
            header("Location: register-candidates.php");
            exit;
        }
    }
    
    $firstname = mysqli_real_escape_string($conn, $_POST['fname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $password = base64_encode(strrev(md5($password)));
    $contactno = mysqli_real_escape_string($conn, $_POST['contactno']);
    $quali = mysqli_real_escape_string($conn, $_POST['quali'] ?? '');
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization'] ?? '');
    $skills = mysqli_real_escape_string($conn, $_POST['skills'] ?? '');
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $exp = mysqli_real_escape_string($conn, $_POST['exp'] ?? '');
    $exp_month = mysqli_real_escape_string($conn, $_POST['exp_month'] ?? '');
    $loc = mysqli_real_escape_string($conn, $_POST['loc'] ?? '');
    $loc_other = mysqli_real_escape_string($conn, $_POST['loc_other'] ?? '');

    // Combine Experience
    if ($exp == "Fresher") {
        $final_exp = "Fresher";
    } else {
        preg_match('/\d+/', $exp, $match);
        $years = isset($match[0]) ? (int)$match[0] : 0;
        $months = (int)$exp_month;
        $final_exp = "";
        if ($years > 0) $final_exp .= $years . " year" . ($years > 1 ? "s " : " ");
        if ($months > 0) $final_exp .= $months . " month" . ($months > 1 ? "s" : "");
        $final_exp = trim($final_exp);
    }

    // Check duplicate email
    $sql = "SELECT email FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $_SESSION['registerError'] = "Email Already Exists!";
        header("Location: register-candidates.php");
        exit;
    }

    // Check duplicate mobile
    $sql = "SELECT contactno FROM users WHERE contactno='$contactno'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $_SESSION['registerError'] = "Mobile Number Already Exists!";
        header("Location: register-candidates.php");
        exit;
    }

    // Resume upload
    $file = "";
    if (!empty($_FILES['resume']['name'])) {
        $target_dir = "uploads/resume/";
        
        // Create directory if not exists - ADD THIS
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $base = basename($_FILES['resume']['name']);
        $resumeFileType = strtolower(pathinfo($base, PATHINFO_EXTENSION));
        $file = uniqid() . "." . $resumeFileType;
        $filename = $target_dir . $file;
        $uploadOk = 1;

        if ($_FILES["resume"]["size"] > 900000) {
            $_SESSION['registerError'] = "Your CV/Resume size is too large (max 900KB)";
            header("Location: register-candidates.php");
            exit;
        }
        if (!in_array($resumeFileType, ['doc', 'docx', 'pdf'])) {
            $_SESSION['registerError'] = "Only Doc, Docx, and PDF files are allowed.";
            header("Location: register-candidates.php");
            exit;
        }
        if ($uploadOk == 1) {
            if (!move_uploaded_file($_FILES["resume"]["tmp_name"], $filename)) {
                $_SESSION['registerError'] = "Failed to upload resume";
                header("Location: register-candidates.php");
                exit;
            }
        }
    }

    $hash = md5(uniqid());

    // FIXED: Correct INSERT query with ALL required fields
    $sql = "INSERT INTO users (
        firstname, 
        email, 
        password, 
        contactno, 
        designation, 
        resume, 
        hash, 
        skills, 
        quali, 
        specialization, 
        exp, 
        loc, 
        loc_other,
        active,
        is_verified,
        resumeheadline,
        materialstatus,
        gender,
        pancardno,
        aadharno,
        logo,
        fun_area,
        funother,
        role,
        industry,
        industryother,
        reason,
        other_reason,
        ctc_lac,
        ctc_tho,
        exp_lac,
        exp_tho,
        companyname,
        no_period
    ) VALUES (
        '$firstname',
        '$email',
        '$password',
        '$contactno',
        '$designation',
        '$file',
        '$hash',
        '$skills',
        '$quali',
        '$specialization',
        '$final_exp',
        '$loc',
        '$loc_other',
        1,  -- active = 1 (account active)
        1,  -- is_verified = 1 (email verified)
        '', -- resumeheadline
        '', -- materialstatus
        '', -- gender
        '', -- pancardno
        '', -- aadharno
        '', -- logo
        '', -- fun_area
        '', -- funother
        '', -- role
        '', -- industry
        '', -- industryother
        '', -- reason
        '', -- other_reason
        '', -- ctc_lac
        '', -- ctc_tho
        '', -- exp_lac
        '', -- exp_tho
        '', -- companyname
        ''  -- no_period
    )";

    // Execute query with error checking
    if ($conn->query($sql)) {
        // Clear OTP verification session
        unset($_SESSION['otp_verified']);
        
        // Get the inserted user ID
        $user_id = $conn->insert_id;
        
        // Send welcome email
        $to = $email;
        $subject = "Welcome to Udhyog.com - Registration Successful";
        $headers = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
        $headers .= "From: UDHYOG <info@udhyog.com>\r\n";

        $ms = "<html><body>
            <table style='max-width:600px;border:1px solid #e9e9e9' align='center' cellpadding='0' cellspacing='0'>
                 option(<td height='20'>)</td>
                 <tr>
                    <td align='center'>
                        <a href='https://www.udhyog.com' style='font-family:Verdana;font-size:35px;color:#00c0ef;text-decoration:none'>
                            UDHYOG<font color='#ed1b24'>.</font><font color='#00c0ef'>com</font>
                        </a>
                     </td>
                 </tr>
                 <tr>
                    <td height='20'> </td>
                 </tr>
                 <tr>
                    <td style='background:#eeeeee;border:1px dashed #dbdbdb;font-family:Arial;color:#787878;font-size:14px;padding:20px 30px'>
                        <p style='font-size:24px;color:#5e82a7'>Welcome to UDHYOG.COM</p>
                        <p>Dear $firstname,</p>
                        <p>Greetings from Udhyog.com!</p>
                        <p>
                            ✅ Your account has been <strong>successfully registered and activated</strong>
                            via OTP verification.<br><br>
                            You can now <a href='https://www.udhyog.com/login-candidates.php'>login here</a>
                            and start your job search.
                        </p>
                        <p>If you need any support, write to us at
                            <a href='mailto:contactus@udhyog.com'>contactus@udhyog.com</a>
                        </p>
                        <br>
                        <p>Thanks &amp; Regards,<br>
                            <font color='#00adef'>udhyog</font><font color='#ed1b24'>.</font><font color='#00c0ef'>com</font> Team
                        </p>
                    </td>
                 </tr>
                 <tr>
                    <td height='20'> </td>
                 </tr>
            </table>
        </body></html>";

        mail($to, $subject, $ms, $headers);

        // Success message and redirect
        echo "<script>
            alert('Registration Successful! You can now login.');
            window.location = 'login-candidates.php';
        </script>";
        exit;
        
    } else {
        // Show the actual MySQL error for debugging
        echo "Database Error: " . $conn->error . "<br>";
        echo "SQL Query: " . $sql . "<br>";
        error_log("Registration failed: " . $conn->error);
        exit;
    }
}

// Helper functions
function checkMobileNo($no, $conn) {
    $sql = "SELECT contactno FROM users WHERE contactno='$no'";
    $res = $conn->query($sql);
    return ($res->num_rows > 0);
}

function random_string($length) {
    $key = '';
    $keys = array_merge(range(0, 9), range('a', 'z'));
    for ($i = 0; $i < $length; $i++) {
        $key .= $keys[array_rand($keys)];
    }
    return $key;
}
?>