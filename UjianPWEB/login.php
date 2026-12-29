<?php
session_start();
require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM admin WHERE nama = ?');
    $stmt->execute([$_POST['nama']]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($_POST['password'], $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $admin['nama'];
        header('Location: admin.php');
        exit;
    }
    $error = 'Nama atau password salah.';
}
?>

<!DOCTYPE html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Login Admin</title>
<h1>Login Admin</h1>
<p><?= $error ?></p>
<form method="post">
  <p><input name="nama" placeholder="Nama" required></p>
  <p><input type="password" name="password" placeholder="Password" required></p>
  <button>Login</button>
</form>
<a href="index.php">Kembali</a>