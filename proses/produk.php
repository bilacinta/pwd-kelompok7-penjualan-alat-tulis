<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../produk/data.php");
    exit;
}

require_once "../koneksi.php";

$aksi        = isset($_POST['aksi']) ? $_POST['aksi'] : '';
$nama_produk = isset($_POST['nama_produk']) ? trim($_POST['nama_produk']) : '';
$harga       = isset($_POST['harga']) ? trim($_POST['harga']) : '';
$stok        = isset($_POST['stok']) ? trim($_POST['stok']) : '';

$errors = array();

if (empty($nama_produk)) {
    $errors[] = "Nama produk tidak boleh kosong.";
} elseif (strlen($nama_produk) > 100) {
    $errors[] = "Nama produk maksimal 100 karakter.";
}

if ($harga === '') {
    $errors[] = "Harga tidak boleh kosong.";
} elseif (!is_numeric($harga) || (int)$harga < 0) {
    $errors[] = "Harga harus berupa angka dan tidak boleh negatif.";
}

if ($stok === '') {
    $errors[] = "Stok tidak boleh kosong.";
} elseif (!ctype_digit($stok)) {
    $errors[] = "Stok harus berupa angka bulat positif.";
}

$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    $harga_int = (int)$harga;
    $stok_int  = (int)$stok;

    if ($aksi === "tambah") {
        $sql  = "INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sii", $nama_produk, $harga_int, $stok_int);
            if (mysqli_stmt_execute($stmt)) {
                $berhasil = true;
            } else {
                $pesan_db = mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $pesan_db = mysqli_error($koneksi);
        }

        mysqli_close($koneksi);

        if ($berhasil) {
            header("Location: ../produk/data.php?status=sukses");
            exit;
        }
    } elseif ($aksi === "edit") {
        $id_produk = isset($_POST['id_produk']) ? (int)$_POST['id_produk'] : 0;

        $sql  = "UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "siii", $nama_produk, $harga_int, $stok_int, $id_produk);
            if (mysqli_stmt_execute($stmt)) {
                $berhasil = true;
            } else {
                $pesan_db = mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $pesan_db = mysqli_error($koneksi);
        }

        mysqli_close($koneksi);

        if ($berhasil) {
            header("Location: ../produk/data.php?status=sukses");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penyimpanan Data Produk</title>
</head>
<body>
    <?php if (!empty($errors)) { ?>
        <h2>Data tidak valid</h2>
        <p>Data belum dapat disimpan. Perbaiki kesalahan berikut:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?= htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>
    <?php } else { ?>
        <h2>Data gagal disimpan</h2>
        <p>Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL: <?= htmlspecialchars($pesan_db); ?></p>
    <?php } ?>

    <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
</body>
</html>