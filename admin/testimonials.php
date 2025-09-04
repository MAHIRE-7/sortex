<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}

require_once '../config.php';

if ($_POST && isset($_POST['add_testimonial'])) {
    $stmt = $pdo->prepare("INSERT INTO testimonials (name, title, testimonial) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['title'], $_POST['testimonial']]);
    $success = "Testimonial added successfully!";
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Testimonial deleted successfully!";
}

if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE testimonials SET status = CASE WHEN status = 'active' THEN 'inactive' ELSE 'active' END WHERE id = ?");
    $stmt->execute([$_GET['toggle']]);
    $success = "Testimonial status updated!";
}

$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Testimonials Management</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .testimonial-item { padding: 15px; border: 1px solid #ddd; margin-bottom: 10px; border-radius: 4px; }
        .testimonial-item.inactive { opacity: 0.5; }
        .toggle-btn { background: #f39c12; margin-right: 10px; }
        .delete-btn { background: #e74c3c; }
        .success { color: #27ae60; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Testimonials Management</h1>
    
    <?php if (isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <h2>Add New Testimonial</h2>
    <form method="post">
        <div class="form-group">
            <label for="name">Customer Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="title">Title/Position:</label>
            <input type="text" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="testimonial">Testimonial:</label>
            <textarea id="testimonial" name="testimonial" rows="4" required></textarea>
        </div>
        <button type="submit" name="add_testimonial" class="btn">Add Testimonial</button>
    </form>
    
    <h2>Current Testimonials</h2>
    <?php foreach ($testimonials as $testimonial): ?>
        <div class="testimonial-item <?php echo $testimonial['status'] === 'inactive' ? 'inactive' : ''; ?>">
            <div>
                <strong><?php echo htmlspecialchars($testimonial['name']); ?></strong> - <?php echo htmlspecialchars($testimonial['title']); ?>
                <br><em>"<?php echo htmlspecialchars($testimonial['testimonial']); ?>"</em>
                <br><small>Status: <?php echo ucfirst($testimonial['status']); ?> | Added: <?php echo date('M j, Y', strtotime($testimonial['created_at'])); ?></small>
            </div>
            <div style="margin-top: 10px;">
                <a href="?toggle=<?php echo $testimonial['id']; ?>" class="btn toggle-btn">
                    <?php echo $testimonial['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>
                </a>
                <a href="?delete=<?php echo $testimonial['id']; ?>" class="btn delete-btn" onclick="return confirm('Delete this testimonial?')">Delete</a>
            </div>
        </div>
    <?php endforeach; ?>
</body>
</html>