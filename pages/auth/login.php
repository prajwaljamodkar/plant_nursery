<?php
include '../../includes/db_connect.php';
session_start();

$login_error = '';
$login_success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['user_id'] = $id;
            $login_success = 'Login Successful! Redirecting...';
            echo "<script>setTimeout(function(){ window.location='../user/main.php'; }, 1000);</script>";
        } else {
            $login_error = 'Incorrect password!';
        }
    } else {
        $login_error = 'No account found with this email!';
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Flora Heaven - Login</title>
<meta name="description" content="Sign in to Flora Heaven — your premium online plant nursery. Access your wishlist, track orders, and discover rare plants.">
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<script>
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    primary: "#2D5F3E",
                    secondary: "#8BAF7C",
                    background: "#F5F0E8",
                    accent: "#8B6F47",
                    gold: "#C8A96E",
                    surface: "#FAFAF7",
                    textPrimary: "#2C2C2C",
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

<?php if ($login_success): ?>
<div class="toast fixed top-6 right-6 z-50 bg-primary text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2">
    <span class="material-symbols-outlined">check_circle</span>
    <?php echo htmlspecialchars($login_success); ?>
</div>
<?php endif; ?>

<!-- Main Container -->
<main class="w-full max-w-6xl h-auto min-h-[800px] flex flex-col md:flex-row bg-surface rounded-2xl overflow-hidden shadow-2xl relative">
<!-- Decorative Leaf Element -->
<div class="absolute top-0 right-0 p-8 pointer-events-none opacity-20">
    <span class="material-symbols-outlined text-[100px] text-primary" style="font-variation-settings: 'FILL' 1;">eco</span>
</div>

<!-- Left Column: Botanical Hero (50%) -->
<div class="hidden md:block w-1/2 relative">
    <div class="absolute inset-0 bg-black/30 z-10"></div>
    <img alt="Flora Heaven Botanical Hero" class="absolute inset-0 w-full h-full object-cover z-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkKfQg9qpl97lAy671VSgnKSY2djOQ6_Cg97t1QlxLi0eXBvSV3Bxey6PxjB5JztyJBGV6U5qAqMtrpTKJlrYzUvK-AkxPGITgkqZy62_yxMsYnrvQ3AZQ3aem-MDg1NchVHP4SHJ8tmvode5DqN2zjRiaCBWN1JGJw3CgpABvWVgkaT_mZosKywOxSZO56_PWvrRF4BfYs8cW0sBFVU8LuK8QAhpbJqjjFb0VoViJKhQ1gmI9Av4F5MEKXTtLItxJfHvmlv_AEs0"/>
    <div class="absolute inset-0 z-20 flex flex-col justify-center items-center text-center p-12 text-surface">
        <span class="material-symbols-outlined text-6xl mb-4" style="font-variation-settings: 'FILL' 1;">local_florist</span>
        <h1 class="font-headline text-5xl font-bold mb-4 tracking-wide">Flora Heaven</h1>
        <p class="font-body text-xl font-light tracking-wider">Your Journey to Green Living Starts Here</p>
    </div>
</div>

<!-- Right Column: Login Form (50%) -->
<div class="w-full md:w-1/2 flex flex-col p-8 sm:p-12 lg:p-16 bg-background relative z-10">
    <!-- Mobile Header -->
    <div class="md:hidden flex items-center justify-center mb-8 text-primary">
        <span class="material-symbols-outlined text-3xl mr-2" style="font-variation-settings: 'FILL' 1;">local_florist</span>
        <span class="font-headline text-2xl font-bold">Flora Heaven</span>
    </div>

    <!-- Login Form -->
    <div class="flex-1 flex flex-col fade-in">
        <h2 class="font-headline text-4xl font-bold text-primary mb-2">Welcome Back</h2>
        <p class="font-body text-textPrimary/70 mb-8">Sign in to continue your plant journey.</p>
        
        <form class="space-y-6" method="post" action="">
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="login-email">Email Address</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">mail</span>
                    <input class="w-full pl-12 pr-4 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="login-email" name="email" placeholder="hello@floraheaven.com" type="email" required/>
                </div>
            </div>
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="login-password">Password</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">lock</span>
                    <input class="w-full pl-12 pr-12 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="login-password" name="password" placeholder="••••••••" type="password" required/>
                    <button class="absolute right-4 top-1/2 transform -translate-y-1/2 text-primary/60 hover:text-primary" type="button" onclick="togglePassword('login-password', this)">
                        <span class="material-symbols-outlined">visibility_off</span>
                    </button>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center space-x-2 cursor-pointer">
                    <input class="rounded border-accent/30 text-primary focus:ring-primary h-4 w-4 bg-surface" type="checkbox"/>
                    <span class="font-body text-sm text-textPrimary/80">Remember Me</span>
                </label>
                <a class="font-body text-sm text-primary hover:text-secondary transition-colors font-medium" href="#">Forgot Password?</a>
            </div>
            <button class="w-full py-4 bg-primary text-surface rounded-full font-label uppercase tracking-widest text-sm font-bold hover:bg-primary/90 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 cursor-pointer" type="submit" name="login_submit">
                Sign In
            </button>
        </form>

        <div class="mt-8 flex items-center justify-center space-x-4">
            <div class="h-px bg-accent/20 flex-1"></div>
            <span class="font-body text-xs text-textPrimary/50 uppercase tracking-widest">or</span>
            <div class="h-px bg-accent/20 flex-1"></div>
        </div>

        <div class="mt-auto pt-8 text-center space-y-3">
            <p class="font-body text-sm text-textPrimary/70">
                New to Flora Heaven? <a href="register.php" class="text-primary font-semibold hover:text-secondary transition-colors">Create an account</a>
            </p>
            <p class="font-body text-sm text-textPrimary/50">
                Admin? <a href="admin_login.php" class="text-accent font-medium hover:text-primary transition-colors">Admin Login</a>
            </p>
        </div>
    </div>
</div>
</main>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('.material-symbols-outlined');
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility_off';
        }
    }
</script>
</body></html>
