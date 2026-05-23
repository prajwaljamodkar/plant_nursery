<?php
session_start();
include "../../includes/db_connect.php";
include_once "../../includes/climate_helper.php";

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT name, mobile, state, profile_image FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($query);
$orders_query = mysqli_query($conn, "SELECT order_id, order_status, order_date FROM orders WHERE user_id='$user_id' ORDER BY order_date DESC");

// Fetch climate info
$user_state = $user['state'] ?? 'Maharashtra';
$climate_zone = ClimateHelper::getClimateZone($user_state);
$climate_meta = ClimateHelper::getClimateMetadata($climate_zone);

// Count stats
$total_orders = mysqli_num_rows($orders_query);
$likes_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM likes WHERE user_id='$user_id'"));
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>My Profile - Flora Heaven</title>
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
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="deal.php">Deals</a>
        <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="about.php">About Us</a>
    </div>
    <div class="flex items-center space-x-4">
        <a href="like.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">favorite</a>
        <a href="cart.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">shopping_cart</a>
        <a href="../auth/logout.php" class="material-symbols-outlined text-primary hover:scale-95 transition-transform">logout</a>
    </div>
</div>
</nav>

<!-- Profile Header -->
<section class="pt-24 pb-12 bg-gradient-to-b from-primary/10 to-transparent">
    <div class="max-w-4xl mx-auto px-8">
        <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10 flex flex-col sm:flex-row items-center gap-8">
            <!-- Avatar -->
            <div class="relative">
                <?php if (!empty($user['profile_image'])): ?>
                <img src="../../uploads/profile_images/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="Profile" class="w-28 h-28 rounded-full object-cover border-4 border-primary/20 shadow-lg"/>
                <?php else: ?>
                <div class="w-28 h-28 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-4xl font-headline font-bold border-4 border-white shadow-lg">
                    <?php echo strtoupper(substr(htmlspecialchars($user['name']), 0, 1)); ?>
                </div>
                <?php endif; ?>
                <div class="absolute -bottom-1 -right-1 w-8 h-8 bg-secondary rounded-full flex items-center justify-center border-2 border-white">
                    <span class="material-symbols-outlined text-white text-sm" style="font-variation-settings:'FILL' 1">verified</span>
                </div>
            </div>
            <!-- User Info -->
            <div class="flex-1 text-center sm:text-left space-y-2">
                <h1 class="font-headline text-3xl font-bold text-primary"><?php echo htmlspecialchars($user['name']); ?></h1>
                <div class="flex flex-wrap gap-x-4 gap-y-2 justify-center sm:justify-start text-sm text-charcoal/60">
                    <p class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-base text-secondary">phone</span>
                        <?php echo htmlspecialchars($user['mobile'] ?? 'Not provided'); ?>
                    </p>
                    <p class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-base text-secondary">location_on</span>
                        <?php echo htmlspecialchars($user['state'] ?? 'Not selected'); ?>
                    </p>
                </div>
                <!-- Climate Zone Badge -->
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold border <?php echo $climate_meta['bg_class']; ?> mt-2">
                    <span class="material-symbols-outlined text-sm leading-none" style="font-variation-settings: 'FILL' 1;"><?php echo $climate_meta['icon']; ?></span>
                    <span>Climate: <strong><?php echo $climate_meta['name']; ?></strong></span>
                </div>
            </div>
            <!-- Actions -->
            <div class="flex gap-3">
                <a href="update_profile.php" class="flex items-center gap-2 px-5 py-3 bg-primary text-white rounded-xl font-bold text-sm hover:bg-forest-dark transition-all no-underline">
                    <span class="material-symbols-outlined text-sm">edit</span> Edit Profile
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Cards -->
<section class="max-w-4xl mx-auto px-8 -mt-4 mb-8">
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 text-center shadow-sm border border-secondary/10">
            <span class="material-symbols-outlined text-primary text-2xl mb-1 block">shopping_bag</span>
            <p class="font-headline text-2xl font-bold text-primary"><?php echo $total_orders; ?></p>
            <p class="text-charcoal/50 text-xs font-bold uppercase tracking-wider">Orders</p>
        </div>
        <div class="bg-white rounded-xl p-5 text-center shadow-sm border border-secondary/10">
            <span class="material-symbols-outlined text-red-400 text-2xl mb-1 block" style="font-variation-settings:'FILL' 1">favorite</span>
            <p class="font-headline text-2xl font-bold text-primary"><?php echo $likes_count; ?></p>
            <p class="text-charcoal/50 text-xs font-bold uppercase tracking-wider">Wishlist</p>
        </div>
        <div class="bg-white rounded-xl p-5 text-center shadow-sm border border-secondary/10">
            <span class="material-symbols-outlined text-secondary text-2xl mb-1 block" style="font-variation-settings:'FILL' 1">eco</span>
            <p class="font-headline text-2xl font-bold text-primary">🌱</p>
            <p class="text-charcoal/50 text-xs font-bold uppercase tracking-wider">Plant Lover</p>
        </div>
    </div>
</section>

<!-- Order History -->
<section class="max-w-4xl mx-auto px-8 pb-16">
    <div class="bg-white rounded-2xl p-8 shadow-sm border border-secondary/10">
        <h2 class="font-headline text-2xl font-bold text-primary mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined">history</span> Order History
        </h2>
        
        <?php if (mysqli_num_rows($orders_query) > 0): ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-primary/10">
                        <th class="text-left py-4 px-4 text-xs font-bold uppercase tracking-wider text-charcoal/50">Order ID</th>
                        <th class="text-left py-4 px-4 text-xs font-bold uppercase tracking-wider text-charcoal/50">Date</th>
                        <th class="text-left py-4 px-4 text-xs font-bold uppercase tracking-wider text-charcoal/50">Status</th>
                        <th class="text-left py-4 px-4 text-xs font-bold uppercase tracking-wider text-charcoal/50">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($orders_query)): 
                        $status = strtolower($order['order_status']);
                        $statusColors = [
                            'pending' => 'bg-amber-50 text-amber-700',
                            'processing' => 'bg-blue-50 text-blue-700',
                            'shipped' => 'bg-primary/10 text-primary',
                            'delivered' => 'bg-secondary/20 text-forest-dark',
                        ];
                        $statusClass = $statusColors[$status] ?? 'bg-neutral text-charcoal/60';
                    ?>
                    <tr class="border-b border-secondary/10 hover:bg-neutral/50 transition-colors">
                        <td class="py-4 px-4 font-medium text-sm"><?php echo htmlspecialchars($order['order_id']); ?></td>
                        <td class="py-4 px-4 text-charcoal/60 text-sm"><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                        <td class="py-4 px-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars($order['order_status']); ?>
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <form action="track_order.php" method="POST" class="inline">
                                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['order_id']); ?>">
                                <button type="submit" class="flex items-center gap-1 px-4 py-2 bg-primary/10 text-primary rounded-lg text-xs font-bold hover:bg-primary hover:text-white transition-all cursor-pointer">
                                    <span class="material-symbols-outlined text-sm">local_shipping</span> Track
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="text-center py-12">
            <span class="material-symbols-outlined text-6xl text-secondary/30 mb-4 block">shopping_bag</span>
            <h3 class="font-headline text-xl text-charcoal/40 mb-4">No orders yet</h3>
            <a href="category.php?category_id=1" class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-xl font-bold text-sm hover:bg-forest-dark transition-all no-underline">
                <span class="material-symbols-outlined text-sm">shopping_bag</span> Start Shopping
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Footer -->
<footer class="w-full bg-primary">
    <div class="border-t border-white/10 max-w-7xl mx-auto py-8 px-8 text-neutral/60 text-xs text-center">
        <p>© 2025 Flora Heaven Botanical Nursery. All rights reserved.</p>
    </div>
</footer>
</body></html>