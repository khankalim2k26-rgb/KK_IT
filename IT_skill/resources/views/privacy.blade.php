<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Privacy Policy - KK PADHO INDIA</title>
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
            <a href="/about" class="text-gray-700 font-medium hover:text-blue-600 transition">About Us</a>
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
        <a href="/about" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">About Us</a>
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
        <h1 class="text-4xl md:text-6xl font-extrabold">Privacy <span class="text-blue-400">Policy</span></h1>
        <p class="text-gray-300 text-lg mt-4 max-w-2xl mx-auto">Your privacy matters to us</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-16 md:py-24">
    <div class="max-w-4xl mx-auto px-5 md:px-8">
        <div class="bg-white rounded-2xl shadow-md p-6 md:p-10">
            <p class="text-gray-500 text-sm mb-6">Last Updated: January 2026</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">1. Information We Collect</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">We collect information you provide directly to us, such as when you create an account, register for courses, or communicate with us. This may include your name, email address, phone number, and payment information.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">2. How We Use Your Information</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">We use the information we collect to provide, maintain, and improve our services, to process your transactions, to communicate with you, and to protect against fraud and unauthorized access.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">3. Information Sharing</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">We do not share your personal information with third parties except as necessary to provide our services (e.g., payment processing), comply with the law, or protect our rights.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">4. Data Security</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">5. Your Rights</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">You have the right to access, correct, or delete your personal information. You may also object to or restrict certain processing of your data.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">6. Cookies</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">We use cookies and similar tracking technologies to track activity on our service and hold certain information to improve your experience.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">7. Children's Privacy</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">Our services are not directed to children under 13. We do not knowingly collect personal information from children under 13.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">8. Changes to This Policy</h2>
            <p class="text-gray-600 mb-6 leading-relaxed">We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page.</p>
            
            <h2 class="text-2xl font-bold text-gray-800 mb-4">9. Contact Us</h2>
            <p class="text-gray-600 leading-relaxed">If you have any questions about this privacy policy, please contact us at:</p>
            <p class="text-gray-600 mt-2"><i class="fas fa-envelope text-blue-600 mr-2"></i> hello@kkpadhoindia.com</p>
            <p class="text-gray-600"><i class="fas fa-phone-alt text-blue-600 mr-2"></i> +91 98765 43210</p>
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
                    <li><a href="/privacy-policy" class="text-blue-400 hover:text-blue-300">Privacy Policy</a></li>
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