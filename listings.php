<?php
session_start();
require_once 'db.php'; // Unganisho la database

// 1. Kuhesabu vitu vilivyopo kwenye kikapu (Cart Counter)
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cart_count = count($_SESSION['cart']);
}

// 2. Kuvuta batches zote za kuku kutoka kwenye database
try {
    $stmt = $pdo->query("SELECT * FROM chicken_batches WHERE available_quantity > 0 ORDER BY created_at DESC");
    $batches = $stmt->fetchAll();
} catch (PDOException $e) {
    $batches = [];
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orodha ya Kuku Wote - Poultry Market Link</title>
    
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

        /* Responsive Breakpoints kwa Navbar ya Juu */
        @media (max-width: 992px) {
            .nav-links, .nav-actions-desktop {
                display: none !important;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; background-color: #fcfdfd; color: #2c3e50;">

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

        <div style="display: flex; align-items: center; max-width: 280px; width: 100%; position: relative;">
            <input type="text" placeholder="Search chickens, location..." style="width: 100%; padding: 10px 40px 10px 15px; border: 1px solid #d1e2da; border-radius: 6px; background-color: #f1f6f3; font-size: 14px; outline: none;">
            <span style="position: absolute; right: 15px; color: #7f8c8d; cursor: pointer;"> 🔍 </span>
        </div>

        <div class="nav-links" style="display: flex; gap: 20px; align-items: center;">
            <a href="index.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Home</a>
            <a href="listings.php" style="text-decoration: none; color: #0b5133; font-weight: 700; font-size: 15px;">Listings</a>
            <a href="about.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">About</a>
            <a href="contact.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Contact</a>
        </div>

        <div class="nav-actions-desktop" style="display: flex; align-items: center; gap: 15px;">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php $unread_count = $_SESSION['unread_count'] ?? 0; ?>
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
        </a>   <a href="listings.php">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 11-1 9"/>
                <path d="m19 11-4-7"/>
                <path d="M2 11h20"/>
                <path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/>
                <path d="M4.5 15.5h15"/>
                <path d="m5 11 4-7"/>
                <path d="m9 11 1 9"/>
            </svg>
            <span>Products</span>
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
            <a href="notifications.php">🔔 Notifications <?php echo $unread_count_mobile ? "($unread_count_mobile)" : ''; ?></a>
            <a href="cart.php">🛒 Cart <?php echo $cart_count_mobile ? "($cart_count_mobile)" : ''; ?></a>
            <a href="logout.php" style="background-color: #c0392b; margin-top: auto; margin-bottom: 25px; text-align: center; justify-content: center; color: white;">Logout</a>
        <?php else: ?></a>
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
        
        <div style="background-color: #f1f6f3; padding: 30px 5%; border-bottom: 1px solid #e8f0ec; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h1 style="color: #0b5133; margin: 0 0 5px 0; font-size: 28px; font-weight: 700;">Soko la Kuku (All Listings)</h1>
                <p style="color: #666666; margin: 0; font-size: 15px;">Vinjari na uongeze kwenye kikapu mzigo wa kuku unaofaa kwa biashara yako.</p>
            </div>
            
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'farmer'): ?>
                <a href="add_batch.php" style="text-decoration: none; background-color: #0b5133; color: #ffffff; padding: 12px 24px; border-radius: 6px; font-weight: 600; font-size: 15px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px rgba(11,81,51,0.15);">
                    ➕ Weka Kuku Wapya
                </a>
            <?php endif; ?>
        </div>

        <div style="max-width: 1400px; margin: 40px auto; padding: 0 5%; box-sizing: border-box;">
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 25px;">
                
                <?php if (empty($batches)): ?>
                    <div style="grid-column: 1 / -1; background-color: #ffffff; border: 1px solid #d1e2da; padding: 60px; text-align: center; border-radius: 8px;">
                        <span style="font-size: 50px;"> 🐥 </span>
                        <h3 style="color: #0b5133; margin: 15px 0 5px 0;">Hakuna bidhaa sokoni kwa sasa!</h3>
                        <p style="color: #666666; margin: 0;">Wafugaji hawajapandisha mzigo wowote kwa sasa. Tafadhali rudi baadaye.</p>
                    </div>
                <?php else: ?>
                    
                    <?php foreach ($batches as $batch): ?>
                        <?php 
                            $image_src = (!empty($batch['image_url']) && file_exists('images/' . $batch['image_url'])) ? 'images/' . $batch['image_url'] : 'images/breast1.jpeg';
                        ?>
                        <div style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; overflow: hidden; box-shadow: 0 6px 12px rgba(0,0,0,0.02); display: flex; flex-direction: column; transition: 0.3s;">
                            <div style="position: relative;">
                                <img src="<?php echo htmlspecialchars($image_src); ?>" alt="Kuku sokoni" style="width: 100%; height: 180px; object-fit: cover;">
                                <span style="position: absolute; top: 12px; left: 12px; background-color: #0b5133; color: #ffffff; padding: 4px 8px; font-size: 12px; font-weight: 600; border-radius: 4px;">
                                    <?php echo htmlspecialchars($batch['chick_age_weeks']); ?> wiki
                                </span>
                            </div>
               
                            <div style="padding: 20px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; gap: 15px;">
                                <div>
                                    <div style="color: #666666; font-size: 14px; margin-bottom: 12px; display: flex; align-items: center; gap: 4px;">
                                        <span style="color: #1ba365;"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#1F3B73" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                <circle cx="12" cy="10" r="3"/>
            </svg> </span> <?php echo htmlspecialchars($batch['location_region']); ?>
                                    </div>
                   
                                    <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                                        <span style="color: #666666;">Idadi Iliyopo:</span>
                                        <span style="font-weight: 700; color: #0b5133;"><?php echo htmlspecialchars($batch['available_quantity']); ?> Kuku</span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; font-size: 14px;">
                                        <span style="color: #666666;">Bei:</span>
                                        <span style="font-weight: 700; color: #1ba365;">TZS <?php echo number_format($batch['price_per_bird']); ?> / Kuku</span>
                                    </div>
                                </div>

                                <div style="display: flex; flex-direction: column; gap: 8px;">
                                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === 'farmer' && (int)$batch['farmer_id'] === (int)$_SESSION['user_id']): ?>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="edit_batch.php?id=<?php echo $batch['batch_id']; ?>" style="flex: 1; text-decoration: none; text-align: center; background-color: #f1f6f3; color: #0b5133; padding: 10px; border: 1px solid #d1e2da; border-radius: 6px; font-weight: 600; font-size: 13px;">✏️ Edit</a>
                                            
                                            <button type="button" onclick="startDeleteCountdown(this, <?php echo $batch['batch_id']; ?>)" style="flex: 1; background-color: #fdf2f2; color: #c0392b; padding: 10px; border: 1px solid #fde8e8; border-radius: 6px; font-weight: 600; font-size: 13px; cursor: pointer; transition: all 0.2s;">🗑️ Delete</button>
                                        </div>
                                    <?php else: ?>
                                        <?php if (isset($_SESSION['user_id'])): ?>
                                           <a href="cart.php?id=<?php echo $batch['batch_id']; ?>" style="text-decoration: none; text-align: center; background-color: #1ba365; color: #ffffff; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block; box-shadow: 0 4px 6px rgba(27,163,101,0.15);">Add to Cart 🛒</a>
                                        <?php else: ?>
                                            <a href="login.php" style="text-decoration: none; text-align: center; background-color: #0b5133; color: #ffffff; padding: 12px; border-radius: 6px; font-weight: 600; font-size: 14px; display: block;">Add to Cart 🛒</a>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                <?php endif; ?>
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

    function startDeleteCountdown(button, batchId) {
        if (button.getAttribute('data-counting') === 'true') return;
        
        button.setAttribute('data-counting', 'true');
        button.style.backgroundColor = '#c0392b';
        button.style.color = '#ffffff';
        
        let timeLeft = 5;
        button.innerText = `Wait... ${timeLeft}s`;
        
        const interval = setInterval(() => {
            timeLeft--;
            if (timeLeft > 0) {
                button.innerText = `Wait... ${timeLeft}s`;
            } else {
                clearInterval(interval);
                button.innerText = "⚠️ Confirm Delete";
                button.style.backgroundColor = '#e74c3c';
                button.setAttribute('onclick', `executeDelete(${batchId})`);
            }
        }, 1000);
    }

    function executeDelete(batchId) {
        if (confirm("Je, una uhakika unataka kufuta kabisa kuku hawa sokoni?")) {
            window.location.href = `delete_batch.php?id=${batchId}`;
        } else {
            window.location.reload();
        }
    }
    </script>
   <include footer.php>
</body>
</html>