<?php
session_start();

// 1. Safisha data zote za kikao cha sasa (ikiwemo kikapu na login ya sasa)
$_SESSION = array();

// 2. Haribu kikao (Session) kwenye server
session_destroy();

// 3. Mpeleke mtumiaji moja kwa moja kwenye ukurasa wa login
header("Location: index.php");
exit;
?>