<?php
require_once 'config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT * FROM seasonal_calendar ORDER BY product_name");
    $seasonal = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($seasonal);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>