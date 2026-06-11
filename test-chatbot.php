<?php

// Load environment
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Get API key from .env
$apiKey = env('GEMINI_API_KEY');

echo "=== GEMINI API TEST ===\n\n";
echo "API Key exists: " . (!empty($apiKey) ? "YES" : "NO") . "\n";
echo "API Key length: " . strlen($apiKey ?? '') . "\n";
echo "API Key format: " . substr($apiKey ?? '', 0, 10) . "...\n\n";

if (!$apiKey) {
    echo "ERROR: GEMINI_API_KEY tidak ditemukan di .env!\n";
    exit(1);
}

// Test with Gemini API
echo "Testing Gemini API...\n";

$systemPrompt = "Anda adalah VETRA AI, asisten kesehatan hewan peliharaan yang ramah dan profesional.";
$userQuestion = "Test pertanyaan";

$model = env('GEMINI_MODEL', 'gemini-2.5-flash');
$url = "https://generativelanguage.googleapis.com/v1beta/models/" . $model . ":generateContent?key=" . $apiKey;

$data = [
    'contents' => [
        ['parts' => [['text' => $systemPrompt . "\n\nPertanyaan: " . $userQuestion]]]
    ],
    'generationConfig' => [
        'temperature' => 0.7,
        'maxOutputTokens' => 4096,
        'thinkingConfig' => [
            'thinkingBudget' => 0
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "\nHTTP Status: $httpCode\n";

if ($error) {
    echo "CURL Error: $error\n";
}

echo "\nResponse:\n";
echo $response . "\n\n";

$json = json_decode($response, true);

if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
    echo "✅ SUCCESS! AI Response:\n";
    echo $json['candidates'][0]['content']['parts'][0]['text'] . "\n";
} elseif (isset($json['error'])) {
    echo "❌ ERROR from Gemini API:\n";
    echo "Code: " . ($json['error']['code'] ?? 'N/A') . "\n";
    echo "Message: " . ($json['error']['message'] ?? 'N/A') . "\n";
    echo "Status: " . ($json['error']['status'] ?? 'N/A') . "\n";
} else {
    echo "❌ Unexpected response format\n";
}

echo "\n=== TEST SELESAI ===\n";
