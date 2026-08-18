<?php
define('ACCESS_ALLOWED', true);
session_start();

// Ensure only customers can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../index.php");
    exit;
}

$userName = isset($_SESSION['name']) ? $_SESSION['name'] : (isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Customer');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PC Project</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <script src="../assets/js/main.js?v=3"></script>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .checkout-container { display: flex; gap: 25px; align-items: flex-start; }
        .checkout-left { flex: 2; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f4f7fe; }
        .checkout-right { flex: 1; background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f4f7fe; position: sticky; top: 20px; }
        
        .item-row { display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px dashed #e0e7ff; }
        .item-row:last-child { border-bottom: none; }
        .item-img { width: 70px; height: 70px; object-fit: contain; border-radius: 12px; border: 1px solid #f4f7fe; padding: 5px; background: #fff; }
        .item-details { flex: 1; margin-left: 20px; }
        .item-name { font-weight: 800; color: #2b3674; font-size: 16px; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .item-price { color: #a3aed0; font-size: 14px; font-weight: 600; }
        .item-total { font-weight: 900; color: #476eef; font-size: 18px; }
        
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 15px; color: #a3aed0; font-weight: 600; }
        .summary-total { font-size: 24px; font-weight: 900; color: #111c44; border-top: 2px solid #f4f7fe; padding-top: 20px; margin-top: 15px; }
        
        .btn-checkout { background: #05cd99; color: white; width: 100%; padding: 16px; border: none; border-radius: 12px; font-weight: 900; font-size: 16px; margin-top: 25px; cursor: pointer; transition: 0.3s; letter-spacing: 0.5px; }
        .btn-checkout:hover { background: #04b082; box-shadow: 0 8px 25px rgba(5,205,153,0.3); transform: translateY(-2px); }
        .btn-checkout:disabled { background: #e0e0e0; cursor: not-allowed; box-shadow: none; transform: none; }
        
        .empty-cart-msg { text-align: center; padding: 60px 20px; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f4f7fe; }
        .btn-back-catalog { display: inline-block; background: #476eef; color: white; padding: 14px 28px; border-radius: 12px; text-decoration: none; font-weight: 800; margin-top: 20px; transition: 0.3s; }
        .btn-back-catalog:hover { background: #3b5bdb; box-shadow: 0 5px 15px rgba(71, 110, 239, 0.3); }
    </style>
</head>
<body>
    <?php include '../includes/customer_sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <div class="header-title">Secure Checkout</div>
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
                    <div class="user-role">Customer Account</div>
                </div>
                <?php $avatarPath = !empty($_SESSION['avatar']) ? "../assets/uploads/" . $_SESSION['avatar'] : "../assets/img/logopc.png"; ?>
                <img src="<?php echo $avatarPath; ?>" alt="Profile" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e7ff;">
            </div>
        </div>

        <div id="checkoutContent" class="checkout-container" style="display: none;">
            <div class="checkout-left">
                <h3 style="margin-top:0; color:#111c44; border-bottom:2px solid #f4f7fe; padding-bottom:15px; font-size: 20px;"><i class="fa-solid fa-box-open" style="color:#476eef;"></i> Order Items</h3>
                <div id="checkoutItemsList">
                    <!-- Items inject here -->
                </div>
            </div>

            <div class="checkout-right">
                <h3 style="margin-top:0; color:#111c44; border-bottom:2px solid #f4f7fe; padding-bottom:15px; font-size: 20px;"><i class="fa-solid fa-receipt" style="color:#476eef;"></i> Order Summary</h3>
                
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotalDisplay" style="color:#2b3674; font-weight:800;">₱0.00</span>
                </div>
                
                <div class="summary-row summary-total">
                    <span>Grand Total</span>
                    <span id="grandTotalDisplay" style="color:#476eef;">₱0.00</span>
                </div>
                
                <div style="margin-top: 25px; background: #f8f9fc; padding: 15px; border-radius: 12px; border: 1px dashed #c7d2fe;">
                    <label style="font-size: 13px; font-weight: 800; color: #2b3674; margin-bottom: 8px; display: block;"><i class="fa-solid fa-clipboard"></i> Special Instructions / Notes</label>
                    <textarea id="orderNotes" rows="3" style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #e0e7ff; outline: none; font-family: inherit; font-size: 14px;" placeholder="Any specific instructions for pickup or building?"></textarea>
                </div>

                <button class="btn-checkout" id="btnSubmitOrder" onclick="submitOrder()"><i class="fa-solid fa-paper-plane"></i> Place Order</button>
            </div>
        </div>

        <div id="emptyCartMessage" class="empty-cart-msg">
            <i class="fa-solid fa-cart-arrow-down" style="font-size: 60px; color: #e0e7ff; margin-bottom: 20px;"></i>
            <h2 style="color: #2b3674; margin-bottom: 10px;">Your cart is empty</h2>
            <p style="color: #a3aed0; margin-bottom: 20px;">Looks like you haven't added any items to your cart yet.</p>
            <a href="catalog.php" class="btn-back-catalog">Browse Catalog</a>
        </div>
    </div>
    
    <script>
        // Load cart data specifically saved by catalog.php
        let cart = JSON.parse(localStorage.getItem('pcProjectCart')) || [];

        function renderCheckout() {
            const itemsContainer = document.getElementById('checkoutItemsList');
            let grandTotal = 0;
            
            if (cart.length === 0) {
                document.getElementById('checkoutContent').style.display = 'none';
                document.getElementById('emptyCartMessage').style.display = 'block';
                return;
            }

            document.getElementById('checkoutContent').style.display = 'flex';
            document.getElementById('emptyCartMessage').style.display = 'none';
            itemsContainer.innerHTML = '';

            cart.forEach(item => {
                const lineTotal = item.price * item.qty;
                grandTotal += lineTotal;
                
                itemsContainer.innerHTML += `
                    <div class="item-row">
                        <img src="${item.img}" class="item-img" onerror="this.src='../assets/img/logopc.png'">
                        <div class="item-details">
                            <div class="item-name">${item.name}</div>
                            <div class="item-price">₱${Number(item.price).toLocaleString(undefined, {minimumFractionDigits: 2})} &times; ${item.qty}</div>
                        </div>
                        <div class="item-total">₱${lineTotal.toLocaleString(undefined, {minimumFractionDigits: 2})}</div>
                    </div>
                `;
            });

            document.getElementById('subtotalDisplay').innerText = '₱' + grandTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
            document.getElementById('grandTotalDisplay').innerText = '₱' + grandTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
        }

        async function submitOrder() {
            if (cart.length === 0) return;
            
            const btn = document.getElementById('btnSubmitOrder');
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';
            btn.disabled = true;

            const payload = {
                items: cart,
                notes: document.getElementById('orderNotes').value,
                ai_warning: false 
            };

            try {
                // Submit the order using the same API used for custom builds
                const res = await fetch('../api/customer_quote_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                
                const rawText = await res.text();
                let data;
                
                try {
                    data = JSON.parse(rawText);
                } catch (jsonErr) {
                    console.error("Raw response:", rawText);
                    throw new Error("Server crashed or returned invalid response.");
                }
                
                if (data.status === 'success') {
                    notifySuccess("Order Placed Successfully!");
                    localStorage.removeItem('pcProjectCart'); // Clear the cart
                    
                    setTimeout(() => {
                        window.location.href = 'my_quotes.php'; // Redirect to tracking page
                    }, 1500);
                } else {
                    notifyError(data.error || "Failed to place order.");
                    btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Place Order';
                    btn.disabled = false;
                }
            } catch (err) {
                console.error(err);
                notifyError("Network Error. Please try again.");
                btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Place Order';
                btn.disabled = false;
            }
        }

        // Initialize checkout page
        document.addEventListener("DOMContentLoaded", renderCheckout);
    </script>
</body>
</html>