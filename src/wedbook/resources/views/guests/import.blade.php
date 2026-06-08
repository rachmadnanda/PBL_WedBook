@extends('layouts.main-layout')

@section('title', 'Impor Tamu')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Impor Tamu</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Impor daftar tamu secara massal menggunakan berkas Excel</p>
</div>
<a href="{{ route('guests.index') }}" class="btn-outline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
    </svg>
    Kembali
</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Form Impor --}}
    <div class="lg:col-span-2">
        <div class="card p-7">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Unggah Berkas Excel</h3>
            </div>

            <form action="{{ route('guests.import') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div>
                    <label class="form-label">Pilih Acara <span style="color:#ef4444;">*</span></label>
                    <select name="event_id" required class="form-select">
                        <option value="">— Pilih Acara —</option>
                        @foreach($events as $event)
                        <option value="{{ $event->id }}">
                            {{ $event->title }} ({{ $event->event_date->translatedFormat('d M Y') }})
                        </option>
                        @endforeach
                    </select>
                    @error('event_id')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Berkas Excel <span style="color:#ef4444;">*</span></label>
                    {{-- Drop zone --}}
                    <div id="drop-zone"
                         class="rounded-xl p-8 text-center cursor-pointer transition-all"
                         style="border:2px dashed var(--border); background:var(--brand-light);"
                         onclick="document.getElementById('file-input').click()"
                         ondragover="event.preventDefault(); this.style.borderColor='var(--brand)';"
                         ondragleave="this.style.borderColor='var(--border)';"
                         ondrop="handleDrop(event)">
                        <div class="flex flex-col items-center gap-3">
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center"
                                 style="background:var(--brand);">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-sm" style="color:var(--text-main);">Seret berkas ke sini atau klik untuk pilih</p>
                                <p class="text-xs mt-1" style="color:var(--text-hint);">Format: .xlsx, .xls, .csv — Maks. 5 MB</p>
                            </div>
                        </div>
                        <input type="file" id="file-input" name="file"
                               accept=".xlsx,.xls,.csv" required class="hidden"
                               onchange="showFileName(this)">
                    </div>
                    <div id="file-name-display" class="hidden mt-2 flex items-center gap-2 px-3 py-2 rounded-lg"
                         style="background:var(--success-bg); border:1px solid #6ee7b7;">
                        <svg class="w-4 h-4 flex-shrink-0" style="color:var(--success-text);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                        </svg>
                        <span id="file-name-text" class="text-xs font-bold" style="color:var(--success-text);"></span>
                    </div>
                    @error('file')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-brand w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                    </svg>
                    Impor Tamu
                </button>
            </form>
        </div>
    </div>

    {{-- Panduan Format --}}
    <div class="space-y-4">
        <div class="card p-5">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                <h3 class="font-bold text-sm" style="color:var(--text-main);">Format Berkas</h3>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-xs font-bold mb-2" style="color:var(--text-muted);">Kolom yang diperlukan:</p>
                    <div class="space-y-1.5">
                        @foreach([
                            ['name',     'Nama lengkap tamu',    true],
                            ['phone',    'Nomor HP / WhatsApp',  true],
                            ['email',    'Alamat surel',         false],
                            ['category', 'Kategori tamu',        false],
                            ['notes',    'Catatan tambahan',     false],
                        ] as [$col, $desc, $required])
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2 py-0.5 rounded"
                                  style="background:{{ $required ? 'var(--brand-light)' : 'var(--border-subtle)' }};
                                         color:{{ $required ? 'var(--brand)' : 'var(--text-muted)' }};">
                                {{ $col }}
                            </span>
                            <span class="text-xs" style="color:var(--text-hint);">
                                {{ $desc }}
                                @if($required)<span style="color:#ef4444;">*</span>@endif
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3" style="border-top:1px solid var(--border);">
                    <p class="text-xs font-bold mb-2" style="color:var(--text-muted);">Contoh baris data:</p>
                    <div class="rounded-lg p-3 text-xs font-mono overflow-x-auto"
                         style="background:var(--brand-light); color:var(--brand);">
                        <p class="font-bold mb-1" style="color:var(--text-hint);">name | phone | email</p>
                        <p>Budi Santoso | 08123456 | budi@mail.com</p>
                        <p>Sari Dewi | 08987654 | sari@mail.com</p>
                    </div>
                </div>
            </div>

            <a href="{{ route('export.all-guests-excel') }}"
               class="btn-outline w-full justify-center mt-4 text-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                Unduh Templat Excel
            </a>
        </div>

        {{-- Info notifikasi --}}
        <div class="p-4 rounded-xl" style="background:var(--info-bg); border:1px solid #bfdbfe;">
            <div class="flex items-start gap-2.5">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:#1e40af;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                </svg>
                <p class="text-xs" style="color:#1e40af;">
                    Sistem akan mendeteksi duplikasi berdasarkan nomor HP. Data tamu yang sudah ada tidak akan ditimpa.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function showFileName(input) {
    if (input.files.length > 0) {
        document.getElementById('file-name-text').textContent = input.files[0].name;
        document.getElementById('file-name-display').classList.remove('hidden');
    }
}
function handleDrop(e) {
    e.preventDefault();
    const dt = e.dataTransfer;
    if (dt.files.length > 0) {
        document.getElementById('file-input').files = dt.files;
        showFileName(document.getElementById('file-input'));
        e.target.style.borderColor = 'var(--border)';
    }
}
</script>
@endpush