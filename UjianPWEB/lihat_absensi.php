<?php
require 'koneksi.php';

$stmt = $pdo->prepare('SELECT * FROM pertemuan WHERE id = ?');
$stmt->execute([$_GET['id'] ?? 0]);
$pertemuan = $stmt->fetch();
if (!$pertemuan) {
    die('Pertemuan tidak ditemukan.');
}
$stmt = $pdo->prepare(
    'SELECT s.npm, s.nama, a.status
     FROM mahasiswa s
     LEFT JOIN absensi a ON a.npm = s.npm AND a.pertemuan_id = ?
     ORDER BY s.nama'
);
$stmt->execute([$pertemuan['id']]);
$daftar = $stmt->fetchAll();
?>

<!DOCTYPE html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Absensi Pertemuan <?= $pertemuan['nomor'] ?></title>
<h1>Absen Pertemuan <?= $pertemuan['nomor'] ?></h1>

<table border="1" cellpadding="6">
  <tr><th>No</th><th>NPM</th><th>Nama</th><th>Hadir</th><th>Tidak Hadir</th></tr>
  <?php foreach ($daftar as $i => $s): ?>
  <tr>
    <td><?= $i + 1 ?></td>
    <td><?= htmlspecialchars($s['npm']) ?></td>
    <td><?= htmlspecialchars($s['nama']) ?></td>
    <td><?= $s['status'] === 'hadir' ? '✔' : '' ?></td>
    <td><?= $s['status'] === 'tidak_hadir' ? '✔' : '' ?></td>
  </tr>
  <?php endforeach; ?>
</table>

<p><a class="tombol" href="mahasiswa.php">Kembali</a></p>