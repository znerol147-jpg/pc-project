<?php 
session_start();
define('ACCESS_ALLOWED', true); 

if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

// Only Admin & Upper Management should dictate pricing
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
    <title>PC Project - Pricing Review</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <script>const CSRF_TOKEN = "<?php echo $csrf_token; ?>";</script>
    <style>
        .review-panel { background: #fff8e1; border: 1px dashed #f57f17; padding: 15px; border-radius: 12px; margin-bottom: 20px; }
        .profit-display { font-size: 20px; font-weight: 900; padding: 10px; border-radius: 8px; text-align: center; margin-top: 10px; border: 2px solid transparent; }
        .profit-good { color: #05cd99; background: #e8f5e9; border-color: #05cd99; }
        .profit-bad { color: #ee5d50; background: #ffebee; border-color: #ee5d50; }
        .input-xl { font-size: 18px; font-weight: bold; color: #476eef; padding: 10px; width: 100%; border-radius: 8px; border: 1px solid #ccc; outline: none; }
        .input-xl:focus { border-color: #476eef; }
    </style>
</head>
<body>

<?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
        <header>
            <div><h2>Pricing & QA Review</h2></div>
        </header>

        <div class="review-panel">
            <h4 style="margin:0 0 5px 0; color:#f57f17;"><i class="fa-solid fa-tags"></i> Items Awaiting Approval</h4>
            <p style="margin:0; font-size:13px; color:#f57f17;">The items below have been received from suppliers but are quarantined. You must review the cost and set the final selling price before they are added to active inventory.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th style="text-align:center;">Pending Qty</th>
                        <th style="text-align:right;">Last Known Cost</th>
                        <th style="text-align:right;">Current Selling Price</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody id="reviewTableBody"></tbody>
            </table>
        </div>
    </main>

    <!-- PRICING APPROVAL MODAL -->
    <div id="pricingModal" class="modal" style="z-index: 2000;">
        <div class="modal-content" style="max-width: 500px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-calculator"></i> Set Pricing</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('pricingModal').style.display='none'"></i>
            </div>
            
            <input type="hidden" id="reviewProdId">
            <h3 id="reviewProdName" style="color:#2b3674; margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">Product Name</h3>

            <div style="display:flex; justify-content:space-between; margin-bottom:15px;">
                <span style="font-weight:bold; font-size:12px; color:#a3aed0;">Items waiting to go live:</span>
                <span id="reviewPendingQty" style="background:#e0e7ff; color:#476eef; padding:2px 8px; border-radius:6px; font-weight:bold;">0</span>
            </div>

            <div style="display:flex; gap:15px; margin-bottom:15px;">
                <div style="flex:1;">
                    <label style="font-weight:bold; font-size:12px; color:#a3aed0;">Cost Price (₱)</label>
                    <input type="number" id="reviewCost" class="input-xl" step="0.01" oninput="calculateProfit()">
                </div>
                <div style="flex:1;">
                    <label style="font-weight:bold; font-size:12px; color:#a3aed0;">Selling Price (₱)</label>
                    <input type="number" id="reviewPrice" class="input-xl" step="0.01" oninput="calculateProfit()">
                </div>
            </div>

            <label style="font-weight:bold; font-size:12px; color:#a3aed0;">Estimated Profit per Unit</label>
            <div id="profitDisplay" class="profit-display profit-good">₱0.00</div>

            <div class="modal-footer" style="margin-top:20px;">
                <button class="btn-cancel" onclick="document.getElementById('pricingModal').style.display='none'">Cancel</button>
                <button class="btn-save" style="background:#05cd99;" onclick="submitPricing()">Approve & Release to Stock</button>
            </div>
        </div>
    </div>

    <script>
        const API_URL = "../api/pricing_review_api.php";
        let pendingItems = [];

        async function fetchPendingItems() {
            try {
                const res = await fetch(API_URL, { credentials: 'include' });
                const data = await res.json();
                
                if(data.error) {
                    notifyError(data.error);
                    return;
                }
                
                pendingItems = data.items || [];
                renderTable();
            } catch(e) { console.error("Error fetching items:", e); }
        }

        function renderTable() {
            const tbody = document.getElementById("reviewTableBody");
            tbody.innerHTML = "";

            if(pendingItems.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:25px; color:#05cd99; font-weight:bold;"><i class="fa-solid fa-check-circle"></i> All clear! No items pending review.</td></tr>';
                return;
            }

            pendingItems.forEach(i => {
                const cost = parseFloat(i.current_cost) || 0;
                const price = parseFloat(i.current_price) || 0;

                tbody.innerHTML += `
                    <tr class="data-row">
                        <td style="font-weight:bold; color:#2b3674;">${escapeHtml(i.name)}</td>
                        <td>${escapeHtml(i.category)}</td>
                        <td style="text-align:center;"><span style="background:#ffedd5; color:#ea580c; padding:4px 8px; border-radius:12px; font-weight:bold;">${i.pending_qty} Units</span></td>
                        <td style="text-align:right;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        <td style="text-align:right; font-weight:bold; color:#476eef;">₱${price.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        <td style="text-align:center;">
                            <button class="btn-save" style="background:#05cd99; padding:6px 12px; font-size:12px;" onclick="openReviewModal(${i.id})">
                                <i class="fa-solid fa-tags"></i> Review
                            </button>
                        </td>
                    </tr>
                `;
            });
        }

        function openReviewModal(id) {
            const item = pendingItems.find(i => i.id == id);
            if(!item) return;

            document.getElementById("reviewProdId").value = item.id;
            document.getElementById("reviewProdName").innerText = item.name;
            document.getElementById("reviewPendingQty").innerText = item.pending_qty;
            document.getElementById("reviewCost").value = parseFloat(item.current_cost).toFixed(2);
            document.getElementById("reviewPrice").value = parseFloat(item.current_price).toFixed(2);
            
            calculateProfit();
            document.getElementById("pricingModal").style.display = "block";
        }

        function calculateProfit() {
            const cost = parseFloat(document.getElementById("reviewCost").value) || 0;
            const price = parseFloat(document.getElementById("reviewPrice").value) || 0;
            const profit = price - cost;
            
            const display = document.getElementById("profitDisplay");
            display.innerText = `₱${profit.toLocaleString(undefined, {minimumFractionDigits:2})}`;
            
            if (profit > 0) {
                display.className = "profit-display profit-good";
            } else {
                display.className = "profit-display profit-bad";
            }
        }

        async function submitPricing() {
            const id = document.getElementById("reviewProdId").value;
            const cost = parseFloat(document.getElementById("reviewCost").value) || 0;
            const price = parseFloat(document.getElementById("reviewPrice").value) || 0;

            if (price <= 0) return notifyWarning("Selling price must be greater than zero.");
            if (price < cost) {
                if(!confirm("Warning: Your selling price is lower than the cost. You will lose money on this item. Proceed anyway?")) {
                    return;
                }
            }

            const btn = document.querySelector("#pricingModal .btn-save");
            btn.innerText = "Approving..."; btn.disabled = true;

            try {
                const res = await fetch(API_URL, {
                    method: "POST",
                    headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN },
                    body: JSON.stringify({ product_id: id, cost_price: cost, selling_price: price })
                });
                
                const data = await res.json();
                if(data.error) {
                    notifyError(data.error);
                } else {
                    document.getElementById("pricingModal").style.display = "none";
                    notifySuccess("Items released to Live Inventory!");
                    fetchPendingItems();
                }
            } catch(e) { notifyError("Network error."); }

            btn.innerText = "Approve & Release to Stock"; btn.disabled = false;
        }

        function escapeHtml(text) { 
            if(text === null || text === undefined) return ""; 
            return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;"); 
        }

        window.onclick = function(e) {
            if(e.target == document.getElementById('pricingModal')) document.getElementById('pricingModal').style.display = 'none';
        }

        document.addEventListener("DOMContentLoaded", fetchPendingItems);
    </script>
</body>
</html>