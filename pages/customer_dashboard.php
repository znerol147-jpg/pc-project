<?php
// FORCE ERROR REPORTING ON SO WE CAN SEE THE CRASH
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

define('ACCESS_ALLOWED', true);
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { 
    header("Location: ../index.php"); 
    exit; 
}

// SAFE FALLBACK
$userName = isset($_SESSION['name']) ? $_SESSION['name'] : (isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Customer');
$firstName = explode(' ', trim($userName))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal - PC Project</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        /* Premium Dashboard CSS */
        .welcome-banner { 
            background: linear-gradient(135deg, #111c44 0%, #476eef 100%); 
            color: white; padding: 40px 50px; border-radius: 20px; 
            margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; 
            box-shadow: 0 15px 40px rgba(71, 110, 239, 0.2); position: relative; overflow: hidden;
        }
        .welcome-banner::after {
            content: ''; position: absolute; right: -50px; top: -50px;
            width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%;
        }
        .welcome-banner h1 { margin: 0 0 10px 0; font-size: 32px; font-weight: 800; z-index: 2; position: relative; }
        .welcome-banner p { margin: 0; opacity: 0.8; font-size: 16px; z-index: 2; position: relative; max-width: 500px; line-height: 1.5; }
        .btn-build { 
            background: white; color: #111c44; padding: 14px 28px; border-radius: 12px; 
            text-decoration: none; font-weight: 800; font-size: 15px; transition: 0.3s; 
            display: inline-block; margin-top: 20px; z-index: 2; position: relative;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-build:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(255,255,255,0.2); }
        
        .action-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .action-card { 
            background: white; padding: 25px; border-radius: 20px; text-align: center; 
            text-decoration: none; color: #2b3674; transition: 0.3s; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f4f7fe;
        }
        .action-card:hover { transform: translateY(-5px); border-color: #476eef; box-shadow: 0 15px 35px rgba(71, 110, 239, 0.1); }
        .action-card i { font-size: 30px; color: #476eef; margin-bottom: 15px; padding: 15px; background: #f4f7fe; border-radius: 50%; }
        .action-card h3 { margin: 0 0 5px 0; font-size: 18px; }
        .action-card p { margin: 0; color: #a3aed0; font-size: 13px; }

        /* --- DASHBOARD RECENT QUOTES TABLE --- */
        .dashboard-section-title {
            font-size: 18px; font-weight: 800; color: #111c44; margin-bottom: 15px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .view-all-link { font-size: 13px; color: #476eef; text-decoration: none; font-weight: 700; }
        .view-all-link:hover { text-decoration: underline; }

        .table-wrapper { 
            background: white; padding: 20px; border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f4f7fe; overflow: hidden;
        }
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { padding: 12px 15px; text-align: left; font-size: 12px; color: #a3aed0; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #f4f7fe; }
        td { padding: 15px; text-align: left; font-size: 14px; color: #2b3674; font-weight: 600; border-bottom: 1px solid #f4f7fe; transition: 0.2s; }
        tbody tr:hover td { background: #f8faff; }
        tbody tr:last-child td { border-bottom: none; }

        /* Badges */
        .badge { padding: 6px 12px; border-radius: 8px; font-weight: 800; font-size: 11px; display: inline-block; letter-spacing: 0.3px; text-transform: uppercase; }
        .badge.pending-approval { background: #fff8e1; color: #f57f17; border: 1px solid #ffecb3; } 
        .badge.approved { background: #e0f2f1; color: #00897b; border: 1px solid #b2dfdb; } 
        .badge.in-progress { background: #e3f2fd; color: #0277bd; border: 1px solid #b3e5fc; }
        .badge.completed { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .badge.cancelled { background: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
        .badge.default { background: #f5f5f5; color: #616161; } 

        .quote-id { font-weight: 800; color: #111c44; background: #f4f7fe; padding: 5px 10px; border-radius: 6px; font-size: 12px; }
        .grand-total { color: #476eef; font-weight: 900; }
        .empty-state { text-align: center; padding: 40px; color: #a3aed0; font-weight: 600; font-size: 14px; }
    </style>
</head>
<body>
    <?php include '../includes/customer_sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <div class="header-title">Overview</div>
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
                    <div class="user-role">Customer Account</div>
                </div>
                <?php $avatarPath = !empty($_SESSION['avatar']) ? "../assets/uploads/" . $_SESSION['avatar'] : "../assets/img/logopc.png"; ?>
                <img src="<?php echo $avatarPath; ?>" alt="Profile" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e7ff;">
            </div>
        </div>

        <div class="welcome-banner">
            <div>
                <h1>Welcome back, <?php echo htmlspecialchars($firstName); ?>!</h1>
                <p>Ready to upgrade your setup? Build your dream PC, request a custom quote, and let our experts handle the rest.</p>
                <a href="build_pc.php" class="btn-build"><i class="fa-solid fa-microchip"></i> Start a New Build</a>
            </div>
            <div>
                <i class="fa-solid fa-computer" style="font-size: 120px; opacity: 0.2; transform: rotate(-10deg);"></i>
            </div>
        </div>

        <div class="action-cards">
            <a href="my_quotes.php" class="action-card">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                <h3>Track Quotes</h3>
                <p>Check approval status & fees</p>
            </a>
            <a href="build_pc.php" class="action-card">
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <h3>AI Auto-Builder</h3>
                <p>Let AI pick perfect parts</p>
            </a>
            <a href="customer_settings.php" class="action-card">
                <i class="fa-solid fa-gear"></i>
                <h3>Account Settings</h3>
                <p>Update your profile & address</p>
            </a>
        </div>

        <div class="dashboard-section-title">
            Recent Quotations
            <a href="my_quotes.php" class="view-all-link">View All Quotes <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Quote ID</th>
                        <th>Date Requested</th>
                        <th>Status</th>
                        <th>Grand Total</th>
                    </tr>
                </thead>
                <tbody id="recentQuotesBody">
                    <tr><td colspan="4" class="empty-state">Loading your quotes...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            loadRecentQuotes();
        });

        async function loadRecentQuotes() {
            try {
                const response = await fetch('../api/customer_my_quotes_api.php?limit=3', { credentials: 'include' });
                const data = await response.json();
                
                const tbody = document.getElementById('recentQuotesBody');
                tbody.innerHTML = '';

                let quotes = [];
                if (Array.isArray(data)) quotes = data;
                else if (data.builds) quotes = data.builds;
                else if (data.quotes) quotes = data.quotes;

                if (quotes.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" class="empty-state"><i class="fa-solid fa-folder-open" style="font-size:30px; margin-bottom:10px; color:#e0e7ff; display:block;"></i>No recent quotes found. Build a PC to get started!</td></tr>`;
                    return;
                }

                const recentQuotes = quotes.slice(0, 3);

                recentQuotes.forEach(q => {
                    let badgeClass = 'default';
                    let statusText = q.status || 'Pending Approval';
                    
                    if (statusText === 'Pending Approval') badgeClass = 'pending-approval';
                    else if (statusText === 'Approved') badgeClass = 'approved';
                    else if (statusText === 'In Progress') badgeClass = 'in-progress';
                    else if (statusText === 'Completed') badgeClass = 'completed';
                    else if (statusText === 'Cancelled') badgeClass = 'cancelled';

                    let dateObj = new Date(q.date_added);
                    let formattedDate = dateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

                    const row = `
                        <tr>
                            <td><span class="quote-id">#BLD-${String(q.id).padStart(4, '0')}</span></td>
                            <td style="color:#707eae; font-size:13px;"><i class="fa-regular fa-calendar" style="margin-right:5px;"></i> ${formattedDate}</td>
                            <td><span class="badge ${badgeClass}">${statusText}</span></td>
                            <td class="grand-total">₱${Number(q.total_price || 0).toLocaleString(undefined, {minimumFractionDigits: 2})}</td>
                        </tr>
                    `;
                    tbody.insertAdjacentHTML('beforeend', row);
                });

            } catch (error) {
                console.error("Error loading quotes:", error);
                document.getElementById('recentQuotesBody').innerHTML = `<tr><td colspan="4" class="empty-state">Unable to load quotes right now.</td></tr>`;
            }
        }
    </script>
</body>
</html>