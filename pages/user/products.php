<?php
session_start();
include '../../includes/db_connect.php'; // Ensure this file contains a valid database connection

// Check if category_id is set in the URL
if (!isset($_GET['category_id'])) {
    echo "Category not found.";
    exit();
}

$category_id = intval($_GET['category_id']); // Sanitize input

// Fetch category name
$category_query = "SELECT name FROM categories WHERE id = $category_id";
$category_result = mysqli_query($conn, $category_query);
$category = mysqli_fetch_assoc($category_result);

if (!$category) {
    echo "Category not found.";
    exit();
}

// Fetch products in this category
$product_query = "SELECT * FROM products WHERE category_id = $category_id";
$product_result = mysqli_query($conn, $product_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category['name']; ?> - Products</title>
    <link rel="stylesheet" href="../../assets/css/main.css">
</head>
<body>

<header>
    <h1><?php echo $category['name']; ?> - Products</h1>
</header>

<section class="product-list">
    <?php
    if (mysqli_num_rows($product_result) > 0) {
        while ($row = mysqli_fetch_assoc($product_result)) {
            echo '<div class="product-card">
                    <img src="../../' . $row["image"] . '" alt="' . $row["name"] . '">
                    <p>' . $row["name"] . '</p>
                    <p>Price: Rs' . $row["price"] . '</p>
                  </div>';
        }
    } else {
        echo "<p>No products found in this category.</p>";
    }
    ?>
</section>

</body>
</html>
