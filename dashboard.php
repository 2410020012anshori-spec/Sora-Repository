<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi halaman dashboard
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// 1. Ambil data statistik dari Model
require_once __DIR__ . '/models/SupplierModel.php';
require_once __DIR__ . '/models/StockMovementModel.php'; // Tambahkan ini
$supplierModel = new SupplierModel();
$stockMovementModel = new StockMovementModel(); // Tambahkan ini

$totalSuppliers = $supplierModel->count();
$totalMovements = $stockMovementModel->count(); // Tambahkan ini

$totalProducts = 0; 
$totalTransactions = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f8f9fa; font-family: Arial, sans-serif; }
        .sidebar { width: 250px; background-color: #212529; color: white; padding-top: 20px; }
        .sidebar .nav-link { color: #adb5bd; padding: 10px 20px; display: block; text-decoration: none; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background-color: #343a40; }
        .main-content { flex: 1; padding: 30px; }
        .card-supplier { border-left: 5px solid #20c997 !important; }
        .icon-supplier { color: #20c997; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="px-3 mb-4">
            <h4 class="text-white">Aplikasi Gudang</h4>
            <small class="text-muted">Halo, <b><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></b></small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link active" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a class="nav-link" href="read.php">
                <i class="fas fa-box me-2"></i> Products
            </a>
            <a class="nav-link" href="suppliers/index.php">
                <i class="fas fa-truck me-2"></i> Suppliers
            </a>
            <a class="nav-link" href="transactions/index.php">
                <i class="fas fa-shopping-cart me-2"></i> Transactions
            </a>
            <a class="nav-link" href="stock/index.php">
                <i class="fas fa-arrow-trend-up me-2"></i> Stock Movements
            </a>
            <hr class="bg-secondary mx-3 my-3">
            <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col">
                    <h2>Dashboard</h2>
                    <p class="text-muted">Selamat datang di sistem manajemen persediaan barang.</p>
                </div>
            </div>

            <!-- Row Statistik -->
            <div class="row">
                <!-- Card Total Products -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm border-0 border-start border-primary border-5">
                        <div class="card-body d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="text-muted text-uppercase small">Products</h6>
                                <h4 class="fw-bold mb-0"><?= $totalProducts ?></h4>
                            </div>
                            <i class="fas fa-box fa-2x text-primary opacity-50"></i>
                        </div>
                    </div>
                </div>

                <!-- Card Total Suppliers -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm border-0 card-supplier">
                        <div class="card-body d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="text-muted text-uppercase small">Suppliers</h6>
                                <h4 class="fw-bold mb-0"><?= htmlspecialchars($totalSuppliers) ?></h4>
                            </div>
                            <i class="fas fa-truck fa-2x icon-supplier opacity-75"></i>
                        </div>
                    </div>
                </div>

                <!-- Card Stock Movements (New Indigo Card) -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm border-0" style="border-left: 5px solid #6610f2;">
                        <div class="card-body d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="text-muted text-uppercase small">Movements</h6>
                                <h4 class="fw-bold mb-0"><?= htmlspecialchars($totalMovements) ?></h4>
                            </div>
                            <i class="fas fa-arrow-trend-up fa-2x" style="color: #6610f2;"></i>
                        </div>
                    </div>
                </div>

                <!-- Card Transactions -->
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm border-0 border-start border-warning border-5">
                        <div class="card-body d-flex justify-content-between align-items-center py-3">
                            <div>
                                <h6 class="text-muted text-uppercase small">Transactions</h6>
                                <h4 class="fw-bold mb-0"><?= $totalTransactions ?></h4>
                            </div>
                            <i class="fas fa-shopping-cart fa-2x text-warning opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>