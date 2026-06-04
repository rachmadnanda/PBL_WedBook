@extends('layouts.main-layout')

@section('title', 'Tambah Scanner')

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Tambah Scanner</h2>
    <p class="text-xs text-stone-500 mt-1">Buat akun scanner baru dan tugaskan ke acara</p>
</div>
<div class="flex items-center gap-4">
    <a href="{{ route('scanners.index') }}" class="text-stone-600 hover:text-stone-800 font-bold mb-4 inline-flex items-center gap-2 text-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
    </a>
</div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <form method="POST" action="{{ route('scanners.store') }}" class="bg-[#faf9f8] rounded-2xl border border-stone-200/60 p-8 shadow-sm">
        @csrf

        <!-- Name -->
        <div class="mb-6">
            <label for="name" class="block text-stone-800 font-bold mb-2">Nama Scanner</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                class="w-full border border-stone-300 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition"
                placeholder="Misal: Penerima Tamu Pintu A"
                value="{{ old('name') }}"
                required>
            @error('name')
                <p class="text-red-600 text-xs mt-2 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-6">
            <label for="email" class="block text-stone-800 font-bold mb-2">Alamat Email</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                class="w-full border border-stone-300 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition"
                placeholder="scanner@example.com"
                value="{{ old('email') }}"
                required>
            @error('email')
                <p class="text-red-600 text-xs mt-2 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-stone-800 font-bold mb-2">Password</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                class="w-full border border-stone-300 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition"
                placeholder="Masukkan password aman..."
                required>
            @error('password')
                <p class="text-red-600 text-xs mt-2 font-bold">{{ $message }}</p>
            @enderror
            <p class="text-stone-500 text-[10px] mt-1">Minimal 6 karakter</p>
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-stone-800 font-bold mb-2">Konfirmasi Password</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation"
                class="w-full border border-stone-300 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition"
                placeholder="Ulangi password..."
                required>
        </div>

        <!-- Event Assignment -->
        <div class="mb-8">
            <label for="event_id" class="block text-stone-800 font-bold mb-2">Tugaskan ke Acara</label>
            <select 
                name="event_id" 
                id="event_id"
                class="w-full border border-stone-300 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition"
                required>
                <option value="">-- Pilih Acara --</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ (old('event_id') == $event->id || (isset($preselectedEventId) && $preselectedEventId == $event->id)) ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->event_date->format('d M Y') }})
                    </option>
                @endforeach
            </select>
            @error('event_id')
                <p class="text-red-600 text-xs mt-2 font-bold">{{ $message }}</p>
            @enderror
            <p class="text-stone-500 text-[10px] mt-1">Pilih acara tempat akun scanner ini akan digunakan</p>
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50/50 border border-blue-200/60 rounded-xl p-4 mb-8">
            <div class="flex items-start gap-2">
                <i class="fas fa-info-circle text-blue-600 mt-0.5"></i>
                <p class="text-blue-900 text-xs">
                    <strong>Penting:</strong> Bagikan alamat email dan password ini kepada petugas scanner secara aman. Petugas dapat masuk langsung menggunakan akun ini untuk memindai tamu.
                </p>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button 
                type="submit" 
                class="flex-1 bg-[#7a5d47] hover:bg-[#6a4f3d] text-white px-6 py-3 rounded-xl font-bold transition-all flex items-center justify-center gap-2 shadow-sm">
                <i class="fas fa-check"></i> Buat Scanner
            </button>
            <a 
                href="{{ route('scanners.index') }}" 
                class="flex-1 bg-stone-200 hover:bg-stone-300 text-stone-700 px-6 py-3 rounded-xl font-bold transition-all text-center">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
