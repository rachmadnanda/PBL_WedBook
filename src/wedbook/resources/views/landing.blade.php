@extends('layouts.guest')

@section('title', 'WedBook - Sistem Manajemen Event dengan QR Code')

@section('content')
<style>
    :root {
        --primary-500: #8b5a2b;
        --primary-600: #7a4f25;
        --primary-700: #663f1d;
        --primary-400: #a8743f;
        --accent: #7c3aed;
    }

    .hero-gradient {
        background: linear-gradient(135deg, #ffffff 0%, #f7f3ec 100%);
    }

    .section-gradient {
        background: linear-gradient(180deg, #ffffff 0%, #f9f7f4 100%);
    }

    .cta-gradient {
        background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
    }

    .feature-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e5e7eb;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary-500), #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .navbar-brand {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary-500), #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .btn-login {
        background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -10px rgba(139, 90, 43, 0.4);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(139, 90, 43, 0.1), rgba(124, 58, 237, 0.1));
        border-radius: 12px;
        font-size: 1.5rem;
        color: var(--primary-500);
    }

    .tab-button {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .tab-button.active {
        color: var(--primary-500);
        border-bottom: 3px solid var(--primary-500);
    }
</style>

<!-- Navbar -->
<nav class="sticky top-0 z-50 bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <div class="navbar-brand">
                    <i class="fas fa-ring mr-2"></i>WedBook
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="#fitur" class="text-gray-700 hover:text-[#8b5a2b] transition">Fitur</a>
                <a href="#tentang" class="text-gray-700 hover:text-[#8b5a2b] transition">Tentang</a>
                <a href="#stats" class="text-gray-700 hover:text-[#8b5a2b] transition">Statistik</a>
            </div>
            <div class="flex items-center space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-[#8b5a2b]">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-[#8b5a2b] transition">Masuk</a>
                        <a href="{{ route('login') }}" class="btn-login text-white px-6 py-2 rounded-lg font-medium hover:opacity-90">
                            Login
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-gradient py-20 md:py-32 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-up">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight mb-6">
                    Revolusi Buku Tamu Digital dengan QR Code
                </h1>
                <p class="text-lg text-gray-700 mb-8 leading-relaxed">
                    WedBook adalah solusi modern untuk manajemen acara Anda. Kelola tamu dengan mudah, check-in menggunakan QR Code, dan pantau acara secara real-time.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('login') }}" class="btn-login text-white px-8 py-3 rounded-lg font-semibold hover:opacity-90 shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Mulai Login
                    </a>
                    <button class="px-8 py-3 rounded-lg font-semibold border-2 border-gray-300 text-gray-700 hover:border-[#8b5a2b] transition">
                        <i class="fas fa-play-circle mr-2"></i>Lihat Demo
                    </button>
                </div>
            </div>
            <div data-aos="fade-left" class="relative">
                <div class="bg-gradient-to-br from-[#8b5a2b] to-[#7c3aed] rounded-2xl p-8 shadow-2xl">
                    <div class="bg-white rounded-xl p-6 mb-4">
                        <div class="bg-gray-200 rounded-lg h-40 flex items-center justify-center">
                            <i class="fas fa-qrcode text-6xl text-gray-400"></i>
                        </div>
                    </div>
                    <p class="text-white text-center font-semibold">Scan QR Code untuk Check-in</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur Unggulan -->
<section id="fitur" class="section-gradient py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
            <p class="text-lg text-gray-700 max-w-2xl mx-auto">
                Semua yang Anda butuhkan untuk mengelola acara dengan sempurna
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($features as $feature)
                <div class="feature-card bg-white rounded-xl p-6 shadow-md" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="feature-icon mb-4">
                        <i class="{{ $feature['icon'] }}"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-3">{{ $feature['title'] }}</h3>
                    <p class="text-gray-600">{{ $feature['description'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Check-in Feature -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right">
                <div class="bg-[#2d3e50] rounded-xl p-8 shadow-lg">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-[#7c3aed] rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <span class="text-white">Sistem Check-in QR Code</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-[#7c3aed] rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="text-white">Kelola Ribuan Tamu</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-[#7c3aed] rounded-full flex items-center justify-center text-white">
                                <i class="fas fa-file-export"></i>
                            </div>
                            <span class="text-white">Export Laporan Lengkap</span>
                        </div>
                    </div>
                </div>
            </div>
            <div data-aos="fade-left">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Fitur Check-in yang Canggih</h2>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Sistem check-in kami menggunakan teknologi QR Code terkini untuk memberikan pengalaman yang seamless dan efisien.
                </p>
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <span class="text-[#8b5a2b] font-bold">✓</span>
                        <span class="text-gray-700">Check-in Instan</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-[#8b5a2b] font-bold">✓</span>
                        <span class="text-gray-700">Tracking Real-time</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="text-[#8b5a2b] font-bold">✓</span>
                        <span class="text-gray-700">Laporan Otomatis</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistik -->
<section id="stats" class="section-gradient py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Statistik Kami</h2>
            <p class="text-lg text-gray-700">Kepercayaan dari ribuan penyelenggara acara</p>
        </div>

        <div class="grid md:grid-cols-4 gap-8">
            @foreach($stats as $stat)
                <div class="stat-item" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="stat-number mb-2">{{ $stat['number'] }}</div>
                    <p class="text-gray-700">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="cta-gradient rounded-2xl p-12 text-center shadow-lg" data-aos="zoom-in">
            <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Modernisasi Event Anda?</h2>
            <p class="text-lg text-purple-100 mb-8 max-w-2xl mx-auto">
                Bergabunglah dengan ribuan penyelenggara acara yang telah mempercayai WedBook untuk mengelola event mereka.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('login') }}" class="bg-white text-[#7c3aed] px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang
                </a>
                <button class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-[#7c3aed] transition">
                    Hubungi Kami
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8 mb-8">
            <div>
                <h3 class="text-white font-bold mb-4">WedBook</h3>
                <p class="text-sm">Solusi modern untuk manajemen event Anda.</p>
            </div>
            <div>
                <h3 class="text-white font-bold mb-4">Produk</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Fitur</a></li>
                    <li><a href="#" class="hover:text-white transition">Harga</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold mb-4">Perusahaan</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Tentang</a></li>
                    <li><a href="#" class="hover:text-white transition">Blog</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold mb-4">Legal</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition">Privacy</a></li>
                    <li><a href="#" class="hover:text-white transition">Terms</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 pt-8 text-center text-sm">
            <p>&copy; 2024 WedBook. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- AOS Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>
@endsection
