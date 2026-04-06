@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-serif font-bold text-[#3c2a1f]">{{ $event->title }}</h1>
    <div class="flex gap-2">
        <a href="{{ route('events.edit', $event) }}" class="btn-gradient text-white px-4 py-2 rounded-xl text-sm">Edit Event</a>
        <a href="{{ route('events.index') }}" class="border border-[#e8e0d5] px-4 py-2 rounded-xl text-[#5c3e2a]">Back</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-6">
            <div class="mb-4">
                <span class="px-3 py-1 rounded-full text-sm {{ $event->status == 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst($event->status) }}
                </span>
            </div>
            
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-[#8b7355] uppercase">Date & Time</h3>
                    <p class="text-lg text-[#3c2a1f]">{{ \Carbon\Carbon::parse($event->event_date)->format('l, d F Y') }} at {{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }}</p>
                </div>
                
                <div>
                    <h3 class="text-sm font-semibold text-[#8b7355] uppercase">Venue</h3>
                    <p class="text-lg text-[#3c2a1f]">{{ $event->venue_name }}</p>
                    <p class="text-[#8b7355]">{{ $event->venue_address }}</p>
                    @if($event->google_maps_link)
                        <a href="{{ $event->google_maps_link }}" target="_blank" class="text-[#d4b88c] text-sm mt-2 inline-block">View on Google Maps →</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    @if($event->cover_image)
    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-4">
            <img src="{{ asset('storage/' . $event->cover_image) }}" class="w-full rounded-xl">
        </div>
    </div>
    @endif
</div>
@endsection