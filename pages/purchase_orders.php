<?php 
session_start();
define('ACCESS_ALLOWED', true); 

if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

$allowed_roles = ['admin', 'operation_manager', 'branch_manager'];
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
    <title>PC Project - Purchase Orders</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <script>const CSRF_TOKEN = "<?php echo $csrf_token; ?>"; const ROLE = "<?php echo $_SESSION['role']; ?>";</script>
    <style>
        .low-stock-panel { background: #fff8e1; border: 1px dashed #f57f17; padding: 15px; border-radius: 12px; margin-bottom: 20px; }
        .req-cart-item { display: flex; justify-content: space-between; background: #f4f7fe; padding: 10px; border-radius: 8px; margin-bottom: 5px; }
        .req-cart-item i { color: #ee5d50; cursor: pointer; }
        .pay-mode-badge { background: #e0e7ff; color: #476eef; padding: 3px 8px; border-radius: 6px; font-weight: bold; font-size: 11px; }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <header>
            <div><h2>Purchase Orders</h2></div>
        </header>

        <div class="low-stock-panel">
            <h4 style="margin:0 0 10px 0; color:#f57f17;"><i class="fa-solid fa-triangle-exclamation"></i> Low Stock Alerts</h4>
            <div id="lowStockList" style="display:flex; gap:10px; flex-wrap:wrap; font-size:12px;">
                <span style="color:#a3aed0;">Scanning inventory...</span>
            </div>
        </div>

        <div class="controls-container">
            <div style="font-size:14px; color:#a3aed0;">Manage supplier purchase orders and stock requests.</div>
            <div class="action-buttons">
                <button class="btn-filter" id="archiveToggleBtn" onclick="toggleArchives()" style="margin-right: 10px;"><i class="fa-solid fa-box-archive"></i> Archives</button>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead><tr><th>PO Ref #</th><th>Supplier</th><th>Date</th><th>Payment Mode</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody id="reqTableBody"></tbody>
            </table>
        </div>
    </main>

    <!-- NEW REQUEST MODAL -->
    <div id="reqModal" class="modal" style="z-index: 2000;">
        <div class="modal-content" style="max-width: 500px;">
            <div class="modal-header"><h2><i class="fa-solid fa-clipboard-list"></i> Draft Purchase Request</h2><i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('reqModal').style.display='none'"></i></div>
            
            <label style="font-weight:bold; font-size:12px; color:#a3aed0;">1. Select Supplier</label>
            <select id="reqSupplier" style="width:100%; padding:10px; border-radius:8px; margin-bottom:15px; border:1px solid #ccc;"></select>

            <label style="font-weight:bold; font-size:12px; color:#a3aed0;">2. Add Products</label>
            <div style="margin-bottom:10px; font-size: 13px; display:flex; gap:15px; padding: 10px; background: #f8f9fc; border-radius: 8px;">
                <label style="cursor:pointer;"><input type="radio" name="prodType" value="existing" checked onchange="toggleProdType()"> Existing Product</label>
                <label style="cursor:pointer; color:#f57f17; font-weight:bold;"><input type="radio" name="prodType" value="new" onchange="toggleProdType()"> Request New Item</label>
            </div>

            <div id="existingProdGroup" style="display:flex; gap:10px; margin-bottom:15px;">
                <select id="reqProduct" style="flex:1; padding:10px; border-radius:8px; border:1px solid #ccc;"></select>
                <button type="button" onclick="addToCart('existing')" style="background:#476eef; color:white; border:none; border-radius:8px; padding:0 15px; font-weight:bold; cursor:pointer;">Add</button>
            </div>

            <div id="newProdGroup" style="display:none; gap:10px; margin-bottom:15px;">
                <input type="text" id="newProductName" placeholder="Type name of new product..." style="flex:1; padding:10px; border-radius:8px; border:1px solid #f57f17; outline:none;">
                <button type="button" onclick="addToCart('new')" style="background:#f57f17; color:white; border:none; border-radius:8px; padding:0 15px; font-weight:bold; cursor:pointer;">Add New</button>
            </div>

            <div id="reqCart" style="margin-bottom:20px; max-height:150px; overflow-y:auto;"></div>

            <div class="modal-footer">
                <button class="btn-cancel" onclick="document.getElementById('reqModal').style.display='none'">Cancel</button>
                <button class="btn-save" onclick="submitRequest()">Submit to Admin</button>
            </div>
        </div>
    </div>

    <!-- APPROVAL MODAL (SUPPLIER PO SPLITTING SUPPORTED) -->
    <div id="approveModal" class="modal" style="z-index: 2000;">
        <div class="modal-content" style="max-width: 750px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-check-double"></i> Create & Issue PO</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('approveModal').style.display='none'"></i>
            </div>
            <p style="font-size:12px; color:#a3aed0;">Assign approved quantities, unit costs, and mode of payment. Remove items that belong to other vendors to split into a separate PO.</p>
            
            <input type="hidden" id="approveReqId">
            
            <div style="display:flex; gap:15px; margin-bottom:15px;">
                <div style="flex:1;">
                    <label style="font-weight:bold; font-size:12px; color:#a3aed0;">Confirm Supplier</label>
                    <select id="approveSupplier" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-top:5px; font-weight:bold; color:#2b3674;"></select>
                </div>
                <div style="flex:1;">
                    <label style="font-weight:bold; font-size:12px; color:#a3aed0;">Mode of Payment</label>
                    <select id="approvePayMode" style="width:100%; padding:10px; border-radius:8px; border:1px solid #476eef; margin-top:5px; font-weight:bold; color:#2b3674; background:#f4f7fe;">
                        <option value="Cash">Cash</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Cash on Delivery (COD)" selected>Cash on Delivery (COD)</option>
                    </select>
                </div>
            </div>

            <table style="width:100%; font-size:13px; margin-bottom:20px; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="text-align:left; border-bottom:1px solid #eee; padding:8px;">Product</th>
                        <th style="border-bottom:1px solid #eee; padding:8px; text-align:center;">Approve Qty</th>
                        <th style="border-bottom:1px solid #eee; padding:8px; text-align:center;">Unit Cost (₱)</th>
                        <th style="border-bottom:1px solid #eee; padding:8px; text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody id="approveBody"></tbody>
            </table>

            <div class="modal-footer">
                <button class="btn-cancel" onclick="document.getElementById('approveModal').style.display='none'">Cancel</button>
                <button class="btn-save" style="background:#05cd99;" onclick="submitApproval()">Confirm Official Order</button>
            </div>
        </div>
    </div>

    <!-- ORDER DETAILS MODAL -->
    <div id="orderDetailsModal" class="modal" style="z-index: 2000;">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-file-invoice"></i> Purchase Order Details</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('orderDetailsModal').style.display='none'"></i>
            </div>

            <div style="display:flex; justify-content:space-between; margin-bottom: 20px; background:#f8f9fc; padding:15px; border-radius:8px; border:1px dashed #a3aed0;">
                <div>
                    <div style="font-size:12px; color:#a3aed0; font-weight:bold;">SUPPLIER</div>
                    <div style="font-size:16px; color:#2b3674; font-weight:900;" id="detSupplier">-</div>
                    
                    <div style="display:flex; gap: 30px; margin-top:10px;">
                        <div>
                            <div style="font-size:12px; color:#a3aed0; font-weight:bold;">DATE REQUESTED</div>
                            <div style="font-size:14px; color:#2b3674; font-weight:700;" id="detDate">-</div>
                        </div>
                        <div>
                            <div style="font-size:12px; color:#a3aed0; font-weight:bold;">PAYMENT MODE</div>
                            <div style="font-size:14px; color:#476eef; font-weight:700;" id="detPayMode">-</div>
                        </div>
                    </div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:12px; color:#a3aed0; font-weight:bold;">PO REF</div>
                    <div style="font-size:16px; color:#476eef; font-weight:900;" id="detReqId">-</div>
                    <div style="font-size:12px; color:#a3aed0; font-weight:bold; margin-top:10px;">STATUS</div>
                    <div id="detStatus" style="margin-top:2px;">-</div>
                </div>
            </div>

            <table style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom:20px;">
                <thead>
                    <tr>
                        <th style="text-align:left; border-bottom:2px solid #eee; padding:8px;">Product Description</th>
                        <th style="text-align:center; border-bottom:2px solid #eee; padding:8px;">Approved Qty</th>
                        <th style="text-align:center; border-bottom:2px solid #eee; padding:8px; color:#05cd99;">Received</th>
                        <th style="text-align:center; border-bottom:2px solid #eee; padding:8px; color:#ee5d50;">Defective</th>
                        <th style="text-align:right; border-bottom:2px solid #eee; padding:8px;">Unit Cost</th>
                        <th style="text-align:right; border-bottom:2px solid #eee; padding:8px;">Total Cost</th>
                    </tr>
                </thead>
                <tbody id="detItemsBody"></tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" style="text-align:right; font-weight:bold; padding:10px; border-top:2px solid #eee; color:#2b3674;">Grand Total Cost:</td>
                        <td style="text-align:right; font-weight:900; color:#476eef; font-size:16px; padding:10px; border-top:2px solid #eee;" id="detGrandTotal">₱0.00</td>
                    </tr>
                </tfoot>
            </table>

            <div class="modal-footer" style="display:flex; justify-content:space-between;">
                <div>
                    <button class="btn-save" style="background:#476eef;" onclick="printPO(currentViewPoId)"><i class="fa-solid fa-print"></i> Print Purchase Order</button>
                    <button id="btnClosePoEarly" class="btn-save" style="background:#ee5d50; display:none;" onclick="forceClosePO(currentViewPoId)"><i class="fa-solid fa-box-check"></i> Close PO Early</button>
                </div>
                <button class="btn-cancel" onclick="document.getElementById('orderDetailsModal').style.display='none'">Close</button>
            </div>
        </div>
    </div>

    <!-- ACTION CONFIRMATION MODALS -->
    <div id="archiveModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-orange"><i class="fa-solid fa-box-archive"></i></div><div class="delete-title">Archive Order?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('archive')">Cancel</button><button class="btn-archive-confirm" onclick="executeArchive()">Yes, Archive</button></div></div></div>
    <div id="restoreModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-green"><i class="fa-solid fa-rotate-left"></i></div><div class="delete-title">Restore Order?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('restore')">Cancel</button><button class="btn-restore-confirm" onclick="executeRestore()">Yes, Restore</button></div></div></div>

    <script>
        let reqCart = [];
        let requests = [];
        let isViewingArchived = false;
        let targetId = null;
        let currentViewPoId = null;

        async function init() {
            await fetchLowStock();
            await fetchDropdowns();
            await fetchRequests();

            const urlParams = new URLSearchParams(window.location.search);
            const prId = urlParams.get('pr_id');
            if (prId) {
                openApproveModal(prId);
            }
        }

        async function fetchLowStock() {
            try {
                const res = await fetch("../api/api.php?limit=-1", { credentials: 'include' });
                const data = await res.json();
                const inventoryList = Array.isArray(data) ? data : (data.inventory || []);
                const low = inventoryList.filter(i => i.stock <= 5 && i.is_archived == 0 && i.category !== 'Service');
                
                const div = document.getElementById("lowStockList");
                div.innerHTML = "";
                if(low.length === 0) {
                    div.innerHTML = "<span style='color:#2e7d32; font-weight:bold;'>Inventory is healthy.</span>";
                } else {
                    low.forEach(i => {
                        div.innerHTML += `<span style="background:white; border:1px solid #fbc02d; padding:4px 8px; border-radius:15px; color:#f57f17; font-weight:bold;">${i.name} (Only ${i.stock} left)</span>`;
                    });
                }
            } catch(e) { console.error("Low stock error:", e); }
        }

        function toggleProdType() {
            const type = document.querySelector('input[name="prodType"]:checked').value;
            if(type === 'existing') {
                document.getElementById('existingProdGroup').style.display = 'flex';
                document.getElementById('newProdGroup').style.display = 'none';
            } else {
                document.getElementById('existingProdGroup').style.display = 'none';
                document.getElementById('newProdGroup').style.display = 'flex';
                document.getElementById('newProductName').focus();
            }
        }

        async function fetchDropdowns() {
            try {
                const supRes = await fetch("../api/suppliers_api.php?limit=-1", { credentials: 'include' });
                const invRes = await fetch("../api/api.php?limit=-1", { credentials: 'include' });
                
                const supData = await supRes.json();
                const invData = await invRes.json();
                
                const supSel = document.getElementById("reqSupplier");
                const invSel = document.getElementById("reqProduct");
                
                const suppliersList = Array.isArray(supData) ? supData : (supData.suppliers || []);
                const inventoryList = Array.isArray(invData) ? invData : (invData.inventory || []);
                
                supSel.innerHTML = '<option value="" data-id="">-- Select Supplier --</option>';
                invSel.innerHTML = '<option value="">-- Select Product --</option>';

                suppliersList.forEach(s => { 
                    if(s.status === 'Active') supSel.innerHTML += `<option value="${s.company_name}" data-id="${s.id}">${s.company_name}</option>`; 
                });
                
                inventoryList.forEach(i => { 
                    if(i.category !== 'Service' && i.is_archived == 0) invSel.innerHTML += `<option value="${i.id}" data-name="${i.name}">${i.name}</option>`; 
                });
            } catch (err) { console.error("Error loading dropdowns:", err); }
        }

        function openRequestModal() {
            reqCart = [];
            renderCart();
            const radioExisting = document.querySelector('input[name="prodType"][value="existing"]');
            if(radioExisting) { radioExisting.checked = true; toggleProdType(); }
            document.getElementById("reqModal").style.display = "block";
        }

        function addToCart(type) {
            if(type === 'existing') {
                const sel = document.getElementById("reqProduct");
                if (sel.selectedIndex <= 0) return notifyWarning("Please select a product first.");
                const id = sel.value;
                const name = sel.options[sel.selectedIndex].getAttribute('data-name');
                if(reqCart.some(item => item.id == id && item.is_new === false)) return notifyWarning("Item already in request list.");
                reqCart.push({ id: id, name: name, is_new: false });
                sel.value = "";
            } else {
                const input = document.getElementById("newProductName");
                const name = input.value.trim();
                if(!name) return notifyWarning("Please enter a product name.");
                if(reqCart.some(item => item.name.toLowerCase() === name.toLowerCase())) return notifyWarning("Item already in request list.");
                reqCart.push({ id: null, name: name, is_new: true });
                input.value = "";
            }
            renderCart();
        }

        function renderCart() {
            const div = document.getElementById("reqCart");
            div.innerHTML = "";
            reqCart.forEach((item, index) => {
                let badge = item.is_new ? '<span style="background:#fff8e1; color:#f57f17; padding:2px 6px; border-radius:4px; font-size:10px; margin-left:5px;">NEW ITEM</span>' : '';
                div.innerHTML += `<div class="req-cart-item"><span>${escapeHtml(item.name)} ${badge}</span> <i class="fa-solid fa-times" onclick="removeFromCart(${index})"></i></div>`;
            });
        }
        
        function removeFromCart(index) { reqCart.splice(index, 1); renderCart(); }

        async function submitRequest() {
            if(reqCart.length === 0) return notifyWarning("Add at least one product.");
            
            const supSel = document.getElementById("reqSupplier");
            if(supSel.selectedIndex <= 0) return notifyWarning("Please select a supplier.");
            
            const suppName = supSel.value;
            const suppId = supSel.options[supSel.selectedIndex].getAttribute('data-id');

            const payload = { supplier_name: suppName, supplier_id: suppId, items: reqCart };
            const btn = document.querySelector("#reqModal .btn-save");
            btn.innerText = "Submitting..."; btn.disabled = true;

            try {
                const res = await fetch("../api/orders_api.php?action=create_request", {
                    method: "POST", headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN }, body: JSON.stringify(payload)
                });
                const data = await res.json();
                if(data.error) notifyError(data.error);
                else {
                    document.getElementById("reqModal").style.display = "none";
                    notifySuccess("Request Sent to Admin!");
                    fetchRequests();
                }
            } catch(e) { notifyError("Error submitting request."); }
            
            btn.innerText = "Submit to Admin"; btn.disabled = false;
        }

        function toggleArchives() { 
            isViewingArchived = !isViewingArchived; 
            document.getElementById("archiveToggleBtn").innerHTML = isViewingArchived ? '<i class="fa-solid fa-arrow-left"></i> Active Orders' : '<i class="fa-solid fa-box-archive"></i> Archives'; 
            fetchRequests(); 
        }

        async function fetchRequests() {
            try {
                const res = await fetch("../api/orders_api.php?action=get_orders", { credentials: 'include' });
                if (!res.ok) {
                    const errorText = await res.text();
                    console.error("Server Error Response:", errorText);
                    return;
                }

                const data = await res.json();
                requests = data.orders || data.requests || [];
                renderTable();
            } catch(e) { 
                console.error("Error fetching orders:", e); 
            }
        }

        function renderTable() {
            const tbody = document.getElementById("reqTableBody");
            tbody.innerHTML = "";
            if(requests.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px; color:#a3aed0;">No purchase orders found.</td></tr>';
                return;
            }

            requests.forEach(r => {
                let badge = "badge-pending"; 
                if(r.status === 'Ordered' || r.status === 'Issued') badge = "badge-verified"; 
                if(r.status === 'Partially Received') badge = "badge-returned"; 
                if(r.status === 'Fully Received') badge = "badge-delivered"; 

                let payMode = r.payment_terms || r.payment_mode || 'COD';
                let reqDate = r.created_at || r.date_created || r.request_date || r.pr_date || '-';
                if (reqDate !== '-') reqDate = reqDate.split(' ')[0];

                let btns = `<div class="action-btn print-btn" onclick="viewOrderDetails(${r.id})" title="View Details"><i class="fa-solid fa-eye"></i></div>`;
                if(r.status === 'Issued' || r.status === 'Fully Received' || r.status === 'Partially Received') {
                    btns += `<div class="action-btn print-btn" style="background:#e0e7ff; color:#476eef;" onclick="printPO(${r.id})" title="Print PO"><i class="fa-solid fa-print"></i></div>`;
                }

                if (!isViewingArchived) {
                    if((r.status === 'Pending' || r.status === 'Pending Approval' || r.status === 'Partially Processed') && ROLE === 'admin') {
                        btns += `<div class="action-btn edit-btn" onclick="openApproveModal(${r.id})" title="Approve & Order"><i class="fa-solid fa-check-double"></i></div>`;
                    }
                    btns += `<div class="action-btn archive-btn" onclick="openActionModal('archive', ${r.id})" title="Archive Order"><i class="fa-solid fa-box-archive"></i></div>`;
                } else {
                    btns += `<div class="action-btn edit-btn" onclick="openActionModal('restore', ${r.id})" title="Restore Order"><i class="fa-solid fa-rotate-left"></i></div>`;
                }

                tbody.innerHTML += `
                    <tr class="data-row">
                        <td><b>#PO-${r.po_number || r.id}</b></td>
                        <td style="font-weight:bold; color:#476eef;">${escapeHtml(r.supplier_name || 'Unassigned')}</td>
                        <td style="font-size:13px;">${reqDate}</td>
                        <td><span class="pay-mode-badge">${escapeHtml(payMode)}</span></td>
                        <td><span class="status-badge ${badge}">${r.status}</span></td>
                        <td><div class="action-group" style="justify-content: flex-start;">${btns}</div></td>
                    </tr>
                `;
            });
        }

        function viewOrderDetails(id) {
            const req = requests.find(r => r.id == id);
            if(!req) return;
            currentViewPoId = id;

            const poNum = req.po_number ? req.po_number : req.id;
            document.getElementById('detReqId').innerText = poNum.toString().startsWith('PO-') ? `#${poNum}` : `#PO-${poNum}`;
            document.getElementById('detSupplier').innerText = req.supplier_name || 'Unassigned';

            let rawDate = req.created_at || req.date_created || req.request_date || req.pr_date || '-';
            document.getElementById('detDate').innerText = rawDate !== '-' ? rawDate.split(' ')[0] : '-';
            document.getElementById('detPayMode').innerText = req.payment_terms || req.payment_mode || 'Cash on Delivery (COD)';

            let badge = "background:#fff8e1; color:#f57f17; border:1px solid #ffecb3;";
            if(req.status === 'Issued' || req.status === 'Ordered') badge = "background:#e0e7ff; color:#476eef; border:1px solid #c7d2fe;";
            if(req.status === 'Partially Received') badge = "background:#ffedd5; color:#ea580c; border:1px solid #fdba74;";
            if(req.status === 'Fully Received') badge = "background:#dcfce7; color:#16a34a; border:1px solid #bbf7d0;";

            document.getElementById('detStatus').innerHTML = `<span style="padding:4px 10px; border-radius:12px; font-size:11px; font-weight:bold; ${badge}">${req.status}</span>`;

            const closeBtn = document.getElementById('btnClosePoEarly');
            if (req.status === 'Partially Received' || req.status === 'Issued') {
                closeBtn.style.display = 'inline-block';
            } else {
                closeBtn.style.display = 'none';
            }

            const tbody = document.getElementById('detItemsBody');
            tbody.innerHTML = '';
            let grandTotal = 0;

            (req.items || []).forEach(i => {
                const qty = parseInt(i.ordered_qty || i.approved_qty || i.requested_qty, 10) || 0;
                const cost = parseFloat(i.unit_cost) || 0;
                const total = qty * cost;
                grandTotal += total;

                tbody.innerHTML += `
                    <tr>
                        <td style="padding:10px; font-weight:bold; color:#2b3674;">${escapeHtml(i.product_name)}</td>
                        <td style="text-align:center; padding:10px;">${qty > 0 ? qty : '<span style="color:#a3aed0;">Pending</span>'}</td>
                        <td style="text-align:center; padding:10px; color:#05cd99; font-weight:bold;">${i.received_qty || 0}</td>
                        <td style="text-align:center; padding:10px; color:#ee5d50; font-weight:bold;">${i.defective_qty || 0}</td>
                        <td style="text-align:right; padding:10px;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        <td style="text-align:right; padding:10px; font-weight:bold; color:#476eef;">₱${total.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                    </tr>
                `;
            });

            document.getElementById('detGrandTotal').innerText = `₱${grandTotal.toLocaleString(undefined, {minimumFractionDigits:2})}`;
            document.getElementById('orderDetailsModal').style.display = 'block';
        }

        async function forceClosePO(id) {
            if(!confirm("Are you sure you want to close this PO early? Unreceived balance items will be canceled and no longer expected.")) return;
            try {
                const res = await fetch(`../api/orders_api.php?action=close_po_early&request_id=${id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-Token': CSRF_TOKEN }
                });
                const data = await res.json();
                if(data.error) notifyError(data.error);
                else {
                    notifySuccess("Purchase Order Finalized!");
                    document.getElementById('orderDetailsModal').style.display = 'none';
                    fetchRequests();
                }
            } catch(e) { notifyError("Network error."); }
        }

        function printPO(id) {
            const req = requests.find(r => r.id == id);
            if (!req) return;

            let rows = (req.items || []).map(i => {
                const qty = parseInt(i.ordered_qty || i.approved_qty || i.requested_qty, 10) || 0;
                const cost = parseFloat(i.unit_cost) || 0;
                const total = qty * cost;
                return `<tr>
                    <td>${escapeHtml(i.product_name)}</td>
                    <td style="text-align:center;">${qty}</td>
                    <td style="text-align:right;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                    <td style="text-align:right; font-weight:bold;">₱${total.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                </tr>`;
            }).join('');

            let grandTotal = (req.items || []).reduce((sum, i) => {
                const qty = parseInt(i.ordered_qty || i.approved_qty || i.requested_qty, 10) || 0;
                return sum + (qty * (parseFloat(i.unit_cost) || 0));
            }, 0);

            const poNum = req.po_number ? req.po_number : `#PO-${req.id}`;
            let rawDate = req.created_at || req.request_date || req.date_created || '-';

            const w = window.open('', '', 'width=800,height=800');
            w.document.write(`
                <html><head><title>Purchase Order ${poNum}</title>
                <style>
                    body { font-family: sans-serif; padding: 40px; color: #2b3674; max-width: 800px; margin: auto; }
                    .header { text-align: center; border-bottom: 2px solid #f4f7fe; padding-bottom: 20px; margin-bottom: 20px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border-bottom: 1px solid #f4f7fe; padding: 12px; text-align: left; font-size: 14px; }
                    th { background: #f8f9fc; font-weight: 800; font-size: 12px; color: #a3aed0; }
                    .totals { float: right; margin-top: 20px; font-size: 18px; font-weight: 900; color: #476eef; }
                </style>
                </head><body>
                <div class="header">
                    <h1 style="margin:0; color:#111c44;">PC PROJECT</h1>
                    <p style="margin:5px 0 0; color:#a3aed0; font-size:13px;">PURCHASE ORDER DOCUMENT</p>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <div>
                        <b>Supplier:</b> ${escapeHtml(req.supplier_name || 'Unassigned')}<br>
                        <b>Payment Mode:</b> ${escapeHtml(req.payment_terms || req.payment_mode || 'Cash on Delivery (COD)')}
                    </div>
                    <div style="text-align:right;">
                        <b>PO Ref:</b> ${poNum}<br>
                        <b>Date Issued:</b> ${rawDate !== '-' ? rawDate.split(' ')[0] : '-'}
                    </div>
                </div>
                <table>
                    <thead><tr><th>Product Description</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Unit Cost</th><th style="text-align:right;">Total Cost</th></tr></thead>
                    <tbody>${rows}</tbody>
                </table>
                <div class="totals">Grand Total: ₱${grandTotal.toLocaleString(undefined, {minimumFractionDigits:2})}</div>
                
                <div style="margin-top: 60px; display: flex; justify-content: space-between;">
                    <div>
                        <p style="font-size:12px; color:#a3aed0;">PREPARED BY</p>
                        <p style="margin-top:30px; font-weight:bold;">${escapeHtml(req.issuer_name || 'Operations Manager')}</p>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-size:12px; color:#a3aed0;">AUTHORIZED SIGNATURE / APPROVAL</p>
                        <div style="margin-top:20px; border-bottom:1px solid #111; width:200px; display:inline-block;"></div>
                        <p style="margin-top:5px; font-weight:bold; color:#2b3674;">${escapeHtml(req.approved_by_name || 'Admin Approval Stamp')}</p>
                    </div>
                </div>

                <script>setTimeout(() => { window.print(); }, 500);<\/script>
                </body></html>
            `);
            w.document.close();
        }

        function openActionModal(type, id) {
            targetId = id;
            if(type === 'archive') document.getElementById('archiveModal').style.display = 'block';
            if(type === 'restore') document.getElementById('restoreModal').style.display = 'block';
        }
        function closeActionModal(type) {
            targetId = null;
            if(type === 'archive') document.getElementById('archiveModal').style.display = 'none';
            if(type === 'restore') document.getElementById('restoreModal').style.display = 'none';
        }

        async function executeArchive() {
            if(!targetId) return;
            try {
                await fetch(`../api/orders_api.php?id=${targetId}`, { method: 'DELETE', headers: { 'X-CSRF-Token': CSRF_TOKEN }});
                notifySuccess("Order Archived");
                closeActionModal('archive'); fetchRequests();
            } catch(e) { notifyError("Network Error"); }
        }

        async function executeRestore() {
            if(!targetId) return;
            try {
                await fetch(`../api/orders_api.php?action=restore`, { 
                    method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
                    body: JSON.stringify({id: targetId}) 
                });
                notifySuccess("Order Restored");
                closeActionModal('restore'); fetchRequests();
            } catch(e) { notifyError("Network Error"); }
        }

        async function openApproveModal(id) {
            let req = null;
            try {
                const res = await fetch(`../api/orders_api.php?action=get_request_details&pr_id=${id}`, { credentials: 'include' });
                const data = await res.json();
                if (data.request) req = data.request;
            } catch (e) {
                console.error("Failed to load details via API", e);
            }

            if (!req) {
                req = requests.find(r => r.id == id);
            }

            if (!req) {
                return notifyError("Purchase Request not found.");
            }
            
            document.getElementById("approveReqId").value = req.id;
            const approveSupSel = document.getElementById("approveSupplier");
            approveSupSel.innerHTML = document.getElementById("reqSupplier").innerHTML;

            const tbody = document.getElementById("approveBody");
            tbody.innerHTML = "";
            
            (req.items || []).forEach(i => {
                const qty = i.requested_qty || i.approved_qty || 1;
                const cost = i.unit_cost || 0;
                const pName = i.product_name || i.item_name || 'Item';

                tbody.innerHTML += `
                    <tr data-pritemid="${i.id}" data-productid="${i.product_id || ''}" data-productname="${escapeHtml(pName)}">
                        <td style="padding:10px 0; font-weight:bold; color:#2b3674;">${escapeHtml(pName)}</td>
                        <td style="text-align:center;"><input type="number" class="app-qty" min="1" value="${qty}" style="width:60px; padding:5px; border-radius:4px; border:1px solid #ccc; text-align:center;"></td>
                        <td style="text-align:center;"><input type="number" class="app-cost" min="0" step="0.01" value="${cost}" placeholder="Cost per unit" style="width:110px; padding:5px; border-radius:4px; border:1px solid #ccc; text-align:right;"></td>
                        <td style="text-align:center;">
                            <button type="button" onclick="removeApproveRow(this)" style="background:#ffebee; color:#ee5d50; border:none; padding:6px 10px; border-radius:6px; cursor:pointer; font-size:12px;" title="Exclude from this PO">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            document.getElementById("approveModal").style.display = "block";
        }

        function removeApproveRow(btn) {
            const row = btn.closest('tr');
            row.remove();
            
            const remainingRows = document.querySelectorAll("#approveBody tr");
            if (remainingRows.length === 0) {
                document.getElementById("approveBody").innerHTML = `<tr><td colspan="4" style="text-align:center; color:#f57f17; padding:15px;">All items removed. Excluded items will remain pending in the PR.</td></tr>`;
            }
        }

        async function submitApproval() {
            const reqId = document.getElementById("approveReqId").value;
            const approveSupSel = document.getElementById("approveSupplier");
            const payMode = document.getElementById("approvePayMode").value;
            
            if(approveSupSel.selectedIndex <= 0) return notifyWarning("Please confirm a supplier for this order.");
            
            const suppId = approveSupSel.options[approveSupSel.selectedIndex].getAttribute('data-id');
            const suppName = approveSupSel.value;
            const rows = document.querySelectorAll("#approveBody tr[data-pritemid]");
            
            if (rows.length === 0) return notifyWarning("No items left to issue in this PO batch.");

            const items = [];
            for(let row of rows) {
                const prItemId = row.getAttribute('data-pritemid');
                const qty = row.querySelector('.app-qty').value;
                const cost = row.querySelector('.app-cost').value;
                const pName = row.getAttribute('data-productname');
                const pId = row.getAttribute('data-productid');

                if(!qty || !cost || parseFloat(cost) <= 0) {
                    return notifyWarning("Please fill in valid quantities and unit costs for all selected items.");
                }
                items.push({ 
                    pr_item_id: prItemId,
                    product_id: pId, 
                    product_name: pName, 
                    ordered_qty: qty, 
                    unit_cost: cost 
                });
            }

            const btn = document.querySelector("#approveModal .btn-save");
            btn.innerText = "Approving..."; btn.disabled = true;

            try {
                const res = await fetch("../api/orders_api.php?action=issue_po", {
                    method: "POST", 
                    headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN }, 
                    body: JSON.stringify({ 
                        pr_id: reqId, 
                        supplier_id: suppId,
                        supplier_name: suppName,
                        payment_terms: payMode,
                        items: items 
                    })
                });
                const data = await res.json();
                if(data.error) notifyError(data.error);
                else {
                    document.getElementById("approveModal").style.display = "none";
                    notifySuccess("PO Issued! Remaining PR items stay pending.");
                    fetchRequests();
                }
            } catch(e) { notifyError("Network error during approval."); }
            
            btn.innerText = "Confirm Official Order"; btn.disabled = false;
        }

        function escapeHtml(text) { 
            if(text === null || text === undefined) return ""; 
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;"); 
        }

        window.onclick = function(e) {
            if(e.target == document.getElementById('approveModal')) document.getElementById('approveModal').style.display = 'none';
            if(e.target == document.getElementById('reqModal')) document.getElementById('reqModal').style.display = 'none';
            if(e.target == document.getElementById('orderDetailsModal')) document.getElementById('orderDetailsModal').style.display = 'none';
        }

        document.addEventListener("DOMContentLoaded", init);
    </script>
</body>
</html>