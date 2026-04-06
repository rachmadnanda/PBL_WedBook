@extends('layouts.app')

@section('title', 'Guests')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-serif font-bold text-[#3c2a1f]">Guest List</h1>
    <a href="{{ route('guests.create') }}" class="btn-gradient text-white px-5 py-2 rounded-xl hover:shadow-lg transition-all flex items-center gap-2">
        <i class="fas fa-plus"></i> Add Guest
    </a>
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

<div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] overflow-hidden">
    <table class="w-full">
        <thead class="bg-[#faf7f2] border-b border-[#e8e0d5]">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Name</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Phone</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Event</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Check-in</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Souvenir</th>
                <th class="px-6 py-3 text-left text-sm font-semibold text-[#5c3e2a]">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#e8e0d5]">
            @forelse($guests as $guest)
            <tr class="hover:bg-[#faf7f2] transition">
                <td class="px-6 py-4 font-medium text-[#3c2a1f]">{{ $guest->name }}</td>
                <td class="px-6 py-4 text-[#8b7355]">{{ $guest->phone }}</td>
                <td class="px-6 py-4 text-[#8b7355]">{{ $guest->event->title ?? '-' }}</td>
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
    <div class="px-6 py-4 border-t border-[#e8e0d5]">
        {{ $guests->links() }}
    </div>
</div>
@endsection