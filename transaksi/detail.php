<?php
session_start();
if (!isset($_SESSION['level']) || !in_array($_SESSION['level'], ['Admin', 'Kasir'])) {
    header("Location: tampilan.php");
    exit;
}

require_once "koneksi.php";
$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT t.*, p.nama_pelanggan, u.nama_pengguna 
    FROM transaksi t
    LEFT JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    LEFT JOIN pengguna u ON t.id_pengguna = u.id_pengguna
    WHERE t.id_transaksi = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$transaksi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$transaksi) {
    die("Transaksi tidak ditemukan");
}

$stmt = mysqli_prepare($koneksi, "SELECT d.*, pr.nama_produk
    FROM detail_transaksi d
    LEFT JOIN produk pr ON d.id_produk = pr.id_produk
    WHERE d.id_transaksi = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$setail = mysqli_stmt_get_result($stmt);

$stmtBayar = mysqli_prepare($koneksi, "SELECT * FROM pembayaran WHERE id_transaksi = ?");
mysqli_stmt_bind_param($stmtBayar, "i", $id);
mysqli_stmt_execute($stmtBayar);
$pembayaran = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtBayar));
mysqli_stmt_close($stmtBayar);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="riwayat.php">Riwayat Transaksi</a>

    <h1>Detail Transaksi <?php echo $transaksi['id_transaksi']; ?></h1>

    <p>
        <b>Tanggal: </b> <?php echo htmlspecialchars($transaksi['tanggal_transaksi']); ?>
    </p>
    <p>
        <b>Kasir: </b> <?php echo htmlspecialchars($transaksi['nama_pengguna'] ?? '-'); ?>
    </p>
    <p>
        <b>Pelanggan: </b> <?php echo htmlspecialchars($transaksi['nama_pelanggan'] ?? '-'); ?>
    </p>

    <table>
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
        <?php $no=1; while($d=mysqli_fetch_assoc($detail)) { ?>
            <tr>
                <td><?php echo $no++; ?> </td>
                <td><?php echo htmlspecialchars($d['nama_produk'] ?? '-'); ?> </td>
                <td><?php echo $d['jumlah']; ?> </td>
                <td>Rp <?php echo number_format($d['harga'], 0,',','.'); ?> </td>
                <td>Rp <?php echo number_format($d['subtotal'],0,',','.') ?> </td>
            </tr>
    <?php   } ?> 
            <tr>
                <th>Total</th>
                <th>Rp <?php echo number_format($transaksi['total_harga'],0,',','.') ?> </th>
            </tr>
    </table>

    <h3>Pembayaran</h3>
    <?php 
    if ($pembayaran) { ?>
        <p>Metode : <?php echo htmlspecialchars($pembayaran['metode']); ?> </p>
        <p>Jumlah bayar: Rp <?php echo number_format($pembayaran['jumlah_bayar'],0,',','.'); ?> </p>
        <p>Status: <?php echo htmlspecialchars($pembayaran['status']); ?> </p>
    <?php } else { ?>
        <p>Belum ada pembayaran</p>
        <a href="pembayaran.php?id=<?php echo $id; ?>">Lakukan pembayaran</a>
    <?php } ?> 
</body>
</html>