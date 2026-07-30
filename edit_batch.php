<?php
session_start();
require_once 'db.php';

// UKAGUZI WA USALAMA: Hakikisha ameshalogin na ni Mfugaji
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'farmer') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';
$batch_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$farmer_id = $_SESSION['user_id'];

// 1. Vuta taarifa zilizopo za bidhaa hii ili kuziweka kwenye fomu
try {
    $stmt = $pdo->prepare("SELECT * FROM chicken_batches WHERE batch_id = ? AND farmer_id = ?");
    $stmt->execute([$batch_id, $farmer_id]);
    $batch = $stmt->fetch();

    if (!$batch) {
        // Ikiwa bidhaa haipo au si mali ya mfugaji huyu
        header('Location: listings.php');
        exit;
    }
} catch (PDOException $e) {
    $error = 'Hitilafu imetokea wakati wa kuvuta data.';
}

// 2. Shughulikia fomu ikitumwa (Mfugaji akibonyeza Update Now)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $location_region = trim(filter_input(INPUT_POST, 'location_region', FILTER_SANITIZE_SPECIAL_CHARS));
    $chick_age_weeks = (int)($_POST['chick_age_weeks'] ?? 0);
    $available_quantity = (int)($_POST['available_quantity'] ?? 0);
    $price_per_bird = (float)($_POST['price_per_bird'] ?? 0);
    $image_name = $batch['image_url']; // Bakiza jina la zamani kwa usalama

    if (empty($location_region) || $chick_age_weeks <= 0 || $available_quantity <= 0 || $price_per_bird <= 0) {
        $error = 'Tafadhali jaza taarifa zote kwa usahihi!';
    } else {
        
        // Shughulikia picha mpya ikiwa imepandishwa
        if (isset($_FILES['batch_image']) && $_FILES['batch_image']['error'] === 0) {
            $file_tmp = $_FILES['batch_image']['tmp_name'];
            $original_name = $_FILES['batch_image']['name'];
            $file_ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png");

            if (in_array($file_ext, $allowed_extensions)) {
                if (!is_dir('images')) {
                    mkdir('images', 0775, true);
                }
                // Futa picha ya zamani kwenye folder kama ipo ili isijaze nafasi
                if (!empty($batch['image_url']) && file_exists('images/' . $batch['image_url'])) {
                    unlink('images/' . $batch['image_url']);
                }
                $image_name = time() . '_' . uniqid() . '.' . $file_ext;
                move_uploaded_file($file_tmp, "images/" . $image_name);
            } else {
                $error = 'Aina ya picha hairuhusiwi! Tumia JPG, JPEG au PNG.';
            }
        }

        if (empty($error)) {
            try {
                // Sasisha taarifa kwenye database
                $update_stmt = $pdo->prepare("UPDATE chicken_batches SET location_region = ?, chick_age_weeks = ?, available_quantity = ?, price_per_bird = ?, image_url = ? WHERE batch_id = ? AND farmer_id = ?");
                $update_stmt->execute([$location_region, $chick_age_weeks, $available_quantity, $price_per_bird, $image_name, $batch_id, $farmer_id]);
                
                echo "<script>
                        alert('Marekebisho yamehifadhiwa kikamilifu! 🎉');
                        window.location.href = 'listings.php';
                      </script>";
                exit;
            } catch (PDOException $e) {
                $error = 'Hitilafu imetokea wakati wa kusasisha data.';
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
    <title>Hariri Kuku Wako - Poultry Market Link</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI', Arial, sans-serif; background-color:#f1f6f3;">
    <nav>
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

    <div style="display:flex; justify-content:center; align-items:center; min-height:calc(100vh - 80px); padding: 40px 20px;">
        <div style="background-color:#ffffff; padding:40px; border-radius:12px; box-shadow:0 8px 24px rgba(11,81,51,0.06); width:100%; max-width:450px; box-sizing:border-box; border:1px solid #d1e2da;">
            <div style="margin-bottom:25px;">
                <a href="listings.php" style="color:#1ba365; text-decoration:none; font-weight:600; font-size:14px; display:inline-flex; align-items:center; gap:5px;"> 📋 Back to Listings</a>
                <h2 style="color:#0b5133; margin:15px 0 5px 0; font-weight:700; font-size:24px;">Edit Batch Info</h2>
                <p style="color:#666666; margin:0; font-size:14px;">Badili taarifa za kuku wako waliopo sokoni</p>
            </div>

            <?php if (!empty($error)): ?>
                <div style="background-color:#fdf2f2; color:#c0392b; padding:12px; border-radius:6px; font-size:14px; font-weight:600; margin-bottom:20px; border:1px solid #fde8e8; text-align:center;">
                     ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="edit_batch.php?id=<?php echo $batch_id; ?>" method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:16px;">
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Mkoa/Eneo Ulipo (Location)</label>
                    <input type="text" name="location_region" value="<?php echo htmlspecialchars($batch['location_region']); ?>" required style="width:100%; padding:11px 15px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                </div>
                <div style="display:flex; gap:15px;">
                    <div style="flex:1;">
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Umri (Wiki)</label>
                        <input type="number" name="chick_age_weeks" value="<?php echo htmlspecialchars($batch['chick_age_weeks']); ?>" min="1" required style="width:100%; padding:11px 15px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                    </div>
                    <div style="flex:1;">
                        <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Idadi (Birds)</label>
                        <input type="number" name="available_quantity" value="<?php echo htmlspecialchars($batch['available_quantity']); ?>" min="1" required style="width:100%; padding:11px 15px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                    </div>
                </div>
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Bei kwa kila Kuku (TZS)</label>
                    <input type="number" name="price_per_bird" value="<?php echo htmlspecialchars($batch['price_per_bird']); ?>" min="1" required style="width:100%; padding:11px 15px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                </div>
                <div>
                    <label style="display:block; margin-bottom:6px; font-size:14px; font-weight:600; color:#333333;">Picha Ya Kuku (Weka tu ukitaka kubadili)</label>
                    <input type="file" name="batch_image" accept="image/*" style="width:100%; padding:11px 15px; border:1px solid #cbd5e1; border-radius:6px; box-sizing:border-box; outline:none; font-size:14px; background-color:#f8fafc;">
                </div>
                <button type="submit" style="width:100%; background-color:#0b5133; color:#ffffff; padding:13px; border:none; border-radius:6px; font-weight:600; font-size:15px; cursor:pointer; margin-top:5px; box-shadow:0 4px 6px rgba(11,81,51,0.15);"> 💾 Save Changes</button>
            </form>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>