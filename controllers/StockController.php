<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../models/StockMovementModel.php';
require_once __DIR__ . '/../models/ProductModel.php';

class StockController {
    private $movementModel;
    private $productModel;

    public function __construct() {
        $this->movementModel = new StockMovementModel();
        $this->productModel = new ProductModel();
        
        // Proteksi login
        if (!isset($_SESSION['login'])) {
            header("Location: ../login.php");
            exit;
        }
    }

    // Menampilkan semua riwayat pergerakan stok (Poin d & e)
    public function index() {
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';

        if (!empty($from) && !empty($to)) {
            $movements = $this->movementModel->getByDateRange($from, $to);
        } else {
            $movements = $this->movementModel->getAllWithProduct();
        }

        require_once __DIR__ . '/../views/stock/index.php';
    }

    // Menampilkan form restock barang
    public function restock() {
        // Asumsi ProductModel kamu memiliki fungsi getAll() untuk mengambil semua produk
        // Jika namanya berbeda (misal read() atau getAllProducts()), silakan sesuaikan
        $products = [];
        if (method_exists($this->productModel, 'getAll')) {
            $products = $this->productModel->getAll();
        } else {
            // Fallback query jika di ProductModel belum didefinisikan fungsi getAll()
            global $conn;
            $stmt = $conn->prepare("SELECT * FROM products ORDER BY name ASC");
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require_once __DIR__ . '/../views/stock/restock.php';
    }

    // Menyimpan data proses restock (POST)
    public function storeRestock() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 0);
            $reference = $_POST['reference'] ?? 'Restock manual';
            $userId = (int)($_SESSION['user_id'] ?? 1); // Ambil ID user dari session login

            if ($productId <= 0 || $quantity <= 0) {
                $_SESSION['error'] = "Produk dan jumlah restock harus valid!";
                header("Location: restock.php");
                exit;
            }

            // 1. Update Tambah Stok di tabel products
            global $conn;
            $stmtUpdate = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            $stmtUpdate->execute([$quantity, $productId]);

            // 2. Catat audit trail 'in' ke tabel stock_movements melalui model
            $this->movementModel->create([
                'product_id' => $productId,
                'type' => 'in',
                'quantity' => $quantity,
                'reference' => $reference,
                'user_id' => $userId
            ]);

            $_SESSION['success'] = "Stok berhasil ditambahkan (Restock)!";
            header("Location: index.php");
            exit;
        }
    }

    // Menampilkan riwayat pergerakan stok spesifik per satu produk
    public function history($productId) {
        $productId = (int)$productId;
        $product = $this->productModel->getById($productId);
        
        if (!$product) {
            $_SESSION['error'] = "Produk tidak ditemukan!";
            header("Location: index.php");
            exit;
        }

        $movements = $this->movementModel->getByProductId($productId);
        require_once __DIR__ . '/../views/stock/history.php';
    }
}