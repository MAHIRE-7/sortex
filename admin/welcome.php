<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}

require_once '../config.php';

$productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$categoryCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f8f9fa; }
        .welcome-container { max-width: 800px; margin: 0 auto; }
        .welcome-header { text-align: center; margin-bottom: 40px; }
        .welcome-header h1 { color: #2c3e50; font-size: 2.5rem; margin-bottom: 10px; }
        .welcome-header p { color: #7f8c8d; font-size: 1.2rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .stat-number { font-size: 2rem; font-weight: bold; color: #3498db; }
        .stat-label { color: #7f8c8d; margin-top: 10px; }
        .quick-actions { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .quick-actions h3 { color: #2c3e50; margin-bottom: 20px; }
        .action-btn { display: inline-block; background: #3498db; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin-right: 15px; margin-bottom: 10px; }
        .action-btn:hover { background: #2980b9; }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-header">
            <h1>Welcome to Sortex Admin</h1>
            <p>Manage your products and categories efficiently</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $productCount; ?></div>
                <div class="stat-label">Total Products</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $categoryCount; ?></div>
                <div class="stat-label">Categories</div>
            </div>
        </div>
        
        <div class="quick-actions">
            <h3>Quick Actions</h3>
            <a href="#" onclick="parent.loadPage('admin-panel.php')" class="action-btn">Add New Product</a>
            <a href="#" onclick="parent.loadPage('categories.php')" class="action-btn">Manage Categories</a>
            <a href="#" onclick="parent.loadPage('orders.php')" class="action-btn">View Orders</a>
        </div>
    </div>
</body>
</html>