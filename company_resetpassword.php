<?php
session_start();
require_once("db.php");

// ── Guard: only allow access if OTP was verified ──
if (!isset($_SESSION['reset_verified']) || $_SESSION['reset_verified'] !== true
    || !isset($_SESSION['reset_type'])   || $_SESSION['reset_type'] !== 'reset_company') {
    header("Location: company_forgetpassword.php");
    exit();
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newpass  = isset($_POST['newpass'])  ? trim($_POST['newpass'])  : '';
    $confpass = isset($_POST['confpass']) ? trim($_POST['confpass']) : '';

    if (empty($newpass) || strlen($newpass) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($newpass !== $confpass) {
        $error = "Passwords do not match.";
    } else {
        // Get mobile from session (stored with country code 91XXXXXXXXXX)
        $mobileWithCC = $_SESSION['reset_mobile'];
        // Strip country code to match DB format (10 digits)
        $mobile = preg_replace('/^91/', '', $mobileWithCC);
        $mobile = mysqli_real_escape_string($conn, $mobile);

        // Encrypt password same way as registration
        $encrypted = base64_encode(strrev(md5($newpass)));

        $sql    = "UPDATE company SET password='$encrypted' WHERE contactno='$mobile'";
        $result = $conn->query($sql);

        if ($result && $conn->affected_rows > 0) {
            // Clear all reset session vars
            unset($_SESSION['reset_verified']);
            unset($_SESSION['reset_mobile']);
            unset($_SESSION['reset_type']);

            $_SESSION['companyLoginSuccess'] = "Password reset successfully! Please login with your new password.";
            header("Location: login-company.php");
            exit();
        } else {
            $error = "old Password cannot be New password. Please try again. " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Reset Password - Employer | Udhyog.com</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link href="img/favicon.png" rel="icon">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700|Raleway:300,400,500,700,800" rel="stylesheet">
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(to top, #aaddd0, #ffffff); font-family:"roboto",sans-serif; }
    .reset-card { max-width:420px; margin:100px auto; background:#fff; border-radius:16px; padding:40px 36px; box-shadow:0 8px 40px rgba(0,0,0,.1); }
    .reset-card h2 { font-size:22px; font-weight:800; color:#1a1f2e; margin-bottom:6px; font-family:'Raleway',sans-serif; }
    .reset-card p.sub { font-size:13px; color:#6b7280; margin-bottom:28px; }
    .reset-card .form-control { height:46px; border-radius:10px; font-size:14px; }
    .reset-card .btn-primary { height:46px; border-radius:10px; font-size:15px; font-weight:700; background:#0a74da; border-color:#0a74da; width:100%; margin-top:8px; }
    .reset-card .btn-primary:hover { background:#0558a8; border-color:#0558a8; }
    .alert { border-radius:10px; font-size:13px; }
    .password-toggle { position:relative; }
    .password-toggle input { padding-right:40px; }
    .password-toggle .eye-btn { position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#aaa; padding:0; }
    .strength-bar { height:4px; border-radius:2px; margin-top:6px; transition:all .3s; }
    .back-link { text-align:center; margin-top:16px; font-size:13px; }
    .back-link a { color:#0a74da; text-decoration:none; }
  </style>
</head>
<body>
<div class="container">
  <div class="reset-card">
    <h2>Reset Password</h2>
    <p class="sub">Enter your new password below.</p>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label style="font-size:13px; font-weight:600;">New Password</label>
        <div class="password-toggle">
          <input type="password" name="newpass" id="newpass" class="form-control" placeholder="New password (min 6 chars)" required minlength="6">
          <button type="button" class="eye-btn" onclick="toggleEye('newpass','eye1')">
            <i class="fa fa-eye" id="eye1"></i>
          </button>
        </div>
        <div class="strength-bar" id="strengthBar" style="background:#eee;"></div>
        <small id="strengthText" style="font-size:11px; color:#888;"></small>
      </div>

      <div class="form-group">
        <label style="font-size:13px; font-weight:600;">Confirm Password</label>
        <div class="password-toggle">
          <input type="password" name="confpass" id="confpass" class="form-control" placeholder="Confirm new password" required>
          <button type="button" class="eye-btn" onclick="toggleEye('confpass','eye2')">
            <i class="fa fa-eye" id="eye2"></i>
          </button>
        </div>
        <small id="matchMsg" style="font-size:12px;"></small>
      </div>

      <button type="submit" class="btn btn-primary">
        <i class="fa fa-lock" style="margin-right:6px;"></i> Reset Password
      </button>
    </form>

    <div class="back-link">
      <a href="login-company.php">&#8592; Back to Login</a>
    </div>
  </div>
</div>

<script>
function toggleEye(inputId, iconId) {
  const input = document.getElementById(inputId);
  const icon  = document.getElementById(iconId);
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
  }
}

// Password strength indicator
document.getElementById('newpass').addEventListener('input', function() {
  const val = this.value;
  const bar = document.getElementById('strengthBar');
  const txt = document.getElementById('strengthText');
  let score = 0;
  if (val.length >= 6) score++;
  if (val.length >= 10) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const levels = [
    { color:'#ef4444', label:'Very weak' },
    { color:'#f97316', label:'Weak' },
    { color:'#eab308', label:'Fair' },
    { color:'#22c55e', label:'Strong' },
    { color:'#16a34a', label:'Very strong' },
  ];
  const lv = levels[Math.max(0, score - 1)] || levels[0];
  bar.style.background = lv.color;
  bar.style.width = (score * 20) + '%';
  txt.textContent = val.length ? lv.label : '';
  txt.style.color = lv.color;
});

// Password match checker
document.getElementById('confpass').addEventListener('input', function() {
  const msg = document.getElementById('matchMsg');
  if (this.value === document.getElementById('newpass').value) {
    msg.textContent = 'Passwords match ✓';
    msg.style.color = '#22c55e';
  } else {
    msg.textContent = 'Passwords do not match';
    msg.style.color = '#ef4444';
  }
});
</script>
</body>
</html>