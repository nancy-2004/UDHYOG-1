<?php
// ============================================================
//  SMTP DEBUG TEST — upload to your server and open in browser
//  DELETE THIS FILE after testing!
// ============================================================

require_once(__DIR__ . '/PHPMailer/src/Exception.php');
require_once(__DIR__ . '/PHPMailer/src/PHPMailer.php');
require_once(__DIR__ . '/PHPMailer/src/SMTP.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ── CONFIG ───────────────────────────────────────────────────
$smtp_host    = 'udhyog.com';
$smtp_user    = 'services@udhyog.com';
$smtp_pass    = 'Udhyog@2026';
$smtp_port    = 465;
$smtp_secure  = 'ssl';   // 'ssl' for 465, 'tls' for 587
$send_test_to = 'hrddispl@gmail.com'; // ← change to your email
// ─────────────────────────────────────────────────────────────

echo "<pre style='font-family:monospace;font-size:13px;background:#111;color:#0f0;padding:20px;'>";
echo "=== PHPMailer SMTP Debug ===\n\n";

// ── Test 1: Port connectivity ─────────────────────────────────
echo "--- TEST 1: Socket connection to {$smtp_host}:{$smtp_port} ---\n";
$socket = @fsockopen($smtp_host, $smtp_port, $errno, $errstr, 10);
if ($socket) {
    echo "✅ Port {$smtp_port} is OPEN and reachable.\n";
    fclose($socket);
} else {
    echo "❌ Port {$smtp_port} is BLOCKED or unreachable.\n";
    echo "   Error: [{$errno}] {$errstr}\n";
    echo "\n--- Trying port 587 (TLS) ---\n";
    $socket2 = @fsockopen($smtp_host, 587, $errno2, $errstr2, 10);
    if ($socket2) {
        echo "✅ Port 587 is OPEN — use port 587 with SMTPSecure='tls' instead!\n";
        fclose($socket2);
    } else {
        echo "❌ Port 587 also BLOCKED: [{$errno2}] {$errstr2}\n";
        echo "   → Your hosting may be blocking outbound SMTP entirely.\n";
    }
}

echo "\n--- TEST 2: DNS resolution for {$smtp_host} ---\n";
$ip = gethostbyname($smtp_host);
if ($ip !== $smtp_host) {
    echo "✅ DNS resolved: {$smtp_host} → {$ip}\n";
} else {
    echo "❌ DNS FAILED: Could not resolve {$smtp_host}\n";
}

echo "\n--- TEST 3: PHPMailer SMTP Auth + Send ---\n";

$debugLog = [];

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = $smtp_host;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtp_user;
    $mail->Password   = $smtp_pass;
    $mail->SMTPSecure = $smtp_secure;
    $mail->Port       = $smtp_port;
    $mail->CharSet    = 'UTF-8';

    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => true,
        ],
    ];

    $mail->SMTPDebug  = 2;
    $mail->Debugoutput = function($str, $level) use (&$debugLog) {
        $debugLog[] = trim($str);
        echo htmlspecialchars(trim($str)) . "\n";
    };

    $mail->setFrom($smtp_user, 'Udhyog Debug Test');
    $mail->addAddress($send_test_to);
    $mail->isHTML(true);
    $mail->Subject = 'SMTP Debug Test - ' . date('d-M-Y H:i:s');
    $mail->Body    = '<h2 style="color:green;">✅ SMTP is working!</h2><p>This is a test email from your server.</p><p>Sent at: ' . date('d-M-Y H:i:s') . '</p>';
    $mail->AltBody = 'SMTP is working! Sent at: ' . date('d-M-Y H:i:s');

    $mail->send();
    echo "\n✅ SUCCESS! Email sent to {$send_test_to}\n";
    echo "   Check inbox (and spam folder).\n";

} catch (Exception $e) {
    echo "\n❌ SEND FAILED!\n";
    echo "   PHPMailer Error : " . htmlspecialchars($mail->ErrorInfo) . "\n";
    echo "   Exception Msg  : " . htmlspecialchars($e->getMessage()) . "\n";

    echo "\n--- DIAGNOSIS ---\n";
    $errInfo = strtolower($mail->ErrorInfo);

    if (str_contains($errInfo, 'connection timed out') || str_contains($errInfo, 'could not connect')) {
        echo "→ CAUSE : Port {$smtp_port} is BLOCKED by your hosting firewall.\n";
        echo "  FIX   : Try port 587 with SMTPSecure='tls', or enable port 465 in hosting firewall.\n";
    } elseif (str_contains($errInfo, 'authentication failed') || str_contains($errInfo, 'username and password')) {
        echo "→ CAUSE : Wrong email username or password.\n";
        echo "  FIX   : Double-check the password for {$smtp_user} in cPanel.\n";
    } elseif (str_contains($errInfo, 'certificate') || str_contains($errInfo, 'ssl')) {
        echo "→ CAUSE : SSL certificate issue.\n";
        echo "  FIX   : SMTPOptions with verify_peer=false should fix this (already set above).\n";
    } elseif (str_contains($errInfo, 'smtp connect() failed')) {
        echo "→ CAUSE : Cannot reach SMTP server at all.\n";
        echo "  FIX   : Check hostname — try 'mail.udhyog.com' instead of 'udhyog.com'.\n";
    } else {
        echo "→ Unknown error. Share the debug output above with your hosting provider.\n";
    }
}

echo "\n=== End of Debug ===\n";
echo "</pre>";

echo "<p style='color:red;font-weight:bold;font-family:sans-serif;'>
    ⚠️ DELETE this file from your server immediately after testing!
</p>";
?>