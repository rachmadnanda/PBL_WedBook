@extends('layouts.main')

@section('title', 'Galeri Portofolio - Evently')

@section('content')
    {{-- Hero Section --}}
    <section class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-stone-50">
        <div class="max-w-7xl mx-auto text-center">
            <div
                class="inline-flex items-center gap-2 px-4 py-1.5 bg-[#8b7355]/10 border border-[#8b7355]/20 rounded-full mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-[#8b7355]"></span>
                <span class="text-[#6b4f2e] text-xs font-medium uppercase tracking-widest">Koleksi Lengkap</span>
            </div>
            <h1 class="serif-font text-4xl sm:text-5xl lg:text-6xl font-normal leading-tight text-stone-900 mb-4 sm:mb-6">
                Galeri Portofolio Kami
            </h1>
            <p class="text-stone-600 text-base sm:text-lg max-w-2xl mx-auto">
                Jelajahi koleksi lengkap acara yang telah kami selenggarakan dengan presisi, keanggunan, dan perhatian
                terhadap detail.
            </p>
        </div>
    </section>

    {{-- Filter --}}
    <section class="px-4 sm:px-6 lg:px-8 py-6 sm:py-8 bg-white border-b border-stone-200 sticky top-[64px] z-30">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    <button data-filter="all"
                        class="filter-btn active px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-900 bg-stone-900 text-white transition-all active:scale-95">
                        Semua
                    </button>
                    <button data-filter="pernikahan"
                        class="filter-btn px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-300 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                        Pernikahan
                    </button>
                    <button data-filter="graduation"
                        class="filter-btn px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-300 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                        Graduation
                    </button>
                    <button data-filter="ulang-tahun"
                        class="filter-btn px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-300 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                        Ulang Tahun
                    </button>
                    <button data-filter="seminar"
                        class="filter-btn px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-300 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                        Seminar
                    </button>
                    <button data-filter="rapat"
                        class="filter-btn px-4 py-2 text-sm font-medium rounded-full border-2 border-stone-300 text-stone-600 hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                        Rapat
                    </button>
                </div>
                <span class="text-stone-500 text-sm flex-shrink-0">
                    Total: <strong class="text-stone-900" id="portfolio-count">10</strong> Acara
                </span>
            </div>
        </div>
    </section>

    {{-- Gallery Grid --}}
    <section class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 bg-stone-100 min-h-[400px]">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8" id="portfolio-grid">
                {{-- Diisi JavaScript --}}
            </div>
            <div id="empty-state" class="hidden text-center py-20">
                <div class="w-16 h-16 bg-stone-200 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-stone-500 text-sm">Belum ada acara dalam kategori ini.</p>
            </div>
        </div>
    </section>

    {{-- Pagination --}}
    <section class="px-4 sm:px-6 lg:px-8 py-8 bg-stone-100 border-t border-stone-200">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-center gap-2 items-center flex-wrap" id="pagination-wrap">
                <button id="btn-prev"
                    class="px-4 py-2 text-sm font-medium text-stone-500 border border-stone-300 rounded-lg hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                    ← Sebelumnya
                </button>
                <div class="flex gap-1" id="page-numbers"></div>
                <button id="btn-next"
                    class="px-4 py-2 text-sm font-medium text-stone-500 border border-stone-300 rounded-lg hover:border-stone-900 hover:text-stone-900 transition-all active:scale-95">
                    Selanjutnya →
                </button>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900 mb-4 sm:mb-6">
                Tertarik dengan Layanan Kami?
            </h2>
            <p class="text-stone-600 text-base sm:text-lg mb-8 sm:mb-10 max-w-xl mx-auto">
                Mari wujudkan acara impian Anda bersama tim profesional Evently. Hubungi kami sekarang untuk konsultasi
                gratis.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="https://wa.me/6287872420425?text=Halo%20Evently,%20saya%20ingin%20konsultasi%20acara"
                    target="_blank"
                    class="inline-flex items-center justify-center px-8 py-4 bg-[#8b7355] hover:bg-[#9a836a] text-white rounded-xl font-medium text-sm transition-all duration-300 active:scale-95">
                    Hubungi Kami Sekarang
                </a>
                <a href="{{ route('landing') }}"
                    class="inline-flex items-center justify-center px-8 py-4 border border-stone-300 text-stone-700 hover:bg-stone-100 rounded-xl font-medium text-sm transition-all duration-300 active:scale-95">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        const portfolioData = [
            // ── PERNIKAHAN ───────────────────────────────────────────
            {
                id: 1,
                title: 'Daud & Rosa di Latar Ijen',
                category: 'pernikahan',
                categoryLabel: 'Pernikahan',
                image: 'https://images.unsplash.com/photo-1519741497674-611481863552?w=600&h=450&fit=crop',
                description: 'Upacara pernikahan outdoor dengan konsep natural dan elegan di kaki Gunung Ijen, Banyuwangi.',
                details: '15 April 2024 · 250 Tamu · 6 Jam',
                highlights: ['Outdoor Ceremony', 'Live Music', 'Dekorasi Floral', 'Photo Booth']
            },
            {
                id: 2,
                title: 'Farhan & Nadia — Intimate Wedding',
                category: 'pernikahan',
                categoryLabel: 'Pernikahan',
                image: 'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&h=450&fit=crop',
                description: 'Pernikahan intim bernuansa krem dan gold dengan tamu terpilih dan dekorasi elegan.',
                details: '3 Agustus 2024 · 80 Tamu · 5 Jam',
                highlights: ['Intimate Setting', 'Gold Decor', 'Candlelight Dinner', 'String Quartet']
            },

            {
                id: 3,
                title: 'Wisuda BINUS University ke-70',
                category: 'graduation',
                categoryLabel: 'Graduation',
                image: 'https://arahjatim.com/wp-content/uploads/2025/08/public-42',
                description: 'Perayaan kelulusan dengan konsep modern, dihadiri keluarga dan sahabat terdekat.',
                details: '10 Juli 2026 · 120 Tamu · 3 Jam',
                highlights: ['Photo Booth', 'Souvenir Wisuda', 'Sound System', 'Dekorasi Toga']
            },
            // ── ULANG TAHUN ──────────────────────────────────────────
            {
                id: 4,
                title: 'Sweet 17 Aurel — Garden Party',
                category: 'ulang-tahun',
                categoryLabel: 'Ulang Tahun',
                image: 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&h=450&fit=crop',
                description: 'Pesta ulang tahun ke-17 bertemakan garden party dengan dekorasi warna-warni dan penuh kegembiraan.',
                details: '5 Mei 2024 · 100 Tamu · 4 Jam',
                highlights: ['Tematik Garden', 'Kue Custom', 'Balon Dekorasi', 'Photo Booth']
            },
            {
                id: 5,
                title: 'HUT ke-50 Bapak Hendra',
                category: 'ulang-tahun',
                categoryLabel: 'Ulang Tahun',
                image: 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=600&h=450&fit=crop',
                description: 'Perayaan ulang tahun emas dengan nuansa elegan, dihadiri keluarga besar dan rekan kerja.',
                details: '20 September 2024 · 180 Tamu · 5 Jam',
                highlights: ['Gala Dinner', 'Live Band', 'Slideshow Kenangan', 'Surprise Moment']
            },
            // ── SEMINAR ──────────────────────────────────────────────
            {
                id: 6,
                title: 'Seminar Nasional Teknologi 2024',
                category: 'seminar',
                categoryLabel: 'Seminar',
                image: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&h=450&fit=crop',
                description: 'Seminar nasional dengan narasumber pakar industri teknologi, dihadiri ratusan peserta.',
                details: '14 November 2024 · 500 Peserta · 8 Jam',
                highlights: ['Multi-Speaker', 'Live Q&A', 'E-Sertifikat', 'Networking Session']
            },
            {
                id: 7,
                title: 'Workshop Kewirausahaan Muda',
                category: 'seminar',
                categoryLabel: 'Seminar',
                image: 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=600&h=450&fit=crop',
                description: 'Workshop intensif satu hari untuk para pemuda yang ingin memulai bisnis dari nol.',
                details: '2 Desember 2024 · 150 Peserta · 7 Jam',
                highlights: ['Hands-on Workshop', 'Mentor 1-on-1', 'Materi Digital', 'Sertifikat']
            },
            // ── RAPAT ────────────────────────────────────────────────
            {
                id: 8,
                title: 'Rapat Koordinasi Tahunan PT Maju',
                category: 'rapat',
                categoryLabel: 'Rapat',
                image: 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&h=450&fit=crop',
                description: 'Rapat koordinasi direksi dan manajer dengan fasilitas meeting room kelas premium.',
                details: '8 Januari 2025 · 80 Peserta · 2 Hari',
                highlights: ['Meeting Room', 'Proyektor 4K', 'Catering Premium', 'Notulensi Digital']
            },
            {
                id: 9,
                title: 'Annual General Meeting 2025',
                category: 'rapat',
                categoryLabel: 'Rapat',
                image: 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&h=450&fit=crop',
                description: 'Rapat umum pemegang saham tahunan dengan sistem registrasi dan absensi QR Code.',
                details: '15 Maret 2025 · 200 Peserta · 6 Jam',
                highlights: ['Registrasi QR', 'Voting Digital', 'Simulcast', 'Minutes of Meeting']
            },
        ];

        const PER_PAGE = 6;
        let currentPage = 1;
        let currentFilter = 'all';

        function getFiltered() {
            return currentFilter === 'all'
                ? portfolioData
                : portfolioData.filter(item => item.category === currentFilter);
        }

        function renderGrid() {
            const filtered = getFiltered();
            const total = filtered.length;
            const totalPages = Math.ceil(total / PER_PAGE);
            const start = (currentPage - 1) * PER_PAGE;
            const items = filtered.slice(start, start + PER_PAGE);

            const grid = document.getElementById('portfolio-grid');
            const countEl = document.getElementById('portfolio-count');
            const emptyState = document.getElementById('empty-state');

            countEl.textContent = total;
            grid.innerHTML = '';

            if (items.length === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
                items.forEach(item => {
                    const el = document.createElement('div');
                    el.className = 'group cursor-pointer';
                    el.innerHTML = `
                                <div class="relative bg-white rounded-2xl shadow-md overflow-hidden h-80 transition-all duration-300 hover:shadow-2xl hover:-translate-y-2">
                                    <img src="${item.image}"
                                         alt="${item.title}"
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                         loading="lazy">
                                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/90 via-stone-900/30 to-transparent"></div>

                                    {{-- Info selalu terlihat --}}
                                    <div class="absolute bottom-0 left-0 right-0 p-5 group-hover:opacity-0 transition-opacity duration-300">
                                        <span class="text-stone-300 text-[10px] uppercase tracking-widest mb-1 block">${item.categoryLabel}</span>
                                        <h3 class="serif-font text-base font-normal text-white leading-snug">${item.title}</h3>
                                    </div>

                                    {{-- Hover detail --}}
                                    <div class="absolute inset-0 p-5 flex flex-col justify-end opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <span class="text-stone-300 text-[10px] uppercase tracking-widest mb-1 block">${item.categoryLabel}</span>
                                        <h3 class="serif-font text-base font-normal text-white mb-2">${item.title}</h3>
                                        <p class="text-white/80 text-xs leading-relaxed mb-2">${item.description}</p>
                                        <p class="text-white/50 text-[10px] mb-3">${item.details}</p>
                                        <div class="flex flex-wrap gap-1">
                                            ${item.highlights.map(h => `
                                                <span class="text-[10px] bg-white/15 border border-white/20 px-2 py-0.5 rounded-full text-white">${h}</span>
                                            `).join('')}
                                        </div>
                                    </div>
                                </div>
                            `;
                    grid.appendChild(el);
                });
            }

            renderPagination(totalPages);
        }

        function renderPagination(totalPages) {
            const wrap = document.getElementById('pagination-wrap');
            const numbers = document.getElementById('page-numbers');
            const btnPrev = document.getElementById('btn-prev');
            const btnNext = document.getElementById('btn-next');

            wrap.classList.toggle('hidden', totalPages <= 1);

            btnPrev.disabled = currentPage === 1;
            btnNext.disabled = currentPage === totalPages || totalPages === 0;
            btnPrev.classList.toggle('opacity-40', btnPrev.disabled);
            btnNext.classList.toggle('opacity-40', btnNext.disabled);

            numbers.innerHTML = '';
            for (let i = 1; i <= totalPages; i++) {
                const btn = document.createElement('button');
                btn.textContent = i;
                btn.className = i === currentPage
                    ? 'w-10 h-10 flex items-center justify-center text-sm font-medium rounded-lg bg-stone-900 text-white'
                    : 'w-10 h-10 flex items-center justify-center text-sm font-medium text-stone-600 border border-stone-300 rounded-lg hover:border-stone-900 hover:text-stone-900 transition-all';
                btn.addEventListener('click', () => {
                    currentPage = i;
                    renderGrid();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
                numbers.appendChild(btn);
            }

            btnPrev.onclick = () => {
                if (currentPage > 1) { currentPage--; renderGrid(); window.scrollTo({ top: 0, behavior: 'smooth' }); }
            };
            btnNext.onclick = () => {
                if (currentPage < totalPages) { currentPage++; renderGrid(); window.scrollTo({ top: 0, behavior: 'smooth' }); }
            };
        }

        // Filter buttons
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('active', 'bg-stone-900', 'text-white', 'border-stone-900');
                    b.classList.add('border-stone-300', 'text-stone-600');
                });
                this.classList.add('active', 'bg-stone-900', 'text-white', 'border-stone-900');
                this.classList.remove('border-stone-300', 'text-stone-600');

                currentFilter = this.getAttribute('data-filter');
                currentPage = 1;
                renderGrid();
            });
        });

        document.addEventListener('DOMContentLoaded', renderGrid);
    </script>
@endpush