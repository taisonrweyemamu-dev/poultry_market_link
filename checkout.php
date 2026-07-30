<?php
session_start();
require_once 'db.php'; // Unganisho la database

// OWASP A01: Broken Access Control - Hakikisha mtumiaji amelogin
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Hakikisha kikapu hakipo tupu kabla ya kuendelea
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit;
}

$error_message = '';
$success_message = '';

// Kuhesabu jumla ya sasa ya kikapu
$grand_total = 0;
foreach ($_SESSION['cart'] as $item) {
    $grand_total += $item['price'] * $item['selected_qty'];
}

// SHUGHULIKIA FOMU YA MUAMALA (PROCESS CHECKOUT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Kuchukua data kutoka kwenye fomu
    $district = trim($_POST['district'] ?? '');
    $street_details = trim($_POST['street_details'] ?? '');
    $mobile_network = trim($_POST['mobile_network'] ?? '');
    $transaction_id = strtoupper(trim($_POST['transaction_id'] ?? '')); // OWASP A03: Sanitize/Normalize Input
    $buyer_id = $_SESSION['user_id'];

    if (empty($district) || empty($street_details) || empty($mobile_network) || empty($transaction_id)) {
        $error_message = 'Tafadhali jaza taarifa zote zilizopo kwenye fomu, ikiwemo namba ya muamala.';
    } else {
        // Kuunganisha Wilaya na Mtaa
        $delivery_address = "Wilaya: " . $district . " | Maelezo: " . $street_details;
        
        // Kuunganisha Mtandao na Kumbukumbu ya muamala kwenda kwenye nguzo ya payment_method
        $payment_method = "Mobile Money (" . $mobile_network . ") | TXID: " . $transaction_id;

        try {
            // Anza Transaction ya Database (Data Integrity - OWASP A08)
            $pdo->beginTransaction();

            $total_order_price = 0;
            
            // Tunapitia bidhaa zilizopo kwenye kikapu kuhakiki upya bei kutoka DB
            foreach ($_SESSION['cart'] as $id => $item) {
                $stmt = $pdo->prepare("SELECT price_per_bird, available_quantity FROM chicken_batches WHERE batch_id = ?");
                $stmt->execute([$id]);
                $db_batch = $stmt->fetch();

                if (!$db_batch || $db_batch['available_quantity'] < $item['selected_qty']) {
                    throw new Exception("Samahani, kuku wa mzigo wenye ID " . $id . " hawatoshi au hawapo tena sokoni.");
                }
                
                $total_order_price += $db_batch['price_per_bird'] * $item['selected_qty'];
            }

            // 1. Ingiza kwenye jedwali lako la 'orders'
            $stmt = $pdo->prepare("INSERT INTO orders (buyer_id, total_amount, payment_method, delivery_address, order_status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$buyer_id, $total_order_price, $payment_method, $delivery_address]);
            $order_id = $pdo->lastInsertId();

            // 2. Ingiza bidhaa moja baada ya nyingine kwenye jedwali lako la 'order_details'
            foreach ($_SESSION['cart'] as $id => $item) {
                $stmt = $pdo->prepare("INSERT INTO order_details (order_id, batch_id, quantity_ordered, price_at_purchase) VALUES (?, ?, ?, ?)");
                $stmt->execute([$order_id, $id, $item['selected_qty'], $item['price']]);

                // Punguza idadi ya kuku waliopo sokoni (Update stock)
                $stmt = $pdo->prepare("UPDATE chicken_batches SET available_quantity = available_quantity - ? WHERE batch_id = ?");
                $stmt->execute([$item['selected_qty'], $id]);
            }

            // Kila kitu kiko sawa, hifadhi mabadiliko
            $pdo->commit();

            // Safisha kikapu baada ya oda kukamilika
            unset($_SESSION['cart']);
            
            $success_message = "Oda yako namba #" . $order_id . " imepokelewa kikamilifu! Malipo yako ya " . $mobile_network . " yanafanyiwa uhakiki. Mfugaji atawasiliana nawe hivi punde.";
            
        } catch (Exception $e) {
            // Kama kuna kosa lolote, ghairi mabadiliko (Rollback)
            $pdo->rollBack();
            $error_message = "Kuna tatizo limetokea: " . $e->getMessage();
        }
    }
}

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamilisha Malipo - Poultry Market Link</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #fcfdfd;
            color: #2c3e50;
        }
        
        /* ==================== HAMBURGER SIDEBAR CSS ==================== */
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

        /* ==================== MAIN CONTENT WRAPPER ==================== */
        .main-content {
            transition: margin-left 0.3s ease;
            box-sizing: border-box;
            width: 100%;
        }
        
        .main-content.shifted {
            margin-left: 250px;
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
            <a href="notifications.php">
                <span>🔔</span>
                <span>Notifications<?php echo $unread_count_mobile ? ' (' . $unread_count_mobile . ')' : ''; ?></span>
            </a>
            <a href="cart.php">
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
        <div style="max-width: 1000px; margin: 40px auto; padding: 0 20px; box-sizing: border-box;">
            <h2 style="color: #0b5133; font-weight: 700; margin-bottom: 25px;">Kamilisha Oda Yako (Checkout)</h2>

            <?php if (!empty($error_message)): ?>
                <div style="background-color: #fde8e8; border: 1px solid #f8b4b4; color: #9b1c1c; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500;">
                    ⚠️ <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div style="background-color: #def7ec; border: 1px solid #b3f5d4; color: #03543f; padding: 25px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <span style="font-size: 40px;">🎉</span>
                    <h3 style="margin: 10px 0;">Hongera!</h3>
                    <p style="font-weight: 600; margin: 0 0 20px 0;"><?php echo htmlspecialchars($success_message); ?></p>
                    <a href="my_orders.php" style="text-decoration: none; background-color: #0b5133; color: white; padding: 10px 20px; border-radius: 6px; font-weight: 600;">Angalia Oda Zangu</a>
                </div>
            <?php else: ?>

                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    
                    <div style="flex: 2; min-width: 320px;">
                        <div style="background-color: #ffffff; border: 1px solid #eef2f0; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                            <form action="checkout.php" method="POST">
                                
                                <h3 style="color: #0b5133; margin-top: 0; margin-bottom: 20px; font-size: 18px; border-bottom: 1px solid #eef2f0; padding-bottom: 10px;">1. Mahali pa Kuwasilisha Mzigo (Delivery Info)</h3>
                                
                                <div style="margin-bottom: 20px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Chagua Wilaya:</label>
                                    <select name="district" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background-color: white; outline: none;">
                                        <option value="" disabled selected>-- Chagua Wilaya Iliyopo --</option>
                                        <option value="Ilala">Ilala</option>
                                        <option value="Kigamboni">Kigamboni</option>
                                        <option value="Ubungo">Ubungo</option>
                                        <option value="Temeke">Temeke</option>
                                        <option value="Mbezi">Mbezi</option>
                                    </select>
                                </div>

                                <div style="margin-bottom: 25px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Maelezo ya Ziada (Mtaa gani, Jina la kituo au tukutane wapi):</label>
                                    <textarea name="street_details" rows="3" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 14px; box-sizing: border-box; outline: none; resize: none;" placeholder="Mfano: Mtaa wa Gerezani, karibu na kituo cha mwendokasi au tukutane sokoni..."></textarea>
                                </div>

                                <h3 style="color: #0b5133; margin-bottom: 20px; font-size: 18px; border-bottom: 1px solid #eef2f0; padding-bottom: 10px;">2. Lipia kwa Mtandao wa Simu (Mobile Money)</h3>
                                
                                <div style="background-color: #fcf8e3; border: 1px solid #faebcc; color: #8a6d3b; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; line-height: 1.5;">
                                    <strong>📌 JINSI YA KULIPIA MFUGI:</strong><br>
                                    Tuma kiasi cha jumla kilichoonyeshwa kulia kwenda namba ya Lipa Namba au Simu ifuatayo:<br>
                                    📞 <strong>Lipa Namba (M-Pesa): 556677</strong> (Poultry Market Link)<br>
                                    📞 <strong>Tigo Pesa / Airtel Money: 0712 345 678</strong> (John Mfugaji)
                                </div>

                                <div style="margin-bottom: 20px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Umetumia Mtandao Gani Kulipa?</label>
                                    <select name="mobile_network" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; background-color: white; outline: none;">
                                        <option value="" disabled selected>-- Chagua Mtandao Uliotumia --</option>
                                        <option value="Vodacom M-Pesa">Vodacom M-Pesa</option>
                                        <option value="Tigo Pesa">Tigo Pesa</option>
                                        <option value="Airtel Money">Airtel Money</option>
                                        <option value="Halopesa">Halopesa</option>
                                    </select>
                                </div>

                                <div style="margin-bottom: 30px;">
                                    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Namba ya Kumbukumbu ya Muamala (Transaction ID):</label>
                                    <input type="text" name="transaction_id" required style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; box-sizing: border-box; outline: none;" placeholder="Mfano: SGH765HD88 au O85433221">
                                    <small style="color: #666; display: block; margin-top: 5px;">Weka ile namba ya muamala unayotumiwa kwenye SMS baada ya kutuma pesa.</small>
                                </div>

                                <button type="submit" style="width: 100%; background-color: #0b5133; color: white; border: none; padding: 14px; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 6px rgba(11,81,51,0.15);">Kamilisha Oda Sasa (Place Order) 🚀</button>
                            </form>
                        </div>
                    </div>

                    <div style="flex: 1; min-width: 300px;">
                        <div style="background-color: #f1f6f3; border: 1px solid #d1e2da; padding: 25px; border-radius: 8px; position: sticky; top: 90px;">
                            <h3 style="color: #0b5133; margin: 0 0 15px 0; font-size: 18px; border-bottom: 1px solid #cbd5e1; padding-bottom: 10px;">Muhtasari wa Oda</h3>
                            
                            <div style="display: flex; flex-direction: column; gap: 15px; margin-bottom: 20px;">
                                <?php foreach ($_SESSION['cart'] as $item): ?>
                                    <div style="display: flex; justify-content: space-between; font-size: 14px; border-bottom: 1px dashed #cbd5e1; padding-bottom: 10px;">
                                        <div>
                                            <span style="font-weight: 600; color: #333; display: block;">Kuku (<?php echo htmlspecialchars($item['age']); ?> Wiki)</span>
                                            <small style="color: #666;">Idadi: <?php echo $item['selected_qty']; ?> Kuku</small>
                                        </div>
                                        <span style="font-weight: 600; color: #1ba365;">TZS <?php echo number_format($item['price'] * $item['selected_qty']); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; padding-top: 10px; color: #0b5133;">
                                <span>Jumla Kuu (Total):</span>
                                <span style="color: #1ba365; font-size: 18px;">TZS <?php echo number_format($grand_total); ?></span>
                            </div>
                        </div>
                    </div>

                </div>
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
    <include footer.php>
</body>
</html>