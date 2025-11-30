<?php
// init_db.php  -> jalankan sekali lewat browser untuk membuat admin awal
require 'config.php';

$nama = 'admin';
$email = 'admin@kos.local';
$password_plain = 'admin123'; // ganti sesuai keinginan
$hash = password_hash($password_plain, PASSWORD_DEFAULT);
$role = 'admin';

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo "Admin sudah ada.";
    exit;
}

$ins = $pdo->prepare("INSERT INTO users (nama,email,password,role) VALUES (?,?,?,?)");
$ins->execute([$nama, $email, $hash, $role]);
echo "Admin dibuat. Email: $email Password: $password_plain";
