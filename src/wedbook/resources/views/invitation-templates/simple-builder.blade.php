@extends('layouts.main-layout')

@section('title', $edit ? 'Ubah Templat' : 'Buat Templat Baru')

@php
    $customFields   = is_array($template->custom_fields ?? null) ? $template->custom_fields : [];
    $selectedType   = old('invitation_type',  $customFields['invitation_type']  ?? 'web');
    $selectedPreset = old('design_preset',    $customFields['design_preset']    ?? 'midnight_elegant');
    $selectedFont   = old('font',             $customFields['font']             ?? 'serif');
    $accentColor    = old('accent_color',     $customFields['accent_color']     ?? '#e8d6b0');
    $textColor      = old('text_color',       $customFields['text_color']       ?? '#f8f4ea');
    $namePos        = json_decode($template->guest_name_position ?? '{}', true) ?: [];
    $qrPos          = $customFields['qr_position'] ?? [];
    $nameX          = old('guest_name_position_x', $namePos['x'] ?? 50);
    $nameY          = old('guest_name_position_y', $namePos['y'] ?? 68);
    $qrX            = old('qr_position_x', $qrPos['x'] ?? 50);
    $qrY            = old('qr_position_y', $qrPos['y'] ?? 84);
    $eventDisplay   = \App\Services\SimpleTemplateBuilder::eventDisplay($event);
@endphp

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">
        {{ $edit ? 'Ubah Templat' : 'Buat Templat Baru' }}
    </h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">{{ $event->title }}</p>
</div>
<div class="flex items-center gap-2">
    <a href="{{ route('invitation-templates.index', $event) }}" class="btn-outline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>
    <button form="templateForm" type="submit" class="btn-brand">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Simpan Templat
    </button>
</div>
@endsection

@section('content')
<form id="templateForm" method="POST" enctype="multipart/form-data"
      action="{{ $edit ? route('invitation-templates.update', [$event, $template]) : route('invitation-templates.store', $event) }}"
      class="grid grid-cols-1 xl:grid-cols-[1fr_440px] gap-6">
    @csrf
    @if($edit) @method('PUT') @endif

    {{-- ── Kolom Kiri: Form ───────────────────────────── --}}
    <div class="space-y-5">

        {{-- Nama Templat --}}
        <div class="card p-6">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Informasi Templat</h3>
            </div>
            <label class="form-label">Nama Templat <span style="color:#ef4444;">*</span></label>
            <input type="text" name="template_name"
                   value="{{ old('template_name', $template->template_name ?? '') }}"
                   placeholder="Contoh: Midnight Elegant"
                   required class="form-input">
            <p class="text-xs mt-2" style="color:var(--text-hint);">
                Data acara, tanggal, nama tamu, dan QR otomatis diambil dari database.
            </p>
        </div>

        {{-- Jenis Undangan --}}
        <div class="card p-6">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Sumber Desain</h3>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <label class="block cursor-pointer">
                    <input type="radio" name="invitation_type" value="web" class="sr-only peer"
                           {{ $selectedType === 'web' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border transition-all
                                peer-checked:border-[--brand] peer-checked:shadow-sm"
                         style="border-color:var(--border);
                                peer-checked:background:var(--brand-light);">
                        <p class="font-bold text-sm" style="color:var(--text-main);">Tema Siap Pakai</p>
                        <p class="text-xs mt-1" style="color:var(--text-hint);">
                            Animasi cover, section detail, QR, dan RSVP.
                        </p>
                    </div>
                </label>
                <label class="block cursor-pointer">
                    <input type="radio" name="invitation_type" value="image" class="sr-only peer"
                           {{ $selectedType === 'image' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border transition-all"
                         style="border-color:var(--border);">
                        <p class="font-bold text-sm" style="color:var(--text-main);">Import Canva</p>
                        <p class="text-xs mt-1" style="color:var(--text-hint);">
                            Upload hasil export Canva, atur posisi nama tamu dan QR.
                        </p>
                    </div>
                </label>
            </div>
        </div>

        {{-- Pilih Tema (khusus web) --}}
        <div id="presetPanel" class="card p-6">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Pilih Tema</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($presets['templates'] as $key => $preset)
                <label class="block cursor-pointer">
                    <input type="radio" name="design_preset" value="{{ $key }}"
                           class="sr-only peer"
                           data-accent="{{ $preset['accent'] }}"
                           data-text="{{ $preset['text'] }}"
                           data-font="{{ $preset['font'] }}"
                           {{ $selectedPreset === $key ? 'checked' : '' }}>
                    <div class="rounded-xl overflow-hidden border transition-all
                                peer-checked:ring-2"
                         style="border-color:var(--border);
                                --tw-ring-color:var(--brand);">
                        {{-- Mini preview tema --}}
                        <div class="h-28 flex items-center justify-center px-4 text-center"
                             style="{{ $preset['background'] }}">
                            <div>
                                <p style="font-size:9px; font-weight:700; letter-spacing:2px; text-transform:uppercase;
                                          color:{{ $preset['accent'] }};">{{ $eventDisplay['eyebrow'] }}</p>
                                <p style="font-size:18px; font-weight:700; color:{{ $preset['heading'] }}; margin-top:4px;">
                                    {{ $eventDisplay['page_title'] }}
                                </p>
                            </div>
                        </div>
                        <div class="p-3" style="background:var(--card-bg);">
                            <p class="font-bold text-sm" style="color:var(--text-main);">{{ $preset['name'] }}</p>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Upload Canva (khusus image) --}}
        <div id="canvaPanel" class="card p-6">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Import Desain Canva</h3>
            </div>
            <div class="mb-4 rounded-xl p-4 text-sm" style="background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe;">
                <p class="font-bold mb-1">Ukuran Canva yang disarankan</p>
                <p>Gunakan desain portrait <b>1080 x 1920 px</b> atau rasio <b>9:16</b>. Export sebagai PNG/JPG kualitas tinggi. Sisakan area aman sekitar 80 px dari tepi untuk nama tamu dan QR agar tidak terpotong di mobile maupun PDF.</p>
            </div>
            <input type="file" name="template_image" accept="image/*" class="form-input">
            @if($template->template_image ?? false)
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ asset('storage/' . $template->template_image) }}"
                     class="w-16 h-16 object-cover rounded-xl" style="border:1px solid var(--border);">
                <p class="text-xs" style="color:var(--text-hint);">
                    Gambar saat ini. Upload baru untuk mengganti.
                </p>
            </div>
            @endif
        </div>

        {{-- Posisi & Warna --}}
        <div class="card p-6">
            <div class="flex items-center gap-2 mb-5">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Posisi & Warna</h3>
            </div>

            <div class="grid grid-cols-2 gap-5 mb-5">
                @foreach([
                    ['nameX', 'guest_name_position_x', 'Nama Tamu — Horizontal (X)', $nameX],
                    ['nameY', 'guest_name_position_y', 'Nama Tamu — Vertikal (Y)',   $nameY],
                    ['qrX',  'qr_position_x',          'QR Code — Horizontal (X)',   $qrX],
                    ['qrY',  'qr_position_y',           'QR Code — Vertikal (Y)',     $qrY],
                ] as [$id, $name, $label, $val])
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="form-label" style="margin:0;">{{ $label }}</label>
                        <span id="{{ $id }}Val" class="text-xs font-bold"
                              style="color:var(--brand);">{{ $val }}%</span>
                    </div>
                    <input type="range" name="{{ $name }}" id="{{ $id }}"
                           min="0" max="100" value="{{ $val }}" class="w-full"
                           oninput="document.getElementById('{{ $id }}Val').textContent = this.value + '%'">
                </div>
                @endforeach
            </div>

            <div class="grid grid-cols-2 gap-5 mb-5">
                <div>
                    <label class="form-label">Warna Aksen</label>
                    <input type="color" name="accent_color" id="accentColor"
                           value="{{ $accentColor }}"
                           class="w-full rounded-xl border h-12"
                           style="border-color:var(--border);">
                </div>
                <div>
                    <label class="form-label">Warna Teks</label>
                    <input type="color" name="text_color" id="textColor"
                           value="{{ $textColor }}"
                           class="w-full rounded-xl border h-12"
                           style="border-color:var(--border);">
                </div>
            </div>

            <div class="flex flex-wrap gap-5 pt-4" style="border-top:1px solid var(--border);">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="include_qr_code" id="includeQr" value="1"
                           class="rounded"
                           {{ old('include_qr_code', $template->exists ? $template->include_qr_code : true) ? 'checked' : '' }}>
                    <span class="text-sm font-bold" style="color:var(--text-main);">Tampilkan QR Code</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="include_map_link" value="1"
                           class="rounded"
                           {{ old('include_map_link', $template->exists ? $template->include_map_link : true) ? 'checked' : '' }}>
                    <span class="text-sm font-bold" style="color:var(--text-main);">Tampilkan Google Maps</span>
                </label>
            </div>
        </div>

        <input type="hidden" name="font" id="fontInput" value="{{ $selectedFont }}">
        <input type="hidden" name="qr_position" value="custom">
        <input type="hidden" name="gjs_html"       id="gjsHtml">
        <input type="hidden" name="gjs_css"        id="gjsCss">
        <input type="hidden" name="gjs_components" id="gjsComponents">
    </div>

    {{-- ── Kolom Kanan: Pratinjau ─────────────────────── --}}
    <aside class="xl:sticky xl:top-6 h-max">
        <div class="rounded-[2rem] p-3 shadow-2xl" style="background:#1c1917; border:1px solid #292524;">
            <div style="height:760px; aspect-ratio:9/16; max-width:100%; margin:0 auto; border-radius:1.5rem; overflow:hidden; background:#000; position:relative;">
                <iframe id="previewFrame" title="Pratinjau Templat"
                        class="w-full h-full border-0"
                        style="background:#000;"></iframe>
                <div id="imagePreview" class="hidden absolute inset-0" style="background:#1c1917;">
                    <img id="canvaPreviewImg"
                         class="w-full h-full object-cover"
                         style="opacity:.75;" alt="Pratinjau Canva">
                    <div id="previewGuestName"
                         class="absolute text-center w-[82%] -translate-x-1/2 -translate-y-1/2 text-white drop-shadow-2xl"
                         style="left:50%; top:68%;">
                        <div style="font-size:9px; font-weight:700; letter-spacing:2px; text-transform:uppercase;
                                    color:var(--preview-accent, #e8d6b0);">Kepada Yth.</div>
                        <div style="font-size:26px; font-weight:700; margin-top:4px;">Nama Tamu</div>
                    </div>
                    <div id="previewQr"
                         class="absolute -translate-x-1/2 -translate-y-1/2"
                         style="left:50%; top:84%; background:white; padding:8px; border-radius:12px;">
                        <div style="width:72px; height:72px; display:grid; place-items:center;
                                    font-size:36px; color:#111;">⠿</div>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-center text-xs mt-3" style="color:var(--text-hint);">
            Pratinjau diperbarui otomatis saat mengubah pengaturan
        </p>
    </aside>

</form>
@endsection

@push('scripts')
<script>
const eventId      = {{ $event->id }};
const previewFrame = document.getElementById('previewFrame');
const imagePreview = document.getElementById('imagePreview');
const canvaImg     = document.getElementById('canvaPreviewImg');
const guestNameEl  = document.getElementById('previewGuestName');
const qrEl         = document.getElementById('previewQr');
const fontInput    = document.getElementById('fontInput');
const accentColor  = document.getElementById('accentColor');
const textColor    = document.getElementById('textColor');
const nameX        = document.getElementById('nameX');
const nameY        = document.getElementById('nameY');
const qrX          = document.getElementById('qrX');
const qrY          = document.getElementById('qrY');
const includeQr    = document.getElementById('includeQr');
const canvaInput   = document.querySelector('input[name="template_image"]');

function selectedType()   { return document.querySelector('input[name="invitation_type"]:checked')?.value  || 'web'; }
function selectedPreset() { return document.querySelector('input[name="design_preset"]:checked')?.value    || 'midnight_elegant'; }

function syncPanels() {
    const isImg = selectedType() === 'image';
    document.getElementById('presetPanel').classList.toggle('hidden', isImg);
    document.getElementById('canvaPanel').classList.toggle('hidden', !isImg);
    previewFrame.classList.toggle('hidden', isImg);
    imagePreview.classList.toggle('hidden', !isImg);
}

async function updateWebPreview() {
    try {
        const res = await fetch(`/events/${eventId}/templates/simple/preview`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                design_preset:          selectedPreset(),
                font:                   fontInput.value,
                accent_color:           accentColor.value,
                text_color:             textColor.value,
                guest_name_position_x:  nameX.value,
                guest_name_position_y:  nameY.value,
                qr_position_x:          qrX.value,
                qr_position_y:          qrY.value,
                include_qr:             includeQr.checked,
            }),
        });
        const data = await res.json();
        const html = (data.html || '')
            .replaceAll('[[GUEST_NAME]]', 'Nama Tamu')
            .replaceAll('[[QR_CODE]]', '<div style="width:96px;height:96px;display:grid;place-items:center;font-size:36px;color:#111;">⠿</div>');
        previewFrame.srcdoc = html;
        document.getElementById('gjsHtml').value = data.html;
    } catch (e) { console.warn('Preview gagal:', e); }
}

function updateImagePreview() {
    imagePreview.style.setProperty('--preview-accent', accentColor.value);
    guestNameEl.style.left = `${nameX.value}%`;
    guestNameEl.style.top  = `${nameY.value}%`;
    qrEl.style.left        = `${qrX.value}%`;
    qrEl.style.top         = `${qrY.value}%`;
    qrEl.classList.toggle('hidden', !includeQr.checked);
}

let debounceTimer;
function updatePreview() {
    syncPanels();
    updateImagePreview();
    if (selectedType() === 'web') {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(updateWebPreview, 350);
    }
}

// Event listeners
document.querySelectorAll('input[name="design_preset"]').forEach(input => {
    input.addEventListener('change', () => {
        if (input.dataset.accent) accentColor.value = input.dataset.accent;
        if (input.dataset.text)   textColor.value   = input.dataset.text;
        if (input.dataset.font)   fontInput.value   = input.dataset.font;
        updatePreview();
    });
});

document.querySelectorAll('input, select').forEach(el => {
    el.addEventListener('input',  updatePreview);
    el.addEventListener('change', updatePreview);
});

canvaInput?.addEventListener('change', e => {
    const file = e.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => { canvaImg.src = ev.target.result; updatePreview(); };
    reader.readAsDataURL(file);
});

syncPanels();
updatePreview();
</script>
@endpush
