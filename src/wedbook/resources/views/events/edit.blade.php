@extends('layouts.main-layout')

@section('title', 'Edit Event')

@section('header')
<div>
    <h2 class="serif-font text-2xl text-stone-900 font-bold">Edit Event</h2>
    <p class="text-xs text-stone-500 mt-1">Update your event details</p>
</div>
<a href="{{ route('events.index') }}" class="flex items-center gap-2 px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl transition-colors font-bold text-sm">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    Cancel
</a>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60 p-8">
        <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Event Title *</label>
                    <input type="text" name="title" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition" value="{{ old('title', $event->title) }}" required>
                    @error('title')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Event Date *</label>
                    <input type="date" name="event_date" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition" value="{{ old('event_date', $event->event_date->format('Y-m-d')) }}" required>
                    @error('event_date')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Event Time *</label>
                    <input type="time" name="event_time" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition" value="{{ old('event_time', $event->event_time->format('H:i')) }}" required>
                    @error('event_time')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Status *</label>
                    <select name="status" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition">
                        <option value="draft" {{ $event->status == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ $event->status == 'published' ? 'selected' : '' }}>Published</option>
                        <option value="archived" {{ $event->status == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                    @error('status')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Groom Name (Optional)</label>
                    <input type="text" name="groom_name" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition" value="{{ old('groom_name', $event->groom_name) }}" placeholder="e.g., Rino">
                    @error('groom_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div>
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Bride Name (Optional)</label>
                    <input type="text" name="bride_name" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition" value="{{ old('bride_name', $event->bride_name) }}" placeholder="e.g., Budi">
                    @error('bride_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Venue Name *</label>
                    <input type="text" name="venue_name" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition" value="{{ old('venue_name', $event->venue_name) }}" required>
                    @error('venue_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Venue Address *</label>
                    <textarea name="venue_address" rows="3" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition resize-none" required>{{ old('venue_address', $event->venue_address) }}</textarea>
                    @error('venue_address')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Google Maps Link</label>
                    <input type="url" name="google_maps_link" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition" value="{{ old('google_maps_link', $event->google_maps_link) }}">
                    @error('google_maps_link')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-stone-900 font-bold mb-2 text-sm">Cover Image</label>
                    @if($event->cover_image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $event->cover_image) }}" class="w-40 h-40 object-cover rounded-xl border border-stone-200/60">
                        </div>
                    @endif
                    <input type="file" name="cover_image" class="w-full border border-stone-200/60 bg-white rounded-xl px-4 py-3 text-stone-900 focus:outline-none focus:border-[#7a5d47] focus:ring-1 focus:ring-[#7a5d47] transition">
                    @error('cover_image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-6 border-t border-stone-200/60">
                <a href="{{ route('events.index') }}" class="px-6 py-2 border border-stone-200/60 bg-white text-stone-600 rounded-xl hover:bg-stone-100 transition font-bold">Cancel</a>
                <button type="submit" class="flex items-center gap-2 px-6 py-2 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Update Event
                </button>
            </div>
        </form>
    </div>
@endsection