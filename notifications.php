<?php
// Anzisha session ili kuweza kujua kama mtu amesajiliwa au amelogin
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kagua kama user amelogin.
if (!isset($_SESSION['user_id']) && !isset($_SESSION['user_logged_in'])) {
    // Kama hajalogin, mfumo unamrudisha kwenye login.php mara moja
    header("Location: login.php");
    exit(); // Inazuia kodi zilizopo chini zisisomwe kabisa
}

// Hapa mbeleni utaunganisha na Database ili kusoma notification halisi
// KWA SASA: Hizi ni notification za mfano (Dummy Data) ili uone muonekano
$notifications = [
    [
        'id' => 1,
        'title' => 'Oda Mpya Imepokelewa 🐔',
        'message' => 'Umepokea oda mpya ya kuku wa broiler 50 kutoka kwa John Maua. Tafadhali thibitisha oda hii.',
        'time' => 'Muda huu',
        'is_read' => false,
        'type' => 'order'
    ],
    [
        'id' => 2,
        'title' => 'Malipo Imethibitishwa 💰',
        'message' => 'Malipo ya TZS 6,500 kwa ajili ya Oda #1042 yamefanikiwa na kukamilika.',
        'time' => 'Dakika 15 zilizopita',
        'is_read' => false,
        'type' => 'payment'
    ],
    [
        'id' => 3,
        'title' => 'Karibu Poultry Market Link 🎉',
        'message' => 'Akaunti yako imethibitishwa kikamilifu. Sasa unaweza kuanza kuuza au kununua kuku kwa urahisi.',
        'time' => 'Jana',
        'is_read' => true,
        'type' => 'system'
    ]
];
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Poultry Market Link</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f8fafc;
            color: #334155;
        }
        
        /* ==================== MITINDO YA HAMBURGER SIDEBAR (FIXED) ==================== */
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

        /* ==================== MAUDHUI YA KATIKATI ==================== */
        .main-content {
            transition: margin-left 0.3s ease;
            box-sizing: border-box;
            width: 100%;
            padding: 20px;
        }
        
        .main-content.shifted {
            margin-left: 250px;
        }

        .noti-wrapper {
            max-width: 650px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .noti-header {
            padding: 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #fff;
        }
        .noti-header h1 {
            font-size: 20px;
            color: #1e293b;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .mark-all-btn {
            background: none;
            border: none;
            color: #0b5133;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .mark-all-btn:hover {
            text-decoration: underline;
        }
        .noti-list {
            list-style: none;
        }
        .noti-item {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            gap: 15px;
            transition: background-color 0.2s ease;
            position: relative;
        }
        .noti-item:hover {
            background-color: #f8fafc;
        }
        .noti-item.unread {
            background-color: #f0fdf4; /* Kijani hafifu */
        }
        .noti-item.unread::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background-color: #1ba365; /* Mstari wa kijani kushoto */
        }
        .noti-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .noti-item.unread .noti-icon {
            background-color: #dcfce7;
        }
        .noti-content {
            flex: 1;
        }
        .noti-title {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .noti-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.4;
            margin-bottom: 8px;
        }
        .noti-time {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 500;
        }
        .empty-state {
            padding: 50px 20px;
            text-align: center;
            color: #94a3b8;
        }
        .empty-state span {
            font-size: 48px;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <nav class="site-nav" style="display:flex; align-items:center; gap:12px; padding: 15px 20px; background:#ffffff; position:sticky; top:0; z-index:10001; border-bottom:1px solid #e8f0ec; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        <button class="hamburger" type="button" aria-label="Toggle menu" onclick="toggleMenu()" style="font-size:24px; cursor:pointer; background:none; border:none; color:#0b5133; padding:8px; display:flex; align-items:center; justify-content:center; position: relative; z-index: 10002;">
            ☰
        </button>

        <div style="display: flex; align-items: center; gap: 8px;">
            <img src="logo.jpeg" alt="Poultry Market Link Logo" style="height: 42px; width: auto;">
            <a href="index.php" style="font-size: 22px; font-weight: 700; color: #0b5133; letter-spacing: -0.5px; text-decoration: none;">Poultry Market Link</a>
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
        <a href="about.php">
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
            <?php 
            $cart_count_mobile = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; 
            $unread_count_mobile = $_SESSION['unread_count'] ?? 0; 
            ?>
            <a href="notifications.php" style="background-color: rgba(0,0,0,0.15);">
                <span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f2f3f5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.268 21a2 2 0 0 0 3.464 0"/>
        <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .738-1.674C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/>
    </svg></span>
                <span>Notifications<?php echo $unread_count_mobile ? ' (' . $unread_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="cart.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="8" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>
                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
            </svg>
            <span>Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</span>
        </a>
            <a href="logout.php" style="background-color: #c0392b; margin-top: auto; margin-bottom: 25px; text-align: center; justify-content: center;">Logout</a>
        <?php else: ?>
            <a href="login.php">Sign In</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>

    <div class="main-content">
        <div class="noti-wrapper" style="margin-top: 20px;">
            <div class="noti-header">
                <h1><span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.268 21a2 2 0 0 0 3.464 0"/>
        <path d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .738-1.674C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326"/>
    </svg></span> Taarifa Zako (Notifications)</h1>
                <button class="mark-all-btn">Soma Zote</button>
            </div>

            <ul class="noti-list">
                <?php if (!empty($notifications)): ?>
                    <?php foreach ($notifications as $noti): ?>
                        <li class="noti-item <?php echo !$noti['is_read'] ? 'unread' : ''; ?>">
                            <div class="noti-icon">
                                <?php 
                                if ($noti['type'] == 'order') echo '📦';
                                elseif ($noti['type'] == 'payment') echo '💳';
                                else echo '📢';
                                ?>
                            </div>
                            <div class="noti-content">
                                <div class="noti-title"><?php echo htmlspecialchars($noti['title']); ?></div>
                                <div class="noti-desc"><?php echo htmlspecialchars($noti['message']); ?></div>
                                <div class="noti-time"><?php echo htmlspecialchars($noti['time']); ?></div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <span>📭</span>
                        <p>Hauna taarifa yoyote kwa sasa.</p>
                    </div>
                <?php endif; ?>
            </ul>
        </div>
        
        <?php include 'chatboat.php'; ?>
    </div> <footer style="background: linear-gradient(135deg, #0b5133 0%, #062d1a 100%); color: #d6e3d7; padding: 60px 5%; border-top: 1px solid rgba(255,255,255,0.1);">
        <div style="max-width: 1100px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 30px; justify-content: space-between;">
            <div style="flex: 1; min-width: 220px;">
                <div style="display:flex; align-items:center; gap:10px; margin-bottom:18px;">
                    <img src="logo.jpeg" alt="Poultry Market Link" style="height: 36px; width: auto; border-radius: 6px; box-shadow: 0 4px 15px rgba(0,0,0,0.12);">
                    <span style="font-size: 18px; font-weight: 700; color: #ffffff;">Poultry Market Link</span>
                </div>
                <p style="margin: 0 0 18px 0; color: #d6e3d7; font-size: 14px; line-height: 1.8;">Tunawapa wafugaji na wanunuzi mfumo wa kuaminika wa biashara ya kuku, kwa bei nafuu na upatikanaji wa haraka.</p>
                <p style="margin: 0; font-size: 13px; color: #c7d3c0;">&copy; <?php echo date('Y'); ?> Poultry Market Link. All rights reserved.</p>
            </div>
            <div style="flex: 1; min-width: 180px;">
                <h3 style="margin-top: 0; margin-bottom: 16px; color: #ffffff; font-size: 16px;">Quick Links</h3>
                <ul style="list-style: none; padding: 0; margin: 0; display: grid; gap: 10px;">
                    <li><a href="index.php" style="color: #d6e3d7; text-decoration: none; font-size: 14px;">Home</a></li>
                    <li><a href="listings.php" style="color: #d6e3d7; text-decoration: none; font-size: 14px;">Listings</a></li>
                    <li><a href="about.php" style="color: #d6e3d7; text-decoration: none; font-size: 14px;">About Us</a></li>
                    <li><a href="contact.php" style="color: #d6e3d7; text-decoration: none; font-size: 14px;">Contact</a></li>
                </ul>
            </div>
            <div style="flex: 1; min-width: 220px;">
                <h3 style="margin-top: 0; margin-bottom: 16px; color: #ffffff; font-size: 16px;">Contact</h3>
                <p style="margin: 0 0 10px 0; color: #d6e3d7; font-size: 14px; line-height: 1.8;">📍 Dar es Salaam, Tanzania</p>
                <p style="margin: 0 0 10px 0; color: #d6e3d7; font-size: 14px; line-height: 1.8;">📞 +255 617 925 930</p>
                <p style="margin: 0; color: #d6e3d7; font-size: 14px; line-height: 1.8;">✉️ info@poultrymarketlink.co.tz</p>
            </div>
        </div>
    </footer>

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
</body>
<include footer.php>
</html>