<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $jumlah = (int)($_POST['jumlah'] ?? 0);
    $satuan = trim($_POST['satuan'] ?? 'pcs');
    $tgl_exp = $_POST['tgl_exp'] ? $_POST['tgl_exp'] : null;
    $pemilik = $_POST['pemilik_id'] ? (int)$_POST['pemilik_id'] : null;
    $catatan = trim($_POST['catatan'] ?? '');

    if ($nama === '' || $jumlah <= 0) $errors[] = "Nama dan jumlah harus diisi.";

    if (empty($errors)) {
        $ins = $pdo->prepare("INSERT INTO items (nama,jumlah,satuan,tgl_exp,pemilik_id,catatan) VALUES (?,?,?,?,?,?)");
        $ins->execute([$nama,$jumlah,$satuan,$tgl_exp,$pemilik,$catatan]);

        $item_id = $pdo->lastInsertId();

        // log
        $log = $pdo->prepare("INSERT INTO logs (item_id,user_id,aksi,qty_change,keterangan) VALUES (?,?,?,?,?)");
        $log->execute([$item_id, $_SESSION['user_id'], 'tambah', $jumlah, 'Penambahan awal']);

        header("Location: index.php");
        exit;
    }
}

// load penghuni
$users = $pdo->query("SELECT id,nama FROM users ORDER BY nama")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tambah Barang</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #f5f6fa;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 550px;
        margin: 40px auto;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2c3e50;
    }
    label {
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
        margin-top: 15px;
        color: #333;
    }
    input, select, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
    }
    textarea {
        height: 80px;
        resize: none;
    }
    button {
        width: 100%;
        padding: 12px;
        background: #3498db;
        border: none;
        color: #fff;
        font-size: 15px;
        font-weight: bold;
        border-radius: 8px;
        margin-top: 20px;
        cursor: pointer;
        transition: .2s;
    }
    button:hover {
        background: #2980b9;
    }
    .error {
        background: #ffdddd;
        border-left: 4px solid red;
        padding: 10px;
        margin-bottom: 10px;
    }
    a.back {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #3498db;
        text-decoration: none;
        font-size: 14px;
    }
</style>
</head>

<body>

<div class="container">
    <h2>Tambah Barang</h2>

    <?php foreach($errors as $e): ?>
        <div class="error"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <form method="post">

        <label>Nama Barang</label>
        <input name="nama" required>

        <label>Jumlah</label>
        <input name="jumlah" type="number" value="1" min="1" required>

        <label>Satuan</label>
        <input name="satuan" value="pcs">

        <label>Tanggal Expired</label>
        <input name="tgl_exp" type="date">

        <label>Pemilik</label>
        <select name="pemilik_id">
            <option value="">-- pilih pemilik --</option>
            <?php foreach($users as $u): ?>
            <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nama']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Catatan</label>
        <textarea name="catatan"></textarea>

        <button type="submit">Simpan</button>
    </form>

    <a class="back" href="index.php">← Kembali</a>
</div>

</body>
</html>
