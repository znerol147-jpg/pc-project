<?php
define('ACCESS_ALLOWED', true);

// 1. ERROR CATCHER
ob_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 0);

header("Content-Type: application/json");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    ob_clean();
    die(json_encode(["status" => "error", "message" => "Unauthorized"]));
}

// Load secret API key from .env file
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

// Path: __DIR__ = folder of ai_recommend_api.php; ../ goes up one folder to reach root .env
$env = loadEnvironment(__DIR__ . '/../.env');
$apiKey = $env['GEMINI_API_KEY'] ?? '';
$geminiModel = $env['GEMINI_MODEL'] ?? 'gemini-3.6-flash';

if(empty($apiKey)){
    ob_clean();
    die(json_encode(["status"=>"error","message"=>"Missing Gemini API key in .env"]));
}

require_once '../config/db_connect.php';

$input = json_decode(file_get_contents("php://input"), true);
$userRequest = $conn->real_escape_string(trim($input['request'] ?? ''));

if (empty($userRequest)) {
    ob_clean();
    die(json_encode(["status" => "error", "message" => "Please tell the AI what you want to build."]));
}

try {
    // 2. Fetch all IN-STOCK inventory
    $sql = "SELECT id, name, category, price, specs FROM inventory WHERE stock > 0 AND is_archived = 0 AND category != 'Service'";
    $result = $conn->query($sql);
    
    if (!$result) {
        throw new Exception("Database Error: " . $conn->error);
    }

    $inventoryList = [];
    $lookupTable = []; 

    while ($row = $result->fetch_assoc()) {
        $inventoryList[] = [
            "id" => (int)$row['id'],
            "name" => $row['name'],
            "category" => $row['category'],
            "price" => (float)$row['price'],
            "specs" => $row['specs'] ?? ''
        ];
        $lookupTable[$row['id']] = $row;
    }
    $inventoryJson = json_encode($inventoryList);

    // 3. The Strict Auto-Builder Prompt
    $prompt = "You are an expert PC builder. A customer has made the following request: '$userRequest'. 
    Here is the store's exact available inventory with specifications: $inventoryJson. 

    Your task is to build a complete, compatible PC using ONLY the items from this inventory list. 
    STRICT RULES:
    1. COMPATIBILITY FIRST: The CPU must match the Motherboard socket. The Power Supply wattage MUST be high enough to safely support the chosen GPU. 
    2. Do your best to stay within their budget. If their budget is too low for a high-end GPU, downgrade the GPU. NEVER sacrifice Power Supply stability to fit a better GPU.
    3. You MUST include one Graphics Card (GPU) part from inventory in every build. You cannot make a PC without GPU.
    4. You MUST reply with ONLY a raw JSON array of the items you selected. No markdown, no text, no explanations. 
    Format exactly like this: [{\"id\": 1, \"qty\": 1}, {\"id\": 5, \"qty\": 1}]. 
    If their budget is ridiculously low and impossible to build a working PC with, return an empty array: []";

    // 4. Connect to Gemini using the configured model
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
        throw new Exception("AI Error: " . $response);
    }

    $resData = json_decode($response, true);
    $aiText = $resData['candidates'][0]['content']['parts'][0]['text'] ?? "[]";

    $aiText = str_replace(['```json', '```'], '', $aiText);
    $aiText = trim($aiText);

    $chosenParts = json_decode($aiText, true);

    if (!is_array($chosenParts)) {
        throw new Exception("AI formatting error.");
    }

    if (empty($chosenParts)) {
        ob_clean();
        die(json_encode(["status" => "error", "message" => "Your budget is too low!"]));
    }

    // 5. Build final cart
    $finalCart = [];
    foreach ($chosenParts as $part) {
        $pId = $part['id'];
        if (isset($lookupTable[$pId])) {
            $finalCart[] = [
                "id" => $pId,
                "name" => $lookupTable[$pId]['name'],
                "price" => $lookupTable[$pId]['price'],
                "qty" => $part['qty']
            ];
        }
    }

    ob_clean(); 
    echo json_encode(["status" => "success", "items" => $finalCart]);

} catch (Exception $e) {
    ob_clean(); 
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

$conn->close();
?>