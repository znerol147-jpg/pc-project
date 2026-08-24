<?php
// Moved session_start to the top to prevent Header errors
session_start();
define('ACCESS_ALLOWED', true);
header("Content-Type: application/json");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    die(json_encode(["error" => "Unauthorized"]));
}

require_once '../config/db_connect.php';

$userId = intval($_SESSION['user_id']);
$scriptUrl = "https://script.google.com/macros/s/AKfycbyL5rii8fnPUVnq8vp_i8mc8g3T98CR-Ouer-o8bGm2dcOxuABiA4-TKVvbJXj9bVJj/exec"; 

try {
    $clientQ = $conn->query("SELECT id FROM clients WHERE user_id = $userId LIMIT 1");
    if (!$clientQ) {
        die(json_encode([])); // DB check failed gracefully
    }
    
    $client = $clientQ->fetch_assoc();
    if (!$client) {
        die(json_encode([]));
    }
    $clientId = intval($client['id']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents("php://input"), true);
        
        if (isset($input['action']) && $input['action'] === 'accept' && isset($input['id'])) {
            $quoteId = intval($input['id']);
            
            $stmt = $conn->prepare("UPDATE custom_builds SET status = 'Approved' WHERE id = ? AND client_id = ? AND status = 'Pending Approval'");
            $stmt->bind_param("ii", $quoteId, $clientId);
            $stmt->execute();
            
            if ($stmt->affected_rows > 0) {
                $emailQ = $conn->query("SELECT email FROM users WHERE id = $userId LIMIT 1");
                $userRow = $emailQ->fetch_assoc();
                
                if ($userRow && !empty($userRow['email'])) {
                    $customerEmail = $userRow['email'];
                    $customerName = $_SESSION['name'] ?? 'Customer';
                    
                    $emailSubject = "Quote #BLD-" . str_pad($quoteId, 4, '0', STR_PAD_LEFT) . " Accepted & Approved!";
                    $emailBody = "Hello $customerName,\n\n"
                               . "Thank you for confirming your PC Build quote!\n\n"
                               . "Your build is officially APPROVED. Our technicians will begin preparing your parts immediately.\n\n"
                               . "You can view your full job order in your Customer Dashboard.\n\n"
                               . "Thank you,\nPC Project Technology";
                    
                    $ch = curl_init($scriptUrl);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["email" => $customerEmail, "subject" => $emailSubject, "body" => $emailBody]));
                    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                    curl_exec($ch);
                    curl_close($ch);
                }
                echo json_encode(["status" => "success", "message" => "Quote Accepted!"]);
            } else {
                echo json_encode(["error" => "Failed to accept quote. It may already be approved."]);
            }
            exit;
        }
    }

        $sql = "SELECT id, total_price, labor_fee, balance_due, payment_status, status, notes, date_added 
            FROM custom_builds
            WHERE client_id = $clientId AND (is_archived = 0 OR status = 'Completed')
            ORDER BY date_added DESC";
    $result = $conn->query($sql);
    
    $quotes = [];
    // SAFE CHECK: Ensure the query actually returned a result before looping
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $quotes[] = $row;
        }
    }
    
    echo json_encode($quotes);

} catch (Exception $e) {
    echo json_encode(["error" => "Database error"]);
}
$conn->close();
?>