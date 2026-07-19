<?php
// Pengecekan session yang benar agar tidak memicu Notice/Warning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Panggil file Model induk jika ada, lalu panggil SupplierModel
if (file_exists('models/Model.php')) {
    require_once 'models/Model.php';
}
require_once 'models/SupplierModel.php';

$supplierModel = new SupplierModel();

// Mengambil data supplier beserta jumlah produknya sesuai instruksi tugas
$suppliers = $supplierModel->getWithProductCount();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Supplier</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 5px 10px; text-decoration: none; color: blue; }
        .btn-add { background-color: #28a745; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; }
        .header-status { float: right; }
    </style>
</head>
<body>
<p style="margin-bottom: 25px;">
    <!-- Keluar folder controllers untuk kembali ke halaman utama barang -->
    <a href="../read.php" class="btn" style="padding: 0; margin-right: 15px;">&larr; Kembali ke Data Barang</a>
    <!-- Panggil form tambah melalui parameter action routing milik controller -->
    <a href="index.php?action=create" class="btn-add">Tambah Supplier Baru</a>
</p>

    <h2>Daftar Supplier</h2>
    
    <p style="margin-bottom: 25px;">
        <a href="edit.php?id=<?= $s['id'] ?>">Edit</a> | 
        <a href="delete.php?id=<?= $s['id'] ?>" onclick="return confirm('Yakin ingin menghapus supplier ini?')">Hapus</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Supplier</th>
                <th>Kontak Person</th>
                <th>No. Telepon</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Jumlah Produk</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($suppliers)): ?>
                <?php foreach ($suppliers as $s): ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($s['name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($s['contact_person']); ?></td>
                        <td><?php echo htmlspecialchars($s['phone']); ?></td>
                        <td><?php echo htmlspecialchars($s['email']); ?></td>
                        <td><?php echo htmlspecialchars($s['address']); ?></td>
                        <td align="center"><strong><?php echo $s['jumlah_produk']; ?></strong> item</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Data supplier tidak ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>