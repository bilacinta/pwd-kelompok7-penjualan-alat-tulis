<?php
session_start();

require_once "../koneksi.php";

$cari = isset($_GET['cari']) ? $_GET['cari'] : "";
$sql_pelanggan = "SELECT * FROM pelanggan WHERE nama_pelanggan LIKE '%$cari%'";
$data_pelanggan = mysqli_query($koneksi, $sql_pelanggan);

$array_pelanggan = mysqli_fetch_all($data_pelanggan, MYSQLI_ASSOC);

$sql_produk = "SELECT * FROM produk where stok > 0";
$data_produk = mysqli_query($koneksi, $sql_produk);

$array_produk = mysqli_fetch_all($data_produk, MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi ATK store</title>
</head>
<body>
    <!--<h2>Data Anggota Pelanggan</h2>
    <a href="form_anggota.php">
        <button>Form Anggota</button>
    </a>

    <h2>Cari Pelanggan</h2>
    <form method="GET">
        <input type="text" name="cari" placeholder="Masukan Nama Pelanggan" value="<?= htmlspecialchars($cari); ?>">
        <button type="submit">Cari</button>
    </form>-->

    <h2>Pilih Pelanggan</h2>

        <form method="POST" action="transaksi.php">
            <?php foreach ($array_pelanggan as $ar) { ?>
                <input type="radio" name="id_pelanggan"
                    value="<?= $ar['id_pelanggan']; ?>" required>

                <?= htmlspecialchars($ar['nama_pelanggan']); ?>
                <br>
            <?php } ?>

            <button type="submit">Pilih Pelanggan</button>

        <h2>Pilih Produk</h2>

        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Satuan</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                foreach ($array_produk as $pr) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($pr['nama_produk']); ?></td>
                        <td><?= htmlspecialchars($pr['satuan']); ?></td>
                        <td>Rp <?= number_format($pr['harga_jual'], 0, ',', '.'); ?></td>
                        <td><?= $pr['stok']; ?></td>
                        <td>
                            <input type="number" name="jumlah[<?= $pr['id_produk']; ?>]" min="0" max="<?= $pr['stok']; ?>" value="0">
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </form>
    </table>
</body>
</html>