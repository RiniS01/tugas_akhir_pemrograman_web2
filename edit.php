<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { echo "Item tidak ditemukan."; exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $jumlah = (int)($_POST['jumlah'] ?? 0);
    $satuan = trim($_POST['satuan'] ?? 'pcs');
    $tgl_exp = $_POST['tgl_exp'] ?: null;
    $pemilik = $_POST['pemilik_id'] ? (int)$_POST['pemilik_id'] : null;
    $catatan = trim($_POST['catatan'] ?? '');

    if ($nama === '' || $jumlah <= 0) $errors[] = "Nama dan jumlah harus diisi.";

    if (empty($errors)) {
        $upd = $pdo->prepare("UPDATE items SET nama=?, jumlah=?, satuan=?, tgl_exp=?, pemilik_id=?, catatan=?, updated_at=NOW() WHERE id=?");
        $upd->execute([$nama,$jumlah,$satuan,$tgl_exp,$pemilik,$catatan,$id]);

        // hitung perubahan qty untuk log
        $qty_change = $jumlah - $item['jumlah'];
        if ($qty_change != 0) {
            $log = $pdo->prepare("INSERT INTO logs (item_id,user_id,aksi,qty_change,keterangan) VALUES (?,?,?,?,?)");
            $aksi = $qty_change > 0 ? 'tambah' : 'ambil';
            $log->execute([$id, $_SESSION['user_id'], $aksi, $qty_change, 'Perubahan jumlah melalui edit']);
        }

        header("Location: index.php");
        exit;
    }
}

$users = $pdo->query("SELECT id,nama FROM users ORDER BY nama")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Barang</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f3f4f7;
        margin: 0;
        padding: 0;
    }
    .container {
        width: 450px;
        margin: 50px auto;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }
    label {
        font-weight: bold;
        display: block;
        margin-top: 12px;
        color: #444;
    }
    input, select, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border-radius: 8px;
        border: 1px solid #bbb;
        font-size: 14px;
    }
    textarea {
        height: 80px;
    }
    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        background: #4e73df;
        border: none;
        color: white;
        font-size: 16px;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.2s;
    }
    button:hover {
        background: #2e59d9;
    }
    .back {
        text-align: center;
        margin-top: 15px;
    }
    .back a {
        text-decoration: none;
        color: #444;
        font-size: 14px;
    }
    .error {
        background: #ffdddd;
        border-left: 4px solid #d60000;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 6px;
        color: #a10000;
    }
</style>

</head>
<body>

<div class="container">
<h2>Edit Barang</h2>

<?php foreach($errors as $e): ?>
    <div class="error"><?= $e ?></div>
<?php endforeach; ?>

<form method="post">

    <label>Nama Barang</label>
    <input name="nama" value="<?= htmlspecialchars($item['nama']) ?>" required>

    <label>Jumlah</label>
    <input name="jumlah" type="number" value="<?= (int)$item['jumlah'] ?>" min="1" required>

    <label>Satuan</label>
    <input name="satuan" value="<?= htmlspecialchars($item['satuan']) ?>">

    <label>Tanggal Expired</label>
    <input name="tgl_exp" type="date" value="<?= $item['tgl_exp'] ?>">

    <label>Pemilik</label>
    <select name="pemilik_id">
        <option value="">-- pilih --</option>
        <?php foreach($users as $u): ?>
            <option value="<?= $u['id'] ?>" <?= $u['id'] == $item['pemilik_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($u['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Catatan</label>
    <textarea name="catatan"><?= htmlspecialchars($item['catatan']) ?></textarea>

    <button type="submit">Update Barang</button>
</form>

<div class="back">
    <a href="index.php">← Kembali</a>
</div>

</div>

</body>
</html>
