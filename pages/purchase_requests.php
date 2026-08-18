<?php 
session_start();
define('ACCESS_ALLOWED', true); 

// 1. LOGIN CHECK
if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

// 2. PERMISSIONS: All standard roles + Cashier allowed here
$allowed_roles = ['admin', 'operation_manager', 'branch_manager', 'sales_associate', 'sales_manager', 'cashier'];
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
    <title>PC Project - Purchase Requests</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <script>const CSRF_TOKEN = "<?php echo $csrf_token; ?>"; const ROLE = "<?php echo $_SESSION['role']; ?>";</script>
    <style>
        .req-cart-item { display: flex; justify-content: space-between; align-items: center; background: #f4f7fe; padding: 10px; border-radius: 8px; margin-bottom: 5px; font-size: 13px; }
        .req-cart-item i { color: #ee5d50; cursor: pointer; }
        .items-list-ul { margin: 0; padding-left: 15px; font-size: 13px; color: #2b3674; }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <header>
            <div><h2>Purchase Requests</h2></div>
        </header>

        <div class="controls-container">
            <div style="font-size:14px; color:#a3aed0;">Internal requisitions for stock and hardware needs.</div>
            <div class="action-buttons">
                <button class="btn-filter" onclick="fetchRequests()"><i class="fa-solid fa-rotate"></i> Refresh</button>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>PR Ref #</th>
                        <th>Requested By</th>
                        <th>Items Requested</th>
                        <th>Remarks</th>
                        <th>Date Requested</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="prTableBody"></tbody>
            </table>
        </div>
    </main>

    <!-- CREATE PR MODAL -->
    <div id="prModal" class="modal" style="z-index: 2000;">
        <div class="modal-content" style="max-width: 550px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-clipboard-list"></i> Submit Purchase Request</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('prModal').style.display='none'"></i>
            </div>
            
            <label style="font-weight:bold; font-size:12px; color:#a3aed0;">1. Add Requested Products</label>
            <div style="margin-bottom:10px; font-size: 13px; display:flex; gap:15px; padding: 10px; background: #f8f9fc; border-radius: 8px;">
                <label style="cursor:pointer;"><input type="radio" name="prodType" value="existing" checked onchange="toggleProdType()"> Existing Inventory</label>
                <label style="cursor:pointer; color:#f57f17; font-weight:bold;"><input type="radio" name="prodType" value="new" onchange="toggleProdType()"> Request Unlisted Item</label>
            </div>

            <div id="existingProdGroup" style="display:flex; gap:10px; margin-bottom:15px;">
                <select id="prProductSelect" style="flex:2; padding:10px; border-radius:8px; border:1px solid #ccc;"></select>
                <input type="number" id="existingQty" min="1" value="1" style="flex:0.8; padding:10px; border-radius:8px; border:1px solid #ccc; text-align:center;">
                <button type="button" onclick="addToQueue('existing')" style="background:#476eef; color:white; border:none; border-radius:8px; padding:0 15px; font-weight:bold; cursor:pointer;">Add</button>
            </div>

            <div id="newProdGroup" style="display:none; gap:10px; margin-bottom:15px;">
                <input type="text" id="customItemName" placeholder="Product name or specs..." style="flex:2; padding:10px; border-radius:8px; border:1px solid #f57f17; outline:none;">
                <input type="number" id="customQty" min="1" value="1" style="flex:0.8; padding:10px; border-radius:8px; border:1px solid #f57f17; text-align:center;">
                <button type="button" onclick="addToQueue('new')" style="background:#f57f17; color:white; border:none; border-radius:8px; padding:0 15px; font-weight:bold; cursor:pointer;">Add Custom</button>
            </div>

            <label style="font-weight:bold; font-size:12px; color:#a3aed0;">2. Request Items Queue</label>
            <div id="prQueue" style="margin-bottom:15px; max-height:150px; overflow-y:auto; border:1px solid #eee; border-radius:8px; padding:8px;"></div>

            <label style="font-weight:bold; font-size:12px; color:#a3aed0;">3. Justification / Remarks</label>
            <textarea id="prRemarks" rows="2" placeholder="e.g. Replenishment for low stock or special client build" style="width:100%; padding:10px; border-radius:8px; border:1px solid #ccc; margin-bottom:20px; font-family:inherit;"></textarea>

            <div class="modal-footer">
                <button class="btn-cancel" onclick="document.getElementById('prModal').style.display='none'">Cancel</button>
                <button class="btn-save" onclick="submitPR()">Submit Request</button>
            </div>
        </div>
    </div>

    <!-- MIGRATED APPROVAL MODAL (From Purchase Orders) -->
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

    <script>
        let requestQueue = [];
        let requestsList = [];

        async function init() {
            await fetchDropdowns(); // Fetches both Inventory & Suppliers for the modals
            await fetchRequests();
        }

        // Combined Dropdown Fetcher for PR and PO Modals
        async function fetchDropdowns() {
            try {
                const invRes = await fetch("../api/api.php?limit=-1", { credentials: 'include' });
                const supRes = await fetch("../api/suppliers_api.php?limit=-1", { credentials: 'include' });

                const invData = await invRes.json();
                const supData = await supRes.json();

                const inventoryList = Array.isArray(invData) ? invData : (invData.inventory || []);
                const suppliersList = Array.isArray(supData) ? supData : (supData.suppliers || []);
                
                const prSel = document.getElementById("prProductSelect");
                const approveSupSel = document.getElementById("approveSupplier");

                prSel.innerHTML = '<option value="">-- Select Inventory Product --</option>';
                approveSupSel.innerHTML = '<option value="" data-id="">-- Select Supplier --</option>';

                inventoryList.forEach(i => {
                    if(i.category !== 'Service' && i.is_archived == 0) {
                        prSel.innerHTML += `<option value="${i.id}" data-name="${escapeHtml(i.name)}">${escapeHtml(i.name)} (Stock: ${i.stock})</option>`;
                    }
                });

                suppliersList.forEach(s => { 
                    if(s.status === 'Active') {
                        approveSupSel.innerHTML += `<option value="${s.company_name}" data-id="${s.id}">${s.company_name}</option>`; 
                    }
                });
            } catch(e) { console.error("Error loading dropdowns:", e); }
        }

        function toggleProdType() {
            const type = document.querySelector('input[name="prodType"]:checked').value;
            if(type === 'existing') {
                document.getElementById('existingProdGroup').style.display = 'flex';
                document.getElementById('newProdGroup').style.display = 'none';
            } else {
                document.getElementById('existingProdGroup').style.display = 'none';
                document.getElementById('newProdGroup').style.display = 'flex';
                document.getElementById('customItemName').focus();
            }
        }

        function openPrModal() {
            requestQueue = [];
            renderQueue();
            document.getElementById('prRemarks').value = '';
            const radioExisting = document.querySelector('input[name="prodType"][value="existing"]');
            if(radioExisting) { radioExisting.checked = true; toggleProdType(); }
            document.getElementById('prModal').style.display = 'block';
        }

        function addToQueue(type) {
            if(type === 'existing') {
                const sel = document.getElementById("prProductSelect");
                if (sel.selectedIndex <= 0) return notifyWarning("Please select an inventory product.");
                
                const id = sel.value;
                const name = sel.options[sel.selectedIndex].getAttribute('data-name');
                const qty = parseInt(document.getElementById("existingQty").value, 10) || 1;

                if(requestQueue.some(item => item.id == id && item.is_new === false)) return notifyWarning("Item already added to queue.");

                requestQueue.push({ id: id, name: name, requested_qty: qty, is_new: false });
                sel.value = "";
                document.getElementById("existingQty").value = 1;
            } else {
                const input = document.getElementById("customItemName");
                const name = input.value.trim();
                const qty = parseInt(document.getElementById("customQty").value, 10) || 1;

                if(!name) return notifyWarning("Please enter a custom product name.");
                if(requestQueue.some(item => item.name.toLowerCase() === name.toLowerCase())) return notifyWarning("Item already in request queue.");

                requestQueue.push({ id: null, name: name, requested_qty: qty, is_new: true });
                input.value = "";
                document.getElementById("customQty").value = 1;
            }
            renderQueue();
        }

        function renderQueue() {
            const div = document.getElementById("prQueue");
            div.innerHTML = "";

            if(requestQueue.length === 0) {
                div.innerHTML = "<div style='text-align:center; color:#a3aed0; font-size:12px; padding:10px;'>No items added to request queue.</div>";
                return;
            }

            requestQueue.forEach((item, index) => {
                let badge = item.is_new ? '<span style="background:#fff8e1; color:#f57f17; padding:2px 6px; border-radius:4px; font-size:10px; margin-left:5px;">NEW ITEM</span>' : '';
                div.innerHTML += `
                    <div class="req-cart-item">
                        <span><b>${escapeHtml(item.name)}</b> ${badge} &times; <b>${item.requested_qty}</b></span> 
                        <i class="fa-solid fa-trash" onclick="removeFromQueue(${index})"></i>
                    </div>`;
            });
        }

        function removeFromQueue(index) { requestQueue.splice(index, 1); renderQueue(); }

        async function submitPR() {
            if(requestQueue.length === 0) return notifyWarning("Please add at least one product to the request.");
            
            const remarks = document.getElementById("prRemarks").value.trim();
            const payload = { remarks: remarks, items: requestQueue };

            const btn = document.querySelector("#prModal .btn-save");
            btn.innerText = "Submitting..."; btn.disabled = true;

            try {
                const res = await fetch("../api/orders_api.php?action=create_request", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN },
                    body: JSON.stringify(payload)
                });
                
                const data = await res.json();
                if(data.error) {
                    notifyError(data.error);
                } else {
                    document.getElementById("prModal").style.display = "none";
                    notifySuccess("Purchase Request Submitted!");
                    fetchRequests();
                }
            } catch(e) { notifyError("Network error while submitting PR."); }

            btn.innerText = "Submit Request"; btn.disabled = false;
        }

        async function fetchRequests() {
            try {
                const res = await fetch("../api/orders_api.php?action=get_requests", { credentials: 'include' });
                const data = await res.json();
                requestsList = data.requests || data.orders || [];
                renderTable();
            } catch(e) { console.error("Error fetching PRs:", e); }
        }

        function renderTable() {
            const tbody = document.getElementById("prTableBody");
            tbody.innerHTML = "";

            if(requestsList.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:25px; color:#a3aed0;">No purchase requests found.</td></tr>';
                return;
            }

            requestsList.forEach(r => {
                let badgeClass = "badge-pending";
                
                if(r.status === 'Fully Processed' || r.status === 'Approved' || r.status === 'Ordered') badgeClass = "badge-verified";
                if(r.status === 'Partially Processed') badgeClass = "badge-pending"; 
                if(r.status === 'Rejected' || r.status === 'Canceled') badgeClass = "badge-returned";

                let itemsHtml = '<ul class="items-list-ul">';
                if(r.items && r.items.length > 0) {
                    r.items.forEach(i => {
                        const itemQty = i.requested_qty ?? i.qty ?? i.quantity ?? i.approved_qty ?? 1;
                        const itemName = i.product_name || i.item_name || i.name || 'Unknown Item';
                        const textStyle = (i.status === 'Ordered') ? 'text-decoration: line-through; color: #05cd99;' : '';
                        itemsHtml += `<li style="${textStyle}">${escapeHtml(itemName)} (&times;${itemQty})</li>`;
                    });
                } else {
                    itemsHtml += '<li>No items logged</li>';
                }
                itemsHtml += '</ul>';

                let actionBtn = '—';
                if ((r.status === 'Pending' || r.status === 'Pending Approval' || r.status === 'Partially Processed') && (ROLE === 'admin' || ROLE === 'operation_manager')) {
                    actionBtn = `
                        <button class="btn-save" style="padding:6px 10px; font-size:11px; background:#05cd99; cursor:pointer;" 
                                onclick="openApproveModal(${r.id})">
                            <i class="fa-solid fa-check"></i> Process PO
                        </button>
                    `;
                }

                tbody.innerHTML += `
                    <tr class="data-row">
                        <td><b>#PR-${r.id}</b></td>
                        <td style="font-weight:bold; color:#2b3674;">${escapeHtml(r.requester_name || 'Staff')}</td>
                        <td>${itemsHtml}</td>
                        <td style="font-size:12px; color:#a3aed0;">${escapeHtml(r.remarks || '—')}</td>
                        <td style="font-size:13px;">${(r.request_date || r.created_at || '').split(' ')[0] || '-'}</td>
                        <td><span class="status-badge ${badgeClass}">${r.status}</span></td>
                        <td>${actionBtn}</td>
                    </tr>
                `;
            });
        }

        // --- MIGRATED APPROVAL MODAL LOGIC ---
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
                req = requestsList.find(r => r.id == id);
            }

            if (!req) {
                return notifyError("Purchase Request not found.");
            }
            
            document.getElementById("approveReqId").value = req.id;
            const tbody = document.getElementById("approveBody");
            tbody.innerHTML = "";
            
            (req.items || []).forEach(i => {
                if (i.status === 'Ordered') return; // Skip already ordered items in partials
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
                    notifySuccess("PO Issued successfully!");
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
            if(e.target == document.getElementById('prModal')) document.getElementById('prModal').style.display = 'none';
            if(e.target == document.getElementById('approveModal')) document.getElementById('approveModal').style.display = 'none';
        }

        document.addEventListener("DOMContentLoaded", init);
    </script>
</body>
</html>