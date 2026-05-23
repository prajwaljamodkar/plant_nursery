<?php
session_start();
include '../../includes/db_connect.php';
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/admin_login.php");
    exit();
}

// Fetch stats
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_price), 0) as total FROM orders"))['total'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE order_status='Pending'"))['count'];

// Recent orders
$recent_orders = mysqli_query($conn, "SELECT o.order_id, o.full_name, o.total_price, o.order_status, o.order_date, p.name as product_name FROM orders o LEFT JOIN products p ON o.product_id = p.id ORDER BY o.order_date DESC LIMIT 8");
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Admin Dashboard - Flora Heaven</title>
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

<!-- Admin Sidebar + Main -->
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-72 bg-forest-dark text-neutral flex flex-col shrink-0 fixed h-full z-40">
        <div class="p-8 border-b border-white/10">
            <a href="admin_dashboard.php" class="font-headline text-2xl font-bold text-neutral flex items-center gap-2 no-underline">
                <span class="material-symbols-outlined text-secondary" style="font-variation-settings:'FILL' 1">eco</span>
                Flora Heaven
            </a>
            <p class="text-neutral/50 text-xs mt-1 uppercase tracking-widest">Admin Portal</p>
        </div>
        <nav class="flex-1 p-6 space-y-2">
            <a href="admin_dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white font-bold text-sm no-underline">
                <span class="material-symbols-outlined text-secondary">dashboard</span> Dashboard
            </a>
            <a href="admin_orders.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-neutral/70 hover:bg-white/5 hover:text-white transition-all text-sm no-underline">
                <span class="material-symbols-outlined">receipt_long</span> Manage Orders
                <?php if ($pending_orders > 0): ?>
                <span class="ml-auto bg-accent text-forest-dark text-xs px-2 py-0.5 rounded-full font-bold"><?php echo $pending_orders; ?></span>
                <?php endif; ?>
            </a>
            <a href="admin_order_records.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-neutral/70 hover:bg-white/5 hover:text-white transition-all text-sm no-underline">
                <span class="material-symbols-outlined">analytics</span> Order Records
            </a>
            <a href="add_product.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-neutral/70 hover:bg-white/5 hover:text-white transition-all text-sm no-underline">
                <span class="material-symbols-outlined">add_circle</span> Add Product
            </a>
            <a href="stock_management.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-neutral/70 hover:bg-white/5 hover:text-white transition-all text-sm no-underline">
                <span class="material-symbols-outlined">inventory_2</span> Stock Management
            </a>
            <a href="sales_statistics.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-neutral/70 hover:bg-white/5 hover:text-white transition-all text-sm no-underline">
                <span class="material-symbols-outlined">bar_chart</span> Sales Statistics
            </a>
        </nav>
        <div class="p-6 border-t border-white/10">
            <a href="../auth/admin_logout.php" class="flex items-center gap-3 px-4 py-3 rounded-xl text-red-300 hover:bg-red-500/10 transition-all text-sm font-medium no-underline">
                <span class="material-symbols-outlined">logout</span> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-72">
        <!-- Header -->
        <header class="bg-white/80 backdrop-blur-md border-b border-secondary/10 px-10 py-6 sticky top-0 z-30">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="font-headline text-3xl font-bold text-primary">Dashboard</h1>
                    <p class="text-charcoal/50 text-sm mt-1">Welcome back, Admin</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-charcoal/40 text-sm"><?php echo date('l, d M Y'); ?></span>
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-bold">A</div>
                </div>
            </div>
        </header>

        <div class="p-10">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-secondary/10 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary">shopping_bag</span>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-charcoal/40">Orders</span>
                    </div>
                    <p class="font-headline text-3xl font-bold text-primary"><?php echo $total_orders; ?></p>
                    <p class="text-charcoal/50 text-xs mt-1"><?php echo $pending_orders; ?> pending</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-secondary/10 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-accent/10 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-accent">payments</span>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-charcoal/40">Revenue</span>
                    </div>
                    <p class="font-headline text-3xl font-bold text-primary">₹<?php echo number_format($total_revenue); ?></p>
                    <p class="text-charcoal/50 text-xs mt-1">Total earnings</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-secondary/10 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-secondary">potted_plant</span>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-charcoal/40">Products</span>
                    </div>
                    <p class="font-headline text-3xl font-bold text-primary"><?php echo $total_products; ?></p>
                    <p class="text-charcoal/50 text-xs mt-1">Active listings</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-secondary/10 hover:shadow-lg transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                            <span class="material-symbols-outlined text-blue-500">group</span>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-charcoal/40">Users</span>
                    </div>
                    <p class="font-headline text-3xl font-bold text-primary"><?php echo $total_users; ?></p>
                    <p class="text-charcoal/50 text-xs mt-1">Registered customers</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
                <a href="admin_orders.php" class="bg-gradient-to-br from-primary to-forest-dark text-white rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 no-underline group">
                    <span class="material-symbols-outlined text-3xl mb-3 block group-hover:scale-110 transition-transform">receipt_long</span>
                    <h3 class="font-bold text-sm">Manage Orders</h3>
                    <p class="text-white/60 text-xs mt-1">Process customer orders</p>
                </a>
                <a href="add_product.php" class="bg-gradient-to-br from-secondary to-primary text-white rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 no-underline group">
                    <span class="material-symbols-outlined text-3xl mb-3 block group-hover:scale-110 transition-transform">add_circle</span>
                    <h3 class="font-bold text-sm">Add Product</h3>
                    <p class="text-white/60 text-xs mt-1">Create new listings</p>
                </a>
                <a href="stock_management.php" class="bg-gradient-to-br from-accent to-amber-700 text-white rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 no-underline group">
                    <span class="material-symbols-outlined text-3xl mb-3 block group-hover:scale-110 transition-transform">inventory_2</span>
                    <h3 class="font-bold text-sm">Stock Management</h3>
                    <p class="text-white/60 text-xs mt-1">Update product stock</p>
                </a>
                <a href="sales_statistics.php" class="bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-2xl p-6 hover:shadow-xl transition-all hover:-translate-y-1 no-underline group">
                    <span class="material-symbols-outlined text-3xl mb-3 block group-hover:scale-110 transition-transform">bar_chart</span>
                    <h3 class="font-bold text-sm">Sales Statistics</h3>
                    <p class="text-white/60 text-xs mt-1">View reports & analytics</p>
                </a>
            </div>

            <!-- Recent Orders Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-secondary/10 overflow-hidden">
                <div class="flex items-center justify-between p-6 border-b border-secondary/10">
                    <h2 class="font-headline text-xl font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined">history</span> Recent Orders
                    </h2>
                    <a href="admin_orders.php" class="text-primary text-sm font-bold hover:text-secondary transition-colors no-underline flex items-center gap-1">
                        View All <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-neutral/50">
                                <th class="text-left py-4 px-6 text-xs font-bold uppercase tracking-wider text-charcoal/50">Order ID</th>
                                <th class="text-left py-4 px-6 text-xs font-bold uppercase tracking-wider text-charcoal/50">Customer</th>
                                <th class="text-left py-4 px-6 text-xs font-bold uppercase tracking-wider text-charcoal/50">Product</th>
                                <th class="text-left py-4 px-6 text-xs font-bold uppercase tracking-wider text-charcoal/50">Amount</th>
                                <th class="text-left py-4 px-6 text-xs font-bold uppercase tracking-wider text-charcoal/50">Date</th>
                                <th class="text-left py-4 px-6 text-xs font-bold uppercase tracking-wider text-charcoal/50">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                            <?php while ($order = mysqli_fetch_assoc($recent_orders)):
                                $status = strtolower($order['order_status']);
                                $statusColors = [
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'processing' => 'bg-blue-50 text-blue-700',
                                    'shipped' => 'bg-primary/10 text-primary',
                                    'delivered' => 'bg-secondary/20 text-forest-dark',
                                    'cancelled' => 'bg-red-50 text-red-600',
                                ];
                                $statusClass = $statusColors[$status] ?? 'bg-neutral text-charcoal/60';
                            ?>
                            <tr class="border-b border-secondary/5 hover:bg-neutral/30 transition-colors">
                                <td class="py-4 px-6 font-mono text-sm font-medium"><?php echo htmlspecialchars($order['order_id']); ?></td>
                                <td class="py-4 px-6 text-sm"><?php echo htmlspecialchars($order['full_name']); ?></td>
                                <td class="py-4 px-6 text-sm text-charcoal/60"><?php echo htmlspecialchars($order['product_name'] ?? 'N/A'); ?></td>
                                <td class="py-4 px-6 text-sm font-bold text-primary">₹<?php echo number_format($order['total_price'], 2); ?></td>
                                <td class="py-4 px-6 text-sm text-charcoal/50"><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                                <td class="py-4 px-6">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?php echo $statusClass; ?>">
                                        <?php echo htmlspecialchars($order['order_status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-12 text-center text-charcoal/40">
                                    <span class="material-symbols-outlined text-4xl block mb-2">inbox</span>
                                    No orders yet
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

</body></html>