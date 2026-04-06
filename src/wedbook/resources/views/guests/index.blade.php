@extends('layouts.app')

@section('title', 'Guests')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Guest List</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Manage all your event guests</p>
    </div>
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('guests.import-form') }}" class="bg-blue-500 hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700 text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm">
            <i class="fas fa-upload"></i> Import
        </a>
        <a href="{{ request('event_id') ? route('export.guests-by-event-excel', request('event_id')) : route('export.all-guests-excel') }}" class="bg-green-500 hover:bg-green-600 dark:bg-green-600 dark:hover:bg-green-700 text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm">
            <i class="fas fa-download"></i> Export
        </a>
        <a href="{{ route('guests.create') }}" class="btn-gradient text-white px-4 py-2 rounded-xl transition flex items-center gap-2 text-sm">
            <i class="fas fa-plus"></i> Add Guest
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 text-green-700 dark:text-green-400 p-4 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<!-- Filter by Event -->
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 mb-6">
    <form method="GET" class="flex gap-3 flex-wrap items-end">
        <div class="flex-1 min-w-64">
            <label class="block text-gray-700 dark:text-gray-300 text-sm font-medium mb-2">Filter by Event</label>
            <select name="event_id" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-2 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 transition">
                <option value="">All Events</option>
                @foreach($events ?? [] as $event)
                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-amber-600 hover:bg-amber-700 dark:bg-amber-700 dark:hover:bg-amber-800 text-white px-5 py-2 rounded-xl transition font-medium flex items-center gap-2">
            <i class="fas fa-filter"></i> Filter
        </button>
        <a href="{{ route('guests.index') }}" class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 px-5 py-2 rounded-xl transition font-medium">
            Reset
        </a>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Table -->
    <div class="lg:col-span-3">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Phone</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Event</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Check-in</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Souvenir</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($guests as $guest)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $guest->name }}</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $guest->phone }}</td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $guest->event->title ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($guest->check_in_status)
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                                    <i class="fas fa-check-circle mr-1"></i> {{ \Carbon\Carbon::parse($guest->check_in_at)->format('d M H:i') }}
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($guest->souvenir_taken)
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                                    <i class="fas fa-gift mr-1"></i> Taken
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-3">
                                <a href="{{ route('guests.edit', $guest) }}" class="text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300 transition" title="Edit">
                                    <i class="fas fa-edit text-lg"></i>
                                </a>
                                <a href="{{ route('guest.show', $guest->qr_code) }}" target="_blank" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition" title="QR Code">
                                    <i class="fas fa-qrcode text-lg"></i>
                                </a>
                                <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 transition" onclick="return confirm('Delete this guest?')" title="Delete">
                                        <i class="fas fa-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <i class="fas fa-user-plus text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                            <p class="text-gray-600 dark:text-gray-400 font-medium">No guests yet</p>
                            <a href="{{ route('guests.create') }}" class="inline-block mt-3 text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">+ Add your first guest</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                {{ $guests->links() }}
            </div>
        </div>
    </div>

    <!-- Sidebar - Quick Stats & Info -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-2xl shadow-sm border border-amber-200 dark:border-amber-800 p-4 sticky top-24">
            <h3 class="font-bold text-amber-900 dark:text-amber-300 mb-4 flex items-center gap-2">
                <i class="fas fa-bar-chart"></i> Stats
            </h3>
            
            <div class="space-y-3">
                <div class="bg-white dark:bg-gray-800 rounded-lg p-3 text-center border border-amber-200 dark:border-amber-800">
                    <p class="text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $guests->total() ?? 0 }}</p>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Total Guests</p>
                </div>
                
                @if(request('event_id'))
                    @php 
                        $checkedIn = $guests->filter(fn($g) => $g->check_in_status)->count();
                        $total = $guests->count();
                        $percent = $total > 0 ? round(($checkedIn / $total) * 100) : 0;
                    @endphp
                    <div class="bg-white dark:bg-gray-800 rounded-lg p-3 text-center border border-green-200 dark:border-green-800">
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $checkedIn }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Checked In</p>
                        <div class="mt-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-green-600 dark:bg-green-500 h-2 rounded-full transition-all" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @endif

                <div class="bg-amber-100 dark:bg-amber-900/40 rounded-lg p-3 border border-amber-200 dark:border-amber-700 text-center">
                    <p class="text-xs text-amber-800 dark:text-amber-300 font-medium">
                        <i class="fas fa-info-circle mr-1"></i> 
                        {{ request('event_id') ? 'Event filtered' : 'Select event to see details' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('title', 'Guests')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Guest List</h1>
    <div class="flex gap-2">
        <a href="{{ route('guests.import-form') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-upload"></i> Import Excel
        </a>
        <a href="{{ request('event_id') ? route('export.guests-by-event-excel', request('event_id')) : route('export.all-guests-excel') }}" class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-download"></i> Export Excel
        </a>
        <a href="{{ route('guests.create') }}" class="btn-gradient text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Guest
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl">
        {{ session('success') }}
    </div>
@endif

<!-- Filter by Event -->
<div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-4 mb-6">
    <form method="GET" class="flex gap-4 items-end">
        <div class="flex-1">
            <label class="block text-[#5c3e2a] text-sm font-medium mb-2">Filter by Event</label>
            <select name="event_id" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-2 focus:outline-none focus:border-[#d4b88c]">
                <option value="">All Events</option>
                @foreach($events ?? [] as $event)
                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-[#d4b88c] text-white px-5 py-2 rounded-xl hover:bg-[#c4a26a] transition">
            <i class="fas fa-filter mr-2"></i> Filter
        </button>
        <a href="{{ route('guests.index') }}" class="border border-[#e8e0d5] px-5 py-2 rounded-xl text-[#5c3e2a] hover:bg-gray-50 transition">
            Reset
        </a>
    </form>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Table -->
    <div class="lg:col-span-3">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <table class="w-full">
                <thead class="bg-[#faf7f2] dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a] dark:text-gray-300">Name</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a] dark:text-gray-300">Phone</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a] dark:text-gray-300">Event</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a] dark:text-gray-300">Check-in</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a] dark:text-gray-300">Souvenir</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a] dark:text-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($guests as $guest)
                    <tr class="hover:bg-[#faf7f2] dark:hover:bg-gray-700 transition">
                        <td class="px-6 py-4 font-medium text-[#3c2a1f] dark:text-white">{{ $guest->name }}</td>
                        <td class="px-6 py-4 text-[#8b7355] dark:text-gray-400">{{ $guest->phone }}</td>
                        <td class="px-6 py-4 text-[#8b7355] dark:text-gray-400">{{ $guest->event->title ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($guest->check_in_status)
                                <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                    <i class="fas fa-check-circle mr-1"></i> {{ \Carbon\Carbon::parse($guest->check_in_at)->format('d M H:i') }}
                                </span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-600">Not checked</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($guest->souvenir_taken)
                                <span class="px-2 py-1 rounded-full text-xs bg-amber-100 text-amber-700">
                                    <i class="fas fa-gift mr-1"></i> Taken
                                </span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-600">Not taken</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('guests.edit', $guest) }}" class="text-[#d4b88c] hover:text-[#c4a26a]">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('guest.show', $guest->qr_code) }}" target="_blank" class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-qrcode"></i>
                                </a>
                                <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Delete this guest?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-[#8b7355]">
                            <i class="fas fa-user-plus text-4xl mb-2 opacity-40"></i>
                            <p>No guests yet. Add your first guest!</p>
                            <a href="{{ route('guests.create') }}" class="inline-block mt-3 text-[#d4b88c] hover:underline">Add Guest →</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $guests->links() }}
            </div>
        </div>
    </div>

    <!-- Sidebar - Always Visible -->
    <div class="lg:col-span-1">
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-2xl shadow-sm border border-amber-200 dark:border-amber-800 p-4 sticky top-24">
            <h3 class="font-bold text-amber-900 dark:text-amber-300 mb-3 flex items-center gap-2">
                <i class="fas fa-palette"></i> Invitation Templates
            </h3>
            
            @php
                $selectedEventId = request('event_id');
                $selectedEvent = $selectedEventId ? \App\Models\Event::find($selectedEventId) : null;
            @endphp
            
            @if($selectedEvent)
                @try
                    @if($selectedEvent->invitationTemplates->count() > 0)
                        <div class="space-y-2 mb-3">
                            @foreach($selectedEvent->invitationTemplates as $template)
                                <div class="p-3 bg-white dark:bg-gray-800 rounded-lg border-l-4" style="border-color: {{ $template->accent_color }}">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $template->template_name }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ Str::limit($template->message, 40) }}</p>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('invitation-templates.create', $selectedEvent) }}" class="w-full bg-amber-600 hover:bg-amber-700 dark:bg-amber-700 dark:hover:bg-amber-600 text-white text-sm py-2 px-3 rounded-lg text-center block transition font-medium">
                            <i class="fas fa-plus mr-2"></i> New Template
                        </a>
                    @else
                        <p class="text-sm text-amber-800 dark:text-amber-300 mb-4">No templates yet for this event</p>
                        <a href="{{ route('invitation-templates.create', $selectedEvent) }}" class="w-full bg-amber-600 hover:bg-amber-700 dark:bg-amber-700 dark:hover:bg-amber-600 text-white text-sm py-2 px-3 rounded-lg text-center block transition font-medium">
                            <i class="fas fa-plus mr-2"></i> Create Template
                        </a>
                    @endif
                @catch
                    <div class="p-3 bg-white dark:bg-gray-800 rounded-lg mb-3">
                        <p class="text-sm text-gray-600 dark:text-gray-400">📝 Event: <strong>{{ $selectedEvent->title }}</strong></p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-2">Guests: <strong>{{ $selectedEvent->guests->count() }}</strong></p>
                    </div>
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                        <p class="text-xs text-blue-700 dark:text-blue-300">✅ Template system is being initialized. Please refresh the page.</p>
                    </div>
                @endtry
            @else
                <p class="text-sm text-amber-800 dark:text-amber-300">👆 Select an event from the filter above to manage its invitation templates</p>
            @endif
        </div>
    </div>
</div>
@endsection