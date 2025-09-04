<?php
session_start();
if (!isset($_SESSION['admin'])) {
    http_response_code(401);
    exit('Unauthorized');
}

$filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
$command = "mysqldump -u root -p sortex_db > ../backups/$filename";

if (!is_dir('../backups')) {
    mkdir('../backups', 0755, true);
}

exec($command, $output, $return_var);

if ($return_var === 0) {
    echo json_encode(['success' => true, 'filename' => $filename]);
} else {
    echo json_encode(['success' => false]);
}
?>