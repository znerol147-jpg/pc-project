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
    <title>Build Your PC - PC Project</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script> <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .layout { display: flex; gap: 25px; align-items: flex-start; }
        .catalog-section { flex: 2; }
        
        /* Modern E-Commerce Cart */
        .cart-section { 
            flex: 1; background: white; padding: 25px; border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.04); height: fit-content; 
            position: sticky; top: 20px; border: 1px solid #f4f7fe;
        }
        .cart-section h3 { margin-top: 0; color: #111c44; border-bottom: 2px solid #f4f7fe; padding-bottom: 15px; margin-bottom: 15px; }
        
        /* Premium Product Cards */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .product-card { 
            background: white; border: 1px solid #e0e7ff; border-radius: 16px; 
            padding: 20px; text-align: center; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between;
        }
        .product-card:hover { border-color: #476eef; transform: translateY(-5px); box-shadow: 0 15px 30px rgba(71,110,239,0.1); }
        .product-card img { max-width: 100%; height: 130px; object-fit: contain; margin-bottom: 15px; transition: 0.3s; }
        .product-card:hover img { transform: scale(1.05); }
        /* Hover Specs Overlay */
        .product-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 170px; /* Covers just the image area */
            background: rgba(17, 28, 68, 0.95);
            backdrop-filter: blur(4px);
            color: white;
            padding: 15px;
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none; /* Allows clicking the Add button below */
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-radius: 16px 16px 0 0;
            transform: translateY(-10px);
        }
        .product-card:hover .product-overlay { 
            opacity: 1; 
            transform: translateY(0);
        }
        .overlay-title {
            color: #476eef;
            font-weight: 900;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 8px;
            letter-spacing: 1px;
            text-align: center;
        }
        .overlay-specs {
            font-size: 11px;
            line-height: 1.5;
            color: #e0e7ff;
            text-align: left;
            overflow-y: auto;
            max-height: 120px;
        }
        .btn-add { position: relative; z-index: 10; } /* Keeps button clickable */
        .product-name { font-weight: 700; font-size: 14px; margin-bottom: 8px; color: #2b3674; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-price { color: #476eef; font-weight: 900; font-size: 18px; margin-bottom: 15px; }
        
        /* Buttons */
        .btn-add { background: #f4f7fe; color: #476eef; border: none; padding: 10px 15px; border-radius: 10px; cursor: pointer; font-weight: 800; width: 100%; transition: 0.2s; }
        .btn-add:hover { background: #476eef; color: white; }
        .btn-add.disabled { background: #f5f5f5; color: #a3aed0; cursor: not-allowed; }
        
        .btn-submit { background: #111c44; color: white; width: 100%; padding: 14px; border: none; border-radius: 12px; font-weight: 800; font-size: 15px; margin-top: 15px; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #476eef; box-shadow: 0 5px 15px rgba(71,110,239,0.3); }
        
        /* Cart Items */
        .cart-item { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #e0e7ff; padding: 12px 0; font-size: 14px; }
        .cart-item:last-child { border-bottom: none; }
        .cart-item b { color: #476eef; background: #f4f7fe; padding: 3px 8px; border-radius: 6px; margin-right: 5px; }
        .cart-total { font-size: 22px; font-weight: 900; margin-top: 20px; text-align: right; color: #111c44; background: #f4f7fe; padding: 15px; border-radius: 12px; }
        
        /* AI Elements */
        .btn-ai { background: white; color: #f57f17; width: 100%; padding: 12px; border: 2px solid #ffe082; border-radius: 12px; font-weight: 800; margin-top: 15px; cursor: pointer; transition: 0.3s; }
        .btn-ai:hover { background: #fff8e1; border-color: #fbc02d; }
        .ai-result { margin-top: 10px; font-size: 13px; padding: 12px; border-radius: 10px; display: none; line-height: 1.5; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    /* ADD THIS INSIDE YOUR <style> TAG */
.filter-pill {
    background: #f4f7fe;
    color: #2b3674;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
    border: 1px solid #e0e7ff;
}
.filter-pill:hover {
    background: #e0e7ff;
    color: #476eef;
}
.filter-pill.active {
    background: #476eef;
    color: white;
    border-color: #476eef;
    box-shadow: 0 4px 12px rgba(71, 110, 239, 0.2);
}
    </style>
</head>
<body>
    <?php include '../includes/customer_sidebar.php'; ?>

    <div class="main-content">
    <div class="header">
            <div class="header-title">Request a Custom Build</div>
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

        <div class="layout">
            <div class="catalog-section">

            <div style="background: linear-gradient(135deg, #2b3674 0%, #476eef 100%); padding: 20px; border-radius: 15px; margin-bottom: 20px; color: white; box-shadow: 0 5px 15px rgba(71, 110, 239, 0.2);">
                    <h3 style="margin-top: 0; margin-bottom: 10px; color: white;"><i class="fa-solid fa-wand-magic-sparkles"></i> Let AI Build It For You</h3>
                    <p style="font-size: 14px; opacity: 0.9; margin-bottom: 15px;">Not sure what parts to pick? Tell our AI your budget and what you want to use the PC for!</p>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" id="aiBuildRequest" placeholder="e.g. I have ₱50,000 for a gaming PC to play Valorant..." style="flex: 1; padding: 12px; border: none; border-radius: 8px; outline: none;">
                        <button id="btnAutoBuild" onclick="triggerAutoBuild()" style="background: #ffb547; color: #2b3674; border: none; padding: 0 20px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;">Build It!</button>
                    </div>
                    <div id="categoryContainer" style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 15px; margin-bottom: 15px;"></div>
                </div>
                <input type="text" id="searchBar" placeholder="Search parts..." style="width: 100%; padding: 12px; margin-bottom: 20px; border-radius: 10px; border: 1px solid #ddd;">
                <div class="product-grid" id="catalogGrid">
                    </div>
            </div>

            <div class="cart-section">
                <h3>Your Build List</h3>
                <div id="cartList">
                    <p style="color: #a3aed0; font-size: 14px;">Select parts from the catalog.</p>
                </div>
                <div class="cart-total">Total: ₱<span id="cartTotal">0.00</span></div>
                <textarea id="quoteNotes" placeholder="Any special requests? (e.g. Please build this with RGB sync)" style="width: 100%; padding: 10px; margin-top: 15px; border-radius: 8px; border: 1px solid #ddd;"></textarea>
                
                <button class="btn-ai" id="aiBtn" onclick="checkAI()"><i class="fa-solid fa-robot"></i> AI Compatibility Check</button>
                <div id="aiResult" class="ai-result"></div>

                <button class="btn-submit" onclick="submitQuote()">Submit for Approval</button>
            </div>
        </div>
    </div>

    <script>
        let catalog = [];
        // Load cart from storage, or start empty if there isn't one
        let cart = JSON.parse(localStorage.getItem('pc_builder_cart')) || [];
        let aiWarningIgnored = false;

        // 1. Load Catalog
        async function loadCatalog() {
            const res = await fetch('../api/catalog_api.php');
            catalog = await res.json();
            renderCatalog(catalog);
            generateCategoryFilters();
        }

        function renderCatalog(items) {
            const grid = document.getElementById("catalogGrid");
            grid.innerHTML = "";
            
            // FIX: Only check the in_stock flag, don't check for exact stock quantity
            items.filter(i => i.in_stock == 1).forEach(item => {
                
                // 1. Look for 'description', 'specs', or 'specifications' in your database
                let itemSpecs = item.description || item.specs || item.specifications;
                
                // 2. Format the text (Removed SKU entirely)
                let specsText = itemSpecs 
                    ? `<b>Category:</b> ${item.category}<br><br>${itemSpecs}`
                    : `<b>Category:</b> ${item.category}<br><br><i style="color:#a3aed0;">No detailed specs available.</i>`;

                grid.innerHTML += `
                    <div class="product-card">
                        <img src="../assets/uploads/${item.image}" onerror="this.src='../assets/img/default.png'">
                        
                        <div class="product-overlay">
                            <div class="overlay-title"><i class="fa-solid fa-list-ul"></i> Specifications</div>
                            <div class="overlay-specs">${specsText}</div>
                        </div>

                        <div class="product-name">${item.name}</div>
                        <div class="product-price">₱${parseFloat(item.price).toLocaleString()}</div>
                        <button class="btn-add" onclick="addToCart(${item.id})">
                            ${item.in_stock == 1 ? '<i class="fa-solid fa-plus"></i> Add' : 'Out of Stock'}
                        </button>
                    </div>
                `;
            });
        }

        // 2. Add to Cart Logic
        function addToCart(id) {
            const product = catalog.find(p => p.id == id);
            if(product.in_stock == 0) {
                notifyWarning("This item is currently out of stock.");
                return;
            }
            
            const existing = cart.find(c => c.id == id);
            if (existing) {
                existing.qty++;
            } else {
                cart.push({ id: product.id, name: product.name, category: product.category, price: product.price, qty: 1 });
            }
            updateCartUI();
        }

        function removeFromCart(id) {
            cart = cart.filter(c => c.id != id);
            updateCartUI();
        }

        function updateCartUI() {
            // Save the current cart to the browser's memory
            localStorage.setItem('pc_builder_cart', JSON.stringify(cart));
            
            const list = document.getElementById("cartList");
            let total = 0;
            list.innerHTML = "";
            
            if(cart.length === 0) {
                list.innerHTML = `<p style="color: #a3aed0; font-size: 14px;">Select parts from the catalog.</p>`;
            } else {
                cart.forEach(c => {
                    const itemTotal = c.price * c.qty;
                    total += itemTotal;
                    list.innerHTML += `
                        <div class="cart-item">
                            <div><b>${c.qty}x</b> ${c.name}</div>
                            <div>
                                ₱${itemTotal.toLocaleString()} 
                                <i class="fa-solid fa-times" style="color: red; cursor: pointer; margin-left: 10px;" onclick="removeFromCart(${c.id})"></i>
                            </div>
                        </div>
                    `;
                });
            }
            document.getElementById("cartTotal").innerText = total.toLocaleString(undefined, {minimumFractionDigits: 2});
            generateCategoryFilters();
        }

        // 3. Search Filter
        document.getElementById("searchBar").addEventListener("input", (e) => {
            const term = e.target.value.toLowerCase();
            const filtered = catalog.filter(p => p.name.toLowerCase().includes(term) || p.category.toLowerCase().includes(term));
            renderCatalog(filtered);
        });

        // 4. Submit Quote (IMPROVED ERROR HANDLING)
        async function submitQuote() {
            if (cart.length === 0) {
                notifyWarning("Please add items to your build list first.");
                return;
            }
            
            const btn = document.querySelector(".btn-submit");
            btn.innerText = "Submitting...";
            btn.disabled = true;

            const payload = {
                items: cart,
                notes: document.getElementById("quoteNotes").value,
                ai_warning: aiWarningIgnored
            };

            try {
                const res = await fetch('../api/customer_quote_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                
                // Fetch raw text first to catch PHP errors before JSON parsing
                const rawText = await res.text();
                
                let data;
                try {
                    data = JSON.parse(rawText);
                } catch (jsonErr) {
                    console.error(rawText);
                    notifyError("SERVER CRASHED. Check console (F12) for details.");
                    throw new Error("Invalid Server Response");
                }
                
                if (data.status === 'success') {
                    notifySuccess("Quote Submitted Successfully! Our staff will review it shortly.");
                    // CLEAR THE CART AFTER SUBMISSION
                    cart = [];
                    localStorage.removeItem('pc_builder_cart');
                    
                    // Delay redirect so user can see the Toast notification
                    setTimeout(() => {
                        window.location.href = "my_quotes.php";
                    }, 2000); 
                } else {
                    notifyError(data.error || "Failed to submit quote.");
                }
            } catch (err) {
                console.error(err);
                // Only show this if it's a true network drop
                if (err.message !== "Invalid Server Response") {
                    notifyError("Connection error: " + err.message);
                }
            }
            
            btn.innerText = "Submit for Approval";
            btn.disabled = false;
        }


        // 5. AI Compatibility Check
        async function checkAI() {
            if (cart.length === 0) {
                notifyWarning("Please add items to your build list first.");
                return;
            }
            
            const btn = document.getElementById("aiBtn");
            const resBox = document.getElementById("aiResult");
            
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Asking Gemini...';
            btn.disabled = true;
            resBox.style.display = "none";

            try {
                const res = await fetch('../api/ai_checker_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ items: cart })
                });
                const data = await res.json();
                
                resBox.style.display = "block";
                if (data.status === 'success') {
                    aiWarningIgnored = false; // All good!
                    resBox.style.background = "#e8f5e9";
                    resBox.style.color = "#2e7d32";
                    resBox.innerHTML = "<i class='fa-solid fa-check-circle'></i> <b>Gemini says:</b> All selected parts are completely compatible! Great build.";
                } else if (data.status === 'warning') {
                    aiWarningIgnored = true; // Flag the warning!
                    resBox.style.background = "#fff8e1";
                    resBox.style.color = "#f57f17";
                    resBox.innerHTML = "<i class='fa-solid fa-triangle-exclamation'></i> <b>Gemini Warning:</b> " + data.message;
                } else {
                    aiWarningIgnored = true; // Flag the error!
                    resBox.style.background = "#ffebee";
                    resBox.style.color = "#c62828";
                    resBox.innerHTML = "<i class='fa-solid fa-circle-xmark'></i> " + (data.message || "AI check failed.");
                }
            } catch (err) {
                notifyError("Error connecting to AI service.");
            }
            
            btn.innerHTML = '<i class="fa-solid fa-robot"></i> AI Compatibility Check';
            btn.disabled = false;
        }

        // 6. AI Auto-Builder Request
        async function triggerAutoBuild() {
            const requestText = document.getElementById("aiBuildRequest").value;
            if (!requestText) {
                notifyWarning("Please type your budget and what you want the PC for!");
                return;
            }
            
            const btn = document.getElementById("btnAutoBuild");
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Building...';
            btn.disabled = true;

            try {
                const res = await fetch('../api/ai_recommend_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ request: requestText })
                });
                
                // Read as text first to prevent crash if PHP sends a Syntax Error
                const rawText = await res.text();
                let data;
                
                try {
                    data = JSON.parse(rawText);
                } catch (jsonErr) {
                    console.error("Server Sent Invalid JSON:", rawText);
                    notifyError("SERVER ERROR: The system encountered a PHP crash. Check console.");
                    btn.innerHTML = 'Build It!';
                    btn.disabled = false;
                    return;
                }
                
                if (data.status === 'success') {
                    // Replace the customer's cart with the AI's perfect cart
                    cart = data.items;
                    updateCartUI();
                    notifySuccess("AI generated a perfect build! Please double check parts.");
                } else {
                    notifyError("AI Error: " + data.message);
                }
            } catch (err) {
                notifyError("Connection error: Could not reach the AI server.");
                console.error(err);
            }
            
            btn.innerHTML = 'Build It!';
            btn.disabled = false;
        }

        // ADD THESE NEW FUNCTIONS AT THE BOTTOM OF YOUR SCRIPT
        let currentCategory = "All";

        function generateCategoryFilters() {
            const container = document.getElementById("categoryContainer");
            // Extract unique categories from your catalog data
            const categories = ["All", ...new Set(catalog.map(item => item.category))];

            container.innerHTML = categories.map(cat => `
                <div class="filter-pill ${cat === currentCategory ? 'active' : ''}" 
                     onclick="filterByCategory('${cat}', this)">
                    ${cat}${cat !== 'All' && getSelectedCategoryCount(cat) > 0 ? ` <span style="background:#05cd99; color:white; padding:2px 7px; border-radius:10px; font-size:10px; margin-left:4px;">${getSelectedCategoryCount(cat)}</span>` : ''}
                </div>
            `).join('');
        }

        function getSelectedCategoryCount(category) {
            return cart.reduce((count, item) => {
                const catalogItem = catalog.find(product => product.id == item.id);
                return count + ((item.category || catalogItem?.category) === category ? 1 : 0);
            }, 0);
        }

        function filterByCategory(category, element) {
            currentCategory = category;
            
            // Update active UI state
            document.querySelectorAll('.filter-pill').forEach(el => el.classList.remove('active'));
            element.classList.add('active');

            // Filter the catalog
            const filtered = (category === "All") 
                ? catalog 
                : catalog.filter(p => p.category === category);
            
            renderCatalog(filtered);
            
            // Reset search bar when switching categories
            document.getElementById("searchBar").value = "";
        }

        // Init
        loadCatalog();
        updateCartUI();
    </script>
</body>
</html>