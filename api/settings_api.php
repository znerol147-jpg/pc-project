<?php
define('ACCESS_ALLOWED', true);

// 1. START OUTPUT BUFFERING
ob_start(); 

// 2. ERROR HANDLING
error_reporting(E_ALL);
ini_set('display_errors', 0);

// 3. HEADERS
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");
session_start();

// 4. CLEAN BUFFER
ob_clean(); 

// 5. CSRF PROTECTION
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']) {
        http_response_code(403);
        die(json_encode(["error" => "Security Check Failed: Invalid Token"]));
    }
}

// 6. DB CONNECTION
require_once '../config/db_connect.php';
date_default_timezone_set('Asia/Manila');

// 7. AUTH CHECK
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(["error" => "Unauthorized"]));
}

// 8. LOGGING HELPER (WAS MISSING)
function logSettingsAction($conn, $action, $details) {
    $uid = $_SESSION['user_id'];
    $user = $_SESSION['name'] ?? 'System';
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $uid, $user, $action, $details, $ip);
    $stmt->execute();
}

// TRACK ACTIVITY
$uid = $_SESSION['user_id'];
$conn->query("UPDATE users SET last_active = NOW() WHERE id = $uid");

function isStrongPassword($password) {
    if (strlen($password) < 8) return "Password must be 8+ chars.";
    if (!preg_match("#[0-9]+#", $password)) return "Password needs a number.";
    return true; // Simplified for ease of use
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$method = $_SERVER['REQUEST_METHOD'];
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// --- USER MANAGEMENT ---
if ($action === 'get_users' && $method === 'GET') {
    if ($role !== 'admin') { echo json_encode([]); exit; }
    
    $sql = "SELECT id, full_name, username, email, role, status, last_active, 
            CASE WHEN last_active >= NOW() - INTERVAL 5 MINUTE THEN 1 ELSE 0 END as is_online_status 
            FROM users ORDER BY id ASC";
    $result = $conn->query($sql);
    $users = [];
    while($row = $result->fetch_assoc()) {
        $row['is_online'] = ($row['is_online_status'] == 1);
        $row['last_active'] = (!empty($row['last_active']) && $row['last_active'] != '0000-00-00 00:00:00') 
            ? date("M j, Y g:i a", strtotime($row['last_active'])) 
            : "Never";
        $users[] = $row;
    }
    echo json_encode($users);
    exit;
}

if ($action === 'save_user' && $method === 'POST') {
    if ($role !== 'admin') die(json_encode(["error" => "Access Denied"]));
    $data = json_decode(file_get_contents("php://input"), true);
    
    if (empty($data['id']) || !empty($data['password'])) {
        $check = isStrongPassword($data['password']);
        if ($check !== true) die(json_encode(["error" => $check]));
    }

    if (!empty($data['id'])) {
        // UPDATE
        $userId = intval($data['id']);
        if (!empty($data['password'])) {
            $hash = password_hash($data['password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET full_name=?, username=?, email=?, role=?, status=?, password=? WHERE id=?");
            $stmt->bind_param("ssssssi", $data['full_name'], $data['username'], $data['email'], $data['role'], $data['status'], $hash, $userId);
        } else {
            $stmt = $conn->prepare("UPDATE users SET full_name=?, username=?, email=?, role=?, status=? WHERE id=?");
            $stmt->bind_param("sssssi", $data['full_name'], $data['username'], $data['email'], $data['role'], $data['status'], $userId);
        }

        if ($stmt->execute()) {
            logSettingsAction($conn, "User Edit", "Updated User ID: $userId");
            echo json_encode(["message" => "User updated successfully"]);
        } else {
            echo json_encode(["error" => "Database Error: " . $conn->error]);
        }
    } else {
        // CREATE
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, role, status, password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $data['full_name'], $data['username'], $data['email'], $data['role'], $data['status'], $hash);
        
        if ($stmt->execute()) {
            logSettingsAction($conn, "User Create", "Created User: " . $data['username']);
            echo json_encode(["message" => "User created successfully"]);
        } else {
            echo json_encode(["error" => "Database Error: " . $conn->error]);
        }
    }
    exit;
}

if ($action === 'delete_user' && $method === 'DELETE') {
    if ($role !== 'admin') die(json_encode(["error" => "Access Denied"]));
    $id = $_GET['id'];
    if ($id == $_SESSION['user_id']) die(json_encode(["error" => "Cannot delete yourself"]));
    
    $conn->query("DELETE FROM users WHERE id=$id");
    logSettingsAction($conn, "User Deleted", "Deleted User ID: $id");
    
    echo json_encode(["message" => "User deleted"]);
    exit;
}

// --- COMPANY SETTINGS ---
if ($action === 'get_settings' && $method === 'GET') {
    if ($role !== 'admin') { echo json_encode(["error" => "Access Denied"]); exit; }
    $result = $conn->query("SELECT * FROM system_settings WHERE id = 1");
    if ($result && $result->num_rows > 0) {
        echo json_encode($result->fetch_assoc());
    } else {
        echo json_encode(["company_name" => "PC Project", "currency_symbol" => "₱", "low_stock_threshold" => 5]);
    }
    exit;
}

if ($action === 'save_settings' && $method === 'POST') {
    if ($role !== 'admin') die(json_encode(["error" => "Access Denied"]));
    $data = json_decode(file_get_contents("php://input"), true);
    
    $stmt = $conn->prepare("UPDATE system_settings SET company_name=?, company_address=?, company_phone=?, company_email=?, currency_symbol=?, tax_rate=?, low_stock_threshold=? WHERE id=1");
    $stmt->bind_param("sssssdi", $data['company_name'], $data['company_address'], $data['company_phone'], $data['company_email'], $data['currency_symbol'], $data['tax_rate'], $data['low_stock_threshold']);
    
    if ($stmt->execute()) {
        logSettingsAction($conn, "Settings Update", "Updated System Settings");
        echo json_encode(["message" => "Settings Saved"]);
    } else {
        echo json_encode(["error" => "Save Failed"]);
    }
    exit;
}

// --- RESET & PASSWORD ---
if ($action === 'reset_sales' && $method === 'POST') {
    if ($role !== 'admin') die(json_encode(["error" => "Access Denied"]));
    $conn->query("SET FOREIGN_KEY_CHECKS = 0");
    $conn->query("TRUNCATE TABLE sales");
    $conn->query("TRUNCATE TABLE custom_builds");
    $conn->query("TRUNCATE TABLE build_items");
    $conn->query("TRUNCATE TABLE purchase_orders");
    $conn->query("TRUNCATE TABLE returns");
    $conn->query("SET FOREIGN_KEY_CHECKS = 1");
    logSettingsAction($conn, "System Reset", "Factory Reset Sales Data");
    echo json_encode(["message" => "System Reset Complete."]);
    exit;
}

if ($action === 'change_password' && $method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $uid = $_SESSION['user_id'];
    
    $res = $conn->query("SELECT password FROM users WHERE id = $uid");
    $row = $res->fetch_assoc();

    if (password_verify($data['current_password'], $row['password'])) {
        $hash = password_hash($data['new_password'], PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password = '$hash' WHERE id = $uid");
        logSettingsAction($conn, "Password Change", "User changed own password");
        echo json_encode(["status" => "success", "message" => "Password Updated"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Incorrect Current Password"]);
    }
    exit;
}

// --- PROFILE ---
if ($action === 'get_profile' && $method === 'GET') {
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT full_name, email, avatar FROM users WHERE id = ?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    echo json_encode($stmt->get_result()->fetch_assoc());
    exit;
}

if ($action === 'update_profile' && $method === 'POST') {
    $uid = $_SESSION['user_id'];
    $name = $_POST['full_name'];
    $avatar_name = null;

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $target_dir = "../assets/uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $avatar_name = "user_" . $uid . "_" . time() . "." . $ext;
            move_uploaded_file($_FILES['avatar']['tmp_name'], $target_dir . $avatar_name);
        }
    }

    if ($avatar_name) {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, avatar = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $avatar_name, $uid);
        $_SESSION['avatar'] = $avatar_name;
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $uid);
    }

    if ($stmt->execute()) {
        $_SESSION['name'] = $name;
        logSettingsAction($conn, "Profile Update", "Updated Profile Info");
        echo json_encode(["message" => "Profile Updated!", "avatar" => $avatar_name]);
    } else {
        echo json_encode(["error" => "Database Error"]);
    }
    exit;
}

$conn->close();
?>