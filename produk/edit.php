<?php
require_once "../koneksi.php";

$id_produk = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_produk <= 0) {
    header("Location: data.php");
    exit;
}

$sql  = "SELECT * FROM produk WHERE id_produk = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_produk);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data  = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: data.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Produk</title>
</head>
<body>
    <h2>Edit Data Produk</h2>

    <form action="../proses/produk.php" method="POST">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id_produk" value="<?= $data['id_produk']; ?>">

        <label for="nama_produk">Nama Produk</label><br>
        <input type="text" id="nama_produk" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk']); ?>" maxlength="100" required>
        <br><br>

        <label for="harga">Harga</label><br>
        <input type="number" id="harga" name="harga" value="<?= htmlspecialchars($data['harga']); ?>" min="0" required>
        <br><br>

        <label for="stok">Stok</label><br>
        <input type="number" id="stok" name="stok" value="<?= htmlspecialchars($data['stok']); ?>" min="0" required>
        <br><br>

        <button type="submit">Update Data</button>
        <a href="data.php">Kembali</a>
    </form>
</body>
</html>