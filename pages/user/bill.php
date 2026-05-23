<?php
session_start();
include "../../includes/db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    echo "<div class='error'>Invalid Order ID!</div>";
    exit();
}

$order_id = $_GET['order_id'];

$sql = "SELECT * FROM orders WHERE order_id='$order_id'";
$result = mysqli_query($conn, $sql);
$order = mysqli_fetch_assoc($result);

if (!$order) {
    echo "<div class='error'>Order not found!</div>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Bill</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 2rem;
        }

        .bill-container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        .bill-section {
            margin: 1.5rem 0;
        }

        .bill-section strong {
            display: inline-block;
            width: 160px;
            color: #34495e;
        }

        .download-btn {
            display: block;
            width: 100%;
            margin-top: 2rem;
            padding: 0.8rem;
            text-align: center;
            background: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .download-btn:hover {
            background: #1e8449;
        }
    </style>
</head>
<body>
    <div class="bill-container">
        <h2>Payment Bill</h2>

        <div class="bill-section">
            <strong>Order ID:</strong> <?php echo $order['order_id']; ?><br>
            <strong>Payment Method:</strong> <?php echo $order['payment_method']; ?><br>
            <?php if ($order['payment_method'] === "Online Payment" && !empty($order['payment_id'])): ?>
                <strong>Payment ID:</strong> <?php echo $order['payment_id']; ?><br>
            <?php endif; ?>
        </div>

        <div class="bill-section">
            <strong>Customer Name:</strong> <?php echo $order['full_name']; ?><br>
            <strong>Mobile Number:</strong> <?php echo $order['mobile_number']; ?><br>
            <strong>Address:</strong>
            <?php
                echo $order['address'] . ", " .
                     $order['village_city'] . ", " .
                     $order['taluka'] . ", " .
                     $order['district'] . ", " .
                     $order['state'] . " - " .
                     $order['pincode'];
            ?>
        </div>

        <a class="download-btn" href="../admin/generate_bill_pdf.php?order_id=<?php echo $order['order_id']; ?>" target="_blank">Download Bill</a>
    </div>
</body>
</html>
