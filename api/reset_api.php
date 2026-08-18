<?php
define('ACCESS_ALLOWED', true);
header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

require_once '../config/db_connect.php';
date_default_timezone_set('Asia/Manila');

// --- ADDED: Missing Helper Function ---
function isStrongPassword($password) {
    if (strlen($password) < 8) return "Password must be 8+ chars.";
    if (!preg_match("#[0-9]+#", $password)) return "Password needs a number.";
    if (!preg_match("#[A-Z]+#", $password)) return "Password needs an uppercase letter.";
    return true;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

// 1. REQUEST RESET LINK
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'request') {
    $input = json_decode(file_get_contents("php://input"), true);
    $email = $input['email'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        // For security, don't say "Email not found". Just say sent.
        echo json_encode(["status" => "success", "message" => "A reset link has been sent."]);
        exit;
    }

    // Generate Token
    $token = bin2hex(random_bytes(32));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    // Save Token
    $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $token, $expiry);
    
    if ($stmt->execute()) {
        $resetLink = "../reset_password.php?token=" . $token;

        // --- LOCALHOST TESTING: Save link to a file instead of emailing ---
        $logMessage = "To: $email\nLink: $resetLink\n----------------\n";
        file_put_contents("email_log.txt", $logMessage, FILE_APPEND);
        // -----------------------------------------------------------------

        // --- REAL SERVER CODE (Uncomment below when live) ---
        // mail($email, "Password Reset Request", "Click here to reset: " . $resetLink);
        
        echo json_encode(["status" => "success", "message" => "Reset link generated! Check email_log.txt for the link."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database Error"]);
    }
}

// 2. DO THE RESET
elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'reset') {
    $input = json_decode(file_get_contents("php://input"), true);
    $token = $input['token'];
    $newPass = $input['password'];

    $check = isStrongPassword($newPass);
if ($check !== true) {
    echo json_encode(["status" => "error", "message" => $check]);
    exit;
}

    // Validate Token
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $email = $row['email'];
        $newHash = password_hash($newPass, PASSWORD_DEFAULT);

        // Update User Password
        $upd = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $upd->bind_param("ss", $newHash, $email);
        
        if ($upd->execute()) {
            // Delete used token
            $conn->query("DELETE FROM password_resets WHERE email = '$email'");
            echo json_encode(["status" => "success", "message" => "Password changed successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update password."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid or expired token."]);
    }
}
?>