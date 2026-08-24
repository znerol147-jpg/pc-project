<?php
define('ACCESS_ALLOWED', true);
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Quotes - PC Project</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script> <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .table-wrapper { 
            background: white; padding: 25px; border-radius: 20px; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.03); border: 1px solid #f4f7fe; overflow: hidden;
        }
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-top: 5px; }
        th { 
            padding: 15px; text-align: left; font-size: 13px; 
            color: #a3aed0; font-weight: 700; text-transform: uppercase; 
            border-bottom: 2px solid #f4f7fe;
        }
        td { 
            padding: 18px 15px; text-align: left; font-size: 14px; 
            color: #2b3674; font-weight: 500; border-bottom: 1px solid #f4f7fe; transition: 0.2s;
        }
        
        tbody tr { transition: 0.2s; }
        tbody tr:hover td { background: #f8faff; }
        
        /* Gorgeous Status Badges */
        .badge { padding: 6px 12px; border-radius: 8px; font-weight: 800; font-size: 12px; display: inline-block; letter-spacing: 0.3px; text-align: center;}
        
        .badge.pending-approval { background: #fff8e1; color: #f57f17; border: 1px solid #ffecb3; } 
        .badge.approved { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; } 
        .badge.completed { background: #e0e7ff; color: #476eef; border: 1px solid #c7d2fe; }
        .badge.cancelled { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
        .badge.default { background: #f5f5f5; color: #616161; } 

        .quote-id { font-weight: 800; color: #111c44; background: #f4f7fe; padding: 5px 10px; border-radius: 6px; }
        .grand-total { color: #476eef; font-weight: 900; font-size: 16px; }

        /* Buttons */
        .btn-print { background:#e0e7ff; color:#476eef; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:bold; transition: 0.2s; }
        .btn-print:hover { background:#c7d2fe; }
        
        /* The New Accept Button */
        .btn-accept { background:#05cd99; color:white; border:none; padding:8px 12px; border-radius:6px; cursor:pointer; font-weight:bold; transition: 0.2s; }
        .btn-accept:hover { background:#04b082; box-shadow: 0 4px 10px rgba(5, 205, 153, 0.3); transform: translateY(-2px);}
        
        .staff-notes { color:#e65100; font-size: 13px; font-weight: 600; background: #fff3e0; padding: 5px 8px; border-radius: 6px; display: inline-block; margin-top: 4px; }
        .quote-view-tabs { display:flex; gap:10px; margin-bottom:20px; }
        .quote-view-tab { background:#f4f7fe; color:#2b3674; border:1px solid #e0e7ff; padding:10px 16px; border-radius:8px; cursor:pointer; font-weight:700; }
        .quote-view-tab.active { background:#476eef; color:white; border-color:#476eef; }
    </style>
</head>
<body>
    <?php include '../includes/customer_sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <div class="header-title">My Quotes & Builds</div>
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></div>
                    <div class="user-role">Customer Account</div>
                </div>
                <?php 
                    $avatarPath = !empty($_SESSION['avatar']) ? "../assets/uploads/" . $_SESSION['avatar'] : "../assets/img/logopc.png";
                ?>
                <img src="<?php echo $avatarPath; ?>" alt="Profile" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e7ff;">
            </div>
        </div>

        <div class="quote-view-tabs" role="tablist" aria-label="Quote views">
            <button type="button" id="activeQuotesTab" class="quote-view-tab active" onclick="showQuoteView('active')">Active Quotes</button>
            <button type="button" id="completedQuotesTab" class="quote-view-tab" onclick="showQuoteView('completed')">Completed Quotes</button>
        </div>

        <div class="table-wrapper">
            <table id="quotesTable">
                <thead>
                    <tr>
                        <th>Quote ID</th>
                        <th>Date Requested</th>
                        <th>Parts Total</th>
                        <th>Labor Fee</th>
                        <th>Grand Total</th>
                        <th>Status</th>
                        <th style="width: 25%;">Staff Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="quotesBody">
                    <tr><td colspan="8" style="text-align:center;">Loading your quotes...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let allQuotes = [];
        let currentQuoteView = 'active';

        async function loadMyQuotes() {
            try {
                const res = await fetch('../api/customer_my_quotes_api.php');
                const data = await res.json();
                
                allQuotes = Array.isArray(data) ? data : (data.quotes || data.builds || []);
                renderQuotes();
            } catch (err) {
                console.error(err);
                document.getElementById("quotesBody").innerHTML = `<tr><td colspan="8" style="text-align:center; color:red;">Failed to load quotes.</td></tr>`;
            }
        }

        function showQuoteView(view) {
            currentQuoteView = view;
            document.getElementById('activeQuotesTab').classList.toggle('active', view === 'active');
            document.getElementById('completedQuotesTab').classList.toggle('active', view === 'completed');
            renderQuotes();
        }

        function renderQuotes() {
                const tbody = document.getElementById("quotesBody");
                tbody.innerHTML = "";
                const visibleQuotes = allQuotes.filter(q => currentQuoteView === 'completed' ? q.status === 'Completed' : q.status !== 'Completed');

                if (visibleQuotes.length === 0) {
                    const emptyMessage = currentQuoteView === 'completed'
                        ? 'You have no completed quotes yet.'
                        : "You don't have any active quotes.";
                    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; color:#a3aed0;">${emptyMessage}</td></tr>`;
                    return;
                }

                visibleQuotes.forEach(q => {
                    let badgeClass = 'default';
                    let statusText = q.status;
                    let displayStatus = q.status; // What the customer actually sees

                    // Rename 'Pending Approval' for the customer to make it clear it's waiting on THEM
                    if (statusText === 'Pending Approval') {
                        badgeClass = 'pending-approval';
                        displayStatus = "Action Required"; 
                    }
                    else if (statusText === 'Pending') badgeClass = 'pending-approval';
                    else if (statusText === 'Approved') badgeClass = 'approved';
                    else if (statusText === 'Completed') badgeClass = 'completed';
                    else if (statusText === 'Cancelled') badgeClass = 'cancelled';

                    const partsTotal = parseFloat(q.total_price || 0);
                    const laborFee = parseFloat(q.labor_fee || 0);
                    const grandTotal = partsTotal + laborFee;

                    const dateObj = new Date(q.date_added);
                    const dateStr = dateObj.toLocaleDateString();

                    // --- NEW DYNAMIC ACTION BUTTON LOGIC ---
                    let actionBtn = `<span style="color:#a3aed0; font-size:12px;">--</span>`;
                    
                    if (statusText === 'Pending Approval') {
                        // Show ACCEPT button if waiting on customer
                        actionBtn = `<button class="btn-accept" onclick="acceptBuild(${q.id}, ${grandTotal})"><i class="fa-solid fa-check-circle"></i> Accept & Confirm</button>`;
                    } 
                    else if (statusText === 'Approved' || statusText === 'Completed') {
                        // Show PRINT button if approved or done
                        actionBtn = `<button class="btn-print" onclick="printCustomerQuote(${q.id})"><i class="fa-solid fa-print"></i> Print</button>`;
                    }

                    // Highlight notes if there's a labor fee or change so they don't miss it
                    let notesHtml = `<span style="color:#a3aed0; font-style:italic;">--</span>`;
                    if (q.notes && q.notes.trim() !== "") {
                        // Hide the AI Warning tag from the customer (that's for admins)
                        let cleanNotes = q.notes.replace("🛑 [SYSTEM ALERT: CUSTOMER IGNORED AI COMPATIBILITY WARNING] 🛑", "").trim();
                        if (cleanNotes) {
                            notesHtml = `<div class="staff-notes"><i class="fa-solid fa-comment-dots"></i> ${escapeHtml(cleanNotes)}</div>`;
                        }
                    }

                    tbody.innerHTML += `
                        <tr>
                            <td><b>#BLD-${String(q.id).padStart(4, '0')}</b></td>
                            <td>${dateStr}</td>
                            <td>₱${partsTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                            <td>₱${laborFee.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                            <td class="grand-total">₱${grandTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                            <td><span class="badge ${badgeClass}">${displayStatus}</span></td>
                            <td>${notesHtml}</td>
                            <td>${actionBtn}</td>
                        </tr>
                    `;
                });
        }

        // --- NEW ACCEPT BUILD FUNCTION ---
        async function acceptBuild(id, price) {
            const formattedPrice = "₱" + Number(price).toLocaleString(undefined, {minimumFractionDigits: 2});
            
            // 1. Force the customer to confirm the final price (We keep confirm() for safety/spending money!)
            if (!confirm(`Are you sure you want to accept this build?\n\nFinal Price: ${formattedPrice}\n\nBy clicking OK, the build will be approved and you can pay for it in-store.`)) {
                return; 
            }

            try {
                // 2. Send POST request to API
                const res = await fetch('../api/customer_my_quotes_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'accept', id: id })
                });

                const data = await res.json();
                
                if (data.status === 'success') {
                    notifySuccess("Build Accepted! The staff will begin preparing your order.");
                    loadMyQuotes(); // Refresh the table automatically!
                } else {
                    notifyError(data.error || "Failed to accept build.");
                }
            } catch (err) {
                console.error(err);
                notifyError("Network error occurred.");
            }
        }

        async function printCustomerQuote(id) {
            const q = allQuotes.find(x => x.id == id);
            if (!q) return;

            try {
                const res = await fetch(`../api/builds_api.php?action=get_items&build_id=${id}`, { credentials: 'include' });
                const items = await res.json();
                
                let rows = '';
                if (items && items.length > 0) {
                    rows = items.map(i => `<tr><td>${i.name}</td><td style="font-size:11px; color:#476eef; font-family:monospace;">${i.serial_number || 'Pending'}</td><td style="text-align:center;">${i.quantity}</td><td style="text-align:right">₱${Number(i.price_at_time).toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>`).join('');
                } else {
                    rows = `<tr><td colspan=\"4\" style=\"text-align:center;\">No parts found.</td></tr>`;
                }
                
                // Transaction Math
                const partsTotal = parseFloat(q.total_price || 0);
                const laborFee = parseFloat(q.labor_fee || 0);
                const grandTotal = partsTotal + laborFee;
                const amountPaid = parseFloat(q.amount_paid || 0);
                const balanceDue = parseFloat(q.balance_due || 0);
                
                let change = 0;
                if (amountPaid > grandTotal) {
                    change = amountPaid - grandTotal;
                }

                const w = window.open('', '', 'width=800,height=800');
                w.document.write(`
                    <html><head><title>Print Quote #BLD-${String(q.id).padStart(4, '0')}</title>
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
                    <div class="header">
                        <h1 style="margin:0; color:#111c44;">PC Project Technology</h1>
                        <div class="store-info">
                            123 Tech Avenue, Cagayan de Oro City<br>
                            Tel: 0917-123-4567 | Email: sales@pcproject.com
                        </div>
                    </div>
                    
                    <div style="display:flex; justify-content:space-between; margin-bottom: 20px;">
                        <div>
                            <b>Customer:</b> ${sessionStorage.getItem('userName') || 'Customer'}<br>
                            <b>Quote Ref:</b> #BLD-${String(q.id).padStart(4, '0')}<br>
                            <b>Status:</b> ${q.status}
                        </div>
                        <div style="text-align:right;">
                            <b>Date:</b> ${new Date(q.date_added).toLocaleDateString()}<br>
                            <b>Technician:</b> ${q.technician || 'Pending'}
                        </div>
                    </div>

                    <table>
                        <thead><tr><th>Part Name</th><th>Serial Number</th><th style="text-align:center;">Qty</th><th style="text-align:right">Price</th></tr></thead>
                        <tbody>${rows}</tbody>
                    </table>

                    <table class="totals-table">
                        <tr><td style="text-align:right; font-weight:bold;">Parts Total:</td><td style="text-align:right;">₱${partsTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                        <tr><td style="text-align:right; font-weight:bold;">Labor Fee:</td><td style="text-align:right;">₱${laborFee.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                        <tr class="total-row"><td style="text-align:right;">Grand Total:</td><td style="text-align:right;">₱${grandTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                        
                        <tr><td colspan="2" style="height:10px;"></td></tr>
                        
                        <tr><td style="text-align:right; font-weight:bold; color:#a3aed0;">Payment Method:</td><td style="text-align:right; color:#a3aed0;">${q.payment_method || 'None'}</td></tr>
                        <tr><td style="text-align:right; font-weight:bold; color:#05cd99;">Amount Paid:</td><td style="text-align:right; color:#05cd99;">₱${amountPaid.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                        ${change > 0 ? `<tr><td style="text-align:right; font-weight:bold; color:#f57f17;">Change:</td><td style="text-align:right; color:#f57f17;">₱${change.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>` : ''}
                        <tr><td style="text-align:right; font-weight:bold; color:#ee5d50;">Balance Due:</td><td style="text-align:right; color:#ee5d50; font-weight:bold;">₱${balanceDue.toLocaleString(undefined, {minimumFractionDigits: 2})}</td></tr>
                    </table>

                    <div class="terms">
                        <b>WARRANTY POLICY & TERMS OF SERVICE</b><br>
                        7 days replacement, 1 year service warranty. Physical damage, burn marks, bent pins, or liquid damage strictly voids the warranty.<br>
                        Please present this receipt for any warranty claims. <b>No Receipt, No Box, No Warranty.</b><br>
                        <i>This is a computer-generated document and requires no signature.</i>
                    </div>
                    
                    <script>setTimeout(() => { window.print(); }, 500);<\/script>
                    </body></html>
                `);
                w.document.close();
            } catch (err) {
                console.error("Print Error:", err);
                notifyError("Failed to load build details for printing.");
            }
        }

        // Helper to prevent HTML injection in notes
        function escapeHtml(unsafe) {
            return (unsafe || "").replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        // Initialize
        loadMyQuotes();
    </script>
</body>
</html>