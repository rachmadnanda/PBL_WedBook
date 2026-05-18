@extends('layouts.main')

@section('title', 'Galeri Portofolio - Evently')

@section('content')
    <!-- Hero Section -->
    <section class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-stone-50">
        <div class="max-w-7xl mx-auto text-center">
            <div class="inline-block px-4 py-1.5 bg-[#D4AF37]/10 rounded-full mb-6">
                <span class="text-stone-600 text-xs font-normal uppercase tracking-wider">Koleksi Lengkap</span>
            </div>
            <h1 class="serif-font text-4xl sm:text-5xl lg:text-6xl font-normal leading-tight text-stone-900 mb-4 sm:mb-6">
                Galeri Portofolio Kami
            </h1>
            <p class="text-stone-700 text-base sm:text-lg max-w-2xl mx-auto">
                Jelajahi koleksi lengkap acara yang telah kami selenggarakan dengan presisi, keanggunan, dan perhatian terhadap detail.
            </p>
        </div>
    </section>

    <!-- Filter & View Options -->
    <section class="px-4 sm:px-6 lg:px-8 py-8 sm:py-10 bg-white border-b border-stone-200">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-6">
                <div class="flex flex-wrap gap-2">
                    <button data-filter="all" class="px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-900 text-stone-900 hover:bg-stone-900 hover:text-white transition-all active:scale-95 filter-btn active">
                        Semua
                    </button>
                    <button data-filter="wedding" class="px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-400 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95 filter-btn">
                        Pernikahan
                    </button>
                    <button data-filter="prewedding" class="px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-400 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95 filter-btn">
                        Pre-Wedding
                    </button>
                    <button data-filter="graduation" class="px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-400 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95 filter-btn">
                        Wisuda
                    </button>
                    <button data-filter="corporate" class="px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-400 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95 filter-btn">
                        Korporat
                    </button>
                    <button data-filter="social" class="px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-400 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95 filter-btn">
                        Sosial
                    </button>
                </div>
                
                <div class="flex gap-2 items-center">
                    <span class="text-stone-600 text-sm">Total: <strong class="text-stone-900" id="portfolio-count">12</strong> Acara</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid Section -->
    <section class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-stone-100">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8" id="portfolio-grid">
                <!-- Portfolio Items akan di-generate oleh JavaScript -->
            </div>
        </div>
    </section>

    <!-- Pagination -->
    <section class="px-4 sm:px-6 lg:px-8 py-8 sm:py-12 bg-stone-100">
        <div class="max-w-7xl mx-auto text-center">
            <div class="flex justify-center gap-2 items-center flex-wrap">
                <button class="px-4 py-2 text-sm font-medium text-stone-600 border border-stone-300 rounded-lg hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                    ← Sebelumnya
                </button>
                <div class="flex gap-1">
                    <button class="w-10 h-10 flex items-center justify-center text-sm font-medium rounded-lg bg-stone-900 text-white hover:bg-stone-800 transition-all active:scale-95">
                        1
                    </button>
                    <button class="w-10 h-10 flex items-center justify-center text-sm font-medium text-stone-600 border border-stone-300 rounded-lg hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                        2
                    </button>
                    <button class="w-10 h-10 flex items-center justify-center text-sm font-medium text-stone-600 border border-stone-300 rounded-lg hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                        3
                    </button>
                </div>
                <button class="px-4 py-2 text-sm font-medium text-stone-600 border border-stone-300 rounded-lg hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                    Selanjutnya →
                </button>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900 mb-4 sm:mb-6">
                Tertarik dengan Layanan Kami?
            </h2>
            <p class="text-stone-700 text-base sm:text-lg mb-8 sm:mb-10">
                Mari wujudkan acara impian Anda dengan tim profesional Evently. Hubungi kami sekarang untuk konsultasi gratis.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 sm:gap-6 justify-center">
                <button class="px-8 py-4 bg-[#D4AF37] hover:bg-[#b5952f] text-white rounded-xl border-2 border-stone-600 font-medium text-sm shadow-lg shadow-[#D4AF37]/30 transition-all active:scale-95">
                    Hubungi Kami Sekarang
                </button>
                <a href="{{ route('landing') }}" class="px-8 py-4 border-2 border-stone-800 text-stone-800 hover:bg-stone-800 hover:text-white rounded-xl font-medium text-sm transition-all active:scale-95 inline-flex items-center justify-center">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

    @push('scripts')
    <script>
        // Mock Data dari "Database" - Simulasi pengambilan data dari database
        const portfolioData = [
            {
                id: 1,
                title: 'Daud & Rosa di Latar Ijen',
                category: 'wedding',
                categoryLabel: 'Pernikahan',
                image: 'https://images.unsplash.com/photo-1519741497674-611481863552?w=500&h=400&fit=crop',
                description: 'Upacara pernikahan impian dengan konsep outdoor yang natural dan elegan.',
                details: 'Tanggal: 15 April 2024 | Tamu: 250 orang | Durasi: 6 jam',
                highlights: ['Konsep Natural', 'Venue Outdoor', 'Live Music', 'Photo Booth']
            },
            {
                id: 2,
                title: 'Rachmad & Adeline di TNBTS',
                category: 'prewedding',
                categoryLabel: 'Pre-Wedding',
                image: 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=500&h=400&fit=crop',
                description: 'Sesi pre-wedding yang candid dan penuh momen berharga di alam terbuka.',
                details: 'Tanggal: 8 Maret 2024 | Durasi: 4 jam | Tim Fotografer: 3 orang',
                highlights: ['Candid Shots', 'Drone Photography', 'Lokasi Alam', 'Video Cinematic']
            },
            {
                id: 3,
                title: 'Kelulusan Beckham Putra 2026',
                category: 'graduation',
                categoryLabel: 'Wisuda',
                image: 'https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=500&h=400&fit=crop',
                description: 'Perayaan wisuda yang meriah dengan konsep modern dan penuh kenangan.',
                details: 'Tanggal: 22 Juni 2024 | Peserta: 150 orang | Venue: Ballroom Premium',
                highlights: ['Stage Setup', 'Sound System', 'Video Montage', 'Dokumentasi']
            },
            {
                id: 4,
                title: 'Konferensi Tahunan di Batu',
                category: 'corporate',
                categoryLabel: 'Korporat',
                image: 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=500&h=400&fit=crop',
                description: 'Event korporat berskala besar dengan manajemen logistik yang sempurna.',
                details: 'Tanggal: 10 Mei 2024 | Peserta: 800 orang | Durasi: 2 hari',
                highlights: ['Multi-Hall Setup', 'Conference Technology', 'Catering Premium', 'Registration System']
            }
        ];

        // Fungsi untuk render portfolio items
        function renderPortfolio(items = portfolioData) {
            const grid = document.getElementById('portfolio-grid');
            const count = document.getElementById('portfolio-count');
            
            grid.innerHTML = '';
            count.textContent = items.length;

            items.forEach(item => {
                const portfolioItem = document.createElement('div');
                portfolioItem.className = 'group cursor-pointer portfolio-item';
                portfolioItem.setAttribute('data-category', item.category);
                portfolioItem.innerHTML = `
                    <div class="relative bg-white rounded-2xl shadow-lg overflow-hidden h-96 transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                        <img src="${item.image}" alt="${item.title}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-900/90 via-stone-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <!-- Always visible content -->
                        <div class="absolute bottom-0 left-0 right-0 p-6 transition-all duration-300 group-hover:translate-y-0">
                            <span class="text-stone-300 text-xs uppercase tracking-wider mb-2 block">${item.categoryLabel}</span>
                            <h3 class="serif-font text-lg font-normal text-white group-hover:text-[#D4AF37] transition-colors">${item.title}</h3>
                        </div>

                        <!-- Hover content -->
                        <div class="absolute inset-0 p-6 flex flex-col justify-between opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div></div>
                            <div class="text-white">
                                <p class="text-sm mb-3 line-clamp-2">${item.description}</p>
                                <p class="text-xs text-white/70 mb-4">${item.details}</p>
                                <div class="flex flex-wrap gap-1">
                                    ${item.highlights.map(h => `<span class="text-xs bg-white/20 px-2 py-1 rounded backdrop-blur-sm">${h}</span>`).join('')}
                                </div>
                                <button class="mt-4 w-full px-4 py-2 bg-[#D4AF37] hover:bg-[#b5952f] text-stone-900 rounded-lg text-xs font-medium transition-all active:scale-95">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                grid.appendChild(portfolioItem);
            });
        }

        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('active', 'border-stone-900', 'text-stone-900', 'bg-stone-900', 'text-white');
                    b.classList.add('border-stone-400', 'text-stone-600');
                });
                
                this.classList.add('active', 'border-stone-900', 'text-stone-900');
                this.classList.remove('border-stone-400', 'text-stone-600');

                const filter = this.getAttribute('data-filter');
                if (filter === 'all') {
                    renderPortfolio(portfolioData);
                } else {
                    const filtered = portfolioData.filter(item => item.category === filter);
                    renderPortfolio(filtered);
                }
            });
        });

        // Initial render
        document.addEventListener('DOMContentLoaded', function() {
            renderPortfolio();
        });
    </script>
    @endpush
@endsection
