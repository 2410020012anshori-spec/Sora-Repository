<?php

require_once __DIR__ . '/Model.php';

class StockMovementModel extends Model {

    /**
     * Ambil semua data movement + nama produk + nama user (JOIN)
     * Sudah disesuaikan ke tabel 'tb_user'
     */
    public function getAllWithProduct(): array {
        $sql = "SELECT sm.*, b.nama AS product_name, u.username AS user_name 
                FROM stock_movements sm
                JOIN barang b ON sm.product_id = b.id
                JOIN tb_user u ON sm.user_id = u.id
                ORDER BY sm.created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil riwayat movement untuk satu produk tertentu
     */
    public function getByProductId(int $productId): array {
        $sql = "SELECT sm.*, u.username AS user_name 
                FROM stock_movements sm
                JOIN tb_user u ON sm.user_id = u.id
                WHERE sm.product_id = ?
                ORDER BY sm.created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Catat pergerakan/movement stok baru
     */
    public function create(array $data): bool {
        $sql = "INSERT INTO stock_movements (product_id, type, quantity, reference, user_id) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['product_id'],
            $data['type'], 
            $data['quantity'],
            $data['reference'] ?? null,
            $data['user_id']
        ]);
    }

    /**
     * Filter data movement berdasarkan rentang tanggal tertentu
     */
    public function getByDateRange(string $from, string $to): array {
        $sql = "SELECT sm.*, b.nama AS product_name, u.username AS user_name 
                FROM stock_movements sm
                JOIN barang b ON sm.product_id = b.id
                JOIN tb_user u ON sm.user_id = u.id
                WHERE DATE(sm.created_at) BETWEEN ? AND ?
                ORDER BY sm.created_at DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$from, $to]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung total baris data pergerakan stok untuk Dashboard
     */
    public function count(): int {
        $sql = "SELECT COUNT(*) FROM stock_movements";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }
}