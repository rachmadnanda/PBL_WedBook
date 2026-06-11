<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $eventDisplay = \App\Services\SimpleTemplateBuilder::eventDisplay($event);
    @endphp
    <title>{{ $eventDisplay['eyebrow'] }} - {{ $eventDisplay['page_title'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">

    @php
        $themeKey = $customFields['design_preset'] ?? 'midnight_elegant';
        $themes = [
            'midnight_elegant' => [
                'accent' => '#e8d6b0',
                'text' => '#f8f4ea',
                'body' => '#030405',
                'panel' => '#111820',
                'info' => 'linear-gradient(180deg, #0b0f12 0%, #15100c 100%)',
                'qr' => 'radial-gradient(circle at top, #24313a, #050607 72%)',
                'rsvp' => 'linear-gradient(180deg, #050607 0%, #17120e 100%)',
                'overlay' => 'rgba(0,0,0,.86)',
            ],
            'classic_gold' => [
                'accent' => '#b4874b',
                'text' => '#34251b',
                'body' => '#fffaf1',
                'panel' => '#f4e5cf',
                'info' => 'linear-gradient(180deg, #fffaf1 0%, #f3e5d2 100%)',
                'qr' => 'linear-gradient(180deg, #f7ebd7 0%, #fffaf1 100%)',
                'rsvp' => 'linear-gradient(180deg, #fffaf1 0%, #ead7bd 100%)',
                'overlay' => 'rgba(255,250,241,.22)',
            ],
            'sage_minimal' => [
                'accent' => '#6f8a72',
                'text' => '#243128',
                'body' => '#f7fbf5',
                'panel' => '#dbe7d5',
                'info' => 'linear-gradient(180deg, #f7fbf5 0%, #dbe7d5 100%)',
                'qr' => 'linear-gradient(180deg, #e9f2e4 0%, #f7fbf5 100%)',
                'rsvp' => 'linear-gradient(180deg, #f7fbf5 0%, #dbe7d5 100%)',
                'overlay' => 'rgba(247,251,245,.22)',
            ],
            'rose_modern' => [
                'accent' => '#be6f75',
                'text' => '#3b2326',
                'body' => '#fff7f7',
                'panel' => '#f4d6d8',
                'info' => 'linear-gradient(180deg, #fff7f7 0%, #f4d6d8 100%)',
                'qr' => 'linear-gradient(180deg, #f9e2e4 0%, #fff7f7 100%)',
                'rsvp' => 'linear-gradient(180deg, #fff7f7 0%, #f4d6d8 100%)',
                'overlay' => 'rgba(255,247,247,.22)',
            ],
            'night_luxe' => [
                'accent' => '#d6b56d',
                'text' => '#f8efd9',
                'body' => '#080b12',
                'panel' => '#101827',
                'info' => 'linear-gradient(180deg, #080b12 0%, #182235 100%)',
                'qr' => 'radial-gradient(circle at top, #263a59, #080b12 72%)',
                'rsvp' => 'linear-gradient(180deg, #080b12 0%, #141b2a 100%)',
                'overlay' => 'rgba(8,11,18,.84)',
            ],
        ];
        $theme = $themes[$themeKey] ?? $themes['midnight_elegant'];
        $accent = $customFields['accent_color'] ?? $theme['accent'];
        $textColor = $customFields['text_color'] ?? $theme['text'];
        $namePos = json_decode($template->guest_name_position, true) ?? [];
        $namePosX = $namePos['x'] ?? 50;
        $namePosY = $namePos['y'] ?? 68;
        $qrPos = $customFields['qr_position'] ?? [];
        $qrPosX = $qrPos['x'] ?? 50;
        $qrPosY = $qrPos['y'] ?? 84;
        $heroImage = $template->template_image ? asset('storage/' . $template->template_image) : ($event->cover_image ? asset('storage/' . $event->cover_image) : null);
        $templateImageSrc = $template->template_image ? asset('storage/' . $template->template_image) : null;
        $eventDate = \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y');
        $eventTime = \Carbon\Carbon::parse($event->event_time)->format('H:i') . ' WIB';
        $cardQrHtml = $template->include_qr_code ? QrCode::size(96)->generate(route('guest.show', $guest->qr_code)) : '';
    @endphp

    <style>
        :root {
            --accent: {{ $accent }};
            --text: {{ $textColor }};
            --ink: {{ $theme['body'] }};
            --panel: {{ $theme['panel'] }};
            --info-bg: {{ $theme['info'] }};
            --qr-bg: {{ $theme['qr'] }};
            --rsvp-bg: {{ $theme['rsvp'] }};
            --hero-overlay: {{ $theme['overlay'] }};
        }

        * { box-sizing: border-box; }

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

        .stars {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(circle at 18% 25%, rgba(255, 246, 194, .9) 0 1px, transparent 2px),
                radial-gradient(circle at 48% 36%, rgba(149, 178, 255, .75) 0 1px, transparent 2px),
                radial-gradient(circle at 73% 18%, rgba(255, 255, 255, .6) 0 1px, transparent 2px),
                radial-gradient(circle at 84% 84%, rgba(116, 147, 255, .7) 0 1px, transparent 2px),
                radial-gradient(circle at 31% 71%, rgba(255, 255, 255, .55) 0 2px, transparent 3px);
            animation: drift 18s linear infinite;
        }

        @keyframes drift {
            from { transform: translate3d(0, 0, 0); opacity: .65; }
            50% { transform: translate3d(-16px, 20px, 0); opacity: 1; }
            to { transform: translate3d(0, 0, 0); opacity: .65; }
        }

        .cover {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: grid;
            grid-template-columns: 1fr minmax(360px, 34vw);
            background: var(--ink);
            transition: transform 1s cubic-bezier(.77, 0, .18, 1), opacity .7s ease;
        }

        .cover.is-open {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        .cover-stage {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 100vh;
            overflow: hidden;
        }

        .cover-title {
            text-align: center;
            animation: floatIn 1.25s ease both;
        }

        .cover-title p,
        .phone-hero p {
            margin: 0 0 12px;
            font-weight: 700;
            font-size: 16px;
        }

        .cover-title h1,
        .phone-hero h1 {
            margin: 0;
            font-size: clamp(32px, 4.2vw, 58px);
            line-height: 1.05;
        }

        .cover-phone {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 14px;
            overflow: hidden;
            background: var(--info-bg);
            padding: 16px 22px;
        }

        .phone-bg {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(180deg, rgba(24, 35, 42, .45), var(--hero-overlay)),
                @if($heroImage)
                    url("{{ $heroImage }}")
                @else
                    var(--info-bg)
                @endif;
            background-size: cover;
            background-position: center;
            filter: saturate(.7);
            transform: scale(1.04);
            display: none;
        }

        .phone-hero {
            position: relative;
            z-index: 1;
            width: min(100%, 430px);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cover-card-wrap {
            position: relative;
            z-index: 1;
            width: min(100%, 360px);
            height: min(calc(100vh - 116px), 640px);
        }

        .cover-card-wrap > div {
            width: 100% !important;
            height: 100% !important;
            min-height: 0 !important;
            box-shadow: none !important;
        }

        .cover-card-wrap .wb-card-content {
            min-height: 100% !important;
            padding-top: 56px !important;
            padding-bottom: 220px !important;
        }

        .cover-card-wrap .wb-card-bottom {
            bottom: 42px !important;
        }

        .phone-hero .spacer { flex: 1; }

        .guest-cover {
            margin-bottom: 22px;
            text-shadow: 0 6px 30px rgba(0, 0, 0, .7);
        }

        .guest-cover span {
            display: block;
            font-size: 14px;
            line-height: 1.6;
        }

        .guest-cover strong {
            display: block;
            margin-top: 10px;
            font-size: clamp(28px, 4vw, 42px);
        }

        .open-btn {
            border: 0;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 26px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .92);
            color: #303643;
            font-weight: 800;
            font-size: 15px;
            box-shadow: 0 18px 45px rgba(0,0,0,.36);
            cursor: pointer;
            transition: transform .2s ease, background .2s ease;
        }

        .open-btn:hover { transform: translateY(-2px); background: white; }

        .main {
            position: relative;
            z-index: 1;
            background: #07090b;
        }

        section {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 76px 22px;
        }

        .hero {
            position: relative;
            text-align: center;
            overflow: hidden;
            background:
                linear-gradient(180deg, rgba(0,0,0,.28), var(--hero-overlay)),
                @if($heroImage)
                    url("{{ $heroImage }}")
                @else
                    var(--info-bg)
                @endif;
            background-size: cover;
            background-position: center;
        }

        .reveal {
            opacity: 0;
            transform: translateY(36px);
            transition: opacity .85s ease, transform .85s ease;
        }

        .reveal.in-view {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-card {
            width: min(100%, 620px);
            padding: 26px;
        }

        .eyebrow {
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--accent);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .couple {
            font-size: clamp(38px, 8vw, 82px);
            line-height: .98;
            margin: 0;
            text-shadow: 0 14px 55px rgba(0,0,0,.82);
            max-width: 860px;
            overflow-wrap: anywhere;
        }

        .couple span { display: block; }
        .couple .amp { color: var(--accent); }

        .date {
            margin-top: 24px;
            font-size: 18px;
            font-weight: 700;
        }

        .info-band {
            background: var(--info-bg);
        }

        .info-grid {
            width: min(100%, 980px);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .info-card,
        .rsvp-card,
        .qr-card {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 22px;
            padding: 24px;
            backdrop-filter: blur(16px);
            box-shadow: 0 24px 70px rgba(0,0,0,.28);
        }

        .info-card span {
            color: var(--accent);
            font-weight: 800;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .info-card strong {
            display: block;
            margin-top: 12px;
            font-size: 20px;
            line-height: 1.35;
        }

        .qr-section {
            background: var(--qr-bg);
            text-align: center;
        }

        .qr-card {
            width: min(100%, 420px);
        }

        .qr-box {
            display: inline-block;
            margin: 24px 0 14px;
            padding: 16px;
            background: white;
            border-radius: 18px;
        }

        .qr-box svg { display: block; }

        .map-btn {
            display: inline-flex;
            margin-top: 18px;
            padding: 13px 18px;
            border-radius: 999px;
            color: #111;
            background: var(--accent);
            text-decoration: none;
            font-weight: 900;
        }

        .rsvp-section {
            background: var(--rsvp-bg);
        }

        .rsvp-card {
            width: min(100%, 640px);
        }

        .rsvp-card h2,
        .qr-card h2 {
            margin: 0 0 12px;
            font-size: clamp(32px, 6vw, 58px);
            line-height: 1;
        }

        .rsvp-card p,
        .qr-card p {
            color: rgba(255,255,255,.72);
            line-height: 1.7;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 24px 0;
        }

        .status-choice {
            position: relative;
            display: block;
            cursor: pointer;
        }

        .status-choice input { position: absolute; opacity: 0; }

        .status-choice span {
            display: grid;
            place-items: center;
            min-height: 58px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.06);
            font-weight: 800;
            transition: all .2s ease;
        }

        .status-choice input:checked + span {
            background: var(--accent);
            color: #111;
            border-color: var(--accent);
        }

        .field {
            width: 100%;
            margin-bottom: 14px;
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 16px;
            padding: 14px 16px;
            color: white;
            background: rgba(0,0,0,.24);
            font: inherit;
        }

        .submit-btn {
            width: 100%;
            border: 0;
            border-radius: 18px;
            padding: 16px;
            color: #111;
            background: white;
            font-weight: 900;
            cursor: pointer;
        }

        .success-box {
            margin-bottom: 20px;
            padding: 18px;
            border-radius: 18px;
            background: rgba(34, 197, 94, .14);
            border: 1px solid rgba(34, 197, 94, .32);
        }

        @keyframes floatIn {
            from { opacity: 0; transform: translateY(24px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @media (max-width: 860px) {
            .cover {
                grid-template-columns: 1fr;
            }

            .cover-stage {
                display: none;
            }

            .cover-phone {
                width: 100vw;
                padding: 0 0 14px;
            }

            .cover-card-wrap {
                width: min(100%, 430px);
                height: auto;
            }

            .cover-card-wrap > div {
                height: auto !important;
                min-height: 693px !important;
            }

            .cover-card-wrap .wb-card-content {
                min-height: 693px !important;
                padding-bottom: 238px !important;
            }

            .info-grid,
            .status-grid {
                grid-template-columns: 1fr;
            }

            section {
                padding: 60px 18px;
            }
        }
    </style>
</head>
<body class="locked">
    <div class="stars"></div>

    @if(session('success'))
        <div style="position: fixed; top: 18px; left: 50%; transform: translateX(-50%); z-index: 80; background: #16a34a; color: white; padding: 12px 18px; border-radius: 999px; font-weight: 800; box-shadow: 0 18px 48px rgba(0,0,0,.35);">
            {{ session('success') }}
        </div>
    @endif

    <div class="cover" id="cover">
        <div class="cover-stage">
            <div class="stars"></div>
            <div class="cover-title">
                <p>{{ $eventDisplay['eyebrow'] }}</p>
                <h1 class="serif">{{ $eventDisplay['page_title'] }}</h1>
            </div>
        </div>

        <div class="cover-phone">
            <div class="phone-bg"></div>
            <div class="cover-card-wrap">
                @include('invitation-templates.partials.card', [
                    'event' => $event,
                    'template' => $template,
                    'customFields' => $customFields,
                    'guestName' => $guest->name,
                    'qrHtml' => $cardQrHtml,
                    'includeQr' => $template->include_qr_code,
                    'templateImageSrc' => $templateImageSrc,
                ])
            </div>
            <div class="phone-hero">
                <button class="open-btn" type="button" id="openInvitation">
                    <span style="font-size: 22px;">&#9993;</span>
                    Open Invitation
                </button>
            </div>
        </div>
    </div>

    <main class="main" id="invitationContent">
        <section class="hero">
            <div class="hero-card reveal" style="width: min(100%, 430px); padding: 0;">
                @include('invitation-templates.partials.card', [
                    'event' => $event,
                    'template' => $template,
                    'customFields' => $customFields,
                    'guestName' => $guest->name,
                    'qrHtml' => $cardQrHtml,
                    'includeQr' => $template->include_qr_code,
                    'templateImageSrc' => $templateImageSrc,
                ])
            </div>
        </section>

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
                    <p style="margin-bottom: 0;">{{ $event->venue_address }}</p>
                    @if($template->include_map_link && $event->google_maps_link)
                        <a href="{{ $event->google_maps_link }}" target="_blank" class="map-btn">Buka Maps</a>
                    @endif
                </div>
            </div>
        </section>

        @if($template->include_qr_code)
            <section class="qr-section">
                <div class="qr-card reveal">
                    <h2 class="serif">QR Code</h2>
                    <p>Tunjukkan QR ini kepada penerima tamu saat hadir di lokasi acara.</p>
                    <div class="qr-box">
                        {!! QrCode::size(190)->generate(route('guest.show', $guest->qr_code)) !!}
                    </div>
                    <p style="font-size: 12px; font-weight: 900; letter-spacing: 2px;">{{ $guest->qr_code }}</p>
                </div>
            </section>
        @endif

        <section class="rsvp-section" id="rsvp">
            <div class="rsvp-card reveal">
                <h2 class="serif">RSVP</h2>
                <p>Mohon konfirmasi kehadiran agar kami dapat mempersiapkan acara dengan lebih baik.</p>

                @if($rsvp)
                    <div class="success-box">
                        <strong>Terima kasih, {{ $guest->name }}.</strong><br>
                        Status RSVP Anda: {{ str_replace('_', ' ', $rsvp->attendance_status) }} untuk {{ $rsvp->total_person }} orang.
                    </div>
                    <button onclick="document.getElementById('rsvpForm').hidden = !document.getElementById('rsvpForm').hidden" class="open-btn" type="button">Ubah RSVP</button>
                @endif

                <form action="{{ route('invitation.rsvp', [$event->slug, $guest->id]) }}" method="POST" id="rsvpForm" {{ $rsvp ? 'hidden' : '' }}>
                    @csrf
                    <div class="status-grid">
                        <label class="status-choice">
                            <input type="radio" name="attendance_status" value="hadir" required {{ ($rsvp && $rsvp->attendance_status === 'hadir') ? 'checked' : '' }}>
                            <span>Hadir</span>
                        </label>
                        <label class="status-choice">
                            <input type="radio" name="attendance_status" value="tidak_hadir" {{ ($rsvp && $rsvp->attendance_status === 'tidak_hadir') ? 'checked' : '' }}>
                            <span>Tidak</span>
                        </label>
                        <label class="status-choice">
                            <input type="radio" name="attendance_status" value="ragu" {{ ($rsvp && $rsvp->attendance_status === 'ragu') ? 'checked' : '' }}>
                            <span>Ragu</span>
                        </label>
                    </div>

                    <select name="total_person" class="field" required>
                        @for($i = 1; $i <= 4; $i++)
                            <option value="{{ $i }}" {{ ($rsvp && $rsvp->total_person == $i) ? 'selected' : '' }}>{{ $i }} Orang</option>
                        @endfor
                    </select>

                    <textarea name="message" rows="4" class="field" placeholder="Pesan ucapan untuk pengantin">{{ $rsvp->message ?? '' }}</textarea>

                    <button type="submit" class="submit-btn">Kirim RSVP</button>
                </form>
            </div>
        </section>
    </main>

    <script>
        const cover = document.getElementById('cover');
        const openButton = document.getElementById('openInvitation');
        const reveals = document.querySelectorAll('.reveal');

        openButton.addEventListener('click', () => {
            cover.classList.add('is-open');
            document.body.classList.remove('locked');
            setTimeout(() => document.getElementById('invitationContent').scrollIntoView({ behavior: 'smooth' }), 180);
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                }
            });
        }, { threshold: .22 });

        reveals.forEach((item) => observer.observe(item));
    </script>
</body>
</html>
