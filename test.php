<?php
session_start();
require_once 'db.php'; // Unganisho la database

// Uhakiki wa Usalama: Kama mtumiaji hajalogin, anarudishwa login.php mara moja
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// 1. ANTHI YA KUONGEZA KITU KWENYE KIKAPU (ADD TO CART)
if (isset($_GET['id'])) {
    $batch_id = (int)$_GET['id']; // Kushughulikia usalama wa ID

    // Hakikisha mzigo upo kwenye database
    $stmt = $pdo->prepare("SELECT * FROM chicken_batches WHERE batch_id = ? AND available_quantity > 0");
    $stmt->execute([$batch_id]);
    $batch = $stmt->fetch();

    if ($batch) {
        // Kama kikapu hakijatengenezwa, tunakitengeneza kama Array
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Kama mzigo tayari upo kwenye kikapu, hatuongezi upya kama product mpya, tunauacha uonekane ule ule 1
        if (!isset($_SESSION['cart'][$batch_id])) {
            $_SESSION['cart'][$batch_id] = [
                'batch_id' => $batch['batch_id'],
                'location' => $batch['location_region'],
                'age' => $batch['chick_age_weeks'],
                'price' => $batch['price_per_bird'],
                'max_qty' => $batch['available_quantity'],
                'image' => $batch['image_url'],
                'selected_qty' => 1 // Tunaanza na kuku mmoja kwa default
            ];
        }
    }
    
    // Mpeleke mtumiaji kwenye ukurasa wa kikapu safi ili kuondoa ID kwenye URL
    header('Location: cart.php');
    exit;
}

// 2. SAKATA LA KUFUTA KITU KWENYE KIKAPU (REMOVE FROM CART)
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['remove_id'])) {
    $remove_id = (int)$_GET['remove_id'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header('Location: cart.php');
    exit;
}

// 3. KUSASISHA IDADI YA KUKU (UPDATE QUANTITY)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $id => $qty) {
            $qty = (int)$qty;
            if (isset($_SESSION['cart'][$id])) {
                // Kuzuia mnunuzi asiongeze kuku wengi kuliko waliopo ghalani/sokoni
                if ($qty > $_SESSION['cart'][$id]['max_qty']) {
                    $_SESSION['cart'][$id]['selected_qty'] = $_SESSION['cart'][$id]['max_qty'];
                } elseif ($qty <= 0) {
                    unset($_SESSION['cart'][$id]); // Kama akiweka 0, inafutika
                } else {
                    $_SESSION['cart'][$id]['selected_qty'] = $qty;
                }
            }
        }
    }
    header('Location: cart.php');
    exit;
}

// Kuhesabu vitu vya kwenye kikapu kwa ajili ya Nav Bar Counter
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kikapu Chako cha Manunuzi - Poultry Market Link</title>
    
    <link rel="stylesheet" href="styles.css">
    <style>
        /* ==================== MITINDO YA HAMBURGER MENU (FIXED) ==================== */
        .menu {
            display: none; 
            flex-direction: column; 
            background-color: #0b5133; 
            color: white; 
            width: 250px;
            padding-top: 70px; /* Nafasi ili isigongane na alama ya X */
            position: fixed;   /* Inagandishwa isiscroll */
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;  /* Scroll ya ndani ya menu pekee */
            z-index: 9999;     /* Inakaa juu ya background ya ukurasa */
            transition: all 0.3s ease;
        }
        
        /* Hapa menu ikifunguka kupitia JavaScript */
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

        /* ==================== MAUDHUI YA MAIN CONTENT ==================== */
        .main-content {
            transition: margin-left 0.3s ease;
            padding: 20px;
            box-sizing: border-box;
        }
        
        /* Hii inasukuma content mbele kwa 250px bila kuifunika */
        .main-content.shifted {
            margin-left: 250px;
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcfdfd; color: #2c3e50;">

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
            <?php $cart_count_mobile = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count_mobile = $_SESSION['unread_count'] ?? 0; ?>
            <a href="notifications.php">
                <span>🔔</span>
                <span>Notifications<?php echo $unread_count_mobile ? ' (' . $unread_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="cart.php" style="background-color: rgba(0,0,0,0.15);">
                <span>🛒</span>
                <span>Cart<?php echo $cart_count_mobile ? ' (' . $cart_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="logout.php" style="background-color: #c0392b; margin-top: auto; margin-bottom: 25px; text-align: center; justify-content: center;">Logout</a>
        <?php else: ?>
            <a href="login.php">Sign In</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>

    <div class="main-content">
        <div style="max-width: 1100px; margin: 40px auto; padding: 0 20px; box-sizing: border-box;">
            <h2 style="color: #0b5133; font-weight: 700; font-size: 26px; margin-bottom: 25px;">🛒 Kikapu Chako cha Manunuzi</h2>

            <?php if (empty($_SESSION['cart'])): ?>
                <div style="background-color: #ffffff; border: 1px solid #d1e2da; padding: 60px 20px; text-align: center; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                    <span style="font-size: 55px;">🛒</span>
                    <h3 style="color: #0b5133; margin: 20px 0 10px 0; font-weight: 700;">Kikapu chako kipo tupu kwa sasa!</h3>
                    <p style="color: #666666; margin: 0 0 25px 0; font-size: 15px;">Hujachagua mzigo wowote wa kuku kutoka sokoni.</p>
                    <a href="listings.php" style="text-decoration: none; background-color: #0b5133; color: #ffffff; padding: 12px 25px; border-radius: 6px; font-weight: 600; font-size: 15px; display: inline-block;">Rudi Sokoni Kuangalia Kuku 🐥</a>
                </div>

            <?php else: ?>
                <form action="cart.php" method="POST">
                    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                        
                        <div style="flex: 2; min-width: 600px;">
                            <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                                
                                <div style="display: flex; background-color: #f8faf9; padding: 15px 20px; border-bottom: 1px solid #eef2f0; font-weight: 600; color: #0b5133; font-size: 14px;">
                                    <div style="flex: 2;">Mzigo wa Kuku</div>
                                    <div style="flex: 1; text-align: center;">Bei (Kila mmoja)</div>
                                    <div style="flex: 1; text-align: center;">Idadi ya Kuku</div>
                                    <div style="flex: 1; text-align: right;">Jumla Ndogo</div>
                                </div>

                                <?php 
                                $grand_total = 0;
                                foreach ($_SESSION['cart'] as $id => $item): 
                                    $subtotal = $item['price'] * $item['selected_qty'];
                                    $grand_total += $subtotal;
                                    $item_img = (!empty($item['image'])) ? 'uploads/' . $item['image'] : 'batch1.png';
                                ?>
                                    <div style="display: flex; align-items: center; padding: 20px; border-bottom: 1px solid #eef2f0; font-size: 15px;">
                                        
                                        <div style="flex: 2; display: flex; gap: 15px; align-items: center;">
                                            <img src="<?php echo htmlspecialchars($item_img); ?>" alt="Kuku" style="width: 70px; height: 70px; border-radius: 6px; object-fit: cover; border: 1px solid #eef2f0;">
                                            <div>
                                                <h4 style="margin: 0 0 5px 0; color: #0b5133; font-size: 16px; font-weight: 700;">Kuku wa Mfano (<?php echo htmlspecialchars($item['age']); ?> Wiki)</h4>
                                                <span style="color: #666666; font-size: 13px; display: block;">📍 Eneo: <?php echo htmlspecialchars($item['location']); ?></span>
                                                <a href="cart.php?action=delete&remove_id=<?php echo $id; ?>" style="color: #e74c3c; text-decoration: none; font-size: 13px; font-weight: 600; margin-top: 5px; display: inline-block;">❌ Ondoa</a>
                                            </div>
                                        </div>

                                        <div style="flex: 1; text-align: center; font-weight: 600; color: #333;">
                                            TZS <?php echo number_format($item['price']); ?>
                                        </div>

                                        <div style="flex: 1; text-align: center;">
                                            <input type="number" name="quantities[<?php echo $id; ?>]" value="<?php echo $item['selected_qty']; ?>" min="1" max="<?php echo $item['max_qty']; ?>" style="width: 70px; padding: 8px; text-align: center; border: 1px solid #cbd5e1; border-radius: 6px; outline: none; font-weight: 600;">
                                            <small style="display:block; color:#999; font-size:11px; margin-top:4px;">Max: <?php echo $item['max_qty']; ?></small>
                                        </div>

                                        <div style="flex: 1; text-align: right; font-weight: 700; color: #1ba365;">
                                            TZS <?php echo number_format($subtotal); ?>
                                        </div>

                                    </div>
                                <?php endforeach; ?>

                            </div>

                            <div style="margin-top: 20px; text-align: left;">
                                <button type="submit" name="update_cart" style="background-color: transparent; border: 1px solid #0b5133; color: #0b5133; padding: 10px 20px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 14px;">🔄 Sasisha Idadi (Update Cart)</button>
                            </div>
                        </div>

                        <div style="flex: 1; min-width: 300px;">
                            <div style="background-color: #f1f6f3; border: 1px solid #d1e2da; border-radius: 8px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                                <h3 style="color: #0b5133; margin: 0 0 20px 0; font-weight: 700; font-size: 18px; border-bottom: 1px solid #cbd5e1; padding-bottom: 10px;">Muhtasari wa Malipo</h3>
                                
                                <div style="display: flex; justify-content: space-between; font-size: 15px; margin-bottom: 12px; color: #555;">
                                    <span>Idadi ya Mizigo:</span>
                                    <span style="font-weight: 600; color: #333;"><?php echo $cart_count; ?> Mzigo</span>
                                </div>

                                <div style="display: flex; justify-content: space-between; font-size: 16px; margin-bottom: 25px; padding-top: 15px; border-top: 1px dashed #cbd5e1;">
                                    <span style="font-weight: 700; color: #0b5133;">Jumla Kuu:</span>
                                    <span style="font-weight: 700; color: #1ba365; font-size: 18px;">TZS <?php echo number_format($grand_total); ?></span>
                                </div>

                                <a href="checkout.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 13px; border-radius: 6px; font-weight: 600; font-size: 15px; display: block; box-shadow: 0 4px 6px rgba(11,81,51,0.15);">Endelea Kulipia (Checkout) 🚀</a>
                                
                                <a href="listings.php" style="text-decoration: none; text-align: center; color: #555; font-size: 13px; display: block; margin-top: 15px; font-weight: 500;">➕ Ongeza kuku wengine</a>
                            </div>
                        </div>

                    </div>
                </form>
            <?php endif; ?>
        </div>
        
        <?php include 'chatboat.php'; ?>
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
</body>
<include src="footer.php">
</html>