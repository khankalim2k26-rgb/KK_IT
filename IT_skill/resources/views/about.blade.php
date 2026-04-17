<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>About Us - KK PADHO INDIA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f9fafc; }
        html { scroll-behavior: smooth; }
        .hero-gradient {
            background: linear-gradient(135deg, #0B1120 0%, #19233c 100%);
        }
    </style>
</head>
<body class="antialiased">

<!-- ========== NAVBAR ========== -->
<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200/60">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-4 flex justify-between items-center">
        <div class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars text-xl text-gray-700"></i>
        </div>
        <div class="flex items-center gap-2 mx-auto md:mx-0">
            <i class="fas fa-laptop-code text-2xl text-blue-600"></i>
            <span class="font-black text-xl tracking-tight text-gray-800">KK PADHO <span class="text-blue-600">INDIA</span></span>
        </div>
        <div class="navbar-desktop-links flex gap-4">
            <a href="/" class="text-gray-700 font-medium hover:text-blue-600 transition">Home</a>
            <a href="/#courses" class="text-gray-700 font-medium hover:text-blue-600 transition">Courses</a>
            <a href="/#live-classes" class="text-gray-700 font-medium hover:text-blue-600 transition">Live Classes</a>
            <a href="/about" class="text-blue-600 font-medium hover:text-blue-700 transition">About Us</a>
            <button type="button" id="openRegisterBtn" class="bg-blue-600 text-white px-5 py-2 rounded-full text-sm font-semibold shadow-md hover:bg-blue-700 transition"><i class="fas fa-user-graduate mr-1"></i> Join Now</button>
        </div>
        <div class="mobile-menu-toggle-placeholder w-8 md:hidden"></div>
    </div>
</nav>

<!-- Mobile Navigation Menu -->
<div id="mobileNavMenu" class="mobile-nav-menu" style="position: fixed; top: 0; left: -100%; width: 280px; height: 100vh; background: white; z-index: 1000; transition: left 0.3s ease; padding: 20px;">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <div class="flex items-center gap-2">
            <i class="fas fa-laptop-code text-2xl text-blue-600"></i>
            <span class="font-black text-xl tracking-tight text-gray-800">KK PADHO <span class="text-blue-600">INDIA</span></span>
        </div>
        <button onclick="toggleMobileMenu()" class="text-gray-500 text-2xl">&times;</button>
    </div>
    <div class="flex flex-col gap-4">
        <a href="/" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">Home</a>
        <a href="/#courses" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">Courses</a>
        <a href="/#live-classes" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">Live Classes</a>
        <a href="/about" class="text-blue-600 font-medium py-2 hover:text-blue-700 transition" onclick="toggleMobileMenu()">About Us</a>
        <button type="button" id="openRegisterBtnMobile" class="bg-blue-600 text-white px-5 py-2 rounded-full text-sm font-semibold shadow-md hover:bg-blue-700 transition w-full"><i class="fas fa-user-graduate mr-1"></i> Join Now</button>
    </div>
</div>
<div id="mobileMenuOverlay" class="mobile-menu-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999; display: none;" onclick="toggleMobileMenu()"></div>

<style>
    @media (max-width: 768px) {
        .navbar-desktop-links { display: none !important; }
        .mobile-menu-toggle { display: flex !important; align-items: center; justify-content: center; cursor: pointer; width: 40px; height: 40px; }
        .mobile-menu-toggle-placeholder { display: block !important; }
        .mobile-nav-menu.active { left: 0 !important; }
        .mobile-menu-overlay.active { display: block !important; }
    }
    @media (min-width: 769px) {
        .mobile-menu-toggle { display: none !important; }
        .mobile-menu-toggle-placeholder { display: none !important; }
    }
    .mobile-menu-toggle { display: none; cursor: pointer; }
</style>

<!-- Hero Section -->
<section class="hero-gradient text-white py-20 md:py-28">
    <div class="max-w-7xl mx-auto px-5 md:px-8 text-center">
        <h1 class="text-4xl md:text-6xl font-extrabold">About <span class="text-blue-400">KK PADHO INDIA</span></h1>
        <p class="text-gray-300 text-lg mt-4 max-w-2xl mx-auto">Empowering dreams through quality IT education</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-5 md:px-8">
        <!-- Our Mission -->
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Our <span class="text-blue-600">Mission</span></h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto mt-4 mb-6"></div>
            <p class="text-gray-600 text-lg max-w-3xl mx-auto">To provide high-quality, industry-relevant IT education that bridges the gap between learning and employment, empowering students to build successful careers in technology.</p>
        </div>

        <!-- Our Story -->
        <div class="grid md:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Our <span class="text-blue-600">Story</span></h2>
            <div class="w-16 h-1 bg-blue-600 mb-6"></div>
                <p class="text-gray-600 mb-4 leading-relaxed">KK PADHO INDIA was founded with a simple yet powerful vision: to make quality IT education accessible to everyone, regardless of their background or location.</p>
                <p class="text-gray-600 mb-4 leading-relaxed">What started as a small initiative has grown into a comprehensive learning platform, helping thousands of students master in-demand tech skills and launch rewarding careers.</p>
                <p class="text-gray-600 leading-relaxed">Today, we're proud to be a trusted partner in the learning journey of aspiring IT professionals across India.</p>
            </div>
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-8 text-white text-center">
                <i class="fas fa-quote-left text-4xl opacity-50 mb-4"></i>
                <p class="text-xl italic">"Education is the most powerful weapon which you can use to change the world."</p>
                <p class="mt-4 font-semibold">- Nelson Mandela</p>
            </div>
        </div>

        <!-- Our Values -->
        <div class="mb-20">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-4">Our <span class="text-blue-600">Values</span></h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto mb-12"></div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-star text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Excellence</h3>
                    <p class="text-gray-500">Striving for the highest quality in everything we do.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hand-holding-heart text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Integrity</h3>
                    <p class="text-gray-500">Being honest, transparent, and ethical in all our dealings.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Student First</h3>
                    <p class="text-gray-500">Putting student success at the heart of everything we do.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-lightbulb text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Innovation</h3>
                    <p class="text-gray-500">Constantly evolving to meet industry demands.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-globe text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Inclusivity</h3>
                    <p class="text-gray-500">Creating opportunities for learners from all backgrounds.</p>
                </div>
                <div class="bg-white rounded-xl p-6 shadow-md text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-teal-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Growth</h3>
                    <p class="text-gray-500">Continuous improvement and lifelong learning.</p>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="bg-gray-100 rounded-2xl p-8 md:p-12">
            <h2 class="text-3xl font-bold text-gray-800 text-center mb-4">Why <span class="text-blue-600">Choose Us?</span></h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto mb-12"></div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <i class="fas fa-chalkboard-user text-4xl text-blue-600 mb-3"></i>
                    <h3 class="font-bold text-gray-800">Live Interactive Classes</h3>
                    <p class="text-sm text-gray-500 mt-1">Real-time learning with expert instructors</p>
                </div>
                <div class="text-center">
                    <i class="fas fa-project-diagram text-4xl text-blue-600 mb-3"></i>
                    <h3 class="font-bold text-gray-800">Hands-on Projects</h3>
                    <p class="text-sm text-gray-500 mt-1">Build real-world portfolio projects</p>
                </div>
                <div class="text-center">
                    <i class="fas fa-certificate text-4xl text-blue-600 mb-3"></i>
                    <h3 class="font-bold text-gray-800">Industry Certification</h3>
                    <p class="text-sm text-gray-500 mt-1">Get recognized for your skills</p>
                </div>
                <div class="text-center">
                    <i class="fas fa-briefcase text-4xl text-blue-600 mb-3"></i>
                    <h3 class="font-bold text-gray-800">Job Assistance</h3>
                    <p class="text-sm text-gray-500 mt-1">Support with placements and interviews</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-300 pt-14 pb-8">
    <div class="max-w-7xl mx-auto px-5 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 text-white text-xl font-bold">
                    <i class="fas fa-laptop-code text-blue-400"></i> KK PADHO INDIA
                </div>
                <p class="text-sm mt-3">Empowering careers through real-world IT education.</p>
            </div>
            <div>
                <h4 class="font-bold text-white mb-3">Explore</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/#courses" class="hover:text-white">All Courses</a></li>
                    <li><a href="/#live-classes" class="hover:text-white">Live Classes</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white mb-3">Support</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="/privacy-policy" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="/about" class="hover:text-white">About Us</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold text-white mb-3">Follow Us</h4>
                <div class="flex gap-3 flex-wrap">
                    <a href="#" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition"><i class="fab fa-facebook-f text-white"></i></a>
                    <a href="#" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition"><i class="fab fa-instagram text-white"></i></a>
                    <a href="#" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700 transition"><i class="fab fa-youtube text-white"></i></a>
                    <a href="#" class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center hover:bg-green-700 transition"><i class="fab fa-whatsapp text-white"></i></a>
                </div>
                <div class="mt-4">
                    <p class="text-sm"><i class="fas fa-envelope mr-2"></i> hello@kkpadhoindia.com</p>
                    <p class="text-sm mt-1"><i class="fas fa-phone-alt mr-2"></i> +91 98765 43210</p>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs text-gray-500">
            © 2026 KK PADHO INDIA — Learn IT Skills. Get Job Ready.
        </div>
    </div>
</footer>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileNavMenu');
        const overlay = document.getElementById('mobileMenuOverlay');
        if(menu && overlay) {
            menu.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
        }
    }
    
    function openAuthModal() {
        window.location.href = '/';
        setTimeout(() => {
            const modal = document.getElementById('authModal');
            if(modal) modal.classList.add('active');
        }, 100);
    }
    
    document.querySelectorAll('#openRegisterBtn, #openRegisterBtnMobile').forEach(btn => {
        if(btn) btn.addEventListener('click', openAuthModal);
    });
</script>
</body>
</html>