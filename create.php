<?php
// Cek Login Protection
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'Barang.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barang = new Barang();
    
    // Proses Upload Gambar
    $namaGambar = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $ekstensi = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $namaGambar = time() . '_' . uniqid() . '.' . $ekstensi; // Agar nama file unik
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $namaGambar);
    }

    $barang->create($_POST['nama'], $_POST['kategori'], $_POST['harga'], $_POST['stok'], $namaGambar);
    echo "<script>alert('Data berhasil ditambahkan!'); window.location='read.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Barang</title>
</head>
<body>
    <h2>Tambah Barang Baru</h2>
    <!-- PENTING: Harus pakai enctype="multipart/form-data" untuk upload file -->
    <form method="POST" enctype="multipart/form-data">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br>
        
        <label>Kategori:</label><br>
        <input type="text" name="kategori" required><br>
        
        <label>Harga:</label><br>
        <input type="number" step="0.01" name="harga" required><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stok" required><br>

        <label>Upload Gambar:</label><br>
        <input type="file" name="gambar" accept="image/*" required><br><br>
        
        <button type="submit">Tambah</button>
    </form>
    <br>
    <a href="read.php">Kembali ke Daftar Barang</a>
</body>
</html>