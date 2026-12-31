<?php

session_start();
require_once "../koneksi.php";

$hasil = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY id_supplier ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Supplier</title>
</head>
<body>
    <h2>Data Supplier</h2>
    <p><a href="tambah.php">Tambah Supplier</a></p>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'sukses') { ?>
        <p style="color: green;"><strong>Data supplier berhasil diproses!</strong></p>
    <?php } ?>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Supplier</th>
                <th>No HP</th>
                <th>Alamat</th>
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
                    <td><?=$no++; ?></td>
                    <td><?=htmlspecialchars($row['nama_supplier']); ?></td>
                    <td><?=htmlspecialchars($row['no_hp']); ?></td>
                    <td><?=htmlspecialchars($row['alamat']); ?></td>
                    <td><a href="edit.php?id=<?= $row['id_supplier']; ?>">Edit</a></td>
                    <td>
                        <form action="hapus.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data supplier ini?');">
                            <input type="hidden" name="id_supplier" value="<?= $row['id_supplier']; ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</body>
</html>