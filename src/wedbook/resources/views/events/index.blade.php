@extends('layouts.app')

@section('title', 'Events')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">My Events</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Manage and organize your events</p>
    </div>
    <a href="{{ route('events.create') }}" class="btn-gradient text-white px-5 py-2 rounded-xl transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Create Event
    </a>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 dark:bg-green-900/20 border-l-4 border-green-500 text-green-700 dark:text-green-400 p-4 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-700">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Title</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Date</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Venue</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Status</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-200">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($events as $event)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $event->title }}</td>
                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</td>
                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">{{ $event->venue_name }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $event->status == 'published' ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : ($event->status == 'draft' ? 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400') }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-3">
                        <a href="{{ route('events.edit', $event) }}" class="text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300 transition" title="Edit">
                            <i class="fas fa-edit text-lg"></i>
                        </a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 transition" onclick="return confirm('Delete this event?')" title="Delete">
                                <i class="fas fa-trash text-lg"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center">
                    <i class="fas fa-calendar-plus text-4xl text-gray-300 dark:text-gray-600 mb-3"></i>
                    <p class="text-gray-600 dark:text-gray-400 font-medium">No events yet</p>
                    <a href="{{ route('events.create') }}" class="inline-block mt-3 text-amber-600 hover:text-amber-700 dark:text-amber-400 font-medium">+ Create your first event</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
        {{ $events->links() }}
    </div>
</div>
@endsection