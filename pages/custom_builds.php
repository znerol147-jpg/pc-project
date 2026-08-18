<?php 
session_start();
define('ACCESS_ALLOWED', true); 

if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

// PERMISSIONS: Admin and Sales Only
$allowed_roles = ['admin', 'sales_associate', 'sales_manager'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: dashboard.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Project - Quotations</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=2"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <script>
        const CURRENT_USER_ROLE = "<?php echo isset($_SESSION['role']) ? $_SESSION['role'] : 'staff'; ?>";
        const CSRF_TOKEN = "<?php echo $csrf_token; ?>";
    </script>
    <style>
        .picker-container { display: flex; height: 500px; gap: 20px; }
        .picker-sidebar { width: 200px; border-right: 1px solid #e0e0e0; display: flex; flex-direction: column; gap: 5px; overflow-y: auto; }
        .picker-cat { padding: 10px 15px; cursor: pointer; border-radius: 8px; font-weight: 500; color: #707eae; transition: 0.2s; }
        .picker-cat:hover { background: #f4f7fe; color: #476eef; }
        .picker-cat.active { background: #476eef; color: white; }
        
        .picker-cat.service-cat { color: #2b3674; font-weight: 700; margin-top: 10px; border: 1px dashed #a3aed0; }
        .picker-cat.service-cat:hover, .picker-cat.service-cat.active { background: #2b3674; color: white; border-color: #2b3674; }

        .picker-grid { flex: 1; display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); grid-auto-rows: 220px; gap: 15px; overflow-y: auto; padding-right: 5px; }
        
        .part-card { border: 1px solid #eee; border-radius: 12px; overflow: hidden; position: relative; cursor: pointer; transition: 0.2s; background: white; }
        .part-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-color: #476eef; }
        .part-img { width: 100%; height: 140px; object-fit: cover; background: #f9f9f9; }
        .part-info { padding: 10px; }
        .part-name { font-size: 13px; font-weight: 700; color: #2b3674; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 4px; }
        .part-price { font-size: 14px; color: #476eef; font-weight: 800; }
        .part-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(30, 30, 40, 0.95); opacity: 0; transition: 0.2s; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 15px; text-align: center; color: white; pointer-events: none; }
        .part-card:hover .part-overlay { opacity: 1; }
        .overlay-stock { margin-top: 10px; font-size: 12px; font-weight: 700; color: #05cd99; }
        .overlay-stock.out-of-stock { color: #ff4757; }

        .service-card { border: 2px solid #e0e0e0; border-radius: 12px; background: white; display: flex; flex-direction: column; justify-content: space-between; padding: 15px; cursor: pointer; transition: 0.2s; position: relative; height: 150px; }
        .service-card:hover { border-color: #476eef; box-shadow: 0 5px 15px rgba(71, 110, 239, 0.15); }
        .service-title { font-size: 16px; font-weight: 700; color: #2b3674; line-height: 1.3; }
        .service-price { font-size: 18px; font-weight: 800; color: #476eef; margin-top: auto; }
        
        .service-controls { position: absolute; top: 10px; right: 10px; display: flex; gap: 5px; opacity: 0; transition: 0.2s; }
        .service-card:hover .service-controls { opacity: 1; }
        .svc-btn { width: 25px; height: 25px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; cursor: pointer; color: white; border: none; }
        .svc-edit { background: #476eef; }
        .svc-del { background: #ee5d50; }

        .add-service-card { border: 2px dashed #a3aed0; border-radius: 12px; background: #f8f9fc; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s; height: 150px; }
        .add-service-card:hover { background: #e0e7ff; border-color: #476eef; }
        .add-service-icon { font-size: 40px; color: #a3aed0; }
        .add-service-card:hover .add-service-icon { color: #476eef; }

        .client-search-container { position: relative; width: 100%; }
        .client-input { width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-weight: 600; color: #2b3674; }
        .client-input:focus { border-color: #476eef; outline: none; }
        .client-dropdown { position: absolute; top: 100%; left: 0; width: 100%; max-height: 200px; overflow-y: auto; background: white; border: 1px solid #e0e0e0; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); z-index: 100; display: none; margin-top: 5px; }
        .client-option { padding: 10px 15px; cursor: pointer; transition: 0.1s; font-size: 14px; color: #2b3674; border-bottom: 1px solid #f4f7fe; }
        .client-option:hover { background: #f4f7fe; color: #476eef; }
        .client-option small { display: block; color: #a3aed0; font-size: 11px; }

        .modal-large { max-width: 900px; width: 90%; }
        .client-toggle-btn { background: #e0e7ff; color: #476eef; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; margin-left: 5px; }
        .client-toggle-btn:hover { background: #476eef; color: white; }
        #newClientFields { display: none; background: #f8f9fc; padding: 15px; border-radius: 8px; border: 1px dashed #a3aed0; margin-bottom: 15px; }
        .part-price-input { width: 100%; border: 1px solid transparent; background: transparent; font-weight: 700; color: #2b3674; text-align: right; }
        .part-price-input:focus { border: 1px solid #476eef; background: white; outline: none; border-radius: 4px; padding: 4px; }
        .part-price-input.readonly { color: #707eae; pointer-events: none; }
        
        .pay-summary { background: #f4f7fe; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .pay-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
        .pay-total { border-top: 1px dashed #a3aed0; margin-top: 10px; padding-top: 10px; font-size: 18px; font-weight: 800; color: #476eef; }
        .pay-options { display: flex; gap: 10px; margin-bottom: 15px; }
        .pay-opt-btn { flex: 1; padding: 10px; border: 1px solid #eee; border-radius: 8px; cursor: pointer; text-align: center; font-weight: 600; transition: 0.2s; }
        .pay-opt-btn.active { background: #476eef; color: white; border-color: #476eef; }
        .balance-display { margin-top: 15px; font-size: 14px; text-align: right; color: #ee5d50; font-weight: 700; }

        .status-pill { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .status-pill.pending { background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; }
        .status-pill.in-progress { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
        .status-pill.completed { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
        .status-pill.cancelled { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }
        .status-pill.pending-approval { background: #fff8e1; color: #f57f17; border: 1px solid #ffecb3; } 
        .status-pill.approved { background: #e0f2f1; color: #00897b; border: 1px solid #b2dfdb; }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <header>
            <div><h2>Quotation Management</h2></div>
            <div class="user-badge">
                <?php 
                    $hasAvatar = isset($_SESSION['avatar']) && !empty($_SESSION['avatar']);
                    $avatarPath = $hasAvatar ? "../assets/uploads/" . $_SESSION['avatar'] : "../assets/img/logopc.png";
                    $displayImg = $hasAvatar ? "block" : "none";
                ?>
                <img id="headerAvatar" src="<?php echo $avatarPath; ?>" style="width:32px; height:32px; border-radius:50%; object-fit:cover; margin-right:8px; display:<?php echo $displayImg; ?>;">   
                <span id="headerUserName"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Admin'; ?></span>
            </div>
        </header>

        <div class="controls-container">
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" placeholder="Search customer..." onkeyup="resetAndFetch()">
            </div>
            <div class="action-buttons">
            <select class="btn-filter" id="statusFilter" onchange="resetAndFetch()">
                    <option value="All">All Statuses</option>
                    <option value="Pending Approval">Pending Customer Approval</option>
                    <option value="Approved">Customer Accepted / Approved</option>
                    <option value="Pending">Pending (Walk-in)</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
                <button class="btn-filter" id="archiveToggleBtn" onclick="toggleArchives()" style="margin-right: 10px;"><i class="fa-solid fa-box-archive"></i> Archives</button>
                <button class="btn-add" onclick="openModal()"><i class="fa-solid fa-plus"></i> Add Quotation</button>
            </div>
        </div>

        <div id="paginationInfo" style="padding: 10px 0; font-size: 14px; color: #707eae;"></div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Ref #</th>
                        <th>Customer</th>
                        <th>Technician</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="buildsTableBody"></tbody>
            </table>
        </div>

        <div id="paginationControls" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
            <button class="btn-filter" id="prevBtn" onclick="changePage(-1)" disabled><i class="fa-solid fa-arrow-left"></i> Previous</button>
            <span id="pageNumbers" style="font-weight: 600;">Page 1 of 1</span>
            <button class="btn-filter" id="nextBtn" onclick="changePage(1)" disabled>Next <i class="fa-solid fa-arrow-right"></i></button>
        </div>
    </main>

    <div id="buildModal" class="modal">
        <div class="modal-content" style="max-width: 900px;">
            <div class="modal-header"><h2 id="modalTitle">Add Quotation</h2><i class="fa-solid fa-xmark close-btn" onclick="closeModal()"></i></div>
            <form id="buildForm">
                <input type="hidden" id="buildId">
                <div class="form-group">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                        <label>Select Client</label>
                        <button type="button" class="client-toggle-btn" onclick="toggleNewClientMode()"><i class="fa-solid fa-plus"></i> New Client?</button>
                    </div>
                    
                    <div id="existingClientGroup" class="client-search-container">
                        <input type="text" id="clientSearchInput" class="client-input" placeholder="Type Client Name (e.g. Adrian)..." onkeyup="searchClients()" autocomplete="off">
                        <input type="hidden" id="clientSelectId"> <div id="clientDropdown" class="client-dropdown"></div>
                    </div>

                    <div id="newClientFields">
                        <div class="form-group"><input type="text" id="newClientName" placeholder="Client Name (Required)" style="margin-bottom:10px;"></div>
                        <div class="form-group"><input type="text" id="newClientContact" placeholder="Contact Number" style="margin-bottom:10px;"></div>
                        <div class="form-group"><textarea id="newClientAddress" placeholder="Address" rows="2"></textarea></div>
                    </div>
                </div>
                <div class="form-group"><label>Technician</label><input type="text" id="technician" placeholder="e.g. Mike" required></div>
                <div class="form-group">
                    <label>Products & Services</label>
                    
                    <div style="background:#f4f7fe; padding:10px; border-radius:8px; border:1px dashed #476eef; margin-bottom:10px; display:flex; align-items:center; gap:10px;">
                        <i class="fa-solid fa-barcode" style="color:#476eef;"></i>
                        <input type="text" id="masterSerialScanner" placeholder="Scan Serial Number Here to Assign..." style="border:none; background:transparent; font-weight:700; width:100%; outline:none; color:#2b3674;" autocomplete="off">
                    </div>

                    <table class="parts-table">
                        <thead>
                            <tr>
                                <th style="width:35%">Item</th>
                                <th style="width:10%">Stock</th>
                                <th style="width:20%">Serial No.</th> <th style="width:10%">Qty</th>
                                <th style="width:15%; text-align:right;">Price</th>
                                <th style="width:10%"></th>
                            </tr>
                        </thead>
                        <tbody id="partsBody"></tbody>
                    </table>
                    <button type="button" id="btnOpenPicker" onclick="openPartPicker()" style="color:#476eef; background:transparent; border:1px dashed #476eef; padding:12px; width:100%; border-radius:8px; cursor:pointer; font-weight:700; margin-top:5px; transition:0.2s;"><i class="fa-solid fa-magnifying-glass-plus"></i> Select Product / Service</button>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Status</label>
                        <select id="status" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; font-size:14px; color:#2b3674; outline:none; background:white;">
                            <option value="Pending">Pending (Walk-in)</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Labor Fee (₱)</label><input type="number" id="laborFee" value="0" min="0" step="50" oninput="calculateTotal()" style="font-weight:600;"></div>
                    <div class="form-group"><label>Grand Total (₱)</label><input type="text" id="totalPrice" readonly style="font-weight:800; background-color:#e0e7ff; color:#476eef; font-size:16px;" value="0.00"></div>
                </div>
                <div class="form-group"><label>Notes</label><textarea id="buildNotes" rows="3"></textarea></div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="button" class="btn-save" onclick="saveQuoteOnly()" style="background: #05cd99; border-color: #05cd99;">Save Status</button>
                    <button type="button" class="btn-save" onclick="openPaymentModal()">Process Payment <i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div id="pickerModal" class="modal" style="z-index: 2000;">
        <div class="modal-content modal-large">
            <div class="modal-header"><h2><i class="fa-solid fa-box-open"></i> Select Item</h2><i class="fa-solid fa-xmark close-btn" onclick="closePartPicker()"></i></div>
            <div class="picker-container">
                <div class="picker-sidebar" id="pickerCategories">
                    <div class="picker-cat active" onclick="filterPicker('All', this)">All Parts</div>
                    <div class="picker-cat" onclick="filterPicker('Processor', this)">Processor</div>
                    <div class="picker-cat" onclick="filterPicker('Motherboard', this)">Motherboard</div>
                    <div class="picker-cat" onclick="filterPicker('Graphics Card', this)">Graphics Card</div>
                    <div class="picker-cat" onclick="filterPicker('Memory', this)">Memory</div>
                    <div class="picker-cat" onclick="filterPicker('Storage', this)">Storage</div>
                    <div class="picker-cat" onclick="filterPicker('Power Supply', this)">Power Supply</div>
                    <div class="picker-cat" onclick="filterPicker('Case', this)">Case</div>
                    <div class="picker-cat" onclick="filterPicker('Cooling System', this)">Cooling</div>
                    <div class="picker-cat" onclick="filterPicker('Peripherals', this)">Peripherals</div>
                    <div class="picker-cat service-cat" onclick="filterPicker('Service', this)">
                        <i class="fa-solid fa-wrench"></i> Services
                    </div>
                </div>
                <div class="picker-grid" id="pickerGrid"></div>
            </div>
        </div>
    </div>

    <div id="serviceEditModal" class="modal" style="z-index: 2200;">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2 id="svcModalTitle">Add Service</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('serviceEditModal').style.display='none'"></i>
            </div>
            <form id="serviceForm">
                <input type="hidden" id="svcId">
                <div class="form-group">
                    <label>Service Name</label>
                    <input type="text" id="svcName" placeholder="e.g. Deep Cleaning" required>
                </div>
                <div class="form-group">
                    <label>Base Price (₱)</label>
                    <input type="number" id="svcPrice" placeholder="0.00" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="document.getElementById('serviceEditModal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn-save">Save Service</button>
                </div>
            </form>
        </div>
    </div>

    <div id="paymentModal" class="modal" style="z-index: 2100;">
        <div class="modal-content" style="max-width: 450px;">
            <div class="modal-header"><h2><i class="fa-solid fa-cash-register"></i> Process Payment</h2><i class="fa-solid fa-xmark close-btn" onclick="closePaymentModal()"></i></div>
            <div class="pay-summary">
                <div class="pay-row"><span>Parts Total:</span> <span id="payParts">0.00</span></div>
                <div class="pay-row"><span>Labor Fee:</span> <span id="payLabor">0.00</span></div>
                <div class="pay-row pay-total"><span>Grand Total:</span> <span id="payGrand">0.00</span></div>
            </div>
            <label style="font-size:12px; font-weight:700; color:#a3aed0;">PAYMENT TYPE</label>
            <div class="pay-options">
                <div class="pay-opt-btn active" id="btnFull" onclick="setPaymentType('Full')">Full Payment</div>
                <div class="pay-opt-btn" id="btnPartial" onclick="setPaymentType('Partial')">Partial / Down</div>
            </div>
            <div class="form-group">
                <label>Payment Method</label>
                <select id="payMethod" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;" onchange="togglePayRefInput()">
                    <option value="Cash">Cash</option>
                    <option value="GCash">GCash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>
            <div class="form-group" id="payRefGroup" style="display: none;">
                <label>Reference Number</label>
                <input type="text" id="payRefNumber" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc;" placeholder="e.g. 10023948572">
            </div>

            <!-- PAYMENT UI UPDATE -->
            <div class="form-group" style="margin-top:15px;">
                <label>Total Amount to be Paid (₱)</label>
                <input type="text" id="payTotalAmountRaw" class="client-input" style="font-size:18px; font-weight:700; background:#f4f7fe; color:#ee5d50; margin-bottom: 10px;" readonly>
            </div>
            <div class="form-group">
                <label>Actual Amount Paid by Customer (₱)</label>
                <input type="number" id="payAmount" class="client-input" style="font-size:18px; font-weight:700; color:#476eef;" placeholder="Enter Amount" oninput="calculateBalance()">
            </div>

            <div class="balance-display" id="balanceDisplay">Balance Due: ₱0.00</div>
            <div class="modal-footer"><button class="btn-cancel" onclick="closePaymentModal()">Back</button><button class="btn-save" onclick="submitFinalOrder()">Confirm & Pay</button></div>
        </div>
    </div>

    <div id="balanceModal" class="modal" style="z-index: 2200;">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-wallet"></i> Pay Balance</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('balanceModal').style.display='none'"></i>
            </div>
            
            <input type="hidden" id="balModalId">
            <input type="hidden" id="balModalAmountRaw">

            <div class="form-group">
                <label>Payment Method</label>
                <select id="balModalMethod" style="width:100%; padding:10px; border-radius:8px;" onchange="toggleBalRefInput()">
                    <option value="Cash">Cash</option>
                    <option value="GCash">GCash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>

            <div class="form-group" id="balRefGroup" style="display: none;">
                <label>Reference Number</label>
                <input type="text" id="balRefNumber" class="client-input" placeholder="e.g. 10023948572">
            </div>

            <!-- PAYMENT UI UPDATE -->
            <div class="form-group" style="margin-top:15px;">
                <label>Total Amount to be Paid (₱)</label>
                <input type="text" id="balModalAmountRawDisplay" class="client-input" style="font-size:18px; font-weight:700; background:#f4f7fe; color:#ee5d50; margin-bottom: 10px;" readonly>
            </div>
            <div class="form-group">
                <label>Actual Amount Paid by Customer (₱)</label>
                <input type="number" id="balModalInput" class="client-input" style="font-size:18px; font-weight:700; color:#476eef;" placeholder="Enter Amount" oninput="calculateBalChange()">
            </div>
            
            <div class="balance-display" id="balChangeDisplay" style="margin-top:10px; font-size:16px; text-align:right; color:#05cd99; font-weight:800; display:none;">
                Change: ₱0.00
            </div>

            <div class="modal-footer">
                <button class="btn-cancel" onclick="document.getElementById('balanceModal').style.display='none'">Cancel</button>
                <button class="btn-save" onclick="submitBalancePayment()">Pay & Finalize</button>
            </div>
        </div>
    </div>

    <div id="validationModal" class="modal" style="z-index: 3000;"><div class="modal-content delete-content"><div class="icon-box icon-red"><i class="fa-solid fa-circle-exclamation"></i></div><div class="delete-title">Missing Information</div><div class="delete-text" id="validationText">Please add at least one part.</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" style="width:100%;" onclick="closeValidationModal()">Okay, Got it</button></div></div></div>
    <div id="completeModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-green"><i class="fa-solid fa-check"></i></div><div class="delete-title">Mark as Completed?</div><div class="delete-text">Finalize quote and record revenue?<br><br>Proceed?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeCompleteModal()">Cancel</button><button class="btn-restore-confirm" onclick="executeComplete()">Yes, Complete It</button></div></div></div>
    
    <div id="archiveModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-orange"><i class="fa-solid fa-box-archive"></i></div><div class="delete-title">Archive?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('archive')">Cancel</button><button class="btn-archive-confirm" onclick="executeArchive()">Archive</button></div></div></div>
    <div id="restoreModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-green"><i class="fa-solid fa-rotate-left"></i></div><div class="delete-title">Restore?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('restore')">Cancel</button><button class="btn-restore-confirm" onclick="executeRestore()">Restore</button></div></div></div>
    <div id="deleteModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-red"><i class="fa-solid fa-trash-can"></i></div><div class="delete-title">Delete?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('delete')">Cancel</button><button class="btn-danger" onclick="executeDelete()">Delete</button></div></div></div>
    <div id="successPopup" class="success-popup"><div class="success-icon"><i class="fa-solid fa-circle-check"></i></div><div class="success-title">Success!</div><div class="success-text" id="successMessage">Completed.</div></div>

    <script>
        const API_URL = "../api/builds_api.php";
        const CLIENTS_API = "../api/clients_api.php";
        const INVENTORY_API = "../api/api.php"; 
        const IMG_PATH = "../assets/uploads/";

        let builds = [];
        let clientsList = [];
        let inventoryList = [];
        let isViewingArchived = false;
        let targetId = null;
        let completeTargetId = null;
        let isNewClientMode = false;
        let currentPage = 1;
        let totalBuildsCount = 0;
        let buildsPerPage = 15;
        let currentPaymentType = "Full"; 

        async function init() {
            if(typeof applyPermissions === 'function') applyPermissions();
            await Promise.all([fetchClients(), fetchInventory(), loadBuilds()]);
        }

        async function fetchClients() {
            try {
                const res = await fetch(CLIENTS_API + "?action=get_clients&limit=-1", { credentials: 'include' });
                const data = await res.json();
                if(Array.isArray(data)) clientsList = data; else if (data.clients) clientsList = data.clients; else clientsList = [];
            } catch(e) { console.error(e); }
        }

        function searchClients() {
            const input = document.getElementById("clientSearchInput");
            const filter = input.value.toLowerCase();
            const dropdown = document.getElementById("clientDropdown");
            dropdown.innerHTML = "";

            if (filter.length === 0) { dropdown.style.display = "none"; return; }

            const matches = clientsList.filter(c => c.name.toLowerCase().includes(filter) && c.is_archived == 0);
            if (matches.length > 0) {
                matches.forEach(c => {
                    const div = document.createElement("div");
                    div.className = "client-option";
                    div.innerHTML = `${c.name} <small>${c.contact_info || 'No contact info'}</small>`;
                    div.onclick = function() {
                        input.value = c.name;
                        document.getElementById("clientSelectId").value = c.id;
                        dropdown.style.display = "none";
                    };
                    dropdown.appendChild(div);
                });
                dropdown.style.display = "block";
            } else {
                dropdown.innerHTML = "<div class='client-option' style='cursor:default; color:#a3aed0;'>No matching clients</div>";
                dropdown.style.display = "block";
            }
        }

        document.addEventListener('click', function(e) {
            const container = document.querySelector('.client-search-container');
            if (container && !container.contains(e.target)) {
                document.getElementById("clientDropdown").style.display = "none";
            }
        });

        async function fetchInventory() {
            try {
                const res = await fetch(INVENTORY_API + "?limit=-1", { credentials: 'include' });
                const data = await res.json();
                inventoryList = Array.isArray(data) ? data : []; 
            } catch(e) { console.error(e); }
        }

        async function loadBuilds() {
            try {
                const search = document.getElementById("searchInput").value;
                const status = document.getElementById("statusFilter").value;
                const archived = isViewingArchived ? 1 : 0;
                
                let url = `${API_URL}?archived=${archived}&page=${currentPage}&search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}&_t=${Date.now()}`;
                
                const res = await fetch(url, { credentials: 'include' });
                const data = await res.json();
                
                if(data.builds) { builds = data.builds; totalBuildsCount = data.total_builds; buildsPerPage = data.limit; } else { builds = []; }
                renderTable(); 
                renderPaginationControls();
            } catch(e) { console.error(e); }
        }
        function resetAndFetch() { currentPage = 1; loadBuilds(); }

        function renderTable() {
            const tbody = document.getElementById("buildsTableBody");
            tbody.innerHTML = "";
            if (builds.length === 0) { tbody.innerHTML = '<tr><td colspan="8" style="text-align:center; padding:20px; color:#a3aed0;">No quotations found.</td></tr>'; return; }
            
            builds.forEach(b => {
                let badgeClass = "pending";
                if(b.status === "Pending Approval") badgeClass = "pending-approval";
                if(b.status === "Approved") badgeClass = "approved";
                if(b.status === "In Progress") badgeClass = "in-progress";
                if(b.status === "Completed") badgeClass = "completed";
                if(b.status === "Cancelled") badgeClass = "cancelled";

                let payColor = "#ee5d50"; 
                if (b.payment_status === "Partial") payColor = "#ffb547";
                if (b.payment_status === "Paid") payColor = "#05cd99";

                let aiWarningIcon = '';
                if (b.notes && b.notes.includes("CUSTOMER IGNORED AI COMPATIBILITY WARNING")) {
                    aiWarningIcon = `<i class="fa-solid fa-triangle-exclamation" style="color: #ee5d50; margin-left: 8px; cursor: help;" title="WARNING: Customer ignored the AI Compatibility check and forced this submission!"></i>`;
                }

                let btns = `<div class="action-btn print-btn" onclick="printJobOrder(${b.id})" title="Print"><i class="fa-solid fa-print"></i></div>`;
                
                if ((b.payment_status === 'Partial' || b.payment_status === 'Unpaid') && !isViewingArchived && b.status !== 'Cancelled' && b.status !== 'Completed') {
                    btns += `<div class="action-btn pay-btn" onclick="openBalanceModal(${b.id}, ${b.balance_due})" title="Pay Balance" style="background:#fff7ed; color:#ea580c; border:1px solid #ffedd5;"><i class="fa-solid fa-wallet"></i></div>`;
                }

                if (!isViewingArchived) {
                    if (b.status === 'Pending Approval') {
                        // Quick Approve Button for Customer Quotes
                        btns += `<div class="action-btn mark-btn" style="background:#05cd99; color:white; border:none;" onclick="approveCustomerQuote(${b.id})" title="Approve Customer Order"><i class="fa-solid fa-thumbs-up"></i></div>`;
                    } else if (b.status !== 'Completed' && b.status !== 'Cancelled') {
                        // Edit / Process button ALWAYS shown for active builds
                        btns += `<div class="action-btn edit-btn" onclick="editBuild(${b.id})" title="Process / Edit"><i class="fa-solid fa-pen"></i></div>`;
                        btns += `<div class="action-btn mark-btn" onclick="openCompleteModal(${b.id})" title="Complete"><i class="fa-solid fa-check"></i></div>`;
                    }

                    if(sessionStorage.getItem("userRole") !== 'sales_manager') {
                        btns += `<div class="action-btn archive-btn" onclick="openActionModal('archive', ${b.id})" title="Archive"><i class="fa-solid fa-box-archive"></i></div>`;
                    }
                } else {
                    btns += `<div class="action-btn edit-btn" onclick="openActionModal('restore', ${b.id})" title="Restore"><i class="fa-solid fa-rotate-left"></i></div>`;
                }

                if (CURRENT_USER_ROLE === 'admin') {
                    btns += `<div class="action-btn delete-btn" onclick="openActionModal('delete', ${b.id})" title="Delete"><i class="fa-solid fa-trash"></i></div>`;
                }

                const row = `
                    <tr class="data-row">
                        <td style="color:#a3aed0; font-size:12px;">#${escapeHtml(b.id)}</td>
                        <td style="font-weight:700;">${escapeHtml(b.display_name)} ${aiWarningIcon}</td>
                        <td style="font-size:13px;">${escapeHtml(b.technician)}</td>
                        <td style="font-size:13px;"><span class="status-pill ${badgeClass}">${escapeHtml(b.status)}</span></td>
                        <td style="font-weight:700;">₱${Number(escapeHtml(b.total_price)).toLocaleString()}</td>
                        <td style="color:${payColor}; font-weight:600;">₱${Number(escapeHtml(b.amount_paid || 0)).toLocaleString()}</td>
                        <td style="font-size:12px; color:#a3aed0;">₱${Number(escapeHtml(b.balance_due || 0)).toLocaleString()}</td>
                        <td><div class="action-group" style="justify-content: flex-start;">${btns}</div></td>
                    </tr>`;
                tbody.innerHTML += row;
            });
        }

        async function approveCustomerQuote(id) {
            if(!confirm("Approve this customer order? The customer will be notified to proceed with payment.")) return;
            try {
                const res = await fetch(API_URL, {
                    method: "PUT",
                    headers: {"Content-Type":"application/json", "X-CSRF-Token": CSRF_TOKEN},
                    body: JSON.stringify({id: id, status: "Approved"})
                });
                const data = await res.json();
                if(data.error) { notifyError(data.error); } else { showSuccess("Order Approved!"); loadBuilds(); }
            } catch(e) { notifyError("Network Error"); }
        }

        async function executeSaveBuild(paidAmount = 0, payType = "Unpaid") {
            const parts = [];
            document.querySelectorAll('#partsBody tr').forEach(row => {
                const pid = row.querySelector('.part-select').value;
                const qty = row.querySelector('.part-qty').value;
                const price = row.querySelector('.part-price').value; 
                const serialVal = row.querySelector('.part-serial').value || "";

                if(pid) parts.push({ product_id: pid, qty: qty, price: price, serial: serialVal });
            });

            const id = document.getElementById("buildId").value;
            const labor = parseFloat(document.getElementById("laborFee").value) || 0;
            
            let partsTotal = 0;
            parts.forEach(p => partsTotal += (p.price * p.qty));
            const grandTotal = partsTotal + labor;
            const balance = Math.max(0, grandTotal - paidAmount);
            
            let status = document.getElementById("status").value; 

            if (status === 'Completed') {
                alert("❌ You cannot mark a build as 'Completed' from this Edit screen.\n\nPlease save your changes, collect the final payment, and use the Green Checkmark button on the table to officially finalize the sale.");
                return;
            }
            
            let payStatus = "Unpaid";
            if (paidAmount >= grandTotal) payStatus = "Paid";
            else if (paidAmount > 0) payStatus = "Partial";

            let notes = document.getElementById("buildNotes").value.trim();

            if (status === 'Cancelled' && notes === '') {
                alert("Please provide a reason for cancellation in the 'Notes' field so the customer knows why.");
                return;
            }

            const payload = {
                id: id, 
                technician: document.getElementById("technician").value, 
                status: status, 
                labor_fee: labor,
                notes: document.getElementById("buildNotes").value, 
                parts: parts,
                amount_paid: paidAmount,
                balance_due: balance,
                payment_status: payStatus,
                payment_method: document.getElementById("payMethod").value,
                reference_number: document.getElementById("payRefNumber")?.value || ""
            };

            if (isNewClientMode) {
                const name = document.getElementById("newClientName").value;
                if (!name) { showValidationModal("Client Name is required."); return; }
                payload.new_client = { name: name, contact: document.getElementById("newClientContact").value, address: document.getElementById("newClientAddress").value };
            } else {
                const clientId = document.getElementById("clientSelectId").value;
                if (!clientId) { showValidationModal("Please select a client."); return; }
                payload.client_id = clientId;
            }

            try {
                const res = await fetch(API_URL, { 
                    method: id ? "PUT" : "POST", 
                    headers: {"Content-Type":"application/json", 'X-CSRF-Token': CSRF_TOKEN }, 
                    credentials:'include', 
                    body:JSON.stringify(payload)
                });
                
                const result = await res.json();
                if (result.error) { alert("System Error: " + result.error); return; }

                closePaymentModal();
                closeModal(); 
                currentPage = 1; 
                loadBuilds(); 
                fetchInventory(); 
                fetchClients(); 
                showSuccess(id ? "Updated & Payment Recorded!" : "Created & Paid!");

            } catch (err) { alert("Network Error. Check Console."); }
        }

        function openPartPicker() { document.getElementById("pickerModal").style.display = "block"; filterPicker('All', document.querySelector('.picker-sidebar .picker-cat')); }
        function closePartPicker() { document.getElementById("pickerModal").style.display = "none"; }
        
        function filterPicker(c, e) { 
            document.querySelectorAll('.picker-cat').forEach(el => el.classList.remove('active')); if(e) e.classList.add('active');
            const grid = document.getElementById("pickerGrid"); grid.innerHTML = "";
            
            if (c === 'Service') {
                inventoryList.forEach(item => {
                    if (item.category === 'Service') {
                        let controls = '';
                        if (CURRENT_USER_ROLE === 'admin') {
                            controls = `
                                <div class="service-controls">
                                    <button class="svc-btn svc-edit" onclick="openServiceEditor(${item.id}, event)"><i class="fa-solid fa-pen"></i></button>
                                    <button class="svc-btn svc-del" onclick="deleteService(${item.id}, event)"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            `;
                        }
                        grid.innerHTML += `<div class="service-card" onclick="selectPart(${item.id})">${controls}<div class="service-title">${item.name}</div><div class="service-price">₱${Number(item.price).toLocaleString()}</div></div>`;
                    }
                });

                if (CURRENT_USER_ROLE === 'admin') {
                    grid.innerHTML += `<div class="add-service-card" onclick="openServiceEditor(null, event)"><i class="fa-solid fa-plus add-service-icon"></i></div>`;
                }
                return;
            }

            inventoryList.forEach(item => { if (item.category === 'Service') return; 
                if (c === 'All' || item.category === c) {
                    const img = item.image ? IMG_PATH + item.image : IMG_PATH + 'default.png';
                    const cls = item.stock==0?'out-of-stock':(item.stock<5?'low':'');
                    grid.innerHTML += `<div class="part-card" onclick="selectPart(${item.id})"><img src="${img}" class="part-img"><div class="part-info"><div class="part-name">${item.name}</div><div class="part-price">₱${Number(item.price).toLocaleString()}</div></div><div class="part-overlay"><div class="overlay-stock ${cls}">${item.stock} in Stock</div><div style="margin-top:10px;font-size:10px;background:white;padding:4px 8px;border-radius:10px;color:#476eef;">Add</div></div></div>`;
                }
            });
        }

        function openServiceEditor(id, event) {
            if(event) event.stopPropagation();
            const modal = document.getElementById("serviceEditModal");
            const title = document.getElementById("svcModalTitle");
            
            if (id) {
                const item = inventoryList.find(i => i.id == id);
                document.getElementById("svcId").value = item.id;
                document.getElementById("svcName").value = item.name;
                document.getElementById("svcPrice").value = item.price;
                title.innerText = "Edit Service";
            } else {
                document.getElementById("svcId").value = "";
                document.getElementById("svcName").value = "";
                document.getElementById("svcPrice").value = "";
                title.innerText = "Add New Service";
            }
            modal.style.display = "block";
        }

        document.getElementById("serviceForm").addEventListener("submit", async function(e) {
            e.preventDefault();
            const formData = new FormData();
            if(document.getElementById("svcId").value) formData.append('id', document.getElementById("svcId").value);
            formData.append('name', document.getElementById("svcName").value);
            formData.append('price', document.getElementById("svcPrice").value);
            formData.append('category', 'Service');
            formData.append('stock', 9999); 
            formData.append('cost_price', 0);
            formData.append('supplier_id', 0); 
            formData.append('sku', 'SVC-' + Date.now()); 

            try {
                const res = await fetch(INVENTORY_API, { method: "POST", headers: { 'X-CSRF-Token': CSRF_TOKEN }, credentials: 'include', body: formData });
                const data = await res.json();
                if(data.message) {
                    document.getElementById("serviceEditModal").style.display = "none";
                    fetchInventory().then(() => { const activeCat = document.querySelector('.picker-cat.active'); if(activeCat && activeCat.innerText.includes("Services")) filterPicker('Service', activeCat); });
                    showSuccess("Service Saved!");
                } else { alert("Error: " + data.error); }
            } catch(err) { alert("Error saving service."); }
        });

        async function deleteService(id, event) {
            if(event) event.stopPropagation();
            if(!confirm("Delete this service?")) return;
            await fetch(`${INVENTORY_API}?id=${id}&type=hard`, { method:"DELETE", headers:{'X-CSRF-Token': CSRF_TOKEN}, credentials:'include'});
            fetchInventory().then(() => filterPicker('Service', document.querySelector('.picker-cat.service-cat')));
        }

        function selectPart(id) { addPartRow(id, 1); closePartPicker(); }
        
        function addPartRow(pid="", qty=1, serialVal="") {
            if (serialVal === null || serialVal === "null") serialVal = "";
            const tbody = document.getElementById("partsBody");
            const rid = "row_" + Date.now();
            let opts = '<option value="">Select...</option>';
            inventoryList.forEach(i => { if(i.stock > 0 || i.id == pid || i.category === 'Service') opts += `<option value="${i.id}" data-price="${i.price}" ${i.id==pid?'selected':''}>${i.name}</option>`; });
            const roClass = CURRENT_USER_ROLE === 'admin' ? '' : 'readonly';
            const roAttr = CURRENT_USER_ROLE === 'admin' ? '' : 'readonly';
            const serialInput = `<input type="text" class="part-serial" value="${serialVal}" placeholder="Scan to assign..." readonly style="width:100%; border:1px solid #ddd; background:#f9f9f9; padding:5px; border-radius:4px; font-size:12px; color:#2b3674;">`;

            tbody.insertAdjacentHTML('beforeend', `
                <tr id="${rid}">
                    <td><select class="part-select" onchange="updateRowPrice(this)">${opts}</select></td>
                    <td>-</td>
                    <td>${serialInput}</td> <td><input type="number" class="part-qty" value="${qty}" min="1" oninput="calculateTotal()"></td>
                    <td><input type="number" class="part-price part-price-input ${roClass}" ${roAttr} step="0.01" oninput="calculateTotal()"></td>
                    <td class="btn-sm-remove" onclick="removeRow('${rid}')">X</td>
                </tr>
            `);
            if(pid) updateRowPrice(tbody.lastElementChild.querySelector('.part-select'));
        }

        function updateRowPrice(el) { const row=el.closest('tr'); const opt=el.options[el.selectedIndex]; if(opt.value) row.querySelector('.part-price').value=parseFloat(opt.getAttribute('data-price')); calculateTotal(); }
        function removeRow(id) { document.getElementById(id).remove(); calculateTotal(); }
        function calculateTotal() { 
            let t=0; document.querySelectorAll('#partsBody tr').forEach(r=>{ t+=(parseFloat(r.querySelector('.part-price').value)||0)*(parseFloat(r.querySelector('.part-qty').value)||0); }); 
            const l=parseFloat(document.getElementById("laborFee").value)||0; document.getElementById("totalPrice").value=(t+l).toLocaleString('en-US',{minimumFractionDigits:2}); 
        }
        function toggleNewClientMode() { isNewClientMode = !isNewClientMode; const btn = document.querySelector(".client-toggle-btn"); if(isNewClientMode){ document.getElementById("existingClientGroup").style.display="none"; document.getElementById("newClientFields").style.display="block"; btn.innerHTML="Select Existing"; document.getElementById("clientSearchInput").value=""; document.getElementById("clientSelectId").value=""; } else { document.getElementById("existingClientGroup").style.display="block"; document.getElementById("newClientFields").style.display="none"; btn.innerHTML="New Client?"; } }
        function showValidationModal(msg) { document.getElementById("validationText").innerText=msg; document.getElementById("validationModal").style.display="block"; }
        function closeValidationModal() { document.getElementById("validationModal").style.display="none"; }
        function closeWarningModal() { document.getElementById("warningModal").style.display="none"; }
        
        function openModal() { 
            document.getElementById("buildModal").style.display="block"; 
            document.getElementById("buildForm").reset(); 
            document.getElementById("partsBody").innerHTML=""; 
            document.getElementById("buildId").value=""; 
            isNewClientMode=true; 
            toggleNewClientMode(); 
            addPartRow(); 
            document.getElementById("clientSearchInput").value = ""; 
            document.getElementById("clientSelectId").value = "";

            // Unlock UI restrictions from Read-Only mode
            document.getElementById("btnOpenPicker").style.display = "block";
            document.getElementById("clientSearchInput").readOnly = false;
            const clientToggle = document.querySelector(".client-toggle-btn");
            if(clientToggle) clientToggle.style.display = "block";
            
            document.getElementById("modalTitle").innerText = "Add Quotation";
        }

        function closeModal() { document.getElementById("buildModal").style.display="none"; }
        function escapeHtml(t) { if(!t)return""; return String(t).replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;"); }
        
        async function editBuild(id) { 
            const b=builds.find(x=>x.id==id); if(!b)return; 
            openModal(); 
            document.getElementById("buildId").value=b.id; 
            
            // FIX: Removed the toggleNewClientMode() call that was accidentally flipping the form
            if(b.client_id) { 
                document.getElementById("clientSearchInput").value = b.display_name; 
                document.getElementById("clientSelectId").value = b.client_id; 
            } else if (b.display_name && b.display_name !== 'Walk-in') {
                if(!isNewClientMode) toggleNewClientMode();
                document.getElementById("newClientName").value = b.display_name;
            }
            
            document.getElementById("technician").value=b.technician; 
            document.getElementById("status").value=b.status; 
            document.getElementById("laborFee").value=b.labor_fee; 
            
            const res=await fetch(`${API_URL}?action=get_items&build_id=${id}`,{credentials:'include'}); 
            const i=await res.json(); 
            document.getElementById("partsBody").innerHTML=""; 
            if(i.length>0) i.forEach(x=>addPartRow(x.product_id, x.quantity, x.serial_number || ""));
            
            setTimeout(() => {
                calculateTotal();
                
                // SECURITY LOCKDOWN: If Customer Quote OR Approved/In Progress, lock the parts list from changes
                let isCustomerQuote = (b.client_id !== null && b.client_id !== "");
                if (isCustomerQuote || b.status === 'Approved' || b.status === 'In Progress') {
                    // Lock dropdowns & inputs
                    document.querySelectorAll(".part-select").forEach(el => el.style.pointerEvents = "none");
                    document.querySelectorAll(".part-qty").forEach(el => el.readOnly = true);
                    document.querySelectorAll(".part-price").forEach(el => el.readOnly = true);
                    
                    // Hide delete buttons and "Select Product" button
                    document.querySelectorAll(".btn-sm-remove").forEach(el => el.style.display = "none");
                    document.getElementById("btnOpenPicker").style.display = "none";
                    
                    // Lock the customer details
                    document.getElementById("clientSearchInput").readOnly = true;
                    const clientToggle = document.querySelector(".client-toggle-btn");
                    if(clientToggle) clientToggle.style.display = "none";
                }
            }, 150); 
            
            document.getElementById("modalTitle").innerText = "Process Quotation"; 
        }

        async function printJobOrder(id) {
            const b = builds.find(x => x.id == id);
            if (!b) return;
            const res = await fetch(`${API_URL}?action=get_items&build_id=${id}`, { credentials: 'include' });
            const items = await res.json();
            
            let rows = items.map(i => `<tr><td>${i.name}</td><td style="font-size:11px; color:#476eef; font-family:monospace;">${i.serial_number || '-'}</td><td style="text-align:center;">${i.quantity}</td><td style="text-align:right">₱${Number(i.price_at_time).toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>`).join('');
            
            const partsTotal = parseFloat(b.total_price || 0); const laborFee = parseFloat(b.labor_fee || 0); const grandTotal = partsTotal + laborFee;
            const amountPaid = parseFloat(b.amount_paid || 0); const balanceDue = parseFloat(b.balance_due || 0);
            let change = 0; if (amountPaid > grandTotal) { change = amountPaid - grandTotal; }

            const w = window.open('', '', 'width=800,height=800');
            w.document.write(`
                <html><head><title>Print Job Order #${b.id}</title>
                <style>
                    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px; color: #2b3674; max-width: 800px; margin: auto; }
                    .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #f4f7fe; padding-bottom: 20px; }
                    .store-info { font-size: 13px; color: #a3aed0; line-height: 1.5; margin-top: 5px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border-bottom: 1px solid #f4f7fe; padding: 12px; text-align: left; font-size: 14px; }
                    th { background: #f8f9fc; font-weight: 800; text-transform: uppercase; font-size: 12px; color: #a3aed0; }
                    .totals-table { width: 45%; float: right; margin-top: 20px; border-collapse: collapse; }
                    .totals-table td { padding: 8px; border: none; font-size: 14px; }
                    .total-row { font-size: 18px; font-weight: 900; color: #111c44; border-top: 2px solid #f4f7fe !important; }
                    .terms { margin-top: 80px; font-size: 11px; color: #a3aed0; text-align: center; border-top: 1px dashed #e0e7ff; padding-top: 15px; clear: both; }
                </style>
                </head><body>
                <div class="header"><h1 style="margin:0; color:#111c44;">PC Project Technology</h1><div class="store-info">123 Tech Avenue, Cagayan de Oro City<br>Tel: 0917-123-4567 | Email: sales@pcproject.com</div></div>
                <div style="display:flex; justify-content:space-between; margin-bottom: 20px;">
                    <div><b>Customer:</b> ${escapeHtml(b.display_name)}<br><b>Technician:</b> ${escapeHtml(b.technician)}<br><b>Status:</b> ${b.status}</div>
                    <div style="text-align:right;"><b>Job Order Ref:</b> #BLD-${String(b.id).padStart(4, '0')}<br><b>Date:</b> ${new Date(b.date_added).toLocaleDateString()}</div>
                </div>
                <table><thead><tr><th>Item Description</th><th>Serial Number</th><th style="text-align:center;">Qty</th><th style="text-align:right">Unit Price</th></tr></thead><tbody>${rows}</tbody></table>
                <table class="totals-table">
                    <tr><td style="text-align:right; font-weight:bold;">Parts Total:</td><td style="text-align:right;">₱${partsTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                    <tr><td style="text-align:right; font-weight:bold;">Labor Fee:</td><td style="text-align:right;">₱${laborFee.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                    <tr class="total-row"><td style="text-align:right;">Grand Total:</td><td style="text-align:right;">₱${grandTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                    <tr><td colspan="2" style="height:10px;"></td></tr>
                    <tr><td style="text-align:right; font-weight:bold; color:#a3aed0;">Payment Method:</td><td style="text-align:right; color:#a3aed0;">${b.payment_method || 'None'}</td></tr>
                    <tr><td style="text-align:right; font-weight:bold; color:#05cd99;">Amount Tendered:</td><td style="text-align:right; color:#05cd99;">₱${amountPaid.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                    ${change > 0 ? `<tr><td style="text-align:right; font-weight:bold; color:#f57f17;">Change:</td><td style="text-align:right; color:#f57f17;">₱${change.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>` : ''}
                    <tr><td style="text-align:right; font-weight:bold; color:#ee5d50;">Balance Due:</td><td style="text-align:right; color:#ee5d50; font-weight:bold;">₱${balanceDue.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                </table>
                <div class="terms"><b>WARRANTY POLICY & TERMS OF SERVICE</b><br>7 days replacement, 1 year service warranty. Physical damage, burn marks, bent pins, or liquid damage strictly voids the warranty.<br>Please present this receipt for any warranty claims. <b>No Receipt, No Box, No Warranty.</b><br><i>Notes: ${escapeHtml(b.notes) || 'None'}</i></div>
                <script>setTimeout(() => { window.print(); }, 500);<\/script>
                </body></html>
            `);
            w.document.close();
        }

        // --- NEW PAYMENT UI LOGIC ---
        function togglePayRefInput() {
            const method = document.getElementById('payMethod').value;
            const group = document.getElementById('payRefGroup');
            if(method === 'GCash' || method === 'Bank Transfer' || method === 'Cheque') { group.style.display = 'block'; } else { group.style.display = 'none'; document.getElementById('payRefNumber').value = ''; }
        }

        function toggleBalRefInput() {
            const method = document.getElementById('balModalMethod').value;
            const group = document.getElementById('balRefGroup');
            if(method === 'GCash' || method === 'Bank Transfer') { group.style.display = 'block'; } else { group.style.display = 'none'; document.getElementById('balRefNumber').value = ''; }
        }

        function openPaymentModal() {
            let partsTotal = 0;
            document.querySelectorAll('#partsBody tr').forEach(row => {
                const p = parseFloat(row.querySelector('.part-price').value) || 0;
                const q = parseFloat(row.querySelector('.part-qty').value) || 0;
                partsTotal += (p * q);
            });
            const labor = parseFloat(document.getElementById("laborFee").value) || 0;
            const grandTotal = partsTotal + labor;

            document.getElementById("payParts").innerText = "₱" + partsTotal.toLocaleString();
            document.getElementById("payLabor").innerText = "₱" + labor.toLocaleString();
            document.getElementById("payGrand").innerText = "₱" + grandTotal.toLocaleString();
            
            // Set the non-editable total amount
            document.getElementById("payTotalAmountRaw").value = grandTotal.toLocaleString('en-US', {minimumFractionDigits: 2});

            setPaymentType('Full'); 
            document.getElementById("payAmount").value = grandTotal;
            document.getElementById("payMethod").value = "Cash";
            togglePayRefInput(); 
            calculateBalance();

            document.getElementById("paymentModal").style.display = "block";
        }

        function closePaymentModal() { document.getElementById("paymentModal").style.display = "none"; }

        function setPaymentType(type) {
            currentPaymentType = type;
            document.getElementById("btnFull").className = type === 'Full' ? 'pay-opt-btn active' : 'pay-opt-btn';
            document.getElementById("btnPartial").className = type === 'Partial' ? 'pay-opt-btn active' : 'pay-opt-btn';
            
            const total = parseFloat(document.getElementById("payGrand").innerText.replace(/[^0-9.-]+/g,""));
            if (type === 'Full') { document.getElementById("payAmount").value = total; } else { document.getElementById("payAmount").value = ""; document.getElementById("payAmount").focus(); }
            calculateBalance();
        }

        function calculateBalance() {
            const total = parseFloat(document.getElementById("payGrand").innerText.replace(/[^0-9.-]+/g,"")) || 0;
            const paid = parseFloat(document.getElementById("payAmount").value) || 0;
            
            if (currentPaymentType === 'Full') {
                const change = paid - total;
                document.getElementById("balanceDisplay").innerText = change >= 0 ? "Change: ₱" + change.toLocaleString('en-US', {minimumFractionDigits: 2}) : "Insufficient Amount";
                document.getElementById("balanceDisplay").style.color = change >= 0 ? "#05cd99" : "#ee5d50";
            } else {
                const bal = total - paid;
                document.getElementById("balanceDisplay").innerText = "Balance Due: ₱" + (bal > 0 ? bal.toLocaleString('en-US', {minimumFractionDigits: 2}) : "0.00");
                document.getElementById("balanceDisplay").style.color = "#ee5d50";
            }
        }

        function submitFinalOrder() {
            const payAmount = parseFloat(document.getElementById("payAmount").value) || 0;
            const total = parseFloat(document.getElementById("payGrand").innerText.replace(/[^0-9.-]+/g,"")) || 0;

            if (currentPaymentType === 'Full' && payAmount < total) { alert("Full payment requires amount to be equal or greater than Total."); return; }
            if (currentPaymentType === 'Partial' && payAmount <= 0) { alert("Please enter a downpayment amount."); return; }

            executeSaveBuild(payAmount, currentPaymentType);
        }

        function saveQuoteOnly() {
            const id = document.getElementById("buildId").value;
            const b = builds.find(x => x.id == id);
            const existingPaid = b ? parseFloat(b.amount_paid || 0) : 0;
            executeSaveBuild(existingPaid);
        }

        function openActionModal(t,i) { targetId=i; if(t==='archive')document.getElementById("archiveModal").style.display='block'; if(t==='restore')document.getElementById("restoreModal").style.display='block'; if(t==='delete')document.getElementById("deleteModal").style.display='block'; }
        function closeActionModal(t) { targetId=null; if(t==='archive')document.getElementById("archiveModal").style.display='none'; if(t==='restore')document.getElementById("restoreModal").style.display='none'; if(t==='delete')document.getElementById("deleteModal").style.display='none'; }
        
        async function executeArchive() { if(targetId) await apiAction('DELETE', `&type=soft&id=${targetId}`, 'Archived'); }
        async function executeRestore() { if(targetId) await apiAction('POST', `&action=restore`, 'Restored', {id: targetId}); }
        async function executeDelete() { if(targetId) await apiAction('DELETE', `&type=hard&id=${targetId}`, 'Deleted'); }
        
        async function apiAction(m, p, msg, b=null) { 
            let o={method:m, credentials:'include', headers:{'X-CSRF-Token':CSRF_TOKEN}}; 
            if(b){o.body=JSON.stringify(b); o.headers["Content-Type"]="application/json";} 
            
            let url = API_URL;
            if (m === 'DELETE') { url += `?${p.substring(1)}`; } else { url += `?action=restore`; }

            await fetch(url, o); 
            closeActionModal('archive'); closeActionModal('restore'); closeActionModal('delete'); 
            loadBuilds(); 
            showSuccess(msg); 
        }

        function showSuccess(msg) { const p=document.getElementById("successPopup"); document.getElementById("successMessage").innerText=msg; p.style.display="flex"; setTimeout(()=>{p.style.display="none"},2000); }
        function openCompleteModal(id) { completeTargetId = id; document.getElementById("completeModal").style.display = "block"; }
        function closeCompleteModal() { document.getElementById("completeModal").style.display = "none"; completeTargetId = null; }
        
        async function executeComplete() { 
            if (completeTargetId) { 
                try { 
                    const res = await fetch(API_URL, { 
                        method: "PUT", credentials: 'include', headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN }, 
                        body: JSON.stringify({ id: completeTargetId, status: 'Completed' }) 
                    }); 
                    const data = await res.json();
                    if (data.error) { alert("❌ " + data.error); closeCompleteModal(); return; }
                    closeCompleteModal(); loadBuilds(); showSuccess(data.message || "Marked as Completed!"); 
                } catch (e) { console.error(e); alert("System error occurred while trying to complete."); } 
            } 
        }
        
        function changePage(d) { currentPage+=d; loadBuilds(); }
        function renderPaginationControls() { /* Standard */ }
        function toggleArchives() { isViewingArchived = !isViewingArchived; document.getElementById("archiveToggleBtn").innerHTML = isViewingArchived ? '<i class="fa-solid fa-arrow-left"></i> Active' : '<i class="fa-solid fa-box-archive"></i> Archives'; currentPage = 1; loadBuilds(); }

        window.onclick = function(e) { if(e.target == document.getElementById("buildModal")) closeModal(); if(e.target == document.getElementById("paymentModal")) closePaymentModal(); if(e.target == document.getElementById("pickerModal")) closePartPicker(); if(e.target == document.getElementById("warningModal")) closeWarningModal(); if(e.target == document.getElementById("validationModal")) closeValidationModal(); if(e.target == document.getElementById("archiveModal")) closeActionModal('archive'); }
        
        document.addEventListener("DOMContentLoaded", init);

// --- NEW SMART BALANCE PAYMENT LOGIC ---
function openBalanceModal(id, balance) {
            document.getElementById("balModalId").value = id;
            document.getElementById("balModalAmountRaw").value = balance;
            
            // Set the non-editable total amount
            document.getElementById("balModalAmountRawDisplay").value = "₱" + Number(balance).toLocaleString('en-US', {minimumFractionDigits: 2});

            document.getElementById("balModalInput").value = balance; 
            
            document.getElementById("balModalMethod").value = "Cash";
            toggleBalRefInput();
            document.getElementById("balChangeDisplay").style.display = "none";
            
            document.getElementById("balanceModal").style.display = "block";
            document.getElementById("balModalInput").focus();
        }

        function calculateBalChange() {
            const amount = parseFloat(document.getElementById('balModalInput').value) || 0;
            const maxBalance = parseFloat(document.getElementById('balModalAmountRaw').value) || 0;
            const changeDisplay = document.getElementById('balChangeDisplay');
            
            if (amount > maxBalance) {
                const change = amount - maxBalance;
                changeDisplay.innerText = "Change: ₱" + change.toLocaleString('en-US', {minimumFractionDigits: 2});
                changeDisplay.style.display = "block";
            } else {
                changeDisplay.style.display = "none";
            }
        }

        async function submitBalancePayment() {
            const id = document.getElementById("balModalId").value;
            const amount = parseFloat(document.getElementById("balModalInput").value);
            const method = document.getElementById("balModalMethod").value;
            const refNum = document.getElementById("balRefNumber").value;

            if (!amount || amount <= 0) { alert("Please enter a valid amount."); return; }

            try {
                const res = await fetch(API_URL + "?action=pay_balance", { 
                    method: "POST", headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN }, 
                    body: JSON.stringify({ id: id, amount: amount, payment_method: method, reference_number: refNum }) 
                });
                
                const result = await res.json();
                if (result.error) { alert(result.error); } else {
                    document.getElementById("balanceModal").style.display = "none";
                    let receiptMsg = `✅ Payment Successful!\n\n`;
                    if(result.payment_applied !== undefined) {
                        receiptMsg += `Amount Applied to Bill: ₱${Number(result.payment_applied).toLocaleString('en-US', {minimumFractionDigits: 2})}\n`;
                        if (result.change > 0) { receiptMsg += `💸 CASHIER: Please give ₱${Number(result.change).toLocaleString('en-US', {minimumFractionDigits: 2})} in change.\n`; }
                        receiptMsg += `Remaining Balance: ₱${Number(result.remaining_balance).toLocaleString('en-US', {minimumFractionDigits: 2})}\n`;
                    } else { receiptMsg += result.message; }
                    alert(receiptMsg);
                    loadBuilds(); 
                }
            } catch (e) { console.error(e); alert("Error processing payment."); }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const scanner = document.getElementById("masterSerialScanner");
            if(scanner) {
                scanner.addEventListener("keydown", async function(e) {
                    if (e.key === "Enter") {
                        e.preventDefault();
                        const serial = this.value.trim();
                        if (!serial) return;
                        try {
                            // FIX 1: Point directly to the reports API where find_by_serial is fully supported
                            const res = await fetch(`../api/reports_api.php?action=find_by_serial&sn=${encodeURIComponent(serial)}`);
                            const data = await res.json();
                            if (data.error) { alert("❌ " + data.error); this.value = ""; return; }
                            
                            const rows = document.querySelectorAll('#partsBody tr');
                            let assigned = false; let matchFound = false;

                            // FIX 2: Safely grab the product ID whether the API calls it 'product_id' or 'id'
                            const targetPid = data.product_id || data.id;

                            for (let row of rows) {
                                const pid = row.querySelector('.part-select').value;
                                const serialInput = row.querySelector('.part-serial');
                                const qtyInput = row.querySelector('.part-qty');
                                
                                if (pid == targetPid) {
                                    matchFound = true; 
                                    let existingSerials = serialInput.value.split(',').map(s => s.trim()).filter(s => s !== "");
                                    if (existingSerials.includes(serial)) { alert("⚠️ You already scanned this exact serial number!"); assigned = true; break; }
                                    if (existingSerials.length < parseInt(qtyInput.value)) {
                                        existingSerials.push(serial);
                                        serialInput.value = existingSerials.join(', ');
                                        serialInput.style.borderColor = "#05cd99"; 
                                        assigned = true;
                                        break;
                                    }
                                }
                            }
                            if (!assigned) {
                                if (matchFound) { alert(`⚠️ You already scanned enough serial numbers for ${data.name}. Please increase the 'Qty' in the table if you want to add more.`); } 
                                else { alert(`❌ This product (${data.name}) is not in your Quotation yet. Please click "Select Product / Service" to add it first.`); }
                            } else { this.value = ""; }
                        } catch (err) { console.error(err); alert("Scanning error or network issue."); }
                    }
                });
            }
        });
    </script>
</body>
</html>     