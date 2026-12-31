<?php
$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Produk</title>
</head>
<body>
    <h2>Tambah Data Produk</h2>
    <a href="data.php">Lihat Data Produk</a>
    <br><br>

    <?php if ($status === "sukses") {?>
        <p style="color: green;">Data produk berhasil disimpan.</p>
    <?php } ?>

    <form action="../proses/produk.php" method="POST">
        <input type="hidden" name="aksi" value="tambah">

        <label for="nama_produk">Nama Produk</label><br>
        <input type="text" name="nama_produk" id="nama_produk" maxlength="100" required>
        <br><br>

        <label for="harga">Harga</label><br>
        <input type="number" name="harga" id="harga" min="0" required>
        <br><br>

        <label for="stok">Stok</label><br>
        <input type="number" name="stok" id="stok" min="0" required>
        <br><br>

        <button type="submit">Simpan</button>
        <a href="data.php">Kembali</a>
    </form>
</body>
</html>