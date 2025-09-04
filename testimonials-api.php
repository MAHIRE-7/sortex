<?php
header('Content-Type: application/json');
require_once 'config.php';

$testimonials = $pdo->query("SELECT name, title, testimonial FROM testimonials WHERE status = 'active' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($testimonials);
?>