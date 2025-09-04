<?php
header('Content-Type: application/json');
require_once 'config.php';

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($products);
?>