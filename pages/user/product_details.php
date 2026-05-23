<?php
session_start();
include '../../includes/db_connect.php';

if (!isset($_GET['id'])) { header("Location: main.php"); exit(); }

// Helper: return correct image URL
function image_url($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
    return '../../' . $path;
}

$product_id = intval($_GET['id']);
$query = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) { echo "<div class='text-center p-20 text-red-500 text-xl'>Product not found!</div>"; exit(); }

$is_liked = false;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $check_like = "SELECT * FROM likes WHERE user_id = ? AND product_id = ?";
    $stmt = mysqli_prepare($conn, $check_like);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($stmt);
    $is_liked = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

// Fetch related products
$cat_id = $product['category_id'];
$related_query = "SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4";
$stmt = mysqli_prepare($conn, $related_query);
mysqli_stmt_bind_param($stmt, "ii", $cat_id, $product_id);
mysqli_stmt_execute($stmt);
$related_result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?php echo htmlspecialchars($product['name']); ?> - Flora Heaven</title>
<meta name="description" content="<?php echo htmlspecialchars(substr($product['description'], 0, 160)); ?>">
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
        <a href="cart.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">shopping_cart</a>
        <a href="profile.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">person</a>
        <a href="../auth/logout.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">logout</a>
    </div>
</div>
</nav>

<!-- Breadcrumb -->
<div class="pt-24 max-w-7xl mx-auto px-8">
    <div class="flex items-center gap-2 text-sm text-charcoal/60">
        <a href="main.php" class="hover:text-primary transition-colors">Home</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <a href="category.php?category_id=<?php echo $product['category_id']; ?>" class="hover:text-primary transition-colors">Category</a>
        <span class="material-symbols-outlined text-xs">chevron_right</span>
        <span class="text-primary font-medium"><?php echo htmlspecialchars($product['name']); ?></span>
    </div>
</div>

<!-- Product Detail -->
<section class="max-w-7xl mx-auto px-8 py-10">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
        <!-- Product Image -->
        <div class="relative group rounded-2xl overflow-hidden shadow-2xl bg-white">
            <img src="<?php echo htmlspecialchars(image_url($product['image'])); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-[500px] object-cover transition-transform duration-700 group-hover:scale-105"/>
            <?php if ($product['stock'] <= 0): ?>
            <div class="absolute top-4 left-4 bg-red-500 text-white px-4 py-1 rounded-full text-sm font-bold">Sold Out</div>
            <?php elseif ($product['stock'] < 5): ?>
            <div class="absolute top-4 left-4 bg-amber-500 text-white px-4 py-1 rounded-full text-sm font-bold">Only <?php echo $product['stock']; ?> left!</div>
            <?php endif; ?>
        </div>

        <!-- Product Info -->
        <div class="space-y-8">
            <div>
                <h1 class="font-headline text-4xl lg:text-5xl font-bold text-primary mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="flex items-center gap-2">
                    <div class="flex items-center gap-0.5">
                        <?php for ($i = 0; $i < 4; $i++): ?>
                        <span class="material-symbols-outlined text-amber-400" style="font-variation-settings:'FILL' 1; font-size: 20px;">star</span>
                        <?php endfor; ?>
                        <span class="material-symbols-outlined text-amber-400" style="font-variation-settings:'FILL' 1; font-size: 20px;">star_half</span>
                    </div>
                    <span class="text-charcoal/50 text-sm">(<?php echo rand(10, 100); ?> reviews)</span>
                </div>
            </div>

            <div class="flex items-baseline gap-4">
                <span class="font-headline text-4xl text-primary font-bold">₹<?php echo number_format($product['price'], 2); ?></span>
                <span class="text-charcoal/40 text-xl line-through">₹<?php echo number_format($product['price'] + 30, 2); ?></span>
                <span class="bg-accent/20 text-accent px-3 py-1 rounded-full text-xs font-bold uppercase">Save ₹30</span>
            </div>

            <div class="bg-surface rounded-xl p-6 border border-secondary/10">
                <h3 class="font-label font-bold text-sm uppercase tracking-wider text-charcoal/60 mb-3">Description</h3>
                <p class="text-charcoal/80 leading-relaxed"><?php echo htmlspecialchars($product['description']); ?></p>
            </div>

            <!-- Care Info -->
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-xl p-4 text-center border border-secondary/10">
                    <span class="material-symbols-outlined text-primary text-2xl mb-1 block">water_drop</span>
                    <p class="text-xs font-bold text-charcoal/60">Weekly</p>
                </div>
                <div class="bg-white rounded-xl p-4 text-center border border-secondary/10">
                    <span class="material-symbols-outlined text-primary text-2xl mb-1 block">light_mode</span>
                    <p class="text-xs font-bold text-charcoal/60">Indirect</p>
                </div>
                <div class="bg-white rounded-xl p-4 text-center border border-secondary/10">
                    <span class="material-symbols-outlined text-primary text-2xl mb-1 block">thermostat</span>
                    <p class="text-xs font-bold text-charcoal/60">18-30°C</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4">
                <a href="like.php?product_id=<?php echo $product['id']; ?>" class="flex-1 flex items-center justify-center gap-2 py-4 rounded-full border-2 transition-all duration-300 font-label uppercase tracking-widest text-sm font-bold no-underline <?php echo $is_liked ? 'bg-red-50 border-red-400 text-red-500' : 'border-secondary/30 text-charcoal hover:border-primary hover:text-primary'; ?>">
                    <span class="material-symbols-outlined" style="font-variation-settings:'FILL' <?php echo $is_liked ? '1' : '0'; ?>">favorite</span>
                    <?php echo $is_liked ? 'Liked' : 'Like'; ?>
                </a>
                <?php if ($product['stock'] > 0): ?>
                <a href="add_to_cart.php?product_id=<?php echo $product['id']; ?>" class="flex-1 flex items-center justify-center gap-2 py-4 bg-primary text-white rounded-full font-label uppercase tracking-widest text-sm font-bold hover:bg-forest-dark hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 no-underline">
                    <span class="material-symbols-outlined">shopping_cart</span>
                    Add to Cart
                </a>
                <?php else: ?>
                <span class="flex-1 flex items-center justify-center gap-2 py-4 bg-charcoal/20 text-charcoal/50 rounded-full font-label uppercase tracking-widest text-sm font-bold cursor-not-allowed">
                    <span class="material-symbols-outlined">remove_shopping_cart</span>
                    Sold Out
                </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if (mysqli_num_rows($related_result) > 0): ?>
<section class="bg-white/50 py-16">
    <div class="max-w-7xl mx-auto px-8">
        <h2 class="font-headline text-3xl text-primary font-bold mb-10 text-center">You May Also Like</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <?php while ($rel = mysqli_fetch_assoc($related_result)):  ?>
            <a href="product_details.php?id=<?php echo $rel['id']; ?>" class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 border border-secondary/10 no-underline text-charcoal">
                <div class="h-40 overflow-hidden">
                    <img src="<?php echo htmlspecialchars(image_url($rel['image'])); ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                </div>
                <div class="p-4">
                    <h3 class="font-headline text-sm font-bold mb-1"><?php echo htmlspecialchars($rel['name']); ?></h3>
                    <span class="text-primary font-bold">₹<?php echo $rel['price']; ?></span>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Footer -->
<footer class="w-full bg-primary">
    <div class="border-t border-white/10 max-w-7xl mx-auto py-8 px-8 text-neutral/60 text-xs text-center">
        <p>© 2025 Flora Heaven Botanical Nursery. All rights reserved.</p>
    </div>
</footer>
</body></html>