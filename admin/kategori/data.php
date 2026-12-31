<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Admin') {
    header("Location: ../login.php");
    exit;
}
require_once "../koneksi.php";
$query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/kategori.css">
</head>
<body>
<main class="page">
    <a href="../dashboard.php">← Dashboard</a>
    <h1>Data Kategori</h1>
    <a class="button" href="tambah.php">+ Tambah Kategori</a>
    <table>
        <tr><th>No</th><th>Nama Kategori</th><th>Keterangan</th><th>Aksi</th></tr>
        <?php $no = 1; while ($data = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nama_kategori']); ?></td>
            <td><?php echo htmlspecialchars($data['keterangan'] ?? ''); ?></td>
            <td>
                <a href="edit.php?id=<?php echo $data['id_kategori']; ?>">Edit</a> |
                <a href="hapus.php?id=<?php echo $data['id_kategori']; ?>" class="hapus">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</main>
<script src="../../assets/js/kategori.js"></script>
</body>
</html>