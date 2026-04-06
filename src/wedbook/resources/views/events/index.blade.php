@extends('layouts.app')

@section('title', 'Events')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-serif font-bold text-[#3c2a1f]">My Events</h1>
    <a href="{{ route('events.create') }}" class="btn-gradient text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> Create Event
    </a>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] overflow-hidden">
    <table class="w-full">
        <thead class="bg-[#faf7f2] border-b border-[#e8e0d5]">
            32
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Title</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Date</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Venue</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Status</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#e8e0d5]">
            @forelse($events as $event)
            <tr class="hover:bg-[#faf7f2] transition">
                <td class="px-6 py-4 font-medium text-[#3c2a1f]">{{ $event->title }}</td>
                <td class="px-6 py-4 text-[#8b7355]">{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</td>
                <td class="px-6 py-4 text-[#8b7355]">{{ $event->venue_name }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-full text-xs {{ $event->status == 'published' ? 'bg-green-100 text-green-700' : ($event->status == 'draft' ? 'bg-gray-100 text-gray-600' : 'bg-red-100 text-red-700') }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('events.edit', $event) }}" class="text-[#d4b88c] hover:text-[#c4a26a]">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Delete this event?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-[#8b7355]">
                    <i class="fas fa-calendar-plus text-4xl mb-2 opacity-40"></i>
                    <p>No events yet. Create your first event!</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-[#e8e0d5]">
        {{ $events->links() }}
    </div>
</div>
@endsection