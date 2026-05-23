<?php
session_start();
include 'db_connect.php';

// Check if product ID is provided
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = intval($_GET['id']); // Sanitize input

// Fetch product details using prepared statement
$query = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<div class='error-message'>Product not found!</div>";
    exit();
}

// Check if product is already liked by user
$is_liked = false;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $check_like = "SELECT * FROM likes WHERE user_id = ? AND product_id = ?";
    $stmt = mysqli_prepare($conn, $check_like);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($stmt);
    $is_liked = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Product Details</title>
    <link rel="stylesheet" href="pd.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Base Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f5f7fa;
    color: #2c3e50;
    line-height: 1.6;
}

/* Header Styles */
header {
    padding: 1.5rem;
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.back-btn {
    text-decoration: none;
    color: white;
    padding: 0.6rem 1.5rem;
    border-radius: 30px;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.back-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

/* Product Details Container */
.product-details-container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 2rem;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}

/* Product Image */
.product-image {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.product-image img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.3s ease;
}

.product-image:hover img {
    transform: scale(1.02);
}

/* Product Info */
.product-info {
    display: flex;
    flex-direction: column;
}

.product-info h2 {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.price {
    font-size: 1.8rem;
    font-weight: 600;
    color: #4CAF50;
    margin-bottom: 1.5rem;
}

.description {
    margin-bottom: 2rem;
    color: #555;
    line-height: 1.7;
}

/* Rating */
.rating {
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.rating span {
    font-weight: 500;
    color: #2c3e50;
}

.rating i {
    color: #FFA500;
    font-size: 1.2rem;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 1rem;
    margin-top: auto;
}

.btn {
    padding: 0.8rem 1.5rem;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    flex: 1;
}

.like-btn {
    background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
    color: white;
}

.like-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(255, 117, 140, 0.3);
}

.order-btn {
    background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
    color: white;
}

.order-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(76, 175, 80, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
    .product-details-container {
        grid-template-columns: 1fr;
        padding: 1.5rem;
        margin: 1rem;
        gap: 2rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .product-info h2 {
        font-size: 1.6rem;
    }
    
    .price {
        font-size: 1.5rem;
    }
}
.error-message {
            text-align: center;
            padding: 2rem;
            color: #d32f2f;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

<header>
    <a href="main.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</header>
<div class="product-details-container">
    <div class="product-image">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" 
             alt="<?php echo htmlspecialchars($product['name']); ?>">
    </div>

    <div class="product-info">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>
        <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>

        <div class="rating">
            <span>User Rating:</span>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
            <i class="far fa-star"></i>
            <span>(<?php echo rand(10, 100); ?> reviews)</span>
        </div>

        <!-- Like and Order Buttons -->
        <div class="action-buttons">
            <a href="like.php?product_id=<?php echo $product['id']; ?>" 
               class="btn like-btn <?php echo $is_liked ? 'liked' : ''; ?>">
                <i class="fas fa-heart"></i> 
                <?php echo $is_liked ? 'Liked' : 'Like'; ?>
            </a>
            <a href="order.php?product_id=<?php echo $product['id']; ?>" class="btn order-btn">
                <i class="fas fa-shopping-cart"></i> Order Now
            </a>
        </div>
    </div>
</div>

</body>
</html>