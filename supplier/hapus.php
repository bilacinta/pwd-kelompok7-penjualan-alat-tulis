<?php
require_once "../koneksi.php";

$id_supplier = isset($_POST['id_supplier']) ? (int)$_POST['id_supplier'] : 0;

if ($id_supplier <= 0) {
    header("Location: data.php");
    exit;
}

$sql  = "DELETE FROM supplier WHERE id_supplier = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_supplier);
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