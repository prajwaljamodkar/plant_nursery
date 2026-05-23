<?php
session_start();
include '../../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Helper: return correct image URL (handles external URLs vs local paths)
function image_url($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return '../../' . $path;
}

// Fetch seasonal plants from DB
$seasonal_query = "SELECT * FROM products WHERE season = 'summer' LIMIT 4";
$seasonal_result = mysqli_query($conn, $seasonal_query);
$seasonal_plants = [];
if ($seasonal_result && mysqli_num_rows($seasonal_result) > 0) {
    while ($sp = mysqli_fetch_assoc($seasonal_result)) {
        $seasonal_plants[] = $sp;
    }
}
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Flora Heaven - Home</title>
<meta name="description" content="Browse our premium collection of plants. Indoor, outdoor, medicinal, bonsai and more at Flora Heaven.">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    primary: "#2D5F3E", secondary: "#8BAF7C", accent: "#C8A96E",
                    neutral: "#F5F0E8", charcoal: "#2C2C2C", "forest-dark": "#1A3A26",
                    surface: "#FAFAF7", gold: "#C8A96E", background: "#F5F0E8"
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
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .filled-icon { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    .floating-leaf-1 { animation: float 6s ease-in-out infinite; }
    .floating-leaf-2 { animation: float 8s ease-in-out infinite reverse; }
    .floating-leaf-3 { animation: float 7s ease-in-out infinite 1s; }
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    .toast-anim { animation: toastIn 0.4s ease-out; }
    @keyframes toastIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>
<script src="search_suggestions.js" defer></script>
</head>
<body class="bg-neutral font-body text-charcoal">

<!-- Navigation -->
<nav class="fixed top-0 w-full z-50 bg-neutral/80 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
<div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto">
    <a class="font-headline text-2xl font-bold text-primary flex items-center gap-2" href="main.php">
        <span class="material-symbols-outlined text-secondary">eco</span>Flora Heaven
    </a>
    <div class="hidden md:flex items-center space-x-8">
        <a class="text-primary font-bold border-b-2 border-primary pb-1" href="main.php">Home</a>
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="category.php?category_id=1">Shop</a>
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
        <a href="cart.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform relative" id="cart-icon">
            shopping_cart
            <span class="absolute -top-1 -right-1 w-5 h-5 bg-gold rounded-full text-[10px] font-bold text-white flex items-center justify-center hidden" id="cart-badge">0</span>
        </a>
        <a href="profile.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">person</a>
        <a href="../auth/logout.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">logout</a>
    </div>
</div>
</nav>

<!-- Hero Banner Slider -->
<section class="pt-20">
    <div class="relative h-[55vh] overflow-hidden" id="slider">
        <div class="flex transition-transform duration-700 ease-in-out h-full" id="slider-track">
            <div class="min-w-full h-full relative">
                <img src="../../assets/images/banner-1.jpg" alt="Banner 1" class="w-full h-full object-cover"/>
                <div class="absolute inset-0 bg-gradient-to-r from-primary/70 to-transparent flex items-center">
                    <div class="px-12 max-w-2xl">
                        <span class="inline-block px-4 py-1 mb-4 border border-white/30 rounded-full text-white text-xs font-label uppercase tracking-widest backdrop-blur-sm bg-white/10">Premium Botanical Nursery</span>
                        <h2 class="font-headline text-5xl text-white font-bold mb-4 drop-shadow-lg">Bring Nature Home</h2>
                        <p class="text-white/80 text-lg mb-6 font-light">Discover rare and beautiful plants for your sanctuary.</p>
                        <a href="category.php?category_id=1" class="bg-accent text-white font-label px-6 py-3 rounded-full hover:bg-accent/80 transition-all no-underline inline-block">Shop Now</a>
                    </div>
                </div>
                <!-- Floating Leaves -->
                <div class="absolute inset-0 pointer-events-none overflow-hidden hidden md:block opacity-30">
                    <span class="material-symbols-outlined text-6xl text-secondary absolute top-1/4 left-1/4 floating-leaf-1 transform -rotate-45">energy_savings_leaf</span>
                    <span class="material-symbols-outlined text-4xl text-white absolute top-1/3 right-1/3 floating-leaf-3">energy_savings_leaf</span>
                </div>
            </div>
            <div class="min-w-full h-full relative">
                <img src="../../assets/images/banner-2.jpg" alt="Banner 2" class="w-full h-full object-cover"/>
                <div class="absolute inset-0 bg-gradient-to-r from-primary/70 to-transparent flex items-center">
                    <div class="px-12 max-w-2xl">
                        <h2 class="font-headline text-5xl text-white font-bold mb-4 drop-shadow-lg">Premium Indoor Collection</h2>
                        <a href="category.php?category_id=1" class="bg-accent text-white font-label px-6 py-3 rounded-full hover:bg-accent/80 transition-all no-underline inline-block">Explore</a>
                    </div>
                </div>
            </div>
            <div class="min-w-full h-full relative">
                <img src="../../assets/images/banner-3.jpg" alt="Banner 3" class="w-full h-full object-cover"/>
                <div class="absolute inset-0 bg-gradient-to-r from-primary/70 to-transparent flex items-center">
                    <div class="px-12 max-w-2xl">
                        <h2 class="font-headline text-5xl text-white font-bold mb-4 drop-shadow-lg">Nature's Healing Plants</h2>
                        <a href="category.php?category_id=2" class="bg-accent text-white font-label px-6 py-3 rounded-full hover:bg-accent/80 transition-all no-underline inline-block">Discover</a>
                    </div>
                </div>
            </div>
        </div>
        <button onclick="slideLeft()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 rounded-full p-2 shadow-lg hover:bg-white transition cursor-pointer z-10"><span class="material-symbols-outlined">chevron_left</span></button>
        <button onclick="slideRight()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 rounded-full p-2 shadow-lg hover:bg-white transition cursor-pointer z-10"><span class="material-symbols-outlined">chevron_right</span></button>
    </div>
</section>

<!-- ============================== -->
<!-- Perfect for This Season - NEW  -->
<!-- ============================== -->
<?php if (count($seasonal_plants) > 0): ?>
<section class="py-20 px-6 md:px-12 max-w-screen-2xl mx-auto relative">
    <div class="text-center mb-14">
        <div class="flex items-center justify-center gap-4 mb-4">
            <div class="h-px bg-secondary/30 w-16"></div>
            <span class="material-symbols-outlined text-secondary">eco</span>
            <div class="h-px bg-secondary/30 w-16"></div>
        </div>
        <h2 class="font-headline text-4xl md:text-5xl text-primary font-bold mb-6">Perfect for This Season</h2>
        <div class="inline-flex items-center gap-2 bg-white px-6 py-3 rounded-full shadow-sm border border-secondary/20 text-sm font-label text-primary">
            <span class="material-symbols-outlined text-gold">sunny</span>
            <span>Based on your location: <strong class="font-semibold">Summer | 34°C</strong> — These plants thrive in hot weather</span>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($seasonal_plants as $sp): 
            // Determine care badge
            $care = 'Easy Care';
            if (strpos(strtolower($sp['description']), 'medium care') !== false) $care = 'Medium Care';
            if (strpos(strtolower($sp['description']), 'more attention') !== false || strpos(strtolower($sp['description']), 'hard') !== false) $care = 'Hard Care';
            $careColor = $care === 'Easy Care' ? 'bg-secondary/90' : ($care === 'Medium Care' ? 'bg-gold' : 'bg-charcoal/80');
            $type = strpos(strtolower($sp['description']), 'outdoor') !== false ? 'Outdoor' : 'Indoor';
            $typeColor = $type === 'Outdoor' ? 'bg-accent' : 'bg-primary/90';
        ?>
        <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-transparent hover:border-secondary/20 hover:-translate-y-2 flex flex-col relative">
            <div class="absolute top-4 right-4 z-10">
                <a href="like.php?product_id=<?php echo $sp['id']; ?>" class="bg-white/80 backdrop-blur p-2 rounded-full text-charcoal hover:text-red-400 hover:bg-white transition-colors shadow-sm block">
                    <span class="material-symbols-outlined text-xl">favorite</span>
                </a>
            </div>
            <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                <span class="<?php echo $careColor; ?> text-white text-xs font-label uppercase tracking-wider px-3 py-1 rounded-full backdrop-blur"><?php echo $care; ?></span>
                <span class="<?php echo $typeColor; ?> text-white text-xs font-label uppercase tracking-wider px-3 py-1 rounded-full backdrop-blur"><?php echo $type; ?></span>
            </div>
            <a href="product_details.php?id=<?php echo $sp['id']; ?>" class="block">
                <div class="h-64 overflow-hidden relative bg-background/50">
                    <img alt="<?php echo htmlspecialchars($sp['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo htmlspecialchars(image_url($sp['image'])); ?>"/>
                </div>
            </a>
            <div class="p-6 flex-grow flex flex-col">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-headline text-xl text-primary font-bold"><?php echo htmlspecialchars($sp['name']); ?></h3>
                    </div>
                    <div class="flex text-gold text-sm">
                        <span class="material-symbols-outlined filled-icon text-sm">star</span>
                        <span class="material-symbols-outlined filled-icon text-sm">star</span>
                        <span class="material-symbols-outlined filled-icon text-sm">star</span>
                        <span class="material-symbols-outlined filled-icon text-sm">star</span>
                        <span class="material-symbols-outlined text-sm">star_half</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 mt-3 mb-5">
                    <span class="font-headline text-xl text-primary font-bold">₹<?php echo number_format($sp['price'], 2); ?></span>
                    <span class="font-body text-sm text-charcoal/40 line-through">₹<?php echo number_format($sp['price'] * 1.2, 2); ?></span>
                </div>
                <div class="flex items-center gap-4 text-xs text-charcoal/60 mb-5 font-label uppercase">
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-blue-400 text-lg">water_drop</span>
                        <span>1x / Week</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-yellow-500 text-lg">light_mode</span>
                        <span>Bright Light</span>
                    </div>
                </div>
                <button onclick="addToCartAjax(<?php echo $sp['id']; ?>, this)" class="mt-auto w-full border border-primary text-primary hover:bg-primary hover:text-white font-label uppercase tracking-wide text-sm py-3 rounded-full transition-colors flex justify-center items-center gap-2 group-hover:bg-primary group-hover:text-white cursor-pointer">
                    <span class="material-symbols-outlined text-sm">shopping_bag</span>
                    Add to Cart
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Trending Products -->
<section class="max-w-7xl mx-auto px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="font-headline text-4xl text-primary font-bold">Trending Plants</h2>
        <div class="w-20 h-1 bg-accent mx-auto mt-4"></div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php
        $query = "SELECT * FROM products WHERE (season IS NULL OR season = '') LIMIT 4";
        $result = mysqli_query($conn, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 border border-secondary/10">
                <a href="product_details.php?id=' . $row["id"] . '" class="block">
                    <div class="h-56 overflow-hidden relative">
                        <img src="' . htmlspecialchars(image_url($row["image"])) . '" alt="' . htmlspecialchars($row["name"]) . '" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                        <div class="absolute top-3 right-3 bg-accent text-white text-xs px-3 py-1 rounded-full font-bold">Trending</div>
                    </div>
                </a>
                <div class="p-5">
                    <h3 class="font-headline text-lg font-bold text-charcoal mb-1">' . htmlspecialchars($row["name"]) . '</h3>
                    <div class="flex items-center gap-1 mb-3">
                        <span class="material-symbols-outlined text-amber-400 text-sm" style="font-variation-settings:\'FILL\' 1">star</span>
                        <span class="material-symbols-outlined text-amber-400 text-sm" style="font-variation-settings:\'FILL\' 1">star</span>
                        <span class="material-symbols-outlined text-amber-400 text-sm" style="font-variation-settings:\'FILL\' 1">star</span>
                        <span class="material-symbols-outlined text-amber-400 text-sm" style="font-variation-settings:\'FILL\' 1">star_half</span>
                        <span class="text-charcoal/40 text-xs ml-1">(4.5)</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-primary font-bold text-xl">₹' . $row["price"] . '</span>
                            <span class="text-charcoal/40 text-sm line-through ml-2">₹' . ($row["price"] + 30) . '</span>
                        </div>
                        <a href="add_to_cart.php?product_id=' . $row["id"] . '" class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center hover:bg-primary hover:text-white text-primary transition-all no-underline">
                            <span class="material-symbols-outlined text-sm">shopping_cart</span>
                        </a>
                    </div>
                </div>
            </div>';
        }
        ?>
    </div>
</section>

<!-- Categories -->
<section class="bg-white/50 py-16">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-12">
            <h2 class="font-headline text-4xl text-primary font-bold">Browse Categories</h2>
            <div class="w-20 h-1 bg-accent mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            $query = "SELECT * FROM categories WHERE id != 9";
            $result = mysqli_query($conn, $query);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<a href="category.php?category_id=' . $row["id"] . '" class="group relative h-48 rounded-2xl overflow-hidden shadow-md hover:shadow-2xl transition-all duration-500 block">
                        <img src="' . htmlspecialchars(image_url($row["image"])) . '" alt="' . htmlspecialchars($row["name"]) . '" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex items-end p-5">
                            <span class="text-white font-headline text-lg font-bold">' . htmlspecialchars($row["name"]) . '</span>
                        </div>
                    </a>';
                }
            }
            ?>
        </div>
    </div>
</section>

<!-- Features Bar -->
<section class="max-w-7xl mx-auto px-8 py-12">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-secondary/10 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-3xl mb-3 block">local_shipping</span>
            <h4 class="font-label font-bold text-sm uppercase tracking-wider text-charcoal">Free Delivery</h4>
            <p class="text-charcoal/50 text-xs mt-1">On All Orders</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-secondary/10 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-3xl mb-3 block">payments</span>
            <h4 class="font-label font-bold text-sm uppercase tracking-wider text-charcoal">Best Prices</h4>
            <p class="text-charcoal/50 text-xs mt-1">On All Plants</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-secondary/10 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-3xl mb-3 block">percent</span>
            <h4 class="font-label font-bold text-sm uppercase tracking-wider text-charcoal">Discounts</h4>
            <p class="text-charcoal/50 text-xs mt-1">On All Orders</p>
        </div>
        <div class="bg-white rounded-xl p-6 text-center shadow-sm border border-secondary/10 hover:shadow-md transition-shadow">
            <span class="material-symbols-outlined text-primary text-3xl mb-3 block">lock</span>
            <h4 class="font-label font-bold text-sm uppercase tracking-wider text-charcoal">Secure Payment</h4>
            <p class="text-charcoal/50 text-xs mt-1">Multiple Methods</p>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="bg-white/50 py-16">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-12">
            <h2 class="font-headline text-4xl text-primary font-bold">Latest from Our Blog</h2>
            <div class="w-20 h-1 bg-accent mx-auto mt-4"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group border border-secondary/10">
                <div class="h-48 overflow-hidden"><img src="../../assets/images/blog/blog1.jfif" alt="Blog 1" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/></div>
                <div class="p-6">
                    <h3 class="font-headline text-xl font-bold text-charcoal mb-2">Why We Should Be Thankful For Every Tree</h3>
                    <p class="text-charcoal/60 text-sm mb-4 line-clamp-3">A single tree can take in an entire stadium worth of CO₂, reduces temperature up to 4°C, and provides oxygen for free.</p>
                    <a href="blog1.html" class="text-primary font-bold text-sm flex items-center gap-1 hover:text-secondary transition-colors">Read More <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                </div>
            </div>
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group border border-secondary/10">
                <div class="h-48 overflow-hidden"><img src="../../assets/images/blog/blog2.jpg" alt="Blog 2" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/></div>
                <div class="p-6">
                    <h3 class="font-headline text-xl font-bold text-charcoal mb-2">Best Plant Gifts for Festive Season</h3>
                    <p class="text-charcoal/60 text-sm mb-4 line-clamp-3">Plants are a terrific gift to give someone—here are the best ones for every occasion this festival season!</p>
                    <a href="blog2.html" class="text-primary font-bold text-sm flex items-center gap-1 hover:text-secondary transition-colors">Read More <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                </div>
            </div>
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 group border border-secondary/10">
                <div class="h-48 overflow-hidden"><img src="../../assets/images/blog/blog3.webp" alt="Blog 3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/></div>
                <div class="p-6">
                    <h3 class="font-headline text-xl font-bold text-charcoal mb-2">Go Eco-Friendly This Ganesh Utsav</h3>
                    <p class="text-charcoal/60 text-sm mb-4 line-clamp-3">Have a positive impact on the environment this festival season by choosing eco-friendly celebrations.</p>
                    <a href="blog3.html" class="text-primary font-bold text-sm flex items-center gap-1 hover:text-secondary transition-colors">Read More <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="w-full bg-primary">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 px-8 py-16 max-w-7xl mx-auto">
        <div class="space-y-4">
            <div class="font-headline text-xl text-neutral flex items-center gap-2"><span class="material-symbols-outlined text-secondary">eco</span>Flora Heaven</div>
            <p class="text-neutral/80 text-sm">Bringing nature's finest botanicals to your living space since 2020.</p>
        </div>
        <div class="space-y-4">
            <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Quick Links</h4>
            <nav class="flex flex-col space-y-2">
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="main.php">Home</a>
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="category.php?category_id=1">Shop</a>
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="about.php">About Us</a>
            </nav>
        </div>
        <div class="space-y-4">
            <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Categories</h4>
            <nav class="flex flex-col space-y-2">
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="category.php?category_id=1">Indoor Plants</a>
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="category.php?category_id=6">Succulents</a>
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="category.php?category_id=5">Bonsai</a>
            </nav>
        </div>
        <div class="space-y-4">
            <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Support</h4>
            <nav class="flex flex-col space-y-2">
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="about.php">Contact Us</a>
                <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="blog1.html">Blog</a>
            </nav>
        </div>
    </div>
    <div class="border-t border-white/10 max-w-7xl mx-auto py-8 px-8 text-neutral/60 text-xs text-center">
        <p>© 2025 Flora Heaven Botanical Nursery. All rights reserved.</p>
    </div>
</footer>

<!-- Toast Notification -->
<div id="cart-toast" class="fixed top-6 right-6 z-[100] bg-primary text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2 transition-all duration-300 transform -translate-y-5 opacity-0 pointer-events-none">
    <span class="material-symbols-outlined">check_circle</span>
    <span id="toast-msg">Added to cart!</span>
</div>

<script>
    // Slider
    let currentSlide = 0;
    const track = document.getElementById('slider-track');
    const totalSlides = 3;
    function slideRight() { currentSlide = (currentSlide + 1) % totalSlides; track.style.transform = `translateX(-${currentSlide * 100}%)`; }
    function slideLeft() { currentSlide = (currentSlide - 1 + totalSlides) % totalSlides; track.style.transform = `translateX(-${currentSlide * 100}%)`; }
    setInterval(slideRight, 5000);

    // Sticky nav
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 50) { nav.classList.add('shadow-md'); } else { nav.classList.remove('shadow-md'); }
    });

    // AJAX Add to Cart (by product ID)
    function addToCartAjax(productId, btn) {
        const origHTML = btn.innerHTML;
        btn.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">progress_activity</span> Adding...';
        btn.disabled = true;

        fetch('add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + productId + '&quantity=1'
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                btn.innerHTML = '<span class="material-symbols-outlined text-sm">check</span> Added!';
                btn.classList.add('bg-primary', 'text-white', 'border-primary');
                showToast(data.message || 'Added to cart!');
                const badge = document.getElementById('cart-badge');
                if (badge && data.cart_count) {
                    badge.textContent = data.cart_count;
                    badge.classList.remove('hidden');
                }
                setTimeout(() => {
                    btn.innerHTML = origHTML;
                    btn.disabled = false;
                    btn.classList.remove('bg-primary', 'text-white', 'border-primary');
                }, 2000);
            } else {
                showToast(data.message || 'Error', true);
                btn.innerHTML = origHTML;
                btn.disabled = false;
                if (data.redirect) { setTimeout(() => window.location.href = data.redirect, 1000); }
            }
        })
        .catch(() => {
            showToast('Failed to add to cart', true);
            btn.innerHTML = origHTML;
            btn.disabled = false;
        });
    }

    function showToast(msg, isError) {
        const toast = document.getElementById('cart-toast');
        const toastMsg = document.getElementById('toast-msg');
        toastMsg.textContent = msg;
        toast.style.background = isError ? '#dc2626' : '#2D5F3E';
        toast.classList.remove('opacity-0', 'pointer-events-none', '-translate-y-5');
        toast.classList.add('opacity-100', 'translate-y-0');
        setTimeout(() => {
            toast.classList.add('opacity-0', 'pointer-events-none', '-translate-y-5');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 3000);
    }
</script>
</body></html>
