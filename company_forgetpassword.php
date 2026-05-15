<?php
session_start();
require_once("db.php");
if (isset($_SESSION['id_company'])) {
    header("Location: company/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Forgot Password - Employer | Udhyog.com</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <link href="img/favicon.png" rel="icon">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700|Raleway:300,400,500,700,800|Montserrat:300,400,700" rel="stylesheet">
  <link href="lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    body { background: linear-gradient(to top, #aaddd0, #ffffff); font-family: "roboto", sans-serif; }

    /* ── OTP MODAL ── */
    #otpModalOverlay { display:none; position:fixed; inset:0; background:rgba(10,20,40,0.72); backdrop-filter:blur(6px); z-index:99999; align-items:center; justify-content:center; }
    #otpModalOverlay.active { display:flex; }
    .otp-modal { background:#fff; border-radius:20px; padding:40px 36px 32px; width:100%; max-width:400px; margin:16px; box-shadow:0 24px 64px rgba(0,0,0,.22); position:relative; text-align:center; animation:modalPop .32s cubic-bezier(.34,1.56,.64,1) both; }
    @keyframes modalPop { from{transform:scale(.88) translateY(20px);opacity:0} to{transform:scale(1) translateY(0);opacity:1} }
    .otp-close-btn { position:absolute; top:14px; right:18px; background:none; border:none; font-size:20px; color:#aaa; cursor:pointer; }
    .otp-close-btn:hover { color:#333; }
    .otp-modal h3 { font-size:20px; font-weight:800; color:#1a1f2e; margin-bottom:6px; font-family:'Raleway',sans-serif; }
    .otp-modal p.otp-desc { font-size:13px; color:#6b7280; margin-bottom:28px; line-height:1.55; }
    .otp-modal p.otp-desc strong { color:#1a1f2e; }
    .otp-inputs { display:flex; justify-content:center; gap:12px; margin-bottom:8px; }
    .otp-digit { width:58px; height:62px; border:2px solid #dde2ea; border-radius:12px; font-size:26px; font-weight:800; text-align:center; color:#1a1f2e; background:#f8fafc; outline:none; transition:border-color .18s,box-shadow .18s,transform .14s; caret-color:transparent; }
    .otp-digit:focus { border-color:#0a74da; box-shadow:0 0 0 4px rgba(10,116,218,.13); background:#fff; transform:translateY(-3px) scale(1.06); }
    .otp-digit.otp-filled { border-color:#29C8E8; background:#f0fbff; }
    .otp-digit.otp-error { border-color:#ef4444; background:#fff5f5; animation:otpShake .38s ease; }
    .otp-digit.otp-success { border-color:#22c55e; background:#f0fdf4; }
    @keyframes otpShake { 0%,100%{transform:translateX(0)} 20%{transform:translateX(-5px)} 40%{transform:translateX(5px)} 60%{transform:translateX(-3px)} 80%{transform:translateX(3px)} }
    .otp-status { min-height:18px; font-size:12.5px; font-weight:600; margin-bottom:20px; }
    .otp-status.err { color:#ef4444; }
    .otp-status.ok  { color:#22c55e; }
    .otp-verify-btn { width:100%; padding:13px; background:linear-gradient(135deg,#0a74da,#0558a8); color:#fff; border:none; border-radius:12px; font-size:15px; font-weight:700; cursor:pointer; transition:opacity .2s,transform .14s; font-family:'Raleway',sans-serif; }
    .otp-verify-btn:hover { opacity:.9; transform:translateY(-1px); }
    .otp-verify-btn:disabled { opacity:.5; cursor:not-allowed; transform:none; }
    .otp-resend-row { margin-top:16px; font-size:12.5px; color:#6b7280; }
    .otp-resend-row button { background:none; border:none; color:#0a74da; font-weight:700; cursor:pointer; padding:0; font-size:12.5px; }
    .otp-resend-row button:disabled { color:#aaa; cursor:default; }
    #otpTimer { font-weight:700; color:#0a74da; }
    .otp-success-inner { display:none; flex-direction:column; align-items:center; padding:8px 0 4px; }
    .otp-success-inner.show { display:flex; }
    .otp-check-circle { width:72px; height:72px; border-radius:50%; background:linear-gradient(135deg,#29C8E8,#22c55e); display:flex; align-items:center; justify-content:center; margin-bottom:16px; animation:popBounce .45s cubic-bezier(.22,.61,.36,1) both; }
    @keyframes popBounce { from{transform:scale(0);opacity:0} to{transform:scale(1);opacity:1} }
    .otp-check-circle i { font-size:32px; color:#fff; }
    .otp-success-inner h4 { font-size:18px; font-weight:800; color:#1a1f2e; margin-bottom:6px; }
    .otp-success-inner p { font-size:13px; color:#6b7280; }
    @media (max-width:480px) {
      .otp-modal { padding:32px 20px 28px; }
      .otp-digit { width:50px; height:56px; font-size:22px; }
      .otp-inputs { gap:8px; }
    }

    /* ── PAGE CARD ── */
    .forgot-card { max-width:420px; margin:80px auto; background:#fff; border-radius:16px; padding:40px 36px; box-shadow:0 8px 40px rgba(0,0,0,.1); }
    .forgot-card h2 { font-size:22px; font-weight:800; color:#1a1f2e; margin-bottom:6px; font-family:'Raleway',sans-serif; }
    .forgot-card p.sub { font-size:13px; color:#6b7280; margin-bottom:28px; }
    .forgot-card .form-control { height:46px; border-radius:10px; font-size:14px; }
    .forgot-card .btn-primary { height:46px; border-radius:10px; font-size:15px; font-weight:700; background:#0a74da; border-color:#0a74da; width:100%; }
    .forgot-card .btn-primary:hover { background:#0558a8; border-color:#0558a8; }
    .back-link { text-align:center; margin-top:16px; font-size:13px; }
    .back-link a { color:#0a74da; text-decoration:none; }
    .back-link a:hover { text-decoration:underline; }
    .alert { border-radius:10px; font-size:13px; }
  </style>
</head>
<body>

  <!-- Page card -->
  <div class="container">
    <div class="forgot-card">
      <h2>Forgot Password?</h2>
      <p class="sub">Enter your registered mobile number. We'll send you a 4-digit OTP to reset your password.</p>

      <?php if (isset($_SESSION['fpError'])) { ?>
        <div class="alert alert-danger"><?php echo $_SESSION['fpError']; unset($_SESSION['fpError']); ?></div>
      <?php } ?>

      <form id="fpForm">
        <div class="form-group">
          <label style="font-size:13px; font-weight:600;">Mobile Number</label>
          <input type="text" id="fpMobile" class="form-control" placeholder="Enter 10-digit mobile number" maxlength="10" required>
          <span id="mobileError" style="color:#ef4444; font-size:12px; margin-top:4px; display:none;">Please enter a valid 10-digit mobile number.</span>
        </div>
        <button type="submit" class="btn btn-primary">Send OTP</button>
      </form>

      <div class="back-link">
        <a href="login-company.php">&#8592; Back to Login</a>
      </div>
    </div>
  </div>

  <!-- OTP Modal -->
  <div id="otpModalOverlay">
    <div class="otp-modal" role="dialog" aria-modal="true">
      <button class="otp-close-btn" id="otpCloseBtn">&times;</button>
      <div id="otpMainContent">
        <h3>OTP Verification</h3>
        <p class="otp-desc">
          Enter the 4-digit code sent to<br>
          <strong id="otpPhoneDisplay">your number</strong>
        </p>
        <div class="otp-inputs">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" autocomplete="off" id="d1">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" autocomplete="off" id="d2">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" autocomplete="off" id="d3">
          <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" autocomplete="off" id="d4">
        </div>
        <div class="otp-status" id="otpStatus"></div>
        <button class="otp-verify-btn" id="otpVerifyBtn">Verify &amp; Continue</button>
        <div class="otp-resend-row">
          Didn't receive it?
          <button id="otpResendBtn" disabled>Resend OTP</button>
          &nbsp;in&nbsp;<span id="otpTimer">30s</span>
        </div>
      </div>
      <div class="otp-success-inner" id="otpSuccessInner">
        <div class="otp-check-circle"><i class="fa fa-check"></i></div>
        <h4>Verified!</h4>
        <p>Redirecting to reset password...</p>
      </div>
    </div>
  </div>

  <script src="lib/jquery/jquery.min.js"></script>
  <script>
  (function () {
    const digits      = ['d1','d2','d3','d4'].map(id => document.getElementById(id));
    const overlay     = document.getElementById('otpModalOverlay');
    const statusEl    = document.getElementById('otpStatus');
    const verifyBtn   = document.getElementById('otpVerifyBtn');
    const resendBtn   = document.getElementById('otpResendBtn');
    const timerEl     = document.getElementById('otpTimer');
    const phoneDisp   = document.getElementById('otpPhoneDisplay');
    const mainContent = document.getElementById('otpMainContent');
    const successInner= document.getElementById('otpSuccessInner');
    let timerInterval;

    function getPhone() { return document.getElementById('fpMobile').value.trim().replace(/\D/g,''); }
    function setStatus(msg, type) { statusEl.textContent = msg; statusEl.className = 'otp-status ' + (type||''); }
    function clearStatus() { statusEl.textContent = ''; statusEl.className = 'otp-status'; }

    // ── Form submit: validate mobile → check DB → send OTP ──
    document.getElementById('fpForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const phone = getPhone();
      const errEl = document.getElementById('mobileError');

      if (phone.length !== 10) {
        errEl.style.display = 'block';
        return;
      }
      errEl.style.display = 'none';

      // Check if mobile exists in company table via AJAX
      const fd = new FormData();
      fd.append('mobile', phone);
      fd.append('type', 'company'); // tells check_mobile.php which table
      fetch('check_mobile_forgot.php', { method:'POST', body: fd })
        .then(r => r.json())
        .then(res => {
          if (res.found) {
            openOtpModal(phone);
          } else {
            document.getElementById('mobileError').textContent = 'Mobile number not registered.';
            document.getElementById('mobileError').style.display = 'block';
          }
        })
        .catch(() => {
          document.getElementById('mobileError').textContent = 'Network error. Please try again.';
          document.getElementById('mobileError').style.display = 'block';
        });
    });

    function sendOtp(mobile) {
      const fd = new FormData(); fd.append('mobile', mobile);
      fetch('send_otp.php', { method:'POST', body: fd })
        .then(r => r.json())
        .then(res => {
          if (res.type === 'success') { setStatus('OTP sent to your mobile.', 'ok'); setTimeout(clearStatus, 3000); }
          else { setStatus(res.message || 'Failed to send OTP.', 'err'); }
        })
        .catch(() => setStatus('Network error. Please try again.', 'err'));
    }

    function resendOtp(mobile) {
      const fd = new FormData(); fd.append('mobile', mobile);
      fetch('resend_otp.php', { method:'POST', body: fd })
        .then(r => r.json())
        .then(res => {
          if (res.type === 'success') { setStatus('OTP resent.', 'ok'); setTimeout(clearStatus, 3000); }
          else { setStatus(res.message || 'Failed to resend OTP.', 'err'); }
        })
        .catch(() => setStatus('Network error.', 'err'));
    }

    function openOtpModal(phone) {
      const masked = 'XXXXXX' + phone.slice(-4);
      phoneDisp.textContent = masked;
      digits.forEach(d => { d.value = ''; d.className = 'otp-digit'; });
      clearStatus();
      verifyBtn.disabled = false;
      mainContent.style.display = 'block';
      successInner.classList.remove('show');
      overlay.classList.add('active');
      document.body.style.overflow = 'hidden';
      setTimeout(() => digits[0].focus(), 120);
      startTimer();
      sendOtp(phone);
    }

    function closeOtpModal() {
      overlay.classList.remove('active');
      document.body.style.overflow = '';
      clearInterval(timerInterval);
    }

    overlay.addEventListener('click', e => { if (e.target === overlay) closeOtpModal(); });
    document.getElementById('otpCloseBtn').addEventListener('click', closeOtpModal);

    digits.forEach((box, idx) => {
      box.addEventListener('input', () => {
        box.value = box.value.replace(/\D/g,'');
        if (box.value) { box.classList.add('otp-filled'); box.classList.remove('otp-error'); if (idx < 3) digits[idx+1].focus(); }
        else { box.classList.remove('otp-filled'); }
        clearStatus();
      });
      box.addEventListener('keydown', e => {
        if (e.key === 'Backspace' && !box.value && idx > 0) { digits[idx-1].focus(); digits[idx-1].value = ''; digits[idx-1].classList.remove('otp-filled'); }
        if (e.key === 'Enter') doVerify();
      });
      box.addEventListener('paste', e => {
        e.preventDefault();
        const pasted = (e.clipboardData||window.clipboardData).getData('text').replace(/\D/g,'');
        [...pasted].forEach((ch,i) => { if(i<4){ digits[i].value=ch; digits[i].classList.add('otp-filled'); } });
        digits[Math.min(pasted.length,3)].focus();
      });
    });

    verifyBtn.addEventListener('click', doVerify);

    function doVerify() {
      const entered = digits.map(d => d.value).join('');
      if (entered.length < 4) {
        digits.forEach(d => { if (!d.value) d.classList.add('otp-error'); });
        setStatus('Please enter all 4 digits.', 'err');
        setTimeout(() => digits.forEach(d => d.classList.remove('otp-error')), 500);
        return;
      }
      verifyBtn.disabled = true;
      setStatus('Verifying…', '');

      const fd = new FormData();
      fd.append('otp', entered);
      fd.append('mobile', getPhone());
      fd.append('type', 'reset_company'); // ← tells verify_otp.php this is a reset flow

      fetch('verify_forgot_otp.php', { method:'POST', body: fd })
        .then(r => r.json())
        .then(res => {
          if (res.type === 'success') {
            digits.forEach(d => { d.classList.remove('otp-error','otp-filled'); d.classList.add('otp-success'); });
            setStatus('Verified! Redirecting…', 'ok');
            clearInterval(timerInterval);
            setTimeout(() => { mainContent.style.display = 'none'; successInner.classList.add('show'); }, 350);
            setTimeout(() => { window.location.href = 'company_resetpassword.php'; }, 2000);
          } else {
            digits.forEach(d => { d.classList.add('otp-error'); d.classList.remove('otp-filled'); });
            setStatus(res.message || 'Incorrect OTP. Please try again.', 'err');
            verifyBtn.disabled = false;
            setTimeout(() => { digits.forEach(d => { d.value=''; d.classList.remove('otp-error'); }); digits[0].focus(); }, 500);
          }
        })
        .catch(() => { setStatus('Network error.', 'err'); verifyBtn.disabled = false; });
    }

    function startTimer() {
      clearInterval(timerInterval);
      let secs = 30;
      timerEl.textContent = secs + 's';
      resendBtn.disabled = true;
      timerInterval = setInterval(() => {
        secs--;
        timerEl.textContent = secs + 's';
        if (secs <= 0) { clearInterval(timerInterval); timerEl.textContent = ''; resendBtn.disabled = false; }
      }, 1000);
    }

    resendBtn.addEventListener('click', () => {
      digits.forEach(d => { d.value = ''; d.className = 'otp-digit'; });
      digits[0].focus();
      clearStatus();
      startTimer();
      resendOtp(getPhone());
    });

  })();
  </script>
</body>
</html>