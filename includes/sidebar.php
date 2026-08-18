<?php
// Prevent direct access
if (!defined('ACCESS_ALLOWED')) { die("Direct access not permitted."); }

$current_page = strtolower(basename($_SERVER['PHP_SELF']));
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<style>
    /* ============================
       1. DESKTOP STYLES (Default)
       ============================ */
    .sidebar {
        display: flex;
        flex-direction: column; 
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        width: 250px;
        background: white;
        padding: 20px;
        box-shadow: 2px 0 10px rgba(0,0,0,0.03);
        z-index: 1000;
        transition: all 0.3s ease;
    }

    /* Redesigned Brand Header & Toggle */
    .brand { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; padding: 0 5px; }
    .brand-content { display: flex; align-items: center; gap: 10px; overflow: hidden; }
    .brand-content img { width: 35px; flex-shrink: 0; }
    .brand-content h3 { color: #476eef; margin: 0; font-size: 1.1rem; white-space: nowrap; font-weight: 800; }
    
    .desktop-toggle-btn { font-size: 18px; color: #a3aed0; cursor: pointer; transition: 0.2s; padding: 5px; }
    .desktop-toggle-btn:hover { color: #476eef; }

    .nav-list {
        flex-grow: 1;
        list-style: none;
        padding: 0;
        margin: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .nav-item {
        padding: 12px 15px;
        margin-bottom: 5px;
        border-radius: 10px;
        cursor: pointer;
        color: #a3aed0;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.2s;
        text-decoration: none;
        white-space: nowrap;
    }

    .nav-item:hover, .nav-item.active { background: #476eef; color: white; }
    .nav-item i { width: 20px; text-align: center; }

    .logout-container { margin-top: auto; padding-top: 20px; border-top: 1px solid #f4f7fe; }
    
    .btn-logout {
        width: 100%; padding: 12px; background: #f4f7fe; color: #476eef;
        border: none; border-radius: 10px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 10px; transition: 0.2s;
    }
    .btn-logout:hover { background: #fee2e2; color: #ef4444; }

    /* MENU TOGGLE BUTTON (Mobile Only) */
    .mobile-menu-btn {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 3000;
        background: white;
        color: #476eef;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #e0e7ff;
    }

    /* GLOBAL FIX: Ensure Main Content slides over and stretches to fill the gap */
    body .main-content { 
        transition: margin-left 0.3s ease, width 0.3s ease; 
    }
    
    @media (min-width: 1025px) {
        body:not(.sidebar-collapsed) .main-content { 
            margin-left: 250px; 
            width: calc(100% - 250px) !important; 
        }
        body.sidebar-collapsed .main-content { 
            margin-left: 80px !important; 
            width: calc(100% - 80px) !important; 
        }
    }

    @media (max-width: 1024px) {
        .sidebar { left: -280px; box-shadow: none; }
        .sidebar.active { left: 0; box-shadow: 5px 0 50px rgba(0,0,0,0.2); }
        .mobile-menu-btn { display: flex; }
        .desktop-toggle-btn { display: none; }
        body .main-content { margin-left: 0 !important; width: 100% !important; padding: 15px; }
    }

    /* Modal Styles */
    .logout-modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4); align-items: center; justify-content: center; backdrop-filter: blur(3px); }
    .logout-content { background-color: white; padding: 30px; border-radius: 20px; width: 320px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.15); animation: popIn 0.3s ease; }
    .logout-icon-box { width: 60px; height: 60px; background: #fee2e2; color: #ef4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px auto; }
    .logout-actions { display: flex; gap: 10px; margin-top: 20px; }
    .btn-cancel-m { flex: 1; padding: 10px; border-radius: 8px; border: 1px solid #ddd; background: white; cursor: pointer; font-weight: 600; color: #666; }
    .btn-confirm-m { flex: 1; padding: 10px; border-radius: 8px; border: none; background: #ef4444; cursor: pointer; font-weight: 600; color: white; text-decoration: none; display: flex; align-items: center; justify-content: center; }
    @keyframes popIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }

    /* ============================
       ICON-ONLY SIDEBAR STATE
       ============================ */
    .sidebar.collapsed {
        width: 80px;
        padding: 20px 10px; 
    }

    /* Allow the flyout to escape the sidebar boundary */
    .sidebar.collapsed .nav-list {
        overflow: visible !important;
    }

    .sidebar.collapsed .brand-content h3,
    .sidebar.collapsed .nav-item span,
    .sidebar.collapsed .nav-item .fa-chevron-down,
    .sidebar.collapsed .btn-logout span {
        display: none !important; 
    }

    .sidebar.collapsed .brand { justify-content: center; padding: 0; }
    .sidebar.collapsed .brand-content { justify-content: center; width: 100%; }
    .sidebar.collapsed .brand-content img { width: 35px; margin: 0 auto; }
    .sidebar.collapsed .desktop-toggle-btn { font-size: 20px; color: #476eef; }
    
    .sidebar.collapsed .nav-item { justify-content: center; padding: 15px 0; }
    .sidebar.collapsed .nav-item i { width: auto; margin: 0; font-size: 18px; }
    .sidebar.collapsed .btn-logout { padding: 15px 0; }
    
    /* ============================
       SMOOTH DROPDOWN ANIMATION
       ============================ */
    .purchase-menu-container {
        position: relative;
    }

    /* Base style for expanded sidebar accordion */
    #purchaseDropdown {
        background: #ffffff !important;
        border: 1px solid #e0e7ff;
        border-radius: 12px !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important;
        margin: 5px 10px 10px 15px;
        padding: 8px !important;
        display: flex;
        flex-direction: column;
        
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        pointer-events: none; 
        transform: translateY(-10px); 
        transition: max-height 0.3s ease, opacity 0.3s ease, transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* Active Class for Expanded Sidebar */
    #purchaseDropdown.show-dropdown {
        max-height: 250px; 
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0); 
    }

    /* Flyout override when sidebar is collapsed */
    .sidebar.collapsed #purchaseDropdown {
        display: flex !important; 
        z-index: 9999 !important;
        position: absolute !important;
        left: 85px !important; 
        top: 0 !important;
        width: 220px !important;
        margin: 0 !important;
        
        max-height: none !important;
        overflow: visible !important;
        
        /* Start hidden and scaled down */
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        transform: translateX(-15px) scale(0.95) !important; 
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    /* Click Active Class for Collapsed Sidebar Flyout */
    .sidebar.collapsed #purchaseDropdown.show-dropdown {
        opacity: 1 !important;
        visibility: visible !important;
        pointer-events: auto !important;
        transform: translateX(0) scale(1) !important;
    }

    /* ============================
       SUB-MENU ICON ANIMATIONS
       ============================ */
    #purchaseDropdown a i {
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), color 0.2s ease;
        display: inline-block; 
    }
    #purchaseDropdown a:hover i { transform: scale(1.25) translateY(-3px); color: #476eef; }
    #purchaseDropdown a:active i { transform: scale(0.9) translateY(2px); transition: transform 0.1s ease; }
</style>

<!-- Mobile Only Toggle Button -->
<div class="mobile-menu-btn" onclick="toggleSidebar()">
    <i class="fa-solid fa-bars" style="font-size: 20px;"></i>
</div>

<aside class="sidebar">
    <div class="brand">
        <div class="brand-content">
            <img src="../assets/img/logopc.png" alt="PC Project Logo">
            <h3>PC Project</h3>
        </div>
        <i class="fa-solid fa-bars desktop-toggle-btn" onclick="toggleSidebar()"></i>
    </div>

    <ul class="nav-list">
        <?php if($role !== 'hr'): ?>
        <a href="dashboard.php" class="nav-item <?php echo ($current_page == 'index.php' || $current_page == 'dashboard.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-house"></i> <span>Dashboard</span>
        </a>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'sales_associate', 'sales_manager', 'operation_manager', 'branch_manager'])): ?>
        <a href="inventory.php" class="nav-item <?php echo $current_page == 'inventory.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-box"></i> <span>Inventory</span>
        </a>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'sales_associate', 'sales_manager'])): ?>
        <a href="custom_builds.php" class="nav-item <?php echo $current_page == 'custom_builds.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-screwdriver-wrench"></i> <span>Quotation</span>
        </a>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'operation_manager', 'branch_manager'])): ?>
        <?php 
            $isPurchaseActive = in_array($current_page, ['purchase_requests.php', 'purchase_orders.php', 'receiving.php']);
        ?>
        <div class="purchase-menu-container" style="margin-bottom: 5px;">
            <a href="#" class="nav-item <?php echo $isPurchaseActive ? 'active' : ''; ?>" onclick="togglePurchaseDropdown(event)" style="display:flex; justify-content: space-between; align-items:center;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-cart-shopping" style="width: 20px;"></i>
                    <span>Purchase</span>
                    <span class="badge" id="badgePurchaseMain" style="background:#ee5d50; color:white; padding:2px 6px; border-radius:10px; font-size:10px; font-weight:800; display:none;">0</span>
                </div>
                <!-- Removed the PHP rotation logic so it defaults to closed -->
                <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-right: 5px; transition: transform 0.3s ease;"></i>
            </a>
            
            <!-- Removed the PHP class logic so it stays closed until clicked -->
            <div id="purchaseDropdown">
                <a href="purchase_requests.php" style="padding: 10px; text-decoration: none; color: <?php echo $current_page == 'purchase_requests.php' ? '#476eef' : '#707eae'; ?>; display: flex; align-items: center; border-radius: 6px; font-size: 13px; font-weight: 700; background: <?php echo $current_page == 'purchase_requests.php' ? '#e0e7ff' : 'transparent'; ?>; transition: 0.2s;">
                    <i class="fa-solid fa-clipboard-list" style="margin-right: 10px; width: 15px; text-align: center;"></i> <span>Requisitions (PR)</span>
                    <span class="badge" id="badgeRequests" style="background:#ee5d50; color:white; padding:2px 6px; border-radius:10px; font-size:10px; margin-left:auto; display:none;">0</span>
                </a>
                <a href="purchase_orders.php" style="padding: 10px; text-decoration: none; color: <?php echo $current_page == 'purchase_orders.php' ? '#476eef' : '#707eae'; ?>; display: flex; align-items: center; border-radius: 6px; font-size: 13px; font-weight: 700; margin-top: 2px; background: <?php echo $current_page == 'purchase_orders.php' ? '#e0e7ff' : 'transparent'; ?>; transition: 0.2s;">
                    <i class="fa-solid fa-file-contract" style="margin-right: 10px; width: 15px; text-align: center;"></i> <span>Orders (PO)</span>
                </a>
                <a href="receiving.php" style="padding: 10px; text-decoration: none; color: <?php echo $current_page == 'receiving.php' ? '#476eef' : '#707eae'; ?>; display: flex; align-items: center; border-radius: 6px; font-size: 13px; font-weight: 700; margin-top: 2px; background: <?php echo $current_page == 'receiving.php' ? '#e0e7ff' : 'transparent'; ?>; transition: 0.2s;">
                    <i class="fa-solid fa-box-open" style="margin-right: 10px; width: 15px; text-align: center;"></i> <span>Receiving</span>
                    <span class="badge" id="badgeIncoming" style="background:#05cd99; color:white; padding:2px 6px; border-radius:10px; font-size:10px; margin-left:auto; display:none;">0</span>
                </a>
            </div>
        </div>
        
        <?php if(in_array($role, ['admin', 'operation_manager', 'branch_manager'])): ?>
<a href="pricing_review.php" class="nav-item <?php echo $current_page == 'pricing_review.php' ? 'active' : ''; ?>">
    <i class="fa-solid fa-tags"></i> <span>Pricing Review</span>
</a>
<?php endif; ?>

        <a href="suppliers.php" class="nav-item <?php echo $current_page == 'suppliers.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-truck"></i> <span>Suppliers</span>
        </a>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'sales_associate', 'sales_manager'])): ?>
        <a href="clients.php" class="nav-item <?php echo $current_page == 'clients.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-users"></i> <span>Clients</span>
        </a>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'operation_manager', 'branch_manager', 'sales_associate', 'sales_manager', 'cashier'])): ?>
        <a href="pos.php" class="nav-item <?php echo $current_page == 'pos.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-cash-register"></i> <span>POS</span>
        </a>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'operation_manager', 'branch_manager', 'sales_manager'])): ?>
        <a href="reports.php" class="nav-item <?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-chart-line"></i> <span>Reports</span>
        </a>
        <?php endif; ?>

        <?php if($role === 'admin'): ?>
        <a href="audit_logs.php" class="nav-item <?php echo $current_page == 'audit_logs.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-file-shield"></i> <span>Audit Logs</span>
        </a>
        <?php endif; ?>

        <?php if(in_array($role, ['admin', 'operation_manager', 'branch_manager'])): ?>
        <a href="warranty.php" class="nav-item <?php echo $current_page == 'warranty.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-shield-halved"></i> <span>Warranty Claims</span>
        </a>
        <?php endif; ?>

        <a href="settings.php" class="nav-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
            <i class="fa-solid fa-gear"></i> <span>Settings</span>
        </a>
    </ul>

    <div class="logout-container">
        <button class="btn-logout" onclick="openLogoutModal()">
            <i class="fa-solid fa-right-from-bracket"></i> <span>Sign Out</span>
        </button>
    </div>
</aside>

<div id="logoutModal" class="logout-modal">
    <div class="logout-content">
        <div class="logout-icon-box"><i class="fa-solid fa-right-from-bracket"></i></div>
        <h3 style="color: #2b3674; margin-bottom: 5px;">Sign Out?</h3>
        <p style="color: #a3aed0; font-size: 14px; margin-bottom: 20px;">Are you sure you want to end your session?</p>
        <div class="logout-actions">
            <button class="btn-cancel-m" onclick="closeLogoutModal()">Cancel</button>
            <a href="#" onclick="logout(); return false;" class="btn-confirm-m">Yes, Sign Out</a>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebarState = localStorage.getItem('pc_sidebar_state');
        if (sidebarState === 'collapsed' && window.innerWidth > 1024) {
            document.querySelector('.sidebar').classList.add('collapsed');
            document.body.classList.add('sidebar-collapsed');
        }

        updateSidebarBadges();
        setInterval(updateSidebarBadges, 15000);
    });

    function toggleSidebar() { 
        const sidebar = document.querySelector('.sidebar');
        const body = document.body;

        if (window.innerWidth > 1024) {
            sidebar.classList.toggle('collapsed');
            if (sidebar.classList.contains('collapsed')) {
                body.classList.add('sidebar-collapsed');
                localStorage.setItem('pc_sidebar_state', 'collapsed');
            } else {
                body.classList.remove('sidebar-collapsed');
                localStorage.setItem('pc_sidebar_state', 'expanded');
            }
        } else {
            sidebar.classList.toggle('active');
        }
    }

    function togglePurchaseDropdown(e) {
        e.preventDefault(); // Prevents page jumping
        const drop = document.getElementById("purchaseDropdown");
        drop.classList.toggle("show-dropdown"); // Opens it on click
        
        const chevron = e.currentTarget.querySelector('.fa-chevron-down');
        if (chevron) {
            chevron.style.transform = drop.classList.contains('show-dropdown') ? 'rotate(180deg)' : 'rotate(0deg)';
        }
    }

    // Handles automatically closing menus when you click somewhere else
    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.sidebar');
        const mobileBtn = document.querySelector('.mobile-menu-btn');
        const purchaseContainer = document.querySelector('.purchase-menu-container');
        const drop = document.getElementById("purchaseDropdown");

        // Close mobile slide menu
        if (window.innerWidth <= 1024) {
            if (sidebar.classList.contains('active') && !sidebar.contains(event.target) && !mobileBtn.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        }

        // Close Purchase flyout/accordion if you click outside of it
        if (purchaseContainer && !purchaseContainer.contains(event.target)) {
            if (drop && drop.classList.contains('show-dropdown')) {
                drop.classList.remove('show-dropdown');
                const chevron = purchaseContainer.querySelector('.fa-chevron-down');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            }
        }
    });

    async function updateSidebarBadges() {
        try {
            const res = await fetch('../api/orders_api.php?action=get_badges', { credentials: 'include' });
            const data = await res.json();
            
            const prCount = data.pending_requests || 0;
            const poCount = data.incoming_shipments || 0;
            const totalCount = prCount + poCount;

            const b1 = document.getElementById("badgeRequests");
            if (b1) { b1.innerText = prCount; b1.style.display = prCount > 0 ? "inline-block" : "none"; }

            const b2 = document.getElementById("badgeIncoming");
            if (b2) { b2.innerText = poCount; b2.style.display = poCount > 0 ? "inline-block" : "none"; }

            const bMain = document.getElementById("badgePurchaseMain");
            if (bMain) { bMain.innerText = totalCount; bMain.style.display = totalCount > 0 ? "inline-block" : "none"; }
        } catch(e) { console.error("Badge Error", e); }
    }

    function openLogoutModal() { document.getElementById('logoutModal').style.display = 'flex'; }
    function closeLogoutModal() { document.getElementById('logoutModal').style.display = 'none'; }
    window.onclick = function(event) {
        let modal = document.getElementById('logoutModal');
        if (event.target == modal) { modal.style.display = "none"; }
    }
</script>