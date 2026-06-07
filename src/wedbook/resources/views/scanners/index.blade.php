@extends('layouts.main-layout')

@section('title', 'Kelola Petugas')

@section('header')
<div>
    <h2 class="text-xl font-bold" style="color:var(--text-main);">Kelola Petugas</h2>
    <p class="text-xs mt-0.5" style="color:var(--text-hint);">Daftar akun petugas pindai dan penugasan acara</p>
</div>
<a href="{{ route('scanners.create') }}" class="btn-brand">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
    </svg>
    Tambah Petugas
</a>
@endsection

@section('content')
<div class="table-container">
    @if($scanners->isEmpty())
    <div class="px-6 py-16 text-center">
        <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4"
             style="background:var(--brand-light);">
            <svg class="w-8 h-8" style="color:var(--brand);" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z"/>
            </svg>
        </div>
        <p class="font-semibold mb-1" style="color:var(--text-main);">Belum ada petugas pindai</p>
        <p class="text-sm mb-4" style="color:var(--text-hint);">
            Tambahkan akun petugas untuk memindai Kode QR tamu saat acara berlangsung.
        </p>
        <a href="{{ route('scanners.create') }}" class="btn-brand">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            Tambah Petugas Pertama
        </a>
    </div>
    @else
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="table-head">
                <th>Nama Petugas</th>
                <th>Alamat Surel</th>
                <th>Acara yang Ditugaskan</th>
                <th>Status</th>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scanners as $scanner)
            <tr class="table-row">

                {{-- Nama --}}
                <td>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold"
                             style="background:var(--brand-light); color:var(--brand);">
                            {{ strtoupper(substr($scanner->name, 0, 1)) }}
                        </div>
                        <div>
                            <a href="{{ route('scanners.show', $scanner) }}"
                               class="font-bold text-sm hover:underline"
                               style="color:var(--brand);">
                                {{ $scanner->name }}
                            </a>
                            <p class="text-[10px] mt-0.5 font-mono" style="color:var(--text-hint);">
                                ID: {{ $scanner->id }}
                            </p>
                        </div>
                    </div>
                </td>

                {{-- Email --}}
                <td>
                    <p class="text-sm font-mono" style="color:var(--text-muted);">
                        {{ $scanner->email }}
                    </p>
                </td>

                {{-- Acara --}}
                <td>
                    @if($scanner->eventScanners->count() > 0)
                        <div class="flex flex-wrap gap-1">
                            @foreach($scanner->eventScanners as $assignment)
                            <span class="badge badge-selesai">
                                {{ $assignment->event->title }}
                            </span>
                            @endforeach
                        </div>
                    @else
                        <span class="text-xs italic" style="color:var(--text-hint);">Belum ditugaskan</span>
                    @endif
                </td>

                {{-- Status --}}
                <td>
                    <span class="badge badge-aktif">Aktif</span>
                </td>

                {{-- Aksi --}}
                <td>
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('scanners.show', $scanner) }}"
                           class="action-btn" title="Lihat Detail">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </a>
                        <a href="{{ route('scanners.edit', $scanner) }}"
                           class="action-btn" title="Ubah">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                            </svg>
                        </a>
                        <form action="{{ route('scanners.destroy', $scanner) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus petugas {{ addslashes($scanner->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn danger" title="Hapus">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($scanners->hasPages())
    <div class="px-6 py-4 flex items-center justify-between" style="border-top:1px solid var(--border);">
        <p class="text-sm" style="color:var(--text-hint);">
            Menampilkan {{ $scanners->firstItem() }}–{{ $scanners->lastItem() }} dari {{ $scanners->total() }} petugas
        </p>
        <div class="flex items-center gap-1">
            @if($scanners->onFirstPage())
                <span class="page-btn disabled"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg></span>
            @else
                <a href="{{ $scanners->previousPageUrl() }}" class="page-btn"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg></a>
            @endif
            @foreach($scanners->getUrlRange(1, $scanners->lastPage()) as $page => $url)
                @if($page == $scanners->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                @endif
            @endforeach
            @if($scanners->hasMorePages())
                <a href="{{ $scanners->nextPageUrl() }}" class="page-btn"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></a>
            @else
                <span class="page-btn disabled"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg></span>
            @endif
        </div>
    </div>
    @endif
    @endif
</div>
@endsection