<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Kusafisha Data (Sanitization & Validation)
    $full_name = trim(filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS));
    $phone_number = trim(filter_input(INPUT_POST, 'phone_number', FILTER_SANITIZE_SPECIAL_CHARS));
    $password = $_POST['password'] ?? '';
    $user_role = $_POST['user_role'] ?? '';

    // Validations za Regular Expressions
    if (!preg_match('/^[A-Za-z]+(\s+[A-Za-z]+)+$/', $full_name)) {
        $error .= "Weka Angalau Majina Mawili Au Zaidi, Herufi Tu (Mfano: Taison Nelson).<br>";
    }
    if (!preg_match('/^0[67][0-9]{8}$/', $phone_number)) {
        $error .= "Namba Ya Simu Si Sahihi. Tumia Format 06XXXXXXXX au 07XXXXXXXX.<br>";
    }

    if (empty($full_name) || empty($phone_number) || empty($password) || empty($user_role)) {
        $error .= 'Tafadhali jaza nafasi zote!<br>';
    } elseif (!in_array($user_role, ['farmer', 'buyer'])) {
        $error .= 'Aina ya akaunti haitambuliki!<br>';
    }

    // Kama hakuna makosa yoyote, fanya usajili
    if (empty($error)) {
        try {
            // 2. Kuficha Password kiusalama
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            // 3. Kulinda Query dhidi ya SQL Injection
            $stmt = $pdo->prepare("INSERT INTO users (full_name, phone_number, password_hash, user_role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$full_name, $phone_number, $password_hash, $user_role]);

            $success = 'Umesajiliwa kikamilifu! Tafadhali nenda neno "Sign In" chini ili uingie.';
            
            // Kusafisha POST ili fomu isiendelee kuonyesha data baada ya kufanikiwa
            $_POST = array();
            $full_name = $phone_number = '';
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = 'Namba hii ya simu tayari imeshasajiliwa!';
            } else {
                $error = 'Hitilafu imetokea, jaribu tena baadaye.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jisajili - Poultry Market Link</title>
    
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
            <a href="login.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Sign In</a>
            <a href="register.php" style="text-decoration: none; background-color: #0b5133; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 14px;">Register</a>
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
        </a>         <div class="menu-divider"></div>
<a href="login.php" >
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#e6e7eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="8.5" cy="7" r="4"/>
            </svg>
            <span>Login</span>
        </a>         
    </div>

    <div class="main-content">
        <main style="min-height:calc(100vh - 80px); display:flex; justify-content:center; align-items:center; padding: 40px 20px; background-color:#f1f6f3; box-sizing: border-box;">
            <div style="background-color:#ffffff; width:100%; max-width:480px; padding:40px; border-radius:16px; box-shadow:0 20px 60px rgba(11,81,51,0.08); border:1px solid #d1e2da; box-sizing: border-box;">
                
                <div style="text-align:center; margin-bottom:30px;">
                    <div style="font-size:35px; margin-bottom:10px;">🐔</div>
                    <h2 style="color:#0b5133; margin:0 0 10px 0; font-weight:700; font-size:26px;">Fungua Akaunti</h2>
                    <p style="color:#666666; margin:0; font-size:15px; line-height:1.6;">Jiunge na jukwaa la Poultry Market Link leo.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div style="background-color:#fdf2f2; color:#c0392b; padding:14px; border-radius:8px; font-size:14px; font-weight:600; margin-bottom:20px; border:1px solid #fde8e8; text-align:left; line-height: 1.5;">
                        ⚠️ <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div style="background-color:#f3faf7; color:#1ba365; padding:14px; border-radius:8px; font-size:14px; font-weight:600; margin-bottom:20px; border:1px solid #def7ec; text-align:center;">
                        ✅ <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="POST" style="display:flex; flex-direction:column; gap:18px;">
                    <div>
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Jina Kamili</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" pattern="^[A-Za-z]+(\s+[A-Za-z]+)+$" required style="width:100%; padding:13px 15px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                    </div>

                    <div>
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Namba ya Simu</label>
                        <input type="tel" name="phone_number" value="<?php echo htmlspecialchars($_POST['phone_number'] ?? ''); ?>" placeholder="Mfano: 0712345678" pattern="^0[67][0-9]{8}$" maxlength="10" required style="width:100%; padding:13px 15px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                    </div>

                    <div>
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Aina ya Akaunti (Jukumu)</label>
                        <select name="user_role" required style="width:100%; padding:13px 15px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc; color:#333333;">
                            <option value="" disabled <?php echo empty($_POST['user_role']) ? 'selected' : ''; ?>>Chagua jukumu lako...</option>
                            <option value="farmer" <?php echo (($_POST['user_role'] ?? '') === 'farmer') ? 'selected' : ''; ?>>Mfugaji (Nataka Kuuza Kuku)</option>
                            <option value="buyer" <?php echo (($_POST['user_role'] ?? '') === 'buyer') ? 'selected' : ''; ?>>Mnunuzi (Nataka Nunua Kuku)</option>
                        </select>
                    </div>

                    <div>
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Nenosiri (Password)</label>
                        <input type="password" name="password" required style="width:100%; padding:13px 15px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                    </div>

                    <button type="submit" style="width:100%; background-color:#0b5133; color:#ffffff; padding:14px; border:none; border-radius:8px; font-weight:600; font-size:15px; cursor:pointer; margin-top:5px; box-shadow:0 6px 18px rgba(11,81,51,0.18); transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#062d1a';" onmouseout="this.style.backgroundColor='#0b5133';">✅ Create Account</button>
                </form>

                <div style="text-align:center; margin-top:25px; font-size:14px; color:#555555;">
                    Already have an account? <a href="login.php" style="color:#1ba365; text-decoration:none; font-weight:600; transition: color 0.3s;">Sign In</a>
                </div>
            </div>
        </main>
        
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