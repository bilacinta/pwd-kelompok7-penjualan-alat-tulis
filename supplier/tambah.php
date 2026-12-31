<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Supplier</title>

<body>
    <h2>Tambah Data Supplier</h2>
    <a href="data.php">Lihat Data Supplier</a>
    <br><br>

    <?php if ($status === "sukses") { ?>
        <p style="color: green;">Data Pelanggan berhasil disimpan.</p>
    <?php } ?>

    <form action="../proses/supplier.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">

        <label for="nama_supplier">Nama Supplier</label><br>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="100" required>
        <br><br>

        <label for="no_hp">Nomor HP</label><br>
        <input type="text" id="no_hp" name="no_hp" maxlength="16" required>
        <br><br>

        <label for="alamat">Alamat</label><br>
        <textarea id="alamat" name="alamat" rows="4" cols="40" required></textarea>
        <br><br>

        <button type="submit">Simpan</button>
        <a href="data.php">Kembali</a>
    </form>

</body>
</html>