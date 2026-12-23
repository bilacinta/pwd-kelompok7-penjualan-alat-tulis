<?php 
require_once "../koneksi.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM pelanggan WHERE id_pelanggan = ?";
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
    <title>Edit Data Pelanggan</title>
</head>
<body>
    <h2>Edit Data Pelanggan</h2>
    <form action="../proses/pelanggan.php" method="POST">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id_pelanggan" value="<?= $row['id_pelanggan']; ?>">

        <label>Nama Pelanggan</label><br>
        <input type="text" name="nama_pelanggan" value="<?= htmlspecialchars($row['nama_pelanggan']); ?>" maxlength="100" required>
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

