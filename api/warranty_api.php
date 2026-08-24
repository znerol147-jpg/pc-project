<?php
define('ACCESS_ALLOWED', true);
header("Content-Type: application/json");
session_start();

// Define exactly who is allowed to perform warranty API actions
$allowed_roles = ['admin', 'operational_manager', 'branch_manager'];

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    http_response_code(403);
    die(json_encode(["error" => "Unauthorized access. Your role does not have permission to manage warranties."]));
}

require_once '../config/db_connect.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// --- 1. GET INVOICE DETAILS & VERIFY 1-YEAR RULE ---
if ($method === 'GET' && $action === 'get_invoice') {
    $tid = $conn->real_escape_string($_GET['tid']);

    // 🚨 SMART UX FIX: Auto-convert "QUOTE-" to "BUILD-"
    $tid = str_ireplace('QUOTE-', 'BUILD-', $tid);
    
    // Group by product to show a summary of what was bought
    $sql = "SELECT product_id, product_name, SUM(quantity) as total_qty, MAX(sale_date) as sale_date, 
            DATEDIFF(NOW(), MAX(sale_date)) as days_since_sale,
            DATE_ADD(MAX(sale_date), INTERVAL 1 YEAR) as expiration_date
            FROM sales 
            WHERE transaction_id = '$tid' AND status = 'Sold' 
            GROUP BY product_id, product_name";
            
    $res = $conn->query($sql);
    
    if ($res->num_rows === 0) {
        die(json_encode(["error" => "Invoice not found or all items have already been returned."]));
    }
    
    $products = [];
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }
    
    // Fetch all specific serial numbers tied to this invoice for frontend validation
    $snSql = "SELECT product_id, serial_number FROM sales WHERE transaction_id = '$tid' AND status = 'Sold' AND serial_number IS NOT NULL AND serial_number != ''";
    $snRes = $conn->query($snSql);
    $valid_serials = [];
    while ($snRow = $snRes->fetch_assoc()) {
        $valid_serials[$snRow['product_id']][] = $snRow['serial_number'];
    }

    // 🚨 NEW LOGIC: Auto-fetch Customer Name if it's a Custom Build!
    $autoCustomerName = "";
    if (strpos($tid, 'BUILD-') === 0) {
        $buildId = intval(str_replace('BUILD-', '', $tid));
        $custQ = $conn->query("SELECT customer_name FROM custom_builds WHERE id = $buildId");
        if ($custRow = $custQ->fetch_assoc()) {
            $autoCustomerName = $custRow['customer_name'];
        }
    }
    
    echo json_encode([
        "status" => "success", 
        "products" => $products, 
        "valid_serials" => $valid_serials,
        "auto_customer_name" => $autoCustomerName // Send it to the frontend
    ]);
    exit;
}

// --- 2. GET ALL CLAIMS ---
if ($method === 'GET' && empty($action)) {
    // We use a JOIN here to get the actual product name using the product_id
    $sql = "SELECT w.*, i.name as product_name 
            FROM warranty_claims w 
            LEFT JOIN inventory i ON w.product_id = i.id 
            ORDER BY w.id DESC";
            
    $result = $conn->query($sql);
    $claims = [];
    while($row = $result->fetch_assoc()) {
        $claims[] = $row;
    }
    echo json_encode($claims);
    exit;
}

// --- 3. CREATE NEW CLAIM(S) (OPS MANAGER) ---
if ($method === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    
    $transId = $conn->real_escape_string($input['transaction_id']);
    $prodId = intval($input['product_id']);
    $customer = $conn->real_escape_string($input['customer_name']);
    $serials = $input['serials']; // This is now an array of scanned serials
    $managerId = $_SESSION['user_id'];
    
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO warranty_claims (transaction_id, product_id, serial_number, customer_name, status, processed_by) VALUES (?, ?, ?, ?, 'Pending Examination', ?)");
        
        foreach ($serials as $sn) {
            $cleanSn = $conn->real_escape_string($sn);
            
            // Prevent duplicate active claims for the same serial number
            $checkQ = $conn->query("SELECT id FROM warranty_claims WHERE serial_number = '$cleanSn' AND status != 'Resolved'");
            if ($checkQ->num_rows > 0) {
                throw new Exception("An active warranty claim already exists for Serial Number: $cleanSn");
            }
            
            $stmt->bind_param("sissi", $transId, $prodId, $cleanSn, $customer, $managerId);
            $stmt->execute();
        }
        
        $conn->commit();
        echo json_encode(["status" => "success", "message" => count($serials) . " Warranty Claim(s) successfully created. Pending Examination."]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}

// --- 4. UPDATE CLAIM (TECHNICIAN & MANAGER ACTIONS) ---
if ($method === 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);
    $claimId = intval($input['id']);
    $newStatus = $conn->real_escape_string($input['status']);
    
    if ($newStatus === 'Defect Verified' || $newStatus === 'Rejected') {
        $techNotes = $conn->real_escape_string($input['tech_notes']);
        $techName = trim($input['technician'] ?? '');
        if ($techName === '') {
            http_response_code(400);
            echo json_encode(["error" => "Technician name is required."]);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE warranty_claims SET status = ?, technician = ?, tech_notes = ? WHERE id = ?");
        $stmt->bind_param("sssi", $newStatus, $techName, $techNotes, $claimId);
        $stmt->execute();
        
        echo json_encode(["status" => "success", "message" => "Examination saved successfully."]);
    } 
    else if ($newStatus === 'Resolved') {
        $finalReason = $conn->real_escape_string($input['final_reason']);
        $replacementSn = isset($input['replacement_sn']) ? $conn->real_escape_string($input['replacement_sn']) : '';

        $conn->begin_transaction();
        try {
            $receipt = null;
            if (!empty($replacementSn)) {
                $checkSnQ = $conn->query("SELECT id, product_id FROM product_serials WHERE serial_number = '$replacementSn' AND status = 'Available'");
                if ($checkSnQ->num_rows === 0) {
                    throw new Exception("Replacement Serial Number is invalid or not available in inventory.");
                }
                $snData = $checkSnQ->fetch_assoc();
                $newProdId = $snData['product_id'];

                $receiptQ = $conn->query("SELECT w.transaction_id, w.customer_name, w.technician, i.name AS product_name,
                                                i.cost_price, i.price
                                         FROM warranty_claims w
                                         JOIN inventory i ON i.id = $newProdId
                                         WHERE w.id = $claimId LIMIT 1");
                if (!$receiptQ || !$receiptQ->num_rows) {
                    throw new Exception("Unable to prepare the replacement receipt.");
                }
                $receipt = $receiptQ->fetch_assoc();
                $receipt['claim_id'] = $claimId;
                $receipt['replacement_serial'] = $replacementSn;
                $receipt['date'] = date('Y-m-d H:i:s');

                $conn->query("UPDATE product_serials SET status = 'Sold' WHERE serial_number = '$replacementSn'");
                $conn->query("UPDATE inventory SET stock = stock - 1 WHERE id = $newProdId");

                $oldClaimQ = $conn->query("SELECT serial_number FROM warranty_claims WHERE id = $claimId");
                $oldClaim = $oldClaimQ->fetch_assoc();
                $oldSn = $oldClaim['serial_number'];

                $conn->query("UPDATE product_serials SET status = 'Defective' WHERE serial_number = '$oldSn'");
                $finalReason .= "\n\n[SYSTEM: Swapped with new unit SN: $replacementSn. Old item marked as Defective.]";
            }

            $stmt = $conn->prepare("UPDATE warranty_claims SET status = 'Resolved', final_defect_reason = ? WHERE id = ?");
            $stmt->bind_param("si", $finalReason, $claimId);
            $stmt->execute();
            
            $conn->commit();
            echo json_encode(["status" => "success", "message" => "Claim resolved and closed.", "receipt" => $receipt]);
            
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
    exit;
}

$conn->close();
?>