@extends('layouts.main-layout')

@section('title', $edit ? 'Edit Template' : 'Buat Template Baru')

@php
    $customFields = is_array($template->custom_fields ?? null) ? $template->custom_fields : [];
    $selectedType = old('invitation_type', $customFields['invitation_type'] ?? 'web');
    $selectedPreset = old('design_preset', $customFields['design_preset'] ?? 'midnight_elegant');
    $selectedFont = old('font', $customFields['font'] ?? 'serif');
    $accentColor = old('accent_color', $customFields['accent_color'] ?? '#e8d6b0');
    $textColor = old('text_color', $customFields['text_color'] ?? '#f8f4ea');
    $namePos = json_decode($template->guest_name_position ?? '{}', true) ?: [];
    $qrPos = $customFields['qr_position'] ?? [];
    $nameX = old('guest_name_position_x', $namePos['x'] ?? 50);
    $nameY = old('guest_name_position_y', $namePos['y'] ?? 68);
    $qrX = old('qr_position_x', $qrPos['x'] ?? 50);
    $qrY = old('qr_position_y', $qrPos['y'] ?? 84);
@endphp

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
<form id="templateForm" method="POST" enctype="multipart/form-data" action="{{ $edit ? route('invitation-templates.update', [$event, $template]) : route('invitation-templates.store', $event) }}" class="grid grid-cols-1 xl:grid-cols-[minmax(0,1fr)_430px] gap-8">
    @csrf
    @if($edit)
        @method('PUT')
    @endif

    <div class="space-y-6">
        <div class="bg-white border border-stone-200/70 rounded-2xl p-6 shadow-sm">
            <h3 class="font-bold text-stone-900 mb-4">Informasi Template</h3>
            <label class="block text-sm font-bold text-stone-700 mb-2">Nama Template</label>
            <input type="text" name="template_name" value="{{ old('template_name', $template->template_name ?? '') }}" placeholder="Contoh: Midnight Elegant" class="w-full px-4 py-3 border border-stone-300 rounded-xl focus:ring-2 focus:ring-[#7a5d47] focus:border-transparent" required>
            <p class="text-xs text-stone-500 mt-3">Data judul acara, tanggal, jam, venue, nama tamu, dan QR otomatis diambil dari database.</p>
        </div>

        <div class="bg-white border border-stone-200/70 rounded-2xl p-6 shadow-sm">
            <h3 class="font-bold text-stone-900 mb-4">Sumber Desain</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <label class="design-source block cursor-pointer">
                    <input type="radio" name="invitation_type" value="web" class="sr-only peer" {{ $selectedType === 'web' ? 'checked' : '' }}>
                    <div class="border border-stone-200 rounded-xl p-4 peer-checked:border-[#7a5d47] peer-checked:bg-[#7a5d47]/5 transition">
                        <div class="font-bold text-stone-900">Tema Siap Pakai</div>
                        <p class="text-sm text-stone-500 mt-1">Full animasi, cover opening, scroll section, QR, dan RSVP.</p>
                    </div>
                </label>
                <label class="design-source block cursor-pointer">
                    <input type="radio" name="invitation_type" value="image" class="sr-only peer" {{ $selectedType === 'image' ? 'checked' : '' }}>
                    <div class="border border-stone-200 rounded-xl p-4 peer-checked:border-[#7a5d47] peer-checked:bg-[#7a5d47]/5 transition">
                        <div class="font-bold text-stone-900">Import Canva</div>
                        <p class="text-sm text-stone-500 mt-1">Upload hasil export Canva, lalu atur posisi nama tamu dan QR.</p>
                    </div>
                </label>
            </div>
        </div>

        <div id="presetPanel" class="bg-white border border-stone-200/70 rounded-2xl p-6 shadow-sm">
            <h3 class="font-bold text-stone-900 mb-4">Pilih Tema</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($presets['templates'] as $key => $preset)
                    <label class="theme-choice cursor-pointer">
                        <input type="radio" name="design_preset" value="{{ $key }}" class="sr-only peer" data-accent="{{ $preset['accent'] }}" data-text="{{ $preset['text'] }}" data-font="{{ $preset['font'] }}" {{ $selectedPreset === $key ? 'checked' : '' }}>
                        <div class="overflow-hidden rounded-xl border border-stone-200 peer-checked:border-[#7a5d47] peer-checked:ring-2 peer-checked:ring-[#7a5d47]/20 transition bg-white">
                            <div class="h-32 relative" style="{{ $preset['background'] }}">
                                <div class="absolute inset-0 flex items-center justify-center text-center px-6">
                                    <div>
                                        <div class="text-[10px] uppercase tracking-widest font-bold" style="color: {{ $preset['accent'] }}">Wedding Invitation</div>
                                        <div class="serif-font text-2xl mt-1" style="color: {{ $preset['heading'] }}">{{ $event->groom_name ?: 'Groom' }} &amp; {{ $event->bride_name ?: 'Bride' }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4">
                                <div class="font-bold text-stone-900">{{ $preset['name'] }}</div>
                                <p class="text-xs text-stone-500 mt-1">Animasi cover, section detail, QR, dan RSVP.</p>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <div id="canvaPanel" class="bg-white border border-stone-200/70 rounded-2xl p-6 shadow-sm">
            <h3 class="font-bold text-stone-900 mb-4">Import Desain Canva</h3>
            <input type="file" name="template_image" accept="image/*" class="block w-full text-sm text-stone-600 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:bg-[#7a5d47] file:text-white file:font-bold hover:file:bg-[#6a4f3d]">
            @if($template->template_image)
                <p class="text-xs text-stone-500 mt-3">File saat ini: {{ $template->template_image }}</p>
            @endif
        </div>

        <div class="bg-white border border-stone-200/70 rounded-2xl p-6 shadow-sm">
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
        </div>

        <input type="hidden" name="font" id="fontInput" value="{{ $selectedFont }}">
        <input type="hidden" name="qr_position" value="custom">
        <input type="hidden" name="gjs_html" id="gjsHtml">
        <input type="hidden" name="gjs_css" id="gjsCss">
        <input type="hidden" name="gjs_components" id="gjsComponents">
    </div>

    <aside class="xl:sticky xl:top-6 h-max">
        <div class="bg-stone-950 rounded-[2rem] p-3 shadow-2xl border border-stone-800">
            <div class="h-[760px] rounded-[1.5rem] overflow-hidden bg-black relative">
                <iframe id="previewFrame" title="Preview Template" class="w-full h-full border-0 bg-black"></iframe>
                <div id="imagePreview" class="hidden absolute inset-0 bg-stone-900">
                    <img id="canvaPreviewImg" class="w-full h-full object-cover opacity-80" alt="Preview Canva">
                    <div id="previewGuestName" class="absolute text-center w-[82%] -translate-x-1/2 -translate-y-1/2 text-white drop-shadow-2xl">
                        <div class="text-[10px] uppercase tracking-widest font-bold text-[var(--preview-accent)]">Kepada Yth.</div>
                        <div class="serif-font text-3xl font-bold">Nama Tamu</div>
                    </div>
                    <div id="previewQr" class="absolute -translate-x-1/2 -translate-y-1/2 bg-white p-2 rounded-xl">
                        <div class="w-20 h-20 grid place-items-center text-stone-900 text-3xl"><i class="fas fa-qrcode"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</form>

<script>
const eventId = {{ $event->id }};
const form = document.getElementById('templateForm');
const previewFrame = document.getElementById('previewFrame');
const imagePreview = document.getElementById('imagePreview');
const canvaPreviewImg = document.getElementById('canvaPreviewImg');
const previewGuestName = document.getElementById('previewGuestName');
const previewQr = document.getElementById('previewQr');
const fontInput = document.getElementById('fontInput');
const accentColor = document.getElementById('accentColor');
const textColor = document.getElementById('textColor');
const nameX = document.getElementById('nameX');
const nameY = document.getElementById('nameY');
const qrX = document.getElementById('qrX');
const qrY = document.getElementById('qrY');
const includeQr = document.getElementById('includeQr');
const canvaInput = document.querySelector('input[name="template_image"]');

function selectedType() {
    return document.querySelector('input[name="invitation_type"]:checked')?.value || 'web';
}

function selectedPreset() {
    return document.querySelector('input[name="design_preset"]:checked')?.value || 'midnight_elegant';
}

function syncPanels() {
    const isImage = selectedType() === 'image';
    document.getElementById('presetPanel').classList.toggle('hidden', isImage);
    document.getElementById('canvaPanel').classList.toggle('hidden', !isImage);
    previewFrame.classList.toggle('hidden', isImage);
    imagePreview.classList.toggle('hidden', !isImage);
}

async function updateWebPreview() {
    const payload = {
        design_preset: selectedPreset(),
        font: fontInput.value,
        accent_color: accentColor.value,
        text_color: textColor.value,
        guest_name_position_x: nameX.value,
        guest_name_position_y: nameY.value,
        qr_position_x: qrX.value,
        qr_position_y: qrY.value,
        include_qr: includeQr.checked
    };

    const response = await fetch(`/events/${eventId}/templates/simple/preview`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    });

    const data = await response.json();
    previewFrame.srcdoc = data.html.replaceAll('[[GUEST_NAME]]', 'Nama Tamu').replaceAll('[[QR_CODE]]', '<div style="width:96px;height:96px;display:grid;place-items:center;color:#111;font-size:34px">QR</div>');
    document.getElementById('gjsHtml').value = data.html;
}

function updateImagePreview() {
    imagePreview.style.setProperty('--preview-accent', accentColor.value);
    previewGuestName.style.left = `${nameX.value}%`;
    previewGuestName.style.top = `${nameY.value}%`;
    previewQr.style.left = `${qrX.value}%`;
    previewQr.style.top = `${qrY.value}%`;
    previewQr.classList.toggle('hidden', !includeQr.checked);
}

function updatePreview() {
    syncPanels();
    updateImagePreview();
    if (selectedType() === 'web') {
        updateWebPreview();
    }
}

document.querySelectorAll('input[name="design_preset"]').forEach((input) => {
    input.addEventListener('change', () => {
        accentColor.value = input.dataset.accent || accentColor.value;
        textColor.value = input.dataset.text || textColor.value;
        fontInput.value = input.dataset.font || fontInput.value;
        updatePreview();
    });
});

document.querySelectorAll('input, select').forEach((input) => {
    input.addEventListener('input', updatePreview);
    input.addEventListener('change', updatePreview);
});

canvaInput.addEventListener('change', (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = (e) => {
        canvaPreviewImg.src = e.target.result;
        updatePreview();
    };
    reader.readAsDataURL(file);
});

syncPanels();
updatePreview();
</script>
@endsection
