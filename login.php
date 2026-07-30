<?php
session_start();
require_once 'db.php'; // Unganisho la database

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone_number = trim(filter_input(INPUT_POST, 'phone_number', FILTER_SANITIZE_SPECIAL_CHARS));
    $password = $_POST['password'] ?? '';

    if (empty($phone_number) || empty($password)) {
        $error = 'Tafadhali jaza namba ya simu na password!';
    } elseif (!preg_match('/^0[67][0-9]{8}$/', $phone_number)) {
        // MAREKEBISHO: Kurekebisha error kutoka array kwenda string ya kawaida
        $error = "Namba Ya Simu Si Sahihi. Tumia Format 06XXXXXXXX au 07XXXXXXXX";
    } else {
        // Uhakiki dhidi ya SQL Injection
        $stmt = $pdo->prepare("SELECT * FROM users WHERE phone_number = ?");
        $stmt->execute([$phone_number]);
        $user = $stmt->fetch();

        // Uhakiki wa Password Hash na Session Creation
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['user_role'];

            // MFUMO WA KUELEKEZA (REDIRECT):
            if ($user['user_role'] === 'farmer') {
                header('Location: farmer_dashboard.php');
            } elseif ($user['user_role'] === 'buyer') {
                header('Location: listings.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = 'Namba ya simu au nenosiri si sahihi!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingia - Poultry Market Link</title>
    
    <link rel="stylesheet" href="styles.css">
    <style>
        /* ==================== MITINDO YA HAMBURGER MENU (FIXED) ==================== */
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

        /* ==================== MAUDHUI YA MAIN CONTENT ==================== */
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
<body style="margin:0; padding:0; font-family:'Segoe UI', Arial, sans-serif; background-color:#f1f6f3;">

    <nav class="site-nav" style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 15px; padding: 15px 5%; background-color: #ffffff; border-bottom: 1px solid #eef2f0; box-shadow: 0 2px 4px rgba(0,0,0,0.04); position: sticky; top: 0; z-index: 10001;">
        <button class="hamburger" type="button" aria-label="Toggle menu" onclick="toggleMenu()" style="font-size:24px; cursor:pointer; background:none; border:none; color:#0b5133; padding:8px; display:flex; align-items:center; justify-content:center; position: relative; z-index: 10002;">
            ☰
        </button>
        
        <div class="nav-brand" style="display: flex; align-items: center; gap: 8px;">
            <img src="logo.jpeg" alt="Poultry Market Link Logo" style="height: 42px; width: auto;">
            <a href="index.php" style="font-size: 22px; font-weight: 700; color: #0b5133; letter-spacing: -0.5px; text-decoration: none;">Poultry Market Link</a>
        </div>

        <div class="nav-links" style="display: flex; flex-wrap: wrap; gap: 18px; align-items: center; justify-content: center;">
            <a href="index.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Home</a>
            <a href="listings.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Listings</a>
            <a href="about.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">About</a>
            <a href="contact.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Contact</a>
        </div>

        <div class="nav-actions" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: center; justify-content: flex-end; width: auto;">
            <div style="display: flex; align-items: center; max-width: 280px; width: 240px; position: relative;">
                <input type="text" placeholder="Search chickens, location..." style="width: 100%; padding: 10px 40px 10px 15px; border: 1px solid #d1e2da; border-radius: 6px; background-color: #f1f6f3; font-size: 14px; outline: none;">
                <span style="position: absolute; right: 15px; color: #7f8c8d; cursor: pointer;">🔍</span>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; $unread_count = $_SESSION['unread_count'] ?? 0; ?>
                <a href="notifications.php" style="text-decoration: none; color: #333333; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 5px;">🔔 Notifications<?php echo $unread_count ? ' (' . $unread_count . ')' : ''; ?></a>
                <a href="cart.php" style="text-decoration: none; color: #333333; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 5px;">🛒 Cart<?php echo $cart_count ? ' (' . $cart_count . ')' : ''; ?></a>
                <a href="logout.php" style="text-decoration: none; background-color: #c0392b; color: #ffffff; padding: 10px 18px; border-radius: 6px; font-weight: 600; font-size: 15px;">Logout</a>
            <?php else: ?>
                <a href="login.php" style="text-decoration: none; color: #0b5133; font-weight: 700; font-size: 15px;">Sign In</a>
                <a href="register.php" style="text-decoration: none; background-color: #0b5133; color: #ffffff; padding: 10px 20px; border-radius: 6px; font-weight: 600; font-size: 15px;">Register</a>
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
            <a href="logout.php" style="background-color: #c0392b; margin-top: auto; margin-bottom: 25px; text-align: center; justify-content: center;">Logout</a>
        <?php else: ?>
            <a href="register.php" >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f0f2f7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
            </svg>
            <span>Register</span>
        </a> 
        <?php endif; ?>
    </div>

    <div class="main-content">
        <div style="display:flex; justify-content:center; align-items:center; min-height:calc(100vh - 80px); padding: 40px 20px; box-sizing: border-box;">

            <div style="background-color:#ffffff; padding:40px; border-radius:12px; box-shadow:0 8px 24px rgba(11,81,51,0.06); width:100%; max-width:400px; box-sizing:border-box; border:1px solid #d1e2da;">
            
                <div style="text-align:center; margin-bottom:30px;">
                    <div style="font-size:35px; margin-bottom:10px;">🔒</div>
                    <h2 style="color:#0b5133; margin:0 0 5px 0; font-weight:700; font-size:24px;">Karibu Tena</h2>
                    <p style="color:#666666; margin:0; font-size:14px;">Ingia kwenye akaunti yako ili kuendelea</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div style="background-color:#fdf2f2; color:#c0392b; padding:12px; border-radius:6px; font-size:14px; font-weight:600; margin-bottom:20px; border:1px solid #fde8e8; text-align:center;">
                        ⚠️ <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" style="display:flex; flex-direction:column; gap:18px;">
                    <div>
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Namba ya Simu</label>
                        <input type="tel" name="phone_number" value="<?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>" placeholder="Mfano: 0712345678" pattern="^0[67][0-9]{8}$" maxlength="10" required style="width:100%; padding:13px 15px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                    </div>

                    <div>
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Nenosiri (Password)</label>
                        <input type="password" name="password" required style="width:100%; padding:13px 15px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                    </div>

                    <button type="submit" style="width:100%; background-color:#0b5133; color:#ffffff; padding:13px; border:none; border-radius:6px; font-weight:600; font-size:15px; cursor:pointer; margin-top:5px; box-shadow:0 4px 6px rgba(11,81,51,0.15); transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;" onmouseover="this.style.backgroundColor='#062d1a'; this.style.transform='translateY(-2px)'" onmouseout="this.style.backgroundColor='#0b5133'; this.style.transform='translateY(0)'"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-in-icon lucide-log-in">
    <path d="m10 17 5-5-5-5"/>
    <path d="M15 12H3"/><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
</svg> Sign In</button>
                </form>

                <div style="text-align:center; margin-top:25px; font-size:14px; color:#555555;">
                    Don't have an account? <a href="register.php" style="color:#1ba365; text-decoration:none; font-weight:600; transition: color 0.3s;" onmouseover="this.style.color='#0b5133'" onmouseout="this.style.color='#1ba365'">Create Account</a>
                </div>

            </div>
        </div>

        <?php include 'chatboat.php'; ?>
     <?php include 'footer.php'; ?>
</div>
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