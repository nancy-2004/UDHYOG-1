<?php
/**
 * verify_otp.php
 * Called via AJAX (POST) when the user clicks "Verify OTP".
 * Verifies the entered OTP with MSG91.
 *
 * Works for THREE flows depending on the 'type' POST param:
 *   - (empty / default)  → registration flow  → sets $_SESSION['otp_verified']
 *   - 'reset_company'    → company reset flow  → sets $_SESSION['reset_verified'], reset_mobile, reset_type
 *   - 'reset_candidate'  → candidate reset     → sets $_SESSION['reset_verified'], reset_mobile, reset_type
 *
 * POST params:
 *   otp    – 4-digit OTP entered by the user
 *   mobile – 10-digit mobile number (no country code)
 *   type   – (optional) flow identifier
 */
session_start();
header('Content-Type: application/json');

// ── CONFIG ────────────────────────────────────────────────────────────────────
define('MSG91_AUTH_KEY', '496181A0Cg4swwFZq69c0e01dP1');
// ─────────────────────────────────────────────────────────────────────────────

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['type' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$otp    = isset($_POST['otp'])    ? preg_replace('/\D/', '', trim($_POST['otp']))    : '';
$mobile = isset($_POST['mobile']) ? preg_replace('/\D/', '', trim($_POST['mobile'])) : '';
$flow   = isset($_POST['type'])   ? trim($_POST['type']) : 'register';

if (strlen($otp) !== 4 || !ctype_digit($otp)) {
    echo json_encode(['type' => 'error', 'message' => 'Invalid OTP format.']);
    exit;
}

if (strlen($mobile) !== 10 || !ctype_digit($mobile)) {
    echo json_encode(['type' => 'error', 'message' => 'Invalid mobile number.']);
    exit;
}

$mobileWithCC = '91' . $mobile;

// Cross-check with session (prevents replay attacks from other numbers)
if (!isset($_SESSION['otp_mobile']) || $_SESSION['otp_mobile'] !== $mobileWithCC) {
    echo json_encode(['type' => 'error', 'message' => 'Session mismatch. Please request a new OTP.']);
    exit;
}

// ── Call MSG91 Verify OTP API ─────────────────────────────────────────────────
$url = 'https://control.msg91.com/api/v5/otp/verify'
     . '?mobile=' . urlencode($mobileWithCC)
     . '&otp='    . urlencode($otp);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPGET        => true,
    CURLOPT_HTTPHEADER     => [
        'authkey: '    . MSG91_AUTH_KEY,
        'Accept: application/json',
    ],
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    echo json_encode(['type' => 'error', 'message' => 'Network error. Please try again.']);
    exit;
}

$result = json_decode($response, true);

if ($httpCode === 200 && isset($result['type']) && $result['type'] === 'success') {

    // ── Set session flags based on flow ──────────────────────────────────────

    if ($flow === 'reset_company' || $flow === 'reset_candidate') {
        // Forgot password flows — store mobile and type for the reset page to use
        $_SESSION['reset_verified'] = true;
        $_SESSION['reset_mobile']   = $mobileWithCC;  // stored as 91XXXXXXXXXX
        $_SESSION['reset_type']     = $flow;           // 'reset_company' or 'reset_candidate'
        unset($_SESSION['otp_mobile']);

    } else {
        // Registration flow — addcompany.php / addcandidates.php checks this
        $_SESSION['otp_verified'] = true;
        unset($_SESSION['otp_mobile']);
    }

    echo json_encode(['type' => 'success', 'message' => 'OTP verified successfully.']);

} else {
    $msg = $result['message'] ?? 'Incorrect OTP. Please try again.';
    echo json_encode(['type' => 'error', 'message' => $msg]);
}
?>