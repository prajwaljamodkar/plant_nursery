<?php
session_start();
include 'db_connect.php';
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="dashboard-header">
        <h2>Admin Dashboard</h2>
        <p>Manage your plant nursery platform efficiently</p>
    </div>
    
    <div class="nav-grid">
        <!-- Upper Left Card -->
        <div class="nav-card">
            <i class="fas fa-clipboard-list"></i>
            <h3>Manage Orders</h3>
            <p>View and process customer orders</p>
            <a href="admin_orders.php" class="nav-btn">Go to Orders</a>
        </div>
        
        <!-- Upper Right Card -->
        <div class="nav-card order-records">
            <i class="fas fa-chart-line"></i>
            <h3>Order Records</h3>
            <p>Analyze sales and order history</p>
            <a href="admin_order_records.php" class="nav-btn">View Records</a>
        </div>
        
        <!-- Middle Left Card -->
        <div class="nav-card add-product">
            <i class="fas fa-plus-circle"></i>
            <h3>Add Product</h3>
            <p>Create new product listings</p>
            <a href="add_product.php" class="nav-btn">Add Product</a>
        </div>
        
        <!-- Middle Right Card -->
        <div class="nav-card stock-management">
            <i class="fas fa-boxes"></i>
            <h3>Stock Management</h3>
            <p>View and update product stock</p>
            <a href="stock_management.php" class="nav-btn">Manage Stock</a>
        </div>
        
        <!-- Lower Left Card -->
        <div class="nav-card statistics">
            <i class="fas fa-chart-pie"></i>
            <h3>Sales Statistics</h3>
            <p>View sales reports and analytics</p>
            <a href="sales_statistics.php" class="nav-btn">View Stats</a>
        </div>
        
        <!-- Lower Right Card -->
        <div class="nav-card logout">
            <i class="fas fa-sign-out-alt"></i>
            <h3>Logout</h3>
            <p>Securely end your session</p>
            <a href="admin_logout.php" class="nav-btn">Logout</a>
        </div>
    </div>
</body>
</html>