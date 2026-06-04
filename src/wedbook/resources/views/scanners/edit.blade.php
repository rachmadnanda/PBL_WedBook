@extends('layouts.main-layout')

@section('title', 'Edit Scanner: ' . $scanner->name)

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Edit Scanner</h2>
    <p class="text-xs text-stone-500 mt-1">Ubah akun scanner dan penugasan acara</p>
</div>
<div class="flex items-center gap-4">
    <a href="{{ route('scanners.show', $scanner) }}" class="text-stone-600 hover:text-stone-800 font-bold mb-4 inline-flex items-center gap-2 text-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Detail
    </a>
</div>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <form method="POST" action="{{ route('scanners.update', $scanner) }}" class="bg-[#faf9f8] rounded-2xl border border-stone-200/60 p-8 shadow-sm">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-6">
            <label for="name" class="block text-stone-800 font-bold mb-2">Nama Scanner</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                class="w-full border border-stone-300 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition"
                value="{{ old('name', $scanner->name) }}"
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
                value="{{ old('email', $scanner->email) }}"
                required>
            @error('email')
                <p class="text-red-600 text-xs mt-2 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password (Optional) -->
        <div class="mb-6 p-5 bg-blue-50/40 border border-blue-200/60 rounded-xl">
            <label for="password" class="block text-stone-800 font-bold mb-2">Password Baru (Opsional)</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                class="w-full border border-stone-300 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition"
                placeholder="Kosongkan jika tidak ingin mengubah password">
            @error('password')
                <p class="text-red-600 text-xs mt-2 font-bold">{{ $message }}</p>
            @enderror
            <p class="text-blue-800 text-[10px] mt-2">Jika Anda ingin mengubah password akun scanner ini, masukkan password baru di atas.</p>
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
                    <option 
                        value="{{ $event->id }}" 
                        {{ ($assignedEvent && $assignedEvent->event_id == $event->id) ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->event_date->format('d M Y') }})
                    </option>
                @endforeach
            </select>
            @error('event_id')
                <p class="text-red-600 text-xs mt-2 font-bold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Current Assignment Info -->
        @if($assignedEvent)
        <div class="bg-green-50/50 border border-green-200/60 rounded-xl p-4 mb-8">
            <p class="text-green-950 text-xs">
                <i class="fas fa-info-circle text-green-600 mr-2"></i>
                <strong>Acara Saat Ini:</strong> {{ $assignedEvent->event->title }} 
                ({{ $assignedEvent->event->event_date->format('d M Y') }})
            </p>
        </div>
        @endif

        <!-- Buttons -->
        <div class="flex gap-4">
            <button 
                type="submit" 
                class="flex-1 bg-[#7a5d47] hover:bg-[#6a4f3d] text-white px-6 py-3 rounded-xl font-bold transition-all flex items-center justify-center gap-2 shadow-sm">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a 
                href="{{ route('scanners.show', $scanner) }}" 
                class="flex-1 bg-stone-200 hover:bg-stone-300 text-stone-700 px-6 py-3 rounded-xl font-bold transition-all text-center">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
