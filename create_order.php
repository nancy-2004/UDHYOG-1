<?php
session_start();
require_once("db.php");

header('Content-Type: application/json');
if (!isset($_SESSION['id_company'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please Login to proceed with payment.'
    ]);
    exit;
}

$plan = $_POST['plan'] ?? '';


$prices = [
    'Basic'             => 353882,  
    'Smart Hiring'      => 707882,   
    'Premium Hiring'    => 1297882,  
    'Enterprise Hiring' => 2359882,  
];

if (!array_key_exists($plan, $prices)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid plan'
    ]);
    exit;
}

$key_id     = 'rzp_test_Se8CaofokrbnEw';
$key_secret = 'o0gpJoB7LzLSmiFjdVR6eQ4s';

$amount = $prices[$plan];

$orderData = [
    'receipt'  => 'order_' . uniqid(),
    'amount'   => $amount,
    'currency' => 'INR',
    'notes'    => ['plan' => $plan]
];

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_USERPWD, "$key_id:$key_secret");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo json_encode([
        'success' => false,
        'message' => curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

curl_close($ch);

$order = json_decode($response, true);

if (isset($order['id'])) {
    echo json_encode([
        'success' => true,
        'order_id' => $order['id'],
        'amount' => $amount
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Order creation failed',
        'debug' => $order
    ]);
}
?>