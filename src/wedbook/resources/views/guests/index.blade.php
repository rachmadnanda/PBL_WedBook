@extends('layouts.main-layout')

@section('title', 'Daftar Tamu')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Daftar Tamu</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Kelola semua tamu acara Anda</p>
</div>
<div class="flex items-center gap-2">
    <a href="{{ route('guests.import-form') }}" class="btn-outline">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
        </svg>
        Impor
    </a>
    <a href="{{ request('event_id') ? route('export.guests-by-event-excel', request('event_id')) : route('export.all-guests-excel') }}"
       class="btn-success">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
        </svg>
        Ekspor Excel
    </a>
    <a href="{{ route('guests.create') }}" class="btn-brand">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Tamu
    </a>
</div>
@endsection

@section('content')

{{-- Filter Acara --}}
<div class="card p-5 mb-5">
    <form method="GET" class="flex gap-3 flex-wrap items-end">
        <div class="flex-1 min-w-56">
            <label class="form-label">Filter berdasarkan Acara</label>
            <select name="event_id" class="form-select">
                <option value="">Semua Acara</option>
                @foreach($events ?? [] as $event)
                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                    {{ $event->title }}
                </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-brand">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z"/>
            </svg>
            Filter
        </button>
        @if(request('event_id'))
        <a href="{{ route('guests.index') }}" class="btn-outline">Reset</a>
        @endif
    </form>
</div>

{{-- Tabel --}}
<div class="table-container">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="table-head">
                <th>Nama</th>
                <th>Nomor HP</th>
                <th>Acara</th>
                <th>Status Hadir</th>
                <th>Suvenir</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $guest)
            <tr class="table-row">
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold"
                             style="background:var(--brand-light); color:var(--brand);">
                            {{ strtoupper(substr($guest->name, 0, 1)) }}
                        </div>
                        <p class="font-bold text-sm" style="color:var(--text-main);">{{ $guest->name }}</p>
                    </div>
                </td>
                <td>
                    <p class="text-sm" style="color:var(--text-muted);">{{ $guest->phone ?? '—' }}</p>
                </td>
                <td>
                    <p class="text-sm" style="color:var(--text-muted);">{{ $guest->event->title ?? '—' }}</p>
                </td>
                <td>
                    @if($guest->check_in_status)
                        <span class="badge badge-aktif">
                            {{ $guest->check_in_at ? \Carbon\Carbon::parse($guest->check_in_at)->format('d M H:i') : 'Hadir' }}
                        </span>
                    @else
                        <span class="badge badge-draf">Menunggu</span>
                    @endif
                </td>
                <td>
                    @if($guest->souvenir_taken)
                        <span class="badge" style="background:var(--warning-bg); color:var(--warning-text);">Sudah Diambil</span>
                    @else
                        <span class="badge badge-draf">—</span>
                    @endif
                </td>
                <td>
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('guest.show', $guest->qr_code) }}" target="_blank"
                           class="action-btn" title="Lihat Kode QR">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z"/>
                            </svg>
                        </a>
                        <a href="{{ route('guests.edit', $guest) }}" class="action-btn" title="Ubah">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                            </svg>
                        </a>
                        <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus tamu {{ addslashes($guest->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="action-btn danger" title="Hapus">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 rounded-full flex items-center justify-center mb-4"
                             style="background:var(--brand-light);">
                            <svg class="w-8 h-8" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                            </svg>
                        </div>
                        <p class="font-semibold mb-1" style="color:var(--text-main);">Belum ada tamu</p>
                        <p class="text-sm mb-4" style="color:var(--text-hint);">Tambah tamu secara manual atau impor dari Excel.</p>
                        <div class="flex gap-2">
                            <a href="{{ route('guests.create') }}" class="btn-brand">Tambah Tamu</a>
                            <a href="{{ route('guests.import-form') }}" class="btn-outline">Impor Excel</a>
                        </div>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($guests->hasPages())
<div class="mt-5 flex items-center justify-between">
    <p class="text-sm" style="color:var(--text-hint);">
        Menampilkan {{ $guests->firstItem() }}–{{ $guests->lastItem() }} dari {{ $guests->total() }} tamu
    </p>
    <div class="flex items-center gap-1">
        @if($guests->onFirstPage())
            <span class="page-btn disabled"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg></span>
        @else
            <a href="{{ $guests->previousPageUrl() }}" class="page-btn"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg></a>
        @endif
        @foreach($guests->getUrlRange(1, $guests->lastPage()) as $page => $url)
            @if($page == $guests->currentPage())
                <span class="page-btn active">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
            @endif
        @endforeach
        @if($guests->hasMorePages())
            <a href="{{ $guests->nextPageUrl() }}" class="page-btn"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></a>
        @else
            <span class="page-btn disabled"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span>
        @endif
    </div>
</div>
@endif

@endsection