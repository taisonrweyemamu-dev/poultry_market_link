<?php
session_start();
require_once 'db.php'; // Unganisho la database

// UKAGUZI WA USALAMA: Hakikisha ameshalogin na ni Mfugaji
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'farmer') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';
$batch_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$farmer_id = $_SESSION['user_id'];

if ($batch_id > 0) {
    try {
        // 1. Tafuta picha kwanza ili kuifuta kwenye folda la images/
        $stmt_img = $pdo->prepare("SELECT image_url FROM chicken_batches WHERE batch_id = ? AND farmer_id = ?");
        $stmt_img->execute([$batch_id, $farmer_id]);
        $batch = $stmt_img->fetch();
        
        if ($batch) {
            // Futa picha kwenye folda
            if (!empty($batch['image_url']) && file_exists('images/' . $batch['image_url'])) {
                unlink('images/' . $batch['image_url']);
            }
            
            // 2. Futa taarifa kwenye database
            $stmt_delete = $pdo->prepare("DELETE FROM chicken_batches WHERE batch_id = ? AND farmer_id = ?");
            $stmt_delete->execute([$batch_id, $farmer_id]);
            
            // Leta alert ya mafanikio na kuelekeza soko upya
            echo "<script>
                    alert('Mzigo wa kuku umefutwa kikamilifu sokoni! 🗑️');
                    window.location.href = 'listings.php';
                  </script>";
            exit;
        } else {
            $error = 'Bidhaa hii haijapatikana au hauna mamlaka ya kuifuta!';
        }
    } catch (PDOException $e) {
        $error = 'Hitilafu ya kiufundi imetokea wakati wa kufuta bidhaa.';
    }
} else {
    header('Location: listings.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kufuta Bidhaa - Poultry Market Link</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', Arial, sans-serif; background-color:#f1f6f3; display: flex; flex-direction: column; min-height: 100vh;">

    <!-- UNIFORM NAVIGATION BAR (Kama edit_batch) -->
    <nav style="background-color: #ffffff; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eef2f0; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <div style="display: flex; align-items: center; gap: 8px;">
            <img src="logo.jpeg" alt="Poultry Market Link Logo" style="height: 42px; width: auto;">
            <a href="index.php" style="font-size: 22px; font-weight: 700; color: #0b5133; letter-spacing: -0.5px; text-decoration: none;">Poultry Market Link</a>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 18px; align-items: center; justify-content: center;">
            <a href="index.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Home</a>
            <a href="listings.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Listings</a>
            <a href="about.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">About</a>
            <a href="contact.php" style="text-decoration: none; color: #555555; font-weight: 500; font-size: 15px;">Contact</a>
        </div>
    </nav>

    <!-- MAIN BODY CONTENT (Kama edit_batch lakini kwa ajili ya kuonyesha Error ikitokea) -->
    <div style="display:flex; justify-content:center; align-items:center; flex-grow: 1; padding: 40px 20px;">
        <div style="background-color:#ffffff; padding:40px; border-radius:12px; box-shadow:0 8px 24px rgba(11,81,51,0.06); width:100%; max-width:450px; box-sizing:border-box; border:1px solid #d1e2da; text-align: center;">
            
            <div style="margin-bottom:25px;">
                <h2 style="color:#c0392b; margin:0 0 10px 0; font-weight:700; font-size:24px;">Mfumo wa Ufutaji</h2>
            </div>

            <?php if (!empty($error)): ?>
                <div style="background-color:#fdf2f2; color:#c0392b; padding:15px; border-radius:6px; font-size:14px; font-weight:600; margin-bottom:25px; border:1px solid #fde8e8;">
                     ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <a href="listings.php" style="display:inline-block; width:100%; background-color:#0b5133; color:#ffffff; padding:13px; text-decoration: none; border-radius:6px; font-weight:600; font-size:15px; box-shadow:0 4px 6px rgba(11,81,51,0.15); box-sizing: border-box;"> 📋 Rudi Kwenye Listings</a>
            
        </div>
    </div>

    <!-- UNIFORM FOOTER -->
    <?php include 'footer.php'; ?>

</body>
</html>