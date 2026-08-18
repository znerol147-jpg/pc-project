<?php
define('ACCESS_ALLOWED', true);
session_start();

// Security check for customer role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') { 
    header("Location: ../index.php"); // Also fixed this to point to index.php!
    exit; 
}

// THE FIX: Generate the security token if it is missing
if (empty($_SESSION['csrf_token'])) { 
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 
}
?>
<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - PC Project</title>
    <link rel="icon" type="image/png" href="../assets/img/logopc.png">
    <link href="../fontawesome/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            align-items: start;
        }

        .settings-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            border: 1px solid #f4f7fe;
        }

        .settings-card h3 {
            margin-top: 0;
            color: #111c44;
            font-size: 18px;
            margin-bottom: 20px;
            border-bottom: 2px solid #f4f7fe;
            padding-bottom: 15px;
        }

        /* Avatar Section */
        .avatar-wrapper {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f4f7fe;
            box-shadow: 0 10px 20px rgba(71, 110, 239, 0.15);
            margin-bottom: 15px;
        }

        .btn-upload {
            background: #e0e7ff;
            color: #476eef;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-upload:hover { background: #476eef; color: white; }

        /* Form Styling */
        .form-group { margin-bottom: 20px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #a3aed0;
            margin-bottom: 8px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e7ff;
            border-radius: 10px;
            font-size: 14px;
            color: #2b3674;
            font-weight: 600;
            background: #fcfcfc;
            outline: none;
            transition: 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus {
            border-color: #476eef;
            background: white;
            box-shadow: 0 0 0 4px rgba(71, 110, 239, 0.1);
        }

        .btn-save-settings {
            background: #111c44;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            float: right;
        }
        .btn-save-settings:hover { background: #476eef; box-shadow: 0 5px 15px rgba(71, 110, 239, 0.3); }
    </style>
</head>
<body>
    <?php include '../includes/customer_sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <div class="header-title">Account Settings</div>
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($_SESSION['name']); ?></div>
                    <div class="user-role">Customer Account</div>
                </div>
                <?php $avatarPath = !empty($_SESSION['avatar']) ? "../assets/uploads/" . $_SESSION['avatar'] : "../assets/img/logopc.png"; ?>
                <img src="<?php echo $avatarPath; ?>" alt="Profile" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e7ff;">
            </div>
        </div>

        <div class="settings-grid">
            <div class="settings-card">
                <h3>Profile Picture</h3>
                <div class="avatar-wrapper">
                    <img src="<?php echo $avatarPath; ?>" class="avatar-preview" id="avatarPreview">
                    <br>
                    <label class="btn-upload">
                        <i class="fa-solid fa-camera"></i> Change Photo
                        <input type="file" style="display: none;" accept="image/*" onchange="uploadAvatar(this)">
                    </label>
                </div>
                <p style="font-size: 12px; color: #a3aed0; text-align: center;">Allowed formats: JPG, PNG. Max size: 2MB.</p>
            </div>

            <div>
                <div class="settings-card" style="margin-bottom: 30px;">
                    <h3>Personal Information</h3>
                    <form id="profileForm">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label>Contact Number</label>
                            <input type="text" placeholder="e.g. 0912 345 6789">
                        </div>
                        <div class="form-group">
                            <label>Address</label>
                            <textarea rows="3" placeholder="Enter your current address"></textarea>
                        </div>
                        <div style="overflow: hidden;">
                            <button type="button" class="btn-save-settings" onclick="alert('Profile Saved!')">Save Changes</button>
                        </div>
                    </form>
                </div>

                <div class="settings-card">
                    <h3>Security</h3>
                    <form id="passwordForm">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" placeholder="••••••••">
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" placeholder="••••••••">
                        </div>
                        <div style="overflow: hidden;">
                            <button type="button" class="btn-save-settings" onclick="alert('Password Updated!')">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function uploadAvatar(input) {
            if (!input.files || !input.files[0]) return;
            
            const file = input.files[0];
            
            // 1. Instantly preview the image for the user
            const reader = new FileReader();
            reader.onload = function (e) { 
                document.getElementById('avatarPreview').src = e.target.result; 
            };
            reader.readAsDataURL(file);

            // 2. Package the file to send to the server
            const formData = new FormData();
            formData.append('avatar', file);
            formData.append('action', 'update_avatar'); 

            // 3. Send to API with the required Security Token
            try {
                const res = await fetch('../api/customer_settings_api.php', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-Token': '<?php echo $_SESSION['csrf_token'] ?? ''; ?>'
                    },
                    body: formData
                });
                
                const data = await res.json();
                
                if (data.status === 'success') {
                    // Update the top-right header image
                    const headerImg = document.querySelector('.user-profile img');
                    if(headerImg) headerImg.src = '../assets/uploads/' + data.new_avatar;
                    
                    alert('Profile picture updated successfully!');
                } else {
                    alert('Upload Error: ' + data.message);
                }
            } catch (err) {
                console.error(err);
                alert('An error occurred while uploading. Check your connection or console.');
            }
        }
    </script>
</body>
</html>