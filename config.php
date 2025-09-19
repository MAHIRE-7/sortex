<?php
$host = 'sortexdb.cv2sg6wwejv9.us-east-2.rds.amazonaws.com';
$dbname = 'sortexdb';
$username = 'sortex_user';
$password = 'sortex_pass';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>