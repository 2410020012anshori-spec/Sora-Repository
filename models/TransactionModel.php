<?php
require_once __DIR__ . '/../config/database.php'; // Sesuaikan file koneksi databasemu

// Asumsi class Model utama sudah ada atau kita implementasikan method execute-nya
class TransactionModel {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    /**
     * Helper method execute untuk mencocokkan pola `$this->execute()` pada petunjuk gambar dosen
     */
    private function execute($sql, $types, ...$params) {
        // Jika database utama kamu memakai mysqli
        if ($this->db instanceof mysqli) {
            $stmt = $this->db->prepare($sql);
            if ($stmt) {
                $stmt->bind_param($types, ...$params);
                $result = $stmt->execute();
                $stmt->close();
                return $result;
            }
        } 
        // Jika database utama kamu memakai PDO (Fallback handling)
        else {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        }
        return false;
    }

    /**
     * Membuat data transaksi baru beserta detail item-nya
     */
    public function createTransaction(array $data, array $items, int $userId) {
        $code = $data['code']; // Kode transaksi, misal: TRX-2026-001
        $totalPrice = $data['total_price'];

        // 1. Insert data utama ke tabel transactions menggunakan method execute bawaan
        $sqlTx = "INSERT INTO transactions (code, total_price, user_id) VALUES (?, ?, ?)";
        $this->execute($sqlTx, 'sdi', $code, $totalPrice, $userId);

        // 2. Loop setiap item barang yang dibeli/dikeluarkan
        foreach ($items as $item) {
            // A. Memasukkan data ke tabel transaction_details
            $sqlDetail = "INSERT INTO transaction_details (transaction_code, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $this->execute($sqlDetail, 'siid', $code, $item['product_id'], $item['quantity'], $item['price']);

            // B. UPDATE pengurangan stok produk di database
            $sqlUpdateStock = "UPDATE products SET stock = stock - ? WHERE id = ?";
            $this->execute($sqlUpdateStock, 'ii', $item['quantity'], $item['product_id']);

            // C. CATAT KE TABLE stock_movements (Sesuai Persis dengan Petunjuk Gambar Poin b)
            $this->execute(
                "INSERT INTO stock_movements (product_id, type, quantity, reference, user_id)",
                "isis",
                $item['product_id'],
                $item['quantity'],
                $code, // reference: kode transaksi
                $userId
            );
        }

        return true;
    }
}