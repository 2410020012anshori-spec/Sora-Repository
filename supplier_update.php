<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Variabel $supplier dikirim otomatis oleh SupplierController::edit()
if (!isset($supplier)) {
    header("Location: suppliers/index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Supplier</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], textarea { width: 300px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-back { color: blue; text-decoration: none; margin-left: 10px; }
        .alert-error { color: red; }
    </style>
</head>
<body>

    <h2>Edit Supplier</h2>

    <?php if (isset($_SESSION['error'])): ?>
        <p class="alert-error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <!-- Action mengarah ke file edit.php yang ada di folder suppliers -->
    <form method="POST" action="edit.php?id=<?= $supplier['id'] ?>">
        <div class="form-group">
            <label>Nama Supplier *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($supplier['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Kontak Person</label>
            <input type="text" name="contact_person" value="<?= htmlspecialchars($supplier['contact_person']) ?>">
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($supplier['phone']) ?>">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($supplier['email']) ?>">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="address" rows="3"><?= htmlspecialchars($supplier['address']) ?></textarea>
        </div>
        <button type="submit">Update Supplier</button>
        <a href="index.php" class="btn-back">Batal</a>
    </form>

</body>
</html>