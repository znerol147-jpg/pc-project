<style>
    /* Premium Sidebar Styling */
    .sidebar {
        width: 260px;
        background: #ffffff;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.02);
        display: flex;
        flex-direction: column;
        padding: 30px 20px;
        z-index: 1000;
        border-right: 1px solid #f4f7fe;
    }
    
    .sidebar .brand {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 40px;
        padding: 0 10px;
    }
    
    /* THE FIXED LOGO CSS */
    .sidebar .brand-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4f7fe;
        border-radius: 12px;
        padding: 5px;
    }
    
    .sidebar .brand-icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    
    .sidebar .brand-text {
        font-size: 20px;
        font-weight: 900;
        color: #111c44;
        line-height: 1.2;
    }
    
    .sidebar .brand-text span {
        font-size: 11px;
        font-weight: 700;
        color: #476eef;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }
    
    .sidebar .menu-label {
        font-size: 12px;
        font-weight: 800;
        color: #a3aed0;
        margin-bottom: 15px;
        padding: 0 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .sidebar .nav-links, .sidebar .bottom-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .sidebar .nav-links li, .sidebar .bottom-links li {
        margin-bottom: 8px;
    }
    
    .sidebar a {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 14px 20px;
        border-radius: 14px;
        text-decoration: none;
        color: #a3aed0;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Hover Animation */
    .sidebar a:hover {
        background: #f4f7fe;
        color: #476eef;
        transform: translateX(5px);
    }
    
    /* Active State styling */
    .sidebar a.active {
        background: #476eef;
        color: white;
        box-shadow: 0 10px 20px rgba(71, 110, 239, 0.25);
    }
    
    .sidebar .bottom-links {
        margin-top: auto;
    }
    
    /* Special Hover for Sign Out */
    .sidebar .bottom-links a:hover {
        background: #ffebee;
        color: #ee5d50;
    }
</style>

<div class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <img src="../assets/img/logopc.png" alt="PC Project Logo">
        </div>
        <div class="brand-text">PC Project<br><span>Customer Portal</span></div>
    </div>
    
    <div class="menu-label">MENU</div>
    <ul class="nav-links">
        <li>
            <a href="customer_dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'customer_dashboard.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-house"></i> <span>My Dashboard</span>
            </a>
        </li>
        <li>
            <a href="build_pc.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'build_pc.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-hammer"></i> <span>Request PC Build</span>
            </a>
        </li>
        <li>
        <a href="catalog.php" class="nav-item <?php echo $current_page == 'catalog.php' ? 'active' : ''; ?>">
    <i class="fa-solid fa-store"></i> <span>Parts Catalog</span>
</a></li>
        
        <li>
            <a href="my_quotes.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'my_quotes.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-file-invoice-dollar"></i> <span>My Quotes</span>
            </a>
        </li>
        <li>
            <a href="customer_settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'customer_settings.php' ? 'active' : ''; ?>">
                <i class="fa-solid fa-gear"></i> <span>Settings</span>
            </a>
        </li>
    </ul>

    <div class="bottom-links">
        <ul>
            <li>
                <a href="../logout.php">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> <span>Sign Out</span>
                </a>
            </li>
        </ul>
    </div>
</div>