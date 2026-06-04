<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Evently - @yield('title', 'Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-500: #8b5a2b;
            --primary-600: #7a4f25;
            --primary-700: #663f1d;
            --surface-light: #f7f3ec;
            --surface-light-alt: #efe6d9;
            --card-light: #ffffff;
            --text-light: #1f2937;
            --border-light: #e5ded2;
        }

        * {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        body {
            background: linear-gradient(140deg, var(--surface-light) 0%, var(--surface-light-alt) 100%);
            color: var(--text-light);
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        h1, h2, h3, h4, h5, h6, .serif-font {
            font-family: 'Merriweather', serif;
            font-weight: 700;
        }

        .app-main {
            background: linear-gradient(140deg, rgba(255, 255, 255, 0.48) 0%, rgba(255, 255, 255, 0.28) 100%);
        }

        .card-premium {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--border-light);
            background: var(--card-light);
        }

        .card-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 22px -12px rgba(15, 23, 42, 0.45);
            border-color: var(--primary-500);
        }

        #sidebar {
            background: #ffffff;
            border-color: #e5e7eb;
        }

        #sidebar .sidebar-logo {
            background: linear-gradient(135deg, #fffbeb 0%, #fff7ed 100%);
            border-color: #e5e7eb;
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
        <aside class="w-72 shadow-lg border-r border-gray-200 relative z-10 flex flex-col" id="sidebar">
            <div class="sidebar-logo p-6 border-b border-gray-200 bg-gradient-to-br from-amber-50 to-orange-50">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-600 to-amber-800 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-ring text-white text-lg"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold bg-gradient-to-r from-amber-700 to-amber-900 bg-clip-text text-transparent">Evently</h1>
                        <p class="text-xs text-gray-600 font-medium">Event Management</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                {{-- All users can access dashboard --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all group {{ request()->routeIs('dashboard') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-chart-line w-5"></i>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                {{-- Admin menu --}}
                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'super_admin')
                <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all {{ request()->routeIs('events.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span class="font-medium text-sm">Events</span>
                </a>
                <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all {{ request()->routeIs('guests.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium text-sm">Guests</span>
                </a>
                <a href="{{ route('invitation-templates.home') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all {{ request()->routeIs('invitation-templates.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-envelope-open-text w-5"></i>
                    <span class="font-medium text-sm">Invitation Templates</span>
                </a>
                <a href="{{ route('admin.scanners.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all {{ request()->routeIs('admin.scanners.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-barcode w-5"></i>
                    <span class="font-medium text-sm">Scanners</span>
                </a>
                @endif

                {{-- Scanner menu --}}
                @if(Auth::user()->role === 'scanner')
                <a href="{{ route('scanner.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all {{ request()->routeIs('scanner.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-qrcode w-5"></i>
                    <span class="font-medium text-sm">QR Scanner</span>
                </a>
                @endif

                {{-- Settings for all users --}}
                <a href="{{ route('settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition-all {{ request()->routeIs('settings') || request()->routeIs('profile.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-gear w-5"></i>
                    <span class="font-medium text-sm">Settings</span>
                </a>
            </nav>

            <div class="p-4 border-t border-gray-200">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-unified flex items-center justify-center gap-3 px-4 py-3 rounded-lg w-full text-sm font-medium">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="app-main flex-1 overflow-y-auto">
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
        window.addEventListener('DOMContentLoaded', function () {
            localStorage.setItem('dark-mode', 'false');
            document.documentElement.classList.remove('dark');
        });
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
