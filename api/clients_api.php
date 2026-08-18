<?php
// 1. SECURITY HEADERS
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

date_default_timezone_set('Asia/Manila');
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(["error" => "Unauthorized"]));
}

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// ==========================================
// ACTION: GET CLIENTS
// ==========================================
if ($method === 'GET' && $action === 'get_clients') {
    $archived = isset($_GET['archived']) ? 1 : 0;
    
    // --- SEARCH LOGIC ---
    $searchQuery = $_GET['search'] ?? '';
    $filterClause = "";
    if (!empty($searchQuery)) {
        $searchSafe = $conn->real_escape_string($searchQuery);
        $filterClause = " AND (name LIKE '%$searchSafe%' OR company LIKE '%$searchSafe%') ";
    }

    // --- DROPDOWN MODE (Fixes the TypeError) ---
    if (isset($_GET['limit']) && $_GET['limit'] == -1) {
        $sql = "SELECT * FROM clients WHERE is_archived = $archived $filterClause ORDER BY name ASC";
        $result = $conn->query($sql);
        $data = [];
        while($row = $result->fetch_assoc()) $data[] = $row;
        echo json_encode($data); // Returns simple array [ {client}, {client} ]
        exit;
    }

    // --- PAGINATION LOGIC ---
    $limit = 15; 
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    // 1. GET TOTAL COUNT
    $totalResult = $conn->query("SELECT COUNT(*) as total FROM clients WHERE is_archived = $archived $filterClause");
    $totalClients = $totalResult->fetch_assoc()['total'];

    // 2. FETCH PAGINATED CLIENTS
    $sql = "SELECT * FROM clients WHERE is_archived = $archived $filterClause ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $result = $conn->query($sql);
    $data = [];
    while($row = $result->fetch_assoc()) $data[] = $row;
    
    // Returns Object { clients: [...], total_clients: ... }
    echo json_encode([
        "clients" => $data,
        "total_clients" => $totalClients,
        "current_page" => $page,
        "limit" => $limit
    ]);
    exit;
}

// ==========================================
// ACTION: GET HISTORY (For Modal)
// ==========================================
elseif ($method === 'GET' && $action === 'get_history') {
    // ... keep existing code ...
    $clientId = $_GET['id'];
    $sql = "SELECT b.*, GROUP_CONCAT(i.name SEPARATOR ', ') as parts_list FROM custom_builds b LEFT JOIN build_items bi ON b.id = bi.build_id LEFT JOIN inventory i ON bi.product_id = i.id WHERE b.client_id = ? GROUP BY b.id ORDER BY b.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $clientId);
    $stmt->execute();
    $result = $stmt->get_result();
    $history = [];
    while($row = $result->fetch_assoc()) $history[] = $row;
    echo json_encode($history);
}
elseif ($method === 'POST') {
    // ... keep existing POST logic ...
    $input = json_decode(file_get_contents("php://input"), true);
    if (isset($_GET['action']) && $_GET['action'] === 'restore') {
        $id = $input['id'];
        $conn->query("UPDATE clients SET is_archived = 0 WHERE id = $id");
        logSettingsAction($conn, "Client Restore", "Restored Client ID: $id");
        echo json_encode(["message" => "Client Restored"]);
        exit;
    }
    $id = isset($input['id']) ? $input['id'] : null;
    $name = $input['name']; $email = $input['email']; $phone = $input['phone'];
    $company = $input['company']; $address = $input['address']; $notes = isset($input['notes']) ? $input['notes'] : '';

    if ($id) {
        $stmt = $conn->prepare("UPDATE clients SET name=?, email=?, phone=?, company=?, address=?, notes=? WHERE id=?");
        $stmt->bind_param("ssssssi", $name, $email, $phone, $company, $address, $notes, $id);
        if($stmt->execute()) {
             logSettingsAction($conn, "Client Edit", "Updated Client: $name");
             echo json_encode(["message" => "Client Updated"]);
        } else { echo json_encode(["error" => "Error updating"]); }
    } else {
        $stmt = $conn->prepare("INSERT INTO clients (name, email, phone, company, address, notes, date_added, is_archived) VALUES (?, ?, ?, ?, ?, ?, NOW(), 0)");
        $stmt->bind_param("ssssss", $name, $email, $phone, $company, $address, $notes);
        if($stmt->execute()) {
            logSettingsAction($conn, "Client Create", "Added Client: $name");
            echo json_encode(["message" => "Client Added"]);
        } else { echo json_encode(["error" => "Error adding"]); }
    }
}
elseif ($method === 'DELETE') {
    // ... keep existing DELETE logic ...
    $id = $_GET['id'];
    $type = isset($_GET['type']) ? $_GET['type'] : 'soft';
    if ($type === 'hard') {
        if ($_SESSION['role'] !== 'admin') { http_response_code(403); die(json_encode(["error" => "Unauthorized"])); }
        try {
            if($conn->query("DELETE FROM clients WHERE id = $id")) {
                logSettingsAction($conn, "Client Delete", "Deleted Client ID: $id");
                echo json_encode(["message" => "Deleted Permanently"]);
            }
        } catch (Exception $e) { echo json_encode(["error" => "Cannot delete: Client has active orders."]); }
    } else {
        $conn->query("UPDATE clients SET is_archived = 1 WHERE id = $id");
        logSettingsAction($conn, "Client Archive", "Archived Client ID: $id");
        echo json_encode(["message" => "Archived"]);
    }
}
$conn->close();
?>