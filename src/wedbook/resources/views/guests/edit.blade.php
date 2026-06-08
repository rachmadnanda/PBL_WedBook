@extends('layouts.main-layout')

@section('title', 'Ubah Tamu')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Ubah Data Tamu</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Memperbarui informasi untuk {{ $guest->name }}</p>
</div>
<a href="{{ route('guests.index') }}" class="btn-outline">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
    </svg>
    Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <form action="{{ route('guests.update', $guest) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="form-label">Pilih Acara <span style="color:#ef4444;">*</span></label>
                <select name="event_id" class="form-select" required>
                    @foreach($events ?? [] as $event)
                    <option value="{{ $event->id }}" {{ $guest->event_id == $event->id ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->event_date->translatedFormat('d M Y') }})
                    </option>
                    @endforeach
                </select>
                @error('event_id')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="name" class="form-input"
                           value="{{ old('name', $guest->name) }}" required>
                    @error('name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Nomor HP <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="phone" class="form-input"
                           value="{{ old('phone', $guest->phone) }}" required>
                    @error('phone')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="form-label">Alamat Surel <span style="color:var(--text-hint);">(Opsional)</span></label>
                <input type="email" name="email" class="form-input"
                       value="{{ old('email', $guest->email) }}">
                @error('email')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Catatan <span style="color:var(--text-hint);">(Opsional)</span></label>
                <textarea name="notes" rows="3" class="form-input resize-none">{{ old('notes', $guest->notes) }}</textarea>
                @error('notes')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 pt-4" style="border-top:1px solid var(--border);">
                <a href="{{ route('guests.index') }}" class="btn-outline">Batal</a>
                <button type="submit" class="btn-brand">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Perbarui Tamu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection