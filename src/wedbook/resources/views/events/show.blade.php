@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">{{ $event->title }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Event Details & Management</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('events.edit', $event) }}" class="btn-gradient text-white px-6 py-2 rounded-xl font-medium">
            <i class="fas fa-edit mr-2"></i>Edit Event
        </a>
        <a href="{{ route('events.index') }}" class="border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-6 py-2 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Back
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Event Details Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="mb-4">
                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $event->status == 'published' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : ($event->status == 'archived' ? 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400') }}">
                    {{ ucfirst($event->status) }}
                </span>
            </div>

            <div class="space-y-6">
                <div>
                    <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Date & Time</h3>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($event->event_date)->format('l, d F Y') }}</p>
                    <p class="text-lg text-amber-600 dark:text-amber-400 font-semibold">{{ \Carbon\Carbon::parse($event->event_time)->format('H:i') }}</p>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Venue</h3>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white mb-2">{{ $event->venue_name }}</p>
                    <p class="text-gray-600 dark:text-gray-400 mb-3">{{ $event->venue_address }}</p>
                    @if($event->google_maps_link)
                        <a href="{{ $event->google_maps_link }}" target="_blank" class="inline-flex items-center gap-2 text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 font-medium transition">
                            <i class="fas fa-map-location-dot"></i> View on Google Maps
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Export Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                <i class="fas fa-download mr-2 text-amber-600"></i>Export Data
            </h2>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('export.guest-list', $event) }}" class="btn-gradient text-white px-4 py-2 rounded-xl text-sm text-center font-medium transition">
                    <i class="fas fa-list mr-1"></i> Guest List (CSV)
                </a>
                <a href="{{ route('export.guest-list-excel', $event) }}" class="bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-600 text-white px-4 py-2 rounded-xl text-sm text-center font-medium transition">
                    <i class="fas fa-file-excel mr-1"></i> Guest List (Excel)
                </a>
                <a href="{{ route('export.checkin-report', $event) }}" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white px-4 py-2 rounded-xl text-sm text-center font-medium transition">
                    <i class="fas fa-check-circle mr-1"></i> Check-in Report
                </a>
                <a href="{{ route('export.souvenir-report', $event) }}" class="bg-purple-600 hover:bg-purple-700 dark:bg-purple-700 dark:hover:bg-purple-600 text-white px-4 py-2 rounded-xl text-sm text-center font-medium transition">
                    <i class="fas fa-gift mr-1"></i> Souvenir Report
                </a>
                <a href="{{ route('export.comprehensive', $event) }}" class="bg-amber-600 hover:bg-amber-700 dark:bg-amber-700 dark:hover:bg-amber-600 text-white px-4 py-2 rounded-xl text-sm text-center font-medium transition col-span-2">
                    <i class="fas fa-file mr-1"></i> Full Report (All Data)
                </a>
            </div>
        </div>

        <!-- Invitation Templates Section -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                    <i class="fas fa-palette mr-2 text-amber-600"></i>Invitation Templates
                </h2>
                <a href="{{ route('invitation-templates.create', $event) }}" class="text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 text-sm font-medium transition flex items-center gap-1">
                    <i class="fas fa-plus"></i> New
                </a>
            </div>
            @if($event->invitationTemplates->count() > 0)
                <div class="space-y-3">
                    @foreach($event->invitationTemplates as $template)
                        <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 rounded-xl border border-gray-200 dark:border-gray-600 hover:border-amber-300 dark:hover:border-amber-600 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg shadow-sm" style="background-color: {{ $template->accent_color }}"></div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $template->template_name }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ Str::limit($template->message, 50) }}</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <a href="{{ route('invitation-templates.edit', [$event, $template]) }}" class="text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 text-sm font-medium transition">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('invitation-templates.destroy', [$event, $template]) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 text-sm font-medium transition" onclick="return confirm('Delete this template?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl">
                    <i class="fas fa-palette text-3xl text-gray-400 dark:text-gray-600 mb-2"></i>
                    <p class="text-gray-600 dark:text-gray-400 mb-3">No templates created yet</p>
                    <a href="{{ route('invitation-templates.create', $event) }}" class="text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 font-medium transition">
                        <i class="fas fa-plus mr-1"></i>Create First Template
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Cover Image -->
    @if($event->cover_image)
    <div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden sticky top-6">
            <img src="{{ asset('storage/' . $event->cover_image) }}" class="w-full rounded-2xl" alt="{{ $event->title }}">
        </div>
    </div>
    @endif
</div>

<!-- Guests Statistics -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 text-center hover:shadow-md transition">
        <div class="text-3xl font-bold text-amber-600 dark:text-amber-400 mb-2">{{ $event->guests->count() }}</div>
        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Total Guests</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 text-center hover:shadow-md transition">
        <div class="text-3xl font-bold text-green-600 dark:text-green-400 mb-2">{{ $event->guests->where('check_in_status', true)->count() }}</div>
        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Checked In</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 text-center hover:shadow-md transition">
        <div class="text-3xl font-bold text-purple-600 dark:text-purple-400 mb-2">{{ $event->guests->where('souvenir_taken', true)->count() }}</div>
        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Souvenir Given</p>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 text-center hover:shadow-md transition">
        <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-2">
            {{ $event->guests->count() > 0 ? round(($event->guests->where('check_in_status', true)->count() / $event->guests->count()) * 100) : 0 }}%
        </div>
        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400">Attendance</p>
    </div>
</div>
@endsection
                                <form action="{{ route('invitation-templates.destroy', [$event, $template]) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm" onclick="return confirm('Delete?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-[#8b7355] text-sm">No templates yet. <a href="{{ route('invitation-templates.create', $event) }}" class="text-[#d4b88c] hover:text-[#c4a26a] font-medium">Create one →</a></p>
            @endif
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

<!-- Guests Statistics -->
<div class="grid grid-cols-4 gap-4 mt-6">
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-4 text-center">
        <p class="text-sm text-[#8b7355]">Total Guests</p>
        <p class="text-3xl font-bold text-[#3c2a1f]">{{ $event->guests->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-4 text-center">
        <p class="text-sm text-[#8b7355]">Checked In</p>
        <p class="text-3xl font-bold text-green-600">{{ $event->guests->where('check_in_status', true)->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-4 text-center">
        <p class="text-sm text-[#8b7355]">Souvenir Given</p>
        <p class="text-3xl font-bold text-purple-600">{{ $event->guests->where('souvenir_taken', true)->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-4 text-center">
        <p class="text-sm text-[#8b7355]">Attendance %</p>
        <p class="text-3xl font-bold text-blue-600">
            {{ $event->guests->count() > 0 ? round(($event->guests->where('check_in_status', true)->count() / $event->guests->count()) * 100) : 0 }}%
        </p>
    </div>
</div>
@endsection