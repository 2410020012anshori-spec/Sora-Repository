<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/SupplierModel.php';

class ProductController {
    private $productModel;
    private $supplierModel;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->supplierModel = new SupplierModel();
    }

    // Tampilkan form tambah produk
    public function create() {
        // Ambil data supplier untuk dropdown select sesuai poin g
        $suppliers = $this->supplierModel->getAll();
        
        require_once __DIR__ . '/../views/products/form.php';
    }

    // Simpan produk baru
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'        => $_POST['name'] ?? '',
                'supplier_id' => !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null, // Ambil supplier_id
                'price'       => $_POST['price'] ?? 0,
                'stock'       => $_POST['stock'] ?? 0
            ];

            if (empty($data['name'])) {
                $_SESSION['error'] = "Nama Produk tidak boleh kosong!";
                header('Location: create.php');
                exit;
            }

            $insert = $this->productModel->create($data);
            if ($insert) {
                $_SESSION['success'] = "Produk berhasil ditambahkan!";
            } else {
                $_SESSION['error'] = "Gagal menambahkan produk.";
            }
            header('Location: index.php');
            exit;
        }
    }

    // Tampilkan form edit produk
    public function edit(int $id) {
        $product = $this->productModel->getById($id);
        if (!$product) {
            $_SESSION['error'] = "Produk tidak ditemukan!";
            header('Location: index.php');
            exit;
        }
        
        // Ambil data supplier untuk dropdown select sesuai poin g
        $suppliers = $this->supplierModel->getAll();

        require_once __DIR__ . '/../views/products/form.php';
    }

    // Simpan perubahan produk
    public function update(int $id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'        => $_POST['name'] ?? '',
                'supplier_id' => !empty($_POST['supplier_id']) ? $_POST['supplier_id'] : null, // Ambil supplier_id
                'price'       => $_POST['price'] ?? 0,
                'stock'       => $_POST['stock'] ?? 0
            ];

            $update = $this->productModel->update($id, $data);
            if ($update) {
                $_SESSION['success'] = "Produk berhasil diperbarui!";
            } else {
                $_SESSION['error'] = "Gagal memperbarui produk.";
            }
            header('Location: index.php');
            exit;
        }
    }
}