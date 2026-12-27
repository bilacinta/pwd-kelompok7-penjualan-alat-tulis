<?php
require_once "../koneksi.php";

$id_produk = isset($_POST['id_produk']) ? (int)$_POST['id_produk'] : 0;

if ($id_produk <= 0) {
    header("Location: data.php");
    exit;
}

$sql  = "DELETE FROM produk WHERE id_produk = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_produk);
$berhasil = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($koneksi);

if ($berhasil) {
    header("Location: data.php?status=hapus");
    exit;
} else {
    header("Location: data.php?status=gagal");
    exit;
}
?>