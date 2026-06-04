@extends('layouts.main-layout')

@section('title', 'Kelola Scanner')

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Kelola Scanner</h2>
    <p class="text-xs text-stone-500 mt-1">Daftar akun scanner dan penugasan acara</p>
</div>
<div class="flex items-center gap-4">
    <a href="{{ route('scanners.create') }}" class="flex items-center gap-2 px-5 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Scanner
    </a>
</div>
@endsection

@section('content')
<div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60 shadow-sm">
    @if($scanners->isEmpty())
    <div class="p-12 text-center">
        <div class="mb-4">
            <svg class="w-16 h-16 text-stone-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2a2 2 0 002-2v-6a2 2 0 00-2-2h-2m0 10V4a2 2 0 00-2-2h-8a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2z"></path></svg>
        </div>
        <h3 class="text-xl text-stone-900 font-bold mb-2">Belum Ada Scanner</h3>
        <p class="text-stone-600 mb-6">Anda belum membuat akun scanner untuk memindai undangan tamu.</p>
        <a href="{{ route('scanners.create') }}" class="px-6 py-2.5 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold inline-block shadow-sm">
            Buat Scanner Pertama
        </a>
    </div>
    @else
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-stone-200/50 text-[10px] font-bold text-stone-500 uppercase tracking-widest border-b border-stone-200/60">
                <th class="px-6 py-4 font-bold">Nama</th>
                <th class="px-6 py-4 font-bold">Email</th>
                <th class="px-6 py-4 font-bold">Acara yang Ditugaskan</th>
                <th class="px-6 py-4 font-bold">Status</th>
                <th class="px-6 py-4 text-right font-bold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200/60">
            @foreach($scanners as $scanner)
            <tr class="hover:bg-white transition-colors">
                <td class="px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-gradient-to-br from-amber-600/10 to-amber-700/25 rounded-full flex items-center justify-center text-[#7a5d47]">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <div>
                            <a href="{{ route('scanners.show', $scanner) }}" class="font-bold text-sm text-[#7a5d47] hover:underline">
                                {{ $scanner->name }}
                            </a>
                            <p class="text-[10px] text-stone-500 font-mono mt-0.5">ID: {{ $scanner->id }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-5 text-stone-600 text-sm font-mono">
                    {{ $scanner->email }}
                </td>
                <td class="px-6 py-5 text-stone-600 text-sm">
                    @if($scanner->eventScanners->count() > 0)
                        @foreach($scanner->eventScanners as $assignment)
                        <span class="inline-block bg-[#7a5d47]/10 text-[#7a5d47] px-3 py-1 rounded-full text-xs font-bold">
                            {{ $assignment->event->title }}
                        </span>
                        @endforeach
                    @else
                        <span class="text-stone-400 italic text-xs">Belum ditugaskan</span>
                    @endif
                </td>
                <td class="px-6 py-5">
                    <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-full uppercase bg-green-100 text-green-700">
                        Aktif
                    </span>
                </td>
                <td class="px-6 py-5 text-right">
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('scanners.show', $scanner) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] transition" title="Detail">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </a>
                        <a href="{{ route('scanners.edit', $scanner) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] transition" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                        <form action="{{ route('scanners.destroy', $scanner) }}" method="POST" class="inline" onsubmit="return confirm('Hapus scanner ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 transition" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@if($scanners->hasPages())
<div class="mt-6 flex justify-center">
    {{ $scanners->links() }}
</div>
@endif
@endsection
