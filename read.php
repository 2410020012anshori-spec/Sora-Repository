<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 1. Panggil Header (Sidebar)
// Pastikan file header.php ada di lokasi yang benar
require_once __DIR__ . '/views/layouts/header.php'; 

// 2. Logika Barang
require_once 'Barang.php';
$barangObj = new Barang();
$search = isset($_GET['search']) ? $_GET['search'] : '';
$barangs = $barangObj->read($search);
?>

<!-- Konten Utama (di dalam div .main-content) -->
<div class="container-fluid mt-4">
    <div class="row mb-3">
        <div class="col">
            <h2>Daftar Barang</h2>
        </div>
    </div>
    
    <div class="mb-4">
        <a href="create.php" class="btn btn-success"><i class="fas fa-plus"></i> Tambah Barang Baru</a>
        <a href="suppliers/index.php" class="btn btn-primary"><i class="fas fa-truck"></i> Kelola Data Supplier</a>
    </div>
    
    <form method="GET" action="" class="mb-3">
        <div class="input-group" style="max-width: 300px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau kategori..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn btn-secondary">Cari</button>
            <?php if($search !== ''): ?>
                <a href="read.php" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($barangs) > 0): foreach ($barangs as $barang) : ?>
                        <tr>
                            <td><?= htmlspecialchars($barang['id']) ?></td>
                            <td>
                                <?php 
                                $pathGambar = 'uploads/' . $barang['gambar'];
                                if ($barang['gambar'] && file_exists($pathGambar)): ?>
                                    <img src="<?= htmlspecialchars($pathGambar) ?>" width="50" style="border-radius: 4px;">
                                <?php else: ?>
                                    <small class="text-muted">No Image</small>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($barang['nama']) ?></td>
                            <td><?= htmlspecialchars($barang['kategori']) ?></td>
                            <td><?= number_format($barang['harga'], 2) ?></td>
                            <td><?= htmlspecialchars($barang['stok']) ?></td>
                            <td>
                                <a href="update.php?id=<?= $barang['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete.php?id=<?= $barang['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="7" class="text-center">Data barang tidak ditemukan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Div .main-content ditutup di header.php, jadi tidak perlu ditambah lagi jika di header sudah ada -->
</div> 
</body>
</html>