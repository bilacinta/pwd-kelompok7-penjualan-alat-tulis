<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Kasir') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <h2>Penjualan ATK</h2>
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </aside>
    <main class="main-content">
        <h1>Dashboard Kasir</h1>
        <p>Selamat datang, <b><?php echo htmlspecialchars($_SESSION['nama_pengguna']); ?></b>.</p>
        <p>Menu transaksi akan terhubung setelah modul transaksi selesai digabungkan.</p>
    </main>
</div>
</body>
</html>