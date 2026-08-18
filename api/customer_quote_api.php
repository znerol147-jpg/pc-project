<?php
define('ACCESS_ALLOWED', true);
header("Content-Type: application/json");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    die(json_encode(["error" => "Unauthorized"]));
}

require_once '../config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    $items = $input['items'] ?? [];
    
    if (empty($items)) {
        die(json_encode(["error" => "Your build list is empty."]));
    }

    $userId = $_SESSION['user_id'];
    
    // [POINT 5 FIX] Capture the AI Warning flag passed from Javascript
    $hasAiWarning = $input['ai_warning'] ?? false;
    $notes = $input['notes'] ?? '';
    
    // If the customer ignored an AI warning, inject a giant red flag into the notes for the Admin to see!
    if ($hasAiWarning) {
        $notes = "🛑 [SYSTEM ALERT: CUSTOMER IGNORED AI COMPATIBILITY WARNING] 🛑\n\n" . $notes;
    }
    
    $notes = $conn->real_escape_string(htmlspecialchars($notes));

    $conn->begin_transaction();
    try {
        // 1. Get the Client ID
        $clientQ = $conn->query("SELECT id, name FROM clients WHERE user_id = $userId LIMIT 1");
        $client = $clientQ->fetch_assoc();
        if (!$client) throw new Exception("Client profile not found.");
        
        $clientId = $client['id'];
        $customerName = $client['name'];

        // 2. Calculate the TRUE total price AND Check Live Stock
        $totalPrice = 0;
        $validItems = [];

        foreach ($items as $item) {
            $prodId = intval($item['id']);
            $qty = intval($item['qty']);
            
            $prodQ = $conn->query("SELECT price, stock, name FROM inventory WHERE id = $prodId");
            $prod = $prodQ->fetch_assoc();
            
            if ($prod) {
                // [POINT 1 FIX] Check if someone else bought the last item 1 second ago!
                if ($prod['stock'] < $qty) {
                    throw new Exception("Sorry, {$prod['name']} just went out of stock!");
                }

                $totalPrice += ($prod['price'] * $qty);
                $validItems[] = [
                    'id' => $prodId,
                    'qty' => $qty,
                    'price' => $prod['price']
                ];
            }
        }

        // 3. Insert into custom_builds
        $stmt = $conn->prepare("INSERT INTO custom_builds (client_id, customer_name, total_price, labor_fee, amount_paid, balance_due, payment_status, status, notes, date_added, is_archived) VALUES (?, ?, ?, 0, 0, ?, 'Unpaid', 'Pending Approval', ?, NOW(), 0)");
        $stmt->bind_param("isdds", $clientId, $customerName, $totalPrice, $totalPrice, $notes);
        $stmt->execute();
        $buildId = $conn->insert_id;

        // 4. Insert into build_items AND Reserve Stock
        $itemStmt = $conn->prepare("INSERT INTO build_items (build_id, product_id, quantity, price_at_time) VALUES (?, ?, ?, ?)");
        foreach ($validItems as $vItem) {
            $itemStmt->bind_param("iiid", $buildId, $vItem['id'], $vItem['qty'], $vItem['price']);
            $itemStmt->execute();

            // [POINT 1 FIX] Immediately deduct the stock so no one else can buy it!
            $conn->query("UPDATE inventory SET stock = stock - {$vItem['qty']} WHERE id = {$vItem['id']}");
        }

        $conn->commit();
        echo json_encode(["status" => "success", "message" => "Quote submitted successfully!"]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => $e->getMessage()]); // Clean error for user
    }
}
$conn->close();
?>