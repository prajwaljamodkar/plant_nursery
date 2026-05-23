<?php
if (isset($_GET['payment_id'])) {
    $payment_id = $_GET['payment_id'];

    // Example: Store in DB
    include '../../includes/db_connect.php'; // your database connection file
    $order_id = uniqid('ORD_');
    $sql = "INSERT INTO payments (order_id, payment_id, status, date) VALUES ('$order_id', '$payment_id', 'Success', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Payment Successful</h3>";
        echo "Your Order ID: $order_id <br>";
        echo "Razorpay Payment ID: $payment_id <br>";
        echo "<a href='bill.php?order_id=$order_id'>Download Bill</a>";
    } else {
        echo "Error storing payment: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Access";
}
?>
