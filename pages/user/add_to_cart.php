<?php
session_start();
include '../../includes/db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => '../auth/login.php']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle POST request (AJAX add to cart)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product']);
        exit();
    }

    // Check product exists and has stock
    $check = mysqli_prepare($conn, "SELECT stock FROM products WHERE id = ?");
    mysqli_stmt_bind_param($check, "i", $product_id);
    mysqli_stmt_execute($check);
    $product_result = mysqli_stmt_get_result($check);
    $product = mysqli_fetch_assoc($product_result);

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit();
    }

    if ($product['stock'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'Product is out of stock']);
        exit();
    }

    // Insert or update quantity in cart
    $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE quantity = quantity + ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiii", $user_id, $product_id, $quantity, $quantity);

    if (mysqli_stmt_execute($stmt)) {
        // Get updated cart count
        $count_query = mysqli_prepare($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        mysqli_stmt_bind_param($count_query, "i", $user_id);
        mysqli_stmt_execute($count_query);
        $count_result = mysqli_stmt_get_result($count_query);
        $cart_count = mysqli_fetch_assoc($count_result)['total'] ?? 0;

        echo json_encode(['success' => true, 'message' => 'Added to cart!', 'cart_count' => $cart_count]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add to cart']);
    }
    exit();
}

// Handle GET request (redirect-based add to cart)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;

    $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE quantity = quantity + ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiii", $user_id, $product_id, $quantity, $quantity);
    mysqli_stmt_execute($stmt);

    header("Location: cart.php");
    exit();
}
?>
