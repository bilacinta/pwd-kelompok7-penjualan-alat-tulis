<?php
session_start();
require_once "../koneksi.php";

$hasil = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id_produk ASC");

if (!$hasil) {
    die ("Query gagal dijalankan: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk</title>
</head>
<body>
    <h2>Data Produk</h2>
    <p><a href="tambah.php">Tambah Produk</a></p>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses') {?>
        <p style="color: green;"><strong>Data produk berhasil diproses!</strong></p>
    <?php } elseif (isset($_GET['status']) && $_GET['status'] === 'hapus') {?>
        <p style="color: green;"><strong>Data produk berhasil dihapus!</strong></p>
    <?php } ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Edit</th>
                <th>Hapus</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = mysqli_fetch_assoc($hasil)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    <td><?= htmlspecialchars($row['stok']); ?></td>
                    <td><a href="edit.php?id=<?= $row['id_produk']; ?>">Edit</a></td>
                    <td>
                        <form action="hapus.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data produk ini?');">
                            <input type="hidden" name="id_produk" value="<?= $row['id_produk']; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            
        </tbody>
    </table>
</body>
</html>