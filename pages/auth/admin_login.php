<?php
include '../../includes/db_connect.php';
session_start();

$login_error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM admin WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $db_password);
        $stmt->fetch();

        // Plain text password check
        if ($password == $db_password) {
            $_SESSION['admin'] = $id;
            echo "<script>setTimeout(function(){ window.location='../admin/admin_dashboard.php'; }, 800);</script>";
        } else {
            $login_error = 'Incorrect password!';
        }
    } else {
        $login_error = 'No admin account found with this email!';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Flora Heaven - Admin Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    primary: "#2D5F3E", secondary: "#8BAF7C", background: "#F5F0E8",
                    accent: "#8B6F47", gold: "#C8A96E", surface: "#FAFAF7", textPrimary: "#2C2C2C",
                },
                fontFamily: {
                    headline: ["Playfair Display", "serif"],
                    body: ["Plus Jakarta Sans", "sans-serif"],
                    label: ["Plus Jakarta Sans", "sans-serif"]
                },
            },
        },
    }
</script>
<style>
    .fade-in { animation: fadeIn 0.5s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .toast { animation: slideIn 0.4s ease-out, fadeOut 0.4s ease-in 3s forwards; }
    @keyframes slideIn { from { transform: translateY(-20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeOut { from { opacity: 1; } to { opacity: 0; } }
</style>
</head>
<body class="bg-background text-textPrimary font-body min-h-screen flex items-center justify-center p-4 sm:p-8">

<?php if ($login_error): ?>
<div class="toast fixed top-6 right-6 z-50 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2">
    <span class="material-symbols-outlined">error</span>
    <?php echo htmlspecialchars($login_error); ?>
</div>
<?php endif; ?>

<main class="w-full max-w-5xl h-auto min-h-[700px] flex flex-col md:flex-row bg-surface rounded-2xl overflow-hidden shadow-2xl relative">
<!-- Left Column: Dark Admin Hero -->
<div class="hidden md:block w-1/2 relative bg-primary">
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary/90 to-primary/70 z-10"></div>
    <div class="absolute inset-0 z-20 flex flex-col justify-center items-center text-center p-12">
        <span class="material-symbols-outlined text-gold text-6xl mb-4" style="font-variation-settings: 'FILL' 1;">admin_panel_settings</span>
        <h1 class="font-headline text-4xl font-bold mb-4 tracking-wide text-surface">Admin Portal</h1>
        <p class="font-body text-lg font-light tracking-wider text-surface/70">Flora Heaven Management System</p>
        <div class="mt-8 border-t border-surface/20 pt-8 w-full max-w-xs">
            <div class="flex items-center gap-3 text-surface/60 text-sm">
                <span class="material-symbols-outlined text-gold">shield</span>
                <span>Secure Admin Access</span>
            </div>
        </div>
    </div>
</div>

<!-- Right Column: Admin Login Form -->
<div class="w-full md:w-1/2 flex flex-col p-8 sm:p-12 lg:p-16 bg-background relative z-10">
    <div class="md:hidden flex items-center justify-center mb-8 text-primary">
        <span class="material-symbols-outlined text-3xl mr-2">admin_panel_settings</span>
        <span class="font-headline text-2xl font-bold">Admin Portal</span>
    </div>

    <div class="flex-1 flex flex-col fade-in">
        <h2 class="font-headline text-4xl font-bold text-primary mb-2">Admin Access</h2>
        <p class="font-body text-textPrimary/70 mb-8">Sign in to manage Flora Heaven.</p>
        
        <form class="space-y-6" method="post" action="">
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="admin-email">Admin Email</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">mail</span>
                    <input class="w-full pl-12 pr-4 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="admin-email" name="email" placeholder="admin@floraheaven.com" type="email" required/>
                </div>
            </div>
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="admin-password">Password</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">lock</span>
                    <input class="w-full pl-12 pr-12 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="admin-password" name="password" placeholder="••••••••" type="password" required/>
                    <button class="absolute right-4 top-1/2 transform -translate-y-1/2 text-primary/60 hover:text-primary" type="button" onclick="togglePassword('admin-password', this)">
                        <span class="material-symbols-outlined">visibility_off</span>
                    </button>
                </div>
            </div>
            <button class="w-full py-4 bg-primary text-surface rounded-full font-label uppercase tracking-widest text-sm font-bold hover:bg-primary/90 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 cursor-pointer flex items-center justify-center gap-2" type="submit">
                <span class="material-symbols-outlined text-lg">login</span>
                Admin Sign In
            </button>
        </form>

        <div class="mt-auto pt-8 text-center space-y-3">
            <p class="font-body text-sm text-textPrimary/70">
                Not an admin? <a href="login.php" class="text-primary font-semibold hover:text-secondary transition-colors">User Login</a>
            </p>
            <p class="font-body text-sm text-textPrimary/50">
                Need admin access? <a href="admin_register.php" class="text-accent font-medium hover:text-primary transition-colors">Register</a>
            </p>
        </div>
    </div>
</div>
</main>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('.material-symbols-outlined');
        if (input.type === 'password') { input.type = 'text'; icon.textContent = 'visibility'; }
        else { input.type = 'password'; icon.textContent = 'visibility_off'; }
    }
</script>
</body></html>
