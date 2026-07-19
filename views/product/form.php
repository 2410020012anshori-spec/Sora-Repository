<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isEdit = isset($product) && !empty($product);
$title = $isEdit ? 'Edit Product' : 'Add Product';
$actionUrl = $isEdit ? 'edit.php?id=' . $product['id'] : 'create.php';
?>

<!-- Panggil layout header global -->
<?php 
if (!defined('BASE_URL')) define('BASE_URL', '../..');
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><?= $title ?></h5>
                </div>
                <div class="card-body">
                    <!-- Flash Message Error -->
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="<?= $actionUrl ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold text-secondary">Product Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($isEdit ? $product['name'] : '') ?>" required>
                        </div>

                        <!-- Tambahan Field Supplier (Dropdown Select) Sesuai Instruksi Poin G -->
                        <div class="mb-3">
                            <label for="supplier_id" class="form-label fw-semibold text-secondary">Supplier</label>
                            <select id="supplier_id" name="supplier_id" class="form-select">
                                <option value="">- Pilih Supplier -</option>
                                <?php foreach ($suppliers as $sup): ?>
                                    <option value="<?= $sup['id'] ?>" <?= ($product['supplier_id'] ?? 0) == $sup['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($sup['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="price" class="form-label fw-semibold text-secondary">Price <span class="text-danger">*</span></label>
                            <input type="number" id="price" name="price" class="form-control" value="<?= htmlspecialchars($isEdit ? $product['price'] : '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="stock" class="form-label fw-semibold text-secondary">Stock <span class="text-danger">*</span></label>
                            <input type="number" id="stock" name="stock" class="form-control" value="<?= htmlspecialchars($isEdit ? $product['stock'] : '') ?>" required>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="index.php" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-success">
                                <?= $isEdit ? 'Save Changes' : 'Add Product' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</div> <!-- Penutup .main-content dari header -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>