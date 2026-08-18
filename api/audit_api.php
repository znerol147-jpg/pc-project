<?php
// SECURITY HEADERS
define('ACCESS_ALLOWED', true);
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");
session_start();

// --- CSRF PROTECTION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']) {
        http_response_code(403);
        die(json_encode(["error" => "Security Check Failed: Invalid CSRF Token"]));
    }
}

require_once '../config/db_connect.php';

// Security: Only Admins should see the Audit Log
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    die(json_encode(["error" => "Unauthorized"]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    
    // 1. GET PARAMETERS
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 15; 
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;
    
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
    $actionFilter = isset($_GET['action']) ? $conn->real_escape_string($_GET['action']) : 'All';

    // 2. BUILD SEARCH QUERY
    $whereSQL = "WHERE 1=1";
    
    if (!empty($search)) {
        // Deep Search: Checks Username, Details, OR IP Address
        $whereSQL .= " AND (username LIKE '%$search%' OR details LIKE '%$search%' OR ip_address LIKE '%$search%')"; 
    }
    
    if ($actionFilter !== 'All') {
        // Specific Action Filter
        // We use LIKE here just in case (e.g. "User Login" matches "Login")
        $whereSQL .= " AND action LIKE '%$actionFilter%'";
    }

    // 3. GET TOTAL COUNT (With Filters Applied)
    $countSql = "SELECT COUNT(*) as total FROM audit_logs $whereSQL";
    $totalResult = $conn->query($countSql);
    $totalLogs = $totalResult->fetch_assoc()['total'];
    
    // 4. FETCH DATA (With Filters + Pagination)
    $sql = "SELECT * FROM audit_logs $whereSQL ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = $conn->query($sql);
    
    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    // Return filtered data
    echo json_encode([
        "logs" => $data,
        "total_logs" => $totalLogs,
        "current_page" => $page,
        "limit" => $limit
    ]);
}

$conn->close();
?>