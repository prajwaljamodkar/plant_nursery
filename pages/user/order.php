<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get product ID
$product_id = isset($_GET['product_id']) ? $_GET['product_id'] : 1;

$sql = "SELECT name, price FROM products WHERE id = '$product_id'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
    $product_name = $product['name'];
    $product_price = $product['price'];
} else {
    $product_name = "Unknown Product";
    $product_price = 0;
}

// Handle order submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = "ORD" . time();
    $user_id = $_SESSION['user_id'];
    $quantity = $_POST['quantity'];
    $total_price = $_POST['total_price'];
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $alternate_number = $_POST['alternate_number'];
    $address = $_POST['address'];
    $pincode = $_POST['pincode'];
    $state = $_POST['state'];
    $district = $_POST['district'];
    $taluka = $_POST['taluka'];
    $village_city = $_POST['village_city'];
    $payment_method = $_POST['payment_method'];
    $razorpay_payment_id = isset($_POST['razorpay_payment_id']) ? $_POST['razorpay_payment_id'] : '';

    $sql = "INSERT INTO orders 
    (order_id, user_id, product_id, quantity, total_price, full_name, mobile_number, alternate_number, address, pincode, state, district, taluka, village_city, payment_method, payment_id) 
    VALUES 
    ('$order_id', '$user_id', '$product_id', '$quantity', '$total_price', '$full_name', '$mobile_number', '$alternate_number', '$address', '$pincode', '$state', '$district', '$taluka', '$village_city', '$payment_method', '$razorpay_payment_id')";

    if (mysqli_query($conn, $sql)) {
        header("Location: order_summary.php?order_id=$order_id");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Place Order</title>
    <link rel="stylesheet" href="order1.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
    <div class="order-container">
        <a href="main.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>

        <div class="order-header">
            <h2><i class="fas fa-shopping-cart"></i> Place Your Order</h2>
        </div>

        <form class="order-form" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
            <input type="hidden" name="total_price" id="total_price" value="<?php echo $product_price; ?>">
            <input type="hidden" id="product_price" value="<?php echo $product_price; ?>">

            <div class="form-group">
                <label>Product Name:</label>
                <input type="text" value="<?php echo $product_name; ?>" disabled>
            </div>

            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="full_name" required>
            </div>

            <div class="form-group">
                <label>Mobile Number:</label>
                <input type="tel" name="mobile_number" required>
            </div>

            <div class="form-group">
                <label>Alternate Number:</label>
                <input type="tel" name="alternate_number">
            </div>

            <div class="form-group">
                <label>Address:</label>
                <textarea name="address" required></textarea>
            </div>

            <div class="form-group">
                <label>Pincode:</label>
                <input type="text" name="pincode" required>
            </div>

            <div class="form-group">
                <label>State:</label>
                <input type="text" name="state" required>
            </div>

            <div class="form-group">
                <label>District:</label>
                <input type="text" name="district" required>
            </div>

            <div class="form-group">
                <label>Taluka:</label>
                <input type="text" name="taluka">
            </div>

            <div class="form-group">
                <label>Village/City Name:</label>
                <input type="text" name="village_city" required>
            </div>

            <div class="form-group">
                <label>Quantity:</label>
                <input type="number" name="quantity" id="quantity" min="1" value="1" onchange="updateBill()" required>
            </div>

            <div class="form-group">
                <label>Payment Method:</label>
                <select name="payment_method" id="payment_method" onchange="togglePaymentOptions()" required>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                    <option value="Online Payment">Online Payment</option>
                </select>
            </div>

            <div class="payment-options">
                <div id="qr_payment" class="payment-section">
                    <div class="qr-code">
                        <h3>Online Payment</h3>
                        <p>Click the button below to pay using Razorpay</p>
                    </div>
                </div>

                <div id="cod_payment" class="payment-section active">
                    <div class="bill-details">
                        <h3>Order Summary</h3>
                        <p><span>Product:</span> <span><?php echo $product_name; ?></span></p>
                        <p><span>Quantity:</span> <span id="bill_quantity">1</span></p>
                        <p><span>Unit Price:</span> <span>₹<?php echo number_format($product_price, 2); ?></span></p>
                        <p><span>Total Amount:</span> <span>₹<span id="bill_price"><?php echo number_format($product_price, 2); ?></span></span></p>
                    </div>
                </div>
            </div>

            <button type="button" id="rzp-button" class="submit-btn">
                <i class="fas fa-check-circle"></i> Confirm Order
            </button>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        updateBill();
    });

    function updateBill() {
        var quantity = document.getElementById("quantity").value;
        var productPrice = parseFloat(document.getElementById("product_price").value);
        var totalPrice = quantity * productPrice;

        document.getElementById("bill_quantity").innerText = quantity;
        document.getElementById("bill_price").innerText = totalPrice.toFixed(2);
        document.getElementById("total_price").value = totalPrice;
    }

    function togglePaymentOptions() {
        var method = document.getElementById("payment_method").value;
        document.getElementById("qr_payment").classList.toggle("active", method === "Online Payment");
        document.getElementById("cod_payment").classList.toggle("active", method !== "Online Payment");
    }

    document.getElementById('rzp-button').onclick = function(e) {
        var method = document.getElementById("payment_method").value;

        if (method === "Cash on Delivery") {
            document.querySelector("form").submit();
            return;
        }

        var price = parseFloat(document.getElementById("total_price").value);
        var name = document.querySelector('input[name="full_name"]').value;

        if (!name) {
            alert("Please fill in your full name before paying.");
            return;
        }

        var options = {
            "key": "rzp_test_iaS8OCFEFhec39", // Replace with your Razorpay Key ID
            "amount": price * 100,
            "currency": "INR",
            "name": "Online Nursery",
            "description": "Order Payment",
            "handler": function (response){
                var form = document.querySelector("form");
                var input = document.createElement("input");
                input.type = "hidden";
                input.name = "razorpay_payment_id";
                input.value = response.razorpay_payment_id;
                form.appendChild(input);
                form.submit();
            },
            "theme": {
                "color": "#3399cc"
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
        e.preventDefault();
    }
    </script>
</body>
</html>
