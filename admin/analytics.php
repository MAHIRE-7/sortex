<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}

require_once '../config.php';

$categoryStats = $pdo->query("SELECT category, COUNT(*) as count FROM products GROUP BY category")->fetchAll();
$seasonalStats = $pdo->query("SELECT is_seasonal, COUNT(*) as count FROM products GROUP BY is_seasonal")->fetchAll();
$recentProducts = $pdo->query("SELECT name, category, created_at FROM products ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Analytics</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f8f9fa; }
        .analytics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .chart-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .chart-card h3 { margin-top: 0; color: #2c3e50; }
        .bar { height: 30px; margin: 10px 0; border-radius: 4px; position: relative; }
        .bar-label { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: white; font-weight: bold; }
        .bar-value { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: white; }
        .recent-list { list-style: none; padding: 0; }
        .recent-list li { padding: 10px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <h1>Analytics Dashboard</h1>
    
    <div class="analytics-grid">
        <div class="chart-card">
            <h3>Products by Category</h3>
            <?php 
            $maxCount = max(array_column($categoryStats, 'count'));
            $colors = ['#3498db', '#e74c3c', '#f39c12', '#27ae60', '#9b59b6'];
            foreach ($categoryStats as $i => $stat): 
                $width = ($stat['count'] / $maxCount) * 100;
                $color = $colors[$i % count($colors)];
            ?>
                <div class="bar" style="background: <?php echo $color; ?>; width: <?php echo $width; ?>%;">
                    <span class="bar-label"><?php echo ucfirst($stat['category']); ?></span>
                    <span class="bar-value"><?php echo $stat['count']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="chart-card">
            <h3>Seasonal vs Regular</h3>
            <?php foreach ($seasonalStats as $stat): 
                $label = $stat['is_seasonal'] ? 'Seasonal' : 'Regular';
                $width = ($stat['count'] / array_sum(array_column($seasonalStats, 'count'))) * 100;
                $color = $stat['is_seasonal'] ? '#f39c12' : '#3498db';
            ?>
                <div class="bar" style="background: <?php echo $color; ?>; width: <?php echo $width; ?>%;">
                    <span class="bar-label"><?php echo $label; ?></span>
                    <span class="bar-value"><?php echo $stat['count']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="chart-card">
            <h3>Recent Products</h3>
            <ul class="recent-list">
                <?php foreach ($recentProducts as $product): ?>
                    <li>
                        <span><?php echo htmlspecialchars($product['name']); ?></span>
                        <small><?php echo date('M j', strtotime($product['created_at'])); ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</body>
</html>