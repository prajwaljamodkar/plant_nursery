<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle stock updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['bulk_update'])) {
        // Bulk update stock levels
        foreach ($_POST['stock'] as $product_id => $new_stock) {
            $product_id = intval($product_id);
            $new_stock = intval($new_stock);
            
            $stmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $stmt->bind_param("ii", $new_stock, $product_id);
            $stmt->execute();
        }
        $success_message = "Stock levels updated successfully!";
    }
}

// Get all categories for filter
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

// Get selected category filter
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;

// Build product query with optional category filter
$query = "SELECT p.id, p.name, p.stock, p.image, c.name as category_name, c.id as category_id 
          FROM products p 
          JOIN categories c ON p.category_id = c.id";
          
if ($category_filter > 0) {
    $query .= " WHERE p.category_id = $category_filter";
}
$query .= " ORDER BY p.stock ASC, p.name ASC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Stock Management</title>
    <link rel="stylesheet" href="stock_management.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* CSS from css 2 would be placed here */
        /* Alternatively, link to external CSS file */
    </style>
</head>
<body>
    <div class="stock-management-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-boxes"></i> Stock Management
            </h1>
            <a href="admin_dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="success-message" id="successMessage">
                <i class="fas fa-check-circle"></i>
                <?php echo $success_message; ?>
            </div>
            <script>
                // Show and hide success message
                setTimeout(() => {
                    document.getElementById('successMessage').style.display = 'none';
                }, 3000);
            </script>
        <?php endif; ?>
        
        <div class="filter-section">
            <form method="get" action="stock_management.php">
                <label for="category">Filter by Category:</label>
                <select name="category" id="category" class="category-filter" onchange="this.form.submit()">
                    <option value="0">All Categories</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>
            
            <div class="stock-summary">
                <?php 
                $total_products = mysqli_num_rows($result);
                $low_stock = 0;
                $out_of_stock = 0;
                
                if ($total_products > 0) {
                    mysqli_data_seek($result, 0); // Reset pointer
                    while ($row = mysqli_fetch_assoc($result)) {
                        if ($row['stock'] <= 0) $out_of_stock++;
                        elseif ($row['stock'] < 10) $low_stock++;
                    }
                    mysqli_data_seek($result, 0); // Reset pointer again
                }
                ?>
                <span><i class="fas fa-cubes"></i> Total: <?php echo $total_products; ?></span>
                <span class="stock-warning"><i class="fas fa-exclamation-triangle"></i> Low Stock: <?php echo $low_stock; ?></span>
                <span class="stock-out"><i class="fas fa-times-circle"></i> Out of Stock: <?php echo $out_of_stock; ?></span>
            </div>
        </div>
        
        <form method="post" action="stock_management.php">
            <table class="stock-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Update Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="<?php echo $row['stock'] <= 0 ? 'stock-out' : ($row['stock'] < 10 ? 'stock-low' : ''); ?>">
                                <td>
                                    <div class="product-info">
                                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-image">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                                <td><?php echo $row['stock']; ?></td>
                                <td>
                                    <input type="number" name="stock[<?php echo $row['id']; ?>]" 
                                           value="<?php echo $row['stock']; ?>" 
                                           min="0" 
                                           class="stock-input">
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 2rem;">
                                <i class="fas fa-box-open" style="font-size: 2rem; color: #ddd; margin-bottom: 1rem;"></i>
                                <p>No products found in this category</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div style="margin-top: 2rem; text-align: right;">
                    <button type="submit" name="bulk_update" class="update-btn">
                        <i class="fas fa-save"></i> Update All Stock Levels
                    </button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>