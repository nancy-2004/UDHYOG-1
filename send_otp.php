<?php
/**
 * send_otp.php - FIXED VERSION
 * Uses correct control.msg91.com endpoint
 */

session_start();
header('Content-Type: application/json');

// ── CONFIG ────────────────────────────────────────────────────────────────────
define('MSG91_AUTH_KEY',    '496181A0Cg4swwFZq69c0e01dP1');
define('MSG91_TEMPLATE_ID', '69ae831fd3f545c299045d74');
define('MSG91_SENDER_ID',   'UDHYOG');
define('MSG91_OTP_LENGTH',   4);
define('MSG91_OTP_EXPIRY',   10); // minutes
// ─────────────────────────────────────────────────────────────────────────────

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['type' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

$mobile = isset($_POST['mobile']) ? preg_replace('/\D/', '', trim($_POST['mobile'])) : '';

if (strlen($mobile) !== 10 || !ctype_digit($mobile)) {
    echo json_encode(['type' => 'error', 'message' => 'Invalid mobile number. Must be 10 digits.']);
    exit;
}

$mobileWithCC = '91' . $mobile;

// Store mobile in session for verify step
$_SESSION['otp_mobile']      = $mobileWithCC;
$_SESSION['backup_otp_time'] = time();

// ── Build request body ────────────────────────────────────────────────────────
$body = json_encode([
    'template_id' => MSG91_TEMPLATE_ID,
    'mobile'      => $mobileWithCC,
    'otp_length'  => MSG91_OTP_LENGTH,
    'otp_expiry'  => MSG91_OTP_EXPIRY,
    'sender'      => MSG91_SENDER_ID,
]);

// ── CORRECT URL: control.msg91.com ───────────────────────────────────────────
$url = 'https://control.msg91.com/api/v5/otp';

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $body,
    CURLOPT_HTTPHEADER     => [
        'authkey: '    . MSG91_AUTH_KEY,
        'Content-Type: application/json',
        'Accept: application/json',
    ],
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

// ── Debug logging (check cPanel error logs) ───────────────────────────────────
error_log("=== MSG91 send_otp ===");
error_log("Mobile     : " . $mobileWithCC);
error_log("HTTP Code  : " . $httpCode);
error_log("cURL Error : " . ($curlErr ?: 'none'));
error_log("Response   : " . $response);
error_log("=====================");

// ── cURL failed (network/firewall issue) ──────────────────────────────────────
if ($curlErr) {
    echo json_encode([
        'type'    => 'error',
        'message' => 'Could not connect to SMS gateway. Error: ' . $curlErr
    ]);
    exit;
}

// ── Parse MSG91 response ──────────────────────────────────────────────────────
$result = json_decode($response, true);

// MSG91 success: { "type": "success", "request_id": "..." }
if ($httpCode === 200 && isset($result['type']) && $result['type'] === 'success') {

    // Store request_id in session for reference
    if (!empty($result['request_id'])) {
        $_SESSION['otp_request_id'] = $result['request_id'];
    }

    echo json_encode([
        'type'    => 'success',
        'message' => 'OTP sent to your mobile number.',
        'debug'   => [                         // ← remove this block after testing
            'http_code'  => $httpCode,
            'request_id' => $result['request_id'] ?? '',
            'mobile'     => $mobileWithCC,
        ]
    ]);

} else {
    // Show exact MSG91 error message
    $errorMsg = $result['message'] ?? ('Unknown error. HTTP ' . $httpCode . ' | ' . $response);

    error_log("MSG91 send_otp FAILED: " . $errorMsg);

    echo json_encode([
        'type'       => 'error',
        'message'    => $errorMsg,
        'debug_raw'  => $result,       // ← remove after testing
        'debug_http' => $httpCode,
    ]);
}