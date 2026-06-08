@extends('layouts.main-layout')

@section('title', 'Ubah Acara')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Ubah Acara</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Perbarui detail acara: {{ $event->title }}</p>
</div>
<div class="flex items-center gap-2">
    <a href="{{ route('events.show', $event) }}" class="btn-outline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
        </svg>
        Kembali
    </a>
</div>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card p-8">
        <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                <div>
                    <label class="form-label">Judul Acara <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="title" class="form-input"
                           value="{{ old('title', $event->title) }}" required>
                    @error('title')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Status <span style="color:#ef4444;">*</span></label>
                    <select name="status" class="form-select">
                        <option value="draft"      {{ $event->status == 'draft'      ? 'selected' : '' }}>Draf</option>
                        <option value="published"  {{ $event->status == 'published'  ? 'selected' : '' }}>Aktif</option>
                        <option value="completed"  {{ $event->status == 'completed'  ? 'selected' : '' }}>Selesai</option>
                        <option value="archived"   {{ $event->status == 'archived'   ? 'selected' : '' }}>Diarsipkan</option>
                        <option value="cancelled"  {{ $event->status == 'cancelled'  ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    @error('status')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Tanggal Acara <span style="color:#ef4444;">*</span></label>
                    <input type="date" name="event_date" class="form-input"
                           value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
                    @error('event_date')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">Waktu Acara <span style="color:#ef4444;">*</span></label>
                    <input type="time" name="event_time" class="form-input"
                           value="{{ old('event_time', $event->event_time->format('H:i')) }}" required>
                    @error('event_time')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">
                        Nama Pasangan 1
                        <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                    </label>
                    <input type="text" name="groom_name" class="form-input"
                           value="{{ old('groom_name', $event->groom_name) }}"
                           placeholder="Khusus pernikahan">
                    @error('groom_name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="form-label">
                        Nama Pasangan 2
                        <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                    </label>
                    <input type="text" name="bride_name" class="form-input"
                           value="{{ old('bride_name', $event->bride_name) }}"
                           placeholder="Khusus pernikahan">
                    @error('bride_name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">Nama Tempat <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="venue_name" class="form-input"
                           value="{{ old('venue_name', $event->venue_name) }}" required>
                    @error('venue_name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">Alamat Tempat <span style="color:#ef4444;">*</span></label>
                    <textarea name="venue_address" rows="3" class="form-input resize-none"
                              required>{{ old('venue_address', $event->venue_address) }}</textarea>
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
                               value="{{ old('google_maps_link', $event->google_maps_link) }}">
                    </div>
                    @error('google_maps_link')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

                <div class="md:col-span-2">
                    <label class="form-label">
                        Gambar Sampul
                        <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                    </label>
                    @if($event->cover_image)
                    <div class="mb-3 flex items-start gap-3">
                        <img src="{{ asset('storage/' . $event->cover_image) }}"
                             class="w-32 h-32 object-cover rounded-xl"
                             style="border:1px solid var(--border);">
                        <div>
                            <p class="text-xs font-bold mb-1" style="color:var(--text-muted);">Gambar saat ini</p>
                            <p class="text-xs" style="color:var(--text-hint);">Upload gambar baru untuk mengganti.</p>
                        </div>
                    </div>
                    @endif
                    <input type="file" name="cover_image" class="form-input" accept="image/*">
                    @error('cover_image')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>

            </div>

            <div class="flex items-center justify-between pt-5" style="border-top:1px solid var(--border);">
                {{-- Tombol hapus acara --}}
                <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline"
                      onsubmit="return confirm('Hapus acara \'{{ addslashes($event->title) }}\'?\nSemua data tamu terkait akan ikut terhapus. Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                        Hapus Acara
                    </button>
                </form>

                <div class="flex gap-3">
                    <a href="{{ route('events.show', $event) }}" class="btn-outline">Batal</a>
                    <button type="submit" class="btn-brand">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Perbarui Acara
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
