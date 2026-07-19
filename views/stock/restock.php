<?php 
if (!defined('BASE_URL')) define('BASE_URL', '../..');
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Form Restock Barang Masuk</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="restock.php">
                        <!-- Dropdown Pilih Produk -->
                        <div class="mb-4">
                            <label for="product_id" class="form-label fw-bold text-secondary">Pilih Produk</label>
                            <select id="product_id" name="product_id" class="form-select form-select-lg" required onchange="updateStockInfo()">
                                <option value="">-- Pilih Produk yang akan di-Restock --</option>
                                <?php foreach ($products as $p): ?>
                                    <option value="<?= $p['id'] ?>" data-stock="<?= $p['stock'] ?>">
                                        [<?= htmlspecialchars($p['id']) ?>] <?= htmlspecialchars($p['name']) ?> (Current stock: <?= htmlspecialchars($p['stock']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Info Realtime Stok Terpilih -->
                        <div id="info-stok" class="alert alert-info d-none mb-4">
                            <i class="fas fa-info-circle me-2"></i>Stok saat ini: <b id="current-stock-val">0</b> unit.
                        </div>

                        <!-- Input Jumlah Restock -->
                        <div class="mb-4">
                            <label for="quantity" class="form-label fw-bold text-secondary">Jumlah Masuk (Restock)</label>
                            <input type="number" id="quantity" name="quantity" class="form-control form-control-lg" min="1" placeholder="Masukkan angka minimal 1" required>
                        </div>

                        <!-- Catatan / Referensi -->
                        <div class="mb-4">
                            <label for="reference" class="form-label fw-bold text-secondary">Catatan / Referensi <span class="text-muted small">(Opsional)</span></label>
                            <input type="text" id="reference" name="reference" class="form-control text-muted" placeholder="Contoh: Restock manual gudang, Suplai Supplier A">
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <a href="index.php" class="btn btn-secondary px-4">Cancel</a>
                            <button type="submit" class="btn btn-success px-4">Save Restock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateStockInfo() {
    const select = document.getElementById('product_id');
    const infoDiv = document.getElementById('info-stok');
    const stockVal = document.getElementById('current-stock-val');
    
    if (select.value) {
        const currentStock = select.options[select.selectedIndex].getAttribute('data-stock');
        stockVal.innerText = currentStock;
        infoDiv.classList.remove('d-none');
    } else {
        infoDiv.classList.add('d-none');
    }
}
</script>
</div>
</body>
</html>