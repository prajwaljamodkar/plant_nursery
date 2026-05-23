<?php
session_start();
include 'db_connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    die("<script>alert('Please log in to view liked products.'); window.location='login.php';</script>");
}

$user_id = $_SESSION['user_id'];

// Handle adding a liked product
if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    // Check if the product is already liked
    $check_query = "SELECT * FROM likes WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) == 0) {
        // Insert into likes table if not already liked
        $insert_query = "INSERT INTO likes (user_id, product_id) VALUES ($user_id, $product_id)";
        if (mysqli_query($conn, $insert_query)) {
            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        showNotification('Product added to your likes!', 'success');
                    });
                  </script>";
        } else {
            die("<script>alert('Error adding to likes: " . addslashes(mysqli_error($conn)) . "'); window.location='like.php';</script>");
        }
    } else {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    showNotification('Product already in your likes!', 'info');
                });
              </script>";
    }
}

// Handle unliking a product
if (isset($_POST['unlike'])) {
    $product_id = intval($_POST['product_id']);
    $delete_query = "DELETE FROM likes WHERE user_id = $user_id AND product_id = $product_id";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    showNotification('Product removed from your likes!', 'success');
                });
              </script>";
    } else {
        die("<script>alert('Error removing from likes: " . addslashes(mysqli_error($conn)) . "'); window.location='like.php';</script>");
    }
}

// Fetch liked products with additional details - REMOVED created_at from ORDER BY
$query = "SELECT p.id, p.name, p.image, p.price, p.description FROM products p
          INNER JOIN likes l ON p.id = l.product_id
          WHERE l.user_id = $user_id
          ORDER BY p.name ASC";  // Changed to order by product name instead
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Liked Products</title>
    <link rel="stylesheet" href="like.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
</head>
<body>
    <div class="like-container">
        <div class="like-header">
            <a href="main.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h2>
                <i class="fas fa-heart"></i> Your Liked Products
            </h2>
        </div>
        
        <div class="products-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" 
                             alt="<?php echo htmlspecialchars($row['name']); ?>" 
                             class="product-img">
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                            <span class="price">₹<?php echo number_format($row['price'], 2); ?></span>
                            <div class="product-actions">
                                <form method="post" action="like.php" style="flex: 1;">
                                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="unlike" class="btn btn-danger">
                                        <i class="fas fa-heart-broken"></i> Unlike
                                    </button>
                                </form>
                                <a href="order.php?product_id=<?php echo $row['id']; ?>" class="btn btn-primary">
                                    <i class="fas fa-shopping-cart"></i> Order
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>You haven't liked any products yet.</p>
                    <a href="products.php">
                        <i class="fas fa-store"></i> Browse Products
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check' : 'info'}-circle"></i>
                ${message}
                <button class="notification-close" onclick="this.parentElement.remove()">&times;</button>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }
    </script>
</body>
</html>