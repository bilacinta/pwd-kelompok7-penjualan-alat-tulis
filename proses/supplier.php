<?php 
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header ("Location: ../supplier/data.php");
    exit;
}

require_once "../koneksi.php";

$aksi           = isset($_POST['aksi']) ? $_POST['aksi'] : '';
$nama_supplier  = isset($_POST['nama_supplier']) ? trim($_POST['nama_supplier']) : '';
$no_hp          = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
$alamat         = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';

$errors = array();

if (empty($nama_supplier)) {
    $errors[] = "Nama supplier tidak boleh kosong.";
} elseif (strlen($nama_supplier) > 100) {
    $errors[] = "Nama supplier maksimal 100 karakter.";
}

if (empty($no_hp)) {
    $errors[] = "Nomor HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp) > 100) {
    $errors[] = "Nomor HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) < 10 || strlen($no_hp) > 16) {
    $errors[] = "Nomor HP harus antara 10 sampai 16 digit.";
}

if (empty($alamat)) {
    $errors[] = "Alamat tidak boleh kosong.";
}

$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    if ($aksi === "tambah") {
        $sql = "INSERT INTO supplier (nama_supplier, no_hp, alamat) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $nama_supplier, $no_hp, $alamat);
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

        if($berhasil) {
            header("Location: ../supplier/data.php?status=sukses");
            exit;
        }
    } elseif ($aksi === "edit") {
        $id_supplier = isset($_POST['id_supplier']) ? (int)$_POST['id_supplier'] : 0;

        $sql = "UPDATE supplier SET nama_supplier = ?, no_hp = ?, alamat = ? WHERE id_supplier = ?";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssi", $nama_supplier, $no_hp, $alamat, $id_supplier);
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
            header("Location: ../supplier/data.php?status=sukses");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penyimpanan Data Supplier</title>
</head>
<body>
    <?php if (!empty($errors)) { ?> 
        <h2>Data tidak valid</h2>
        <p>Data belum dapat disimpan, Perbaiki kesalahan berikut:</p>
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