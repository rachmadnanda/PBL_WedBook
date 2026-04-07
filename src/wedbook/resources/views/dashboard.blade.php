@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
    }

    .dashboard-panel-header {
        background: linear-gradient(to right, #f9fafb, #ffffff);
        border-bottom: 1px solid #e5e7eb;
    }

    .dashboard-row:hover {
        background: #f9fafb;
    }
</style>

<!-- Welcome Section -->
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">Welcome back, {{ Auth::user()->name }}! 👋</h1>
            <p class="text-gray-600 mt-2">Here's an overview of your events and guests</p>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Events -->
    <div class="dashboard-panel rounded-xl shadow-sm p-6 card-premium">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-gradient-to-br from-amber-100 to-amber-200 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-days text-2xl text-amber-700"></i>
            </div>
            <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">Active</span>
        </div>
        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide mb-1">Total Events</p>
        <p class="text-3xl font-bold text-gray-900">{{ $totalEvents ?? 0 }}</p>
        <p class="text-xs text-amber-600 font-medium mt-3">
            <i class="fas fa-calendar-plus mr-1"></i> Manage your events
        </p>
    </div>

    <!-- Total Guests -->
    <div class="dashboard-panel rounded-xl shadow-sm p-6 card-premium">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-gradient-to-br from-orange-100 to-orange-200 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-2xl text-orange-700"></i>
            </div>
            <span class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-semibold rounded-full">Total</span>
        </div>
        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide mb-1">Total Guests</p>
        <p class="text-3xl font-bold text-gray-900">{{ $totalGuests ?? 0 }}</p>
        <p class="text-xs text-orange-600 font-medium mt-3">
            <i class="fas fa-users-line mr-1"></i> Across all events
        </p>
    </div>

    <!-- Checked In -->
    <div class="dashboard-panel rounded-xl shadow-sm p-6 card-premium">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-gradient-to-br from-green-100 to-green-200 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-2xl text-green-700"></i>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">{{ ($totalGuests ?? 0) > 0 ? round((($totalCheckIns ?? 0) / ($totalGuests ?? 1)) * 100) : 0 }}%</span>
        </div>
        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide mb-1">Checked In</p>
        <p class="text-3xl font-bold text-gray-900">{{ $totalCheckIns ?? 0 }}</p>
        <p class="text-xs text-green-600 font-medium mt-3">
            <i class="fas fa-arrow-trend-up mr-1"></i> {{ ($totalGuests ?? 0) > 0 ? round((($totalCheckIns ?? 0) / ($totalGuests ?? 1)) * 100) : 0 }}% Attendance
        </p>
    </div>

    <!-- Souvenirs -->
    <div class="dashboard-panel rounded-xl shadow-sm p-6 card-premium">
        <div class="flex items-center justify-between mb-4">
            <div class="w-14 h-14 bg-gradient-to-br from-rose-100 to-rose-200 rounded-xl flex items-center justify-center">
                <i class="fas fa-gift text-2xl text-rose-700"></i>
            </div>
            <span class="px-3 py-1 bg-rose-100 text-rose-700 text-xs font-semibold rounded-full">Distributed</span>
        </div>
        <p class="text-gray-500 text-sm font-medium uppercase tracking-wide mb-1">Souvenirs Given</p>
        <p class="text-3xl font-bold text-gray-900">{{ $totalSouvenirs ?? 0 }}</p>
        <p class="text-xs text-rose-600 font-medium mt-3">
            <i class="fas fa-package mr-1"></i> {{ ($totalGuests ?? 0) > 0 ? round((($totalSouvenirs ?? 0) / ($totalGuests ?? 1)) * 100) : 0 }}% Distributed
        </p>
    </div>
</div>

<!-- Recent Activity Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Events -->
    <div class="dashboard-panel rounded-xl shadow-sm overflow-hidden card-premium">
        <div class="dashboard-panel-header px-6 py-5 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-3">
                <i class="fas fa-calendar-days text-amber-600"></i> Recent Events
            </h2>
            <a href="{{ route('events.index') }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium flex items-center gap-1 transition-all">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($recentEvents ?? [] as $event)
            <div class="dashboard-row px-6 py-4 transition-all group">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-semibold text-gray-900 group-hover:text-amber-600 transition">{{ $event->title }}</p>
                        <div class="flex items-center gap-4 mt-2 text-sm text-gray-600">
                            <span class="flex items-center gap-1">
                                <i class="fas fa-users text-amber-600"></i>
                                {{ $event->guests->count() }} RSVP
                            </span>
                            <span class="flex items-center gap-1">
                                <i class="fas fa-check text-emerald-500"></i>
                                {{ $event->guests->where('check_in_status', true)->count() }} Checked
                            </span>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $event->status == 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
                <div class="flex items-center gap-4 text-xs text-gray-500 mt-3 pt-3 border-t border-gray-100">
                    <span><i class="fas fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</span>
                    <span><i class="fas fa-map-pin mr-1"></i> {{ $event->venue_name }}</span>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-gray-500">
                <i class="fas fa-calendar-plus text-5xl mb-3 opacity-20"></i>
                <p class="font-semibold">No events yet</p>
                <p class="text-sm mt-1">Create your first event to get started</p>
                <a href="{{ route('events.create') }}" class="inline-block mt-4 btn-gradient px-5 py-2 rounded-lg text-sm text-white hover:shadow-lg transition-all font-medium">
                    <i class="fas fa-plus mr-2"></i> Create Event
                </a>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Guests -->
    <div class="dashboard-panel rounded-xl shadow-sm overflow-hidden card-premium">
        <div class="dashboard-panel-header px-6 py-5 flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-3">
                <i class="fas fa-people-group text-orange-600"></i> Recent Guests
            </h2>
            <a href="{{ route('guests.index') }}" class="text-amber-600 hover:text-amber-700 text-sm font-medium flex items-center gap-1 transition-all">
                View All <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
            @forelse($recentGuests ?? [] as $guest)
            <div class="dashboard-row px-6 py-4 transition-all group">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900 group-hover:text-orange-600 transition">{{ $guest->name }}</p>
                        <div class="flex items-center gap-3 mt-2 text-xs text-gray-600">
                            <span><i class="fas fa-phone text-gray-400"></i> {{ $guest->phone ?? '-' }}</span>
                            <span><i class="fas fa-calendar text-gray-400"></i> {{ \Carbon\Carbon::parse($guest->created_at)->format('d M') }}</span>
                        </div>
                    </div>
                    <div class="flex gap-2 ml-3">
                        @if($guest->check_in_status)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 whitespace-nowrap">
                            <i class="fas fa-check-circle"></i> Checked
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 whitespace-nowrap">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                        @endif
                        @if($guest->souvenir_taken)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 whitespace-nowrap">
                            <i class="fas fa-gift"></i> Received
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center text-gray-500">
                <i class="fas fa-user-plus text-5xl mb-3 opacity-20"></i>
                <p class="font-semibold">No guests yet</p>
                <p class="text-sm mt-1">Start adding guests to get them checked in</p>
                <a href="{{ route('guests.create') }}" class="inline-block mt-4 btn-gradient px-5 py-2 rounded-lg text-sm text-white hover:shadow-lg transition-all font-medium">
                    <i class="fas fa-plus mr-2"></i> Add Guest
                </a>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-gradient-to-r from-amber-600 to-orange-700 rounded-xl shadow-lg p-8 text-white">
    <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
        <i class="fas fa-lightning"></i> Quick Actions
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="{{ route('events.create') }}" class="px-4 py-3 bg-white rounded-lg text-gray-900 text-center font-medium transition-all flex flex-col items-center gap-2 hover:bg-gray-50 hover:shadow-md">
            <i class="fas fa-calendar-plus text-lg text-amber-600"></i>
            <span class="text-sm">Create Event</span>
        </a>
        <a href="{{ route('guests.create') }}" class="px-4 py-3 bg-white rounded-lg text-gray-900 text-center font-medium transition-all flex flex-col items-center gap-2 hover:bg-gray-50 hover:shadow-md">
            <i class="fas fa-user-plus text-lg text-amber-600"></i>
            <span class="text-sm">Add Guest</span>
        </a>
        <a href="{{ route('guests.import-form') }}" class="px-4 py-3 bg-white rounded-lg text-gray-900 text-center font-medium transition-all flex flex-col items-center gap-2 hover:bg-gray-50 hover:shadow-md">
            <i class="fas fa-upload text-lg text-amber-600"></i>
            <span class="text-sm">Import Guests</span>
        </a>
        <a href="{{ route('guests.index') }}" class="px-4 py-3 bg-white rounded-lg text-gray-900 text-center font-medium transition-all flex flex-col items-center gap-2 hover:bg-gray-50 hover:shadow-md">
            <i class="fas fa-list text-lg text-amber-600"></i>
            <span class="text-sm">View All</span>
        </a>
    </div>
</div>
@endsection