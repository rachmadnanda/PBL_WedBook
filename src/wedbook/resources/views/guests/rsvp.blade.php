@extends('layouts.guest')

@section('content')
@php
    $tv = strtolower($event->type ?? $event->event_type ?? '');
    $themeMap = [
        'pernikahan'  => ['accent'=>'#EC4899','light'=>'#FDF2F8','dark'=>'#9D174D','label'=>'Pernikahan'],
        'wedding'     => ['accent'=>'#EC4899','light'=>'#FDF2F8','dark'=>'#9D174D','label'=>'Pernikahan'],
        'graduation'  => ['accent'=>'#3B82F6','light'=>'#EFF6FF','dark'=>'#1E40AF','label'=>'Graduation'],
        'wisuda'      => ['accent'=>'#3B82F6','light'=>'#EFF6FF','dark'=>'#1E40AF','label'=>'Graduation'],
        'ulang_tahun' => ['accent'=>'#F97316','light'=>'#FFF7ED','dark'=>'#C2410C','label'=>'Ulang Tahun'],
        'birthday'    => ['accent'=>'#F97316','light'=>'#FFF7ED','dark'=>'#C2410C','label'=>'Ulang Tahun'],
        'seminar'     => ['accent'=>'#22C55E','light'=>'#F0FDF4','dark'=>'#166534','label'=>'Seminar'],
        'rapat'       => ['accent'=>'#8B5CF6','light'=>'#F5F3FF','dark'=>'#5B21B6','label'=>'Rapat'],
        'meeting'     => ['accent'=>'#8B5CF6','light'=>'#F5F3FF','dark'=>'#5B21B6','label'=>'Rapat'],
    ];
    $tc = $themeMap[$tv] ?? ['accent'=>'#8B5A2B','light'=>'#F5EDE0','dark'=>'#6b4f2e','label'=>'Acara'];
@endphp

<style>
    body { font-family: 'Inter', system-ui, sans-serif; background: {{ $tc['light'] }}; min-height: 100vh; }
    .card-anim { animation: fadeUp .5s ease-out both; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:translateY(0); } }
    @media print { .no-print { display: none !important; } }
</style>

<div class="min-h-screen flex items-center justify-center p-4 py-10"
     style="background:{{ $tc['light'] }};">
    <div class="w-full max-w-md card-anim">

        {{-- ── Kartu Utama ──────────────────────────────── --}}
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            {{-- Header berwarna sesuai tipe acara --}}
            <div class="p-7 text-white text-center relative overflow-hidden"
                 style="background:{{ $tc['accent'] }};">
                {{-- Dekorasi lingkaran --}}
                <div class="absolute -top-8 -right-8 w-32 h-32 rounded-full opacity-20"
                     style="background:rgba(255,255,255,.3);"></div>
                <div class="absolute -bottom-6 -left-6 w-24 h-24 rounded-full opacity-15"
                     style="background:rgba(255,255,255,.3);"></div>

                <span class="relative z-10 inline-block text-[11px] font-bold uppercase tracking-widest mb-2 px-3 py-1 rounded-full"
                      style="background:rgba(255,255,255,.2);">
                    {{ $tc['label'] }}
                </span>
                <h1 class="relative z-10 text-2xl font-bold leading-tight">
                    {{ $event->title }}
                </h1>
                <p class="relative z-10 text-sm mt-1 opacity-80">Anda diundang untuk hadir</p>
            </div>

            <div class="p-6">

                {{-- Nama tamu --}}
                <div class="text-center mb-6 pb-6" style="border-bottom:1px solid #f0f0ef;">
                    <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color:{{ $tc['accent'] }};">
                        Kepada Yth.
                    </p>
                    <h2 class="text-2xl font-bold text-stone-900">{{ $guest->name }}</h2>
                    @if($guest->phone)
                    <p class="text-sm text-stone-500 mt-1">{{ $guest->phone }}</p>
                    @endif
                </div>

                {{-- Detail acara --}}
                <div class="space-y-3 mb-6">
                    <div class="flex items-start gap-3 p-3 rounded-xl" style="background:{{ $tc['light'] }};">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="background:{{ $tc['accent'] }};">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider" style="color:{{ $tc['dark'] }};">Tanggal & Waktu</p>
                            <p class="font-bold text-stone-900 mt-0.5">
                                {{ $event->event_date->translatedFormat('l, d F Y') }}
                            </p>
                            @if($event->event_time)
                            <p class="text-sm text-stone-600">
                                Pukul {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} WIB
                            </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-xl" style="background:{{ $tc['light'] }};">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="background:{{ $tc['accent'] }};">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold uppercase tracking-wider" style="color:{{ $tc['dark'] }};">Lokasi</p>
                            <p class="font-bold text-stone-900 mt-0.5">{{ $event->venue_name }}</p>
                            @if($event->venue_address)
                            <p class="text-sm text-stone-600">{{ $event->venue_address }}</p>
                            @endif
                            @if($event->google_maps_link)
                            <a href="{{ $event->google_maps_link }}" target="_blank"
                               class="inline-flex items-center gap-1.5 mt-2 text-xs font-bold rounded-full px-3 py-1 text-white no-print"
                               style="background:{{ $tc['accent'] }};">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                </svg>
                                Buka di Google Maps
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- QR Code --}}
                <div class="rounded-2xl p-5 mb-6 text-center" style="background:{{ $tc['light'] }}; border:1px solid {{ $tc['accent'] }}33;">
                    <p class="text-xs font-bold uppercase tracking-widest mb-3" style="color:{{ $tc['dark'] }};">
                        Kode QR Lapor Masuk
                    </p>
                    <div class="inline-block bg-white p-3 rounded-xl shadow-sm">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(180)->generate($guest->qr_code) !!}
                    </div>
                    <p class="text-[11px] font-mono mt-3 text-stone-500">{{ $guest->qr_code }}</p>
                    <p class="text-xs text-stone-400 mt-1">Tunjukkan kepada petugas saat tiba</p>
                </div>

                {{-- Status kehadiran & suvenir --}}
                <div class="grid grid-cols-2 gap-3 mb-6">
                    <div class="p-3 rounded-xl text-center" style="background:{{ $tc['light'] }};">
                        @if($guest->check_in_status)
                        <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto mb-2"
                             style="background:{{ $tc['accent'] }};">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold" style="color:{{ $tc['dark'] }};">Sudah Lapor Masuk</p>
                        @if($guest->check_in_at)
                        <p class="text-[10px] text-stone-500 mt-0.5">{{ $guest->check_in_at->format('d/m H:i') }}</p>
                        @endif
                        @else
                        <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto mb-2 bg-stone-100">
                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-stone-500">Belum Lapor Masuk</p>
                        @endif
                    </div>

                    <div class="p-3 rounded-xl text-center" style="background:{{ $tc['light'] }};">
                        @if($guest->souvenir_taken)
                        <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto mb-2"
                             style="background:#f59e0b;">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1014.625 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 109.375 7.5H12m0 0H7.875M12 7.5h4.125M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-amber-700">Suvenir Diambil</p>
                        @else
                        <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto mb-2 bg-stone-100">
                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1014.625 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 109.375 7.5H12m0 0H7.875M12 7.5h4.125M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-stone-500">Belum Ambil Suvenir</p>
                        @endif
                    </div>
                </div>

                {{-- Tombol aksi --}}
                <div class="flex gap-3 no-print">
                    <a href="https://wa.me/?text={{ urlencode('Saya diundang ke '.$event->title.'. Undangan saya: '.route('guest.show', $guest->qr_code)) }}"
                       target="_blank"
                       class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl text-white text-sm font-bold transition-opacity hover:opacity-90"
                       style="background:#22c55e;">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Bagikan
                    </a>
                    <button onclick="window.print()"
                            class="flex-1 flex items-center justify-center gap-2 py-3 rounded-xl text-sm font-bold transition-opacity hover:opacity-80"
                            style="background:{{ $tc['light'] }}; color:{{ $tc['dark'] }}; border:1px solid {{ $tc['accent'] }}44;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/>
                        </svg>
                        Cetak
                    </button>
                </div>

            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 text-center text-xs text-stone-400"
                 style="border-top:1px solid #f0f0ef; background:#fafaf9;">
                Undangan digital oleh
                <span class="font-bold" style="color:{{ $tc['accent'] }};">Evently</span>
            </div>
        </div>

    </div>
</div>
@endsection