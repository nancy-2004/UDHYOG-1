<?php
session_start();
require_once("db.php");


if(isset($_POST["forgot-password"])){
    $input = trim($_POST["identifier"]);
    
    if(empty($input)){
        $error_message = "Please enter your Email or Mobile Number.";
    } else {
       
        if(filter_var($input, FILTER_VALIDATE_EMAIL)){
            $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        } else {
            $stmt = $conn->prepare("SELECT * FROM users WHERE contactno=?");
        }
        $stmt->bind_param("s", $input);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if($user){
            // Store user id in session for OTP verification step
            $_SESSION['reset_user_id']   = $user['id_user'];
            $_SESSION['reset_user_name'] = $user['firstname'];
            $_SESSION['reset_user_type'] = 'user'; // jobseeker
            // In production: generate & send real OTP via SMS/email
            // For demo, OTP is 1234
            $_SESSION['reset_otp'] = '1234';
            $show_otp = true;
        } else {
            $error_message = "No account found with this Email / Mobile Number.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Forgot Password - Udhyog Job Portal</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">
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
  <link rel="stylesheet" href="css/modern-ui-enhancements.css">
</head>

<style>
  body { background: linear-gradient(to top, #4e9885, #ffffff); font-family: "roboto", sans-serif !important; }
  .dropdown-header { font-size:14px; color:black; font-weight:800!important; padding:3px 0px; }
  .nav-menu ul { margin:19px 0 0 0; }
  .nav-menu a { padding:10px!important; }
  .sf-arrows .sf-with-ul::after { display:none!important; }

  /* ── Card ── */
  .forgot-card {
    background: #fff;
    border-radius: 16px;
    padding: 40px 36px 32px;
    max-width: 460px;
    margin: 60px auto 40px;
    box-shadow: 0 8px 40px rgba(0,0,0,.12);
  }
  .forgot-card .icon-wrap {
    width: 64px; height: 64px;
    background: linear-gradient(135deg, #29C8E8, #0a74da);
    border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 8px 24px rgba(10,116,218,.25);
  }
  .forgot-card .icon-wrap i { font-size: 28px; color:#fff; }
  .forgot-card h2 { font-size:22px; font-weight:800; color:#1a1f2e; text-align:center; margin-bottom:6px; font-family:'Raleway',sans-serif; }
  .forgot-card .sub { font-size:13px; color:#6b7280; text-align:center; margin-bottom:28px; line-height:1.55; }
  .forgot-card .form-control { height:46px; border-radius:10px; font-size:14px; border:2px solid #e5e7eb; transition:border-color .2s; }
  .forgot-card .form-control:focus { border-color:#0a74da; box-shadow:0 0 0 3px rgba(10,116,218,.12); outline:none; }
  .forgot-card .btn-submit {
    width:100%; padding:13px; border:none; border-radius:12px;
    background:linear-gradient(135deg,#0a74da,#0558a8);
    color:#fff; font-size:15px; font-weight:700; cursor:pointer;
    box-shadow:0 4px 16px rgba(10,116,218,.3);
    transition:opacity .2s, transform .14s;
    font-family:'Raleway',sans-serif;
  }
  .forgot-card .btn-submit:hover { opacity:.9; transform:translateY(-1px); }
  .forgot-card .back-link { text-align:center; margin-top:16px; font-size:13px; color:#6b7280; }
  .forgot-card .back-link a { color:#0a74da; font-weight:600; }
  .alert-err { background:#fff1f1; border:1px solid #fca5a5; color:#dc2626; border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px; }
  .alert-ok  { background:#f0fdf4; border:1px solid #86efac; color:#16a34a; border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:16px; }

  /* ── OTP MODAL ── */
  #otpModalOverlay {
    display:none; position:fixed; inset:0;
    background:rgba(10,20,40,0.72);
    backdrop-filter:blur(6px); -webkit-backdrop-filter:blur(6px);
    z-index:99999; align-items:center; justify-content:center;
  }
  #otpModalOverlay.active { display:flex; }
  .otp-modal {
    background:#fff; border-radius:20px; padding:40px 36px 32px;
    width:100%; max-width:400px; margin:16px;
    box-shadow:0 24px 64px rgba(0,0,0,.22);
    position:relative; text-align:center;
    animation:modalPop .32s cubic-bezier(.34,1.56,.64,1) both;
  }
  @keyframes modalPop { from{transform:scale(.88) translateY(20px);opacity:0} to{transform:scale(1) translateY(0);opacity:1} }
  .otp-close-btn { position:absolute; top:14px; right:18px; background:none; border:none; font-size:20px; color:#aaa; cursor:pointer; }
  .otp-close-btn:hover { color:#333; }
  .otp-icon-wrap { width:62px; height:62px; background:linear-gradient(135deg,#29C8E8,#0a74da); border-radius:18px; display:flex; align-items:center; justify-content:center; margin:0 auto 18px; box-shadow:0 8px 24px rgba(10,116,218,.28); }
  .otp-icon-wrap i { font-size:26px; color:#fff; }
  .otp-modal h3 { font-size:20px; font-weight:800; color:#1a1f2e; margin-bottom:6px; font-family:'Raleway',sans-serif; }
  .otp-modal p.otp-desc { font-size:13px; color:#6b7280; margin-bottom:28px; line-height:1.55; }
  .otp-modal p.otp-desc strong { color:#1a1f2e; }
  .otp-inputs { display:flex; justify-content:center; gap:12px; margin-bottom:8px; }
  .otp-digit { width:58px; height:62px; border:2px solid #dde2ea; border-radius:12px; font-size:26px; font-weight:800; text-align:center; color:#1a1f2e; background:#f8fafc; outline:none; transition:border-color .18s,box-shadow .18s,transform .14s,background .18s; font-family:'Montserrat',sans-serif; caret-color:transparent; }
  .otp-digit:focus { border-color:#0a74da; box-shadow:0 0 0 4px rgba(10,116,218,.13); background:#fff; transform:translateY(-3px) scale(1.06); }
  .otp-digit.otp-filled  { border-color:#29C8E8; background:#f0fbff; }
  .otp-digit.otp-error   { border-color:#ef4444; background:#fff5f5; animation:otpShake .38s ease; }
  .otp-digit.otp-success { border-color:#22c55e; background:#f0fdf4; }
  @keyframes otpShake { 0%,100%{transform:translateX(0)} 20%{transform:translateX(-5px)} 40%{transform:translateX(5px)} 60%{transform:translateX(-3px)} 80%{transform:translateX(3px)} }
  .otp-status { min-height:18px; font-size:12.5px; font-weight:600; margin-bottom:20px; }
  .otp-status.err { color:#ef4444; }
  .otp-status.ok  { color:#22c55e; }
  .otp-verify-btn { width:100%; padding:13px; background:linear-gradient(135deg,#0a74da,#0558a8); color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer; box-shadow:0 4px 16px rgba(10,116,218,.3); font-family:'Raleway',sans-serif; transition:opacity .2s,transform .14s; }
  .otp-verify-btn:hover { opacity:.9; transform:translateY(-1px); }
  .otp-verify-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; }
  .otp-resend-row { margin-top:16px; font-size:12.5px; color:#6b7280; }
  .otp-resend-row button { background:none; border:none; color:#0a74da; font-weight:700; cursor:pointer; padding:0; font-size:12.5px; }
  .otp-resend-row button:disabled { color:#aaa; cursor:default; }
  #otpTimer { font-weight:700; color:#0a74da; }
  .otp-success-inner { display:none; flex-direction:column; align-items:center; padding:8px 0 4px; }
  .otp-success-inner.show { display:flex; }
  .otp-check-circle { width:72px; height:72px; border-radius:50%; background:linear-gradient(135deg,#29C8E8,#22c55e); display:flex; align-items:center; justify-content:center; margin-bottom:16px; animation:popBounce .45s cubic-bezier(.22,.61,.36,1) both; box-shadow:0 8px 24px rgba(34,197,94,.28); }
  @keyframes popBounce { from{transform:scale(0);opacity:0} to{transform:scale(1);opacity:1} }
  .otp-check-circle i { font-size:32px; color:#fff; }
  .otp-success-inner h4 { font-size:18px; font-weight:800; color:#1a1f2e; margin-bottom:6px; font-family:'Raleway',sans-serif; }
  .otp-success-inner p { font-size:13px; color:#6b7280; }
  @media (max-width:480px) {
    .otp-modal { padding:32px 20px 28px; }
    .otp-digit { width:50px; height:56px; font-size:22px; border-radius:10px; }
    .otp-inputs { gap:8px; }
  }
</style>

<body id="body">

  <section id="topbar" class="d-none d-lg-block">
    <div class="container">
      <div class="d-flex flex-row justify-content-between">
        <div class="contact-info d-flex justify-content-center align-items-center">
          <i class="fa fa-envelope-o"></i> <a href="mailto:contactus@udhyog.com">contactus@udhyog.com</a>
          <i class="fa fa-phone"></i> 9840684189
        </div>
        <div class="social-links">
          <a href="https://twitter.com/udhyogjobsite" class="twitter"><i class="fa fa-twitter"></i></a>
          <a href="https://www.facebook.com/udhyog.jobsite.5" class="facebook"><i class="fa fa-facebook"></i></a>
          <a href="https://www.instagram.com/udhyogjob/" class="instagram"><i class="fa fa-instagram"></i></a>
          <a href="https://t.me/udhyogjobs" class="telegram"><i class="fa fa-telegram"></i></a>
          <a href="https://www.linkedin.com/in/udhyog-jobsite-667b2417b/" class="linkedin"><i class="fa fa-linkedin"></i></a>
          <a href="https://www.youtube.com/watch?v=P6MLtAeYqKA/" class="youtube"><i class="fa fa-youtube"></i></a>
        </div>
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
          <li class="menu-has-children"><a href="login-company.php">POST A JOB</a></li>
          <li class="menu-has-children"><a href="#">JOBSEEKER</a>
            <ul>
              <li><a href="register-candidates.php">JobSeeker Register</a></li>
              <li><a href="login-candidates.php">JobSeeker Login</a></li>
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">EMPLOYER</a>
            <ul>
              <li><a href="register-company.php">Employer Register</a></li>
              <li><a href="login-company.php">Employer Login</a></li>
            </ul>
          </li>
          <li class="menu-has-children"><a href="#">LOGIN</a>
            <ul>
              <li><a href="login-candidates.php">JobSeeker Login</a></li>
              <li><a href="login-company.php">Employer login</a></li>
            </ul>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <main id="main">
    <section class="jobs">
      <div class="container">

        <div class="forgot-card">
          <h2>Forgot Password?</h2>
          <p class="sub">Enter your registered Email or Mobile Number.<br>We'll send you an OTP to reset your password.</p>

          <?php if(!empty($error_message)) { ?>
            <div class="alert-err"><i class="fa fa-exclamation-circle"></i> <?php echo $error_message; ?></div>
          <?php } ?>

          <form method="post" id="forgotForm">
            <div class="form-group">
              <input type="text" name="identifier" id="identifier" class="form-control"
                placeholder="Email or Mobile Number" required
                value="<?php echo isset($_POST['identifier']) ? htmlspecialchars($_POST['identifier']) : ''; ?>">
            </div>
            <div class="form-group" style="margin-top:16px;">
              <button type="submit" name="forgot-password" class="btn-submit">
                <i class="fa fa-paper-plane" style="margin-right:6px;"></i> Send OTP
              </button>
            </div>
          </form>

          <div class="back-link">
            <a href="login-candidates.php"><i class="fa fa-arrow-left"></i> Back to Login</a>
          </div>
        </div>

      </div>
    </section>
  </main>

  <!-- OTP Modal -->
  <div id="otpModalOverlay">
    <div class="otp-modal" role="dialog" aria-modal="true">

      <button class="otp-close-btn" id="otpCloseBtn">&times;</button>

      <div id="otpMainContent">
        </div>
        <h3>OTP Verification</h3>
        <p class="otp-desc">
          Enter the 4-digit code sent to<br>
          <strong id="otpDisplay"></strong>
        </p>

        <div class="otp-inputs">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d1">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d2">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d3">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off" id="d4">
        </div>

        <div class="otp-status" id="otpStatus"></div>
        <button class="otp-verify-btn" id="otpVerifyBtn">Verify &amp; Continue</button>

        <div class="otp-resend-row">
          Didn't receive it?
          <button id="otpResendBtn" disabled>Resend OTP</button>
          &nbsp;in&nbsp;<span id="otpTimer">30s</span>
        </div>
      </div>

    

    </div>
  </div>

  <footer class="nb-footer wow fadeInUp">
    <?php include "footer.php"; ?>
  </footer>

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <script src="lib/jquery/jquery.min.js"></script>
  <script src="lib/jquery/jquery-migrate.min.js"></script>
  <script src="lib/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="lib/superfish/hoverIntent.js"></script>
  <script src="lib/superfish/superfish.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/sticky/sticky.js"></script>
  <script src="js/main.js"></script>

  <?php if(!empty($show_otp)) { ?>
  <script>
  (function(){
    const CORRECT_OTP  = '1234'; // demo — replace with real OTP in production
    const digits       = [document.getElementById('d1'),document.getElementById('d2'),document.getElementById('d3'),document.getElementById('d4')];
    const overlay      = document.getElementById('otpModalOverlay');
    const statusEl     = document.getElementById('otpStatus');
    const verifyBtn    = document.getElementById('otpVerifyBtn');
    const resendBtn    = document.getElementById('otpResendBtn');
    const timerEl      = document.getElementById('otpTimer');
    const mainContent  = document.getElementById('otpMainContent');
    const successInner = document.getElementById('otpSuccessInner');
    let   timerInterval;

    // Auto-open modal since OTP was triggered
    const inputVal = "<?php echo isset($_POST['identifier']) ? htmlspecialchars($_POST['identifier']) : ''; ?>";
    document.getElementById('otpDisplay').textContent = inputVal.length > 4
      ? inputVal.substring(0,2) + '****' + inputVal.slice(-2)
      : inputVal;

    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    setTimeout(() => digits[0].focus(), 200);
    startTimer();

    // Close
    document.getElementById('otpCloseBtn').addEventListener('click', () => {
      overlay.classList.remove('active');
      document.body.style.overflow = '';
      clearInterval(timerInterval);
    });
    overlay.addEventListener('click', (e) => {
      if(e.target === overlay){ overlay.classList.remove('active'); document.body.style.overflow=''; clearInterval(timerInterval); }
    });

    // Digit input
    digits.forEach(function(box, idx){
      box.addEventListener('input', function(){
        box.value = box.value.replace(/\D/g,'');
        if(box.value){ box.classList.add('otp-filled'); box.classList.remove('otp-error'); if(idx < digits.length-1) digits[idx+1].focus(); }
        else { box.classList.remove('otp-filled'); }
        clearStatus();
      });
      box.addEventListener('keydown', function(e){
        if(e.key==='Backspace' && !box.value && idx > 0){ digits[idx-1].focus(); digits[idx-1].value=''; digits[idx-1].classList.remove('otp-filled'); }
        if(e.key==='Enter') doVerify();
      });
      box.addEventListener('paste', function(e){
        e.preventDefault();
        const pasted = (e.clipboardData||window.clipboardData).getData('text').replace(/\D/g,'');
        [...pasted].forEach((ch,i)=>{ if(i<digits.length){ digits[i].value=ch; digits[i].classList.add('otp-filled'); } });
        digits[Math.min(pasted.length,digits.length-1)].focus();
      });
    });

    verifyBtn.addEventListener('click', doVerify);

    function doVerify(){
      const entered = digits.map(d=>d.value).join('');
      if(entered.length < 4){
        digits.forEach(d=>{ if(!d.value) d.classList.add('otp-error'); });
        setStatus('Please enter all 4 digits.','err');
        setTimeout(()=>digits.forEach(d=>d.classList.remove('otp-error')),500);
        return;
      }
      if(entered === CORRECT_OTP){
        digits.forEach(d=>{ d.classList.remove('otp-error','otp-filled'); d.classList.add('otp-success'); });
        setStatus('OTP verified!','ok');
        verifyBtn.disabled = true;
        clearInterval(timerInterval);
        setTimeout(()=>{ mainContent.style.display='none'; successInner.classList.add('show'); }, 350);
        // ✅ Redirect to reset password page
        setTimeout(()=>{ window.location.href = 'reset_password.php'; }, 2000);
      } else {
        digits.forEach(d=>{ d.classList.add('otp-error'); d.classList.remove('otp-filled'); });
        setStatus('Incorrect OTP. Please try again.','err');
        setTimeout(()=>{ digits.forEach(d=>{ d.value=''; d.classList.remove('otp-error'); }); digits[0].focus(); },500);
      }
    }

    function setStatus(msg,type){ statusEl.textContent=msg; statusEl.className='otp-status '+type; }
    function clearStatus(){ statusEl.textContent=''; statusEl.className='otp-status'; }

    function startTimer(){
      clearInterval(timerInterval);
      let secs=30; timerEl.textContent=secs+'s'; resendBtn.disabled=true;
      timerInterval = setInterval(()=>{
        secs--; timerEl.textContent=secs+'s';
        if(secs<=0){ clearInterval(timerInterval); timerEl.textContent=''; resendBtn.disabled=false; }
      },1000);
    }

    resendBtn.addEventListener('click',()=>{
      digits.forEach(d=>{ d.value=''; d.className='otp-digit'; });
      digits[0].focus();
      setStatus('OTP resent! (Use 1234 for demo)','ok');
      setTimeout(clearStatus,3000);
      startTimer();
    });
  })();
  </script>
  <?php } ?>

  <script>
    $(document).ready(function(){
      if($(window).width() < 768){
        $('.menu-has-children > a').on('click',function(e){
          e.preventDefault();
          var parent=$(this).parent();
          parent.toggleClass('active').children('ul').slideToggle(300);
          parent.siblings('.menu-has-children').removeClass('active').children('ul').slideUp(300);
        });
      }
    });
  </script>

</body>
</html>