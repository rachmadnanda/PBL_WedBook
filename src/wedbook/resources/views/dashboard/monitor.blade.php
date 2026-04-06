@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">{{ $event->title }}</h2>
                    <p class="text-gray-600 mt-1">
                        📅 {{ $event->event_date->format('d/m/Y') }} | 📍 {{ $event->venue_name }}
                    </p>
                </div>
                <a href="{{ route('events.show', $event) }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Kembali ke Event
                </a>
            </div>
        </div>

        <!-- Live Monitoring Component -->
        <div class="bg-white rounded-lg shadow p-6">
            @livewire('check-in-monitor', ['eventId' => $event->id])
        </div>
    </div>
</div>
@endsection
