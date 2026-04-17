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
    </style>
</head>
<body class="antialiased">

    <!-- ========== NAVBAR ========== -->
    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200/60">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-4 flex justify-between items-center flex-wrap gap-3">
            <div class="flex items-center gap-2">
                <i class="fas fa-laptop-code text-2xl text-blue-600"></i>
                <span class="font-black text-xl tracking-tight text-gray-800">KK PADHO <span class="text-blue-600">INDIA</span></span>
            </div>
            <div class="flex gap-4">
                <a href="#" class="hidden md:inline-block text-gray-700 font-medium hover:text-blue-600 transition">Home</a>
                <a href="#courses" class="hidden md:inline-block text-gray-700 font-medium hover:text-blue-600 transition">Courses</a>
                <a href="#live-classes" class="hidden md:inline-block text-gray-700 font-medium hover:text-blue-600 transition">Live Classes</a>
                <button type="button" id="openRegisterBtn" class="bg-blue-600 text-white px-5 py-2 rounded-full text-sm font-semibold shadow-md hover:bg-blue-700 transition"><i class="fas fa-user-graduate mr-1"></i> Join Now</button>
            </div>
        </div>
    </nav>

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
            <div class="hidden md:block relative">
                <img src="https://placehold.co/600x500/1E293B/white?text=IT+Learning+Hub" alt="hero illustration" class="rounded-2xl shadow-2xl border border-white/20">
                <div class="absolute -top-5 -right-5 bg-blue-500 rounded-full p-3 shadow-xl"><i class="fas fa-play text-white text-xl"></i></div>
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
            <span class="bg-red-100 text-red-700 text-sm font-semibold px-4 py-1 rounded-full"><i class="fas fa-video mr-1"></i> Live Interactive</span>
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
            <a href="#" class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-3 rounded-xl font-semibold hover:bg-gray-800 transition shadow-md"><i class="fas fa-calendar-alt"></i> View All Live Sessions</a>
        </div>
    </div>
</section>

    <!-- ========== REGISTRATION/LOGIN MODAL ========== -->
    <div id="authModal" class="modal-overlay">
        <div class="modal-container rounded-2xl">
            <div class="flex justify-between items-center p-5 border-b">
                <h3 class="text-xl font-bold text-gray-800"><i class="fas fa-graduation-cap text-blue-600 mr-2"></i>Student Access</h3>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <div class="p-5">
                <!-- Tab Buttons -->
                <div class="flex gap-3 mb-6 border-b pb-2">
                    <button id="registerTabBtn" class="tab-btn active px-5 py-2 rounded-full font-semibold transition bg-blue-600 text-white">Register Now</button>
                    <button id="loginTabBtn" class="tab-btn px-5 py-2 rounded-full font-semibold transition bg-gray-100 text-gray-700">Already Registered</button>
                </div>

                <!-- Register Form -->
                <div id="registerFormPanel">
                    <form id="studentRegisterForm">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="regName" class="mt-1 w-full border border-gray-300 rounded-xl px-4 py-2 focus:ring-blue-500 focus:border-blue-500" placeholder="John Doe" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" id="regEmail" class="mt-1 w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="student@example.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Password (min 8 chars)</label>
                            <input type="password" id="regPassword" class="mt-1 w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="********" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
                            <input type="password" id="regConfirmPassword" class="mt-1 w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="********" required>
                            <div id="regPwdError" class="error-text hidden"></div>
                        </div>
                        <div class="mb-5">
                            <label class="block text-sm font-medium text-gray-700">State</label>
                            <input type="text" id="regState" class="mt-1 w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="e.g., Maharashtra, Delhi" required>
                        </div>
                        <button type="submit" id="registerSubmitBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition shadow-md flex items-center justify-center">
                            <span>Register & Get Roll Number</span>
                            <span class="loader"></span>
                        </button>
                    </form>
                </div>

                <!-- Login Form -->
                <div id="loginFormPanel" class="hidden">
                    <form id="studentLoginForm">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Roll Number (6-digit)</label>
                            <input type="text" id="loginRoll" class="mt-1 w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="e.g., 100001" maxlength="6" required>
                        </div>
                        <div class="mb-5">
                            <label class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" id="loginPassword" class="mt-1 w-full border border-gray-300 rounded-xl px-4 py-2" placeholder="********" required>
                        </div>
                        <button type="submit" id="loginSubmitBtn" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 rounded-xl transition shadow-md flex items-center justify-center">
                            <span>Login & Go to Class Page</span>
                            <span class="loader"></span>
                        </button>
                    </form>
                    <div id="loginMessage" class="mt-3 text-sm text-center text-red-600 hidden"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Roll Number Popup -->
    <div id="successRollModal" class="modal-overlay">
        <div class="modal-container rounded-2xl text-center p-6 max-w-md">
            <i class="fas fa-check-circle text-green-500 text-5xl mb-3"></i>
            <h3 class="text-2xl font-bold text-gray-800">Registration Successful!</h3>
            <p class="text-gray-600 mt-2">Your unique Roll Number is:</p>
            <p id="rollNumberDisplay" class="text-3xl font-mono font-bold text-blue-700 my-3 bg-gray-100 py-2 rounded-xl">100001</p>
            <p class="text-sm text-gray-500">Use this Roll Number & Password to login anytime.</p>
            <button id="closeSuccessModalBtn" class="mt-5 bg-blue-600 text-white px-6 py-2 rounded-xl font-semibold">Continue to Dashboard</button>
        </div>
    </div>

           
    <!-- QR Code Scanner Popup -->
<div id="qrScannerModal" class="modal-overlay">
    <div class="modal-container rounded-2xl max-w-md">
        <div class="flex justify-between items-center p-5 border-b">
            <h3 class="text-xl font-bold text-gray-800">
                <i class="fas fa-qrcode text-blue-600 mr-2"></i>Scan QR Code for Attendance
            </h3>
            <button id="closeScannerModalBtn" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <div class="p-6">
            <div class="text-center mb-4">
                <i class="fas fa-camera text-4xl text-blue-600 mb-2"></i>
                <p class="text-gray-600">Please scan the QR code displayed at the venue to mark your attendance</p>
            </div>
            
            <!-- Video Container for QR Scanner -->
            <div class="relative bg-black rounded-xl overflow-hidden mb-4" style="min-height: 300px;">
                <video id="qrVideo" playsinline style="width: 100%; height: auto;"></video>
                <canvas id="qrCanvas" style="display: none;"></canvas>
                <div id="qrScannerOverlay" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50">
                    <div class="text-center text-white">
                        <i class="fas fa-spinner fa-spin text-3xl mb-2"></i>
                        <p>Initializing camera...</p>
                    </div>
                </div>
            </div>
            
            <!-- Scanner Status -->
            <div id="qrStatus" class="text-center text-sm text-gray-600 mb-3 hidden">
                <i class="fas fa-info-circle text-blue-500"></i>
                <span>Position QR code in front of camera</span>
            </div>
            
            <!-- Scan Result -->
            <div id="qrResult" class="hidden p-3 rounded-lg mb-3"></div>
            
            <!-- Buttons -->
            <div class="flex gap-3">
                <button id="startScannerBtn" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-xl transition flex items-center justify-center gap-2">
                    <i class="fas fa-play"></i> Start Scanner
                </button>
                <button id="stopScannerBtn" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-xl transition flex items-center justify-center gap-2">
                    <i class="fas fa-stop"></i> Stop
                </button>
            </div>
            
            <div class="mt-4 text-xs text-gray-500 text-center">
                <i class="fas fa-lock"></i> Your camera access is required for attendance verification
            </div>
        </div>
    </div>
</div>

    <footer class="bg-gray-900 text-gray-300 pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-5 md:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div><div class="flex items-center gap-2 text-white text-xl font-bold"><i class="fas fa-laptop-code text-blue-400"></i> KK PADHO INDIA</div><p class="text-sm mt-3">Empowering careers through real-world IT education.</p></div>
            <div><h4 class="font-bold text-white mb-3">Explore</h4><ul class="space-y-2 text-sm"><li><a href="#" class="hover:text-white">All Courses</a></li><li><a href="#" class="hover:text-white">Live Classes</a></li></ul></div>
            <div><h4 class="font-bold text-white mb-3">Support</h4><ul class="space-y-2 text-sm"><li><a href="#" class="hover:text-white">Help Center</a></li><li><a href="#" class="hover:text-white">Privacy Policy</a></li></ul></div>
            <div><h4 class="font-bold text-white mb-3">Get in touch</h4><p class="text-sm"><i class="fas fa-envelope mr-2"></i> hello@kkpadhoindia.com</p><div class="mt-4"><a href="#" class="bg-blue-600 px-4 py-2 rounded-lg text-white text-sm font-medium"><i class="fab fa-whatsapp"></i> Chat</a></div></div>
        </div>
        <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs text-gray-500">© 2025 KK PADHO INDIA — Learn IT Skills. Get Job Ready.</div>
    </footer>
    <a href="#" class="fixed bottom-6 right-6 bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition z-50"><i class="fas fa-arrow-up"></i></a>

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    // DOM elements (keep all your existing DOM element declarations)
    const modal = document.getElementById('authModal');
    const successModal = document.getElementById('successRollModal');
    const qrScannerModal = document.getElementById('qrScannerModal');
    const openButtons = document.querySelectorAll('.openJoinModalBtn');
    const openRegisterBtn = document.getElementById('openRegisterBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const closeSuccessBtn = document.getElementById('closeSuccessModalBtn');
    const closeScannerModalBtn = document.getElementById('closeScannerModalBtn');
    const registerTab = document.getElementById('registerTabBtn');
    const loginTab = document.getElementById('loginTabBtn');
    const registerPanel = document.getElementById('registerFormPanel');
    const loginPanel = document.getElementById('loginFormPanel');
    const startScannerBtn = document.getElementById('startScannerBtn');
    const stopScannerBtn = document.getElementById('stopScannerBtn');
    const qrStatus = document.getElementById('qrStatus');
    const qrResult = document.getElementById('qrResult');
    const qrScannerOverlay = document.getElementById('qrScannerOverlay');
    
    let html5QrCode = null;
    let currentStudent = null;
    
    // Helper: open auth modal
    function openAuthModal() {
        modal.classList.add('active');
        registerTab.classList.add('active');
        loginTab.classList.remove('active');
        registerPanel.classList.remove('hidden');
        loginPanel.classList.add('hidden');
        document.getElementById('regPwdError').classList.add('hidden');
        document.getElementById('loginMessage').classList.add('hidden');
    }

    openButtons.forEach(btn => btn.addEventListener('click', openAuthModal));
    if(openRegisterBtn) openRegisterBtn.addEventListener('click', openAuthModal);
    closeModalBtn.addEventListener('click', () => modal.classList.remove('active'));
    closeSuccessBtn.addEventListener('click', () => {
        successModal.classList.remove('active');
        window.location.href = "#live-classes";
    });
    
    // Close scanner modal and stop camera
    if(closeScannerModalBtn) {
        closeScannerModalBtn.addEventListener('click', () => {
            stopScanner();
            qrScannerModal.classList.remove('active');
        });
    }
    
    // Tabs logic
    registerTab.addEventListener('click', () => {
        registerTab.classList.add('active');
        loginTab.classList.remove('active');
        registerPanel.classList.remove('hidden');
        loginPanel.classList.add('hidden');
        document.getElementById('loginMessage').classList.add('hidden');
    });
    
    loginTab.addEventListener('click', () => {
        loginTab.classList.add('active');
        registerTab.classList.remove('active');
        registerPanel.classList.add('hidden');
        loginPanel.classList.remove('hidden');
        document.getElementById('loginMessage').classList.add('hidden');
    });
    
    // Initialize QR Scanner
    function initQRScanner() {
        html5QrCode = new Html5Qrcode("qrVideo");
    }
    
    // Start QR Scanner
    async function startScanner() {
        if (!html5QrCode) {
            initQRScanner();
        }
        
        qrStatus.classList.remove('hidden');
        qrScannerOverlay.classList.add('hidden');
        startScannerBtn.disabled = true;
        stopScannerBtn.disabled = false;
        
        const qrConfig = {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        };
        
        try {
            await html5QrCode.start(
                { facingMode: "environment" },
                qrConfig,
                onScanSuccess,
                onScanError
            );
        } catch (err) {
            console.error("Failed to start scanner:", err);
            showScannerError("Unable to access camera. Please ensure camera permissions are granted.");
            startScannerBtn.disabled = false;
            stopScannerBtn.disabled = true;
            qrScannerOverlay.classList.remove('hidden');
        }
    }
    
    // Stop QR Scanner
    function stopScanner() {
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.stop().then(() => {
                console.log("Scanner stopped");
                startScannerBtn.disabled = false;
                stopScannerBtn.disabled = true;
                qrStatus.classList.add('hidden');
                qrResult.classList.add('hidden');
                qrScannerOverlay.classList.remove('hidden');
            }).catch(err => {
                console.error("Error stopping scanner:", err);
            });
        }
    }
    
    // Handle successful QR scan
    async function onScanSuccess(decodedText, decodedResult) {
        console.log("QR Code scanned:", decodedText);
        stopScanner();
        
        try {
            const qrData = JSON.parse(decodedText);
            qrResult.classList.remove('hidden');
            qrResult.className = 'p-3 rounded-lg mb-3 bg-green-100 text-green-700';
            qrResult.innerHTML = `
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-xl"></i>
                    <div>
                        <strong class="font-bold">Attendance Marked Successfully!</strong>
                        <p class="text-sm mt-1">Student: ${currentStudent.name}<br>
                        Roll Number: ${currentStudent.roll_number}<br>
                        Session: ${qrData.session || 'Live Class'}<br>
                        Time: ${new Date().toLocaleString()}</p>
                    </div>
                </div>
            `;
            
            await markAttendance(qrData, currentStudent);
            
            setTimeout(() => {
                qrScannerModal.classList.remove('active');
                qrResult.classList.add('hidden');
                showNotification('Attendance marked successfully!', 'success');
            }, 3000);
            
        } catch (error) {
            console.error("Error processing QR data:", error);
            qrResult.classList.remove('hidden');
            qrResult.className = 'p-3 rounded-lg mb-3 bg-red-100 text-red-700';
            qrResult.innerHTML = `
                <div class="flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <strong>Invalid QR Code</strong>
                        <p class="text-sm">Please scan a valid attendance QR code.</p>
                    </div>
                </div>
            `;
            
            setTimeout(() => {
                qrResult.classList.add('hidden');
                startScanner();
            }, 2000);
        }
    }
    
    function onScanError(errorMessage) {
        console.log("Scan error:", errorMessage);
    }
    
    function showScannerError(message) {
        qrResult.classList.remove('hidden');
        qrResult.className = 'p-3 rounded-lg mb-3 bg-red-100 text-red-700';
        qrResult.innerHTML = `
            <div class="flex items-center gap-2">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Scanner Error</strong>
                    <p class="text-sm">${message}</p>
                </div>
            </div>
        `;
        setTimeout(() => {
            qrResult.classList.add('hidden');
        }, 3000);
    }
    
    async function markAttendance(qrData, student) {
        try {
            const response = await fetch('/mark-attendance', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    student_id: student.student_id,
                    roll_number: student.roll_number,
                    session_id: qrData.session_id || null,
                    session_name: qrData.session || 'Live Class',
                    qr_data: qrData
                })
            });
            
            const data = await response.json();
            if (!response.ok) {
                console.error("Failed to mark attendance:", data);
            }
            return data;
        } catch (error) {
            console.error("Error marking attendance:", error);
        }
    }
    
    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `fixed top-20 right-4 z-50 bg-${type === 'success' ? 'green' : 'red'}-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full`;
        notification.innerHTML = `
            <div class="flex items-center gap-2">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
    
    // Register form submission
    document.getElementById('studentRegisterForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const name = document.getElementById('regName').value.trim();
        const email = document.getElementById('regEmail').value.trim();
        const password = document.getElementById('regPassword').value;
        const confirm = document.getElementById('regConfirmPassword').value;
        const state = document.getElementById('regState').value.trim();
        const pwdErrorDiv = document.getElementById('regPwdError');
        const submitBtn = document.getElementById('registerSubmitBtn');
        const loader = submitBtn.querySelector('.loader');
        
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
        
        try {
            const response = await fetch('/register-student', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ name, email, password, state })
            });
            
            const data = await response.json();
            
            if(response.ok && data.success) {
                modal.classList.remove('active');
                document.getElementById('rollNumberDisplay').innerText = data.roll_number;
                successModal.classList.add('active');
                document.getElementById('studentRegisterForm').reset();
            } else {
                pwdErrorDiv.innerText = data.message || 'Registration failed. Please try again.';
                pwdErrorDiv.classList.remove('hidden');
            }
        } catch(error) {
            pwdErrorDiv.innerText = 'Network error. Please try again.';
            pwdErrorDiv.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            loader.style.display = 'none';
        }
    });
    
    // Login form submission
    document.getElementById('studentLoginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const roll = document.getElementById('loginRoll').value.trim();
        const password = document.getElementById('loginPassword').value;
        const loginMsgDiv = document.getElementById('loginMessage');
        const submitBtn = document.getElementById('loginSubmitBtn');
        const loader = submitBtn.querySelector('.loader');
        
        submitBtn.disabled = true;
        loader.style.display = 'inline-block';
        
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
                
                initQRScanner();
                qrScannerModal.classList.add('active');
                document.getElementById('studentLoginForm').reset();
                loginMsgDiv.classList.add('hidden');
                
                setTimeout(() => {
                    startScanner();
                }, 500);
            } else {
                loginMsgDiv.innerText = data.message || "Invalid Roll Number or Password. Please try again.";
                loginMsgDiv.classList.remove('hidden');
            }
        } catch(error) {
            loginMsgDiv.innerText = 'Network error. Please try again.';
            loginMsgDiv.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            loader.style.display = 'none';
        }
    });
    
    // Scanner button handlers
    if(startScannerBtn) {
        startScannerBtn.addEventListener('click', startScanner);
    }
    
    if(stopScannerBtn) {
        stopScannerBtn.addEventListener('click', stopScanner);
    }
    
    // Click outside to close modals
    window.addEventListener('click', (e) => {
        if(e.target === modal) modal.classList.remove('active');
        if(e.target === successModal) successModal.classList.remove('active');
        if(e.target === qrScannerModal) {
            stopScanner();
            qrScannerModal.classList.remove('active');
        }
    });
    
    // Clean up on page unload
    window.addEventListener('beforeunload', () => {
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.stop();
        }
    });

    // Fetch and display courses from database
    async function loadCourses() {
        const loadingDiv = document.getElementById('coursesLoading');
        const coursesGrid = document.getElementById('coursesGrid');
        
        try {
            const response = await fetch('/get-courses', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            
            if (data.success && data.courses.length > 0) {
                loadingDiv.style.display = 'none';
                coursesGrid.style.display = 'grid';
                coursesGrid.innerHTML = '';
                
                data.courses.forEach(course => {
                    const technologies = course.technologies.split(',').map(tech => tech.trim());
                    const techBadges = technologies.map(tech => 
                        `<span class="bg-gray-100 px-2 py-1 rounded text-xs">${escapeHtml(tech)}</span>`
                    ).join('');
                    
                    const iconHtml = course.icon_classes.split(' ').map(icon => 
                        `<i class="${icon}"></i>`
                    ).join(' ');
                    
                    const badgeColorClass = getCourseBadgeColor(course.badge_color);
                    
                    const courseCard = `
                        <div class="course-card bg-white rounded-2xl p-5 shadow-md border border-gray-100 hover:shadow-xl transition-all">
                            <div class="text-3xl mb-3">
                                ${iconHtml}
                            </div>
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-xl font-bold text-gray-800">${escapeHtml(course.course_name)}</h3>
                                ${course.badge_text ? `<span class="text-xs ${badgeColorClass} px-2 py-1 rounded-full">${escapeHtml(course.badge_text)}</span>` : ''}
                            </div>
                            <p class="text-gray-500 text-sm mt-1">${escapeHtml(course.description)}</p>
                            <div class="mt-3 flex flex-wrap gap-1 text-xs text-gray-600">
                                ${techBadges}
                            </div>
                        </div>
                    `;
                    
                    coursesGrid.innerHTML += courseCard;
                });
                
            } else {
                loadingDiv.innerHTML = `
                    <i class="fas fa-info-circle text-4xl text-gray-400"></i>
                    <p class="text-gray-500 mt-3">No courses available at the moment.</p>
                `;
            }
        } catch (error) {
            console.error('Error loading courses:', error);
            loadingDiv.innerHTML = `
                <i class="fas fa-exclamation-circle text-4xl text-red-500"></i>
                <p class="text-gray-500 mt-3">Failed to load courses. Please refresh the page.</p>
            `;
        }
    }

    // Fetch and display classes from database
    async function loadClasses() {
        const loadingDiv = document.getElementById('classesLoading');
        const classesGrid = document.getElementById('classesGrid');
        
        try {
            const response = await fetch('/get-classes', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            
            if (data.success && data.classes && data.classes.length > 0) {
                loadingDiv.style.display = 'none';
                classesGrid.style.display = 'grid';
                classesGrid.innerHTML = '';
                
                data.classes.forEach(classItem => {
                    const classCard = `
                        <div class="class-card bg-white rounded-2xl overflow-hidden shadow-xl border border-gray-200">
                            <div class="bg-${classItem.badge_color}-50 px-5 py-3 border-b">
                                <i class="${classItem.icon_class} text-${classItem.badge_color}-600 mr-2"></i> 
                                <span class="font-semibold">${escapeHtml(classItem.badge_text)}</span>
                            </div>
                            <div class="p-6">
                                <h3 class="text-2xl font-bold text-gray-800">${escapeHtml(classItem.class_name)}</h3>
                                <div class="flex items-center gap-2 text-gray-600 mt-2">
                                    <i class="fas fa-user-tie"></i> 
                                    <span>Instructor: ${escapeHtml(classItem.instructor)}</span>
                                </div>
                                <div class="flex items-center gap-2 text-gray-600 mt-2">
                                    <i class="far fa-clock"></i> 
                                    <span>Time: ${escapeHtml(classItem.time_schedule)} (IST) ${escapeHtml(classItem.days)}</span>
                                </div>
                                <div class="flex items-center gap-2 text-green-600 mt-2">
                                    <i class="fas fa-wifi"></i> 
                                    <span>Mode: Live + Recorded</span>
                                </div>
                                <div class="mt-5 flex justify-between items-center">
                                    <span class="font-bold text-blue-700">${escapeHtml(classItem.seats_status)}</span>
                                    <button class="openJoinModalBtn bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-xl text-sm font-semibold shadow">
                                        <i class="fas fa-video"></i> Join Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    classesGrid.innerHTML += classCard;
                });
                
                // Re-attach event listeners to the new Join Now buttons
                document.querySelectorAll('.openJoinModalBtn').forEach(btn => {
                    btn.removeEventListener('click', openAuthModal);
                    btn.addEventListener('click', openAuthModal);
                });
                
            } else {
                loadingDiv.innerHTML = `
                    <i class="fas fa-info-circle text-4xl text-gray-400"></i>
                    <p class="text-gray-500 mt-3">No live classes available at the moment.</p>
                `;
            }
        } catch (error) {
            console.error('Error loading classes:', error);
            loadingDiv.innerHTML = `
                <i class="fas fa-exclamation-circle text-4xl text-red-500"></i>
                <p class="text-gray-500 mt-3">Failed to load classes. Please refresh the page.</p>
            `;
        }
    }

    // Helper function to escape HTML
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Helper function to get course badge color class
    function getCourseBadgeColor(color) {
        const colorClasses = {
            'orange': 'bg-orange-100 text-orange-700',
            'green': 'bg-green-100 text-green-700',
            'blue': 'bg-blue-100 text-blue-700',
            'purple': 'bg-purple-100 text-purple-700',
            'red': 'bg-red-100 text-red-700',
            'indigo': 'bg-indigo-100 text-indigo-700',
            'pink': 'bg-pink-100 text-pink-700',
            'yellow': 'bg-yellow-100 text-yellow-700',
            'gray': 'bg-gray-100 text-gray-700',
            'teal': 'bg-teal-100 text-teal-700'
        };
        return colorClasses[color] || 'bg-blue-100 text-blue-700';
    }

    // Load both courses and classes when page loads
    document.addEventListener('DOMContentLoaded', function() {
        loadCourses();
        loadClasses();
    });
</script>
</body>
</html>