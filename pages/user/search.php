<?php
session_start();
include '../../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

function image_url($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) return $path;
    return '../../' . $path;
}

$query_str = isset($_GET['query']) ? trim($_GET['query']) : '';
$results = [];

if ($query_str !== '') {
    $search_term = "%" . $query_str . "%";
    $query = "SELECT p.*, c.name as category_name FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sss", $search_term, $search_term, $search_term);
    mysqli_stmt_execute($stmt);
    $result_set = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result_set)) {
        $results[] = $row;
    }
}
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Search Results: "<?php echo htmlspecialchars($query_str); ?>" - Flora Heaven</title>
<meta name="description" content="Search results for premium plants at Flora Heaven Botanical Nursery.">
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
<nav class="fixed top-0 w-full z-50 bg-neutral/80 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
<div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto w-full">
    <a class="font-headline text-2xl font-bold text-primary flex items-center gap-2" href="main.php">
        <span class="material-symbols-outlined text-secondary">eco</span>Flora Heaven
    </a>
    
    <!-- Navbar Search Bar -->
    <div class="hidden md:flex items-center relative max-w-xs w-64 mx-4">
        <form action="search.php" method="GET" class="w-full relative m-0">
            <input type="text" name="query" value="<?php echo htmlspecialchars($query_str); ?>" placeholder="Search plants..." class="w-full bg-white/50 border border-secondary/20 rounded-full px-4 py-1.5 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all placeholder:text-charcoal/40" required/>
            <button type="submit" class="absolute left-3 top-1/2 -translate-y-1/2 text-charcoal/40 hover:text-primary transition-colors flex items-center justify-center p-0 border-0 bg-transparent cursor-pointer">
                <span class="material-symbols-outlined text-lg">search</span>
            </button>
        </form>
    </div>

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

<!-- Page Header -->
<div class="pt-28 pb-8 bg-gradient-to-b from-primary/5 to-transparent">
    <div class="max-w-7xl mx-auto px-8">
        <div class="flex items-center gap-2 text-sm text-charcoal/60 mb-4">
            <a href="main.php" class="hover:text-primary transition-colors">Home</a>
            <span class="material-symbols-outlined text-xs">chevron_right</span>
            <span class="text-primary font-medium">Search Results</span>
        </div>
        <h1 class="font-headline text-3xl md:text-4xl text-primary font-bold">Search Results</h1>
        <p class="text-charcoal/60 mt-2">Showing results for: <strong class="text-primary">"<?php echo htmlspecialchars($query_str); ?>"</strong></p>
    </div>
</div>

<!-- Search Input & Results Grid -->
<div class="max-w-7xl mx-auto px-8 py-8">
    <!-- Big Search Input for focus on Search page -->
    <div class="mb-10 max-w-xl mx-auto bg-white p-6 rounded-2xl shadow-sm border border-secondary/10">
        <form action="search.php" method="GET" class="flex gap-3">
            <div class="relative flex-1">
                <input type="text" name="query" value="<?php echo htmlspecialchars($query_str); ?>" placeholder="Search by plant name, category, or description..." class="w-full bg-neutral border border-secondary/20 rounded-full px-5 py-3 pl-12 text-base focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all placeholder:text-charcoal/40" required/>
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-charcoal/50 text-xl">search</span>
            </div>
            <button type="submit" class="bg-primary text-white px-6 py-3 rounded-full hover:bg-forest-dark transition-colors font-bold text-sm">Search</button>
        </form>
    </div>

    <!-- Results Section -->
    <main class="w-full">
        <div class="flex items-center justify-between mb-8 border-b border-secondary/10 pb-4">
            <h2 class="font-headline text-2xl text-primary font-bold">Matches (<?php echo count($results); ?>)</h2>
        </div>

        <?php if (count($results) > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach ($results as $row):
                $is_out_of_stock = ($row['stock'] <= 0);
            ?>
            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 transform hover:-translate-y-2 border border-secondary/10 <?php echo $is_out_of_stock ? 'opacity-75' : ''; ?> flex flex-col h-full">
                <a href="product_details.php?id=<?php echo $row['id']; ?>" class="block">
                    <div class="h-52 overflow-hidden relative bg-background/50">
                        <img src="<?php echo htmlspecialchars(image_url($row['image'])); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"/>
                        <?php if ($is_out_of_stock): ?>
                        <div class="absolute top-3 left-3 bg-red-500 text-white text-xs px-3 py-1 rounded-full font-bold">Sold Out</div>
                        <?php elseif ($row['stock'] < 5): ?>
                        <div class="absolute top-3 left-3 bg-amber-500 text-white text-xs px-3 py-1 rounded-full font-bold">Only <?php echo $row['stock']; ?> left!</div>
                        <?php endif; ?>
                        
                        <?php if (isset($row['category_name'])): ?>
                        <span class="absolute bottom-3 right-3 bg-primary/80 backdrop-blur text-white text-[10px] uppercase font-bold tracking-wider px-3 py-1 rounded-full">
                            <?php echo htmlspecialchars($row['category_name']); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="font-headline text-lg font-bold text-charcoal mb-2 line-clamp-1"><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="text-charcoal/50 text-xs mb-4 line-clamp-2"><?php echo htmlspecialchars($row['description']); ?></p>
                    <p class="text-primary font-bold text-xl mb-4 mt-auto">₹<?php echo number_format($row['price'], 2); ?></p>
                    <div class="flex gap-2">
                        <a href="like.php?product_id=<?php echo $row['id']; ?>" class="flex-1 flex items-center justify-center gap-1 py-2.5 border-2 border-secondary/30 text-primary rounded-xl hover:border-primary hover:bg-primary/5 transition-all text-xs font-bold no-underline">
                            <span class="material-symbols-outlined text-sm">favorite</span> Like
                        </a>
                        <?php if ($is_out_of_stock): ?>
                        <span class="flex-grow flex items-center justify-center gap-1 py-2.5 bg-charcoal/10 text-charcoal/40 rounded-xl text-xs font-bold cursor-not-allowed">
                            Sold Out
                        </span>
                        <?php else: ?>
                        <a href="add_to_cart.php?product_id=<?php echo $row['id']; ?>" class="flex-grow flex items-center justify-center gap-1 py-2.5 bg-primary text-white rounded-xl hover:bg-forest-dark transition-all text-xs font-bold no-underline">
                            <span class="material-symbols-outlined text-sm">shopping_cart</span> Add
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="bg-white rounded-2xl p-16 text-center border border-secondary/10 max-w-2xl mx-auto mt-8">
            <span class="material-symbols-outlined text-6xl text-secondary/40 mb-4 block">search_off</span>
            <h3 class="font-headline text-2xl text-charcoal/60 mb-2">No matches found</h3>
            <p class="text-charcoal/40">Try checking your spelling or search for general keywords like "bonsai", "indoor", "mint", etc.</p>
        </div>
        <?php endif; ?>
    </main>
</div>

<!-- Footer -->
<footer class="w-full bg-primary mt-20">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 px-8 py-16 max-w-7xl mx-auto text-neutral">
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

<script>
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 50) { nav.classList.add('shadow-md'); } else { nav.classList.remove('shadow-md'); }
    });
</script>
</body></html>
