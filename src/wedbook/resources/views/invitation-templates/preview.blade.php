@extends('layouts.main-layout')

@section('title', 'Pratinjau: ' . $template->template_name)

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Pratinjau Templat</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">{{ $template->template_name }}</p>
</div>
<div class="flex items-center gap-2">
    <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="btn-outline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
        </svg>
        Ubah Templat
    </a>
    <a href="{{ route('invitation-templates.index', $event) }}" class="btn-outline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Panel Kontrol --}}
    <div class="space-y-4">

        {{-- Pilih tamu --}}
        <div class="card p-5">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Pratinjau Tamu</h3>
            </div>
            <p class="text-xs mb-3" style="color:var(--text-hint);">
                Lihat tampilan undangan untuk tamu yang berbeda:
            </p>
            <form method="GET">
                <select name="guest_id" onchange="this.form.submit()" class="form-select">
                    @foreach($guests as $g)
                    <option value="{{ $g->id }}" {{ $g->id == $guest->id ? 'selected' : '' }}>
                        {{ $g->name }}
                    </option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- Info templat --}}
        <div class="card p-5">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Info Templat</h3>
            </div>
            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs" style="color:var(--text-hint);">QR Code</span>
                    <span class="text-xs font-bold {{ $template->include_qr_code ? 'text-green-600' : '' }}"
                          style="{{ !$template->include_qr_code ? 'color:var(--text-muted)' : '' }}">
                        {{ $template->include_qr_code ? 'Ditampilkan' : 'Disembunyikan' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-xs" style="color:var(--text-hint);">Google Maps</span>
                    <span class="text-xs font-bold {{ $template->include_map_link ? 'text-green-600' : '' }}"
                          style="{{ !$template->include_map_link ? 'color:var(--text-muted)' : '' }}">
                        {{ $template->include_map_link ? 'Ditampilkan' : 'Disembunyikan' }}
                    </span>
                </div>
                @if($template->accent_color)
                <div class="flex items-center justify-between">
                    <span class="text-xs" style="color:var(--text-hint);">Warna Aksen</span>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 rounded-full border"
                             style="background:{{ $template->accent_color }}; border-color:var(--border);"></div>
                        <span class="text-xs font-mono" style="color:var(--text-muted);">{{ $template->accent_color }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Aksi kirim --}}
        <div class="card p-5">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Kirim Undangan</h3>
            </div>
            @php
                $waNumber = preg_replace('/[^0-9]/', '', $guest->phone ?? '');
                if (str_starts_with($waNumber, '0')) $waNumber = '62' . substr($waNumber, 1);
                $invLink  = route('invitation.show', [$event->slug, $guest->id, 'template_id' => $template->id]);
                $waMsg    = "Halo {$guest->name},\n\nKami mengundang Anda untuk hadir di acara *{$event->title}*.\n\nSilakan lihat detail undangan dan konfirmasi kehadiran (RSVP) melalui tautan berikut:\n{$invLink}\n\nTerima kasih!";
                $waLink   = "https://wa.me/{$waNumber}?text=" . urlencode($waMsg);
            @endphp
            <div class="space-y-2">
                <form action="{{ route('invitation-templates.send-whatsapp', [$event, $template]) }}" method="POST"
                      onsubmit="return confirm('Kirim undangan WhatsApp ke semua tamu yang punya nomor HP? Pastikan service WhatsApp sudah login.')" class="block">
                    @csrf
                    <button type="submit"
                       class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl font-bold text-sm text-white transition-opacity hover:opacity-90"
                       style="background:#16a34a;">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3.75h6m-8.25 8.25l2.72-2.72a1.5 1.5 0 011.06-.44h7.47A4.5 4.5 0 0021 12.59V7.5A4.5 4.5 0 0016.5 3h-9A4.5 4.5 0 003 7.5v5.09a4.5 4.5 0 004.5 4.5h.25v3.16z"/>
                        </svg>
                        Kirim ke Semua Tamu
                    </button>
                </form>
                <a href="{{ $waLink }}" target="_blank"
                   class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl font-bold text-sm text-white transition-opacity hover:opacity-90"
                   style="background:#22c55e;">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Kirim via WhatsApp
                </a>
                <a href="{{ $invLink }}" target="_blank"
                   class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl font-bold text-sm transition-opacity hover:opacity-80"
                   style="background:var(--brand-light); color:var(--brand); border:1px solid var(--brand-border);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                    Buka Link Undangan
                </a>
            </div>
            <p class="text-xs mt-3" style="color:var(--text-hint);">
                Tombol semua tamu memakai service Venom lokal. Tombol per tamu tetap tersedia sebagai cadangan manual.
            </p>
            @if(!$guest->phone)
            <p class="text-xs mt-2" style="color:#f59e0b;">
                ⚠ Tamu ini belum memiliki nomor HP.
            </p>
            @endif
        </div>

    </div>

    {{-- Bingkai ponsel --}}
    <div class="lg:col-span-2 flex justify-center">
        <div class="w-[375px] flex-shrink-0">
            {{-- Frame HP --}}
            <div class="relative rounded-[3rem] p-2 shadow-2xl"
                 style="background:#1c1917; border:8px solid #292524;">
                {{-- Notch --}}
                <div class="absolute top-0 inset-x-0 h-6 flex justify-center z-10">
                    <div class="w-32 h-5 rounded-b-xl" style="background:#1c1917;"></div>
                </div>
                <iframe src="{{ route('invitation.show', [$event->slug, $guest->id, 'template_id' => $template->id]) }}"
                        frameborder="0"
                        class="w-full rounded-[2.5rem]"
                        style="height:812px; background:white;">
                </iframe>
            </div>
            <p class="text-center text-xs mt-4" style="color:var(--text-hint);">
                Tampilan sesuai yang dilihat tamu di HP mereka
            </p>
        </div>
    </div>

</div>
@endsection
