<?php
define('ACCESS_ALLOWED', true);

// 1. START OUTPUT BUFFERING (Catches hidden HTML warnings)
ob_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 0); // Disable HTML error output

session_start();
header("Content-Type: application/json");

require_once '../config/db_connect.php';

// 2. CLEAN BUFFER BEFORE SENDING JSON
ob_clean(); 

// SECURITY: CSRF Token Check
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']) {
        die(json_encode(['status' => 'error', 'message' => 'Security token missing or invalid.']));
    }
}

// SECURITY: Ensure ONLY logged-in customers can access this
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    die(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
}

$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

// --- AVATAR UPLOAD LOGIC ---
if ($action === 'update_avatar') {
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        die(json_encode(['status' => 'error', 'message' => 'No file uploaded or upload error.']));
    }

    $file = $_FILES['avatar'];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 2 * 1024 * 1024; // 2MB Limit

    if (!in_array($file['type'], $allowedTypes)) {
        die(json_encode(['status' => 'error', 'message' => 'Invalid file type. Only JPG or PNG allowed.']));
    }

    if ($file['size'] > $maxSize) {
        die(json_encode(['status' => 'error', 'message' => 'File size exceeds 2MB limit.']));
    }

    // Create a unique filename
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = 'customer_' . $userId . '_' . time() . '.' . $ext;
    
    // Ensure the uploads directory exists
    $uploadDir = '../assets/uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $uploadPath = $uploadDir . $newName;

    // Move the file to your uploads folder
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        
        // Update the 'users' table
        $stmt = $conn->prepare("UPDATE users SET avatar = ? WHERE id = ?");
        $stmt->bind_param("si", $newName, $userId);
        
        if ($stmt->execute()) {
            // Update the live session so the image changes immediately
            $_SESSION['avatar'] = $newName;
            echo json_encode(['status' => 'success', 'new_avatar' => $newName]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed: ' . $conn->error]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to move uploaded file. Check folder permissions.']);
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid Action']);
exit;
?>