<?php
$api_key = 'AIzaSyDcrk7G_LNFGpFqZYtgqpUEr67yAC1GJhM'; // paste your key here

$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $api_key;

$payload = json_encode([
    'contents' => [
        ['parts' => [['text' => 'Say hello in one word']]]
    ]
]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT        => 30,
]);

$response = curl_exec($ch);
$error    = curl_error($ch);
curl_close($ch);

// if ($error) {
//     echo "<b style='color:red'>cURL Error: $error</b>";
// } else {
//     $data = json_decode($response, true);
//     if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
//         echo "<b style='color:green'>✅ API Key is WORKING!</b><br>";
//         echo "Response: " . $data['candidates'][0]['content']['parts'][0]['text'];
//     } else if (isset($data['error'])) {
//         echo "<b style='color:red'>❌ API Error: " . $data['error']['message'] . "</b>";
//     } else {
//         echo "<b style='color:orange'>⚠️ Unexpected response:</b><pre>" . print_r($data, true) . "</pre>";
//     }
// }
?>