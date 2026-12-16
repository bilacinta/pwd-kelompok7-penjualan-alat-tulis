<?php
session_start();
require_once "../config/koneksi.php";

$hasil = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");

if (!$hasil) {
    die("Query gagal dijalankan: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/pelanggan.css">
</head>
<body>
    <h2>Data Pelanggan</h2>
    <a href="tambah.php">Tambah Pelanggan</a>
    <br><br>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>
        <p style="color: green;"><strong>Data pelanggan berhasil diproses!</strong></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Edit</th>
                <th>Hapus</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($hasil) > 0): ?>
                <?php $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['no_hp'] ?? ''); ?></td>
                        <td><?= htmlspecialchars($row['alamat'] ?? ''); ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id_pelanggan']; ?>">Edit</a>
                        </td>
                        <td>
                            <form action="hapus.php" method="POST" style="display:inline;"
                                onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Belum ada data pelanggan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <script src="../assets/js/pelanggan.js"></script>
</body>
</html>