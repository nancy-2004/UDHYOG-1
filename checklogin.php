<?php
session_start();
require_once("db.php");

if (isset($_POST['email']) && isset($_POST['password'])) {

    $login    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Step 1: Check if user exists by email or phone
    $user_sql = "SELECT id_user, firstname, email, is_verified, password 
                 FROM users 
                 WHERE email='$login' OR contactno='$login'";

    $user_result = $conn->query($user_sql);

    if ($user_result->num_rows == 0) {
        // No user found with that email/phone
        $_SESSION['loginError'] = "No account found with this email or phone number.";
        header("Location: login-candidates.php");
        exit();
    }

    $row = $user_result->fetch_assoc();

    // Step 2: Check password in all formats
    $plain_md5   = md5($password);
    $base64_md5  = base64_encode(md5($password));
    $reversed_md5 = strrev(md5($password));
    $new_hash    = base64_encode(strrev(md5($password)));

    $stored = $row['password'];
    $password_valid = (
        $stored === $plain_md5   ||
        $stored === $base64_md5  ||
        $stored === $reversed_md5 ||
        $stored === $new_hash
    );

    if (!$password_valid) {
        // User exists but password is wrong
        $_SESSION['loginError'] = "Incorrect password. Please try again.";
        header("Location: login-candidates.php");
        exit();
    }

    // Step 3: Upgrade password to new format if needed
    if ($stored !== $new_hash) {
        $id = $row['id_user'];
        $conn->query("UPDATE users SET password='$new_hash' WHERE id_user=$id");
    }

    // Step 4: Check verification
    if ($row['is_verified'] == '0') {
        $_SESSION['loginActiveError'] = "Your account is not verified. Please contact support.";
        header("Location: login-candidates.php");
        exit();
    }

    // Step 5: Set session and redirect
    $_SESSION['name']    = $row['firstname'];
    $_SESSION['id_user'] = $row['id_user'];
    $_SESSION['email']   = $row['email'];

 if (!empty($_GET['redirect'])) {
    header("Location: " . $_GET['redirect']);
} elseif (isset($_SESSION['callFrom'])) {
    $location = $_SESSION['callFrom'];
    unset($_SESSION['callFrom']);
    header("Location: " . $location);
} else {
    header("Location: user/index.php");
}
    exit();

} else {
    header("Location: login-candidates.php");
    exit();
}

$conn->close();
?>