<?php
session_start();
require 'Config.php';

// Kalau user udah login, langsung lempar ke halaman utama
if (isset($_SESSION['login'])) {
    header("Location: read.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi: Pastikan password dan konfirmasi password cocok
    if ($password !== $confirm_password) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        // Cek apakah username sudah terdaftar
        $sqlCheck = "SELECT * FROM tb_user WHERE username = ?";
        $stmtCheck = $db->pdo->prepare($sqlCheck);
        $stmtCheck->execute([$username]);
        
        if ($stmtCheck->rowCount() > 0) {
            $error = "Username sudah digunakan, pilih username lain!";
        } else {
            // HASH PASSWORD (Wajib sesuai instruksi soal nomor 3)
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan ke database
            $sqlInsert = "INSERT INTO tb_user (username, password) VALUES (?, ?)";
            $stmtInsert = $db->pdo->prepare($sqlInsert);
            
            if ($stmtInsert->execute([$username, $passwordHash])) {
                echo "<script>alert('Pendaftaran berhasil! Silakan login.'); window.location='login.php';</script>";
                exit;
            } else {
                $error = "Gagal mendaftarkan akun.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun Baru</title>
</head>
<body>
    <h2>Pendaftaran Akun</h2>
    <?php if (isset($error)) : ?>
        <p style="color: red;"><?= $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Konfirmasi Password:</label><br>
        <input type="password" name="confirm_password" required><br><br>
        
        <button type="submit">Daftar Sekarang</button>
    </form>
    <br>
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</body>
</html>