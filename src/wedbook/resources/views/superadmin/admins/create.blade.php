@extends('layouts.main-layout')

@section('title', 'Buat Pengelola')

@section('header')
<div>
    <h1 class="text-lg font-bold" style="color:var(--text-main);">Buat Akun Pengelola</h1>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Daftarkan pengelola acara baru</p>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('superadmin.admins.index') }}" class="btn-outline">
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
        <form method="POST" action="{{ route('superadmin.admins.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="form-label">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                <input type="text" name="name" class="form-input"
                       value="{{ old('name') }}" required placeholder="Nama pengelola">
                @error('name')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="form-label">Alamat Surel <span style="color:#ef4444;">*</span></label>
                <input type="email" name="email" class="form-input"
                       value="{{ old('email') }}" required placeholder="pengelola@email.com">
                @error('email')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Kata Sandi <span style="color:#ef4444;">*</span></label>
                    <input type="password" name="password" class="form-input"
                           required placeholder="Minimal 8 karakter">
                    @error('password')<p class="text-xs mt-1.5" style="color:#ef4444;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Konfirmasi <span style="color:#ef4444;">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input"
                           required placeholder="Ulangi kata sandi">
                </div>
            </div>

            <div class="p-4 rounded-xl" style="background:var(--info-bg); border:1px solid #bfdbfe;">
                <div class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 mt-0.5 flex-shrink-0" style="color:#1e40af;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                    </svg>
                    <p class="text-xs" style="color:var(--info-text);">
                        Akun pengelola akan langsung aktif. Bagikan surel dan kata sandi secara aman kepada pengelola yang bersangkutan.
                    </p>
                </div>
            </div>

            <div class="flex gap-3 pt-2" style="border-top:1px solid var(--border);">
                <a href="{{ route('superadmin.admins.index') }}" class="btn-outline flex-1 justify-center">
                    Batal
                </a>
                <button type="submit" class="btn-brand flex-1 justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/>
                    </svg>
                    Buat Pengelola
                </button>
            </div>
        </form>
    </div>
</div>
@endsection