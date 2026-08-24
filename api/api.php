<?php
// SECURITY HEADERS
define('ACCESS_ALLOWED', true);
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

// ERROR HANDLING: Turn off HTML errors, log them instead
ini_set('display_errors', 0);
error_reporting(E_ALL);

session_start();

// --- CSRF PROTECTION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']) {
        http_response_code(403);
        die(json_encode(["error" => "Security Check Failed: Invalid CSRF Token"]));
    }
}

// --- 1. DB CONNECT ---
require_once '../config/db_connect.php';

// --- 2. SECURITY CHECK & ROLE FIREWALL ---
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(["error" => "Unauthorized"]));
}

// 🚨 STRICT FIREWALL: Do not let Customers access the main inventory API!
$allowed_staff_roles = ['admin', 'operation_manager', 'branch_manager', 'sales_associate', 'sales_manager'];
if (!in_array($_SESSION['role'], $allowed_staff_roles)) {
    http_response_code(403);
    die(json_encode(["error" => "Access Denied: Customers cannot perform this action."]));
}

// --- 3. TRACK USER ACTIVITY ---
$uid = $_SESSION['user_id'];
$conn->query("UPDATE users SET last_active = NOW() WHERE id = $uid");

// --- 4. ROUTING ---
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ==========================================
// ACTION 1: DASHBOARD STATS
// ==========================================
if ($method === 'GET' && $action === 'stats') {
    $settingQ = $conn->query("SELECT low_stock_threshold FROM system_settings WHERE id = 1");
    $setting = $settingQ->fetch_assoc();
    $threshold = $setting ? $setting['low_stock_threshold'] : 5; 

    $total = $conn->query("SELECT COUNT(*) as c FROM inventory WHERE is_archived = 0 AND category != 'Service'")->fetch_assoc()['c'];
    $low = $conn->query("SELECT COUNT(*) as c FROM inventory WHERE stock <= $threshold AND is_archived = 0")->fetch_assoc()['c'];
    
    // [FIX] Exclude 'Service' category so the 9999 stock doesn't bloat the value
    $valResult = $conn->query("SELECT SUM(price * stock) as v FROM inventory WHERE is_archived = 0 AND category != 'Service'");
    $valRow = $valResult->fetch_assoc();
    $val = $valRow['v'] ?? 0; 

    // NEW CODE:
    $pending = $conn->query("SELECT COUNT(*) as c FROM po_requests WHERE status = 'Pending' AND is_archived = 0")->fetch_assoc()['c'];
    
    // NEW: Total Sales Revenue Calculation
    $salesQ = $conn->query("SELECT SUM(total_price) as s FROM sales WHERE status != 'Returned'");
    $totalSales = $salesQ->fetch_assoc()['s'] ?? 0;

    $alerts = [];
    $alertQ = $conn->query("SELECT name, stock FROM inventory WHERE stock <= $threshold AND is_archived = 0 LIMIT 5");
    while($r = $alertQ->fetch_assoc()) $alerts[] = $r;

    echo json_encode([
        "total_items" => $total, 
        "low_stock" => $low, 
        "total_value" => $val, 
        "pending_orders" => $pending,
        "total_sales" => $totalSales, // THIS FIXES THE NaN ERROR
        "alerts" => $alerts
    ]);
    exit;
}

// ==========================================
// ACTION 2: CHARTS DATA
// ==========================================
if ($method === 'GET' && $action === 'charts') {
    $salesData = [];
    $months = [];
    
    for ($i = 5; $i >= 0; $i--) {
        $monthName = date('M', strtotime("-$i months")); 
        $monthNum = date('m', strtotime("-$i months"));
        $year = date('Y', strtotime("-$i months"));
        
        $sql = "SELECT SUM(total_price) as total 
                FROM sales 
                WHERE MONTH(sale_date) = '$monthNum' 
                AND YEAR(sale_date) = '$year'
                AND status != 'Returned'"; 
                
        $query = $conn->query($sql);
        $row = $query->fetch_assoc();
        
        $months[] = $monthName;
        $salesData[] = $row['total'] ? $row['total'] : 0;
    }

    $catLabels = [];
    $catData = [];
    
    $catQuery = $conn->query("
        SELECT i.category, SUM(s.quantity) as total_sold 
        FROM sales s
        JOIN inventory i ON s.product_id = i.id
        WHERE s.status != 'Returned' AND i.is_archived = 0
        GROUP BY i.category
        ORDER BY total_sold DESC
        LIMIT 6
    ");
    
    while($row = $catQuery->fetch_assoc()) {
        $catLabels[] = $row['category'];
        $catData[] = $row['total_sold'];
    }

    echo json_encode([
        "months" => $months,
        "sales" => $salesData,
        "catLabels" => $catLabels,
        "catData" => $catData
    ]);
    exit;
}

// ==========================================
// ACTION 3: RESTORE ITEM
// ==========================================
if ($method === 'POST' && $action === 'restore') {
    if ($_SESSION['role'] === 'sales_manager') {
        http_response_code(403); die(json_encode(["error" => "Access Denied"]));
    }

    $data = json_decode(file_get_contents("php://input"), true);
    // 🚨 SQL INJECTION FIX
    $id = intval($data['id']);
    
    $stmt = $conn->prepare("UPDATE inventory SET is_archived = 0 WHERE id=?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $log_uid = $_SESSION['user_id'];
        $log_user = isset($_SESSION['name']) ? $_SESSION['name'] : "User ID $log_uid";
        
        $logStmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, 'Inventory Restore', ?, ?)");
        $details = "Restored Item ID: $id";
        $ip = $_SERVER['REMOTE_ADDR'];
        $logStmt->bind_param("isss", $log_uid, $log_user, $details, $ip);
        $logStmt->execute();

        echo json_encode(["message" => "Restored"]);
    } else {
        error_log("Database Error: " . $stmt->error . " | " . $conn->error);
        echo json_encode(["error" => "System error. Please contact admin."]);
    }
    exit;
}

// ==========================================
// ACTION 4: INVENTORY CRUD (UPDATED FOR SUPPLIER DETAILS)
// ==========================================

// GET INVENTORY
if ($method === 'GET' && empty($action)) {
    $is_archived = isset($_GET['archived']) && $_GET['archived'] == '1' ? 1 : 0;
    
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
    $category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : 'All';
    
    // Prefix column names to avoid ambiguity with joined tables
    $whereSQL = "WHERE inventory.is_archived = $is_archived";
    if (!empty($search)) {
        $whereSQL .= " AND (inventory.name LIKE '%$search%' OR inventory.sku LIKE '%$search%' OR inventory.specs LIKE '%$search%')";
    }
    if ($category !== 'All') {
        $whereSQL .= " AND inventory.category = '$category'";
    }

    // --- DROPDOWN MODE ---
    if (isset($_GET['limit']) && $_GET['limit'] == -1) {
        $sql = "SELECT inventory.*, suppliers.company_name as supplier_name
            FROM inventory
            LEFT JOIN suppliers ON inventory.supplier_id = suppliers.id
            $whereSQL ORDER BY inventory.name ASC";
        $result = $conn->query($sql);
        $rows = [];
        while($r = $result->fetch_assoc()) $rows[] = $r;
        echo json_encode($rows);
        exit;
    }

    // --- HIDE SERVICES FROM MAIN INVENTORY LIST ---
    $whereSQL .= " AND inventory.category != 'Service'";

    // --- PAGINATION MODE ---
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 15;
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    $countResult = $conn->query("SELECT COUNT(*) as total FROM inventory $whereSQL");
    $totalItems = $countResult->fetch_assoc()['total'];

    // --- UPDATED SQL (SAFE MODE) ---
    // If the columns don't exist, this query will fail.
    // We wrap it in a check to prevent crashing the whole page.
    $sql = "SELECT inventory.*, 
                   suppliers.company_name as supplier_name,
                   suppliers.contact_person as supplier_contact,
                   suppliers.phone_number as supplier_phone,
                   suppliers.email as supplier_email
            FROM inventory 
            LEFT JOIN suppliers ON inventory.supplier_id = suppliers.id 
            $whereSQL 
            ORDER BY inventory.id DESC 
            LIMIT $limit OFFSET $offset";
            
    $result = $conn->query($sql);
    
    // CRITICAL FIX: CHECK FOR SQL ERRORS
    if (!$result) {
        // If the query failed, fallback to the simple query so the page loads
        $sql_fallback = "SELECT inventory.*, suppliers.company_name as supplier_name
                         FROM inventory 
                         LEFT JOIN suppliers ON inventory.supplier_id = suppliers.id 
                         $whereSQL 
                         ORDER BY inventory.id DESC 
                         LIMIT $limit OFFSET $offset";
        $result = $conn->query($sql_fallback);
        
        if(!$result) {
             die(json_encode(["error" => "Database Query Failed: " . $conn->error]));
        }
    }
    
    $rows = [];
    while($r = $result->fetch_assoc()) $rows[] = $r;
    
    echo json_encode([
        "inventory" => $rows,
        "total_items" => $totalItems,
        "current_page" => $page,
        "limit" => $limit
    ]);
    exit;
}

// ADD / EDIT ITEM
elseif ($method === 'POST') {
    if ($_SESSION['role'] === 'sales_manager') {
        http_response_code(403); die(json_encode(["error" => "Access Denied"]));
    }

    // 🚨 SQL INJECTION FIX
    $id = (isset($_POST['id']) && !empty($_POST['id'])) ? intval($_POST['id']) : null;
    
    $sku = isset($_POST['sku']) ? $_POST['sku'] : '';
    $name = $_POST['name'];
    $category = $_POST['category'];
    $specs = isset($_POST['specs']) ? $_POST['specs'] : '';
    
    $supplier_id = isset($_POST['supplier_id']) && !empty($_POST['supplier_id']) ? intval($_POST['supplier_id']) : null;
    $serials = isset($_POST['serials']) ? json_decode($_POST['serials'], true) : [];

    $cost_price = floatval($_POST['cost_price']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    
    $image_name = "default.png";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../assets/uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

        $fileName = $_FILES["image"]["name"];
        $fileTmp = $_FILES["image"]["tmp_name"];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($fileExt, $allowed)) {
            die(json_encode(["error" => "Invalid file type. Only JPG, PNG, GIF, WEBP allowed."]));
        }

        $image_name = time() . "_" . bin2hex(random_bytes(8)) . "." . $fileExt;
        if (!move_uploaded_file($fileTmp, $target_dir . $image_name)) {
             die(json_encode(["error" => "Failed to save file."]));
        }
    } else {
        if ($id) {
            $existing = $conn->query("SELECT image FROM inventory WHERE id = $id")->fetch_assoc();
            if ($existing) $image_name = $existing['image'];
        }
    }

    if ($id) {
        // --- UPDATE ---
        $oldQuery = $conn->query("SELECT * FROM inventory WHERE id = $id");
        $oldData = $oldQuery->fetch_assoc();

        $stmt = $conn->prepare("UPDATE inventory SET sku=?, supplier_id=?, name=?, category=?, specs=?, cost_price=?, price=?, stock=?, image=? WHERE id=?");
        $stmt->bind_param("sissssdisi", $sku, $supplier_id, $name, $category, $specs, $cost_price, $price, $stock, $image_name, $id);
        
        if ($stmt->execute()) {
            $changes = [];
            if ($oldData['name'] !== $name) $changes[] = "Name";
            if ($oldData['price'] != $price) $changes[] = "Price";
            if ($oldData['stock'] != $stock) $changes[] = "Stock";
            if (($oldData['supplier_id'] ?? '') != $supplier_id) $changes[] = "Supplier";
            
            if (!empty($changes)) {
                $log_uid = $_SESSION['user_id'];
                $log_user = $_SESSION['name'] ?? "User $log_uid";
                $log_details = "Updated Product #$id: " . implode(", ", $changes);
                $log_ip = $_SERVER['REMOTE_ADDR'];

                $logStmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, 'Inventory Edit', ?, ?)");
                $logStmt->bind_param("isss", $log_uid, $log_user, $log_details, $log_ip);
                $logStmt->execute();
            }
            
            // Add NEW serials when updating stock
            if (!empty($serials) && is_array($serials)) {
                 $serialStmt = $conn->prepare("INSERT INTO product_serials (product_id, serial_number, status) VALUES (?, ?, 'Available')");
                 foreach ($serials as $sn) {
                     $cleanSN = trim($sn);
                     if($cleanSN) {
                         $serialStmt->bind_param("is", $id, $cleanSN);
                         $serialStmt->execute();
                     }
                 }
            }
            
            echo json_encode(["message" => "Updated successfully"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
    } else {
        // --- INSERT ---
        $stmt = $conn->prepare("INSERT INTO inventory (sku, supplier_id, name, category, specs, cost_price, price, stock, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissssdis", $sku, $supplier_id, $name, $category, $specs, $cost_price, $price, $stock, $image_name);
        
        if ($stmt->execute()) {
            // Serials
            if (!empty($serials) && is_array($serials)) {
                 $serialStmt = $conn->prepare("INSERT INTO product_serials (product_id, serial_number, status) VALUES (?, ?, 'Available')");
                 $newId = $stmt->insert_id;
                 foreach ($serials as $sn) {
                     $cleanSN = trim($sn);
                     if($cleanSN) {
                         $serialStmt->bind_param("is", $newId, $cleanSN);
                         $serialStmt->execute();
                     }
                 }
            }

            $log_uid = $_SESSION['user_id'];
            $log_user = $_SESSION['name'] ?? "User $log_uid";
            $log_details = "Added New Product: $name";
            $log_ip = $_SERVER['REMOTE_ADDR'];

            $logStmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, 'Inventory Add', ?, ?)");
            $logStmt->bind_param("isss", $log_uid, $log_user, $log_details, $log_ip);
            $logStmt->execute();

            echo json_encode(["message" => "Item Added successfully"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
    }
    exit;
}

// HARD DELETE (Permanent)
elseif ($method === 'DELETE' && isset($_GET['type']) && $_GET['type'] === 'hard') {
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403); die(json_encode(["error" => "Access Denied"]));
    }

    // 🚨 SQL INJECTION FIX
    $id = intval($_GET['id']);
    $itemQ = $conn->query("SELECT name FROM inventory WHERE id=$id")->fetch_assoc();
    $itemName = $itemQ ? $itemQ['name'] : "Unknown Item";

    try {
        $conn->query("DELETE FROM build_items WHERE product_id = $id");
        $conn->query("DELETE FROM product_serials WHERE product_id = $id");
        
        $stmt = $conn->prepare("DELETE FROM inventory WHERE id=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $log_uid = $_SESSION['user_id'];
            $log_user = $_SESSION['name'] ?? "User $log_uid";
            $log_details = "Permanently Deleted Item ID: $id ($itemName)";
            $log_ip = $_SERVER['REMOTE_ADDR'];

            $logStmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, 'Inventory Hard Delete', ?, ?)");
            $logStmt->bind_param("isss", $log_uid, $log_user, $log_details, $log_ip);
            $logStmt->execute();

            echo json_encode(["message" => "Hard Deleted"]);
        } else {
            throw new Exception($conn->error);
        }
    } catch (Exception $e) {
        if (strpos($e->getMessage(), 'foreign key') !== false) {
            echo json_encode(["error" => "Cannot delete: This item exists in Sales records."]);
        } else {
            error_log("Database Error: " . $conn->error);
            echo json_encode(["error" => "System error. Please contact admin."]);
        }
    }
    exit;
}

// ==========================================
// ACTION: ARCHIVE OR FORCE DELETE ITEM
// ==========================================
if ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $type = isset($_GET['type']) ? $_GET['type'] : 'soft';

    // Get item name for the logs
    $itemQ = $conn->query("SELECT name FROM inventory WHERE id=$id")->fetch_assoc();
    $itemName = $itemQ ? $itemQ['name'] : "Unknown Item";

    if ($type === 'hard') {
        // --- THE NUCLEAR OPTION (PERMANENT DELETE) ---
        if ($_SESSION['role'] !== 'admin') {
            die(json_encode(["error" => "Only Admin can permanently delete items."]));
        }

        $conn->begin_transaction();
        try {
            // 1. Destroy all associated Serial Numbers
            $conn->query("DELETE FROM product_serials WHERE product_id = $id");
            
            // 2. Destroy all Receiving Logs for this item
            $conn->query("DELETE FROM po_receiving WHERE product_id = $id");
            
            // 3. Destroy this item from any pending or completed Purchase Orders
            $conn->query("DELETE FROM po_items WHERE product_id = $id");

            // 4. DESTROY FROM SALES RECORDS (This fixes your current error!)
            $conn->query("DELETE FROM sales_items WHERE product_id = $id"); 
            
            // Note: If your sales table is named something different like 'transaction_items' 
            // or 'order_items', change 'sales_items' to match your actual database table name.

            // 5. Destroy the actual inventory item
            $conn->query("DELETE FROM inventory WHERE id = $id");

            // 6. Log the destruction
            $log_uid = $_SESSION['user_id'];
            $log_user = $_SESSION['name'] ?? "System";
            $log_ip = $_SERVER['REMOTE_ADDR'];
            $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, 'Force Delete', ?, ?)");
            $details = "Permanently wiped Product ID: $id ($itemName) and all associated history.";
            $stmt->bind_param("isss", $log_uid, $log_user, $details, $log_ip);
            $stmt->execute();

            $conn->commit();
            echo json_encode(["message" => "Permanently Deleted!"]);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(["error" => "Force Delete Failed: " . $e->getMessage()]);
        }
        exit;

    } else {
        // --- SOFT DELETE (ARCHIVE) ---
        $stmt = $conn->prepare("UPDATE inventory SET is_archived = 1 WHERE id=?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $log_uid = $_SESSION['user_id'];
            $log_user = $_SESSION['name'] ?? "User $log_uid";
            $log_ip = $_SERVER['REMOTE_ADDR'];
            $logStmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, 'Inventory Archive', ?, ?)");
            $details = "Archived Item ID: $id ($itemName)";
            $logStmt->bind_param("isss", $log_uid, $log_user, $details, $log_ip);
            $logStmt->execute();

            echo json_encode(["message" => "Archived Successfully!"]);
        } else {
            echo json_encode(["error" => "Error archiving item"]);
        }
        exit;
    }
}

// ==========================================
// ACTION: GET SERIALS FOR AN ITEM
// ==========================================
if ($method === 'GET' && $action === 'get_serials') {
    $id = intval($_GET['id']);
    
        $query = $conn->query("SELECT ps.serial_number, ps.status, ps.date_added
                                                     FROM product_serials ps
                                                     JOIN inventory i ON i.id = ps.product_id
                                                     WHERE ps.product_id = $id
                                                         AND (
                                                                 ps.status <> 'Available'
                                                                 OR (
                                                                         i.stock > 0
                                                                         AND (
                                                                                 SELECT COUNT(*)
                                                                                 FROM product_serials ps2
                                                                                 WHERE ps2.product_id = ps.product_id
                                                                                     AND ps2.status = 'Available'
                                                                                       AND ps2.id <= ps.id
                                                                         ) <= i.stock
                                                                 )
                                                         )
                                                     ORDER BY ps.id DESC");
    
    $serials = [];
    while($row = $query->fetch_assoc()) {
        $serials[] = $row;
    }
    echo json_encode($serials);
    exit;
}

$conn->close();
?>