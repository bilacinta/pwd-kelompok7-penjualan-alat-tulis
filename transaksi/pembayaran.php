<?php
session_start();
require_once "koneksi.php";

$id_transaksi = $_GET['id_transaksi'];

$sql = "SELECT * FROM transaksi WHERE id_transaksi = '$id_transaksi'";
$data = mysqli_query($koneksi, $sql);
$transaksi = mysqli_fetch_assoc($data);

if (!$transaksi) {
    die ("Transaksi tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <div>
            <h2>Pembayaran</h2>

            <p>ID Transaksi : <?= $transaksi['id_transaksi'];?> </p>

            <h3>Total Pembayaran : Rp <?= number_format($transaksi ['total_harga'], 0, ',', '.'); ?> </h3>

            <form method="POST" action="pembayaran.php">
                <input type="hidden" name="id_transaksi" value="<?= $transaksi['id_transaksi']; ?>">

                <label>Metode pembayaran</label>
                <select name="metode_pembayaran" required>
                    <option value="">Pilih metode</option>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer">Transfer</option>
                    <option value="QRIS">QRIS</option>
                </select><br>

                <label>Total belanja</label>
                <input type="number" name="jumlah_bayar" min="<?= $transaksi['total_harga']; ?>" required><br><br>


                <button type="submit">Bayar</button>
            </form>
        </div>
    </div>
</body>
</html>