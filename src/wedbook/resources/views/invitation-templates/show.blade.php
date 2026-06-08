<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} — Undangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Manrope', sans-serif;
            min-height: 100vh;
            background: {{ $template->background_color ?? '#030405' }};
            color: {{ $template->text_color ?? '#f8f4ea' }};
        }
        .serif { font-family: 'Playfair Display', Georgia, serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; color: #111 !important; }
        }
    </style>
</head>
<body>

    {{-- Navigasi cetak / tutup --}}
    <div class="no-print" style="position:fixed; top:16px; right:16px; z-index:99; display:flex; gap:8px;">
        <button onclick="window.print()"
                style="background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25); color:white;
                       padding:8px 16px; border-radius:99px; font-size:12px; font-weight:700; cursor:pointer;
                       backdrop-filter:blur(12px);">
            Cetak
        </button>
        <a href="javascript:history.back()"
           style="background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25); color:white;
                  padding:8px 16px; border-radius:99px; font-size:12px; font-weight:700; text-decoration:none;
                  backdrop-filter:blur(12px);">
            Tutup
        </a>
    </div>

    {{-- Gambar latar --}}
    @if($template->template_image)
    <div style="position:fixed; inset:0; z-index:0; pointer-events:none;">
        <img src="{{ asset('storage/' . $template->template_image) }}"
             style="width:100%; height:100%; object-fit:cover; opacity:.2;">
        <div style="position:absolute; inset:0;
                    background:linear-gradient(to bottom, rgba(0,0,0,.3), rgba(0,0,0,.7));"></div>
    </div>
    @endif

    <div style="position:relative; z-index:1; max-width:640px; margin:0 auto; padding:60px 24px;">

        {{-- Judul acara --}}
        <div style="text-align:center; margin-bottom:48px;">
            <p style="font-size:11px; font-weight:700; letter-spacing:3px; text-transform:uppercase;
                      color:{{ $template->accent_color ?? '#e8d6b0' }}; margin-bottom:16px;">
                Undangan Digital
            </p>
            <h1 class="serif" style="font-size:clamp(32px,8vw,56px); line-height:1.05;">
                {{ $event->groom_name ?? $event->title }}
                @if($event->bride_name)
                <br><span style="font-style:italic; font-weight:400; font-size:.7em; opacity:.7;">&amp;</span><br>
                {{ $event->bride_name }}
                @endif
            </h1>
        </div>

        {{-- Pesan undangan --}}
        @if($template->message)
        <div style="text-align:center; margin-bottom:40px; padding:24px;
                    background:rgba(255,255,255,.06); border-radius:20px;
                    border:1px solid {{ $template->accent_color ?? '#e8d6b0' }}22;">
            <p class="serif" style="font-size:18px; font-style:italic; line-height:1.7; opacity:.9;">
                {{ $template->message }}
            </p>
        </div>
        @endif

        {{-- Detail acara --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:40px;">
            <div style="padding:20px; border-radius:18px; background:rgba(255,255,255,.07);
                        border:1px solid rgba(255,255,255,.12); text-align:center;">
                <p style="font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase;
                          color:{{ $template->accent_color ?? '#e8d6b0' }}; margin-bottom:8px;">Tanggal</p>
                <p style="font-size:18px; font-weight:700;">
                    {{ $event->event_date->translatedFormat('l') }}
                </p>
                <p style="font-size:14px; opacity:.75;">
                    {{ $event->event_date->translatedFormat('d F Y') }}
                </p>
            </div>
            <div style="padding:20px; border-radius:18px; background:rgba(255,255,255,.07);
                        border:1px solid rgba(255,255,255,.12); text-align:center;">
                <p style="font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase;
                          color:{{ $template->accent_color ?? '#e8d6b0' }}; margin-bottom:8px;">Waktu</p>
                <p style="font-size:24px; font-weight:700;">
                    {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }}
                </p>
                <p style="font-size:13px; opacity:.6;">WIB</p>
            </div>
        </div>

        {{-- Tempat --}}
        <div style="padding:20px; border-radius:18px; margin-bottom:40px;
                    background:rgba(255,255,255,.07); border:1px solid rgba(255,255,255,.12);">
            <p style="font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase;
                      color:{{ $template->accent_color ?? '#e8d6b0' }}; margin-bottom:8px;">Tempat</p>
            <p style="font-size:18px; font-weight:700;">{{ $event->venue_name }}</p>
            @if($event->venue_address)
            <p style="font-size:14px; opacity:.7; margin-top:4px;">{{ $event->venue_address }}</p>
            @endif
            @if($template->include_map_link && $event->google_maps_link)
            <a href="{{ $event->google_maps_link }}" target="_blank"
               style="display:inline-flex; align-items:center; gap:6px; margin-top:12px;
                      padding:8px 16px; border-radius:99px; font-size:12px; font-weight:700;
                      background:{{ $template->accent_color ?? '#e8d6b0' }}; color:#111;
                      text-decoration:none;">
                📍 Buka Google Maps
            </a>
            @endif
        </div>

        {{-- Nama tamu --}}
        <div style="text-align:center; margin-bottom:32px;">
            <p style="font-size:13px; opacity:.6; letter-spacing:2px; text-transform:uppercase; margin-bottom:8px;">
                Kepada Yth.
            </p>
            <p class="serif" style="font-size:32px; font-weight:700;">{{ $guest->name }}</p>
        </div>

        {{-- QR Code --}}
        @if($template->include_qr_code)
        <div style="text-align:center; margin-bottom:40px;">
            <div style="display:inline-block; background:white; padding:16px; border-radius:18px;">
                {!! QrCode::size(180)->generate(route('invitation.show', [$event->slug, $guest->id])) !!}
            </div>
            <p style="font-size:11px; opacity:.5; margin-top:10px; letter-spacing:2px;">
                KODE LAPOR MASUK
            </p>
        </div>
        @endif

        {{-- Footer --}}
        <div style="text-align:center; padding-top:24px; border-top:1px solid rgba(255,255,255,.1);">
            <p style="font-size:11px; opacity:.4;">
                {{ $event->title }} &bull; Powered by Evently
            </p>
        </div>

    </div>
</body>
</html>