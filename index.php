<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PC Project - Smart Inventory & PC Builder</title>
    <link rel="icon" type="image/png" href="assets/img/logopc.png">
    <link href="fontawesome/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        /* Modern Landing Page CSS */
        body { font-family: 'Inter', sans-serif; margin: 0; padding: 0; background: #f4f7fe; color: #2b3674; overflow-x: hidden; }
        
        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 100; }
        .navbar .brand { display: flex; align-items: center; gap: 12px; font-size: 24px; font-weight: 800; color: #2b3674; text-decoration: none; }
        .navbar .brand img { width: 45px; }
        .nav-links { display: flex; gap: 30px; align-items: center; }
        .nav-links a { text-decoration: none; color: #a3aed0; font-weight: 600; font-size: 15px; transition: 0.3s; }
        .nav-links a:hover { color: #476eef; }
        
        .btn-signin { background: transparent; border: 2px solid #476eef; color: #476eef !important; padding: 8px 24px; border-radius: 10px; transition: 0.3s; }
        .btn-signin:hover { background: #476eef; color: white !important; }
        .btn-register { background: #476eef; color: white !important; padding: 10px 24px; border-radius: 10px; box-shadow: 0 10px 20px rgba(71, 110, 239, 0.2); transition: 0.3s; border: 2px solid #476eef; }
        .btn-register:hover { background: #3558cc; transform: translateY(-2px); }

        /* Hero Section */
        .hero { display: flex; align-items: center; justify-content: space-between; padding: 80px 8%; min-height: 75vh; position: relative; }
        .hero-text { max-width: 50%; z-index: 10; }
        .hero-text h1 { font-size: 64px; font-weight: 800; line-height: 1.1; margin-bottom: 20px; color: #2b3674; }
        .hero-text h1 span { color: #476eef; }
        .hero-text p { font-size: 18px; color: #a3aed0; margin-bottom: 40px; line-height: 1.6; }
        
        .hero-buttons { display: flex; gap: 20px; }
        .btn-primary { background: #476eef; color: white; padding: 16px 32px; border-radius: 12px; font-size: 16px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 10px; box-shadow: 0 10px 30px rgba(71, 110, 239, 0.3); transition: 0.3s; }
        .btn-primary:hover { background: #3558cc; transform: translateY(-3px); }
        .btn-secondary { background: white; color: #2b3674; padding: 16px 32px; border-radius: 12px; font-size: 16px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; }
        .btn-secondary:hover { transform: translateY(-3px); color: #476eef; }

        /* Decorative Elements */
        .hero-visual { width: 45%; position: relative; display: flex; justify-content: center; z-index: 10; }
        .hero-visual img { width: 100%; max-width: 600px; border-radius: 20px; box-shadow: 0 30px 60px rgba(0,0,0,0.1); z-index: 5; background: white; padding: 20px; }
        
        .blob-1 { position: absolute; width: 500px; height: 500px; background: linear-gradient(135deg, #476eef, #88a4ff); border-radius: 50%; top: -100px; right: -100px; filter: blur(60px); opacity: 0.3; z-index: 1; }
        .blob-2 { position: absolute; width: 400px; height: 400px; background: linear-gradient(135deg, #05cd99, #6ee5c6); border-radius: 50%; bottom: -50px; left: -100px; filter: blur(60px); opacity: 0.3; z-index: 1; }

        /* Features Section */
        .features { padding: 100px 8%; background: white; text-align: center; position: relative; z-index: 10; }
        .features h2 { font-size: 40px; font-weight: 800; color: #2b3674; margin-bottom: 60px; }
        .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
        
        .feature-card { background: #f4f7fe; padding: 40px 30px; border-radius: 20px; transition: 0.3s; text-align: left; }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); background: white; border: 1px solid #f4f7fe; }
        .icon-box { width: 70px; height: 70px; background: white; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 30px; color: #476eef; margin-bottom: 25px; box-shadow: 0 10px 20px rgba(0,0,0,0.04); }
        .feature-card h3 { font-size: 22px; font-weight: 700; color: #2b3674; margin-bottom: 15px; }
        .feature-card p { color: #a3aed0; line-height: 1.6; font-size: 15px; margin: 0; }

        /* How It Works Section */
        .how-it-works { padding: 80px 8%; background: #f4f7fe; text-align: center; }
        .how-it-works h2 { font-size: 36px; font-weight: 800; color: #2b3674; margin-bottom: 50px; }
        .steps-wrapper { display: flex; justify-content: space-between; position: relative; gap: 30px; }
        .step-card { background: white; padding: 40px 30px; border-radius: 20px; width: 30%; position: relative; z-index: 2; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .step-number { background: #476eef; color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; margin: 0 auto 20px auto; border: 4px solid #f4f7fe; }
        .step-card h3 { color: #2b3674; font-size: 20px; margin-bottom: 10px; }
        .step-card p { color: #a3aed0; font-size: 14px; line-height: 1.6; }

        /* Brands Section */
        .brands { padding: 60px 8%; background: white; text-align: center; border-bottom: 1px solid #eee; }
        .brands p { font-size: 14px; font-weight: 600; color: #a3aed0; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px; }
        .brand-logos { display: flex; justify-content: center; align-items: center; gap: 50px; flex-wrap: wrap; }
        .brand-logos span { font-size: 28px; font-weight: 800; color: #d0d7e7; transition: 0.3s; }
        .brand-logos span:hover { color: #476eef; }

        /* CTA Banner */
        .cta-banner { padding: 80px 8%; background: linear-gradient(135deg, #2b3674, #476eef); text-align: center; color: white; }
        .cta-banner h2 { font-size: 40px; font-weight: 800; margin-bottom: 20px; }
        .cta-banner p { font-size: 18px; color: #d1d8f0; margin-bottom: 40px; }
        .btn-white { background: white; color: #476eef; padding: 16px 40px; border-radius: 12px; font-size: 18px; font-weight: bold; text-decoration: none; display: inline-block; transition: 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        .btn-white:hover { transform: translateY(-3px); background: #f4f7fe; }

        /* Footer */
        footer { background: #2b3674; color: white; text-align: center; padding: 30px 20px; font-size: 14px; }
        footer p { color: #a3aed0; margin: 0; }

        /* Stats Section */
        .stats-section { padding: 60px 8%; background: white; display: flex; justify-content: space-around; text-align: center; border-bottom: 1px solid #eee; }
        .stat-box h3 { font-size: 48px; color: #476eef; font-weight: 800; margin-bottom: 5px; }
        .stat-box p { color: #a3aed0; font-size: 15px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin: 0; }

        /* FAQ Section */
        .faq-section { padding: 80px 8%; background: white; }
        .faq-container { max-width: 800px; margin: 0 auto; }
        .faq-section h2 { text-align: center; color: #2b3674; font-size: 36px; margin-bottom: 40px; font-weight: 800; }
        details { background: #f4f7fe; margin-bottom: 15px; border-radius: 12px; padding: 15px 20px; transition: 0.3s; }
        details:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.03); }
        details summary { font-size: 18px; font-weight: 600; color: #2b3674; outline: none; cursor: pointer; list-style: none; position: relative; }
        details summary::-webkit-details-marker { display: none; }
        details summary::after { content: '+'; position: absolute; right: 0; top: 0; font-size: 20px; color: #476eef; font-weight: bold; }
        details[open] summary::after { content: '-'; }
        details p { color: #6b779a; margin-top: 15px; line-height: 1.6; font-size: 15px; border-top: 1px solid #e2e8f0; padding-top: 15px; }

        /* Team Section */
        .team-section { padding: 80px 8%; background: #f4f7fe; text-align: center; }
        .team-section h2 { font-size: 36px; font-weight: 800; color: #2b3674; margin-bottom: 10px; }
        .team-section > p { color: #a3aed0; margin-bottom: 50px; }
        .team-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; }
        .team-card { background: white; padding: 30px 20px; border-radius: 16px; width: 220px; box-shadow: 0 10px 20px rgba(0,0,0,0.02); transition: 0.3s; }
        .team-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(71, 110, 239, 0.1); }
        .team-avatar { width: 80px; height: 80px; background: linear-gradient(135deg, #476eef, #05cd99); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 30px; font-weight: bold; margin: 0 auto 15px auto; }
        .team-card h4 { color: #2b3674; font-size: 16px; margin-bottom: 5px; font-weight: 700; }
        .team-card p { color: #476eef; font-size: 13px; font-weight: 600; margin: 0; }

        .top-announcement { background: #05cd99; color: #112921; padding: 8px 0; font-size: 13px; font-weight: 600; letter-spacing: 0.5px; z-index: 1000; position: relative; }

        /* Dropdown Styling */
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content { display: none; position: absolute; background-color: white; min-width: 220px; box-shadow: 0px 15px 30px rgba(0,0,0,0.1); border-radius: 12px; top: 100%; left: 0; padding: 10px 0; overflow: hidden; }
        .dropdown-content a { color: #2b3674; padding: 12px 20px; text-decoration: none; display: block; font-size: 14px; transition: 0.2s; display: flex; align-items: center; gap: 10px; }
        .dropdown-content a i { color: #476eef; width: 16px; }
        .dropdown-content a:hover { background-color: #f4f7fe; color: #476eef; padding-left: 25px; }
        .dropdown:hover .dropdown-content { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        /* Build Cards */
        .build-card { background: #f4f7fe; border-radius: 16px; overflow: hidden; width: 350px; transition: 0.3s; border: 1px solid transparent; }
        .build-card:hover { transform: translateY(-10px); border-color: #476eef; box-shadow: 0 20px 40px rgba(71,110,239,0.15); }
        .build-card img { width: 100%; height: 220px; object-fit: cover; }
        .build-info { padding: 25px; }
        .build-info h4 { margin: 0 0 10px 0; font-size: 22px; color: #2b3674; }
        .specs { font-size: 14px; color: #6b779a; margin-bottom: 20px; }
        .build-bottom { display: flex; justify-content: space-between; align-items: center; }
        .price { font-size: 20px; font-weight: 800; color: #05cd99; }
        .btn-buy { background: #2b3674; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold; transition: 0.3s; }
        .btn-buy:hover { background: #476eef; }

        /* Floating Button */
        .floating-btn { position: fixed; bottom: 30px; right: 30px; background: #476eef; color: white; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; box-shadow: 0 10px 25px rgba(71,110,239,0.4); z-index: 1000; transition: 0.3s; cursor: pointer; text-decoration: none; }
        .floating-btn:hover { transform: scale(1.1) rotate(10deg); background: #3558cc; color: white; }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero { flex-direction: column; text-align: center; padding-top: 40px; }
            .hero-text { max-width: 100%; margin-bottom: 50px; }
            .hero-buttons { justify-content: center; }
            .hero-visual { width: 100%; }
            .feature-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; /* Mobile menu can be added later */ }
            .steps-wrapper { flex-direction: column; align-items: center; }
            .step-card { width: 100%; margin-bottom: 20px; }
        }
    </style>
</head>
<body>

    <div class="top-announcement">
        <marquee behavior="scroll" direction="left" scrollamount="5">
            🔥 <strong>PROMO:</strong> Free assembly and deep cleaning for all Custom PC Builds over ₱50,000! &nbsp; | &nbsp; 🛡️ 1-Year Fraud-Proof Warranty on all parts. &nbsp; | &nbsp; ⚡ Same-day store pickup available!
        </marquee>
    </div>

    <nav class="navbar">
        <a href="index.php" class="brand">
            <img src="assets/img/logopc.png" alt="Logo"> PC Project
        </a>
        <div class="nav-links">
            <a href="#features">Features</a>
            
            <div class="dropdown">
                <a href="#" class="dropbtn">Services <i class="fa-solid fa-chevron-down" style="font-size: 12px; margin-left: 3px;"></i></a>
                <div class="dropdown-content">
                    <a href="register.php"><i class="fa-solid fa-desktop"></i> Custom PC Builder</a>
                    <a href="register.php"><i class="fa-solid fa-screwdriver-wrench"></i> Repair & Cleaning</a>
                    <a href="register.php"><i class="fa-solid fa-shield-check"></i> Warranty Claim</a>
                </div>
            </div>

            <a href="signin.php" class="btn-signin">Sign In</a>
            <a href="register.php" class="btn-register">Create Account</a>
        </div>
    </nav>

    <section class="hero">
        <div class="blob-1"></div>
        <div class="blob-2"></div>
        
        <div class="hero-text">
            <h1>Build Your Dream PC with <span>Smart AI.</span></h1>
            <p>The ultimate platform for PC building and retail management. Experience our AI-powered compatibility checker, real-time stock updates, and secure anti-fraud warranty tracking.</p>
            
            <div class="hero-buttons">
                <a href="register.php" class="btn-primary">
                    Start Building <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <img src="https://images.unsplash.com/photo-1587202372634-32705e3bf49c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Gaming PC Setup">
        </div>
    </section>

    <section class="trending-builds" style="padding: 80px 8%; background: white;">
        <h2 style="font-size: 36px; font-weight: 800; color: #2b3674; margin-bottom: 40px; text-align: center;">Trending Custom Builds</h2>
        
        <div style="display: flex; gap: 30px; justify-content: center; flex-wrap: wrap;">
            
            <div class="build-card">
                <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=500&q=80" alt="Esports Build">
                <div class="build-info">
                    <h4>The Esports Rig</h4>
                    <p class="specs">Ryzen 5 7600X | RTX 4060 | 16GB RAM</p>
                    <div class="build-bottom">
                        <span class="price">₱ 45,000</span>
                        <a href="register.php" class="btn-buy">Build This</a>
                    </div>
                </div>
            </div>

            <div class="build-card">
                <img src="https://images.unsplash.com/photo-1603481586237-775c970b5552?w=500&q=80" alt="Creator Build">
                <div class="build-info">
                    <h4>The Creator Studio</h4>
                    <p class="specs">Intel i7-14700K | RTX 4070 Ti | 32GB RAM</p>
                    <div class="build-bottom">
                        <span class="price">₱ 95,000</span>
                        <a href="register.php" class="btn-buy">Build This</a>
                    </div>
                </div>
            </div>

            <div class="build-card">
                <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=500&q=80" alt="Starter Build">
                <div class="build-info">
                    <h4>The Starter Pack</h4>
                    <p class="specs">Core i5-12400F | RX 7600 | 16GB RAM</p>
                    <div class="build-bottom">
                        <span class="price">₱ 38,000</span>
                        <a href="register.php" class="btn-buy">Build This</a>
                    </div>
                </div>
            </div>

            <div class="build-card">
                <img src="https://images.unsplash.com/photo-1626218174358-7769486c4b79?w=500&q=80" alt="High-End Build">
                <div class="build-info">
                    <h4>The Apex Predator</h4>
                    <p class="specs">Ryzen 9 7950X3D | RTX 4090 | 64GB RAM</p>
                    <div class="build-bottom">
                        <span class="price">₱ 185,000</span>
                        <a href="register.php" class="btn-buy">Build This</a>
                    </div>
                </div>
            </div>

            <div class="build-card">
                <img src="https://images.unsplash.com/photo-1555680202-c86f0e12f086?w=500&q=80" alt="Streamer Build">
                <div class="build-info">
                    <h4>The Streamer Pro</h4>
                    <p class="specs">Ryzen 7 7800X3D | RTX 4070 Super | 32GB RAM</p>
                    <div class="build-bottom">
                        <span class="price">₱ 75,000</span>
                        <a href="register.php" class="btn-buy">Build This</a>
                    </div>
                </div>
            </div>

            <div class="build-card">
                <img src="https://images.unsplash.com/photo-1517059224940-d4af9eec41b7?w=500&q=80" alt="Minimalist Build">
                <div class="build-info">
                    <h4>The Stealth Mini</h4>
                    <p class="specs">Core i5-13600K | RTX 4060 Ti | 32GB RAM</p>
                    <div class="build-bottom">
                        <span class="price">₱ 62,000</span>
                        <a href="register.php" class="btn-buy">Build This</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="brands">
        <p>Powered by the best in the industry</p>
        <div class="brand-logos">
            <span>NVIDIA</span>
            <span>AMD</span>
            <span>INTEL</span>
            <span>ASUS</span>
            <span>MSI</span>
            <span>CORSAIR</span>
        </div>
    </section>

    <section class="how-it-works">
        <h2>How to get your Dream PC</h2>
        <div class="steps-wrapper">
            
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Build & Validate</h3>
                <p>Use our Customer Portal to select your parts. Click the AI Checker to guarantee everything fits perfectly.</p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Instant Quotation</h3>
                <p>Submit your build. Our system instantly checks real-time inventory and generates a formal quotation.</p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Secure Pickup</h3>
                <p>Visit the store to pay the balance. We scan every serial number into your digital receipt for a fraud-proof warranty.</p>
            </div>

        </div>
    </section>

    <section class="stats-section">
        <div class="stat-box">
            <h3>1,200+</h3>
            <p>Custom PCs Built</p>
        </div>
        <div class="stat-box">
            <h3>100%</h3>
            <p>AI Compatibility Accuracy</p>
        </div>
        <div class="stat-box">
            <h3>24/7</h3>
            <p>Real-Time Stock Updates</p>
        </div>
    </section>

    <section class="faq-section">
        <div class="faq-container">
            <h2>Frequently Asked Questions</h2>
            
            <details>
                <summary>How does the AI Compatibility Checker work?</summary>
                <p>Our system uses Google Gemini AI to instantly cross-reference the exact specifications of the CPU, Motherboard, and RAM you selected. It ensures the socket types and chipsets match, preventing you from ordering incompatible parts.</p>
            </details>
            
            <details>
                <summary>How do I claim my 1-Year Warranty?</summary>
                <p>It's entirely digital! We scan the unique physical serial number of every part you buy into our database. You don't need a paper receipt. Just bring the item to our store, and our system will verify your warranty instantly.</p>
            </details>
            
            <details>
                <summary>What happens after I submit a Quotation?</summary>
                <p>Once submitted, our Operations Manager reviews your build. The parts you selected are temporarily reserved in our system to prevent "Ghost Reservations" (someone else buying them). You then visit our store, pay the balance, and pick up your PC.</p>
            </details>
        </div>
    </section>

    <section class="features" id="features">
        <h2>Why Choose PC Project?</h2>
        <div class="feature-grid">
            
            <div class="feature-card">
                <div class="icon-box" style="color: #05cd99;">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <h3>AI Compatibility Checker</h3>
                <p>Never worry about buying parts that don't fit. Our integrated Google Gemini AI automatically verifies your selected CPU, Motherboard, and components before you checkout.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box">
                    <i class="fa-solid fa-barcode"></i>
                </div>
                <h3>Strict Serial Tracking</h3>
                <p>We track every single item by its unique physical barcode. This prevents ghost reservations, ensures stock accuracy, and guarantees you receive authentic products.</p>
            </div>

            <div class="feature-card">
                <div class="icon-box" style="color: #ff5b5b;">
                    <i class="fa-solid fa-shield-check"></i>
                </div>
                <h3>Fraud-Proof Warranty</h3>
                <p>Lost your paper receipt? No problem. Our system instantly validates your 1-year warranty digitally using the exact serial number scanned during your purchase.</p>
            </div>

        </div>
    </section>

    <section class="cta-banner">
        <h2>Ready to build your ultimate setup?</h2>
        <p>Join our platform today to get real-time stock updates, AI part matching, and secure quotations.</p>
        <a href="register.php" class="btn-white">Create a Free Account</a>
    </section>

    <a href="register.php" class="floating-btn" title="Need help building?">
        <i class="fa-solid fa-headset"></i>
    </a>

    <footer>
        <p>&copy; 2026 PC Project. Web-Based Inventory and Sales Management System. All rights reserved.</p>
    </footer>

</body>
</html>