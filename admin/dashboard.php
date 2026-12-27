<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Admin') {
    header("Location: login.php");
    exit;
}
require_once "koneksi.php";

function jumlahData($koneksi, $tabel) {
    $hasil = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM $tabel");
    $data = mysqli_fetch_assoc($hasil);
    return $data['total'];
}

$totalPengguna = jumlahData($koneksi, "pengguna");
$totalKategori = jumlahData($koneksi, "kategori");
$totalPelanggan = jumlahData($koneksi, "pelanggan");
$totalProduk = jumlahData($koneksi, "produk");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <h2>Penjualan ATK</h2>
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="pengguna/data.php">Data Pengguna</a>
        <a href="kategori/data.php">Data Kategori</a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="main-content">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <b><?php echo htmlspecialchars($_SESSION['nama_pengguna']); ?></b>.</p>

        <section class="cards">
            <div class="card"><h3>Pengguna</h3><p><?php echo $totalPengguna; ?></p></div>
            <div class="card"><h3>Kategori</h3><p><?php echo $totalKategori; ?></p></div>
            <div class="card"><h3>Pelanggan</h3><p><?php echo $totalPelanggan; ?></p></div>
            <div class="card"><h3>Produk</h3><p><?php echo $totalProduk; ?></p></div>
        </section>
    </main>
</div>
</body>
</html>