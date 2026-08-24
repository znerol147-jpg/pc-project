<?php 
session_start();
define('ACCESS_ALLOWED', true); 

// 1. LOGIN CHECK
if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

// 2. PERMISSIONS: All standard roles + Cashier allowed here
$allowed_roles = ['admin', 'sales_associate', 'sales_manager', 'cashier'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: dashboard.php");
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Project - Point of Sale (POS)</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <script>
        const CURRENT_USER = "<?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'System'; ?>";
        const CSRF_TOKEN = "<?php echo $csrf_token; ?>";
    </script>
    <style>
        /* Standalone POS Specific Styles */
        .pos-container { display: flex; gap: 20px; margin-top: 15px; align-items: flex-start; }
        .pos-left { flex: 2; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border: 1px solid #e0e7ff; }
        .pos-right { flex: 1; background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); border: 1px solid #e0e7ff; position: sticky; top: 20px; }
        
        .batch-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .batch-table th { background: #f8f9fc; padding: 10px; text-align: left; font-size: 12px; color: #a3aed0; font-weight: 600; border-bottom: 1px solid #eee; }
        .batch-table td { padding: 8px; border-bottom: 1px solid #eee; }
        .batch-input { width: 100%; border: 1px solid #e0e0e0; padding: 8px; border-radius: 8px; font-size: 13px; }
        .batch-select { width: 100%; border: 1px solid #e0e0e0; padding: 8px; border-radius: 8px; font-size: 13px; background: white; }
        .btn-add-row { background: #e0e7ff; color: #476eef; border: none; padding: 10px; width: 100%; border-radius: 8px; font-weight: 600; cursor: pointer; margin-top: 10px; transition: 0.2s; }
        .btn-add-row:hover { background: #d0dbff; }
        
        .scan-box-wrapper { display: flex; gap: 10px; margin-bottom: 15px; background: #f4f7fe; padding: 15px; border-radius: 8px; border: 2px dashed #476eef; align-items: center; }
        .scan-input { border: none; background: transparent; font-family: monospace; font-weight: 700; font-size: 16px; color: #476eef; flex: 1; outline: none; }
        
        .payment-section { background: #f8f9fc; padding: 15px; border-radius: 8px; margin-top: 15px; border: 1px solid #e0e7ff; }
        .payment-row { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 10px; }
        .payment-label { font-weight: 600; color: #2b3674; }
        .total-display { font-size: 28px; font-weight: 900; color: #2b3674; text-align: right; }
        .big-money { font-size: 24px; font-weight: 800; width: 100%; text-align: right; padding: 10px; border: 2px solid #476eef; border-radius: 8px; margin-top: 5px; }
        .change-text { font-size: 24px; font-weight: 900; color: #05cd99; }
        
        #paymentRefGroup { display: none; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #ccc; }
        .ref-input { width: 100%; padding: 10px; border: 1px solid #476eef; border-radius: 5px; font-family: monospace; color: #476eef; font-weight: 700; }

        .payment-options { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 15px; }
        .pay-btn { background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 5px; text-align: center; cursor: pointer; transition: 0.2s; color: #64748b; font-size: 14px; font-weight: 700; display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .pay-btn i { font-size: 20px; margin-bottom: 4px; }
        .pay-btn:hover { border-color: #476eef; color: #476eef; background: #f4f7fe; }
        .pay-btn.active { background: #476eef; color: white; border-color: #476eef; box-shadow: 0 4px 10px rgba(71, 110, 239, 0.3); }
        .pay-btn.active i { color: white; }
    </style>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <header>
            <div><h2><i class="fa-solid fa-cash-register"></i> Point of Sale</h2></div>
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

        <form id="saleForm" class="pos-container">
            
            <!-- LEFT COLUMN: CART & SCANNER -->
            <div class="pos-left">
                <div style="display:flex; gap:10px; align-items:center; margin-bottom:15px;">
                    <div class="scan-box-wrapper" style="flex:1; margin-bottom:0;">
                        <i class="fa-solid fa-barcode fa-lg" style="color: #476eef;"></i>
                        <input type="text" id="masterScanInput" class="scan-input" placeholder="Scan Barcode or Type Product Name..." autocomplete="off">
                    </div>
                    <button type="button" class="btn-cancel" onclick="openClearScannerModal()" title="Clear scanner field"><i class="fa-solid fa-eraser"></i> Clear</button>
                </div>
                
                <div style="min-height: 400px; max-height: 500px; overflow-y: auto; border: 1px solid #f4f7fe; border-radius: 8px;">
                    <table class="batch-table">
                        <thead style="position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th style="width: 35%;">Product</th>
                                <th style="width: 10%;">Stock</th>
                                <th style="width: 25%;">Serial</th> 
                                <th style="width: 10%;">Qty</th>
                                <th style="width: 15%;">Subtotal</th>
                                <th style="width: 5%;"></th>
                            </tr>
                        </thead>
                        <tbody id="batchTableBody">
                            <!-- Items will populate here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- RIGHT COLUMN: PAYMENT -->
            <div class="pos-right">
                <div style="display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                    <span style="font-weight: 700; color: #a3aed0; font-size: 14px;">GRAND TOTAL</span>
                    <div class="total-display" id="grandTotalDisplay">₱0.00</div>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="font-weight: 600; font-size: 12px; color: #a3aed0;">Transaction Date</label>
                    <input type="date" id="recordDate" class="batch-input" value="<?php echo date('Y-m-d'); ?>">
                </div>
                
                <span style="font-weight: 600; font-size: 12px; color: #a3aed0; display:block; margin-bottom:8px;">Payment Method:</span>
                <div class="payment-options">
                    <div class="pay-btn active" onclick="selectPayment('Cash')"><i class="fa-solid fa-money-bill-wave"></i> Cash</div>
                    <div class="pay-btn" onclick="selectPayment('GCash')"><i class="fa-solid fa-mobile-screen"></i> GCash</div>
                    <div class="pay-btn" onclick="selectPayment('Bank Transfer')"><i class="fa-solid fa-building-columns"></i> Bank</div>
                    <div class="pay-btn" onclick="selectPayment('Cheque')"><i class="fa-solid fa-money-check-dollar"></i> Cheque</div>
                </div>
                <input type="hidden" id="paymentMethod" value="Cash">

                <div class="form-group" style="margin-top: 15px; background: #f4f7fe; padding: 15px; border-radius: 8px; border: 1px dashed #476eef;">
                    <label style="font-weight: 600; font-size: 12px; color: #2b3674; display: flex; justify-content: space-between; align-items: center;">
                        <span><i class="fa-solid fa-percent"></i> Tax Rate (Discount/Deduction %)</span>
                        <span id="taxAmountDisplay" style="color: #ee5d50; font-weight: 900; font-size: 14px;">- ₱0.00</span>
                    </label>
                    
                    <!-- TAX INPUT: Now restricted to Admin only -->
                    <input type="number" id="taxRate" class="batch-input" value="12" min="0" step="1" oninput="calculateBatchTotal()" 
                           style="margin-top: 8px; font-weight: 700; color: #ee5d50; border: 1px solid #ee5d50; <?php echo ($_SESSION['role'] !== 'admin') ? 'background-color: #f8f9fc; cursor: not-allowed; opacity: 0.7;' : ''; ?>" 
                           <?php echo ($_SESSION['role'] !== 'admin') ? 'readonly title="Only administrators can edit the tax rate."' : ''; ?>>
                </div>

                <div id="paymentRefGroup">
                    <input type="text" id="paymentRef" class="ref-input" placeholder="Ref No. / Txn ID">
                </div>
                
                <div style="margin-top:15px; background: #f8f9fc; padding: 15px; border-radius: 8px;">
                    <label style="font-weight: 600; font-size: 12px; color: #2b3674;">Amount Received:</label>
                    <input type="number" id="cashReceived" class="big-money" placeholder="0.00" oninput="calculateChange()">
                    
                    <div class="payment-row" style="margin-top:15px;">
                        <span class="payment-label">Change:</span>
                        <div id="changeDisplay" class="change-text">₱0.00</div>
                    </div>
                </div>

                <button type="submit" class="btn-save" id="btnSaveSale" style="width: 100%; margin-top: 20px; padding: 15px; font-size: 16px; font-weight: 900; letter-spacing: 1px;"><i class="fa-solid fa-print"></i> PAY & PRINT</button>
            </div>
        </form>
    </main>

    <!-- Success Popup -->
    <div id="successPopup" class="success-popup"><div class="success-icon"><i class="fa-solid fa-circle-check"></i></div><div class="success-title">Success!</div><div class="success-text" id="successMessage">Action completed.</div></div>

    <!-- CLEAR SCANNER CONFIRMATION MODAL -->
    <div id="clearScannerModal" class="modal" style="z-index: 2050;">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-eraser"></i> Clear Scanner</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="closeClearScannerModal()"></i>
            </div>
            <p style="font-size:14px; color:#64748b; margin:0 0 20px;">Are you sure you want to clear the scanner field?</p>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeClearScannerModal()">Cancel</button>
                <button type="button" class="btn-save" style="background:#ee5d50;" onclick="confirmClearScannerField()">Clear</button>
            </div>
        </div>
    </div>

    <script>
        const SALES_API = "../api/reports_api.php";
        const INVENTORY_API = "../api/api.php"; 

        let inventoryList = [];
        let currentGrandTotal = 0; 

        function openClearScannerModal() {
            document.getElementById('clearScannerModal').style.display = 'block';
        }

        function closeClearScannerModal() {
            document.getElementById('clearScannerModal').style.display = 'none';
        }

        function confirmClearScannerField() {
            document.getElementById('masterScanInput').value = '';
            closeClearScannerModal();
            document.getElementById('masterScanInput').focus();
        }

        document.addEventListener("DOMContentLoaded", function() {
            loadInventory();
            
            // Automatically focus the scanner when the page loads
            const scanInput = document.getElementById("masterScanInput");
            if(scanInput) {
                scanInput.focus();
                scanInput.addEventListener("keydown", async function(e) {
                    if (e.key === "Enter") {
                        e.preventDefault();
                        const val = this.value.trim(); 
                        if (val === "") { document.getElementById("cashReceived").focus(); return; } 

                        // PREVENT DUPLICATE SCANS
                        let isDuplicate = false;
                        document.querySelectorAll('#batchTableBody tr').forEach(row => {
                            const serialInput = row.querySelector('.serial-input');
                            if (serialInput && serialInput.value && serialInput.value.toLowerCase() === val.toLowerCase()) {
                                isDuplicate = true;
                            }
                        });

                        if (isDuplicate) {
                            alert("Duplicate Warning: This serial number has already been scanned in this transaction!");
                            this.value = "";
                            return;
                        }

                        const valLower = val.toLowerCase();
                        const item = inventoryList.find(i => (i.sku && i.sku.toLowerCase() === valLower) || (i.name && i.name.toLowerCase().includes(valLower)));
                        
                        if (item && item.stock > 0) {
                            // PREVENT ADDING BEYOND STOCK LIMIT
                            let currentCartQty = 0;
                            document.querySelectorAll('#batchTableBody tr').forEach(r => {
                                const sel = r.querySelector('.batch-select'); // Product Dropdown
                                if (sel && sel.value == item.id) {
                                    currentCartQty += parseInt(r.querySelector('.qty-input').value) || 0;
                                }
                            });

                            if (currentCartQty >= item.stock) {
                                alert(`Cannot add more. Only ${item.stock} unit(s) of ${item.name} are available in stock.`);
                                this.value = "";
                                return;
                            }

                            addBatchRow(item.id);
                            this.value = "";
                        } else {
                            try {
                                const res = await fetch(`${SALES_API}?action=find_by_serial&sn=${encodeURIComponent(val)}`);
                                const data = await res.json();
                                
                                if (data && data.id) {
                                    addBatchRow(data.id, data.scanned_serial);
                                    this.value = "";
                                    showSuccess("Item Scanned: " + data.scanned_serial);
                                } else {
                                    alert("Product or Serial not found (or not Available in stock).");
                                    this.select();
                                }
                            } catch (err) {
                                console.error(err);
                                alert("Error scanning serial.");
                            }
                        }
                    }
                });
            }
        });

        async function loadInventory() { 
            try { 
                const res = await fetch(INVENTORY_API + "?limit=-1", { credentials: 'include' }); 
                const data = await res.json(); 
                inventoryList = Array.isArray(data) ? data : []; 
            } catch (err) { 
                console.error("Failed to load inventory:", err); 
            } 
        }

        function selectPayment(method) {
            document.getElementById("paymentMethod").value = method;
            document.querySelectorAll('.pay-btn').forEach(btn => btn.classList.remove('active'));
            event.currentTarget.classList.add('active');

            const refGroup = document.getElementById("paymentRefGroup");
            const refInput = document.getElementById("paymentRef");
            
            if (method !== 'Cash') {
                refGroup.style.display = 'block';
                refInput.required = true;
                setTimeout(() => refInput.focus(), 100);
            } else {
                refGroup.style.display = 'none';
                refInput.required = false;
                refInput.value = "";
            }
        }

        function addBatchRow(pid = null, specificSerial = null) { 
            const tbody = document.getElementById("batchTableBody"); 
            if (!tbody) return;

            const rid = "row_" + Date.now();
            let opts = '<option value="">Select Product...</option>';
            
            if (inventoryList.length > 0) {
                inventoryList.forEach(i => { 
                    if(i.stock > 0) opts += `<option value="${i.id}" data-price="${i.price}" data-name="${escapeHtml(i.name)}" data-stock="${i.stock}" ${pid==i.id ? 'selected' : ''}>${escapeHtml(i.name)}</option>`; 
                });
            }

            tbody.insertAdjacentHTML('beforeend', `
                <tr id="${rid}">
                    <td><select class="batch-select" onchange="updateBatchRow(this)">${opts}</select></td>
                    <td><input type="text" class="batch-input stock-display" readonly style="background:#f4f7fe; color:#a3aed0;" value="-"></td>
                    <td><input type="text" class="batch-input serial-input" placeholder="Select Product First"></td>
                    <td><input type="number" class="batch-input qty-input" value="1" min="1" oninput="calculateBatchTotal()"></td>
                    <td><input type="text" class="batch-input subtotal-display" readonly value="0.00"></td>
                    <td style="text-align:center;"><i class="fa-solid fa-times" style="color:#ee5d50; cursor:pointer;" onclick="removeBatchRow('${rid}')"></i></td>
                </tr>
            `);
            
            if(pid) updateBatchRow(document.getElementById(rid).querySelector('select'), specificSerial);
        }

        async function updateBatchRow(selectElement, preSelectedSerial = null) {
            const row = selectElement.closest('tr');
            const stockDisplay = row.querySelector('.stock-display'); 
            const serialCell = row.querySelector('.serial-input').parentElement;
            const qtyInput = row.querySelector('.qty-input');
            
            if (!selectElement.value) {
                stockDisplay.value = "-";
                serialCell.innerHTML = '<input type="text" class="batch-input serial-input" placeholder="Select Product First" disabled>';
                qtyInput.max = "";
                calculateBatchTotal();
                return;
            }

            const option = selectElement.options[selectElement.selectedIndex];
            const stock = parseInt(option.getAttribute('data-stock'), 10);
            const pid = selectElement.value;
            
            row.setAttribute('data-price', option.getAttribute('data-price'));
            row.setAttribute('data-stock', stock); // Save stock to row for calculation checks
            stockDisplay.value = `${stock}`; 
            
            // Limit the quantity input to the max stock
            qtyInput.max = stock;

            if (preSelectedSerial) {
                serialCell.innerHTML = `<input type="text" class="batch-input serial-input" value="${preSelectedSerial}" readonly style="background:#e8f0fe; font-weight:700; color:#476eef; border:1px solid #476eef;">`;
                calculateBatchTotal();
                return; 
            }

            try {
                serialCell.innerHTML = '<input type="text" class="batch-input serial-input" value="Loading..." disabled>';
                const res = await fetch(`../api/reports_api.php?action=get_serials&id=${pid}`);
                const serials = await res.json();

                if (serials && serials.length > 0) {
                    let opts = ''; 
                    
                    // PREVENT DUPLICATE SERIALS: Gather serials already selected in OTHER rows
                    let usedSerials = [];
                    document.querySelectorAll('#batchTableBody tr').forEach(r => {
                        if (r !== row) { 
                            const sInput = r.querySelector('.serial-input');
                            if (sInput && sInput.value) usedSerials.push(sInput.value);
                        }
                    });

                    let hasAvailableOption = false;
                    serials.forEach(s => { 
                        // Only add the serial to the dropdown if it hasn't been used in the cart yet
                        if (!usedSerials.includes(s.serial_number)) {
                            opts += `<option value="${escapeHtml(s.serial_number)}">${escapeHtml(s.serial_number)}</option>`; 
                            hasAvailableOption = true;
                        }
                    });

                    if (hasAvailableOption) {
                        serialCell.innerHTML = `<select class="batch-select serial-input" style="background:#f4f7fe; font-weight:600;" onchange="calculateBatchTotal()">${opts}</select>`;
                    } else {
                        serialCell.innerHTML = '<input type="text" class="batch-input serial-input" value="No more available serials" disabled style="color: #ee5d50; border-color: #ee5d50;">';
                    }
                } else {
                    serialCell.innerHTML = '<input type="text" class="batch-input serial-input" placeholder="No Serials (Type Manual)">';
                }
            } catch (err) {
                console.error("Serial Fetch Error:", err);
                serialCell.innerHTML = '<input type="text" class="batch-input serial-input" placeholder="Error">';
            }
            calculateBatchTotal();
        }

        function calculateBatchTotal() { 
             let subtotal = 0; 
             
             document.querySelectorAll('#batchTableBody tr').forEach(r => { 
                 const p = parseFloat(r.getAttribute('data-price')) || 0; 
                 const maxStock = parseInt(r.getAttribute('data-stock'), 10) || 0;
                 let qtyInput = r.querySelector('.qty-input');
                 let q = parseInt(qtyInput.value) || 0; 

                 // Force QTY down if user types a number higher than stock
                 if (maxStock > 0 && q > maxStock) {
                     alert(`Quantity adjusted. Only ${maxStock} units available.`);
                     q = maxStock;
                     qtyInput.value = maxStock;
                 }

                 r.querySelector('.subtotal-display').value = (p * q).toFixed(2); 
                 subtotal += p * q; 
             }); 
             
             // Tax Calculation (DEDUCTED FROM TOTAL)
             const taxRate = parseFloat(document.getElementById("taxRate").value) || 0;
             const taxAmount = subtotal * (taxRate / 100);
             currentGrandTotal = subtotal - taxAmount; // <--- DEDUCTION 
             
             // Update Displays
             const taxDisplay = document.getElementById("taxAmountDisplay");
             if (taxDisplay) {
                 taxDisplay.innerText = "- ₱" + taxAmount.toLocaleString(undefined, {minimumFractionDigits: 2});
             }
             document.getElementById("grandTotalDisplay").innerText = "₱" + currentGrandTotal.toLocaleString(undefined, {minimumFractionDigits: 2}); 

             calculateChange(); 
         }

        function removeBatchRow(id) { 
            document.getElementById(id).remove(); 
            calculateBatchTotal(); 
        }

        function calculateChange() { 
            const c = parseFloat(document.getElementById("cashReceived").value) || 0; 
            const ch = c - currentGrandTotal; 
            const d = document.getElementById("changeDisplay"); 
            
            // Only block checkout if total > 0 and cash is insufficient
            if(currentGrandTotal > 0 && ch >= 0){
                d.innerText = "₱" + ch.toLocaleString(undefined, {minimumFractionDigits:2}); 
                d.style.color = "#05cd99"; 
                document.getElementById("btnSaveSale").disabled = false;
            } else if (currentGrandTotal > 0) {
                d.innerText = "Insufficient"; 
                d.style.color = "#ee5d50"; 
                document.getElementById("btnSaveSale").disabled = true;
            } else {
                d.innerText = "₱0.00"; 
                d.style.color = "#05cd99"; 
                document.getElementById("btnSaveSale").disabled = false;
            }
        }

        document.getElementById("saleForm").addEventListener("submit", async function(e) {
            e.preventDefault();
            
            const items = [];
            let hasDuplicates = false;
            const usedSerials = [];

            document.querySelectorAll('#batchTableBody tr').forEach(row => {
                const sel = row.querySelector('select');
                const qty = row.querySelector('.qty-input').value;
                const sub = row.querySelector('.subtotal-display').value;
                
                // Get serial value (either from input text or select dropdown)
                const serialElem = row.querySelector('.serial-input');
                const serialVal = serialElem ? serialElem.value.trim() : ""; 

                if(sel.value && qty > 0) {
                    // PREVENT DUPLICATE SELECTIONS ON SUBMIT
                    if (serialVal && serialVal !== "Loading..." && serialVal !== "Error") {
                        if (usedSerials.includes(serialVal.toLowerCase())) {
                            hasDuplicates = true;
                        }
                        usedSerials.push(serialVal.toLowerCase());
                    }

                    items.push({ 
                        product_id: sel.value, 
                        product_name: sel.options[sel.selectedIndex].getAttribute('data-name'), 
                        serial_number: serialVal, 
                        quantity: qty, 
                        total_price: sub 
                    });
                }
            });

            if (hasDuplicates) {
                alert("Duplicate Serial Numbers detected! You cannot sell the exact same unit twice. Please review your cart.");
                return;
            }

            if (items.length === 0) { alert("Please add at least one item to the cart!"); return; }
            
            let finalMethod = document.getElementById("paymentMethod").value;
            const refNo = document.getElementById("paymentRef").value;
            if (finalMethod !== 'Cash' && refNo) { finalMethod += ` (Ref: ${refNo})`; }

            const payload = { 
                items: items, 
                custom_date: document.getElementById("recordDate").value, 
                payment_method: finalMethod 
            };
            
            const cash = parseFloat(document.getElementById("cashReceived").value) || 0;

            try {
                const res = await fetch(SALES_API, { 
                    method: "POST", 
                    headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN }, 
                    body: JSON.stringify(payload) 
                });
                
                const rawText = await res.text();
                try {
                    const result = JSON.parse(rawText); 
                    if (result.message || result.transaction_id) { 
                        showSuccess("Payment Successful!");
                        
                        if(!result.date) result.date = document.getElementById("recordDate").value || new Date().toLocaleDateString();
                        if(!result.items) result.items = items; 
                        
                        // Calculate final tax values for the receipt
                        let finalSubtotal = 0;
                        items.forEach(i => finalSubtotal += parseFloat(i.total_price));
                        const finalTaxRate = parseFloat(document.getElementById("taxRate").value) || 0;
                        const finalTaxAmount = finalSubtotal * (finalTaxRate / 100);

                        printBatchReceipt(result, cash, (cash - currentGrandTotal), finalMethod, finalSubtotal, finalTaxRate, finalTaxAmount);
                        
                        // Clear Cart for next customer
                        document.getElementById("batchTableBody").innerHTML = "";
                        document.getElementById("cashReceived").value = "";
                        document.getElementById("paymentRef").value = "";
                        calculateBatchTotal();
                        document.getElementById("masterScanInput").focus();

                    } else { 
                        alert("System Error: " + (result.error || "Unknown error")); 
                    }
                } catch (jsonError) { alert("PHP CRASH ERROR:\n\n" + rawText); }
            } catch (err) { alert("Critical Network Error: " + err.message); }
        });

        function printBatchReceipt(data, cash, change, method, subtotal, taxRate, taxAmount) {
            let rowsHtml = ""; 
            let grandTotal = subtotal - taxAmount; // Deducted on receipt too
            
            data.items.forEach(item => {
                const price = Number(item.total_price); 
                const unitPrice = price / item.quantity; 
                const sn = item.serial_number || "-";
                rowsHtml += `<tr><td class="col-qty" style="text-align:center;">${item.quantity}</td><td class="col-desc">${escapeHtml(item.product_name)}</td><td class="col-serial" style="text-align:center;">${escapeHtml(sn)}</td><td class="col-price">₱${unitPrice.toLocaleString()}</td></tr>`;
            });
            
            openPrintWindow(data.transaction_id, data.date, rowsHtml, subtotal, taxRate, taxAmount, grandTotal, cash, change, method, "Walk-in Customer", "", "");
        }

        function openPrintWindow(ref, date, rows, subtotal, taxRate, taxAmount, total, cash, change, method, cName, cContact, cAddress) {
            let balance = 0;
            let paidAmount = parseFloat(cash) || 0;
            let totalAmount = parseFloat(total) || 0;
            if (paidAmount < totalAmount) { balance = totalAmount - paidAmount; }
            let dpLabel = "DP-Cash";
            if (method) {
                if (method.includes("Bank")) dpLabel = "DP-Bank";
                else if (method.includes("GCash")) dpLabel = "DP-GCash";
                else if (method.includes("Cheque")) dpLabel = "DP-Cheque";
            }
            
            // Convert REF to QUOTE for display consistency
            const displayRef = ref.replace("BUILD", "QUOTE");

            const w = window.open('', '', 'width=900,height=1100');
            w.document.write(`
                <html><head><title>Receipt - ${displayRef}</title><style>
                    @media print { @page { size: A4 portrait; margin: 0; } body { margin: 0; padding: 0; -webkit-print-color-adjust: exact; } }
                    body { font-family: Arial, sans-serif; font-size: 11px; color: #000; background: #fff; margin: 0; }
                    .page-container { width: 210mm; height: 296mm; padding: 15mm 20mm; box-sizing: border-box; position: relative; display: flex; flex-direction: column; overflow: hidden; }
                    .page-break { page-break-after: always; }
                    .header { display: flex; align-items: flex-start; margin-bottom: 20px; }
                    .logo-box { width: 100px; margin-right: 20px; } .logo-box img { width: 100%; height: auto; object-fit: contain; }
                    .company-info { margin-top: 10px; text-align: center; }
                    .company-name { font-size: 16px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 5px 0; }
                    .company-details { font-size: 10px; font-weight: 700; margin: 2px 0; text-transform: uppercase; }
                    .title { text-align: center; font-weight: 900; font-size: 14px; text-transform: uppercase; margin: 30px 0; letter-spacing: 1px; }
                    .customer-info { display: flex; justify-content: space-between; font-weight: 700; font-size: 11px; margin-bottom: 20px; }
                    .info-left { width: 60%; } .info-right { width: 30%; text-align: right; } .info-line { margin-bottom: 5px; }
                    .flex-grow { flex: 1; }
                    table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 11px; }
                    th { text-align: left; font-weight: 900; padding: 5px 0; border-bottom: 1px solid #fff; }
                    td { padding: 5px 0; vertical-align: top; font-weight: 500; }
                    .col-qty { width: 10%; } .col-desc { width: 40%; } .col-serial { width: 35%; text-align: center; } .col-price { width: 15%; text-align: right; }
                    .footer-section { display: flex; justify-content: space-between; margin-top: 10px; padding-top: 10px; }
                    .notes { width: 60%; font-size: 10px; color: #c0392b; font-weight: 700; line-height: 1.4; }
                    .note-label { color: #c0392b; font-weight: 900; margin-right: 5px; }
                    .totals { width: 35%; font-size: 11px; font-weight: 700; }
                    .total-row { display: flex; justify-content: space-between; margin-bottom: 4px; }
                    .val-total { color: #c0392b; font-weight: 900; } .val-paid { color: #27ae60; font-weight: 900; } .val-dp { color: #7f8c8d; font-weight: 900; } .val-bal { color: #f39c12; font-weight: 900; }
                    .signatures { display: flex; justify-content: space-between; margin-top: 50px; font-size: 10px; }
                    .sig-block { width: 40%; text-align: center; }
                    .sig-name { font-weight: 900; font-size: 11px; text-transform: uppercase; margin-bottom: 2px; }
                    .sig-role { font-style: italic; margin-bottom: 2px; font-weight: normal; } .sig-line { border-top: 1px solid #000; margin-top: 2px; padding-top: 5px; font-weight: 700; font-size: 9px; }
                    .w-header { text-align: center; margin-bottom: 20px; } .w-logo { width: 60px; margin-bottom: 5px; } .w-title { font-weight: 900; font-size: 14px; text-transform: uppercase; }
                    .policy-text { font-size: 10px; line-height: 1.4; margin-bottom: 8px; text-align: justify; }
                    .w-bold { font-weight: 800; } .w-italic { font-style: italic; font-size: 9px; text-decoration: underline; }
                    .w-list { margin: 5px 0 10px 15px; padding: 0; list-style: none; } .w-list li { font-size: 10px; margin-bottom: 2px; position: relative; } .w-list li:before { content: ">"; position: absolute; left: -10px; font-weight: bold; }
                    .w-table { width: 100%; border-collapse: collapse; margin: 15px 0; border: 2px solid #000; } .w-table th { background: #fff; border: 1px solid #000; text-align: center; font-weight: 900; font-size: 9px; padding: 5px; } .w-table td { border: 1px solid #000; height: 25px; }
                    .agreement { text-align: center; font-size: 9px; font-weight: 700; font-style: italic; margin: 20px 0; }
                    .w-footer-row { display: flex; justify-content: space-between; align-items: flex-end; margin-top: auto; padding-bottom: 10px; }
                    .w-sig-line { border-top: 2px solid #000; width: 180px; text-align: center; padding-top: 5px; font-weight: 800; font-size: 10px; }
                    .w-warning { text-align: center; color: #c0392b; font-weight: 900; font-size: 10px; flex: 1; margin: 0 10px; } .w-warning span { color: #000; font-weight: 500; font-size: 8px; display: block; margin-top: 2px; }
                </style></head>
                <body>
                    <div class="page-container page-break">
                        <div class="header"><div class="logo-box"><img src="../assets/img/logopc.png" onerror="this.style.display='none'"></div><div class="company-info"><p class="company-name">PC PROJECT I.T. SERVICES</p><p class="company-details">GF GOKING BUILDING, CORRALES AVENUE, CAGAYAN DE ORO CITY 9000</p><p class="company-details">CONTACT NO : 09171831487</p></div></div>
                        <div class="title">ACKNOWLEDGMENT</div>
                        <div class="customer-info"><div class="info-left"><div class="info-line">Name: ${cName}</div><div class="info-line">Contact #: ${cContact}</div><div class="info-line">Address: ${cAddress}</div></div><div class="info-right"><div class="info-line" style="margin-bottom: 25px;">Date: ${date}</div><div class="info-line">Ref ID: ${displayRef}</div></div></div>
                        <div class="flex-grow"><table><thead><tr><th class="col-qty">Qty</th><th class="col-desc">Product/Service</th><th class="col-serial">Serial #</th><th class="col-price">Price</th></tr></thead><tbody>${rows}</tbody></table></div>
                        <div class="footer-section">
                            <div class="notes"><span class="note-label">Note:</span>Please keep all the boxes for warranty purposes.<br>Serial number/s recorded via store database.<br>Any special warranty indicated in the official warranty policy.</div>
                            <div class="totals">
                                <div class="total-row"><span>Subtotal:</span> <span>₱${subtotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</span></div>
                                <div class="total-row"><span>Discount/Tax (${taxRate}%):</span> <span style="color:#c0392b;">- ₱${taxAmount.toLocaleString(undefined, {minimumFractionDigits: 2})}</span></div>
                                <div class="total-row" style="margin-top: 5px; padding-top: 5px; border-top: 1px dashed #000;">
                                    <span>Grand Total:</span> <span class="val-total">₱${totalAmount.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                                </div>
                                <div class="total-row"><span>Paid via:</span> <span class="val-paid">${method || 'Cash'}</span></div>
                                <div class="total-row"><span>${dpLabel}:</span> <span class="val-dp">₱${paidAmount.toLocaleString(undefined, {minimumFractionDigits: 2})}</span></div>
                                <div class="total-row"><span>Balance:</span> <span class="val-bal">₱${balance.toLocaleString(undefined, {minimumFractionDigits: 2})}</span></div>
                            </div>
                        </div>
                        <div class="signatures"><div class="sig-block"><div class="sig-name">${CURRENT_USER}</div><div class="sig-line">Prepared by: SIGNATURE OVER PRINTED NAME</div></div><div class="sig-block"><div class="sig-name"><br></div><div class="sig-line">Received by: SIGNATURE OVER PRINTED NAME</div></div></div>
                        <div class="signatures" style="margin-top: 40px; justify-content: flex-start;"><div class="sig-block"><div class="sig-name">${CURRENT_USER}</div><div class="sig-role">Cashier</div><div class="sig-line">Approved & Released by: SIGNATURE OVER PRINTED NAME</div></div></div>
                    </div>
                    <div class="page-container"><div class="w-header"><img src="../assets/img/logopc.png" class="w-logo" onerror="this.style.display='none'"><br><span class="company-name" style="font-size: 12px;">PC PROJECT I.T. SERVICES</span><br><span class="w-title">WARRANTY & REPLACEMENT POLICY</span></div>
                    <div class="flex-grow"><p class="policy-text">We stand by the quality of our products and offer the following warranty coverage:</p><p class="policy-text"><span class="w-bold">1-Year Warranty:</span> Applies to major parts such as the motherboard, processor, memory, graphics card, storage, 80+ certified PSU, and monitor. Should any of these components malfunction due to manufacturing defects, they will be repaired or replaced within one year of the purchase date.</p><p class="policy-text"><span class="w-bold">6-Month Warranty:</span> Applies to ordinary types of power supply units (PSU). Any defects related to manufacturing or performance within this period will be addressed.</p><p class="policy-text"><span class="w-bold">1-Week Warranty:</span> Peripherals including the keyboard, mouse, and headset are covered for 1 week from the purchase date. If any issues arise due to manufacturing defects within this timeframe, a replacement or repair will be offered.</p><p class="policy-text"><span class="w-bold">1-Week Replacement Policy:</span> Purchased items (excluding custom-built systems) can be replaced within one week of purchase if they are found to be defective or damaged upon receipt.</p><p class="policy-text w-italic">Disclaimer: Warranty coverage is subject to evaluation for special warranty to specific items as identified by technicians and sales team.</p><p class="policy-text">During the warranty period, all defective items will be subject to inspection. PC Project will replace defective items at no charge, provided that the client meets the warranty policy requirements and returns the item within the specified period.</p><ul class="w-list"><li>Limit on Replacements: Items can only be replaced twice within the warranty period.</li><li>Out-of-Stock Replacements: If the item is no longer available or has been phased out, PC Project reserves the right to offer an alternative brand/model based on the current market value or actual purchase price, whichever is lower. In the case of upgrades, additional payment may be required, subject to customer agreement.</li></ul><p class="policy-text">This warranty covers manufacturing defects and does not extend to damage caused by misuse, accidents, or unauthorized modifications. For any warranty-related claims, please contact our customer service team.</p><p class="policy-text w-bold">General Warranty Conditions</p><p class="policy-text">Warranty will be void under the following circumstances:</p><ul class="w-list"><li>Damage caused by accidents, misuse, misapplication, or abnormal causes (e.g., animal bites, wrong voltage, floods, earthquakes, etc.).</li><li>Tampering with the warranty seal or any modification of the product.</li><li>Unauthorized repairs or services outside of PC Project.</li><li>Alteration, defacing, or removal of the product's serial number.</li><li>Loss of product serial number, box, or any related materials.</li><li>Confiscation of items by authorities due to unlicensed software.</li></ul><table class="w-table"><thead><tr><th width="30%">SPECIAL WARRANTY ITEMS</th><th width="30%">WARRANTY COVERAGE</th><th width="20%">WARRANTY EXPIRY</th><th width="20%">EVALUATOR:</th></tr></thead><tbody><tr><td>&nbsp;</td><td></td><td></td><td></td></tr><tr><td>&nbsp;</td><td></td><td></td><td></td></tr></tbody></table><div class="agreement">CUSTOMER AGREEMENT<br><span style="font-weight: 400; font-style: normal;">By signing this document, you acknowledge the warranty and replacement terms and agree to the outlined conditions.<br>All items are received complete and in good condition.</span></div></div>
                    <div class="w-footer-row"><div class="w-sig-line">SIGNATURE:</div><div class="w-warning">NO BOX, NO RECEIPT, NO WARRANTY POLICY<span>All items valid for warranty as set out in this policy are indicated at the back of this document.</span></div><div class="w-sig-line" style="width: 100px;">DATE:</div></div></div>
                    <script>setTimeout(() => { window.print(); }, 1000);<\/script>
                </body></html>
            `);
            w.document.close();
        }

        function showSuccess(msg) { 
            document.getElementById("successMessage").innerText = msg; 
            document.getElementById("successPopup").style.display = "flex"; 
            setTimeout(() => document.getElementById("successPopup").style.display = "none", 2500); 
        }

        function escapeHtml(text) { 
            if(!text) return ""; 
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;"); 
        }
    </script>
</body>
</html>