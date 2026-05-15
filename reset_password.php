<?php
session_start();
require_once("db.php");

if(empty($_SESSION['reset_user_id'])){
    header("Location: forgetpassword.php");
    exit();
}

$success_message = '';
$error_message   = '';

if(isset($_POST['reset-password'])){
    $new_password     = $_POST['member_password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($new_password) || empty($confirm_password)){
        $error_message = "Both fields are required.";
    } elseif($new_password !== $confirm_password){
        $error_message = "Both passwords should be the same!";
    } else {
        $hashed    = base64_encode(strrev(md5($new_password)));
        $user_id   = $_SESSION['reset_user_id'];
        $user_type = $_SESSION['reset_user_type'] ?? 'user';

        if($user_type === 'company'){
            $stmt = $conn->prepare("UPDATE company SET password=? WHERE id_company=?");
        } else {
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id_user=?");
        }
        $stmt->bind_param("si", $hashed, $user_id);

        if($stmt->execute()){
            unset($_SESSION['reset_user_id'], $_SESSION['reset_user_name'], $_SESSION['reset_user_type'], $_SESSION['reset_otp']);
            $success_message = "success";
            $redirect_to = ($user_type === 'company') ? 'login-company.php' : 'login-candidates.php';
        } else {
            $error_message = "Something went wrong: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Reset Password - Udhyog</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link rel="icon" type="image/png" sizes="32x32" href="img/favicon.png">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="lib/animate/animate.min.css" rel="stylesheet">
  <link href="lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="lib/magnific-popup/magnific-popup.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <link href="css/theme.css" rel="stylesheet">
  <link rel="stylesheet" href="css1/plugins.css">
  <link rel="stylesheet" href="css1/main.css">
</head>

<style>
  body { background: linear-gradient(to top, #4e9885, #ffffff); font-family:"roboto",sans-serif!important; }
  .nav-menu ul { margin:19px 0 0 0; }
  .nav-menu a { padding:10px!important; }

  .reset-card {
    background:#fff; border-radius:12px; padding:36px 32px 28px;
    max-width:420px; margin:60px auto 40px;
    box-shadow:0 6px 30px rgba(0,0,0,.10);
  }
  .reset-card h2 {
    font-size:20px; font-weight:800; color:#1a1f2e;
    text-align:center; margin-bottom:24px;
    font-family:'Raleway',sans-serif;
  }
  .reset-card label { font-size:13px; font-weight:600; color:#374151; margin-bottom:5px; display:block; }
  .reset-card .form-control {
    height:44px; border-radius:8px; font-size:14px;
    border:1px solid #d1d5db;
  }
  .reset-card .form-control:focus {
    border-color:#3c8dbc; box-shadow:none; outline:none;
  }
  .btn-reset {
    width:100%; padding:12px; border:none; border-radius:8px;
    background:#3c8dbc; color:#fff;
    font-size:15px; font-weight:700; cursor:pointer;
    margin-top:8px; transition:background .2s;
  }
  .btn-reset:hover { background:#2a6f99; }

  .alert-err { background:#fff1f1; border:1px solid #fca5a5; color:#dc2626; border-radius:6px; padding:9px 14px; font-size:13px; margin-bottom:14px; }

  #validation-message { color:red; font-size:13px; margin-bottom:10px; font-weight:600; }

  /* Success overlay */
  .success-overlay { display:none; position:fixed; inset:0; background:rgba(10,20,40,.72); backdrop-filter:blur(6px); z-index:99999; align-items:center; justify-content:center; }
  .success-overlay.show { display:flex; }
  .success-box { background:#fff; border-radius:16px; padding:36px 32px; text-align:center; max-width:360px; width:100%; margin:16px; box-shadow:0 24px 64px rgba(0,0,0,.22); animation:popIn .32s cubic-bezier(.34,1.56,.64,1) both; }
  @keyframes popIn { from{transform:scale(.88);opacity:0} to{transform:scale(1);opacity:1} }
  .success-box h3 { font-size:20px; font-weight:800; color:#1a1f2e; margin-bottom:8px; font-family:'Raleway',sans-serif; }
  .success-box p { font-size:13px; color:#6b7280; }
  .success-tick { width:70px; height:70px; border-radius:50%; background:linear-gradient(135deg,#29C8E8,#22c55e); display:flex; align-items:center; justify-content:center; margin:0 auto 18px; box-shadow:0 6px 20px rgba(34,197,94,.28); animation:popBounce .45s cubic-bezier(.22,.61,.36,1) both; }
  @keyframes popBounce { from{transform:scale(0);opacity:0} to{transform:scale(1);opacity:1} }
  .success-tick i { font-size:32px; color:#fff; }
</style>

<body id="body">

  <section id="topbar" class="d-none d-lg-block">
    <div class="container clearfix">
      <div class="contact-info float-left">
        <i class="fa fa-envelope-o"></i> <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a>
        <i class="fa fa-phone"></i> 9840684189
      </div>
      <div class="social-links float-right">
        <a href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
        <a href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
        <a href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
        <a href="https://t.me/udhyogjobs" class="google-plus"><i class="fa fa-telegram"></i></a>
        <a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
      </div>
    </div>
  </section>

  <header id="header">
    <div class="container">
      <div id="logo" class="pull-left">
        <h1><a href="index.php"><img src="img/udhyog.png" alt="Udhyog Job Portal"></a></h1>
      </div>
      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-has-children"><a href="login-candidates.php">JOBSEEKER LOGIN</a></li>
          <li class="menu-has-children"><a href="login-company.php">EMPLOYER LOGIN</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main">
    <section class="jobs">
      <div class="container">

        <div class="reset-card">
          <h2>Reset Password</h2>

          <?php if(!empty($error_message)) { ?>
            <div class="alert-err"><?php echo $error_message; ?></div>
          <?php } ?>

          <form name="frmReset" id="frmReset" method="post" onsubmit="return validate_password_reset();">

            <div id="validation-message"></div>

            <div class="form-group">
              <label>New Password</label>
              <input type="password" name="member_password" id="member_password" class="form-control" placeholder="Enter new password" required>
            </div>

            <div class="form-group" style="margin-top:14px;">
              <label>Confirm Password</label>
              <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm new password" required>
            </div>

            <button type="submit" name="reset-password" class="btn-reset">Reset Password</button>

          </form>
        </div>

      </div>
    </section>
  </main>

  <!-- Success Overlay -->
  

  <footer class="nb-footer wow fadeInUp">
    <?php include "footer.php"; ?>
  </footer>

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>
  <script src="lib/magnific-popup/magnific-popup.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>
  <script src="js/main.js"></script>

  <script>
    function validate_password_reset() {
      var pw  = document.getElementById("member_password").value;
      var cf  = document.getElementById("confirm_password").value;
      var msg = document.getElementById("validation-message");
      if(pw === "" || cf === "") {
        msg.innerHTML = "Please enter new password!";
        return false;
      }
      if(pw !== cf) {
        msg.innerHTML = "Both passwords should be the same!";
        return false;
      }
      return true;
    }

    <?php if($success_message === 'success') { ?>
    setTimeout(function(){
      window.location.href = '<?php echo $redirect_to; ?>';
    }, 2500);
    <?php } ?>

    $(document).ready(function(){
      if($(window).width() < 768){
        $('.menu-has-children > a').on('click', function(e){
          e.preventDefault();
          var parent = $(this).parent();
          parent.toggleClass('active').children('ul').slideToggle(300);
          parent.siblings('.menu-has-children').removeClass('active').children('ul').slideUp(300);
        });
      }
    });
  </script>

</body>
</html>