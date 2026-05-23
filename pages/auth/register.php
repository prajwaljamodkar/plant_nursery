<?php
include '../../includes/db_connect.php';
include_once '../../includes/climate_helper.php';
session_start();

$reg_error = '';
$reg_success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register_submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['Mobile'];
    $age = intval($_POST['Age']);
    $state = $_POST['state'] ?? '';
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $reg_error = 'Email already registered! Try logging in.';
    } else {
        $sql = "INSERT INTO users (name, email, password, mobile, age, state) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssis", $name, $email, $password, $mobile, $age, $state);
        
        if ($stmt->execute()) {
            $reg_success = 'Registration Successful! Redirecting to Login...';
            echo "<script>setTimeout(function(){ window.location='login.php'; }, 1500);</script>";
        } else {
            $reg_error = 'Error registering user! Try again.';
        }
        $stmt->close();
    }
    $check_stmt->close();
}
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Flora Heaven - Create Account</title>
<meta name="description" content="Join Flora Heaven — create your account to discover rare and beautiful plants. Start your green living journey today.">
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

<?php if ($reg_error): ?>
<div class="toast fixed top-6 right-6 z-50 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2">
    <span class="material-symbols-outlined">error</span>
    <?php echo htmlspecialchars($reg_error); ?>
</div>
<?php endif; ?>

<?php if ($reg_success): ?>
<div class="toast fixed top-6 right-6 z-50 bg-primary text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2">
    <span class="material-symbols-outlined">check_circle</span>
    <?php echo htmlspecialchars($reg_success); ?>
</div>
<?php endif; ?>

<main class="w-full max-w-6xl h-auto min-h-[800px] flex flex-col md:flex-row bg-surface rounded-2xl overflow-hidden shadow-2xl relative">
<div class="absolute top-0 right-0 p-8 pointer-events-none opacity-20">
    <span class="material-symbols-outlined text-[100px] text-primary" style="font-variation-settings: 'FILL' 1;">eco</span>
</div>

<!-- Left Column: Botanical Hero -->
<div class="hidden md:block w-1/2 relative">
    <div class="absolute inset-0 bg-black/30 z-10"></div>
    <img alt="Flora Heaven Botanical Hero" class="absolute inset-0 w-full h-full object-cover z-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDkKfQg9qpl97lAy671VSgnKSY2djOQ6_Cg97t1QlxLi0eXBvSV3Bxey6PxjB5JztyJBGV6U5qAqMtrpTKJlrYzUvK-AkxPGITgkqZy62_yxMsYnrvQ3AZQ3aem-MDg1NchVHP4SHJ8tmvode5DqN2zjRiaCBWN1JGJw3CgpABvWVgkaT_mZosKywOxSZO56_PWvrRF4BfYs8cW0sBFVU8LuK8QAhpbJqjjFb0VoViJKhQ1gmI9Av4F5MEKXTtLItxJfHvmlv_AEs0"/>
    <div class="absolute inset-0 z-20 flex flex-col justify-center items-center text-center p-12 text-surface">
        <span class="material-symbols-outlined text-6xl mb-4" style="font-variation-settings: 'FILL' 1;">local_florist</span>
        <h1 class="font-headline text-5xl font-bold mb-4 tracking-wide">Flora Heaven</h1>
        <p class="font-body text-xl font-light tracking-wider">Your Journey to Green Living Starts Here</p>
    </div>
</div>

<!-- Right Column: Register Form -->
<div class="w-full md:w-1/2 flex flex-col p-8 sm:p-12 lg:p-16 bg-background relative z-10">
    <div class="md:hidden flex items-center justify-center mb-8 text-primary">
        <span class="material-symbols-outlined text-3xl mr-2" style="font-variation-settings: 'FILL' 1;">local_florist</span>
        <span class="font-headline text-2xl font-bold">Flora Heaven</span>
    </div>

    <div class="flex-1 flex flex-col fade-in">
        <h2 class="font-headline text-4xl font-bold text-primary mb-2">Join Flora Heaven</h2>
        <p class="font-body text-textPrimary/70 mb-8">Create an account to discover rare plants.</p>
        
        <form class="space-y-5" method="post" action="">
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="reg-name">Full Name</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">person</span>
                    <input class="w-full pl-12 pr-4 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="reg-name" name="name" placeholder="John Doe" type="text" required/>
                </div>
            </div>
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="reg-email">Email Address</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">mail</span>
                    <input class="w-full pl-12 pr-4 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="reg-email" name="email" placeholder="hello@floraheaven.com" type="email" required/>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="reg-phone">Mobile Number</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">phone_iphone</span>
                        <input class="w-full pl-12 pr-4 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="reg-phone" name="Mobile" placeholder="+91 98765 43210" type="tel" required/>
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="reg-age">Age</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">calendar_today</span>
                        <input class="w-full pl-12 pr-4 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="reg-age" name="Age" placeholder="25" type="number" required/>
                    </div>
                </div>
            </div>
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="reg-state">State / UT (for Climate Suggestions)</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">map</span>
                    <select class="w-full pl-12 pr-10 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body appearance-none cursor-pointer" id="reg-state" name="state" required>
                        <option value="" disabled selected>Select your state / region</option>
                        <?php
                        $states = ClimateHelper::getAllStates();
                        foreach ($states as $s) {
                            echo '<option value="' . htmlspecialchars($s) . '">' . htmlspecialchars($s) . '</option>';
                        }
                        ?>
                    </select>
                    <span class="material-symbols-outlined absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none text-primary/60">expand_more</span>
                </div>
            </div>
            <div class="space-y-2">
                <label class="font-label text-sm uppercase tracking-wide text-textPrimary/80" for="reg-password">Password</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-primary/60">lock</span>
                    <input class="w-full pl-12 pr-12 py-3 bg-surface border border-accent/20 rounded-lg focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all outline-none font-body" id="reg-password" name="password" placeholder="••••••••" type="password" required oninput="checkStrength(this.value)"/>
                    <button class="absolute right-4 top-1/2 transform -translate-y-1/2 text-primary/60 hover:text-primary" type="button" onclick="togglePassword('reg-password', this)">
                        <span class="material-symbols-outlined">visibility_off</span>
                    </button>
                </div>
                <!-- Password Strength Indicator -->
                <div class="flex space-x-1 mt-1">
                    <div class="h-1 flex-1 bg-accent/20 rounded-full transition-colors" id="str-1"></div>
                    <div class="h-1 flex-1 bg-accent/20 rounded-full transition-colors" id="str-2"></div>
                    <div class="h-1 flex-1 bg-accent/20 rounded-full transition-colors" id="str-3"></div>
                    <div class="h-1 flex-1 bg-accent/20 rounded-full transition-colors" id="str-4"></div>
                </div>
            </div>
            <label class="flex items-start space-x-2 cursor-pointer mt-2">
                <input class="mt-1 rounded border-accent/30 text-primary focus:ring-primary h-4 w-4 bg-surface" type="checkbox" required/>
                <span class="font-body text-sm text-textPrimary/80 leading-snug">I agree to the <a class="text-primary font-medium hover:underline" href="#">Terms & Conditions</a> and <a class="text-primary font-medium hover:underline" href="#">Privacy Policy</a>.</span>
            </label>
            <button class="w-full py-4 mt-4 bg-primary text-surface rounded-full font-label uppercase tracking-widest text-sm font-bold hover:bg-primary/90 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 cursor-pointer" type="submit" name="register_submit">
                Create Account
            </button>
        </form>

        <div class="mt-auto pt-8 text-center">
            <p class="font-body text-sm text-textPrimary/70">
                Already have an account? <a href="login.php" class="text-primary font-semibold hover:text-secondary transition-colors">Sign In</a>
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
    function checkStrength(pwd) {
        let score = 0;
        if (pwd.length >= 6) score++;
        if (pwd.length >= 10) score++;
        if (/[A-Z]/.test(pwd) && /[a-z]/.test(pwd)) score++;
        if (/[0-9]/.test(pwd) && /[^A-Za-z0-9]/.test(pwd)) score++;
        const colors = ['bg-red-400', 'bg-yellow-400', 'bg-secondary', 'bg-primary'];
        for (let i = 1; i <= 4; i++) {
            const el = document.getElementById('str-' + i);
            el.className = 'h-1 flex-1 rounded-full transition-colors ' + (i <= score ? colors[score-1] : 'bg-accent/20');
        }
    }
</script>
</body></html>
