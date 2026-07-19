<?php
require_once 'Config.php';

class Supplier {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->pdo;
    }

    // Fungsi untuk menambah data supplier ke database
    public function create($name, $contact_person, $phone, $email, $address) {
        $sql = "INSERT INTO suppliers (name, contact_person, phone, email, address) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$name, $contact_person, $phone, $email, $address]);
    }

    // Fungsi untuk mengambil semua data supplier (Bisa dipakai untuk fitur pencarian)
    public function read($search = '') {
        if ($search !== '') {
            $sql = "SELECT * FROM suppliers WHERE name LIKE ? OR contact_person LIKE ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["%$search%", "%$search%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $sql = "SELECT * FROM suppliers";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    // Fungsi untuk mengambil 1 data supplier berdasarkan ID (nanti dipakai pas edit/hapus)
    public function find($id) {
        $sql = "SELECT * FROM suppliers WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Fungsi untuk memperbarui data supplier
    public function update($id, $name, $contact_person, $phone, $email, $address) {
        $sql = "UPDATE suppliers SET name = ?, contact_person = ?, phone = ?, email = ?, address = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$name, $contact_person, $phone, $email, $address, $id]);
    }

    // Fungsi untuk menghapus supplier
    public function delete($id) {
        $sql = "DELETE FROM suppliers WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>