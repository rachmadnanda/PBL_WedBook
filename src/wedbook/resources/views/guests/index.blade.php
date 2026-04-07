@extends('layouts.app')

@section('title', 'Guests')

@section('content')
<style>
    .guests-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
    }

    .guests-table thead {
        background: #f3f4f6;
        border-bottom: 1px solid #e5e7eb;
    }

    .guests-table tbody {
        background: #ffffff;
    }

    .guests-table tbody tr:hover {
        background: #f9fafb;
    }
</style>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900">Guest List</h1>
        <p class="text-gray-600 mt-2">Manage all your event guests</p>
    </div>
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('guests.import-form') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm">
            <i class="fas fa-upload"></i> Import
        </a>
        <a href="{{ request('event_id') ? route('export.guests-by-event-excel', request('event_id')) : route('export.all-guests-excel') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm">
            <i class="fas fa-download"></i> Export
        </a>
        <a href="{{ route('guests.create') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm font-medium">
            <i class="fas fa-plus"></i> Add Guest
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<div class="guests-panel rounded-2xl shadow-sm p-4 mb-6">
    <form method="GET" class="flex gap-3 flex-wrap items-end">
        <div class="flex-1 min-w-64">
            <label class="block text-gray-700 text-sm font-medium mb-2">Filter by Event</label>
            <select name="event_id" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-2 text-gray-900 focus:outline-none focus:border-amber-600 transition">
                <option value="">All Events</option>
                @foreach($events ?? [] as $event)
                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2 rounded-xl transition font-medium flex items-center gap-2">
            <i class="fas fa-filter"></i> Filter
        </button>
        <a href="{{ route('guests.index') }}" class="border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 px-5 py-2 rounded-xl transition font-medium">
            Reset
        </a>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <div class="lg:col-span-3">
        <div class="guests-panel rounded-2xl shadow-sm overflow-hidden">
            <table class="guests-table w-full">
                <thead>
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Phone</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Event</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Check-in</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Souvenir</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($guests as $guest)
                    <tr class="transition">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $guest->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $guest->phone }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $guest->event->title ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($guest->check_in_status)
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                    <i class="fas fa-check-circle mr-1"></i> {{ \Carbon\Carbon::parse($guest->check_in_at)->format('d M H:i') }}
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($guest->souvenir_taken)
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                    <i class="fas fa-gift mr-1"></i> Taken
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="{{ route('guests.edit', $guest) }}" class="text-amber-600 hover:text-amber-700 transition" title="Edit">
                                    <i class="fas fa-edit text-lg"></i>
                                </a>
                                <a href="{{ route('guest.show', $guest->qr_code) }}" target="_blank" class="text-blue-600 hover:text-blue-700 transition" title="QR Code">
                                    <i class="fas fa-qrcode text-lg"></i>
                                </a>
                                <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 transition" onclick="return confirm('Delete this guest?')" title="Delete">
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <i class="fas fa-user-plus text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-600 font-medium">No guests yet</p>
                            <a href="{{ route('guests.create') }}" class="inline-block mt-3 text-amber-600 hover:text-amber-700 font-medium">+ Add your first guest</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                {{ $guests->links() }}
            </div>
        </div>
    </div>

    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl shadow-sm border border-amber-200 p-4 sticky top-24">
            <h3 class="font-bold text-amber-900 mb-4 flex items-center gap-2">
                <i class="fas fa-bar-chart"></i> Stats
            </h3>

            <div class="space-y-3">
                <div class="bg-white rounded-lg p-3 text-center border border-amber-200">
                    <p class="text-2xl font-bold text-amber-600">{{ $guests->total() ?? 0 }}</p>
                    <p class="text-xs text-gray-600">Total Guests</p>
                </div>

                @if(request('event_id'))
                    @php
                        $checkedIn = $guests->filter(fn($g) => $g->check_in_status)->count();
                        $total = $guests->count();
                        $percent = $total > 0 ? round(($checkedIn / $total) * 100) : 0;
                    @endphp
                    <div class="bg-white rounded-lg p-3 text-center border border-green-200">
                        <p class="text-2xl font-bold text-green-600">{{ $checkedIn }}</p>
                        <p class="text-xs text-gray-600">Checked In</p>
                        <div class="mt-2 w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endif

                <div class="bg-amber-100 rounded-lg p-3 border border-amber-200 text-center">
                    <p class="text-xs text-amber-800 font-medium">
                        <i class="fas fa-info-circle mr-1"></i>
                        {{ request('event_id') ? 'Event filtered' : 'Select event to see details' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
