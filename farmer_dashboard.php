<?php
session_start();
require_once 'db.php';

// UKAGUZI WA USALAMA: Hakikisha ameshalogin na ni Mfugaji (OWASP A01)
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'farmer') {
    header('Location: login.php');
    exit;
}

$farmer_id = $_SESSION['user_id'];

// Kuchukua bidhaa/batches zilizowekwa na mfugaji huyu tu kutoka kwenye database
$stmt = $pdo->prepare("SELECT * FROM chicken_batches WHERE farmer_id = ? ORDER BY created_at DESC");
$stmt->execute([$farmer_id]);
$my_batches = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashibodi ya Mfugaji - Poultry Market Link</title>
    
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

        /* ==================== MITINDO YA MAIN CONTENT ==================== */
        .main-content {
            transition: margin-left 0.3s ease;
            box-sizing: border-box;
            width: 100%;
        }
        
        .main-content.shifted {
            margin-left: 250px;
        }

        /* Kulinda jedwali lisivunje muonekano kwenye simu nyembamba */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 768px) {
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
            <div style="display:flex; align-items:center; gap:8px;">
                <img src="logo.jpeg" alt="Poultry Market Link Logo" style="height: 42px; width: auto;">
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
            <span style="font-size: 14px; color: #666666; font-weight: 600;">Mfugaji Dashboard</span>
            <a href="logout.php" style="text-decoration: none; background-color: #e74c3c; color: #ffffff; padding: 8px 16px; border-radius: 6px; font-weight: 600; font-size: 14px;">Logout</a>
        </div>
    </nav>

    <div class="menu" id="sidebarMenu">
        <div class="menu-logo">
            <img src="logo.jpeg" alt="Logo">
            <span>POULTRY MARKET LINK</span>
        </div>
        <div class="menu-divider"></div>
        <a href="index.php">Home</a>
        <a href="listings.php">Listings</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <div class="menu-divider"></div>
        <a href="logout.php" style="color: #ff7675;">Logout</a>
    </div>

    <div class="main-content">
        <main style="padding: 40px 5%; max-width: 1200px; margin: 0 auto; box-sizing: border-box;">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
                <div>
                    <h1 style="color: #0b5133; margin: 0 0 5px 0; font-size: 28px; font-weight: 700;">Kuku Wako Sokoni</h1>
                    <p style="color: #666666; margin: 0; font-size: 15px;">Simamia na uangalie batches za kuku ulizoweka sokoni</p>
                </div>

                <a href="add_batch.php" style="text-decoration: none; background-color: #1ba365; color: #ffffff; padding: 12px 24px; border-radius: 6px; font-weight: 600; font-size: 15px; box-shadow: 0 4px 6px rgba(27,163,101,0.15); display: inline-flex; align-items: center; gap: 8px; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#158451';" onmouseout="this.style.backgroundColor='#1ba365';">
                    <span>➕</span> Weka Kuku Wapya
                </a>
            </div>

            <?php if (empty($my_batches)): ?>
                <div style="background-color: #ffffff; border: 1px solid #d1e2da; border-radius: 8px; padding: 40px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
                    <div style="font-size: 40px; margin-bottom: 15px;">🐔</div>
                    <h3 style="color: #0b5133; margin: 0 0 10px 0;">Hujapandisha kuku yeyote bado!</h3>
                    <p style="color: #666666; margin: 0 0 20px 0; font-size: 14px;">Anza kuuza kwa kubonyeza kitufe kilichopo juu kulia.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive" style="background-color: #ffffff; border: 1px solid #eef2f0; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.02);">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 15px; min-width: 600px;">
                        <thead>
                            <tr style="background-color: #f1f6f3; color: #0b5133; border-bottom: 2px solid #d1e2da;">
                                <th style="padding: 15px 20px; font-weight: 700;">Picha</th>
                                <th style="padding: 15px 20px; font-weight: 700;">Eneo (Location)</th>
                                <th style="padding: 15px 20px; font-weight: 700;">Umri (Wiki)</th>
                                <th style="padding: 15px 20px; font-weight: 700;">Idadi Iliyopo</th>
                                <th style="padding: 15px 20px; font-weight: 700;">Bei ya Kuku</th>
                                <th style="padding: 15px 20px; font-weight: 700;">Tarehe ya Kuweka</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($my_batches as $batch): ?>
                                <tr style="border-bottom: 1px solid #eef2f0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#fcfdfd';" onmouseout="this.style.backgroundColor='transparent';">
                                    <td style="padding: 15px 20px;">
                                        <div style="width: 50px; height: 50px; background-color: #e2ece7; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                            🐥
                                        </div>
                                    </td>
                                    <td style="padding: 15px 20px; font-weight: 600; color: #333333;"><?php echo htmlspecialchars($batch['location_region']); ?></td>
                                    <td style="padding: 15px 20px; color: #555555;"><?php echo htmlspecialchars($batch['chick_age_weeks']); ?> Wiki</td>
                                    <td style="padding: 15px 20px; font-weight: 700; color: #0b5133;"><?php echo htmlspecialchars($batch['available_quantity']); ?> Kuku</td>
                                    <td style="padding: 15px 20px; font-weight: 700; color: #1ba365;">TZS <?php echo number_format($batch['price_per_bird']); ?></td>
                                    <td style="padding: 15px 20px; color: #7f8c8d; font-size: 14px;"><?php echo date('d M Y', strtotime($batch['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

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