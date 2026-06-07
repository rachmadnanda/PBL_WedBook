<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} — Undangan Digital Evently</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">

    @php
        /* ── Tema berdasarkan tipe acara ─────────────────────
         * Kalau tidak ada type, fallback ke design_preset dari customFields
         */
        $eventType = strtolower($event->type ?? $event->event_type ?? '');

        // Tema otomatis per tipe acara
        $autoTheme = match(true) {
            in_array($eventType, ['pernikahan','wedding'])   => 'rose_modern',
            in_array($eventType, ['graduation','wisuda'])    => 'night_luxe',
            in_array($eventType, ['ulang_tahun','birthday']) => 'classic_gold',
            in_array($eventType, ['seminar'])                => 'sage_minimal',
            in_array($eventType, ['rapat','meeting'])        => 'midnight_elegant',
            default                                          => $customFields['design_preset'] ?? 'midnight_elegant',
        };

        $themes = [
            'midnight_elegant' => [
                'accent'  => '#e8d6b0',
                'text'    => '#f8f4ea',
                'body'    => '#030405',
                'panel'   => '#111820',
                'info'    => 'linear-gradient(180deg, #0b0f12 0%, #15100c 100%)',
                'qr'      => 'radial-gradient(circle at top, #24313a, #050607 72%)',
                'rsvp'    => 'linear-gradient(180deg, #050607 0%, #17120e 100%)',
                'overlay' => 'rgba(0,0,0,.86)',
                'label'   => 'Rapat',
            ],
            'classic_gold' => [
                'accent'  => '#f5c842',
                'text'    => '#fff7e8',
                'body'    => '#120d08',
                'panel'   => '#261a10',
                'info'    => 'linear-gradient(180deg, #21160d 0%, #3a2817 100%)',
                'qr'      => 'radial-gradient(circle at top, #5c4224, #130d08 72%)',
                'rsvp'    => 'linear-gradient(180deg, #120d08 0%, #2a1b10 100%)',
                'overlay' => 'rgba(18,13,8,.82)',
                'label'   => 'Ulang Tahun',
            ],
            'sage_minimal' => [
                'accent'  => '#a9c2a4',
                'text'    => '#f4fff1',
                'body'    => '#07100b',
                'panel'   => '#142018',
                'info'    => 'linear-gradient(180deg, #08110c 0%, #1c2d21 100%)',
                'qr'      => 'radial-gradient(circle at top, #334d38, #07100b 72%)',
                'rsvp'    => 'linear-gradient(180deg, #07100b 0%, #17261b 100%)',
                'overlay' => 'rgba(7,16,11,.82)',
                'label'   => 'Seminar',
            ],
            'rose_modern' => [
                'accent'  => '#f1a7ae',
                'text'    => '#fff5f6',
                'body'    => '#14090b',
                'panel'   => '#2a1116',
                'info'    => 'linear-gradient(180deg, #170a0d 0%, #351820 100%)',
                'qr'      => 'radial-gradient(circle at top, #5a2630, #14090b 72%)',
                'rsvp'    => 'linear-gradient(180deg, #14090b 0%, #2a1116 100%)',
                'overlay' => 'rgba(20,9,11,.82)',
                'label'   => 'Pernikahan',
            ],
            'night_luxe' => [
                'accent'  => '#7eb3f7',
                'text'    => '#f0f7ff',
                'body'    => '#080b12',
                'panel'   => '#101827',
                'info'    => 'linear-gradient(180deg, #080b12 0%, #182235 100%)',
                'qr'      => 'radial-gradient(circle at top, #263a59, #080b12 72%)',
                'rsvp'    => 'linear-gradient(180deg, #080b12 0%, #141b2a 100%)',
                'overlay' => 'rgba(8,11,18,.84)',
                'label'   => 'Graduation',
            ],
        ];

        $theme    = $themes[$autoTheme] ?? $themes['midnight_elegant'];
        $accent   = $customFields['accent_color'] ?? $theme['accent'];
        $textColor = $customFields['text_color'] ?? $theme['text'];

        $namePos  = json_decode($template->guest_name_position ?? '{}', true) ?? [];
        $namePosX = $namePos['x'] ?? 50;
        $namePosY = $namePos['y'] ?? 68;
        $qrPos    = $customFields['qr_position'] ?? [];
        $qrPosX   = $qrPos['x'] ?? 50;
        $qrPosY   = $qrPos['y'] ?? 84;

        $heroImage  = $template->template_image
            ? asset('storage/' . $template->template_image)
            : ($event->cover_image ? asset('storage/' . $event->cover_image) : null);

        $groom     = $event->groom_name ?: ($event->title);
        $bride     = $event->bride_name ?: '';
        $eventDate = \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y');
        $eventTime = \Carbon\Carbon::parse($event->event_time)->format('H:i') . ' WIB';

        // Label tipe acara untuk cover
        $typeLabel = ucfirst(str_replace('_', ' ', $eventType)) ?: 'Undangan Digital';
    @endphp

    <style>
        :root {
            --accent:       {{ $accent }};
            --text:         {{ $textColor }};
            --ink:          {{ $theme['body'] }};
            --panel:        {{ $theme['panel'] }};
            --info-bg:      {{ $theme['info'] }};
            --qr-bg:        {{ $theme['qr'] }};
            --rsvp-bg:      {{ $theme['rsvp'] }};
            --hero-overlay: {{ $theme['overlay'] }};
        }

        *, *::before, *::after { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            color: var(--text);
            background: var(--ink);
            font-family: Inter, system-ui, sans-serif;
            overflow-x: hidden;
        }
        body.locked { overflow: hidden; }
        .serif { font-family: "Playfair Display", Georgia, serif; }

        /* Bintang dekoratif */
        .stars {
            position: fixed; inset: 0; pointer-events: none; z-index: 0;
            background:
                radial-gradient(circle at 18% 25%, rgba(255,246,194,.9) 0 1px, transparent 2px),
                radial-gradient(circle at 48% 36%, rgba(149,178,255,.75) 0 1px, transparent 2px),
                radial-gradient(circle at 73% 18%, rgba(255,255,255,.6) 0 1px, transparent 2px),
                radial-gradient(circle at 84% 84%, rgba(116,147,255,.7) 0 1px, transparent 2px),
                radial-gradient(circle at 31% 71%, rgba(255,255,255,.55) 0 2px, transparent 3px);
            animation: drift 18s linear infinite;
        }
        @keyframes drift {
            from { transform: translate3d(0,0,0); opacity: .65; }
            50%  { transform: translate3d(-16px,20px,0); opacity: 1; }
            to   { transform: translate3d(0,0,0); opacity: .65; }
        }

        /* ── Cover / Sampul ─────────────────────────────── */
        .cover {
            position: fixed; inset: 0; z-index: 50;
            display: grid; grid-template-columns: 1fr minmax(360px, 34vw);
            background: #000;
            transition: transform 1s cubic-bezier(.77,0,.18,1), opacity .7s ease;
        }
        .cover.is-open { transform: translateY(-100%); opacity: 0; pointer-events: none; }

        .cover-stage {
            position: relative; display: grid; place-items: center;
            min-height: 100vh; overflow: hidden;
        }
        .cover-title { text-align: center; animation: floatIn 1.25s ease both; }
        .cover-title p { margin: 0 0 12px; font-weight: 700; font-size: 16px; color: var(--accent); letter-spacing: 2px; text-transform: uppercase; }
        .cover-title h1 { margin: 0; font-size: clamp(32px, 4.2vw, 58px); line-height: 1.05; }

        .cover-phone {
            position: relative; min-height: 100vh;
            display: flex; align-items: stretch; justify-content: center;
            overflow: hidden;
            background: linear-gradient(180deg, rgba(57,73,82,.7), rgba(0,0,0,.94));
        }
        .phone-bg {
            position: absolute; inset: 0;
            background:
                linear-gradient(180deg, rgba(24,35,42,.45), var(--hero-overlay)),
                @if($heroImage) url("{{ $heroImage }}")
                @else radial-gradient(circle at 50% 45%, rgba(255,255,255,.18), transparent 34%)
                @endif;
            background-size: cover; background-position: center;
            filter: saturate(.7); transform: scale(1.04);
        }
        .phone-hero {
            position: relative; z-index: 1; width: 100%;
            padding: 10vh 34px 40px; text-align: center;
            display: flex; flex-direction: column; align-items: center;
        }
        .phone-hero .spacer { flex: 1; }
        .phone-hero p { margin: 0 0 12px; font-weight: 700; font-size: 16px; }
        .phone-hero h1 { margin: 0; font-size: clamp(32px, 4.2vw, 48px); line-height: 1.05; }

        .guest-cover { margin-bottom: 22px; text-shadow: 0 6px 30px rgba(0,0,0,.7); }
        .guest-cover span { display: block; font-size: 13px; color: rgba(255,255,255,.7); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 2px; }
        .guest-cover strong { display: block; font-size: clamp(24px, 4vw, 38px); }

        .open-btn {
            border: 0; display: inline-flex; align-items: center; gap: 10px;
            padding: 15px 26px; border-radius: 999px;
            background: rgba(255,255,255,.92); color: #303643;
            font-weight: 800; font-size: 15px;
            box-shadow: 0 18px 45px rgba(0,0,0,.36);
            cursor: pointer; transition: transform .2s ease, background .2s ease;
        }
        .open-btn:hover { transform: translateY(-2px); background: white; }

        /* ── Konten Undangan ────────────────────────────── */
        .main { position: relative; z-index: 1; background: #07090b; }

        section { min-height: 100vh; display: grid; place-items: center; padding: 76px 22px; }

        .hero {
            position: relative; text-align: center; overflow: hidden;
            background:
                linear-gradient(180deg, rgba(0,0,0,.28), var(--hero-overlay)),
                @if($heroImage) url("{{ $heroImage }}")
                @else radial-gradient(circle at 50% 35%, rgba(72,91,104,.75), #050607 64%)
                @endif;
            background-size: cover; background-position: center;
        }

        .reveal { opacity: 0; transform: translateY(36px); transition: opacity .85s ease, transform .85s ease; }
        .reveal.in-view { opacity: 1; transform: translateY(0); }

        .hero-card { width: min(100%, 620px); padding: 26px; }
        .eyebrow {
            letter-spacing: 3px; text-transform: uppercase;
            color: var(--accent); font-size: 12px; font-weight: 800; margin-bottom: 18px;
        }
        .couple { font-size: clamp(42px, 10vw, 92px); line-height: .98; margin: 0; text-shadow: 0 14px 55px rgba(0,0,0,.82); }
        .event-date { margin-top: 24px; font-size: 18px; font-weight: 700; }

        /* Info band */
        .info-band { background: var(--info-bg); }
        .info-grid { width: min(100%, 980px); display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .info-card, .rsvp-card, .qr-card {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 22px; padding: 24px;
            backdrop-filter: blur(16px);
            box-shadow: 0 24px 70px rgba(0,0,0,.28);
        }
        .info-card span { color: var(--accent); font-weight: 800; font-size: 12px; letter-spacing: 2px; text-transform: uppercase; }
        .info-card strong { display: block; margin-top: 12px; font-size: 20px; line-height: 1.35; }
        .info-card p { color: rgba(255,255,255,.65); font-size: 14px; margin: 8px 0 0; }

        .map-btn {
            display: inline-flex; align-items: center; gap: 8px;
            margin-top: 14px; padding: 11px 18px; border-radius: 999px;
            color: #111; background: var(--accent);
            text-decoration: none; font-weight: 900; font-size: 13px;
            transition: opacity .2s;
        }
        .map-btn:hover { opacity: .85; }

        /* QR section */
        .qr-section { background: var(--qr-bg); text-align: center; }
        .qr-card { width: min(100%, 420px); }
        .qr-box {
            display: inline-block; margin: 24px 0 14px;
            padding: 16px; background: white; border-radius: 18px;
        }
        .qr-box svg { display: block; }
        .qr-code-text {
            font-size: 11px; font-weight: 900; letter-spacing: 3px;
            color: rgba(255,255,255,.5); text-transform: uppercase; margin-top: 8px;
        }

        /* RSVP section */
        .rsvp-section { background: var(--rsvp-bg); }
        .rsvp-card { width: min(100%, 640px); }
        .rsvp-card h2, .qr-card h2 { margin: 0 0 12px; font-size: clamp(32px, 6vw, 58px); line-height: 1; }
        .rsvp-card > p, .qr-card > p { color: rgba(255,255,255,.72); line-height: 1.7; }

        .status-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin: 24px 0; }
        .status-choice { position: relative; display: block; cursor: pointer; }
        .status-choice input { position: absolute; opacity: 0; }
        .status-choice span {
            display: grid; place-items: center; min-height: 58px;
            border-radius: 16px; border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.06); font-weight: 800;
            transition: all .2s ease;
        }
        .status-choice input:checked + span { background: var(--accent); color: #111; border-color: var(--accent); }

        .field {
            width: 100%; margin-bottom: 14px;
            border: 1px solid rgba(255,255,255,.18); border-radius: 16px;
            padding: 14px 16px; color: white;
            background: rgba(0,0,0,.24); font: inherit;
            transition: border-color .2s;
        }
        .field:focus { outline: none; border-color: var(--accent); }

        .submit-btn {
            width: 100%; border: 0; border-radius: 18px; padding: 16px;
            color: #111; background: white; font-weight: 900; font-size: 15px;
            cursor: pointer; transition: opacity .2s;
        }
        .submit-btn:hover { opacity: .9; }

        .success-box {
            margin-bottom: 20px; padding: 18px; border-radius: 18px;
            background: rgba(34,197,94,.14); border: 1px solid rgba(34,197,94,.32);
        }
        .change-rsvp-btn {
            border: 1px solid rgba(255,255,255,.25); background: transparent;
            color: rgba(255,255,255,.8); padding: 10px 20px; border-radius: 999px;
            font-weight: 700; font-size: 13px; cursor: pointer; transition: all .2s;
            margin-top: 12px;
        }
        .change-rsvp-btn:hover { background: rgba(255,255,255,.1); }

        @keyframes floatIn {
            from { opacity: 0; transform: translateY(24px) scale(.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (max-width: 860px) {
            .cover { grid-template-columns: 1fr; }
            .cover-stage { display: none; }
            .cover-phone { width: 100vw; }
            .info-grid, .status-grid { grid-template-columns: 1fr; }
            section { padding: 60px 18px; }
        }
    </style>
</head>
<body class="locked">
    <div class="stars"></div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
    <div style="position:fixed;top:18px;left:50%;transform:translateX(-50%);z-index:80;background:#16a34a;color:white;padding:12px 20px;border-radius:999px;font-weight:800;box-shadow:0 18px 48px rgba(0,0,0,.35);">
        {{ session('success') }}
    </div>
    @endif

    {{-- ── Sampul Undangan ──────────────────────────── --}}
    <div class="cover" id="cover">
        {{-- Kiri: Judul acara (desktop) --}}
        <div class="cover-stage">
            <div class="stars"></div>
            <div class="cover-title">
                <p>{{ $typeLabel }}</p>
                <h1 class="serif">
                    {{ $groom }}
                    @if($bride) &amp; {{ $bride }} @endif
                </h1>
            </div>
        </div>

        {{-- Kanan: Nama tamu + tombol buka --}}
        <div class="cover-phone">
            <div class="phone-bg"></div>
            <div class="phone-hero">
                <p style="color:var(--accent); letter-spacing:2px; text-transform:uppercase; font-size:12px;">{{ $typeLabel }}</p>
                <h1 class="serif">
                    {{ $groom }}
                    @if($bride) <br>&amp;<br> {{ $bride }} @endif
                </h1>
                <p style="margin-top:14px; color:rgba(255,255,255,.7);">{{ $eventDate }}</p>
                <div class="spacer"></div>
                <div class="guest-cover">
                    <span>Kepada Yth.</span>
                    <strong>{{ $guest->name }}</strong>
                </div>
                <button class="open-btn" type="button" id="openInvitation">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                    Buka Undangan
                </button>
            </div>
        </div>
    </div>

    {{-- ── Isi Undangan ─────────────────────────────── --}}
    <main class="main" id="invitationContent">

        {{-- Hero: Nama pasangan / judul acara --}}
        <section class="hero">
            <div class="hero-card reveal">
                <div class="eyebrow">{{ $typeLabel }}</div>
                <h1 class="couple serif">
                    {{ $groom }}
                    @if($bride)<br>&amp;<br>{{ $bride }}@endif
                </h1>
                <div class="event-date">{{ $eventDate }}</div>
            </div>
        </section>

        {{-- Gambar templat + nama tamu overlay (jika tipe image) --}}
        @if($invitationType === 'image' && $template->template_image)
        <section class="hero" style="background-image:linear-gradient(180deg,rgba(0,0,0,.2),rgba(0,0,0,.78)),url('{{ asset('storage/'.$template->template_image) }}');">
            <div class="reveal" style="position:relative;width:min(100%,430px);min-height:720px;">
                <div style="position:absolute;left:{{ $namePosX }}%;top:{{ $namePosY }}%;transform:translate(-50%,-50%);width:84%;text-align:center;text-shadow:0 8px 34px rgba(0,0,0,.85);">
                    <div style="font-size:12px;letter-spacing:2px;text-transform:uppercase;color:var(--accent);font-weight:900;">Kepada Yth.</div>
                    <div class="serif" style="font-size:34px;font-weight:800;">{{ $guest->name }}</div>
                </div>
                @if($template->include_qr_code)
                <div style="position:absolute;left:{{ $qrPosX }}%;top:{{ $qrPosY }}%;transform:translate(-50%,-50%);background:white;padding:10px;border-radius:14px;">
                    {!! QrCode::size(110)->generate(route('guest.show', $guest->qr_code)) !!}
                </div>
                @endif
            </div>
        </section>
        @endif

        {{-- Info acara: tanggal, waktu, tempat --}}
        <section class="info-band">
            <div class="info-grid">
                <div class="info-card reveal">
                    <span>Tanggal</span>
                    <strong>{{ $eventDate }}</strong>
                </div>
                <div class="info-card reveal">
                    <span>Waktu</span>
                    <strong>{{ $eventTime }}</strong>
                </div>
                <div class="info-card reveal">
                    <span>Tempat</span>
                    <strong>{{ $event->venue_name }}</strong>
                    <p>{{ $event->venue_address }}</p>
                    @if($template->include_map_link && $event->google_maps_link)
                    <a href="{{ $event->google_maps_link }}" target="_blank" class="map-btn">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        Buka Google Maps
                    </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- QR Code --}}
        @if($template->include_qr_code)
        <section class="qr-section">
            <div class="qr-card reveal">
                <h2 class="serif">Kode QR Anda</h2>
                <p>Tunjukkan kode ini kepada petugas saat tiba di lokasi acara untuk lapor masuk.</p>
                <div class="qr-box">
                    {!! QrCode::size(190)->generate(route('guest.show', $guest->qr_code)) !!}
                </div>
                <p class="qr-code-text">{{ $guest->qr_code }}</p>
            </div>
        </section>
        @endif

        {{-- RSVP --}}
        <section class="rsvp-section" id="rsvp">
            <div class="rsvp-card reveal">
                <h2 class="serif">Konfirmasi Kehadiran</h2>
                <p>Mohon konfirmasi kehadiran Anda agar kami dapat mempersiapkan acara dengan lebih baik.</p>

                @if($rsvp)
                <div class="success-box">
                    <strong>Terima kasih, {{ $guest->name }}.</strong><br>
                    <span style="color:rgba(255,255,255,.75);font-size:14px;">
                        Status RSVP Anda:
                        <strong>
                            @if($rsvp->attendance_status === 'hadir') Hadir
                            @elseif($rsvp->attendance_status === 'tidak_hadir') Tidak Hadir
                            @else Masih Ragu
                            @endif
                        </strong>
                        untuk {{ $rsvp->total_person }} orang.
                    </span>
                </div>
                <button onclick="document.getElementById('rsvpForm').hidden=!document.getElementById('rsvpForm').hidden"
                        class="change-rsvp-btn" type="button">
                    Ubah Konfirmasi
                </button>
                @endif

                <form action="{{ route('invitation.rsvp', [$event->slug, $guest->id]) }}"
                      method="POST" id="rsvpForm" {{ $rsvp ? 'hidden' : '' }}
                      style="margin-top:20px;">
                    @csrf
                    <div class="status-grid">
                        <label class="status-choice">
                            <input type="radio" name="attendance_status" value="hadir" required
                                   {{ ($rsvp && $rsvp->attendance_status === 'hadir') ? 'checked' : '' }}>
                            <span>Hadir ✓</span>
                        </label>
                        <label class="status-choice">
                            <input type="radio" name="attendance_status" value="tidak_hadir"
                                   {{ ($rsvp && $rsvp->attendance_status === 'tidak_hadir') ? 'checked' : '' }}>
                            <span>Tidak Hadir</span>
                        </label>
                        <label class="status-choice">
                            <input type="radio" name="attendance_status" value="ragu"
                                   {{ ($rsvp && $rsvp->attendance_status === 'ragu') ? 'checked' : '' }}>
                            <span>Masih Ragu</span>
                        </label>
                    </div>

                    <select name="total_person" class="field" required>
                        @for($i = 1; $i <= 4; $i++)
                        <option value="{{ $i }}" {{ ($rsvp && $rsvp->total_person == $i) ? 'selected' : '' }}>
                            {{ $i }} Orang
                        </option>
                        @endfor
                    </select>

                    <textarea name="message" rows="4" class="field"
                              placeholder="Ucapan dan pesan untuk {{ $groom }}{{ $bride ? ' & '.$bride : '' }}">{{ $rsvp->message ?? '' }}</textarea>

                    <button type="submit" class="submit-btn">Kirim Konfirmasi</button>
                </form>
            </div>
        </section>

    </main>

    <script>
        const cover    = document.getElementById('cover');
        const openBtn  = document.getElementById('openInvitation');
        const reveals  = document.querySelectorAll('.reveal');

        openBtn.addEventListener('click', () => {
            cover.classList.add('is-open');
            document.body.classList.remove('locked');
            setTimeout(() => {
                document.getElementById('invitationContent').scrollIntoView({ behavior: 'smooth' });
            }, 180);
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in-view'); });
        }, { threshold: .22 });

        reveals.forEach(el => observer.observe(el));
    </script>
</body>
</html>