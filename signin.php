<?php 
// 1. START SESSION
session_start();

// 🚨 THE FIX: AUTO-REDIRECT IF ALREADY LOGGED IN 🚨
// If the user opens a new tab to this page, check if they already have an active session.
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'customer') {
        header("Location: pages/customer_dashboard.php");
    } else if ($_SESSION['role'] === 'hr') {
        header("Location: pages/attendance.php");
    } else {
        header("Location: pages/dashboard.php");
    }
    exit; // Stop loading the login form
}

// 2. GENERATE CAPTCHA (Only runs if they are NOT logged in)
$num1 = rand(1, 9);
$num2 = rand(1, 9);
$_SESSION['captcha_answer'] = $num1 + $num2;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - PC Project</title>
    <link rel="icon" type="image/png" href="assets/img/logopc.png">
    
    <link href="fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

    <div class="login-section">
        <div class="login-wrapper">
            <div class="brand-header">
                <img src="assets/img/logopc.png" alt="Logo">
                <div class="project-title">PC Project</div>
                <h1>Welcome Back</h1>
                <p>Enter your credentials to access the system.</p>
            </div>

            <div id="errorText" class="error-message"></div>

            <form id="loginForm">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i class="fa-regular fa-user input-icon" aria-hidden="true"></i>
                        <input type="text" id="username" placeholder="username" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" id="password" placeholder="••••••••" required>
                        <i class="fa-regular fa-eye toggle-password" onclick="togglePassword()"></i>
                    </div>
                    <div style="text-align: right; margin-top: 8px;">
                        <a href="forgot_password.php" style="font-size: 12px; color: #476eef; text-decoration: none;">Forgot Password?</a>
                    </div>
                </div>

                <div class="form-group">
                    <label for="captcha">Security Check: What is <b><?php echo $num1; ?> + <?php echo $num2; ?></b>?</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-shield-halved input-icon" aria-hidden="true" style="color: #05cd99;"></i>
                        <input type="number" id="captcha" placeholder="Enter your answer" required>
                    </div>
                </div>

                <button type="submit" id="btnSignIn" class="btn-login">Sign In</button>

                <div style="text-align: center; margin-top: 15px; font-size: 14px;">
                    <span style="color: #a3aed0;">Don't have an account?</span> 
                    <a href="register.php" style="color: #476eef; font-weight: 600; text-decoration: none;">Sign up here</a>
                </div>
            </form>

            <div class="footer">
                © 2026 PC Project. All rights reserved.
            </div>
        </div>
    </div>

    <div class="visual-section">
        <div class="circle c1"></div>
        <div class="circle c2"></div>
        <div class="showcase-text">
            <h2>Inventory and Sales Management System</h2>
            <p>Manage stocks, track builds, and handle clients<br>with efficiency and precision.</p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const field = document.getElementById("password");
            const icon = document.querySelector(".toggle-password");
            if (field.type === "password") { field.type = "text"; icon.classList.replace("fa-eye", "fa-eye-slash"); } 
            else { field.type = "password"; icon.classList.replace("fa-eye-slash", "fa-eye"); }
        }

        document.getElementById("loginForm").addEventListener("submit", async function (e) {
            e.preventDefault();

            const u = document.getElementById("username").value.trim();
            const p = document.getElementById("password").value.trim();
            const c = document.getElementById("captcha").value.trim(); // Get CAPTCHA value
            
            const err = document.getElementById("errorText");
            const btn = document.getElementById("btnSignIn");

            err.style.display = "none";
            btn.disabled = true;
            btn.innerText = "Verifying...";

            try {
                const res = await fetch('login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    credentials: 'include', 
                    // Send CAPTCHA value to the backend
                    body: JSON.stringify({ username: u, password: p, captcha: c }) 
                });

                const rawText = await res.text();

                let data;
                try {
                    data = JSON.parse(rawText);
                } catch (jsonError) {
                    alert("SERVER ERROR:\n" + rawText);
                    throw new Error("Invalid Server Response");
                }

                if (data.status === "success") {
                    // Wipe any old data from a previous user before setting new data
                    localStorage.clear();

                    // Set new user data across all tabs
                    localStorage.setItem("userRole", data.user.role);       
                    localStorage.setItem("userName", data.user.full_name);
                    if (data.user.avatar) localStorage.setItem("userAvatar", data.user.avatar);
                    localStorage.setItem("csrfToken", data.csrf_token);
                    
                    // Role-Based Routing
                    if (data.user.role === 'customer') {
                        window.location.href = "pages/customer_dashboard.php"; 
                    } else if (data.user.role === 'hr') {
                        window.location.href = "pages/attendance.php"; 
                    } else {
                        window.location.href = "pages/dashboard.php"; 
                    }
                } else {
                    // If login fails (wrong password or wrong captcha), reset the UI
                    throw new Error(data.message || "Login failed");
                }

            } catch (error) {
                err.innerText = error.message;
                err.style.display = "block";
                btn.disabled = false;
                btn.innerText = "Sign In";
                
                // If they get the CAPTCHA wrong, refresh the page to generate a new math problem
                if (error.message.includes("Security check")) {
                    setTimeout(() => { window.location.reload(); }, 1500);
                }
            }
        });
    </script>
</body>
</html>