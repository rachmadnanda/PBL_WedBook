@extends('layouts.app')

@section('title', 'Edit Scanner: ' . $scanner->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.scanners.show', $scanner) }}" class="text-amber-600 hover:text-amber-700 font-semibold mb-4 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Scanner
        </a>
        <h1 class="text-4xl font-bold text-gray-900 mt-2">Edit Scanner</h1>
        <p class="text-gray-600 mt-2">Update scanner account details and event assignment</p>
    </div>

    <form method="POST" action="{{ route('admin.scanners.update', $scanner) }}" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-6">
            <label for="name" class="block text-gray-900 font-semibold mb-2">Scanner Name</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                value="{{ old('name', $scanner->name) }}"
                required>
            @error('name')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-6">
            <label for="email" class="block text-gray-900 font-semibold mb-2">Email Address</label>
            <input 
                type="email" 
                name="email" 
                id="email"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                value="{{ old('email', $scanner->email) }}"
                required>
            @error('email')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password (Optional) -->
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <label for="password" class="block text-gray-900 font-semibold mb-2">New Password (Optional)</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                placeholder="Leave empty to keep current password">
            @error('password')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
            <p class="text-blue-800 text-sm mt-2">If you want to change the password, enter a new one above.</p>
        </div>

        <!-- Confirm Password (Optional) -->
        @if(request('password'))
        <div class="mb-6">
            <label for="password_confirmation" class="block text-gray-900 font-semibold mb-2">Confirm New Password</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition">
        </div>
        @endif

        <!-- Event Assignment -->
        <div class="mb-8">
            <label for="event_id" class="block text-gray-900 font-semibold mb-2">Assigned Event</label>
            <select 
                name="event_id" 
                id="event_id"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                required>
                <option value="">-- Select Event --</option>
                @foreach($events as $event)
                    <option 
                        value="{{ $event->id }}" 
                        {{ ($assignedEvent && $assignedEvent->event_id == $event->id) ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->event_date->format('d M Y') }})
                    </option>
                @endforeach
            </select>
            @error('event_id')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Current Assignment Info -->
        @if($assignedEvent)
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-8">
            <p class="text-green-900 text-sm">
                <i class="fas fa-info-circle text-green-600 mr-2"></i>
                <strong>Current Event:</strong> {{ $assignedEvent->event->title }} 
                ({{ $assignedEvent->event->event_date->format('d M Y') }})
            </p>
        </div>
        @endif

        <!-- Buttons -->
        <div class="flex gap-4">
            <button 
                type="submit" 
                class="flex-1 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white px-6 py-3 rounded-lg font-semibold transition-all hover:shadow-lg flex items-center justify-center gap-2">
                <i class="fas fa-save"></i> Save Changes
            </button>
            <a 
                href="{{ route('admin.scanners.show', $scanner) }}" 
                class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 px-6 py-3 rounded-lg font-semibold transition-all text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection