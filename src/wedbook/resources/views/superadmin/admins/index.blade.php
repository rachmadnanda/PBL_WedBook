@extends('layouts.main-layout')

@section('title', 'Kelola Pengelola')

@section('header')
<div>
    <h1 class="text-lg font-bold" style="color:var(--text-main);">Kelola Pengelola</h1>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Daftar akun pengelola acara</p>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('superadmin.admins.create') }}" class="btn-brand">
        + Buat Pengelola
    </a>
    <div class="flex items-center gap-3 pl-3" style="border-left:1px solid var(--border);">
        <div class="text-right">
            <p class="text-sm font-bold" style="color:var(--text-main);">{{ Auth::user()->name }}</p>
            <p class="text-[10px] font-bold uppercase tracking-widest" style="color:var(--text-hint);">Admin Utama</p>
        </div>
        <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold"
             style="background:var(--brand);">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
    </div>
</div>
@endsection

@section('content')
@if($admins->count() > 0)
    <div class="grid grid-cols-1 gap-4">
        @foreach($admins as $admin)
            <div class="card bg-white p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-4 flex-1">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center text-white text-xl font-bold flex-shrink-0"
                             style="background:var(--brand);">
                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-lg text-stone-900 font-bold">{{ $admin->name }}</h3>
                            <p class="text-stone-600 font-mono text-sm">{{ $admin->email }}</p>
                            <p class="text-xs text-stone-500 mt-1">Terdaftar {{ $admin->created_at->diffForHumans() }}</p>
                            <p class="text-sm text-stone-600 mt-2 font-bold" style="color:var(--brand);">{{ $admin->events->count() }} acara dibuat</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('superadmin.admins.show', $admin) }}" class="btn-outline">
                            Lihat
                        </a>
                        <a href="{{ route('superadmin.admins.edit', $admin) }}" class="btn-outline" style="color:var(--brand); border-color:var(--brand-border); background:var(--brand-light);">
                            Ubah
                        </a>
                        <form action="{{ route('superadmin.admins.destroy', $admin) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Apakah Anda yakin? Tindakan ini akan menghapus akun admin.')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    @if($admins->hasPages())
    <div class="mt-8 flex justify-end">
        {{ $admins->links() }}
    </div>
    @endif
@else
    <div class="text-center py-16 bg-stone-50 rounded-2xl border border-stone-200">
        <svg class="w-20 h-20 mx-auto text-stone-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
        <p class="text-stone-500 text-lg">Belum ada admin yang dibuat</p>
        <a href="{{ route('superadmin.admins.create') }}" class="text-[#8b5a2b] font-bold hover:underline mt-2 inline-block">Buat admin pertama →</a>
    </div>
@endif
@endsection
