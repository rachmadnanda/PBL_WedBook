@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-4xl font-bold text-gray-900">Edit Event</h1>
        <p class="text-gray-600 mt-2">Update your event details</p>
    </div>
    <a href="{{ route('events.index') }}" class="text-amber-600 hover:text-amber-700 font-medium flex items-center gap-2">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
    <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Event Title *</label>
                <input type="text" name="title" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('title', $event->title) }}" required>
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Event Date *</label>
                <input type="date" name="event_date" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
                @error('event_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Event Time *</label>
                <input type="time" name="event_time" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('event_time', $event->event_time->format('H:i')) }}" required>
                @error('event_time')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Status *</label>
                <select name="status" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition">
                    <option value="draft" {{ $event->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $event->status == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ $event->status == 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
                @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <!-- Couple Names (Optional) -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Groom Name (Optional)</label>
                <input type="text" name="groom_name" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('groom_name', $event->groom_name) }}" placeholder="e.g., Rino">
                @error('groom_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Bride Name (Optional)</label>
                <input type="text" name="bride_name" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('bride_name', $event->bride_name) }}" placeholder="e.g., Budi">
                @error('bride_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-semibold mb-2">Venue Name *</label>
                <input type="text" name="venue_name" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('venue_name', $event->venue_name) }}" required>
                @error('venue_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-semibold mb-2">Venue Address *</label>
                <textarea name="venue_address" rows="3" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" required>{{ old('venue_address', $event->venue_address) }}</textarea>
                @error('venue_address')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-semibold mb-2">Google Maps Link</label>
                <input type="url" name="google_maps_link" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition" value="{{ old('google_maps_link', $event->google_maps_link) }}">
                @error('google_maps_link')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-gray-700 font-semibold mb-2">Cover Image</label>
                @if($event->cover_image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $event->cover_image) }}" class="w-40 h-40 object-cover rounded-xl border border-gray-200">
                    </div>
                @endif
                <input type="file" name="cover_image" class="w-full border border-gray-300 bg-white rounded-xl px-4 py-3 text-gray-900 focus:outline-none focus:border-amber-600 focus:ring-1 focus:ring-amber-600 transition">
                @error('cover_image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('events.index') }}" class="px-6 py-2 border border-gray-300 bg-white text-gray-700 rounded-xl hover:bg-gray-50 transition font-medium">Cancel</a>
            <button type="submit" class="btn-gradient text-white px-6 py-2 rounded-xl transition font-medium">
                <i class="fas fa-save mr-2"></i> Update Event
            </button>
        </div>
    </form>
</div>
@endsection