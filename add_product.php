<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add New Product</title>
    <link rel="stylesheet" href="a_p.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     
</head>
<body>
    <div class="product-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-seedling"></i> Add New Plant
            </h1>
            <a href="admin_dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <!-- Notification Area -->
        <?php if (isset($_SESSION['success'])): ?>
            <div id="notification" class="notification success">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                <button class="notification-close">&times;</button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div id="notification" class="notification error">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                <button class="notification-close">&times;</button>
            </div>
        <?php endif; ?>
        
        <form class="product-form" action="process_product.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Plant Name</label>
                <input type="text" id="name" name="name" required placeholder="Enter plant name">
            </div>
            
            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category_id" required>
                    <?php
                    $categories = $conn->query("SELECT * FROM categories");
                    while($row = $categories->fetch_assoc()):
                    ?>
                    <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="price">Price (₹)</label>
                <input type="number" id="price" name="price" step="0.01" required placeholder="0.00">
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required placeholder="Enter plant description"></textarea>
            </div>
            
            <div class="form-group">
                <label for="image">Plant Image</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                <small>Max size: 2MB | Formats: JPG, PNG, WEBP</small>
            </div>
            
            <button type="submit" class="submit-btn">
                <i class="fas fa-plus-circle"></i> Add Plant
            </button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show notification if exists
            const notification = document.getElementById('notification');
            if (notification) {
                notification.style.display = 'flex';
            }
            
            // Close notification button
            const closeButtons = document.querySelectorAll('.notification-close');
            closeButtons.forEach(button => {
                button.addEventListener('click', function() {
                    this.parentElement.style.display = 'none';
                });
            });
            
            // Auto-hide notification after 5 seconds
            if (notification) {
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 5000);
            }
        });
    </script>
</body>
</html>