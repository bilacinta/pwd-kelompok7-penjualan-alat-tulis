<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Admin') {
    header("Location: ../login.php");
    exit;
}
require_once "../koneksi.php";
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "DELETE FROM kategori WHERE id_kategori = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: data.php");
    exit;
}
mysqli_stmt_close($stmt);
die("Kategori tidak dapat dihapus karena masih digunakan oleh produk. <a href='data.php'>Kembali</a>");
?>