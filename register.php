<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - PC Project</title>
    <link rel="icon" type="image/png" href="assets/img/logopc.png">
    <link href="fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f7fe; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .register-wrapper { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 500px; }
        .brand-header { text-align: center; margin-bottom: 30px; }
        .brand-header img { width: 60px; margin-bottom: 10px; }
        .brand-header h2 { color: #2b3674; margin: 0; font-size: 24px; }
        .brand-header p { color: #a3aed0; font-size: 14px; margin-top: 5px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #2b3674; font-weight: 600; font-size: 14px; }
        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #a3aed0; }
        .input-wrapper input, .input-wrapper textarea { width: 100%; padding: 12px 15px 12px 40px; border: 2px solid #e0e0e0; border-radius: 10px; box-sizing: border-box; font-family: 'Inter'; outline: none; transition: border-color 0.3s; }
        .input-wrapper input:focus, .input-wrapper textarea:focus { border-color: #476eef; }
        .btn-submit { width: 100%; padding: 12px; background: #476eef; color: white; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 16px; margin-top: 10px; transition: background 0.3s; }
        .btn-submit:hover { background: #3554ce; }
        .error-message { background: #ffebee; color: #c62828; padding: 10px; border-radius: 8px; font-size: 14px; margin-bottom: 15px; display: none; text-align: center; }
        .success-message { background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 8px; font-size: 14px; margin-bottom: 15px; display: none; text-align: center; }
    </style>
</head>
<body>

    <div class="register-wrapper">
        <div class="brand-header">
            <img src="assets/img/logopc.png" alt="Logo">
            <h2>Create an Account</h2>
            <p>Join us to request custom PC builds and quotes.</p>
        </div>

        <div id="errorText" class="error-message"></div>
        <div id="successText" class="success-message"></div>

        <form id="registerForm">
            <div class="form-group">
                <label>Full Name</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" id="fullName" required>
                </div>
            </div>
            <div class="form-group">
                <label>Username</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-at"></i>
                    <input type="text" id="username" required>
                </div>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" id="email" required>
                </div>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" id="phone" required>
                </div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-location-dot" style="top: 20px;"></i>
                    <textarea id="address" rows="2" required></textarea>
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" required>
                </div>
            </div>

            <button type="submit" id="regBtn" class="btn-submit">Register</button>
            
            <div style="text-align: center; margin-top: 15px; font-size: 14px;">
                <span style="color: #a3aed0;">Already have an account?</span> 
                <a href="signin.php" style="color: #476eef; font-weight: 600; text-decoration: none;">Sign In</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById("registerForm").addEventListener("submit", async (e) => {
            e.preventDefault();
            
            const btn = document.getElementById("regBtn");
            const err = document.getElementById("errorText");
            const suc = document.getElementById("successText");
            
            err.style.display = "none";
            suc.style.display = "none";
            btn.innerText = "Processing...";
            btn.disabled = true;

            const payload = {
                full_name: document.getElementById("fullName").value,
                username: document.getElementById("username").value,
                email: document.getElementById("email").value,
                phone: document.getElementById("phone").value,
                address: document.getElementById("address").value,
                password: document.getElementById("password").value
            };

            try {
                const res = await fetch('api/register_api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const rawText = await res.text();
                let data;
                try { data = JSON.parse(rawText); } 
                catch (e) { throw new Error("Server error. Check console."); }

                if (data.status === "success") {
                    suc.innerText = "Registration successful! Redirecting to login...";
                    suc.style.display = "block";
                    setTimeout(() => { window.location.href = "signin.php"; }, 2000);
                } else {
                    throw new Error(data.message || "Registration failed");
                }
            } catch (error) {
                err.innerText = error.message;
                err.style.display = "block";
                btn.disabled = false;
                btn.innerText = "Register";
            }
        });
    </script>
</body>
</html>