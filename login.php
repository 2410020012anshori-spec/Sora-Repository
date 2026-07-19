<?php
session_start();
require 'Config.php';

// Kalau user udah login, langsung lempar ke halaman utama (read.php)
if (isset($_SESSION['login'])) {
    header("Location: read.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM tb_user WHERE username = ?";
    $stmt = $db->pdo->prepare($sql);
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifikasi password yang sudah di-hash (Sesuai instruksi tugas)
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $user['username'];
        header("Location: read.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Aplikasi Penjualan</title>
</head>
<body>
    <h2>Login Aplikasi</h2>
    
    <?php if (isset($error)) : ?>
        <p style="color: red;"><?= $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Login</button>
    </form>
    
    <br>
    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</body>
</html>