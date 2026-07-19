<?php
require_once __DIR__ . '/../controllers/StockController.php';
$id = $_GET['id'] ?? 0;
(new StockController())->history($id);