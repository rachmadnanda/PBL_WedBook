@extends('layouts.app')

@section('title', 'Create Scanner')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.scanners.index') }}" class="text-amber-600 hover:text-amber-700 font-semibold mb-4 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Scanners
        </a>
        <h1 class="text-4xl font-bold text-gray-900 mt-2">Create Scanner User</h1>
        <p class="text-gray-600 mt-2">Add a new scanner account and assign to an event</p>
    </div>

    <form method="POST" action="{{ route('admin.scanners.store') }}" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
        @csrf

        <!-- Name -->
        <div class="mb-6">
            <label for="name" class="block text-gray-900 font-semibold mb-2">Scanner Name</label>
            <input 
                type="text" 
                name="name" 
                id="name"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                placeholder="e.g., Scanner Entrance A"
                value="{{ old('name') }}"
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
                placeholder="scanner@example.com"
                value="{{ old('email') }}"
                required>
            @error('email')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-gray-900 font-semibold mb-2">Password</label>
            <input 
                type="password" 
                name="password" 
                id="password"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                placeholder="Enter secure password"
                required>
            @error('password')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
            <p class="text-gray-600 text-sm mt-2">Minimum 6 characters</p>
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-gray-900 font-semibold mb-2">Confirm Password</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                placeholder="Confirm password"
                required>
        </div>

        <!-- Event Assignment -->
        <div class="mb-8">
            <label for="event_id" class="block text-gray-900 font-semibold mb-2">Assign to Event</label>
            <select 
                name="event_id" 
                id="event_id"
                class="w-full border-2 border-gray-300 bg-white rounded-lg px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-400/30 transition"
                required>
                <option value="">-- Select Event --</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ (old('event_id') == $event->id || (isset($preselectedEventId) && $preselectedEventId == $event->id)) ? 'selected' : '' }}>
                        {{ $event->title }} ({{ $event->event_date->format('d M Y') }})
                    </option>
                @endforeach
            </select>
            @error('event_id')
                <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
            @enderror
            <p class="text-gray-600 text-sm mt-2">Select the event where this scanner will operate</p>
        </div>

        <!-- Info Box -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
            <i class="fas fa-info-circle text-blue-600 mr-2"></i>
            <p class="text-blue-900 text-sm">
                <strong>Note:</strong> Share the email and password with the scanner operator securely. 
                They can change their password later in Settings.
            </p>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button 
                type="submit" 
                class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition-all hover:shadow-lg flex items-center justify-center gap-2">
                <i class="fas fa-check"></i> Create Scanner
            </button>
            <a 
                href="{{ route('admin.scanners.index') }}" 
                class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-900 px-6 py-3 rounded-lg font-semibold transition-all text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection