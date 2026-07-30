<?php
session_start();
require_once 'db.php'; // Unganisho la database

// OWASP A01: Broken Access Control - Mteja lazima awe amelogin kuona oda zake
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$buyer_id = $_SESSION['user_id'];

try {
    // OWASP A03: SQL Injection Protection - Tunatumia Prepared Statement kusoma oda za mteja huyu TU
    $stmt = $pdo->prepare("SELECT order_id, total_amount, payment_method, delivery_address, order_status, created_at FROM orders WHERE buyer_id = ? ORDER BY created_at DESC");
    $stmt->execute([$buyer_id]);
    $orders = $stmt->fetchAll();
} catch (Exception $e) {
    die("Kuna tatizo la kiufundi limejitokeza.");
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oda Zangu - Poultry Market Link</title>
    
    <link rel="stylesheet" href="styles.css">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcfdfd; color: #2c3e50;">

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
    <div style="max-width: 1000px; margin: 40px auto; padding: 0 20px; box-sizing: border-box;">
        <h2 style="color: #0b5133; font-weight: 700; margin-bottom: 25px;">Historia ya Oda Zangu</h2>

        <?php if (empty($orders)): ?>
            <div style="background-color: #ffffff; border: 1px solid #eef2f0; padding: 40px; text-align: center; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                <span style="font-size: 50px;">📦</span>
                <p style="font-size: 16px; color: #666; margin: 15px 0;">Hujawahi kuweka oda yoyote bado kwenye mfumo wetu.</p>
                <a href="index.php" style="text-decoration: none; background-color: #0b5133; color: white; padding: 10px 20px; border-radius: 6px; font-weight: 600;">Anza Kununua Kuku</a>
            </div>

        <?php else: ?>
            
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php foreach ($orders as $order): 
                    // Kuchagua rangi ya muonekano kulingana na Hali ya Oda
                    $status = $order['order_status'];
                    $bg_color = '#fef9c3'; $text_color = '#713f12'; $status_text = 'Inasubiri Uhakiki'; // pending
                    
                    if ($status === 'completed') {
                        $bg_color = '#dcfce7'; $text_color = '#14532d'; $status_text = 'Imekubaliwa ✔️';
                    } elseif ($status === 'cancelled') {
                        $bg_color = '#fee2e2'; $text_color = '#7f1d1d'; $status_text = 'Imekataliwa ❌';
                    }
                ?>
                    <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.01); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                        
                        <div>
                            <span style="font-size: 14px; color: #666;">Tarehe: <?php echo date('d-m-Y H:i', strtotime($order['created_at'])); ?></span>
                            <h3 style="margin: 5px 0; color: #0b5133;">Oda Namba: #<?php echo $order['order_id']; ?></h3>
                            <p style="margin: 5px 0; font-size: 14px; color: #333;"><strong>Malipo:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                            <p style="margin: 5px 0; font-size: 14px; color: #555;"><strong>Anwani:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?></p>
                        </div>

                        <div style="text-align: right; min-width: 150px;">
                            <span style="font-size: 18px; font-weight: 700; color: #1ba365; display: block; margin-bottom: 10px;">TZS <?php echo number_format($order['total_amount']); ?></span>
                            <span style="display: inline-block; padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; background-color: <?php echo $bg_color; ?>; color: <?php echo $text_color; ?>;">
                                <?php echo $status_text; ?>
                            </span>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>
    </div>
    <?php include 'chatboat.php'; ?>

    <!-- CONSISTENT FOOTER -->
    <?php include 'footer.php'; ?>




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