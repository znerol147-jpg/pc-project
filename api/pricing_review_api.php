<?php
define('ACCESS_ALLOWED', true);
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");
ini_set('display_errors', 0);
error_reporting(E_ALL);
session_start();

// Security: CSRF Validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== ($_SESSION['csrf_token'] ?? '')) {
        http_response_code(403); 
        die(json_encode(["error" => "Invalid CSRF Token"]));
    }
}
require_once '../config/db_connect.php';

// Security: Admin & Operations Only
$allowed_roles = ['admin', 'operation_manager', 'branch_manager'];
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    http_response_code(403); 
    die(json_encode(["error" => "Unauthorized Access. Admin or Operations Manager required."]));
}

$method = $_SERVER['REQUEST_METHOD'];

// ==========================================
// GET ITEMS PENDING REVIEW
// ==========================================
if ($method === 'GET') {
    try {
        // Find all products that have serial numbers sitting in 'Pending Review' status
        $sql = "
            SELECT 
                i.id, 
                i.name, 
                i.category, 
                i.cost_price as current_cost, 
                i.price as current_price, 
                i.stock as current_stock,
                COUNT(ps.id) as pending_qty
            FROM inventory i
            JOIN product_serials ps ON i.id = ps.product_id
            WHERE ps.status = 'Pending Review'
            GROUP BY i.id
            ORDER BY i.name ASC
        ";
        
        $result = $conn->query($sql);
        $pending_items = [];
        
        while ($row = $result->fetch_assoc()) {
            $pending_items[] = $row;
        }
        
        echo json_encode(["status" => "success", "items" => $pending_items]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to load pending items: " . $e->getMessage()]);
    }
    exit;
}

// ==========================================
// POST: APPROVE & UPDATE INVENTORY
// ==========================================
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $product_id = intval($data['product_id'] ?? 0);
    $new_cost = floatval($data['cost_price'] ?? 0);
    $new_price = floatval($data['selling_price'] ?? 0);
    
    if (!$product_id || $new_price <= 0) {
        die(json_encode(["error" => "Invalid product ID or selling price."]));
    }

    $conn->begin_transaction();
    try {
        // 1. Count serials currently waiting review for this product.
        $countQ = $conn->query("SELECT COUNT(id) as qty FROM product_serials WHERE product_id = $product_id AND status = 'Pending Review'");
        $pending_qty = intval($countQ->fetch_assoc()['qty']);

        // 2. Fallback repair: if there are no pending rows but the product already has available serials,
        //    use the actual available-serial count so stock does not remain stale.
        $availableQ = $conn->query("SELECT COUNT(id) as qty FROM product_serials WHERE product_id = $product_id AND status = 'Available'");
        $available_qty = intval($availableQ->fetch_assoc()['qty']);

        if ($pending_qty === 0 && $available_qty === 0) {
            throw new Exception("No pending items found for this product. It may have already been approved.");
        }

        if ($pending_qty > 0) {
            // 2. Mark those serials as 'Available' so they can be sold.
            $conn->query("UPDATE product_serials SET status = 'Available' WHERE product_id = $product_id AND status = 'Pending Review'");
        }

        // 3. Recalculate the actual available serial count and sync inventory.stock to that value.
        $syncQ = $conn->query("SELECT COUNT(id) as qty FROM product_serials WHERE product_id = $product_id AND status = 'Available'");
        $live_serial_qty = intval($syncQ->fetch_assoc()['qty']);

        $stockQ = $conn->query("SELECT stock FROM inventory WHERE id = $product_id LIMIT 1");
        $current_stock = $stockQ && $stockQ->num_rows > 0 ? intval($stockQ->fetch_assoc()['stock']) : 0;
        $final_stock = max($current_stock, $live_serial_qty);

        $stmt = $conn->prepare("UPDATE inventory SET stock = ?, cost_price = ?, price = ? WHERE id = ?");
        $stmt->bind_param("iddi", $final_stock, $new_cost, $new_price, $product_id);
        $stmt->execute();

        // 4. Log the action
        $uid = $_SESSION['user_id']; 
        $user = $_SESSION['name'] ?? 'System'; 
        $ip = $_SERVER['REMOTE_ADDR'];
        $approved_count = $pending_qty > 0 ? $pending_qty : $available_qty;
        $details = "Approved pricing for Product ID: $product_id. Synced $approved_count serial(s) to live stock. New Price: ₱" . number_format($new_price, 2);
        
        $logStmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, 'Pricing Review', ?, ?)");
        $logStmt->bind_param("isss", $uid, $user, $details, $ip);
        $logStmt->execute();

        $conn->commit();
        echo json_encode(["status" => "success", "message" => "Pricing updated and stock is now live!"]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => "Approval Failed: " . $e->getMessage()]);
    }
    exit;
}
?>