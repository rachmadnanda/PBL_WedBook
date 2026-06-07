<nav class="sticky top-0 z-50 border-b border-stone-200/70 bg-stone-50/95 shadow-sm backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid min-h-20 grid-cols-[1fr_auto] items-center gap-4 py-3 lg:grid-cols-[220px_1fr_220px]">
            <div class="flex items-center">
                <a href="{{ route('landing') }}" class="inline-flex items-center">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Evently" class="h-14 w-auto object-contain sm:h-16">
                </a>
            </div>

            <div class="hidden items-center justify-center lg:flex">
                <div class="flex items-center gap-1 rounded-full border border-stone-200 bg-white/80 p-1 shadow-sm">
                    <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'inline-flex items-center rounded-full bg-[#8b7355]/10 px-4 py-2 text-sm font-semibold leading-5 text-[#6f5940] transition' : 'inline-flex items-center rounded-full px-4 py-2 text-sm font-medium leading-5 text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#8b7355]/30' }}">
                        Beranda
                    </a>

                    <a href="#benefit" class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium leading-5 text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#8b7355]/30">
                        Benefit
                    </a>

                    <a href="#portofolio" class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium leading-5 text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#8b7355]/30">
                        Galeri
                    </a>

                    <a href="#paket-harga" class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium leading-5 text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#8b7355]/30">
                        Harga
                    </a>

                    <a href="#panduan" class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium leading-5 text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 focus:outline-none focus:ring-2 focus:ring-[#8b7355]/30">
                        FAQ
                    </a>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <div class="hidden items-center gap-4 md:flex lg:hidden">
                    <a href="#benefit" class="text-sm font-medium text-stone-600 transition-colors hover:text-stone-950">Benefit</a>
                    <a href="#portofolio" class="text-sm font-medium text-stone-600 transition-colors hover:text-stone-950">Galeri</a>
                    <a href="#paket-harga" class="text-sm font-medium text-stone-600 transition-colors hover:text-stone-950">Harga</a>
                </div>

                <a href="{{ route('login') }}" class="inline-flex min-h-10 items-center justify-center rounded-full bg-[#8b7355] px-5 text-sm font-semibold text-white shadow-sm shadow-stone-300 transition hover:bg-[#7a6247] focus:outline-none focus:ring-2 focus:ring-[#8b7355]/40">
                    Masuk
                </a>
            </div>
        </div>
    </div>
</nav>
