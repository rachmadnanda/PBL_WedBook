@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Create New Event</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Fill in the details for your new event</p>
    </div>
    <a href="{{ route('events.index') }}" class="text-amber-600 hover:text-amber-700 dark:text-amber-400 dark:hover:text-amber-300 font-medium flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Event Title *</label>
                <input type="text" name="title" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('title') }}" required>
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Event Date *</label>
                <input type="date" name="event_date" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('event_date') }}" required>
                @error('event_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Event Time *</label>
                <input type="time" name="event_time" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('event_time') }}" required>
                @error('event_time')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Status *</label>
                <select name="status" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Venue Name *</label>
                <input type="text" name="venue_name" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('venue_name') }}" required>
                @error('venue_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Venue Address *</label>
                <textarea name="venue_address" rows="3" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" required>{{ old('venue_address') }}</textarea>
                @error('venue_address')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Google Maps Link</label>
                <input type="url" name="google_maps_link" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-white focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('google_maps_link') }}">
                @error('google_maps_link')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Cover Image</label>
                <input type="file" name="cover_image" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl px-4 py-3 text-gray-900 dark:text-gray-300 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition">
                @error('cover_image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('events.index') }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition font-medium">Cancel</a>
            <button type="submit" class="btn-gradient text-white px-6 py-2 rounded-xl transition font-medium">
                <i class="fas fa-save mr-2"></i> Create Event
            </button>
        </div>
    </form>
</div>
@endsection