<?php
class Database {
    private $host = 'localhost';
    private $db = 'penjualan'; // Sudah disesuaikan dengan database lo
    private $user = 'root';
    private $pass = '';
    public $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO("mysql:host=$this->host;dbname=$this->db", $this->user, $this->pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Could not connect to the database " . $this->db . " : " . $e->getMessage());
        }
    }
}
?>