@extends('layouts.main-layout')

@section('title', $edit ? 'Edit Template' : 'Buat Template Baru')

@php
    $customFields = is_array($template->custom_fields ?? null) ? $template->custom_fields : [];
    $selectedType = old('invitation_type', $customFields['invitation_type'] ?? 'web');
    $selectedPreset = old('design_preset', $customFields['design_preset'] ?? 'midnight_elegant');
    $selectedFont = old('font', $customFields['font'] ?? 'serif');
    $accentColor = old('accent_color', $customFields['accent_color'] ?? ($presets['templates'][$selectedPreset]['accent'] ?? '#e8d6b0'));
    $textColor = old('text_color', $customFields['text_color'] ?? ($presets['templates'][$selectedPreset]['text'] ?? '#f8f4ea'));
    $namePos = json_decode($template->guest_name_position ?? '{}', true) ?: [];
    $qrPos = $customFields['qr_position'] ?? [];
    $nameX = old('guest_name_position_x', $namePos['x'] ?? 50);
    $nameY = old('guest_name_position_y', $namePos['y'] ?? 68);
    $qrX = old('qr_position_x', $qrPos['x'] ?? 50);
    $qrY = old('qr_position_y', $qrPos['y'] ?? 84);
    $eventDisplay = \App\Services\SimpleTemplateBuilder::eventDisplay($event);
@endphp

@section('styles')
    .builder-shell {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(300px, 340px);
        gap: 24px;
        align-items: start;
        width: 100%;
    }

    .builder-fields {
        min-width: 0;
    }

    .builder-panel {
        background: #ffffff;
        border: 1px solid rgba(214, 211, 209, .75);
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 8px 24px rgba(28, 25, 23, .04);
    }

    .theme-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .theme-button {
        position: relative;
        height: 210px;
        border: 1px solid #e7e5e4;
        border-radius: 16px;
        overflow: hidden;
        cursor: pointer;
        transition: border-color .16s ease, box-shadow .16s ease, transform .16s ease;
        padding: 0;
        text-align: center;
        background: transparent;
    }

    .theme-button:hover {
        transform: translateY(-1px);
        border-color: #8b6a50;
    }

    .theme-button.is-selected {
        border-color: #7a5d47;
        box-shadow: 0 0 0 3px rgba(122, 93, 71, .18);
    }

    .theme-content {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 22px;
    }

    .source-button {
        border: 1px solid #e7e5e4;
        border-radius: 14px;
        padding: 18px 20px;
        text-align: left;
        background: #fff;
        cursor: pointer;
        transition: border-color .16s ease, background .16s ease;
    }

    .source-button.is-selected {
        border-color: #7a5d47;
        background: rgba(122, 93, 71, .06);
    }

    .phone-frame {
        position: sticky;
        top: 16px;
        width: 100%;
        max-width: 340px;
        justify-self: end;
        background: #050505;
        border-radius: 28px;
        padding: 10px;
        border: 1px solid #1c1917;
        box-shadow: 0 24px 70px rgba(0, 0, 0, .22);
    }

    .phone-preview {
        position: relative;
        height: 560px;
        border-radius: 22px;
        overflow: hidden;
        background: #111827;
    }

    .preview-bg,
    .preview-shade,
    .preview-canva {
        position: absolute;
        inset: 0;
    }

    .preview-canva {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }

    .preview-top,
    .preview-guest,
    .preview-qr {
        position: absolute;
        z-index: 2;
        text-align: center;
    }

    .preview-top {
        inset-inline: 28px;
        top: 54px;
    }

    .preview-guest {
        width: 82%;
        transform: translate(-50%, -50%);
    }

    .preview-qr {
        transform: translate(-50%, -50%);
        background: #fff;
        border-radius: 16px;
        padding: 12px;
        box-shadow: 0 20px 50px rgba(0,0,0,.18);
    }

    @media (max-width: 780px) {
        .builder-shell { grid-template-columns: 1fr; }
        .phone-frame {
            position: relative;
            top: auto;
            max-width: 380px;
            justify-self: center;
        }
    }

    @media (max-width: 760px) {
        .theme-grid { grid-template-columns: 1fr; }
    }
@endsection

@section('header')
<div>
    <div class="flex items-center gap-2 mb-1">
        <a href="{{ route('invitation-templates.index', $event) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] text-sm font-bold flex items-center gap-1">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <span class="text-stone-300">/</span>
        <span class="text-[10px] font-bold text-stone-500 uppercase tracking-widest">{{ $event->title }}</span>
    </div>
    <h2 class="serif-font text-3xl text-stone-900 font-bold">{{ $edit ? 'Edit Template' : 'Buat Template Baru' }}</h2>
</div>
<button form="templateForm" type="submit" class="flex items-center gap-2 px-5 py-2.5 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold shadow-sm">
    <i class="fas fa-save text-sm"></i> Simpan Template
</button>
@endsection

@section('content')
<form id="templateForm" method="POST" enctype="multipart/form-data" action="{{ $edit ? route('invitation-templates.update', [$event, $template]) : route('invitation-templates.store', $event) }}" class="builder-shell">
    @csrf
    @if($edit)
        @method('PUT')
    @endif

    <div class="builder-fields space-y-6">
        <section class="builder-panel">
            <h3 class="font-bold text-stone-900 mb-4">Informasi Template</h3>
            <label class="block text-sm font-bold text-stone-700 mb-2">Nama Template</label>
            <input type="text" name="template_name" value="{{ old('template_name', $template->template_name ?? '') }}" placeholder="Contoh: Rose Modern" class="w-full px-4 py-3 border border-stone-300 rounded-xl focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent" required>
            <p class="text-xs text-stone-500 mt-3">Judul acara, tanggal, venue, nama tamu, dan QR otomatis dari database.</p>
        </section>

        <section class="builder-panel">
            <h3 class="font-bold text-stone-900 mb-4">Sumber Desain</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <button type="button" class="source-button {{ $selectedType === 'web' ? 'is-selected' : '' }}" data-source="web">
                    <div class="font-bold text-stone-900">Tema Siap Pakai</div>
                    <p class="text-sm text-stone-500 mt-1">Full animasi, cover opening, detail, QR, dan RSVP.</p>
                </button>
                <button type="button" class="source-button {{ $selectedType === 'image' ? 'is-selected' : '' }}" data-source="image">
                    <div class="font-bold text-stone-900">Import Canva</div>
                    <p class="text-sm text-stone-500 mt-1">Upload export Canva lalu atur posisi nama dan QR.</p>
                </button>
            </div>
        </section>

        <section class="builder-panel" id="presetPanel">
            <h3 class="font-bold text-stone-900 mb-4">Pilih Tema</h3>
            <div class="theme-grid">
                @foreach($presets['templates'] as $key => $preset)
                    <button type="button"
                        class="theme-button {{ $selectedPreset === $key ? 'is-selected' : '' }}"
                        data-theme="{{ $key }}"
                        data-accent="{{ $preset['accent'] }}"
                        data-text="{{ $preset['text'] }}"
                        data-font="{{ $preset['font'] }}"
                        data-heading="{{ $preset['heading'] }}"
                        data-background="{{ $preset['background'] }}">
                        <div class="absolute inset-0" style="{{ $preset['background'] }}"></div>
                        <div class="theme-content">
                            <div>
                                <div class="text-[10px] uppercase tracking-widest font-bold" style="color: {{ $preset['accent'] }}">{{ $eventDisplay['eyebrow'] }}</div>
                                <div class="serif-font text-[25px] mt-3 leading-[1.12]" style="color: {{ $preset['heading'] }}">
                                    @foreach($eventDisplay['title_lines'] as $line)
                                        @if($line === '&')
                                            <span style="color: {{ $preset['accent'] }}">&amp;</span><br>
                                        @else
                                            {{ $line }}@if(!$loop->last)<br>@endif
                                        @endif
                                    @endforeach
                                </div>
                                <div class="mt-4 text-sm font-bold" style="color: {{ $preset['heading'] }}">{{ $preset['name'] }}</div>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>
        </section>

        <section class="builder-panel" id="canvaPanel">
            <h3 class="font-bold text-stone-900 mb-4">Import Desain Canva</h3>
            <input type="file" name="template_image" accept="image/*" class="block w-full text-sm text-stone-600 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:bg-[#7a5d47] file:text-white file:font-bold hover:file:bg-[#6a4f3d]">
            @if($template->template_image)
                <p class="text-xs text-stone-500 mt-3">File saat ini: {{ $template->template_image }}</p>
            @endif
        </section>

        <section class="builder-panel">
            <h3 class="font-bold text-stone-900 mb-4">Atur Posisi Data Tamu</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <label class="block">
                    <span class="text-sm font-bold text-stone-700">Nama Tamu X</span>
                    <input type="range" name="guest_name_position_x" id="nameX" min="0" max="100" value="{{ $nameX }}" class="w-full mt-2">
                </label>
                <label class="block">
                    <span class="text-sm font-bold text-stone-700">Nama Tamu Y</span>
                    <input type="range" name="guest_name_position_y" id="nameY" min="0" max="100" value="{{ $nameY }}" class="w-full mt-2">
                </label>
                <label class="block">
                    <span class="text-sm font-bold text-stone-700">QR Code X</span>
                    <input type="range" name="qr_position_x" id="qrX" min="0" max="100" value="{{ $qrX }}" class="w-full mt-2">
                </label>
                <label class="block">
                    <span class="text-sm font-bold text-stone-700">QR Code Y</span>
                    <input type="range" name="qr_position_y" id="qrY" min="0" max="100" value="{{ $qrY }}" class="w-full mt-2">
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                <label class="block">
                    <span class="text-sm font-bold text-stone-700">Warna Aksen</span>
                    <input type="color" name="accent_color" id="accentColor" value="{{ $accentColor }}" class="w-full h-12 mt-2 rounded-xl border border-stone-200">
                </label>
                <label class="block">
                    <span class="text-sm font-bold text-stone-700">Warna Teks</span>
                    <input type="color" name="text_color" id="textColor" value="{{ $textColor }}" class="w-full h-12 mt-2 rounded-xl border border-stone-200">
                </label>
            </div>

            <div class="flex flex-wrap gap-4 mt-5">
                <label class="inline-flex items-center gap-2 text-sm font-bold text-stone-700">
                    <input type="checkbox" name="include_qr_code" id="includeQr" value="1" class="rounded" {{ old('include_qr_code', $template->exists ? $template->include_qr_code : true) ? 'checked' : '' }}>
                    Tampilkan QR
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-bold text-stone-700">
                    <input type="checkbox" name="include_map_link" value="1" class="rounded" {{ old('include_map_link', $template->exists ? $template->include_map_link : true) ? 'checked' : '' }}>
                    Tampilkan Maps
                </label>
            </div>
        </section>

        <input type="hidden" name="invitation_type" id="invitationTypeInput" value="{{ $selectedType }}">
        <input type="hidden" name="design_preset" id="designPresetInput" value="{{ $selectedPreset }}">
        <input type="hidden" name="font" id="fontInput" value="{{ $selectedFont }}">
        <input type="hidden" name="qr_position" value="custom">
        <input type="hidden" name="gjs_html" id="gjsHtml">
        <input type="hidden" name="gjs_css" id="gjsCss">
        <input type="hidden" name="gjs_components" id="gjsComponents">
    </div>

    <aside class="phone-frame">
        <div class="phone-preview" id="phonePreview">
            <div class="preview-bg" id="previewBg"></div>
            <img id="canvaPreviewImg" class="preview-canva" alt="Preview Canva">
            <div class="preview-shade" id="previewShade"></div>

            <div class="preview-top">
                <div class="text-[10px] font-bold uppercase tracking-[0.28em]" style="color: var(--preview-accent)">{{ $eventDisplay['eyebrow'] }}</div>
                <div class="serif-font text-3xl leading-tight mt-5" style="color: var(--preview-heading)">
                    @foreach($eventDisplay['title_lines'] as $line)
                        @if($line === '&')
                            <span style="color: var(--preview-accent)">&amp;</span><br>
                        @else
                            {{ $line }}@if(!$loop->last)<br>@endif
                        @endif
                    @endforeach
                </div>
                <div class="mt-8 text-sm font-bold" style="color: var(--preview-text)">
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}<br>
                    {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }} WIB
                </div>
            </div>

            <div class="preview-guest" id="previewGuest">
                <div class="text-[10px] uppercase tracking-widest font-bold" style="color: var(--preview-accent)">Kepada Yth.</div>
                <div class="serif-font text-3xl font-bold mt-2" style="color: var(--preview-heading)">Nama Tamu</div>
            </div>

            <div class="preview-qr" id="previewQr">
                <div class="w-20 h-20 grid place-items-center text-stone-900 text-3xl"><i class="fas fa-qrcode"></i></div>
            </div>
        </div>
    </aside>
</form>

<script>
const themes = @json($presets['templates']);
const phonePreview = document.getElementById('phonePreview');
const previewBg = document.getElementById('previewBg');
const previewShade = document.getElementById('previewShade');
const canvaPreviewImg = document.getElementById('canvaPreviewImg');
const previewGuest = document.getElementById('previewGuest');
const previewQr = document.getElementById('previewQr');
const invitationTypeInput = document.getElementById('invitationTypeInput');
const designPresetInput = document.getElementById('designPresetInput');
const fontInput = document.getElementById('fontInput');
const accentColor = document.getElementById('accentColor');
const textColor = document.getElementById('textColor');
const nameX = document.getElementById('nameX');
const nameY = document.getElementById('nameY');
const qrX = document.getElementById('qrX');
const qrY = document.getElementById('qrY');
const includeQr = document.getElementById('includeQr');
const canvaInput = document.querySelector('input[name="template_image"]');

function setSource(type) {
    invitationTypeInput.value = type;
    document.querySelectorAll('.source-button').forEach((button) => {
        button.classList.toggle('is-selected', button.dataset.source === type);
    });
    document.getElementById('presetPanel').hidden = type === 'image';
    document.getElementById('canvaPanel').hidden = type !== 'image';
    renderPreview();
}

function setTheme(key) {
    const theme = themes[key] || themes.midnight_elegant;
    designPresetInput.value = key;
    accentColor.value = theme.accent;
    textColor.value = theme.text;
    fontInput.value = theme.font;
    document.querySelectorAll('.theme-button').forEach((button) => {
        button.classList.toggle('is-selected', button.dataset.theme === key);
    });
    renderPreview();
}

function renderPreview() {
    const type = invitationTypeInput.value;
    const theme = themes[designPresetInput.value] || themes.midnight_elegant;
    const isDark = ['midnight_elegant', 'night_luxe'].includes(designPresetInput.value);

    phonePreview.style.setProperty('--preview-accent', accentColor.value);
    phonePreview.style.setProperty('--preview-text', textColor.value);
    phonePreview.style.setProperty('--preview-heading', theme.heading || '#ffffff');

    previewBg.setAttribute('style', theme.background || 'background: #050607;');
    previewShade.style.background = isDark
        ? 'linear-gradient(180deg, rgba(0,0,0,.04), rgba(0,0,0,.56))'
        : 'linear-gradient(180deg, rgba(255,255,255,.02), rgba(255,255,255,.08))';

    canvaPreviewImg.style.display = type === 'image' && canvaPreviewImg.src ? 'block' : 'none';
    previewBg.style.display = type === 'image' && canvaPreviewImg.src ? 'none' : 'block';

    previewGuest.style.left = `${nameX.value}%`;
    previewGuest.style.top = `${nameY.value}%`;
    previewQr.style.left = `${qrX.value}%`;
    previewQr.style.top = `${qrY.value}%`;
    previewQr.hidden = !includeQr.checked;
}

document.querySelectorAll('.source-button').forEach((button) => {
    button.addEventListener('click', () => setSource(button.dataset.source));
});

document.querySelectorAll('.theme-button').forEach((button) => {
    button.addEventListener('click', () => setTheme(button.dataset.theme));
});

[accentColor, textColor, nameX, nameY, qrX, qrY, includeQr].forEach((input) => {
    input.addEventListener('input', renderPreview);
    input.addEventListener('change', renderPreview);
});

canvaInput.addEventListener('change', (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        canvaPreviewImg.src = e.target.result;
        renderPreview();
    };
    reader.readAsDataURL(file);
});

setSource(invitationTypeInput.value);
renderPreview();
</script>
@endsection
