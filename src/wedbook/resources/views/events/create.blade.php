@extends('layouts.main-layout')

@section('title', 'Buat Acara')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Buat Acara Baru</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Isi detail untuk acara baru Anda</p>
</div>
<a href="{{ route('events.index') }}" class="btn-outline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
    </svg>
    Kembali
</a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card p-8">
        <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                <div class="md:col-span-2">
                    <label class="form-label">Judul Acara <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="title" class="form-input"
                           value="{{ old('title') }}" required
                           placeholder="Contoh: Wisuda Angkatan 2024">
                    @error('title')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Tanggal Acara <span style="color:#ef4444;">*</span></label>
                    <input type="date" name="event_date" class="form-input"
                           value="{{ old('event_date') }}" required>
                    @error('event_date')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Waktu Acara <span style="color:#ef4444;">*</span></label>
                    <input type="time" name="event_time" class="form-input"
                           value="{{ old('event_time') }}" required>
                    @error('event_time')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">
                        Nama Pasangan 1
                        <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                    </label>
                    <input type="text" name="groom_name" class="form-input"
                           value="{{ old('groom_name') }}" placeholder="Khusus pernikahan, contoh: Rino">
                    @error('groom_name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">
                        Nama Pasangan 2
                        <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                    </label>
                    <input type="text" name="bride_name" class="form-input"
                           value="{{ old('bride_name') }}" placeholder="Khusus pernikahan, contoh: Sari">
                    @error('bride_name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">Nama Tempat <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="venue_name" class="form-input"
                           value="{{ old('venue_name') }}" required
                           placeholder="Contoh: Gedung Serbaguna Malang">
                    @error('venue_name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">Alamat Tempat <span style="color:#ef4444;">*</span></label>
                    <textarea name="venue_address" rows="3" class="form-input resize-none"
                              required placeholder="Alamat lengkap tempat acara">{{ old('venue_address') }}</textarea>
                    @error('venue_address')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">
                        Tautan Google Maps
                        <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                    </label>
                    <div class="relative">
                        <div class="absolute left-3.5 top-1/2 -translate-y-1/2">
                            <svg class="w-4 h-4" style="color:var(--text-hint);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                            </svg>
                        </div>
                        <input type="url" name="google_maps_link" class="form-input pl-10"
                               value="{{ old('google_maps_link') }}"
                               placeholder="https://maps.google.com/...">
                    </div>
                    @error('google_maps_link')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">
                        Gambar Sampul
                        <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                    </label>
                    <input type="file" name="cover_image" class="form-input" accept="image/*">
                    <p class="text-xs mt-1.5" style="color:var(--text-hint);">Format: JPG, PNG, WebP. Maks. 2 MB.</p>
                    @error('cover_image')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

            </div>

            <div class="flex justify-end gap-3 pt-5" style="border-top:1px solid var(--border);">
                <a href="{{ route('events.index') }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-brand">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Buat Acara
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
