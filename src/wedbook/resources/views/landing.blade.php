@extends('layouts.main')

@section('content')
    <section class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-32 bg-stone-50 overflow-hidden">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-8 lg:gap-12 items-start">
            <div class="space-y-4 sm:space-y-6 relative z-10">
                <div class="inline-block px-4 py-1.5 bg-[#D4AF37]-600/10 rounded-full">
                    <span class="inline-block px-3 py-1 text-white text-[14px] bg-[#8b7355] rounded-full uppercase tracking-wider">
                        Platform Manajemen Premium
                    </span>
                </div>

                <h1 class="serif-font text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-normal leading-[1.1] text-stone-900">
                    Bebaskan<br/>Antrean Tamu<br/>di Hari Bahagiamu
                </h1>

                <p class="text-black-700 text-base sm:text-xl leading-6 sm:leading-7 max-w-md">
                    Mulai dari pernikahan intim hingga konferensi bergengsi, Evently menghadirkan arsitektur digital untuk merangkai momen yang tak terlupakan.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 pt-4">
                    <button class="px-6 sm:px-8 py-3 sm:py-4 bg-[#8b7355] hover:bg-[#9a836a] text-white rounded-xl border-2 border-stone-600 font-medium text-sm shadow-lg shadow-[#D4AF37]/30 transition-all active:scale-95">
                        Hubungi Kami
                    </button>
    
                    <a href="#portofolio" class="inline-flex justify-center items-center px-6 sm:px-8 py-3 sm:py-4 border-2 border-stone-800 text-stone-800 hover:bg-stone-800 hover:text-white rounded-xl font-medium text-sm transition-all active:scale-95">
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
    
    <section id="benefit" class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-stone-100">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-10 sm:mb-12">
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

            <div class="mt-6 sm:mt-8 bg-white rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">
                <div class="p-8 sm:p-12 lg:p-16 flex flex-col justify-between">
                    <div>
                        <h2 class="serif-font text-2xl sm:text-3xl lg:text-4xl font-normal text-stone-900 mb-4 sm:mb-6">Logistik Suvenir & Hadiah</h2>
                        <p class="text-stone-700 text-xs sm:text-sm lg:text-base leading-6 mb-4 sm:mb-6">
                            Kelola pemberian suvenir acara Anda dengan presisi tinggi. Sistem pelacakan kami menangani semuanya, dari pembaruan daftar hingga log distribusi fisik di pintu keluar.
                        </p>
                    </div>
                    <div class="flex gap-3 sm:gap-4 lg:gap-6">
                        <div class="bg-white border border-stone-200/60 p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl flex-1 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lg hover:bg-white hover:border-[#7a5d47]/30 group cursor-default">
                            <p class="text-2xl sm:text-3xl font-bold tracking-tight text-[#7a5d47] transition-colors duration-300 group-hover:text-[#7a5d47]">
                                250+
                            </p>
                            <p class="text-stone-800 text-xs font-bold uppercase tracking-wider mt-1 sm:mt-2">
                                Barang Tercatat
                            </p>
                    </div>
                        <div class="bg-white border border-stone-200/60 p-4 sm:p-5 lg:p-6 rounded-xl sm:rounded-2xl flex-1 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-lg hover:bg-white hover:border-[#7a5d47]/30 group cursor-default">
                            <p class="text-2xl sm:text-3xl font-bold tracking-tight text-[#7a5d47] transition-colors duration-300 group-hover:text-[#7a5d47]">
                                100%
                            </p>
                            <p class="text-stone-800 text-xs font-bold uppercase tracking-wider mt-1 sm:mt-2">
                                Akurasi Pelacakan
                            </p>
                        </div>
                    </div>
                </div>
                <div class="relative min-h-64 sm:min-h-96">
                    <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=608&h=436&fit=crop" alt="Gifts" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-stone-600/10 mix-blend-multiply"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="portofolio" class="py-12 sm:py-16 bg-stone-100 overflow-hidden">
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
                    <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=500&h=400&fit=crop" alt="Rachmad & Adeline" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-stone-900/80 via-stone-900/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-4 sm:p-6">
                        <span class="text-stone-300 text-xs uppercase tracking-wider mb-1 sm:mb-2 block">Pre-Wedding</span>
                        <h3 class="serif-font text-base sm:text-lg md:text-xl font-normal text-white">Rachmad & Adeline di TNBTS</h3>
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
        <div class="text-center mt-6 sm:mt-8">
            <a href="{{ route('gallery') }}" class="inline-flex items-center justify-center px-8 py-3 sm:py-4 bg-[#8b7355] text-white rounded-xl border-2 border-stone-600 font-medium text-sm shadow-lg shadow-stone-30 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-[#000]/10 active:scale-95">
                Lihat Galeri Lengkap
                <svg class="w-4 h-4 ml-2 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </a>
        </div>
    </section>


    @include('components.testimoni')

    <section id="paket-harga" class="px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 lg:pt-20 pb-8 sm:pb-10 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-10 sm:mb-12">
                <h2 class="serif-font text-3xl sm:text-4xl lg:text-5xl font-normal text-stone-900 mb-3 sm:mb-4">Paket Harga Terjangkau</h2>
                <p class="text-stone-700 text-sm sm:text-base max-w-2xl mx-auto">Pilih paket yang sesuai dengan kebutuhan acara Anda dan mulai ciptakan pengalaman tak terlupakan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <div class="bg-stone-50 border border-stone-200 rounded-2xl sm:rounded-3xl p-8 flex flex-col hover:shadow-lg transition-shadow duration-300">
                    <div class="mb-6">
                        <h3 class="serif-font text-2xl sm:text-3xl font-normal text-stone-900 mb-2">Paket Basic</h3>
                        <p class="text-stone-600 text-sm mb-6">Cocok untuk acara kecil dan intim</p>
                        <div class="flex items-baseline gap-2">
                            <span class="serif-font text-4xl sm:text-5xl font-normal text-stone-900">Rp 2.5</span>
                            <span class="text-stone-600 text-sm">Juta</span>
                        </div>
                    </div>

                    <ul class="space-y-3 sm:space-y-4 mb-8 flex-grow">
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

                    <a href="https://wa.me/6281234567890?text=Halo%20Evently,%20saya%20tertarik%20dengan%20Paket%20Basic%20(Rp%202.5%20Juta)" target="_blank" class="block text-center w-full px-6 py-3 border border-stone-600 text-stone-600 rounded-xl font-medium text-sm hover:bg-stone-50 transition-colors active:scale-95">
                        Pilih Paket
                    </a>
                </div>

            <div class="bg-stone-900 text-white rounded-2xl sm:rounded-3xl p-8 flex flex-col border-2 border-stone-900 hover:shadow-2xl transition-shadow duration-300 relative lg:scale-105">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-stone-600 text-white px-4 py-1 rounded-full text-xs font-medium uppercase tracking-wider">
                    Paling Populer
                </div>

                <div class="mb-6 mt-4">
                    <h3 class="serif-font text-2xl sm:text-3xl font-normal text-white mb-2">Paket Professional</h3>
                    <p class="text-white/80 text-sm mb-6">Paket lengkap untuk acara standar</p>
                    <div class="flex items-baseline gap-2">
                        <span class="serif-font text-4xl sm:text-5xl font-normal text-white">Rp 5.5</span>
                        <span class="text-white/80 text-sm">Juta</span>
                    </div>
                </div>

                <ul class="space-y-3 sm:space-y-4 mb-8 flex-grow">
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

                <a href="https://wa.me/6281234567890?text=Halo%20Evently,%20saya%20tertarik%20dengan%20Paket%20Professional%20(Rp%205.5%20Juta)" target="_blank" class="block text-center w-full px-6 py-3 bg-white text-stone-900 rounded-xl font-medium text-sm hover:bg-stone-100 transition-colors active:scale-95">
                    Pilih Paket
                </a>
            </div>

            <div class="bg-stone-50 border border-stone-200 rounded-2xl sm:rounded-3xl p-8 flex flex-col hover:shadow-lg transition-shadow duration-300">
                <div class="mb-6">
                    <h3 class="serif-font text-2xl sm:text-3xl font-normal text-stone-900 mb-2">Paket Enterprise</h3>
                    <p class="text-stone-600 text-sm mb-6">Untuk acara korporat</p>
                    <div class="flex items-baseline gap-2">
                        <span class="serif-font text-4xl sm:text-5xl font-normal text-stone-900">Rp 10+</span>
                        <span class="text-stone-600 text-sm">Juta</span>
                    </div>
                </div>

                <ul class="space-y-3 sm:space-y-4 mb-8 flex-grow">
                    <li class="flex gap-3">
                        <svg class="w-5 h-5 text-stone-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-stone-700 text-sm">Semua fitur Professional</span>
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
                        <span class="text-stone-700 text-sm">Support 24/7 Priority</span>
                    </li>
                </ul>

                <a href="https://wa.me/6281234567890?text=Halo%20Evently,%20saya%20tertarik%20dengan%20Paket%20Enterprise" target="_blank" class="block text-center w-full px-6 py-3 border border-stone-600 text-stone-600 rounded-xl font-medium text-sm hover:bg-stone-50 transition-colors active:scale-95">
                    Hubungi Kami
                </a>
            </div>
        </div>

            <div class="mt-8 sm:mt-10 bg-stone-50 border border-stone-200 rounded-2xl p-6 text-center">
                <p class="text-stone-800 font-bold text-base sm:text-xl">Bingung memilih paket yang mana? 
                    <a href="https://wa.me/6281234567890?text=Halo%20Evently,%20saya%20ingin%20berkonsultasi%20tentang%20paket%20yang%20sesuai" target="_blank" class="text-stone-600 font-bold hover:text-stone-900 underline">Hubungi tim kami</a>
                    untuk konsultasi gratis.
                </p>
            </div>
        </div>
    </section>

    <section id="panduan" class="px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-8 lg:gap-16 items-start">
            
            <div class="relative w-full py-4 pr-4 sm:pr-8 md:pr-12 hidden md:block">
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
                    <p class="text-stone-600 text-xs sm:text-sm font-bold uppercase tracking-wider">Pertanyaan Umum</p>
                </div>
                <h2 class="serif-font text-3xl sm:text-4xl font-normal text-stone-900">
                    Tanya Jawab Evently
                </h2>
                
                <!-- FAQ Accordion -->
                <div class="space-y-2 pt-4">
                    <!-- Umum & Penggunaan Dasar -->
                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Apa itu Evently?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>Platform manajemen tamu digital berbasis web yang membantu Anda mengelola undangan, check-in dengan QR Code, dan analisis real-time untuk acara sempurna tanpa antrean.</p>
                        </div>
                    </div>

                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Cocok untuk acara apa saja?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>Fleksibel untuk semua jenis acara: pernikahan, pertunangan, wisuda, konferensi korporat, reuni, hingga acara berskala besar dengan ribuan peserta.</p>
                        </div>
                    </div>

                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Perlu download aplikasi?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>Tidak perlu. Tamu hanya klik link undangan via WhatsApp/Email, lalu tunjukkan QR Code mereka di pintu masuk melalui smartphone.</p>
                        </div>
                    </div>

                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Bagaimana cara kerja QR Code check-in?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>Petugas pindai QR Code tamu dengan kamera HP/tablet. Sistem instan memvalidasi dan ubah status menjadi "Hadir" di dashboard secara real-time.</p>
                        </div>
                    </div>

                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Jika tamu lupa smartphone?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>Ada fitur Pencarian Manual. Petugas ketik nama tamu di sistem, lalu check-in manual dengan satu klik.</p>
                        </div>
                    </div>

                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Suvenir tidak terambil ganda?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>Ya. Fitur Scan Souvenir: QR Code tamu dipindai saat tukar suvenir. Jika dipindai kedua kali, sistem beri peringatan.</p>
                        </div>
                    </div>

                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Laporan kehadiran tersedia?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>Pastinya. Download laporan kehadiran (nama, jam check-in, status hadir) dalam format Excel/CSV setelah acara selesai.</p>
                        </div>
                    </div>

                    <div class="faq-item bg-stone-50 border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                        <button class="faq-trigger w-full px-4 py-3 flex items-start justify-between hover:bg-stone-100 transition-colors text-left">
                            <span class="font-medium text-stone-900 text-xs sm:text-sm pr-4">Cara pembayaran apa saja?</span>
                            <svg class="w-4 h-4 text-stone-600 flex-shrink-0 mt-0.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                            </svg>
                        </button>
                        <div class="faq-content hidden px-4 pb-3 text-stone-700 text-xs sm:text-sm leading-relaxed">
                            <p>QRIS, Virtual Account bank, dan berbagai e-Wallet. Akun aktif seketika setelah pembayaran berhasil!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Hero Image Slider Logic
            const heroSlider = document.getElementById('hero-slider');
            if(heroSlider) {
                const totalHeroSlides = 3; 
                let currentHeroIndex = 0;

                setInterval(() => {
                    currentHeroIndex = (currentHeroIndex + 1) % totalHeroSlides;
                    heroSlider.style.transform = `translateX(-${currentHeroIndex * 100}%)`;
                }, 3500); 
            }

            // Testimonial Auto-Slide Logic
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
                }, 2000); // Geser setiap 2 detik
            }

            // FAQ Accordion Logic
            const faqTriggers = document.querySelectorAll('.faq-trigger');
            faqTriggers.forEach(trigger => {
                trigger.addEventListener('click', function() {
                    const faqItem = this.closest('.faq-item');
                    const faqContent = faqItem.querySelector('.faq-content');
                    const isOpen = !faqContent.classList.contains('hidden');

                    // Close all other FAQ items
                    document.querySelectorAll('.faq-item').forEach(item => {
                        if(item !== faqItem) {
                            item.querySelector('.faq-content').classList.add('hidden');
                            item.querySelector('.faq-trigger svg').style.transform = 'rotate(0deg)';
                        }
                    });

                    // Toggle current item
                    if(isOpen) {
                        faqContent.classList.add('hidden');
                        this.querySelector('svg').style.transform = 'rotate(0deg)';
                    } else {
                        faqContent.classList.remove('hidden');
                        this.querySelector('svg').style.transform = 'rotate(180deg)';
                    }
                });
            });
        });
    </script>
@endpush