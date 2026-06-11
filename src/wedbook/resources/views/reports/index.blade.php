@extends('layouts.admin')

@section('title', 'Reports - Evently Curator')

@section('content')
    <div class="mb-10">
        <h1 class="serif-font text-4xl text-stone-900 font-bold">Reports</h1>
        <p class="text-stone-500 mt-2 text-sm font-bold">Pilih event untuk melihat laporan real-time dan export PDF/CSV.</p>
    </div>

    @if($events->isEmpty())
        <div class="p-8 bg-[#faf9f8] rounded-3xl border border-stone-200 text-center">
            <p class="text-stone-500">Belum ada acara untuk dilaporkan. Silakan buat acara baru di halaman Acara.</p>
            <a href="{{ route('events.index') }}" class="inline-flex mt-4 px-6 py-3 bg-[#7a5d47] text-white rounded-xl font-bold hover:bg-[#6a4f3d] transition">Ke Acara</a>
        </div>
    @else
        <div class="grid gap-6">
            @foreach($events as $event)
                <div class="bg-[#faf9f8] rounded-3xl shadow-sm border border-stone-200 p-6">
                    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-stone-900">{{ $event->title }}</h2>
                            <p class="text-stone-500 mt-1 text-sm">{{ $event->event_date->format('d F Y') }} · {{ $event->venue_name }}</p>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('event.monitor', $event) }}" class="px-4 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition">Lihat Live Reports</a>
                            <a href="{{ route('export.checkin-report-pdf', $event) }}" class="px-4 py-3 bg-blue-900 text-white rounded-xl font-bold hover:bg-blue-950 transition">Download Check-in PDF</a>
                            <a href="{{ route('export.comprehensive-pdf', $event) }}" class="px-4 py-3 bg-[#4b6c30] text-white rounded-xl font-bold hover:bg-[#3f5a28] transition">Download Full PDF</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
