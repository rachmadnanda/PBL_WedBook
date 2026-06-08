@extends('layouts.admin')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold text-stone-900 mb-6">Acara Menunggu Persetujuan</h1>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-stone-50 border-b border-stone-200 text-stone-500 text-[10px] font-bold uppercase tracking-widest">
                    <th class="px-6 py-4">#</th>
                    <th class="px-6 py-4">Nama Acara</th>
                    <th class="px-6 py-4">Tempat</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100 text-sm">
                @forelse($pendingEvents as $event)
                    <tr class="hover:bg-stone-50/50">
                        <td class="px-6 py-4">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-bold text-stone-900">{{ $event->title }}</td>
                        <td class="px-6 py-4 text-stone-600">{{ $event->venue_name }}</td>
                        <td class="px-6 py-4 text-stone-600">{{ $event->event_date?->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <form action="{{ route('admin.pending-events.approve', $event->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white rounded-lg text-xs font-bold transition shadow-sm">Setujui</button>
                                </form>
                                <form action="{{ route('admin.pending-events.reject', $event->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-xs font-bold transition shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menolak acara ini?')">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-stone-500">
                            Tidak ada acara menunggu persetujuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
