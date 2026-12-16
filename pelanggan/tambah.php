<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/pelanggan.css">
</head>
<body>
    <h2>Tambah Pelanggan Baru</h2>
    <a href="index.php">Lihat Data Pelanggan</a>
    <br><br>

    <?php if ($status === "sukses") { ?>
        <p style="color: green;">Data Pelanggan berhasil disimpan.</p>
    <?php } ?>

    <form action="../proses/pelanggan.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">

        <label for="nama_pelanggan">Nama Pelanggan</label><br>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="100" required>
        <br><br>

        <label for="no_hp">Nomor HP</label><br>
        <input type="text" id="no_hp" name="no_hp" maxlength="16" required>
        <br><br>

        <label for="alamat">Alamat</label><br>
        <textarea id="alamat" name="alamat" rows="4" cols="40" required></textarea>
        <br><br>

        <button type="submit">Simpan</button>
        <a href="index.php">Kembali</a>
    </form>

    <script src="../assets/js/pelanggan.js"></script>
</body>
</html>