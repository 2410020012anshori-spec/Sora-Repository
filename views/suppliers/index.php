<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definisikan BASE_URL untuk jalur aset layout
if (!defined('BASE_URL')) {
    define('BASE_URL', '..');
}

// Memanggil file layout sidebar navigasi global
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Supplier</h2>
        <a href="create.php" class="btn btn-success">
            <i class="fa-solid fa-plus"></i> Tambah Supplier
        </a>
    </div>

    <!-- Flash Message Success / Error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th>Name</th>
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th class="text-center">Products Count</th>
                        <th class="text-center" width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($suppliers)): ?>
                        <?php $no = 1; foreach ($suppliers as $s): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= htmlspecialchars($s['name']) ?></strong></td>
                                <td><?= htmlspecialchars($s['contact_person'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['phone'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($s['email'] ?? '-') ?></td>
                                <td class="text-center">
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($s['jumlah_produk']) ?> item</span>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-outline-warning btn-sm me-1" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="delete.php?id=<?= $s['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus supplier ini?')" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty State sesuai instruksi dosen -->
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fa-3x mb-3 d-block text-secondary"></i>
                                <span>Belum ada data supplier</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</div> <!-- Penutup dari .main-content yang dibuka di header.php -->

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>