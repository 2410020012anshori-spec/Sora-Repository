<?php
// Pastikan session dimulai untuk flash message
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi akses
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . '/../models/SupplierModel.php';

class SupplierController {
    private $supplierModel;

    public function __construct() {
        $this->supplierModel = new SupplierModel();
    }

    // 1. Tampilkan daftar supplier
    public function index() {
        $suppliers = $this->supplierModel->getWithProductCount();
        // Mengarahkan ke file view daftar supplier di dalam folder views/suppliers/
        require_once __DIR__ . '/../views/suppliers/index.php';
    }

    // 2. Tampilkan form tambah
    public function create() {
        // Mengarahkan ke file gabungan form.php di dalam folder views/suppliers/
        require_once __DIR__ . '/../views/suppliers/form.php';
    }

    // 3. Simpan supplier baru (POST)
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'           => $_POST['name'] ?? '',
                'contact_person' => $_POST['contact_person'] ?? '',
                'phone'          => $_POST['phone'] ?? '',
                'email'          => $_POST['email'] ?? '',
                'address'        => $_POST['address'] ?? ''
            ];

            // Validasi: name tidak boleh kosong
            if (empty($data['name'])) {
                $_SESSION['error'] = "Nama Supplier tidak boleh kosong!";
                header('Location: create.php');
                exit;
            }

            $insert = $this->supplierModel->create($data);
            if ($insert) {
                $_SESSION['success'] = "Supplier berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan supplier.";
            }
            
            // Redirect kembali ke index daftar supplier
            header('Location: index.php');
            exit;
        }
    }

    // 4. Tampilkan form edit
    public function edit(int $id) {
        $supplier = $this->supplierModel->getById($id);
        if (!$supplier) {
            $_SESSION['error'] = "Supplier tidak ditemukan!";
            header('Location: index.php');
            exit;
        }
        // Mengarahkan ke file gabungan form.php di dalam folder views/suppliers/
        require_once __DIR__ . '/../views/suppliers/form.php';
    }

    // 5. Simpan perubahan (POST)
    public function update(int $id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'           => $_POST['name'] ?? '',
                'contact_person' => $_POST['contact_person'] ?? '',
                'phone'          => $_POST['phone'] ?? '',
                'email'          => $_POST['email'] ?? '',
                'address'        => $_POST['address'] ?? ''
            ];

            // Validasi: name tidak boleh kosong
            if (empty($data['name'])) {
                $_SESSION['error'] = "Nama Supplier tidak boleh kosong!";
                header("Location: edit.php?id=$id");
                exit;
            }

            $update = $this->supplierModel->update($id, $data);
            if ($update) {
                $_SESSION['success'] = "Supplier berhasil diperbarui!";
            } else {
                $_SESSION['error'] = "Gagal memperbarui supplier.";
            }

            header('Location: index.php');
            exit;
        }
    }

    // 6. Hapus supplier
    public function destroy(int $id) {
        $delete = $this->supplierModel->delete($id);
        if ($delete) {
            $_SESSION['success'] = "Supplier berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus supplier.";
        }
        header('Location: index.php');
        exit;
    }
}