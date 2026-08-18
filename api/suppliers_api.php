<?php
// SECURITY HEADERS
define('ACCESS_ALLOWED', true);
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

// ERROR HANDLING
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

require_once '../config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401); 
    die(json_encode(["error" => "Unauthorized"]));
}

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- HELPER: AUDIT LOG FUNCTION ---
function recordLog($conn, $action, $details) {
    $uid = $_SESSION['user_id'];
    $user = $_SESSION['name'] ?? 'System';
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $uid, $user, $action, $details, $ip);
    $stmt->execute();
}

// ==========================================
// GET SUPPLIERS
// ==========================================
if ($method === 'GET') {
    $is_archived = isset($_GET['archived']) && $_GET['archived'] == '1' ? 1 : 0;
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
    $status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : 'All';
    
    $whereSQL = "WHERE s.is_archived = $is_archived";
    
    if (!empty($search)) {
        $whereSQL .= " AND (s.company_name LIKE '%$search%' OR s.contact_person LIKE '%$search%' OR s.products_supplied LIKE '%$search%')";
    }
    if ($status !== 'All') {
        $whereSQL .= " AND s.status = '$status'";
    }
    
    // Dropdown Mode
    if (isset($_GET['limit']) && $_GET['limit'] == -1) {
        $sql = "SELECT * FROM suppliers s $whereSQL ORDER BY company_name ASC";
        $result = $conn->query($sql);
        
        // ERROR CHECK
        if (!$result) {
            http_response_code(500);
            die(json_encode(["error" => "Dropdown Query Failed: " . $conn->error]));
        }

        $data = [];
        while($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data);
        exit;
    }

    // Pagination
    $limit = 15;
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    $countSql = "SELECT COUNT(*) as total FROM suppliers s $whereSQL";
    $totalResult = $conn->query($countSql);
    
    // ERROR CHECK 1: Prevent crash if count query fails
    if (!$totalResult) {
        http_response_code(500);
        die(json_encode(["error" => "Count Query Failed: " . $conn->error]));
    }
    $totalSuppliers = $totalResult->fetch_assoc()['total'];

    $sql = "SELECT s.*, 
    COALESCE(SUM(poi.ordered_qty * poi.unit_cost), 0) as calculated_spend,
    MAX(po.order_date) as latest_order,
    COALESCE(AVG(DATEDIFF(po.delivered_date, po.order_date)), 0) as avg_lead_time_days
    FROM suppliers s
    LEFT JOIN purchase_orders po ON s.id = po.supplier_id AND po.status = 'Delivered' AND po.is_archived = 0
    LEFT JOIN po_items poi ON po.id = poi.po_id
    $whereSQL
    GROUP BY s.id
    ORDER BY s.id DESC
    LIMIT $limit OFFSET $offset";
    
    $result = $conn->query($sql);
    
    // ERROR CHECK 2: Prevent crash if the main join query fails
    if (!$result) {
        http_response_code(500);
        die(json_encode(["error" => "Main Query Failed: " . $conn->error]));
    }

    $rows = [];
    while($row = $result->fetch_assoc()) {
        $row['total_spend'] = $row['calculated_spend'];
        if ($row['latest_order']) $row['last_order_date'] = explode(" ", $row['latest_order'])[0]; 
        if ($row['avg_lead_time_days'] === null) $row['avg_lead_time_days'] = 0;
        $rows[] = $row;
    }

    echo json_encode(["suppliers" => $rows, "total_suppliers" => $totalSuppliers, "current_page" => $page, "limit" => $limit]);
    exit;
}

// ==========================================
// RESTORE
// ==========================================
elseif ($method === 'POST' && $action === 'restore') {
    if ($_SESSION['role'] === 'sales_manager') { http_response_code(403); die(json_encode(["error" => "Access Denied"])); }
    
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? null;
    
    $nameQ = $conn->query("SELECT company_name FROM suppliers WHERE id=$id")->fetch_assoc();
    $sName = $nameQ['company_name'] ?? "Unknown";

    $stmt = $conn->prepare("UPDATE suppliers SET is_archived = 0 WHERE id=?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        recordLog($conn, "Supplier Restore", "Restored Supplier: $sName (ID: $id)");
        echo json_encode(["message" => "Supplier restored"]);
    } else {
        echo json_encode(["error" => "Error restoring supplier"]);
    }
}

// ==========================================
// CREATE
// ==========================================
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $stmt = $conn->prepare("INSERT INTO suppliers (company_name, contact_person, email, phone, products_supplied, address, status, total_spend, last_order_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Ensure numeric values for spend
    $spend = isset($data['total_spend']) ? $data['total_spend'] : 0;
    
    $stmt->bind_param("sssssssds", 
        $data['company_name'], $data['contact_person'], $data['email'], $data['phone'], 
        $data['products_supplied'], $data['address'], $data['status'], $spend, $data['last_order_date']
    );
    
    if ($stmt->execute()) {
        $newId = $conn->insert_id;
        recordLog($conn, "Supplier Create", "Added New Supplier: {$data['company_name']} (ID: $newId)");
        echo json_encode(["message" => "Supplier added"]);
    } else {
        echo json_encode(["error" => "System error: " . $conn->error]);
    }
}

// ==========================================
// UPDATE
// ==========================================
elseif ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'];

    $oldData = $conn->query("SELECT * FROM suppliers WHERE id = $id")->fetch_assoc();

    $stmt = $conn->prepare("UPDATE suppliers SET company_name=?, contact_person=?, email=?, phone=?, products_supplied=?, address=?, status=? WHERE id=?");
    
    $stmt->bind_param("sssssssi", 
        $data['company_name'], $data['contact_person'], $data['email'], $data['phone'], 
        $data['products_supplied'], $data['address'], $data['status'], $id
    );
    
    if ($stmt->execute()) {
        $changes = [];
        if ($oldData['company_name'] !== $data['company_name']) $changes[] = "Company Name";
        if ($oldData['status'] !== $data['status']) $changes[] = "Status";

        if (!empty($changes)) {
            recordLog($conn, "Supplier Edit", "Updated Supplier #$id: " . implode(", ", $changes));
        }
        echo json_encode(["message" => "Supplier updated"]);
    } else {
        echo json_encode(["error" => "System error: " . $conn->error]);
    }
}

// ==========================================
// DELETE (Archive & Hard)
// ==========================================
elseif ($method === 'DELETE') {
    $id = $_GET['id'];
    $nameQ = $conn->query("SELECT company_name FROM suppliers WHERE id=$id")->fetch_assoc();
    $sName = $nameQ['company_name'] ?? "Unknown";

    if ($action === 'hard') {
        if ($_SESSION['role'] !== 'admin') { http_response_code(403); die(json_encode(["error" => "Access Denied"])); }
        
        try {
            $stmt = $conn->prepare("DELETE FROM suppliers WHERE id=?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                recordLog($conn, "Supplier Hard Delete", "Permanently Deleted Supplier: $sName");
                echo json_encode(["message" => "Supplier hard deleted"]);
            }
        } catch (Exception $e) {
            echo json_encode(["error" => "Cannot delete: Supplier has linked records."]);
        }

    } else {
        if ($_SESSION['role'] === 'sales_manager') { http_response_code(403); die(json_encode(["error" => "Access Denied"])); }
        
        $stmt = $conn->prepare("UPDATE suppliers SET is_archived = 1 WHERE id=?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            recordLog($conn, "Supplier Archive", "Archived Supplier: $sName");
            echo json_encode(["message" => "Supplier archived"]);
        }
    }
}

$conn->close();
?>