<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}

require_once '../config.php';

if ($_POST) {
    foreach ($_POST as $key => $value) {
        if ($key !== 'save_settings') {
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
    }
    $success = "Settings saved successfully!";
}

$settings = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Settings</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .settings-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; }
        .settings-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .success { color: #27ae60; margin-bottom: 20px; }
        .backup-btn { background: #f39c12; margin-left: 10px; }
    </style>
</head>
<body>
    <h1>Settings</h1>
    
    <?php if (isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form method="post">
        <div class="settings-grid">
            <div class="settings-card">
                <h3>Company Information</h3>
                <div class="form-group">
                    <label>Company Name:</label>
                    <input type="text" name="company_name" value="<?php echo htmlspecialchars($settings['company_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="company_email" value="<?php echo htmlspecialchars($settings['company_email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Phone:</label>
                    <input type="text" name="company_phone" value="<?php echo htmlspecialchars($settings['company_phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Address:</label>
                    <input type="text" name="company_address" value="<?php echo htmlspecialchars($settings['company_address'] ?? ''); ?>">
                </div>
            </div>
            
            <div class="settings-card">
                <h3>System Settings</h3>
                <div class="form-group">
                    <label>Backup Frequency:</label>
                    <select name="backup_frequency">
                        <option value="daily" <?php echo ($settings['backup_frequency'] ?? '') === 'daily' ? 'selected' : ''; ?>>Daily</option>
                        <option value="weekly" <?php echo ($settings['backup_frequency'] ?? '') === 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                        <option value="monthly" <?php echo ($settings['backup_frequency'] ?? '') === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                    </select>
                </div>
                <div style="margin-top: 20px;">
                    <button type="button" onclick="backupDatabase()" class="btn backup-btn">Backup Database</button>
                    <div id="backup-status" style="margin-top: 10px;"></div>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 30px;">
            <button type="submit" name="save_settings" class="btn">Save Settings</button>
        </div>
    </form>
    
    <script>
        function backupDatabase() {
            document.getElementById('backup-status').innerHTML = 'Creating backup...';
            fetch('backup.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('backup-status').innerHTML = '<span style="color: green;">Backup created: ' + data.filename + '</span>';
                    } else {
                        document.getElementById('backup-status').innerHTML = '<span style="color: red;">Backup failed</span>';
                    }
                });
        }
    </script>
</body>
</html>