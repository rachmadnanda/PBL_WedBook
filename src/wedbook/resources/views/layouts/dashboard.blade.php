@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-serif font-bold text-[#3c2a1f]">Welcome Back, {{ Auth::user()->name }}!</h1>
    <p class="text-[#8b7355] mt-2">Here's what's happening with your wedding events today.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-[#e8e0d5]" data-aos="fade-up" data-aos-delay="0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm">Total Events</p>
                <p class="text-3xl font-bold text-[#3c2a1f] mt-2">{{ $totalEvents }}</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-xl flex items-center justify-center">
                <i class="fas fa-ring text-white text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-[#e8e0d5]" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm">Total Guests</p>
                <p class="text-3xl font-bold text-[#3c2a1f] mt-2">{{ $totalGuests }}</p>
            </div>
            <div class="w-12 h-12 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-white text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-[#e8e0d5]" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm">Checked In</p>
                <p class="text-3xl font-bold text-[#3c2a1f] mt-2">{{ $totalCheckIns }}</p>
                <p class="text-xs text-green-600 mt-1">
                    {{ $totalGuests > 0 ? round(($totalCheckIns / $totalGuests) * 100) : 0 }}% attendance
                </p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-6 card-hover border border-[#e8e0d5]" data-aos="fade-up" data-aos-delay="300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm">Souvenirs Taken</p>
                <p class="text-3xl font-bold text-[#3c2a1f] mt-2">{{ $totalSouvenirs }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-gift text-amber-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Events -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] overflow-hidden" data-aos="fade-up" data-aos-delay="400">
        <div class="px-6 py-4 border-b border-[#e8e0d5] flex justify-between items-center">
            <h2 class="font-serif font-bold text-lg text-[#3c2a1f]">Recent Events</h2>
            <a href="{{ route('events.index') }}" class="text-sm text-[#c4a26a] hover:text-[#d4b88c]">View All →</a>
        </div>
        <div class="divide-y divide-[#e8e0d5]">
            @forelse($recentEvents as $event)
            <div class="px-6 py-4 hover:bg-[#faf7f2] transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-[#3c2a1f]">{{ $event->title }}</p>
                        <p class="text-sm text-[#8b7355] mt-1">
                            <i class="far fa-calendar-alt mr-1"></i> {{ $event->event_date->format('d M Y') }}
                            <i class="fas fa-map-marker-alt ml-3 mr-1"></i> {{ $event->venue_name }}
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs {{ $event->status == 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-[#8b7355]">
                <i class="fas fa-calendar-plus text-3xl mb-2 opacity-50"></i>
                <p>No events yet. Create your first event!</p>
                <a href="{{ route('events.create') }}" class="inline-block mt-3 text-[#c4a26a] hover:underline">Create Event →</a>
            </div>
            @endforelse
        </div>
    </div>
    
    <!-- Recent Guests -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] overflow-hidden" data-aos="fade-up" data-aos-delay="500">
        <div class="px-6 py-4 border-b border-[#e8e0d5] flex justify-between items-center">
            <h2 class="font-serif font-bold text-lg text-[#3c2a1f]">Recent Guests</h2>
            <a href="{{ route('guests.index') }}" class="text-sm text-[#c4a26a] hover:text-[#d4b88c]">View All →</a>
        </div>
        <div class="divide-y divide-[#e8e0d5]">
            @forelse($recentGuests as $guest)
            <div class="px-6 py-4 hover:bg-[#faf7f2] transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-medium text-[#3c2a1f]">{{ $guest->name }}</p>
                        <p class="text-sm text-[#8b7355] mt-1">
                            <i class="fas fa-phone mr-1"></i> {{ $guest->phone }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        @if($guest->check_in_status)
                            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                <i class="fas fa-check-circle mr-1"></i> Checked
                            </span>
                        @endif
                        @if($guest->souvenir_taken)
                            <span class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                <i class="fas fa-gift mr-1"></i> Gift
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-[#8b7355]">
                <i class="fas fa-user-plus text-3xl mb-2 opacity-50"></i>
                <p>No guests yet. Add guests to your events!</p>
                <a href="{{ route('guests.create') }}" class="inline-block mt-3 text-[#c4a26a] hover:underline">Add Guest →</a>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 bg-gradient-to-r from-[#f5f0e8] to-[#e8e0d5] rounded-2xl p-6" data-aos="fade-up" data-aos-delay="600">
    <h3 class="font-serif font-bold text-lg text-[#3c2a1f] mb-4">Quick Actions</h3>
    <div class="flex flex-wrap gap-4">
        <a href="{{ route('events.create') }}" class="px-5 py-2 bg-white rounded-xl shadow-sm hover:shadow-md transition text-[#3c2a1f] flex items-center gap-2">
            <i class="fas fa-plus-circle text-[#c4a26a]"></i> Create Event
        </a>
        <a href="{{ route('guests.create') }}" class="px-5 py-2 bg-white rounded-xl shadow-sm hover:shadow-md transition text-[#3c2a1f] flex items-center gap-2">
            <i class="fas fa-user-plus text-[#c4a26a]"></i> Add Guest
        </a>
        <button class="px-5 py-2 bg-white rounded-xl shadow-sm hover:shadow-md transition text-[#3c2a1f] flex items-center gap-2">
            <i class="fas fa-download text-[#c4a26a]"></i> Export Report
        </button>
    </div>
</div>
@endsection