<?php

$apiKey = "AIzaSyDyZv6Blc5sInuGkBG8OeoR-AZPP-I4Tjs";

echo "Testing Gemini API with key: " . substr($apiKey, 0, 20) . "...\n\n";

// Try gemini-2.5-flash model
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

$data = [
    'contents' => [
        [
            'parts' => [
                ['text' => 'Halo, test']
            ]
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

echo "HTTP Status: $httpCode\n";
if ($error) {
    echo "CURL Error: $error\n";
}
echo "\nResponse:\n";
echo $response . "\n\n";

$json = json_decode($response, true);

if (isset($json['error'])) {
    echo "❌ ERROR from Gemini:\n";
    echo "Code: " . ($json['error']['code'] ?? 'N/A') . "\n";
    echo "Message: " . ($json['error']['message'] ?? 'N/A') . "\n";
    echo "Status: " . ($json['error']['status'] ?? 'N/A') . "\n\n";
    
    if (isset($json['error']['details'])) {
        echo "Details:\n";
        print_r($json['error']['details']);
    }
} elseif (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
    echo "✅ SUCCESS!\n";
    echo "AI Response: " . $json['candidates'][0]['content']['parts'][0]['text'] . "\n";
} else {
    echo "Unexpected response format\n";
    print_r($json);
}
