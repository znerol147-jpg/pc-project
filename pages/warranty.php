<?php
define('ACCESS_ALLOWED', true);
session_start();

// Define exactly who is allowed to open this page
$allowed_roles = ['admin', 'operation_manager', 'branch_manager', 'technician'];

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles)) {
    // Kick out unauthorized users (Customers, Cashiers, etc.)
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Warranty Management - PC Project</title>
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <script src="../assets/js/main.js?v=3"></script> <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .warranty-container { display: flex; gap: 20px; align-items: flex-start; }
        .create-claim-box { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.03); flex: 1.2; position: sticky; top: 20px; }
        .table-box { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.03); flex: 2; }
        
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd; outline: none; margin-bottom: 15px; font-family: inherit;}
        .btn-primary { background: #111c44; color: white; padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; }
        .btn-primary:hover { background: #476eef; }
        
        .status-pill { padding: 6px 12px; border-radius: 8px; font-weight: bold; font-size: 12px; }
        .status-pending { background: #fff8e1; color: #f57f17; }
        .status-verified { background: #e8f5e9; color: #2e7d32; }
        .status-rejected { background: #ffebee; color: #c62828; }
        .status-resolved { background: #e0e7ff; color: #476eef; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #f4f7fe; font-size: 14px;}
        th { color: #a3aed0; text-transform: uppercase; font-size: 13px; }
        
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000; }
        .modal-content { background: white; padding: 30px; border-radius: 15px; width: 450px; max-height: 80vh; overflow-y: auto; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn-success { background: #05cd99; color: white; flex: 1; border: none; padding: 10px; border-radius: 8px; cursor: pointer; font-weight:bold;}
        .btn-danger { background: #ee5d50; color: white; flex: 1; border: none; padding: 10px; border-radius: 8px; cursor: pointer; font-weight:bold;}
        
        .notes-box { font-size: 12px; background: #f8f9fc; padding: 8px; border-radius: 6px; border-left: 3px solid #a3aed0; margin-top: 4px;}
        
        .invoice-item-card { background: #fff; border: 1px solid #e0e7ff; padding: 15px; border-radius: 10px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <?php include '../includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <div class="header-title">Warranty & Returns (SOP)</div>
        </div>

        <div class="warranty-container">
            <div class="create-claim-box">
                <h3 style="margin-top:0; color:#111c44;">1. Verify Invoice & Intake</h3>
                <p style="font-size:13px; color:#a3aed0;">Search by Invoice Number to verify purchases.</p>
                
                <label><b>Invoice / Transaction ID</b></label>
                <div style="display:flex; gap:10px;">
                    <input type="text" id="invoiceInput" placeholder="e.g. TXN-20231024...">
                    <button class="btn-primary" style="width:auto;" onclick="searchInvoice()"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>

                <div id="invoiceResult" style="display:none; background:#f8f9fc; padding:15px; border-radius:10px; margin-top:10px;">
                    <label style="font-weight:bold; font-size:13px;">Customer Name</label>
                    <input type="text" id="customerName" placeholder="Enter Customer Name">
                    
                    <h4 style="margin-top:15px; margin-bottom:10px; color:#111c44;">Purchased Items</h4>
                    <div id="invoiceItemsList"></div>
                </div>
            </div>

            <div class="table-box">
                <h3 style="margin-top:0; color:#111c44;">Active Warranty Claims</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Claim ID</th>
                            <th>Product / SN</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th style="width: 30%;">Details / Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="claimsBody">
                        <tr><td colspan="6" style="text-align:center;">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal" id="intakeModal">
        <div class="modal-content">
            <h3 style="color:#111c44; margin-top:0;">Initiate Warranty Claim</h3>
            <p id="intakeProductName" style="font-weight:bold; color:#476eef; margin-bottom:15px;"></p>
            
            <label style="font-size:13px; font-weight:bold;">Quantity to Claim (Max: <span id="intakeMaxQty"></span>)</label>
            <input type="number" id="intakeQty" min="1" value="1" onchange="generateSerialInputs()">
            
            <div id="serialInputsContainer" style="margin-top:15px;">
                </div>

            <button class="btn-primary" style="margin-top:10px;" onclick="verifyAndSubmitClaim()">Verify Serials & Submit</button>
            <button style="width:100%; margin-top:10px; padding:10px; border:none; background:#f4f7fe; color:#a3aed0; font-weight:bold; border-radius:8px; cursor:pointer;" onclick="closeModals()">Cancel</button>
        </div>
    </div>

    <div class="modal" id="techModal">
        <div class="modal-content">
            <h3 style="color:#111c44; margin-top:0;">2. Technician Examination</h3>
            <p style="font-size:13px; color:#a3aed0;">Test the product and submit your findings.</p>
            <label style="font-size:13px; font-weight:bold; color:#2b3674; margin-bottom:5px; display:block;">Technician Name</label>
            <input type="text" id="technicianName" placeholder="Enter technician name" autocomplete="name">
            <textarea id="techNotes" rows="4" placeholder="Technician testing notes... (e.g. Capacitor blown, dead on arrival, or No issue found)"></textarea>
            <div class="btn-group">
                <button class="btn-success" onclick="submitTechExam('Defect Verified')"><i class="fa-solid fa-check"></i> Verify Defect</button>
                <button class="btn-danger" onclick="submitTechExam('Rejected')"><i class="fa-solid fa-times"></i> No Defect</button>
            </div>
            <button style="width:100%; margin-top:10px; padding:10px; border:none; background:#f4f7fe; color:#a3aed0; font-weight:bold; border-radius:8px; cursor:pointer;" onclick="closeModals()">Cancel</button>
        </div>
    </div>

    <div class="modal" id="resolveModal">
        <div class="modal-content">
            <h3 style="color:#111c44; margin-top:0;">3. Final Resolution</h3>
            <p style="font-size:13px; color:#a3aed0;">The technician verified the defect. Input final system record to close claim.</p>
            <div id="reviewTechNotes" class="notes-box" style="margin-bottom:15px; border-left-color:#ee5d50;"></div>
            
            <label style="font-size:13px; font-weight:bold; color:#2b3674; margin-bottom:5px; display:block;">Replacement Item (Optional)</label>
            <input type="text" id="replacementSn" placeholder="Scan NEW Serial Number here..." style="margin-bottom: 15px; border: 2px solid #e0e7ff;">

            <label style="font-size:13px; font-weight:bold; color:#2b3674; margin-bottom:5px; display:block;">Action Taken</label>
            <textarea id="finalReason" rows="3" placeholder="e.g. Processed RMA for defective board. Customer given new unit."></textarea>
            
            <button class="btn-primary" style="margin-top:10px;" onclick="submitResolution()">Save & Close Claim</button>
            <button style="width:100%; margin-top:10px; padding:10px; border:none; background:#f4f7fe; color:#a3aed0; font-weight:bold; border-radius:8px; cursor:pointer;" onclick="closeModals()">Cancel</button>
        </div>
    </div>

    <script>
        let allClaims = [];
        let currentTransactionId = '';
        let validInvoiceSerials = {}; 
        let activeIntakeProduct = null;
        let selectedClaimId = null;

        function escapeHtml(unsafe) {
            return (unsafe || "").replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
        }

        // --- 1. LOAD TABLE ---
        async function loadClaims() {
            const res = await fetch('../api/warranty_api.php');
            allClaims = await res.json();
            const tbody = document.getElementById('claimsBody');
            tbody.innerHTML = '';
            
            if (allClaims.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; color:#a3aed0;">No active warranty claims.</td></tr>`;
                return;
            }

            allClaims.forEach(c => {
                let badge = 'status-pending';
                if(c.status === 'Defect Verified') badge = 'status-verified';
                if(c.status === 'Rejected') badge = 'status-rejected';
                if(c.status === 'Resolved') badge = 'status-resolved';

                let notesHtml = `<span style="color:#a3aed0; font-size:12px;"><i>Waiting for Tech...</i></span>`;
                if(c.status === 'Defect Verified' || c.status === 'Rejected') {
                    let borderColor = c.status === 'Rejected' ? '#c62828' : '#ee5d50';
                    notesHtml = `<div class="notes-box" style="border-left-color:${borderColor}"><b>Tech (${escapeHtml(c.technician)}):</b> ${escapeHtml(c.tech_notes)}</div>`;
                } else if(c.status === 'Resolved') {
                    notesHtml = `<div class="notes-box" style="border-left-color:#ee5d50; margin-bottom:4px;"><b>Tech:</b> ${escapeHtml(c.tech_notes)}</div>
                                 <div class="notes-box" style="border-left-color:#476eef; background:#e0e7ff;"><b>Final:</b> ${escapeHtml(c.final_defect_reason)}</div>`;
                }

                let actionBtn = '';
                if(c.status === 'Pending Examination') {
                    actionBtn = `<button style="background:#f4f7fe; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; color:#476eef; font-weight:bold;" onclick="openTechModal(${c.id})"><i class="fa-solid fa-microscope"></i> Examine</button>`;
                } else if(c.status === 'Defect Verified') {
                    actionBtn = `<button style="background:#e8f5e9; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; color:#2e7d32; font-weight:bold;" onclick="openResolveModal(${c.id})"><i class="fa-solid fa-clipboard-check"></i> Resolve</button>`;
                } else {
                    actionBtn = `<span style="color:#a3aed0; font-size:12px; font-weight:bold;"><i class="fa-solid fa-lock"></i> Closed</span>`;
                }

                let pName = c.product_name || "Unknown Product";

                tbody.innerHTML += `
                    <tr>
                        <td style="color:#a3aed0; font-size:12px;">#WAR-${c.id}</td>
                        <td><b>${escapeHtml(pName)}</b><br><small style="color:#a3aed0;">SN: ${escapeHtml(c.serial_number)}</small></td>
                        <td style="font-weight:600;">${escapeHtml(c.customer_name)}</td>
                        <td><span class="status-pill ${badge}">${c.status}</span></td>
                        <td>${notesHtml}</td>
                        <td>${actionBtn}</td>
                    </tr>
                `;
            });
        }

// --- 2. SEARCH INVOICE ---
async function searchInvoice() {
            const tid = document.getElementById('invoiceInput').value.trim();
            if(!tid) return notifyWarning("Enter an Invoice Number");

            try {
                const res = await fetch(`../api/warranty_api.php?action=get_invoice&tid=${tid}`);
                const data = await res.json();
                
                if (data.error) {
                    notifyError(data.error);
                    document.getElementById('invoiceResult').style.display = 'none';
                } else {
                    currentTransactionId = tid;
                    validInvoiceSerials = data.valid_serials; 
                    
                    const custInput = document.getElementById('customerName');
                    if (data.auto_customer_name && data.auto_customer_name !== "") {
                        custInput.value = data.auto_customer_name;
                    } else {
                        custInput.value = ""; 
                    }
                    
                    const list = document.getElementById('invoiceItemsList');
                    list.innerHTML = '';
                    
                    data.products.forEach(p => {
                        let isExpired = parseInt(p.days_since_sale) > 365;
                        let daysLeft = 365 - parseInt(p.days_since_sale);
                        
                        let saleDateObj = new Date(p.sale_date);
                        let expDateObj = new Date(p.expiration_date);
                        let expDateFormatted = expDateObj.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
                        
                        let badge = isExpired 
                            ? `<span class="status-pill status-rejected"><i class="fa-solid fa-circle-xmark"></i> Expired on ${expDateFormatted}</span>` 
                            : `<span class="status-pill status-verified"><i class="fa-solid fa-shield-check"></i> Valid until ${expDateFormatted} (${daysLeft} days left)</span>`;
                            
                        let btn = isExpired ? `` : `<button style="background:#111c44; color:white; border:none; padding:6px 12px; border-radius:6px; cursor:pointer; font-weight:bold;" onclick='openIntakeModal(${JSON.stringify(p)})'>Claim</button>`;
                        
                        list.innerHTML += `
                            <div class="invoice-item-card">
                                <div>
                                    <div style="font-weight:bold; color:#2b3674; font-size:14px;">${p.product_name}</div>
                                    <div style="font-size:12px; color:#a3aed0; margin-top:5px;">Qty Purchased: ${p.total_qty} | Bought on: ${saleDateObj.toLocaleDateString()}</div>
                                    <div style="margin-top:8px;">${badge}</div>
                                </div>
                                <div>${btn}</div>
                            </div>
                        `;
                    });
                    
                    document.getElementById('invoiceResult').style.display = 'block';
                }
            } catch (err) { notifyError("Server error."); }
        }

        // --- 3. INITIATE CLAIM MODAL ---
        function openIntakeModal(product) {
            const cust = document.getElementById('customerName').value.trim();
            if(!cust) return notifyWarning("Please enter the Customer Name first.");

            activeIntakeProduct = product;
            document.getElementById('intakeProductName').innerText = product.product_name;
            
            const qtyInput = document.getElementById('intakeQty');
            qtyInput.max = product.total_qty;
            qtyInput.value = 1;
            
            document.getElementById('intakeMaxQty').innerText = product.total_qty;
            
            generateSerialInputs();
            document.getElementById('intakeModal').style.display = 'flex';
        }

        function generateSerialInputs() {
            const qty = parseInt(document.getElementById('intakeQty').value);
            const max = parseInt(activeIntakeProduct.total_qty);
            
            if (qty > max) {
                notifyWarning("Quantity exceeds purchased amount!");
                document.getElementById('intakeQty').value = max;
                return generateSerialInputs();
            }

            const container = document.getElementById('serialInputsContainer');
            container.innerHTML = '';
            
            for(let i = 1; i <= qty; i++) {
                container.innerHTML += `
                    <label style="font-size:12px; font-weight:bold; color:#a3aed0;">Scan Serial Number ${i}</label>
                    <input type="text" class="claim-sn-input" placeholder="Scan Barcode ${i}..." style="border:2px solid #e0e7ff;">
                `;
            }
        }

        async function verifyAndSubmitClaim() {
            const inputs = document.querySelectorAll('.claim-sn-input');
            let scannedSerials = [];
            
            // 1. Collect inputs
            for (let input of inputs) {
                let val = input.value.trim();
                if (!val) return notifyWarning("Please scan all required Serial Numbers.");
                if (scannedSerials.includes(val)) return notifyWarning("Duplicate Serial Number scanned!");
                scannedSerials.push(val);
            }

            // 2. Cross-reference with valid invoice serials
            const validSnArray = validInvoiceSerials[activeIntakeProduct.product_id] || [];
            
            for (let sn of scannedSerials) {
                if (!validSnArray.includes(sn)) {
                    return notifyError(`Security Alert: Serial Number ${sn} was NOT sold in this invoice for this product. Fraud check failed.`);
                }
            }

            // 3. Submit to server
            const payload = {
                transaction_id: currentTransactionId,
                product_id: activeIntakeProduct.product_id,
                customer_name: document.getElementById('customerName').value.trim(),
                serials: scannedSerials
            };

            const res = await fetch('../api/warranty_api.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            
            if(data.status === 'success') {
                notifySuccess(data.message);
                closeModals();
                loadClaims();
            } else { notifyError(data.error); }
        }

        // --- 4. TECH & MANAGER MODALS ---
        function openTechModal(id) { selectedClaimId = id; document.getElementById('techModal').style.display = 'flex'; }
        function openResolveModal(id) { 
            selectedClaimId = id; 
            let claim = allClaims.find(c => c.id == id);
            if(claim) document.getElementById('reviewTechNotes').innerHTML = `<b>Tech Findings:</b> ${escapeHtml(claim.tech_notes)}`;
            document.getElementById('resolveModal').style.display = 'flex'; 
        }
        
        function closeModals() { 
            document.querySelectorAll('.modal').forEach(m => m.style.display = 'none'); 
            document.getElementById('technicianName').value = '';
            document.getElementById('techNotes').value = ''; 
            document.getElementById('finalReason').value = '';
            document.getElementById('replacementSn').value = '';
        }

        async function submitTechExam(statusStr) {
            const technicianName = document.getElementById('technicianName').value.trim();
            const notes = document.getElementById('techNotes').value.trim();
            if(!technicianName) return notifyWarning("Technician name is required.");
            if(!notes) return notifyWarning("Technician notes are required.");
            const res = await fetch('../api/warranty_api.php', { method: 'PUT', headers: {'Content-Type':'application/json'}, body: JSON.stringify({ id: selectedClaimId, status: statusStr, technician: technicianName, tech_notes: notes }) });
            const data = await res.json();
            if(data.status === 'success') { notifySuccess(data.message); closeModals(); loadClaims(); } else { notifyError(data.error); }
        }

        function printReplacementReceipt(receipt) {
            const reference = `WAR-${receipt.claim_id}`;
            const date = new Date(receipt.date).toLocaleDateString();
            const product = escapeHtml(receipt.product_name || 'Replacement Item');
            const customer = escapeHtml(receipt.customer_name || 'Customer');
            const technician = escapeHtml(receipt.technician || 'N/A');
            const serial = escapeHtml(receipt.replacement_serial || '-');
            const amount = Number(receipt.price || 0);

            const w = window.open('', '', 'width=900,height=1100');
            if (!w) return notifyWarning('Please allow pop-ups to print the replacement receipt.');
            w.document.write(`
                <html><head><title>Receipt - ${reference}</title><style>
                    @media print { @page { size:A4 portrait; margin:0; } body { margin:0; -webkit-print-color-adjust:exact; } }
                    body { font-family:Arial,sans-serif; font-size:11px; color:#000; margin:0; }
                    .page { width:210mm; min-height:296mm; padding:15mm 20mm; box-sizing:border-box; }
                    .header { display:flex; align-items:flex-start; margin-bottom:20px; }
                    .logo { width:100px; margin-right:20px; } .logo img { width:100%; }
                    .company { margin-top:10px; text-align:center; } .company h2 { font-size:16px; margin:0 0 5px; text-transform:uppercase; }
                    .company p { font-size:10px; font-weight:bold; margin:2px; text-transform:uppercase; }
                    .title { text-align:center; font-weight:900; font-size:14px; margin:30px 0; letter-spacing:1px; }
                    .info { display:flex; justify-content:space-between; font-weight:bold; margin-bottom:25px; }
                    table { width:100%; border-collapse:collapse; margin-bottom:20px; } th,td { padding:8px 5px; border-bottom:1px solid #ddd; } th { text-align:left; }
                    .total { width:40%; margin-left:auto; font-weight:bold; } .total div { display:flex; justify-content:space-between; margin:6px 0; }
                    .note { margin-top:35px; padding:15px; border:1px dashed #999; line-height:1.5; }
                    .signatures { display:flex; justify-content:space-between; margin-top:80px; text-align:center; font-weight:bold; }
                    .signature { width:40%; border-top:1px solid #000; padding-top:6px; }
                </style></head><body>
                <div class="page">
                    <div class="header"><div class="logo"><img src="../assets/img/logopc.png"></div><div class="company"><h2>PC PROJECT I.T. SERVICES</h2><p>GF GOKING BUILDING, CORRALES AVENUE, CAGAYAN DE ORO CITY 9000</p><p>CONTACT NO : 09171831487</p></div></div>
                    <div class="title">WARRANTY REPLACEMENT RECEIPT</div>
                    <div class="info"><div>Customer: ${customer}<br>Replacement Item: ${product}<br>Technician: ${technician}</div><div style="text-align:right;">Date: ${date}<br>Ref ID: ${reference}</div></div>
                    <table><thead><tr><th>Qty</th><th>Product / Service</th><th>Replacement Serial #</th><th style="text-align:right">Value</th></tr></thead><tbody><tr><td>1</td><td>${product}</td><td>${serial}</td><td style="text-align:right">₱${amount.toLocaleString(undefined,{minimumFractionDigits:2})}</td></tr></tbody></table>
                    <div class="total"><div><span>Replacement Value:</span><span>₱${amount.toLocaleString(undefined,{minimumFractionDigits:2})}</span></div><div style="border-top:1px dashed #000; padding-top:8px;"><span>Amount Paid:</span><span>₱0.00</span></div><div><span>Balance:</span><span>₱0.00</span></div></div>
                    <div class="note"><b>Warranty Replacement:</b> This receipt confirms that the defective item was replaced under warranty. The replacement unit is recorded under the serial number shown above. No additional payment was collected for this replacement.</div>
                    <div class="signatures"><div class="signature">Prepared / Released by</div><div class="signature">Received by Customer</div></div>
                </div><script>setTimeout(() => { window.print(); }, 500);<\/script></body></html>
            `);
            w.document.close();
        }

        async function submitResolution() {
            const reason = document.getElementById('finalReason').value.trim();
            const repSn = document.getElementById('replacementSn').value.trim();
            if(!reason) return notifyWarning("Final resolution details are required.");
            const res = await fetch('../api/warranty_api.php', { method: 'PUT', headers: {'Content-Type':'application/json'}, body: JSON.stringify({ id: selectedClaimId, status: 'Resolved', final_reason: reason, replacement_sn: repSn }) });
            const data = await res.json();
            if(data.status === 'success') {
                notifySuccess(data.message);
                closeModals();
                loadClaims();
                if (data.receipt) printReplacementReceipt(data.receipt);
            } else { notifyError(data.error); }
        }

        loadClaims();
    </script>
</body>
</html>