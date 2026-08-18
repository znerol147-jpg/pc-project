<?php
// 1. ENABLE ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. DEFINE ACCESS
define('ACCESS_ALLOWED', true);

// 3. START BUFFER & SESSION
ob_start();
session_start();

// 4. INCLUDE DATABASE
if (file_exists('config/db_connect.php')) {
    require_once 'config/db_connect.php';
} else {
    die(json_encode(["status" => "error", "message" => "Database config not found."]));
}

// 5. CHECK CONNECTION
if (!isset($conn) || $conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database Connection Failed"]));
}

// 6. HANDLE LOGIN POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    ob_clean();
    header("Content-Type: application/json");

    $input = file_get_contents("php://input");
    $data = json_decode($input, true);
    
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    $user_captcha = $data['captcha'] ?? ''; // Grab the user's answer

    // 🚨 1. CAPTCHA VALIDATION 🚨
    if (!isset($_SESSION['captcha_answer']) || $user_captcha != $_SESSION['captcha_answer']) {
        echo json_encode(["status" => "error", "message" => "Incorrect Security check answer. Please try again."]);
        exit;
    }

    // 🚨 2. FIELD VALIDATION 🚨
    if (!$username || !$password) {
        echo json_encode(["status" => "error", "message" => "Please enter both fields"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, password, role, full_name, avatar, locked_until, login_attempts FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // Check Lock
        if ($user['locked_until'] && new DateTime($user['locked_until']) > new DateTime()) {
            echo json_encode(["status" => "error", "message" => "Account locked. Try again later."]);
            exit;
        }

        // Verify Password
        if (password_verify($password, $user['password'])) {
            // Success: Set Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['full_name'];
            $_SESSION['avatar'] = $user['avatar'];
            
            // Clear the CAPTCHA so it can't be reused by a bot
            unset($_SESSION['captcha_answer']);
            
            // Reset attempts
            $conn->query("UPDATE users SET login_attempts = 0, locked_until = NULL WHERE id = " . $user['id']);

            // Audit Log
            $log_action = "User Login";
            $log_details = "User logged in successfully.";
            $log_ip = $_SERVER['REMOTE_ADDR'];
            $log_stmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
            if ($log_stmt) {
                $log_stmt->bind_param("issss", $user['id'], $user['username'], $log_action, $log_details, $log_ip);
                $log_stmt->execute();
                $log_stmt->close();
            }

            echo json_encode(["status" => "success", "user" => $user]);
            exit;
        } else {
            // Fail
            $attempts = $user['login_attempts'] + 1;
            if ($attempts >= 5) {
                $lock = date("Y-m-d H:i:s", strtotime("+15 minutes"));
                $conn->query("UPDATE users SET login_attempts = $attempts, locked_until = '$lock' WHERE id = " . $user['id']);
                echo json_encode(["status" => "error", "message" => "Account locked due to too many attempts."]);
            } else {
                $conn->query("UPDATE users SET login_attempts = $attempts WHERE id = " . $user['id']);
                echo json_encode(["status" => "error", "message" => "Invalid Password. Attempts left: " . (5 - $attempts)]);
            }
            exit;
        }
    } else {
        echo json_encode(["status" => "error", "message" => "User not found"]);
        exit;
    }
}
?>