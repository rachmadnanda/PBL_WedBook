@extends('layouts.main-layout')

@section('title', 'Daftar Tamu')

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Daftar Tamu</h2>
    <p class="text-xs text-stone-500 mt-1">Kelola semua tamu acara Anda</p>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('guests.import-form') }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors font-bold text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
        Impor
    </a>
    <a href="{{ request('event_id') ? route('export.guests-by-event-excel', request('event_id')) : route('export.all-guests-excel') }}" class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors font-bold text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4-4m0 0l-4 4m4-4v12"></path></svg>
        Ekspor
    </a>
    <a href="{{ route('guests.create') }}" class="flex items-center gap-2 px-5 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Tamu
    </a>
</div>
@endsection

@section('content')

            <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60 p-6 mb-6">
                <form method="GET" class="flex gap-3 flex-wrap items-end">
                    <div class="flex-1 min-w-64">
                        <label class="block text-stone-900 font-bold mb-2 text-sm">Filter berdasarkan Acara</label>
                        <select name="event_id" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition">
                            <option value="">Semua Acara</option>
                            @foreach($events ?? [] as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="flex items-center gap-2 bg-[#7a5d47] hover:bg-[#6a4f3d] text-white px-5 py-3 rounded-xl transition font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 010-2h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Filter
                    </button>
                    <a href="{{ route('guests.index') }}" class="border border-stone-200/60 bg-white text-stone-600 hover:bg-stone-100 px-5 py-3 rounded-xl transition font-bold">
                        Reset
                    </a>
                </form>
            </div>

            <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-stone-200/50 text-[10px] font-bold text-stone-500 uppercase tracking-widest border-b border-stone-200/60">
                            <th class="px-6 py-4 font-bold">Nama</th>
                            <th class="px-6 py-4 font-bold">No. HP</th>
                            <th class="px-6 py-4 font-bold">Acara</th>
                            <th class="px-6 py-4 font-bold">Check-in</th>
                            <th class="px-6 py-4 font-bold">Suvenir</th>
                            <th class="px-6 py-4 text-right font-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200/60">
                        @forelse($guests as $guest)
                        <tr class="hover:bg-white transition-colors">
                            <td class="px-6 py-5">
                                <p class="font-bold text-sm text-stone-900">{{ $guest->name }}</p>
                            </td>
                            <td class="px-6 py-5 text-stone-600 text-sm">
                                {{ $guest->phone }}
                            </td>
                            <td class="px-6 py-5 text-stone-600 text-sm">
                                {{ $guest->event->title ?? '-' }}
                            </td>
                            <td class="px-6 py-5">
                                @if($guest->check_in_status)
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-full uppercase">
                                        {{ \Carbon\Carbon::parse($guest->check_in_at)->format('d M H:i') }}
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 bg-stone-200 text-stone-600 text-[10px] font-bold rounded-full uppercase">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                @if($guest->souvenir_taken)
                                    <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-full uppercase">Sudah Diambil</span>
                                @else
                                    <span class="inline-block px-3 py-1 bg-stone-200 text-stone-600 text-[10px] font-bold rounded-full uppercase">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('guests.edit', $guest) }}" class="text-[#7a5d47] hover:text-[#6a4f3d] transition" title="Ubah">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <a href="{{ route('guest.show', $guest->qr_code) }}" target="_blank" class="text-blue-600 hover:text-blue-700 transition" title="Kode QR">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </a>
                                    <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-700 transition" onclick="return confirm('Hapus tamu ini?')" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-stone-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    <p class="text-stone-600 font-medium">Belum ada tamu</p>
                                    <a href="{{ route('guests.create') }}" class="inline-block mt-3 text-[#7a5d47] font-bold hover:underline">+ Tambah tamu pertama Anda</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

@if($guests->count() > 0)
<div class="mt-6 flex justify-center">
    {{ $guests->links() }}
</div>
@endif
@endsection
