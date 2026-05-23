<?php
session_start();
include '../../includes/db_connect.php'; // Include database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Plant Nursery</title>
    <link rel="stylesheet" href="../../assets/css/main.css">

    <!-- FontAwesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<header class="navbar">
    <div class="top-navbar">
        <div class="follow-us">
            <a href="https://facebook.com" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
            <a href="https://instagram.com" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
            <a href="https://twitter.com" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
            <a href="https://linkedin.com" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <div class="call-us">
            <i class="fas fa-phone-alt"></i> <span>+1 234 567 890</span>
        </div>
    </div>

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

<!-- Image Slider -->
<section class="image-slider">
    <div class="slider-container">
        <div class="slide"><img src="../../assets/images/banner-1.jpg" alt="Banner 1" class="slide-img"></div>
        <div class="slide"><img src="../../assets/images/banner-2.jpg" alt="Banner 2" class="slide-img"></div>
        <div class="slide"><img src="../../assets/images/banner-3.jpg" alt="Banner 3" class="slide-img"></div>
        <div class="slide"><img src="../../assets/images/banner-4.jpg" alt="Banner 4" class="slide-img"></div>
    </div>
</section>

<!-- Trending Products -->
<section class="trending-section">
    <div class="container">
        <h2 class="section-title">Trending Products</h2>
        <div class="trending-products">

            <?php
            $query = "SELECT * FROM products LIMIT 4"; // Fetch 4 trending products
            $result = mysqli_query($conn, $query);

           while ($row = mysqli_fetch_assoc($result)) {
    echo '<div class="product">
            <a href="product_details.php?id=' . $row["id"] . '">
                <img src="../../' . $row["image"] . '" alt="Product Image" class="product-img">
            </a>
            <p class="product-description">' . $row["name"] . '</p>
            <div class="prices">
                <span class="price">₹' . $row["price"] . '</span>
                <span class="old-price">₹' . ($row["price"] + 30) . '</span>
            </div>
                        <div class="rating">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                            <i class="fa fa-star-half-o"></i>
                        </div>
                    </div>';
            }
            ?>
            
        </div>
    </div>
</section>

<!-- Categories -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Categories</h2>
        <div class="categories-row">
            
             <?php
            // Fetch all categories except category_id 9
            $query = "SELECT * FROM categories WHERE id != 9";
            $result = mysqli_query($conn, $query);

            if(mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<div class="category-card">
                        <a href="category.php?category_id=' . $row["id"] . '">
                            <img src="../../' . htmlspecialchars($row["image"]) . '" alt="' . htmlspecialchars($row["name"]) . '" class="category-img">
                            <p class="category-name">' . htmlspecialchars($row["name"]) . '</p>
                        </a>
                    </div>';
                }
            } else {
                echo '<p class="no-categories">No categories found</p>';
            }
            ?>


        </div>
    </div>
</section>

<!-- Additional Icons Section Below Trending Products -->
<section class="icons-section">
    <div class="container">
        <div class="icons-row">
            <!-- Icon 1 -->
            <div class="icon">
                <img src="../../assets/images/icon-1.png" alt="Icon 1" class="icon-img">
                <p class="icon-title">Free Delivery</p>
                <p class="icon-description">On All Order</p>
            </div>
            <!-- Icon 2 -->
            <div class="icon">
                <img src="../../assets/images/icon-2.png" alt="Icon 2" class="icon-img">
                <p class="icon-title">Reasonable Prices</p>
                <p class="icon-description">On All Plants</p>
            </div>
            <!-- Icon 3 -->
            <div class="icon">
                <img src="../../assets/images/icon-3.png" alt="Icon 3" class="icon-img">
                <p class="icon-title">Discount &amp; Offers</p>
                <p class="icon-description">On All Orders</p>
            </div>
            <!-- Icon 4 -->
            <div class="icon">
                <img src="../../assets/images/icon-4.png" alt="Icon 4" class="icon-img">
                <p class="icon-title">Secure Payment</p>
                <p class="icon-description">Different methods to pay</p>
            </div>
        </div>
    </div>
</section>


<section class="blog-section">
    <h2 class="section-title">Our Latest Blogs</h2>
    <div class="blog-container">
        <!-- Blog 1 -->
        <div class="blog-item">
            <img src="../../assets/images/blog/blog1.jfif" alt="Blog 1 Image" class="blog-image">
            <h3 class="blog-title">Why we should be Thankful of every Single Tree ?</h3>
            <p class="blog-description">A single tree can take in an entire stadium worth of carbon dioxide from the air, reduces surrounding temperature up to 4 degrees, provide a home to a dozen birds and gives us oxygen for free. Planting a tree is one of the easiest and most powerful things you can do to have a positive impact on the environment.

            </p>
            <a href="blog1.html" class="visit-button">Visit</a>
        </div>

        <!-- Blog 2 -->
        <div class="blog-item">
            <img src="../../assets/images/blog/blog2.jpg" alt="Blog 2 Image" class="blog-image">
            <h3 class="blog-title">Here are Best Plant Gifts for upcoming Festive Season !</h3>
            <p class="blog-description">In India, festivals happen every other day. It is a land of celebrations, where gifting is a norm and highly anticipated. But do we really know what to get for every occasion? If you don't have any, plants are a terrific gift to give someone straight immediately to make their lips curl into a smile.

            </p>
            <a href="blog2.html" class="visit-button">Visit</a>
        </div>

        <!-- Blog 3 -->
        <div class="blog-item">
            <img src="../../assets/images/blog/blog3.webp" alt="Blog 3 Image" class="blog-image">
            <h3 class="blog-title">Go eco-friendly this Ganesh Utsav and have a Positive Impact !</h3>
            <p class="blog-description">In India, festivals happen every other day. It is a land of celebrations, where gifting is a norm and highly anticipated. But do we really know what to get for every occasion? If you don't have any, plants are a terrific gift to give someone straight immediately to make their lips curl into a smile.

            </p>
            <a href="blog3.html" class="visit-button">Visit</a>
        </div>
    </div>
</section>


<section class="care-section">
    <!-- Title Box -->
    <div class="care-title-box">
        <h2 class="care-title">Here is Information About How to Take Care of Plants!</h2>
    </div>

    <!-- Information Section -->
    <div class="care-container">
        <!-- Left Image -->
        <div class="care-image-container">
            <img src="../../assets/images/images.jfif" alt="Plant Care Image" class="care-image">
        </div>

        <!-- Right Text Information -->
        <div class="care-text-container">
            <h3 class="care-subtitle">How to Take Care of Your Plants</h3>
            <p class="care-description">
                Taking care of plants requires dedication and a bit of knowledge. First, ensure you provide the right amount of sunlight. 
                Most indoor plants thrive with indirect light, but some may need direct sunlight. Also, watering should be done carefully— 
                overwatering can cause root rot, while underwatering can cause the leaves to wilt.
            </p>
            <p class="care-description">
                The soil should be well-drained and free from any pests. Regularly check the leaves for any signs of disease or insects, and 
                trim any dead or yellowing leaves. With the right attention, your plants will flourish and bring beauty to your space.
            </p>
        </div>
    </div>
</section>




<script src="../../assets/js/scripts.js"></script>
</body>
</html>
