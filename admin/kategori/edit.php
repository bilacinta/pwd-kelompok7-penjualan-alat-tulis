<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Admin') {
    header("Location: ../login.php");
    exit;
}
require_once "../koneksi.php";
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT * FROM kategori WHERE id_kategori = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);
if (!$data) die("Kategori tidak ditemukan.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/kategori.css">
</head>
<body>
<main class="page">
    <a href="data.php">← Kembali</a>
    <h1>Edit Kategori</h1>
    <form action="../../proses/kategori.php" method="POST">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id_kategori" value="<?php echo $data['id_kategori']; ?>">
        <label>Nama Kategori</label>
        <input type="text" name="nama_kategori" value="<?php echo htmlspecialchars($data['nama_kategori']); ?>" required>
        <label>Keterangan</label>
        <textarea name="keterangan" rows="4"><?php echo htmlspecialchars($data['keterangan'] ?? ''); ?></textarea>
        <button type="submit">Simpan Perubahan</button>
    </form>
</main>
</body>
</html>