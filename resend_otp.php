<?php
/**
 * resend_otp.php
 * Called via AJAX (POST) when the user clicks "Resend OTP".
 * Uses MSG91's retry endpoint so the same OTP is resent.
 *
 * POST params:
 *   mobile – 10-digit mobile number (no country code)
 */

session_start();
header('Content-Type: application/json');

// ── CONFIG ────────────────────────────────────────────────────────────────────
define('MSG91_AUTH_KEY', '496181A0Cg4swwFZq69c0e01dP1');   // ← same key
// ─────────────────────────────────────────────────────────────────────────────

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['type' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$mobile = isset($_POST['mobile']) ? preg_replace('/\D/', '', trim($_POST['mobile'])) : '';

if (strlen($mobile) !== 10 || !ctype_digit($mobile)) {
    echo json_encode(['type' => 'error', 'message' => 'Invalid mobile number.']);
    exit;
}

$mobileWithCC = '91' . $mobile;

// ── Call MSG91 Resend OTP API ─────────────────────────────────────────────────
// retrytype: "text" = SMS, "voice" = voice call
$url = 'https://control.msg91.com/api/v5/otp/retry'
     . '?mobile='    . urlencode($mobileWithCC)
     . '&retrytype=text';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPGET        => true,
    CURLOPT_HTTPHEADER     => [
        'authkey: '    . MSG91_AUTH_KEY,
        'Accept: application/json',
    ],
    CURLOPT_TIMEOUT        => 15,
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
    echo json_encode(['type' => 'success', 'message' => 'OTP resent successfully.']);
} else {
    $msg = $result['message'] ?? 'Failed to resend OTP. Please try again.';
    echo json_encode(['type' => 'error', 'message' => $msg]);
}
