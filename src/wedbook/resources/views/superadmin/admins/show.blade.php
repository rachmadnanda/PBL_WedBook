@extends('layouts.main-layout')

@section('title', 'Detail Pengelola')

@section('header')
<div>
    <h1 class="text-lg font-bold" style="color:var(--text-main);">Detail Pengelola: {{ $admin->name }}</h1>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Rincian profil dan daftar acara yang dikelola</p>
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
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Profile Card -->
    <div class="lg:col-span-1 bg-white border border-stone-200 rounded-2xl p-6">
        <div class="text-center">
            <div class="w-32 h-32 rounded-full mx-auto mb-4 border-4 flex items-center justify-center text-white text-4xl font-bold"
                 style="background:var(--brand); border-color:var(--brand-border);">
                {{ strtoupper(substr($admin->name, 0, 1)) }}
            </div>
            <h3 class="text-2xl text-stone-900 mb-1 font-bold">{{ $admin->name }}</h3>
            <p class="text-stone-600 mb-4 font-mono text-sm">{{ $admin->email }}</p>
            <p class="text-xs text-stone-500 pb-4 border-b border-stone-200 mb-4">Bergabung {{ $admin->created_at->format('d M Y') }}</p>

            <div class="flex gap-2">
                <a href="{{ route('superadmin.admins.edit', $admin) }}" class="flex-1 btn-outline justify-center">
                    Edit
                </a>
                <form action="{{ route('superadmin.admins.destroy', $admin) }}" method="POST" class="flex-1"
                      onsubmit="return confirm('Hapus akun admin ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full btn-danger justify-center">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Events Stats -->
    <div class="lg:col-span-2 space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                <p class="text-blue-600 text-xs font-bold uppercase tracking-widest mb-2">Total Acara</p>
                <p class="text-4xl text-blue-900 font-bold">{{ $admin->events->count() }}</p>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                <p class="text-emerald-600 text-xs font-bold uppercase tracking-widest mb-2">Acara Disetujui</p>
                <p class="text-4xl text-emerald-900 font-bold">{{ $admin->events->where('status', 'published')->count() }}</p>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
            <p class="text-amber-600 text-xs font-bold uppercase tracking-widest mb-2">Acara Menunggu Persetujuan</p>
            <p class="text-4xl text-amber-900 font-bold">{{ $admin->events->where('status', 'draft')->count() }}</p>
        </div>
    </div>
</div>

<!-- Events List -->
<div>
    <h3 class="text-xl text-stone-900 mb-4 font-bold">Semua Acara yang Diajukan</h3>

    @if($admin->events->count() > 0)
        <div class="space-y-3">
            @foreach($admin->events->sortByDesc('created_at') as $event)
                <div class="card p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="font-bold text-stone-900 mb-1 text-sm">{{ $event->title }}</h4>
                            <p class="text-xs text-stone-500">{{ $event->event_date->translatedFormat('d M Y') }} &bull; {{ $event->venue_name }}</p>
                            <div class="flex gap-2 mt-2">
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full
                                    @if($event->status === 'published') bg-emerald-100 text-emerald-800
                                    @elseif($event->status === 'draft') bg-amber-100 text-amber-800
                                    @else bg-red-100 text-red-800
                                    @endif
                                ">
                                    @if($event->status === 'published') Disetujui / Aktif
                                    @elseif($event->status === 'draft') Menunggu Persetujuan
                                    @else {{ ucfirst($event->status) }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12 bg-stone-50 rounded-xl border border-stone-200">
            <p class="text-stone-400 text-sm">Belum ada acara yang diajukan oleh admin ini</p>
        </div>
    @endif
</div>
@endsection
