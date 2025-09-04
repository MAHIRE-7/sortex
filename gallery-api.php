<?php
require_once 'config.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC");
    $gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($gallery);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>