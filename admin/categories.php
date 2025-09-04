<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}

require_once '../config.php';

if ($_POST && isset($_POST['add_category'])) {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$_POST['name']]);
    $success = "Category added successfully!";
}

if ($_POST && isset($_POST['edit_category'])) {
    $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], $_POST['id']]);
    $success = "Category updated successfully!";
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Category deleted successfully!";
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Category Management</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .category-item { display: flex; justify-content: space-between; align-items: center; padding: 15px; border: 1px solid #ddd; margin-bottom: 10px; border-radius: 4px; }
        .edit-btn { background: #f39c12; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        .delete-btn { background: #e74c3c; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .success { color: #27ae60; margin-bottom: 20px; }
        .edit-form { display: none; }
    </style>
</head>
<body>
    <h1>Category Management</h1>
    
    <?php if (isset($success)): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <h2>Add New Category</h2>
    <form method="post">
        <div class="form-group">
            <label for="name">Category Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <button type="submit" name="add_category" class="btn">Add Category</button>
    </form>
    
    <h2>Existing Categories</h2>
    <?php foreach ($categories as $category): ?>
        <div class="category-item">
            <div>
                <strong id="name-<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></strong>
                <form method="post" class="edit-form" id="edit-<?php echo $category['id']; ?>">
                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                    <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                    <button type="submit" name="edit_category" class="btn">Save</button>
                    <button type="button" onclick="cancelEdit(<?php echo $category['id']; ?>)" class="btn">Cancel</button>
                </form>
            </div>
            <div>
                <button class="edit-btn" onclick="editCategory(<?php echo $category['id']; ?>)">Edit</button>
                <a href="?delete=<?php echo $category['id']; ?>" class="delete-btn" onclick="return confirm('Delete this category?')">Delete</a>
            </div>
        </div>
    <?php endforeach; ?>
    
    <script>
        function editCategory(id) {
            document.getElementById('name-' + id).style.display = 'none';
            document.getElementById('edit-' + id).style.display = 'block';
        }
        
        function cancelEdit(id) {
            document.getElementById('name-' + id).style.display = 'block';
            document.getElementById('edit-' + id).style.display = 'none';
        }
    </script>
</body>
</html>