<?php
session_start();
// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (file_exists('models/Model.php')) {
    require_once 'models/Model.php';
}
require_once 'models/SupplierModel.php';

$supplierModel = new SupplierModel();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Bungkus ke dalam array sesuai spesifikasi Model
    $data = [
        'name'           => $_POST['name'],
        'contact_person' => $_POST['contact_person'],
        'phone'          => $_POST['phone'],
        'email'          => $_POST['email'],
        'address'        => $_POST['address']
    ];

    if (empty($data['name'])) {
        $error = "Nama Supplier wajib diisi!";
    } else {
        // Panggil dengan melempar array data
        $insert = $supplierModel->create($data);
        if ($insert) {
            $success = "Supplier baru berhasil ditambahkan!";
            header("refresh:1.5;url=supplier_read.php");
        } else {
            $error = "Gagal menambahkan supplier.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Supplier Baru</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], textarea { width: 300px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-back { color: blue; text-decoration: none; margin-left: 10px; }
        .alert-error { color: red; }
        .alert-success { color: green; }
    </style>
</head>
<body>

    <h2>Tambah Supplier Baru</h2>

    <?php if (!empty($error)): ?><p class="alert-error"><?php echo $error; ?></p><?php endif; ?>
    <?php if (!empty($success)): ?><p class="alert-success"><?php echo $success; ?></p><?php endif; ?>

    <form method="POST" action="create.php">
    ... 
    <a href="index.php" class="btn-back">Batal</a>
            <label>Nama Supplier *</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Kontak Person</label>
            <input type="text" name="contact_person">
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="phone">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="address" rows="3"></textarea>
        </div>
        <button type="submit">Simpan Supplier</button>
        <a href="supplier_read.php" class="btn-back">Batal</a>
    </form>

</body>
</html>