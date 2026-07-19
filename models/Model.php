<?php

class Model {
    protected $pdo;

    public function __construct() {
        // Memanggil file Config.php yang ada di folder utama (naik 1 tingkat)
        require_once __DIR__ . '/../Config.php';
        
        $db = new Database();
        $this->pdo = $db->pdo;
    }
}