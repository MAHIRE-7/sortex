<?php
session_start();
if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    exit('Unauthorized');
}

require_once '../config.php';

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'];
$ids = $input['ids'];

if ($action === 'delete') {
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("DELETE FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
} elseif ($action === 'category') {
    $category = $input['category'];
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("UPDATE products SET category = ? WHERE id IN ($placeholders)");
    $stmt->execute(array_merge([$category], $ids));
}

echo json_encode(['success' => true]);
?>