@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Header Section -->
<div class="bg-gradient-to-r from-[#faf7f2] to-white rounded-3xl p-8 mb-10 border border-[#e8e0d5]" data-aos="fade-up">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-5xl font-serif font-bold text-[#3c2a1f] mb-3">Welcome Back, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-lg text-[#8b7355] font-light">Here's what's happening with your events today.</p>
        </div>
        <div class="hidden md:block">
            <div class="text-6xl opacity-10">📊</div>
        </div>
    </div>
</div>

<!-- Main Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <!-- Total Events Card -->
    <div class="bg-white rounded-3xl shadow-sm p-8 card-premium border border-[#e8e0d5] hover:border-[#d4b88c] transition-all" data-aos="fade-up" data-aos-delay="0">
        <div class="flex items-center justify-between mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-calendar-alt text-white text-2xl"></i>
            </div>
            <span class="text-sm font-semibold bg-green-100 text-green-700 px-3 py-1 rounded-full">Active</span>
        </div>
        <p class="text-[#8b7355] text-sm uppercase font-semibold tracking-wide mb-2">Total Events</p>
        <p class="text-5xl font-bold text-[#3c2a1f] mb-4">{{ $totalEvents ?? 0 }}</p>
        <div class="w-full bg-[#e8e0d5] rounded-full h-2">
            <div class="bg-gradient-to-r from-[#d4b88c] to-[#c4a26a] h-2 rounded-full" style="width: {{ ($totalEvents ?? 0) > 0 ? min(100, ($totalEvents / 20) * 100) : 0 }}%"></div>
        </div>
    </div>

    <!-- Total Guests Card -->
    <div class="bg-white rounded-3xl shadow-sm p-8 card-premium border border-[#e8e0d5] hover:border-[#d4b88c] transition-all" data-aos="fade-up" data-aos-delay="100">
        <div class="flex items-center justify-between mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-users text-white text-2xl"></i>
            </div>
            <span class="text-sm font-semibold bg-blue-100 text-blue-700 px-3 py-1 rounded-full">Total</span>
        </div>
        <p class="text-[#8b7355] text-sm uppercase font-semibold tracking-wide mb-2">Total Guests</p>
        <p class="text-5xl font-bold text-[#3c2a1f] mb-4">{{ $totalGuests ?? 0 }}</p>
        <div class="w-full bg-[#e8e0d5] rounded-full h-2">
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-2 rounded-full" style="width: {{ ($totalGuests ?? 0) > 0 ? min(100, ($totalGuests / 200) * 100) : 0 }}%"></div>
        </div>
    </div>

    <!-- Checked In Card -->
    <div class="bg-white rounded-3xl shadow-sm p-8 card-premium border border-[#e8e0d5] hover:border-green-400 transition-all" data-aos="fade-up" data-aos-delay="200">
        <div class="flex items-center justify-between mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-check-circle text-white text-2xl"></i>
            </div>
            <span class="text-sm font-semibold bg-green-100 text-green-700 px-3 py-1 rounded-full">{{ ($totalGuests ?? 0) > 0 ? round((($totalCheckIns ?? 0) / ($totalGuests ?? 1)) * 100) : 0 }}%</span>
        </div>
        <p class="text-[#8b7355] text-sm uppercase font-semibold tracking-wide mb-2">Checked In</p>
        <p class="text-5xl font-bold text-[#3c2a1f] mb-4">{{ $totalCheckIns ?? 0 }}</p>
        <p class="text-sm text-green-600 font-medium">
            <i class="fas fa-arrow-up mr-1"></i>
            {{ ($totalGuests ?? 0) > 0 ? round((($totalCheckIns ?? 0) / ($totalGuests ?? 1)) * 100) : 0 }}% Attendance
        </p>
    </div>

    <!-- Souvenirs Taken Card -->
    <div class="bg-white rounded-3xl shadow-sm p-8 card-premium border border-[#e8e0d5] hover:border-amber-400 transition-all" data-aos="fade-up" data-aos-delay="300">
        <div class="flex items-center justify-between mb-6">
            <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-gift text-white text-2xl"></i>
            </div>
            <span class="text-sm font-semibold bg-amber-100 text-amber-700 px-3 py-1 rounded-full">Distributed</span>
        </div>
        <p class="text-[#8b7355] text-sm uppercase font-semibold tracking-wide mb-2">Souvenirs Given</p>
        <p class="text-5xl font-bold text-[#3c2a1f] mb-4">{{ $totalSouvenirs ?? 0 }}</p>
        <p class="text-sm text-amber-600 font-medium">
            <i class="fas fa-check mr-1"></i>
            {{ ($totalGuests ?? 0) > 0 ? round((($totalSouvenirs ?? 0) / ($totalGuests ?? 1)) * 100) : 0 }}% Distributed
        </p>
    </div>
</div>

<!-- Recent Activity Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- Recent Events -->
    <div class="bg-white rounded-3xl shadow-sm border border-[#e8e0d5] overflow-hidden hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="400">
        <div class="px-8 py-6 border-b border-[#e8e0d5] flex justify-between items-center bg-gradient-to-r from-white to-[#fefaf5]">
            <h2 class="font-serif font-bold text-2xl text-[#3c2a1f] flex items-center gap-3">
                <i class="fas fa-calendar text-[#d4b88c] text-2xl"></i> Recent Events
            </h2>
            <a href="{{ route('events.index') }}" class="text-sm text-[#c4a26a] hover:text-[#d4b88c] font-semibold transition-all flex items-center gap-1">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="divide-y divide-[#e8e0d5]">
            @forelse($recentEvents ?? [] as $event)
            <div class="px-8 py-5 hover:bg-[#faf7f2] transition-all group cursor-pointer">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-lg text-[#3c2a1f] group-hover:text-[#d4b88c] transition">{{ $event->title }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="inline-flex items-center gap-1 text-sm text-[#8b7355]">
                                <i class="fas fa-users text-[#d4b88c]"></i>
                                {{ $event->guests->count() }} guests
                            </span>
                            <span class="inline-flex items-center gap-1 text-sm text-[#8b7355]">
                                <i class="fas fa-check-circle text-green-600"></i>
                                {{ $event->guests->where('check_in_status', true)->count() }} checked in
                            </span>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $event->status == 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
                <div class="flex items-center gap-4 text-xs text-[#8b7355] mt-3 pt-3 border-t border-[#e8e0d5]">
                    <span><i class="fas fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
                    <span><i class="fas fa-map-marker-alt mr-1"></i> {{ $event->venue_name }}</span>
                </div>
            </div>
            @empty
            <div class="px-8 py-16 text-center text-[#8b7355]">
                <i class="fas fa-calendar-plus text-6xl mb-4 opacity-20"></i>
                <p class="font-semibold text-lg">No events yet</p>
                <p class="text-sm mt-2 font-light">Create your first event to get started</p>
                <a href="{{ route('events.create') }}" class="inline-block mt-5 btn-gradient text-white px-6 py-3 rounded-xl text-sm hover:shadow-lg transition-all font-semibold">
                    <i class="fas fa-plus mr-2"></i> Create Event
                </a>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Guests -->
    <div class="bg-white rounded-3xl shadow-sm border border-[#e8e0d5] overflow-hidden hover:shadow-lg transition-all" data-aos="fade-up" data-aos-delay="500">
        <div class="px-8 py-6 border-b border-[#e8e0d5] flex justify-between items-center bg-gradient-to-r from-white to-[#fefaf5]">
            <h2 class="font-serif font-bold text-2xl text-[#3c2a1f] flex items-center gap-3">
                <i class="fas fa-user-group text-[#d4b88c] text-2xl"></i> Recent Guests
            </h2>
            <a href="{{ route('guests.index') }}" class="text-sm text-[#c4a26a] hover:text-[#d4b88c] font-semibold transition-all flex items-center gap-1">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="divide-y divide-[#e8e0d5] max-h-96 overflow-y-auto">
            @forelse($recentGuests ?? [] as $guest)
            <div class="px-8 py-4 hover:bg-[#faf7f2] transition-all group cursor-pointer">
                <div class="flex justify-between items-center">
                    <div class="flex-1">
                        <p class="font-semibold text-[#3c2a1f] group-hover:text-[#d4b88c] transition">{{ $guest->name }}</p>
                        <div class="flex items-center gap-3 mt-2">
                            <span class="text-xs text-[#8b7355] flex items-center gap-1">
                                <i class="fas fa-phone"></i> {{ $guest->phone ?? '-' }}
                            </span>
                            <span class="text-xs text-[#8b7355]">
                                <i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($guest->created_at)->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="flex gap-2 ml-3">
                        @if($guest->check_in_status)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 whitespace-nowrap">
                            <i class="fas fa-check-circle"></i> Checked
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 whitespace-nowrap">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                        @endif

                        @if($guest->souvenir_taken)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 whitespace-nowrap">
                            <i class="fas fa-gift"></i> Given
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="px-8 py-16 text-center text-[#8b7355]">
                <i class="fas fa-user-plus text-6xl mb-4 opacity-20"></i>
                <p class="font-semibold text-lg">No guests yet</p>
                <p class="text-sm mt-2 font-light">Add guests to manage their check-ins</p>
                <a href="{{ route('guests.create') }}" class="inline-block mt-5 btn-gradient text-white px-6 py-3 rounded-xl text-sm hover:shadow-lg transition-all font-semibold">
                    <i class="fas fa-plus mr-2"></i> Add Guest
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions Footer -->
<div class="bg-gradient-to-r from-[#f5f0e8] via-white to-[#e8e0d5] rounded-3xl p-8 border border-[#e8e0d5]" data-aos="fade-up" data-aos-delay="600">
    <h3 class="font-serif font-bold text-xl text-[#3c2a1f] mb-6 flex items-center gap-3">
        <i class="fas fa-lightning text-[#d4b88c] text-2xl"></i> Quick Actions
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="{{ route('events.create') }}" class="px-5 py-4 bg-white rounded-2xl shadow-sm hover:shadow-lg hover:scale-105 transition-all text-[#3c2a1f] flex flex-col items-center gap-2 font-medium border border-[#e8e0d5] hover:border-[#d4b88c]">
            <i class="fas fa-calendar-plus text-[#d4b88c] text-lg"></i>
            <span class="text-xs">Create Event</span>
        </a>
        <a href="{{ route('guests.create') }}" class="px-5 py-4 bg-white rounded-2xl shadow-sm hover:shadow-lg hover:scale-105 transition-all text-[#3c2a1f] flex flex-col items-center gap-2 font-medium border border-[#e8e0d5] hover:border-[#d4b88c]">
            <i class="fas fa-user-plus text-blue-600 text-lg"></i>
            <span class="text-xs">Add Guest</span>
        </a>
        <a href="{{ route('events.index') }}" class="px-5 py-4 bg-white rounded-2xl shadow-sm hover:shadow-lg hover:scale-105 transition-all text-[#3c2a1f] flex flex-col items-center gap-2 font-medium border border-[#e8e0d5] hover:border-[#d4b88c]">
            <i class="fas fa-list-check text-green-600 text-lg"></i>
            <span class="text-xs">View Events</span>
        </a>
        <a href="{{ route('scanner.index') }}" class="px-5 py-4 bg-white rounded-2xl shadow-sm hover:shadow-lg hover:scale-105 transition-all text-[#3c2a1f] flex flex-col items-center gap-2 font-medium border border-[#e8e0d5] hover:border-[#d4b88c]">
            <i class="fas fa-qrcode text-purple-600 text-lg"></i>
            <span class="text-xs">QR Scanner</span>
        </a>
    </div>
</div>
@endsection