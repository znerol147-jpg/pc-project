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

function loadEnvironment($file) {
    $env = [];
    if (file_exists($file)) {
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) continue;

            $line = preg_replace('/^\xEF\xBB\xBF/', '', $line);
            if (preg_match('/^\$?([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(.*)\s*;?\s*$/', $line, $matches)) {
                $key = $matches[1];
                $value = trim($matches[2]);
            } else {
                [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
                $key = trim($key);
                $value = trim($value);
            }

            if ($key === '') continue;
            $value = trim($value, " \t\n\r\0\x0B\"'");
            $env[$key] = $value;
        }
    }
    return $env;
}

// Path: __DIR__ = folder of ai_checker_api.php; ../ goes up one folder to reach root .env
$env = loadEnvironment(__DIR__ . '/../.env');
$apiKey = $env['GEMINI_API_KEY'] ?? '';
$geminiModel = $env['GEMINI_MODEL'] ?? 'gemini-3.6-flash';

if(empty($apiKey)){
    ob_clean();
    die(json_encode(["status"=>"error","message"=>"Missing Gemini API key in .env"]));
}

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

    // Connect using the configured Gemini model
    $url = "https://generativelanguage.googleapis.com/v1beta/models/" . $geminiModel . ":generateContent?key=" . urlencode($apiKey);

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