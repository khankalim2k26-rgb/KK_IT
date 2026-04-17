<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> KK PADHO INDIA | Learn IT. Get Job Ready.</title>
    <!-- Google Fonts & Tailwind CSS via CDN + Font Awesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- PeerJS for multi-peer video conferencing -->
    <script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        body {
            background: #f9fafc;
        }
        html {
            scroll-behavior: smooth;
        }
        .course-card, .class-card {
            transition: all 0.3s ease;
        }
        .course-card:hover, .class-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 30px -12px rgba(0, 0, 0, 0.12);
        }
        .hero-gradient {
            background: linear-gradient(135deg, #0B1120 0%, #19233c 100%);
        }
        .btn-primary {
            background: linear-gradient(95deg, #3B82F6, #2563EB);
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 20px -8px rgba(37, 99, 235, 0.4);
        }
        .btn-outline-light {
            border: 1.5px solid rgba(255,255,255,0.35);
            transition: 0.2s;
        }
        .btn-outline-light:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(255,255,255,0.7);
        }
        .section-title {
            position: relative;
            display: inline-block;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 60%;
            height: 4px;
            background: #3B82F6;
            border-radius: 4px;
        }
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
            visibility: hidden;
            opacity: 0;
            transition: all 0.2s ease;
        }
        .modal-overlay.active {
            visibility: visible;
            opacity: 1;
        }
        .modal-container {
            background: white;
            max-width: 460px;
            width: 90%;
            border-radius: 32px;
            box-shadow: 0 25px 40px -12px rgba(0,0,0,0.3);
            transform: scale(0.96);
            transition: transform 0.2s ease;
        }
        .modal-overlay.active .modal-container {
            transform: scale(1);
        }
        .tab-btn.active {
            background: #3B82F6;
            color: white;
            border-color: #3B82F6;
        }
        .input-error {
            border-color: #EF4444 !important;
            background-color: #FEF2F2;
        }
        .error-text {
            color: #EF4444;
            font-size: 0.75rem;
            margin-top: 4px;
            display: block;
        }
        .success-text {
            color: #10B981;
        }
        .loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.6s linear infinite;
            margin-left: 8px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        /* Enhanced Meeting Room Styles - Multi-Participant Video Grid */
        .meeting-room {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2000;
            background: #0f172a;
            display: none;
            flex-direction: column;
        }
        .meeting-room.active {
            display: flex;
        }
        .meeting-header-bar {
            background: #1e293b;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            border-bottom: 1px solid #334155;
        }
        .video-grid-container {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }
        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
            height: 100%;
        }
        .video-card {
            background: #1a1a2e;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            aspect-ratio: 16/9;
            border: 2px solid #334155;
        }
        .video-card video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .video-label {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            backdrop-filter: blur(4px);
            z-index: 10;
        }
        .video-status-icon {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(0,0,0,0.6);
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }
        .controls-bar {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e293b;
            backdrop-filter: blur(12px);
            border-radius: 60px;
            padding: 12px 24px;
            display: flex;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            z-index: 100;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .control-btn {
            background: #334155;
            border: none;
            color: white;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 20px;
        }
        .control-btn:hover { background: #475569; transform: scale(1.05); }
        .control-btn.active { background: #ef4444; }
        .control-btn.leave-btn { background: #dc2626; }
        .control-btn.leave-btn:hover { background: #b91c1c; }
        .close-meeting {
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 40px;
            padding: 8px 20px;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        .close-meeting:hover {
            background: #b91c1c;
            transform: scale(1.02);
        }
        .participant-badge {
            background: #3b82f6;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }
        .invite-link {
            background: #0f172a;
            border: 1px solid #475569;
            border-radius: 40px;
            padding: 6px 16px;
            font-size: 12px;
            color: #94a3b8;
            cursor: pointer;
        }
        .invite-link:hover { background: #334155; color: white; }

/* Professional Course Card Styles */
.course-card {
    position: relative;
    overflow: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.course-card::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 0;
    background: linear-gradient(135deg, #4b89ec, #2563EB);
    transition: height 0.3s ease;
}

.course-card:hover::after {
    height: 100%;
}

/* Professional typography */
.course-card h3 {
    font-weight: 700;
    letter-spacing: -0.01em;
}

.course-card p {
    line-height: 1.5;
    font-weight: 400;
}

/* Technology tags styling */
.course-card .bg-gray-100 {
    transition: all 0.2s ease;
}

.course-card:hover .bg-gray-100 {
    background-color: #5bd8ce;
    color: #1E40AF;
}

/* Subtle border on hover */
.course-card:hover {
    border-color: #E0E7FF;
}

/* Professional gradient text for "Learn More" */
.course-card .text-blue-600 {
    font-weight: 500;
    letter-spacing: -0.2px;
}

/* Grid spacing optimization */
#coursesGrid {
    gap: 1.75rem;
}
/* Mobile Navbar Fix */
@media (max-width: 768px) {
    .mobile-nav-menu {
        position: fixed;
        top: 0;
        left: -100%;
        width: 280px;
        height: 100vh;
        background: white;
        z-index: 1000;
        transition: left 0.3s ease;
        box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        padding: 20px;
    }
    .mobile-nav-menu.active {
        left: 0;
    }
    .mobile-menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
        display: none;
    }
    .mobile-menu-overlay.active {
        display: block;
    }
    .navbar-desktop-links {
        display: none !important;
    }
    .mobile-menu-toggle {
        display: flex !important;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        width: 40px;
        height: 40px;
        border-radius: 8px;
    }
    .mobile-menu-toggle-placeholder {
        display: block !important;
    }
}
@media (min-width: 769px) {
    .mobile-menu-toggle {
        display: none !important;
    }
    .mobile-menu-toggle-placeholder {
        display: none !important;
    }
    .mobile-nav-menu {
        display: none;
    }
}
.mobile-menu-toggle {
    display: none;
    cursor: pointer;
}
.mobile-menu-toggle-placeholder {
    display: none;
}

/* Reduce spacing in Courses section */
#courses {
    padding-bottom: 3rem !important; /* Default was pb-20 (5rem) */
}

#courses .mb-10 {
    margin-bottom: 1.5rem !important; /* Default was mb-10 (2.5rem) */
}

/* Reduce spacing in Live Classes section */
#live-classes {
    padding-top: 3rem !important;   /* Default was py-16 (4rem) */
    padding-bottom: 3rem !important;
}

#live-classes .mb-12 {
    margin-bottom: 1.5rem !important; /* Default was mb-12 (3rem) */
}

/* Optional: Reduce gap between cards if desired */
#coursesGrid {
    gap: 1rem !important; /* Default was gap-6 (1.5rem) */
}

#classesGrid {
    gap: 1.25rem !important; /* Default was gap-7 (1.75rem) */
}

    </style>
</head>
<body class="antialiased">

<!-- ========== NAVBAR ========== -->
<nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200/60">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-4 flex justify-between items-center">
        <!-- Mobile Menu Toggle - LEFT SIDE -->
        <div class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            <i class="fas fa-bars text-xl text-gray-700"></i>
        </div>
        
        <!-- Logo - CENTER on mobile, LEFT on desktop -->
        <div class="flex items-center gap-2 mx-auto md:mx-0">
            <i class="fas fa-laptop-code text-2xl text-blue-600"></i>
            <span class="font-black text-xl tracking-tight text-gray-800">KK PADHO <span class="text-blue-600">INDIA</span></span>
        </div>
        
        <!-- Desktop Navigation -->
        <div class="navbar-desktop-links flex gap-4">
            <a href="#" class="text-gray-700 font-medium hover:text-blue-600 transition">Home</a>
            <a href="#courses" class="text-gray-700 font-medium hover:text-blue-600 transition">Courses</a>
            <a href="#live-classes" class="text-gray-700 font-medium hover:text-blue-600 transition">Live Classes</a>
            <a href="{{ route('about') }}" class="text-gray-700 font-medium hover:text-blue-600 transition">About Us</a>
            <button type="button" id="openRegisterBtn" class="bg-blue-600 text-white px-5 py-2 rounded-full text-sm font-semibold shadow-md hover:bg-blue-700 transition"><i class="fas fa-user-graduate mr-1"></i> Join Now</button>
        </div>
        
        <!-- Empty div for mobile spacing -->
        <div class="mobile-menu-toggle-placeholder w-8 md:hidden"></div>
    </div>
</nav>

<!-- Mobile Navigation Menu -->
<div id="mobileNavMenu" class="mobile-nav-menu">
    <div class="flex justify-between items-center mb-6 pb-4 border-b">
        <div class="flex items-center gap-2">
            <i class="fas fa-laptop-code text-2xl text-blue-600"></i>
            <span class="font-black text-xl tracking-tight text-gray-800">KK PADHO <span class="text-blue-600">INDIA</span></span>
        </div>
        <button onclick="toggleMobileMenu()" class="text-gray-500 text-2xl">&times;</button>
    </div>
    <div class="flex flex-col gap-4">
        <a href="#" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">Home</a>
        <a href="#courses" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">Courses</a>
        <a href="#live-classes" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">Live Classes</a>
        <a href="{{ route('about') }}" class="text-gray-700 font-medium py-2 hover:text-blue-600 transition" onclick="toggleMobileMenu()">About Us</a>
        <button type="button" id="openRegisterBtnMobile" class="bg-blue-600 text-white px-5 py-2 rounded-full text-sm font-semibold shadow-md hover:bg-blue-700 transition w-full"><i class="fas fa-user-graduate mr-1"></i> Join Now</button>
    </div>
</div>
<div id="mobileMenuOverlay" class="mobile-menu-overlay" onclick="toggleMobileMenu()"></div>

    <!-- ========== HERO SECTION ========== -->
    <section class="hero-gradient text-white py-20 md:py-28">
        <div class="max-w-7xl mx-auto px-5 md:px-8 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight tracking-tight">
                    Learn IT Skills.<br>
                    Get Job Ready.<br>
                    Join Live Classes.
                </h1>
                <p class="text-gray-200 text-lg md:text-xl mt-6 max-w-lg leading-relaxed">
                    Master Web Development, Data Analytics, and Software Engineering with expert-led live classes and real-world projects.
                </p>
                <div class="flex flex-wrap gap-4 mt-10">
                    <button type="button" class="openJoinModalBtn btn-primary px-7 py-3 rounded-xl text-white font-bold shadow-lg flex items-center gap-2"><i class="fas fa-chalkboard-user"></i> Join Live Class</button>
                    <a href="#courses" class="btn-outline-light px-7 py-3 rounded-xl font-semibold flex items-center gap-2"><i class="fas fa-book-open"></i> Explore Courses</a>
                </div>
                <div class="mt-8 flex items-center gap-3 text-sm text-blue-200">
                    <i class="fas fa-check-circle"></i> <span>3000+ students placed</span>
                    <i class="fas fa-check-circle ml-3"></i> <span>Live mentor support</span>
                </div>
            </div>
           <div class="relative mt-8 md:mt-0">
    <video autoplay muted loop playsinline class="rounded-2xl shadow-2xl border border-white/20 w-full h-auto object-cover" style="max-height: 400px;">
        <source src="/videos/leraning-hub.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="absolute -top-5 -right-5 bg-blue-500 rounded-full p-3 shadow-xl">
        <i class="fas fa-play text-white text-xl"></i>
    </div>
</div>
        </div>
    </section>

    <!-- ========== ALL IT COURSES LIST ========== -->
    <div class="max-w-7xl mx-auto px-5 md:px-8 py-10">
        <div class="text-center mb-6">
            <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-5 py-1.5 rounded-full"><i class="fas fa-graduation-cap mr-1"></i> 📚 ALL IT COURSES LIST</span>
        </div>
    </div>

    <!-- ========== COURSES SECTION ========== -->
    <section id="courses" class="max-w-7xl mx-auto px-5 md:px-8 pb-20">
        <div class="mb-10">
            <h2 class="section-title text-3xl md:text-4xl font-bold text-gray-800">Explore <span class="text-blue-600">Programs</span></h2>
            <p class="text-gray-500 mt-4 max-w-2xl">Industry-aligned curriculum, hands-on projects & career coaching</p>
        </div>
        
        <!-- Loading State -->
        <div id="coursesLoading" class="text-center py-12">
            <i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i>
            <p class="text-gray-500 mt-3">Loading courses...</p>
        </div>
        
        <!-- Courses Grid -->
        <div id="coursesGrid" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" style="display: none;"></div>
    </section>

    <!-- ========== LIVE CLASSES SECTION ========== -->
    <section id="live-classes" class="bg-gradient-to-b from-gray-50 to-white py-16 md:py-24">
        <div class="max-w-7xl mx-auto px-5 md:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
    <div class="flex items-center justify-center gap-3 mb-2 flex-wrap">
        <span class="bg-red-100 text-red-700 text-sm font-semibold px-4 py-1 rounded-full"><i class="fas fa-video mr-1"></i> Live Interactive</span>
        <span id="currentDateTime" class="bg-gray-100 text-gray-700 text-sm font-semibold px-4 py-1 rounded-full"><i class="far fa-calendar-alt mr-1"></i> Loading...</span>
    </div>
    <h2 class="text-3xl md:text-4xl font-extrabold mt-4 text-gray-800">Join Live <span class="text-blue-600">Classes</span></h2>
    <p class="text-gray-500 mt-3">Real-time mentorship, doubt clearing, and hands-on coding with industry experts.</p>
</div>
            
            <!-- Loading State -->
            <div id="classesLoading" class="text-center py-12">
                <i class="fas fa-spinner fa-spin text-4xl text-blue-600"></i>
                <p class="text-gray-500 mt-3">Loading classes...</p>
            </div>
            
            <!-- Classes Grid -->
            <div id="classesGrid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-7" style="display: none;"></div>
            
            <div class="mt-12 text-center">
                {{-- <a href="#" class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-3 rounded-xl font-semibold hover:bg-gray-800 transition shadow-md"><i class="fas fa-calendar-alt"></i> View All Live Sessions</a> --}}
            </div>
        </div>
    </section>

    <!-- ========== REGISTRATION/LOGIN MODAL ========== -->
<div id="authModal" class="modal-overlay">
    <div class="modal-container rounded-xl max-w-md">
        <div class="flex justify-between items-center p-4 border-b">
            <h3 class="text-lg font-bold text-gray-800"><i class="fas fa-graduation-cap text-blue-600 mr-2"></i>Student Access</h3>
            <button id="closeModalBtn" class="text-gray-400 hover:text-gray-700 text-xl">&times;</button>
        </div>
        <div class="p-4">
            <div class="flex gap-2 mb-4 border-b pb-2">
                <button id="registerTabBtn" class="tab-btn active px-4 py-1.5 rounded-full text-sm font-semibold transition bg-blue-600 text-white">Register Now</button>
                <button id="loginTabBtn" class="tab-btn px-4 py-1.5 rounded-full text-sm font-semibold transition bg-gray-100 text-gray-700">Already Registered</button>
            </div>
            
            <!-- Register Form -->
            <div id="registerFormPanel">
                <form id="studentRegisterForm" enctype="multipart/form-data">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" id="regName" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" id="regEmail" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" id="regPhone" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" placeholder="9876543210">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Password (min 8 chars)</label>
                            <input type="password" id="regPassword" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Confirm Password</label>
                            <input type="password" id="regConfirmPassword" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                            <div id="regPwdError" class="error-text text-xs mt-1 hidden"></div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">State</label>
                            <input type="text" id="regState" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Profile Image</label>
                            <input type="file" id="regProfileImage" accept="image/jpeg,image/png,image/jpg,image/gif" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-400 mt-0.5">Allowed: JPG, PNG, GIF (Max 2MB)</p>
                            <div id="profilePreview" class="hidden mt-1">
                                <img id="previewImg" src="" class="w-12 h-12 rounded-full object-cover border">
                            </div>
                        </div>
                    </div>
                    <button type="submit" id="registerSubmitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition mt-4 text-sm flex items-center justify-center">
                        <span>Register & Get Roll Number</span>
                        <span class="loader"></span>
                    </button>
                </form>
            </div>
            
            <!-- Login Form -->
            <div id="loginFormPanel" class="hidden">
                <form id="studentLoginForm">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Roll Number (6-digit)</label>
                            <input type="text" id="loginRoll" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" maxlength="6" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Password</label>
                            <input type="password" id="loginPassword" class="w-full border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>
                    <button type="submit" id="loginSubmitBtn" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg transition mt-4 text-sm flex items-center justify-center">
                        <span>Login & Join Live Class</span>
                        <span class="loader"></span>
                    </button>
                    <div id="loginMessage" class="mt-2 text-xs text-center text-red-600 hidden"></div>
                </form>
            </div>
        </div>
    </div>
</div>

    <div id="successRollModal" class="modal-overlay"><div class="modal-container rounded-2xl text-center p-6 max-w-md"><i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i><h3 class="text-2xl font-bold text-gray-800">Registration Successful!</h3><p class="text-gray-600 mt-2">Your unique Roll Number is:</p><p id="rollNumberDisplay" class="text-3xl font-mono font-bold text-blue-700 my-3 bg-gray-100 py-2 rounded-xl">100001</p><button id="closeSuccessModalBtn" class="mt-5 bg-blue-600 text-white px-6 py-2 rounded-xl font-semibold">Continue</button></div></div>

    <div id="meetingModal" class="modal-overlay"><div class="modal-container rounded-2xl max-w-md"><div class="flex justify-between items-center p-5 border-b"><h3 class="text-xl font-bold text-gray-800"><i class="fas fa-video text-blue-600 mr-2"></i>Join Live Class</h3><button id="closeMeetingModalBtn" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button></div><div class="p-6"><div class="text-center mb-4"><i class="fas fa-calendar-check text-4xl text-green-600 mb-2"></i><p class="text-gray-600">Select your class to join multi-participant meeting</p></div><div id="meetingInfo" class="bg-gray-50 rounded-xl p-4 mb-4"><div class="flex items-center gap-3 mb-3"><i class="fas fa-user-graduate text-blue-600 text-xl"></i><div><p class="text-sm text-gray-500">Student</p><p class="font-semibold text-gray-800" id="studentName">Loading...</p></div></div><div class="flex items-center gap-3"><i class="fas fa-id-card text-purple-600 text-xl"></i><div><p class="text-sm text-gray-500">Roll Number</p><p class="font-semibold text-gray-800" id="studentRoll">Loading...</p></div></div></div><select id="classSelector" class="w-full border border-gray-300 rounded-xl px-4 py-3 mb-4"><option value="">Choose a class...</option></select><button id="joinMeetingBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition flex items-center justify-center gap-2"><i class="fas fa-video"></i> Join Meeting Now</button></div></div></div>

    <!-- ENHANCED MEETING ROOM - Multi Participant Video Conferencing -->
    <div id="meetingRoom" class="meeting-room">
        <div class="meeting-header-bar">
            <div class="flex items-center gap-3">
                <i class="fas fa-chalkboard-user text-blue-400 text-xl"></i>
                <span class="font-bold text-lg">KK PADHO INDIA Live Class</span>
                <span id="roomNameDisplay" class="text-xs bg-gray-700 px-3 py-1 rounded-full"></span>
                <span id="participantCountBadge" class="participant-badge"><i class="fas fa-users mr-1"></i><span id="participantCount">0</span> Participants</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="invite-link" id="copyInviteBtn"><i class="fas fa-link mr-1"></i> Copy Invite Link</div>
                <button id="closeMeetingBtn" class="close-meeting"><i class="fas fa-sign-out-alt mr-1"></i> Leave Meeting</button>
            </div>
        </div>
        <div class="video-grid-container">
            <div id="videoGrid" class="video-grid"></div>
        </div>
        <div class="controls-bar">
            <button id="toggleMicBtn" class="control-btn" title="Mute/Unmute"><i class="fas fa-microphone"></i></button>
            <button id="toggleVideoBtn" class="control-btn" title="Camera On/Off"><i class="fas fa-video"></i></button>
            <button id="screenShareBtn" class="control-btn" title="Share Screen"><i class="fas fa-desktop"></i></button>
            <button id="leaveMeetingControlBtn" class="control-btn leave-btn" title="Leave Meeting"><i class="fas fa-phone-slash"></i></button>
        </div>
    </div>

    <footer class="bg-gray-900 text-gray-300 pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-5 md:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 text-white text-xl font-bold">
                        <i class="fas fa-laptop-code text-blue-400"></i> 
                        KK PADHO INDIA
                    </div>
                    <p class="text-sm mt-3">Empowering careers through real-world IT education.</p>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-3">Explore</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white">All Courses</a></li>
                        <li><a href="#" class="hover:text-white">Live Classes</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-3">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white">Help Center</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-3">Follow Us</h4>
                    <div class="flex gap-3 flex-wrap">
                        <a href="https://facebook.com" target="_blank" class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center hover:bg-blue-700 transition transform hover:scale-110">
                            <i class="fab fa-facebook-f text-white text-lg"></i>
                        </a>
                        <a href="https://instagram.com" target="_blank" class="w-10 h-10 bg-pink-600 rounded-full flex items-center justify-center hover:bg-pink-700 transition transform hover:scale-110">
                            <i class="fab fa-instagram text-white text-lg"></i>
                        </a>
                        <a href="https://youtube.com" target="_blank" class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center hover:bg-red-700 transition transform hover:scale-110">
                            <i class="fab fa-youtube text-white text-lg"></i>
                        </a>
                        <a href="https://linkedin.com" target="_blank" class="w-10 h-10 bg-blue-800 rounded-full flex items-center justify-center hover:bg-blue-900 transition transform hover:scale-110">
                            <i class="fab fa-linkedin-in text-white text-lg"></i>
                        </a>
                        <a href="https://wa.me/919876543210" target="_blank" class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center hover:bg-green-700 transition transform hover:scale-110">
                            <i class="fab fa-whatsapp text-white text-lg"></i>
                        </a>
                    </div>
                    <div class="mt-4">
                        <h4 class="font-bold text-white mb-3">Get in touch</h4>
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
    <a href="#" class="fixed bottom-6 right-6 bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition z-50"><i class="fas fa-arrow-up"></i></a>

<script>
    // Multi-Participant WebRTC using PeerJS (Mesh Network)
    let localStream = null;
    let myPeer = null;
    let myId = null;
    let currentRoom = null;
    let currentStudent = null;
    let activeCalls = new Map(); // peerId -> MediaConnection
    let isMicMuted = false;
    let isVideoOff = false;
    let screenShareStream = null;
    let isScreenSharing = false;

    // DOM Elements
    const meetingRoom = document.getElementById('meetingRoom');
    const videoGrid = document.getElementById('videoGrid');
    const closeMeetingBtn = document.getElementById('closeMeetingBtn');
    const toggleMicBtn = document.getElementById('toggleMicBtn');
    const toggleVideoBtn = document.getElementById('toggleVideoBtn');
    const screenShareBtn = document.getElementById('screenShareBtn');
    const leaveMeetingControlBtn = document.getElementById('leaveMeetingControlBtn');
    const copyInviteBtn = document.getElementById('copyInviteBtn');
    const participantCountSpan = document.getElementById('participantCount');
    const roomNameDisplay = document.getElementById('roomNameDisplay');

    // Helper Functions
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        let bgColor = type === 'error' ? 'bg-red-500' : (type === 'info' ? 'bg-blue-500' : 'bg-green-500');
        let icon = type === 'error' ? 'exclamation-circle' : (type === 'info' ? 'info-circle' : 'check-circle');
        notification.className = `fixed top-20 right-4 z-50 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full`;
        notification.innerHTML = `<div class="flex items-center gap-2"><i class="fas fa-${icon}"></i><span>${message}</span></div>`;
        document.body.appendChild(notification);
        setTimeout(() => notification.classList.remove('translate-x-full'), 100);
        setTimeout(() => { notification.classList.add('translate-x-full'); setTimeout(() => notification.remove(), 300); }, 3000);
    }

    async function initLocalStream() {
        if (localStream) {
            localStream.getTracks().forEach(t => t.stop());
        }
        try {
            localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            return localStream;
        } catch (err) {
            showNotification("Camera/Microphone access denied", "error");
            throw err;
        }
    }

    function addVideoStream(peerId, stream, displayName) {
        if (document.getElementById(`video-${peerId}`)) return;
        const card = document.createElement('div');
        card.className = 'video-card';
        card.id = `video-${peerId}`;
        const video = document.createElement('video');
        video.autoplay = true;
        video.playsInline = true;
        video.srcObject = stream;
        if (peerId === myId) video.muted = true;
        const label = document.createElement('div');
        label.className = 'video-label';
        label.innerText = displayName || (peerId === myId ? 'You' : `Student ${peerId.slice(-4)}`);
        card.appendChild(video);
        card.appendChild(label);
        videoGrid.appendChild(card);
        updateParticipantCount();
    }

    function removeVideoStream(peerId) {
        const el = document.getElementById(`video-${peerId}`);
        if (el) el.remove();
        updateParticipantCount();
    }

    function updateParticipantCount() {
        const count = document.querySelectorAll('.video-card').length;
        participantCountSpan.innerText = count;
    }

    async function joinVideoRoom(roomId, userName) {
        if (myPeer) {
            myPeer.destroy();
        }
        myPeer = new Peer();
        await new Promise((resolve) => { myPeer.on('open', id => { myId = id; resolve(); }); });
        currentRoom = roomId;
        roomNameDisplay.innerText = `Room: ${roomId}`;
        
        if (!localStream) await initLocalStream();
        addVideoStream(myId, localStream, `${userName} (You)`);
        
        myPeer.on('call', async (call) => {
            const remotePeerId = call.peer;
            if (!localStream) await initLocalStream();
            call.answer(localStream);
            call.on('stream', (remoteStream) => {
                addVideoStream(remotePeerId, remoteStream, `Student ${remotePeerId.slice(-4)}`);
            });
            call.on('close', () => removeVideoStream(remotePeerId));
            activeCalls.set(remotePeerId, call);
        });
        const urlParams = new URLSearchParams(window.location.search);
        const hostId = urlParams.get('host');
        if (hostId && hostId !== myId) {
            const call = myPeer.call(hostId, localStream);
            call.on('stream', (remoteStream) => addVideoStream(hostId, remoteStream, `Host ${hostId.slice(-4)}`));
            call.on('close', () => removeVideoStream(hostId));
            activeCalls.set(hostId, call);
        }
        
        showNotification(`Connected to meeting. Your ID: ${myId}`, "success");
    }

    function leaveMeeting() {
        activeCalls.forEach((call, peerId) => { call.close(); removeVideoStream(peerId); });
        activeCalls.clear();
        if (localStream) { localStream.getTracks().forEach(t => t.stop()); localStream = null; }
        if (screenShareStream) { screenShareStream.getTracks().forEach(t => t.stop()); screenShareStream = null; }
        if (myPeer) { myPeer.destroy(); myPeer = null; }
        videoGrid.innerHTML = '';
        meetingRoom.classList.remove('active');
        showNotification("You left the meeting", "info");
    }

    function toggleMic() {
        if (localStream) {
            const audioTrack = localStream.getAudioTracks()[0];
            if (audioTrack) {
                audioTrack.enabled = !audioTrack.enabled;
                isMicMuted = !audioTrack.enabled;
                toggleMicBtn.classList.toggle('active', isMicMuted);
                toggleMicBtn.innerHTML = isMicMuted ? '<i class="fas fa-microphone-slash"></i>' : '<i class="fas fa-microphone"></i>';
            }
        }
    }

    function toggleVideo() {
        if (localStream) {
            const videoTrack = localStream.getVideoTracks()[0];
            if (videoTrack) {
                videoTrack.enabled = !videoTrack.enabled;
                isVideoOff = !videoTrack.enabled;
                toggleVideoBtn.classList.toggle('active', isVideoOff);
                toggleVideoBtn.innerHTML = isVideoOff ? '<i class="fas fa-video-slash"></i>' : '<i class="fas fa-video"></i>';
            }
        }
    }

    async function toggleScreenShare() {
        if (!isScreenSharing) {
            try {
                screenShareStream = await navigator.mediaDevices.getDisplayMedia({ video: true });
                const videoTrack = screenShareStream.getVideoTracks()[0];
                activeCalls.forEach((call) => {
                    const sender = call.peerConnection?.getSenders().find(s => s.track?.kind === 'video');
                    if (sender) sender.replaceTrack(videoTrack);
                });
                const localVideoCard = document.getElementById(`video-${myId}`);
                if (localVideoCard) {
                    const videoEl = localVideoCard.querySelector('video');
                    if (videoEl) videoEl.srcObject = screenShareStream;
                }
                isScreenSharing = true;
                screenShareBtn.classList.add('active');
                screenShareBtn.style.background = "#3b82f6";
                videoTrack.onended = () => stopScreenShare();
                showNotification("Screen sharing started", "success");
            } catch (err) { showNotification("Screen share cancelled", "error"); }
        } else { stopScreenShare(); }
    }

    function stopScreenShare() {
        if (screenShareStream) {
            screenShareStream.getTracks().forEach(t => t.stop());
            screenShareStream = null;
        }
        isScreenSharing = false;
        screenShareBtn.classList.remove('active');
        screenShareBtn.style.background = "";
        if (localStream) {
            const videoTrack = localStream.getVideoTracks()[0];
            activeCalls.forEach((call) => {
                const sender = call.peerConnection?.getSenders().find(s => s.track?.kind === 'video');
                if (sender && videoTrack) sender.replaceTrack(videoTrack);
            });
            const localVideoCard = document.getElementById(`video-${myId}`);
            if (localVideoCard) {
                const videoEl = localVideoCard.querySelector('video');
                if (videoEl) videoEl.srcObject = localStream;
            }
        }
        showNotification("Screen sharing stopped", "info");
    }

    // Event Listeners for Meeting Controls
    closeMeetingBtn?.addEventListener('click', leaveMeeting);
    leaveMeetingControlBtn?.addEventListener('click', leaveMeeting);
    toggleMicBtn?.addEventListener('click', toggleMic);
    toggleVideoBtn?.addEventListener('click', toggleVideo);
    screenShareBtn?.addEventListener('click', toggleScreenShare);
    copyInviteBtn?.addEventListener('click', () => {
        if (myId) {
            const inviteLink = `${window.location.origin}${window.location.pathname}?host=${myId}`;
            navigator.clipboard.writeText(inviteLink);
            showNotification("Invite link copied! Share with others to join", "success");
        }
    });

    // Auth and Join Logic
    const modal = document.getElementById('authModal');
    const successModal = document.getElementById('successRollModal');
    const meetingModal = document.getElementById('meetingModal');
    const openRegisterBtn = document.getElementById('openRegisterBtn');
    const openRegisterBtnMobile = document.getElementById('openRegisterBtnMobile');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const closeSuccessBtn = document.getElementById('closeSuccessModalBtn');
    const closeMeetingModalBtn = document.getElementById('closeMeetingModalBtn');
    const registerTab = document.getElementById('registerTabBtn');
    const loginTab = document.getElementById('loginTabBtn');
    const registerPanel = document.getElementById('registerFormPanel');
    const loginPanel = document.getElementById('loginFormPanel');
    const joinMeetingBtn = document.getElementById('joinMeetingBtn');
    const classSelector = document.getElementById('classSelector');

    function openAuthModal() { modal.classList.add('active'); }
    
    document.querySelectorAll('.openJoinModalBtn').forEach(btn => btn.addEventListener('click', openAuthModal));
    if(openRegisterBtn) openRegisterBtn.addEventListener('click', openAuthModal);
    if(openRegisterBtnMobile) openRegisterBtnMobile.addEventListener('click', openAuthModal);
    
    closeModalBtn.addEventListener('click', () => modal.classList.remove('active'));
    closeSuccessBtn.addEventListener('click', () => { 
        successModal.classList.remove('active'); 
        window.location.href = "#live-classes"; 
    });
    if(closeMeetingModalBtn) closeMeetingModalBtn.addEventListener('click', () => meetingModal.classList.remove('active'));
    
    registerTab.addEventListener('click', () => { 
        registerTab.classList.add('active'); 
        loginTab.classList.remove('active'); 
        registerPanel.classList.remove('hidden'); 
        loginPanel.classList.add('hidden'); 
    });
    loginTab.addEventListener('click', () => { 
        loginTab.classList.add('active'); 
        registerTab.classList.remove('active'); 
        registerPanel.classList.add('hidden'); 
        loginPanel.classList.remove('hidden'); 
    });
    
   // REGISTRATION FORM SUBMISSION - WITH FILE UPLOAD
document.getElementById('studentRegisterForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const name = document.getElementById('regName').value.trim();
    const email = document.getElementById('regEmail').value.trim();
    const phone = document.getElementById('regPhone').value.trim();
    const password = document.getElementById('regPassword').value;
    const confirm = document.getElementById('regConfirmPassword').value;
    const state = document.getElementById('regState').value.trim();
    const profileImage = document.getElementById('regProfileImage').files[0];
    
    const pwdErrorDiv = document.getElementById('regPwdError');
    const submitBtn = document.getElementById('registerSubmitBtn');
    const loader = submitBtn.querySelector('.loader');
    
    // Validation
    if(password.length < 8) {
        pwdErrorDiv.innerText = "Password must be at least 8 characters!";
        pwdErrorDiv.classList.remove('hidden');
        return;
    }
    if(password !== confirm) {
        pwdErrorDiv.innerText = "Confirm password does not match!";
        pwdErrorDiv.classList.remove('hidden');
        return;
    }
    if(!name || !email || !state) {
        pwdErrorDiv.innerText = "All fields are required!";
        pwdErrorDiv.classList.remove('hidden');
        return;
    }
    pwdErrorDiv.classList.add('hidden');
    
    submitBtn.disabled = true;
    loader.style.display = 'inline-block';
    
    // Create FormData for file upload
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('password', password);
    formData.append('state', state);
    if (profileImage) {
        formData.append('profile_image', profileImage);
    }
    
    try {
        const response = await fetch('/register-student', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });
        
        const data = await response.json();
        
        if(response.ok && data.success) {
            modal.classList.remove('active');
            document.getElementById('rollNumberDisplay').innerText = data.roll_number;
            successModal.classList.add('active');
            document.getElementById('studentRegisterForm').reset();
            document.getElementById('profilePreview').classList.add('hidden');
            showNotification("Registration successful! Please login.", "success");
        } else {
            pwdErrorDiv.innerText = data.message || 'Registration failed. Please try again.';
            pwdErrorDiv.classList.remove('hidden');
        }
    } catch(error) {
        console.error('Registration error:', error);
        pwdErrorDiv.innerText = 'Network error. Please check your connection.';
        pwdErrorDiv.classList.remove('hidden');
    } finally {
        submitBtn.disabled = false;
        loader.style.display = 'none';
    }
});
    
// LOGIN FORM SUBMISSION - FIXED with dynamic class loading
document.getElementById('studentLoginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const roll = document.getElementById('loginRoll').value.trim();
    const password = document.getElementById('loginPassword').value;
    const loginMsgDiv = document.getElementById('loginMessage');
    const submitBtn = document.getElementById('loginSubmitBtn');
    const loader = submitBtn.querySelector('.loader');
    
    if(!roll || !password) {
        loginMsgDiv.innerText = "Please enter Roll Number and Password";
        loginMsgDiv.classList.remove('hidden');
        return;
    }
    
    submitBtn.disabled = true;
    loader.style.display = 'inline-block';
    loginMsgDiv.classList.add('hidden');
    
    try {
        const response = await fetch('/login-student', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ roll_number: roll, password: password })
        });
        
        const data = await response.json();
        
        if(response.ok && data.success) {
            modal.classList.remove('active');
            
            currentStudent = {
                student_id: data.student_id,
                roll_number: data.roll_number,
                name: data.name,
                email: data.email
            };
            
            // Fetch classes from database
            try {
                const classesResponse = await fetch('/api/classes');
                const classesData = await classesResponse.json();
                
                if (classesData.success && classesData.classes.length > 0) {
                    let options = '<option value="">Choose a class...</option>';
                    classesData.classes.forEach(cls => {
                        options += `<option value="${escapeHtml(cls.class_name)}">${escapeHtml(cls.class_name)}</option>`;
                    });
                    classSelector.innerHTML = options;
                } else {
                    classSelector.innerHTML = '<option value="">No active classes available</option>';
                }
            } catch (classError) {
                console.error('Error loading classes:', classError);
                classSelector.innerHTML = '<option value="Web Development Bootcamp">Web Development Bootcamp</option><option value="Data Analytics Masterclass">Data Analytics Masterclass</option><option value="Full Stack Development">Full Stack Development</option>';
            }
            
            // Show meeting modal
            document.getElementById('studentName').textContent = currentStudent.name;
            document.getElementById('studentRoll').textContent = currentStudent.roll_number;
            meetingModal.classList.add('active');
            
            document.getElementById('studentLoginForm').reset();
            showNotification(`Welcome back, ${currentStudent.name}!`, "success");
        } else {
            loginMsgDiv.innerText = data.message || "Invalid Roll Number or Password. Please try again.";
            loginMsgDiv.classList.remove('hidden');
        }
    } catch(error) {
        console.error('Login error:', error);
        loginMsgDiv.innerText = 'Network error. Please check your connection.';
        loginMsgDiv.classList.remove('hidden');
    } finally {
        submitBtn.disabled = false;
        loader.style.display = 'none';
    }
});
    
   joinMeetingBtn.addEventListener('click', async () => {
    const selectedClass = classSelector.value;
    if (!selectedClass) {
        showNotification("Please select a class", "error");
        return;
    }

    if (!currentStudent) {
        showNotification("Student data not found. Please login again.", "error");
        return;
    }

    meetingModal.classList.remove('active');

    // ==================== NEW: MARK ATTENDANCE ====================
    try {
        const attendanceResponse = await fetch('/mark-attendance', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                student_id: currentStudent.student_id,
                roll_number: currentStudent.roll_number,
                session_name: selectedClass,           // e.g., "Web Development Bootcamp"
                session_id: null,                      // optional, if you have session_id
                qr_data: { 
                    source: "live_class_join",
                    class_name: selectedClass,
                    joined_at: new Date().toISOString()
                }
            })
        });

        const attendanceData = await attendanceResponse.json();

        if (attendanceData.success) {
            console.log('Attendance marked successfully:', attendanceData.attendance_id);
            showNotification(`Attendance marked for ${selectedClass}`, "success");
        } else {
            console.warn('Attendance marking failed:', attendanceData.message);
            // Still allow joining even if attendance fails
        }
    } catch (err) {
        console.error('Attendance API error:', err);
        // Don't block the user from joining if attendance fails
    }
    // ==================== END OF ATTENDANCE MARKING ====================

    // Now start the video meeting
    await initLocalStream();
    await joinVideoRoom(`kkpadho_${selectedClass.replace(/\s/g, '')}`, currentStudent?.name || "Student");
    
    meetingRoom.classList.add('active');
    showNotification(`Joined ${selectedClass} live class!`, "success");
});
    
    window.addEventListener('click', (e) => { 
        if(e.target === modal) modal.classList.remove('active'); 
        if(e.target === successModal) successModal.classList.remove('active'); 
        if(e.target === meetingModal) meetingModal.classList.remove('active'); 
    });
    
    async function loadCourses() {
        const loadingDiv = document.getElementById('coursesLoading');
        const gridDiv = document.getElementById('coursesGrid');
        
        try {
            const response = await fetch('/api/courses');
            const data = await response.json();
            
            if (data.success && data.courses.length > 0) {
                loadingDiv.style.display = 'none';
                gridDiv.style.display = 'grid';
                gridDiv.innerHTML = '';
                
                data.courses.forEach(course => {
                    const courseCard = `
                        <div class="course-card bg-white rounded-2xl p-5 shadow-md border border-gray-100 hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-xl shadow-md">
                                    ${course.icon ? course.icon : '<i class="fas fa-code"></i>'}
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800 leading-tight">
                                        ${escapeHtml(course.course_name)}
                                    </h3>
                                    <p class="text-xs text-gray-400">Professional Course</p>
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm mt-4 leading-relaxed">
                                ${escapeHtml(course.description || 'Learn industry-level skills with hands-on training.')}
                            </p>
                            ${course.technologies ? `
                                <div class="mt-4 flex flex-wrap gap-2">
                                    ${course.technologies.split(',').map(tech => `
                                        <span class="bg-blue-50 text-blue-600 px-3 py-1 text-xs rounded-full font-medium">
                                            ${escapeHtml(tech.trim())}
                                        </span>
                                    `).join('')}
                                </div>
                            ` : ''}
                        </div>
                    `;
                    gridDiv.innerHTML += courseCard;
                });
            } else {
                loadingDiv.innerHTML = '<p class="text-gray-500">No courses available</p>';
            }
        } catch (error) {
            console.error('Error loading courses:', error);
            loadingDiv.innerHTML = '<p class="text-red-500">Failed to load courses</p>';
        }
    }
    
   async function loadClasses() {
    const loadingDiv = document.getElementById('classesLoading');
    const gridDiv = document.getElementById('classesGrid');
    
    try {
        const response = await fetch('/api/classes');
        const data = await response.json();
        
        if (data.success && data.classes.length > 0) {
            loadingDiv.style.display = 'none';
            gridDiv.style.display = 'grid';
            gridDiv.innerHTML = '';
            
            data.classes.forEach(cls => {
                const classCard = `
                    <div class="class-card bg-white rounded-2xl overflow-hidden shadow-xl border border-gray-200">
                        <div class="bg-blue-50 px-5 py-3 border-b flex items-center gap-3">
                            <!-- Logo/Icon from database -->
                            <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-sm">
                                ${cls.icon ? cls.icon : (cls.badge_text ? cls.badge_text : '<i class="fas fa-code"></i>')}
                            </div>
                            <span class="font-semibold">${escapeHtml(cls.badge_text || 'Live Class')}</span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-2xl font-bold text-gray-800">${escapeHtml(cls.class_name)}</h3>
                            <div class="flex items-center gap-2 text-gray-600 mt-2">
                                <i class="fas fa-user-tie"></i> 
                                <span>Instructor: ${escapeHtml(cls.instructor)} ${cls.instructor_title ? `(${escapeHtml(cls.instructor_title)})` : ''}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600 mt-2">
                                <i class="far fa-clock"></i> 
                                <span>Time: ${escapeHtml(cls.time_schedule)} ${cls.days ? `(${escapeHtml(cls.days)})` : ''}</span>
                            </div>
                            <div class="flex items-center gap-2 text-green-600 mt-2">
                                <i class="fas fa-wifi"></i> 
                                <span>Mode: Live Interactive</span>
                            </div>
                            <div class="mt-5 flex justify-between items-center">
                                <span class="font-bold text-blue-700">${escapeHtml(cls.seats_status || 'Limited seats')}</span>
                                <button class="openJoinModalBtn bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-sm font-semibold shadow transition">
                                    <i class="fas fa-video"></i> Join Now
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                gridDiv.innerHTML += classCard;
            });
            
            document.querySelectorAll('.openJoinModalBtn').forEach(btn => {
                btn.removeEventListener('click', openAuthModal);
                btn.addEventListener('click', openAuthModal);
            });
        } else {
            loadingDiv.innerHTML = '<p class="text-gray-500">No live classes available</p>';
        }
    } catch (error) {
        console.error('Error loading classes:', error);
        loadingDiv.innerHTML = '<p class="text-red-500">Failed to load classes</p>';
    }
}
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    document.addEventListener('DOMContentLoaded', () => { 
        loadCourses(); 
        loadClasses(); 
    });
    
    // Mobile menu functions
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileNavMenu');
        const overlay = document.getElementById('mobileMenuOverlay');
        if(menu && overlay) {
            menu.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
        }
    }
    
    // Update date and time
    function updateDateTime() {
        const now = new Date();
        const options = { 
            weekday: 'short', 
            year: 'numeric', 
            month: 'short', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        };
        const dateTimeStr = now.toLocaleDateString('en-US', options);
        const dateTimeElement = document.getElementById('currentDateTime');
        if (dateTimeElement) {
            dateTimeElement.innerHTML = `<i class="far fa-calendar-alt mr-1"></i> ${dateTimeStr}`;
        }
    }
    updateDateTime();
    setInterval(updateDateTime, 60000);


    // Profile image preview
document.getElementById('regProfileImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('previewImg').src = event.target.result;
            document.getElementById('profilePreview').classList.remove('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('profilePreview').classList.add('hidden');
    }
});
</script>
</body>
</html>