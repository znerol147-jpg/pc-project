<?php
define('ACCESS_ALLOWED', true);
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");
ini_set('display_errors', 0);
error_reporting(E_ALL);
session_start();

// Security: CSRF Validation
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== ($_SESSION['csrf_token'] ?? '')) {
        http_response_code(403); 
        die(json_encode(["error" => "Invalid CSRF Token"]));
    }
}
date_default_timezone_set('Asia/Manila');
require_once '../config/db_connect.php';

// Security: Session Authentication Check
if (!isset($_SESSION['user_id'])) {
    http_response_code(401); 
    die(json_encode(["error" => "Unauthorized"]));
}

function logAudit($conn, $action, $details) {
    $uid = $_SESSION['user_id']; 
    $user = $_SESSION['name'] ?? 'System'; 
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $uid, $user, $action, $details, $ip);
    $stmt->execute();
}

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ==========================================
// 1. PURCHASE REQUESTS (PR) LOGIC
// ==========================================

// GET ALL PURCHASE REQUESTS
if ($method === 'GET' && $action === 'get_requests') {
    try {
        $reqQ = $conn->query("
            SELECT pr.*, u.name as requester_name 
            FROM pr_requests pr 
            LEFT JOIN users u ON pr.requested_by = u.id 
            ORDER BY pr.id DESC
        ");
        
        $requests = [];
        
        while ($req = $reqQ->fetch_assoc()) {
            $prId = intval($req['id']);
            $itemsQ = $conn->query("
                SELECT pri.*, 
                       IFNULL(i.name, pri.item_name) AS product_name,
                       pri.requested_qty
                FROM pr_items pri 
                LEFT JOIN inventory i ON pri.product_id = i.id 
                WHERE pri.request_id = $prId
            ");
            
            $items = [];
            while ($it = $itemsQ->fetch_assoc()) { 
                $items[] = $it; 
            }
            $req['items'] = $items;
            $requests[] = $req;
        }
        
        echo json_encode(["status" => "success", "requests" => $requests]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to load requests: " . $e->getMessage()]);
    }
    exit;
}

// GET SINGLE PURCHASE REQUEST DETAILS (Fetches Pending PR Items for PO Creation Modal)
elseif ($method === 'GET' && $action === 'get_request_details') {
    $prId = isset($_GET['pr_id']) ? intval($_GET['pr_id']) : (isset($_GET['request_id']) ? intval($_GET['request_id']) : 0);
    
    if (!$prId) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid Request ID"]);
        exit;
    }

    try {
        $stmt = $conn->prepare("
            SELECT pr.*, u.name as requester_name 
            FROM pr_requests pr 
            LEFT JOIN users u ON pr.requested_by = u.id 
            WHERE pr.id = ?
        ");
        $stmt->bind_param("i", $prId);
        $stmt->execute();
        $request = $stmt->get_result()->fetch_assoc();

        if ($request) {
            // Only pull PR items that are still 'Pending' (not yet assigned to another PO)
            $itemsQ = $conn->query("
                SELECT pri.*, 
                       IFNULL(i.name, pri.item_name) AS product_name, 
                       IFNULL(i.cost_price, 0) AS unit_cost
                FROM pr_items pri 
                LEFT JOIN inventory i ON pri.product_id = i.id 
                WHERE pri.request_id = $prId AND (pri.status = 'Pending' OR pri.status IS NULL)
            ");
            $items = [];
            while ($it = $itemsQ->fetch_assoc()) { $items[] = $it; }
            $request['items'] = $items;

            echo json_encode(["status" => "success", "request" => $request]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Purchase Request not found"]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}

// CREATE NEW PURCHASE REQUEST (Staff / Users - No Supplier Needed)
elseif ($method === 'POST' && $action === 'create_request') {
    $data = json_decode(file_get_contents("php://input"), true);
    $remarks = isset($data['remarks']) ? $conn->real_escape_string($data['remarks']) : '';
    $items = $data['items'] ?? [];
    $requested_by = $_SESSION['user_id'];

    if (empty($items)) {
        echo json_encode(["error" => "No items in request."]);
        exit;
    }

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO pr_requests (requested_by, remarks, status) VALUES (?, ?, 'Pending Approval')");
        $stmt->bind_param("is", $requested_by, $remarks);
        $stmt->execute();
        $prId = $conn->insert_id;

        $itemStmt = $conn->prepare("INSERT INTO pr_items (request_id, product_id, item_name, requested_qty, status) VALUES (?, ?, ?, ?, 'Pending')");
        
        foreach ($items as $item) {
            $pName = $conn->real_escape_string($item['name']);
            $pid = (!empty($item['is_new']) && $item['is_new'] === true) ? NULL : (!empty($item['id']) ? intval($item['id']) : NULL);
            
            // NEW FIX: Check for duplicate pending requests for this specific product
            if ($pid !== NULL) {
                $checkStmt = $conn->prepare("SELECT id FROM pr_items WHERE product_id = ? AND status = 'Pending'");
                $checkStmt->bind_param("i", $pid);
                $checkStmt->execute();
                if ($checkStmt->get_result()->num_rows > 0) {
                    throw new Exception("A pending Purchase Request already exists for " . $pName);
                }
            }

            $requested_qty = intval($item['requested_qty'] ?? $item['qty'] ?? 1);
            $itemStmt->bind_param("iisi", $prId, $pid, $pName, $requested_qty);
            $itemStmt->execute();
        }
        
        logAudit($conn, "Purchase Request", "Submitted PR #$prId");
        $conn->commit();
        echo json_encode(["message" => "Purchase Request Submitted Successfully", "pr_id" => $prId]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => "Failed: " . $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 2. PURCHASE ORDERS (PO) LOGIC
// ==========================================

// GET ALL PURCHASE ORDERS / HISTORY
elseif ($method === 'GET' && ($action === 'get_orders' || empty($action))) {
    try {
        $poQ = $conn->query("
            SELECT po.*, s.company_name AS supplier_name, u.name as issuer_name 
            FROM purchase_orders po 
            LEFT JOIN suppliers s ON po.supplier_id = s.id 
            LEFT JOIN users u ON po.created_by = u.id 
            ORDER BY po.id DESC
        ");
        $orders = [];
        
        while ($po = $poQ->fetch_assoc()) {
            $poId = intval($po['id']);
            $itemsQ = $conn->query("SELECT * FROM po_items WHERE po_id = $poId");
            $items = [];
            while ($it = $itemsQ->fetch_assoc()) { $items[] = $it; }
            $po['items'] = $items;
            
            // Fetch shipment delivery history for this PO
            $shipQ = $conn->query("
                SELECT sr.*, u.name as receiver_name 
                FROM shipment_receipts sr 
                LEFT JOIN users u ON sr.received_by = u.id 
                WHERE sr.po_id = $poId ORDER BY sr.id DESC
            ");
            $shipments = [];
            while ($sRow = $shipQ->fetch_assoc()) { 
                $receiptId = intval($sRow['id']);
                $sItemsQ = $conn->query("
                    SELECT si.*, pi.product_name 
                    FROM shipment_items si 
                    JOIN po_items pi ON si.po_item_id = pi.id 
                    WHERE si.receipt_id = $receiptId
                ");
                $sItems = [];
                while ($sIt = $sItemsQ->fetch_assoc()) { $sItems[] = $sIt; }
                $sRow['items'] = $sItems;
                $shipments[] = $sRow;
            }
            $po['shipment_history'] = $shipments;
            $orders[] = $po;
        }
        
        echo json_encode(["status" => "success", "orders" => $orders]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => "Failed to load purchase orders: " . $e->getMessage()]);
    }
    exit;
}

// APPROVE PR & ISSUE OFFICIAL PO (Supports Multi-Vendor Splitting)
elseif (($method === 'POST' || $method === 'PUT') && ($action === 'issue_po' || $action === 'approve_order')) {
// NEW FIX: Only Admins can issue POs now. Operations Managers are blocked.
if (($_SESSION['role'] ?? '') !== 'admin') { 
    http_response_code(403);
    die(json_encode(["error" => "Only Authorized Admins can issue Purchase Orders."])); 
}
    
    $data = json_decode(file_get_contents("php://input"), true);
    $pr_id = isset($data['pr_id']) ? intval($data['pr_id']) : (isset($data['request_id']) ? intval($data['request_id']) : NULL);
    $supplier_id = isset($data['supplier_id']) ? intval($data['supplier_id']) : 0;
    
    // Fallback lookup if supplier name was passed instead of supplier ID
    if (!$supplier_id && !empty($data['supplier_name'])) {
        $supNameClean = $conn->real_escape_string($data['supplier_name']);
        $supLookup = $conn->query("SELECT id FROM suppliers WHERE company_name = '$supNameClean' LIMIT 1")->fetch_assoc();
        if ($supLookup) {
            $supplier_id = intval($supLookup['id']);
        }
    }

    $payment_terms = isset($data['payment_terms']) ? $data['payment_terms'] : (isset($data['payment_mode']) ? $data['payment_mode'] : 'Cash on Delivery (COD)');
    $items = $data['items'] ?? [];
    $created_by = $_SESSION['user_id'] ?? 1;

    if (empty($items) || empty($supplier_id)) {
        echo json_encode(["error" => "Supplier and item details are required."]);
        exit;
    }

    $conn->begin_transaction();
    try {
        $po_number = 'PO-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $approved_by_name = $_SESSION['name'] ?? 'Admin';

        // 1. Create Purchase Order with a 'PENDING' placeholder first to get the auto-increment ID
        $stmt = $conn->prepare("INSERT INTO purchase_orders (po_number, pr_id, supplier_id, payment_terms, status, created_by, approved_by_name, created_at) VALUES ('PENDING', ?, ?, ?, 'Issued', ?, ?, NOW())");
        $stmt->bind_param("iisis", $pr_id, $supplier_id, $payment_terms, $created_by, $approved_by_name);
        $stmt->execute();
        
        $po_id = $conn->insert_id;

        // 2. Generate the Sequential PO Number using the new Database ID and Update it
        $po_number = 'PO-' . date('Y') . '-' . str_pad($po_id, 4, '0', STR_PAD_LEFT);
        $conn->query("UPDATE purchase_orders SET po_number = '$po_number' WHERE id = $po_id");

        $itemStmt = $conn->prepare("INSERT INTO po_items (po_id, request_id, product_id, product_name, ordered_qty, unit_cost) VALUES (?, ?, ?, ?, ?, ?)");
        $updatePrItemStmt = $conn->prepare("UPDATE pr_items SET status = 'Ordered', po_id = ? WHERE id = ?");

        foreach ($items as $item) {
            $pName = trim($item['product_name'] ?? '');
            $requestId = !empty($item['request_id']) ? intval($item['request_id']) : (!empty($pr_id) ? $pr_id : null);
            $pr_item_id = !empty($item['pr_item_id']) ? intval($item['pr_item_id']) : null;

            if (!empty($item['is_new']) && $item['is_new'] === true) {
                $sku = "DRAFT-" . time() . rand(100, 999);
                $pNameEscaped = $conn->real_escape_string($pName);
                $conn->query("INSERT INTO inventory (sku, supplier_id, name, category, cost_price, price, stock) 
                              VALUES ('$sku', $supplier_id, '$pNameEscaped', 'Uncategorized', 0, 0, 0)");
                $product_id = $conn->insert_id;
            } else {
                $raw_pid = $item['product_id'] ?? $item['item_id'] ?? null;
                $product_id = ($raw_pid === '' || $raw_pid === 'null' || $raw_pid === null || intval($raw_pid) === 0) ? NULL : intval($raw_pid);
            }
            
            $ordered_qty = intval($item['ordered_qty'] ?? $item['approved_qty'] ?? $item['requested_qty'] ?? 1);
            $unit_cost = floatval($item['unit_cost'] ?? 0);
            
            // Insert line item into PO
            $itemStmt->bind_param("iiisid", $po_id, $requestId, $product_id, $pName, $ordered_qty, $unit_cost);
            $itemStmt->execute();

            // Flag item as 'Ordered' in pr_items
            if ($pr_item_id) {
                $updatePrItemStmt->bind_param("ii", $po_id, $pr_item_id);
                $updatePrItemStmt->execute();
            }
        }

// 2. Check if remaining pending items exist for this PR
if ($pr_id) {
    $remainingQ = $conn->query("SELECT COUNT(*) as remaining FROM pr_items WHERE request_id = $pr_id AND (status = 'Pending' OR status IS NULL)");
    $remaining = $remainingQ->fetch_assoc()['remaining'] ?? 0;

    // Updated to use the new Fully Processed workflow state
    $prStatus = ($remaining == 0) ? 'Fully Processed' : 'Partially Processed';
    $conn->query("UPDATE pr_requests SET status = '$prStatus' WHERE id = $pr_id");
}

        logAudit($conn, "PO Issued", "Issued $po_number to Supplier #$supplier_id");

        $conn->commit();
        echo json_encode(["message" => "Purchase Order Issued Successfully", "po_number" => $po_number, "po_id" => $po_id]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => "Failed: " . $e->getMessage()]);
    }
    exit;
}

// GET INCOMING SHIPMENTS AWAITING RECEIVING
elseif ($method === 'GET' && $action === 'get_incoming') {
    try {
        $poQ = $conn->query("
            SELECT po.*, s.company_name AS supplier_name 
            FROM purchase_orders po 
            LEFT JOIN suppliers s ON po.supplier_id = s.id 
            WHERE po.status IN ('Issued', 'Partially Received', 'Ordered', 'Completed (Partial)') 
            ORDER BY po.id DESC
        ");
        $shipments = [];
        
        while ($po = $poQ->fetch_assoc()) {
            $poId = intval($po['id']);
            $itemsQ = $conn->query("
                SELECT pi.*, 
                       IFNULL(i.category, 'Uncategorized') as category, 
                       IFNULL(i.price, 0) as price, 
                       IFNULL(i.cost_price, 0) as cost_price 
                FROM po_items pi 
                LEFT JOIN inventory i ON pi.product_id = i.id 
                WHERE pi.po_id = $poId AND (IFNULL(pi.received_qty, 0) + IFNULL(pi.defective_qty, 0)) < IFNULL(pi.ordered_qty, 0)
            ");
            $items = [];
            while ($it = $itemsQ->fetch_assoc()) { $items[] = $it; }
            if (count($items) > 0) { 
                $po['items'] = $items;
                $shipments[] = $po;
            }
        }
        echo json_encode(["status" => "success", "shipments" => $shipments]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}

// ==========================================
// 3. GOODS RECEIVING & PAYABLES LOGIC
// ==========================================

elseif ($method === 'POST' && ($action === 'receive_stock' || $action === 'log_goods_receipt')) {
    $data = json_decode(file_get_contents("php://input"), true);
    $po_id = intval($data['po_id'] ?? $data['request_id'] ?? 0);
    $items = $data['items'] ?? []; 
    $received_by = $_SESSION['user_id'];

    $drNum = isset($data['dr_number']) ? $conn->real_escape_string($data['dr_number']) : 'N/A';
    $delDate = isset($data['delivery_date']) ? $conn->real_escape_string($data['delivery_date']) : date('Y-m-d');
    $courier = isset($data['courier_name']) ? $conn->real_escape_string($data['courier_name']) : 'N/A';

    if (!$po_id || empty($items)) {
        echo json_encode(["error" => "Invalid Purchase Order or no items provided."]);
        exit;
    }

    $conn->begin_transaction();
    try {
        // 1. Record Goods Receipt Note Header
        $stmt = $conn->prepare("INSERT INTO shipment_receipts (po_id, dr_number, delivery_date, courier_name, received_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssi", $po_id, $drNum, $delDate, $courier, $received_by);
        $stmt->execute();
        $receipt_id = $conn->insert_id;

        $batchTotalPayable = 0;
        $receivedSummary = [];

        $shipItemStmt = $conn->prepare("INSERT INTO shipment_items (receipt_id, po_item_id, qty_good, qty_defective, subtotal_payable) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($items as $it) {
            $po_item_id = intval($it['po_item_id'] ?? $it['item_id'] ?? $it['id'] ?? 0);
            $qty_good = intval($it['qty_good'] ?? $it['good_qty'] ?? $it['received_qty'] ?? 0);
            $qty_defective = intval($it['qty_defective'] ?? $it['defective_qty'] ?? 0);

            if ($qty_good == 0 && $qty_defective == 0) continue;

            $poItem = $conn->query("SELECT product_id, product_name, unit_cost FROM po_items WHERE id = $po_item_id")->fetch_assoc();
            if (!$poItem) continue;

            $product_id = intval($poItem['product_id']);
            $unitCost = floatval($poItem['unit_cost'] ?? 0);
            $subtotalPayable = $qty_good * $unitCost;
            $batchTotalPayable += $subtotalPayable;

            // 2. Insert into shipment items breakdown
            $shipItemStmt->bind_param("iiiid", $receipt_id, $po_item_id, $qty_good, $qty_defective, $subtotalPayable);
            $shipItemStmt->execute();

            // 3. Update cumulative counts in PO line item
            $conn->query("UPDATE po_items SET received_qty = IFNULL(received_qty, 0) + $qty_good, defective_qty = IFNULL(defective_qty, 0) + $qty_defective WHERE id = $po_item_id");

            // 4. Update Inventory Specs / Pricing / Stock (Commented out to allow Admin Pricing Review)
            /*
            if ($product_id > 0) {
                $category = isset($it['category']) && !empty($it['category']) ? $conn->real_escape_string($it['category']) : null;
                if ($category) {
                    $cost = floatval($it['cost']);
                    $price = floatval($it['price']);
                    $specs = isset($it['specs']) ? $conn->real_escape_string($it['specs']) : '';
                    $conn->query("UPDATE inventory SET category = '$category', cost_price = $cost, price = $price, specs = '$specs' WHERE id = $product_id");
                } else {
                    if ($unitCost > 0) {
                        $conn->query("UPDATE inventory SET cost_price = $unitCost WHERE id = $product_id");
                    }
                }
            }
            */

            // 5. Update Stock Count & Serial Numbers
            if ($qty_good > 0) {
                
                // NO LIVE STOCK UPDATE YET
                // $conn->query("UPDATE inventory SET stock = stock + $qty_good WHERE id = $product_id");
                
                if (!empty($it['serials']) && is_array($it['serials'])) {
                    $checkSN = $conn->prepare("SELECT id FROM product_serials WHERE serial_number = ? AND (status = 'Available' OR status = 'Pending Review')");
                    
                    // Insert Serials as "Pending Review"
                    $serialStmt = $conn->prepare("INSERT INTO product_serials (product_id, serial_number, status, date_added) VALUES (?, ?, 'Pending Review', NOW()) ON DUPLICATE KEY UPDATE status = 'Pending Review', date_added = NOW()");
                    
                    foreach ($it['serials'] as $sn) {
                        $cleanSN = trim($sn);
                        if ($cleanSN) { 
                            // Skip if serial is currently in stock as 'Available' or 'Pending Review'
                            $checkSN->bind_param("s", $cleanSN);
                            $checkSN->execute();
                            if ($checkSN->get_result()->num_rows > 0) {
                                continue;
                            }

                            $serialStmt->bind_param("is", $product_id, $cleanSN); 
                            $serialStmt->execute(); 
                        }
                    }
                }

                $receivedSummary[] = [
                    'product_name' => $poItem['product_name'] ?? 'Item',
                    'qty_received' => $qty_good,
                    'unit_cost'    => $unitCost,
                    'subtotal'     => $subtotalPayable
                ];
            }
        }

        // 6. Check overall PO fulfillment status
        $checkRemaining = $conn->query("SELECT COUNT(*) as unfulfilled FROM po_items WHERE po_id = $po_id AND (IFNULL(received_qty, 0) + IFNULL(defective_qty, 0)) < IFNULL(ordered_qty, 0)");
        $unfulfilledCount = intval($checkRemaining->fetch_assoc()['unfulfilled']);

        $newStatus = ($unfulfilledCount === 0) ? 'Fully Received' : 'Partially Received';
        $conn->query("UPDATE purchase_orders SET status = '$newStatus' WHERE id = $po_id");
        
        $poData = $conn->query("
            SELECT po.payment_terms, s.company_name AS supplier_name 
            FROM purchase_orders po 
            LEFT JOIN suppliers s ON po.supplier_id = s.id 
            WHERE po.id = $po_id
        ")->fetch_assoc();

        logAudit($conn, "Stock Received", "Logged delivery for PO #$po_id. Status: $newStatus");
        $conn->commit();

        echo json_encode([
            "message" => "Shipment Received & Pending Review!",
            "receipt" => [
                "po_id"          => $po_id,
                "dr_number"      => $drNum,
                "supplier_name"  => $poData['supplier_name'] ?? 'Supplier',
                "payment_mode"   => $poData['payment_terms'] ?? 'Cash on Delivery (COD)',
                "payment_terms"  => $poData['payment_terms'] ?? 'Cash on Delivery (COD)',
                "items"          => $receivedSummary,
                "total_payable"  => $batchTotalPayable
            ]
        ]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => "Failed: " . $e->getMessage()]);
    }
    exit;
}

// MANUALLY CLOSE PO EARLY
elseif ($method === 'POST' && $action === 'close_po_early') {
    $po_id = isset($_GET['po_id']) ? intval($_GET['po_id']) : (isset($_GET['request_id']) ? intval($_GET['request_id']) : 0);
    
    if (!$po_id) {
        echo json_encode(["error" => "Invalid PO ID"]);
        exit;
    }

    $conn->begin_transaction();
    try {
        $conn->query("UPDATE purchase_orders SET status = 'Closed Early' WHERE id = $po_id");
        logAudit($conn, "PO Closed Early", "Manually finalized PO #$po_id balance.");
        $conn->commit();
        echo json_encode(["message" => "Purchase Order finalized and closed."]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}

// DELETE SPECIFIC ITEM FROM UNFULFILLED PO OR PR
elseif ($method === 'DELETE' && $action === 'delete_item') {
    $itemId = isset($_GET['item_id']) ? intval($_GET['item_id']) : 0;
    $poId = isset($_GET['po_id']) ? intval($_GET['po_id']) : (isset($_GET['request_id']) ? intval($_GET['request_id']) : 0);
    
    if (!$itemId) {
        echo json_encode(["error" => "Missing item ID parameter."]);
        exit;
    }

    $conn->begin_transaction();
    try {
        if ($poId) {
            $conn->query("DELETE FROM po_items WHERE id = $itemId AND po_id = $poId");
            $checkCount = $conn->query("SELECT COUNT(*) as cnt FROM po_items WHERE po_id = $poId")->fetch_assoc()['cnt'];
            if ($checkCount == 0) {
                $conn->query("DELETE FROM purchase_orders WHERE id = $poId");
            }
        } else {
            $conn->query("DELETE FROM pr_items WHERE id = $itemId");
        }
        
        logAudit($conn, "Order Item Removed", "Removed item #$itemId");
        $conn->commit();
        echo json_encode(["message" => "Item removed from order."]);
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}

// GET NOTIFICATION BADGE COUNTS FOR SIDEBAR
elseif ($method === 'GET' && $action === 'get_badges') {
    try {
        // 1. Pending Purchase Requests (PR) awaiting Admin approval
        $prRes = $conn->query("SELECT COUNT(*) as cnt FROM pr_requests WHERE status IN ('Pending Approval', 'Pending', 'Partially Processed')");
        $prCount = $prRes ? $prRes->fetch_assoc()['cnt'] : 0;

        // 2. Incoming Shipments (PO) awaiting receiving
        $poQ = $conn->query("SELECT id FROM purchase_orders WHERE status IN ('Issued', 'Partially Received', 'Ordered')");
        $poCount = 0;
        if ($poQ) {
            while ($row = $poQ->fetch_assoc()) {
                $poId = intval($row['id']);
                $checkItems = $conn->query("SELECT COUNT(*) as unfulfilled FROM po_items WHERE po_id = $poId AND (IFNULL(received_qty, 0) + IFNULL(defective_qty, 0)) < IFNULL(ordered_qty, 0)")->fetch_assoc()['unfulfilled'];
                if ($checkItems > 0) {
                    $poCount++;
                }
            }
        }

        echo json_encode([
            "status" => "success",
            "pending_requests" => intval($prCount),
            "incoming_shipments" => intval($poCount)
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["error" => $e->getMessage()]);
    }
    exit;
}
?>