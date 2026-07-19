<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f8f9fa; }
        .sidebar { width: 250px; background-color: #212529; color: white; padding-top: 20px; }
        .sidebar .nav-link { color: #adb5bd; padding: 10px 20px; display: block; text-decoration: none; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background-color: #343a40; }
        .main-content { flex: 1; padding: 20px; }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="px-3 mb-4">
            <h4 class="text-white">Aplikasi Gudang</h4>
            <small class="text-muted">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></small>
        </div>
        <nav class="nav flex-column">
            <!-- Tembak langsung jalur foldernya agar tidak kena 404 Not Found lagi -->
            <a class="nav-link" href="/uas-penjualan/dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>

            <!-- Menu Products -->
            <a class="nav-link" href="/uas-penjualan/read.php">
                <i class="fas fa-box me-2"></i> Products
            </a>
            
            <!-- Menu Suppliers -->
            <a class="nav-link" href="/uas-penjualan/suppliers/index.php">
                <i class="fas fa-truck me-2"></i> Suppliers
            </a>
            
            <!-- Menu Transactions -->
            <a class="nav-link" href="/uas-penjualan/transactions/index.php">
                <i class="fas fa-shopping-cart me-2"></i> Transactions
            </a>

            <!-- Menu Stock Movements -->
            <a class="nav-link" href="/uas-penjualan/stock/index.php">
                <i class="fas fa-arrow-trend-up me-2"></i> Stock Movements
            </a>
            
            <hr class="dropdown-divider bg-secondary mx-3 my-3">
            <a class="nav-link text-danger" href="/uas-penjualan/logout.php" onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Konten halaman akan masuk di dalam div ini -->
    <div class="main-content">