<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sortex</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        body { margin: 0; font-family: Arial, sans-serif; }
        .dashboard-container { display: flex; height: 100vh; }
        .sidebar { width: 25%; background: #2c3e50; color: white; padding: 20px; display: flex; flex-direction: column; }
        .content { width: 75%; padding: 20px; background: #f8f9fa; }
        .sidebar h2 { margin-top: 0; color: #ecf0f1; }
        .menu-item { 
            display: block; 
            padding: 15px; 
            color: #ecf0f1; 
            text-decoration: none; 
            border-radius: 5px; 
            margin-bottom: 10px;
            transition: background 0.3s;
        }
        .menu-item:hover, .menu-item.active { background: #34495e; }
        .logout-btn { 
            background: #e74c3c; 
            color: white; 
            padding: 15px; 
            text-decoration: none; 
            border-radius: 5px; 
            margin-top: auto; 
            text-align: center;
        }
        iframe { width: 100%; height: 100%; border: none; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h2>Admin Panel</h2>
            <a href="#" class="menu-item" onclick="loadPage('welcome.php')">Dashboard</a>
            <a href="#" class="menu-item active" onclick="loadPage('admin-panel.php')">Product Management</a>
            <a href="#" class="menu-item" onclick="loadPage('categories.php')">Categories</a>
            <a href="#" class="menu-item" onclick="loadPage('gallery-admin.php')">Gallery</a>
            <a href="#" class="menu-item" onclick="loadPage('articles-admin.php')">Articles</a>
            <a href="#" class="menu-item" onclick="loadPage('seasonal-admin.php')">Seasonal Calendar</a>
            <a href="#" class="menu-item" onclick="loadPage('messages-admin.php')">Messages</a>
            <a href="#" class="menu-item" onclick="loadPage('analytics.php')">Analytics</a>
            <a href="#" class="menu-item" onclick="loadPage('newsletter.php')">Newsletter</a>
            <a href="#" class="menu-item" onclick="loadPage('testimonials.php')">Testimonials</a>
            <a href="#" class="menu-item" onclick="loadPage('orders.php')">Orders</a>
            <a href="#" class="menu-item" onclick="loadPage('users.php')">Users</a>
            <a href="#" class="menu-item" onclick="loadPage('settings.php')">Settings</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        <div class="content">
            <iframe id="content-frame" src="welcome.php"></iframe>
        </div>
    </div>
    
    <script>
        function loadPage(page) {
            document.getElementById('content-frame').src = page;
            document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
            event.target.classList.add('active');
        }
    </script>
</body>
</html>