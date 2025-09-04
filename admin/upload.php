<?php
session_start();
if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    exit('Unauthorized');
}

if ($_FILES['image']) {
    $uploadDir = '../images/';
    $fileName = basename($_FILES['image']['name']);
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        echo json_encode(['success' => true, 'path' => 'images/' . $fileName]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Upload failed']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No file selected']);
}
?>