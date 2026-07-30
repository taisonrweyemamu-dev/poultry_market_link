<?php
session_start();
require_once 'db.php';

// SECURITY: Only farmers allowed
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'farmer') {
    header('Location: login.php');
    exit;
}

$error = '';
$image_name = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $farmer_id = $_SESSION['user_id'];
    $location_region = trim(filter_input(INPUT_POST, 'location_region', FILTER_SANITIZE_SPECIAL_CHARS));
    $chick_age_weeks = (int)($_POST['chick_age_weeks'] ?? 0);
    $available_quantity = (int)($_POST['available_quantity'] ?? 0);
    $price_per_bird = (float)($_POST['price_per_bird'] ?? 0);

    if (empty($location_region) || $chick_age_weeks <= 0 || $available_quantity <= 0 || $price_per_bird <= 0) {
        $error = 'Tafadhali jaza taarifa zote kwa usahihi!';
    } else {
        if (isset($_FILES['batch_image']) && $_FILES['batch_image']['error'] === 0) {
            $file_tmp = $_FILES['batch_image']['tmp_name'];
            $original_name = $_FILES['batch_image']['name'];
            $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
            $allowed_extensions = array('jpg','jpeg','png');
            if (in_array($file_ext, $allowed_extensions)) {
                if (!is_dir('images')) mkdir('images', 0775, true);
                $image_name = time() . '_' . uniqid() . '.' . $file_ext;
                move_uploaded_file($file_tmp, 'images/' . $image_name);
            } else {
                $error = 'Aina ya picha hairuhusiwi! Tumia JPG, JPEG au PNG.';
            }
        }

        if (empty($error)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO chicken_batches (farmer_id, location_region, chick_age_weeks, available_quantity, price_per_bird, image_url) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$farmer_id, $location_region, $chick_age_weeks, $available_quantity, $price_per_bird, $image_name]);
                header('Location: listings.php?added=1');
                exit;
            } catch (PDOException $e) {
                $error = 'Hitilafu imetokea, jaribu tena.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Weka Batch - Poultry Market Link</title>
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

        /* ==================== MITINDO YA MAUDHUI MKUU (MAIN CONTENT) ==================== */
        .main-content {
            transition: margin-left 0.3s ease;
            box-sizing: border-box;
            width: 100%;
        }
        
        .main-content.shifted {
            margin-left: 250px;
        }

        /* Mitindo ya Fomu */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 15px;
        }
        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #333333;
        }
        .form-group input {
            width: 100%;
            padding: 11px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
            outline: none;
            font-size: 14px;
            background-color: #f8fafc;
        }

        @media (max-width: 768px) {
            .nav-links, .nav-actions-desktop {
                display: none !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', Arial, sans-serif; background-color:#f1f6f3;">

    <nav class="site-nav" style="display:flex; align-items:center; justify-content: space-between; padding: 15px 5%; background:#ffffff; position:sticky; top:0; z-index:10001; border-bottom:1px solid #e8f0ec; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
        <div style="display: flex; align-items: center; gap: 15px;">
            <button class="hamburger" type="button" aria-label="Toggle menu" onclick="toggleMenu()" style="font-size:24px; cursor:pointer; background:none; border:none; color:#0b5133; padding:8px; display:flex; align-items:center; justify-content:center; position: relative; z-index: 10002;">
                ☰
            </button>
            <div style="display:flex; align-items:center; gap:8px;">
                <img src="logo.jpeg" alt="Logo" style="height:42px; width: auto;">
                <a href="index.php" style="font-size: 22px; font-weight: 700; color: #0b5133; letter-spacing: -0.5px; text-decoration: none;">Poultry Market Link</a>
            </div>
        </div>

        <div class="nav-links" style="display: flex; gap: 20px; align-items: center;">
            <a href="index.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Home</a>
            <a href="listings.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Listings</a>
            <a href="about.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">About</a>
            <a href="contact.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Contact</a>
        </div>

        <div class="nav-actions-desktop" style="display: flex; align-items: center; gap: 15px;">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count = $_SESSION['unread_count'] ?? 0; ?>
                <a href="notifications.php" style="text-decoration: none; color: #333333; font-weight: 600; font-size: 15px;">🔔 <?php echo $unread_count ? "($unread_count)" : ''; ?></a>
                <a href="cart.php" style="text-decoration: none; color: #333333; font-weight: 600; font-size: 15px;">🛒 <?php echo $cart_count ? "($cart_count)" : ''; ?></a>
                <a href="logout.php" style="text-decoration: none; background-color: #c0392b; color: #ffffff; padding: 8px 15px; border-radius: 6px; font-weight: 600; font-size: 14px;">Logout</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="menu" id="sidebarMenu">
        <div class="menu-logo"><img src="logo.jpeg" alt="Logo"><span>POULTRY MARKET LINK</span></div>
        <div class="menu-divider"></div>
        <a href="index.php">Home</a>
        <a href="listings.php">Listings</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php $cart_count_mobile = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count_mobile = $_SESSION['unread_count'] ?? 0; ?>
            <a href="notifications.php">Notifications<?php echo $unread_count_mobile ? ' (' . $unread_count_mobile . ')' : ''; ?></a>
            <a href="cart.php">Cart<?php echo $cart_count_mobile ? ' (' . $cart_count_mobile . ')' : ''; ?></a>
            <a href="logout.php" style="background-color: #c0392b; margin-top: auto; margin-bottom: 25px; text-align: center; justify-content: center; font-weight: bold; color: white;">Logout</a>
        <?php endif; ?>
    </div>

    <div class="main-content">
        <div style="display:flex; justify-content:center; align-items:center; min-height:calc(100vh - 80px); padding: 40px 20px; box-sizing: border-box;">
            
            <div style="background-color:#ffffff; padding:40px; border-radius:12px; box-shadow:0 8px 24px rgba(11,81,51,0.06); width:100%; max-width:500px; box-sizing:border-box; border:1px solid #d1e2da;">
                
                <h2 style="color:#0b5133; margin:0 0 20px 0; font-weight:700; font-size:24px; text-align:center;">Weka Batch Mpya</h2>
                
                <?php if (!empty($error)): ?>
                    <div style="background:#fde8e8; color:#9b1c1c; padding:12px; border-radius:6px; margin-bottom:20px; text-align:center; font-weight:600; font-size:14px; border:1px solid #fde8e8;">
                        ⚠️ <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="add_batch.php" method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:8px;">
                    
                    <div class="form-group">
                        <label>Region / Eneo</label>
                        <input type="text" name="location_region" placeholder="Mfano: Dar es Salaam, Pwani..." required>
                    </div>

                    <div class="form-group">
                        <label>Umri wa Kuku (Wiki)</label>
                        <input type="number" name="chick_age_weeks" min="1" placeholder="Mfano: 4" required>
                    </div>

                    <div class="form-group">
                        <label>Idadi ya Kuku</label>
                        <input type="number" name="available_quantity" min="1" placeholder="Mfano: 500" required>
                    </div>

                    <div class="form-group">
                        <label>Bei kwa Kuku (TZS)</label>
                        <input type="number" name="price_per_bird" min="1" placeholder="Mfano: 7000" required>
                    </div>

                    <div class="form-group">
                        <label>Picha ya Kuku</label>
                        <input type="file" name="batch_image" accept="image/*" style="background:none; border:none; padding:5px 0;">
                    </div>

                    <button type="submit" style="width:100%; background-color:#0b5133; color:#ffffff; padding:13px; border:none; border-radius:6px; font-weight:600; font-size:15px; cursor:pointer; margin-top:15px; box-shadow:0 4px 6px rgba(11,81,51,0.15); transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#062d1a'; this.style.transform='translateY(-2px)'" onmouseout="this.style.backgroundColor='#0b5133'; this.style.transform='translateY(0)'">
                        📢 Publish Now
                    </button>
                </form>
            </div>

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
            if (button) { button.innerHTML = "☰"; button.style.color = "#0b5133"; }
        } else {
            menu.classList.add('open');
            if (content) content.classList.add('shifted');
            if (button) { button.innerHTML = "✖"; button.style.color = "#ffffff"; }
        }
    }
    </script>
    <include footer.php>
</body>
</html>