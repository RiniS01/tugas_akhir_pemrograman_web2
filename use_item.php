<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? 'ambil'; // 'ambil' atau 'tambah'

$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { echo "Item tidak ditemukan."; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $keterangan = $_POST['keterangan'] ?? '';

    if ($action === 'ambil') {
        $newQty = max(0, $item['jumlah'] - $qty);
        $aksi = 'ambil';
        $qty_change = -$qty;
    } else {
        $newQty = $item['jumlah'] + $qty;
        $aksi = 'tambah';
        $qty_change = $qty;
    }

    $upd = $pdo->prepare("UPDATE items SET jumlah=?, updated_at=NOW() WHERE id=?");
    $upd->execute([$newQty, $id]);

    $log = $pdo->prepare("INSERT INTO logs (item_id,user_id,aksi,qty_change,keterangan) VALUES (?,?,?,?,?)");
    $log->execute([$id, $_SESSION['user_id'], $aksi, $qty_change, $keterangan]);

    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?= $action === 'ambil' ? 'Ambil' : 'Tambah' ?> Barang</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background:#eef1f4;
        margin:0;
        padding:0;
    }
    .container {
        width: 420px;
        margin: 60px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color:#333;
    }
    form input, form select, form textarea {
        width: 100%;
        padding: 10px;
        margin: 8px 0 15px 0;
        border:1px solid #ccc;
        border-radius: 5px;
        font-size: 14px;
    }
    button {
        width: 100%;
        padding: 12px;
        border:none;
        cursor:pointer;
        background: #4CAF50;
        color:white;
        border-radius:5px;
        font-size:16px;
        transition: 0.2s;
    }
    button:hover {
        background:#45a049;
    }
    .back {
        text-align:center;
        margin-top: 15px;
    }
    .back a {
        color:#555;
        text-decoration:none;
        font-size:14px;
    }
    .back a:hover {
        text-decoration:underline;
    }
</style>

</head>
<body>

<div class="container">
<h2><?= $action === 'ambil' ? 'Ambil Barang' : 'Tambah Barang' ?><br>
<span style="font-size:15px; color:#777;">(<?= htmlspecialchars($item['nama']) ?>)</span>
</h2>

<form method="post">
  Jumlah:
  <input name="qty" type="number" value="1" min="1" required>

  Keterangan:
  <input name="keterangan" placeholder="Opsional">

  <button type="submit"><?= $action === 'ambil' ? 'Ambil Barang' : 'Tambah Barang' ?></button>
</form>

<div class="back">
    <a href="index.php">← Kembali</a>
</div>

</div>

</body>
</html>
