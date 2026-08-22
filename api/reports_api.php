<?php
// 1. SETUP & HEADERS
define('ACCESS_ALLOWED', true);
ob_start(); 
error_reporting(E_ALL);
ini_set('display_errors', 0); 

header("Access-Control-Allow-Origin: http://localhost");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");
session_start();

// 2. CSRF CHECK
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT' || $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    if (!isset($_SERVER['HTTP_X_CSRF_TOKEN']) || !isset($_SESSION['csrf_token']) || $_SERVER['HTTP_X_CSRF_TOKEN'] !== $_SESSION['csrf_token']) {
        ob_clean();
        http_response_code(403);
        die(json_encode(["error" => "Security Check Failed: Invalid Token"]));
    }
}

require_once '../config/db_connect.php';
date_default_timezone_set('Asia/Manila');

// 3. AUTH CHECK
if (!isset($_SESSION['user_id'])) {
    ob_clean();
    http_response_code(401); 
    die(json_encode(["error" => "Unauthorized"]));
}

function logAudit($conn, $action, $details) {
    $uid = $_SESSION['user_id'];
    $user = $_SESSION['name'] ?? 'System';
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, username, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $uid, $user, $action, $details, $ip);
    $stmt->execute();
}

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : '';

ob_clean(); 

// --- GET REQUESTS ---
if ($method === 'GET') {

    if ($action === 'inventory_valuation') {
        $category = $conn->real_escape_string($_GET['category'] ?? 'All');
        $categorySql = $category !== 'All' ? " AND i.category = '$category'" : '';
        $rows = [];

        $inventoryQ = $conn->query("SELECT i.id, i.name, i.category, i.stock, i.cost_price, i.price, i.date_added
                                    FROM inventory i
                                    WHERE i.is_archived = 0 AND i.category != 'Service'$categorySql
                                    ORDER BY i.category ASC, i.name ASC");
        if (!$inventoryQ) {
            http_response_code(500);
            echo json_encode(['error' => 'Unable to load inventory valuation data.']);
            exit;
        }

        while ($product = $inventoryQ->fetch_assoc()) {
            $productId = (int) $product['id'];
            $defectiveQty = 0;
            $claimIds = [];
            $claimsQ = $conn->query("SELECT id FROM warranty_claims WHERE product_id = $productId AND status != 'Rejected'");
            if ($claimsQ) {
                while ($claim = $claimsQ->fetch_assoc()) {
                    $claimIds[] = (int) $claim['id'];
                }
                $defectiveQty = count($claimIds);
            }

            $reservedQty = 0;
            $reservedQ = $conn->query("SELECT COALESCE(SUM(bi.quantity), 0) AS reserved_qty
                                       FROM build_items bi
                                       JOIN custom_builds cb ON cb.id = bi.build_id
                                       WHERE bi.product_id = $productId
                                         AND cb.status NOT IN ('Cancelled', 'Completed')");
            if ($reservedQ) {
                $reservedQty = (int) ($reservedQ->fetch_assoc()['reserved_qty'] ?? 0);
            }

            $qtyOnHand = (int) ($product['stock'] ?? 0);
            $unitCost = (float) ($product['cost_price'] ?? 0);
            $unitSellPrice = (float) ($product['price'] ?? 0);
            $reorderLevel = 5;
            $availableQty = $qtyOnHand - $reservedQty - $defectiveQty;
            $assetValue = $qtyOnHand * $unitCost;
            $potentialValue = $availableQty * $unitSellPrice;
            $margin = $potentialValue - ($availableQty * $unitCost);
            $daysInStock = $product['date_added'] ? max(0, (int) floor((time() - strtotime($product['date_added'])) / 86400)) : 0;
            $badges = [];
            if ($defectiveQty > 0) $badges[] = 'DEFECTIVE (' . $defectiveQty . ')';
            if ($reservedQty > 0) $badges[] = 'RESERVED (' . $reservedQty . ')';
            if ($availableQty <= $reorderLevel) $badges[] = 'LOW STOCK';

            $rows[] = [
                'productID' => $productId,
                'productName' => $product['name'],
                'category' => $product['category'],
                'qtyOnHand' => $qtyOnHand,
                'reservedQty' => $reservedQty,
                'defectiveQty' => $defectiveQty,
                'availableSellableQty' => $availableQty,
                'unitCost' => $unitCost,
                'unitSellPrice' => $unitSellPrice,
                'lineTotalAssetValue' => $assetValue,
                'linePotentialSalesValue' => $potentialValue,
                'lineEstimatedGrossMargin' => $margin,
                'daysInStock' => $daysInStock,
                'statusBadges' => $badges,
                'linkedWarrantyClaimIDs' => $claimIds,
                'minReorderLevel' => $reorderLevel
            ];
        }

        echo json_encode(['generated_at' => date('Y-m-d H:i:s'), 'rows' => $rows]);
        exit;
    }

    // Fetch Transaction Details (Used for the Accordion [+] button and Print Receipt)
    if ($action === 'get_transaction_details') {
        $tid = $conn->real_escape_string($_GET['transaction_id']);
        
        $items = [];
        $q = $conn->query("
            SELECT s.*, i.name as inventory_name 
            FROM sales s
            LEFT JOIN inventory i ON s.product_id = i.id
            WHERE s.transaction_id = '$tid'
        ");

        while($r = $q->fetch_assoc()) { 
            if (empty($r['product_name']) || $r['product_name'] == '') {
                $r['product_name'] = $r['inventory_name'];
            }
            if (empty($r['product_name'])) {
                $r['product_name'] = "Service / Custom Item"; 
            }
            $items[] = $r; 
        }

        if (empty($items) && strpos($tid, 'BUILD-') === 0) {
            $buildId = intval(str_replace('BUILD-', '', $tid));
            $fallbackQ = $conn->query("SELECT bi.product_id, i.name AS product_name,
                                              bi.serial_number, bi.quantity,
                                              (bi.price_at_time * bi.quantity) AS total_price,
                                              i.cost_price, cb.payment_method,
                                              cb.date_added AS sale_date, 'Sold' AS status
                                       FROM build_items bi
                                       JOIN inventory i ON i.id = bi.product_id
                                       JOIN custom_builds cb ON cb.id = bi.build_id
                                       WHERE bi.build_id = $buildId AND cb.status = 'Completed'");
            if ($fallbackQ) {
                while ($r = $fallbackQ->fetch_assoc()) {
                    $items[] = $r;
                }
            }
        }

        $client = null;
        if (strpos($tid, 'BUILD-') === 0) {
            $buildId = intval(str_replace('BUILD-', '', $tid));
            $cliQ = $conn->query("
                SELECT c.* FROM custom_builds b 
                JOIN clients c ON b.client_id = c.id 
                WHERE b.id = $buildId
            ");
            if ($cliQ && $cliQ->num_rows > 0) {
                $client = $cliQ->fetch_assoc();
            }
        }

        echo json_encode(['items' => $items, 'client' => $client]);
        exit;
    }

    if ($action === 'get_serials') {
        $id = intval($_GET['id']);
                $query = $conn->query("SELECT ps.serial_number
                                                             FROM product_serials ps
                                                             JOIN inventory i ON i.id = ps.product_id
                                                             WHERE ps.product_id = $id
                                                                 AND ps.status = 'Available'
                                                                 AND i.stock > 0
                                                                 AND NOT EXISTS (
                                                                         SELECT 1
                                                                         FROM build_items bi
                                                                         JOIN custom_builds cb ON cb.id = bi.build_id
                                                                         WHERE bi.serial_number = ps.serial_number
                                                                             AND cb.status NOT IN ('Cancelled', 'Completed')
                                                                 )
                                                                 AND (
                                                                         SELECT COUNT(*)
                                                                         FROM product_serials ps2
                                                                         WHERE ps2.product_id = ps.product_id
                                                                             AND ps2.status = 'Available'
                                                                             AND ps2.id <= ps.id
                                                                             AND NOT EXISTS (
                                                                                     SELECT 1
                                                                                     FROM build_items bi2
                                                                                     JOIN custom_builds cb2 ON cb2.id = bi2.build_id
                                                                                     WHERE bi2.serial_number = ps2.serial_number
                                                                                         AND cb2.status NOT IN ('Cancelled', 'Completed')
                                                                             )
                                                                 ) <= i.stock
                                                             ORDER BY ps.id ASC");
        $serials = [];
        if ($query) { while($row = $query->fetch_assoc()) { $serials[] = $row; } }
        echo json_encode($serials);
        exit;
    }

    if ($action === 'find_by_serial') {
        $sn = $conn->real_escape_string($_GET['sn']);
        $sql = "SELECT i.*, ps.serial_number as scanned_serial 
                FROM product_serials ps 
                JOIN inventory i ON ps.product_id = i.id 
                                WHERE ps.serial_number = '$sn' AND ps.status = 'Available'
                                    AND i.stock > 0
                                    AND NOT EXISTS (
                                            SELECT 1
                                            FROM build_items bi
                                            JOIN custom_builds cb ON cb.id = bi.build_id
                                            WHERE bi.serial_number = ps.serial_number
                                                AND cb.status NOT IN ('Cancelled', 'Completed')
                                    )
                                    AND (
                                            SELECT COUNT(*)
                                            FROM product_serials ps2
                                            WHERE ps2.product_id = ps.product_id
                                                AND ps2.status = 'Available'
                                                AND ps2.id <= ps.id
                                                AND NOT EXISTS (
                                                        SELECT 1
                                                        FROM build_items bi2
                                                        JOIN custom_builds cb2 ON cb2.id = bi2.build_id
                                                        WHERE bi2.serial_number = ps2.serial_number
                                                            AND cb2.status NOT IN ('Cancelled', 'Completed')
                                                )
                                    ) <= i.stock
                LIMIT 1";
        $result = $conn->query($sql);
        $data = $result->fetch_assoc();
        echo json_encode($data ? $data : null);
        exit;
    }

    // --- MAIN REPORT FETCH (GROUPED BY TRANSACTION) ---
    $search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
    $status = isset($_GET['status']) ? $conn->real_escape_string($_GET['status']) : 'All';
    $startDate = isset($_GET['start_date']) ? $conn->real_escape_string($_GET['start_date']) : '';
    $endDate = isset($_GET['end_date']) ? $conn->real_escape_string($_GET['end_date']) : '';

    $whereSQL = "WHERE 1=1";
    if (!empty($search)) { $whereSQL .= " AND (product_name LIKE '%$search%' OR transaction_id LIKE '%$search%' OR payment_method LIKE '%$search%')"; }
    if ($status === 'Sold') { $whereSQL .= " AND status != 'Returned'"; } 
    elseif ($status === 'Returned') { $whereSQL .= " AND status = 'Returned'"; }
    if (!empty($startDate) && !empty($endDate)) { $whereSQL .= " AND sale_date BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'"; }

    // Include completed quotations that were archived without generated sales rows.
    // Existing BUILD-* rows remain authoritative and are not duplicated.
    $salesSource = "(
        SELECT transaction_id, product_id, product_name, serial_number, quantity,
               total_price, cost_price, sale_date, payment_method, status
        FROM sales
        UNION ALL
        SELECT CONCAT('BUILD-', cb.id), bi.product_id, i.name, bi.serial_number,
               bi.quantity, (bi.price_at_time * bi.quantity), i.cost_price,
               cb.date_added, cb.payment_method, 'Sold'
        FROM custom_builds cb
        JOIN build_items bi ON bi.build_id = cb.id
        JOIN inventory i ON i.id = bi.product_id
        WHERE cb.status = 'Completed'
          AND NOT EXISTS (
              SELECT 1 FROM sales existing_sales
              WHERE existing_sales.transaction_id = CONCAT('BUILD-', cb.id)
          )
    ) AS report_sales";

    $limit = 20;
    $page = isset($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    // 🚨 SMART GROUPING: We now group all rows with the same transaction_id!
    $sql = "
        SELECT 
            transaction_id, 
            MAX(sale_date) as sale_date, 
            SUM(total_price) as total_revenue, 
            SUM(cost_price * quantity) as total_cost, 
            MAX(payment_method) as payment_method, 
            MAX(status) as status,
            SUM(quantity) as total_items
        FROM $salesSource
        $whereSQL 
        GROUP BY transaction_id 
        ORDER BY sale_date DESC 
        LIMIT $limit OFFSET $offset
    ";
    
    $result = $conn->query($sql);
    $sales = [];
    while($row = $result->fetch_assoc()) {
        $row['profit'] = $row['total_revenue'] - $row['total_cost'];
        $sales[] = $row;
    }

    // Count DISTINCT transactions for pagination
    $countSql = "SELECT COUNT(DISTINCT transaction_id) as total FROM $salesSource $whereSQL";
    $totalRecords = $conn->query($countSql)->fetch_assoc()['total'];

    // KPI Calculation
    $kpiWhere = $whereSQL . ($status !== 'Returned' ? " AND status != 'Returned'" : "");
    $kpiSql = "SELECT SUM(total_price) as revenue, SUM(cost_price * quantity) as total_cost FROM $salesSource $kpiWhere";
    $kpi = $conn->query($kpiSql)->fetch_assoc();
    
    // Chart Data
    $chartSql = "SELECT DATE(sale_date) as date, SUM(total_price) as rev, SUM(total_price - (cost_price * quantity)) as prof FROM $salesSource $kpiWhere GROUP BY DATE(sale_date) ORDER BY date ASC";
    $chartRes = $conn->query($chartSql);
    $chartLabels = []; $chartRevenue = []; $chartProfit = [];
    while($c = $chartRes->fetch_assoc()) {
        $chartLabels[] = date("M j", strtotime($c['date']));
        $chartRevenue[] = $c['rev'];
        $chartProfit[] = $c['prof'];
    }

    echo json_encode([
        "sales" => $sales,
        "pagination" => [ "current_page" => $page, "total_records" => $totalRecords, "limit" => $limit ],
        "kpi" => [ "revenue" => $kpi['revenue'] ?? 0, "total_cost" => $kpi['total_cost'] ?? 0, "gross_profit" => ($kpi['revenue'] ?? 0) - ($kpi['total_cost'] ?? 0) ],
        "chart" => [ "labels" => $chartLabels, "revenue" => $chartRevenue, "profit" => $chartProfit ]
    ]);
    exit;
}

// --- POST: RECORD SALE (STRICT VALIDATION) ---
elseif ($method === 'POST' && empty($action)) {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input) { die(json_encode(["error" => "Invalid Input"])); }

    $items = $input['items'] ?? [];
    $customDate = !empty($input['custom_date']) ? $input['custom_date'] . " " . date("H:i:s") : date("Y-m-d H:i:s");
    $payMethod = $input['payment_method'] ?? 'Cash';
    $txnId = "TXN-" . date("YmdHis") . "-" . rand(100,999);

    $conn->begin_transaction();
    try {
        $stmtCheck = $conn->prepare("SELECT stock, cost_price, name FROM inventory WHERE id = ? FOR UPDATE");
        $stmtUpdate = $conn->prepare("UPDATE inventory SET stock = stock - ? WHERE id = ?");
        $sql = "INSERT INTO sales (transaction_id, product_id, product_name, serial_number, quantity, total_price, cost_price, payment_method, sale_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Sold')";
        $stmtInsert = $conn->prepare($sql);

        foreach ($items as $item) {
            $prodId = $item['product_id'];
            $qty = $item['quantity'];
            if ($qty <= 0) { throw new Exception("Security Violation: Quantity must be greater than zero."); }
            
            // NEW FIX: Apply the 12% tax directly to the line item total before saving
            $subtotal = floatval($item['total_price']);
            $taxRate = 0.12; // 12% Tax
            $total = $subtotal + ($subtotal * $taxRate); 
            
            $serial = !empty($item['serial_number']) ? trim($item['serial_number']) : null;

            $stmtCheck->bind_param("i", $prodId);
            $stmtCheck->execute();
            $row = $stmtCheck->get_result()->fetch_assoc();
            if (!$row || $row['stock'] < $qty) { throw new Exception("Insufficient stock for " . ($row['name'] ?? "ID:$prodId")); }
            $costPrice = $row['cost_price'];

            if ($serial) {
                $checkStatus = $conn->query("SELECT ps.status, ps.product_id,
                                                    i.stock,
                                                    (
                                                        SELECT COUNT(*)
                                                        FROM product_serials ps2
                                                        WHERE ps2.product_id = ps.product_id
                                                          AND ps2.status = 'Available'
                                                          AND ps2.id <= ps.id
                                                          AND NOT EXISTS (
                                                              SELECT 1
                                                              FROM build_items bi2
                                                              JOIN custom_builds cb2 ON cb2.id = bi2.build_id
                                                              WHERE bi2.serial_number = ps2.serial_number
                                                                AND cb2.status NOT IN ('Cancelled', 'Completed')
                                                          )
                                                    ) AS available_position
                                             FROM product_serials ps
                                             JOIN inventory i ON i.id = ps.product_id
                                             WHERE ps.serial_number = '$serial'
                                             LIMIT 1");
                $statusData = $checkStatus->fetch_assoc();
                if (!$statusData || $statusData['product_id'] != $prodId || $statusData['status'] !== 'Available') {
                    throw new Exception("Cannot sell Serial '$serial'. It is not available for this product.");
                }
                if ((int) $statusData['available_position'] > (int) $statusData['stock']) {
                    throw new Exception("Cannot sell Serial '$serial'. It is outside the current stock quantity.");
                }

                $checkActive = $conn->query("
                    SELECT cb.id FROM build_items bi 
                    JOIN custom_builds cb ON bi.build_id = cb.id 
                    WHERE bi.serial_number = '$serial' AND cb.status NOT IN ('Cancelled', 'Completed')
                ");
                if ($checkActive->num_rows > 0) {
                    $conflictBuild = $checkActive->fetch_assoc()['id'];
                    throw new Exception("Serial '$serial' is reserved for a customer in active Build #$conflictBuild.");
                }
                
                $conn->query("UPDATE product_serials SET status = 'Sold' WHERE serial_number = '$serial'");
            } else {
                $snCountQ = $conn->query("SELECT count(*) as total_s FROM product_serials WHERE product_id = $prodId");
                $totalS = $snCountQ->fetch_assoc()['total_s'];
                
                if ($totalS > 0) {
                    $unreservedQ = $conn->query("
                        SELECT count(*) as safe_stock FROM product_serials 
                        WHERE product_id = $prodId AND status = 'Available'
                        AND serial_number NOT IN (
                            SELECT bi.serial_number FROM build_items bi 
                            JOIN custom_builds cb ON bi.build_id = cb.id 
                            WHERE cb.status NOT IN ('Cancelled', 'Completed') AND bi.serial_number IS NOT NULL
                        )
                    ");
                    $safeStock = $unreservedQ->fetch_assoc()['safe_stock'];
                    
                    if ($safeStock < $qty) {
                        throw new Exception("Cannot sell {$row['name']}. You have {$row['stock']} in stock, but they are reserved for Pending Custom Builds.");
                    }
                    
                    $getSerialsQ = $conn->query("
                        SELECT serial_number FROM product_serials 
                        WHERE product_id = $prodId AND status = 'Available'
                        AND serial_number NOT IN (
                            SELECT bi.serial_number FROM build_items bi 
                            JOIN custom_builds cb ON bi.build_id = cb.id 
                            WHERE cb.status NOT IN ('Cancelled', 'Completed') AND bi.serial_number IS NOT NULL
                        ) LIMIT $qty
                    ");
                    while ($sRow = $getSerialsQ->fetch_assoc()) {
                        $s = $sRow['serial_number'];
                        $conn->query("UPDATE product_serials SET status = 'Sold' WHERE serial_number = '$s'");
                    }
                }
            }

            $stmtUpdate->bind_param("ii", $qty, $prodId);
            $stmtUpdate->execute();

            $stmtInsert->bind_param("sisssidss", $txnId, $prodId, $row['name'], $serial, $qty, $total, $costPrice, $payMethod, $customDate);
            if (!$stmtInsert->execute()) { throw new Exception("Insert Failed: " . $stmtInsert->error); }
        }

        logAudit($conn, "Sale Recorded", "Sale ($payMethod): $txnId");
        $conn->commit();
        echo json_encode(["message" => "Sales Recorded", "transaction_id" => $txnId]);

    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(["error" => "DB Error: " . $e->getMessage()]); 
    }
    exit;
}

// --- VOID SALE (ENTIRE TRANSACTION) ---
elseif ($method === 'DELETE') {
    if ($_SESSION['role'] !== 'admin') { die(json_encode(["error" => "Access Denied"])); }
    $txnId = $conn->real_escape_string($_GET['transaction_id']);
    
    $salesQ = $conn->query("SELECT * FROM sales WHERE transaction_id = '$txnId'");
    if ($salesQ && $salesQ->num_rows > 0) {
        $conn->begin_transaction();
        
        while ($sale = $salesQ->fetch_assoc()) {
            // Restore product stock
            $conn->query("UPDATE inventory SET stock = stock + {$sale['quantity']} WHERE id = {$sale['product_id']}");
            // Restore serial number availability
            if (!empty($sale['serial_number'])) {
                $conn->query("UPDATE product_serials SET status = 'Available' WHERE serial_number = '{$sale['serial_number']}'");
            }
        }
        
        $conn->query("DELETE FROM sales WHERE transaction_id = '$txnId'");
        logAudit($conn, "Sale Voided", "Voided Transaction $txnId");
        $conn->commit();
        echo json_encode(["message" => "Transaction Voided"]);
    } else {
        echo json_encode(["error" => "Transaction not found"]);
    }
    exit;
}

$conn->close();
?>