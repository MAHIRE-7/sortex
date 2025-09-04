<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: admin-login.php');
    exit();
}

require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_seasonal'])) {
        $product_name = $_POST['product_name'];
        $months = isset($_POST['months']) ? implode(',', $_POST['months']) : '';
        
        $stmt = $pdo->prepare("INSERT INTO seasonal_calendar (product_name, months) VALUES (?, ?)");
        $stmt->execute([$product_name, $months]);
    }
    
    if (isset($_POST['delete_seasonal'])) {
        $id = $_POST['seasonal_id'];
        $stmt = $pdo->prepare("DELETE FROM seasonal_calendar WHERE id = ?");
        $stmt->execute([$id]);
    }
}

$stmt = $pdo->query("SELECT * FROM seasonal_calendar ORDER BY product_name");
$seasonal = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seasonal Calendar Management</title>
    <style>
        body { font-family: 'Open Sans', Arial, sans-serif; margin: 20px; background: #f9f9f9; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus { outline: none; border-color: #4d8c40; }
        button { background: #4d8c40; color: white; padding: 12px 24px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; transition: background 0.3s; }
        button:hover { background: #3d7033; }
        .months-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 10px; }
        .month-checkbox { display: flex; align-items: center; }
        .month-checkbox input { width: auto; margin-right: 8px; }
        .seasonal-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .seasonal-table th, .seasonal-table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .seasonal-table th { background: #4d8c40; color: white; }
        .delete-btn { background: #e74c3c; margin-top: 10px; }
        .delete-btn:hover { background: #c0392b; }
        .nav { margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid #4d8c40; }
        .nav a { color: #4d8c40; text-decoration: none; margin-right: 20px; font-weight: 600; padding: 8px 0; }
        .nav a:hover { color: #3d7033; }
        h1 { color: #4d8c40; margin-bottom: 30px; }
    </style>
</head>
<body>

        
        <h1>Seasonal Calendar Management</h1>
        
        <form method="POST">
            <div class="form-group">
                <label>Product Name:</label>
                <input type="text" name="product_name" required>
            </div>
            <div class="form-group">
                <label>Available Months:</label>
                <div class="months-grid">
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="1"> January</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="2"> February</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="3"> March</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="4"> April</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="5"> May</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="6"> June</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="7"> July</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="8"> August</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="9"> September</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="10"> October</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="11"> November</div>
                    <div class="month-checkbox"><input type="checkbox" name="months[]" value="12"> December</div>
                </div>
            </div>
            <button type="submit" name="add_seasonal">Add Product</button>
        </form>
        
        <table class="seasonal-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Available Months</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($seasonal as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td>
                        <?php 
                        $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                        $availableMonths = explode(',', $item['months']);
                        $monthNames = array_map(function($m) use ($months) { return $months[(int)$m]; }, $availableMonths);
                        echo implode(', ', $monthNames);
                        ?>
                    </td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="seasonal_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" name="delete_seasonal" class="delete-btn" onclick="return confirm('Delete this item?')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>