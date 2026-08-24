<?php
// 1. SETUP & HEADERS
define('ACCESS_ALLOWED', true);
ob_start(); // Prevent PHP from leaking HTML warnings before JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");
session_start();

// 2. CSRF CHECK
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']) {
        ob_clean();
        http_response_code(403);
        die(json_encode(["error" => "Security Check Failed: Invalid Token"]));
    }
}

require_once '../config/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    ob_clean();
    http_response_code(401); 
    die(json_encode(["error" => "Unauthorized"]));
}

function logAction($conn, $action, $details) {
    $uid = $_SESSION['user_id'];
    $user = $_SESSION['name'] ?? 'System';
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $uid, $user, $action, $details, $ip);
    $stmt->execute();
}

// 📧 CENTRALIZED GOOGLE APPS SCRIPT EMAIL FUNCTION 📧
function notifyCustomerStatusChange($conn, $buildId, $clientId, $newStatus, $notes = "") {
    $q = $conn->query("SELECT u.email, c.name FROM clients c LEFT JOIN users u ON c.user_id = u.id WHERE c.id = $clientId LIMIT 1");
    $client = $q->fetch_assoc();
    
    if (!$client || empty($client['email'])) return; 
    
    $to = $client['email'];
    $name = $client['name'];
    $bldRef = "#BLD-" . str_pad($buildId, 4, '0', STR_PAD_LEFT);
    
    $subject = "Update on your PC Build $bldRef";
    $body = "Hello $name,\n\n";
    
    if ($newStatus === 'Pending Approval') {
        $subject = "Action Required: Your PC Build $bldRef is ready for review";
        $body .= "Your requested PC build has been reviewed by our technicians.\n\n"
              . "Please log in to your dashboard to review the final price, labor fee, and staff notes. If everything looks good, click 'Accept & Confirm' to proceed.\n";
    } else if ($newStatus === 'In Progress') {
        $subject = "Great News: PC Build $bldRef is In Progress!";
        $body .= "Our technicians have officially started building your PC! We will notify you once it is completed.\n";
    } else if ($newStatus === 'Completed') {
        $subject = "Ready for Pickup: PC Build $bldRef is Completed!";
        $body .= "Your PC build is completely finished and ready for pickup/delivery.\n";
    } else if ($newStatus === 'Cancelled') {
        $subject = "Notice: PC Build $bldRef has been Cancelled";
        $body .= "Your PC build request has been cancelled.\n";
    } else {
        return; 
    }
    
    if (!empty($notes) && $newStatus !== 'Completed') {
        $cleanNotes = trim(str_replace("🛑 [SYSTEM ALERT: CUSTOMER IGNORED AI COMPATIBILITY WARNING] 🛑", "", $notes));
        if(!empty($cleanNotes)) {
            $body .= "\nStaff Notes regarding this update:\n" . $cleanNotes . "\n";
        }
    }
    
    $body .= "\nThank you,\nPC Project Technology";
    
    $scriptUrl = "https://script.google.com/macros/s/AKfycbyL5rii8fnPUVnq8vp_i8mc8g3T98CR-Ouer-o8bGm2dcOxuABiA4-TKVvbJXj9bVJj/exec";
    $ch = curl_init($scriptUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["email" => $to, "subject" => $subject, "body" => $body]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_exec($ch);
    curl_close($ch);
}

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- GET REQUESTS ---
if ($method === 'GET') {
    if ($action === 'find_by_serial') {
        $sn = $conn->real_escape_string($_GET['sn']);
        
        // 1. Check if it exists and is available
        $sql = "SELECT ps.serial_number, i.id as product_id, i.name 
                FROM product_serials ps 
                JOIN inventory i ON ps.product_id = i.id 
                WHERE ps.serial_number = '$sn' AND ps.status = 'Available' LIMIT 1";
        $result = $conn->query($sql);
        $data = $result->fetch_assoc();
        
        if (!$data) {
            ob_clean();
            die(json_encode(["error" => "Serial Number '$sn' not found or is already Sold/Defective."]));
        }

        // 2. GHOST RESERVATION CHECK: Ensure it isn't sitting in another pending quote
        $excludeSql = "SELECT cb.id FROM build_items bi 
                       JOIN custom_builds cb ON bi.build_id = cb.id 
                       WHERE FIND_IN_SET('$sn', REPLACE(bi.serial_number, ', ', ',')) > 0 
                       AND cb.status NOT IN ('Cancelled', 'Completed')";
        $checkActive = $conn->query($excludeSql);
        
        if ($checkActive->num_rows > 0) {
            $conflict = $checkActive->fetch_assoc()['id'];
            ob_clean();
            die(json_encode(["error" => "Serial '$sn' cannot be scanned! It is already reserved for a customer in active Quotation #$conflict."]));
        }

        ob_clean();
        echo json_encode($data);
        exit;
    }
    
    if ($action === 'get_items') {
        $buildId = intval($_GET['build_id']);
        $stmt = $conn->prepare("SELECT bi.*, i.name, i.sku, i.stock FROM build_items bi JOIN inventory i ON bi.product_id = i.id WHERE bi.build_id = ?");
        $stmt->bind_param("i", $buildId);
        $stmt->execute();
        $res = $stmt->get_result();
        $items = [];
        while($row = $res->fetch_assoc()) $items[] = $row;
        ob_clean();
        echo json_encode($items);
        exit;
    }

    $archived = isset($_GET['archived']) && $_GET['archived'] == '1' ? 1 : 0;
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
    $status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : 'All';
    $limitParam = isset($_GET['limit']) ? intval($_GET['limit']) : 15;
    
    $whereSQL = "WHERE b.is_archived = $archived";
    if (!empty($search)) $whereSQL .= " AND (b.customer_name LIKE '%$search%' OR c.name LIKE '%$search%' OR b.id LIKE '%$search%')"; 
    if ($status !== 'All') $whereSQL .= " AND b.status = '$status'"; 

    $limitSql = "";
    if ($limitParam > 0) {
        $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
        $offset = ($page - 1) * $limitParam;
        $limitSql = "LIMIT $limitParam OFFSET $offset";
    } 

    $sql = "SELECT b.*, c.name as linked_client_name 
            FROM custom_builds b LEFT JOIN clients c ON b.client_id = c.id 
            $whereSQL ORDER BY b.id DESC $limitSql";
            
    $result = $conn->query($sql);
    if (!$result) { ob_clean(); echo json_encode(["error" => $conn->error]); exit; }

    $data = [];
    while($row = $result->fetch_assoc()) {
        $row['display_name'] = !empty($row['linked_client_name']) ? $row['linked_client_name'] : $row['customer_name'];
        $row['status'] = $row['status'] ?? 'Pending';
        $row['build_type'] = $row['build_type'] ?? 'Custom PC';
        $data[] = $row;
    }

    ob_clean();
    if ($limitParam === -1) {
        echo json_encode($data);
    } else {
        $countSql = "SELECT COUNT(*) as total FROM custom_builds b LEFT JOIN clients c ON b.client_id = c.id $whereSQL";
        $totalBuilds = $conn->query($countSql)->fetch_assoc()['total'];
        echo json_encode(["builds" => $data, "total_builds" => $totalBuilds, "current_page" => $page ?? 1, "limit" => $limitParam]);
    }
    exit;
}

// --- POST/PUT REQUESTS (Add, Edit, Restore) ---
elseif ($method === 'POST' || $method === 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);
    
    if ($action === 'restore') {
        $id = intval($input['id']);
        $conn->query("UPDATE custom_builds SET is_archived = 0 WHERE id = $id");
        logAction($conn, "Build Restored", "Restored Quotation ID: $id");
        ob_clean();
        echo json_encode(["message" => "Restored"]);
        exit;
    }

    // ============================================
    // UPDATE STATUS ONLY (THE PART THAT CRASHED)
    // ============================================
    if ($method === 'PUT' && isset($input['status']) && !isset($input['client_id'])) {
        $id = intval($input['id']);
        $status = $input['status'];
        
        // Fetch details before update to send email
        $bInfoQ = $conn->query("SELECT client_id, notes FROM custom_builds WHERE id = $id");
        $bInfo = $bInfoQ->fetch_assoc();
        
        // 🚨 ADDED TRY-CATCH BLOCK HERE 🚨
        $conn->begin_transaction();
        try {
            if ($status === 'Completed') {

// 🚨 ACCOUNTING FIREWALL: Prevent completion if there is an unpaid balance
$balCheckQ = $conn->query("SELECT balance_due FROM custom_builds WHERE id = $id");
$balData = $balCheckQ->fetch_assoc();
if ($balData && $balData['balance_due'] > 0) {
    throw new Exception("Cannot mark as Completed. The customer still has an unpaid balance of ₱" . number_format($balData['balance_due'], 2) . ". Please collect the final payment first.");
}

// 🚨 HARDWARE FIREWALL: Prevent completion if serial numbers are missing
$itemsCheck = $conn->query("SELECT bi.quantity, bi.serial_number, i.name, i.category FROM build_items bi JOIN inventory i ON bi.product_id = i.id WHERE bi.build_id = $id");
while ($itm = $itemsCheck->fetch_assoc()) {
    // Skip services (like "Labor" or "Deep Cleaning") because they don't have barcodes
    if (strcasecmp($itm['category'], 'Service') === 0) continue;

    // Check if they scanned enough serial numbers for the quantity requested
    $scannedCount = empty(trim($itm['serial_number'])) ? 0 : count(explode(',', $itm['serial_number']));
    if ($scannedCount < $itm['quantity']) {
        throw new Exception("Missing Serial Numbers! You need " . $itm['quantity'] . " serial number(s) for " . $itm['name'] . ", but only scanned " . $scannedCount . ".\n\nPlease Edit the build and scan the exact barcodes before completing.");
    }
}
                $stmt = $conn->prepare("UPDATE custom_builds SET status = ?, is_archived = 1 WHERE id = ?");
                if (!$stmt) {
                    throw new Exception("Unable to prepare completed build update: " . $conn->error);
                }
                $stmt->bind_param("si", $status, $id);
                if (!$stmt->execute()) {
                    throw new Exception("Unable to mark build as completed: " . $stmt->error);
                }
        
                $transId = "BUILD-" . $id;
                $conn->query("DELETE FROM sales WHERE transaction_id = '$transId'");
                $itemsQ = $conn->query("SELECT bi.product_id, bi.quantity, bi.price_at_time, bi.serial_number, i.cost_price, i.name FROM build_items bi JOIN inventory i ON bi.product_id = i.id WHERE bi.build_id = $id");
                if (!$itemsQ) {
                    throw new Exception("Unable to load completed build items: " . $conn->error);
                }
                $insertSale = $conn->prepare("INSERT INTO sales (transaction_id, product_id, product_name, serial_number, quantity, total_price, cost_price, sale_date, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, 'Sold')");
                if (!$insertSale) {
                    throw new Exception("Unable to prepare completed sale records: " . $conn->error);
                }
                $buildQ = $conn->query("SELECT payment_method FROM custom_builds WHERE id = $id");
                $payMethod = $buildQ->fetch_assoc()['payment_method'] ?? 'Cash';
        
                while ($item = $itemsQ->fetch_assoc()) {
                     $pId = $item['product_id'];
                     $qty = $item['quantity'];
                     $price = $item['price_at_time'];
                     $cost = $item['cost_price'];
                     $pName = $item['name'];
                     $savedSerials = $item['serial_number']; 
        
                     if (!empty($savedSerials)) {
                        $serialArray = array_map('trim', explode(',', $savedSerials));
                        for ($i = 0; $i < $qty; $i++) {
                            $serial = isset($serialArray[$i]) ? $serialArray[$i] : null;
                            
                            // 🚨 FINAL SAFETY NET: Ensure it wasn't sold to someone else
                            if ($serial) {
                                $snCheck = $conn->query("SELECT status FROM product_serials WHERE serial_number = '$serial'");
                                $snData = $snCheck->fetch_assoc();
                                if ($snData && $snData['status'] === 'Sold') {
                                    throw new Exception("Conflict! Serial Number $serial was already sold. Please edit this build and assign a different serial number before completing.");
                                }
                            }

                            $singleQty = 1;
                            $insertSale->bind_param("sissidds", $transId, $pId, $pName, $serial, $singleQty, $price, $cost, $payMethod);
                            if (!$insertSale->execute()) {
                                throw new Exception("Unable to record completed sale: " . $insertSale->error);
                            }
                            if($serial) $conn->query("UPDATE product_serials SET status='Sold' WHERE serial_number='$serial'");
                        }
                     } else {
                         $serialsQ = $conn->query("SELECT serial_number FROM product_serials WHERE product_id = $pId AND status = 'Available' ORDER BY id ASC LIMIT $qty");
                         $foundSerials = [];
                         while($sRow = $serialsQ->fetch_assoc()) $foundSerials[] = $sRow['serial_number'];
                         for ($i = 0; $i < $qty; $i++) {
                            $serial = isset($foundSerials[$i]) ? $foundSerials[$i] : null;
                            $singleQty = 1;
                            $insertSale->bind_param("sissidds", $transId, $pId, $pName, $serial, $singleQty, $price, $cost, $payMethod);
                            if (!$insertSale->execute()) {
                                throw new Exception("Unable to record completed sale: " . $insertSale->error);
                            }
                            if($serial) $conn->query("UPDATE product_serials SET status='Sold' WHERE serial_number='$serial'");
                         }
                     }
                }
                
                // 📧 Send Notification
                if ($bInfo) notifyCustomerStatusChange($conn, $id, $bInfo['client_id'], $status, $bInfo['notes']);
                
                logAction($conn, "Status Update", "Completed & Archived Build #$id");
                $conn->commit();
                ob_clean();
                echo json_encode(["message" => "Build Completed & Archived!"]);

            } else {
                if ($status === 'Cancelled') {
                    $checkQ = $conn->query("SELECT status FROM custom_builds WHERE id = $id");
                    if ($checkQ->fetch_assoc()['status'] !== 'Cancelled') {
                        $itemsQ = $conn->query("SELECT product_id, quantity FROM build_items WHERE build_id = $id");
                        while($row = $itemsQ->fetch_assoc()) {
                            $conn->query("UPDATE inventory SET stock = stock + {$row['quantity']} WHERE id={$row['product_id']}");
                        }
                    }
                }

                $stmt = $conn->prepare("UPDATE custom_builds SET status = ? WHERE id = ?");
                $stmt->bind_param("si", $status, $id);
                $stmt->execute();
                
                // 📧 Send Notification
                if ($bInfo) notifyCustomerStatusChange($conn, $id, $bInfo['client_id'], $status, $bInfo['notes']);
                
                logAction($conn, "Status Update", "Updated Build #$id to $status");
                $conn->commit();
                ob_clean();
                echo json_encode(["message" => "Status Updated"]);
            }
        } catch (Exception $e) {
            $conn->rollback();
            ob_clean();
            echo json_encode(["error" => $e->getMessage()]);
        }
        exit;
    }

    if ($action === 'pay_balance') {
        $id = intval($input['id']);
        $amountTendered = floatval($input['amount']); // The money the customer handed over
        $method = $input['payment_method'];
        $refNumber = isset($input['reference_number']) ? $conn->real_escape_string($input['reference_number']) : null;

        $q = $conn->query("SELECT * FROM custom_builds WHERE id = $id");
        $build = $q->fetch_assoc();
        if (!$build) { ob_clean(); die(json_encode(["error" => "Build not found"])); }

        $currentBalance = floatval($build['balance_due']);

        // 🧠 SMART MATH: Calculate Payment vs Change
        // If they gave more cash than the balance, we only apply what is owed. The rest is change.
        $paymentApplied = ($amountTendered >= $currentBalance) ? $currentBalance : $amountTendered;
        $change = ($amountTendered > $currentBalance) ? ($amountTendered - $currentBalance) : 0;

        $newPaid = floatval($build['amount_paid']) + $paymentApplied;
        $newBalance = floatval($build['total_price']) - $newPaid;
        
        $payStatus = ($newBalance <= 0) ? 'Paid' : 'Partial';

        // Update the database with the exact breakdown and the Reference Number
        $stmt = $conn->prepare("UPDATE custom_builds SET amount_paid=?, balance_due=?, payment_status=?, payment_method=?, reference_number=? WHERE id=?");
        $stmt->bind_param("ddsssi", $newPaid, $newBalance, $payStatus, $method, $refNumber, $id);
        
        ob_clean();
        if ($stmt->execute()) {
            logAction($conn, "Balance Paid", "Paid ₱" . number_format($paymentApplied, 2) . " on Build #$id. Method: $method");
            
            // Send the complete receipt details back to the frontend
            echo json_encode([
                "status" => "success",
                "message" => "Payment Recorded Successfully!",
                "payment_applied" => $paymentApplied,
                "change" => $change,
                "remaining_balance" => $newBalance,
                "payment_status" => $payStatus
            ]);
        } else {
            echo json_encode(["error" => "Database Error"]);
        }
        exit;
    }

    // ============================================
    // SAVE BUILD LOGIC (CREATE / EDIT)
    // ============================================
    $conn->begin_transaction();
    try {
        $id = isset($input['id']) ? intval($input['id']) : null;
        $clientId = isset($input['client_id']) ? intval($input['client_id']) : null;
        $cName = "";
        
        if (isset($input['new_client']) && !empty($input['new_client'])) {
            $nc = $input['new_client'];
            $stmtClient = $conn->prepare("INSERT INTO clients (name, phone, address, date_added, is_archived) VALUES (?, ?, ?, NOW(), 0)");
            $stmtClient->bind_param("sss", $nc['name'], $nc['contact'], $nc['address']);
            if ($stmtClient->execute()) {
                $clientId = $conn->insert_id;
                $cName = $nc['name'];
            }
        } elseif ($clientId) {
            $cRow = $conn->query("SELECT name FROM clients WHERE id=$clientId")->fetch_assoc();
            if($cRow) $cName = $cRow['name'];
        }

        $tech = $input['technician'];
        $status = $input['status'];
        $notes = $input['notes'];
        $laborFee = isset($input['labor_fee']) ? floatval($input['labor_fee']) : 0.00;
        $amountPaid = isset($input['amount_paid']) ? floatval($input['amount_paid']) : 0.00;
        $balanceDue = isset($input['balance_due']) ? floatval($input['balance_due']) : 0.00;
        $payStatus = isset($input['payment_status']) ? $input['payment_status'] : 'Unpaid';
        $payMethod = isset($input['payment_method']) ? $input['payment_method'] : 'Cash';
        $parts = $input['parts'] ?? [];

        $partsTotal = 0;
        foreach($parts as $p) $partsTotal += ($p['price'] * $p['qty']);
        $grandTotal = $partsTotal + $laborFee; 

        if ($method === 'POST') {
            $stmt = $conn->prepare("INSERT INTO custom_builds (client_id, customer_name, technician, total_price, labor_fee, amount_paid, balance_due, payment_status, payment_method, status, notes, date_added, is_archived) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 0)");
            $stmt->bind_param("issddddssss", $clientId, $cName, $tech, $grandTotal, $laborFee, $amountPaid, $balanceDue, $payStatus, $payMethod, $status, $notes);
            $stmt->execute();
            $id = $conn->insert_id;
            logAction($conn, "Build Created", "New Quotation #$id");
        } else {
            $stmt = $conn->prepare("UPDATE custom_builds SET client_id=?, customer_name=?, technician=?, total_price=?, labor_fee=?, amount_paid=?, balance_due=?, payment_status=?, payment_method=?, status=?, notes=? WHERE id=?");
            $stmt->bind_param("issddddssssi", $clientId, $cName, $tech, $grandTotal, $laborFee, $amountPaid, $balanceDue, $payStatus, $payMethod, $status, $notes, $id);
            $stmt->execute();
            
            $oldQ = $conn->query("SELECT product_id, quantity FROM build_items WHERE build_id=$id");
            while($r=$oldQ->fetch_assoc()) $conn->query("UPDATE inventory SET stock = stock + {$r['quantity']} WHERE id={$r['product_id']}");
            $conn->query("DELETE FROM build_items WHERE build_id=$id");
            logAction($conn, "Build Edited", "Updated Quotation #$id");
        }

        $iStmt = $conn->prepare("INSERT INTO build_items (build_id, product_id, quantity, serial_number, price_at_time) VALUES (?, ?, ?, ?, ?)");
        foreach($parts as $p) {
            $serial = isset($p['serial']) ? trim($p['serial']) : ''; 
            
            // 🚨 STRICT VALIDATION: Check if serial is already in use
            if (!empty($serial)) {
                $checkStatus = $conn->query("SELECT status FROM product_serials WHERE serial_number = '$serial'");
                $statusData = $checkStatus->fetch_assoc();
                if ($statusData && $statusData['status'] !== 'Available') {
                    throw new Exception("Cannot use Serial '$serial'. It is currently marked as " . $statusData['status'] . ".");
                }

                $excludeSql = $id ? "AND cb.id != $id" : "";
                $checkActive = $conn->query("SELECT cb.id FROM build_items bi JOIN custom_builds cb ON bi.build_id = cb.id WHERE bi.serial_number = '$serial' AND cb.status NOT IN ('Cancelled', 'Completed') $excludeSql");
                if ($checkActive->num_rows > 0) {
                    $conflictBuild = $checkActive->fetch_assoc()['id'];
                    throw new Exception("Serial '$serial' cannot be used. It is currently reserved in active Build #$conflictBuild.");
                }
            }

            $iStmt->bind_param("iiisd", $id, $p['product_id'], $p['qty'], $serial, $p['price']);
            $iStmt->execute();
            $conn->query("UPDATE inventory SET stock = stock - {$p['qty']} WHERE id={$p['product_id']}");
        }

        $conn->commit();

        // 📧 Email the customer
        if ($clientId) {
            notifyCustomerStatusChange($conn, $id, $clientId, $status, $notes);
        }

        ob_clean();
        echo json_encode(["message" => "Saved Successfully"]);
    } catch(Exception $e) {
        $conn->rollback();
        ob_clean();
        echo json_encode(["error" => $e->getMessage()]);
    }
}

elseif ($method === 'DELETE') {
    $id = intval($_GET['id']);
    $type = $_GET['type'] ?? 'soft';
    
    if ($type === 'hard') {
        if ($_SESSION['role'] !== 'admin') { ob_clean(); die(json_encode(["error" => "Unauthorized"])); }
        $conn->query("DELETE FROM build_items WHERE build_id=$id"); 
        $conn->query("DELETE FROM custom_builds WHERE id=$id");
        logAction($conn, "Build Deleted", "Permanently Deleted ID: $id");
        ob_clean();
        echo json_encode(["message" => "Deleted"]);
    } else {
        $conn->query("UPDATE custom_builds SET is_archived = 1 WHERE id=$id");
        logAction($conn, "Build Archived", "Archived ID: $id");
        ob_clean();
        echo json_encode(["message" => "Archived"]);
    }
}
$conn->close();
?>