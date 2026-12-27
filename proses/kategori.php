<?php
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'Admin') {
    header("Location: login.php");
    exit;
}
require_once "koneksi.php";

$aksi = $_POST['aksi'] ?? '';
$nama = trim($_POST['nama_kategori'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

if ($nama == '') die("Nama kategori wajib diisi.");

if ($aksi == 'tambah') {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $nama, $keterangan);
} elseif ($aksi == 'edit') {
    $id = (int)($_POST['id_kategori'] ?? 0);
    $stmt = mysqli_prepare($koneksi, "UPDATE kategori SET nama_kategori=?, keterangan=? WHERE id_kategori=?");
    mysqli_stmt_bind_param($stmt, "ssi", $nama, $keterangan, $id);
} else {
    die("Aksi tidak dikenali.");
}

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: ../admin/kategori/data.php");
    exit;
}
$pesan = mysqli_error($koneksi);
mysqli_stmt_close($stmt);
die("Gagal menyimpan kategori: " . htmlspecialchars($pesan));
?>