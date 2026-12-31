<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/kategori.css">
</head>
<body>
<main class="page">
    <a href="index.php">← Kembali</a>
    <h1>Tambah Kategori</h1>
    <form action="../../proses/kategori.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" maxlength="100" required>
        <label>Keterangan</label>
        <textarea name="keterangan" rows="4"></textarea>
        <button type="submit">Simpan</button>
    </form>
</main>
</body>
</html>