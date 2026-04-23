<nav class="sticky top-0 z-50 bg-stone-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="#" class="block">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Evently" class="h-16 sm:h-20 w-auto object-contain">
                </a>
                
                <div class="hidden md:flex items-center gap-2 lg:gap-3 ml-4">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Beranda
                    </x-nav-link>

                    <x-nav-link href="#benefit">
                        Benefit dan Layanan
                    </x-nav-link>

                    <x-nav-link href="#portofolio">
                        Galeri
                    </x-nav-link>

                    <x-nav-link href="#paket-harga">
                        Paket Harga
                    </x-nav-link>

                    <x-nav-link href="#panduan">
                        Panduan Pengguna
                    </x-nav-link>
                </div>
            </div>
            
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="{{ route('login') }}" class="px-4 sm:px-6 py-2 bg-stone-600 text-white rounded-full text-xs sm:text-sm font-normal hover:bg-stone-700 transition-colors">
                    Masuk
                </a>
                <button class="p-2 text-stone-700 hover:bg-stone-100 rounded-lg transition-colors">
                    <svg class="w-4 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H9.5C4.253 1.5 0 5.753 0 11s4.253 9.5 9.5 9.5h1c5.247 0 9.5-4.253 9.5-9.5S15.747 1.5 10.5 1.5Z" />
                    </svg>
                </button>
                <button class="w-8 h-8 bg-stone-300 rounded-full hidden sm:block"></button>
            </div>
        </div>
    </div>
</nav>