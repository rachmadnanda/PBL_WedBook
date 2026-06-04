@extends('layouts.main-layout')

@section('title', 'Templat Undangan')

@section('header')
<div>
    <h2 class="text-2xl text-stone-900 font-bold">Templat Undangan</h2>
    <p class="text-xs text-stone-500 mt-1">Pilih acara untuk membuat dan mengelola templat undangan</p>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('events.index') }}" class="flex items-center gap-2 px-4 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        Semua Acara
    </a>
</div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto">

    @if($events->count() > 0)
        <!-- Events Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200/60 overflow-hidden hover:shadow-lg transition-all group">
                    <!-- Event Header -->
                    <div class="bg-gradient-to-r from-amber-500 to-[#7a5d47] h-32 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <i class="fas fa-ring text-9xl absolute -top-10 -right-10" style="color: white;"></i>
                        </div>
                        @if($event->cover_image)
                            <img src="{{ asset('storage/' . $event->cover_image) }}" class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-overlay">
                        @endif
                    </div>

                    <!-- Event Info -->
                    <div class="p-6 -mt-12 relative">
                        <!-- Event Title Badge -->
                        <div class="mb-4">
                            <div class="inline-block bg-white rounded-xl p-3 shadow-md mb-3 border border-stone-200">
                                <h3 class="font-bold text-stone-900">{{ $event->title }}</h3>
                            </div>
                        </div>

                        <!-- Event Details -->
                        <div class="space-y-2 text-sm mb-6">
                            <div class="flex items-center gap-2 text-stone-600">
                                <i class="fas fa-calendar text-[#7a5d47] w-4"></i>
                                <span>{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-stone-600">
                                <i class="fas fa-map-marker-alt text-[#7a5d47] w-4"></i>
                                <span class="truncate">{{ $event->venue_name }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-stone-600">
                                <i class="fas fa-users text-[#7a5d47] w-4"></i>
                                <span><strong>{{ $event->guests()->count() }}</strong> tamu</span>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="text-center p-3 bg-stone-50 border border-stone-100 rounded-xl">
                                <p class="text-2xl font-bold text-[#7a5d47]">{{ $event->invitationTemplates()->count() }}</p>
                                <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mt-1">Templat</p>
                            </div>
                            <div class="text-center p-3 bg-stone-50 border border-stone-100 rounded-xl">
                                <p class="text-2xl font-bold text-[#7a5d47]">{{ $event->guests()->count() }}</p>
                                <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest mt-1">Tamu</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-2">
                            <a href="{{ route('invitation-templates.index', $event) }}" class="block w-full bg-[#7a5d47] hover:bg-[#6a4f3d] text-white font-bold py-3 rounded-xl transition text-center">
                                Kelola Templat <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="px-6 py-3 bg-stone-50 border-t border-stone-200/60 text-xs">
                        <span class="inline-block px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest {{ $event->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $event->status === 'published' ? 'Diterbitkan' : 'Draf' }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- No Events -->
        <div class="bg-gradient-to-br from-[#f8f6f4] to-stone-50 rounded-2xl p-16 text-center border-2 border-dashed border-stone-300">
            <div class="text-6xl mb-4 text-[#7a5d47]"><i class="fas fa-calendar-times"></i></div>
            <h2 class="text-3xl text-stone-900 mb-2 font-bold">Belum Ada Acara</h2>
            <p class="text-stone-500 mb-6">Buat acara terlebih dahulu untuk mulai membuat templat undangan.</p>
            <a href="{{ route('events.create') }}" class="inline-flex items-center gap-2 bg-[#7a5d47] hover:bg-[#6a4f3d] text-white font-bold py-3 px-6 rounded-xl transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Buat Acara Baru
            </a>
        </div>
    @endif
</div>
@endsection
