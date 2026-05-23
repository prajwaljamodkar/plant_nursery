<?php
session_start();
include 'db_connect.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all orders with user and product details
$query = "SELECT 
            o.order_id, 
            u.name AS user_name, 
            p.name AS product_name, 
            o.quantity, 
            o.order_date, 
            o.address,
            o.village_city,
            o.district,
            o.state,
            o.pincode
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN products p ON o.product_id = p.id
          ORDER BY o.order_date DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Records</title>
    <link rel="stylesheet" href="a_order_records.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="records-container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-clipboard-list"></i> Order Records
            </h1>
            <a href="admin_dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="records-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User Name</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Date</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><span class="badge">#<?php echo $row['order_id']; ?></span></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo date('d M Y, h:i A', strtotime($row['order_date'])); ?></td>
                        <td class="address-cell" title="<?php echo htmlspecialchars($row['address'].', '.$row['village_city'].', '.$row['district'].', '.$row['state'].' - '.$row['pincode']); ?>">
                            <?php echo htmlspecialchars($row['village_city'].', '.$row['district']); ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>