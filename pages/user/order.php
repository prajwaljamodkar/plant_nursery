<?php
session_start();
include "../../includes/db_connect.php";

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$from_cart = isset($_GET['from_cart']) && $_GET['from_cart'] == 1;

$cart_items = [];
$product_name = "";
$product_price = 0;

if ($from_cart) {
    $cart_query = "SELECT c.*, p.name, p.price, p.image FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = '$user_id'";
    $cart_result = mysqli_query($conn, $cart_query);
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $cart_items[] = $row;
        $product_price += $row['price'] * $row['quantity'];
    }
    
    if (empty($cart_items)) {
        header("Location: cart.php");
        exit();
    }
    
    $product_name = "Cart Items (" . count($cart_items) . ")";
    $product_id = $cart_items[0]['product_id']; // Use the first item's product_id for DB constraints/compatibility
} else {
    $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 1;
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
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = "ORD" . time();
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
    $is_from_cart = isset($_POST['from_cart']) && $_POST['from_cart'] == '1';

    $sql = "INSERT INTO orders 
    (order_id, user_id, product_id, quantity, total_price, full_name, mobile_number, alternate_number, address, pincode, state, district, taluka, village_city, payment_method, payment_id) 
    VALUES 
    ('$order_id', '$user_id', '$product_id', '$quantity', '$total_price', '$full_name', '$mobile_number', '$alternate_number', '$address', '$pincode', '$state', '$district', '$taluka', '$village_city', '$payment_method', '$razorpay_payment_id')";

    if (mysqli_query($conn, $sql)) {
        if ($is_from_cart) {
            mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'");
        }
        header("Location: order_summary.php?order_id=$order_id");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Place Order - Flora Heaven</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: "#2D5F3E", secondary: "#8BAF7C", accent: "#C8A96E",
                    neutral: "#F5F0E8", charcoal: "#2C2C2C", "forest-dark": "#1A3A26", surface: "#FAFAF7"
                },
                fontFamily: {
                    headline: ["Playfair Display", "serif"],
                    body: ["Plus Jakarta Sans", "sans-serif"],
                    label: ["Plus Jakarta Sans", "sans-serif"]
                }
            }
        }
    }
</script>
</head>
<body class="bg-neutral font-body text-charcoal">

<!-- Navigation -->
<nav class="fixed top-0 w-full z-50 bg-neutral/80 backdrop-blur-md shadow-sm">
<div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto">
    <a class="font-headline text-2xl font-bold text-primary flex items-center gap-2" href="main.php">
        <span class="material-symbols-outlined text-secondary">eco</span>Flora Heaven
    </a>
    <div class="flex items-center space-x-4">
        <a href="main.php" class="text-charcoal font-medium hover:text-secondary transition-colors text-sm">← Back to Shop</a>
    </div>
</div>
</nav>

<!-- Checkout Progress -->
<div class="pt-24 max-w-4xl mx-auto px-8 mb-8">
    <div class="flex items-center justify-center gap-4">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold">1</div>
            <span class="text-primary font-bold text-sm">Shipping</span>
        </div>
        <div class="w-16 h-0.5 bg-primary/20"></div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-primary/20 text-primary flex items-center justify-center text-sm font-bold">2</div>
            <span class="text-charcoal/40 text-sm">Payment</span>
        </div>
        <div class="w-16 h-0.5 bg-primary/20"></div>
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-primary/20 text-primary flex items-center justify-center text-sm font-bold">3</div>
            <span class="text-charcoal/40 text-sm">Confirm</span>
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-8 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Order Form -->
        <div class="lg:col-span-2">
            <form class="space-y-8" method="POST" id="orderForm">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" name="total_price" id="total_price" value="<?php echo $product_price; ?>">
                <input type="hidden" id="product_price" value="<?php echo $product_price; ?>">
                <input type="hidden" name="from_cart" value="<?php echo $from_cart ? '1' : '0'; ?>">

                <!-- Personal Info -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10">
                    <h2 class="font-headline text-2xl font-bold text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">person</span> Personal Details
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">Full Name *</label>
                            <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="full_name" type="text" required/>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">Mobile Number *</label>
                            <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="mobile_number" type="tel" required/>
                        </div>
                        <div class="space-y-1 md:col-span-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">Alternate Number</label>
                            <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="alternate_number" type="tel"/>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10">
                    <h2 class="font-headline text-2xl font-bold text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">location_on</span> Shipping Address
                    </h2>
                    <div class="space-y-5">
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">Full Address *</label>
                            <textarea class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all resize-none" name="address" rows="3" required></textarea>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">Pincode *</label>
                                <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="pincode" type="text" required/>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">State *</label>
                                <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="state" type="text" required/>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">District *</label>
                                <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="district" type="text" required/>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">Taluka</label>
                                <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="taluka" type="text"/>
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50">Village/City *</label>
                                <input class="w-full bg-surface border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary transition-all" name="village_city" type="text" required/>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment -->
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10">
                    <h2 class="font-headline text-2xl font-bold text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">payments</span> Payment Method
                    </h2>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center gap-3 bg-surface rounded-xl p-4 cursor-pointer border-2 border-primary ring-2 ring-primary/20" id="cod-label">
                            <input type="radio" name="payment_method" value="Cash on Delivery" checked onchange="togglePaymentOptions()" class="text-primary focus:ring-primary"/>
                            <div>
                                <p class="font-bold text-sm">Cash on Delivery</p>
                                <p class="text-xs text-charcoal/50">Pay when you receive</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 bg-surface rounded-xl p-4 cursor-pointer border-2 border-transparent hover:border-secondary/30" id="online-label">
                            <input type="radio" name="payment_method" value="Online Payment" onchange="togglePaymentOptions()" class="text-primary focus:ring-primary"/>
                            <div>
                                <p class="font-bold text-sm">Online Payment</p>
                                <p class="text-xs text-charcoal/50">Razorpay secure</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Quantity -->
                <?php if (!$from_cart): ?>
                <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10">
                    <h2 class="font-headline text-xl font-bold text-primary mb-4">Quantity</h2>
                    <div class="flex items-center gap-4">
                        <button type="button" onclick="changeQty(-1)" class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-all cursor-pointer">
                            <span class="material-symbols-outlined">remove</span>
                        </button>
                        <input type="number" name="quantity" id="quantity" min="1" value="1" onchange="updateBill()" class="w-20 text-center bg-surface border-0 ring-1 ring-secondary/20 rounded-xl py-3 font-bold text-xl focus:ring-2 focus:ring-primary" required/>
                        <button type="button" onclick="changeQty(1)" class="w-10 h-10 rounded-full bg-primary/10 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-all cursor-pointer">
                            <span class="material-symbols-outlined">add</span>
                        </button>
                    </div>
                </div>
                <?php else: ?>
                    <input type="hidden" name="quantity" id="quantity" value="1"/>
                <?php endif; ?>
            </form>
        </div>

        <!-- Order Summary Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10 sticky top-24">
                <h2 class="font-headline text-2xl font-bold text-primary mb-6">Order Summary</h2>
                <div class="space-y-4 border-b border-secondary/10 pb-6 mb-6">
                    <?php if ($from_cart): ?>
                        <div class="space-y-3 mb-2 max-h-48 overflow-y-auto pr-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-charcoal/40 block mb-1">Items in Order</span>
                            <?php foreach ($cart_items as $item): ?>
                                <div class="flex justify-between items-center gap-4 text-sm">
                                    <span class="text-charcoal truncate flex-1"><?php echo htmlspecialchars($item['name']); ?> <span class="text-xs text-charcoal/50">x<?php echo $item['quantity']; ?></span></span>
                                    <span class="font-medium shrink-0">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <span id="bill_quantity" class="hidden">1</span>
                    <?php else: ?>
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal/60">Product</span>
                            <span class="font-medium"><?php echo htmlspecialchars($product_name); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal/60">Unit Price</span>
                            <span class="font-medium">₹<?php echo number_format($product_price, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-charcoal/60">Quantity</span>
                            <span class="font-medium" id="bill_quantity">1</span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-sm">
                        <span class="text-charcoal/60">Shipping</span>
                        <span class="text-secondary font-bold">FREE</span>
                    </div>
                </div>
                <div class="flex justify-between items-baseline mb-8">
                    <span class="font-bold text-lg">Total</span>
                    <span class="font-headline text-3xl font-bold text-primary">₹<span id="bill_price"><?php echo number_format($product_price, 2); ?></span></span>
                </div>
                <button type="button" id="rzp-button" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 hover:bg-forest-dark hover:scale-[1.01] active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-2 cursor-pointer">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span>Confirm Order</span>
                </button>
                <p class="text-center text-charcoal/40 text-xs mt-4 flex items-center justify-center gap-1">
                    <span class="material-symbols-outlined text-xs">lock</span> Secure checkout powered by Razorpay
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function changeQty(delta) {
        const input = document.getElementById('quantity');
        let val = parseInt(input.value) + delta;
        if (val < 1) val = 1;
        input.value = val;
        updateBill();
    }
    function updateBill() {
        var quantity = document.getElementById("quantity").value;
        var productPrice = parseFloat(document.getElementById("product_price").value);
        var totalPrice = quantity * productPrice;
        document.getElementById("bill_quantity").innerText = quantity;
        document.getElementById("bill_price").innerText = totalPrice.toFixed(2);
        document.getElementById("total_price").value = totalPrice;
    }
    function togglePaymentOptions() {
        var method = document.querySelector('input[name="payment_method"]:checked').value;
        var codLabel = document.getElementById('cod-label');
        var onlineLabel = document.getElementById('online-label');
        if (method === "Cash on Delivery") {
            codLabel.classList.add('border-primary', 'ring-2', 'ring-primary/20');
            codLabel.classList.remove('border-transparent');
            onlineLabel.classList.remove('border-primary', 'ring-2', 'ring-primary/20');
            onlineLabel.classList.add('border-transparent');
        } else {
            onlineLabel.classList.add('border-primary', 'ring-2', 'ring-primary/20');
            onlineLabel.classList.remove('border-transparent');
            codLabel.classList.remove('border-primary', 'ring-2', 'ring-primary/20');
            codLabel.classList.add('border-transparent');
        }
    }
    document.getElementById('rzp-button').onclick = function(e) {
        var method = document.querySelector('input[name="payment_method"]:checked').value;
        if (method === "Cash on Delivery") {
            document.getElementById("orderForm").submit();
            return;
        }
        var price = parseFloat(document.getElementById("total_price").value);
        var name = document.querySelector('input[name="full_name"]').value;
        if (!name) { alert("Please fill in your full name."); return; }
        var options = {
            "key": "rzp_test_iaS8OCFEFhec39",
            "amount": price * 100, "currency": "INR",
            "name": "Flora Heaven", "description": "Order Payment",
            "handler": function(response) {
                var form = document.getElementById("orderForm");
                var input = document.createElement("input");
                input.type = "hidden"; input.name = "razorpay_payment_id"; input.value = response.razorpay_payment_id;
                form.appendChild(input); form.submit();
            },
            "theme": { "color": "#2D5F3E" }
        };
        var rzp = new Razorpay(options);
        rzp.open(); e.preventDefault();
    }
</script>
</body></html>
