<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit;
}

require_once '../config.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if ($_POST && isset($_POST['add_product'])) {
    $stmt = $pdo->prepare("INSERT INTO products (name, category, description, image, growing_region, availability, is_seasonal) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['category'],
        $_POST['description'],
        $_POST['image'],
        $_POST['growing_region'],
        $_POST['availability'],
        isset($_POST['is_seasonal']) ? 1 : 0
    ]);
    $success = "Product added successfully!";
}

if ($_POST && isset($_POST['update_product'])) {
    $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, description=?, image=?, growing_region=?, availability=?, is_seasonal=? WHERE id=?");
    $stmt->execute([
        $_POST['name'],
        $_POST['category'],
        $_POST['description'],
        $_POST['image'],
        $_POST['growing_region'],
        $_POST['availability'],
        isset($_POST['is_seasonal']) ? 1 : 0,
        $_POST['product_id']
    ]);
    $success = "Product updated successfully!";
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    $success = "Product deleted successfully!";
}

$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sortex</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .admin-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .product-list {
            margin-top: 40px;
        }
        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #ddd;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .delete-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .success {
            color: #27ae60;
            margin-bottom: 20px;
        }
        .logout {
            float: right;
            background: #95a5a6;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        
        
        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <h2><?php echo $editProduct ? 'Update Product' : 'Add New Product'; ?></h2>
        <form method="post" enctype="multipart/form-data">
            <?php if ($editProduct): ?>
                <input type="hidden" name="product_id" value="<?php echo $editProduct['id']; ?>">
            <?php endif; ?>
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" value="<?php echo $editProduct ? htmlspecialchars($editProduct['name']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="category">Category:</label>
                <select id="category" name="category" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['name']); ?>" <?php echo ($editProduct && $editProduct['category'] == $category['name']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(ucfirst($category['name'])); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="3" required><?php echo $editProduct ? htmlspecialchars($editProduct['description']) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="image">Image:</label>
                <input type="file" id="image-file" name="image-file" accept="image/*" onchange="uploadImage()">
                <input type="text" id="image" name="image" value="<?php echo $editProduct ? htmlspecialchars($editProduct['image']) : ''; ?>" placeholder="images/product.jpg" required readonly>
                <div id="upload-status"></div>
                <?php if ($editProduct && $editProduct['image']): ?>
                    <img src="../<?php echo htmlspecialchars($editProduct['image']); ?>" alt="Current image" style="max-width: 100px; margin-top: 10px;">
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="growing_region">Growing Region:</label>
                <input type="text" id="growing_region" name="growing_region" value="<?php echo $editProduct ? htmlspecialchars($editProduct['growing_region']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label for="availability">Availability:</label>
                <input type="text" id="availability" name="availability" value="<?php echo $editProduct ? htmlspecialchars($editProduct['availability']) : ''; ?>" required>
            </div>
            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_seasonal" value="1" <?php echo ($editProduct && $editProduct['is_seasonal']) ? 'checked' : ''; ?>> Seasonal Product
                </label>
            </div>
            <button type="submit" name="<?php echo $editProduct ? 'update_product' : 'add_product'; ?>" class="btn">
                <?php echo $editProduct ? 'Update Product' : 'Add Product'; ?>
            </button>
            <?php if ($editProduct): ?>
                <a href="admin-panel.php" class="btn" style="background: #95a5a6; margin-left: 10px;">Cancel</a>
            <?php endif; ?>
        </form>
        
        <div class="product-list">
            <h2>Current Products</h2>
            <div style="margin-bottom: 20px;">
                <input type="text" id="search" placeholder="Search products..." style="padding: 10px; width: 300px; margin-right: 10px;">
                <select id="filter-category" style="padding: 10px;">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['name']); ?>"><?php echo htmlspecialchars(ucfirst($category['name'])); ?></option>
                    <?php endforeach; ?>
                </select>
                <label style="margin-left: 15px;"><input type="checkbox" id="filter-seasonal"> Seasonal Only</label>
            </div>
            <div id="product-container">
                <?php foreach ($products as $product): ?>
                    <div class="product-item" data-name="<?php echo strtolower($product['name']); ?>" data-category="<?php echo $product['category']; ?>" data-seasonal="<?php echo $product['is_seasonal'] ? '1' : '0'; ?>">
                        <div>
                            <strong><?php echo htmlspecialchars($product['name']); ?></strong> (<?php echo htmlspecialchars($product['category']); ?>)
                            <?php if ($product['is_seasonal']): ?><span style="color: #f39c12;"> ★ Seasonal</span><?php endif; ?>
                            <br><small><?php echo htmlspecialchars($product['description']); ?></small>
                        </div>
                        <div>
                            <input type="checkbox" class="product-select" value="<?php echo $product['id']; ?>" style="margin-right: 10px;">
                            <a href="?edit=<?php echo $product['id']; ?>" class="btn" style="background: #3498db; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; margin-right: 5px;">Edit</a>
                            <a href="?delete=<?php echo $product['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?')">Delete</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top: 20px;">
                <button onclick="bulkDelete()" class="delete-btn">Delete Selected</button>
                <select id="bulk-category" style="margin-left: 10px; padding: 8px;">
                    <option value="">Change Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo htmlspecialchars($category['name']); ?>"><?php echo htmlspecialchars(ucfirst($category['name'])); ?></option>
                    <?php endforeach; ?>
                </select>
                <button onclick="bulkCategory()" class="btn" style="margin-left: 5px;">Apply</button>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('search').addEventListener('input', filterProducts);
        document.getElementById('filter-category').addEventListener('change', filterProducts);
        document.getElementById('filter-seasonal').addEventListener('change', filterProducts);
        
        function filterProducts() {
            const search = document.getElementById('search').value.toLowerCase();
            const category = document.getElementById('filter-category').value;
            const seasonal = document.getElementById('filter-seasonal').checked;
            const products = document.querySelectorAll('.product-item');
            
            products.forEach(product => {
                const name = product.dataset.name;
                const prodCategory = product.dataset.category;
                const prodSeasonal = product.dataset.seasonal === '1';
                
                const matchSearch = name.includes(search);
                const matchCategory = !category || prodCategory === category;
                const matchSeasonal = !seasonal || prodSeasonal;
                
                product.style.display = matchSearch && matchCategory && matchSeasonal ? 'flex' : 'none';
            });
        }
        
        function bulkDelete() {
            const selected = Array.from(document.querySelectorAll('.product-select:checked')).map(cb => cb.value);
            if (selected.length === 0) return alert('No products selected');
            if (!confirm(`Delete ${selected.length} products?`)) return;
            
            fetch('bulk-operations.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'delete', ids: selected})
            }).then(() => location.reload());
        }
        
        function bulkCategory() {
            const selected = Array.from(document.querySelectorAll('.product-select:checked')).map(cb => cb.value);
            const category = document.getElementById('bulk-category').value;
            if (selected.length === 0) return alert('No products selected');
            if (!category) return alert('Select a category');
            
            fetch('bulk-operations.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'category', ids: selected, category: category})
            }).then(() => location.reload());
        }
        
        function uploadImage() {
            const fileInput = document.getElementById('image-file');
            const pathInput = document.getElementById('image');
            const status = document.getElementById('upload-status');
            
            if (fileInput.files.length > 0) {
                const formData = new FormData();
                formData.append('image', fileInput.files[0]);
                
                status.innerHTML = 'Uploading...';
                
                fetch('upload.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        pathInput.value = data.path;
                        status.innerHTML = '<span style="color: green;">Upload successful!</span>';
                    } else {
                        status.innerHTML = '<span style="color: red;">Upload failed: ' + data.error + '</span>';
                    }
                })
                .catch(error => {
                    status.innerHTML = '<span style="color: red;">Upload error</span>';
                });
            }
        }
    </script>
</body>
</html>