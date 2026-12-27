<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Penjualan ATK</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <main class="login-container">
        <h1>Sistem Penjualan ATK</h1>
        <p>Silakan login untuk melanjutkan</p>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') { ?>
            <p class="alert">Username atau password salah.</p>
        <?php } ?>

        <form action="proses/proses_login.php" method="POST">
            <label>Username</label>
            <input type="text" name="username" maxlength="30" required autofocus>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" name="login">Login</button>
        </form>
    </main>
</body>
</html>