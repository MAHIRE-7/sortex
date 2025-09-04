<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders Management</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { color: #2c3e50; }
    </style>
</head>
<body>
    <h1>Orders Management</h1>
    <p>Order management functionality will be implemented here.</p>
</body>
</html>