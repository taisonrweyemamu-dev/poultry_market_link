<?php
// 1. Hakikisha session imewashwa salama
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Mtu akibonyeza kubadili lugha, badili session TU basi.
if (isset($_GET['lang'])) {
    $selected_lang = $_GET['lang'];
    if ($selected_lang === 'en' || $selected_lang === 'sw') {
        $_SESSION['lang'] = $selected_lang;
    }
}

// 3. Kama ndio kwanza ameingia, lugha mama iwe Kiswahili (sw)
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'sw';
}

// 4. Pakia faili la lugha sahihi kulingana na chaguo lililopo
if ($_SESSION['lang'] === 'en') {
    include 'lang_en.php';
} else {
    include 'lang_sw.php';
}
?>