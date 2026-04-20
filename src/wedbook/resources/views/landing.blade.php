<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evently - Sistem Manajemen Tamu Digital</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Manrope:wght@300;400;500;600;700&family=Liberation+Serif&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7a5d47;
            --primary-dark: #6a4f3d;
            --accent: #8b7355;
            --light-bg: #faf8f6;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
        }

        .serif-font {
            font-family: 'Liberation Serif', serif;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            transition: all 0.3s ease;
        }

        .bento-grid {
            display: grid;
            grid-auto-rows: minmax(250px, auto);
            gap: 1.5rem;
        }

        .bento-item {
            border-radius: 1.5rem;
            padding: 2.5rem;
            transition: all 0.3s ease;
        }

        .bento-item.large {
            grid-column: 1 / -1;
            grid-row: span 2;
        }

        .hide-scrollbar::-webkit-scrollbar { 
            display: none; 
        }
        .hide-scrollbar { 
            -ms-overflow-style: none; 
            scrollbar-width: none; 
        }

        @media (max-width: 767px) {
            .bento-grid {
                grid-auto-rows: minmax(200px, auto);
                gap: 1rem;
            }
            .bento-item {
                padding: 1.5rem;
            }
        }

        @media (min-width: 768px) {
            .bento-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .bento-item.large {
                grid-column: 1 / -1;
            }
        }
    </style>
</head>
<script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Hero Image Slider Logic
            const heroSlider = document.getElementById('hero-slider');
            if(heroSlider) {
                const totalHeroSlides = 3; 
                let currentHeroIndex = 0;

                setInterval(() => {
                    currentHeroIndex = (currentHeroIndex + 1) % totalHeroSlides;
                    heroSlider.style.transform = `translateX(-${currentHeroIndex * 100}%)`;
                }, 3500); 
            }

            // 2. Testimonial Auto-Slide Logic
            const testiTrack = document.getElementById('testi-track');
            const testiContainer = document.getElementById('testi-container');
            if(testiTrack && testiContainer) {
                let currentTestiIndex = 0;
                const totalTestiCards = 5; // Jumlah ulasan (ada 5 card)
                
                setInterval(() => {
                    // Ambil lebar satu card
                    const cardWidth = testiTrack.children[0].offsetWidth; 
                    
                    // Ambil gap antar elemen, dalam Tailwind: gap-4 (16px) atau gap-6 (24px)
                    // Disini di set mengikuti breakpoint mobile/desktop Tailwind (16px jika mobile, 24px jika > 640px)
                    const gap = window.innerWidth >= 640 ? 24 : 16; 
                    
                    // Hitung berapa card yang terlihat di dalam container
                    const visibleCards = Math.floor(testiContainer.offsetWidth / cardWidth);
                    
                    // Batas maksimal index agar tidak menggeser layar kosong
                    const maxIndex = totalTestiCards - visibleCards;

                    // Reset jika sudah mentok ujung
                    if(currentTestiIndex >= maxIndex) {
                        currentTestiIndex = 0;
                    } else {
                        currentTestiIndex++;
                    }

                    // Geser ke arah kiri
                    testiTrack.style.transform = `translateX(-${currentTestiIndex * (cardWidth + gap)}px)`;
                }, 2000); // Geser setiap 3.5 detik
            }
        });
    </script>
<body class="bg-stone-50 text-stone-900 antialiased">

    <nav class="sticky top-0 z-50 bg-stone-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4 sm:gap-6">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Evently" class="h-8 sm:h-10 w-auto object-contain">
                    <div class="hidden md:flex items-center gap-2 lg:gap-3 ml-4">
                        <a href="#" class="text-black text-xs sm:text-sm lg:text-base font-bold hover:text-gray-700 px-2 py-1">Beranda</a>
                        <a href="#paket-harga" class="text-black text-xs sm:text-sm lg:text-base font-normal hover:text-gray-700 px-2 py-1">Paket Harga</a>
                        <a href="#portofolio" class="text-black text-xs sm:text-sm lg:text-base font-normal hover:text-gray-700 px-2 py-1">Galeri</a>
                        <a href="#benefit" class="text-black text-xs sm:text-sm lg:text-base font-normal hover:text-gray-700 px-2 py-1">Benefit dan Layanan</a>
                        <a href="#panduan" class="text-black text-xs sm:text-sm lg:text-base font-normal hover:text-gray-700 px-2 py-1">Panduan Pengguna</a>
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

    <section class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32 bg-stone-50 overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-8 lg:gap-12 items-start">
            <div class="space-y-4 sm:space-y-6 relative z-10">
                <div class="inline-block px-4 py-1.5 bg-stone-600/10 rounded-full">
                    <span class="text-stone-600 text-xs font-normal uppercase tracking-wider">Platform Manajemen Premium</span>
                </div>

                <h1 class="serif-font text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-normal leading-[1.1] text-stone-900">
                    Bebaskan<br/>Antrean Tamu<br/>di Hari Bahagiamu
                </h1>

                <p class="text-stone-700 text-base sm:text-xl leading-6 sm:leading-7 max-w-md">
                    Mulai dari pernikahan intim hingga konferensi bergengsi, Evently menghadirkan arsitektur digital untuk merangkai momen yang tak terlupakan.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 pt-4">
                    <button class="px-6 sm:px-8 py-3 sm:py-4 bg-stone-600 text-white rounded-xl font-medium text-sm shadow-lg hover-lift transition-all active:scale-95">
                        Hubungi Kami
                    </button>
                    <a href="#portofolio" class="inline-flex justify-center items-center px-6 sm:px-8 py-3 sm:py-4 border border-stone-500 text-stone-900 rounded-xl font-medium text-sm hover-lift transition-all active:scale-95">
                        Lihat Portofolio
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -top-20 -right-20 w-64 h-64 bg-stone-200 rounded-full blur-3xl opacity-50"></div>
                
                <div class="relative bg-white rounded-3xl shadow-2xl p-8 z-10">
                    <div class="aspect-square bg-gradient-to-br from-stone-200 to-stone-300 rounded-2xl overflow-hidden relative">
                        <div id="hero-slider" class="flex h-full w-full transition-transform duration-1000 ease-in-out">
                            <img src="https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=600&h=740&fit=crop" alt="Wedding 1" class="min-w-full h-full object-cover">
                            <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600&h=740&fit=crop" alt="Wedding 2" class="min-w-full h-full object-cover">
                            <img src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?w=600&h=740&fit=crop" alt="Wedding 3" class="min-w-full h-full object-cover">
                        </div>
                    </div>
                </div>

                <div class="absolute bottom-10 -right-6 md:right-10 bg-white rounded-2xl p-6 shadow-xl border border-stone-300/10 z-20">
                    <div class="serif-font text-4xl font-normal text-stone-600">98%</div>
                    <p class="text-stone-700 text-[10px] font-normal uppercase mt-2 tracking-wider">Tingkat Kepuasan Tamu</p>
                </div>
            </div>
        </div>
    </section>

    <section id="benefit" class="px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24 bg-stone-100">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900 mb-3 sm:mb-4">Benefit dan Jasa Terbaik</h2>
                <p class="text-stone-700 text-sm sm:text-2xl">Solusi khusus yang dirancang untuk pernikahan, rapat, reuni, dan kelulusan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 auto-rows-[minmax(200px,auto)] sm:auto-rows-[minmax(250px,auto)]">
                <div class="md:col-span-2 bg-white rounded-2xl sm:rounded-[2rem] border border-stone-200 shadow-sm flex flex-col sm:flex-row overflow-hidden hover:shadow-md transition-all duration-300">
                    <div class="p-6 sm:p-8 lg:p-10 sm:w-1/2 flex flex-col justify-center">
                        <div class="w-12 h-12 bg-stone-50 rounded-xl border border-stone-100 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="serif-font text-xl sm:text-2xl font-normal text-stone-900 mb-3 sm:mb-4">Undangan Digital & Check-in QR</h3>
                        <p class="text-stone-600 text-xl sm:text-sm mb-6 sm:mb-8 leading-relaxed">Akses masuk tamu yang mulus melalui kode QR terenkripsi via undangan digital premium. Tanpa antrean, murni keramahan.</p>
                        
                        <div class="bg-stone-50 border border-stone-200 p-3 rounded-2xl inline-flex items-center gap-4 w-max">
                            <div class="w-10 h-10 bg-white rounded-xl shadow-sm flex items-center justify-center border border-stone-100">
                                <div class="w-4 h-4 bg-stone-700 rounded-sm"></div>
                            </div>
                            <div>
                                <p class="text-stone-500 text-[10px] font-bold uppercase tracking-wider">Status Langsung</p>
                                <p class="text-stone-900 text-sm font-bold">452/500 Dipindai</p>
                            </div>
                        </div>
                    </div>
                    <div class="sm:w-1/2 relative min-h-[250px] bg-stone-200">
                        <img src="https://images.unsplash.com/photo-1596460107916-430662021049?w=600&h=600&fit=crop" alt="Invitation" class="absolute inset-0 w-full h-full object-cover">
                    </div>
                </div>

                <div class="bg-[#826b52] text-white rounded-2xl sm:rounded-[2rem] p-6 sm:p-8 lg:p-10 flex flex-col justify-between shadow-sm hover:shadow-md transition-all duration-300">
                    <div>
                        <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-4 sm:mb-6 backdrop-blur-sm border border-white/20">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <h3 class="serif-font text-lg sm:text-2xl font-normal mb-3 sm:mb-4">Pelacakan Suvenir & Hadiah</h3>
                        <p class="text-white/80 text-xs sm:text-sm leading-relaxed mb-4 sm:mb-6">Kelola log distribusi dan daftar hadiah secara real-time. Pastikan setiap tamu pulang membawa kenangan.</p>
                    </div>
                    <div>
                        <div class="w-full h-1 bg-black/20 rounded-full mb-4 overflow-hidden">
                            <div class="w-2/3 h-full bg-white"></div>
                        </div>
                        <p class="text-white/90 text-[10px] font-bold uppercase tracking-wider">Manajemen Inventaris: 67% Tersalurkan</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl sm:rounded-[2rem] border border-stone-200 p-6 sm:p-8 lg:p-10 shadow-sm flex flex-col justify-center hover:shadow-md transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-stone-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500"></div>
                    <div class="w-12 h-12 bg-stone-50 text-stone-700 rounded-xl border border-stone-100 flex items-center justify-center mb-4 sm:mb-6 relative z-10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                    </div>
                    <h4 class="serif-font text-lg sm:text-xl font-normal text-stone-900 mb-1 sm:mb-2 relative z-10">Analisis Real-time</h4>
                    <p class="text-stone-500 text-xs sm:text-sm relative z-10 leading-relaxed">Pantau kehadiran dan metrik acara secara real-time.</p>
                </div>

                <div class="bg-white rounded-2xl sm:rounded-[2rem] border border-stone-200 p-6 sm:p-8 lg:p-10 shadow-sm flex flex-col items-center justify-center text-center hover:shadow-md transition-all duration-300">
                    <div class="w-12 h-12 sm:w-16 sm:h-16 bg-stone-50 rounded-full border border-stone-100 flex items-center justify-center mb-4 sm:mb-6">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h4 class="serif-font text-lg sm:text-xl font-normal text-stone-900">Denah Lokasi Acara</h4>
                </div>

                <div class="bg-transparent rounded-2xl sm:rounded-[2rem] p-6 sm:p-8 flex flex-col justify-center">
                    <h4 class="serif-font text-lg sm:text-xl font-normal text-stone-800 italic mb-6 sm:mb-8 leading-relaxed">
                        "Detail bukanlah sekadar pelengkap. Detail adalah penentu segalanya."
                    </h4>
                    <div class="flex">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-stone-300 rounded-full border-2 border-stone-100 shadow-sm z-30"></div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-stone-400 rounded-full border-2 border-stone-100 shadow-sm z-20 -ml-3 sm:-ml-4"></div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 bg-[#826b52] rounded-full border-2 border-stone-100 shadow-sm z-10 -ml-3 sm:-ml-4"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="panduan" class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32 bg-white">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-8 lg:gap-20 items-center">
            
            <div class="relative w-full py-4 sm:py-8 pr-4 sm:pr-8 md:pr-12 hidden md:block">
                <div class="absolute top-0 right-0 w-2/3 h-3/4 border-t-2 border-r-2 border-stone-200"></div>
                
                <div class="w-3/4 relative z-10">
                    <img src="https://images.unsplash.com/photo-1528605105345-5344ea20e269?w=600&h=600&fit=crop" alt="Physical Invitation" class="w-full rounded-2xl shadow-xl object-cover aspect-square">
                </div>
                
                <div class="absolute right-0 top-1/2 -translate-y-1/2 w-[45%] z-20">
                    <div class="bg-[#f3ba9e] p-3 sm:p-4 md:p-5 rounded-xl sm:rounded-2xl md:rounded-[2rem] shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=400&h=700&fit=crop" alt="Digital QR Pass" class="w-full rounded-xl sm:rounded-2xl shadow-inner object-cover aspect-[9/18]">
                    </div>
                </div>
            </div>

            <div class="space-y-4 sm:space-y-6">
                <div>
                    <p class="text-black-600 text-[24px] font-normal uppercase tracking-wider">Pengalaman Tanpa Hambatan</p>
                </div>
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900">
                    Penyambutan Tamu, Disempurnakan.
                </h2>
                <p class="text-stone-700 text-[20px] sm:text-base leading-6">
                    Ucapkan selamat tinggal pada papan jalan yang berantakan dan daftar tamu yang membingungkan. Evently mengubah ritual kedatangan menjadi momen keramahan. Tamu cukup menunjukkan akses digital mereka, dan meja check-in eksklusif kami akan mengurus sisanya.
                </p>
                <div class="space-y-3 sm:space-y-4 pt-2 sm:pt-4">
                    <div class="flex gap-3 sm:gap-4 items-start sm:items-center">
                        <div class="w-2.5 h-2.5 sm:w-3.5 sm:h-3.5 rounded-full bg-stone-600 flex-shrink-0 mt-1.5 sm:mt-0"></div>
                        <p class="text-stone-900 text-[16px] sm:text-base">Sinkronisasi daftar tamu instan di berbagai perangkat</p>
                    </div>
                    <div class="flex gap-3 sm:gap-4 items-start sm:items-center">
                        <div class="w-2.5 h-2.5 sm:w-3.5 sm:h-3.5 rounded-full bg-stone-600 flex-shrink-0 mt-1.5 sm:mt-0"></div>
                        <p class="text-stone-900 text-[16px] sm:text-base">Notifikasi kedatangan tamu VIP untuk panitia</p>
                    </div>
                    <div class="flex gap-3 sm:gap-4 items-start sm:items-center">
                        <div class="w-2.5 h-2.5 sm:w-3.5 sm:h-3.5 rounded-full bg-stone-600 flex-shrink-0 mt-1.5 sm:mt-0"></div>
                        <p class="text-stone-900 text-[16px] sm:text-base">Penempatan meja dinamis dan peringatan alergi makanan</p>
                    </div>
                </div>
                <a href="#panduan" class="inline-flex text-stone-600 text-xs sm:text-sm font-normal uppercase tracking-wider pt-4 sm:pt-6 items-center gap-2 hover-lift transition-all active:scale-95">
                    Pelajari Lebih Lanjut
                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 10l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <section id="portofolio" class="py-16 sm:py-20 lg:py-24 bg-stone-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-12">
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900 mb-3 sm:mb-4">Portofolio Kami</h2>
                <p class="text-stone-700 text-sm sm:text-base">Ragam perayaan yang telah kami kelola dengan presisi dan keanggunan.</p>
            </div>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 sm:gap-6 px-4 sm:px-6 lg:px-8 md:px-12 lg:px-24 pb-8 sm:pb-12 hide-scrollbar">
            
            <div class="snap-center shrink-0 w-[85vw] sm:w-[90vw] md:w-[400px] relative group">
                <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=500&h=400&fit=crop" alt="Daud & Rosa Wedding" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                        <span class="text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2 block">Pernikahan</span>
                        <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">Daud & Rosa di Latar Ijen</h3>
                    </div>
                </div>
            </div>

            <div class="snap-center shrink-0 w-[85vw] sm:w-[90vw] md:w-[400px] relative group">
                <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80">
                    <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=500&h=400&fit=crop" alt="Rachmad & Ningsih" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                        <span class="text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2 block">Pre-Wedding</span>
                        <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">Rachmad & Ningsih di TNBTS</h3>
                    </div>
                </div>
            </div>

            <div class="snap-center shrink-0 w-[85vw] sm:w-[90vw] md:w-[400px] relative group">
                <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80">
                    <img src="https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=500&h=400&fit=crop" alt="Beckham Graduation" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                        <span class="text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2 block">Wisuda</span>
                        <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">Kelulusan Beckham Putra 2026</h3>
                    </div>
                </div>
            </div>

            <div class="snap-center shrink-0 w-[85vw] sm:w-[90vw] md:w-[400px] relative group">
                <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80">
                    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=500&h=400&fit=crop" alt="Corporate Event" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                        <span class="text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2 block">Korporat</span>
                        <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">Konferensi Tahunan di Batu</h3>
                    </div>
                </div>
            </div>

            <div class="snap-center shrink-0 w-[85vw] sm:w-[90vw] md:w-[400px] relative group">
                <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=500&h=400&fit=crop" alt="Gala Dinner" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                        <span class="text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2 block">Gala Dinner</span>
                        <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">Reuni Akbar Angkatan 2020</h3>
                    </div>
                </div>
            </div>

            <div class="snap-center shrink-0 w-[85vw] sm:w-[90vw] md:w-[400px] relative group">
                <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80">
                    <img src="https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?w=500&h=400&fit=crop" alt="Engagement" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                        <span class="text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2 block">Pertunangan</span>
                        <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">Lamaran Intim Budi & Siska</h3>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <section id="testimoni" class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 bg-stone-50 overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-8 sm:mb-10">
                <p class="text-stone-600 text-[10px] font-bold uppercase tracking-widest mb-2">Kata Mereka</p>
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900">Ulasan Klien Kami</h2>
            </div>

            <div id="testi-container" class="relative w-full overflow-hidden">
                <div id="testi-track" class="flex gap-4 sm:gap-6 transition-transform duration-500 ease-out">
                    
                    <div class="w-[300px] sm:w-[340px] shrink-0 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-sm relative flex flex-col justify-between">
                        <div class="absolute top-5 right-5">
                            <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                        
                        <div>
                            <div class="flex items-center gap-1 mb-3 text-yellow-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <p class="text-stone-700 text-sm leading-relaxed mb-6">
                                "Sangat membantu! Antrean tamu saat resepsi jadi hilang. Semua tamu masuk dengan rapi dan cepat berkat sistem check-in QR Code dari Evently."
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=5" alt="Rosa" class="w-10 h-10 rounded-full border border-stone-200">
                            <div>
                                <p class="font-bold text-stone-900 text-sm">Rina & Dimas</p>
                                <p class="text-stone-500 text-[10px] uppercase">Klien Pernikahan</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[300px] sm:w-[340px] shrink-0 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-sm relative flex flex-col justify-between">
                        <div class="absolute top-5 right-5">
                            <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-1 mb-3 text-yellow-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <p class="text-stone-700 text-sm leading-relaxed mb-6">
                                "Sangat profesional! Laporan kehadirannya sangat mudah dibaca. Membantu sekali untuk keperluan evaluasi acara korporat."
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=11" alt="Budi" class="w-10 h-10 rounded-full border border-stone-200">
                            <div>
                                <p class="font-bold text-stone-900 text-sm">PT. Maju Bersama</p>
                                <p class="text-stone-500 text-[10px] uppercase">Corporate Event</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[300px] sm:w-[340px] shrink-0 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-sm relative flex flex-col justify-between">
                        <div class="absolute top-5 right-5">
                            <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-1 mb-3 text-yellow-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <p class="text-stone-700 text-sm leading-relaxed mb-6">
                                "Desain undangannya sangat elegan dan premium. Tamu-tamu kami banyak yang memuji kemudahan RSVP-nya."
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=9" alt="Sarah" class="w-10 h-10 rounded-full border border-stone-200">
                            <div>
                                <p class="font-bold text-stone-900 text-sm">Sarah W.</p>
                                <p class="text-stone-500 text-[10px] uppercase">Pertunangan</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[300px] sm:w-[340px] shrink-0 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-sm relative flex flex-col justify-between">
                        <div class="absolute top-5 right-5">
                            <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-1 mb-3 text-yellow-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <p class="text-stone-700 text-sm leading-relaxed mb-6">
                                "Sangat cocok untuk acara berskala besar. Kami menggunakan paket Enterprise dan semuanya terkelola dengan sempurna tanpa cacat."
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=12" alt="Budi" class="w-10 h-10 rounded-full border border-stone-200">
                            <div>
                                <p class="font-bold text-stone-900 text-sm">Panitia Reuni</p>
                                <p class="text-stone-500 text-[10px] uppercase">Acara Kelulusan</p>
                            </div>
                        </div>
                    </div>

                    <div class="w-[300px] sm:w-[340px] shrink-0 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200 shadow-sm relative flex flex-col justify-between">
                        <div class="absolute top-5 right-5">
                            <svg width="18" height="18" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-1 mb-3 text-yellow-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-4 h-4 text-stone-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            </div>
                            <p class="text-stone-700 text-sm leading-relaxed mb-6">
                                "Tim Evently sangat responsif. Sistem scanner check-in lancar tanpa kendala teknis dari awal hingga akhir acara. UI dasbornya juga bersih."
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <img src="https://i.pravatar.cc/100?img=15" alt="Anita" class="w-10 h-10 rounded-full border border-stone-200">
                            <div>
                                <p class="font-bold text-stone-900 text-sm">Anita L.</p>
                                <p class="text-stone-500 text-[10px] uppercase">Klien Pribadi</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <section id="paket-harga" class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="serif-font text-3xl sm:text-4xl lg:text-5xl font-normal text-stone-900 mb-3 sm:mb-4">Paket Harga Terjangkau</h2>
                <p class="text-stone-700 text-sm sm:text-base max-w-2xl mx-auto">Pilih paket yang sesuai dengan kebutuhan acara Anda dan mulai ciptakan pengalaman tak terlupakan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <div class="bg-stone-50 border border-stone-200 rounded-2xl sm:rounded-3xl p-8 sm:p-10 flex flex-col hover:shadow-lg transition-shadow duration-300">
                    <div class="mb-6 sm:mb-8">
                        <h3 class="serif-font text-2xl sm:text-3xl font-normal text-stone-900 mb-2">Paket Basic</h3>
                        <p class="text-stone-600 text-sm mb-6">Cocok untuk acara kecil dan intim</p>
                        <div class="flex items-baseline gap-2">
                            <span class="serif-font text-4xl sm:text-5xl font-normal text-stone-900">Rp 2.5</span>
                            <span class="text-stone-600 text-sm">Juta</span>
                        </div>
                    </div>

                    <ul class="space-y-3 sm:space-y-4 mb-8 sm:mb-12 flex-grow">
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Undangan Digital & QR Check-in</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Daftar Tamu hingga 150 orang</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Analisis Real-time Sederhana</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Support via Email</span>
                        </li>
                    </ul>

                    <button class="w-full px-6 py-3 border border-stone-600 text-stone-600 rounded-xl font-medium text-sm hover:bg-stone-50 transition-colors active:scale-95">
                        Pilih Paket
                    </button>
                </div>

                <div class="bg-stone-900 text-white rounded-2xl sm:rounded-3xl p-8 sm:p-10 flex flex-col border-2 border-stone-900 hover:shadow-2xl transition-shadow duration-300 relative lg:scale-105">
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-stone-600 text-white px-4 py-1 rounded-full text-xs font-medium uppercase tracking-wider">
                        Paling Populer
                    </div>

                    <div class="mb-6 sm:mb-8 mt-4">
                        <h3 class="serif-font text-2xl sm:text-3xl font-normal text-white mb-2">Paket Professional</h3>
                        <p class="text-white/80 text-sm mb-6">Paket lengkap untuk acara standar</p>
                        <div class="flex items-baseline gap-2">
                            <span class="serif-font text-4xl sm:text-5xl font-normal text-white">Rp 5.5</span>
                            <span class="text-white/80 text-sm">Juta</span>
                        </div>
                    </div>

                    <ul class="space-y-3 sm:space-y-4 mb-8 sm:mb-12 flex-grow">
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-white flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-white text-sm">Semua fitur dari paket Basic</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-white flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-white text-sm">Daftar Tamu hingga 500 orang</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-white flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-white text-sm">Pelacakan Suvenir &amp; Hadiah</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-white flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-white text-sm">Denah Lokasi Interaktif</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-white flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-white text-sm">Support via Chat &amp; Email</span>
                        </li>
                    </ul>

                    <button class="w-full px-6 py-3 bg-white text-stone-900 rounded-xl font-medium text-sm hover:bg-stone-100 transition-colors active:scale-95">
                        Pilih Paket
                    </button>
                </div>

                <div class="bg-stone-50 border border-stone-200 rounded-2xl sm:rounded-3xl p-8 sm:p-10 flex flex-col hover:shadow-lg transition-shadow duration-300">
                    <div class="mb-6 sm:mb-8">
                        <h3 class="serif-font text-2xl sm:text-3xl font-normal text-stone-900 mb-2">Paket Enterprise</h3>
                        <p class="text-stone-600 text-sm mb-6">Untuk acara berskala besar &amp; korporat</p>
                        <div class="flex items-baseline gap-2">
                            <span class="serif-font text-4xl sm:text-5xl font-normal text-stone-900">Rp 10+</span>
                            <span class="text-stone-600 text-sm">Juta</span>
                        </div>
                    </div>

                    <ul class="space-y-3 sm:space-y-4 mb-8 sm:mb-12 flex-grow">
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Semua fitur dari paket Professional</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Daftar Tamu Unlimited</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">API &amp; Integrasi Custom</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Account Manager Dedicated</span>
                        </li>
                        <li class="flex gap-3">
                            <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-stone-700 text-sm">Support 24/7 Priority</span>
                        </li>
                    </ul>

                    <button class="w-full px-6 py-3 border border-stone-600 text-stone-600 rounded-xl font-medium text-sm hover:bg-stone-50 transition-colors active:scale-95">
                        Hubungi Kami
                    </button>
                </div>
            </div>

            <div class="mt-12 sm:mt-16 bg-stone-50 border border-stone-200 rounded-2xl p-6 sm:p-8 text-center">
                <p class="text-stone-700 text-sm sm:text-base">Tidak yakin memilih paket mana? <a href="#" class="text-stone-600 font-medium hover:text-stone-900 underline">Hubungi tim kami</a> untuk konsultasi gratis.</p>
            </div>
        </div>
    </section>

    <section class="px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24 bg-stone-100">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">
                <div class="p-8 sm:p-12 lg:p-20 flex flex-col justify-between">
                    <div>
                        <h2 class="serif-font text-2xl sm:text-3xl lg:text-4xl font-normal text-stone-900 mb-4 sm:mb-6">Logistik Suvenir & Hadiah</h2>
                        <p class="text-stone-700 text-xs sm:text-sm lg:text-base leading-6 mb-4 sm:mb-6">
                            Kelola pemberian suvenir acara Anda dengan presisi tinggi. Sistem pelacakan kami menangani semuanya, dari pembaruan daftar hingga log distribusi fisik di pintu keluar.
                        </p>
                    </div>
                    <div class="flex gap-3 sm:gap-4 lg:gap-6">
                        <div class="bg-gray-200 p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl flex-1">
                            <p class="serif-font text-2xl sm:text-3xl font-normal text-stone-600">250+</p>
                            <p class="text-stone-500 text-xs font-normal uppercase tracking-wide mt-1 sm:mt-2">Barang Tercatat</p>
                        </div>
                        <div class="bg-gray-200 p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl flex-1">
                            <p class="serif-font text-2xl sm:text-3xl font-normal text-stone-600">100%</p>
                            <p class="text-stone-500 text-xs font-normal uppercase tracking-wide mt-1 sm:mt-2">Akurasi Pelacakan</p>
                        </div>
                    </div>
                </div>
                <div class="relative min-h-96">
                    <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=608&h=436&fit=crop" alt="Gifts" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-stone-600/10 mix-blend-multiply"></div>
                </div>
            </div>
        </div>
    </section>

    <footer class="px-4 sm:px-6 lg:px-8 py-8 sm:py-12 bg-stone-200">
        <div class="max-w-7xl mx-auto border-t border-stone-600/10 pt-8 sm:pt-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 mb-8 sm:mb-12">
                <div>
                    <h3 class="serif-font text-xl sm:text-2xl font-normal text-stone-600 mb-4 sm:mb-6"></h3>
                    <p class="text-stone-600 text-xs leading-5">© 2026 Evently. Dirancang untuk perayaan bermakna. Dikelola sempurna bagi mereka yang menghargai keindahan detail.</p>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-end">
                    <div class="space-y-4 sm:space-y-6">
                        <div class="flex flex-wrap gap-4 sm:gap-6 lg:gap-8">
                            <a href="#" class="text-stone-600 text-xs font-normal hover:text-stone-900 transition-colors">Kebijakan Privasi</a>
                            <a href="#" class="text-stone-600 text-xs font-normal hover:text-stone-900 transition-colors">Syarat Ketentuan</a>
                            <a href="#" class="text-stone-600 text-xs font-normal hover:text-stone-900 transition-colors">Kontak</a>
                        </div>
                        <div class="flex gap-3 sm:gap-4 justify-start sm:justify-end">
                            <button class="w-9 h-9 sm:w-10 sm:h-10 bg-gray-200 rounded-full flex items-center justify-center hover-lift transition-all active:scale-95">
                                <div class="w-3 h-3.5 sm:w-3.5 sm:h-4 bg-stone-600"></div>
                            </button>
                            <button class="w-9 h-9 sm:w-10 sm:h-10 bg-gray-200 rounded-full flex items-center justify-center hover-lift transition-all active:scale-95">
                                <div class="w-3 h-3 sm:w-4 sm:h-4 bg-stone-600"></div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slider = document.getElementById('hero-slider');
            const totalSlides = 3; 
            let currentIndex = 0;

            setInterval(() => {
                currentIndex = (currentIndex + 1) % totalSlides;
                slider.style.transform = `translateX(-${currentIndex * 100}%)`;
            }, 3500); 
        });
    </script>

</body>
</html>