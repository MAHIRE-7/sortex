<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit();
}

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_article'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $author = $_POST['author'];
        
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadDir = '../images/';
            $image = $uploadDir . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $image);
            $image = 'images/' . basename($_FILES['image']['name']);
        }
        
        $stmt = $pdo->prepare("INSERT INTO articles (title, content, image, author) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $image, $author]);
    }
    
    if (isset($_POST['delete_article'])) {
        $id = $_POST['article_id'];
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt->execute([$id]);
    }
}

$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Articles Management</title>
    <style>
        body { font-family: 'Open Sans', Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus, textarea:focus { outline: none; border-color: #4d8c40; }
        textarea { min-height: 120px; resize: vertical; }
        button { background: #4d8c40; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; transition: background 0.3s; }
        button:hover { background: #3d7033; }
        .article { border: 1px solid #ddd; border-radius: 8px; margin-bottom: 25px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .article:hover { transform: translateY(-3px); }
        .article img { width: 100%; height: 220px; object-fit: cover; }
        .article-content { padding: 20px; }
        .article-content h3 { color: #4d8c40; margin-bottom: 10px; font-size: 1.3rem; }
        .article-content p { margin-bottom: 10px; line-height: 1.6; }
        .delete-btn { background: #e74c3c; margin-top: 15px; }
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
            <a href="logout.php">Logout</a>
        </div>
        
        <h1>Articles Management</h1>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Content:</label>
                <textarea name="content" rows="6" required></textarea>
            </div>
            <div class="form-group">
                <label>Image (optional):</label>
                <input type="file" name="image" accept="image/*">
            </div>
            <div class="form-group">
                <label>Author:</label>
                <input type="text" name="author" value="Admin" required>
            </div>
            <button type="submit" name="add_article">Add Article</button>
        </form>
        
        <div>
            <?php foreach ($articles as $article): ?>
            <div class="article">
                <?php if ($article['image']): ?>
                <img src="../<?php echo $article['image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                <?php endif; ?>
                <div class="article-content">
                    <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                    <p><strong>By:</strong> <?php echo htmlspecialchars($article['author']); ?> | <strong>Date:</strong> <?php echo date('M j, Y', strtotime($article['created_at'])); ?></p>
                    <p><?php echo nl2br(htmlspecialchars(substr($article['content'], 0, 200))); ?>...</p>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="article_id" value="<?php echo $article['id']; ?>">
                        <button type="submit" name="delete_article" class="delete-btn" onclick="return confirm('Delete this article?')">Delete</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>