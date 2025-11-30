<?php
require 'config.php';

// require login (simple)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$today = date('Y-m-d');

$stmt = $pdo->query("SELECT items.*, users.nama AS pemilik_nama FROM items LEFT JOIN users ON items.pemilik_id = users.id ORDER BY items.tgl_exp IS NULL, items.tgl_exp ASC, items.nama ASC");
$items = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Daftar Barang Kulkas</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
  <h1>Daftar Barang Kulkas</h1>
  <p>Halo, <?=htmlspecialchars($_SESSION['user_name'])?> | <a href="logout.php">Logout</a></p>
  <p><a href="add.php">Tambah Barang</a></p>
</header>

<table border="1" cellpadding="6" cellspacing="0">
<tr>
  <th>Nama</th><th>Jumlah</th><th>Satuan</th><th>Tgl Exp</th><th>Pemilik</th><th>Catatan</th><th>Aksi</th>
</tr>
<?php foreach($items as $it): 
    $isExpired = ($it['tgl_exp'] && $it['tgl_exp'] < $today);
?>
<tr <?= $isExpired ? 'style="background:#ffdede;"' : '' ?>>
  <td><?=htmlspecialchars($it['nama'])?></td>
  <td><?= (int)$it['jumlah'] ?></td>
  <td><?=htmlspecialchars($it['satuan'])?></td>
  <td><?= $it['tgl_exp'] ? htmlspecialchars($it['tgl_exp']) : '-' ?></td>
  <td><?= $it['pemilik_nama'] ? htmlspecialchars($it['pemilik_nama']) : '-' ?></td>
  <td><?= htmlspecialchars($it['catatan']) ?></td>
  <td>
    <a href="edit.php?id=<?= $it['id'] ?>">Edit</a> |
    <a href="use_item.php?id=<?= $it['id'] ?>&action=ambil">Ambil</a> |
    <a href="delete.php?id=<?= $it['id'] ?>" onclick="return confirm('Hapus barang?')">Hapus</a>
  </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
