<?php
include '../../includes/db_connect.php';
session_start();

$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $message = $_POST['message'];

    $sql = "INSERT INTO feedbacks (name, number, email, address, message) 
            VALUES ('$name', '$number', '$email', '$address', '$message')";

    if ($conn->query($sql) === TRUE) {
        $success_message = "Your message has been sent successfully!";
    } else {
        $success_message = "Error: Please try again later.";
    }
}
?>
<!DOCTYPE html>
<html class="scroll-smooth" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>About Us & Contact | Flora Heaven</title>
    <meta name="description"
        content="Learn about Flora Heaven — your premium botanical nursery in Amravati. Discover our story, meet the team, and get in touch.">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
        }

        .toast {
            animation: slideIn 0.4s ease-out, fadeOut 0.4s ease-in 3s forwards;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }

            to {
                opacity: 0;
            }
        }
    </style>
    <script src="search_suggestions.js" defer></script>
</head>

<body class="bg-neutral font-body text-charcoal">

    <?php if ($success_message): ?>
        <div
            class="toast fixed top-6 right-6 z-[100] bg-primary text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-2">
            <span class="material-symbols-outlined">check_circle</span>
            <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>

    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 bg-neutral/80 backdrop-blur-md shadow-sm transition-all duration-300"
        id="navbar">
        <div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto">
            <a class="font-headline text-2xl font-bold text-primary flex items-center gap-2" href="main.php">
                <span class="material-symbols-outlined text-secondary">eco</span>Flora Heaven
            </a>
            <div class="hidden md:flex items-center space-x-8">
                <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="main.php">Home</a>
                <a class="text-charcoal font-medium hover:text-secondary transition-colors"
                    href="category.php?category_id=1">Shop</a>
                <a class="text-charcoal font-medium hover:text-secondary transition-colors" href="deal.html">Deals</a>
                <a class="text-primary font-bold border-b-2 border-primary pb-1" href="about.php">About Us</a>
            </div>

            <!-- Search Bar -->
            <div class="flex items-center relative max-w-xs w-32 sm:w-48 lg:w-64 mx-2 sm:mx-4">
                <form action="search.php" method="GET" class="w-full relative m-0">
                    <input type="text" name="query" placeholder="Search plants..."
                        class="w-full bg-white/50 border border-secondary/20 rounded-full px-3 py-1.5 pl-8 pr-3 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all placeholder:text-charcoal/40"
                        required />
                    <button type="submit"
                        class="absolute left-2.5 top-1/2 -translate-y-1/2 text-charcoal/40 hover:text-primary transition-colors flex items-center justify-center p-0 border-0 bg-transparent cursor-pointer">
                        <span class="material-symbols-outlined text-base">search</span>
                    </button>
                </form>
            </div>

            <div class="flex items-center space-x-4">
                <a href="like.php"
                    class="material-symbols-outlined text-primary hover:scale-95 transition-transform">favorite</a>
                <a href="cart.php"
                    class="material-symbols-outlined text-primary hover:scale-95 transition-transform">shopping_cart</a>
                <a href="profile.php"
                    class="material-symbols-outlined text-primary hover:scale-95 transition-transform">person</a>
                <a href="../auth/logout.php"
                    class="material-symbols-outlined text-primary hover:scale-95 transition-transform">logout</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="relative h-[70vh] w-full flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img alt="Botanical glasshouses at sunset" class="w-full h-full object-cover"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBgRB8URep840zVsVvsMfrqMyx9YriK_EPt8XRQOk-Vfq0J47EO6CY3XLOggkfHNUkqdiYMLdgU3b1Bz-YBup_99Fqh0dT3E10v_RAhyyjzEaw6_DafeCDVpSE1P8lvNsvg_1X9CXUQYVVdsPy0PPaua2fSXgx-qcUBICIazayELBuLO3LoDFwrUb60jm-H0AJjRAaZAmHSKIWgNRbZClFc51sCdBZr_ksIRLvKcZUwUMocMh40cNq_m2sec7JzjdKJsN7aOGIhPS4" />
            <div class="absolute inset-0 bg-black/40"></div>
        </div>
        <div class="relative z-10 text-center px-4">
            <h1 class="font-headline text-5xl md:text-7xl text-white font-bold mb-4 drop-shadow-lg">About Flora Heaven
            </h1>
            <p class="text-white/90 text-xl md:text-2xl font-light tracking-wide font-headline italic">Nurturing
                Nature's Beauty Since 2020</p>
        </div>
    </header>

    <!-- Our Story Section -->
    <section class="max-w-7xl mx-auto px-8 py-24">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="relative group">
                <div
                    class="absolute -inset-4 bg-secondary/20 rounded-xl blur-2xl group-hover:bg-secondary/30 transition-all duration-500">
                </div>
                <img alt="Premium botanical illustration"
                    class="relative rounded-xl shadow-2xl w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-[1.02]"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCV1b_e-X9Fv36WC40Hl0ZkP4IJg2UtD9Eqm51mxF79RbM6kB5Gk-CZjjxseji7z1PIIZfUHTo-bc7O2IpWulyd1TTNuo5YTkxVfWVMUFW1BXe1rEViObTohywro5gmmHENFljb6oSPpijo5OFzwmOoL3CFAAr9DF2YgbCuUIseIXA9dbR2IzopYhUqVcSPUlWSapyaBdXVfeEL9bMov8JjUCeMjeKQNL6xTNWX9mQn4CZraX0wqMOmFO2JwlBSc7lC5Zi0NYeKDwM" />
            </div>
            <div class="space-y-6">
                <h2 class="font-headline text-4xl text-primary font-bold">Our Story</h2>
                <div class="w-20 h-1 bg-accent"></div>
                <p class="text-lg leading-relaxed text-charcoal/80">Flora Heaven began with a simple belief: that every
                    home deserves the tranquility and vibrancy of nature. Founded in the heart of Amravati, our journey
                    started as a boutique nursery fueled by a deep-rooted passion for premium horticulture and
                    sustainable living.</p>
                <p class="text-lg leading-relaxed text-charcoal/80">Today, we take pride in being more than just a plant
                    shop. We are a sanctuary for plant lovers, curating rare species and everyday favorites while
                    ensuring each botanical treasure is sourced responsibly.</p>
            </div>
        </div>
    </section>

    <!-- Our Values Section -->
    <section class="bg-white/50 py-24">
        <div class="max-w-7xl mx-auto px-8 text-center">
            <h2 class="font-headline text-4xl text-primary font-bold mb-16">Rooted in Excellence</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div
                    class="bg-neutral p-10 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-secondary/10">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="material-symbols-outlined text-primary text-3xl">eco</span>
                    </div>
                    <h3 class="font-headline text-2xl font-bold mb-4">Sustainable Sourcing</h3>
                    <p class="text-charcoal/70">Sourcing plants responsibly from eco-conscious growers who prioritize
                        the planet.</p>
                </div>
                <div
                    class="bg-neutral p-10 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-secondary/10">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="material-symbols-outlined text-primary text-3xl">psychiatry</span>
                    </div>
                    <h3 class="font-headline text-2xl font-bold mb-4">Expert Care</h3>
                    <p class="text-charcoal/70">Every plant is nurtured by horticultural specialists to ensure it
                        arrives thriving and healthy.</p>
                </div>
                <div
                    class="bg-neutral p-10 rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-secondary/10">
                    <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="material-symbols-outlined text-primary text-3xl">favorite</span>
                    </div>
                    <h3 class="font-headline text-2xl font-bold mb-4">Community First</h3>
                    <p class="text-charcoal/70">Building a greener world together, one plant at a time, by sharing
                        knowledge and love.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="max-w-7xl mx-auto px-8 py-24">
        <div class="text-center mb-16">
            <h2 class="font-headline text-4xl text-primary font-bold">Meet Our Team</h2>
            <p class="text-charcoal/60 mt-4 max-w-2xl mx-auto">The passionate experts behind the greenery.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-4xl mx-auto">
            <div
                class="group bg-white rounded-2xl overflow-hidden shadow-lg border border-secondary/10 hover:border-primary/20 transition-all duration-500">
                <div class="h-20 bg-gradient-to-r from-primary to-secondary"></div>
                <div class="p-8 text-center -mt-10">
                    <div
                        class="w-20 h-20 bg-primary rounded-full flex items-center justify-center mx-auto text-white text-2xl font-headline font-bold border-4 border-white shadow-lg">
                        PA</div>
                    <h3 class="font-headline text-2xl font-bold text-primary mt-4">Pratiksha Agham</h3>
                    <p class="text-charcoal/60 mt-2 text-sm">📞 7558427950</p>
                    <a class="block text-charcoal/60 mt-1 hover:text-primary transition-colors text-sm"
                        href="mailto:pratikshaagham@gmail.com">pratikshaagham@gmail.com</a>
                </div>
            </div>
            <div
                class="group bg-white rounded-2xl overflow-hidden shadow-lg border border-secondary/10 hover:border-primary/20 transition-all duration-500">
                <div class="h-20 bg-gradient-to-r from-secondary to-accent"></div>
                <div class="p-8 text-center -mt-10">
                    <div
                        class="w-20 h-20 bg-secondary rounded-full flex items-center justify-center mx-auto text-white text-2xl font-headline font-bold border-4 border-white shadow-lg">
                        PY</div>
                    <h3 class="font-headline text-2xl font-bold text-primary mt-4">Piyush Yadav</h3>
                    <p class="text-charcoal/60 mt-2 text-sm">📞 8010489830</p>
                    <a class="block text-charcoal/60 mt-1 hover:text-primary transition-colors text-sm"
                        href="mailto:piyushyadav@gmail.com">piyushyadav@gmail.com</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Nursery Info Card -->
    <div class="max-w-7xl mx-auto px-8 -mb-20 relative z-20">
        <div
            class="bg-forest-dark text-neutral p-10 md:p-16 rounded-2xl shadow-2xl flex flex-col md:flex-row justify-between items-center gap-10">
            <div class="space-y-4 text-center md:text-left">
                <h3 class="font-headline text-3xl font-bold">Visit Our Sanctuary</h3>
                <p class="opacity-80">Experience the magic of our botanical collection in person.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 w-full md:w-auto">
                <div class="flex items-center space-x-4">
                    <span class="material-symbols-outlined text-accent">location_on</span>
                    <div>
                        <p class="text-xs uppercase tracking-widest opacity-60">Address</p>
                        <p class="font-medium">Near Amba Devi Temple, Amravati</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="material-symbols-outlined text-accent">call</span>
                    <div>
                        <p class="text-xs uppercase tracking-widest opacity-60">Phone</p>
                        <p class="font-medium">+1 234 567 890</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="material-symbols-outlined text-accent">mail</span>
                    <div>
                        <p class="text-xs uppercase tracking-widest opacity-60">Email</p>
                        <p class="font-medium">contact@floraheaven.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Section with Map & Feedback Form -->
    <section class="bg-secondary/5 pt-40 pb-24">
        <div class="max-w-7xl mx-auto px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                <!-- Map Column -->
                <div class="h-[600px] rounded-2xl overflow-hidden shadow-xl border-4 border-white">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3726.624321765776!2d77.74634777525385!3d20.92742888069658!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd6a4ac607f1ae9%3A0x8cb97d868f17ab26!2sAmbadevi%20Rd%2C%20Amravati%2C%20Maharashtra%20444601!5e0!3m2!1sen!2sin!4v1743262606186!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <!-- Feedback Form -->
                <div class="space-y-8">
                    <div>
                        <h2 class="font-headline text-4xl text-primary font-bold">Get in Touch</h2>
                        <p class="text-charcoal/60 mt-4">Have questions? Send us a message and our experts will get back
                            to you within 24 hours.</p>
                    </div>
                    <form class="space-y-6" method="POST" action="">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50 ml-1">Full
                                    Name</label>
                                <input
                                    class="w-full bg-white border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-4 focus:ring-2 focus:ring-primary transition-all"
                                    name="name" placeholder="Your Name" type="text" required />
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50 ml-1">Phone
                                    Number</label>
                                <input
                                    class="w-full bg-white border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-4 focus:ring-2 focus:ring-primary transition-all"
                                    name="number" placeholder="+91 00000 00000" type="tel" required />
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50 ml-1">Email
                                    Address</label>
                                <input
                                    class="w-full bg-white border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-4 focus:ring-2 focus:ring-primary transition-all"
                                    name="email" placeholder="your@email.com" type="email" required />
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50 ml-1">Your
                                    Address</label>
                                <input
                                    class="w-full bg-white border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-4 focus:ring-2 focus:ring-primary transition-all"
                                    name="address" placeholder="City, State" type="text" required />
                            </div>
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold uppercase tracking-wider text-charcoal/50 ml-1">Your
                                Message</label>
                            <textarea
                                class="w-full bg-white border-0 ring-1 ring-secondary/20 rounded-xl px-4 py-4 focus:ring-2 focus:ring-primary transition-all resize-none"
                                name="message" placeholder="How can we help you?" rows="4" required></textarea>
                        </div>
                        <button
                            class="w-full bg-primary text-white font-bold py-5 rounded-xl shadow-lg shadow-primary/30 hover:bg-forest-dark hover:scale-[1.01] active:scale-[0.98] transition-all duration-300 flex items-center justify-center space-x-2 cursor-pointer"
                            type="submit">
                            <span>Submit Message</span>
                            <span class="material-symbols-outlined text-sm">send</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="w-full bg-primary">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 px-8 py-16 max-w-7xl mx-auto">
            <div class="space-y-4">
                <div class="font-headline text-xl text-neutral flex items-center gap-2"><span
                        class="material-symbols-outlined text-secondary">eco</span>Flora Heaven</div>
                <p class="text-neutral/80 text-sm leading-relaxed">Bringing the serenity of nature's finest botanicals
                    directly to your living space since 2020.</p>
            </div>
            <div class="space-y-4">
                <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Quick Links</h4>
                <nav class="flex flex-col space-y-2">
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="main.php">Home</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="main.php">Shop</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="about.php">About
                        Us</a>
                </nav>
            </div>
            <div class="space-y-4">
                <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Categories</h4>
                <nav class="flex flex-col space-y-2">
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm"
                        href="category.php?category_id=1">Indoor Plants</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm"
                        href="category.php?category_id=6">Succulents</a>
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm"
                        href="category.php?category_id=5">Bonsai</a>
                </nav>
            </div>
            <div class="space-y-4">
                <h4 class="font-label tracking-widest uppercase text-xs font-bold text-neutral">Support</h4>
                <nav class="flex flex-col space-y-2">
                    <a class="text-neutral/80 hover:text-secondary transition-colors text-sm" href="about.php">Contact
                        Us</a>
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
            if (window.scrollY > 50) { nav.classList.add('py-2', 'shadow-md'); nav.classList.remove('py-4', 'shadow-sm'); }
            else { nav.classList.add('py-4', 'shadow-sm'); nav.classList.remove('py-2', 'shadow-md'); }
        });
    </script>
</body>

</html>