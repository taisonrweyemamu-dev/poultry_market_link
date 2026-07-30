<?php
session_start();

$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // OWASP A03: Cross-Site Scripting (XSS) Protection kupitia htmlspecialchars na trim
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    if (empty($name) || empty($email) || empty($message)) {
        $error_msg = "Tafadhali jaza nafasi zote ili utume ujumbe wako.";
    } else {
        // Hapa unaweza kuhifadhi ujumbe kwenye Database yako au kutuma kwa Email
        // Kwa sasa tunaonyesha ujumbe wa mafanikio
        $success_msg = "Asante " . $name . ", ujumbe wako umepokelewa kwa usalama! Tutajibu hivi punde.";
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wasiliana Nasi - Poultry Market Link</title>
    
    <link rel="stylesheet" href="styles.css">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcfdfd; color: #2c3e50; line-height: 1.6;">

    <!-- TOP NAVIGATION BAR -->
    <nav class="site-nav" style="display:flex; align-items:center; gap:12px; padding: 15px 20px; background:#ffffff; position:sticky; top:0; z-index:10001; border-bottom:1px solid #e8f0ec; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        <button class="hamburger" type="button" aria-label="Toggle menu" onclick="toggleMenu()" style="font-size:24px; cursor:pointer; background:none; border:none; color:#0b5133; padding:8px; display:flex; align-items:center; justify-content:center;">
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
            <?php $cart_count_mobile = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count_mobile = $_SESSION['unread_count'] ?? 0; ?>
            <a href="notifications.php">
                <span>🔔</span>
                <span>Notifications<?php echo $unread_count_mobile ? ' (' . $unread_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="cart.php">
                <span>🛒</span>
                <span>Cart<?php echo $cart_count_mobile ? ' (' . $cart_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Sign In</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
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
            <?php $cart_count_mobile = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count_mobile = $_SESSION['unread_count'] ?? 0; ?>
            <a href="notifications.php">
                <span>🔔</span>
                <span>Notifications<?php echo $unread_count_mobile ? ' (' . $unread_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="cart.php">
                <span>🛒</span>
                <span>Cart<?php echo $cart_count_mobile ? ' (' . $cart_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Sign In</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
<div class="main-content">



    <!-- MAIN CONTAINER -->
    <div style="max-width: 1100px; margin: 50px auto; padding: 0 20px; box-sizing: border-box;">
        
        <div style="text-align: center; margin-bottom: 50px;">
            <h1 style="color: #0b5133; font-size: 36px; font-weight: 800; margin: 0 0 10px 0;">Wasiliana Nasi</h1>
            <p style="color: #666; font-size: 16px; margin: 0;">Je, una swali, maoni, au unahitaji msaada wowote? Timu yetu ipo tayari kukusaidia.</p>
        </div>


        <?php if(!empty($error_msg)): ?>
            <div style="background-color: #fde8e8; border: 1px solid #f8b4b4; color: #9b1c1c; padding: 15px; border-radius: 6px; margin-bottom: 30px; font-weight: 500;">
                ⚠️ <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($success_msg)): ?>
            <div style="background-color: #def7ec; border: 1px solid #b3f5d4; color: #03543f; padding: 15px; border-radius: 6px; margin-bottom: 30px; font-weight: 500;">
                ✅ <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>

        <div style="display: flex; gap: 50px; flex-wrap: wrap;">
            
            <!-- UPANDE WA TAARIFA ZA OFISI -->
            <div style="flex: 1; min-width: 300px;">
                <h3 style="color: #0b5133; font-size: 22px; margin-top: 0; margin-bottom: 25px;">Taarifa Zetu za Mawasiliano</h3>
                
                <div style="display: flex; flex-direction: column; gap: 25px;">
                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="font-size: 24px;">📍</span>
                        <div>
                            <strong style="display: block; color: #2c3e50;">Ofisi Zetu zilizopo</strong>
                            <span style="color: #666; font-size: 15px;">Mlimani Tower, Ghorofa ya 4, Sam Nujoma Road, Dar es Salaam, Tanzania.</span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="font-size: 24px;">📞</span>
                        <div>
                            <strong style="display: block; color: #2c3e50;">Piga Simu / WhatsApp</strong>
                            <span style="color: #666; font-size: 15px;">+255 617 925 930<br>+255 624 225 930</span>
                        </div>
                    </div>

                    <div style="display: flex; gap: 15px; align-items: flex-start;">
                        <span style="font-size: 24px;">✉️</span>
                        <div>
                            <strong style="display: block; color: #2c3e50;">Barua Pepe (Email)</strong>
                            <span style="color: #666; font-size: 15px;">info@poultrymarketlink.co.tz<br>support@poultrymarketlink.co.tz</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- UPANDE WA FOMU YA KULETA UJUMBE -->
            <div style="flex: 1.5; min-width: 350px;">
                <div style="background-color: #ffffff; border: 1px solid #eef2f0; padding: 35px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                    <h3 style="color: #0b5133; margin-top: 0; margin-bottom: 20px; font-size: 20px;">Tuandikie Ujumbe wa Moja kwa Moja</h3>
                    
                    <form action="contact.php" method="POST">
                        <div style="margin-bottom: 18px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px;">Jina Lako Kamili:</label>
                            <input type="text" name="name" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box; outline: none;">
                        </div>

                        <div style="margin-bottom: 18px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px;">Barua Pepe (Email Address):</label>
                            <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box; outline: none;">
                        </div>

                        <div style="margin-bottom: 25px;">
                            <label style="display: block; font-weight: 600; margin-bottom: 6px; font-size: 14px;">Ujumbe Wako:</label>
                            <textarea name="message" rows="5" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 14px; box-sizing: border-box; outline: none; resize: none;" placeholder="Andika hapa maswali au maoni yako..."></textarea>
                        </div>

                        <button type="submit" style="width: 100%; background-color: #0b5133; color: white; border: none; padding: 14px; border-radius: 6px; font-size: 15px; font-weight: 600; cursor: pointer; transition: 0.2s; box-shadow: 0 4px 12px rgba(11,81,51,0.15);">Tuma Ujumbe Sasa ✉️</button>
                    </form>
                </div>
            </div>

        </div>

    </div>
    </div>
    <?php include 'chatboat.php'; ?>

    <!-- FOOTER -->
    <footer style="background: linear-gradient(135deg, #0b5133 0%, #062d1a 100%); color: #d6e3d7; padding: 60px 5%; border-top: 1px solid rgba(255,255,255,0.1);">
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
</html>