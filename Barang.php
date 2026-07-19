<?php
require 'Config.php';

class Barang {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->pdo;
    }

    // UPDATE: Ditambah parameter $gambar
    public function create($nama, $kategori, $harga, $stok, $gambar) {
        $sql = "INSERT INTO barang (nama, kategori, harga, stok, gambar) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$nama, $kategori, $harga, $stok, $gambar]);
    }

    // UPDATE: Ditambah fitur pencarian nama atau kategori
    public function read($search = '') {
        if ($search !== '') {
            $sql = "SELECT * FROM barang WHERE nama LIKE ? OR kategori LIKE ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(["%$search%", "%$search%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $sql = "SELECT * FROM barang";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    // UPDATE: Ditambah parameter $gambar
    public function update($id, $nama, $kategori, $harga, $stok, $gambar) {
        if ($gambar) {
            $sql = "UPDATE barang SET nama = ?, kategori = ?, harga = ?, stok = ?, gambar = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nama, $kategori, $harga, $stok, $gambar, $id]);
        } else {
            $sql = "UPDATE barang SET nama = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nama, $kategori, $harga, $stok, $id]);
        }
    }

    public function delete($id) {
        // Hapus file fisik gambar terlebih dahulu sebelum hapus data di DB
        $barang = $this->find($id);
        if ($barang && $barang['gambar'] && file_exists('uploads/' . $barang['gambar'])) {
            unlink('uploads/' . $barang['gambar']);
        }
        
        $sql = "DELETE FROM barang WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function find($id) {
        $sql = "SELECT * FROM barang WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>