@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Hero Section -->
<div class="mb-10 gold-border pb-4" data-aos="fade-up">
    <h1 class="text-4xl md:text-5xl font-serif font-bold text-[#3c2a1f]">
        Welcome Back, <span class="text-[#d4b88c]">{{ Auth::user()->name }}</span>!
    </h1>
    <p class="text-[#8b7355] mt-3 text-lg">Plan, manage, and create unforgettable wedding moments.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white rounded-2xl shadow-sm p-6 card-premium" data-aos="fade-up" data-aos-delay="0">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm uppercase tracking-wide">Total Events</p>
                <p class="text-4xl font-bold text-[#3c2a1f] mt-2">{{ $totalEvents ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 stat-icon rounded-2xl flex items-center justify-center">
                <i class="fas fa-ring text-[#d4b88c] text-2xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <div class="w-full bg-[#e8e0d5] rounded-full h-1.5">
                <div class="bg-gradient-to-r from-[#d4b88c] to-[#c4a26a] h-1.5 rounded-full" style="width: {{ ($totalEvents ?? 0) > 0 ? min(100, ($totalEvents / 10) * 100) : 0 }}%"></div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-6 card-premium" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm uppercase tracking-wide">Total Guests</p>
                <p class="text-4xl font-bold text-[#3c2a1f] mt-2">{{ $totalGuests ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 stat-icon rounded-2xl flex items-center justify-center">
                <i class="fas fa-users text-[#d4b88c] text-2xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <div class="w-full bg-[#e8e0d5] rounded-full h-1.5">
                <div class="bg-gradient-to-r from-[#d4b88c] to-[#c4a26a] h-1.5 rounded-full" style="width: {{ ($totalGuests ?? 0) > 0 ? min(100, ($totalGuests / 50) * 100) : 0 }}%"></div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-6 card-premium" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm uppercase tracking-wide">Checked In</p>
                <p class="text-4xl font-bold text-[#3c2a1f] mt-2">{{ $totalCheckIns ?? 0 }}</p>
                <p class="text-xs text-green-600 mt-1">
                    {{ ($totalGuests ?? 0) > 0 ? round((($totalCheckIns ?? 0) / ($totalGuests ?? 1)) * 100) : 0 }}% attendance
                </p>
            </div>
            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm p-6 card-premium" data-aos="fade-up" data-aos-delay="300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[#8b7355] text-sm uppercase tracking-wide">Souvenirs Taken</p>
                <p class="text-4xl font-bold text-[#3c2a1f] mt-2">{{ $totalSouvenirs ?? 0 }}</p>
            </div>
            <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center">
                <i class="fas fa-gift text-amber-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Events -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] overflow-hidden" data-aos="fade-up" data-aos-delay="400">
        <div class="px-6 py-5 border-b border-[#e8e0d5] flex justify-between items-center bg-gradient-to-r from-white to-[#fefaf5]">
            <h2 class="font-serif font-bold text-xl text-[#3c2a1f]">
                <i class="fas fa-ring text-[#d4b88c] mr-2"></i> Recent Events
            </h2>
            <a href="{{ route('events.index') }}" class="text-sm text-[#c4a26a] hover:text-[#d4b88c] transition-all flex items-center gap-1">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="divide-y divide-[#e8e0d5]">
            @forelse($recentEvents ?? [] as $event)
            <div class="px-6 py-4 hover:bg-[#faf7f2] transition-all group">
                <div class="flex justify-between items-center">
                    <div class="flex-1">
                        <p class="font-semibold text-[#3c2a1f] group-hover:text-[#d4b88c] transition">{{ $event->title }}</p>
                        <div class="flex items-center gap-4 mt-1 text-sm text-[#8b7355]">
                            <span><i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
                            <span><i class="fas fa-map-marker-alt mr-1"></i> {{ $event->venue_name }}</span>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $event->status == 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#8b7355]">
                <i class="fas fa-calendar-plus text-4xl mb-3 opacity-40"></i>
                <p class="font-medium">No events yet</p>
                <p class="text-sm mt-1">Create your first wedding event to get started</p>
                <a href="{{ route('events.create') }}" class="inline-block mt-4 btn-gradient text-white px-5 py-2 rounded-xl text-sm hover:shadow-lg transition-all">
                    <i class="fas fa-plus mr-2"></i> Create Event
                </a>
            </div>
            @endforelse
        </div>
    </div>
    
    <!-- Recent Guests -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] overflow-hidden" data-aos="fade-up" data-aos-delay="500">
        <div class="px-6 py-5 border-b border-[#e8e0d5] flex justify-between items-center bg-gradient-to-r from-white to-[#fefaf5]">
            <h2 class="font-serif font-bold text-xl text-[#3c2a1f]">
                <i class="fas fa-users text-[#d4b88c] mr-2"></i> Recent Guests
            </h2>
            <a href="{{ route('guests.index') }}" class="text-sm text-[#c4a26a] hover:text-[#d4b88c] transition-all flex items-center gap-1">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="divide-y divide-[#e8e0d5]">
            @forelse($recentGuests ?? [] as $guest)
            <div class="px-6 py-4 hover:bg-[#faf7f2] transition-all group">
                <div class="flex justify-between items-center">
                    <div class="flex-1">
                        <p class="font-semibold text-[#3c2a1f] group-hover:text-[#d4b88c] transition">{{ $guest->name }}</p>
                        <p class="text-sm text-[#8b7355] mt-1">
                            <i class="fas fa-phone mr-1"></i> {{ $guest->phone }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        @if($guest->check_in_status)
                            <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700 flex items-center gap-1">
                                <i class="fas fa-check-circle text-xs"></i> Checked
                            </span>
                        @endif
                        @if($guest->souvenir_taken)
                            <span class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700 flex items-center gap-1">
                                <i class="fas fa-gift text-xs"></i> Gift
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-[#8b7355]">
                <i class="fas fa-user-plus text-4xl mb-3 opacity-40"></i>
                <p class="font-medium">No guests yet</p>
                <p class="text-sm mt-1">Add guests to your wedding events</p>
                <a href="{{ route('guests.create') }}" class="inline-block mt-4 btn-gradient text-white px-5 py-2 rounded-xl text-sm hover:shadow-lg transition-all">
                    <i class="fas fa-plus mr-2"></i> Add Guest
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 bg-gradient-to-r from-[#f5f0e8] to-[#e8e0d5] rounded-2xl p-6" data-aos="fade-up" data-aos-delay="600">
    <h3 class="font-serif font-bold text-lg text-[#3c2a1f] mb-4 flex items-center gap-2">
        <i class="fas fa-bolt text-[#d4b88c]"></i> Quick Actions
    </h3>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('events.create') }}" class="px-5 py-2.5 bg-white rounded-xl shadow-sm hover:shadow-md transition-all text-[#3c2a1f] flex items-center gap-2 hover:scale-105">
            <i class="fas fa-plus-circle text-[#d4b88c]"></i> Create Event
        </a>
        <a href="{{ route('guests.create') }}" class="px-5 py-2.5 bg-white rounded-xl shadow-sm hover:shadow-md transition-all text-[#3c2a1f] flex items-center gap-2 hover:scale-105">
            <i class="fas fa-user-plus text-[#d4b88c]"></i> Add Guest
        </a>
        <button class="px-5 py-2.5 bg-white rounded-xl shadow-sm hover:shadow-md transition-all text-[#3c2a1f] flex items-center gap-2 hover:scale-105">
            <i class="fas fa-download text-[#d4b88c]"></i> Export Report
        </button>
    </div>
</div>
@endsection