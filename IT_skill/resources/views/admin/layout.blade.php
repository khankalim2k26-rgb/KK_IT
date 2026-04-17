<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - KK PADHO INDIA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        /* Sidebar styles */
        .sidebar-item {
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
        }
        
        .sidebar-item:hover {
            background: #1e40af;
            transform: translateX(5px);
        }
        
        .sidebar-item.active {
            background: #1e40af;
            border-left: 4px solid #60a5fa;
        }
        
        .card-hover:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); 
        }
        
        /* Notification Dropdown */
        .notification-dropdown {
            position: absolute;
            top: 60px;
            right: 20px;
            width: 320px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            z-index: 100;
            display: none;
            overflow: hidden;
        }
        
        .notification-dropdown.show {
            display: block;
            animation: fadeIn 0.2s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .notification-item {
            padding: 12px 16px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .notification-item:hover {
            background: #f8fafc;
        }
        
        .notification-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Mobile responsive styles */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
                z-index: 1000;
                width: 280px;
                height: 100vh;
                overflow-y: auto;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                width: 100%;
                margin-left: 0 !important;
            }
            
            .mobile-menu-btn {
                display: flex !important;
            }
            
            .sidebar-backdrop {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            
            .sidebar-backdrop.show {
                display: block;
            }
            
            .notification-dropdown {
                width: 280px;
                right: 10px;
            }
        }
        
        @media (min-width: 769px) {
            .mobile-menu-btn {
                display: none !important;
            }
            
            .sidebar {
                position: relative;
                transform: translateX(0) !important;
                width: 264px;
            }
            
            .sidebar-backdrop {
                display: none !important;
            }
        }
        
        .mobile-menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-btn:hover {
            background: #f3f4f6;
        }
        
        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: #1e3a8a;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: #60a5fa;
            border-radius: 5px;
        }
        
        /* Table responsive styles */
        @media (max-width: 640px) {
            .responsive-table thead {
                display: none;
            }
            
            .responsive-table tbody tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.5rem;
                padding: 1rem;
                background: white;
            }
            
            .responsive-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.5rem 0;
                border-bottom: 1px solid #e5e7eb;
            }
            
            .responsive-table tbody td:last-child {
                border-bottom: none;
            }
            
            .responsive-table tbody td::before {
                content: attr(data-label);
                font-weight: 600;
                width: 40%;
                color: #4b5563;
            }
        }
        
        /* Bell icon badge */
        .bell-icon {
            position: relative;
            cursor: pointer;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -8px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
            min-width: 18px;
            text-align: center;
        }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-100">
    <!-- Sidebar Backdrop for mobile -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="closeSidebar()"></div>
    
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar bg-blue-900 text-white shadow-xl">
            <div class="p-6 border-b border-blue-800">
                <div class="flex items-center gap-3">
                    <i class="fas fa-laptop-code text-2xl"></i>
                    <span class="font-bold text-xl">KK PADHO</span>
                </div>
                <p class="text-xs text-blue-300 mt-2">Admin Panel</p>
            </div>
            <nav class="mt-6 pb-20">
                <a href="/admin/dashboard" class="sidebar-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/admin/courses" class="sidebar-item {{ Request::is('admin/courses') ? 'active' : '' }}">
                    <i class="fas fa-book w-5"></i>
                    <span>Manage Courses</span>
                </a>
                <a href="/admin/classes" class="sidebar-item {{ Request::is('admin/classes') ? 'active' : '' }}">
                    <i class="fas fa-video w-5"></i>
                    <span>Manage Live Classes</span>
                </a>
                <a href="/admin/students" class="sidebar-item {{ Request::is('admin/students') ? 'active' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span>Manage Students</span>
                </a>
                <a href="/admin/trainers" class="sidebar-item {{ Request::is('admin/trainers') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-user w-5"></i>
                    <span>Trainer Management</span>
                </a>
                <a href="/admin/attendance" class="sidebar-item {{ Request::is('admin/attendance') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span>Attendance System</span>
                </a>
                <a href="/admin/logout" class="sidebar-item mt-10 hover:bg-red-600" style="margin-top: 60px;">
                    <i class="fas fa-sign-out-alt w-5"></i>
                    <span>Logout</span>
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="main-content flex-1">
            <!-- Header -->
            <div class="bg-white shadow-sm px-4 sm:px-8 py-4 flex justify-between items-center sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button id="mobileMenuBtn" class="mobile-menu-btn" onclick="toggleSidebar()">
                        <i class="fas fa-bars text-xl text-gray-600"></i>
                    </button>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">@yield('header_title')</h1>
                </div>
                <div class="flex items-center gap-4">
                    <!-- Bell Icon with Notifications -->
                    <div class="bell-icon" onclick="toggleNotification()">
                        <i class="fas fa-bell text-xl text-gray-600 hover:text-blue-600 transition"></i>
                        <span class="notification-badge">3</span>
                    </div>
                    
                    <!-- Admin User -->
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-circle text-blue-600 text-xl"></i>
                        </div>
                        <span class="text-gray-700 hidden sm:inline font-medium">{{ Session::get('admin_name') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Notification Dropdown -->
            <div id="notificationDropdown" class="notification-dropdown">
                <div class="bg-blue-600 text-white px-4 py-3 font-semibold">
                    <i class="fas fa-bell mr-2"></i> Notifications
                </div>
                <div class="max-h-96 overflow-y-auto">
                    <div class="notification-item" onclick="handleNotification('email')">
                        <div class="flex items-center gap-3">
                            <div class="notification-icon bg-blue-100">
                                <i class="fas fa-envelope text-blue-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">New Email</p>
                                <p class="text-xs text-gray-500">You have 5 unread messages</p>
                            </div>
                        </div>
                    </div>
                    <div class="notification-item" onclick="handleNotification('sms')">
                        <div class="flex items-center gap-3">
                            <div class="notification-icon bg-green-100">
                                <i class="fas fa-sms text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">New SMS</p>
                                <p class="text-xs text-gray-500">2 new text messages</p>
                            </div>
                        </div>
                    </div>
                    <div class="notification-item" onclick="handleNotification('whatsapp')">
                        <div class="flex items-center gap-3">
                            <div class="notification-icon bg-green-100">
                                <i class="fab fa-whatsapp text-green-600"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800">WhatsApp Message</p>
                                <p class="text-xs text-gray-500">3 unread WhatsApp messages</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-4 py-2 text-center">
                    <a href="#" class="text-xs text-blue-600 hover:text-blue-800">View All Notifications</a>
                </div>
            </div>
            
            <!-- Page Content -->
            <div class="p-4 sm:p-6 lg:p-8">
                @yield('content')
            </div>
        </div>
    </div>
    
    <script>
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            backdrop.classList.toggle('show');
            document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
        }
        
        function closeSidebar() {
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
            document.body.style.overflow = '';
        }
        
        // Notification functions
        function toggleNotification() {
            const dropdown = document.getElementById('notificationDropdown');
            dropdown.classList.toggle('show');
        }
        
        function handleNotification(type) {
            let message = '';
            switch(type) {
                case 'email':
                    message = 'Opening Email...';
                    break;
                case 'sms':
                    message = 'Opening SMS...';
                    break;
                case 'whatsapp':
                    message = 'Opening WhatsApp...';
                    break;
            }
            alert(message);
            document.getElementById('notificationDropdown').classList.remove('show');
        }
        
        // Close notification dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('notificationDropdown');
            const bellIcon = document.querySelector('.bell-icon');
            if (dropdown && bellIcon && !bellIcon.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });
        
        // Close sidebar when clicking on a link in mobile
        document.querySelectorAll('.sidebar-item').forEach(link => {
            link.addEventListener('click', (e) => {
                if (window.innerWidth <= 768 && !e.target.closest('.sidebar-item').getAttribute('href')?.includes('logout')) {
                    setTimeout(() => {
                        closeSidebar();
                    }, 150);
                }
            });
        });
        
        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            }, 250);
        });
        
        // Prevent body scroll when sidebar is open on mobile
        document.addEventListener('touchmove', function(e) {
            if (sidebar.classList.contains('open') && window.innerWidth <= 768) {
                e.preventDefault();
            }
        }, { passive: false });
    </script>
    @yield('scripts')
</body>
</html>