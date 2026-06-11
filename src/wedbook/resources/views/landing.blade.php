@extends('layouts.main')

@section('content')

    {{-- ============================================================
    HERO SECTION
    ============================================================ --}}
    <section class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32 bg-[#faf9f7] overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-8 lg:gap-16 items-center">

            {{-- LEFT: Copy --}}
            <div class="space-y-5 relative z-10">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 bg-[#8b5a2b]/10 border border-[#8b5a2b]/20 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8b5a2b]"></span>
                    <span class="text-[#6b4f2e] text-xs font-medium uppercase tracking-widest">Satu Platform, Tanpa Batas
                        Acara</span>
                </div>

                <h1 class="serif-font text-4xl sm:text-5xl lg:text-6xl font-normal leading-[1.1] text-stone-900">
                    Setiap Momen<br />Berharga, Setiap<br />Acara Sempurna
                </h1>

                <p class="text-stone-600 text-base sm:text-lg leading-7 max-w-md">
                    Evently menghadirkan satu ruang digital yang cerdas untuk semua kebutuhan acara Anda — dari ulang tahun
                    dan wisuda yang meriah, hingga pernikahan sakral, seminar berbobot, dan rapat yang produktif.
                </p>

                {{-- Event Tags dengan warna aksen per tipe --}}
                <div class="flex flex-wrap gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-orange-50 border border-orange-200 text-orange-700 text-xs rounded-full font-medium">
                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18z" />
                        </svg>
                        Ulang Tahun
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 border border-blue-200 text-blue-700 text-xs rounded-full font-medium">
                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        </svg>
                        Graduation
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-pink-50 border border-pink-200 text-pink-700 text-xs rounded-full font-medium">
                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        Pernikahan
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-full font-medium">
                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Seminar
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 bg-violet-50 border border-violet-200 text-violet-700 text-xs rounded-full font-medium">
                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Rapat
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 pt-2">
                    <a href="#paket-harga"
                        class="inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 text-white rounded-xl font-medium text-sm transition-all duration-300 active:scale-95 hover:opacity-90"
                        style="background:#8b5a2b;">
                        Mulai Rencanakan Acara
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="#portofolio"
                        class="inline-flex justify-center items-center px-6 sm:px-8 py-3 sm:py-4 border border-stone-300 text-stone-700 hover:bg-stone-100 rounded-xl font-medium text-sm transition-all duration-300 active:scale-95">
                        Lihat Portofolio
                    </a>
                </div>
            </div>

            {{-- RIGHT: Image Slider Card --}}
            <div class="relative flex items-center justify-center">
                <div class="relative bg-white rounded-2xl shadow-xl p-3 z-10 w-full max-w-sm">
                    <div class="aspect-[3/2] bg-stone-200 rounded-xl overflow-hidden relative">
                        <div id="hero-slider" class="flex h-full w-full transition-transform duration-1000 ease-in-out">
                            <img src="https://images.unsplash.com/photo-1533900298318-6b8da08a523e?w=600&h=400&fit=crop"
                                alt="Graduation" class="min-w-full h-full object-cover">
                            <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=600&h=400&fit=crop"
                                alt="Seminar" class="min-w-full h-full object-cover">
                            <img src="https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=600&h=400&fit=crop"
                                alt="Pernikahan" class="min-w-full h-full object-cover">
                            <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?w=600&h=400&fit=crop"
                                alt="Ulang Tahun" class="min-w-full h-full object-cover">
                        </div>
                        <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1.5 z-10">
                            <span
                                class="hero-dot w-4 h-1.5 rounded-full bg-white opacity-100 transition-all duration-300"></span>
                            <span
                                class="hero-dot w-1.5 h-1.5 rounded-full bg-white opacity-40 transition-all duration-300"></span>
                            <span
                                class="hero-dot w-1.5 h-1.5 rounded-full bg-white opacity-40 transition-all duration-300"></span>
                            <span
                                class="hero-dot w-1.5 h-1.5 rounded-full bg-white opacity-40 transition-all duration-300"></span>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 divide-x divide-stone-100 mt-3 pb-1">

                        {{-- Stat 1: Kepuasan — dari % check-in DB, klik ke ulasan klien --}}
                        <a href="#testimoni" title="Lihat ulasan dan kepuasan tamu kami"
                            class="text-center px-2 py-1.5 hover:bg-stone-50 rounded-lg transition-colors group cursor-pointer">
                            <p
                                class="serif-font text-xl font-normal text-stone-800 group-hover:text-[#8b5a2b] transition-colors">
                                {{ $displayAttendRate ?? '98%' }}
                            </p>
                            <p class="text-stone-500 text-[9px] uppercase tracking-wider mt-0.5">Kepuasan Tamu</p>
                        </a>

                        {{-- Stat 2: Acara dikelola — dari DB, klik ke portofolio --}}
                        <a href="#portofolio" title="Lihat portofolio acara kami"
                            class="text-center px-2 py-1.5 hover:bg-stone-50 rounded-lg transition-colors group cursor-pointer">
                            <p
                                class="serif-font text-xl font-normal text-stone-800 group-hover:text-[#8b5a2b] transition-colors">
                                {{ $displayTotalEvents ?? '2.4K+' }}
                            </p>
                            <p class="text-stone-500 text-[9px] uppercase tracking-wider mt-0.5">Acara Dikelola</p>
                        </a>

                        {{-- Stat 3: Jenis acara — selalu 5, klik ke benefit --}}
                        <a href="#benefit" title="Lihat semua jenis acara yang didukung"
                            class="text-center px-2 py-1.5 hover:bg-stone-50 rounded-lg transition-colors group cursor-pointer">
                            <p
                                class="serif-font text-xl font-normal text-stone-800 group-hover:text-[#8b5a2b] transition-colors">
                                {{ $eventTypes ?? 5 }}
                            </p>
                            <p class="text-stone-500 text-[9px] uppercase tracking-wider mt-0.5">Jenis Acara</p>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
    BENEFIT SECTION
    ============================================================ --}}
    <section id="benefit" class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-stone-100">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-10 sm:mb-12">
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900 mb-3 sm:mb-4">Benefit dan Jasa Terbaik
                </h2>
                <p class="text-stone-600 text-sm sm:text-base max-w-xl mx-auto">Solusi cerdas yang dirancang untuk semua
                    jenis acara — personal maupun profesional.</p>
            </div>

            <div
                class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 auto-rows-[minmax(200px,auto)] sm:auto-rows-[minmax(250px,auto)]">

                {{-- Card 1: Undangan Digital --}}
                <div
                    class="md:col-span-2 bg-white rounded-2xl sm:rounded-[2rem] border border-stone-200 shadow-sm flex flex-col sm:flex-row overflow-hidden hover:shadow-md transition-all duration-300">
                    <div class="p-6 sm:p-8 lg:p-10 sm:w-1/2 flex flex-col justify-center">
                        <div
                            class="w-12 h-12 bg-stone-50 rounded-xl border border-stone-100 flex items-center justify-center mb-6">
                            <svg class="w-6 h-6 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="serif-font text-xl sm:text-2xl font-normal text-stone-900 mb-3 sm:mb-4">Undangan Digital
                            & QR Pass</h3>
                        <p class="text-stone-600 text-sm mb-5 leading-relaxed">Tamu menerima link undangan digital,
                            membukanya di smartphone, lalu menampilkan QR Code unik untuk check-in — tanpa aplikasi, tanpa
                            antrean.</p>
                        <div class="flex gap-2 flex-wrap">
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-stone-100 border border-stone-200 rounded-full text-[10px] text-stone-600 font-medium">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Konfirmasi RSVP
                            </span>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-stone-100 border border-stone-200 rounded-full text-[10px] text-stone-600 font-medium">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                                Kirim Ucapan
                            </span>
                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-stone-100 border border-stone-200 rounded-full text-[10px] text-stone-600 font-medium">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Link Google Maps
                            </span>
                        </div>
                    </div>
                    <div class="sm:w-1/2 relative min-h-[250px] bg-stone-50 flex items-center justify-center p-6">
                        <div class="w-full max-w-[190px] bg-white rounded-2xl shadow-lg p-4 border border-stone-100">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0"
                                    style="background:#8b5a2b;">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-stone-900 text-[11px] font-bold leading-tight">Evently Pass</p>
                                    <p class="text-stone-400 text-[9px]">Undangan Digital</p>
                                </div>
                            </div>
                            <div class="bg-stone-50 rounded-xl p-2 mb-3 flex items-center justify-center">
                                <svg viewBox="0 0 80 80" class="w-16 h-16" fill="none">
                                    <rect x="4" y="4" width="28" height="28" rx="3" fill="#1c1917" />
                                    <rect x="9" y="9" width="18" height="18" rx="1" fill="#f5f5f4" />
                                    <rect x="13" y="13" width="10" height="10" rx="1" fill="#1c1917" />
                                    <rect x="48" y="4" width="28" height="28" rx="3" fill="#1c1917" />
                                    <rect x="53" y="9" width="18" height="18" rx="1" fill="#f5f5f4" />
                                    <rect x="57" y="13" width="10" height="10" rx="1" fill="#1c1917" />
                                    <rect x="4" y="48" width="28" height="28" rx="3" fill="#1c1917" />
                                    <rect x="9" y="53" width="18" height="18" rx="1" fill="#f5f5f4" />
                                    <rect x="13" y="57" width="10" height="10" rx="1" fill="#1c1917" />
                                    <rect x="40" y="40" width="6" height="6" fill="#1c1917" />
                                    <rect x="50" y="40" width="6" height="6" fill="#1c1917" />
                                    <rect x="60" y="40" width="6" height="6" fill="#1c1917" />
                                    <rect x="70" y="40" width="6" height="6" fill="#1c1917" />
                                    <rect x="40" y="50" width="6" height="6" fill="#1c1917" />
                                    <rect x="60" y="50" width="6" height="6" fill="#1c1917" />
                                    <rect x="40" y="60" width="6" height="6" fill="#1c1917" />
                                    <rect x="50" y="60" width="6" height="6" fill="#1c1917" />
                                    <rect x="70" y="60" width="6" height="6" fill="#1c1917" />
                                    <rect x="40" y="70" width="6" height="6" fill="#1c1917" />
                                    <rect x="60" y="70" width="6" height="6" fill="#1c1917" />
                                    <rect x="70" y="70" width="6" height="6" fill="#1c1917" />
                                </svg>
                            </div>
                            <div
                                class="bg-emerald-50 border border-emerald-200 rounded-lg px-2.5 py-1.5 flex items-center gap-1.5 mb-1.5">
                                <svg class="w-3 h-3 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                <span class="text-emerald-700 text-[9px] font-bold">Tamu Terverifikasi</span>
                            </div>
                            <p class="text-center text-stone-400 text-[9px]">Tunjukkan QR ini di pintu masuk</p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Scan Check-in --}}
                <div class="text-white rounded-2xl sm:rounded-[2rem] p-6 sm:p-8 lg:p-10 flex flex-col justify-between shadow-sm hover:shadow-md transition-all duration-300"
                    style="background:#8b5a2b;">
                    <div>
                        <div
                            class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mb-4 sm:mb-6 border border-white/20">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8H3a2 2 0 00-2 2v10a2 2 0 002 2h2M5 8V6a2 2 0 012-2h10a2 2 0 012 2v2M5 8h14" />
                            </svg>
                        </div>
                        <h3 class="serif-font text-lg sm:text-2xl font-normal mb-2 sm:mb-3">Pindai Check-in Cepat</h3>
                        <p class="text-white/80 text-xs sm:text-sm leading-relaxed mb-4">Petugas pindai QR Code tamu lewat
                            kamera browser — sistem langsung memvalidasi dan mengubah status menjadi <span
                                class="font-bold text-white">HADIR</span> secara langsung.</p>
                        <div class="space-y-1.5 text-[10px] text-white/70">
                            <p class="flex items-center gap-1.5"><svg class="w-3 h-3 text-white/50 flex-shrink-0"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>QR ganda otomatis ditolak sistem</p>
                            <p class="flex items-center gap-1.5"><svg class="w-3 h-3 text-white/50 flex-shrink-0"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>Input manual jika QR tidak terbaca</p>
                        </div>
                    </div>
                    <div>
                        <div class="w-full h-1 bg-black/20 rounded-full mb-3 overflow-hidden">
                            <div class="w-[90%] h-full bg-white"></div>
                        </div>
                        <p class="text-white/90 text-[10px] font-bold uppercase tracking-wider">452 / 500 Tamu Check-in</p>
                    </div>
                </div>

                {{-- Card 3: RSVP --}}
                <div
                    class="bg-white rounded-2xl sm:rounded-[2rem] border border-stone-200 p-6 sm:p-8 lg:p-10 shadow-sm flex flex-col justify-center hover:shadow-md transition-all duration-300 relative overflow-hidden group">
                    <div
                        class="absolute -right-8 -bottom-8 w-40 h-40 bg-stone-50 rounded-full opacity-50 group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <div
                        class="w-12 h-12 bg-stone-50 text-stone-700 rounded-xl border border-stone-100 flex items-center justify-center mb-4 sm:mb-6 relative z-10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <h4 class="serif-font text-lg sm:text-xl font-normal text-stone-900 mb-1 sm:mb-2 relative z-10">
                        Konfirmasi RSVP</h4>
                    <p class="text-stone-500 text-xs sm:text-sm relative z-10 leading-relaxed">Tamu konfirmasi kehadiran
                        langsung dari halaman undangan — nama, jumlah tamu, dan status hadir tersimpan otomatis.</p>
                </div>

                {{-- Card 4: Suvenir --}}
                <div
                    class="bg-white rounded-2xl sm:rounded-[2rem] border border-stone-200 p-6 sm:p-8 lg:p-10 shadow-sm flex flex-col justify-center hover:shadow-md transition-all duration-300">
                    <div
                        class="w-12 h-12 bg-stone-50 rounded-full border border-stone-100 flex items-center justify-center mb-4 sm:mb-6">
                        <svg class="w-6 h-6 text-stone-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h4 class="serif-font text-lg sm:text-xl font-normal text-stone-900 mb-1">Pelacakan Suvenir</h4>
                    <p class="text-stone-500 text-xs sm:text-sm leading-relaxed">Pindai QR tamu saat pengambilan suvenir —
                        sistem langsung mencegah pengambilan ganda dengan peringatan otomatis.</p>
                </div>

                {{-- Card 5: Quote --}}
                <div class="bg-transparent rounded-2xl sm:rounded-[2rem] p-6 sm:p-8 flex flex-col justify-center">
                    <h4
                        class="serif-font text-lg sm:text-xl font-normal text-stone-800 italic mb-6 sm:mb-8 leading-relaxed">
                        "Detail bukanlah sekadar pelengkap. Detail adalah penentu segalanya."
                    </h4>
                    <div class="flex">
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 bg-stone-300 rounded-full border-2 border-stone-100 shadow-sm z-30">
                        </div>
                        <div
                            class="w-8 h-8 sm:w-10 sm:h-10 bg-stone-400 rounded-full border-2 border-stone-100 shadow-sm z-20 -ml-3 sm:-ml-4">
                        </div>
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-2 border-stone-100 shadow-sm z-10 -ml-3 sm:-ml-4"
                            style="background:#8b5a2b;"></div>
                    </div>
                </div>
            </div>

            {{-- Logistik Card --}}
            <div class="mt-6 sm:mt-8 bg-white rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">
                <div class="p-8 sm:p-12 lg:p-16 flex flex-col justify-between">
                    <div>
                        <h2 class="serif-font text-2xl sm:text-3xl lg:text-4xl font-normal text-stone-900 mb-4 sm:mb-6">
                            Distribusi & Pelacakan Suvenir</h2>
                        <p class="text-stone-700 text-xs sm:text-sm lg:text-base leading-6 mb-4 sm:mb-6">Petugas pindai QR
                            Code tamu saat pengambilan suvenir. Sistem langsung mencatat dan memblokir jika tamu mencoba
                            mengambil lebih dari sekali — presisi tanpa kertas, transparan tanpa keraguan.</p>
                    </div>
                    <div class="flex gap-3 sm:gap-4 lg:gap-6">
                        <div
                            class="bg-white border border-stone-200/60 p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl flex-1 hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300">
                            <p class="text-2xl sm:text-3xl font-bold tracking-tight" style="color:#8b5a2b;">250+</p>
                            <p class="text-stone-800 text-xs font-bold uppercase tracking-wider mt-1 sm:mt-2">Barang
                                Tercatat</p>
                        </div>
                        <div
                            class="bg-white border border-stone-200/60 p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl flex-1 hover:-translate-y-1.5 hover:shadow-lg transition-all duration-300">
                            <p class="text-2xl sm:text-3xl font-bold tracking-tight" style="color:#8b5a2b;">100%</p>
                            <p class="text-stone-800 text-xs font-bold uppercase tracking-wider mt-1 sm:mt-2">Akurasi
                                Pelacakan</p>
                        </div>
                    </div>
                </div>
                <div class="relative min-h-64 sm:min-h-80 bg-stone-50 flex items-center justify-center p-8">
                    <div class="w-full max-w-xs space-y-3">
                        @foreach([['Tote Bag Eksklusif', '48/50', '96%'], ['Suvenir Keramik', '120/150', '80%'], ['Buku Kenangan', '75/75', '100%']] as $item)
                            <div class="bg-white rounded-xl p-3 shadow-sm border border-stone-100 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
                                    style="background:#f5ede0;">
                                    <svg class="w-4 h-4" style="color:#8b5a2b;" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-stone-800 text-xs font-medium truncate">{{ $item[0] }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <div class="flex-1 h-1.5 bg-stone-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full" style="width: {{ $item[2] }}; background:#8b5a2b;">
                                            </div>
                                        </div>
                                        <span class="text-stone-400 text-[10px] flex-shrink-0">{{ $item[1] }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="rounded-xl p-3 flex items-center justify-between" style="background:#8b5a2b;">
                            <span class="text-white text-xs font-medium">Total Tersalurkan</span>
                            <span class="text-white text-sm font-bold">243 / 275</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================================================
    PORTFOLIO SECTION
    ============================================================ --}}
    <section id="portofolio" class="py-12 sm:py-16 bg-stone-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 sm:mb-12">
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900 mb-3 sm:mb-4">Portofolio Kami</h2>
                <p class="text-stone-600 text-sm sm:text-base">Ragam perayaan yang telah kami kelola dengan presisi dan
                    keanggunan.</p>
            </div>
        </div>

        <div id="portfolio-container" class="relative w-full overflow-hidden">
            <div id="portfolio-track"
                class="flex gap-4 sm:gap-6 px-4 sm:px-6 lg:px-8 md:px-12 lg:px-24 pb-8 sm:pb-12 transition-transform duration-500 ease-out">
            @php
                $portfolios = [
                    ['img' => 'photo-1519741497674-611481863552', 'category' => 'Pernikahan', 'title' => 'Daud & Rosa di Latar Ijen', 'color' => 'bg-pink-500'],
                    ['img' => 'https://arahjatim.com/wp-content/uploads/2025/08/public-42', 'category' => 'Graduation', 'title' => 'Wisuda BINUS University ke-70', 'color' => 'bg-blue-500'],
                    ['img' => 'photo-1530103862676-de8c9debad1d', 'category' => 'Ulang Tahun', 'title' => 'Sweet 17 Aurel — Garden Party', 'color' => 'bg-orange-500'],
                    ['img' => 'photo-1511578314322-379afb476865', 'category' => 'Rapat', 'title' => 'Konferensi Tahunan di Batu', 'color' => 'bg-violet-500'],
                    ['img' => 'photo-1540575467063-178a50c2df87', 'category' => 'Seminar', 'title' => 'Seminar Nasional Teknologi 2024', 'color' => 'bg-emerald-500'],
                ];
            @endphp

            @foreach($portfolios as $item)
                <div class="snap-center shrink-0 w-[85vw] sm:w-[90vw] md:w-[400px] relative group">
                    <div class="relative bg-white rounded-xl sm:rounded-2xl shadow-lg overflow-hidden h-64 sm:h-72 md:h-80">
                        <img src="{{ str_starts_with($item['img'], 'http') ? $item['img'] : 'https://images.unsplash.com/' . $item['img'] . '?w=500&h=400&fit=crop' }}"
                            alt="{{ $item['title'] }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                            <span
                                class="inline-block text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2">{{ $item['category'] }}</span>
                            <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">{{ $item['title'] }}
                            </h3>
                        </div>
                    </div>
                </div>
            @endforeach
            </div>
        </div>

        <div class="text-center mt-6 sm:mt-8">
            <a href="{{ route('gallery') }}"
                class="inline-flex items-center justify-center gap-2 px-8 py-3 sm:py-4 text-white rounded-xl font-medium text-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl active:scale-95"
                style="background:#8b5a2b;">
                Lihat Galeri Lengkap
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>
    </section>

    {{-- ============================================================
    TESTIMONI
    ============================================================ --}}
    @include('components.testimoni')

    {{-- ============================================================
    PAKET HARGA
    ============================================================ --}}
    <section id="paket-harga" class="px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 lg:pt-20 pb-8 sm:pb-10 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-10 sm:mb-14">
                <div
                    class="inline-flex items-center gap-2 px-4 py-1.5 bg-[#8b5a2b]/10 border border-[#8b5a2b]/20 rounded-full mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#8b5a2b]"></span>
                    <span class="text-[#6b4f2e] text-xs font-medium uppercase tracking-widest">Transparan, Tanpa Biaya
                        Tersembunyi</span>
                </div>
                <h2 class="serif-font text-3xl sm:text-4xl lg:text-5xl font-normal text-stone-900 mb-3 sm:mb-4">Pilih Paket
                    yang Tepat</h2>
                <p class="text-stone-500 text-sm sm:text-base max-w-xl mx-auto leading-relaxed">Setiap acara punya skalanya
                    sendiri. Kami siapkan tiga pilihan — dari acara intim hingga event korporat berskala besar.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 items-stretch">

                {{-- Paket Pemula --}}
                <div
                    class="bg-white border border-stone-200 rounded-2xl p-7 flex flex-col hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                    <div class="mb-5">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-3">Untuk
                            Acara Kecil &amp; Intim</span>
                        <h3 class="serif-font text-2xl font-normal text-stone-900 mb-1.5">Paket Pemula</h3>
                        <p class="text-stone-500 text-sm leading-relaxed mb-5">Sempurna untuk acara hangat hingga 150 tamu —
                            efisien, rapi, dan tetap berkesan.</p>
                        <div class="pb-5 border-b border-stone-100">
                            <div class="flex items-baseline gap-1.5">
                                <span class="serif-font text-4xl font-normal text-stone-900">Rp 2,5</span>
                                <span class="text-stone-400 text-sm">Juta / Acara</span>
                            </div>
                        </div>
                    </div>
                    <ul class="space-y-2.5 mb-7 flex-grow">
                        @foreach(['Undangan digital via WhatsApp & email', 'QR Code unik untuk setiap tamu', 'Kelola hingga 150 tamu dalam satu dasbor', 'Konfirmasi kehadiran (RSVP) dari undangan', 'Pantau status kehadiran secara langsung', 'Dukungan teknis via email'] as $f)
                            <li class="flex items-start gap-2.5">
                                <div
                                    class="w-5 h-5 rounded-full bg-stone-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5 text-stone-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="text-stone-600 text-sm leading-relaxed">{{ $f }}</span>
                            </li>
                        @endforeach
                    </ul>
                    {{-- Arahkan ke register, bukan /order/basic yang belum ada --}}
                    <a href="https://wa.me/6287872420425?text=Halo%20Evently%2C%20saya%20tertarik%20dengan%20Paket%20Pemula."
                        target="_blank"
                        class="block text-center w-full px-6 py-3 border border-stone-300 text-stone-700 rounded-xl font-medium text-sm hover:bg-stone-50 hover:border-stone-400 transition-all duration-200 active:scale-95">
                        Mulai dengan Paket Ini
                    </a>
                </div>

                {{-- Paket Profesional (featured) --}}
                <div class="bg-white border-2 rounded-2xl p-7 flex flex-col hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 relative"
                    style="border-color:#8b5a2b;">
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2">
                        <span
                            class="inline-flex items-center gap-1.5 text-white px-4 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest whitespace-nowrap"
                            style="background:#8b5a2b;">
                            <span class="w-1.5 h-1.5 rounded-full bg-white/60"></span>
                            Paling Banyak Dipilih
                        </span>
                    </div>
                    <div class="mb-5 mt-2">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest mb-3"
                            style="color:#8b5a2b;">Untuk Acara Menengah</span>
                        <h3 class="serif-font text-2xl font-normal text-stone-900 mb-1.5">Paket Profesional</h3>
                        <p class="text-stone-500 text-sm leading-relaxed mb-5">Kendali penuh atas setiap detail acara — dari
                            undangan hingga laporan akhir, semua di satu tempat.</p>
                        <div class="pb-5 border-b" style="border-color:#8b5a2b33;">
                            <div class="flex items-baseline gap-1.5">
                                <span class="serif-font text-4xl font-normal text-stone-900">Rp 5,5</span>
                                <span class="text-stone-400 text-sm">Juta / Acara</span>
                            </div>
                        </div>
                    </div>
                    <ul class="space-y-2.5 mb-7 flex-grow">
                        @foreach(['Semua keunggulan Paket Pemula', 'Kelola hingga 500 tamu undangan', 'Impor data tamu massal via Excel / CSV', 'Pindai QR suvenir — cegah pengambilan ganda', 'Denah lokasi acara interaktif untuk tamu', 'Fitur kirim ucapan dari halaman undangan', 'Laporan kehadiran lengkap pasca acara', 'Dukungan via obrolan langsung & email'] as $f)
                            <li class="flex items-start gap-2.5">
                                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                                    style="background:#8b5a2b;">
                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="text-stone-600 text-sm leading-relaxed">{{ $f }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <a href="https://wa.me/6287872420425?text=Halo%20Evently%2C%20saya%20tertarik%20dengan%20Paket%20Profesional."
                        target="_blank"
                        class="block text-center w-full px-6 py-3 text-white rounded-xl font-medium text-sm transition-all duration-200 active:scale-95 hover:opacity-90"
                        style="background:#8b5a2b;">
                        Pilih Paket Profesional
                    </a>
                </div>

                {{-- Paket Korporat --}}
                <div
                    class="bg-white border border-stone-200 rounded-2xl p-7 flex flex-col hover:shadow-md transition-all duration-300 hover:-translate-y-0.5">
                    <div class="mb-5">
                        <span class="inline-block text-[10px] font-bold uppercase tracking-widest text-stone-400 mb-3">Untuk
                            Acara Skala Besar</span>
                        <h3 class="serif-font text-2xl font-normal text-stone-900 mb-1.5">Paket Korporat</h3>
                        <p class="text-stone-500 text-sm leading-relaxed mb-5">Solusi tanpa batas untuk seminar, rapat
                            resmi, dan acara organisasi dengan ribuan peserta.</p>
                        <div class="pb-5 border-b border-stone-100">
                            <div class="flex items-baseline gap-1.5">
                                <span class="serif-font text-4xl font-normal text-stone-900">Rp 10+</span>
                                <span class="text-stone-400 text-sm">Juta / Acara</span>
                            </div>
                        </div>
                    </div>
                    <ul class="space-y-2.5 mb-7 flex-grow">
                        @foreach(['Semua keunggulan Paket Profesional', 'Jumlah tamu tidak dibatasi', 'Kelola banyak acara dalam satu dasbor', 'Alur persetujuan event oleh Super Admin', 'Tambah & atur banyak petugas check-in', 'Statistik mendalam per acara & keseluruhan', 'Dukungan prioritas 24 jam, 7 hari seminggu'] as $f)
                            <li class="flex items-start gap-2.5">
                                <div
                                    class="w-5 h-5 rounded-full bg-stone-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-2.5 h-2.5 text-stone-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="text-stone-600 text-sm leading-relaxed">{{ $f }}</span>
                            </li>
                        @endforeach
                    </ul>
                    {{-- Paket Korporat langsung ke WhatsApp karena perlu negosiasi --}}
                    <a href="https://wa.me/6287872420425?text=Halo%20Evently%2C%20saya%20tertarik%20dengan%20Paket%20Korporat."
                        target="_blank"
                        class="block text-center w-full px-6 py-3 border border-stone-300 text-stone-700 rounded-xl font-medium text-sm hover:bg-stone-50 hover:border-stone-400 transition-all duration-200 active:scale-95">
                        Diskusikan Kebutuhan Anda
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- ============================================================
    FAQ SECTION
    ============================================================ --}}
    <section id="panduan" class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-8 lg:gap-16 items-start">

            {{-- Left: Ilustrasi mockup --}}
            <div class="relative w-full hidden md:flex items-center justify-center py-8">
                <div class="absolute top-0 right-0 w-2/3 h-3/4 border-t-2 border-r-2 border-stone-200 rounded-tr-3xl"></div>

                <div class="relative z-10 w-3/5 bg-white rounded-2xl shadow-xl border border-stone-100 overflow-hidden">
                    <div class="px-5 py-4 text-white" style="background:#8b5a2b;">
                        <p class="text-white/60 text-[9px] uppercase tracking-widest mb-0.5">Evently · Undangan Digital</p>
                        <p class="text-white text-sm font-medium">Anda Diundang</p>
                    </div>
                    <div class="p-4">
                        <div class="text-center mb-4 pb-4 border-b border-stone-100">
                            <p class="serif-font text-lg text-stone-900 leading-tight mb-0.5">Wisuda Sarjana</p>
                            <p class="serif-font text-sm text-stone-500">Angkatan 2024</p>
                        </div>
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center gap-2 text-xs text-stone-600">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:#8b5a2b;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Sabtu, 22 Juni 2024
                            </div>
                            <div class="flex items-center gap-2 text-xs text-stone-600">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:#8b5a2b;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Gedung Serbaguna, Malang
                            </div>
                            <div class="flex items-center gap-2 text-xs text-stone-600">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" style="color:#8b5a2b;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Pukul 08.00 — 12.00 WIB
                            </div>
                        </div>
                        <div class="bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-emerald-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-emerald-700 text-[10px] font-bold">RSVP Dikonfirmasi · Hadir</span>
                        </div>
                    </div>
                </div>

                <div class="absolute right-0 top-1/2 -translate-y-1/2 w-[42%] z-20">
                    <div class="p-3 rounded-2xl shadow-2xl border" style="background:#f5ede0; border-color:#e8d0b0;">
                        <div class="bg-white rounded-xl p-3">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-6 h-6 rounded-md flex items-center justify-center flex-shrink-0"
                                    style="background:#8b5a2b;">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-stone-900 text-[10px] font-bold leading-none">Evently Pass</p>
                                    <p class="text-stone-400 text-[8px]">Tiket Masuk Digital</p>
                                </div>
                            </div>
                            <p class="text-stone-800 text-xs font-medium mb-0.5">Beckham Putra</p>
                            <p class="text-stone-400 text-[9px] mb-3">Tamu #0042 · 1 Orang</p>
                            <div class="bg-stone-50 rounded-lg p-2 mb-3 flex items-center justify-center">
                                <svg viewBox="0 0 64 64" class="w-16 h-16" fill="none">
                                    <rect x="2" y="2" width="22" height="22" rx="2" fill="#1c1917" />
                                    <rect x="6" y="6" width="14" height="14" rx="1" fill="#f5f5f4" />
                                    <rect x="9" y="9" width="8" height="8" rx="0.5" fill="#1c1917" />
                                    <rect x="40" y="2" width="22" height="22" rx="2" fill="#1c1917" />
                                    <rect x="44" y="6" width="14" height="14" rx="1" fill="#f5f5f4" />
                                    <rect x="47" y="9" width="8" height="8" rx="0.5" fill="#1c1917" />
                                    <rect x="2" y="40" width="22" height="22" rx="2" fill="#1c1917" />
                                    <rect x="6" y="44" width="14" height="14" rx="1" fill="#f5f5f4" />
                                    <rect x="9" y="47" width="8" height="8" rx="0.5" fill="#1c1917" />
                                    <rect x="28" y="2" width="5" height="5" fill="#1c1917" />
                                    <rect x="35" y="2" width="5" height="5" fill="#1c1917" />
                                    <rect x="28" y="9" width="5" height="5" fill="#1c1917" />
                                    <rect x="28" y="28" width="5" height="5" fill="#1c1917" />
                                    <rect x="35" y="35" width="5" height="5" fill="#1c1917" />
                                    <rect x="42" y="28" width="5" height="5" fill="#1c1917" />
                                    <rect x="49" y="28" width="5" height="5" fill="#1c1917" />
                                    <rect x="56" y="28" width="5" height="5" fill="#1c1917" />
                                    <rect x="42" y="42" width="5" height="5" fill="#1c1917" />
                                    <rect x="56" y="42" width="5" height="5" fill="#1c1917" />
                                    <rect x="49" y="49" width="5" height="5" fill="#1c1917" />
                                    <rect x="42" y="56" width="5" height="5" fill="#1c1917" />
                                    <rect x="56" y="56" width="5" height="5" fill="#1c1917" />
                                </svg>
                            </div>
                            <div class="rounded-lg px-2 py-1.5 text-center" style="background:#1c1917;">
                                <p class="text-white text-[9px] font-bold uppercase tracking-wider">Tunjukkan di Pintu Masuk
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: FAQ --}}
            <div class="space-y-4 sm:space-y-6">
                <div>
                    <p class="text-stone-500 text-xs sm:text-sm font-bold uppercase tracking-wider">Pertanyaan Umum</p>
                </div>
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900">Tanya Jawab Evently</h2>

                <div class="space-y-2 pt-4">
                    @php
                        $faqs = [
                            ['q' => 'Apa itu Evently?', 'a' => 'Evently adalah platform manajemen tamu digital berbasis web. Admin dapat mengelola acara, data tamu, undangan digital, dan pengiriman undangan. Tamu menerima tautan undangan, mengisi RSVP, dan menggunakan QR Code untuk check-in di hari acara — semua tanpa aplikasi tambahan.'],
                            ['q' => 'Siapa saja yang bisa menggunakan Evently?', 'a' => 'Ada tiga peran utama: Super Admin yang mengelola sistem secara keseluruhan (kelola admin, petugas, dan persetujuan acara), Pengelola/Admin yang mengelola acara, data tamu, undangan, dan pengiriman, serta Petugas Check-in yang bertugas pindai QR tamu saat acara berlangsung.'],
                            ['q' => 'Bagaimana alur dari pembuatan acara hingga check-in?', 'a' => 'Admin membuat acara → Super Admin menyetujui → Admin menambahkan data tamu (manual atau impor Excel/CSV) → Admin membuat dan mengirim undangan digital via WhatsApp/email → Tamu membuka tautan, mengisi RSVP, dan menyimpan QR Code → Petugas pindai QR tamu di hari acara → Status "HADIR" diperbarui secara langsung di dasbor.'],
                            ['q' => 'Apakah tamu perlu mengunduh aplikasi?', 'a' => 'Tidak perlu. Tamu hanya membuka tautan undangan yang dikirim via WhatsApp atau email, mengisi RSVP, melihat informasi acara, dan menampilkan QR Code langsung dari browser smartphone mereka.'],
                            ['q' => 'Bagaimana jika tamu tidak bisa menunjukkan QR Code?', 'a' => 'Petugas Check-in dapat menggunakan fitur Input Manual — cukup ketik nama tamu di sistem, pilih dari daftar, lalu check-in dengan satu klik. Status kehadiran tetap tercatat di pangkalan data secara langsung.'],
                            ['q' => 'Bisakah tamu mengambil suvenir lebih dari sekali?', 'a' => 'Tidak bisa. Saat pengambilan suvenir, petugas pindai QR Code tamu. Jika QR Code yang sama dipindai untuk kedua kalinya, sistem langsung menampilkan peringatan dan memblokir pengambilan ganda.'],
                            ['q' => 'Bagaimana cara mengimpor data tamu dalam jumlah banyak?', 'a' => 'Admin dapat menggunakan fitur Impor Tamu dengan mengunggah file Excel atau CSV. Sistem akan membaca, memvalidasi format data, mendeteksi duplikasi, lalu menyimpan seluruh data tamu ke pangkalan data secara otomatis.'],
                            ['q' => 'Apakah tersedia laporan kehadiran setelah acara?', 'a' => 'Ya. Admin dapat melihat statistik lengkap berupa grafik dan tabel yang mencakup data acara, jumlah tamu, dan persentase kehadiran sebagai bahan evaluasi.'],
                        ];
                    @endphp

                    @foreach($faqs as $index => $faq)
                        <div class="faq-item group border-b border-stone-200 last:border-b-0">
                            <button
                                class="faq-trigger w-full py-4 flex items-start justify-between gap-4 text-left transition-colors duration-200">
                                <div class="flex items-start gap-3">
                                    <span
                                        class="serif-font text-base font-normal flex-shrink-0 leading-none mt-0.5 tabular-nums"
                                        style="color:#c4a882;">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span
                                        class="font-medium text-stone-800 text-sm sm:text-base leading-snug group-hover:text-stone-900 transition-colors duration-200">{{ $faq['q'] }}</span>
                                </div>
                                <div
                                    class="faq-icon w-6 h-6 rounded-full border border-stone-300 flex items-center justify-center flex-shrink-0 mt-0.5 transition-all duration-300">
                                    <svg class="w-3 h-3 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                        stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"
                                            class="faq-plus" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"
                                            class="faq-minus hidden" />
                                    </svg>
                                </div>
                            </button>
                            <div class="faq-content hidden pb-5 pl-9 pr-8">
                                <p class="text-stone-500 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Hero Slider
            const slider = document.getElementById('hero-slider');
            const dots = document.querySelectorAll('.hero-dot');
            if (slider) {
                let idx = 0;
                const total = slider.children.length;
                setInterval(() => {
                    idx = (idx + 1) % total;
                    slider.style.transform = `translateX(-${idx * 100}%)`;
                    dots.forEach((d, i) => {
                        d.style.opacity = i === idx ? '1' : '0.4';
                        d.style.width = i === idx ? '16px' : '6px';
                    });
                }, 3500);
            }

            // FAQ Accordion
            document.querySelectorAll('.faq-trigger').forEach(trigger => {
                trigger.addEventListener('click', function () {
                    const item = this.closest('.faq-item');
                    const content = item.querySelector('.faq-content');
                    const plus = item.querySelector('.faq-plus');
                    const minus = item.querySelector('.faq-minus');
                    const isOpen = !content.classList.contains('hidden');

                    document.querySelectorAll('.faq-item').forEach(i => {
                        i.querySelector('.faq-content').classList.add('hidden');
                        i.querySelector('.faq-plus').classList.remove('hidden');
                        i.querySelector('.faq-minus').classList.add('hidden');
                        i.querySelector('.faq-icon').style.borderColor = '';
                        i.querySelector('.faq-icon').style.background = '';
                    });

                    if (!isOpen) {
                        content.classList.remove('hidden');
                        plus.classList.add('hidden');
                        minus.classList.remove('hidden');
                        item.querySelector('.faq-icon').style.borderColor = '#8b5a2b';
                        item.querySelector('.faq-icon').style.background = '#f5ede0';
                        item.querySelector('.faq-icon svg').style.color = '#8b5a2b';
                    }
                });
            });

            // Portfolio Slider
            const portfolioTrack = document.getElementById('portfolio-track');
            const portfolioContainer = document.getElementById('portfolio-container');
            if (portfolioTrack && portfolioContainer) {
                const originalCards = portfolioTrack.innerHTML;
                portfolioTrack.innerHTML = originalCards + originalCards;

                let scrollAmount = 0;
                const step = 0.8; // Speed coefficient
                const speed = 20; // Ms between steps
                let isHovered = false;

                portfolioContainer.addEventListener('mouseenter', () => isHovered = true);
                portfolioContainer.addEventListener('mouseleave', () => isHovered = false);
                portfolioContainer.addEventListener('touchstart', () => isHovered = true);
                portfolioContainer.addEventListener('touchend', () => isHovered = false);

                setInterval(() => {
                    if (!isHovered) {
                        scrollAmount += step;
                        const halfWidth = portfolioTrack.scrollWidth / 2;
                        if (scrollAmount >= halfWidth) {
                            scrollAmount = 0;
                        }
                        portfolioTrack.style.transform = `translateX(-${scrollAmount}px)`;
                    }
                }, speed);
            }

        });
    </script>
@endpush