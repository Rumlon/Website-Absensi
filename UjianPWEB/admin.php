<?php
require 'cek_login.php';
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        $pdo->exec('INSERT INTO pertemuan (nomor)
                    SELECT COALESCE(MAX(nomor), 0) + 1 FROM pertemuan');
    } elseif (isset($_POST['hapus'])) {
        $stmt = $pdo->prepare('DELETE FROM pertemuan WHERE id = ?');
        $stmt->execute([$_POST['hapus']]);
    }
    header('Location: admin.php');
    exit;
}
$daftar = $pdo->query('SELECT * FROM pertemuan ORDER BY nomor')->fetchAll();
?>

<!DOCTYPE html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Halaman Admin</title>
<h1>Halo, <?= htmlspecialchars($_SESSION['admin']) ?></h1>

<ul>
<?php foreach ($daftar as $p): ?>
  <li>
    <a href="absensi.php?id=<?= $p['id'] ?>">Pertemuan <?= $p['nomor'] ?></a>
    <form method="post" style="display:inline"
          onsubmit="return confirm('Hapus pertemuan ini beserta data absennya?')">
      <button name="hapus" value="<?= $p['id'] ?>">Hapus</button>
    </form>
  </li>
<?php endforeach; ?>
</ul>

<form method="post">
  <button name="tambah">+ Tambah Pertemuan</button>
</form>
<p>
  <a class="tombol" href="kelola_mahasiswa.php">Kelola Data Mahasiswa</a>
  <a class="tombol" href="login.php">Kembali</a>
</p>