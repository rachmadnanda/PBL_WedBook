<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>WedBook - @yield('title', 'Dashboard')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* Modern Color Palette - Dark Brown */
        :root {
            --primary-dark: #6B4423;
            --primary: #8B5A2B;
            --primary-light: #A0826D;
            --secondary: #5D4037;
            --accent: #D2691E;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --dark-bg: #0f172a;
            --dark-card: #1e293b;
        }
        
        * {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        .font-serif {
            font-family: 'Georgia', serif;
        }
        
        body {
            background: linear-gradient(135deg, #fefbf0 0%, #faf5ed 100%);
            color: #1a1a1a;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        body.dark-mode {
            background: linear-gradient(135deg, var(--dark-bg) 0%, #111b2d 100%);
            color: #e5e7eb;
        }

        /* Floating Hearts Animation */
        .heart {
            position: fixed;
            font-size: 20px;
            animation: floatHeart 4s ease-in-out forwards;
            z-index: 9999;
            pointer-events: none;
            opacity: 0.6;
        }
        
        @keyframes floatHeart {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* Card Hover Effect */
        .card-premium {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--gray-200);
            background: white;
        }

        body.dark-mode .card-premium {
            background: var(--dark-card);
            border-color: #334155;
        }
        
        .card-premium:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            border-color: var(--primary);
        }

        body.dark-mode .card-premium:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
        }
        
        /* Sidebar Active */
        .sidebar-active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(139, 90, 43, 0.3);
        }
        
        /* Button Gradient */
        .btn-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(139, 90, 43, 0.3);
        }

        /* Explicit Light and Dark Mode Styling */
        body {
            background: linear-gradient(135deg, #fefbf0 0%, #faf5ed 100%);
        }

        body main {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.3) 0%, rgba(255, 255, 255, 0.2) 100%);
        }

        body.dark-mode main {
            background: linear-gradient(135deg, #111b2d 0%, #0f172a 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100" id="app-body">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-72 bg-white shadow-lg border-r border-gray-200 relative z-10 flex flex-col transition-colors dark:bg-gray-900 dark:border-gray-800" id="sidebar">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200 bg-gradient-to-br from-amber-50 to-orange-50 dark:bg-gray-800 dark:border-gray-700">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-600 to-amber-800 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-ring text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold bg-gradient-to-r from-amber-700 to-amber-900 bg-clip-text text-transparent">WedBook</h1>
                        <p class="text-xs text-gray-600 dark:text-gray-400 font-medium">Event Management</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all group {{ request()->routeIs('dashboard') ? 'sidebar-active text-white dark:text-white' : '' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>
                <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all {{ request()->routeIs('events.*') ? 'sidebar-active text-white dark:text-white' : '' }}">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span class="font-medium text-sm">Events</span>
                </a>
                <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all {{ request()->routeIs('guests.*') ? 'sidebar-active text-white dark:text-white' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium text-sm">Guests</span>
                </a>
            </nav>

            <!-- Dark Mode Toggle -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                <button onclick="toggleDarkMode()" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-lg bg-gradient-to-r from-amber-50 to-orange-50 dark:from-gray-800 dark:to-gray-700 hover:shadow-md transition-all text-sm font-medium text-gray-700 dark:text-gray-300">
                    <i class="fas fa-moon dark:hidden"></i>
                    <i class="fas fa-sun hidden dark:inline"></i>
                    <span id="theme-text">Dark Mode</span>
                </button>
            </div>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-900/20 hover:text-red-600 dark:hover:text-red-400 transition-all w-full text-sm font-medium">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gradient-to-br from-white/30 to-white/20 transition-colors" id="main-content">
            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-gradient-to-r from-emerald-50 to-green-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-lg shadow-sm" data-aos="fade-down">
                        <i class="fas fa-check-circle mr-2 font-semibold"></i> {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm" data-aos="fade-down">
                        <i class="fas fa-exclamation-circle mr-2 font-semibold"></i> {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Dark Mode Toggle Script -->
    <script>
        // Initialize dark mode from localStorage
        function initDarkMode() {
            const isDark = localStorage.getItem('dark-mode') === 'true';
            
            if (isDark) {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark-mode');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark-mode');
            }
            
            updateThemeText();
        }

        function toggleDarkMode() {
            const isDark = localStorage.getItem('dark-mode') === 'true';
            const newState = !isDark;
            
            localStorage.setItem('dark-mode', newState);
            
            if (newState) {
                document.documentElement.classList.add('dark');
                document.body.classList.add('dark-mode');
            } else {
                document.documentElement.classList.remove('dark');
                document.body.classList.remove('dark-mode');
            }
            
            updateThemeText();
        }

        function updateThemeText() {
            const isDark = localStorage.getItem('dark-mode') === 'true';
            const themeText = document.getElementById('theme-text');
            if (themeText) {
                themeText.textContent = isDark ? 'Light Mode' : 'Dark Mode';
            }
        }

        // Initialize on page load
        window.addEventListener('DOMContentLoaded', initDarkMode);
        initDarkMode();
    </script>

    <!-- Floating Hearts Animation Script -->
    <script>
        function createHeart() {
            const heart = document.createElement('div');
            heart.innerHTML = ['❤️', '💖', '💗', '💕', '🌸', '🌹'][Math.floor(Math.random() * 6)];
            heart.classList.add('heart');
            heart.style.left = Math.random() * 100 + 'vw';
            heart.style.animationDuration = Math.random() * 3 + 3 + 's';
            heart.style.fontSize = Math.random() * 20 + 15 + 'px';
            heart.style.opacity = Math.random() * 0.5 + 0.3;
            document.body.appendChild(heart);
            
            setTimeout(() => {
                heart.remove();
            }, 4000);
        }
        
        setInterval(createHeart, 800);
    </script>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ 
            duration: 800, 
            once: true,
            offset: 50
        });
    </script>
    @stack('scripts')
</body>
</html>