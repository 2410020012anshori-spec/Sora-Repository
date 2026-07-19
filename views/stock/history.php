<?php 
if (!defined('BASE_URL')) define('BASE_URL', '../..');
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <!-- Header: nama produk + stok saat ini -->
            <h2>Riwayat: <?= htmlspecialchars($product['name']) ?></h2>
            <p class="text-muted mb-0">Stok Saat Ini: <span class="badge bg-info text-dark font-monospace"><?= htmlspecialchars($product['stock']) ?> unit</span></p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="px-4 py-3">Type</th>
                            <th>Quantity</th>
                            <th>Reference</th>
                            <th>User</th>
                            <th class="px-4">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($movements)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">Belum ada riwayat pergerakan stok untuk produk ini.</td>
                            </tr>
                        <?php else: foreach ($movements as $mov): ?>
                            <tr>
                                <td class="px-4">
                                    <span class="badge <?= $mov['type'] === 'in' ? 'bg-success' : 'bg-danger' ?> px-2 py-1">
                                        <?= htmlspecialchars($mov['type']) ?>
                                    </span>
                                </td>
                                <td class="fw-bold <?= $mov['type'] === 'in' ? 'text-success' : 'text-danger' ?>">
                                    <?= $mov['type'] === 'in' ? '+' : '-' ?><?= htmlspecialchars($mov['quantity']) ?>
                                </td>
                                <td><code class="text-dark bg-light px-2 py-0.5 rounded"><?= htmlspecialchars($mov['reference'] ?? '-') ?></code></td>
                                <td><?= htmlspecialchars($mov['user_name']) ?></td>
                                <td class="px-4 text-muted small"><?= htmlspecialchars($mov['created_at']) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</div>
</body>
</html>