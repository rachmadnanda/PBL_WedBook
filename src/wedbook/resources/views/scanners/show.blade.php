@extends('layouts.main-layout')

@section('title', 'Detail Petugas: ' . $scanner->name)

@section('header')
    <div>
        <h2 class="text-xl font-bold" style="color:var(--text-main);">Detail Petugas Pindai</h2>
        <p class="text-xs mt-0.5" style="color:var(--text-hint);">Informasi akun dan riwayat pemindaian</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('scanners.edit', $scanner) }}" class="btn-brand">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
            </svg>
            Ubah
        </a>
        <a href="{{ route('scanners.index') }}" class="btn-outline">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali
        </a>
    </div>
@endsection

@section('content')
    <div class="space-y-5">

        {{-- ── Baris atas: Info + Statistik ──────────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

            {{-- Info Akun --}}
            <div class="lg:col-span-2 card p-6">
                <div class="flex items-center gap-2 mb-5">
                    <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                    <h3 class="font-bold text-sm" style="color:var(--text-main);">Informasi Akun</h3>
                </div>

                {{-- Nama & ID --}}
                <div class="flex items-center gap-4 mb-6 pb-5" style="border-bottom:1px solid var(--border);">
                    <div class="w-14 h-14 rounded-full flex items-center justify-center text-xl font-bold text-white flex-shrink-0"
                        style="background:var(--brand);">
                        {{ strtoupper(substr($scanner->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-xl font-bold" style="color:var(--text-main);">{{ $scanner->name }}</p>
                        <p class="text-xs font-mono mt-0.5" style="color:var(--text-hint);">ID: {{ $scanner->id }}</p>
                        <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-full"
                            style="background:#d1fae5; color:#065f46;">Aktif</span>
                    </div>
                </div>

                {{-- Detail --}}
                <div class="grid grid-cols-2 gap-4 mb-5">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest mb-1" style="color:var(--text-hint);">
                            Alamat Surel</p>
                        <p class="text-sm font-mono" style="color:var(--text-main);">{{ $scanner->email }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest mb-1" style="color:var(--text-hint);">
                            Bergabung</p>
                        <p class="text-sm" style="color:var(--text-main);">
                            {{ $scanner->created_at->translatedFormat('d M Y') }}
                        </p>
                    </div>
                </div>

                {{-- Acara yang ditugaskan --}}
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--text-hint);">Acara
                        yang Ditugaskan</p>
                    @if($scanner->eventScanners->isNotEmpty())
                        @php $assignment = $scanner->eventScanners->first(); @endphp
                        <div class="flex items-start gap-3 p-4 rounded-xl"
                            style="background:var(--brand-light); border:1px solid var(--brand-border);">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5"
                                style="background:var(--brand);">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-sm" style="color:var(--text-main);">{{ $assignment->event->title }}</p>
                                <p class="text-xs mt-0.5" style="color:var(--text-muted);">
                                    {{ $assignment->event->event_date->translatedFormat('d M Y') }}
                                    &bull; {{ $assignment->event->venue_name }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2.5 p-4 rounded-xl"
                            style="background:var(--warning-bg); border:1px solid #fde68a;">
                            <svg class="w-4 h-4 flex-shrink-0" style="color:var(--warning-text);" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <p class="text-xs font-bold" style="color:var(--warning-text);">
                                Petugas ini belum ditugaskan ke acara apa pun.
                                <a href="{{ route('scanners.edit', $scanner) }}" class="underline">Ubah sekarang →</a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Statistik --}}
            <div class="space-y-4">
                <a href="#riwayat" class="card card-hover p-5 block" style="border-top:4px solid var(--brand);">
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--text-hint);">Total
                        Pindaian</p>
                    <p class="text-5xl font-bold" style="color:var(--brand);">{{ $scanner->scanLogs->count() }}</p>
                    <p class="text-xs mt-2" style="color:var(--text-hint);">kali memindai tamu →</p>
                </a>

                @if($scanner->scanLogs->count() > 0)
                    <div class="card p-5">
                        <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--text-hint);">Pindaian
                            Terakhir</p>
                        <p class="font-bold text-sm" style="color:var(--text-main);">
                            {{ $scanner->scanLogs->sortByDesc('scanned_at')->first()->scanned_at->diffForHumans() }}
                        </p>
                        <p class="text-xs mt-0.5" style="color:var(--text-hint);">
                            {{ $scanner->scanLogs->sortByDesc('scanned_at')->first()->scanned_at->translatedFormat('d M Y H:i') }}
                        </p>
                    </div>
                @endif

                <div class="card p-5">
                    <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:var(--text-hint);">Aksi</p>
                    <div class="space-y-2">
                        <a href="{{ route('scanners.edit', $scanner) }}"
                            class="flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors row-hover">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                                    style="background:var(--brand-light);">
                                    <svg class="w-3.5 h-3.5" style="color:var(--brand);" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
                                    </svg>
                                </div>
                                <span class="text-sm font-semibold" style="color:var(--text-main);">Ubah Akun</span>
                            </div>
                            <svg class="w-3 h-3" style="color:var(--text-hint);" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                        <form action="{{ route('scanners.destroy', $scanner) }}" method="POST"
                            onsubmit="return confirm('Hapus akun petugas {{ addslashes($scanner->name) }}?\nTindakan ini tidak dapat dibatalkan.')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition-colors"
                                style="hover:background:#fee2e2;">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                                        style="background:#fee2e2;">
                                        <svg class="w-3.5 h-3.5" style="color:#ef4444;" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </div>
                                    <span class="text-sm font-semibold" style="color:#ef4444;">Hapus Akun</span>
                                </div>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Riwayat Pindaian ────────────────────────────────── --}}
        @if($scanner->scanLogs->count() > 0)
            <div class="table-container" id="riwayat">
                <div class="px-6 py-4 flex items-center justify-between" style="border-bottom:1px solid var(--border);">
                    <div class="flex items-center gap-2">
                        <span class="w-1 h-4 rounded-full" style="background:var(--brand);"></span>
                        <h3 class="font-bold text-sm" style="color:var(--text-main);">Riwayat Pindaian Terbaru</h3>
                    </div>
                    @if($scanner->scanLogs->count() > 20)
                        <span class="text-xs" style="color:var(--text-hint);">
                            Menampilkan 20 dari {{ $scanner->scanLogs->count() }} pindaian
                        </span>
                    @endif
                </div>
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="table-head">
                            <th>Waktu</th>
                            <th>Nama Tamu</th>
                            <th>Kategori</th>
                            <th class="text-center">Jenis Pindaian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($scanner->scanLogs->sortByDesc('scanned_at')->take(20) as $log)
                            <tr class="table-row">
                                <td>
                                    <p class="text-sm" style="color:var(--text-main);">
                                        {{ $log->scanned_at->translatedFormat('d M Y H:i') }}
                                    </p>
                                    <p class="text-xs mt-0.5" style="color:var(--text-hint);">
                                        {{ $log->scanned_at->diffForHumans() }}
                                    </p>
                                </td>
                                <td>
                                    <p class="font-bold text-sm" style="color:var(--text-main);">{{ $log->guest->name }}</p>
                                </td>
                                <td>
                                    @php
                                        $catColor = match ($log->guest->category ?? '') {
                                            'Family', 'Keluarga' => ['bg' => '#eff6ff', 'color' => '#1e40af'],
                                            'Friends', 'Teman' => ['bg' => '#f0fdf4', 'color' => '#166534'],
                                            'Colleagues', 'Rekan' => ['bg' => '#f5f3ff', 'color' => '#5b21b6'],
                                            default => ['bg' => 'var(--border-subtle)', 'color' => 'var(--text-muted)'],
                                        };
                                    @endphp
                                    <span class="badge" style="background:{{ $catColor['bg'] }}; color:{{ $catColor['color'] }};">
                                        {{ $log->guest->category ?? '—' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge"
                                        style="background:{{ $log->scan_type === 'check-in' ? '#d1fae5' : '#fef3c7' }};
                                                                                     color:{{ $log->scan_type === 'check-in' ? '#065f46' : '#92400e' }};">
                                        {{ $log->scan_type === 'check-in' ? 'Lapor Masuk' : 'Suvenir' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
@endsection