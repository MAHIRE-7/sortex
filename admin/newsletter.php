<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}

require_once '../config.php';
require_once '../email-config.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM newsletter_subscribers WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Subscriber deleted successfully!";
}

if ($_POST && isset($_POST['send_email'])) {
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    $subscribers = $pdo->query("SELECT email FROM newsletter_subscribers WHERE status = 'active'")->fetchAll();
    
    $count = 0;
    foreach ($subscribers as $subscriber) {
        if (sendEmail($subscriber['email'], $subject, $message)) {
            $count++;
        }
    }
    
    $success = "Email sent to $count subscribers!";
}

$subscribers = $pdo->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC")->fetchAll();
$totalSubscribers = count($subscribers);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Newsletter Management</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .stats { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; text-align: center; }
        .stats h3 { color: #3498db; font-size: 2rem; margin: 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .subscriber-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border: 1px solid #ddd; margin-bottom: 10px; border-radius: 4px; }
        .delete-btn { background: #e74c3c; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .success { color: #27ae60; margin-bottom: 20px; }
        .email-form { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
    </style>
</head>
<body>
    <h1>Newsletter Management</h1>
    
    <?php if (isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="stats">
        <h3><?php echo $totalSubscribers; ?></h3>
        <p>Total Subscribers</p>
    </div>
    
    <div class="email-form">
        <h2>Send Email to All Subscribers</h2>
        <form method="post">
            <div class="form-group">
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea id="message" name="message" rows="6" required></textarea>
            </div>
            <button type="submit" name="send_email" class="btn">Send Email</button>
        </form>
    </div>
    
    <h2>Subscribers List</h2>
    <?php foreach ($subscribers as $subscriber): ?>
        <div class="subscriber-item">
            <div>
                <strong><?php echo htmlspecialchars($subscriber['email']); ?></strong>
                <br><small>Subscribed: <?php echo date('M j, Y', strtotime($subscriber['subscribed_at'])); ?></small>
            </div>
            <a href="?delete=<?php echo $subscriber['id']; ?>" class="delete-btn" onclick="return confirm('Delete this subscriber?')">Delete</a>
        </div>
    <?php endforeach; ?>
</body>
</html>