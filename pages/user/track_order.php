<?php
include "../../includes/db_connect.php";

$order = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $query = mysqli_query($conn, "SELECT * FROM orders WHERE order_id='$order_id'");
    
    if ($query && mysqli_num_rows($query) > 0) {
        $order = mysqli_fetch_assoc($query);
    } else {
        $error = "No order found with this Order ID!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order</title>
    <link rel="stylesheet" href="../../assets/css/track_order.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="track-container">
        <div class="track-header">
            <h2>
                <i class="fas fa-truck"></i> Track Your Order
            </h2>
            <p>Enter your order ID to view order details and status</p>
        </div>
        
        <form class="track-form" method="POST">
            <div class="form-group">
                <label for="order_id">Order ID</label>
                <input type="text" id="order_id" name="order_id" required placeholder="Enter your order ID">
            </div>
            
            <button type="submit" class="track-btn">
                <i class="fas fa-search"></i> Track Order
            </button>
        </form>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($order): ?>
            <div class="order-details">
                <h3>
                    <i class="fas fa-file-invoice"></i> Order Details
                </h3>
                
                <table class="order-table">
                    <tr>
                        <th>Order ID</th>
                        <td><?php echo htmlspecialchars($order['order_id']); ?></td>
                    </tr>
                    <tr>
                        <th>Order Date</th>
                        <td><?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></td>
                    </tr>
                    <tr>
                        <th>Customer Name</th>
                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Mobile Number</th>
                        <td><?php echo htmlspecialchars($order['mobile_number']); ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td>
                            <?php echo htmlspecialchars($order['address']); ?><br>
                            <?php echo htmlspecialchars($order['village_city']); ?>, 
                            <?php echo htmlspecialchars($order['taluka']); ?><br>
                            <?php echo htmlspecialchars($order['district']); ?>, 
                            <?php echo htmlspecialchars($order['state']); ?> - 
                            <?php echo htmlspecialchars($order['pincode']); ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Payment Method</th>
                        <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                    </tr>
                    <tr>
                        <th>Order Status</th>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                                <?php echo htmlspecialchars($order['order_status']); ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>