<?php
session_start();
include '../../includes/db_connect.php';

function image_url($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
    return '../../' . $path;
}

if (!isset($_SESSION['user_id'])) {
    die("<script>alert('Please log in to view liked products.'); window.location='../auth/login.php';</script>");
}

$user_id = $_SESSION['user_id'];
$notification = '';
$notification_type = '';

// Handle adding a liked product
if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    $check_query = "SELECT * FROM likes WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) == 0) {
        $insert_query = "INSERT INTO likes (user_id, product_id) VALUES ($user_id, $product_id)";
        if (mysqli_query($conn, $insert_query)) {
            $notification = 'Product added to your wishlist!';
            $notification_type = 'success';
        }
    } else {
        $notification = 'Product already in your wishlist!';
        $notification_type = 'info';
    }
}

// Handle unliking
if (isset($_POST['unlike'])) {
    $product_id = intval($_POST['product_id']);
    $delete_query = "DELETE FROM likes WHERE user_id = $user_id AND product_id = $product_id";
    if (mysqli_query($conn, $delete_query)) {
        $notification = 'Product removed from wishlist!';
        $notification_type = 'success';
    }
}

$query = "SELECT p.id, p.name, p.image, p.price, p.description FROM products p
          INNER JOIN likes l ON p.id = l.product_id
          WHERE l.user_id = $user_id
          ORDER BY p.name ASC";
$result = mysqli_query($conn, $query);
$liked_count = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>My Wishlist - Flora Heaven</title>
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
<style>
    .toast { animation: slideIn 0.4s ease-out, fadeOut 0.4s ease-in 3s forwards; }
    @keyframes slideIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
</style>
</head>
<body class="bg-neutral font-body text-charcoal">

<?php if ($notification): ?>
<div class="toast fixed top-6 right-6 z-[100] <?php echo $notification_type === 'success' ? 'bg-primary' : 'bg-accent'; ?> text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2">
    <span class="material-symbols-outlined"><?php echo $notification_type === 'success' ? 'check_circle' : 'info'; ?></span>
    <?php echo htmlspecialchars($notification); ?>
</div>
<?php endif; ?>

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
        <span class="material-symbols-outlined text-red-400" style="font-variation-settings:'FILL' 1">favorite</span>
        <a href="profile.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">person</a>
        <a href="../auth/logout.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">logout</a>
    </div>
</div>
</nav>

<div class="pt-24 max-w-7xl mx-auto px-8 pb-16">
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="font-headline text-4xl text-primary font-bold flex items-center gap-3">
                <span class="material-symbols-outlined text-red-400 text-3xl" style="font-variation-settings:'FILL' 1">favorite</span>
                My Wishlist
            </h1>
            <p class="text-charcoal/50 mt-2"><?php echo $liked_count; ?> plant<?php echo $liked_count !== 1 ? 's' : ''; ?> saved</p>
        </div>
        <a href="main.php" class="flex items-center gap-2 px-5 py-3 border-2 border-primary text-primary rounded-xl font-bold text-sm hover:bg-primary hover:text-white transition-all no-underline">
            <span class="material-symbols-outlined text-sm">arrow_back</span> Back to Shop
        </a>
    </div>

    <?php if ($liked_count > 0): ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 border border-secondary/10">
            <a href="product_details.php?id=<?php echo $row['id']; ?>" class="block">
                <div class="h-52 overflow-hidden relative">
                    <img src="<?php echo htmlspecialchars(image_url($row['image'])); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                    <div class="absolute top-3 right-3 w-8 h-8 bg-red-50 rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-400 text-sm" style="font-variation-settings:'FILL' 1">favorite</span>
                    </div>
                </div>
            </a>
            <div class="p-5">
                <h3 class="font-headline text-lg font-bold text-charcoal mb-1"><?php echo htmlspecialchars($row['name']); ?></h3>
                <p class="text-primary font-bold text-xl mb-4">₹<?php echo number_format($row['price'], 2); ?></p>
                <div class="flex gap-2">
                    <form method="post" action="like.php" class="flex-1">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="unlike" class="w-full flex items-center justify-center gap-1 py-2.5 border-2 border-red-200 text-red-400 rounded-xl hover:bg-red-50 transition-all text-sm font-bold cursor-pointer">
                            <span class="material-symbols-outlined text-sm">heart_broken</span> Remove
                        </button>
                    </form>
                    <a href="add_to_cart.php?product_id=<?php echo $row['id']; ?>" class="flex-1 flex items-center justify-center gap-1 py-2.5 bg-primary text-white rounded-xl hover:bg-forest-dark transition-all text-sm font-bold no-underline">
                        <span class="material-symbols-outlined text-sm">shopping_cart</span> Add to Cart
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-2xl p-20 text-center border border-secondary/10">
        <span class="material-symbols-outlined text-7xl text-secondary/30 mb-6 block">favorite</span>
        <h3 class="font-headline text-2xl text-charcoal/50 mb-3">Your wishlist is empty</h3>
        <p class="text-charcoal/40 mb-8">Start browsing and save plants you love!</p>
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