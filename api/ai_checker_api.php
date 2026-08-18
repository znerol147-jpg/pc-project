<?php
define('ACCESS_ALLOWED', true);

ob_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 0); 

header("Content-Type: application/json");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    ob_clean();
    die(json_encode(["status" => "error", "message" => "Unauthorized"]));
}

// 🚨 API KEY 🚨
$apiKey = "AIzaSyA1i0sbeZiFE-cIYX2Y_IAOGpGWkZMbElg"; 

require_once '../config/db_connect.php';

$input = json_decode(file_get_contents("php://input"), true);
$items = $input['items'] ?? [];

if (empty($items)) {
    ob_clean();
    die(json_encode(["status" => "error", "message" => "Your cart is empty."]));
}

try {
    $partNames = array_map(function($item) { return $item['name']; }, $items);
    $partsListText = implode(", ", $partNames);

    $prompt = "You are an expert PC builder. A customer selected these PC parts: [" . $partsListText . "]. Check if these parts are compatible. If they are fully compatible, reply EXACTLY with 'ALL GOOD'. If there is a compatibility issue, explain it in one short, friendly sentence.";

    // Connect using gemini-2.5-flash
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

    $data = [
        "contents" => [ ["parts" => [ ["text" => $prompt] ] ] ],
        "generationConfig" => [ "temperature" => 0.1 ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // --- CHECK FOR ERRORS ---
    if ($httpCode !== 200) {
        throw new Exception("AI Check failed. Google said: " . $response);
    }

    $resData = json_decode($response, true);
    $aiText = $resData['candidates'][0]['content']['parts'][0]['text'] ?? "Could not analyze.";
    $aiText = trim($aiText);

    ob_clean(); 
    
    if (strtoupper($aiText) === 'ALL GOOD' || strpos(strtoupper($aiText), 'ALL GOOD') !== false) {
        echo json_encode(["status" => "success", "message" => "ALL GOOD"]);
    } else {
        echo json_encode(["status" => "warning", "message" => $aiText]);
    }

} catch (Exception $e) {
    ob_clean();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>