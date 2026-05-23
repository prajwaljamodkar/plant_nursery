<?php
session_start();
include '../../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get cart count for navbar
$cart_q = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$user_id'");
$cart_row = mysqli_fetch_assoc($cart_q);
$cart_count = $cart_row['total'] ?? 0;

// Helper: return correct image URL
function image_url($path) {
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    return '../../' . $path;
}
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Deals &amp; Offers | Flora Heaven Botanical Garden</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;family=Public+Sans:wght@700;800&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#2D5F3E", secondary: "#8BAF7C", accent: "#C8A96E",
                        neutral: "#F5F0E8", charcoal: "#2C2C2C", "forest-dark": "#1A3A26",
                        surface: "#FAFAF7", gold: "#C8A96E", background: "#F5F0E8",
                        "accent-brown": "#8B6F47", "accent-gold": "#C8A96E"
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "full": "9999px"
                    },
                    fontFamily: {
                        headline: ["Playfair Display", "serif"],
                        display: ["Public Sans", "sans-serif"],
                        body: ["Plus Jakarta Sans", "sans-serif"],
                        label: ["Plus Jakarta Sans", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .filled-icon {
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .hero-gradient {
            background: linear-gradient(to right, rgba(45, 95, 62, 0.6), rgba(45, 95, 62, 0.2));
        }
        .premium-shadow {
            box-shadow: 0 20px 40px -15px rgba(45, 95, 62, 0.1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 60px -12px rgba(45, 95, 62, 0.15);
        }
        .toast-anim { animation: toastIn 0.4s ease-out; }
        @keyframes toastIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    </style>
    <script src="search_suggestions.js" defer></script>
</head>

<body class="bg-neutral font-body text-charcoal">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-neutral/80 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
        <div class="flex justify-between items-center w-full px-8 py-4 max-w-7xl mx-auto">
            <a href="main.php" class="font-headline text-2xl font-bold text-primary no-underline flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary">eco</span>Flora Heaven
            </a>
            <div class="hidden md:flex space-x-8 items-center">
                <a class="text-charcoal hover:text-primary transition-colors duration-200" href="main.php">Home</a>
                <a class="text-charcoal hover:text-primary transition-colors duration-200" href="category.php?category_id=1">Shop</a>
                <a class="text-primary font-bold border-b-2 border-primary pb-1" href="deal.php">Deals</a>
                <a class="text-charcoal hover:text-primary transition-colors duration-200" href="about.php">About Us</a>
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

            <div class="flex items-center space-x-5">
                <a href="like.php" class="material-symbols-outlined text-primary hover:scale-110 transition-transform">favorite</a>
                <a href="cart.php" class="material-symbols-outlined text-primary hover:scale-110 transition-transform relative" id="cart-icon">
                    shopping_cart
                    <span class="absolute -top-1 -right-1 w-5 h-5 bg-gold rounded-full text-[10px] font-bold text-white flex items-center justify-center <?php echo $cart_count > 0 ? '' : 'hidden'; ?>" id="cart-badge"><?php echo $cart_count; ?></span>
                </a>
                <a href="profile.php" class="material-symbols-outlined text-primary hover:scale-110 transition-transform">person</a>
                <a href="../auth/logout.php" class="material-symbols-outlined text-primary hover:scale-110 transition-transform">logout</a>
            </div>
        </div>
    </nav>

    <!-- Hero Banner with Countdown -->
    <section class="pt-20 relative h-[80vh] w-full overflow-hidden">
        <div class="absolute inset-0">
            <img alt="Seasonal Sale Banner" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDG1gM4_gSN0vO-fw2dZuu540PgCiThaw3yVDMZ8EtSFLDQxZe2EZQM_DC5t5grQsLoCCIkKLEVDRe27eEYsZTHuvRBm1Sy90iaytDMu-zDt-pQj2jPagtVjafnt2ZgbCxctK9IvBjvFnH4nOiY_2AQe9R_4BEPFBjnSDbquDqzV2eb_3XHsBqDlRxWjAsqrgyD2S4qQulO96R3Lc1CtTEKtEP5wCTGoeJtC2GySBYX9IgXhKwVqvbrfzGABMt1YdVWOl1nLTWCP5k" />
            <div class="absolute inset-0 hero-gradient"></div>
        </div>
        <div class="relative h-full max-w-7xl mx-auto px-8 flex flex-col justify-center items-start text-white">
            <span class="bg-accent-gold text-primary font-bold px-4 py-1 rounded-full text-sm tracking-widest uppercase mb-6">Limited Time Offer</span>
            <h1 class="font-headline text-6xl md:text-8xl mb-6 max-w-2xl leading-tight">Seasonal Sale — Up to 50% Off</h1>
            <!-- Countdown Timer -->
            <div class="flex gap-4 mb-10">
                <div class="flex flex-col items-center">
                    <div class="glass-card text-primary w-20 h-20 rounded-xl flex items-center justify-center text-3xl font-bold mb-2">02</div>
                    <span class="text-xs font-bold tracking-widest uppercase">Days</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="glass-card text-primary w-20 h-20 rounded-xl flex items-center justify-center text-3xl font-bold mb-2">14</div>
                    <span class="text-xs font-bold tracking-widest uppercase">Hours</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="glass-card text-primary w-20 h-20 rounded-xl flex items-center justify-center text-3xl font-bold mb-2">38</div>
                    <span class="text-xs font-bold tracking-widest uppercase">Mins</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="glass-card text-primary w-20 h-20 rounded-xl flex items-center justify-center text-3xl font-bold mb-2" id="seconds">45</div>
                    <span class="text-xs font-bold tracking-widest uppercase">Secs</span>
                </div>
            </div>
            <a href="#trending-section" class="bg-primary hover:bg-opacity-90 text-white font-bold py-4 px-10 rounded-full transition-all duration-300 transform hover:scale-105 premium-shadow flex items-center gap-2 no-underline">
                Shop Now
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
        </div>
    </section>

    <!-- Featured Deals Section -->
    <section class="max-w-7xl mx-auto px-8 py-24">
        <h2 class="font-headline text-4xl mb-12 text-primary flex items-center gap-4">
            Hot Deals This Week
            <div class="h-px flex-1 bg-secondary/20"></div>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Banner 1 -->
            <div class="group relative h-[450px] rounded-2xl overflow-hidden premium-shadow">
                <img alt="Buy 1 Get 1 Banner" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIfakQAlZYfzkgwYyAAM4j0GqrqGQTPmyHmXIdWOsdbi_nz5i3uBjPMwc_w4mbyCrfuUYEH1GOFjyuM_93iWGIjUSCFBhpkEybJPnGWmVvwbwRvG5VN8AlgZZN5LimRA-cJuceuEywNFLT1O5w8vlnlWpCWfdRXzxpoK87k28Vs0xKv3CQ7N9Dqu-3lMpgnc84zMaOOqc6VdiRDDbG_CNdjljQIl8BsMz7Cfic7aL6xq9Und_EnCTk-SYf15j9NJXGSl3j3tWTvnQ" />
                <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex flex-col justify-end p-10">
                    <h3 class="font-headline text-4xl text-white mb-4">Buy 1 Get 1 Free - Indoor Plants</h3>
                    <p class="text-white/80 mb-6 max-w-md">Double your green sanctuary with our curated indoor collection. Limited time only.</p>
                    <a class="text-white font-bold flex items-center gap-2 group-hover:gap-4 transition-all no-underline" href="category.php?category_id=1">
                        Explore Collection <span class="material-symbols-outlined">trending_flat</span>
                    </a>
                </div>
            </div>
            <!-- Banner 2 -->
            <div class="group relative h-[450px] rounded-2xl overflow-hidden premium-shadow">
                <img alt="Flat 40% Off Succulents" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgMP2ad3zcPw7bcAXaru4T5i8t5gfYa4hkywy9P1JMvjAckCtMrndLnycg5Deu-t0Kr_eTfgDrg9OjcBzFBKf9vgwgoUhKDG4yX1UXMg89LNZ2rj_996LYL35yo5QiITpIsbUr6HFRZog02P6m4h91_CX4gvuzFvT7Hvj4xp7XC3ceoCcbKgJOLTXOUlqCJ0CRPJ-0UiICYRqa9JDPujzbsmu3dwekuaJ4zYgxR26xQlwjjI7t9wVpQg6lAe6N1uoja2vOnaJtkw0" />
                <div class="absolute inset-0 bg-gradient-to-t from-accent-brown/80 to-transparent flex flex-col justify-end p-10">
                    <h3 class="font-headline text-4xl text-white mb-4">Flat 40% Off - Succulents Collection</h3>
                    <p class="text-white/80 mb-6 max-w-md">Low maintenance, high style. Grab your favorite succulents at unbeatable prices.</p>
                    <a class="text-white font-bold flex items-center gap-2 group-hover:gap-4 transition-all no-underline" href="category.php?category_id=6">
                        Shop Succulents <span class="material-symbols-outlined">trending_flat</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trending Deals Grid -->
    <section id="trending-section" class="bg-white/50 py-24 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-8">
            <h2 class="font-headline text-4xl mb-12 text-primary flex items-center gap-4">
                🔥 Trending Plant Deals
                <div class="h-px flex-1 bg-secondary/20"></div>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php
                // Fetch 6 actual plants from DB to display as trending deals
                $query = "SELECT * FROM products WHERE category_id != 9 ORDER BY price DESC LIMIT 6";
                $result = mysqli_query($conn, $query);
                $index = 0;
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $index++;
                        // Determine sale badge and color dynamically
                        $badge = '40% OFF';
                        $badgeColor = 'bg-primary';
                        if ($index % 3 == 0) {
                            $badge = 'HOT DEAL';
                            $badgeColor = 'bg-orange-600';
                        } elseif ($index % 2 == 0) {
                            $badge = 'BOGO';
                            $badgeColor = 'bg-accent-gold';
                        }
                        $price = floatval($row['price']);
                        $orig_price = $price * 1.5;
                        ?>
                        <div class="bg-white rounded-2xl p-4 transition-all duration-300 card-hover group premium-shadow flex flex-col justify-between">
                            <div>
                                <div class="relative h-72 rounded-xl overflow-hidden mb-6 bg-background/30">
                                    <img alt="<?php echo htmlspecialchars($row['name']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" src="<?php echo htmlspecialchars(image_url($row['image'])); ?>" />
                                    <span class="absolute top-4 left-4 <?php echo $badgeColor; ?> text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest"><?php echo $badge; ?></span>
                                    <a href="like.php?product_id=<?php echo $row['id']; ?>" class="absolute top-4 right-4 w-10 h-10 bg-white/80 backdrop-blur rounded-full flex items-center justify-center hover:bg-white transition-colors text-primary hover:text-red-500">
                                        <span class="material-symbols-outlined text-xl">favorite</span>
                                    </a>
                                </div>
                                <div class="px-2">
                                    <h3 class="font-headline text-xl mb-2 text-charcoal"><?php echo htmlspecialchars($row['name']); ?></h3>
                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="text-accent-gold flex">
                                            <span class="material-symbols-outlined filled-icon text-sm">star</span>
                                            <span class="material-symbols-outlined filled-icon text-sm">star</span>
                                            <span class="material-symbols-outlined filled-icon text-sm">star</span>
                                            <span class="material-symbols-outlined filled-icon text-sm">star</span>
                                            <span class="material-symbols-outlined text-sm">star_half</span>
                                        </span>
                                        <span class="text-xs text-charcoal/60 font-medium">(<?php echo (22 + ($row['id'] * 7) % 90); ?> Reviews)</span>
                                    </div>
                                    <p class="text-sm text-charcoal/70 mb-4"><?php echo htmlspecialchars(substr($row['description'], 0, 90)) . '...'; ?></p>
                                </div>
                            </div>
                            <div class="px-2 mt-auto">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl font-bold text-primary font-display">₹<?php echo number_format($price, 2); ?></span>
                                        <span class="text-charcoal/40 line-through text-sm">₹<?php echo number_format($orig_price, 2); ?></span>
                                    </div>
                                    <button onclick="addToCartAjax(<?php echo $row['id']; ?>, this)" class="bg-secondary/10 hover:bg-primary hover:text-white text-primary w-12 h-12 rounded-full flex items-center justify-center transition-all duration-300 cursor-pointer">
                                        <span class="material-symbols-outlined">shopping_cart</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='col-span-full text-center py-12'><h3 class='text-xl text-charcoal/40'>No deals found in catalog.</h3></div>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="flex flex-col md:flex-row min-h-[600px]">
        <div class="w-full md:w-1/2 relative overflow-hidden">
            <img alt="Botanical expert at work" class="absolute inset-0 w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuA1waJjJs4zH4PS2s2EwT8EusEdlwAqpbZx5j9uyqusvJMev1BPadPJkX4xGMXKuAy3FGyA7amSf8lueSKAsCHG0OrG4cnIs6j_acBSFYvtWQR1Wa52suW5DsYgR2qGhIlkcnXhN90ArDBp4rCIzPHKGWUJmBcGwjRuh-P0v2W3YrrsIabt_9OHa4j-f4-kD6CI9-uxMEGhkwraBQoAhdl5aWM66WidTfMv2cWVCWmIebBtPQB8xe6HXXoTrWebvAuT-iIjUxZvNJ4" />
            <div class="absolute inset-0 bg-primary/20"></div>
        </div>
        <div class="w-full md:w-1/2 bg-surface p-12 md:p-24 flex flex-col justify-center">
            <h2 class="font-headline text-5xl text-primary mb-10 leading-tight">Crafting Your Green Sanctuary</h2>
            <div class="space-y-8">
                <div class="flex items-start gap-5">
                    <span class="material-symbols-outlined text-accent-gold text-3xl filled-icon">check_circle</span>
                    <div>
                        <h4 class="font-bold text-xl mb-1">High-Quality Plants</h4>
                        <p class="text-charcoal/60 leading-relaxed">Direct from our nursery to your home, ensuring maximum vitality and growth.</p>
                    </div>
                </div>
                <div class="flex items-start gap-5">
                    <span class="material-symbols-outlined text-accent-gold text-3xl filled-icon">check_circle</span>
                    <div>
                        <h4 class="font-bold text-xl mb-1">Affordable Prices</h4>
                        <p class="text-charcoal/60 leading-relaxed">Luxury botanical experiences designed to be accessible for every plant lover.</p>
                    </div>
                </div>
                <div class="flex items-start gap-5">
                    <span class="material-symbols-outlined text-accent-gold text-3xl filled-icon">check_circle</span>
                    <div>
                        <h4 class="font-bold text-xl mb-1">Fast &amp; Safe Delivery</h4>
                        <p class="text-charcoal/60 leading-relaxed">Specialized eco-packaging keeps your green friends secure during transit.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="max-w-7xl mx-auto px-8 py-24">
        <div class="relative glass-card rounded-3xl p-16 text-center overflow-hidden premium-shadow">
            <div class="absolute -top-12 -left-12 w-48 h-48 bg-secondary/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-12 -right-12 w-48 h-48 bg-primary/10 rounded-full blur-3xl"></div>
            <h2 class="font-headline text-5xl text-primary mb-6 relative z-10">Don’t Miss a Deal!</h2>
            <p class="text-charcoal/70 mb-10 max-w-lg mx-auto relative z-10">Subscribe to our newsletter for exclusive early access to flash sales, botanical care tips, and new arrival notifications.</p>
            <form class="flex flex-col md:flex-row gap-4 max-w-xl mx-auto relative z-10" onsubmit="event.preventDefault(); alert('Subscribed successfully!');">
                <input class="flex-1 bg-white border border-secondary/20 rounded-full px-8 py-4 focus:ring-primary focus:border-primary placeholder:text-charcoal/40 focus:outline-none" placeholder="Enter your email address" type="email" required />
                <button class="bg-primary hover:bg-opacity-90 text-white font-bold py-4 px-10 rounded-full transition-all premium-shadow shadow-primary/20" type="submit">Subscribe</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="w-full bg-primary text-neutral">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 px-8 py-16 max-w-7xl mx-auto">
            <div class="space-y-4">
                <div class="font-headline text-xl text-neutral flex items-center gap-2"><span class="material-symbols-outlined text-secondary">eco</span>Flora Heaven</div>
                <p class="text-neutral/80 text-sm">Bringing nature's finest botanicals to your living space since 2020.</p>
            </div>
            <div class="space-y-4">
                <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Quick Links</h4>
                <nav class="flex flex-col space-y-2">
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="main.php">Home</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="category.php?category_id=1">Shop</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="about.php">About Us</a>
                </nav>
            </div>
            <div class="space-y-4">
                <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Categories</h4>
                <nav class="flex flex-col space-y-2">
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="category.php?category_id=1">Indoor Plants</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="category.php?category_id=6">Succulents</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="category.php?category_id=5">Bonsai</a>
                </nav>
            </div>
            <div class="space-y-4">
                <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Support</h4>
                <nav class="flex flex-col space-y-2">
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="about.php">Contact Us</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm no-underline" href="blog1.html">Blog</a>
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
        // Simple micro-interaction for countdown seconds
        const secondsEl = document.getElementById('seconds');
        if (secondsEl) {
            let seconds = 45;
            setInterval(() => {
                seconds = seconds > 0 ? seconds - 1 : 59;
                secondsEl.innerText = seconds.toString().padStart(2, '0');
            }, 1000);
        }

        // Scroll listener for sticky navbar shadow
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (nav) {
                if (window.scrollY > 50) {
                    nav.classList.add('shadow-md');
                } else {
                    nav.classList.remove('shadow-md');
                }
            }
        });

        // AJAX Add to Cart (by product ID)
        function addToCartAjax(productId, btn) {
            const origHTML = btn.innerHTML;
            btn.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">progress_activity</span>';
            btn.disabled = true;

            fetch('add_to_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'product_id=' + productId + '&quantity=1'
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<span class="material-symbols-outlined text-sm">check</span>';
                    btn.classList.add('bg-primary', 'text-white');
                    showToast(data.message || 'Added to cart!');
                    const badge = document.getElementById('cart-badge');
                    if (badge && data.cart_count) {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('hidden');
                    }
                    setTimeout(() => {
                        btn.innerHTML = origHTML;
                        btn.disabled = false;
                        btn.classList.remove('bg-primary', 'text-white');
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
</body>
</html>
