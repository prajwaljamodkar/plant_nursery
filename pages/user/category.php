<?php
include '../../includes/db_connect.php';

if (isset($_GET['category_id'])) {
    $category_id = $_GET['category_id'];

    // Fetch category name
    $category_query = "SELECT name FROM categories WHERE id = ?";
    $stmt = mysqli_prepare($conn, $category_query);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $category_result = mysqli_stmt_get_result($stmt);
    $category = mysqli_fetch_assoc($category_result);
    $category_name = $category ? $category['name'] : "Unknown Category";

    // Fetch products in the selected category with stock info
    $query = "SELECT * FROM products WHERE category_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    echo "Category not selected.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Plant Nursery</title>
    <link rel="stylesheet" href="../../assets/css/category.css">

    <!-- Link to FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <!-- Top Navbar Section -->
        <div class="top-navbar">
            <!-- Follow Us Section (left side) -->
            <div class="follow-us">
                <a href="https://facebook.com" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="https://twitter.com" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="https://linkedin.com" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
            </div>

            <!-- Call Us Section (right side) -->
            <div class="call-us">
                <i class="fas fa-phone-alt"></i> <span>+1 234 567 890</span>
            </div>
        </div>

        <!-- Logo and Search Bar Section -->
        <div class="logo-search">
            <img src="../../assets/images/logo.jpg" alt="Flora Heaven Nursery" class="logo">
            <span class="nursery-name">Flora Heaven Nursery</span>
            <div class="search-container">
                <input type="text" class="search-bar" placeholder="Search for plants...">
                <button class="search-icon">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <nav class="main-nav">
        <ul class="left-nav">
            <li><a href="main.php">Home</a></li>
            <li><a href="category.php?category_id=1">Category</a></li>
            <li><a href="deal.html">Deal</a></li>
            <li><a href="about.php">About Us</a></li>
        </ul>
        <ul class="right-nav">
            <li><a href="like.php"><i class="fas fa-heart"></i></a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i></a></li>
            <li><a href="../auth/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>
    </header>    

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Choose Your Category</h2>
            <div class="categories-row">
                <!-- Clicking the category image redirects to category.php with category_id -->
                <div class="category-card">
                    <a href="category.php?category_id=1">
                        <img src="../../assets/images/categories/indoor.jpg" alt="Indoor Plants" class="category-img">
                    </a>
                    <p class="category-name">Indoor</p>
                </div>

                <div class="category-card">
                    <a href="category.php?category_id=2">
                        <img src="../../assets/images/categories/medicinal.jpg" alt="Medicinal Plants" class="category-img">
                    </a>
                    <p class="category-name">Medicinal</p>
                </div>

                <div class="category-card">
                    <a href="category.php?category_id=3">
                        <img src="../../assets/images/categories/fruits.jpg" alt="Fruit Plants" class="category-img">
                    </a>
                    <p class="category-name">Fruits</p>
                </div>

                <div class="category-card">
                    <a href="category.php?category_id=4">
                        <img src="../../assets/images/categories/flowers.jpg" alt="Flower Plants" class="category-img">
                    </a>
                    <p class="category-name">Flowers</p>
                </div>

                <div class="category-card">
                    <a href="category.php?category_id=5">
                        <img src="../../assets/images/categories/bonsai.jpg" alt="Bonsai Plants" class="category-img">
                    </a>
                    <p class="category-name">Bonsai</p>
                </div>

                <div class="category-card">
                    <a href="category.php?category_id=6">
                        <img src="../../assets/images/categories/cactus.jpg" alt="Cactus Plants" class="category-img">
                    </a>
                    <p class="category-name">Cactus</p>
                </div>

                <div class="category-card">
                    <a href="category.php?category_id=7">
                        <img src="../../assets/images/categories/religious.jfif" alt="Religious Plants" class="category-img">
                    </a>
                    <p class="category-name">Religious</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Selected Category Products -->
    <section class="products-section">
        <div class="container">
            <h2 class="section-title"><?php echo htmlspecialchars($category_name); ?> Plants</h2>
            <div class="products-container">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $is_out_of_stock = ($row['stock'] <= 0);
                        
                        echo '<div class="product">';
                        
                        if ($is_out_of_stock) {
                            echo '<div class="out-of-stock-badge">Sold Out</div>';
                        } elseif ($row['stock'] < 10) {
                            $alert_class = ($row['stock'] < 5) ? 'stock-alert' : 'stock-alert stock-warning';
                            echo '<div class="'.$alert_class.'">';
                            echo ($row['stock'] < 5) ? 'Only '.$row['stock'].' left!' : 'Low Stock';
                            echo '</div>';
                        }
                        
                        echo '<div class="product-image-container">';
                        echo '<img src="../../' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '">';
                        echo '</div>';
                        
                        echo '<p>' . htmlspecialchars($row["name"]) . '</p>';
                        echo '<p>Price: ₹' . number_format($row["price"], 2) . '</p>';
                        
                        // Like button (always enabled)
                        echo '<a href="like.php?product_id=' . $row["id"] . '" class="btn"><i class="fas fa-heart"></i> Like</a>';
                        
                        // Order button (disabled if out of stock)
                        if ($is_out_of_stock) {
                            echo '<a href="#" class="btn btn-disabled" onclick="return false;"><i class="fas fa-shopping-cart"></i> Sold Out</a>';
                        } else {
                            echo '<a href="order.php?product_id=' . $row["id"] . '" class="btn"><i class="fas fa-shopping-cart"></i> Order</a>';
                        }
                        
                        echo '</div>';
                    }
                } else {
                    echo '<div class="no-products-message">';
                    echo '<i class="fas fa-seedling"></i>';
                    echo '<p>No plants available in this category.</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <script src="../../assets/js/scripts.js"></script>
</body>
</html>