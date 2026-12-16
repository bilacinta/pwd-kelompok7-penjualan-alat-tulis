<?php
session_start();
require_once "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {

    $_SESSION['id_pengguna'] = $data['id_pengguna'];
    $_SESSION['nama_pengguna'] = $data['nama_pengguna'];
    $_SESSION['level'] = $data['level'];

    if ($data['level'] == 'Admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../kasir/dashboard.php");
    }

    exit;
} else {
    header("Location: ../login.php?pesan=gagal");
    exit;
}
?>