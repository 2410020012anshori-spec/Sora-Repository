<?php 
if (!defined('BASE_URL')) define('BASE_URL', '../..');
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Riwayat Perubahan Stok</h2>
            <p class="text-muted">Audit trail log barang masuk dan keluar.</p>
        </div>
        <a href="restock.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Restock Barang
        </a>
    </div>

    <!-- Filter Bar Tanggal -->
    <div class="card shadow-sm border-0 mb-4 bg-light">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Dari Tanggal</label>
                    <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($_GET['from'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-secondary">Sampai Tanggal</label>
                    <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($_GET['to'] ?? '') ?>">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary flex-grow-1"><i class="fas fa-filter me-2"></i>Filter</button>
                    <a href="index.php" class="btn btn-outline-secondary"><i class="fas fa-undo"></i></a>
                </div>
            </form>
        </div>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <!-- Tabel Riwayat Perubahan Stok -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th>Product</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Reference</th>
                            <th>User</th>
                            <th class="px-4">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($movements)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="fas fa-history fa-2x mb-3 text-opacity-25 d-block"></i>
                                    Belum ada riwayat perubahan stok
                                </td>
                            </tr>
                        <?php else: $no = 1; foreach ($movements as $mov): ?>
                            <tr>
                                <td class="px-4 fw-bold text-secondary"><?= $no++ ?></td>
                                <td>
                                    <a href="history.php?id=<?= $mov['product_id'] ?>" class="text-decoration-none fw-semibold">
                                        <?= htmlspecialchars($mov['product_name']) ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="badge <?= $mov['type'] === 'in' ? 'bg-success' : 'bg-danger' ?> px-2 py-1.5 text-uppercase">
                                        <?= htmlspecialchars($mov['type']) ?>
                                    </span>
                                </td>
                                <td class="fw-bold <?= $mov['type'] === 'in' ? 'text-success' : 'text-danger' ?>">
                                    <?= $mov['type'] === 'in' ? '+' : '-' ?><?= htmlspecialchars($mov['quantity']) ?>
                                </td>
                                <td><code class="text-dark bg-light px-2 py-0.5 rounded"><?= htmlspecialchars($mov['reference'] ?? '-') ?></code></td>
                                <td><i class="fas fa-user-circle text-muted me-1"></i> <?= htmlspecialchars($mov['user_name']) ?></td>
                                <td class="px-4 text-muted small"><?= htmlspecialchars($mov['created_at']) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div> <!-- Penutup .main-content dari headerLayout -->
</body>
</html>