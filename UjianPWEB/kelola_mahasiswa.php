<?php
require 'cek_login.php';
require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $stmt = $pdo->prepare('DELETE FROM mahasiswa WHERE npm = ?');
            $stmt->execute([$_POST['hapus']]);
        } else {
            $npm  = trim($_POST['npm']);
            $nama = trim($_POST['nama']);

            if ($_POST['npm_lama'] === '') {
                $stmt = $pdo->prepare('INSERT INTO mahasiswa (npm, nama) VALUES (?, ?)');
                $stmt->execute([$npm, $nama]);
            } else {
                $stmt = $pdo->prepare('UPDATE mahasiswa SET npm = ?, nama = ? WHERE npm = ?');
                $stmt->execute([$npm, $nama, $_POST['npm_lama']]);
            }
        }
        header('Location: kelola_mahasiswa.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') throw $e;
        $error = 'NPM sudah terdaftar.';
    }
}
$edit = ['npm' => '', 'nama' => ''];
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM mahasiswa WHERE npm = ?');
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch() ?: $edit;
}
$daftar = $pdo->query('SELECT * FROM mahasiswa ORDER BY nama')->fetchAll();
?>

<!DOCTYPE html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Data Mahasiswa</title>
<h1>Data Mahasiswa</h1>
<p><?= $error ?></p>

<form method="post">
  <input type="hidden" name="npm_lama" value="<?= htmlspecialchars($edit['npm']) ?>">
  <input name="npm" placeholder="NPM" maxlength="20" required
         value="<?= htmlspecialchars($edit['npm']) ?>">
  <input name="nama" placeholder="Nama" maxlength="100" required
         value="<?= htmlspecialchars($edit['nama']) ?>">
  <button><?= $edit['npm'] === '' ? 'Tambah' : 'Simpan' ?></button>
</form>

<table border="1" cellpadding="6">
  <tr><th>No</th><th>NPM</th><th>Nama</th><th>Aksi</th></tr>
  <?php foreach ($daftar as $i => $s): ?>
  <tr>
    <td><?= $i + 1 ?></td>
    <td><?= htmlspecialchars($s['npm']) ?></td>
    <td><?= htmlspecialchars($s['nama']) ?></td>
    <td>
      <a href="?edit=<?= urlencode($s['npm']) ?>">Edit</a>
      <form method="post" style="display:inline"
            onsubmit="return confirm('Hapus mahasiswa ini beserta data absennya?')">
        <button name="hapus" value="<?= htmlspecialchars($s['npm']) ?>">Hapus</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<p><a class="tombol" href="admin.php">Kembali</a></p>