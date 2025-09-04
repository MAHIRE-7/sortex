<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit();
}

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_gallery'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadDir = '../images/';
            $image = $uploadDir . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $image);
            $image = 'images/' . basename($_FILES['image']['name']);
        }
        
        $stmt = $pdo->prepare("INSERT INTO gallery (title, image, description) VALUES (?, ?, ?)");
        $stmt->execute([$title, $image, $description]);
    }
    
    if (isset($_POST['delete_gallery'])) {
        $id = $_POST['gallery_id'];
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
    }
}

$stmt = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC");
$gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gallery Management</title>
    <style>
        body { font-family: 'Open Sans', Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus, textarea:focus { outline: none; border-color: #4d8c40; }
        button { background: #4d8c40; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; transition: background 0.3s; }
        button:hover { background: #3d7033; }
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; margin-top: 30px; }
        .gallery-item { border: 1px solid #ddd; border-radius: 8px; overflow: hidden; box-shadow: 0 3px 10px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .gallery-item:hover { transform: translateY(-3px); }
        .gallery-item img { width: 100%; height: 180px; object-fit: cover; }
        .gallery-content { padding: 15px; }
        .gallery-content h3 { color: #4d8c40; margin-bottom: 8px; }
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
       
        
        <h1>Gallery Management</h1>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Title (Optional):</label>
                <input type="text" name="title">
            </div>
            <div class="form-group">
                <label>Image:</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            <div class="form-group">
                <label>Description:</label>
                <textarea name="description" rows="3"></textarea>
            </div>
            <button type="submit" name="add_gallery">Add to Gallery</button>
        </form>
        
        <div class="gallery-grid">
            <?php foreach ($gallery as $item): ?>
            <div class="gallery-item">
                <img src="../<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                <div class="gallery-content">
                    <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                    <p><?php echo htmlspecialchars($item['description']); ?></p>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="gallery_id" value="<?php echo $item['id']; ?>">
                        <button type="submit" name="delete_gallery" class="delete-btn" onclick="return confirm('Delete this item?')">Delete</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>