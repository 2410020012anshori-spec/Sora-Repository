<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require 'Barang.php';

$barang = new Barang();
$id = $_GET['id'];
$barang->delete($id);

header('Location: read.php');
exit;
?>