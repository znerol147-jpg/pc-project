<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Hide HTML errors

define('ACCESS_ALLOWED', true);
header("Content-Type: application/json");

if (file_exists('../config/db_connect.php')) {
    require_once '../config/db_connect.php';
} else {
    die(json_encode(["status" => "error", "message" => "Database config not found."]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents("php://input");
    $data = json_decode($input, true);

    if (!$data) {
        die(json_encode(["status" => "error", "message" => "Invalid data received."]));
    }

    $fullName = $conn->real_escape_string(trim($data['full_name']));
    $username = $conn->real_escape_string(trim($data['username']));
    $email = $conn->real_escape_string(trim($data['email']));
    $phone = $conn->real_escape_string(trim($data['phone']));
    $address = $conn->real_escape_string(trim($data['address']));
    $password = $data['password'];

    // 1. Basic Validation
    if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        die(json_encode(["status" => "error", "message" => "All fields are required."]));
    }

    if (strlen($password) < 6) {
        die(json_encode(["status" => "error", "message" => "Password must be at least 6 characters."]));
    }

    // 2. Check if username or email already exists
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows > 0) {
        die(json_encode(["status" => "error", "message" => "Username or Email already taken."]));
    }

    // 3. Hash Password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $role = 'customer';
    $status = 'Active';

    // 4. Begin Transaction (Ensure both User and Client are created together)
    $conn->begin_transaction();

    try {
        // A. Insert into users table
        $stmtUser = $conn->prepare("INSERT INTO users (full_name, username, email, password, role, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtUser->bind_param("ssssss", $fullName, $username, $email, $hashedPassword, $role, $status);
        
        if (!$stmtUser->execute()) {
            throw new Exception("Failed to create user account.");
        }
        
        $newUserId = $conn->insert_id; // Get the ID of the new user

        // B. Insert into clients table
        $stmtClient = $conn->prepare("INSERT INTO clients (user_id, name, email, phone, address, date_added, is_archived) VALUES (?, ?, ?, ?, ?, NOW(), 0)");
        $stmtClient->bind_param("issss", $newUserId, $fullName, $email, $phone, $address);
        
        if (!$stmtClient->execute()) {
            throw new Exception("Failed to create client profile.");
        }

        // Commit everything if successful
        $conn->commit();
        echo json_encode(["status" => "success", "message" => "Registration successful"]);

    } catch (Exception $e) {
        // Rollback if something failed
        $conn->rollback();
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}

$conn->close();
?>