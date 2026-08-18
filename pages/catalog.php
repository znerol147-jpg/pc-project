<?php
define('ACCESS_ALLOWED', true);
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { header("Location: ../index.php"); exit; }

$userName = isset($_SESSION['name']) ? $_SESSION['name'] : (isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Customer');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parts Catalog - PC Project</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        /* --- CATALOG SPECIFIC STYLES --- */
        .catalog-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        .category-filters { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 10px; margin-bottom: 20px; }
        .filter-btn { 
            background: white; border: 1px solid #e0e7ff; color: #476eef; padding: 8px 16px; 
            border-radius: 20px; font-size: 13px; font-weight: 700; cursor: pointer; transition: 0.3s; white-space: nowrap;
        }
        .filter-btn.active, .filter-btn:hover { background: #476eef; color: white; box-shadow: 0 4px 10px rgba(71, 110, 239, 0.3); }

        .catalog-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        
        .product-card { 
            background: white; border-radius: 16px; padding: 15px; text-align: center; 
            box-shadow: 0 10px 20px rgba(0,0,0,0.02); border: 1px solid #f4f7fe; transition: 0.3s;
            display: flex; flex-direction: column; justify-content: space-between; position: relative;
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(71, 110, 239, 0.1); border-color: #e0e7ff; }
        
        .product-image { width: 100%; height: 160px; object-fit: contain; margin-bottom: 15px; border-radius: 8px; }
        .product-cat { font-size: 11px; color: #a3aed0; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; margin-bottom: 5px; }
        .product-name { font-size: 14px; font-weight: 800; color: #111c44; margin-bottom: 10px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-price { font-size: 18px; font-weight: 900; color: #476eef; margin-bottom: 15px; }
        
        .btn-add-cart { 
            background: #111c44; color: white; border: none; padding: 10px; border-radius: 8px; 
            font-weight: 700; cursor: pointer; transition: 0.2s; width: 100%; 
        }
        .btn-add-cart:hover { background: #476eef; }
        .btn-add-cart:disabled { background: #e0e0e0; color: #a3aed0; cursor: not-allowed; }

        .stock-badge { position: absolute; top: 10px; right: 10px; padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 800; }
        .in-stock { background: #dcfce7; color: #16a34a; }
        .out-stock { background: #fee2e2; color: #dc2626; }

        /* --- FLOATING CART SIDEBAR --- */
        .cart-sidebar {
            position: fixed; top: 0; right: -400px; width: 350px; height: 100vh; 
            background: white; box-shadow: -5px 0 30px rgba(0,0,0,0.1); z-index: 3000;
            transition: right 0.3s ease; display: flex; flex-direction: column;
        }
        .cart-sidebar.open { right: 0; }
        .cart-header { padding: 20px; background: #111c44; color: white; display: flex; justify-content: space-between; align-items: center; }
        .cart-header h3 { margin: 0; }
        .cart-close { cursor: pointer; font-size: 20px; }
        
        .cart-items { padding: 20px; flex: 1; overflow-y: auto; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
        .cart-item-info { flex: 1; margin: 0 10px; }
        .cart-item-title { font-size: 13px; font-weight: 700; color: #111c44; margin-bottom: 5px; }
        .cart-item-price { font-size: 13px; color: #476eef; font-weight: 900; }
        
        .qty-controls { display: flex; align-items: center; gap: 10px; background: #f4f7fe; padding: 5px 10px; border-radius: 6px; }
        .qty-btn { background: none; border: none; font-weight: bold; color: #111c44; cursor: pointer; }
        
        .cart-footer { padding: 20px; border-top: 1px solid #eee; background: #f8f9fc; }
        .cart-total { display: flex; justify-content: space-between; font-size: 18px; font-weight: 900; color: #111c44; margin-bottom: 15px; }
        .btn-checkout { background: #05cd99; color: white; border: none; padding: 15px; border-radius: 8px; font-weight: 800; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-checkout:hover { background: #04b082; }

        .floating-cart-btn {
            position: fixed; bottom: 30px; right: 30px; background: #476eef; color: white;
            width: 60px; height: 60px; border-radius: 50%; display: flex; justify-content: center; align-items: center;
            font-size: 24px; cursor: pointer; box-shadow: 0 10px 25px rgba(71, 110, 239, 0.4); z-index: 2900;
        }
        .cart-badge { position: absolute; top: 0; right: 0; background: #ee5d50; color: white; width: 22px; height: 22px; border-radius: 50%; font-size: 12px; font-weight: bold; display: flex; justify-content: center; align-items: center; border: 2px solid white; }
    </style>
</head>
<body>
    <?php include '../includes/customer_sidebar.php'; ?>

    <div class="main-content">
        <div class="catalog-header">
            <div>
                <h2 style="margin: 0; color: #111c44; font-weight: 800;">Hardware Catalog</h2>
                <p style="margin: 5px 0 0 0; color: #a3aed0; font-size: 14px;">Browse and buy individual components.</p>
            </div>
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" placeholder="Search parts..." onkeyup="filterCatalog()">
            </div>
        </div>

        <div class="category-filters" id="categoryFilters">
            <button class="filter-btn active" onclick="setCategory('All', this)">All Parts</button>
            <button class="filter-btn" onclick="setCategory('Processor', this)">Processors</button>
            <button class="filter-btn" onclick="setCategory('Motherboard', this)">Motherboards</button>
            <button class="filter-btn" onclick="setCategory('Graphics Card', this)">Graphics Cards</button>
            <button class="filter-btn" onclick="setCategory('Memory', this)">Memory (RAM)</button>
            <button class="filter-btn" onclick="setCategory('Storage', this)">Storage</button>
            <button class="filter-btn" onclick="setCategory('Power Supply', this)">Power Supply</button>
            <button class="filter-btn" onclick="setCategory('Case', this)">Cases</button>
            <button class="filter-btn" onclick="setCategory('Cooling System', this)">Cooling</button>
            <button class="filter-btn" onclick="setCategory('Peripherals', this)">Peripherals</button>
        </div>

        <div class="catalog-grid" id="catalogGrid">
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px; color: #a3aed0;">Loading catalog...</div>
        </div>
    </div>

    <div class="floating-cart-btn" onclick="toggleCart()">
        <i class="fa-solid fa-cart-shopping"></i>
        <div class="cart-badge" id="cartCountBadge">0</div>
    </div>

    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3><i class="fa-solid fa-cart-shopping"></i> Your Cart</h3>
            <i class="fa-solid fa-xmark cart-close" onclick="toggleCart()"></i>
        </div>
        <div class="cart-items" id="cartItemsContainer">
            <div style="text-align:center; color:#a3aed0; margin-top:50px;">Your cart is empty.</div>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Grand Total:</span>
                <span id="cartGrandTotal">₱0.00</span>
            </div>
            <button class="btn-checkout" onclick="proceedToCheckout()"><i class="fa-solid fa-credit-card"></i> Proceed to Checkout</button>
        </div>
    </div>

    <script>
        let catalogData = [];
        let currentCategory = 'All';
        let shoppingCart = JSON.parse(localStorage.getItem('pcProjectCart')) || [];

        document.addEventListener("DOMContentLoaded", () => {
            fetchCatalog();
            updateCartUI();
        });

        // 1. Fetch Data from API
        async function fetchCatalog() {
            try {
                const res = await fetch('../api/catalog_api.php', { credentials: 'include' });
                catalogData = await res.json();
                renderCatalog();
            } catch (err) {
                document.getElementById('catalogGrid').innerHTML = '<div style="color:red; grid-column: 1/-1;">Failed to load catalog.</div>';
            }
        }

// 2. Render Grid
function renderCatalog() {
            const grid = document.getElementById('catalogGrid');
            grid.innerHTML = '';
            
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();

            const filteredData = catalogData.filter(item => {
                const matchSearch = item.name.toLowerCase().includes(searchTerm) || item.specs.toLowerCase().includes(searchTerm);
                const matchCategory = currentCategory === 'All' || item.category === currentCategory;
                
                // FIX: Only check the in_stock flag
                const isStocked = item.in_stock == 1; 
                
                return matchSearch && matchCategory && isStocked;
            });

            if (filteredData.length === 0) {
                grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; color: #a3aed0; padding: 40px;">No products found.</div>';
                return;
            }

            filteredData.forEach(item => {
                const imgUrl = item.image ? `../assets/uploads/${item.image}` : `../assets/img/logopc.png`;
                const isStocked = item.in_stock == 1;
                const badge = isStocked ? `<div class="stock-badge in-stock">In Stock</div>` : `<div class="stock-badge out-stock">Out of Stock</div>`;
                const btnText = isStocked ? `<i class="fa-solid fa-cart-plus"></i> Add to Cart` : `Out of Stock`;
                const btnDisabled = isStocked ? '' : 'disabled';

                grid.innerHTML += `
                    <div class="product-card">
                        ${badge}
                        <div>
                            <img src="${imgUrl}" class="product-image" onerror="this.src='../assets/img/logopc.png'">
                            <div class="product-cat">${item.category}</div>
                            <div class="product-name" title="${item.name}">${item.name}</div>
                        </div>
                        <div>
                            <div class="product-price">₱${Number(item.price).toLocaleString(undefined, {minimumFractionDigits:2})}</div>
                            <button class="btn-add-cart" ${btnDisabled} onclick="addToCart(${item.id}, '${item.name.replace(/'/g, "\\'")}', ${item.price}, '${imgUrl}')">
                                ${btnText}
                            </button>
                        </div>
                    </div>
                `;
            });
        }

        // 3. Filtering
        function setCategory(cat, btnElement) {
            currentCategory = cat;
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btnElement.classList.add('active');
            renderCatalog();
        }
        function filterCatalog() { renderCatalog(); }

        // --- CART LOGIC ---
        function toggleCart() {
            document.getElementById('cartSidebar').classList.toggle('open');
        }

        function addToCart(id, name, price, img) {
            const existing = shoppingCart.find(i => i.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                shoppingCart.push({ id, name, price, img, qty: 1 });
            }
            saveCart();
            
            // Small pop effect on badge
            const badge = document.getElementById('cartCountBadge');
            badge.style.transform = 'scale(1.5)';
            setTimeout(() => badge.style.transform = 'scale(1)', 200);
        }

        function updateQty(id, change) {
            const item = shoppingCart.find(i => i.id === id);
            if(item) {
                item.qty += change;
                if(item.qty <= 0) shoppingCart = shoppingCart.filter(i => i.id !== id);
                saveCart();
            }
        }

        function saveCart() {
            localStorage.setItem('pcProjectCart', JSON.stringify(shoppingCart));
            updateCartUI();
        }

        function updateCartUI() {
            const container = document.getElementById('cartItemsContainer');
            const countBadge = document.getElementById('cartCountBadge');
            const totalEl = document.getElementById('cartGrandTotal');
            
            let totalItems = 0;
            let grandTotal = 0;
            container.innerHTML = '';

            if (shoppingCart.length === 0) {
                container.innerHTML = '<div style="text-align:center; color:#a3aed0; margin-top:50px;">Your cart is empty.</div>';
            } else {
                shoppingCart.forEach(item => {
                    totalItems += item.qty;
                    const lineTotal = item.qty * item.price;
                    grandTotal += lineTotal;

                    container.innerHTML += `
                        <div class="cart-item">
                            <img src="${item.img}" style="width:40px; height:40px; object-fit:contain; border-radius:4px; border:1px solid #eee;">
                            <div class="cart-item-info">
                                <div class="cart-item-title">${item.name}</div>
                                <div class="cart-item-price">₱${Number(item.price).toLocaleString()}</div>
                            </div>
                            <div class="qty-controls">
                                <button class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
                                <span>${item.qty}</span>
                                <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                            </div>
                        </div>
                    `;
                });
            }

            countBadge.innerText = totalItems;
            totalEl.innerText = `₱${grandTotal.toLocaleString(undefined, {minimumFractionDigits:2})}`;
        }

        function proceedToCheckout() {
            if (shoppingCart.length === 0) {
                alert("Your cart is empty!");
                return;
            }
            // Navigate to checkout page
            window.location.href = 'checkout.php';
        }
    </script>
</body>
</html>