<?php

session_start();
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: tampilan.php");
    exit;
}

$id_pelanggan = $_POST['id_pelanggan'];
$jumlah_produk = $_POST['jumlah'];

$produk_dipilih = [];
$total = 0;

foreach ($jumlah_produk as $id_produk => $jumlah) {

    $id_produk = (int) $id_produk;
    $jumlah = (int) $jumlah;

    if ($jumlah > 0) {

        $sql_produk = "SELECT * FROM produk WHERE id_produk = '$id_produk'";
        $data_produk = mysqli_query($koneksi, $sql_produk);
        $produk = mysqli_fetch_assoc($data_produk);

        if ($produk) {

            if ($jumlah > $produk['stok']) {
                die("Stok produk " . $produk['nama_produk'] . " tidak mencukupi");
            }

            $harga = $produk['harga'];
            $subtotal = $harga * $jumlah;

            $produk_dipilih[] = ['id_produk' => $id_produk, 'jumlah' => $jumlah, 'harga' => $harga, 'subtotal' => $subtotal];

            $total += $subtotal;
        }
    }
}

if (count($produk_dipilih) == 0) {
    die("Pilih produk terlebih dahulu");
}

$id_kasir = $_SESSION['id_user'];

$sql_transaksi = "INSERT INTO transaksi 
(id_pelanggan, id_kasir, tanggal_transaksi, total_harga, status_pembayaran) 
VALUES ('$id_pelanggan', '$id_kasir', NOW(), '$total', 'Belum Lunas')";

$simpan_transaksi = mysqli_query($koneksi, $sql_transaksi);

if ($simpan_transaksi) {

    $id_transaksi = mysqli_insert_id($koneksi);

    foreach ($produk_dipilih as $pr) {

        $sql_detail = "INSERT INTO detail_transaksi 
        (id_transaksi, id_produk, jumlah, harga_satuan, subtotal) 
        VALUES (
            '$id_transaksi', '".$pr['id_produk']."', '".$pr['jumlah']."', '".$pr['harga']."', '".$pr['subtotal']."')";

        mysqli_query($koneksi, $sql_detail);

        $sql_stok = "UPDATE produk SET stok = stok - ".$pr['jumlah']." WHERE id_produk = '".$pr['id_produk']."'";

        mysqli_query($koneksi, $sql_stok);
    }

    header("Location: pembayaran.php?id_transaksi=$id_transaksi");
    exit;

}

?>