@extends('layouts.app')

@section('title', 'Events')

@section('content')
<style>
    .events-panel {
        background: #ffffff;
        border: 1px solid #e5e7eb;
    }

    .events-panel thead {
        background: #f3f4f6;
        border-bottom: 1px solid #e5e7eb;
    }

    .events-panel tbody {
        background: #ffffff;
    }

    .events-panel tbody tr:hover {
        background: #f9fafb;
    }
</style>

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900">My Events</h1>
        <p class="text-gray-600 mt-2">Manage and organize your events</p>
    </div>
    <a href="{{ route('events.create') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2 rounded-xl transition flex items-center gap-2 font-medium">
        <i class="fas fa-plus"></i> Create Event
    </a>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg">
        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
    </div>
@endif

<div class="events-panel rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100 border-b border-gray-200">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Title</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Date</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Venue</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($events as $event)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 font-medium">
                    <a href="{{ route('events.show', $event->id) }}" class="text-amber-600 hover:text-amber-700 hover:underline transition">
                        {{ $event->title }}
                    </a>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $event->venue_name }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-medium {{ $event->status == 'published' ? 'bg-green-100 text-green-700' : ($event->status == 'draft' ? 'bg-gray-100 text-gray-600' : 'bg-red-100 text-red-700') }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-3">
                        <a href="{{ route('events.edit', $event) }}" class="text-amber-600 hover:text-amber-700 transition" title="Edit">
                            <i class="fas fa-edit text-lg"></i>
                        </a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 transition" onclick="return confirm('Delete this event?')" title="Delete">
                                <i class="fas fa-trash text-lg"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center">
                            <i class="fas fa-calendar-plus text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-600 font-medium">No events yet</p>
                            <a href="{{ route('events.create') }}" class="inline-block mt-3 text-amber-600 hover:text-amber-700 font-medium">+ Create your first event</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        {{ $events->links() }}
    </div>
</div>
@endsection