<footer class="border-t border-stone-200 bg-stone-100 px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-10 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
            <div class="max-w-md">
                <a href="{{ route('landing') }}" class="inline-flex items-center">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Evently" class="h-14 w-auto object-contain">
                </a>

                <p class="mt-4 text-sm leading-6 text-stone-600">
                    Evently membantu pengelolaan tamu acara menjadi lebih rapi melalui undangan digital, check-in QR, monitoring kehadiran, dan pelacakan suvenir.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-900">Navigasi</h3>
                <ul class="mt-4 space-y-3 text-sm text-stone-600">
                    <li><a href="{{ route('landing') }}" class="transition hover:text-stone-950">Beranda</a></li>
                    <li><a href="#benefit" class="transition hover:text-stone-950">Benefit dan Layanan</a></li>
                    <li><a href="#portofolio" class="transition hover:text-stone-950">Galeri</a></li>
                    <li><a href="#paket-harga" class="transition hover:text-stone-950">Paket Harga</a></li>
                    <li><a href="#panduan" class="transition hover:text-stone-950">Pertanyaan Umum</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-900">Layanan</h3>
                <ul class="mt-4 space-y-3 text-sm text-stone-600">
                    <li>Undangan digital</li>
                    <li>QR code check-in</li>
                    <li>Monitoring kehadiran</li>
                    <li>Pelacakan suvenir</li>
                    <li>Laporan acara</li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-wider text-stone-900">Kontak</h3>
                <div class="mt-4 space-y-3 text-sm text-stone-600">
                    <a href="https://wa.me/6281234567890"
                       target="_blank"
                       class="flex items-center gap-3 transition hover:text-stone-950">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-[#8b7355] shadow-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 0 0-1.173.417l-.97 1.293a1.125 1.125 0 0 1-1.21.38 12.035 12.035 0 0 1-7.143-7.143 1.125 1.125 0 0 1 .38-1.21l1.293-.97a1.125 1.125 0 0 0 .417-1.173L6.963 3.102A1.125 1.125 0 0 0 5.872 2.25H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                        </span>
                        <span>+62 812-3456-7890</span>
                    </a>

                    <a href="mailto:evently.support@example.com"
                       class="flex items-center gap-3 transition hover:text-stone-950">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-[#8b7355] shadow-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5A2.25 2.25 0 0 1 19.5 19.5h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-8.69 5.416a2.25 2.25 0 0 1-2.12 0L2.25 6.75" />
                            </svg>
                        </span>
                        <span>evently.support@example.com</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-3 border-t border-stone-300/70 pt-6 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; 2026 Evently. Semua hak cipta dilindungi.</p>
            <div class="flex flex-wrap gap-4">
                <a href="#panduan" class="transition hover:text-stone-900">Bantuan</a>
                <a href="{{ route('login') }}" class="transition hover:text-stone-900">Masuk</a>
            </div>
        </div>
    </div>
</footer>
