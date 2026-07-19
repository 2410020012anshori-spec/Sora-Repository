<?php
require_once __DIR__ . '/../controllers/StockController.php';
$controller = new StockController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->storeRestock();
} else {
    $controller->restock();
}