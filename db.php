<?php
$host = 'localhost';
$db   = 'poultry_market';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // Inalazimisha ulinzi thabiti wa SQL Injection upande wa MySQL server
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // Kiusalama, hatuonyeshi makosa ya database waziwazi kwa mtumiaji wa kawaida
     die("Hitilafu ya muunganisho wa mfumo imetokea!");
}
?>