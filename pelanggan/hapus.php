<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

require_once "../koneksi.php";

$id_pelanggan = isset($_POST['id_pelanggan']) ? (int)$_POST['id_pelanggan'] : 0;

//untuk mengecek apakkah pelanggan msih memiliki riwayat transaksi
$cek = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM transaksi WHERE id_pelanggan = ?");
mysqli_stmt_bind_param($cek, "i", $id_pelanggan);
mysqli_stmt_execute($cek);
$hasil_cek = mysqli_stmt_get_result($cek);
$data_cek = mysqli_fetch_assoc($hasil_cek);
mysqli_stmt_close($cek);

if ($data_cek['total'] > 0) {
    mysqli_close($koneksi);
    echo "<p>Pelanggan tidak dapat dihapus karena masih memiliki riwayat transaksi.</p>";
    echo "<p><a href='data.php'>Kembali ke Data pelanggan</a></p>";
    exit;
}

//hapus pelanggan jika tidak terhubung dengan transaksi
$query = "DELETE FROM pelanggan WHERE id_pelanggan = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_pelanggan);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    header("Location: data.php?status=sukses");
    exit;
} else {
    $pesan_error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
    die("Gagal menghapus data: " . htmlspecialchars($pesan_error));
}
?>