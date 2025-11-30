<?php
// config.php
session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'cek_kulkas_kos';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default: kosong

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    die("Koneksi DB gagal: " . $e->getMessage());
}
