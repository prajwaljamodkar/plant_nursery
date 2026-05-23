<?php
session_start();
include '../../includes/db_connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => 'pages/auth/login.php']);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_name'])) {
    $product_name = trim($_POST['product_name']);

    // Find product by name
    $stmt = mysqli_prepare($conn, "SELECT id, stock FROM products WHERE name = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $product_name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found. Please run the SQL setup first.']);
        exit();
    }

    if ($product['stock'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'Product is out of stock']);
        exit();
    }

    $product_id = $product['id'];

    // Insert or update quantity
    $sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)
            ON DUPLICATE KEY UPDATE quantity = quantity + 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);

    if (mysqli_stmt_execute($stmt)) {
        // Get updated cart count
        $count_stmt = mysqli_prepare($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
        mysqli_stmt_bind_param($count_stmt, "i", $user_id);
        mysqli_stmt_execute($count_stmt);
        $count_result = mysqli_stmt_get_result($count_stmt);
        $cart_count = mysqli_fetch_assoc($count_result)['total'] ?? 0;

        echo json_encode([
            'success' => true, 
            'message' => $product_name . ' added to cart!', 
            'cart_count' => intval($cart_count)
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add to cart']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
