<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>WedBook - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
        :root {
            --primary-500: #8b5a2b;
            --primary-600: #7a4f25;
            --primary-700: #663f1d;
            --surface-light: #f7f3ec;
            --surface-light-alt: #efe6d9;
            --surface-dark: #10151e;
            --surface-dark-alt: #182131;
            --card-light: #ffffff;
            --card-dark: #1f2937;
            --text-light: #1f2937;
            --text-dark: #e5e7eb;
            --border-light: #e5ded2;
            --border-dark: #334155;
        }

        * {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        .font-serif {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        body {
            background: linear-gradient(140deg, var(--surface-light) 0%, var(--surface-light-alt) 100%);
            color: var(--text-light);
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        html.dark body {
            background: linear-gradient(140deg, var(--surface-dark) 0%, var(--surface-dark-alt) 100%);
            color: var(--text-dark);
        }

        .app-main {
            background: linear-gradient(140deg, rgba(255, 255, 255, 0.48) 0%, rgba(255, 255, 255, 0.28) 100%);
        }

        html.dark .app-main {
            background: linear-gradient(140deg, rgba(24, 33, 49, 0.75) 0%, rgba(16, 21, 30, 0.9) 100%);
        }

        .card-premium {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--border-light);
            background: var(--card-light);
        }

        html.dark .card-premium {
            background: var(--card-dark);
            border-color: var(--border-dark);
        }

        .card-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 22px -12px rgba(15, 23, 42, 0.45);
            border-color: var(--primary-500);
        }

        .sidebar-active {
            background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%);
            color: white;
            box-shadow: 0 8px 16px -10px rgba(122, 79, 37, 0.6);
        }

        .btn-unified {
            background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%);
            color: #ffffff;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .btn-unified:hover {
            background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-700) 100%);
        }

        .btn-unified:focus-visible {
            outline: 2px solid rgba(139, 90, 43, 0.35);
            outline-offset: 2px;
        }

        /* Normalize legacy colored button classes into one unified tone */
        a[class*="bg-blue-"][class*="text-white"],
        a[class*="bg-green-"][class*="text-white"],
        a[class*="bg-red-"][class*="text-white"],
        button[class*="bg-blue-"][class*="text-white"],
        button[class*="bg-green-"][class*="text-white"],
        button[class*="bg-red-"][class*="text-white"],
        input[type="submit"][class*="bg-blue-"][class*="text-white"],
        input[type="submit"][class*="bg-green-"][class*="text-white"],
        input[type="submit"][class*="bg-red-"][class*="text-white"] {
            background-color: var(--primary-500) !important;
            border-color: transparent !important;
        }

        a[class*="bg-blue-"][class*="text-white"]:hover,
        a[class*="bg-green-"][class*="text-white"]:hover,
        a[class*="bg-red-"][class*="text-white"]:hover,
        button[class*="bg-blue-"][class*="text-white"]:hover,
        button[class*="bg-green-"][class*="text-white"]:hover,
        button[class*="bg-red-"][class*="text-white"]:hover,
        input[type="submit"][class*="bg-blue-"][class*="text-white"]:hover,
        input[type="submit"][class*="bg-green-"][class*="text-white"]:hover,
        input[type="submit"][class*="bg-red-"][class*="text-white"]:hover {
            background-color: var(--primary-600) !important;
        }
    </style>
</head>
<body id="app-body">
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
                <a href="{{ route('invitation-templates.home') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all {{ request()->routeIs('invitation-templates.*') ? 'sidebar-active text-white dark:text-white' : '' }}">
                    <i class="fas fa-envelope-open-text w-5"></i>
                    <span class="font-medium text-sm">Invitation Templates</span>
                </a>
                <a href="{{ route('settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-all {{ request()->routeIs('settings') || request()->routeIs('profile.*') ? 'sidebar-active text-white dark:text-white' : '' }}">
                    <i class="fas fa-gear w-5"></i>
                    <span class="font-medium text-sm">Settings</span>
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
                    <button type="submit" class="btn-unified flex items-center justify-center gap-3 px-4 py-3 rounded-lg w-full text-sm font-medium">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="app-main flex-1 overflow-y-auto transition-colors" id="main-content">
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

    <script>
        function initDarkMode() {
            const isDark = localStorage.getItem('dark-mode') === 'true';
            document.documentElement.classList.toggle('dark', isDark);
            updateThemeText(isDark);
        }

        function toggleDarkMode() {
            const newState = !(localStorage.getItem('dark-mode') === 'true');
            localStorage.setItem('dark-mode', newState);
            document.documentElement.classList.toggle('dark', newState);
            updateThemeText(newState);
        }

        function updateThemeText(isDark) {
            const themeText = document.getElementById('theme-text');
            if (themeText) {
                themeText.textContent = isDark ? 'Light Mode' : 'Dark Mode';
            }
        }

        window.addEventListener('DOMContentLoaded', initDarkMode);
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
