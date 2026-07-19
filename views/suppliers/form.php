<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah mode edit atau tambah
$isEdit = isset($supplier) && !empty($supplier);
$title = $isEdit ? 'Edit Supplier' : 'Add Supplier';
$actionUrl = $isEdit ? 'edit.php?id=' . $supplier['id'] : 'create.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><?= $title ?></h4>
                </div>
                <div class="card-body">
                    <!-- Flash Message Error jika validasi gagal -->
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="<?= $actionUrl ?>">
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">Nama Supplier <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($isEdit ? $supplier['name'] : '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kontak Person</label>
                            <input type="text" name="contact_person" class="form-control" value="<?= htmlspecialchars($isEdit ? $supplier['contact_person'] : '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($isEdit ? $supplier['phone'] : '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($isEdit ? $supplier['email'] : '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($isEdit ? $supplier['address'] : '') ?></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <a href="index.php" class="btn btn-secondary me-2">Cancel</a>
                            <button type="submit" class="btn btn-success">
                                <?= $isEdit ? 'Save Changes' : 'Add Supplier' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>