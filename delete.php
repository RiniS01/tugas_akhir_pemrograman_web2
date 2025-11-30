<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) { 
    header("Location: index.php"); 
    exit; 
}

$log = $pdo->prepare("INSERT INTO logs (item_id,user_id,aksi,qty_change,keterangan) VALUES (?,?,?,?,?)");
$log->execute([
    $id,
    $_SESSION['user_id'],
    'hapus',
    -$item['jumlah'],
    'Hapus barang'
]);

$del = $pdo->prepare("DELETE FROM items WHERE id = ?");
$del->execute([$id]);

header("Location: index.php");
exit;
