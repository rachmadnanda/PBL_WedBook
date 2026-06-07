@extends('layouts.main-layout')

@section('title', 'Ubah Petugas')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Ubah Petugas Pindai</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Memperbarui akun dan penugasan acara untuk {{ $scanner->name }}</p>
</div>
<a href="{{ route('scanners.show', $scanner) }}" class="btn-outline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
    </svg>
    Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <form method="POST" action="{{ route('scanners.update', $scanner) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="form-label">Nama Petugas <span style="color:#ef4444;">*</span></label>
                <input type="text" name="name" class="form-input"
                       value="{{ old('name', $scanner->name) }}" required>
                @error('name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Alamat Surel <span style="color:#ef4444;">*</span></label>
                <input type="email" name="email" class="form-input"
                       value="{{ old('email', $scanner->email) }}" required>
                @error('email')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            {{-- Ganti kata sandi (opsional) --}}
            <div class="p-5 rounded-xl" style="background:var(--brand-light); border:1px solid var(--brand-border);">
                <label class="form-label">Kata Sandi Baru <span style="color:var(--text-hint);">(Opsional)</span></label>
                <input type="password" name="password" class="form-input"
                       placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                <p class="text-xs mt-1.5" style="color:var(--text-muted);">
                    Isi hanya jika ingin mengubah kata sandi akun petugas ini.
                </p>
                @error('password')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Tugaskan ke Acara <span style="color:#ef4444;">*</span></label>
                <select name="event_id" class="form-select" required>
                    <option value="">— Pilih Acara —</option>
                    @foreach($events as $event)
                    <option value="{{ $event->id }}"
                        {{ ($assignedEvent && $assignedEvent->event_id == $event->id) ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->event_date->translatedFormat('d M Y') }})
                    </option>
                    @endforeach
                </select>
                @error('event_id')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror

                @if($assignedEvent)
                <div class="mt-2 flex items-center gap-2">
                    <span class="badge badge-aktif">Ditugaskan</span>
                    <span class="text-xs" style="color:var(--text-hint);">
                        {{ $assignedEvent->event->title }}
                        ({{ $assignedEvent->event->event_date->translatedFormat('d M Y') }})
                    </span>
                </div>
                @endif
            </div>

            <div class="flex justify-end gap-3 pt-2" style="border-top:1px solid var(--border);">
                <a href="{{ route('scanners.show', $scanner) }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-brand">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection