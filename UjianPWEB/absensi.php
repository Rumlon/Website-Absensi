<?php
require 'cek_login.php';
require 'koneksi.php';

$stmt = $pdo->prepare('SELECT * FROM pertemuan WHERE id = ?');
$stmt->execute([$_GET['id'] ?? 0]);
$pertemuan = $stmt->fetch();
if (!$pertemuan) {
    die('Pertemuan tidak ditemukan.');
}
$id = $pertemuan['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO absensi (pertemuan_id, npm, status) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE status = VALUES(status)'
    );
    foreach ($_POST['status'] ?? [] as $npm => $status) {
        if (in_array($status, ['hadir', 'tidak_hadir'], true)) {
            $stmt->execute([$id, $npm, $status]);
        }
    }
    header("Location: absensi.php?id=$id&ok=1");
    exit;
}
$stmt = $pdo->prepare(
    'SELECT s.npm, s.nama, a.status
     FROM mahasiswa s
     LEFT JOIN absensi a ON a.npm = s.npm AND a.pertemuan_id = ?
     ORDER BY s.nama'
);
$stmt->execute([$id]);
$daftar = $stmt->fetchAll();
?>

<!DOCTYPE html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Absensi Pertemuan <?= $pertemuan['nomor'] ?></title>
<h1>Pertemuan <?= $pertemuan['nomor'] ?></h1>
<?php if (isset($_GET['ok'])): ?><p>Absensi tersimpan.</p><?php endif; ?>

<form method="post">
  <table border="1" cellpadding="6">
    <tr><th>No</th><th>NPM</th><th>Nama</th><th>Hadir</th><th>Tidak Hadir</th></tr>
    <?php foreach ($daftar as $i => $s): ?>
    <?php $name = 'status[' . htmlspecialchars($s['npm']) . ']'; ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= htmlspecialchars($s['npm']) ?></td>
      <td><?= htmlspecialchars($s['nama']) ?></td>
      <td><input type="radio" name="<?= $name ?>" value="hadir"
          <?= $s['status'] === 'hadir' ? 'checked' : '' ?>></td>
      <td><input type="radio" name="<?= $name ?>" value="tidak_hadir"
          <?= $s['status'] === 'tidak_hadir' ? 'checked' : '' ?>></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p><button>Simpan Absensi</button></p>
</form>

<p>
  <a class="tombol" href="kelola_mahasiswa.php">Tambah/Edit/Hapus Mahasiswa</a>
  <a class="tombol" href="admin.php">Kembali</a>
</p>