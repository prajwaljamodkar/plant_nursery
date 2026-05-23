<?php
session_start();
include '../../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// Helper: return correct image URL (handles external URLs vs local paths)
function image_url($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return '../../' . $path;
}

// Handle item removal
if (isset($_POST['remove_item'])) {
    $product_id = intval($_POST['product_id']);
    $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($stmt);
    header("Location: cart.php");
    exit();
}

// Handle quantity update
if (isset($_POST['update_qty'])) {
    $product_id = intval($_POST['product_id']);
    $new_qty = intval($_POST['quantity']);
    if ($new_qty <= 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
        mysqli_stmt_bind_param($stmt, "iii", $new_qty, $user_id, $product_id);
    }
    mysqli_stmt_execute($stmt);
    header("Location: cart.php");
    exit();
}

// Fetch cart items
$query = "SELECT c.*, p.name, p.price, p.image, p.stock FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = ? ORDER BY c.added_at DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$cart_items = [];
$subtotal = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $row['line_total'] = $row['price'] * $row['quantity'];
    $subtotal += $row['line_total'];
    $cart_items[] = $row;
}
$cart_count = count($cart_items);
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Shopping Cart - Flora Heaven</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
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
    <div class="hidden md:flex items-center space-x-8">
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="main.php">Home</a>
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="category.php?category_id=1">Shop</a>
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="deal.html">Deals</a>
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="about.php">About Us</a>
    </div>
    <div class="flex items-center space-x-4">
        <a href="like.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">favorite</a>
        <a href="profile.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">person</a>
        <a href="../auth/logout.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">logout</a>
    </div>
</div>
</nav>

<div class="pt-24 max-w-6xl mx-auto px-8 pb-16">
    <h1 class="font-headline text-4xl text-primary font-bold flex items-center gap-3 mb-2">
        <span class="material-symbols-outlined text-3xl">shopping_cart</span>
        Shopping Cart
    </h1>
    <p class="text-charcoal/50 mb-10"><?php echo $cart_count; ?> item<?php echo $cart_count !== 1 ? 's' : ''; ?> in your cart</p>

    <?php if ($cart_count > 0): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Cart Items -->
        <div class="lg:col-span-2 space-y-4">
            <?php foreach ($cart_items as $item): ?>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-secondary/10 flex gap-5 items-center">
                <a href="product_details.php?id=<?php echo $item['product_id']; ?>" class="shrink-0">
                    <img src="<?php echo htmlspecialchars(image_url($item['image'])); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-24 h-24 object-cover rounded-xl"/>
                </a>
                <div class="flex-1 min-w-0">
                    <a href="product_details.php?id=<?php echo $item['product_id']; ?>" class="font-headline text-lg font-bold text-charcoal hover:text-primary transition-colors no-underline block truncate"><?php echo htmlspecialchars($item['name']); ?></a>
                    <p class="text-primary font-bold text-lg mt-1">₹<?php echo number_format($item['price'], 2); ?></p>
                </div>
                <!-- Quantity Controls -->
                <div class="flex items-center gap-2">
                    <form method="POST" class="flex items-center gap-1">
                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                        <input type="hidden" name="update_qty" value="1">
                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] - 1; ?>">
                        <button type="submit" class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-all cursor-pointer text-sm">
                            <span class="material-symbols-outlined text-sm">remove</span>
                        </button>
                    </form>
                    <span class="w-10 text-center font-bold"><?php echo $item['quantity']; ?></span>
                    <form method="POST" class="flex items-center gap-1">
                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                        <input type="hidden" name="update_qty" value="1">
                        <input type="hidden" name="quantity" value="<?php echo $item['quantity'] + 1; ?>">
                        <button type="submit" class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center hover:bg-primary hover:text-white transition-all cursor-pointer text-sm">
                            <span class="material-symbols-outlined text-sm">add</span>
                        </button>
                    </form>
                </div>
                <!-- Line Total -->
                <div class="text-right shrink-0 w-24">
                    <p class="font-bold text-primary text-lg">₹<?php echo number_format($item['line_total'], 2); ?></p>
                </div>
                <!-- Remove -->
                <form method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                    <button type="submit" name="remove_item" class="w-8 h-8 rounded-full bg-red-50 text-red-400 flex items-center justify-center hover:bg-red-100 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10 sticky top-24">
                <h2 class="font-headline text-2xl font-bold text-primary mb-6">Order Summary</h2>
                <div class="space-y-3 border-b border-secondary/10 pb-6 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-charcoal/60">Subtotal (<?php echo $cart_count; ?> items)</span>
                        <span class="font-medium">₹<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-charcoal/60">Shipping</span>
                        <span class="text-secondary font-bold">FREE</span>
                    </div>
                </div>
                <div class="flex justify-between items-baseline mb-8">
                    <span class="font-bold text-lg">Total</span>
                    <span class="font-headline text-3xl font-bold text-primary">₹<?php echo number_format($subtotal, 2); ?></span>
                </div>

                <?php 
                // Build checkout URL — for single item carts, go directly to order.php
                if ($cart_count == 1) {
                    $checkout_url = "order.php?product_id=" . $cart_items[0]['product_id'] . "&quantity=" . $cart_items[0]['quantity'];
                } else {
                    $checkout_url = "order.php?from_cart=1";
                }
                ?>
                <a href="<?php echo $checkout_url; ?>" class="block w-full bg-primary text-white text-center font-bold py-4 rounded-xl shadow-lg shadow-primary/30 hover:bg-forest-dark hover:scale-[1.01] active:scale-[0.98] transition-all duration-300 no-underline">
                    <span class="flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">shopping_cart_checkout</span>
                        Proceed to Checkout
                    </span>
                </a>
                <a href="category.php?category_id=1" class="block text-center text-primary text-sm font-bold mt-4 hover:text-secondary transition-colors no-underline">
                    ← Continue Shopping
                </a>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-2xl p-20 text-center border border-secondary/10">
        <span class="material-symbols-outlined text-7xl text-secondary/30 mb-6 block">shopping_cart</span>
        <h3 class="font-headline text-2xl text-charcoal/50 mb-3">Your cart is empty</h3>
        <p class="text-charcoal/40 mb-8">Browse our amazing collection of plants!</p>
        <a href="category.php?category_id=1" class="inline-flex items-center gap-2 px-8 py-4 bg-primary text-white rounded-xl font-bold text-sm hover:bg-forest-dark transition-all no-underline">
            <span class="material-symbols-outlined text-sm">shopping_bag</span> Browse Plants
        </a>
    </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="w-full bg-primary">
    <div class="border-t border-white/10 max-w-7xl mx-auto py-8 px-8 text-neutral/60 text-xs text-center">
        <p>© 2025 Flora Heaven Botanical Nursery. All rights reserved.</p>
    </div>
</footer>
</body></html>
