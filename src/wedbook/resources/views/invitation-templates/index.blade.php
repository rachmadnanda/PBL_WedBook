@extends('layouts.main-layout')

@section('title', 'Invitation Templates')

@section('header')
<div>
    <h2 class="serif-font text-2xl text-stone-900 font-bold">Invitation Templates</h2>
    <p class="text-xs text-stone-500 mt-1">Choose an event to create and manage invitation templates</p>
</div>
<div class="flex items-center gap-3">
    <a href="{{ route('events.index') }}" class="flex items-center gap-2 px-4 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        All Events
    </a>
</div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto">

    @if($events->count() > 0)
        <!-- Events Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-all group">
                    <!-- Event Header -->
                    <div class="bg-gradient-to-r from-amber-500 to-orange-600 h-32 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <i class="fas fa-ring text-9xl absolute -top-10 -right-10" style="color: white;"></i>
                        </div>
                    </div>

                    <!-- Event Info -->
                    <div class="p-6 -mt-12 relative">
                        <!-- Event Title Badge -->
                        <div class="mb-4">
                            <div class="inline-block bg-white rounded-lg p-3 shadow-md mb-3 border-2 border-amber-200">
                                <h3 class="font-bold text-gray-900">{{ $event->title }}</h3>
                            </div>
                        </div>

                        <!-- Event Details -->
                        <div class="space-y-2 text-sm mb-6">
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-calendar text-amber-600 w-4"></i>
                                <span>{{ $event->event_date->format('d M Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-map-marker-alt text-amber-600 w-4"></i>
                                <span class="truncate">{{ $event->venue_name }}</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-users text-amber-600 w-4"></i>
                                <span><strong>{{ $event->guests()->count() }}</strong> guests</span>
                            </div>
                        </div>

                        <!-- Couple Names (if set) -->
                        @if($event->groom_name || $event->bride_name)
                            <div class="bg-pink-50 rounded-lg p-3 mb-6 border border-pink-200">
                                <p class="text-xs text-pink-700 font-semibold mb-1">👰 COUPLE</p>
                                <p class="text-sm text-pink-900 font-medium">
                                    {{ $event->groom_name ?? '?' }} & {{ $event->bride_name ?? '?' }}
                                </p>
                            </div>
                        @endif

                        <!-- Statistics -->
                        <div class="grid grid-cols-2 gap-2 mb-6">
                            <div class="text-center p-2 bg-blue-50 rounded-lg">
                                <p class="text-2xl font-bold text-blue-600">{{ $event->invitationTemplates()->count() }}</p>
                                <p class="text-xs text-blue-700">Templates</p>
                            </div>
                            <div class="text-center p-2 bg-green-50 rounded-lg">
                                <p class="text-2xl font-bold text-green-600">{{ $event->guests()->count() }}</p>
                                <p class="text-xs text-green-700">Guests</p>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="space-y-2">
                            <a href="{{ route('invitation-templates.index', $event) }}" class="block w-full bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 rounded-lg transition text-center">
                                <i class="fas fa-arrow-right mr-2"></i> Manage Templates
                            </a>
                            @if($event->guests()->count() > 0)
                                <a href="{{ route('invitation-templates.create', $event) }}" class="block w-full bg-green-50 hover:bg-green-100 text-green-700 font-bold py-2 rounded-lg transition text-center text-sm border border-green-200">
                                    <i class="fas fa-plus mr-2"></i> Create Template
                                </a>
                            @else
                                <button disabled class="w-full bg-gray-100 text-gray-500 font-bold py-2 rounded-lg text-sm cursor-not-allowed">
                                    <i class="fas fa-user-slash mr-2"></i> No guests yet
                                </button>
                            @endif
                            <a href="{{ route('events.edit', $event) }}" class="block w-full bg-gray-50 hover:bg-gray-100 text-gray-700 font-medium py-2 rounded-lg transition text-center text-sm border border-gray-200">
                                <i class="fas fa-cog mr-2"></i> Edit Event
                            </a>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-xs">
                        <span class="inline-block px-2 py-1 rounded-full" style="background-color: {{ $event->status === 'published' ? '#dcfce7' : '#fef3c7' }}; color: {{ $event->status === 'published' ? '#166534' : '#92400e' }};">
                            {{ ucfirst($event->status) }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Quick Tips -->
        <div class="mt-12 bg-blue-50 rounded-xl p-8 border border-blue-200">
            <h3 class="text-lg font-bold text-blue-900 mb-4">💡 Quick Guide</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-blue-800">
                <div>
                    <p class="font-semibold mb-2">1️⃣ Select Event</p>
                    <p>Choose the event you want to create invitations for</p>
                </div>
                <div>
                    <p class="font-semibold mb-2">2️⃣ Create Template</p>
                    <p>Design template using presets or upload from Canva</p>
                </div>
                <div>
                    <p class="font-semibold mb-2">3️⃣ Export Invitations</p>
                    <p>Generate PDFs for all guests with their QR codes</p>
                </div>
            </div>
        </div>
    @else
        <!-- No Events -->
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl p-16 text-center border-2 border-dashed border-amber-200">
            <div class="text-6xl mb-4">📋</div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">No Events Yet</h2>
            <p class="text-gray-600 mb-6">Create an event first to start designing invitation templates</p>
            <a href="{{ route('events.create') }}" class="inline-block bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i> Create New Event
            </a>
        </div>
    @endif
</div>
@endsection
