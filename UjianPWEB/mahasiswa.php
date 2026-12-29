<?php
require 'koneksi.php';
$daftar = $pdo->query('SELECT * FROM pertemuan ORDER BY nomor')->fetchAll();
?>

<!DOCTYPE html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Halaman Mahasiswa</title>
<h1>Daftar Pertemuan</h1>

<ul>
<?php foreach ($daftar as $p): ?>
  <li><a href="lihat_absensi.php?id=<?= $p['id'] ?>">Pertemuan <?= $p['nomor'] ?></a></li>
<?php endforeach; ?>
</ul>

<p><a href="index.php">Kembali</a></p>