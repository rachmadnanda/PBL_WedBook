@extends('layouts.main-layout')

@section('title', 'Ubah Pengelola')

@section('header')
<div>
    <h1 class="text-lg font-bold" style="color:var(--text-main);">Ubah Pengelola</h1>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Memperbarui akun: {{ $admin->name }}</p>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('superadmin.admins.show', $admin) }}" class="btn-outline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
        Kembali
    </a>
    <div class="flex items-center gap-3 pl-3" style="border-left:1px solid var(--border);">
        <div class="text-right">
            <p class="text-sm font-bold" style="color:var(--text-main);">{{ Auth::user()->name }}</p>
            <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Admin Utama</p>
        </div>
        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold"
             style="background:var(--brand);">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-lg mx-auto">
    <div class="card p-7">
        <form id="update-admin-form" method="POST" action="{{ route('superadmin.admins.update', $admin) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                <input type="text" name="name" class="form-input"
                       value="{{ old('name', $admin->name) }}" required>
                @error('name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Alamat Surel <span style="color:#ef4444;">*</span></label>
                <input type="email" name="email" class="form-input"
                       value="{{ old('email', $admin->email) }}" required>
                @error('email')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            {{-- Kata sandi baru (opsional) --}}
            <div class="p-4 rounded-xl" style="background:var(--brand-light); border:1px solid var(--brand-border);">
                <label class="form-label">
                    Kata Sandi Baru
                    <span class="font-normal normal-case" style="color:var(--text-hint);">(Opsional)</span>
                </label>
                <input type="password" name="password" class="form-input"
                       placeholder="Kosongkan jika tidak ingin mengubah">
                <p class="text-xs mt-1.5" style="color:var(--text-muted);">Isi hanya jika ingin mengganti kata sandi pengelola ini.</p>
                @error('password')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center justify-between pt-2" style="border-top:1px solid var(--border);">
                {{-- Hapus pengelola --}}
                <button type="submit"
                        form="delete-admin-form"
                        class="btn-danger">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                    </svg>
                    Hapus
                </button>

                <div class="flex gap-3">
                    <a href="{{ route('superadmin.admins.show', $admin) }}" class="btn-outline">
                        Batal
                    </a>
                    <button type="submit" class="btn-brand">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Perbarui
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Hidden Form for Delete Action --}}
<form id="delete-admin-form"
      action="{{ route('superadmin.admins.destroy', $admin) }}"
      method="POST"
      class="hidden"
      onsubmit="return confirm('Hapus akun pengelola {{ addslashes($admin->name) }}?\nTindakan ini tidak dapat dibatalkan.')">
    @csrf
    @method('DELETE')
</form>
@endsection