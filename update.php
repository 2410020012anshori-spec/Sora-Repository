<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'Barang.php';

$barangObj = new Barang();
$id = $_GET['id'];
$barangData = $barangObj->find($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaGambar = null;
    
    // Jika user mengupload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $ekstensi = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $namaGambar = time() . '_' . uniqid() . '.' . $ekstensi;
        move_uploaded_file($_FILES['gambar']['tmp_name'], 'uploads/' . $namaGambar);
        
        // Hapus gambar lama agar storage lokal bersih
        if ($barangData['gambar'] && file_exists('uploads/' . $barangData['gambar'])) {
            unlink('uploads/' . $barangData['gambar']);
        }
    }

    $barangObj->update($id, $_POST['nama'], $_POST['kategori'], $_POST['harga'], $_POST['stok'], $namaGambar);
    echo "<script>alert('Data berhasil diperbarui!'); window.location='read.php';</script>";
}

$barangData = $barangObj->find($id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Barang</title>
</head>
<body>
    <h2>Edit Barang</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($barangData['nama']) ?>" required><br>
        
        <label>Kategori:</label><br>
        <input type="text" name="kategori" value="<?= htmlspecialchars($barangData['kategori']) ?>" required><br>
        
        <label>Harga:</label><br>
        <input type="number" step="0.01" name="harga" value="<?= htmlspecialchars($barangData['harga']) ?>" required><br>
        
        <label>Stok:</label><br>
        <input type="number" name="stok" value="<?= htmlspecialchars($barangData['stok']) ?>" required><br>

        <label>Gambar Sekarang:</label><br>
        <?php if ($barangData['gambar']): ?>
            <img src="uploads/<?= $barangData['gambar'] ?>" width="100"><br>
        <?php endif; ?>
        <input type="file" name="gambar" accept="image/*"><br><small>*Biarkan kosong jika tidak ingin mengubah gambar</small><br><br>
        
        <button type="submit">Update</button>
    </form>
    <br>
    <a href="read.php">Kembali ke Daftar Barang</a>
</body>
</html>