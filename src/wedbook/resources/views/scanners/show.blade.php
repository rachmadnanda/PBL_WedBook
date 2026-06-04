@extends('layouts.main-layout')

@section('title', 'Detail Scanner: ' . $scanner->name)

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Detail Scanner</h2>
    <p class="text-xs text-stone-500 mt-1">Detail akun scanner dan riwayat pemindaian tamu</p>
</div>
<div class="flex items-center gap-4">
    <a href="{{ route('scanners.index') }}" class="text-stone-600 hover:text-stone-800 font-bold inline-flex items-center gap-2 text-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
    </a>
</div>
@endsection

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <!-- Header Card -->
    <div class="bg-[#faf9f8] rounded-2xl border border-stone-200/60 p-8 flex items-center justify-between shadow-sm">
        <div>
            <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-full uppercase bg-[#7a5d47]/10 text-[#7a5d47] mb-3">Scanner Account</span>
            <h1 class="text-3xl text-stone-900 font-bold">{{ $scanner->name }}</h1>
            <p class="text-xs text-stone-500 font-mono mt-1">ID: {{ $scanner->id }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('scanners.edit', $scanner) }}" class="flex items-center gap-2 px-5 py-2.5 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold shadow-sm">
                <i class="fas fa-edit"></i> Edit Akun
            </a>
            <form action="{{ route('scanners.destroy', $scanner) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun scanner ini? Tindakan ini tidak bisa dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex items-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl transition-colors font-bold shadow-sm">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Info & Stats Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Account Info -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200/60 p-8 shadow-sm">
            <h3 class="text-xl text-stone-900 font-bold mb-6">Informasi Akun</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-stone-500 text-xs uppercase tracking-wider font-bold">Alamat Email</p>
                    <p class="text-stone-950 font-mono text-sm mt-1.5">{{ $scanner->email }}</p>
                </div>
                <div>
                    <p class="text-stone-500 text-xs uppercase tracking-wider font-bold">Tanggal Dibuat</p>
                    <p class="text-stone-950 text-sm mt-1.5">{{ $scanner->created_at->format('d M Y H:i') }} WIB</p>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-stone-200/60">
                <p class="text-stone-500 text-xs uppercase tracking-wider font-bold mb-4">Acara yang Ditugaskan</p>
                @if($scanner->eventScanners->count() > 0)
                    @foreach($scanner->eventScanners as $assignment)
                    <div class="bg-[#faf9f8] border border-stone-200/60 rounded-xl p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="text-lg text-stone-950 font-bold">{{ $assignment->event->title }}</h4>
                                <div class="mt-3 space-y-2 text-stone-600 text-sm">
                                    <p><i class="fas fa-calendar-alt text-[#7a5d47] mr-2"></i>{{ $assignment->event->event_date->format('d M Y') }}</p>
                                    <p><i class="fas fa-map-marker-alt text-[#7a5d47] mr-2"></i>{{ $assignment->event->venue_name }}</p>
                                </div>
                            </div>
                            <div class="text-[#7a5d47] bg-[#7a5d47]/5 p-4 rounded-xl">
                                <i class="fas fa-calendar-check text-2xl"></i>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="bg-amber-50/50 border border-amber-200/60 text-amber-900 rounded-xl p-4 flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle text-amber-600"></i>
                        <p class="text-xs">Scanner ini belum ditugaskan ke acara apa pun. Edit akun untuk menugaskannya.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Statistics -->
        <div class="bg-[#faf9f8] rounded-2xl border border-stone-200/60 p-6 space-y-4 shadow-sm">
            <h3 class="text-lg text-stone-950 font-bold mb-4">Statistik Scan</h3>
            
            <div class="bg-white border border-stone-200/60 rounded-xl p-5">
                <p class="text-stone-500 text-xs uppercase tracking-wider font-bold">Total Pindaian</p>
                <p class="text-4xl font-bold text-[#7a5d47] mt-2">{{ $scanner->scanLogs->count() }}</p>
            </div>

            @if($scanner->scanLogs->count() > 0)
            <div class="bg-white border border-stone-200/60 rounded-xl p-5">
                <p class="text-stone-500 text-xs uppercase tracking-wider font-bold">Pindaian Terakhir</p>
                <p class="text-stone-900 font-bold mt-2">{{ $scanner->scanLogs->first()->scanned_at->diffForHumans() }}</p>
            </div>
            @endif

            <div class="bg-white border border-stone-200/60 rounded-xl p-5">
                <p class="text-stone-500 text-xs uppercase tracking-wider font-bold">Status Akun</p>
                <div class="mt-2.5">
                    <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-full uppercase bg-green-100 text-green-700">
                        Aktif
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Scan History Logs -->
    @if($scanner->scanLogs->count() > 0)
    <div class="bg-white rounded-2xl border border-stone-200/60 p-8 shadow-sm">
        <h2 class="text-2xl text-stone-900 font-bold mb-6">Riwayat Scan Terbaru</h2>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#faf9f8] text-[10px] font-bold text-stone-500 uppercase tracking-widest border-b border-stone-200/60">
                        <th class="px-6 py-4 font-bold">Waktu</th>
                        <th class="px-6 py-4 font-bold">Nama Tamu</th>
                        <th class="px-6 py-4 font-bold">Kategori</th>
                        <th class="px-6 py-4 text-center font-bold">Tipe Scan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($scanner->scanLogs->take(20) as $log)
                    <tr class="hover:bg-stone-50/40 transition-colors">
                        <td class="px-6 py-4 text-stone-600 text-sm">
                            {{ $log->scanned_at->format('d M Y H:i:s') }}
                        </td>
                        <td class="px-6 py-4 font-bold text-stone-900 text-sm">{{ $log->guest->name }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase
                                @if($log->guest->category === 'Family')
                                    bg-blue-100 text-blue-700
                                @elseif($log->guest->category === 'Friends')
                                    bg-green-100 text-green-700
                                @elseif($log->guest->category === 'Colleagues')
                                    bg-purple-100 text-purple-700
                                @else
                                    bg-stone-200 text-stone-600
                                @endif
                            ">
                                {{ $log->guest->category }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-full uppercase bg-green-100 text-green-700">
                                {{ $log->scan_type }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($scanner->scanLogs->count() > 20)
        <p class="text-stone-500 text-xs mt-4 text-center">Menampilkan 20 pindaian terbaru dari total {{ $scanner->scanLogs->count() }} pindaian</p>
        @endif
    </div>
    @endif
</div>
@endsection
