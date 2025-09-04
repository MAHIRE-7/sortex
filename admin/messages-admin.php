<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit();
}

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_message'])) {
    $id = $_POST['message_id'];
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([$id]);
}

$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Messages</title>
    <style>
        body { font-family: 'Open Sans', Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .message { border: 1px solid #ddd; border-radius: 8px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
        .message-header { background: #4d8c40; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .message-content { padding: 20px; }
        .message-meta { color: #666; font-size: 0.9rem; margin-bottom: 15px; }
        .message-text { line-height: 1.6; margin-bottom: 15px; }
        .delete-btn { background: #e74c3c; color: white; padding: 8px 16px; border: none; border-radius: 4px; cursor: pointer; }
        .delete-btn:hover { background: #c0392b; }
        .nav { margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #4d8c40; }
        .nav a { color: #4d8c40; text-decoration: none; margin-right: 20px; font-weight: 600; padding: 8px 0; }
        .nav a:hover { color: #3d7033; }
        h1 { color: #4d8c40; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="gallery-admin.php">Gallery</a>
            <a href="articles-admin.php">Articles</a>
            <a href="seasonal-admin.php">Seasonal Calendar</a>
            <a href="messages-admin.php">Messages</a>
            <a href="logout.php">Logout</a>
        </div>
        
        <h1>Contact Messages (<?php echo count($messages); ?>)</h1>
        
        <?php if (empty($messages)): ?>
            <p>No messages yet.</p>
        <?php else: ?>
            <?php foreach ($messages as $message): ?>
            <div class="message">
                <div class="message-header">
                    <div>
                        <strong><?php echo htmlspecialchars($message['subject']); ?></strong>
                        <span style="margin-left: 20px; opacity: 0.8;"><?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?></span>
                    </div>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                        <button type="submit" name="delete_message" class="delete-btn" onclick="return confirm('Delete this message?')">Delete</button>
                    </form>
                </div>
                <div class="message-content">
                    <div class="message-meta">
                        <strong>From:</strong> <?php echo htmlspecialchars($message['name']); ?> 
                        (<a href="mailto:<?php echo htmlspecialchars($message['email']); ?>"><?php echo htmlspecialchars($message['email']); ?></a>)
                        <?php if ($message['phone']): ?>
                            | <strong>Phone:</strong> <?php echo htmlspecialchars($message['phone']); ?>
                        <?php endif; ?>
                    </div>
                    <div class="message-text">
                        <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>