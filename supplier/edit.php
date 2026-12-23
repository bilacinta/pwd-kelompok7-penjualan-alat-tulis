<?php 
require_once "../koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM supplier WHERE id_supplier = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$row = mysqli_fetch_assoc($result);

if (!$row) {
    header ("Location: data.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Supplier</title>
</head>
<body>
    <h2>Edit Data Supplier</h2>
    <form action="../proses/supplier.php" method="POST">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id_supplier" value="<?= $row['id_supplier']; ?>">

        <label>Nama Supplier</label><br>
        <input type="text" name="nama_supplier" value="<?= htmlspecialchars($row['nama_supplier']); ?>" maxlength="100" required>
        <br><br>

        <label>Nomor HP</label><br>
        <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']); ?>" maxlength="16" required>
        <br><br>

        <label>Alamat</label><br>
        <textarea name="alamat" rows="4" cols="40" required><?= htmlspecialchars($row['alamat']); ?></textarea>
        <br><br>

        <button type="submit" name="update">Update Data</button>
        <a href="data.php">Kembali</a>
    </form>
</body>
</html>

