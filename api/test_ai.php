<?php
// PASTE YOUR API KEY HERE
$apiKey = "AIzaSyCh9TuWflTx5PCze1vxLzXuARogYw-v6jQ";

$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $apiKey;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Bypass localhost SSL block
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

echo "<h3>Available Models for your API Key:</h3>";
echo "<ul style='font-family: monospace; font-size: 16px;'>";

if (isset($data['models'])) {
    foreach ($data['models'] as $model) {
        // Only show models that support generating content
        if (in_array("generateContent", $model['supportedGenerationMethods'])) {
            echo "<li>" . str_replace("models/", "", $model['name']) . "</li>";
        }
    }
} else {
    echo "<li>Error fetching models. Check your API key.</li>";
    echo "<pre>" . print_r($data, true) . "</pre>";
}
echo "</ul>";
?>