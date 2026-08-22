<?php 
session_start();
define('ACCESS_ALLOWED', true); 

if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

$allowed_roles = ['admin', 'operation_manager', 'branch_manager', 'inventory_staff'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    echo "<script>alert('⛔ Access Denied'); window.location.href='dashboard.php';</script>";
    exit;
}

if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PC Project - Receiving</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <script>const CSRF_TOKEN = "<?php echo $csrf_token; ?>";</script>
    <style>
        .receiving-card { background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .qty-input { width: 70px; padding: 6px; border-radius: 6px; border: 1px solid #ccc; text-align: center; font-weight: bold; }
        .defective-input { width: 70px; padding: 6px; border-radius: 6px; border: 1px solid #ee5d50; text-align: center; color: #ee5d50; font-weight: bold; }
        .badge-partial { background: #ffedd5; color: #ea580c; border: 1px solid #fdba74; padding: 3px 8px; border-radius: 6px; font-weight: bold; font-size: 11px; }
        .badge-ordered { background: #e0e7ff; color: #476eef; border: 1px solid #c7d2fe; padding: 3px 8px; border-radius: 6px; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <header>
            <div><h2>Receiving & Stock Entry</h2></div>
        </header>

        <div class="controls-container">
            <div style="font-size:14px; color:#a3aed0;">Log incoming stock deliveries against issued Purchase Orders.</div>
            <div class="action-buttons">
                <button class="btn-filter" onclick="fetchPendingPOs()"><i class="fa-solid fa-rotate"></i> Refresh Orders</button>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>PO Ref #</th>
                        <th>Supplier</th>
                        <th>Date Issued</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="poTableBody"></tbody>
            </table>
        </div>
    </main>

    <!-- DELIVERY DETAILS MODAL (Step 1) -->
    <div id="deliveryDetailsModal" class="modal" style="z-index: 2050;"> 
        <div class="modal-content" style="max-width: 400px;"> 
            <div class="modal-header"><h2><i class="fa-solid fa-receipt"></i> Delivery Info</h2><i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('deliveryDetailsModal').style.display='none'"></i></div>  
            <input type="hidden" id="recvReqId">
            <div style="margin-bottom:15px;"> 
                <label style="font-size:11px; font-weight:bold; color:#a3aed0;">Delivery Receipt (DR) #</label> 
                <input type="text" id="recvDrNumber" placeholder="Scan or type DR #" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px;"> 
            </div> 
            <div style="margin-bottom:15px;"> 
                <label style="font-size:11px; font-weight:bold; color:#a3aed0;">Delivery Date</label> 
                <input type="date" id="recvDelDate" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px;"> 
            </div> 
            <div style="margin-bottom:20px;"> 
                <label style="font-size:11px; font-weight:bold; color:#a3aed0;">Courier / Delivery Personnel</label> 
                <input type="text" id="recvDelMan" placeholder="Name of courier" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px;"> 
            </div>  
            <div class="modal-footer"><button class="btn-save" style="background:#476eef; width:100%;" onclick="proceedToProcessDelivery()">Next Step <i class="fa-solid fa-arrow-right"></i></button></div> 
        </div> 
    </div>

    <!-- PROCESS RECEIVING MODAL (Step 2) -->
    <div id="processRecvModal" class="modal" style="z-index: 2100;"> 
        <div class="modal-content" style="max-width: 750px;"> 
            <div class="modal-header"><h2><i class="fa-solid fa-box-open"></i> Log Received Items</h2><i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('processRecvModal').style.display='none'"></i></div> 
            <p style="font-size:12px; color:#a3aed0;">Scan product serials to automatically log received quantity. Specify defectives side-by-side.</p>  
            <div id="recvItemsContainer" style="max-height: 50vh; overflow-y: auto; padding-right: 10px;"></div> 
            <div class="modal-footer"> 
                <button class="btn-cancel" onclick="document.getElementById('processRecvModal').style.display='none'">Cancel</button> 
                <button class="btn-save" style="background:#05cd99;" onclick="submitReceiving()">Confirm & Restock</button> 
            </div> 
        </div> 
    </div>

    <!-- SCANNER MODAL -->
    <div id="scannerModal" class="modal" style="z-index: 2200;"> 
        <div class="modal-content" style="max-width: 400px;"> 
            <div class="modal-header"><h2 id="scannerTitle">Scan Serials</h2><i class="fa-solid fa-xmark close-btn" onclick="closeScanner()"></i></div>  
            <div style="background:#f4f7fe; padding:20px; border-radius:12px; margin-bottom:15px; text-align:center;"> 
                <input type="text" id="singleScannerInput" placeholder="Scan Barcode & Press Enter" style="width:100%; padding:15px; font-size:16px; border:2px solid #476eef; border-radius:8px; text-align:center; font-family:monospace;" onkeydown="handleScan(event)"> 
                <div style="margin-top:10px; font-size:14px; font-weight:bold; color:#111c44;" id="scannerCounter">Scanned: 0 / X</div> 
            </div>  
            <ul id="scannedList" style="list-style:none; padding:0; max-height:200px; overflow-y:auto; margin-bottom:15px; font-family:monospace; font-size:13px; color:#2b3674;"></ul>  
            <div class="modal-footer"><button class="btn-save" style="background:#111c44; width:100%;" onclick="closeScanner()">Done Scanning</button></div> 
        </div> 
    </div>

    <!-- RECEIPT MODAL (Step 3) -->
    <div id="recvReceiptModal" class="modal" style="z-index: 2300;">
        <div class="modal-content" style="max-width: 550px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-receipt"></i> Receiving Payable Receipt</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('recvReceiptModal').style.display='none'"></i>
            </div>
            
            <div style="background:#f8f9fc; border:1px dashed #476eef; padding:15px; border-radius:10px; margin-bottom:15px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="font-size:12px; color:#a3aed0; font-weight:bold;">PO REFERENCE</span>
                    <span style="font-size:14px; font-weight:900; color:#476eef;" id="rcptPoRef">-</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="font-size:12px; color:#a3aed0; font-weight:bold;">SUPPLIER</span>
                    <span style="font-size:14px; font-weight:700; color:#2b3674;" id="rcptSupplier">-</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="font-size:12px; color:#a3aed0; font-weight:bold;">PAYMENT MODE</span>
                    <span style="font-size:12px; background:#e0e7ff; color:#476eef; padding:2px 8px; border-radius:6px; font-weight:bold;" id="rcptPayMode">-</span>
                </div>
            </div>

            <table style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom:15px;">
                <thead>
                    <tr style="border-bottom:2px solid #eee;">
                        <th style="text-align:left; padding:8px;">Item Delivered</th>
                        <th style="text-align:center; padding:8px;">Qty Received</th>
                        <th style="text-align:right; padding:8px;">Unit Cost</th>
                        <th style="text-align:right; padding:8px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody id="rcptTableBody"></tbody>
            </table>

            <div style="display:flex; justify-content:space-between; align-items:center; background:#e8f5e9; padding:15px; border-radius:8px; border:1px solid #05cd99; margin-bottom:20px;">
                <span style="font-weight:bold; color:#2e7d32;">TOTAL AMOUNT PAYABLE:</span>
                <span style="font-size:20px; font-weight:900; color:#2e7d32;" id="rcptGrandTotal">₱0.00</span>
            </div>

            <div class="modal-footer" style="display:flex; justify-content:space-between;">
                <button class="btn-save" style="background:#476eef;" onclick="printReceivingReceipt()"><i class="fa-solid fa-print"></i> Print Voucher</button>
                <button class="btn-cancel" onclick="document.getElementById('recvReceiptModal').style.display='none'">Close</button>
            </div>
        </div>
    </div>

    <script>
        let activePOs = [];
        let deliveryInfo = {}; 
        let scannedSerials = {};  
        let currentScanItemId = null; 
        let currentScanMax = 0; 
        let lastReceivingReceipt = null;

        async function fetchPendingPOs() {
            try {
                const res = await fetch("../api/orders_api.php?action=get_incoming", { credentials: 'include' });
                const data = await res.json();
                
                if (data.error) {
                    console.error("API Error:", data.error);
                    return;
                }
                
                activePOs = data.shipments || [];
                renderPOTable();
            } catch(e) { 
                console.error("Error fetching POs:", e); 
            }
        }

        function renderPOTable() {
            const tbody = document.getElementById("poTableBody");
            tbody.innerHTML = "";

            if (!activePOs || activePOs.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:25px; color:#a3aed0;">No active purchase orders pending delivery.</td></tr>';
                return;
            }

            activePOs.forEach(p => {
                let isPartial = p.status === 'Partially Received' || p.status === 'Completed (Partial)';
                let statusBadge = isPartial 
                    ? `<span class="badge-partial">Partial Delivery</span>` 
                    : `<span class="badge-ordered">${escapeHtml(p.status || 'Issued')}</span>`;

                let rawDate = p.created_at || p.request_date || p.date_created || '';
                let displayDate = rawDate ? String(rawDate).split(' ')[0] : '-';

                tbody.innerHTML += `
                    <tr class="data-row">
                        <td><b>${escapeHtml(p.po_number || '#PO-' + p.id)}</b></td>
                        <td style="font-weight:bold; color:#476eef;">${escapeHtml(p.supplier_name || 'N/A')}</td>
                        <td style="font-size:13px;">${displayDate}</td>
                        <td>${statusBadge}</td>
                        <td>
                            <button class="btn-save" style="padding:6px 12px; font-size:12px; background:#476eef; cursor:pointer;" 
                                    onclick="startReceiving(${p.id})">
                                <i class="fa-solid fa-boxes-packing"></i> Receive 
                            </button>
                        </td>
                    </tr>
                `;
            });
        }

        function startReceiving(id) {
            document.getElementById('recvReqId').value = id;
            document.getElementById('recvDelDate').value = new Date().toISOString().split('T')[0];
            document.getElementById('recvDrNumber').value = '';
            document.getElementById('recvDelMan').value = '';
            document.getElementById('deliveryDetailsModal').style.display = 'block';
        }

        function proceedToProcessDelivery() {
            const drNumber = document.getElementById('recvDrNumber').value.trim();
            const deliveryMan = document.getElementById('recvDelMan').value.trim();

            if (!drNumber || !deliveryMan) {
                notifyWarning('Delivery receipt and delivery personnel are required before proceeding.');
                if (!drNumber) {
                    document.getElementById('recvDrNumber').focus();
                } else {
                    document.getElementById('recvDelMan').focus();
                }
                return;
            }

            deliveryInfo = { 
                dr_number: drNumber, 
                delivery_date: document.getElementById('recvDelDate').value, 
                delivery_man: deliveryMan 
            };  
            document.getElementById('deliveryDetailsModal').style.display = 'none';  
            
            const reqId = document.getElementById('recvReqId').value; 
            const shipment = activePOs.find(s => s.id == reqId); 
            const container = document.getElementById('recvItemsContainer'); 
            container.innerHTML = ''; 
            scannedSerials = {}; 

            shipment.items.forEach(i => { 
                const approved = parseInt(i.approved_qty || i.ordered_qty || i.quantity || i.requested_qty, 10) || 0;
                const received = parseInt(i.received_qty, 10) || 0;
                const defective = parseInt(i.defective_qty, 10) || 0;
                
                const remaining = approved - (received + defective); 
                scannedSerials[i.id] = []; 

                let smartSetupHtml = '';
                if (i.category === 'Uncategorized' || parseFloat(i.price) === 0) {
                    smartSetupHtml = `
                        <div style="background:#fff8e1; border:1px dashed #f57f17; padding:15px; border-radius:8px; margin-top:15px;">
                            <div style="font-size:12px; font-weight:bold; color:#f57f17; margin-bottom:10px;"><i class="fa-solid fa-triangle-exclamation"></i> NEW ITEM SETUP REQUIRED</div>
                            <div style="display:flex; gap:10px; margin-bottom:10px;">
                                <div style="flex:1;">
                                    <label style="font-size:10px; font-weight:bold; color:#2b3674;">Category <span style="color:red">*</span></label>
                                    <select class="recv-setup-cat" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">Select Category...</option>
                                        <option value="Processor">Processor</option><option value="Motherboard">Motherboard</option><option value="Graphics Card">Graphics Card</option><option value="Memory">Memory</option><option value="Storage">Storage</option><option value="Power Supply">Power Supply</option><option value="Case">Case</option><option value="Cooling System">Cooling System</option><option value="Peripherals">Peripherals</option> 
                                    </select>
                                </div>
                                <div style="flex:1;">
                                    <label style="font-size:10px; font-weight:bold; color:#2b3674;">Cost (₱) <span style="color:red">*</span></label>
                                    <input type="number" class="recv-setup-cost" value="${i.unit_cost || 0}" step="0.01" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                                </div>
                                <div style="flex:1;">
                                    <label style="font-size:10px; font-weight:bold; color:#2b3674;">Selling Price (₱) <span style="color:red">*</span></label>
                                    <input type="number" class="recv-setup-price" value="0" step="0.01" style="width:100%; padding:8px; border:1px solid #f57f17; border-radius:6px; outline:none;">
                                </div>
                            </div>
                            <div>
                                <label style="font-size:10px; font-weight:bold; color:#2b3674;">Specifications (Optional)</label>
                                <input type="text" class="recv-setup-specs" placeholder="e.g., 8GB RAM, 3.5GHz" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                            </div>
                        </div>
                    `;
                }

                container.innerHTML += ` 
                    <div class="recv-card" data-itemid="${i.id}" data-prodid="${i.product_id}" style="background:#f8f9fc; border:1px solid #e0e7ff; padding:15px; border-radius:12px; margin-bottom:15px;"> 
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px;"> 
                            <span style="font-weight:900; color:#2b3674; font-size:15px;">${escapeHtml(i.product_name)}</span> 
                            <span id="rem_badge_${i.id}" style="background:#e0e7ff; color:#476eef; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:bold; transition: 0.3s;">Remaining Pending: ${remaining}</span> 
                        </div>  
                        
                        <div style="display:flex; gap:15px; align-items:center;"> 
                            <div style="flex:1;"> 
                                <label style="font-size:10px; color:#05cd99; font-weight:bold;">RECEIVED STOCK</label> 
                                <input type="text" id="display_good_${i.id}" value="0 Units" readonly style="width:100%; padding:8px; border:1px solid #05cd99; border-radius:6px; font-weight:bold; background:#e8f5e9; color:#2e7d32; text-align:center;"> 
                            </div> 
                            <div style="flex:1;"> 
                                <label style="font-size:10px; color:#ee5d50; font-weight:bold;">DEFECTIVES</label> 
                                <input type="number" id="def_input_${i.id}" class="recv-defect" value="0" min="0" max="${remaining}" style="width:100%; padding:8px; border:1px solid #ee5d50; border-radius:6px; font-weight:bold;" oninput="updateRemainingBadge(${i.id}, ${remaining})"> 
                            </div> 
                            <div style="flex:1;"> 
                                <button type="button" id="btn_scan_${i.id}" style="background:#476eef; color:white; border:none; padding:10px 15px; border-radius:6px; font-weight:bold; cursor:pointer; width:100%; margin-top:14px;" onclick="openScanner(${i.id}, ${remaining})"> 
                                    <i class="fa-solid fa-barcode"></i> Scan 
                                </button> 
                            </div> 
                        </div> 
                        ${smartSetupHtml}
                    </div> 
                `; 
            }); 
            document.getElementById('processRecvModal').style.display = 'block'; 
        }

        // DYNAMIC BADGE CALCULATOR
        function updateRemainingBadge(itemId, maxRemaining) {
            const count = scannedSerials[itemId] ? scannedSerials[itemId].length : 0;
            const defectInput = document.getElementById(`def_input_${itemId}`);
            const defectCount = parseInt(defectInput.value, 10) || 0;
            
            let currentPending = maxRemaining - (count + defectCount);
            if (currentPending < 0) currentPending = 0; 
            
            const badge = document.getElementById(`rem_badge_${itemId}`);
            if (badge) {
                badge.innerText = `Remaining Pending: ${currentPending}`;
                if (currentPending === 0) {
                    badge.style.background = '#dcfce7';
                    badge.style.color = '#16a34a'; 
                } else {
                    badge.style.background = '#e0e7ff';
                    badge.style.color = '#476eef'; 
                }
            }
        }

        function openScanner(itemId, maxQty) { 
            currentScanItemId = itemId; 
            currentScanMax = parseInt(maxQty, 10);  
            document.getElementById('scannerCounter').innerText = `Scanned: ${scannedSerials[itemId].length} / ${currentScanMax}`; 
            renderScannedList();  
            document.getElementById('scannerModal').style.display = 'block'; 
            setTimeout(() => document.getElementById('singleScannerInput').focus(), 300); 
        } 

        function handleScan(e) { 
            if (e.key === 'Enter') { 
                e.preventDefault(); 
                const input = document.getElementById('singleScannerInput'); 
                const val = input.value.trim();  
                if (!val) return; 
                const currentList = scannedSerials[currentScanItemId];  

                if (currentList.length >= currentScanMax) { 
                    notifyWarning("Maximum quantity reached!"); 
                    input.value = ''; return; 
                } 
                if (currentList.includes(val)) { 
                    notifyWarning("You already scanned this serial!"); 
                    input.value = ''; return; 
                }  
                currentList.push(val); 
                input.value = '';  

                document.getElementById('scannerCounter').innerText = `Scanned: ${currentList.length} / ${currentScanMax}`; 
                renderScannedList();  

                if (currentList.length === currentScanMax) { 
                    notifySuccess("All items scanned!"); 
                } 
            } 
        } 

        function renderScannedList() { 
            const list = document.getElementById('scannedList'); 
            list.innerHTML = ''; 
            scannedSerials[currentScanItemId].forEach((sn, idx) => { 
                list.innerHTML += `<li style="padding:8px; border-bottom:1px solid #eee; display:flex; justify-content:space-between;"> 
                    <span><span style="color:#a3aed0; margin-right:10px;">${idx+1}.</span> ${escapeHtml(sn)}</span> 
                    <i class="fa-solid fa-times" style="color:red; cursor:pointer;" onclick="removeScanned(${idx})"></i> 
                </li>`; 
            }); 
        } 

        function removeScanned(index) { 
            scannedSerials[currentScanItemId].splice(index, 1); 
            document.getElementById('scannerCounter').innerText = `Scanned: ${scannedSerials[currentScanItemId].length} / ${currentScanMax}`; 
            renderScannedList(); 
        } 

        // AUTO-DEFECT CALCULATION ADDED HERE
        function closeScanner() { 
            const count = scannedSerials[currentScanItemId].length; 
            const btn = document.getElementById(`btn_scan_${currentScanItemId}`); 
            const goodDisplay = document.getElementById(`display_good_${currentScanItemId}`); 

            if (goodDisplay) goodDisplay.value = `${count} Units`; 

            // AUTOMATIC DEFECTIVE CALCULATION: Remaining target minus successfully scanned units
            const defectInput = document.getElementById(`def_input_${currentScanItemId}`);
            if (defectInput) {
                const defectiveCount = currentScanMax - count;
                defectInput.value = defectiveCount > 0 ? defectiveCount : 0;
            }

            if (count > 0) { 
                btn.style.background = '#05cd99'; 
                btn.innerHTML = `<i class="fa-solid fa-check"></i> Scanned (${count})`; 
            } else { 
                btn.style.background = '#476eef'; 
                btn.innerHTML = `<i class="fa-solid fa-barcode"></i> Scan`; 
            }  
            
            // Trigger the badge update visually
            updateRemainingBadge(currentScanItemId, currentScanMax);

            document.getElementById('scannerModal').style.display = 'none'; 
        }

        async function submitReceiving() { 
            const reqId = document.getElementById('recvReqId').value; 
            const cards = document.querySelectorAll('.recv-card'); 
            const items = []; 
            let hasError = false;
            let totalItemsLogged = 0;
            
            cards.forEach(card => { 
                const itemId = card.getAttribute('data-itemid'); 
                const prodId = card.getAttribute('data-prodid');
                const defect = parseInt(card.querySelector('.recv-defect').value, 10) || 0; 
                const serials = scannedSerials[itemId] || []; 
                const good = serials.length; 

                totalItemsLogged += (good + defect);

                const catInput = card.querySelector('.recv-setup-cat');
                let cat = catInput ? catInput.value : null;
                let cost = card.querySelector('.recv-setup-cost') ? card.querySelector('.recv-setup-cost').value : null;
                let price = card.querySelector('.recv-setup-price') ? card.querySelector('.recv-setup-price').value : null;
                let specs = card.querySelector('.recv-setup-specs') ? card.querySelector('.recv-setup-specs').value : null;

                if (catInput && good > 0 && (!cat || !cost || !price || parseFloat(price) <= 0)) {
                    notifyError(`Please complete the New Item Setup before receiving.`);
                    hasError = true; 
                    return;
                }

                items.push({ 
                    id: itemId,               
                    item_id: itemId,          
                    po_item_id: itemId,       
                    product_id: prodId, 
                    good_qty: good, 
                    received_qty: good,       
                    defective_qty: defect, 
                    remarks: '', 
                    serials: serials,
                    category: cat,
                    cost: cost,
                    price: price,
                    specs: specs
                }); 
            }); 

            if (hasError) return;

            if (totalItemsLogged === 0) {
                return notifyWarning("Please scan at least 1 unit or enter defective quantity before submitting.");
            }

            const btn = document.querySelector("#processRecvModal .btn-save"); 
            btn.innerText = "Processing..."; 
            btn.disabled = true; 

            const payload = { 
                po_id: reqId,
                request_id: reqId, 
                dr_number: deliveryInfo.dr_number, 
                delivery_date: deliveryInfo.delivery_date, 
                delivery_man: deliveryInfo.delivery_man, 
                items: items 
            }; 

            try { 
                const res = await fetch('../api/orders_api.php?action=receive_stock', { 
                    method: 'POST', 
                    headers: {'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN}, 
                    body: JSON.stringify(payload) 
                }); 
                const data = await res.json();  
                if (data.error) {
                    notifyError(data.error); 
                } else { 
                    document.getElementById('processRecvModal').style.display = 'none'; 
                    notifySuccess("Inventory Restocked!"); 
                    if (data.receipt) {
                        showReceivingReceipt(data.receipt);
                    }
                    fetchPendingPOs();
                } 
            } catch (err) { 
                notifyError("Network Error."); 
            } 

            btn.innerText = "Confirm & Restock"; 
            btn.disabled = false; 
        }

        function showReceivingReceipt(rcpt) {
            if (!rcpt) return;
            lastReceivingReceipt = rcpt;

            document.getElementById('rcptPoRef').innerText = `#PO-${rcpt.po_id || rcpt.id || 'N/A'}`;
            document.getElementById('rcptSupplier').innerText = rcpt.supplier_name || 'N/A';
            
            document.getElementById('rcptPayMode').innerText = rcpt.payment_mode || rcpt.payment_method || rcpt.payment_terms || 'N/A';

            const tbody = document.getElementById('rcptTableBody');
            tbody.innerHTML = '';

            const items = rcpt.items || [];
            let calculatedTotal = 0;

            if (items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:15px; color:#a3aed0;">No items received in this batch.</td></tr>';
            } else {
                items.forEach(i => {
                    const qty = parseInt(i.qty_received || i.good_qty || i.quantity, 10) || 0;
                    const cost = parseFloat(i.unit_cost || i.cost || i.price) || 0;
                    const subtotal = i.subtotal !== undefined ? parseFloat(i.subtotal) : (qty * cost);
                    
                    calculatedTotal += subtotal;

                    tbody.innerHTML += `
                        <tr style="border-bottom:1px solid #f4f7fe;">
                            <td style="padding:8px; font-weight:bold; color:#2b3674;">${escapeHtml(i.product_name || i.name || 'Item')}</td>
                            <td style="text-align:center; padding:8px; color:#05cd99; font-weight:bold;">${qty}</td>
                            <td style="text-align:right; padding:8px;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                            <td style="text-align:right; padding:8px; font-weight:bold; color:#476eef;">₱${subtotal.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        </tr>
                    `;
                });
            }

            const finalTotal = rcpt.total_payable !== undefined ? parseFloat(rcpt.total_payable) : calculatedTotal;
            document.getElementById('rcptGrandTotal').innerText = `₱${finalTotal.toLocaleString(undefined, {minimumFractionDigits:2})}`;
            document.getElementById('recvReceiptModal').style.display = 'block';
        }

        function printReceivingReceipt() {
            if (!lastReceivingReceipt) return;
            const rcpt = lastReceivingReceipt;
            
            let rows = rcpt.items.map(i => `
                <tr>
                    <td>${escapeHtml(i.product_name)}</td>
                    <td style="text-align:center;">${i.qty_received}</td>
                    <td style="text-align:right;">₱${i.unit_cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                    <td style="text-align:right; font-weight:bold;">₱${i.subtotal.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                </tr>
            `).join('');

            const w = window.open('', '', 'width=700,height=700');
            w.document.write(`
                <html><head><title>Receiving Payment Voucher #PO-${rcpt.po_id}</title>
                <style>
                    body { font-family: sans-serif; padding: 30px; color: #2b3674; }
                    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                    th, td { border-bottom: 1px solid #ddd; padding: 8px; font-size: 13px; }
                    th { background: #f8f9fc; text-align: left; }
                </style>
                </head><body>
                    <h2>PC PROJECT - RECEIVING VOUCHER</h2>
                    <p><b>PO Reference:</b> #PO-${rcpt.po_id}<br>
                    <b>Supplier:</b> ${escapeHtml(rcpt.supplier_name)}<br>
                    <b>Mode of Payment:</b> ${escapeHtml(rcpt.payment_mode)}</p>
                    <table>
                        <thead><tr><th>Product</th><th style="text-align:center;">Qty Received</th><th style="text-align:right;">Unit Cost</th><th style="text-align:right;">Subtotal</th></tr></thead>
                        <tbody>${rows}</tbody>
                    </table>
                    <h3 style="text-align:right; color:#2e7d32;">Total Amount Payable: ₱${rcpt.total_payable.toLocaleString(undefined, {minimumFractionDigits:2})}</h3>
                    <script>setTimeout(() => { window.print(); }, 500);<\/script>
                </body></html>
            `);
            w.document.close();
        }

        function escapeHtml(text) { 
            if(text === null || text === undefined) return ""; 
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;"); 
        }

        window.onclick = function(e) {
            if(e.target == document.getElementById('deliveryDetailsModal')) document.getElementById('deliveryDetailsModal').style.display = 'none';
            if(e.target == document.getElementById('processRecvModal')) document.getElementById('processRecvModal').style.display = 'none';
            if(e.target == document.getElementById('recvReceiptModal')) document.getElementById('recvReceiptModal').style.display = 'none';
            if(e.target == document.getElementById('scannerModal')) closeScanner();
        }

        document.addEventListener("DOMContentLoaded", fetchPendingPOs);
    </script>
</body>
</html>