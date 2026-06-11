@php
    $presets = \App\Services\SimpleTemplateBuilder::getPresets();
    $customFields = $customFields ?? [];
    $template = $template ?? null;
    $invitationType = $customFields['invitation_type'] ?? 'web';
    $presetKey = $customFields['design_preset'] ?? 'midnight_elegant';
    $preset = $presets['templates'][$presetKey] ?? $presets['templates']['midnight_elegant'];
    $fontKey = $customFields['font'] ?? $preset['font'];
    $font = $presets['fonts'][$fontKey] ?? $presets['fonts']['serif'];
    $cleanColor = fn ($value, $fallback) => preg_match('/^#[0-9a-fA-F]{6}$/', (string) $value) ? $value : $fallback;
    $percent = fn ($value) => max(0, min(100, (float) $value));
    $accent = $cleanColor($customFields['accent_color'] ?? $preset['accent'], $preset['accent']);
    $textColor = $cleanColor($customFields['text_color'] ?? $preset['text'], $preset['text']);
    $display = \App\Services\SimpleTemplateBuilder::eventDisplay($event ?? null);
    $date = isset($event) && $event?->event_date ? \Carbon\Carbon::parse($event->event_date)->format('d F Y') : 'Tanggal acara';
    $time = isset($event) && $event?->event_time ? \Carbon\Carbon::parse($event->event_time)->format('H:i') . ' WIB' : 'Waktu acara';
    $venue = $event->venue_name ?? 'Lokasi acara';
    $namePos = $customFields['guest_name_position'] ?? [];
    if ((!is_array($namePos) || empty($namePos)) && $template?->guest_name_position) {
        $namePos = json_decode($template->guest_name_position, true) ?: [];
    }
    $qrPos = $customFields['qr_position'] ?? [];
    $nameX = $percent($namePos['x'] ?? $customFields['guest_name_position_x'] ?? 50);
    $nameY = $percent($namePos['y'] ?? $customFields['guest_name_position_y'] ?? 68);
    $qrX = $percent($qrPos['x'] ?? $customFields['qr_position_x'] ?? 50);
    $qrY = $percent($qrPos['y'] ?? $customFields['qr_position_y'] ?? 84);
    $guestName = $guestName ?? 'Nama Tamu';
    $qrHtml = $qrHtml ?? '<div class="wb-card-qr-placeholder">••<br>••<br>••</div>';
    $includeQr = $includeQr ?? true;
    $templateImageSrc = $templateImageSrc ?? null;
    $useImage = $templateImageSrc && ($invitationType === 'image' || (bool) $template?->template_image);
    $isPdf = $isPdf ?? false;
    $scope = 'wb-card-' . substr(md5($presetKey . $accent . $textColor . ($isPdf ? 'pdf' : 'web')), 0, 8);
@endphp

<style>
    {{ $font['import'] ?? '' }}
    .{{ $scope }} {
        position: relative;
        width: {{ $isPdf ? '108mm' : 'min(100%, 430px)' }};
        height: {{ $isPdf ? '192mm' : 'auto' }};
        min-height: {{ $isPdf ? '192mm' : '760px' }};
        aspect-ratio: {{ $isPdf ? 'auto' : '9 / 16' }};
        margin: 0 auto;
        overflow: hidden;
        color: {{ $textColor }};
        font-family: {!! $font['family'] !!};
        {{ $useImage ? 'background: #111;' : $preset['background'] }}
        box-shadow: {{ $isPdf ? 'none' : '0 24px 70px rgba(0,0,0,.34)' }};
    }
    .{{ $scope }} * { box-sizing: border-box; }
    .{{ $scope }} .wb-card-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 0;
    }
    .{{ $scope }} .wb-card-image-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        background: rgba(0, 0, 0, .08);
    }
    .{{ $scope }}:before {
        content: "";
        position: absolute;
        inset: {{ $isPdf ? '7mm' : '18px' }};
        border: {{ $isPdf ? '.35mm' : '1px' }} solid {{ $accent }};
        opacity: .58;
        pointer-events: none;
        z-index: 2;
    }
    .{{ $scope }} .wb-card-content {
        position: relative;
        z-index: 3;
        min-height: {{ $isPdf ? '192mm' : '760px' }};
        padding: {{ $isPdf ? '24mm 10mm 62mm' : '64px 38px 260px' }};
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .{{ $scope }} .wb-card-eyebrow,
    .{{ $scope }} .wb-card-subtitle {
        font-family: Arial, Helvetica, sans-serif;
        font-size: {{ $isPdf ? '9pt' : '11px' }};
        letter-spacing: {{ $isPdf ? '2.2pt' : '3px' }};
        text-transform: uppercase;
        color: {{ $accent }};
        font-weight: 700;
    }
    .{{ $scope }} .wb-card-eyebrow { margin-bottom: {{ $isPdf ? '10mm' : '36px' }}; }
    .{{ $scope }} .wb-card-title {
        margin: 0;
        color: {{ $preset['heading'] }};
        font-size: {{ $isPdf ? '29pt' : '44px' }};
        line-height: 1.08;
        font-weight: 700;
        max-width: {{ $isPdf ? '84mm' : '330px' }};
        overflow-wrap: anywhere;
    }
    .{{ $scope }} .wb-card-title .line,
    .{{ $scope }} .wb-card-title .amp { display: block; }
    .{{ $scope }} .wb-card-title .amp {
        color: {{ $accent }};
        font-size: {{ $isPdf ? '22pt' : '32px' }};
        margin: {{ $isPdf ? '3mm 0' : '12px 0' }};
    }
    .{{ $scope }} .wb-card-subtitle {
        margin-top: {{ $isPdf ? '6mm' : '18px' }};
        letter-spacing: {{ $isPdf ? '1.8pt' : '2px' }};
    }
    .{{ $scope }} .wb-card-details {
        margin-top: {{ $isPdf ? '9mm' : '38px' }};
        font-family: Arial, Helvetica, sans-serif;
        font-size: {{ $isPdf ? '10pt' : '13px' }};
        line-height: 1.8;
        max-width: {{ $isPdf ? '74mm' : '280px' }};
    }
    .{{ $scope }} .wb-card-bottom {
        position: absolute;
        left: 10%;
        right: 10%;
        bottom: {{ $isPdf ? '18mm' : '52px' }};
        z-index: 4;
        text-align: center;
    }
    .{{ $scope }} .wb-card-guest {
        position: static;
        transform: none;
        width: 100%;
        color: {{ $preset['heading'] }};
        text-shadow: 0 2px 14px rgba(255,255,255,.72);
    }
    .{{ $scope }} .wb-card-guest span {
        display: block;
        font-family: Arial, Helvetica, sans-serif;
        font-size: {{ $isPdf ? '8pt' : '10px' }};
        letter-spacing: {{ $isPdf ? '1.4pt' : '2px' }};
        text-transform: uppercase;
        margin-bottom: {{ $isPdf ? '2mm' : '6px' }};
        color: {{ $accent }};
        font-weight: 700;
    }
    .{{ $scope }} .wb-card-guest strong {
        display: block;
        font-size: {{ $isPdf ? '22pt' : '28px' }};
        line-height: 1.2;
        overflow-wrap: anywhere;
    }
    .{{ $scope }} .wb-card-qr {
        position: static;
        display: inline-block;
        margin-top: {{ $isPdf ? '6mm' : '16px' }};
        transform: none;
        background: rgba(255,255,255,.94);
        padding: {{ $isPdf ? '3mm' : '10px' }};
        border-radius: {{ $isPdf ? '4mm' : '12px' }};
        border: 1px solid {{ $accent }};
        box-shadow: {{ $isPdf ? 'none' : '0 10px 25px rgba(0,0,0,.14)' }};
    }
    .{{ $scope }} .wb-card-qr svg,
    .{{ $scope }} .wb-card-qr img {
        display: block;
        width: {{ $isPdf ? '28mm' : '96px' }};
        height: {{ $isPdf ? '28mm' : '96px' }};
    }
    .{{ $scope }} .wb-card-qr-placeholder {
        width: {{ $isPdf ? '28mm' : '96px' }};
        height: {{ $isPdf ? '28mm' : '96px' }};
        display: grid;
        place-items: center;
        color: #111;
        font: 900 {{ $isPdf ? '14pt' : '22px' }}/.55 Arial, sans-serif;
        letter-spacing: 3px;
    }
    @media (max-width: 480px) {
        .{{ $scope }} {
            width: min(100%, 390px);
            min-height: 693px;
        }
        .{{ $scope }} .wb-card-content {
            min-height: 693px;
            padding: 56px 30px 238px;
        }
        .{{ $scope }} .wb-card-bottom {
            bottom: 42px;
        }
    }
</style>

<div class="{{ $scope }}">
    @if($useImage)
        <img src="{{ $templateImageSrc }}" class="wb-card-bg" alt="">
        <div class="wb-card-image-overlay"></div>
    @endif

    @unless($useImage)
        <div class="wb-card-content">
            <div class="wb-card-eyebrow">{{ $display['eyebrow'] }}</div>
            <h1 class="wb-card-title">
                @foreach($display['title_lines'] as $line)
                    <span class="{{ $line === '&' ? 'amp' : 'line' }}">{{ $line }}</span>
                @endforeach
            </h1>
            <div class="wb-card-subtitle">{{ $display['subtitle'] }}</div>
            <div class="wb-card-details">
                <strong>{{ $date }}</strong><br>
                {{ $time }}<br>
                {{ $venue }}
            </div>
        </div>
    @endunless

    <div class="wb-card-bottom">
        <div class="wb-card-guest">
            <span>Kepada Yth.</span>
            <strong>{{ $guestName }}</strong>
        </div>

        @if($includeQr)
            <div class="wb-card-qr">
                {!! $qrHtml !!}
            </div>
        @endif
    </div>
</div>
