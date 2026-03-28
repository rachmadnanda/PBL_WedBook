@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-serif font-bold text-[#3c2a1f]">Create New Event</h1>
    <a href="{{ route('events.index') }}" class="text-[#8b7355] hover:text-[#5c3e2a]">
        <i class="fas fa-arrow-left mr-2"></i> Back
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-[#e8e0d5] p-6">
    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-[#5c3e2a] font-medium mb-2">Event Title *</label>
                <input type="text" name="title" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('title') }}" required>
                @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-[#5c3e2a] font-medium mb-2">Event Date *</label>
                <input type="date" name="event_date" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('event_date') }}" required>
                @error('event_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-[#5c3e2a] font-medium mb-2">Event Time *</label>
                <input type="time" name="event_time" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('event_time') }}" required>
                @error('event_time')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div>
                <label class="block text-[#5c3e2a] font-medium mb-2">Status *</label>
                <select name="status" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]">
                    <option value="draft">Draft</option>
                    <option value="published">Published</option>
                    <option value="archived">Archived</option>
                </select>
                @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-[#5c3e2a] font-medium mb-2">Venue Name *</label>
                <input type="text" name="venue_name" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('venue_name') }}" required>
                @error('venue_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-[#5c3e2a] font-medium mb-2">Venue Address *</label>
                <textarea name="venue_address" rows="3" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" required>{{ old('venue_address') }}</textarea>
                @error('venue_address')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-[#5c3e2a] font-medium mb-2">Google Maps Link</label>
                <input type="url" name="google_maps_link" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]" value="{{ old('google_maps_link') }}">
                @error('google_maps_link')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-[#5c3e2a] font-medium mb-2">Cover Image</label>
                <input type="file" name="cover_image" class="w-full border border-[#e8e0d5] rounded-xl px-4 py-3 focus:outline-none focus:border-[#d4b88c]">
                @error('cover_image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-[#e8e0d5]">
            <a href="{{ route('events.index') }}" class="px-6 py-2 border border-[#e8e0d5] rounded-xl text-[#5c3e2a] hover:bg-gray-50 transition">Cancel</a>
            <button type="submit" class="btn-gradient text-white px-6 py-2 rounded-xl hover:shadow-lg transition-all">
                <i class="fas fa-save mr-2"></i> Create Event
            </button>
        </div>
    </form>
</div>
@endsection