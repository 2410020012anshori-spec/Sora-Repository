<?php

require_once __DIR__ . '/Model.php';

class SupplierModel extends Model {

    // 1. Ambil semua supplier
    public function getAll() {
        $sql = "SELECT * FROM suppliers";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Ambil satu supplier berdasarkan ID
    public function getById(int $id) {
        $sql = "SELECT * FROM suppliers WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Tambah supplier baru
    public function create(array $data) {
        $sql = "INSERT INTO suppliers (name, contact_person, phone, email, address) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['contact_person'] ?? null,
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $data['address'] ?? null
        ]);
    }

    // 4. Edit supplier
    public function update(int $id, array $data) {
        $sql = "UPDATE suppliers SET name = ?, contact_person = ?, phone = ?, email = ?, address = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['contact_person'] ?? null,
            $data['phone'] ?? null,
            $data['email'] ?? null,
            $data['address'] ?? null,
            $id
        ]);
    }

    // 5. Hapus supplier
    public function delete(int $id) {
        $sql = "DELETE FROM suppliers WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    // 6. Hitung total supplier
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM suppliers";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    // 7. Ambil semua supplier + jumlah produk per supplier (JOIN + COUNT)
    // Catatan: Sesuai petunjuk, menggunakan LEFT JOIN barang/products
    public function getWithProductCount() {
        $sql = "SELECT s.*, COUNT(b.id) as jumlah_produk 
                FROM suppliers s 
                LEFT JOIN barang b ON s.id = b.supplier_id 
                GROUP BY s.id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}