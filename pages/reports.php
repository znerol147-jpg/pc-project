<?php 
session_start();
define('ACCESS_ALLOWED', true); 

if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

// Only Admin & Management should see advanced reports
$allowed_roles = ['admin', 'operation_manager', 'branch_manager', 'sales_manager', 'cashier'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    echo "<script>alert('⛔ Access Denied'); window.location.href='dashboard.php';</script>";
    exit;
}

if (empty($_SESSION['csrf_token'])) { $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); }
$csrf_token = $_SESSION['csrf_token'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PC Project - System Reports</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .tabs { display: flex; gap: 10px; margin-bottom: 20px; border-bottom: 2px solid #e0e7ff; padding-bottom: 10px; }
        .tab-btn { background: none; border: none; font-size: 16px; font-weight: 700; color: #a3aed0; cursor: pointer; padding: 10px 20px; border-radius: 8px; transition: 0.2s; }
        .tab-btn:hover { background: #f4f7fe; color: #476eef; }
        .tab-btn.active { background: #476eef; color: white; }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 20px; }
        .kpi-card { background: white; padding: 20px; border-radius: 12px; border: 1px solid #e0e7ff; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        .kpi-title { font-size: 13px; color: #a3aed0; font-weight: 700; text-transform: uppercase; margin-bottom: 5px; }
        .kpi-value { font-size: 24px; font-weight: 900; color: #2b3674; }
        
        .report-filters { display: flex; gap: 15px; margin-bottom: 20px; background: #f8f9fc; padding: 15px; border-radius: 12px; border: 1px dashed #a3aed0; align-items: center; }
        .filter-input { padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 13px; outline: none; }

        .sales-row { cursor: pointer; transition: 0.2s; }
        .sales-row:hover { background-color: #f4f7fe !important; }

        @media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }
            .print-area { position: absolute; left: 0; top: 0; width: 100%; }
            .report-filters, .tabs, header, .sidebar, .action-buttons { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; }
            .kpi-grid { grid-template-columns: repeat(3, 1fr) !important; }
        }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <header>
            <div><h2>System Reports</h2></div>
        </header>

        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('sales')"><i class="fa-solid fa-chart-line"></i> Sales Report</button>
            <button class="tab-btn" onclick="switchTab('inventory')"><i class="fa-solid fa-box"></i> Inventory Valuation</button>
        </div>

        <!-- ================= SALES REPORT TAB ================= -->
        <div id="tab-sales" class="tab-content active print-area">
            
            <div class="report-filters">
                <input type="date" id="startDate" class="filter-input">
                <span style="color:#a3aed0; font-weight:bold;">to</span>
                <input type="date" id="endDate" class="filter-input">
                
                <button class="btn-save" style="background:#f4f7fe; color:#476eef; border:1px solid #476eef; padding: 10px;" onclick="setQuickDate('month')">This Month</button>
                <button class="btn-save" style="background:#f4f7fe; color:#476eef; border:1px solid #476eef; padding: 10px;" onclick="setQuickDate('year')">This Year</button>

                <select id="statusFilter" class="filter-input">
                    <option value="All">All Transactions</option>
                    <option value="Sold" selected>Valid Sales Only</option>
                    <option value="Returned">Returned / Voided</option>
                </select>

                <input type="text" id="salesSearch" class="filter-input" placeholder="Search Txn ID..." style="flex:1;">
                
                <button class="btn-save" onclick="loadSales()"><i class="fa-solid fa-filter"></i> Apply Filters</button>
                <button class="btn-save" style="background:#111c44;" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-title">Total Revenue</div>
                    <div class="kpi-value" id="kpiRevenue" style="color:#476eef;">₱0.00</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-title">Total Cost</div>
                    <div class="kpi-value" id="kpiCost">₱0.00</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-title">Gross Profit</div>
                    <div class="kpi-value" id="kpiProfit" style="color:#05cd99;">₱0.00</div>
                </div>
            </div>

            <div class="table-container">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="width: 30px; border-bottom:2px solid #eee;"></th>
                            <th style="text-align:left; border-bottom:2px solid #eee; padding:10px;">Date</th>
                            <th style="text-align:left; border-bottom:2px solid #eee; padding:10px;">Transaction ID</th>
                            <th style="text-align:center; border-bottom:2px solid #eee; padding:10px;">Total Items</th>
                            <th style="text-align:right; border-bottom:2px solid #eee; padding:10px;">Revenue</th>
                            <th style="text-align:right; border-bottom:2px solid #eee; padding:10px;">Cost</th>
                            <th style="text-align:right; border-bottom:2px solid #eee; padding:10px;">Profit</th>
                            <th style="text-align:center; border-bottom:2px solid #eee; padding:10px;">Method</th>
                        </tr>
                    </thead>
                    <tbody id="salesTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- ================= INVENTORY REPORT TAB ================= -->
        <div id="tab-inventory" class="tab-content print-area">
            
            <div class="report-filters">
                <select id="invCatFilter" class="filter-input" onchange="loadInventoryReport()">
                    <option value="All">All Categories</option>
                    <option value="Processor">Processor</option>
                    <option value="Motherboard">Motherboard</option>
                    <option value="Graphics Card">Graphics Card</option>
                    <option value="Memory">Memory</option>
                    <option value="Storage">Storage</option>
                    <option value="Power Supply">Power Supply</option>
                    <option value="Case">Case</option>
                    <option value="Cooling System">Cooling System</option>
                    <option value="Peripherals">Peripherals</option>
                </select>
                <div style="flex:1;"></div>
                <button class="btn-save" style="background:#111c44;" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
            </div>

            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-title">Total Unique Items</div>
                    <div class="kpi-value" id="invTotalItems">0</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-title">Total Physical Stock</div>
                    <div class="kpi-value" id="invTotalStock">0 Units</div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-title">Total Asset Value</div>
                    <div class="kpi-value" id="invTotalAsset" style="color:#05cd99;">₱0.00</div>
                </div>
            </div>

            <div class="table-container">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="text-align:left; border-bottom:2px solid #eee; padding:10px;">Product Name</th>
                            <th style="text-align:left; border-bottom:2px solid #eee; padding:10px;">Category</th>
                            <th style="text-align:center; border-bottom:2px solid #eee; padding:10px;">Stock</th>
                            <th style="text-align:right; border-bottom:2px solid #eee; padding:10px;">Unit Cost</th>
                            <th style="text-align:right; border-bottom:2px solid #eee; padding:10px;">Total Asset Value</th>
                        </tr>
                    </thead>
                    <tbody id="inventoryTableBody"></tbody>
                </table>
            </div>

        </div>
    </main>

    <script>
        function switchTab(tab) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active', 'print-area'));
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            
            document.getElementById('tab-' + tab).classList.add('active', 'print-area');
            event.currentTarget.classList.add('active');

            if(tab === 'sales') loadSales();
            if(tab === 'inventory') loadInventoryReport();
        }

        function setQuickDate(range) {
            const today = new Date();
            let start = "";
            let end = today.toISOString().split('T')[0];

            if (range === 'month') {
                const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
                firstDay.setMinutes(firstDay.getMinutes() - firstDay.getTimezoneOffset());
                start = firstDay.toISOString().split('T')[0];
            } 
            else if (range === 'year') {
                const firstDay = new Date(today.getFullYear(), 0, 1);
                firstDay.setMinutes(firstDay.getMinutes() - firstDay.getTimezoneOffset());
                start = firstDay.toISOString().split('T')[0];
            }

            document.getElementById('startDate').value = start;
            document.getElementById('endDate').value = end;
            loadSales();
        }

        // --- SALES REPORT LOGIC ---
        async function loadSales() {
            const start = document.getElementById("startDate").value;
            const end = document.getElementById("endDate").value;
            const status = document.getElementById("statusFilter").value;
            const search = document.getElementById("salesSearch").value;

            try {
                const res = await fetch(`../api/reports_api.php?start_date=${start}&end_date=${end}&status=${status}&search=${search}&limit=1000`, { credentials: 'include' });
                const data = await res.json();

                document.getElementById("kpiRevenue").innerText = `₱${Number(data.kpi.revenue || 0).toLocaleString(undefined, {minimumFractionDigits:2})}`;
                document.getElementById("kpiCost").innerText = `₱${Number(data.kpi.total_cost || 0).toLocaleString(undefined, {minimumFractionDigits:2})}`;
                document.getElementById("kpiProfit").innerText = `₱${Number(data.kpi.gross_profit || 0).toLocaleString(undefined, {minimumFractionDigits:2})}`;

                const tbody = document.getElementById("salesTableBody");
                tbody.innerHTML = "";

                if (!data.sales || data.sales.length === 0) {
                    tbody.innerHTML = "<tr><td colspan='8' style='text-align:center; padding:20px; color:#a3aed0;'>No sales records found for this period.</td></tr>";
                    return;
                }

                data.sales.forEach(s => {
                    const rev = parseFloat(s.total_revenue) || 0;
                    const cost = parseFloat(s.total_cost) || 0;
                    const profit = parseFloat(s.profit) || 0;
                    const profitColor = profit >= 0 ? '#05cd99' : '#ee5d50';
                    const date = s.sale_date ? s.sale_date.split(' ')[0] : '-';

                    tbody.innerHTML += `
                        <tr class="sales-row" onclick="toggleDetails('${s.transaction_id}')" style="border-bottom: 1px solid #f8f9fc;">
                            <td style="text-align:center;"><i id="icon_${s.transaction_id}" class="fa-solid fa-chevron-down" style="color:#a3aed0;"></i></td>
                            <td style="padding:10px;">${date}</td>
                            <td style="padding:10px; font-family:monospace; font-weight:bold; color:#476eef;">${s.transaction_id}</td>
                            <td style="text-align:center; padding:10px;">${s.total_items}</td>
                            <td style="text-align:right; padding:10px; font-weight:bold;">₱${rev.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                            <td style="text-align:right; padding:10px;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                            <td style="text-align:right; padding:10px; font-weight:bold; color:${profitColor};">₱${profit.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                            <td style="text-align:center; padding:10px;">${s.payment_method}</td>
                        </tr>
                        <tr id="details_${s.transaction_id}" style="display:none; background-color: #fafbfc;">
                            <td colspan="8" style="padding: 0;">
                                <div id="content_${s.transaction_id}"></div>
                            </td>
                        </tr>
                    `;
                });
            } catch(e) { console.error(e); }
        }

        // --- EXPANDABLE ROW LOGIC ---
        async function toggleDetails(txnId) {
            const detailsRow = document.getElementById(`details_${txnId}`);
            const contentDiv = document.getElementById(`content_${txnId}`);
            const icon = document.getElementById(`icon_${txnId}`);

            if (detailsRow.style.display === 'none') {
                // Expand
                detailsRow.style.display = 'table-row';
                icon.classList.remove('fa-chevron-down');
                icon.classList.add('fa-chevron-up');

                // Fetch details if not already loaded
                if (contentDiv.innerHTML === '') {
                    contentDiv.innerHTML = '<div style="padding: 15px; text-align: center; color: #a3aed0;">Loading items...</div>';
                    
                    try {
                        const res = await fetch(`../api/reports_api.php?action=get_transaction_details&transaction_id=${encodeURIComponent(txnId)}`, { credentials: 'include' });
                        const data = await res.json();
                        
                        let clientHtml = '';
                        if (data.client && data.client.name) {
                            clientHtml = `<div style="margin-bottom:10px; font-size:12px; color:#2b3674; background:#fff; padding:10px; border-radius:6px; border:1px dashed #c7d2fe;">
                                            <i class="fa-solid fa-user"></i> <b>Customer:</b> ${escapeHtml(data.client.name)} &nbsp;&nbsp;|&nbsp;&nbsp; 
                                            <i class="fa-solid fa-phone"></i> <b>Contact:</b> ${escapeHtml(data.client.phone || 'N/A')}
                                          </div>`;
                        }

                        let itemsHtml = '<table style="width:100%; background:white; border-radius:8px; border-collapse:collapse;">';
                        itemsHtml += '<thead><tr style="border-bottom:2px solid #eee;"><th style="padding:8px; text-align:left;">Product Name</th><th style="padding:8px; text-align:left;">Serial No.</th><th style="text-align:center; padding:8px;">Qty</th><th style="text-align:right; padding:8px;">Unit Cost</th><th style="text-align:right; padding:8px;">Total Price</th></tr></thead><tbody>';
                        
                        if(data.items && data.items.length > 0) {
                            data.items.forEach(i => {
                                const cost = parseFloat(i.cost_price) || 0;
                                const total = parseFloat(i.total_price) || 0; 
                                
                                itemsHtml += `<tr style="border-bottom:1px solid #f4f7fe;">
                                    <td style="padding:8px; font-weight:bold; color:#2b3674;">${escapeHtml(i.product_name)}</td>
                                    <td style="padding:8px; font-family:monospace; color:#476eef;">${escapeHtml(i.serial_number || '-')}</td>
                                    <td style="text-align:center; padding:8px; font-weight:bold;">${i.quantity}</td>
                                    <td style="text-align:right; padding:8px; color:#a3aed0;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                                    <td style="text-align:right; padding:8px; font-weight:bold; color:#476eef;">₱${total.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                                </tr>`;
                            });
                        } else {
                            itemsHtml += '<tr><td colspan="5" style="text-align:center; padding:15px; color:#a3aed0;">No items found in this transaction.</td></tr>';
                        }
                        itemsHtml += '</tbody></table>';

                        contentDiv.innerHTML = `<div style="padding: 15px; border: 1px solid #e0e7ff; border-radius: 8px; margin: 10px;">${clientHtml}${itemsHtml}</div>`;
                    } catch(e) {
                        contentDiv.innerHTML = '<div style="color:#ee5d50; padding:15px; text-align:center;">Failed to load transaction details.</div>';
                    }
                }
            } else {
                // Collapse
                detailsRow.style.display = 'none';
                icon.classList.remove('fa-chevron-up');
                icon.classList.add('fa-chevron-down');
            }
        }

        // --- INVENTORY REPORT LOGIC ---
        async function loadInventoryReport() {
            const cat = document.getElementById("invCatFilter").value;
            
            try {
                const res = await fetch(`../api/api.php?limit=-1&category=${encodeURIComponent(cat)}`, { credentials: 'include' });
                const data = await res.json();
                
                const inventoryList = Array.isArray(data) ? data : (data.inventory || []);
                const tbody = document.getElementById("inventoryTableBody");
                tbody.innerHTML = "";

                let totalItems = 0;
                let totalStock = 0;
                let totalAsset = 0;

                const filtered = inventoryList.filter(i => i.category !== 'Service' && i.is_archived == 0);

                if (filtered.length === 0) {
                    tbody.innerHTML = "<tr><td colspan='5' style='text-align:center; padding:20px; color:#a3aed0;'>No inventory records found.</td></tr>";
                } else {
                    filtered.forEach(i => {
                        const stock = parseInt(i.stock, 10) || 0;
                        const cost = parseFloat(i.cost_price) || 0;
                        const assetValue = stock * cost;

                        totalItems++;
                        totalStock += stock;
                        totalAsset += assetValue;

                        tbody.innerHTML += `
                            <tr style="border-bottom: 1px solid #f8f9fc;">
                                <td style="padding:10px; font-weight:bold; color:#2b3674;">${escapeHtml(i.name)}</td>
                                <td style="padding:10px;">${escapeHtml(i.category)}</td>
                                <td style="text-align:center; padding:10px; font-weight:bold; ${stock <= 5 ? 'color:#ee5d50;' : ''}">${stock}</td>
                                <td style="text-align:right; padding:10px;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                                <td style="text-align:right; padding:10px; font-weight:bold; color:#476eef;">₱${assetValue.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                            </tr>
                        `;
                    });
                }

                // Update KPIs
                document.getElementById("invTotalItems").innerText = totalItems;
                document.getElementById("invTotalStock").innerText = totalStock.toLocaleString() + " Units";
                document.getElementById("invTotalAsset").innerText = `₱${totalAsset.toLocaleString(undefined, {minimumFractionDigits:2})}`;

            } catch(e) { console.error(e); }
        }

        function escapeHtml(text) { 
            if(!text) return ""; 
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;"); 
        }

        document.addEventListener("DOMContentLoaded", () => {
            const today = new Date();
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            
            firstDay.setMinutes(firstDay.getMinutes() - firstDay.getTimezoneOffset());
            
            document.getElementById('startDate').value = firstDay.toISOString().split('T')[0];
            document.getElementById('endDate').value = today.toISOString().split('T')[0];
            
            loadSales();
        });
    </script>
</body>
</html>