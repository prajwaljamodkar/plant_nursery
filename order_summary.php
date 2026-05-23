<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    echo "<div class='error'>Invalid Order ID!</div>";
    exit();
}

$order_id = $_GET['order_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $alternate_number = $_POST['alternate_number'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $taluka = $_POST['taluka'];
    $village_city = $_POST['village_city'];
    $quantity = $_POST['quantity'];
    $payment_method = $_POST['payment_method'];

    $update_sql = "UPDATE orders SET 
                   full_name='$full_name', mobile_number='$mobile_number', alternate_number='$alternate_number',
                   address='$address', pincode='$pincode', state='$state', district='$district',
                   taluka='$taluka', village_city='$village_city', quantity='$quantity', payment_method='$payment_method'
                   WHERE order_id='$order_id'";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    showNotification('Order updated successfully!', 'success');
                });
              </script>";
    } else {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    showNotification('Error updating order: " . addslashes(mysqli_error($conn)) . "', 'error');
                });
              </script>";
    }
}

$sql = "SELECT * FROM orders WHERE order_id='$order_id'";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo "<div class='error'>Order not found!</div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary</title>
    <link rel="stylesheet" href="order_summary.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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

/* Container Styles */
.summary-container {
    max-width: 800px;
    margin: 2rem auto;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    padding: 2rem;
    position: relative;
}

/* Header Styles */
.summary-header {
    text-align: center;
    margin-bottom: 2rem;
}

.summary-header h2 {
    font-size: 1.8rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.8rem;
}

.order-id {
    background: #e3f2fd;
    color: #1976d2;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-weight: 500;
    display: inline-block;
    margin-bottom: 1rem;
}

/* Form Styles */
.summary-form {
    display: grid;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    font-weight: 500;
    color: #2c3e50;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 0.8rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

/* Button Styles */
.button-group {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
}

.btn {
    padding: 0.8rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    flex: 1;
}

.btn-primary {
    background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.btn-secondary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

/* Responsive Design */
@media (max-width: 768px) {
    .summary-container {
        padding: 1.5rem;
        margin: 1rem;
    }
    
    .button-group {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
}
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: white;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease-out;
            transform: translateX(0);
        }
        
        .notification.success {
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
        }
        
        .notification.error {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
        }
        
        .notification-close {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            margin-left: 1rem;
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="summary-container">
        <div class="summary-header">
            <h2>
                <i class="fas fa-file-invoice"></i> Order Summary
            </h2>
            <div class="order-id">Order #<?php echo $order['order_id']; ?></div>
        </div>
        
        <form class="summary-form" method="POST">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($order['full_name']); ?>" required placeholder="Enter your full name">
            </div>

            <div class="form-group">
                <label>Mobile Number:</label>
                <input type="tel" name="mobile_number" value="<?php echo htmlspecialchars($order['mobile_number']); ?>" required placeholder="Enter 10-digit mobile number">
            </div>

            <div class="form-group">
                <label>Alternate Number:</label>
                <input type="tel" name="alternate_number" value="<?php echo htmlspecialchars($order['alternate_number']); ?>" placeholder="Optional alternate number">
            </div>

            <div class="form-group">
                <label>Address:</label>
                <textarea name="address" required placeholder="Enter your complete address"><?php echo htmlspecialchars($order['address']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Pincode:</label>
                <input type="text" name="pincode" value="<?php echo htmlspecialchars($order['pincode']); ?>" required placeholder="Enter 6-digit pincode">
            </div>

            <div class="form-group">
                <label>State:</label>
                <input type="text" name="state" value="<?php echo htmlspecialchars($order['state']); ?>" required placeholder="Enter your state">
            </div>

            <div class="form-group">
                <label>District:</label>
                <input type="text" name="district" value="<?php echo htmlspecialchars($order['district']); ?>" required placeholder="Enter your district">
            </div>

            <div class="form-group">
                <label>Taluka:</label>
                <input type="text" name="taluka" value="<?php echo htmlspecialchars($order['taluka']); ?>" placeholder="Enter your taluka (if applicable)">
            </div>

            <div class="form-group">
                <label>Village/City Name:</label>
                <input type="text" name="village_city" value="<?php echo htmlspecialchars($order['village_city']); ?>" required placeholder="Enter your village or city name">
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" value="<?php echo htmlspecialchars($order['quantity']); ?>" min="1" required>
            </div>

        

            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sync-alt"></i> Update Order
                </button>
                <button type="button" onclick="confirmOrder()" class="btn btn-secondary">
                    <i class="fas fa-check-circle"></i> Confirm Order
                </button>
            </div>
        </form>
    </div>

    <script>
        function confirmOrder() {
    if (confirm("Are you sure you want to confirm this order?")) {
        const orderId = "<?php echo $order['order_id']; ?>";
        window.location.href = "bill.php?order_id=" + orderId;
          }
        }

        
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check' : 'exclamation'}-circle"></i>
                ${message}
                <button class="notification-close" onclick="this.parentElement.remove()">&times;</button>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }
    </script>
</body>
</html>