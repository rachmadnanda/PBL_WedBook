@extends('layouts.main-layout')

@section('title', 'Tambah Petugas')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Tambah Petugas Pindai</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Buat akun petugas baru dan tugaskan ke acara</p>
</div>
<a href="{{ route('scanners.index') }}" class="btn-outline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
    </svg>
    Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <form method="POST" action="{{ route('scanners.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">Nama Petugas <span style="color:#ef4444;">*</span></label>
                <input type="text" name="name" class="form-input"
                       value="{{ old('name') }}" required
                       placeholder="Contoh: Petugas Pintu A">
                @error('name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Alamat Surel <span style="color:#ef4444;">*</span></label>
                <input type="email" name="email" class="form-input"
                       value="{{ old('email') }}" required
                       placeholder="petugas@email.com">
                @error('email')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Kata Sandi <span style="color:#ef4444;">*</span></label>
                    <input type="password" name="password" class="form-input"
                           required placeholder="Minimal 6 karakter">
                    <p class="text-xs mt-1.5" style="color:var(--text-hint);">Minimal 6 karakter</p>
                    @error('password')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Konfirmasi Kata Sandi <span style="color:#ef4444;">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input"
                           required placeholder="Ulangi kata sandi">
                </div>
            </div>

            <div>
                <label class="form-label">Tugaskan ke Acara <span style="color:#ef4444;">*</span></label>
                <select name="event_id" class="form-select" required>
                    <option value="">— Pilih Acara —</option>
                    @foreach($events as $event)
                    <option value="{{ $event->id }}"
                        {{ (old('event_id') == $event->id || (isset($preselectedEventId) && $preselectedEventId == $event->id)) ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->event_date->translatedFormat('d M Y') }})
                    </option>
                    @endforeach
                </select>
                <p class="text-xs mt-1.5" style="color:var(--text-hint);">
                    Petugas hanya dapat memindai tamu dari acara yang ditugaskan.
                </p>
                @error('event_id')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            {{-- Info penting --}}
            <div class="p-4 rounded-xl" style="background:var(--info-bg); border:1px solid #bfdbfe;">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:#1e40af;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                    <p class="text-xs" style="color:var(--info-text);">
                        <span class="font-bold">Penting:</span> Bagikan alamat surel dan kata sandi ini kepada petugas secara aman.
                        Petugas masuk menggunakan akun ini untuk memindai Kode QR tamu.
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2" style="border-top:1px solid var(--border);">
                <a href="{{ route('scanners.index') }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-brand">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Buat Akun Petugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection