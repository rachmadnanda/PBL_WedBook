@extends('layouts.main-layout')

@section('title', 'Acara Saya')

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Acara Saya</h2>
    <p class="text-xs text-stone-500 mt-1">Kelola dan atur acara Anda</p>
</div>
<div class="flex items-center gap-4">
    <a href="{{ route('events.create') }}" class="flex items-center gap-2 px-5 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Buat Acara
    </a>
</div>
@endsection

@section('content')
<div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-stone-200/50 text-[10px] font-bold text-stone-500 uppercase tracking-widest border-b border-stone-200/60">
                <th class="px-6 py-4 font-bold">Judul</th>
                <th class="px-6 py-4 font-bold">Tanggal</th>
                <th class="px-6 py-4 font-bold">Tempat</th>
                <th class="px-6 py-4 font-bold">Status</th>
                <th class="px-6 py-4 text-right font-bold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200/60">
            @forelse($events as $event)
            <tr class="hover:bg-white transition-colors">
                <td class="px-6 py-5">
                    <a href="{{ route('events.show', $event) }}" class="font-bold text-sm text-[#7a5d47] hover:underline">
                        {{ $event->title }}
                    </a>
                </td>
                <td class="px-6 py-5 text-stone-600 text-sm">
                    {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}
                </td>
                <td class="px-6 py-5 text-stone-600 text-sm">
                    {{ $event->venue_name }}
                </td>
                <td class="px-6 py-5">
                    <span class="inline-block px-3 py-1 text-[10px] font-bold rounded-full uppercase
                        @if($event->status == 'published')
                            bg-green-100 text-green-700
                        @elseif($event->status == 'draft')
                            bg-stone-200 text-stone-600
                        @else
                            bg-red-100 text-red-700
                        @endif
                    ">
                        {{ $event->status == 'published' ? 'Diterbitkan' : ($event->status == 'draft' ? 'Draf' : 'Diarsipkan') }}
                    </span>
                </td>
                <td class="px-6 py-5 text-right">
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('events.edit', $event) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] transition" title="Ubah">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </a>
                        <a href="{{ route('scanners.create', ['event_id' => $event->id]) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] transition" title="Tambah Scanner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M7 7v10a2 2 0 002 2h6a2 2 0 002-2V7M8 3v4M16 3v4"></path></svg>
                        </a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 transition" onclick="return confirm('Hapus acara ini?')" title="Hapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center">
                        <svg class="w-16 h-16 text-stone-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p class="text-stone-600 font-medium">Belum ada acara</p>
                        <a href="{{ route('events.create') }}" class="inline-block mt-3 text-[#7a5d47] font-bold hover:underline">+ Buat acara pertama Anda</a>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($events->count() > 0)
<div class="mt-6 flex justify-center">
    {{ $events->links() }}
</div>
@endif
@endsection