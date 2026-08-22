<?php  
session_start(); 
define('ACCESS_ALLOWED', true);  

if (!isset($_SESSION['role'])) { header("Location: ../index.php"); exit; }

$allowed_roles = ['admin', 'sales_associate', 'sales_manager', 'operation_manager', 'branch_manager'];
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
    <title>PC Project - Inventory</title> 
    <link rel="icon" type="image/png" href="../assets/img/logopc.png"> 
    <link href="../fontawesome/css/all.min.css" rel="stylesheet"> 
    <script src="../assets/js/JsBarcode.all.min.js"></script> 
    <script src="../assets/js/main.js?v=3"></script> 
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>"> 
    <script> 
        const CSRF_TOKEN = "<?php echo $csrf_token; ?>"; 
        const USER_ROLE = "<?php echo $_SESSION['role']; ?>";
    </script> 
    <style> 
        .details-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 25px; } 
        .details-img-box { background: #f4f7fe; border-radius: 12px; display: flex; align-items: center; justify-content: center; height: 100%; min-height: 250px; border: 1px solid #e0e0e0; overflow: hidden; } 
        .details-img-box img { width: 100%; height: 100%; object-fit: contain; } 
        .info-group { margin-bottom: 15px; } 
        .info-label { font-size: 12px; color: #a3aed0; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; } 
        .info-value { font-size: 15px; color: #2b3674; font-weight: 700; margin-top: 4px; } 
        .info-value.price { color: #476eef; font-size: 20px; } 
        
        .supplier-box { background: #f8f9fc; border: 1px dashed #476eef; border-radius: 10px; padding: 15px; margin-top: 20px; } 
        .supplier-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; } 
        .supplier-actions { display: flex; gap: 8px; } 
        .btn-contact { background: #476eef; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; } 
        .btn-contact:hover { background: #3b5bdb; } 
        .btn-copy-email { background: #e0e7ff; color: #476eef; border: none; padding: 8px 12px; border-radius: 6px; font-size: 12px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; } 
        .btn-copy-email:hover { background: #d0d7f7; } 
        .clickable-name { color: #2b3674; cursor: pointer; text-decoration: underline; text-decoration-color: transparent; transition: 0.2s; } 
        .clickable-name:hover { color: #476eef; text-decoration-color: #476eef; } 
    </style> 
</head> 
<body> 
    <?php include '../includes/sidebar.php'; ?> 
    <main class="main-content"> 
        <header> 
            <div><h2>Inventory Management</h2></div> 
            <div class="user-badge"> 
                <?php  
                    $hasAvatar = isset($_SESSION['avatar']) && !empty($_SESSION['avatar']); 
                    $avatarPath = $hasAvatar ? "../assets/uploads/" . $_SESSION['avatar'] : "../assets/img/logopc.png"; 
                    $displayImg = $hasAvatar ? "block" : "none"; 
                    $displayIcon = $hasAvatar ? "none" : "inline-block"; 
                ?> 
                <img id="headerAvatar" src="<?php echo $avatarPath; ?>" style="width:32px; height:32px; border-radius:50%; object-fit:cover; margin-right:8px; display:<?php echo $displayImg; ?>;">    
                <i id="headerIcon" class="fa-solid fa-user-circle fa-lg" style="display:<?php echo $displayIcon; ?>;"></i> 
                <span id="headerUserName"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Admin'; ?></span> 
            </div> 
        </header> 

        <div class="controls-container"> 
            <div class="search-wrapper"><i class="fa-solid fa-magnifying-glass"></i><input type="text" id="searchInput" placeholder="Search products..." onkeyup="resetAndFetch()"></div> 
            <div class="action-buttons"> 
                <select class="btn-filter" id="categoryFilter" onchange="resetAndFetch()"> 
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
                <button class="btn-filter" id="archiveToggleBtn" onclick="toggleArchives()" style="margin-right: 10px;"><i class="fa-solid fa-box-archive"></i> Archives</button> 
                <button class="btn-add" style="background:#476eef; margin-right: 10px;" onclick="openPRModal()"><i class="fa-solid fa-cart-plus"></i> Create Purchase Request</button>  
                <?php if ($_SESSION['role'] !== 'sales_associate'): ?>
                    <button class="btn-add" style="background:#05cd99; margin-right: 10px;" onclick="openShipmentsModal()"><i class="fa-solid fa-truck-ramp-box"></i> Receive Shipments</button>
                <?php endif; ?>
                <button class="btn-add" onclick="openModal()"><i class="fa-solid fa-plus"></i> Add Item</button> 
            </div> 
        </div> 

        <div id="paginationInfo" style="padding: 10px 0; font-size: 14px; color: #707eae;"></div> 

        <div class="table-container"> 
            <table> 
                <thead> 
                    <tr> 
                        <th>Image</th> 
                        <th>Product Name</th> 
                        <th>Category</th> 
                        <th>Supplier</th>  
                        <th>Cost</th>   <th>Price</th> 
                        <th>Profit</th> <th>Stock</th> 
                        <th>Status</th> 
                        <th>Actions</th> 
                    </tr> 
                </thead> 
                <tbody id="inventoryTableBody"></tbody> 
            </table> 
        </div> 

        <div id="paginationControls" style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;"> 
            <button class="btn-filter" id="prevBtn" onclick="changePage(-1)" disabled><i class="fa-solid fa-arrow-left"></i> Previous</button> 
            <span id="pageNumbers" style="font-weight: 600;">Page 1 of 1</span> 
            <button class="btn-filter" id="nextBtn" onclick="changePage(1)" disabled>Next <i class="fa-solid fa-arrow-right"></i></button> 
        </div> 
    </main> 

    <!-- PRODUCT DETAILS MODAL -->
    <div id="detailsModal" class="modal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h2 id="detailTitle">Product Details</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="closeDetailsModal()"></i>
            </div>
            
            <div class="details-grid">
                <div class="details-img-box">
                    <img id="detailImg" src="" onerror="this.src='../assets/img/logopc.png'">
                </div>

                <div class="details-info">
                    <div class="info-group">
                        <div class="info-label">Product Name</div>
                        <div class="info-value" id="detailName" style="font-size:18px;">-</div>
                    </div>
                    
                    <div style="display:flex; gap:20px;">
                        <div class="info-group">
                            <div class="info-label">Category</div>
                            <div class="info-value" id="detailCat">-</div>
                        </div>
                    </div>

                    <div style="display:flex; gap:20px;">
                        <div class="info-group">
                            <div class="info-label">Selling Price</div>
                            <div class="info-value price" id="detailPrice">-</div>
                        </div>
                        <div class="info-group">
                            <div class="info-label">Current Stock</div>
                            <div class="info-value" id="detailStock">-</div>
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="info-label">Specifications</div>
                        <div class="info-value" id="detailSpecs" style="font-weight:400; font-size:13px; line-height:1.4;">-</div>
                    </div>

                    <div class="supplier-box">
                        <div class="supplier-header">
                            <div class="info-label" style="color:#476eef;">Supplier Information</div>
                            
                            <div class="supplier-actions">
                                <button id="btnCopyEmail" class="btn-copy-email" title="Copy Email Address"><i class="fa-regular fa-copy"></i></button>
                                <a href="#" id="btnEmailSupplier" class="btn-contact"><i class="fa-solid fa-envelope"></i> Email Order</a>
                            </div>
                        </div>
                        
                        <div class="info-value" id="detailSupplierName">No Supplier Linked</div>
                        <div style="font-size:12px; color:#707eae; margin-top:5px;">
                            <span id="detailSupplierContact"></span> <br>
                            <span id="detailSupplierPhone"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ITEM CREATE / EDIT MODAL -->
    <div id="itemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="modalTitle">Add New Product</h2><i class="fa-solid fa-xmark close-btn" onclick="closeModal()"></i></div>
            <form id="inventoryForm">
                <input type="hidden" id="itemId"> 
                <div class="form-group full-width" style="text-align:center; margin-bottom:20px;">
                    <label for="itemImage" style="cursor:pointer; display:block;">
                        <div style="width:120px; height:120px; background:#f4f7fe; border-radius:16px; border:2px dashed #a3aed0; display:flex; align-items:center; justify-content:center; margin:0 auto; overflow:hidden; position:relative;">
                            <img id="previewImage" src="" style="width:100%; height:100%; object-fit:cover; display:none;">
                            <div id="uploadText" style="text-align:center;"><i class="fa-solid fa-cloud-arrow-up" style="font-size:24px; color:#a3aed0; margin-bottom:5px;"></i><br><span style="color:#a3aed0; font-size:12px; font-weight:600;">Upload Image</span></div>
                        </div>
                    </label>
                    <input type="file" id="itemImage" accept="image/*" style="display:none;" onchange="previewFile()">
                </div>
            
                <div class="form-group full-width">
                    <label>Supplier <span style="color:red">*</span></label>
                    <select id="itemSupplier" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:8px;">
                        <option value="">Loading Suppliers...</option>
                    </select>
                </div>
                <div class="form-group full-width"><label>Product Name <span style="color:red">*</span></label><input type="text" id="itemName" required></div>
                <div class="form-group"><label>Category <span style="color:red">*</span></label>
                    <select id="itemCategory">
                        <option value="">-- Select --</option>
                        <option value="Processor">Processor</option><option value="Motherboard">Motherboard</option><option value="Graphics Card">Graphics Card</option><option value="Memory">Memory</option><option value="Storage">Storage</option><option value="Power Supply">Power Supply</option><option value="Case">Case</option><option value="Cooling System">Cooling System</option><option value="Peripherals">Peripherals</option> 
                    </select>
                </div>
                <div class="form-group full-width"><label>Specs</label><textarea id="itemSpecs" rows="2" placeholder="e.g. 3.5GHz, 8GB RAM..."></textarea></div>
                <div class="form-grid">
                    <div class="form-group"><label>Cost (₱) <span style="color:red">*</span></label><input type="number" id="itemCost" step="0.01" min="0" required></div>
                    <div class="form-group"><label>Price (₱) <span style="color:red">*</span></label><input type="number" id="itemPrice" step="0.01" required></div>
                </div>
                <div class="form-group full-width" id="stockGroup">
                    <label>Stock Quantity <span style="color:red">*</span></label>
                    <input type="number" id="itemStock" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="button" class="btn-save" onclick="preSubmitCheck()">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- RECEIVING SHIPMENTS MODALS -->
    <div id="shipmentsModal" class="modal" style="z-index: 2000;"> 
        <div class="modal-content" style="max-width: 800px;"> 
            <div class="modal-header"><h2><i class="fa-solid fa-truck-fast"></i> Incoming Shipments</h2><i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('shipmentsModal').style.display='none'"></i></div> 
            <p style="font-size:13px; color:#a3aed0; margin-bottom:15px;">Select an approved order to receive into inventory.</p>  
            <table style="width:100%; border-collapse:collapse; font-size:13px;"> 
                <thead><th style="text-align:left; border-bottom:2px solid #eee; padding:10px;">Ref #</th><th style="text-align:left; border-bottom:2px solid #eee;">Supplier</th><th style="text-align:left; border-bottom:2px solid #eee;">Status</th><th style="text-align:right; border-bottom:2px solid #eee;">Action</th></thead> 
                <tbody id="shipmentsBody"></tbody> 
            </table> 
        </div> 
    </div> 

    <div id="deliveryDetailsModal" class="modal" style="z-index: 2050;"> 
        <div class="modal-content" style="max-width: 400px;"> 
            <div class="modal-header"><h2><i class="fa-solid fa-receipt"></i> Delivery Info</h2><i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('deliveryDetailsModal').style.display='none'"></i></div>  
            <div style="margin-bottom:15px;"> 
                <label style="font-size:11px; font-weight:bold; color:#a3aed0;">Delivery Receipt (DR) #</label> 
                <input type="text" id="recvDrNumber" placeholder="Scan or type DR #" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px;"> 
            </div> 
            <div style="margin-bottom:15px;"> 
                <label style="font-size:11px; font-weight:bold; color:#a3aed0;">Delivery Date</label> 
                <input type="date" id="recvDelDate" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px;"> 
            </div> 
            <div style="margin-bottom:20px;"> 
                <label style="font-size:11px; font-weight:bold; color:#a3aed0;">Courier / Delivery Personnel</label> 
                <input type="text" id="recvDelMan" placeholder="Name of courier" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px;"> 
            </div>  
            <div class="modal-footer"><button class="btn-save" style="background:#476eef; width:100%;" onclick="proceedToProcessDelivery()">Next Step <i class="fa-solid fa-arrow-right"></i></button></div> 
        </div> 
    </div> 

    <div id="processRecvModal" class="modal" style="z-index: 2100;"> 
        <div class="modal-content" style="max-width: 750px;"> 
            <div class="modal-header"><h2><i class="fa-solid fa-box-open"></i> Log Received Items</h2><i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('processRecvModal').style.display='none'"></i></div> 
            <p style="font-size:12px; color:#a3aed0;">Scan product serials to automatically log received quantity. Specify defectives side-by-side.</p>  
            <input type="hidden" id="recvReqId"> 
            <div id="recvItemsContainer" style="max-height: 50vh; overflow-y: auto; padding-right: 10px;"></div> 
            <div class="modal-footer"> 
                <button class="btn-cancel" onclick="document.getElementById('processRecvModal').style.display='none'">Cancel</button> 
                <button class="btn-save" style="background:#05cd99;" onclick="submitReceiving()">Confirm & Restock</button> 
            </div> 
        </div> 
    </div> 

    <!-- RECEIVING PAYMENT SUMMARY / RECEIPT MODAL -->
    <div id="recvReceiptModal" class="modal" style="z-index: 2300;">
        <div class="modal-content" style="max-width: 550px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-receipt"></i> Receiving Payable Receipt</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('recvReceiptModal').style.display='none'"></i>
            </div>
            
            <div style="background:#f8f9fc; border:1px dashed #476eef; padding:15px; border-radius:10px; margin-bottom:15px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="font-size:12px; color:#a3aed0; font-weight:bold;">PO REFERENCE</span>
                    <span style="font-size:14px; font-weight:900; color:#476eef;" id="rcptPoRef">-</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="font-size:12px; color:#a3aed0; font-weight:bold;">SUPPLIER</span>
                    <span style="font-size:14px; font-weight:700; color:#2b3674;" id="rcptSupplier">-</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="font-size:12px; color:#a3aed0; font-weight:bold;">PAYMENT MODE</span>
                    <span style="font-size:12px; background:#e0e7ff; color:#476eef; padding:2px 8px; border-radius:6px; font-weight:bold;" id="rcptPayMode">-</span>
                </div>
            </div>

            <table style="width:100%; border-collapse:collapse; font-size:13px; margin-bottom:15px;">
                <thead>
                    <tr style="border-bottom:2px solid #eee;">
                        <th style="text-align:left; padding:8px;">Item Delivered</th>
                        <th style="text-align:center; padding:8px;">Qty Received</th>
                        <th style="text-align:right; padding:8px;">Unit Cost</th>
                        <th style="text-align:right; padding:8px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody id="rcptTableBody"></tbody>
            </table>

            <div style="display:flex; justify-content:space-between; align-items:center; background:#e8f5e9; padding:15px; border-radius:8px; border:1px solid #05cd99; margin-bottom:20px;">
                <span style="font-weight:bold; color:#2e7d32;">TOTAL AMOUNT PAYABLE:</span>
                <span style="font-size:20px; font-weight:900; color:#2e7d32;" id="rcptGrandTotal">₱0.00</span>
            </div>

            <div class="modal-footer" style="display:flex; justify-content:space-between;">
                <button class="btn-save" style="background:#476eef;" onclick="printReceivingReceipt()"><i class="fa-solid fa-print"></i> Print Voucher</button>
                <button class="btn-cancel" onclick="document.getElementById('recvReceiptModal').style.display='none'">Close</button>
            </div>
        </div>
    </div>

    <div id="scannerModal" class="modal" style="z-index: 2200;"> 
        <div class="modal-content" style="max-width: 400px;"> 
            <div class="modal-header"><h2 id="scannerTitle">Scan Serials</h2><i class="fa-solid fa-xmark close-btn" onclick="closeScanner()"></i></div>  
            <div style="background:#f4f7fe; padding:20px; border-radius:12px; margin-bottom:15px; text-align:center;"> 
                <input type="text" id="singleScannerInput" placeholder="Scan Barcode & Press Enter" style="width:100%; padding:15px; font-size:16px; border:2px solid #476eef; border-radius:8px; text-align:center; font-family:monospace;" onkeydown="handleScan(event)"> 
                <div style="margin-top:10px; font-size:14px; font-weight:bold; color:#111c44;" id="scannerCounter">Scanned: 0 / X</div> 
            </div>  
            <ul id="scannedList" style="list-style:none; padding:0; max-height:200px; overflow-y:auto; margin-bottom:15px; font-family:monospace; font-size:13px; color:#2b3674;"></ul>  
            <div class="modal-footer"><button class="btn-save" style="background:#111c44; width:100%;" onclick="closeScanner()">Done Scanning</button></div> 
        </div> 
    </div> 

    <div id="serialModal" class="modal" style="z-index: 2000;">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header"><h2>Scan Serial Numbers</h2><i class="fa-solid fa-xmark close-btn" onclick="closeSerialModal()"></i></div>
            <p style="font-size:13px; color:#a3aed0; margin-bottom:15px;">Scan unique S/N for each unit.</p>
            <form id="serialForm">
                <div id="serialInputsContainer" style="display: grid; gap: 10px; max-height: 300px; overflow-y: auto;"></div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeSerialModal()">Back</button>
                    <button type="submit" class="btn-save">Save All</button>
                </div>
            </form>
        </div>
    </div>

    <div id="viewSerialsModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header"><h2 id="viewSerialTitle">Serial Numbers</h2><i class="fa-solid fa-xmark close-btn" onclick="closeViewSerials()"></i></div>
            <div id="serialListContainer" style="max-height: 300px; overflow-y: auto; border: 1px solid #eee; border-radius: 8px;"></div>
            <div class="modal-footer"><button class="btn-cancel" onclick="closeViewSerials()">Close</button></div>
        </div>
    </div>

    <!-- ACTION CONFIRMATION MODALS -->
    <div id="archiveModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-orange"><i class="fa-solid fa-box-archive"></i></div><div class="delete-title">Archive Item?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('archive')">Cancel</button><button class="btn-archive-confirm" onclick="executeArchive()">Yes, Archive</button></div></div></div>
    <div id="restoreModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-green"><i class="fa-solid fa-rotate-left"></i></div><div class="delete-title">Restore Item?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('restore')">Cancel</button><button class="btn-restore-confirm" onclick="executeRestore()">Yes, Restore</button></div></div></div>
    <div id="deleteModal" class="modal"><div class="modal-content delete-content"><div class="icon-box icon-red"><i class="fa-solid fa-trash-can"></i></div><div class="delete-title">Permanent Delete?</div><div class="modal-footer" style="justify-content:center;"><button class="btn-cancel" onclick="closeActionModal('delete')">Cancel</button><button class="btn-danger" onclick="executeDelete()">Yes, Delete</button></div></div></div>

    <!-- PURCHASE REQUEST MODAL -->
    <div id="prModal" class="modal" style="z-index: 2000;">
        <div class="modal-content" style="max-width: 750px;">
            <div class="modal-header">
                <h2><i class="fa-solid fa-file-invoice"></i> Create Purchase Request (Low Stock Items)</h2>
                <i class="fa-solid fa-xmark close-btn" onclick="document.getElementById('prModal').style.display='none'"></i>
            </div>
            <p style="font-size:13px; color:#a3aed0; margin-bottom:15px;">The following items are running low on stock. Select the items you want to request from their respective suppliers.</p>
            
            <div style="max-height: 45vh; overflow-y: auto; margin-bottom: 20px; border: 1px solid #e0e7ff; border-radius: 8px;">
                <table style="width:100%; border-collapse:collapse; font-size:13px; text-align: left;">
                    <thead style="background: #f8f9fc; position: sticky; top: 0;">
                        <th style="padding:10px;"><input type="checkbox" id="selectAllPR" onclick="toggleSelectAllPR(this)"></th>
                        <th>Product Name</th>
                        <th>Supplier</th>
                        <th>Current Stock</th>
                    </thead>
                    <tbody id="prItemsBody"></tbody>
                </table>
            </div>
            
            <div class="modal-footer">
                <button class="btn-cancel" onclick="document.getElementById('prModal').style.display='none'">Cancel</button>
                <button class="btn-save" style="background:#476eef;" onclick="submitBulkPR()">Submit Request</button>
            </div>
        </div>
    </div>

    <script> 
        const API_URL = "../api/api.php"; 
        const SUPPLIER_API = "../api/suppliers_api.php"; 
        const IMG_PATH = "../assets/uploads/"; 

        let inventory = []; 
        let isViewingArchived = false; 
        let targetId = null;
        let lowStockLimit = 5;
        let currentPage = 1; 
        let totalItemsCount = 0; 
        let itemsPerPage = 15; 
        let originalStock = 0;
        let submittedPRItems = []; // Tracks which items have already been requested

        let incomingShipments = []; 
        let deliveryInfo = {}; 
        let scannedSerials = {};  
        let currentScanItemId = null; 
        let currentScanMax = 0; 
        let lastReceivingReceipt = null;

        // DOM Elements
        const tableBody = document.getElementById("inventoryTableBody");
        const modal = document.getElementById("itemModal");
        const serialModal = document.getElementById("serialModal");
        const viewSerialsModal = document.getElementById("viewSerialsModal");
        const detailsModal = document.getElementById("detailsModal");
        
        const archiveModal = document.getElementById("archiveModal");
        const restoreModal = document.getElementById("restoreModal");
        const deleteModal = document.getElementById("deleteModal");

        // --- 1. DATA FETCHING ---
        async function fetchSettings() {
            try {
                const res = await fetch('../api/settings_api.php?action=get_settings', { credentials: 'include' });
                const data = await res.json();
                if(data.low_stock_threshold) lowStockLimit = parseInt(data.low_stock_threshold, 10);
            } catch(e) {}
        }

        async function fetchSuppliers() {
            try {
                const res = await fetch(SUPPLIER_API + "?limit=-1", { credentials: 'include' });
                const data = await res.json();
                const suppliers = Array.isArray(data) ? data : (data.suppliers || []);
                const select = document.getElementById("itemSupplier");
                select.innerHTML = '<option value="">-- Select Supplier --</option>';
                suppliers.forEach(s => { if(s.status === 'Active') select.innerHTML += `<option value="${s.id}">${s.company_name}</option>`; });
            } catch(e) {}
        }

        async function fetchInventory() {
            const search = document.getElementById("searchInput").value;
            const cat = document.getElementById("categoryFilter").value;
            const archived = isViewingArchived ? 1 : 0;
            const url = `${API_URL}?archived=${archived}&page=${currentPage}&search=${encodeURIComponent(search)}&category=${encodeURIComponent(cat)}`;

            try {
                const response = await fetch(url, { credentials: 'include' });
                const data = await response.json();
                inventory = data.inventory || [];
                totalItemsCount = data.total_items || 0;
                itemsPerPage = data.limit || 15;
                renderTable();
                renderPaginationControls();
            } catch (e) { console.error(e); }
        }
        function resetAndFetch() { currentPage = 1; fetchInventory(); }

        // --- 2. RENDER TABLE ---
        function renderTable() {
            tableBody.innerHTML = "";
            if (inventory.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="10" style="text-align:center; padding:20px; color:#a3aed0;">No items found.</td></tr>'; 
                return;
            }

            inventory.forEach(item => {
                const cost = Number(item.cost_price || 0);
                const profit = Number(item.price) - cost;
                const profitColor = profit >= 0 ? '#05cd99' : '#ee5d50';
                
                let statusBadge = '';
                if (item.stock == 0) statusBadge = '<span class="stock-badge out-stock">Out</span>';
                else if (item.stock <= lowStockLimit) statusBadge = '<span class="stock-badge low-stock">Low</span>';
                else statusBadge = '<span class="stock-badge in-stock">Good</span>';

                const imgUrl = item.image ? IMG_PATH + item.image : IMG_PATH + 'default.png';
                
                let btns = ''; // Draft Request Button Removed
                
                if (USER_ROLE === 'admin' || USER_ROLE === 'operation_manager') { 
                    if (!isViewingArchived) {
                        if (USER_ROLE === 'admin') {
                            btns += `<div class="action-btn edit-btn" onclick="editItem(${item.id})" title="Edit"><i class="fa-solid fa-pen"></i></div>`;
                        }
                        btns += `<div class="action-btn archive-btn" onclick="openActionModal('archive', ${item.id})" title="Archive"><i class="fa-solid fa-box-archive"></i></div>`;
                    } else {
                        btns += `<div class="action-btn restore-btn" onclick="openActionModal('restore', ${item.id})" title="Restore"><i class="fa-solid fa-rotate-left"></i></div>`;
                    }
                }
                
                if (USER_ROLE === 'admin') {
                    btns += `<div class="action-btn delete-btn" onclick="openActionModal('delete', ${item.id})" title="Delete"><i class="fa-solid fa-trash"></i></div>`;
                }

                const suppName = item.supplier_name || '-';
                let stockVal = USER_ROLE === 'operation_manager' ? '***' : item.stock;

                let serialBtn = '';
                if (USER_ROLE !== 'operation_manager') {
                    serialBtn = `<span class="badge-serial" style="background:#e0e7ff; color:#476eef; padding:2px 6px; border-radius:4px; font-size:10px; cursor:pointer;" onclick="viewSerials(${item.id}, '${escapeHtml(item.name)}')" title="View Serials"><i class="fa-solid fa-barcode"></i></span>`;
                }

                const stockDisplay = `
                    <div style="display:flex; align-items:center; gap:5px;">
                        <span style="font-family:monospace; font-weight:700;">${stockVal}</span>
                        ${serialBtn}
                    </div>`;

                const row = `
                    <tr class="data-row">
                        <td><div style="width:40px; height:40px; border-radius:8px; overflow:hidden; border:1px solid #eee;"><img src="${imgUrl}" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='../assets/img/logopc.png'"></div></td>
                        <td class="clickable-name" style="font-weight:700;" onclick="viewDetails(${item.id})">${escapeHtml(item.name)}</td>
                        <td>${escapeHtml(item.category)}</td>
                        <td style="font-size:13px; color:#476eef;">${escapeHtml(suppName)}</td> 
                        <td>₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        <td>₱${Number(item.price).toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        <td style="color:${profitColor}; font-weight:700;">₱${profit.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        <td>${stockDisplay}</td>
                        <td>${statusBadge}</td>
                        <td><div class="action-group">${btns}</div></td>
                    </tr>`;
                tableBody.innerHTML += row;
            });
        }

        // --- 3. VIEW DETAILS LOGIC ---
        function viewDetails(id) {
            const item = inventory.find(i => i.id == id);
            if (!item) return;

            document.getElementById("detailName").innerText = item.name;
            document.getElementById("detailCat").innerText = item.category;
            document.getElementById("detailPrice").innerText = "₱" + Number(item.price).toLocaleString(undefined, {minimumFractionDigits:2});
            document.getElementById("detailStock").innerText = USER_ROLE === 'operation_manager' ? "***" : item.stock;
            document.getElementById("detailSpecs").innerText = item.specs || "No specifications listed.";
            
            const imgUrl = item.image ? IMG_PATH + item.image : IMG_PATH + "default.png";
            document.getElementById("detailImg").src = imgUrl;

            const suppName = document.getElementById("detailSupplierName");
            const btn = document.getElementById("btnEmailSupplier");
            const btnCopy = document.getElementById("btnCopyEmail");
            const contact = document.getElementById("detailSupplierContact");
            const phone = document.getElementById("detailSupplierPhone");

            if (item.supplier_id && item.supplier_name) {
                suppName.innerText = item.supplier_name;
                contact.innerText = "Contact: " + (item.supplier_contact || "N/A");
                phone.innerText = "Phone: " + (item.supplier_phone || "N/A");
                
                if (item.supplier_email) {
                    btn.style.display = "inline-flex";
                    btnCopy.style.display = "inline-flex";
                    
                    const subject = encodeURIComponent(`Restock Order: ${item.name}`);
                    const body = encodeURIComponent(`Hi ${item.supplier_contact || 'Team'},\n\nI would like to order more units of:\nProduct: ${item.name}\nSKU: ${item.sku}\n\nPlease let me know availability and current price.\n\nThanks,\nPC Project Admin`);
                    btn.href = `mailto:${item.supplier_email}?subject=${subject}&body=${body}`;
                    
                    btnCopy.onclick = function() {
                        navigator.clipboard.writeText(item.supplier_email).then(() => { notifySuccess("Email Copied: " + item.supplier_email); });
                    };
                } else {
                    btn.style.display = "none"; btnCopy.style.display = "none";
                }
            } else {
                suppName.innerText = "No Supplier Linked";
                contact.innerText = "";
                phone.innerText = "";
                btn.style.display = "none"; btnCopy.style.display = "none";
            }
            detailsModal.style.display = "block";
        }
        function closeDetailsModal() { detailsModal.style.display = "none"; }

        // --- 4. VIEW SERIALS LOGIC ---
        async function viewSerials(id, name) {
            document.getElementById("viewSerialTitle").innerText = "Serials: " + name;
            const container = document.getElementById("serialListContainer");
            container.innerHTML = '<div style="padding:20px; text-align:center; color:#a3aed0;">Loading...</div>';
            viewSerialsModal.style.display = "block";
            try {
                const res = await fetch(`${API_URL}?action=get_serials&id=${id}`, { credentials: 'include' });
                const serials = await res.json();
                container.innerHTML = "";
                
                if (serials.length === 0) {
                    container.innerHTML = '<div style="padding:20px; text-align:center; color:#a3aed0;">No serial numbers found.</div>';
                } else {
                    serials.forEach(s => {
                        let statusBadge = '';
                        let textColor = '#2b3674';
                        let textDecoration = 'none';

                        if (s.status === 'Sold') {
                            statusBadge = '<span style="background:#ffebee; color:#c62828; padding:4px 8px; border-radius:12px; font-size:10px; font-weight:800;">SOLD</span>';
                            textColor = '#a3aed0'; 
                            textDecoration = 'line-through';
                        } else if (s.status === 'Defective') {
                            statusBadge = '<span style="background:#fff8e1; color:#f57f17; padding:4px 8px; border-radius:12px; font-size:10px; font-weight:800;">DEFECTIVE</span>';
                        } else if (s.status === 'Pending Review') {
                            statusBadge = '<span style="background:#e0e7ff; color:#476eef; padding:4px 8px; border-radius:12px; font-size:10px; font-weight:800;">PENDING REVIEW</span>';
                        } else {
                            statusBadge = '<span style="background:#e8f5e9; color:#2e7d32; padding:4px 8px; border-radius:12px; font-size:10px; font-weight:800;">AVAILABLE</span>';
                        }

                        let dateDisplay = s.date_added ? s.date_added.split(' ')[0] : 'N/A';

                        container.innerHTML += `
                            <div style="padding:12px 15px; border-bottom:1px solid #f4f7fe; display:flex; justify-content:space-between; align-items:center;">
                                <div style="display:flex; flex-direction:column; gap:4px;">
                                    <span style="font-family:monospace; font-size:14px; font-weight:700; color:${textColor}; text-decoration:${textDecoration};">${escapeHtml(s.serial_number)}</span>
                                    <span style="color:#a3aed0; font-size:10px;">Added: ${dateDisplay}</span>
                                </div>
                                <div>${statusBadge}</div>
                            </div>`;
                    });
                }
            } catch (err) { 
                container.innerHTML = '<div style="color:red; padding:20px;">Error loading data.</div>'; 
            }
        }
        function closeViewSerials() { viewSerialsModal.style.display = "none"; }

        // --- 5. MODALS & INVENTORY FORM SUBMISSION ---
        function openModal() {
            modal.style.display = "block";
            document.getElementById("inventoryForm").reset();
            document.getElementById("itemId").value = ""; 
            document.getElementById('previewImage').style.display = "none";
            document.getElementById('uploadText').style.display = "block";
            document.getElementById("modalTitle").innerText = "Add New Product";
            
            originalStock = 0; 
            fetchSuppliers();
        }
        function closeModal() { modal.style.display = "none"; }

        function preSubmitCheck() {
            const supplier = document.getElementById("itemSupplier").value;
            const name = document.getElementById("itemName").value.trim();
            const category = document.getElementById("itemCategory").value;
            const cost = document.getElementById("itemCost").value;
            const price = document.getElementById("itemPrice").value;
            const stock = document.getElementById("itemStock").value;
            
            const isEdit = document.getElementById("itemId").value !== "";
            const newStock = parseInt(stock, 10) || 0;

            if(!supplier) { notifyError("Please select a Supplier."); return; }
            if(!name) { notifyError("Please enter a Product Name."); return; }
            if(!category) { notifyError("Please select a Category."); return; }
            if(!cost || cost < 0) { notifyError("Please enter a valid Cost."); return; }
            if(!price || price < 0) { notifyError("Please enter a valid Selling Price."); return; }
            if(!stock || stock < 0) { notifyError("Please enter Stock Quantity."); return; }

            if (!isEdit && newStock > 0) {
                openSerialModal(newStock);
            } else if (isEdit && newStock > originalStock) {
                const diff = newStock - originalStock;
                openSerialModal(diff);
            } else {
                submitInventoryForm();
            }
        }

        function openSerialModal(qty) {
            serialModal.style.display = "block";
            const container = document.getElementById("serialInputsContainer");
            container.innerHTML = "";
            for(let i=1; i<=qty; i++) {
                container.innerHTML += `
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="font-size:12px; font-weight:700; color:#a3aed0; width:30px;">#${i}</span>
                        <input type="text" class="serial-input" name="serial[]" placeholder="Scan S/N for Unit ${i}" required style="flex:1; padding:10px; border:1px solid #ccc; border-radius:6px; font-family:monospace;">
                    </div>`;
            }
            setTimeout(() => { const first=container.querySelector("input"); if(first) first.focus(); }, 100);
        }
        function closeSerialModal() { serialModal.style.display = "none"; }

        document.getElementById("serialForm").addEventListener("submit", function(e) {
            e.preventDefault();
            const inputs = document.querySelectorAll("input[name='serial[]']");
            const serials = [];
            let duplicates = false;
            inputs.forEach(input => {
                const val = input.value.trim();
                if(serials.includes(val)) duplicates = true;
                serials.push(val);
            });
            if(duplicates) { notifyError("Duplicate Serial Numbers detected!"); return; }
            submitInventoryForm(serials);
            closeSerialModal();
        });

        async function submitInventoryForm(serials = []) {
            const formData = new FormData();
            const id = document.getElementById("itemId").value;
            if(id) formData.append('id', id);
            const existingSku = inventory.find(i => i.id == id)?.sku;
            const autoSku = existingSku ? existingSku : "AUTO-" + Date.now(); 
            formData.append('sku', autoSku);
            formData.append('supplier_id', document.getElementById("itemSupplier").value);
            formData.append('name', document.getElementById("itemName").value);
            formData.append('category', document.getElementById("itemCategory").value);
            formData.append('cost_price', document.getElementById("itemCost").value);
            formData.append('price', document.getElementById("itemPrice").value);
            formData.append('stock', document.getElementById("itemStock").value);
            formData.append('specs', document.getElementById("itemSpecs").value);
            const fileInput = document.getElementById("itemImage");
            if (fileInput.files[0]) formData.append('image', fileInput.files[0]);
            
            if(serials.length > 0) formData.append('serials', JSON.stringify(serials));

            await fetch(API_URL, { method: "POST", headers: { 'X-CSRF-Token': CSRF_TOKEN }, credentials: 'include', body: formData });
            
            closeModal(); fetchInventory(); notifySuccess(id ? "Updated!" : "Added!");
        }

        function editItem(id) {
            const item = inventory.find(i => i.id == id);
            if (item) {
                document.getElementById("itemId").value = item.id;
                document.getElementById("itemName").value = item.name;
                document.getElementById("itemCategory").value = item.category;
                document.getElementById("itemCost").value = item.cost_price;
                document.getElementById("itemPrice").value = item.price;
                document.getElementById("itemStock").value = item.stock;
                document.getElementById("itemSpecs").value = item.specs || "";
                
                originalStock = parseInt(item.stock, 10);

                const suppSelect = document.getElementById("itemSupplier");
                if(item.supplier_id) suppSelect.value = item.supplier_id;
                const imgUrl = item.image ? IMG_PATH + item.image : "";
                if(imgUrl) {
                    document.getElementById('previewImage').src = imgUrl;
                    document.getElementById('previewImage').style.display = "block";
                    document.getElementById('uploadText').style.display = "none";
                }
                document.getElementById("modalTitle").innerText = "Edit Product";

                if (USER_ROLE === 'operation_manager') {
                    document.getElementById("stockGroup").style.display = "none";
                } else {
                    document.getElementById("stockGroup").style.display = "block";
                }
                modal.style.display = "block";
            }
        }

        function openActionModal(type, id) { targetId=id; if(type==='archive')archiveModal.style.display="block"; if(type==='restore')restoreModal.style.display="block"; if(type==='delete')deleteModal.style.display="block"; }
        function closeActionModal(type) { if(type==='archive')archiveModal.style.display="none"; if(type==='restore')restoreModal.style.display="none"; if(type==='delete')deleteModal.style.display="none"; targetId=null; }
        
        async function executeArchive() { 
            if(targetId) await fetch(`${API_URL}?id=${targetId}&type=soft`, {method:"DELETE",headers:{'X-CSRF-Token': CSRF_TOKEN},credentials:'include'}); 
            closeActionModal('archive'); fetchInventory(); notifySuccess("Archived"); 
        }
        async function executeRestore() { 
            if(targetId) await fetch(`${API_URL}?action=restore`, {method:"POST",headers:{"Content-Type":"application/json",'X-CSRF-Token': CSRF_TOKEN},credentials:'include',body:JSON.stringify({id:targetId})}); 
            closeActionModal('restore'); fetchInventory(); notifySuccess("Restored"); 
        }
        async function executeDelete() { 
            if(!targetId) return;
            try {
                const res = await fetch(`${API_URL}?id=${targetId}&type=hard`, { method:"DELETE", headers:{'X-CSRF-Token': CSRF_TOKEN}, credentials:'include' }); 
                const data = await res.json();
                if (data.error) notifyError(data.error);
                else { notifySuccess("Permanently Deleted!"); fetchInventory(); }
            } catch(e) { notifyError("Network error occurred."); }
            closeActionModal('delete'); 
        }
        
        function previewFile() { const p=document.getElementById('previewImage'); const f=document.getElementById('itemImage').files[0]; const t=document.getElementById('uploadText'); if(f){const r=new FileReader();r.onloadend=function(){p.src=r.result;p.style.display="block";t.style.display="none"};r.readAsDataURL(f);} }
        function toggleArchives() { isViewingArchived = !isViewingArchived; document.getElementById("archiveToggleBtn").innerHTML = isViewingArchived ? '<i class="fa-solid fa-arrow-left"></i> Active Items' : '<i class="fa-solid fa-box-archive"></i> Archives'; currentPage = 1; fetchInventory(); }
        function changePage(dir) { currentPage += dir; fetchInventory(); }
        function renderPaginationControls() {
            const totalPages = Math.ceil(totalItemsCount / itemsPerPage);
            const c = document.getElementById('paginationControls');
            if (totalPages <= 1) { c.style.display = 'none'; return; }
            c.style.display = 'flex'; 
            document.getElementById('prevBtn').disabled = currentPage <= 1;
            document.getElementById('nextBtn').disabled = currentPage >= totalPages;
            document.getElementById('pageNumbers').innerText = `Page ${currentPage} of ${totalPages}`;
        }
        function escapeHtml(text) { if(text === null || text === undefined) return ""; return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;"); }

        // ==========================================
        // ENTERPRISE RECEIVING WORKFLOW
        // ==========================================
        async function openShipmentsModal() { 
            document.getElementById('shipmentsModal').style.display = 'block'; 
            const tbody = document.getElementById('shipmentsBody'); 
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:20px;">Checking incoming shipments...</td></tr>';  
            try { 
                const res = await fetch('../api/orders_api.php?action=get_incoming', { credentials: 'include' }); 
                const data = await res.json(); 
                incomingShipments = data.shipments || []; 
                tbody.innerHTML = ''; 
                if(incomingShipments.length === 0) { 
                    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:20px; color:#a3aed0;">No incoming shipments at this time.</td></tr>'; 
                    return; 
                } 
                incomingShipments.forEach(s => { 
                    let badge = s.status === 'Ordered' ? 'background:#e0e7ff; color:#476eef;' : 'background:#fff8e1; color:#f57f17;'; 
                    tbody.innerHTML += ` 
                        <tr> 
                            <td style="padding:15px 5px; font-weight:bold;">#PO-${s.id}</td> 
                            <td style="font-weight:bold; color:#2b3674;">${escapeHtml(s.supplier_name)}</td> 
                            <td><span style="padding:4px 8px; border-radius:6px; font-size:11px; font-weight:bold; ${badge}">${s.status}</span></td> 
                            <td style="text-align:right;"><button style="background:#111c44; color:white; border:none; padding:8px 15px; border-radius:8px; cursor:pointer;" onclick="processShipment(${s.id})">Receive</button></td> 
                        </tr> 
                    `; 
                }); 
            } catch(e) { console.error(e); } 
        } 

        function processShipment(id) { 
            document.getElementById('recvReqId').value = id; 
            document.getElementById('shipmentsModal').style.display = 'none';  
            document.getElementById('recvDelDate').value = new Date().toISOString().split('T')[0]; 
            document.getElementById('recvDrNumber').value = ''; 
            document.getElementById('recvDelMan').value = '';  
            document.getElementById('deliveryDetailsModal').style.display = 'block'; 
        } 

        function proceedToProcessDelivery() {
            const drNumber = document.getElementById('recvDrNumber').value.trim();
            const deliveryMan = document.getElementById('recvDelMan').value.trim();

            if (!drNumber || !deliveryMan) {
                notifyWarning('Delivery receipt and delivery personnel are required before proceeding.');
                if (!drNumber) {
                    document.getElementById('recvDrNumber').focus();
                } else {
                    document.getElementById('recvDelMan').focus();
                }
                return;
            }

            deliveryInfo = { 
                dr_number: drNumber, 
                delivery_date: document.getElementById('recvDelDate').value, 
                delivery_man: deliveryMan 
            };  
            document.getElementById('deliveryDetailsModal').style.display = 'none';  
            
            const reqId = document.getElementById('recvReqId').value; 
            const shipment = incomingShipments.find(s => s.id == reqId); 
            const container = document.getElementById('recvItemsContainer'); 
            container.innerHTML = ''; 
            scannedSerials = {}; 

            shipment.items.forEach(i => { 
                const approved = parseInt(i.approved_qty || i.ordered_qty || i.quantity || i.requested_qty, 10) || 0;
                const received = parseInt(i.received_qty, 10) || 0;
                const defective = parseInt(i.defective_qty, 10) || 0;
                
                const remaining = approved - (received + defective); 
                scannedSerials[i.id] = []; 

                let smartSetupHtml = '';
                if (i.category === 'Uncategorized' || parseFloat(i.price) === 0) {
                    smartSetupHtml = `
                        <div style="background:#fff8e1; border:1px dashed #f57f17; padding:15px; border-radius:8px; margin-top:15px;">
                            <div style="font-size:12px; font-weight:bold; color:#f57f17; margin-bottom:10px;"><i class="fa-solid fa-triangle-exclamation"></i> NEW ITEM SETUP REQUIRED</div>
                            <div style="display:flex; gap:10px; margin-bottom:10px;">
                                <div style="flex:1;">
                                    <label style="font-size:10px; font-weight:bold; color:#2b3674;">Category <span style="color:red">*</span></label>
                                    <select class="recv-setup-cat" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                                        <option value="">Select Category...</option>
                                        <option value="Processor">Processor</option><option value="Motherboard">Motherboard</option><option value="Graphics Card">Graphics Card</option><option value="Memory">Memory</option><option value="Storage">Storage</option><option value="Power Supply">Power Supply</option><option value="Case">Case</option><option value="Cooling System">Cooling System</option><option value="Peripherals">Peripherals</option> 
                                    </select>
                                </div>
                                <div style="flex:1;">
                                    <label style="font-size:10px; font-weight:bold; color:#2b3674;">Cost (₱) <span style="color:red">*</span></label>
                                    <input type="number" class="recv-setup-cost" value="${i.unit_cost || 0}" step="0.01" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                                </div>
                                <div style="flex:1;">
                                    <label style="font-size:10px; font-weight:bold; color:#2b3674;">Selling Price (₱) <span style="color:red">*</span></label>
                                    <input type="number" class="recv-setup-price" value="0" step="0.01" style="width:100%; padding:8px; border:1px solid #f57f17; border-radius:6px; outline:none;">
                                </div>
                            </div>
                            <div>
                                <label style="font-size:10px; font-weight:bold; color:#2b3674;">Specifications (Optional)</label>
                                <input type="text" class="recv-setup-specs" placeholder="e.g., 8GB RAM, 3.5GHz" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                            </div>
                        </div>
                    `;
                }

                container.innerHTML += ` 
                    <div class="recv-card" data-itemid="${i.id}" data-prodid="${i.product_id}" style="background:#f8f9fc; border:1px solid #e0e7ff; padding:15px; border-radius:12px; margin-bottom:15px;"> 
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px;"> 
                            <span style="font-weight:900; color:#2b3674; font-size:15px;">${escapeHtml(i.product_name)}</span> 
                            <span id="rem_badge_${i.id}" style="background:#e0e7ff; color:#476eef; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:bold; transition: 0.3s;">Remaining Pending: ${remaining}</span> 
                        </div>  
                        
                        <div style="display:flex; gap:15px; align-items:center;"> 
                            <div style="flex:1;"> 
                                <label style="font-size:10px; color:#05cd99; font-weight:bold;">RECEIVED STOCK</label> 
                                <input type="text" id="display_good_${i.id}" value="0 Units" readonly style="width:100%; padding:8px; border:1px solid #05cd99; border-radius:6px; font-weight:bold; background:#e8f5e9; color:#2e7d32; text-align:center;"> 
                            </div> 
                            <div style="flex:1;"> 
                                <label style="font-size:10px; color:#ee5d50; font-weight:bold;">DEFECTIVES</label> 
                                <input type="number" id="def_input_${i.id}" class="recv-defect" value="0" min="0" max="${remaining}" style="width:100%; padding:8px; border:1px solid #ee5d50; border-radius:6px; font-weight:bold;" oninput="updateRemainingBadge(${i.id}, ${remaining})"> 
                            </div> 
                            <div style="flex:1;"> 
                                <button type="button" id="btn_scan_${i.id}" style="background:#476eef; color:white; border:none; padding:10px 15px; border-radius:6px; font-weight:bold; cursor:pointer; width:100%; margin-top:14px;" onclick="openScanner(${i.id}, ${remaining})"> 
                                    <i class="fa-solid fa-barcode"></i> Scan 
                                </button> 
                            </div> 
                        </div> 
                        ${smartSetupHtml}
                    </div> 
                `; 
            }); 
            document.getElementById('processRecvModal').style.display = 'block'; 
        }

        // DYNAMIC BADGE CALCULATOR
        function updateRemainingBadge(itemId, maxRemaining) {
            const count = scannedSerials[itemId] ? scannedSerials[itemId].length : 0;
            const defectInput = document.getElementById(`def_input_${itemId}`);
            const defectCount = parseInt(defectInput.value, 10) || 0;
            
            let currentPending = maxRemaining - (count + defectCount);
            if (currentPending < 0) currentPending = 0; 
            
            const badge = document.getElementById(`rem_badge_${itemId}`);
            if (badge) {
                badge.innerText = `Remaining Pending: ${currentPending}`;
                if (currentPending === 0) {
                    badge.style.background = '#dcfce7';
                    badge.style.color = '#16a34a'; 
                } else {
                    badge.style.background = '#e0e7ff';
                    badge.style.color = '#476eef'; 
                }
            }
        }

        function openScanner(itemId, maxQty) { 
            currentScanItemId = itemId; 
            currentScanMax = parseInt(maxQty, 10);  
            document.getElementById('scannerCounter').innerText = `Scanned: ${scannedSerials[itemId].length} / ${currentScanMax}`; 
            renderScannedList();  
            document.getElementById('scannerModal').style.display = 'block'; 
            setTimeout(() => document.getElementById('singleScannerInput').focus(), 300); 
        } 

        function handleScan(e) { 
            if (e.key === 'Enter') { 
                e.preventDefault(); 
                const input = document.getElementById('singleScannerInput'); 
                const val = input.value.trim();  
                if (!val) return; 
                const currentList = scannedSerials[currentScanItemId];  

                if (currentList.length >= currentScanMax) { 
                    notifyWarning("Maximum quantity reached!"); 
                    input.value = ''; return; 
                } 
                if (currentList.includes(val)) { 
                    notifyWarning("You already scanned this serial!"); 
                    input.value = ''; return; 
                }  
                currentList.push(val); 
                input.value = '';  

                document.getElementById('scannerCounter').innerText = `Scanned: ${currentList.length} / ${currentScanMax}`; 
                renderScannedList();  

                if (currentList.length === currentScanMax) { 
                    notifySuccess("All items scanned!"); 
                } 
            } 
        } 

        function renderScannedList() { 
            const list = document.getElementById('scannedList'); 
            list.innerHTML = ''; 
            scannedSerials[currentScanItemId].forEach((sn, idx) => { 
                list.innerHTML += `<li style="padding:8px; border-bottom:1px solid #eee; display:flex; justify-content:space-between;"> 
                    <span><span style="color:#a3aed0; margin-right:10px;">${idx+1}.</span> ${escapeHtml(sn)}</span> 
                    <i class="fa-solid fa-times" style="color:red; cursor:pointer;" onclick="removeScanned(${idx})"></i> 
                </li>`; 
            }); 
        } 

        function removeScanned(index) { 
            scannedSerials[currentScanItemId].splice(index, 1); 
            document.getElementById('scannerCounter').innerText = `Scanned: ${scannedSerials[currentScanItemId].length} / ${currentScanMax}`; 
            renderScannedList(); 
        } 

        // AUTO-DEFECT CALCULATION
        function closeScanner() { 
            const count = scannedSerials[currentScanItemId].length; 
            const btn = document.getElementById(`btn_scan_${currentScanItemId}`); 
            const goodDisplay = document.getElementById(`display_good_${currentScanItemId}`); 

            if (goodDisplay) goodDisplay.value = `${count} Units`; 

            // AUTOMATIC DEFECTIVE CALCULATION: Remaining target minus successfully scanned units
            const defectInput = document.getElementById(`def_input_${currentScanItemId}`);
            if (defectInput) {
                const defectiveCount = currentScanMax - count;
                defectInput.value = defectiveCount > 0 ? defectiveCount : 0;
            }

            if (count > 0) { 
                btn.style.background = '#05cd99'; 
                btn.innerHTML = `<i class="fa-solid fa-check"></i> Scanned (${count})`; 
            } else { 
                btn.style.background = '#476eef'; 
                btn.innerHTML = `<i class="fa-solid fa-barcode"></i> Scan`; 
            }  
            
            // Trigger the badge update visually
            updateRemainingBadge(currentScanItemId, currentScanMax);

            document.getElementById('scannerModal').style.display = 'none'; 
        }

        async function submitReceiving() { 
            const reqId = document.getElementById('recvReqId').value; 
            const cards = document.querySelectorAll('.recv-card'); 
            const items = []; 
            let hasError = false;
            let totalItemsLogged = 0;
            
            cards.forEach(card => { 
                const itemId = card.getAttribute('data-itemid'); 
                const prodId = card.getAttribute('data-prodid');
                const defect = parseInt(card.querySelector('.recv-defect').value, 10) || 0; 
                const serials = scannedSerials[itemId] || []; 
                const good = serials.length; 

                totalItemsLogged += (good + defect);

                const catInput = card.querySelector('.recv-setup-cat');
                let cat = catInput ? catInput.value : null;
                let cost = card.querySelector('.recv-setup-cost') ? card.querySelector('.recv-setup-cost').value : null;
                let price = card.querySelector('.recv-setup-price') ? card.querySelector('.recv-setup-price').value : null;
                let specs = card.querySelector('.recv-setup-specs') ? card.querySelector('.recv-setup-specs').value : null;

                if (catInput && good > 0 && (!cat || !cost || !price || parseFloat(price) <= 0)) {
                    notifyError(`Please complete the New Item Setup before receiving.`);
                    hasError = true; 
                    return;
                }

                items.push({ 
                    id: itemId,               
                    item_id: itemId,          
                    po_item_id: itemId,       
                    product_id: prodId, 
                    good_qty: good, 
                    received_qty: good,       
                    defective_qty: defect, 
                    remarks: '', 
                    serials: serials,
                    category: cat,
                    cost: cost,
                    price: price,
                    specs: specs
                }); 
            }); 

            if (hasError) return;

            if (totalItemsLogged === 0) {
                return notifyWarning("Please scan at least 1 unit or enter defective quantity before submitting.");
            }

            const btn = document.querySelector("#processRecvModal .btn-save"); 
            btn.innerText = "Processing..."; 
            btn.disabled = true; 

            const payload = { 
                po_id: reqId,
                request_id: reqId, 
                dr_number: deliveryInfo.dr_number, 
                delivery_date: deliveryInfo.delivery_date, 
                delivery_man: deliveryInfo.delivery_man, 
                items: items 
            }; 

            try { 
                const res = await fetch('../api/orders_api.php?action=receive_stock', { 
                    method: 'POST', 
                    headers: {'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN}, 
                    body: JSON.stringify(payload) 
                }); 
                const data = await res.json();  
                if (data.error) {
                    notifyError(data.error); 
                } else { 
                    document.getElementById('processRecvModal').style.display = 'none'; 
                    notifySuccess("Inventory Restocked!"); 
                    if (data.receipt) {
                        showReceivingReceipt(data.receipt);
                    }
                    fetchInventory();
                } 
            } catch (err) { 
                notifyError("Network Error."); 
            } 

            btn.innerText = "Confirm & Restock"; 
            btn.disabled = false; 
        }

        function showReceivingReceipt(rcpt) {
            if (!rcpt) return;
            lastReceivingReceipt = rcpt;

            document.getElementById('rcptPoRef').innerText = `#PO-${rcpt.po_id || rcpt.id || 'N/A'}`;
            document.getElementById('rcptSupplier').innerText = rcpt.supplier_name || 'N/A';
            
            document.getElementById('rcptPayMode').innerText = rcpt.payment_mode || rcpt.payment_method || rcpt.payment_terms || 'N/A';

            const tbody = document.getElementById('rcptTableBody');
            tbody.innerHTML = '';

            const items = rcpt.items || [];
            let calculatedTotal = 0;

            if (items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:15px; color:#a3aed0;">No items received in this batch.</td></tr>';
            } else {
                items.forEach(i => {
                    const qty = parseInt(i.qty_received || i.good_qty || i.quantity, 10) || 0;
                    const cost = parseFloat(i.unit_cost || i.cost || i.price) || 0;
                    const subtotal = i.subtotal !== undefined ? parseFloat(i.subtotal) : (qty * cost);
                    
                    calculatedTotal += subtotal;

                    tbody.innerHTML += `
                        <tr style="border-bottom:1px solid #f4f7fe;">
                            <td style="padding:8px; font-weight:bold; color:#2b3674;">${escapeHtml(i.product_name || i.name || 'Item')}</td>
                            <td style="text-align:center; padding:8px; color:#05cd99; font-weight:bold;">${qty}</td>
                            <td style="text-align:right; padding:8px;">₱${cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                            <td style="text-align:right; padding:8px; font-weight:bold; color:#476eef;">₱${subtotal.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                        </tr>
                    `;
                });
            }

            const finalTotal = rcpt.total_payable !== undefined ? parseFloat(rcpt.total_payable) : calculatedTotal;
            document.getElementById('rcptGrandTotal').innerText = `₱${finalTotal.toLocaleString(undefined, {minimumFractionDigits:2})}`;
            document.getElementById('recvReceiptModal').style.display = 'block';
        }

        function printReceivingReceipt() {
            if (!lastReceivingReceipt) return;
            const rcpt = lastReceivingReceipt;
            
            let rows = rcpt.items.map(i => `
                <tr>
                    <td>${escapeHtml(i.product_name)}</td>
                    <td style="text-align:center;">${i.qty_received}</td>
                    <td style="text-align:right;">₱${i.unit_cost.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                    <td style="text-align:right; font-weight:bold;">₱${i.subtotal.toLocaleString(undefined, {minimumFractionDigits:2})}</td>
                </tr>
            `).join('');

            const w = window.open('', '', 'width=700,height=700');
            w.document.write(`
                <html><head><title>Receiving Payment Voucher #PO-${rcpt.po_id}</title>
                <style>
                    body { font-family: sans-serif; padding: 30px; color: #2b3674; }
                    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
                    th, td { border-bottom: 1px solid #ddd; padding: 8px; font-size: 13px; }
                    th { background: #f8f9fc; text-align: left; }
                </style>
                </head><body>
                    <h2>PC PROJECT - RECEIVING VOUCHER</h2>
                    <p><b>PO Reference:</b> #PO-${rcpt.po_id}<br>
                    <b>Supplier:</b> ${escapeHtml(rcpt.supplier_name)}<br>
                    <b>Mode of Payment:</b> ${escapeHtml(rcpt.payment_mode)}</p>
                    <table>
                        <thead><tr><th>Product</th><th style="text-align:center;">Qty Received</th><th style="text-align:right;">Unit Cost</th><th style="text-align:right;">Subtotal</th></tr></thead>
                        <tbody>${rows}</tbody>
                    </table>
                    <h3 style="text-align:right; color:#2e7d32;">Total Amount Payable: ₱${rcpt.total_payable.toLocaleString(undefined, {minimumFractionDigits:2})}</h3>
                    <script>setTimeout(() => { window.print(); }, 500);<\/script>
                </body></html>
            `);
            w.document.close();
        }

        // --- LOW STOCK PURCHASE REQUEST WORKFLOW ---
        async function loadSubmittedPRItems() {
            try {
                const res = await fetch('../api/orders_api.php?action=get_requests', { credentials: 'include' });
                const data = await res.json();
                const submittedIds = [];

                (data.requests || []).forEach(request => {
                    (request.items || []).forEach(item => {
                        if (item.product_id && (!item.status || item.status === 'Pending')) {
                            submittedIds.push(parseInt(item.product_id, 10));
                        }
                    });
                });

                submittedPRItems = [...new Set([...submittedPRItems, ...submittedIds])];
            } catch (e) {
                console.error('Error loading submitted purchase requests:', e);
            }
        }

        async function openPRModal() {
            await loadSubmittedPRItems();
            const tbody = document.getElementById("prItemsBody");
            tbody.innerHTML = "";
            document.getElementById("selectAllPR").checked = false;
            
            // Reset the Submit button state
            const btn = document.querySelector("#prModal .btn-save");
            btn.innerText = "Submit Request";
            btn.disabled = false;

            let allInventoryItems = inventory;
            try {
                const res = await fetch('../api/api.php?limit=-1&archived=0&category=All', { credentials: 'include' });
                const data = await res.json();
                allInventoryItems = Array.isArray(data) ? data : [];
            } catch (e) {
                console.error('Error loading full inventory for purchase requests:', e);
            }

            const lowStockItems = allInventoryItems.filter(item =>
                parseInt(item.stock, 10) <= lowStockLimit && 
                item.supplier_id && 
                item.supplier_name !== '-' && 
                item.supplier_name !== 'No Supplier Linked'
            );

            if (lowStockItems.length === 0) {
                notifyWarning("No items are currently below the low stock threshold with valid suppliers linked.");
                return;
            }

            lowStockItems.forEach(item => {
                let isSubmitted = submittedPRItems.includes(parseInt(item.id, 10));
                let actionHtml = isSubmitted 
                    ? `<input type="checkbox" class="pr-item-checkbox" checked disabled aria-label="${escapeHtml(item.name)} already requested"> <span style="color:#05cd99; font-size:11px; font-weight:bold;">Requested</span>`
                    : `<input type="checkbox" class="pr-item-checkbox" data-id="${item.id}" data-name="${escapeHtml(item.name)}" data-supid="${item.supplier_id}" data-supname="${escapeHtml(item.supplier_name)}">`;

                tbody.innerHTML += `
                    <tr style="border-bottom: 1px solid #f4f7fe;">
                        <td style="padding:12px 10px;">${actionHtml}</td>
                        <td style="font-weight:700; color:#2b3674;">${escapeHtml(item.name)}</td>
                        <td style="color:#476eef;">${escapeHtml(item.supplier_name)}</td>
                        <td style="font-family:monospace; font-weight:700; color:#ee5d50;">${item.stock}</td>
                    </tr>
                `;
            });

            document.getElementById("prModal").style.display = "block";
        }

        function toggleSelectAllPR(master) {
            const checkboxes = document.querySelectorAll(".pr-item-checkbox:not(:disabled)");
            checkboxes.forEach(cb => cb.checked = master.checked);
        }

        async function submitBulkPR() {
            const checkboxes = document.querySelectorAll(".pr-item-checkbox:checked:not(:disabled)");
            if (checkboxes.length === 0) {
                return notifyWarning("Please select at least one item to request.");
            }

            const masterItems = [];
            checkboxes.forEach(cb => {
                masterItems.push({ 
                    id: parseInt(cb.getAttribute("data-id"), 10), 
                    name: cb.getAttribute("data-name"), 
                    supplier_id: cb.getAttribute("data-supid"), 
                    is_new: false 
                });
            });

            const btn = document.querySelector("#prModal .btn-save");
            btn.innerText = "Submitted";
            btn.disabled = true;

            try {
                const res = await fetch("../api/orders_api.php?action=create_request", {
                    method: "POST",
                    headers: { "Content-Type": "application/json", 'X-CSRF-Token': CSRF_TOKEN },
                    body: JSON.stringify({ items: masterItems, remarks: "Auto-generated Master PR from Low Stock Alerts" })
                });
                const data = await res.json();
                
                if (!data.error) {
                    checkboxes.forEach(cb => {
                        submittedPRItems.push(parseInt(cb.getAttribute('data-id'), 10));
                        cb.checked = true;
                        cb.disabled = true;
                        cb.insertAdjacentHTML('afterend', ' <span style="color:#05cd99; font-size:11px; font-weight:bold;">Requested</span>');
                    });
                    notifySuccess("Purchase Request successfully submitted!");
                    setTimeout(() => { document.getElementById("prModal").style.display = "none"; }, 1500);
                } else {
                    notifyError("Error: " + data.error);
                    btn.innerText = "Submit Request";
                    btn.disabled = false;
                }
            } catch (e) { 
                notifyError("Network Error while submitting.");
                btn.innerText = "Submit Request";
                btn.disabled = false;
            }
        }

        window.onclick = function(e) { 
            if(e.target == modal) closeModal(); 
            if(e.target == serialModal) closeSerialModal(); 
            if(e.target == viewSerialsModal) closeViewSerials();
            if(e.target == detailsModal) closeDetailsModal();
            if(e.target == archiveModal) closeActionModal('archive');
            if(e.target == restoreModal) closeActionModal('restore');
            if(e.target == deleteModal) closeActionModal('delete');
            if(e.target == document.getElementById('shipmentsModal')) document.getElementById('shipmentsModal').style.display = 'none';
            if(e.target == document.getElementById('deliveryDetailsModal')) document.getElementById('deliveryDetailsModal').style.display = 'none';
            if(e.target == document.getElementById('processRecvModal')) document.getElementById('processRecvModal').style.display = 'none';
            if(e.target == document.getElementById('recvReceiptModal')) document.getElementById('recvReceiptModal').style.display = 'none';
            if(e.target == document.getElementById('scannerModal')) closeScanner();
            if(e.target == document.getElementById('prModal')) document.getElementById('prModal').style.display = 'none';
        }

        document.addEventListener("DOMContentLoaded", function() {
            fetchSettings();
            fetchInventory();
            fetchSuppliers();

            if (USER_ROLE !== 'admin' && USER_ROLE !== 'operation_manager') {
                const addBtn = document.querySelector('.btn-add');
                if(addBtn) addBtn.style.display = 'none';
            }

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('action') === 'receive') {
                const targetPoId = urlParams.get('po_id');
                setTimeout(async () => {
                    await openShipmentsModal();
                    if (targetPoId) {
                        processShipment(targetPoId);
                    }
                }, 400);
            }
            if (urlParams.get('action') === 'create_request') {
                setTimeout(() => openPRModal(), 400);
            }
        });
    </script> 
</body> 
</html>