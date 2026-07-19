<?php

// 1. Panggil Model utama yang satu folder
require_once __DIR__ . '/Model.php';

// 2. Lakukan extends ke Model agar otomatis mendapatkan koneksi $this->pdo
class ProductModel extends Model {

    /**
     * Ambil semua data produk/barang
     */
    public function getAll(): array {
        $sql = "SELECT * FROM barang ORDER BY id DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil satu produk berdasarkan ID
     */
    public function getById(int $id) {
        $sql = "SELECT * FROM barang WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung total barang untuk statistik Dashboard
     */
    public function count(): int {
        $sql = "SELECT COUNT(*) FROM barang";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}