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
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        /* Custom Colors */
        :root {
            --brown-dark: #3c2a1f;
            --brown-medium: #5c3e2a;
            --brown-light: #d4b88c;
            --cream: #faf7f2;
            --cream-dark: #e8e0d5;
            --gold: #c4a26a;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        
        /* Floating Hearts Animation */
        .heart {
            position: fixed;
            font-size: 20px;
            color: #d4b88c;
            animation: floatHeart 4s ease-in-out infinite;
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
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid var(--cream-dark);
        }
        
        .card-premium:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -12px rgba(60, 42, 31, 0.2);
            border-color: var(--brown-light);
        }
        
        /* Sidebar Active */
        .sidebar-active {
            background: linear-gradient(135deg, var(--brown-light) 0%, var(--gold) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(196, 162, 106, 0.3);
        }
        
        /* Button Gradient */
        .btn-gradient {
            background: linear-gradient(135deg, var(--brown-light) 0%, var(--gold) 100%);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(196, 162, 106, 0.4);
        }
        
        /* Stat Card Icon */
        .stat-icon {
            background: linear-gradient(135deg, rgba(212, 184, 140, 0.15) 0%, rgba(196, 162, 106, 0.1) 100%);
        }
        
        /* Gold Border Accent */
        .gold-border {
            position: relative;
        }
        
        .gold-border::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--brown-light), var(--gold));
            border-radius: 3px;
        }
    </style>
</head>
<body class="bg-[#faf7f2]">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-80 bg-white shadow-2xl border-r border-[#e8e0d5] relative z-10">
            <div class="p-8 border-b border-[#e8e0d5]">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-ring text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-serif font-bold text-[#3c2a1f]">WedBook</h1>
                        <p class="text-xs text-[#8b7355] tracking-wide">Guest Management System</p>
                    </div>
                </div>
            </div>
            
            <nav class="p-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5c3e2a] hover:bg-[#f5f0e8] transition-all {{ request()->routeIs('dashboard') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5c3e2a] hover:bg-[#f5f0e8] transition-all {{ request()->routeIs('events.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-ring w-5"></i>
                    <span class="font-medium">Events</span>
                </a>
                <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5c3e2a] hover:bg-[#f5f0e8] transition-all {{ request()->routeIs('guests.*') ? 'sidebar-active text-white' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium">Guests</span>
                </a>
                <a href="{{ route('scanner.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5c3e2a] hover:bg-[#f5f0e8] transition-all">
                    <i class="fas fa-qrcode w-5"></i>
                    <span class="font-medium">Scanner</span>
                </a>
                <div class="pt-4 mt-4 border-t border-[#e8e0d5]">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-4 py-3 rounded-xl text-[#5c3e2a] hover:bg-[#f5f0e8] transition-all w-full">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span class="font-medium">Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gradient-to-b from-[#faf7f2] to-white">
            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl shadow-sm" data-aos="fade-down">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-xl shadow-sm" data-aos="fade-down">
                        <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>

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