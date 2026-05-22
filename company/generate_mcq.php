<?php
ob_start();
session_start();
if (empty($_SESSION['id_company'])) { 
    http_response_code(403); 
    echo json_encode(['error'=>'Unauthorized']); 
    exit(); 
}
header('Content-Type: application/json');

define('GROQ_API_KEY', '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'); // ← Replace with your Groq API key
define('GROQ_MODEL',   'llama-3.3-70b-versatile');  // Fast & capable; alternatives: mixtral-8x7b-32768, llama3-70b-8192

$jobtitle     = strip_tags($_POST['jobtitle']     ?? '');
$description  = strip_tags($_POST['description']  ?? '');
$skills       = strip_tags($_POST['skills']       ?? '');
$qualification= strip_tags($_POST['qualification']?? '');
$industry     = strip_tags($_POST['industrytype'] ?? '');
$fun_area     = strip_tags($_POST['fun_area']     ?? '');
$exp_from     = strip_tags($_POST['exp_from']     ?? '');
$exp_to       = strip_tags($_POST['exp_to']       ?? '');

$prompt = "You are an expert HR recruiter. Based on the job details below, generate exactly 10 MCQ interview questions to assess candidates.\n\n"
    . "Job Title: $jobtitle\nIndustry: $industry\nFunctional Area: $fun_area\n"
    . "Qualification: $qualification\nSkills: $skills\nExperience: $exp_from to $exp_to years\n"
    . "Description: $description\n\n"
    . "Rules:\n- 3 easy, 4 medium, 3 hard questions\n- Each question has exactly 4 options: A, B, C, D\n- Only one correct answer\n"
    . "IMPORTANT: Respond ONLY with raw JSON. No markdown, no code fences, no explanation. Start directly with { and end with }.\n"
    . 'Use this exact structure: {"questions":[{"question":"...","options":{"A":"...","B":"...","C":"...","D":"..."},"answer":"A"},...]}';

$payload = json_encode([
    'model'    => GROQ_MODEL,
    'messages' => [
        [
            'role'    => 'system',
            'content' => 'You are an expert HR recruiter. Always respond with valid raw JSON only — no markdown, no code fences, no extra text.'
        ],
        [
            'role'    => 'user',
            'content' => $prompt
        ]
    ],
    'temperature'     => 0.7,
    'max_tokens'      => 4096,
    'response_format' => ['type' => 'json_object'], // Forces JSON output on Groq
]);

$ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . GROQ_API_KEY,
    ],
    CURLOPT_TIMEOUT        => 60,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response  = curl_exec($ch);
$curlError = curl_error($ch);
$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    echo json_encode(['error' => 'cURL failed: ' . $curlError]);
    exit();
}

if ($httpCode !== 200) {
    $errBody = json_decode($response, true);
    $errMsg  = $errBody['error']['message'] ?? substr($response, 0, 300);
    echo json_encode(['error' => 'Groq API error ' . $httpCode . ': ' . $errMsg]);
    exit();
}

$groq = json_decode($response, true);

if (isset($groq['error'])) {
    echo json_encode(['error' => 'Groq error: ' . $groq['error']['message']]);
    exit();
}

$text = $groq['choices'][0]['message']['content'] ?? '';

if (empty($text)) {
    echo json_encode(['error' => 'Empty response from Groq. Full response: ' . substr($response, 0, 800)]);
    exit();
}

// Clean up just in case model ignores JSON mode
$text = trim($text);
$text = preg_replace('/^```json\s*/i', '', $text);
$text = preg_replace('/^```\s*/i',     '', $text);
$text = preg_replace('/```\s*$/i',     '', $text);
$text = trim($text);

// Extract from first { to last }
$start = strpos($text, '{');
$end   = strrpos($text, '}');

if ($start === false || $end === false) {
    echo json_encode(['error' => 'No JSON object found. Raw: ' . substr($text, 0, 500)]);
    exit();
}

$text = substr($text, $start, $end - $start + 1);

$parsed = json_decode($text, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['error' => 'JSON parse failed: ' . json_last_error_msg() . '. Raw: ' . substr($text, 0, 500)]);
    exit();
}

if (!isset($parsed['questions'])) {
    echo json_encode(['error' => 'No questions key found. Keys: ' . implode(', ', array_keys($parsed))]);
    exit();
}

echo json_encode($parsed);
?>