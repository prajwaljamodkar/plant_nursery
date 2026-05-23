<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

include '../../includes/db_connect.php';

$query_str = isset($_GET['query']) ? trim($_GET['query']) : '';

if ($query_str === '') {
    echo json_encode([]);
    exit();
}

$search_term = "%" . $query_str . "%";
$sql = "SELECT p.id, p.name, p.price, p.image, c.name as category_name FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?
        LIMIT 6";

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $search_term, $search_term, $search_term);
    mysqli_stmt_execute($stmt);
    $result_set = mysqli_stmt_get_result($stmt);
    
    $suggestions = [];
    while ($row = mysqli_fetch_assoc($result_set)) {
        $path = $row['image'];
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $img_url = $path;
        } else {
            $img_url = '../../' . $path;
        }
        
        $suggestions[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => floatval($row['price']),
            'image' => $img_url,
            'category' => $row['category_name']
        ];
    }
    
    echo json_encode($suggestions);
} else {
    echo json_encode(['error' => 'Database error']);
}
?>
