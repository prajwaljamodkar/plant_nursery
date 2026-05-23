<?php
include '../../includes/db_connect.php';

function image_url($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
    return '../../' . $path;
}

if (isset($_GET['category_id'])) {
    $category_id = $_GET['category_id'];
    $category_query = "SELECT name FROM categories WHERE id = ?";
    $stmt = mysqli_prepare($conn, $category_query);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $category_result = mysqli_stmt_get_result($stmt);
    $category = mysqli_fetch_assoc($category_result);
    $category_name = $category ? $category['name'] : "Unknown Category";

    $query = "SELECT * FROM products WHERE category_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    echo "Category not selected.";
    exit();
}

// Fetch all categories for sidebar
$all_cats = mysqli_query($conn, "SELECT * FROM categories WHERE id != 9");
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title><?php echo htmlspecialchars($category_name); ?> Plants - Flora Heaven</title>
<meta name="description" content="Browse our <?php echo htmlspecialchars($category_name); ?> plants collection at Flora Heaven. Premium quality plants delivered to your door.">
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
<script src="search_suggestions.js" defer></script>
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
        <a class="text-primary font-bold border-b-2 border-primary pb-1" href="category.php?category_id=1">Shop</a>
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="deal.html">Deals</a>
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="about.php">About Us</a>
    </div>
    
    <!-- Search Bar -->
    <div class="flex items-center relative max-w-xs w-32 sm:w-48 lg:w-64 mx-2 sm:mx-4">
        <form action="search.php" method="GET" class="w-full relative m-0">
            <input type="text" name="query" placeholder="Search plants..." class="w-full bg-white/50 border border-secondary/20 rounded-full px-3 py-1.5 pl-8 pr-3 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all placeholder:text-charcoal/40" required/>
            <button type="submit" class="absolute left-2.5 top-1/2 -translate-y-1/2 text-charcoal/40 hover:text-primary transition-colors flex items-center justify-center p-0 border-0 bg-transparent cursor-pointer">
                <span class="material-symbols-outlined text-base">search</span>
            </button>
        </form>
    </div>

    <div class="flex items-center space-x-4">
        <a href="like.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">favorite</a>
        <a href="cart.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">shopping_cart</a>
        <a href="profile.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">person</a>
        <a href="../auth/logout.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">logout</a>
    </div>
</div>
</nav>

<!-- Page Header -->
<div class="pt-24 pb-8 bg-gradient-to-b from-primary/5 to-transparent">
    <div class="max-w-7xl mx-auto px-8">
        <div class="flex items-center gap-2 text-sm text-charcoal/60 mb-4">
            <a href="main.php" class="hover:text-primary transition-colors">Home</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-primary font-medium"><?php echo htmlspecialchars($category_name); ?></span>
        </div>
        <h1 class="font-headline text-4xl text-primary font-bold"><?php echo htmlspecialchars($category_name); ?> Plants</h1>
    </div>
</div>

<div class="max-w-7xl mx-auto px-8 py-8">
    <div class="flex flex-col lg:flex-row gap-10">
        <!-- Sidebar - Categories -->
        <aside class="lg:w-64 shrink-0">
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-secondary/10 sticky top-24">
                <h3 class="font-headline text-lg font-bold text-primary mb-4">Categories</h3>
                <nav class="space-y-2">
                    <?php while ($cat = mysqli_fetch_assoc($all_cats)): ?>
                    <a href="category.php?category_id=<?php echo $cat['id']; ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 no-underline <?php echo ($cat['id'] == $category_id) ? 'bg-primary text-white font-bold' : 'text-charcoal/70 hover:bg-primary/5 hover:text-primary'; ?>">
                        <span class="material-symbols-outlined text-sm"><?php echo ($cat['id'] == $category_id) ? 'folder_open' : 'folder'; ?></span>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                    <?php endwhile; ?>
                </nav>
            </div>
        </aside>

        <!-- Products Grid -->
        <main class="flex-1">
            <div class="flex items-center justify-between mb-6">
                <p class="text-charcoal/60 text-sm"><?php echo mysqli_num_rows($result); ?> plants found</p>
            </div>

            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($row = mysqli_fetch_assoc($result)):
                    $is_out_of_stock = ($row['stock'] <= 0);
                ?>
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 border border-secondary/10 <?php echo $is_out_of_stock ? 'opacity-75' : ''; ?>">
                    <a href="product_details.php?id=<?php echo $row['id']; ?>" class="block">
                        <div class="h-52 overflow-hidden relative">
                            <img src="<?php echo htmlspecialchars(image_url($row['image'])); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                            <?php if ($is_out_of_stock): ?>
                            <div class="absolute top-3 left-3 bg-red-500 text-white text-xs px-3 py-1 rounded-full font-bold">Sold Out</div>
                            <?php elseif ($row['stock'] < 5): ?>
                            <div class="absolute top-3 left-3 bg-amber-500 text-white text-xs px-3 py-1 rounded-full font-bold">Only <?php echo $row['stock']; ?> left!</div>
                            <?php elseif ($row['stock'] < 10): ?>
                            <div class="absolute top-3 left-3 bg-yellow-400 text-charcoal text-xs px-3 py-1 rounded-full font-bold">Low Stock</div>
                            <?php endif; ?>
                        </div>
                    </a>
                    <div class="p-5">
                        <h3 class="font-headline text-lg font-bold text-charcoal mb-2"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p class="text-primary font-bold text-xl mb-4">₹<?php echo number_format($row['price'], 2); ?></p>
                        <div class="flex gap-2">
                            <a href="like.php?product_id=<?php echo $row['id']; ?>" class="flex-1 flex items-center justify-center gap-1 py-2.5 border-2 border-secondary/30 text-primary rounded-xl hover:border-primary hover:bg-primary/5 transition-all text-sm font-bold no-underline">
                                <span class="material-symbols-outlined text-sm">favorite</span> Like
                            </a>
                            <?php if ($is_out_of_stock): ?>
                            <span class="flex-1 flex items-center justify-center gap-1 py-2.5 bg-charcoal/10 text-charcoal/40 rounded-xl text-sm font-bold cursor-not-allowed">
                                <span class="material-symbols-outlined text-sm">remove_shopping_cart</span> Sold Out
                            </span>
                            <?php else: ?>
                            <a href="add_to_cart.php?product_id=<?php echo $row['id']; ?>" class="flex-1 flex items-center justify-center gap-1 py-2.5 bg-primary text-white rounded-xl hover:bg-forest-dark transition-all text-sm font-bold no-underline">
                                <span class="material-symbols-outlined text-sm">shopping_cart</span> Add to Cart
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="bg-white rounded-2xl p-16 text-center border border-secondary/10">
                <span class="material-symbols-outlined text-6xl text-secondary/40 mb-4 block">potted_plant</span>
                <h3 class="font-headline text-2xl text-charcoal/60 mb-2">No plants available</h3>
                <p class="text-charcoal/40">Check back soon for new arrivals in this category.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Footer -->
<footer class="w-full bg-primary mt-16">
    <div class="border-t border-white/10 max-w-7xl mx-auto py-8 px-8 text-neutral/60 text-xs text-center">
        <p>© 2025 Flora Heaven Botanical Nursery. All rights reserved.</p>
    </div>
</footer>
</body></html>