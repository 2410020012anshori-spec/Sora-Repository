<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) { 
    header('Location: ../login.php'); 
    exit; 
}

require_once __DIR__ . '/../controllers/SupplierController.php';

(new SupplierController())->index();