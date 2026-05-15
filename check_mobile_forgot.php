<?php
/**
 * check_mobile_forgot.php
 * Called via AJAX before sending OTP.
 * Checks if the mobile number exists in the relevant table.
 *
 * POST params:
 *   mobile – 10-digit mobile number
 *   type   – 'company' or 'candidate'
 */
session_start();
header('Content-Type: application/json');
require_once("db.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['found' => false]);
    exit;
}

$mobile = isset($_POST['mobile']) ? preg_replace('/\D/', '', trim($_POST['mobile'])) : '';
$type   = isset($_POST['type'])   ? trim($_POST['type']) : '';

if (strlen($mobile) !== 10 || !ctype_digit($mobile)) {
    echo json_encode(['found' => false, 'message' => 'Invalid mobile number.']);
    exit;
}

$mobile = mysqli_real_escape_string($conn, $mobile);

if ($type === 'company') {
    $result = $conn->query("SELECT id_company FROM company WHERE contactno='$mobile' LIMIT 1");
} elseif ($type === 'candidate') {
    $result = $conn->query("SELECT id_user FROM users WHERE contactno='$mobile' LIMIT 1");
} else {
    echo json_encode(['found' => false, 'message' => 'Invalid type.']);
    exit;
}

if ($result && $result->num_rows > 0) {
    echo json_encode(['found' => true]);
} else {
    echo json_encode(['found' => false]);
}

$conn->close();
?>