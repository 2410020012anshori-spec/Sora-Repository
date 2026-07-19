<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) { 
    header('Location: ../login.php'); 
    exit; 
}

require_once __DIR__ . '/../controllers/SupplierController.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

(new SupplierController())->destroy($id);