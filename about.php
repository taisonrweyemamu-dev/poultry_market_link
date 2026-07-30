<?php
session_start();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuhusu Sisi - Poultry Market Link</title>
    
    <link rel="stylesheet" href="styles.css">
    <style>
        /* ==================== MITINDO YA SIDEBAR HAMBURGER MENU ==================== */
        .menu {
            display: none; 
            flex-direction: column; 
            background-color: #0b5133; 
            color: white; 
            width: 250px;
            padding-top: 70px; 
            position: fixed;   
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;  
            z-index: 9999;     
            transition: all 0.3s ease;
        }
        
        .menu.open {
            display: flex;
        }

        .menu-logo {
            display: flex;
            align-items: center;
            padding: 10px 20px;
        }
        .menu-logo img {
            width: 50px;
            height: 50px;
            margin-right: 10px;
            border-radius: 4px;
        }
        .menu-logo span {
            font-weight: bold;
            font-size: 13px;
        }

        .menu-divider {
            height: 1px;
            background-color: rgba(255,255,255,0.1);
            margin: 10px 20px;
        }

        .menu a {
            padding: 15px 20px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: background 0.2s;
        }
        .menu a:hover {
            background-color: rgba(0,0,0,0.3);
        }
        .menu svg {
            color: white;
        }

        /* ==================== MITINDO YA MAUDHUI MKUU (MAIN CONTENT) ==================== */
        .main-content {
            transition: margin-left 0.3s ease;
            box-sizing: border-box;
            width: 100%;
        }
        
        .main-content.shifted {
            margin-left: 250px;
        }

        /* Kuficha au kuonyesha links kulingana na kioo cha kifaa */
        @media (max-width: 768px) {
            .nav-links, .nav-actions-desktop {
                display: none !important;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcfdfd; color: #2c3e50; line-height: 1.6;">

    <nav class="site-nav" style="display:flex; align-items:center; justify-content: space-between; padding: 15px 5%; background:#ffffff; position:sticky; top:0; z-index:10001; border-bottom:1px solid #e8f0ec; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        
        <div style="display: flex; align-items: center; gap: 15px;">
            <button class="hamburger" type="button" aria-label="Toggle menu" onclick="toggleMenu()" style="font-size:24px; cursor:pointer; background:none; border:none; color:#0b5133; padding:8px; display:flex; align-items:center; justify-content:center; position: relative; z-index: 10002;">
                ☰
            </button>

            <div style="display: flex; align-items: center; gap: 8px;">
                <img src="logo.jpeg" alt="Poultry Market Link Logo" style="height: 42px; width: auto;">
                <a href="index.php" style="font-size: 22px; font-weight: 700; color: #0b5133; letter-spacing: -0.5px; text-decoration: none;">Poultry Market Link</a>
            </div>
        </div>

        <div class="nav-links" style="display: flex; gap: 20px; align-items: center;">
            <a href="index.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Home</a>
            <a href="listings.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Listings</a>
            <a href="about.php" style="text-decoration: none; color: #0b5133; font-weight: 700; font-size: 15px;">About</a>
            <a href="contact.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Contact</a>
        </div>

        <div class="nav-actions-desktop" style="display: flex; align-items: center; gap: 15px;">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count = $_SESSION['unread_count'] ?? 0; ?>
                <a href="notifications.php" style="text-decoration: none; color: #333333; font-weight: 600; font-size: 15px;">🔔 <?php echo $unread_count ? "($unread_count)" : ''; ?></a>
                <a href="cart.php" style="text-decoration: none; color: #333333; font-weight: 600; font-size: 15px;">🛒 <?php echo $cart_count ? "($cart_count)" : ''; ?></a>
                <a href="logout.php" style="text-decoration: none; background-color: #c0392b; color: #ffffff; padding: 8px 15px; border-radius: 6px; font-weight: 600; font-size: 14px;">Logout</a>
            <?php else: ?>
                <a href="login.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Sign In</a>
                <a href="register.php" style="text-decoration: none; background-color: #0b5133; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 14px;">Register</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="menu" id="sidebarMenu">
        <div class="menu-logo">
            <img src="logo.jpeg" alt="Logo">
            <span>POULTRY MARKET LINK</span>
        </div>
        <div class="menu-divider"></div>
        
        <a href="index.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/>
                <path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            </svg>
            <span>Home</span>
        </a>
        <a href="listings.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 11-1 9"/>
                <path d="m19 11-4-7"/>
                <path d="M2 11h20"/>
                <path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/>
                <path d="M4.5 15.5h15"/>
                <path d="m5 11 4-7"/>
                <path d="m9 11 1 9"/>
            </svg>
            <span>Listings</span>
        </a>
        <a href="about.php" style="background-color: rgba(0,0,0,0.15);">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4"/>
                <path d="M12 8h.01"/>
            </svg>
            <span>About</span>
        </a>
        <a href="contact.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>
            </svg>
            <span>Contact</span>
        </a>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php $cart_count_mobile = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count_mobile = $_SESSION['unread_count'] ?? 0; ?>
            <a href="notifications.php"><span>🔔</span> <span>Notifications (<?php echo $unread_count_mobile; ?>)</span></a>
            <a href="cart.php"><span>🛒</span> <span>Cart (<?php echo $cart_count_mobile; ?>)</span></a>
            <a href="logout.php" style="background-color: #c0392b; margin-top: auto; margin-bottom: 25px; text-align: center; justify-content: center;">Logout</a>
        <?php else: ?>
<a href="login.php" >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#e6e7eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
            </svg>
            <span>Login</span>
        </a>             
<a href="register.php" >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f0f2f7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
            </svg>
            <span>Register</span>
        </a>        <?php endif; ?>
    </div>

    <div class="main-content">

        <div style="background: linear-gradient(135deg, #0b5133 0%, #1ba365 100%); color: white; padding: 80px 20px; text-align: center;">
            <h1 style="margin: 0; font-size: 38px; font-weight: 800; letter-spacing: -1px;">Tunarahisisha Biashara ya Kuku Tanzania</h1>
            <p style="font-size: 18px; max-width: 600px; margin: 15px auto 0 auto; opacity: 0.9;">Daraja la kidijitali linalowaunganisha wafugaji wa kuku wa ndani moja kwa moja na walaji na wanunuzi sokoni.</p>
        </div>

        <div style="max-width: 1100px; margin: 60px auto; padding: 0 20px; box-sizing: border-box;">
            
            <div style="display: flex; gap: 40px; flex-wrap: wrap; margin-bottom: 60px;">
                <div style="flex: 1; min-width: 300px; background-color: #ffffff; padding: 35px; border-radius: 12px; border: 1px solid #eef2f0; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <span style="font-size: 40px;">🎯</span>
                    <h2 style="color: #0b5133; margin: 15px 0 10px 0;">Dira Yetu (Our Vision)</h2>
                    <p style="color: #555; margin: 0;">Kuwa jukwaa kubwa na la kuaminika zaidi Afrika Mashariki linaloongoza kwa kuwasaidia wafugaji wadogo na wakati kupata soko la uhakika kwa kutumia teknolojia rahisi.</p>
                </div>
                <div style="flex: 1; min-width: 300px; background-color: #ffffff; padding: 35px; border-radius: 12px; border: 1px solid #eef2f0; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <span style="font-size: 40px;">🚀</span>
                    <h2 style="color: #0b5133; margin: 15px 0 10px 0;">Dhima Yetu (Our Mission)</h2>
                    <p style="color: #555; margin: 0;">Kuondoa mawakala wanaonyonya wafugaji, kushusha gharama za utafutaji soko, na kuhakikisha walaji wanapata kuku walio bora, salama na kwa bei ya ushindani bila usumbufu.</p>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #eef2f0; margin: 50px 0;">

            <h2 style="text-align: center; color: #0b5133; font-size: 28px; margin-bottom: 40px;">Kwa Nini Poultry Market Link?</h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                <div style="text-align: center; padding: 20px;">
                    <div style="width: 60px; height: 60px; background-color: #e6f6ee; color: #0b5133; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; font-size: 24px; font-weight: bold;">1</div>
                    <h4 style="margin: 0 0 10px 0; font-size: 18px; color: #2c3e50;">Hakuna Madalali</h4>
                    <p style="margin: 0; font-size: 14px; color: #666;">Unanunua moja kwa moja kutoka kwenye banda la mfugaji, jambo linalofanya bei kuwa nafuu sana.</p>
                </div>
                <div style="text-align: center; padding: 20px;">
                    <div style="width: 60px; height: 60px; background-color: #e6f6ee; color: #0b5133; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; font-size: 24px; font-weight: bold;">2</div>
                    <h4 style="margin: 0 0 10px 0; font-size: 18px; color: #2c3e50;">Uhakiki wa Ubora</h4>
                    <p style="margin: 0; font-size: 14px; color: #666;">Kila mzigo (batch) unaowekwa hapa una maelezo ya wazi ya umri (wiki) na afya ya kuku husika.</p>
                </div>
                <div style="text-align: center; padding: 20px;">
                    <div style="width: 60px; height: 60px; background-color: #e6f6ee; color: #0b5133; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px auto; font-size: 24px; font-weight: bold;">3</div>
                    <h4 style="margin: 0 0 10px 0; font-size: 18px; color: #2c3e50;">Malipo Salama</h4>
                    <p style="margin: 0; font-size: 14px; color: #666;">Kila muamala unarekodiwa kwa namba maalum ili kulinda maslahi ya mnunuzi na mfugaji kwa pamoja.</p>
                </div>
            </div>

        </div> <?php include 'chatboat.php'; ?>
    </div> <?php include 'footer.php'; ?>

    <script>
    function toggleMenu() {
        const menu = document.querySelector('.menu');
        const content = document.querySelector('.main-content');
        const button = document.querySelector('.hamburger');
        const isOpen = menu.classList.contains('open');

        if (isOpen) {
            menu.classList.remove('open');
            if (content) content.classList.remove('shifted');
            if (button) {
                button.innerHTML = "☰";
                button.style.color = "#0b5133";
            }
        } else {
            menu.classList.add('open');
            if (content) content.classList.add('shifted');
            if (button) {
                button.innerHTML = "✖";
                button.style.color = "#ffffff";
            }
        }
    }
    </script>
    <include footer.php>
</body>
</html>