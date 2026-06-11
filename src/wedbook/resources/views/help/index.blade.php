@extends(auth()->check() ? 'layouts.main-layout' : 'layouts.main')

@section('title', 'Pusat Bantuan')

@if(auth()->check())
@section('header')
<div>
    <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-1">Dukungan Pengguna</p>
    <h2 class="serif-font text-3xl text-stone-900 font-bold">Pusat Bantuan</h2>
</div>
<a href="{{ route('dashboard') }}" class="btn-outline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
    </svg>
    Kembali ke Dasbor
</a>
@endsection
@endif

@section('content')
<div class="max-w-6xl mx-auto space-y-6 {{ auth()->check() ? '' : 'py-12 px-4' }}">
    @if(!auth()->check())
        <div class="flex items-center justify-between border-b border-stone-200 pb-5 mb-6">
            <div>
                <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mb-1">Dukungan Pengguna</p>
                <h2 class="serif-font text-3xl text-[#8b5a2b] font-bold">Pusat Bantuan</h2>
            </div>
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 px-4 py-2 border border-stone-300 rounded-xl text-sm font-semibold hover:bg-stone-100 text-stone-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Beranda
            </a>
        </div>
    @endif

    <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-6 items-center">
            <div>
                <p class="text-xs font-bold text-[#8b5a2b] uppercase tracking-widest mb-2">Apa yang bisa kami bantu?</p>
                <h3 class="text-2xl font-bold text-stone-900 mb-3">Cari solusi cepat untuk mengelola acara, tamu, undangan, dan check-in.</h3>
                <div class="relative max-w-2xl">
                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.6-5.15a6.75 6.75 0 11-13.5 0 6.75 6.75 0 0113.5 0z"/>
                    </svg>
                    <input type="text" id="helpSearch" placeholder="Cari: undangan, tamu, QR, laporan..." class="w-full pl-12 pr-4 py-3 rounded-xl border border-stone-200 bg-stone-50 text-sm focus:outline-none focus:ring-2 focus:ring-[#8b5a2b]/20 focus:border-[#8b5a2b]">
                </div>
            </div>
            <div class="rounded-2xl bg-[#f8f6f4] border border-stone-200 p-5">
                <p class="text-xs font-bold uppercase tracking-widest text-stone-500 mb-3">Butuh cepat?</p>
                <div class="space-y-3 text-sm text-stone-700">
                    <a href="{{ auth()->check() ? route('events.index') : route('login') }}" class="flex items-center justify-between rounded-xl bg-white px-4 py-3 font-bold hover:text-[#8b5a2b]">
                        Kelola acara
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ auth()->check() ? route('guests.index') : route('login') }}" class="flex items-center justify-between rounded-xl bg-white px-4 py-3 font-bold hover:text-[#8b5a2b]">
                        Tambah tamu
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ auth()->check() ? route('invitation-templates.home') : route('login') }}" class="flex items-center justify-between rounded-xl bg-white px-4 py-3 font-bold hover:text-[#8b5a2b]">
                        Buat undangan
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4" id="helpCards">
        @php
            $cards = [
                ['title' => 'Acara', 'desc' => 'Buat acara, ubah jadwal, atur venue, dan pantau status persetujuan.', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['title' => 'Daftar Tamu', 'desc' => 'Tambah tamu manual, impor data, cek RSVP, dan perbaiki nomor WhatsApp.', 'icon' => 'M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-4a4 4 0 100-8 4 4 0 000 8zm6 2a3 3 0 100-6 3 3 0 000 6z'],
                ['title' => 'Undangan', 'desc' => 'Pilih template, import Canva, atur QR, preview, dan kirim ke tamu.', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['title' => 'Check-in & Laporan', 'desc' => 'Kelola petugas scan, validasi QR, souvenir, dan ekspor laporan acara.', 'icon' => 'M9 17v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m6 0V7a2 2 0 012-2h2a2 2 0 012 2v10m4 0v-4a2 2 0 00-2-2h-2a2 2 0 00-2 2v4'],
            ];
        @endphp
        @foreach($cards as $card)
            <article class="help-card rounded-2xl border border-stone-200 bg-white p-5 shadow-sm" data-keywords="{{ strtolower($card['title'] . ' ' . $card['desc']) }}">
                <div class="w-10 h-10 rounded-xl bg-[#f5ede0] text-[#8b5a2b] grid place-items-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
                <h4 class="font-bold text-stone-900 mb-2">{{ $card['title'] }}</h4>
                <p class="text-sm text-stone-600 leading-6">{{ $card['desc'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-6">
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h3 class="text-xl font-bold text-stone-900 mb-4">Pertanyaan umum</h3>
            <div class="space-y-3" id="faqList">
                @php
                    $faqs = [
                        ['q' => 'Kenapa template undangan tidak muncul?', 'a' => 'Pastikan acara sudah dibuat, lalu masuk ke Templat Undangan, pilih acara, dan klik Buat Template Baru. Setelah disimpan, template akan muncul di daftar template acara.'],
                        ['q' => 'Bagaimana mengirim undangan ke WhatsApp?', 'a' => 'Buka daftar template acara, klik Kirim ke Tamu, lalu pilih tombol WhatsApp pada tamu yang ingin dikirim. Sistem akan menyiapkan pesan berisi link undangan.'],
                        ['q' => 'Apa fungsi QR Code?', 'a' => 'QR dipakai petugas untuk check-in tamu saat acara. Setiap tamu memiliki link dan QR unik agar data kehadiran tidak tercampur.'],
                        ['q' => 'Bagaimana ekspor laporan?', 'a' => 'Masuk ke menu Laporan, pilih data yang dibutuhkan, lalu gunakan tombol ekspor Excel untuk mengunduh rekap acara dan tamu.'],
                    ];
                @endphp
                @foreach($faqs as $faq)
                    <details class="faq-item group rounded-xl border border-stone-200 bg-stone-50 p-4" data-keywords="{{ strtolower($faq['q'] . ' ' . $faq['a']) }}">
                        <summary class="cursor-pointer list-none flex items-center justify-between gap-4 font-bold text-stone-900">
                            {{ $faq['q'] }}
                            <span class="text-[#8b5a2b] group-open:rotate-45 transition-transform">+</span>
                        </summary>
                        <p class="text-sm text-stone-600 leading-6 mt-3">{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>

        <aside class="space-y-4">
            <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h3 class="font-bold text-stone-900 mb-3">Alur cepat</h3>
                <ol class="space-y-3 text-sm text-stone-700">
                    <li class="flex gap-3"><span class="font-bold text-[#8b5a2b]">1.</span><span>Buat acara dan isi detail venue.</span></li>
                    <li class="flex gap-3"><span class="font-bold text-[#8b5a2b]">2.</span><span>Tambahkan daftar tamu.</span></li>
                    <li class="flex gap-3"><span class="font-bold text-[#8b5a2b]">3.</span><span>Buat template undangan.</span></li>
                    <li class="flex gap-3"><span class="font-bold text-[#8b5a2b]">4.</span><span>Kirim undangan dan pantau RSVP.</span></li>
                    <li class="flex gap-3"><span class="font-bold text-[#8b5a2b]">5.</span><span>Gunakan scanner untuk check-in.</span></li>
                </ol>
            </div>
            <div class="rounded-2xl border border-[#d6c4a8] bg-[#f5ede0] p-6">
                <h3 class="font-bold text-stone-900 mb-2">Masih bingung?</h3>
                <p class="text-sm text-stone-700 leading-6 mb-4">Kalau masalahnya terkait akun, nama admin, email, atau password, buka halaman pengaturan profil.</p>
                <a href="{{ auth()->check() ? route('settings') : route('login') }}" class="btn-brand w-full justify-center">Buka Pengaturan Profil</a>
            </div>
        </aside>
    </section>
</div>

<script>
const helpSearch = document.getElementById('helpSearch');
const searchableItems = document.querySelectorAll('.help-card, .faq-item');

helpSearch?.addEventListener('input', () => {
    const query = helpSearch.value.trim().toLowerCase();
    searchableItems.forEach((item) => {
        const keywords = item.dataset.keywords || '';
        item.hidden = query.length > 0 && !keywords.includes(query);
    });
});
</script>
@endsection
