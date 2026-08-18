<?php
define('ACCESS_ALLOWED', true);
header("Content-Type: application/json");
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    die(json_encode(["error" => "Unauthorized"]));
}

require_once '../config/db_connect.php';

// Fetch only safe columns. Notice we DO NOT select cost_price.
// We only check if stock > 0 to say "In Stock" or "Out of Stock".
$sql = "SELECT id, name, category, specs, price, image, (stock > 0) as in_stock 
        FROM inventory 
        WHERE is_archived = 0 AND category != 'Service' 
        ORDER BY category ASC, name ASC";

$result = $conn->query($sql);
$catalog = [];

while ($row = $result->fetch_assoc()) {
    $catalog[] = $row;
}

echo json_encode($catalog);
$conn->close();
?>