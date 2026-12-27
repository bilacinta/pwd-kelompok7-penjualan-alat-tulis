<?php

mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$database = "db_penjualan_atk";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    die ("Koneksi gagal: " . htmlspecialchars(mysqli_connect_error()));
} else {
    echo "Koneksi berhasil";
}

mysqli_set_charset($koneksi, "utf8mb4");

?>